<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'message',
        'status',
        'scheduled_at',
        'started_at',
        'completed_at',
        'total_contacts',
        'sent_count',
        'failed_count',
        'delivered_count',
        'recipient_filters',
        'is_active',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'recipient_filters' => 'array',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function templates(): BelongsToMany
    {
        return $this->belongsToMany(Template::class, 'campaign_template')
            ->withTimestamps();
    }

    public function contactGroups(): BelongsToMany
    {
        return $this->belongsToMany(ContactGroup::class, 'campaign_contact_group')
            ->withTimestamps();
    }

    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    public function getSuccessRateAttribute(): float
    {
        if ($this->total_contacts === 0) {
            return 0;
        }
        return round(($this->delivered_count / $this->total_contacts) * 100, 2);
    }

    public function isReady(): bool
    {
        return $this->templates()->count() > 0 
            && $this->contactGroups()->count() > 0
            && $this->is_active;
    }
}
