<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BenefitLeadStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BenefitCardLead extends Model
{
    protected $fillable = [
        'plan_id',
        'name',
        'phone',
        'email',
        'message',
        'status',
        'consent_at',
        'consent_text',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'status' => BenefitLeadStatus::class,
            'consent_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(BenefitCardPlan::class, 'plan_id');
    }
}
