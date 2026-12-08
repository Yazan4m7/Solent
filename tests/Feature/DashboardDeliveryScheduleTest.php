<?php

namespace Tests\Feature;

use App\Support\DashboardDeliverySchedule;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardDeliveryScheduleTest extends TestCase
{
    public function test_it_counts_cases_once_by_scheduled_date_across_four_calendar_days(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 3)->setTime(14, 0));
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create('clients', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('name');
            $table->softDeletes();
        });
        Schema::create('cases', function (Blueprint $table): void {
            $table->increments('id');
            $table->integer('doctor_id');
            $table->string('initial_delivery_date')->nullable();
            $table->string('actual_delivery_date')->nullable();
            $table->boolean('delivered_to_client')->default(false);
            $table->softDeletes();
        });
        $doctor = DB::table('clients')->insertGetId(['name' => 'Demo Clinic']);
        foreach ([
            ['2026-12-02 23:59:59', false, null, null],
            ['2026-12-03 00:00:00', false, null, null],
            ['2026-12-03 14:00:00', false, null, '2026-12-03 11:00:00'],
            ['2026-12-04T10:00:00', true, '2026-12-03 12:00:00', null],
            ['2026-12-06 23:59:59', false, null, null],
            ['2026-12-07 00:00:00', true, '2026-12-05 15:00:00', null],
            [null, false, null, null],
        ] as [$scheduled, $delivered, $actual, $deleted]) {
            DB::table('cases')->insert([
                'doctor_id' => $doctor,
                'initial_delivery_date' => $scheduled,
                'delivered_to_client' => $delivered,
                'actual_delivery_date' => $actual,
                'deleted_at' => $deleted,
            ]);
        }

        $days = (new DashboardDeliverySchedule())->days();

        $this->assertSame(['2026-12-03', '2026-12-04', '2026-12-05', '2026-12-06'], $days->pluck('date')->all());
        $this->assertSame([1, 0, 0, 1], $days->map(fn ($day) => $day['cases']->count())->all());
        $this->assertSame([0, 1, 0, 0], $days->pluck('delivered')->all());
        $this->assertSame('Demo Clinic', $days->first()['cases']->first()->client->name);
    }
}
