<?php

namespace Tests\Feature;

use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PermissionSeederTest extends TestCase
{
    public function test_seed_adds_the_workflow_catalog_without_overwriting_existing_permissions(): void
    {
        $original = DB::getDefaultConnection();
        config(['database.connections.permission_seed_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        DB::setDefaultConnection('permission_seed_test');
        try {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->softDeletes();
                $table->timestamps();
            });
            DB::table('permissions')->insert(['id' => 1, 'name' => 'Custom design label']);
            (new PermissionSeeder())->run();
            (new PermissionSeeder())->run();

            $this->assertSame(39, DB::table('permissions')->count());
            $this->assertSame('Custom design label', DB::table('permissions')->where('id', 1)->value('name'));
            $this->assertSame('Create a new case', DB::table('permissions')->where('id', 100)->value('name'));
            $this->assertSame('Lock & Unlock Cases', DB::table('permissions')->where('id', 130)->value('name'));
        } finally {
            DB::setDefaultConnection($original);
            DB::purge('permission_seed_test');
        }
    }
}
