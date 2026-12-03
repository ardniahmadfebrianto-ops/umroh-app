<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_reminder_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('daily_start_day')->default(7);
            $table->unsignedTinyInteger('daily_end_day')->default(4);
            $table->string('daily_time', 5)->default('09:00');
            $table->unsignedTinyInteger('frequent_start_day')->default(3);
            $table->unsignedTinyInteger('frequent_end_day')->default(1);
            $table->json('frequent_times');
            $table->timestamps();
        });

        DB::table('notification_reminder_settings')->insert([
            'id' => 1,
            'daily_start_day' => 7,
            'daily_end_day' => 4,
            'daily_time' => '09:00',
            'frequent_start_day' => 3,
            'frequent_end_day' => 1,
            'frequent_times' => json_encode(['09:00', '17:00']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_reminder_settings');
    }
};
