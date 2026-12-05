<?php

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('permissions')) {
            (new PermissionSeeder())->run();
        }

        Schema::create('permission_presets', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->json('permission_ids');
            $table->timestamps();
        });

        $now = now();
        DB::table('permission_presets')->insert([
            ['name' => 'Data Entry', 'permission_ids' => json_encode([100, 103, 109, 8]), 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'View & Reports', 'permission_ids' => json_encode([103, 120, 123]), 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_presets');
    }
};
