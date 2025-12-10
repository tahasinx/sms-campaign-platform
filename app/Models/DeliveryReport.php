<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryReport extends Model
{
    protected $fillable = [
        'sms_message_id',
        'message_sid',
        'status',
        'error_code',
        'error_message',
        'status_updated_at',
        'gateway_response',
    ];

    protected $casts = [
        'status_updated_at' => 'datetime',
        'gateway_response' => 'array',
    ];

    public function smsMessage(): BelongsTo
    {
        return $this->belongsTo(SmsMessage::class);
    }
}
