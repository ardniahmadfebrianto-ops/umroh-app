<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_campaigns', function (Blueprint $table) {
            $table->foreignId('package_departure_id')->nullable()->after('created_by')->constrained('package_departures')->nullOnDelete();
            $table->boolean('is_automatic')->default(false)->after('url');
            $table->unique(['package_departure_id', 'is_automatic'], 'notification_campaign_departure_auto_unique');
        });

        Schema::create('notification_reminder_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_departure_id')->constrained('package_departures')->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained('notification_campaigns')->cascadeOnDelete();
            $table->date('reminder_date');
            $table->string('slot', 10);
            $table->timestamp('sent_at');
            $table->timestamps();
            $table->unique(['package_departure_id', 'reminder_date', 'slot'], 'notification_reminder_departure_slot_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_reminder_runs');
        Schema::table('notification_campaigns', function (Blueprint $table) {
            $table->dropUnique('notification_campaign_departure_auto_unique');
            $table->dropConstrainedForeignId('package_departure_id');
            $table->dropColumn('is_automatic');
        });
    }
};
