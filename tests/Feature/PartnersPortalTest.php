<?php

namespace Tests\Feature;

use App\client;
use App\Http\Middleware\ApplyBranding;
use App\Http\Middleware\ApplyDomainContext;
use App\Http\Middleware\UseTenantDemoDatabase;
use App\Modules\Portal\Services\PartnersPortalService;
use App\Services\AccountStatementService;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PartnersPortalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // No migrations or writes against configured tenant databases.
        config(['database.default' => 'portal_test', 'database.connections.portal_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ], 'partners_portal.master_password_hash' => '', 'partners_portal.master_requires_admin' => true]);
        $this->withoutMiddleware([ApplyDomainContext::class, ApplyBranding::class, UseTenantDemoDatabase::class]);
        Schema::create('clients', function ($table) {
            $table->increments('id'); $table->string('name'); $table->string('phone')->nullable();
            $table->string('clinic_phone')->nullable(); $table->string('password')->nullable();
            $table->rememberToken(); $table->integer('active')->default(1);
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('cases', function ($table) {
            $table->increments('id'); $table->integer('doctor_id'); $table->string('case_id');
            $table->string('patient_name'); $table->dateTime('initial_delivery_date')->nullable();
            $table->dateTime('actual_delivery_date')->nullable();
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('jobs', function ($table) {
            $table->increments('id'); $table->integer('case_id'); $table->integer('stage')->default(1);
            $table->string('unit_num')->default('11,12'); $table->integer('type')->nullable();
            $table->integer('material_id')->nullable(); $table->integer('abutment')->nullable();
            $table->integer('original_job_id')->nullable(); $table->integer('assignee')->nullable();
            $table->timestamps(); $table->softDeletes();
        });
        foreach (['users', 'job_types', 'materials', 'abutments', 'implants'] as $name) {
            Schema::create($name, function ($table) {
                $table->increments('id'); $table->string('name')->nullable();
                $table->timestamps(); $table->softDeletes();
            });
        }
        Schema::create('abutments_delivery', function ($table) {
            $table->increments('id'); $table->integer('job_id'); $table->integer('implant_id')->nullable();
            $table->integer('abutment_id')->nullable(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('invoices', function ($table) {
            $table->increments('id'); $table->integer('doctor_id'); $table->integer('case_id')->nullable();
            $table->integer('status')->default(1); $table->decimal('amount', 12, 2);
            $table->string('discount_title')->nullable(); $table->dateTime('date_applied');
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('payments', function ($table) {
            $table->increments('id'); $table->integer('doctor_id'); $table->decimal('amount', 12, 2);
            $table->string('notes')->nullable(); $table->string('additional_notes')->nullable();
            $table->timestamps(); $table->softDeletes();
        });
        DB::table('clients')->insert([
            ['id' => 1, 'name' => 'Portal Doctor', 'phone' => '0791234567', 'clinic_phone' => '065551234', 'password' => Hash::make('client-password')],
            ['id' => 2, 'name' => 'Other Doctor', 'phone' => '0797654321', 'clinic_phone' => null, 'password' => Hash::make('other-password')],
        ]);
        DB::table('cases')->insert([
            ['id' => 1, 'doctor_id' => 1, 'case_id' => 'C-001', 'patient_name' => 'Portal Patient', 'initial_delivery_date' => now()->toDateTimeString(), 'actual_delivery_date' => null, 'created_at' => now()->toDateTimeString()],
            ['id' => 2, 'doctor_id' => 2, 'case_id' => 'C-002', 'patient_name' => 'Private Other Patient', 'initial_delivery_date' => now()->toDateTimeString(), 'actual_delivery_date' => null, 'created_at' => now()->toDateTimeString()],
            ['id' => 3, 'doctor_id' => 1, 'case_id' => 'C-003', 'patient_name' => 'Completed Patient', 'initial_delivery_date' => now()->toDateTimeString(), 'actual_delivery_date' => now()->toDateTimeString(), 'created_at' => now()->toDateTimeString()],
        ]);
        DB::table('jobs')->insert(['case_id' => 1, 'stage' => 1]);
    }

    private function login(array $overrides = [])
    {
        return $this->from('/portal/login')->post('/portal/login', array_merge([
            'phone' => '+962 79 123 4567', 'password' => 'client-password',
        ], $overrides));
    }

    public function test_guest_entry_login_and_dashboard_protection(): void
    {
        $this->get('/portal')->assertRedirect(route('portal.login'));
        $this->get('/portal/dashboard')->assertRedirect('/portal/login');
        $this->get('/portal/login?lang=en')->assertOk()->assertSee('name="phone"', false)->assertSee('PARTNER SIGN IN');
        $this->login(['lang' => 'ar'])->assertRedirect(route('portal.dashboard'));
        $this->assertAuthenticatedAs(client::find(1), 'clients');
        $this->get('/portal/login')->assertRedirect(route('portal.dashboard'));
        $this->post('/portal/logout')->assertRedirect(route('portal.login'));
        $this->assertGuest('clients');
    }

    public function test_clinic_phone_login_and_ambiguous_phone_rejection(): void
    {
        $this->login(['phone' => '06 555 1234'])->assertRedirect(route('portal.dashboard'));
        auth('clients')->logoutCurrentDevice();
        DB::table('clients')->where('id', 2)->update(['phone' => '0791234567']);
        $this->login()->assertSessionHasErrors('phone');
        $this->assertGuest('clients');
    }

    public function test_normal_client_can_remember_this_device(): void
    {
        $this->login(['remember' => 1])->assertRedirect(route('portal.dashboard'));
        $this->assertNotEmpty(DB::table('clients')->where('id', 1)->value('remember_token'));
        $this->assertNull(session('partners_master_until'));
    }

    public function test_wrong_password_unknown_and_disabled_clients_are_rejected(): void
    {
        $this->login(['password' => 'incorrect'])->assertSessionHasErrors('phone');
        $this->login(['phone' => '0790000000'])->assertSessionHasErrors('phone');
        DB::table('clients')->where('id', 1)->update(['active' => 0]);
        $this->login()->assertSessionHasErrors('phone');
        $this->assertGuest('clients');
    }

    public function test_master_access_requires_admin_and_expires_without_remembering(): void
    {
        config(['partners_portal.master_password_hash' => Hash::make('test-master')]);
        $this->login(['password' => 'test-master'])->assertSessionHasErrors('phone');
        $admin = (new User())->forceFill(['is_admin' => 1, 'password' => Hash::make('staff-password')]);
        $admin->id = 50;
        $this->actingAs($admin);
        $this->assertTrue((bool) auth('web')->user()->is_admin);
        $this->assertTrue(Hash::check('test-master', config('partners_portal.master_password_hash')));
        $this->assertNotNull(app(PartnersPortalService::class)->findClientByPhone('+962 79 123 4567'));
        $this->login(['password' => 'test-master', 'remember' => 1])->assertSessionHasNoErrors()->assertRedirect(route('portal.dashboard'));
        $this->assertNotNull(session('partners_master_until'));
        $this->assertNull(DB::table('clients')->where('id', 1)->value('remember_token'));
        $this->withSession(['partners_master_until' => now()->subMinute()->timestamp])
            ->get('/portal/dashboard')->assertRedirect('/portal/login');
        $this->assertGuest('clients');
        $this->assertAuthenticatedAs($admin, 'web');
    }

    public function test_master_logout_preserves_staff_and_existing_client_token(): void
    {
        config(['partners_portal.master_password_hash' => Hash::make('test-master')]);
        $admin = (new User())->forceFill(['is_admin' => 1, 'password' => Hash::make('staff-password')]); $admin->id = 50;
        $this->actingAs($admin);
        DB::table('clients')->where('id', 1)->update(['remember_token' => 'existing-token']);
        $this->login(['password' => 'test-master'])->assertSessionHasNoErrors()->assertRedirect(route('portal.dashboard'));
        $this->post('/portal/logout')->assertRedirect(route('portal.login'));
        $this->assertGuest('clients');
        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertSame('existing-token', DB::table('clients')->where('id', 1)->value('remember_token'));
    }

    public function test_statement_totals_include_adjustments_final_seconds_and_only_this_client(): void
    {
        DB::table('invoices')->insert([
            ['doctor_id' => 1, 'case_id' => null, 'amount' => 100, 'discount_title' => 'Opening balance', 'date_applied' => '2026-10-01 12:00:00'],
            ['doctor_id' => 1, 'case_id' => 1, 'amount' => 200, 'discount_title' => null, 'date_applied' => '2026-11-01 23:59:59'],
            ['doctor_id' => 1, 'case_id' => null, 'amount' => -10, 'discount_title' => 'Discount', 'date_applied' => '2026-11-01 12:00:00'],
            ['doctor_id' => 2, 'case_id' => 2, 'amount' => 9999, 'discount_title' => null, 'date_applied' => '2026-11-01 12:00:00'],
        ]);
        DB::table('payments')->insert([
            ['doctor_id' => 1, 'amount' => 20, 'created_at' => '2026-10-01 12:00:00'],
            ['doctor_id' => 1, 'amount' => 50, 'created_at' => '2026-11-01 23:59:59'],
            ['doctor_id' => 2, 'amount' => 8888, 'created_at' => '2026-11-01 12:00:00'],
        ]);
        $data = app(AccountStatementService::class)->buildForClient(client::find(1), ['from' => '2026-11-01', 'to' => '2026-11-01']);
        $this->assertSame(80.0, $data['statementOpeningBalance']);
        $this->assertSame(200.0, $data['statementInvoicesAmount']);
        $this->assertSame(-10.0, $data['statementDiscounts']);
        $this->assertSame(50.0, $data['statementAmountPaid']);
        $this->assertSame(220.0, $data['statementBalanceDue']);
        $data = app(PartnersPortalService::class)->buildDashboardData(client::find(1));
        $this->assertSame([1], $data['inProgressCases']->pluck('id')->all());
        $this->assertSame([3], $data['completedCases']->pluck('id')->all());
        $this->assertSame(220.0, (float) $data['currentBalance']);
        $this->assertCount(2, $data['payments']);
    }

    public function test_dashboard_renders_both_languages_and_validates_date_filters(): void
    {
        DB::table('invoices')->insert([
            ['doctor_id' => 1, 'case_id' => 1, 'amount' => 100, 'discount_title' => null, 'date_applied' => now()->toDateTimeString()],
            ['doctor_id' => 1, 'case_id' => null, 'amount' => -10, 'discount_title' => 'Account adjustment', 'date_applied' => now()->toDateTimeString()],
        ]);
        DB::table('payments')->insert(['doctor_id' => 1, 'amount' => 25, 'notes' => 'Portal payment', 'created_at' => now()->toDateTimeString()]);
        $this->actingAs(client::find(1), 'clients');
        foreach (['ar' => 'rtl', 'en' => 'ltr'] as $locale => $direction) {
            $response = $this->get('/portal/dashboard?lang='.$locale);
            $response->assertOk()->assertSee('dir="'.$direction.'"', false)
                ->assertSee('Portal Patient')->assertSee('Completed Patient')->assertSee('Account adjustment')
                ->assertSee('Portal payment')->assertSee('65.00 JOD')->assertDontSee('Private Other Patient');
            if ($directory = getenv('PORTAL_PREVIEW_DIR')) {
                if (!is_dir($directory)) { mkdir($directory, 0777, true); }
                file_put_contents($directory.'/dashboard-'.$locale.'.html', $response->getContent());
            }
        }
        $this->getJson('/portal/dashboard?from=invalid&to=2026-11-01')->assertStatus(422);
        $this->getJson('/portal/dashboard?from=2026-11-03&to=2026-11-01')->assertStatus(422);
        auth('clients')->logoutCurrentDevice();
        $response = $this->get('/portal/login?lang=en')->assertOk();
        if ($directory = getenv('PORTAL_PREVIEW_DIR')) {
            file_put_contents($directory.'/login-en.html', $response->getContent());
        }
    }
}
