<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Enums\AppointmentStatus;
use App\Enums\CommissionEntryStatus;
use App\Enums\ReceivableStatus;
use App\Models\Appointment;
use App\Models\CommissionEntry;
use App\Models\InsuranceBatch;
use App\Models\InsuranceBatchItem;
use App\Models\Receivable;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class FinancialAnalyticsService
{
    /**
     * Retorna o relatório de Aging de Inadimplência (contas a receber vencidas por faixas).
     *
     * @return array{
     *     reference_date: Carbon,
     *     total_open_cents: Money,
     *     total_overdue_cents: Money,
     *     delinquency_rate: float,
     *     total_titles_count: int,
     *     overdue_titles_count: int,
     *     buckets: array<string, array{label: string, count: int, amount: Money, percentage: float}>,
     *     overdue_receivables: Collection
     * }
     */
    public function getAgingReceivablesReport(?int $unitId = null, ?Carbon $referenceDate = null): array
    {
        $ref = $referenceDate ?? today();
        $refStr = $ref->toDateString();

        $openReceivables = Receivable::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial, ReceivableStatus::Overdue])
            ->with(['client', 'clinicUnit', 'convenio'])
            ->get();

        $totalOpenCents = 0;
        $totalOverdueCents = 0;
        $overdueTitlesCount = 0;

        $buckets = [
            'current' => ['label' => 'A Vencer (No Prazo)', 'count' => 0, 'cents' => 0],
            'days_1_30' => ['label' => '1 a 30 dias de atraso', 'count' => 0, 'cents' => 0],
            'days_31_60' => ['label' => '31 a 60 dias de atraso', 'count' => 0, 'cents' => 0],
            'days_61_90' => ['label' => '61 a 90 dias de atraso', 'count' => 0, 'cents' => 0],
            'days_over_90' => ['label' => 'Mais de 90 dias de atraso', 'count' => 0, 'cents' => 0],
        ];

        $overdueReceivables = collect();

        foreach ($openReceivables as $item) {
            $balance = $item->balance_cents->cents;
            $totalOpenCents += $balance;
            $dueDate = $item->due_date ? Carbon::parse($item->due_date) : $ref;

            if ($dueDate->gte($ref)) {
                $buckets['current']['count']++;
                $buckets['current']['cents'] += $balance;
            } else {
                $totalOverdueCents += $balance;
                $overdueTitlesCount++;
                $daysOverdue = (int) $dueDate->diffInDays($ref);

                if ($daysOverdue <= 30) {
                    $buckets['days_1_30']['count']++;
                    $buckets['days_1_30']['cents'] += $balance;
                } elseif ($daysOverdue <= 60) {
                    $buckets['days_31_60']['count']++;
                    $buckets['days_31_60']['cents'] += $balance;
                } elseif ($daysOverdue <= 90) {
                    $buckets['days_61_90']['count']++;
                    $buckets['days_61_90']['cents'] += $balance;
                } else {
                    $buckets['days_over_90']['count']++;
                    $buckets['days_over_90']['cents'] += $balance;
                }

                $cpf = $item->client?->cpf;
                $maskedCpf = $cpf ? substr($cpf, 0, 3).'.***.***-'.substr($cpf, -2) : '—';

                $overdueReceivables->push([
                    'id' => $item->id,
                    'title_number' => $item->title_number ?? '#'.$item->id,
                    'client_name' => $item->client?->name ?? 'Paciente Não Identificado',
                    'client_cpf' => $maskedCpf,
                    'client_phone' => $item->client?->phone ?: 'Sem telefone',
                    'unit_name' => $item->clinicUnit->name ?? '—',
                    'due_date' => $dueDate,
                    'days_overdue' => $daysOverdue,
                    'original_amount' => $item->original_amount_cents,
                    'balance' => $item->balance_cents,
                    'convenio_name' => $item->convenio?->name,
                ]);
            }
        }

        $formattedBuckets = [];
        foreach ($buckets as $key => $b) {
            $formattedBuckets[$key] = [
                'label' => $b['label'],
                'count' => $b['count'],
                'amount' => Money::fromCents($b['cents']),
                'percentage' => $totalOpenCents > 0 ? round(($b['cents'] / $totalOpenCents) * 100, 1) : 0.0,
            ];
        }

        $delinquencyRate = $totalOpenCents > 0 ? round(($totalOverdueCents / $totalOpenCents) * 100, 1) : 0.0;

        return [
            'reference_date' => $ref,
            'total_open_cents' => Money::fromCents($totalOpenCents),
            'total_overdue_cents' => Money::fromCents($totalOverdueCents),
            'delinquency_rate' => $delinquencyRate,
            'total_titles_count' => $openReceivables->count(),
            'overdue_titles_count' => $overdueTitlesCount,
            'buckets' => $formattedBuckets,
            'overdue_receivables' => $overdueReceivables->sortByDesc('days_overdue')->values(),
        ];
    }

    /**
     * Retorna o relatório de faturamento analítico por procedimento e serviço.
     *
     * @return array{
     *     total_count: int,
     *     gross_revenue: Money,
     *     total_discounts: Money,
     *     net_revenue: Money,
     *     average_ticket: Money,
     *     procedures: Collection
     * }
     */
    public function getProcedureRevenueReport(
        Carbon $startDate,
        Carbon $endDate,
        ?int $unitId = null,
        ?string $bookableType = null
    ): array {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $appointments = Appointment::query()
            ->whereDate('starts_at', '>=', $startStr)
            ->whereDate('starts_at', '<=', $endStr)
            ->where('status', AppointmentStatus::Completed)
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->when($bookableType, fn (Builder $q) => $q->where('bookable_type', $bookableType))
            ->get();

        $totalCount = $appointments->count();
        $grossCents = 0;
        $discountCents = 0;
        $netCents = 0;

        $grouped = [];

        foreach ($appointments as $apt) {
            $price = $apt->price_cents?->cents ?? ($apt->final_price_cents?->cents ?? 0);
            $discount = $apt->discount_cents?->cents ?? 0;
            $final = max(0, $price - $discount);

            $grossCents += $price;
            $discountCents += $discount;
            $netCents += $final;

            $key = ($apt->bookable_type ?? 'outros').':'.($apt->bookable_title ?? 'Procedimento Padrão');

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'type' => $apt->bookable_type ?? 'consulta',
                    'title' => $apt->bookable_title ?? 'Procedimento Padrão',
                    'count' => 0,
                    'gross_cents' => 0,
                    'discount_cents' => 0,
                    'net_cents' => 0,
                ];
            }

            $grouped[$key]['count']++;
            $grouped[$key]['gross_cents'] += $price;
            $grouped[$key]['discount_cents'] += $discount;
            $grouped[$key]['net_cents'] += $final;
        }

        $procedures = collect();
        foreach ($grouped as $item) {
            $avgCents = $item['count'] > 0 ? (int) round($item['net_cents'] / $item['count']) : 0;
            $procedures->push([
                'type' => $item['type'],
                'title' => $item['title'],
                'count' => $item['count'],
                'gross' => Money::fromCents($item['gross_cents']),
                'discounts' => Money::fromCents($item['discount_cents']),
                'net' => Money::fromCents($item['net_cents']),
                'avg_ticket' => Money::fromCents($avgCents),
                'percentage' => $netCents > 0 ? round(($item['net_cents'] / $netCents) * 100, 1) : 0.0,
            ]);
        }

        $procedures = $procedures->sortByDesc('net')->values();

        $avgTicketTotalCents = $totalCount > 0 ? (int) round($netCents / $totalCount) : 0;

        return [
            'total_count' => $totalCount,
            'gross_revenue' => Money::fromCents($grossCents),
            'total_discounts' => Money::fromCents($discountCents),
            'net_revenue' => Money::fromCents($netCents),
            'average_ticket' => Money::fromCents($avgTicketTotalCents),
            'procedures' => $procedures,
        ];
    }

    /**
     * Retorna o relatório de glosas e faturamento de convênios.
     *
     * @return array{
     *     total_batches: int,
     *     total_expected: Money,
     *     total_paid: Money,
     *     total_glosa: Money,
     *     glosa_rate: float,
     *     by_convenio: Collection,
     *     glosa_items: Collection
     * }
     */
    public function getInsuranceGlosaReport(
        Carbon $startDate,
        Carbon $endDate,
        ?int $unitId = null,
        ?int $convenioId = null
    ): array {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $batches = InsuranceBatch::query()
            ->whereDate('created_at', '>=', $startStr)
            ->whereDate('created_at', '<=', $endStr)
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->when($convenioId, fn (Builder $q) => $q->where('convenio_id', $convenioId))
            ->with(['convenio', 'clinicUnit', 'items'])
            ->get();

        $totalExpectedCents = (int) $batches->sum(fn ($b) => $b->total_expected_cents->cents);
        $totalPaidCents = (int) $batches->sum(fn ($b) => $b->total_paid_cents->cents);
        $totalGlosaCents = (int) $batches->sum(fn ($b) => $b->total_glosa_cents->cents);
        $glosaRate = $totalExpectedCents > 0 ? round(($totalGlosaCents / $totalExpectedCents) * 100, 1) : 0.0;

        $byConvenio = collect();
        $convenioGroups = $batches->groupBy('convenio_id');

        foreach ($convenioGroups as $cId => $cBatches) {
            $cName = $cBatches->first()?->convenio?->name ?? 'Convênio #'.$cId;
            $exp = (int) $cBatches->sum(fn ($b) => $b->total_expected_cents->cents);
            $paid = (int) $cBatches->sum(fn ($b) => $b->total_paid_cents->cents);
            $glosa = (int) $cBatches->sum(fn ($b) => $b->total_glosa_cents->cents);
            $rate = $exp > 0 ? round(($glosa / $exp) * 100, 1) : 0.0;

            $byConvenio->push([
                'id' => $cId,
                'name' => $cName,
                'batches_count' => $cBatches->count(),
                'expected' => Money::fromCents($exp),
                'paid' => Money::fromCents($paid),
                'glosa' => Money::fromCents($glosa),
                'glosa_rate' => $rate,
            ]);
        }

        $byConvenio = $byConvenio->sortByDesc('glosa')->values();

        // Itens com glosa
        $glosaItems = InsuranceBatchItem::query()
            ->whereHas('insuranceBatch', function (Builder $q) use ($startStr, $endStr, $unitId, $convenioId) {
                $q->whereDate('created_at', '>=', $startStr)
                    ->whereDate('created_at', '<=', $endStr)
                    ->when($unitId, fn ($sq) => $sq->where('clinic_unit_id', $unitId))
                    ->when($convenioId, fn ($sq) => $sq->where('convenio_id', $convenioId));
            })
            ->where('glosa_amount_cents', '>', 0)
            ->with(['insuranceBatch.convenio', 'receivable.client'])
            ->orderBy('id', 'desc')
            ->get();

        return [
            'total_batches' => $batches->count(),
            'total_expected' => Money::fromCents($totalExpectedCents),
            'total_paid' => Money::fromCents($totalPaidCents),
            'total_glosa' => Money::fromCents($totalGlosaCents),
            'glosa_rate' => $glosaRate,
            'by_convenio' => $byConvenio,
            'glosa_items' => $glosaItems,
        ];
    }

    /**
     * Retorna o extrato analítico de comissões e repasses aos profissionais.
     *
     * @return array{
     *     total_entries: int,
     *     total_base: Money,
     *     total_commission: Money,
     *     total_paid: Money,
     *     total_pending: Money,
     *     by_professional: Collection,
     *     entries: Collection
     * }
     */
    public function getCommissionAnalyticsReport(
        Carbon $startDate,
        Carbon $endDate,
        ?int $unitId = null,
        ?int $professionalId = null
    ): array {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $entries = CommissionEntry::query()
            ->whereDate('created_at', '>=', $startStr)
            ->whereDate('created_at', '<=', $endStr)
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->when($professionalId, fn (Builder $q) => $q->where('professional_id', $professionalId))
            ->with(['professional.teamMember', 'clinicUnit', 'appointment'])
            ->get();

        $totalBaseCents = (int) $entries->sum(fn ($e) => $e->base_amount_cents->cents);
        $totalCommCents = (int) $entries->sum(fn ($e) => $e->commission_amount_cents->cents);
        $totalPaidCents = (int) $entries->where('status', CommissionEntryStatus::Paid)->sum(fn ($e) => $e->commission_amount_cents->cents);
        $totalPendingCents = $totalCommCents - $totalPaidCents;

        $byProfessional = collect();
        $grouped = $entries->groupBy('professional_id');

        foreach ($grouped as $pId => $pEntries) {
            $prof = $pEntries->first()?->professional;
            $name = $prof?->teamMember?->name ?? 'Profissional #'.$pId;
            $crm = $prof?->crm ?? '—';
            $specialty = $prof?->teamMember?->role_title ?? 'Clínico Geral';

            $base = (int) $pEntries->sum(fn ($e) => $e->base_amount_cents->cents);
            $comm = (int) $pEntries->sum(fn ($e) => $e->commission_amount_cents->cents);
            $paid = (int) $pEntries->where('status', CommissionEntryStatus::Paid)->sum(fn ($e) => $e->commission_amount_cents->cents);
            $pending = $comm - $paid;

            $byProfessional->push([
                'id' => $pId,
                'name' => $name,
                'crm' => $crm,
                'specialty' => $specialty,
                'count' => $pEntries->count(),
                'base' => Money::fromCents($base),
                'commission' => Money::fromCents($comm),
                'paid' => Money::fromCents($paid),
                'pending' => Money::fromCents($pending),
            ]);
        }

        $byProfessional = $byProfessional->sortByDesc('commission')->values();

        return [
            'total_entries' => $entries->count(),
            'total_base' => Money::fromCents($totalBaseCents),
            'total_commission' => Money::fromCents($totalCommCents),
            'total_paid' => Money::fromCents($totalPaidCents),
            'total_pending' => Money::fromCents($totalPendingCents),
            'by_professional' => $byProfessional,
            'entries' => $entries,
        ];
    }
}
