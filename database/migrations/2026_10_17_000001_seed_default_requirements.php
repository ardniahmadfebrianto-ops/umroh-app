<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            'Fotokopi Kartu Keluarga',
            'Pas foto 3x4',
            'Keterangan kesehatan (foto)',
            'Bukti setoran awal (DP)',
        ];

        foreach ($defaults as $index => $label) {
            DB::table('requirements')->updateOrInsert(
                ['label' => $label],
                [
                    'type' => 'file',
                    'is_required' => true,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }

    public function down(): void
    {
        DB::table('requirements')->whereIn('label', [
            'Fotokopi Kartu Keluarga',
            'Pas foto 3x4',
            'Keterangan kesehatan (foto)',
            'Bukti setoran awal (DP)',
        ])->delete();
    }
};
