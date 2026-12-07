<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CashMovementType;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $cash_register_session_id
 * @property int $user_id
 * @property CashMovementType $type
 * @property Money $amount_cents
 * @property string $reason
 * @property int|null $financial_transaction_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property CashRegisterSession $session
 * @property User $user
 * @property FinancialTransaction|null $financialTransaction
 */
class CashRegisterMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_register_session_id',
        'user_id',
        'type',
        'amount_cents',
        'reason',
        'financial_transaction_id',
    ];

    protected function casts(): array
    {
        return [
            'cash_register_session_id' => 'integer',
            'user_id' => 'integer',
            'type' => CashMovementType::class,
            'amount_cents' => MoneyCast::class,
            'financial_transaction_id' => 'integer',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CashRegisterSession::class, 'cash_register_session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function financialTransaction(): BelongsTo
    {
        return $this->belongsTo(FinancialTransaction::class);
    }
}
