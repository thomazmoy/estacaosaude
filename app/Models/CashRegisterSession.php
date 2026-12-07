<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CashRegisterStatus;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property int $cash_account_id
 * @property int $user_id
 * @property int|null $closed_by_user_id
 * @property CashRegisterStatus $status
 * @property Carbon $opened_at
 * @property Carbon|null $closed_at
 * @property Money $opening_balance_cents
 * @property Money $total_in_cents
 * @property Money $total_out_cents
 * @property Money $expected_balance_cents
 * @property Money|null $counted_balance_cents
 * @property Money|null $difference_cents
 * @property string|null $closing_notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property ClinicUnit $clinicUnit
 * @property CashAccount $cashAccount
 * @property User $user
 * @property User|null $closedByUser
 */
class CashRegisterSession extends Model
{
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'cash_account_id',
        'user_id',
        'closed_by_user_id',
        'status',
        'opened_at',
        'closed_at',
        'opening_balance_cents',
        'total_in_cents',
        'total_out_cents',
        'expected_balance_cents',
        'counted_balance_cents',
        'difference_cents',
        'closing_notes',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'cash_account_id' => 'integer',
            'user_id' => 'integer',
            'closed_by_user_id' => 'integer',
            'status' => CashRegisterStatus::class,
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'opening_balance_cents' => MoneyCast::class,
            'total_in_cents' => MoneyCast::class,
            'total_out_cents' => MoneyCast::class,
            'expected_balance_cents' => MoneyCast::class,
            'counted_balance_cents' => MoneyCast::class,
            'difference_cents' => MoneyCast::class,
        ];
    }

    public function clinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function closedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by_user_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(CashRegisterMovement::class, 'cash_register_session_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'cash_register_session_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class, 'cash_register_session_id');
    }

    public function isOpen(): bool
    {
        return $this->status === CashRegisterStatus::Open;
    }

    public function isClosed(): bool
    {
        return $this->status === CashRegisterStatus::Closed;
    }
}
