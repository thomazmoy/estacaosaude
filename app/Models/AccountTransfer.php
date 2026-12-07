<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $from_clinic_unit_id
 * @property int $to_clinic_unit_id
 * @property int $from_cash_account_id
 * @property int $to_cash_account_id
 * @property Money $amount_cents
 * @property Carbon $transfer_date
 * @property string $description
 * @property int|null $user_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read ClinicUnit $fromClinicUnit
 * @property-read ClinicUnit $toClinicUnit
 * @property-read CashAccount $fromCashAccount
 * @property-read CashAccount $toCashAccount
 * @property-read User|null $user
 */
class AccountTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_clinic_unit_id',
        'to_clinic_unit_id',
        'from_cash_account_id',
        'to_cash_account_id',
        'amount_cents',
        'transfer_date',
        'description',
        'user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_cents' => MoneyCast::class,
            'transfer_date' => 'date',
        ];
    }

    public function fromClinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class, 'from_clinic_unit_id');
    }

    public function toClinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class, 'to_clinic_unit_id');
    }

    public function fromCashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class, 'from_cash_account_id');
    }

    public function toCashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class, 'to_cash_account_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function financialTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class);
    }
}
