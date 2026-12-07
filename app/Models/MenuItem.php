<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    protected $fillable = [
        'menu_id',
        'parent_id',
        'is_group',
        'is_active',
        'system_key',
        'label',
        'url',
        'target',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_group' => 'boolean',
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (MenuItem $item): void {
            if ($item->is_group) {
                // Grupos dropdown nunca podem pertencer a outro grupo (máximo 1 nível)
                $item->parent_id = null;
                $item->url = null;
                $item->target = '_self';
            }

            if ($item->isBenefitCard()) {
                $item->label = SiteSetting::current()->benefit_card_title;
            }
        });
    }

    public function isBenefitCard(): bool
    {
        return $this->system_key === 'cartao' || $this->url === '/cartao-de-beneficios';
    }

    public function getDisplayLabelAttribute(): string
    {
        if ($this->isBenefitCard()) {
            return SiteSetting::current()->benefit_card_title;
        }

        return (string) ($this->label ?? '');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order');
    }
}
