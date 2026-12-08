<?php

namespace Tests\Feature;

use App\Http\Middleware\ApplyBranding;
use App\Http\Middleware\ApplyDomainContext;
use App\Http\Middleware\UseTenantDemoDatabase;
use App\Modules\Stock\StockAccess;
use App\Support\Tenancy\TenantContext;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class SolentStockTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'http://localhost',
            'database.default' => 'stock_test',
            'database.connections.stock_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
        ]);

        $this->withoutMiddleware([ApplyDomainContext::class, ApplyBranding::class, UseTenantDemoDatabase::class]);
        app()->instance('app.tenant_context', TenantContext::local('localhost', ':memory:'));

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('username');
        });
        Schema::create('user_permissions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('permission_id');
        });

        $migration = require database_path('migrations/2026_12_05_000004_create_stock_tables.php');
        $migration->up();
        $supplierMigration = require database_path('migrations/2026_12_08_000001_add_stock_suppliers_and_receipt_references.php');
        $supplierMigration->up();
        DB::table('users')->insert(['id' => 10, 'username' => 'keeper']);
    }

    public function test_lab_staff_need_stock_permission_and_platform_admin_cannot_open_it(): void
    {
        $this->get('/stock')->assertRedirect('/login');
        $user = $this->operator();
        $this->actingAs($user)->get('/stock')->assertForbidden();
        $this->post('/stock/materials', [])->assertForbidden();
        $this->get('/stock/suppliers')->assertForbidden();
        $this->post('/stock/suppliers', ['name' => 'Unauthorized'])->assertForbidden();

        DB::table('user_permissions')->insert(['user_id' => $user->id, 'permission_id' => StockAccess::MANAGE_PERMISSION]);
        $this->assertDatabaseHas('permissions', [
            'id' => StockAccess::MANAGE_PERMISSION, 'name' => 'Manage Stock',
        ]);
        $this->assertTrue(StockAccess::canManage($user));

        $user->is_admin = 1;
        $this->get('http://admin.solentjo.com/stock')->assertNotFound();

        $this->app->instance('app.tenant_demo_active', true);
        $this->get('/stock')->assertNotFound();
    }

    public function test_receipts_and_issues_update_the_balance_once_and_preserve_the_ledger(): void
    {
        $user = $this->operator();
        DB::table('user_permissions')->insert(['user_id' => $user->id, 'permission_id' => StockAccess::MANAGE_PERMISSION]);
        $this->actingAs($user)->post('/stock/materials', ['code' => 'zr-001', 'name' => 'Zirconia disc', 'unit' => 'disc'])
            ->assertRedirect('/stock/materials/1');
        $this->assertDatabaseHas('solent_stock_materials', ['id' => 1, 'code' => 'ZR-001', 'quantity' => 0]);

        $receive = ['type' => 'receive', 'quantity' => '5.250', 'request_id' => (string) Str::uuid()];
        $endpoint = '/stock/materials/1/movements';
        $this->post($endpoint, $receive)->assertRedirect('/stock/materials/1');
        $this->post($endpoint, $receive)->assertRedirect('/stock/materials/1');
        $this->postJson($endpoint, array_replace($receive, ['quantity' => '6']))->assertJsonValidationErrors('quantity');

        $issue = ['type' => 'issue', 'quantity' => '١٫١٢٥', 'request_id' => (string) Str::uuid()];
        $this->post($endpoint, $issue)->assertRedirect('/stock/materials/1');
        $this->postJson($endpoint, ['type' => 'issue', 'quantity' => '5', 'request_id' => (string) Str::uuid()])
            ->assertJsonValidationErrors('quantity');

        $this->assertDatabaseHas('solent_stock_materials', ['id' => 1, 'quantity' => 4125]);
        $this->assertSame(2, DB::table('solent_stock_movements')->count());
        $this->assertDatabaseHas('solent_stock_movements', ['user_id' => 10, 'type' => 'issue', 'quantity' => 1125]);
    }

    public function test_sidebar_shows_stock_while_installation_is_pending(): void
    {
        app('router')->get('/stock-sidebar-preview', function () {
            return view('layouts.navbars.leftsidebar');
        })->middleware('web');

        $user = $this->operator();
        $user->is_admin = 1;
        $this->actingAs($user)->get('/stock-sidebar-preview')
            ->assertOk()->assertSee('href="#sidebarStock"', false)->assertSee('/stock/suppliers');

        $user->is_admin = 0;
        $this->get('/stock-sidebar-preview')
            ->assertOk()->assertDontSee('href="#sidebarStock"', false);

        $user->is_admin = 1;
        Schema::drop('solent_stock_movements');
        $response = $this->get('/stock-sidebar-preview');
        $response->assertOk()
            ->assertSee('<span>' . __('stock.section') . '</span>', false)
            ->assertSee('class="solent-sidebar-disabled-link" aria-disabled="true"', false)
            ->assertDontSee('href="#sidebarStock"', false);
        $this->get('/stock')->assertNotFound();
    }

    public function test_receipt_records_a_supplier_and_shows_it_in_both_movement_histories(): void
    {
        $user = $this->operator();
        DB::table('user_permissions')->insert(['user_id' => $user->id, 'permission_id' => StockAccess::MANAGE_PERMISSION]);
        $this->actingAs($user);
        $this->post('/stock/suppliers', ['name' => 'Dental Supplies', 'phone' => '+962 6 555 0100'])
            ->assertRedirect('/stock/suppliers');
        $this->get('/stock/suppliers')->assertOk()->assertSee('Dental Supplies');
        $this->postJson('/stock/suppliers', ['name' => 'Dental Supplies'])->assertJsonValidationErrors('name');
        $this->post('/stock/materials', ['code' => 'Z-10', 'name' => 'Zirconia disc', 'unit' => 'disc'])
            ->assertRedirect('/stock/materials/1');
        $this->post('/stock/materials', ['code' => 'PX-20', 'name' => 'Second material', 'unit' => 'disc'])
            ->assertRedirect('/stock/materials/2');

        $endpoint = '/stock/materials/1/movements';
        $receipt = [
            'type' => 'receive', 'quantity' => '4.500', 'request_id' => (string) Str::uuid(),
            'stock_supplier_id' => 1, 'receipt_reference' => 'DEL-091',
        ];
        $this->postJson($endpoint, array_replace($receipt, ['stock_supplier_id' => 99]))
            ->assertJsonValidationErrors('stock_supplier_id');
        $this->postJson($endpoint, array_replace($receipt, ['type' => 'issue']))
            ->assertJsonValidationErrors(['stock_supplier_id', 'receipt_reference']);
        $this->post($endpoint, $receipt)->assertRedirect('/stock/materials/1');
        $this->post($endpoint, $receipt)->assertRedirect('/stock/materials/1');
        $this->postJson($endpoint, array_replace($receipt, ['receipt_reference' => 'DEL-092']))
            ->assertJsonValidationErrors('quantity');
        $this->assertSame(1, DB::table('solent_stock_movements')->count());
        $this->assertDatabaseHas('solent_stock_movements', ['id' => 1, 'user_id' => 10]);
        $this->assertDatabaseHas('solent_stock_receipts', ['stock_movement_id' => 1, 'stock_supplier_id' => 1, 'receipt_reference' => 'DEL-091']);
        $this->get('/stock/materials/1')->assertOk()->assertSee('DEL-091')->assertSee('Dental Supplies');
        $this->get('/stock/materials/2')->assertOk()->assertDontSee('DEL-091');
        $this->get('/stock/movements')->assertOk()->assertSee('DEL-091')->assertSee('Dental Supplies');
    }

    public function test_unmigrated_workspace_keeps_basic_stock_and_cannot_submit_supplier_data(): void
    {
        $supplierMigration = require database_path('migrations/2026_12_08_000001_add_stock_suppliers_and_receipt_references.php');
        $supplierMigration->down();
        $user = $this->operator();
        $user->is_admin = 1;
        $this->actingAs($user)->get('/stock/suppliers')->assertNotFound();
        $this->post('/stock/materials', ['code' => 'LEGACY', 'name' => 'Existing material', 'unit' => 'unit'])
            ->assertRedirect('/stock/materials/1');
        $this->get('/stock/materials/1')->assertOk()->assertDontSee('name="receipt_reference"', false);

        $movement = ['type' => 'receive', 'quantity' => '1', 'request_id' => (string) Str::uuid()];
        $this->postJson('/stock/materials/1/movements', $movement + ['receipt_reference' => 'NOT-ENABLED'])
            ->assertJsonValidationErrors('receipt_reference');
        $this->post('/stock/materials/1/movements', $movement)->assertRedirect('/stock/materials/1');
        $this->assertDatabaseHas('solent_stock_materials', ['code' => 'LEGACY', 'quantity' => 1000]);
    }

    private function operator(): User
    {
        $user = new User(['username' => 'keeper', 'is_admin' => 0]);
        $user->id = 10;

        return $user;
    }
}
