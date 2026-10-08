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
            'benefits_list' => 'array',
            'order' => 'integer',
            'status' => PublishStatus::class,
            'noindex' => 'boolean',
        ];
    }

    public function leads(): HasMany
    {
        return $this->hasMany(BenefitCardLead::class, 'plan_id');
    }
}
