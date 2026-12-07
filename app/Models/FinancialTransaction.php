<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionType;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Database\Factories\FinancialTransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property int $cash_account_id
 * @property int|null $financial_category_id
 * @property int|null $cost_center_id
 * @property int|null $cash_register_session_id
 * @property int|null $payment_id
 * @property int|null $payable_id
 * @property int|null $payable_payment_id
 * @property int|null $account_transfer_id
 * @property TransactionType $type
 * @property Money $amount_cents
 * @property Carbon $transaction_date
 * @property Carbon|null $competence_date
 * @property string $description
 * @property string|null $document_number
 * @property bool $is_reconciled
 * @property bool $is_refund
 * @property int|null $created_by_user_id
 * @property ClinicUnit $clinicUnit
 * @property CashAccount $cashAccount
 * @property CashRegisterSession|null $cashRegisterSession
 * @property FinancialCategory|null $financialCategory
 * @property CostCenter|null $costCenter
 * @property Payment|null $payment
 * @property Payable|null $payable
 * @property PayablePayment|null $payablePayment
 * @property AccountTransfer|null $accountTransfer
 * @property User|null $createdByUser
 */
class FinancialTransaction extends Model
{
    /** @use HasFactory<FinancialTransactionFactory> */
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'cash_account_id',
        'cash_register_session_id',
        'financial_category_id',
        'cost_center_id',
        'payment_id',
        'payable_id',
        'payable_payment_id',
        'account_transfer_id',
        'type',
        'amount_cents',
        'transaction_date',
        'competence_date',
        'description',
        'document_number',
        'is_reconciled',
        'is_refund',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'cash_account_id' => 'integer',
            'financial_category_id' => 'integer',
            'cost_center_id' => 'integer',
            'payment_id' => 'integer',
            'payable_id' => 'integer',
            'payable_payment_id' => 'integer',
            'account_transfer_id' => 'integer',
            'type' => TransactionType::class,
            'amount_cents' => MoneyCast::class,
            'transaction_date' => 'date',
            'competence_date' => 'date',
            'is_reconciled' => 'boolean',
            'is_refund' => 'boolean',
            'created_by_user_id' => 'integer',
        ];
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function cashRegisterSession(): BelongsTo
    {
        return $this->belongsTo(CashRegisterSession::class);
    }

    public function financialCategory(): BelongsTo
    {
        return $this->belongsTo(FinancialCategory::class);
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function payable(): BelongsTo
    {
        return $this->belongsTo(Payable::class);
    }

    public function payablePayment(): BelongsTo
    {
        return $this->belongsTo(PayablePayment::class);
    }

    public function accountTransfer(): BelongsTo
    {
        return $this->belongsTo(AccountTransfer::class);
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
