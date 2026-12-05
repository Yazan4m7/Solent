<?php

namespace Tests\Feature;

use App\Modules\Cases\Http\Controllers\CaseController;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class CaseEditPersistenceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // This suite never uses, migrates, or writes any configured MySQL data.
        config(['database.default' => 'case_edit_test', 'database.connections.case_edit_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        Schema::create('cases', function ($table) {
            $table->increments('id'); $table->string('case_id'); $table->string('patient_name');
            $table->integer('doctor_id'); $table->integer('impression_type')->nullable();
            $table->string('initial_delivery_date')->nullable(); $table->timestamp('actual_delivery_date')->nullable();
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('jobs', function ($table) {
            $table->increments('id'); $table->integer('case_id'); $table->string('unit_num');
            $table->integer('type'); $table->integer('material_id'); $table->integer('doctor_id')->nullable();
            $table->string('style')->nullable(); $table->string('color')->nullable();
            $table->string('abutment')->nullable(); $table->string('implant')->nullable();
            $table->integer('stage')->nullable(); $table->decimal('unit_price', 12, 2)->nullable();
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('clients', function ($table) {
            $table->increments('id'); $table->string('name'); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('materials', function ($table) {
            $table->increments('id'); $table->string('name'); $table->decimal('price', 12, 2);
            $table->integer('teeth_or_jaw')->default(0); $table->timestamps(); $table->softDeletes();
        });
        foreach (['discounts', 'invoices', 'abutments_delivery'] as $name) {
            Schema::create($name, function ($table) {
                $table->increments('id'); $table->integer('case_id'); $table->integer('job_id')->nullable();
                $table->timestamps(); $table->softDeletes();
            });
        }
        DB::table('clients')->insert(['id' => 1, 'name' => 'Fixture doctor']);
        DB::table('materials')->insert(['id' => 1, 'name' => 'Fixture material', 'price' => 30]);
        DB::table('cases')->insert(['id' => 1, 'case_id' => 'DEMO-EDIT-C001', 'patient_name' => 'Before edit', 'doctor_id' => 1]);
        DB::table('jobs')->insert(['id' => 1, 'case_id' => 1, 'unit_num' => '21', 'type' => 1,
            'material_id' => 1, 'style' => 'Layered', 'color' => 'A2', 'stage' => 6]);
        $user = new User(['is_admin' => 1, 'first_name' => 'Fixture', 'last_name' => 'Admin']);
        $user->id = 1;
        $this->be($user);
    }

    private function submit(array $overrides = [])
    {
        $data = array_replace_recursive([
            'id' => 1, 'doctor' => 1, 'patient_name' => 'After edit', 'impression_type' => 1,
            'delivery_date' => '2026-10-30 14:00',
            'repeat' => [1 => ['job_id' => 1, 'units1' => '21', 'jobType1' => 1, 'material_id1' => 1, 'color1' => 'A2']],
            'repeat2' => [1 => ['units' => '', 'jobType' => 1, 'material_id' => 1]],
        ], $overrides);
        $controller = Mockery::mock(CaseController::class)->makePartial();
        $controller->shouldReceive('getDiscount')->andReturn(0);
        $controller->shouldReceive('isCaseFinished')->andReturn(false);
        $controller->shouldReceive('lowestJobStageApplicable')->andReturn(1);
        return Model::withoutEvents(fn () => $controller->edit(Request::create('/case/edit', 'POST', $data)));
    }

    public function test_readonly_case_reference_and_unposted_style_are_preserved(): void
    {
        $this->submit();
        $this->assertSame('DEMO-EDIT-C001', DB::table('cases')->where('id', 1)->value('case_id'));
        $this->assertSame('After edit', DB::table('cases')->where('id', 1)->value('patient_name'));
        $this->assertSame('Layered', DB::table('jobs')->where('id', 1)->value('style'));
        $this->assertSame(1, DB::table('jobs')->count());
    }

    public function test_selected_style_and_nonempty_new_job_are_saved(): void
    {
        $this->submit(['repeat' => [1 => ['style1' => 'Bridge']], 'repeat2' => [1 => ['units' => '11,12', 'style' => 'Bridge']]]);
        $this->assertSame('Bridge', DB::table('jobs')->where('id', 1)->value('style'));
        $this->assertSame(2, DB::table('jobs')->count());
        $this->assertSame('11,12', DB::table('jobs')->where('id', '!=', 1)->value('unit_num'));
    }

    public function test_legacy_complete_reference_fields_remain_supported(): void
    {
        $this->submit(['caseId1' => '240101', 'caseId2' => '12', 'caseId3' => '34', 'caseId4' => '5678']);
        $this->assertSame('2401011234_5678', DB::table('cases')->where('id', 1)->value('case_id'));
    }

    public function test_other_case_job_cannot_be_edited(): void
    {
        DB::table('jobs')->insert(['id' => 99, 'case_id' => 2, 'unit_num' => '11', 'type' => 1,
            'material_id' => 1, 'style' => 'Single', 'color' => 'A1']);
        try {
            $this->submit(['repeat' => [1 => ['job_id' => 99, 'units99' => '22', 'jobType99' => 1, 'material_id99' => 1]]]);
            $this->fail('A job from a different case was accepted.');
        } catch (ModelNotFoundException $exception) {
            $this->assertSame('11', DB::table('jobs')->where('id', 99)->value('unit_num'));
            $this->assertSame('Before edit', DB::table('cases')->where('id', 1)->value('patient_name'));
        }
    }
}
