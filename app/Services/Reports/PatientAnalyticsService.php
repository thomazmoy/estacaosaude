<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Enums\SubscriptionBillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\BenefitCardPlan;
use App\Models\BenefitCardSubscription;
use App\Models\Client;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PatientAnalyticsService
{
    /**
     * Retorna a lista de pacientes aniversariantes do mês.
     *
     * @return array{
     *     month: int,
     *     month_name: string,
     *     total_birthdays: int,
     *     clients: Collection
     * }
     */
    public function getBirthdayClientsReport(int $month, ?int $unitId = null): array
    {
        $monthNames = [
            1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
            5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
            9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
        ];

        $clientsQuery = Client::query()
            ->whereNotNull('birth_date')
            ->whereMonth('birth_date', $month);

        if ($unitId) {
            $clientsQuery->whereHas('appointments', fn (Builder $q) => $q->where('clinic_unit_id', $unitId));
        }

        $clients = $clientsQuery->get()
            ->sortBy(fn (Client $c) => (int) $c->birth_date?->format('d'))
            ->values();

        $currentYear = (int) now()->format('Y');

        $formattedClients = $clients->map(function (Client $c) use ($currentYear) {
            $bDate = $c->birth_date;
            $day = $bDate ? (int) $bDate->format('d') : 1;
            $birthYear = $bDate ? (int) $bDate->format('Y') : $currentYear;
            $ageTurning = $currentYear - $birthYear;

            $phoneClean = preg_replace('/\D/', '', (string) $c->phone);
            $whatsappUrl = null;
            if ($phoneClean) {
                if (! str_starts_with($phoneClean, '55')) {
                    $phoneClean = '55'.$phoneClean;
                }
                $firstName = explode(' ', trim($c->name))[0];
                $msg = urlencode("Olá {$firstName}! A equipe da Clínica Base deseja a você um feliz aniversário! Muita saúde, paz e realizações. Conte sempre conosco para cuidar do seu bem-estar! 🎉🎂");
                $whatsappUrl = "https://wa.me/{$phoneClean}?text={$msg}";
            }

            return [
                'id' => $c->id,
                'name' => $c->name,
                'day' => $day,
                'birth_date' => $bDate,
                'age_turning' => $ageTurning,
                'phone' => $c->phone ?: 'Sem telefone',
                'email' => $c->email ?: 'Sem e-mail',
                'neighborhood' => $c->neighborhood ?: '—',
                'city' => $c->city ?: '—',
                'whatsapp_url' => $whatsappUrl,
            ];
        });

        return [
            'month' => $month,
            'month_name' => $monthNames[$month] ?? 'Mês '.$month,
            'total_birthdays' => $clients->count(),
            'clients' => $formattedClients,
        ];
    }

    /**
     * Retorna indicadores e métricas de MRR do Cartão de Benefícios.
     *
     * @return array{
     *     total_active: int,
     *     total_mrr: Money,
     *     new_subscriptions: int,
     *     cancelled_subscriptions: int,
     *     suspended_subscriptions: int,
     *     by_plan: Collection,
     *     subscriptions: Collection
     * }
     */
    public function getBenefitCardMRRReport(
        Carbon $startDate,
        Carbon $endDate,
        ?int $unitId = null
    ): array {
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $activeQuery = BenefitCardSubscription::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->where('status', SubscriptionStatus::Active);

        $totalActive = (clone $activeQuery)->count();

        // Cálculo de MRR (Receita Recorrente Mensal)
        $mrrCents = 0;
        foreach ((clone $activeQuery)->get() as $sub) {
            $price = $sub->price_cents->cents;
            if ($sub->billing_cycle === SubscriptionBillingCycle::Annual) {
                $mrrCents += (int) round($price / 12);
            } else {
                $mrrCents += $price;
            }
        }

        // Novas e canceladas no período
        $newSubs = BenefitCardSubscription::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereDate('starts_at', '>=', $startStr)
            ->whereDate('starts_at', '<=', $endStr)
            ->count();

        $cancelledSubs = BenefitCardSubscription::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereDate('cancelled_at', '>=', $startStr)
            ->whereDate('cancelled_at', '<=', $endStr)
            ->count();

        $suspendedSubs = BenefitCardSubscription::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->where('status', SubscriptionStatus::Suspended)
            ->count();

        // Breakdown por Plano
        $plans = BenefitCardPlan::all();
        $byPlan = collect();

        foreach ($plans as $plan) {
            $planSubs = (clone $activeQuery)->where('benefit_card_plan_id', $plan->id)->get();
            $planMrrCents = 0;
            foreach ($planSubs as $pSub) {
                $p = $pSub->price_cents->cents;
                $planMrrCents += $pSub->billing_cycle === SubscriptionBillingCycle::Annual ? (int) round($p / 12) : $p;
            }

            $byPlan->push([
                'id' => $plan->id,
                'name' => $plan->title ?? $plan->name ?? 'Plano #'.$plan->id,
                'active_count' => $planSubs->count(),
                'mrr' => Money::fromCents($planMrrCents),
                'percentage' => $mrrCents > 0 ? round(($planMrrCents / $mrrCents) * 100, 1) : 0.0,
            ]);
        }

        $byPlan = $byPlan->sortByDesc('mrr')->values();

        $subscriptions = BenefitCardSubscription::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->with(['client', 'plan', 'clinicUnit'])
            ->orderBy('id', 'desc')
            ->limit(100)
            ->get();

        return [
            'total_active' => $totalActive,
            'total_mrr' => Money::fromCents($mrrCents),
            'new_subscriptions' => $newSubs,
            'cancelled_subscriptions' => $cancelledSubs,
            'suspended_subscriptions' => $suspendedSubs,
            'by_plan' => $byPlan,
            'subscriptions' => $subscriptions,
        ];
    }
}
