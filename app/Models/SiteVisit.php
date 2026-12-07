<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'ip_hash',
        'path',
        'method',
        'referer',
        'user_agent',
        'device',
        'visited_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'visited_at' => 'date',
    ];
}
