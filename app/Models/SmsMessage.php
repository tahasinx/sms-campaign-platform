<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SmsMessage extends Model
{
    protected $fillable = [
        'user_id',
        'campaign_id',
        'contact_id',
        'gateway_id',
        'to',
        'message',
        'message_id',
        'status',
        'cost',
        'error_message',
        'sent_at',
        'delivered_at',
    ];

    protected $casts = [
        'cost' => 'decimal:4',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function gateway(): BelongsTo
    {
        return $this->belongsTo(SmsGateway::class);
    }

    public function deliveryReport(): HasOne
    {
        return $this->hasOne(DeliveryReport::class);
    }
}
