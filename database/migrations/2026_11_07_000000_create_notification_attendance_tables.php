<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title', 80);
            $table->string('body', 240);
            $table->string('url', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('notification_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('notification_campaigns')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('response', 20)->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            $table->unique(['campaign_id', 'user_id']);
            $table->index(['campaign_id', 'response']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_responses');
        Schema::dropIfExists('notification_campaigns');
    }
};
