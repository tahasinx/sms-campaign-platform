<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SmsGateway extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'account_sid',
        'auth_token',
        'from_number',
        'settings',
        'is_active',
        'is_default',
        'sent_count',
        'total_cost',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'total_cost' => 'decimal:2',
    ];

    protected $hidden = [
        'auth_token',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }
}
