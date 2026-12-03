<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->date('departure_date');
            $table->integer('quota');
            $table->timestamps();
            $table->unique(['package_id', 'departure_date']);
        });

        $now = now();
        DB::table('packages')->select('id', 'departure_date', 'quota')->orderBy('id')->get()
            ->each(function ($package) use ($now): void {
                DB::table('package_departures')->insert([
                    'package_id' => $package->id,
                    'departure_date' => $package->departure_date,
                    'quota' => $package->quota,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });

        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['departure_date', 'quota']);
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->date('departure_date')->nullable();
            $table->integer('quota')->nullable();
        });

        DB::table('packages')->orderBy('id')->get(['id'])->each(function ($package): void {
            $departure = DB::table('package_departures')
                ->where('package_id', $package->id)
                ->orderBy('departure_date')
                ->first();

            DB::table('packages')->where('id', $package->id)->update([
                'departure_date' => $departure?->departure_date ?? today()->toDateString(),
                'quota' => $departure?->quota ?? 0,
            ]);
        });

        Schema::dropIfExists('package_departures');
    }
};
