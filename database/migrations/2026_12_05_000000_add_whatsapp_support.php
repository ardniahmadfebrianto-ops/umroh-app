<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
        });

        Schema::table('notification_responses', function (Blueprint $table) {
            $table->string('whatsapp_status', 20)->nullable()->after('response_token');
            $table->timestamp('whatsapp_sent_at')->nullable()->after('whatsapp_status');
        });
    }

    public function down(): void
    {
        Schema::table('notification_responses', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_status', 'whatsapp_sent_at']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
