<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\BenefitLeadStatus;
use App\Enums\ReceivableStatus;
use App\Enums\SubscriptionBillingCycle;
use App\Enums\SubscriptionStatus;
use App\Enums\TransactionType;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\BenefitCardSubscription;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\FinancialCategory;
use App\Models\Receivable;
use App\Models\User;
use App\Support\Money;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BenefitCardSubscriptionService
{
    /**
     * Realiza a adesão do cliente a um plano do cartão de benefícios e emite o primeiro título.
     */
    public function subscribe(
        Client $client,
        BenefitCardPlan $plan,
        ClinicUnit $unit,
        SubscriptionBillingCycle $cycle = SubscriptionBillingCycle::Monthly,
        int $dueDay = 10,
        ?BenefitCardLead $lead = null,
        ?User $user = null
    ): BenefitCardSubscription {
        if ($dueDay < 1 || $dueDay > 28) {
            throw new InvalidArgumentException('O dia de vencimento da mensalidade deve ser entre 1 e 28.');
        }

        return DB::transaction(function () use ($client, $plan, $unit, $cycle, $dueDay, $lead, $user): BenefitCardSubscription {
            $priceDecimal = $cycle === SubscriptionBillingCycle::Annual
                ? ($plan->annual_price ?? ((float) $plan->monthly_price * 12))
                : (float) $plan->monthly_price;

            $priceMoney = Money::fromDecimal($priceDecimal);

            $startsAt = today();
            $renewsAt = $cycle === SubscriptionBillingCycle::Annual
                ? $startsAt->copy()->addYear()
                : $startsAt->copy()->addMonth();

            $subscriptionNumber = sprintf(
                'SUB-U%d-%s-%s',
                $unit->id,
                $startsAt->format('Ym'),
                strtoupper(bin2hex(random_bytes(3)))
            );

            /** @var BenefitCardSubscription $subscription */
            $subscription = BenefitCardSubscription::create([
                'clinic_unit_id' => $unit->id,
                'client_id' => $client->id,
                'benefit_card_plan_id' => $plan->id,
                'benefit_card_lead_id' => $lead?->id,
                'subscription_number' => $subscriptionNumber,
                'billing_cycle' => $cycle,
                'status' => SubscriptionStatus::Active,
                'price_cents' => $priceMoney,
                'due_day' => $dueDay,
                'starts_at' => $startsAt->toDateString(),
                'renews_at' => $renewsAt->toDateString(),
            ]);

            // Categoria de receitas de mensalidade
            $categoryId = FinancialCategory::where('name', 'Mensalidades do Cartão de Benefícios')
                ->where('type', TransactionType::Income)
                ->value('id')
                ?? FinancialCategory::where('type', TransactionType::Income)->value('id');

            // Calcula o primeiro vencimento
            $firstDueDate = Carbon::create($startsAt->year, $startsAt->month, $dueDay);
            if ($firstDueDate->isPast()) {
                $firstDueDate = $firstDueDate->addMonth();
            }

            $competence = $startsAt->format('Y-m');
            $titleNumber = sprintf('MEN-%s-%s', $subscriptionNumber, $competence);

            Receivable::create([
                'clinic_unit_id' => $unit->id,
                'client_id' => $client->id,
                'benefit_card_subscription_id' => $subscription->id,
                'financial_category_id' => $categoryId,
                'title_number' => $titleNumber,
                'description' => sprintf('Mensalidade Cartão de Benefícios (%s) - Competência %s', $plan->title, $startsAt->format('m/Y')),
                'installment_number' => 1,
                'total_installments' => 1,
                'due_date' => $firstDueDate->toDateString(),
                'original_amount_cents' => $priceMoney,
                'discount_cents' => Money::zero(),
                'interest_cents' => Money::zero(),
                'fine_cents' => Money::zero(),
                'final_amount_cents' => $priceMoney,
                'paid_amount_cents' => Money::zero(),
                'balance_cents' => $priceMoney,
                'status' => ReceivableStatus::Open,
                'created_by_user_id' => $user?->id,
                'notes' => "Adesão inicial ao plano {$plan->title} em {$startsAt->format('d/m/Y')}",
            ]);

            if ($lead) {
                $lead->update([
                    'status' => BenefitLeadStatus::Converted,
                ]);
            }

            app(FinancialAuditService::class)->record(
                event: 'subscription.created',
                description: sprintf('Adesão ao Cartão %s (%s) por %s', $subscriptionNumber, $plan->title, $client->name),
                auditable: $subscription,
                after: [
                    'subscription_number' => $subscriptionNumber,
                    'billing_cycle' => $cycle->value,
                    'price_cents' => $priceMoney->cents,
                ],
                clinicUnitId: $unit->id,
                user: $user
            );

            return $subscription->fresh();
        });
    }

    /**
     * Gera de forma idempotente as mensalidades do mês de competência para assinaturas ativas.
     */
    public function generateMonthlyReceivables(?Carbon $referenceDate = null): int
    {
        $ref = $referenceDate ?? today();
        $competence = $ref->format('Y-m');
        $competenceLabel = $ref->format('m/Y');

        $subscriptions = BenefitCardSubscription::query()
            ->whereIn('status', [SubscriptionStatus::Active, SubscriptionStatus::Overdue])
            ->where('billing_cycle', SubscriptionBillingCycle::Monthly)
            ->where('starts_at', '<=', $ref->toDateString())
            ->get();

        $categoryId = FinancialCategory::where('name', 'Mensalidades do Cartão de Benefícios')
            ->where('type', TransactionType::Income)
            ->value('id')
            ?? FinancialCategory::where('type', TransactionType::Income)->value('id');

        $generatedCount = 0;

        foreach ($subscriptions as $sub) {
            $titleNumber = sprintf('MEN-%s-%s', $sub->subscription_number, $competence);

            $alreadyGenerated = Receivable::query()
                ->where('benefit_card_subscription_id', $sub->id)
                ->where('title_number', $titleNumber)
                ->exists();

            if ($alreadyGenerated) {
                continue;
            }

            $dueDate = Carbon::create($ref->year, $ref->month, min($sub->due_day, 28));

            Receivable::create([
                'clinic_unit_id' => $sub->clinic_unit_id,
                'client_id' => $sub->client_id,
                'benefit_card_subscription_id' => $sub->id,
                'financial_category_id' => $categoryId,
                'title_number' => $titleNumber,
                'description' => sprintf('Mensalidade Cartão de Benefícios (%s) - Competência %s', $sub->plan->title, $competenceLabel),
                'installment_number' => 1,
                'total_installments' => 1,
                'due_date' => $dueDate->toDateString(),
                'original_amount_cents' => $sub->price_cents,
                'discount_cents' => Money::zero(),
                'interest_cents' => Money::zero(),
                'fine_cents' => Money::zero(),
                'final_amount_cents' => $sub->price_cents,
                'paid_amount_cents' => Money::zero(),
                'balance_cents' => $sub->price_cents,
                'status' => ReceivableStatus::Open,
                'notes' => "Cobrança mensal recorrente gerada para competência {$competenceLabel}",
            ]);

            $generatedCount++;
        }

        return $generatedCount;
    }

    /**
     * Monitora inadimplência e suspende assinaturas com atrasos superiores aos dias de tolerância.
     */
    public function checkDelinquencyAndSuspend(int $daysOverdueGrace = 15): int
    {
        $today = today();
        $cutoffDate = $today->copy()->subDays($daysOverdueGrace)->toDateString();

        // 1. Identifica assinaturas ativas com títulos vencidos além da tolerância para SUSPENSÃO
        $toSuspend = BenefitCardSubscription::query()
            ->whereIn('status', [SubscriptionStatus::Active, SubscriptionStatus::Overdue])
            ->whereHas('receivables', function ($q) use ($cutoffDate) {
                $q->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial])
                    ->where('due_date', '<', $cutoffDate);
            })
            ->get();

        $suspendedCount = 0;
        foreach ($toSuspend as $sub) {
            $sub->update([
                'status' => SubscriptionStatus::Suspended,
                'suspended_at' => now(),
                'notes' => trim(($sub->notes ? $sub->notes."\n" : '').sprintf('[%s] Assinatura suspensa por inadimplência (> %d dias de atraso).', now()->format('d/m/Y H:i'), $daysOverdueGrace)),
            ]);
            $suspendedCount++;
        }

        // 2. Marca como 'Em Atraso' (Overdue) quem está com título vencido, mas ainda dentro do prazo de carência
        BenefitCardSubscription::query()
            ->where('status', SubscriptionStatus::Active)
            ->whereHas('receivables', function ($q) use ($today, $cutoffDate) {
                $q->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial])
                    ->where('due_date', '<', $today->toDateString())
                    ->where('due_date', '>=', $cutoffDate);
            })
            ->update([
                'status' => SubscriptionStatus::Overdue,
            ]);

        return $suspendedCount;
    }

    /**
     * Reativa a assinatura caso não haja mais mensalidades vencidas em aberto.
     */
    public function checkAndReactivate(BenefitCardSubscription $subscription): BenefitCardSubscription
    {
        $hasOverdue = $subscription->receivables()
            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial])
            ->where('due_date', '<', today()->toDateString())
            ->exists();

        if (! $hasOverdue && in_array($subscription->status, [SubscriptionStatus::Suspended, SubscriptionStatus::Overdue], true)) {
            $subscription->update([
                'status' => SubscriptionStatus::Active,
                'suspended_at' => null,
                'notes' => trim(($subscription->notes ? $subscription->notes."\n" : '').sprintf('[%s] Assinatura reativada após quitação de pendências financeiras.', now()->format('d/m/Y H:i'))),
            ]);
        }

        return $subscription->fresh();
    }

    /**
     * Cancela a assinatura e invalida títulos abertos futuros.
     */
    public function cancel(BenefitCardSubscription $subscription, string $reason, ?User $user = null): BenefitCardSubscription
    {
        return DB::transaction(function () use ($subscription, $reason, $user): BenefitCardSubscription {
            /** @var BenefitCardSubscription $locked */
            $locked = BenefitCardSubscription::where('id', $subscription->id)->lockForUpdate()->firstOrFail();

            if ($locked->isCancelled()) {
                throw new DomainException('Esta assinatura já está cancelada.');
            }

            $locked->update([
                'status' => SubscriptionStatus::Cancelled,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
                'notes' => trim(($locked->notes ? $locked->notes."\n" : '').sprintf('[%s por %s] Cancelamento: %s', now()->format('d/m/Y H:i'), $user->name ?? 'Sistema', $reason)),
            ]);

            // Cancela títulos abertos ainda não vencidos
            $locked->receivables()
                ->where('status', ReceivableStatus::Open)
                ->where('due_date', '>', today()->toDateString())
                ->update([
                    'status' => ReceivableStatus::Cancelled,
                    'cancelled_at' => now(),
                    'cancellation_reason' => "Assinatura cancelada: {$reason}",
                ]);

            app(FinancialAuditService::class)->record(
                event: 'subscription.cancelled',
                description: sprintf('Assinatura %s cancelada: %s', $locked->subscription_number, $reason),
                auditable: $locked,
                after: [
                    'status' => SubscriptionStatus::Cancelled->value,
                    'reason' => $reason,
                ],
                clinicUnitId: $locked->clinic_unit_id,
                user: $user
            );

            return $locked->fresh();
        });
    }
}
