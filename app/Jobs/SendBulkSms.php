<?php

namespace App\Jobs;

use App\Models\SmsMessage;
use App\Services\Sms\TwilioService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SendBulkSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public SmsMessage $smsMessage
    ) {}

    public function handle(): void
    {
        try {
            $gateway = $this->smsMessage->gateway;
            
            if (!$gateway || !$gateway->is_active) {
                $this->smsMessage->update([
                    'status' => 'failed',
                    'error_message' => 'SMS Gateway not configured or inactive',
                ]);
                $this->updateCampaignStats('failed');
                return;
            }

            $service = new TwilioService($gateway);
            $success = $service->send($this->smsMessage);

            if ($success) {
                $this->updateCampaignStats('sent');
            } else {
                $this->updateCampaignStats('failed');
            }

        } catch (\Exception $e) {
            Log::error('Bulk SMS job failed', [
                'sms_message_id' => $this->smsMessage->id,
                'error' => $e->getMessage(),
            ]);

            $this->smsMessage->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            
            $this->updateCampaignStats('failed');
        }
    }

    protected function updateCampaignStats(string $status): void
    {
        if (!$this->smsMessage->campaign_id) {
            return;
        }

        $campaign = $this->smsMessage->campaign;
        if (!$campaign) {
            return;
        }

        DB::transaction(function () use ($campaign, $status) {
            if ($status === 'sent') {
                $campaign->increment('sent_count');
            } elseif ($status === 'failed') {
                $campaign->increment('failed_count');
            } elseif ($status === 'delivered') {
                $campaign->increment('delivered_count');
            }

            // Check if campaign is completed
            $totalProcessed = $campaign->sent_count + $campaign->failed_count;
            if ($totalProcessed >= $campaign->total_contacts && $campaign->status === 'running') {
                $campaign->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            }
        });
    }
}
