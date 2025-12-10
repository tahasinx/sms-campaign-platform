<?php

namespace App\Services\Sms;

use Twilio\Rest\Client;
use App\Models\SmsGateway;
use App\Models\SmsMessage;
use Illuminate\Support\Facades\Log;

class TwilioService
{
    protected ?Client $client = null;
    protected ?SmsGateway $gateway = null;

    public function __construct(?SmsGateway $gateway = null)
    {
        if ($gateway) {
            $this->setGateway($gateway);
        }
    }

    public function setGateway(SmsGateway $gateway): self
    {
        $this->gateway = $gateway;
        $this->client = new Client(
            $gateway->account_sid,
            $gateway->auth_token
        );
        return $this;
    }

    public function send(SmsMessage $smsMessage): bool
    {
        if (!$this->client || !$this->gateway) {
            throw new \Exception('SMS Gateway not configured');
        }

        try {
            $message = $this->client->messages->create(
                $smsMessage->to,
                [
                    'from' => $this->gateway->from_number,
                    'body' => $smsMessage->message,
                ]
            );

            $smsMessage->update([
                'message_id' => $message->sid,
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // Update gateway stats
            $this->gateway->increment('sent_count');

            Log::info('SMS sent successfully', [
                'message_id' => $message->sid,
                'to' => $smsMessage->to,
            ]);

            return true;
        } catch (\Exception $e) {
            $smsMessage->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            Log::error('SMS sending failed', [
                'error' => $e->getMessage(),
                'to' => $smsMessage->to,
            ]);

            return false;
        }
    }

    public function getMessageStatus(string $messageSid): ?array
    {
        if (!$this->client) {
            return null;
        }

        try {
            $message = $this->client->messages($messageSid)->fetch();
            
            return [
                'status' => $this->mapStatus($message->status),
                'error_code' => $message->errorCode,
                'error_message' => $message->errorMessage,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch message status', ['error' => $e->getMessage()]);
            return null;
        }
    }

    protected function mapStatus(string $twilioStatus): string
    {
        return match($twilioStatus) {
            'queued', 'sending' => 'pending',
            'sent' => 'sent',
            'delivered' => 'delivered',
            'undelivered', 'failed' => 'failed',
            default => 'pending',
        };
    }
}

