<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('package_departures', 'manasik_date')) {
            Schema::table('package_departures', function (Blueprint $table) {
                $table->date('manasik_date')->nullable()->after('departure_date');
            });
        }

        if (! Schema::hasColumn('notification_campaigns', 'event_type')) {
            Schema::table('notification_campaigns', function (Blueprint $table) {
                $table->string('event_type', 20)->default('departure')->after('automatic_package_departure_id');
            });
        }

        if (! Schema::hasColumn('notification_reminder_runs', 'event_type')) {
            Schema::table('notification_reminder_runs', function (Blueprint $table) {
                $table->string('event_type', 20)->default('departure')->after('package_departure_id');
            });
        }

        // MySQL uses the old unique keys to support these foreign keys. Keep
        // separate indexes in place before replacing the unique constraints.
        if (! Schema::hasIndex('notification_reminder_runs', 'notification_reminder_departure_fk_index')) {
            Schema::table('notification_reminder_runs', function (Blueprint $table) {
                $table->index('package_departure_id', 'notification_reminder_departure_fk_index');
            });
        }
        if (Schema::hasIndex('notification_reminder_runs', 'notification_reminder_departure_slot_unique')) {
            Schema::table('notification_reminder_runs', function (Blueprint $table) {
                $table->dropUnique('notification_reminder_departure_slot_unique');
            });
        }
        if (! Schema::hasIndex('notification_reminder_runs', 'notification_reminder_event_slot_unique')) {
            Schema::table('notification_reminder_runs', function (Blueprint $table) {
                $table->unique(['package_departure_id', 'event_type', 'reminder_date', 'slot'], 'notification_reminder_event_slot_unique');
            });
        }

        if (! Schema::hasIndex('notification_campaigns', 'notification_automatic_departure_fk_index')) {
            Schema::table('notification_campaigns', function (Blueprint $table) {
                $table->index('automatic_package_departure_id', 'notification_automatic_departure_fk_index');
            });
        }
        if (Schema::hasIndex('notification_campaigns', 'notification_automatic_departure_unique')) {
            Schema::table('notification_campaigns', function (Blueprint $table) {
                $table->dropUnique('notification_automatic_departure_unique');
            });
        }
        if (! Schema::hasIndex('notification_campaigns', 'notification_automatic_event_unique')) {
            Schema::table('notification_campaigns', function (Blueprint $table) {
                $table->unique(['automatic_package_departure_id', 'event_type'], 'notification_automatic_event_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::table('notification_campaigns', function (Blueprint $table) {
            $table->dropUnique('notification_automatic_event_unique');
            $table->dropColumn('event_type');
            $table->unique('automatic_package_departure_id', 'notification_automatic_departure_unique');
        });
        Schema::table('notification_reminder_runs', function (Blueprint $table) {
            $table->dropUnique('notification_reminder_event_slot_unique');
            $table->dropColumn('event_type');
            $table->unique(['package_departure_id', 'reminder_date', 'slot'], 'notification_reminder_departure_slot_unique');
        });
        Schema::table('package_departures', function (Blueprint $table) {
            $table->dropColumn('manasik_date');
        });
    }
};
