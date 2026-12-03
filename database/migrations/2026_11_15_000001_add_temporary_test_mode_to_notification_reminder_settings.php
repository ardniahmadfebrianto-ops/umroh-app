<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_reminder_settings', function (Blueprint $table) {
            $table->boolean('test_mode_enabled')->default(false);
            $table->unsignedTinyInteger('test_interval_minutes')->default(5);
            $table->foreignId('test_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('test_started_at')->nullable();
            $table->timestamp('test_last_sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notification_reminder_settings', function (Blueprint $table) {
            $table->dropForeign(['test_user_id']);
            $table->dropColumn([
                'test_mode_enabled',
                'test_interval_minutes',
                'test_user_id',
                'test_started_at',
                'test_last_sent_at',
            ]);
        });
    }
};
