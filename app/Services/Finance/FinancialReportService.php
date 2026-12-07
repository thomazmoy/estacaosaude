<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\AppointmentStatus;
use App\Enums\GlosaStatus;
use App\Enums\PayableStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\CommissionEntry;
use App\Models\Convenio;
use App\Models\FinancialCategory;
use App\Models\FinancialTransaction;
use App\Models\InsuranceBatchItem;
use App\Models\Payable;
use App\Models\Payment;
use App\Models\Professional;
use App\Models\Receivable;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class FinancialReportService
{
    /**
     * Retorna indicadores-chave (KPIs) para widgets do dashboard financeiro.
     *
     * @return array{
     *     month_income: Money,
     *     month_expense: Money,
     *     month_result: Money,
     *     open_receivables: Money,
     *     open_payables: Money,
     *     overdue_amount: Money,
     *     overdue_count: int,
     *     delinquency_rate: float,
     *     cash_balance: Money,
     *     average_ticket: Money,
     *     no_show_count: int,
     *     no_show_rate: float,
     *     no_show_lost_cents: Money
     * }
     */
    public function getDashboardFinancialStats(?int $unitId = null, ?Carbon $date = null): array
    {
        $ref = $date ?? today();
        $startOfMonth = $ref->copy()->startOfMonth()->toDateString();
        $endOfMonth = $ref->copy()->endOfMonth()->toDateString();
        $todayStr = today()->toDateString();

        // 1. Receitas e Despesas Realizadas no Mês (Regime de Caixa)
        $incomeTxCents = (int) FinancialTransaction::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereDate('transaction_date', '>=', $startOfMonth)
            ->whereDate('transaction_date', '<=', $endOfMonth)
            ->where('type', TransactionType::Income)
            ->where('is_refund', false)
            ->sum('amount_cents');

        $expenseTxCents = (int) FinancialTransaction::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereDate('transaction_date', '>=', $startOfMonth)
            ->whereDate('transaction_date', '<=', $endOfMonth)
            ->where('type', TransactionType::Expense)
            ->sum('amount_cents');

        $monthIncome = Money::fromCents($incomeTxCents);
        $monthExpense = Money::fromCents($expenseTxCents);
        $monthResult = $monthIncome->minus($monthExpense);

        // 2. Contas a Receber e a Pagar previstas no mês
        $openReceivablesCents = (int) Receivable::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereDate('due_date', '>=', $startOfMonth)
            ->whereDate('due_date', '<=', $endOfMonth)
            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial])
            ->sum('balance_cents');

        $openPayablesCents = (int) Payable::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereDate('due_date', '>=', $startOfMonth)
            ->whereDate('due_date', '<=', $endOfMonth)
            ->whereIn('status', [PayableStatus::Open, PayableStatus::Partial])
            ->sum('balance_cents');

        // 3. Inadimplência Geral (Títulos vencidos anteriores a hoje e ainda não quitados)
        $overdueQuery = Receivable::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->where('due_date', '<', $todayStr)
            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial]);

        $overdueCount = $overdueQuery->count();
        $overdueAmountCents = (int) $overdueQuery->sum('balance_cents');
        $overdueAmount = Money::fromCents($overdueAmountCents);

        $totalReceivablePortfolioCents = (int) Receivable::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial, ReceivableStatus::Paid])
            ->sum('final_amount_cents');

        $delinquencyRate = $totalReceivablePortfolioCents > 0
            ? round(($overdueAmountCents / $totalReceivablePortfolioCents) * 100, 1)
            : 0.0;

        // 4. Saldo em Caixa / Bancos
        $cashBalanceCents = (int) CashAccount::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->where('is_active', true)
            ->sum('current_balance_cents');

        // 5. Ticket Médio dos Atendimentos Concluídos no Mês
        $completedAppts = Appointment::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereBetween('starts_at', [$startOfMonth.' 00:00:00', $endOfMonth.' 23:59:59'])
            ->where('status', AppointmentStatus::Completed);

        $completedCount = $completedAppts->count();
        $completedTotalCents = (int) $completedAppts->sum('final_price_cents');
        $averageTicket = $completedCount > 0
            ? Money::fromCents((int) round($completedTotalCents / $completedCount))
            : Money::zero();

        // 6. Taxa de No-Show (Faltas) e Impacto Financeiro Estimado
        $allScheduledAppts = Appointment::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereBetween('starts_at', [$startOfMonth.' 00:00:00', $endOfMonth.' 23:59:59'])
            ->whereIn('status', [AppointmentStatus::Completed, AppointmentStatus::NoShow, AppointmentStatus::Confirmed]);

        $totalScheduled = $allScheduledAppts->count();

        $noShowQuery = Appointment::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereBetween('starts_at', [$startOfMonth.' 00:00:00', $endOfMonth.' 23:59:59'])
            ->where('status', AppointmentStatus::NoShow);

        $noShowCount = $noShowQuery->count();
        $noShowLostCents = Money::fromCents((int) $noShowQuery->sum('price_cents'));
        $noShowRate = $totalScheduled > 0
            ? round(($noShowCount / $totalScheduled) * 100, 1)
            : 0.0;

        return [
            'month_income' => $monthIncome,
            'month_expense' => $monthExpense,
            'month_result' => $monthResult,
            'open_receivables' => Money::fromCents($openReceivablesCents),
            'open_payables' => Money::fromCents($openPayablesCents),
            'overdue_amount' => $overdueAmount,
            'overdue_count' => $overdueCount,
            'delinquency_rate' => $delinquencyRate,
            'cash_balance' => Money::fromCents($cashBalanceCents),
            'average_ticket' => $averageTicket,
            'no_show_count' => $noShowCount,
            'no_show_rate' => $noShowRate,
            'no_show_lost_cents' => $noShowLostCents,
        ];
    }

    /**
     * Gera o Demonstrativo do Resultado do Exercício (DRE Gerencial Simplificado).
     *
     * @return array{
     *     period_label: string,
     *     gross_revenues: array<string, Money>,
     *     total_gross_revenue: Money,
     *     deductions: array<string, Money>,
     *     total_deductions: Money,
     *     net_revenue: Money,
     *     operating_expenses: array<string, Money>,
     *     total_expenses: Money,
     *     operating_result: Money,
     *     operating_margin: float
     * }
     */
    public function getIncomeStatement(Carbon $startDate, Carbon $endDate, ?int $unitId = null): array
    {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        // 1. Receitas Brutas Faturadas/Recebidas por Categoria
        $incomeCategories = FinancialCategory::where('type', TransactionType::Income)->get();
        $grossRevenues = [];
        $totalGrossCents = 0;

        foreach ($incomeCategories as $cat) {
            $catCents = (int) FinancialTransaction::query()
                ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
                ->where('financial_category_id', $cat->id)
                ->where('type', TransactionType::Income)
                ->where('is_refund', false)
                ->whereDate('transaction_date', '>=', $startStr)
                ->whereDate('transaction_date', '<=', $endStr)
                ->sum('amount_cents');

            if ($catCents > 0) {
                $grossRevenues[$cat->name] = Money::fromCents($catCents);
                $totalGrossCents += $catCents;
            }
        }

        // Se não houver receita por categoria específica, garante estrutura com zero
        if (empty($grossRevenues)) {
            $grossRevenues['Consultas e Atendimentos'] = Money::zero();
        }

        $totalGrossRevenue = Money::fromCents($totalGrossCents);

        // 2. Deduções da Receita Bruta (Descontos, Taxas de Cartão, Glosas)
        $discountCents = (int) Receivable::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereBetween('paid_at', [$startStr.' 00:00:00', $endStr.' 23:59:59'])
            ->sum('discount_cents');

        $feeCents = (int) Payment::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->where('status', PaymentStatus::Paid)
            ->whereDate('payment_date', '>=', $startStr)
            ->whereDate('payment_date', '<=', $endStr)
            ->sum('fee_cents');

        $glosaCents = (int) InsuranceBatchItem::query()
            ->when($unitId, fn (Builder $q) => $q->whereHas('batch', fn (Builder $bq) => $bq->where('clinic_unit_id', $unitId)))
            ->where('glosa_status', GlosaStatus::Accepted)
            ->whereBetween('updated_at', [$startStr.' 00:00:00', $endStr.' 23:59:59'])
            ->sum('glosa_amount_cents');

        $deductions = [
            'Descontos Comerciais Concedidos' => Money::fromCents($discountCents),
            'Taxas de Operadoras de Cartão / Maquininhas' => Money::fromCents($feeCents),
            'Glosas de Convênios Acatadas' => Money::fromCents($glosaCents),
        ];

        $totalDeductionsCents = $discountCents + $feeCents + $glosaCents;
        $totalDeductions = Money::fromCents($totalDeductionsCents);

        // 3. Receita Operacional Líquida
        $netRevenueCents = max(0, $totalGrossCents - $totalDeductionsCents);
        $netRevenue = Money::fromCents($netRevenueCents);

        // 4. Custos e Despesas Operacionais por Categoria
        $expenseCategories = FinancialCategory::where('type', TransactionType::Expense)->orderBy('order')->get();
        $operatingExpenses = [];
        $totalExpenseCents = 0;

        foreach ($expenseCategories as $cat) {
            $catCents = (int) FinancialTransaction::query()
                ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
                ->where('financial_category_id', $cat->id)
                ->where('type', TransactionType::Expense)
                ->where('is_refund', false)
                ->whereDate('transaction_date', '>=', $startStr)
                ->whereDate('transaction_date', '<=', $endStr)
                ->sum('amount_cents');

            if ($catCents > 0) {
                $operatingExpenses[$cat->name] = Money::fromCents($catCents);
                $totalExpenseCents += $catCents;
            }
        }

        if (empty($operatingExpenses)) {
            $operatingExpenses['Outras Despesas Operacionais'] = Money::zero();
        }

        $totalExpenses = Money::fromCents($totalExpenseCents);

        // 5. Resultado Operacional Líquido
        $operatingResultCents = $netRevenueCents - $totalExpenseCents;
        $operatingResult = Money::fromCents($operatingResultCents);

        $operatingMargin = $netRevenueCents > 0
            ? round(($operatingResultCents / $netRevenueCents) * 100, 1)
            : 0.0;

        return [
            'period_label' => sprintf('%s a %s', $startDate->format('d/m/Y'), $endDate->format('d/m/Y')),
            'gross_revenues' => $grossRevenues,
            'total_gross_revenue' => $totalGrossRevenue,
            'deductions' => $deductions,
            'total_deductions' => $totalDeductions,
            'net_revenue' => $netRevenue,
            'operating_expenses' => $operatingExpenses,
            'total_expenses' => $totalExpenses,
            'operating_result' => $operatingResult,
            'operating_margin' => $operatingMargin,
        ];
    }

    /**
     * Retorna o relatório consolidado de faturamento e repasses por profissional.
     *
     * @return Collection<int, array{
     *     professional_id: int,
     *     name: string,
     *     crm: string|null,
     *     specialty: string|null,
     *     appointments_count: int,
     *     total_billed: Money,
     *     total_commission: Money,
     *     net_clinic_revenue: Money
     * }>
     */
    public function getRevenueByProfessional(Carbon $startDate, Carbon $endDate, ?int $unitId = null): Collection
    {
        $startStr = $startDate->toDateString().' 00:00:00';
        $endStr = $endDate->toDateString().' 23:59:59';

        $professionals = Professional::with('teamMember')
            ->when($unitId, fn (Builder $q) => $q->whereHas('clinicUnits', fn (Builder $uq) => $uq->where('clinic_units.id', $unitId)))
            ->get();

        /** @var Collection<int, array{professional_id: int, name: string, crm: string|null, specialty: string|null, appointments_count: int, total_billed: Money, total_commission: Money, net_clinic_revenue: Money}> $mapped */
        $mapped = $professionals->map(function (Professional $prof) use ($startStr, $endStr, $unitId): array {
            $apptsQuery = Appointment::query()
                ->where('professional_id', $prof->id)
                ->where('status', AppointmentStatus::Completed)
                ->whereBetween('starts_at', [$startStr, $endStr])
                ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId));

            $count = $apptsQuery->count();
            $billedCents = (int) $apptsQuery->sum('final_price_cents');
            $billed = Money::fromCents($billedCents);

            // Comissões do profissional no período
            $commCents = (int) CommissionEntry::query()
                ->where('professional_id', $prof->id)
                ->whereBetween('created_at', [$startStr, $endStr])
                ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
                ->sum('commission_amount_cents');

            $commission = Money::fromCents($commCents);
            $netClinic = $billed->minus($commission);

            return [
                'professional_id' => $prof->id,
                'name' => $prof->teamMember->name ?? "Profissional #{$prof->id}",
                'crm' => $prof->teamMember?->registration_number ? (string) $prof->teamMember->registration_number : null,
                'specialty' => $prof->teamMember?->role_title ? (string) $prof->teamMember->role_title : null,
                'appointments_count' => $count,
                'total_billed' => $billed,
                'total_commission' => $commission,
                'net_clinic_revenue' => $netClinic,
            ];
        });

        return $mapped->filter(fn (array $item): bool => $item['appointments_count'] > 0 || $item['total_billed']->isPositive())->values();
    }

    /**
     * Retorna o relatório consolidado de receita por operadora de convênio (e particular).
     *
     * @return Collection<int, array{
     *     name: string,
     *     is_convenio: bool,
     *     appointments_count: int,
     *     billed_amount: Money,
     *     received_amount: Money,
     *     glosa_amount: Money
     * }>
     */
    public function getRevenueByConvenio(Carbon $startDate, Carbon $endDate, ?int $unitId = null): Collection
    {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $results = collect();

        // 1. Particular
        $particularAppts = Appointment::query()
            ->whereNull('convenio_id')
            ->where('status', AppointmentStatus::Completed)
            ->whereBetween('starts_at', [$startStr.' 00:00:00', $endStr.' 23:59:59'])
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId));

        $partCount = $particularAppts->count();
        $partBilledCents = (int) $particularAppts->sum('final_price_cents');

        $partReceivedCents = (int) Payment::query()
            ->whereHas('receivable', function (Builder $q) use ($unitId) {
                $q->whereNull('convenio_id')
                    ->when($unitId, fn (Builder $rq) => $rq->where('clinic_unit_id', $unitId));
            })
            ->whereDate('payment_date', '>=', $startStr)
            ->whereDate('payment_date', '<=', $endStr)
            ->sum('amount_cents');

        $results->push([
            'name' => 'Particular (Sem Convênio)',
            'is_convenio' => false,
            'appointments_count' => $partCount,
            'billed_amount' => Money::fromCents($partBilledCents),
            'received_amount' => Money::fromCents($partReceivedCents),
            'glosa_amount' => Money::zero(),
        ]);

        // 2. Cada Convênio
        $convenios = Convenio::where('is_active', true)->get();

        foreach ($convenios as $convenio) {
            $cAppts = Appointment::query()
                ->where('convenio_id', $convenio->id)
                ->where('status', AppointmentStatus::Completed)
                ->whereBetween('starts_at', [$startStr.' 00:00:00', $endStr.' 23:59:59'])
                ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId));

            $cCount = $cAppts->count();
            $cBilledCents = (int) $cAppts->sum('final_price_cents');

            $cReceivedCents = (int) Payment::query()
                ->whereHas('receivable', function (Builder $q) use ($convenio, $unitId) {
                    $q->where('convenio_id', $convenio->id)
                        ->when($unitId, fn (Builder $rq) => $rq->where('clinic_unit_id', $unitId));
                })
                ->whereDate('payment_date', '>=', $startStr)
                ->whereDate('payment_date', '<=', $endStr)
                ->sum('amount_cents');

            $cGlosaCents = (int) InsuranceBatchItem::query()
                ->whereHas('batch', function (Builder $q) use ($convenio, $unitId) {
                    $q->where('convenio_id', $convenio->id)
                        ->when($unitId, fn (Builder $bq) => $bq->where('clinic_unit_id', $unitId));
                })
                ->where('glosa_status', GlosaStatus::Accepted)
                ->whereBetween('updated_at', [$startStr.' 00:00:00', $endStr.' 23:59:59'])
                ->sum('glosa_amount_cents');

            if ($cCount > 0 || $cBilledCents > 0 || $cReceivedCents > 0) {
                $results->push([
                    'name' => $convenio->name,
                    'is_convenio' => true,
                    'appointments_count' => $cCount,
                    'billed_amount' => Money::fromCents($cBilledCents),
                    'received_amount' => Money::fromCents($cReceivedCents),
                    'glosa_amount' => Money::fromCents($cGlosaCents),
                ]);
            }
        }

        return $results;
    }
}
