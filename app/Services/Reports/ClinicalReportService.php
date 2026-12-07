<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Professional;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ClinicalReportService
{
    /**
     * Retorna resumo analítico de atendimentos clínicos.
     *
     * @return array{
     *     total: int,
     *     completed_count: int,
     *     completed_rate: float,
     *     confirmed_count: int,
     *     no_show_count: int,
     *     no_show_rate: float,
     *     cancelled_count: int,
     *     cancelled_rate: float,
     *     total_billed: Money,
     *     average_ticket: Money,
     *     by_professional: Collection,
     *     by_bookable_type: Collection,
     *     by_modality: array{particular_count: int, particular_billed: Money, convenio_count: int, convenio_billed: Money}
     * }
     */
    public function getAppointmentsSummary(
        Carbon $startDate,
        Carbon $endDate,
        ?int $unitId = null,
        ?int $professionalId = null,
        ?string $bookableType = null,
        ?int $convenioId = null
    ): array {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $baseQuery = Appointment::query()
            ->whereDate('starts_at', '>=', $startStr)
            ->whereDate('starts_at', '<=', $endStr)
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->when($professionalId, fn (Builder $q) => $q->where('professional_id', $professionalId))
            ->when($bookableType, fn (Builder $q) => $q->where('bookable_type', $bookableType))
            ->when($convenioId, fn (Builder $q) => $q->where('convenio_id', $convenioId));

        $total = (clone $baseQuery)->count();
        $completedCount = (clone $baseQuery)->where('status', AppointmentStatus::Completed)->count();
        $confirmedCount = (clone $baseQuery)->whereIn('status', [AppointmentStatus::Confirmed, AppointmentStatus::Pending])->count();
        $noShowCount = (clone $baseQuery)->where('status', AppointmentStatus::NoShow)->count();
        $cancelledCount = (clone $baseQuery)->where('status', AppointmentStatus::Cancelled)->count();

        $completedRate = $total > 0 ? round(($completedCount / $total) * 100, 1) : 0.0;
        $noShowRate = $total > 0 ? round(($noShowCount / $total) * 100, 1) : 0.0;
        $cancelledRate = $total > 0 ? round(($cancelledCount / $total) * 100, 1) : 0.0;

        $totalBilledCents = (int) (clone $baseQuery)
            ->where('status', AppointmentStatus::Completed)
            ->sum('final_price_cents');
        $totalBilled = Money::fromCents($totalBilledCents);

        $avgTicketCents = $completedCount > 0 ? (int) round($totalBilledCents / $completedCount) : 0;
        $avgTicket = Money::fromCents($avgTicketCents);

        // Agrupamento por Profissional
        $professionals = Professional::query()
            ->with(['teamMember'])
            ->get();

        $byProfessional = collect();
        foreach ($professionals as $prof) {
            $profQuery = (clone $baseQuery)->where('professional_id', $prof->id);
            $profTotal = (clone $profQuery)->count();

            if ($profTotal === 0 && $professionalId !== $prof->id) {
                continue;
            }

            $profCompleted = (clone $profQuery)->where('status', AppointmentStatus::Completed)->count();
            $profNoShow = (clone $profQuery)->where('status', AppointmentStatus::NoShow)->count();
            $profCancelled = (clone $profQuery)->where('status', AppointmentStatus::Cancelled)->count();
            $profBilledCents = (int) (clone $profQuery)->where('status', AppointmentStatus::Completed)->sum('final_price_cents');

            $byProfessional->push([
                'id' => $prof->id,
                'name' => $prof->teamMember?->name ?? 'Profissional #'.$prof->id,
                'crm' => $prof->crm,
                'specialty' => $prof->teamMember?->role_title ?? 'Clínico Geral',
                'total' => $profTotal,
                'completed' => $profCompleted,
                'no_show' => $profNoShow,
                'cancelled' => $profCancelled,
                'billed' => Money::fromCents($profBilledCents),
            ]);
        }

        $byProfessional = $byProfessional->sortByDesc('total')->values();

        // Agrupamento por Tipo de Procedimento
        $types = ['consultation' => 'Consultas', 'exam' => 'Exames', 'combo' => 'Combos / Check-ups', 'dentistry' => 'Odontologia', 'therapy' => 'Terapias'];
        $byBookableType = collect();
        foreach ($types as $key => $label) {
            $typeQuery = (clone $baseQuery)->where('bookable_type', $key);
            $typeCount = (clone $typeQuery)->count();
            $typeBilledCents = (int) (clone $typeQuery)->where('status', AppointmentStatus::Completed)->sum('final_price_cents');

            if ($typeCount > 0) {
                $byBookableType->push([
                    'type' => $key,
                    'label' => $label,
                    'count' => $typeCount,
                    'percentage' => $total > 0 ? round(($typeCount / $total) * 100, 1) : 0.0,
                    'billed' => Money::fromCents($typeBilledCents),
                ]);
            }
        }

        // Agrupamento Particular vs. Convênio
        $particularQuery = (clone $baseQuery)->whereNull('convenio_id');
        $particularCount = (clone $particularQuery)->count();
        $particularBilledCents = (int) (clone $particularQuery)->where('status', AppointmentStatus::Completed)->sum('final_price_cents');

        $convenioQuery = (clone $baseQuery)->whereNotNull('convenio_id');
        $convenioCount = (clone $convenioQuery)->count();
        $convenioBilledCents = (int) (clone $convenioQuery)->where('status', AppointmentStatus::Completed)->sum('final_price_cents');

        return [
            'total' => $total,
            'completed_count' => $completedCount,
            'completed_rate' => $completedRate,
            'confirmed_count' => $confirmedCount,
            'no_show_count' => $noShowCount,
            'no_show_rate' => $noShowRate,
            'cancelled_count' => $cancelledCount,
            'cancelled_rate' => $cancelledRate,
            'total_billed' => $totalBilled,
            'average_ticket' => $avgTicket,
            'by_professional' => $byProfessional,
            'by_bookable_type' => $byBookableType,
            'by_modality' => [
                'particular_count' => $particularCount,
                'particular_billed' => Money::fromCents($particularBilledCents),
                'convenio_count' => $convenioCount,
                'convenio_billed' => Money::fromCents($convenioBilledCents),
            ],
        ];
    }

    /**
     * Retorna indicadores e lista detalhada de No-Show (faltas) e cancelamentos.
     *
     * @return array{
     *     total_scheduled: int,
     *     completed_count: int,
     *     completed_rate: float,
     *     no_show_count: int,
     *     no_show_rate: float,
     *     cancelled_count: int,
     *     cancelled_rate: float,
     *     lost_revenue: Money,
     *     no_shows: Collection
     * }
     */
    public function getNoShowReport(
        Carbon $startDate,
        Carbon $endDate,
        ?int $unitId = null,
        ?int $professionalId = null
    ): array {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $baseQuery = Appointment::query()
            ->whereDate('starts_at', '>=', $startStr)
            ->whereDate('starts_at', '<=', $endStr)
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->when($professionalId, fn (Builder $q) => $q->where('professional_id', $professionalId));

        $totalScheduled = (clone $baseQuery)->count();
        $completedCount = (clone $baseQuery)->where('status', AppointmentStatus::Completed)->count();
        $noShowCount = (clone $baseQuery)->where('status', AppointmentStatus::NoShow)->count();
        $cancelledCount = (clone $baseQuery)->where('status', AppointmentStatus::Cancelled)->count();

        $completedRate = $totalScheduled > 0 ? round(($completedCount / $totalScheduled) * 100, 1) : 0.0;
        $noShowRate = $totalScheduled > 0 ? round(($noShowCount / $totalScheduled) * 100, 1) : 0.0;
        $cancelledRate = $totalScheduled > 0 ? round(($cancelledCount / $totalScheduled) * 100, 1) : 0.0;

        $lostRevenueCents = (int) (clone $baseQuery)
            ->where('status', AppointmentStatus::NoShow)
            ->sum('final_price_cents');
        $lostRevenue = Money::fromCents($lostRevenueCents);

        $noShows = (clone $baseQuery)
            ->where('status', AppointmentStatus::NoShow)
            ->with(['professional.teamMember', 'clinicUnit', 'convenio'])
            ->orderBy('starts_at', 'desc')
            ->get();

        return [
            'total_scheduled' => $totalScheduled,
            'completed_count' => $completedCount,
            'completed_rate' => $completedRate,
            'no_show_count' => $noShowCount,
            'no_show_rate' => $noShowRate,
            'cancelled_count' => $cancelledCount,
            'cancelled_rate' => $cancelledRate,
            'lost_revenue' => $lostRevenue,
            'no_shows' => $noShows,
        ];
    }
}
