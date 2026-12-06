<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_reminder_settings', function (Blueprint $table): void {
            $table->json('package_ids')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notification_reminder_settings', function (Blueprint $table): void {
            $table->dropColumn('package_ids');
        });
    }
};
