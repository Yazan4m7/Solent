<?php

namespace Tests\Feature;

use App\Support\DashboardRegionActivity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardRegionActivityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'map_activity', 'database.connections.map_activity' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        Schema::create('clients', function ($table) {
            $table->increments('id'); $table->string('address'); $table->softDeletes();
        });
        Schema::create('cases', function ($table) {
            $table->increments('id'); $table->integer('doctor_id'); $table->boolean('delivered_to_client')->default(0); $table->softDeletes();
        });
        Schema::create('jobs', function ($table) {
            $table->increments('id'); $table->integer('case_id'); $table->integer('stage'); $table->softDeletes();
        });
    }

    protected function tearDown(): void
    {
        DB::purge('map_activity'); parent::tearDown();
    }

    private function addCase(string $address, array $stages, array $attributes = []): int
    {
        $doctor = DB::table('clients')->insertGetId(['address' => $address]);
        $case = DB::table('cases')->insertGetId($attributes + ['doctor_id' => $doctor, 'delivered_to_client' => 0]);
        foreach ($stages as $stage) DB::table('jobs')->insert(['case_id' => $case, 'stage' => $stage]);
        return $case;
    }

    public function test_active_cases_are_counted_once_per_case_using_english_and_arabic_addresses(): void
    {
        $this->addCase('Sample data - Amman', [1, 6]);
        $this->addCase('عمان - شارع الجامعة', [2]);
        $this->addCase('البلقاء - السلط', [7]);
        $this->addCase('إربد', [3]);
        $rows = collect((new DashboardRegionActivity())->rows())->pluck('value', 'name')->all();
        $this->assertSame(['Amman' => 2, 'Salt' => 1, 'Irbid' => 1], $rows);
        $html = view('partials.jordan-dashboard-map', ['dashboardMetrics' => ['clientCountries' => (new DashboardRegionActivity())->rows()]])->render();
        $this->assertStringContainsString('&quot;name&quot;:&quot;Amman&quot;,&quot;cases&quot;:2', $html);
    }

    public function test_completed_deleted_and_unlocated_cases_do_not_create_fake_map_activity(): void
    {
        $this->addCase('Amman', [-1]);
        $this->addCase('Irbid', [1], ['delivered_to_client' => 1]);
        $this->addCase('Madaba', [1], ['deleted_at' => now()]);
        $this->addCase('Unknown address', [2]);
        $this->addCase('Ammanford', [2]);
        $case = $this->addCase('Zarqa', [1]);
        DB::table('jobs')->where('case_id', $case)->update(['deleted_at' => now()]);
        $this->assertSame([], (new DashboardRegionActivity())->rows());
    }
}
