<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property int $receivable_id
 * @property int $cash_account_id
 * @property int|null $cash_register_session_id
 * @property int $payment_method_id
 * @property Money $amount_cents
 * @property Money $fee_cents
 * @property Money $net_amount_cents
 * @property Carbon $payment_date
 * @property PaymentStatus $status
 * @property Carbon|null $refunded_at
 * @property string|null $refund_reason
 * @property int|null $refunded_by_user_id
 * @property int|null $received_by_user_id
 * @property string|null $notes
 * @property ClinicUnit $clinicUnit
 * @property Receivable $receivable
 * @property CashAccount $cashAccount
 * @property CashRegisterSession|null $cashRegisterSession
 * @property PaymentMethod $paymentMethod
 * @property FinancialTransaction|null $financialTransaction
 * @property User|null $refundedByUser
 * @property User|null $receivedByUser
 */
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'receivable_id',
        'cash_account_id',
        'cash_register_session_id',
        'payment_method_id',
        'amount_cents',
        'fee_cents',
        'net_amount_cents',
        'payment_date',
        'status',
        'refunded_at',
        'refund_reason',
        'refunded_by_user_id',
        'received_by_user_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'receivable_id' => 'integer',
            'cash_account_id' => 'integer',
            'payment_method_id' => 'integer',
            'amount_cents' => MoneyCast::class,
            'fee_cents' => MoneyCast::class,
            'net_amount_cents' => MoneyCast::class,
            'payment_date' => 'date',
            'status' => PaymentStatus::class,
            'refunded_at' => 'datetime',
            'refunded_by_user_id' => 'integer',
            'received_by_user_id' => 'integer',
        ];
    }

    public function receivable(): BelongsTo
    {
        return $this->belongsTo(Receivable::class);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function cashRegisterSession(): BelongsTo
    {
        return $this->belongsTo(CashRegisterSession::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function financialTransaction(): HasOne
    {
        return $this->hasOne(FinancialTransaction::class);
    }

    public function refundedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'refunded_by_user_id');
    }

    public function receivedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }

    public function isPaid(): bool
    {
        return $this->status === PaymentStatus::Paid;
    }

    public function isRefunded(): bool
    {
        return $this->status === PaymentStatus::Refunded;
    }
}
