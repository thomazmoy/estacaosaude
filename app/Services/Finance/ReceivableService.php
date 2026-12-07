<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\CashAccountType;
use App\Enums\CashRegisterStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Models\Appointment;
use App\Models\BenefitCardSubscription;
use App\Models\CashAccount;
use App\Models\CashRegisterSession;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\FinancialCategory;
use App\Models\FinancialTransaction;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Models\User;
use App\Support\Money;
use Carbon\Carbon;
use DateTimeInterface;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ReceivableService
{
    /**
     * Gera ou recupera o título a receber de um agendamento concluído (idempotente).
     */
    public function createFromAppointment(Appointment $appointment): ?Receivable
    {
        $existing = Receivable::where('appointment_id', $appointment->id)->first();
        if ($existing && ! str_starts_with((string) $existing->title_number, 'SIN-')) {
            return $existing;
        }

        $unitId = $appointment->clinic_unit_id
            ?? ClinicUnit::where('is_headquarters', true)->value('id')
            ?? ClinicUnit::value('id');

        if (! $unitId) {
            return null;
        }

        $bookable = $appointment->getBookableModel();
        $price = 0.0;
        $copayMoney = Money::zero();

        if ($bookable) {
            $convenioPriceAttr = $bookable->getAttribute('convenio_price');
            $standardPrice = $bookable->getAttribute('price');

            if ($appointment->convenio_id) {
                $billing = app(InsuranceBatchService::class)->calculateAppointmentConvenioBilling($appointment);
                if ($billing && $billing['convenio_price']->isPositive()) {
                    $priceMoney = $billing['convenio_price'];
                    $copayMoney = $billing['copay_price'];
                    $price = (float) $priceMoney->toDecimal();
                } elseif (filled($convenioPriceAttr)) {
                    $price = (float) $convenioPriceAttr;
                    $priceMoney = Money::fromDecimal($price);
                } else {
                    $priceMoney = Money::zero();
                }
            } else {
                $client = $appointment->client;
                $hasActiveCard = $client instanceof Client && $client->hasActiveBenefitCard();
                $cardPriceAttr = $bookable->getAttribute('benefit_card_price');

                if ($hasActiveCard && filled($cardPriceAttr) && (float) $cardPriceAttr > 0) {
                    $price = (float) $cardPriceAttr;
                    $priceMoney = Money::fromDecimal($price);
                } elseif (filled($standardPrice)) {
                    $price = (float) $standardPrice;
                    $priceMoney = Money::fromDecimal($price);
                } else {
                    $priceMoney = Money::zero();
                }
            }
        } else {
            $priceMoney = Money::zero();
        }

        // Atualiza snapshot financeiro no agendamento
        $appointment->forceFill([
            'price_cents' => $priceMoney,
            'final_price_cents' => $priceMoney,
            'payment_status' => PaymentStatus::Pending,
        ])->saveQuietly();

        // Categoria financeira correspondente
        $categoryName = match ($appointment->bookable_type) {
            'consultation' => 'Consultas Médicas',
            'exam' => 'Exames e Diagnósticos',
            'combo' => 'Combos e Check-ups',
            'therapy', 'dentistry' => 'Odontologia e Terapias',
            default => 'Consultas Médicas',
        };

        $categoryId = FinancialCategory::where('name', $categoryName)
            ->where('type', TransactionType::Income)
            ->value('id');

        $titleNumber = $this->generateTitleNumber((int) $unitId, $appointment->starts_at ?? now());

        $description = sprintf(
            'Atendimento #%s - %s (%s)',
            $appointment->verification_code ?: $appointment->id,
            $appointment->bookable_title,
            $appointment->patient_name
        );

        $hasPaidDeposit = $appointment->deposit_status === 'paid' && $appointment->deposit_amount_cents instanceof Money && $appointment->deposit_amount_cents->isPositive();
        $depositMoney = $hasPaidDeposit ? $appointment->deposit_amount_cents : Money::zero();
        $balanceMoney = $priceMoney->minus($depositMoney);
        if ($balanceMoney->isNegative()) {
            $balanceMoney = Money::zero();
        }

        $initialStatus = match (true) {
            $priceMoney->isZero() || $balanceMoney->isZero() => ReceivableStatus::Paid,
            $hasPaidDeposit => ReceivableStatus::Partial,
            default => ReceivableStatus::Open,
        };

        if ($existing && str_starts_with((string) $existing->title_number, 'SIN-')) {
            $existing->update([
                'title_number' => $titleNumber,
                'description' => $description,
                'financial_category_id' => $categoryId,
                'due_date' => ($appointment->starts_at ?? now())->toDateString(),
                'original_amount_cents' => $priceMoney,
                'final_amount_cents' => $priceMoney,
                'paid_amount_cents' => $depositMoney,
                'balance_cents' => $balanceMoney,
                'status' => $initialStatus,
                'paid_at' => $initialStatus === ReceivableStatus::Paid ? now() : null,
            ]);

            $appointment->forceFill([
                'payment_status' => $initialStatus === ReceivableStatus::Paid ? PaymentStatus::Paid : PaymentStatus::Partial,
            ])->saveQuietly();

            return $existing;
        }

        $receivable = Receivable::create([
            'clinic_unit_id' => $unitId,
            'client_id' => $appointment->client_id,
            'appointment_id' => $appointment->id,
            'financial_category_id' => $categoryId,
            'convenio_id' => $appointment->convenio_id,
            'title_number' => $titleNumber,
            'description' => $description,
            'installment_number' => 1,
            'total_installments' => 1,
            'due_date' => ($appointment->starts_at ?? now())->toDateString(),
            'original_amount_cents' => $priceMoney,
            'discount_cents' => Money::zero(),
            'interest_cents' => Money::zero(),
            'fine_cents' => Money::zero(),
            'final_amount_cents' => $priceMoney,
            'paid_amount_cents' => $depositMoney,
            'balance_cents' => $balanceMoney,
            'status' => $initialStatus,
            'paid_at' => $initialStatus === ReceivableStatus::Paid ? now() : null,
        ]);

        if ($hasPaidDeposit && $appointment->deposit_payment_id) {
            Payment::where('id', $appointment->deposit_payment_id)->update([
                'receivable_id' => $receivable->id,
            ]);

            $appointment->forceFill([
                'payment_status' => $initialStatus === ReceivableStatus::Paid ? PaymentStatus::Paid : PaymentStatus::Partial,
            ])->saveQuietly();
        }

        // Se houver coparticipação devida pelo paciente no balcão, gera título avulso correspondente
        if ($copayMoney->isPositive()) {
            $hasCopayRec = Receivable::where('appointment_id', $appointment->id)
                ->whereNull('convenio_id')
                ->where('title_number', 'like', '%-COP')
                ->exists();

            if (! $hasCopayRec) {
                Receivable::create([
                    'clinic_unit_id' => $unitId,
                    'client_id' => $appointment->client_id,
                    'appointment_id' => $appointment->id,
                    'financial_category_id' => $categoryId,
                    'convenio_id' => null, // Cobrança direta ao paciente
                    'title_number' => "{$titleNumber}-COP",
                    'description' => sprintf('Coparticipação no Balcão: %s (%s)', $appointment->bookable_title, $appointment->patient_name),
                    'installment_number' => 1,
                    'total_installments' => 1,
                    'due_date' => ($appointment->starts_at ?? now())->toDateString(),
                    'original_amount_cents' => $copayMoney,
                    'discount_cents' => Money::zero(),
                    'interest_cents' => Money::zero(),
                    'fine_cents' => Money::zero(),
                    'final_amount_cents' => $copayMoney,
                    'paid_amount_cents' => Money::zero(),
                    'balance_cents' => $copayMoney,
                    'status' => ReceivableStatus::Open,
                ]);
            }
        }

        return $receivable;
    }

    /**
     * Concede desconto com motivo e permissão registrada.
     */
    public function applyDiscount(Receivable $receivable, Money $discount, string $reason, ?User $user = null): Receivable
    {
        if ($discount->isNegative()) {
            throw new InvalidArgumentException('O desconto não pode ser negativo.');
        }

        if ($discount->greaterThan($receivable->original_amount_cents)) {
            throw new InvalidArgumentException('O desconto não pode ser maior que o valor original do título.');
        }

        if (! $receivable->paid_amount_cents->isZero()) {
            throw new InvalidArgumentException('Não é possível conceder desconto após o início dos pagamentos.');
        }

        $finalAmount = $receivable->original_amount_cents
            ->minus($discount)
            ->plus($receivable->interest_cents)
            ->plus($receivable->fine_cents);

        $balance = $finalAmount->minus($receivable->paid_amount_cents);

        $beforeDiscountCents = $receivable->discount_cents->cents;
        $beforeFinalCents = $receivable->final_amount_cents->cents;

        $receivable->update([
            'discount_cents' => $discount,
            'discount_reason' => $reason,
            'final_amount_cents' => $finalAmount,
            'balance_cents' => $balance,
            'status' => $balance->isZero() ? ReceivableStatus::Paid : ReceivableStatus::Open,
            'paid_at' => $balance->isZero() ? now() : null,
        ]);

        if ($receivable->appointment) {
            $receivable->appointment->forceFill([
                'discount_cents' => $discount,
                'final_price_cents' => $finalAmount,
                'discount_reason' => $reason,
                'discount_by_user_id' => $user?->id,
                'payment_status' => $balance->isZero() ? PaymentStatus::Paid : PaymentStatus::Pending,
            ])->saveQuietly();
        }

        app(FinancialAuditService::class)->record(
            event: 'receivable.discount_applied',
            description: sprintf('Desconto de %s aplicado ao título %s (%s)', $discount->format(), $receivable->title_number ?: "#{$receivable->id}", $reason),
            auditable: $receivable,
            before: ['discount_cents' => $beforeDiscountCents, 'final_amount_cents' => $beforeFinalCents],
            after: ['discount_cents' => $discount->cents, 'final_amount_cents' => $finalAmount->cents, 'reason' => $reason],
            clinicUnitId: $receivable->clinic_unit_id,
            user: $user
        );

        return $receivable->fresh();
    }

    /**
     * Registra o recebimento (total ou parcial) de um título com trava de concorrência.
     */
    public function receive(
        Receivable $receivable,
        Money $amount,
        CashAccount $account,
        PaymentMethod $method,
        DateTimeInterface|string $paymentDate,
        ?string $notes = null,
        ?User $user = null
    ): Payment {
        if (! $amount->isPositive()) {
            throw new InvalidArgumentException('O valor do recebimento deve ser maior que zero.');
        }

        return DB::transaction(function () use ($receivable, $amount, $account, $method, $paymentDate, $notes, $user): Payment {
            /** @var Receivable $lockedReceivable */
            $lockedReceivable = Receivable::where('id', $receivable->id)->lockForUpdate()->firstOrFail();

            /** @var CashAccount $lockedAccount */
            $lockedAccount = CashAccount::where('id', $account->id)->lockForUpdate()->firstOrFail();

            if ($amount->greaterThan($lockedReceivable->balance_cents)) {
                throw new InvalidArgumentException(sprintf(
                    'Valor informado (%s) excede o saldo pendente do título (%s).',
                    $amount->format(),
                    $lockedReceivable->balance_cents->format()
                ));
            }

            // Se for conta de gaveta/caixa físico (CashDrawer), exige sessão de caixa aberta
            $activeSession = null;
            if ($lockedAccount->type === CashAccountType::CashDrawer) {
                /** @var CashRegisterSession|null $activeSession */
                $activeSession = CashRegisterSession::query()
                    ->where('cash_account_id', $lockedAccount->id)
                    ->where('status', CashRegisterStatus::Open)
                    ->lockForUpdate()
                    ->first();

                if (! $activeSession) {
                    throw new DomainException(sprintf(
                        'A conta física "%s" está com o caixa fechado. Abra uma sessão de caixa antes de registrar recebimentos em dinheiro no balcão.',
                        $lockedAccount->name
                    ));
                }
            } else {
                /** @var CashRegisterSession|null $activeSession */
                $activeSession = CashRegisterSession::query()
                    ->where('cash_account_id', $lockedAccount->id)
                    ->where('status', CashRegisterStatus::Open)
                    ->first();
            }

            // Calcula taxa da operadora e líquido creditado
            $feeAmount = $amount->percentage((float) $method->fee_percentage);
            $netAmount = $amount->minus($feeAmount);

            $date = $paymentDate instanceof DateTimeInterface
                ? Carbon::instance($paymentDate)->toDateString()
                : (string) $paymentDate;

            $payment = Payment::create([
                'clinic_unit_id' => $lockedReceivable->clinic_unit_id,
                'receivable_id' => $lockedReceivable->id,
                'cash_account_id' => $lockedAccount->id,
                'cash_register_session_id' => $activeSession?->id,
                'payment_method_id' => $method->id,
                'amount_cents' => $amount,
                'fee_cents' => $feeAmount,
                'net_amount_cents' => $netAmount,
                'payment_date' => $date,
                'status' => PaymentStatus::Paid,
                'received_by_user_id' => $user?->id,
                'notes' => $notes,
            ]);

            // Atualiza saldos do título
            $newPaid = $lockedReceivable->paid_amount_cents->plus($amount);
            $newBalance = $lockedReceivable->final_amount_cents->minus($newPaid);
            $newStatus = $newBalance->isZero() ? ReceivableStatus::Paid : ReceivableStatus::Partial;

            $lockedReceivable->update([
                'paid_amount_cents' => $newPaid,
                'balance_cents' => $newBalance,
                'status' => $newStatus,
                'paid_at' => $newBalance->isZero() ? now() : null,
            ]);

            // Atualiza saldo em conta
            $lockedAccount->update([
                'current_balance_cents' => $lockedAccount->current_balance_cents->plus($netAmount),
            ]);

            // Registra no Livro-Caixa
            FinancialTransaction::create([
                'clinic_unit_id' => $lockedReceivable->clinic_unit_id,
                'cash_account_id' => $lockedAccount->id,
                'cash_register_session_id' => $activeSession?->id,
                'financial_category_id' => $lockedReceivable->financial_category_id,
                'cost_center_id' => $lockedReceivable->cost_center_id,
                'payment_id' => $payment->id,
                'type' => TransactionType::Income,
                'amount_cents' => $netAmount,
                'transaction_date' => $date,
                'competence_date' => $lockedReceivable->due_date->toDateString(),
                'description' => sprintf(
                    'Recebimento: %s (%s) via %s',
                    $lockedReceivable->description,
                    $lockedReceivable->title_number,
                    $method->name
                ),
                'created_by_user_id' => $user?->id,
            ]);

            // Atualiza sessão de caixa se vinculada
            if ($activeSession) {
                app(CashRegisterService::class)->recordIncomingPayment($activeSession, $payment);
            }

            // Sincroniza agendamento se houver
            if ($lockedReceivable->appointment) {
                $lockedReceivable->appointment->forceFill([
                    'payment_status' => $newStatus === ReceivableStatus::Paid ? PaymentStatus::Paid : PaymentStatus::Partial,
                ])->saveQuietly();
            }

            // Gera lançamento de comissão para o profissional (se aplicável - Regime de Caixa)
            app(CommissionService::class)->createCommissionEntryForPayment($payment);

            // Se o recebimento quitou mensalidade de cartão de benefícios, verifica reativação automática
            if ($lockedReceivable->benefit_card_subscription_id) {
                $sub = BenefitCardSubscription::find($lockedReceivable->benefit_card_subscription_id);
                if ($sub) {
                    app(BenefitCardSubscriptionService::class)->checkAndReactivate($sub);
                }
            }

            app(FinancialAuditService::class)->record(
                event: 'payment.received',
                description: sprintf('Recebimento de %s via %s no título %s', $amount->format(), $method->name, $lockedReceivable->title_number ?: "#{$lockedReceivable->id}"),
                auditable: $payment,
                before: ['receivable_balance_cents' => $lockedReceivable->balance_cents->plus($amount)->cents],
                after: [
                    'amount_cents' => $amount->cents,
                    'fee_cents' => $feeAmount->cents,
                    'net_amount_cents' => $netAmount->cents,
                    'receivable_balance_cents' => $newBalance->cents,
                    'payment_method' => $method->name,
                ],
                clinicUnitId: $lockedReceivable->clinic_unit_id,
                user: $user
            );

            return $payment;
        });
    }

    /**
     * Estorna um recebimento com reversão de saldos e registro de ajuste no livro-caixa.
     */
    public function refund(Payment $payment, string $reason, ?User $user = null): Payment
    {
        if ($payment->isRefunded()) {
            throw new InvalidArgumentException('Este recebimento já foi estornado anteriormente.');
        }

        return DB::transaction(function () use ($payment, $reason, $user): Payment {
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();

            /** @var Receivable $lockedReceivable */
            $lockedReceivable = Receivable::where('id', $lockedPayment->receivable_id)->lockForUpdate()->firstOrFail();

            /** @var CashAccount $lockedAccount */
            $lockedAccount = CashAccount::where('id', $lockedPayment->cash_account_id)->lockForUpdate()->firstOrFail();

            $lockedPayment->update([
                'status' => PaymentStatus::Refunded,
                'refunded_at' => now(),
                'refund_reason' => $reason,
                'refunded_by_user_id' => $user?->id,
            ]);

            // Reverte saldos do título
            $newPaid = $lockedReceivable->paid_amount_cents->minus($lockedPayment->amount_cents);
            $newBalance = $lockedReceivable->final_amount_cents->minus($newPaid);
            $newStatus = $newPaid->isZero() ? ReceivableStatus::Open : ReceivableStatus::Partial;

            $lockedReceivable->update([
                'paid_amount_cents' => $newPaid,
                'balance_cents' => $newBalance,
                'status' => $newStatus,
                'paid_at' => null,
            ]);

            // Reverte saldo da conta caixa
            $lockedAccount->update([
                'current_balance_cents' => $lockedAccount->current_balance_cents->minus($lockedPayment->net_amount_cents),
            ]);

            // Registra saída compensatória no livro-caixa
            FinancialTransaction::create([
                'clinic_unit_id' => $lockedReceivable->clinic_unit_id,
                'cash_account_id' => $lockedAccount->id,
                'cash_register_session_id' => $lockedPayment->cash_register_session_id,
                'financial_category_id' => $lockedReceivable->financial_category_id,
                'cost_center_id' => $lockedReceivable->cost_center_id,
                'payment_id' => $lockedPayment->id,
                'type' => TransactionType::Expense,
                'amount_cents' => $lockedPayment->net_amount_cents,
                'transaction_date' => now()->toDateString(),
                'competence_date' => $lockedReceivable->due_date->toDateString(),
                'description' => sprintf(
                    'Estorno de Recebimento (%s): %s - Motivo: %s',
                    $lockedReceivable->title_number,
                    $lockedReceivable->description,
                    $reason
                ),
                'is_refund' => true,
                'created_by_user_id' => $user?->id,
            ]);

            // Se o pagamento estava vinculado a uma sessão de caixa aberta, registra a saída no caixa
            if ($lockedPayment->cash_register_session_id) {
                /** @var CashRegisterSession|null $paymentSession */
                $paymentSession = CashRegisterSession::query()
                    ->where('id', $lockedPayment->cash_register_session_id)
                    ->lockForUpdate()
                    ->first();

                if ($paymentSession && $paymentSession->isOpen()) {
                    app(CashRegisterService::class)->recordOutgoingRefund($paymentSession, $lockedPayment->amount_cents);
                }
            }

            // Sincroniza agendamento se houver
            if ($lockedReceivable->appointment) {
                $lockedReceivable->appointment->forceFill([
                    'payment_status' => $newPaid->isZero() ? PaymentStatus::Pending : PaymentStatus::Partial,
                ])->saveQuietly();
            }

            // Estorna lançamento de comissão correspondente ao pagamento
            app(CommissionService::class)->reverseCommissionEntryForPayment($lockedPayment, $reason);

            app(FinancialAuditService::class)->record(
                event: 'payment.refunded',
                description: sprintf('Estorno de recebimento de %s no título %s (%s)', $lockedPayment->amount_cents->format(), $lockedReceivable->title_number ?: "#{$lockedReceivable->id}", $reason),
                auditable: $lockedPayment,
                before: ['status' => PaymentStatus::Paid->value],
                after: [
                    'status' => PaymentStatus::Refunded->value,
                    'amount_cents' => $lockedPayment->amount_cents->cents,
                    'reason' => $reason,
                ],
                clinicUnitId: $lockedReceivable->clinic_unit_id,
                user: $user
            );

            return $lockedPayment->fresh();
        });
    }

    /**
     * Divide um título a receber em N parcelas sem perder centavos.
     *
     * @return array<int, Receivable>
     */
    public function createInstallments(Receivable $receivable, int $installments, ?User $user = null): array
    {
        if ($installments < 2) {
            throw new InvalidArgumentException('O parcelamento exige pelo menos 2 parcelas.');
        }

        if (! $receivable->paid_amount_cents->isZero()) {
            throw new InvalidArgumentException('Não é possível parcelar título com pagamentos parciais já registrados.');
        }

        return DB::transaction(function () use ($receivable, $installments, $user): array {
            $parts = $receivable->final_amount_cents->allocate($installments);
            $records = [];
            $baseTitleNumber = $receivable->title_number ?: $this->generateTitleNumber($receivable->clinic_unit_id, $receivable->due_date);

            // Atualiza a primeira parcela aproveitando o registro atual
            $receivable->update([
                'title_number' => "{$baseTitleNumber}/01",
                'installment_number' => 1,
                'total_installments' => $installments,
                'original_amount_cents' => $parts[0],
                'final_amount_cents' => $parts[0],
                'balance_cents' => $parts[0],
            ]);
            $records[] = $receivable->fresh();

            // Gera as demais parcelas mensais consecutivas
            for ($i = 1; $i < $installments; $i++) {
                $instNumber = $i + 1;
                $formattedNumber = str_pad((string) $instNumber, 2, '0', STR_PAD_LEFT);
                $dueDate = $receivable->due_date->copy()->addMonthsNoOverflow($i);

                $records[] = Receivable::create([
                    'clinic_unit_id' => $receivable->clinic_unit_id,
                    'client_id' => $receivable->client_id,
                    'appointment_id' => $receivable->appointment_id,
                    'financial_category_id' => $receivable->financial_category_id,
                    'convenio_id' => $receivable->convenio_id,
                    'cost_center_id' => $receivable->cost_center_id,
                    'title_number' => "{$baseTitleNumber}/{$formattedNumber}",
                    'description' => "{$receivable->description} (Parcela {$instNumber}/{$installments})",
                    'installment_number' => $instNumber,
                    'total_installments' => $installments,
                    'due_date' => $dueDate->toDateString(),
                    'original_amount_cents' => $parts[$i],
                    'discount_cents' => Money::zero(),
                    'interest_cents' => Money::zero(),
                    'fine_cents' => Money::zero(),
                    'final_amount_cents' => $parts[$i],
                    'paid_amount_cents' => Money::zero(),
                    'balance_cents' => $parts[$i],
                    'status' => ReceivableStatus::Open,
                    'created_by_user_id' => $user?->id,
                ]);
            }

            return $records;
        });
    }

    private function generateTitleNumber(int $clinicUnitId, Carbon $date): string
    {
        $yearMonth = $date->format('Ym');
        $random = strtoupper(bin2hex(random_bytes(3)));

        return "REC-U{$clinicUnitId}-{$yearMonth}-{$random}";
    }
}
