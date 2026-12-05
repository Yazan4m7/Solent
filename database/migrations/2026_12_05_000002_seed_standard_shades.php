<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $standard = [
            'A1', 'A2', 'A3', 'A3.5', 'A4', 'B1', 'B2', 'B3', 'B4',
            'C1', 'C2', 'C3', 'C4', 'D2', 'D3', 'D4', 'BL1', 'BL2', 'BL3', 'BL4',
        ];
        $existing = DB::table('colors')->pluck('code')->map(fn ($code) => strtoupper($code))->all();
        $now = now();

        foreach (array_diff($standard, $existing) as $code) {
            DB::table('colors')->insert(['code' => $code, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        // Keep shade records that administrators may have edited or used.
    }
};
