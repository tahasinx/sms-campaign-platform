<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dnc_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('phone_number', 20)->index();
            $table->string('reason')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'phone_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dnc_lists');
    }
};

