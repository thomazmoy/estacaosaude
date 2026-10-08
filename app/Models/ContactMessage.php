<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'consent_at',
        'consent_text',
        'ip_hash',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }
}
