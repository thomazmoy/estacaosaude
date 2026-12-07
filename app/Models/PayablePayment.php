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
 * @property int $payable_id
 * @property int $cash_account_id
 * @property int $payment_method_id
 * @property Money $amount_cents
 * @property Carbon $payment_date
 * @property string|null $attachment_path
 * @property string|null $notes
 * @property int|null $user_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Payable $payable
 * @property-read CashAccount $cashAccount
 * @property-read PaymentMethod $paymentMethod
 * @property-read User|null $user
 */
class PayablePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payable_id',
        'cash_account_id',
        'payment_method_id',
        'amount_cents',
        'payment_date',
        'attachment_path',
        'notes',
        'user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_cents' => MoneyCast::class,
            'payment_date' => 'date',
        ];
    }

    public function payable(): BelongsTo
    {
        return $this->belongsTo(Payable::class);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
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
