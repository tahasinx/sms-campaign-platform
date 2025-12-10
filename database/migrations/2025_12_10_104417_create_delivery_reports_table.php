<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sms_message_id')->constrained()->onDelete('cascade');
            $table->string('message_sid')->nullable(); // Gateway message SID
            $table->enum('status', ['queued', 'sent', 'delivered', 'failed', 'undelivered', 'read'])->default('queued');
            $table->string('error_code')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('status_updated_at')->nullable();
            $table->json('gateway_response')->nullable(); // Full response from gateway
            $table->timestamps();
            
            $table->index(['sms_message_id', 'status']);
            $table->index('message_sid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_reports');
    }
};
