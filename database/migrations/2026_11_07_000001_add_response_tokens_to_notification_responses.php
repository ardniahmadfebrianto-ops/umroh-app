<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_responses', function (Blueprint $table) {
            $table->string('response_token', 64)->nullable()->unique();
        });

        DB::table('notification_responses')->whereNull('response_token')->orderBy('id')->chunkById(100, function ($responses): void {
            foreach ($responses as $response) {
                DB::table('notification_responses')->where('id', $response->id)->update([
                    'response_token' => Str::random(64),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('notification_responses', function (Blueprint $table) {
            $table->dropUnique(['response_token']);
            $table->dropColumn('response_token');
        });
    }
};
