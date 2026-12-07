<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BenefitCardPlan extends Model
{
    use HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'monthly_price',
        'annual_price',
        'is_popular',
        'benefits_list',
        'rules_content',
        'order',
        'status',
        'meta_title',
        'meta_description',
        'og_image',
        'noindex',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'annual_price' => 'decimal:2',
            'is_popular' => 'boolean',
            'benefits_list' => 'array',
            'order' => 'integer',
            'status' => PublishStatus::class,
            'noindex' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $plan) {
            if ($plan->is_popular) {
                static::where('id', '!=', $plan->id ?? 0)->update(['is_popular' => false]);
            }
        });
    }

    public function leads(): HasMany
    {
        return $this->hasMany(BenefitCardLead::class, 'plan_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(BenefitCardSubscription::class, 'benefit_card_plan_id');
    }
}
