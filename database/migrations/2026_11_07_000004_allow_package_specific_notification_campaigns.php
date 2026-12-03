<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasIndex('notification_campaigns', 'notification_campaign_package_departure_index')) {
            Schema::table('notification_campaigns', function (Blueprint $table) {
                $table->index('package_departure_id', 'notification_campaign_package_departure_index');
            });
        }

        Schema::table('notification_campaigns', function (Blueprint $table) {
            $table->dropUnique('notification_campaign_departure_auto_unique');
            $table->foreignId('automatic_package_departure_id')->nullable()->after('package_departure_id')->constrained('package_departures')->nullOnDelete();
            $table->unique('automatic_package_departure_id', 'notification_automatic_departure_unique');
        });

        DB::table('notification_campaigns')->where('is_automatic', true)->whereNotNull('package_departure_id')->update([
            'automatic_package_departure_id' => DB::raw('package_departure_id'),
        ]);
    }

    public function down(): void
    {
        Schema::table('notification_campaigns', function (Blueprint $table) {
            $table->dropUnique('notification_automatic_departure_unique');
            $table->dropConstrainedForeignId('automatic_package_departure_id');
            $table->dropIndex('notification_campaign_package_departure_index');
            $table->unique(['package_departure_id', 'is_automatic'], 'notification_campaign_departure_auto_unique');
        });
    }
};
