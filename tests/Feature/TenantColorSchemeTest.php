<?php

namespace Tests\Feature;

use App\Support\Branding\BrandingSettings;
use App\Support\Branding\BrandingTheme;
use App\Support\Branding\Repositories\DatabaseBrandingRepository;
use App\Support\Branding\TenantColorScheme;
use App\Modules\System\Http\Controllers\TenantController;
use App\Models\Tenant;
use App\Support\Tenancy\TenantDatabaseManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class TenantColorSchemeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        foreach (['colors_a', 'colors_b'] as $connection) {
            config(['database.connections.' . $connection => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
            Schema::connection($connection)->create('brand_settings', function ($table) {
                $table->increments('id');
                $table->string('tenant')->unique();
                $table->string('name');
                $table->string('logo_path')->nullable();
                $table->string('favicon_path')->nullable();
                foreach (TenantColorScheme::DEFAULTS as $field => $default) $table->string($field)->nullable();
                $table->text('extra')->nullable();
                $table->text('copy')->nullable();
                $table->timestamps();
            });
            DB::connection($connection)->table('brand_settings')->insert([
                'tenant' => 'lab', 'name' => $connection, 'logo_path' => 'existing-logo.png',
                'extra' => json_encode(['sidebar_mark_path' => 'sidebar.png', 'login_logo_force_white' => true]),
            ]);
        }
        config(['database.default' => 'colors_a']);
    }

    protected function tearDown(): void
    {
        DB::purge('colors_a'); DB::purge('colors_b');
        parent::tearDown();
    }

    public function test_colors_are_saved_only_in_the_selected_database_and_preserve_logos(): void
    {
        $otherBefore = DB::connection('colors_b')->table('brand_settings')->first();
        Cache::put('branding:lab', 'stale');
        Cache::put('branding:other', 'keep');
        $scheme = new TenantColorScheme();
        $scheme->save('colors_a', 'lab', 'Lab', ['enabled' => 1] + TenantColorScheme::DEFAULTS);
        $row = DB::connection('colors_a')->table('brand_settings')->first();
        $this->assertSame('#696355', $row->primary_color);
        $this->assertSame('existing-logo.png', $row->logo_path);
        $this->assertSame('sidebar.png', json_decode($row->extra, true)['sidebar_mark_path']);
        $this->assertTrue(json_decode($row->extra, true)['login_logo_force_white']);
        $this->assertEquals($otherBefore, DB::connection('colors_b')->table('brand_settings')->first());
        $this->assertNull(Cache::get('branding:lab'));
        $this->assertSame('keep', Cache::get('branding:other'));
        $settings = (new DatabaseBrandingRepository())->forTenant('lab');
        $css = (new BrandingTheme())->renderStyleTag($settings);
        $this->assertStringContainsString('html:root', $css);
        $this->assertStringContainsString('--accent: #696355;', $css);
    }

    public function test_disabling_custom_colors_restores_shared_theme_and_remembers_the_palette(): void
    {
        $service = new TenantColorScheme();
        $colors = array_replace(TenantColorScheme::DEFAULTS, ['primary_color' => '#125678']);
        $service->save('colors_a', 'lab', 'Lab', ['enabled' => 0] + $colors);
        $this->assertFalse($service->read('colors_a', 'lab')['enabled']);
        $this->assertSame('#125678', $service->read('colors_a', 'lab')['colors']['primary_color']);
        $css = (new BrandingTheme())->renderStyleTag((new DatabaseBrandingRepository())->forTenant('lab'));
        $this->assertStringNotContainsString('html:root', $css);
        $this->assertStringNotContainsString('--accent:', $css);
        $this->assertStringNotContainsString('--control-border:', $css);
        $this->assertStringNotContainsString('--table-heading-bg:', $css);
        $this->assertStringContainsString('--brand-primary: #125678;', $css);
    }

    public function test_enabled_palette_supplies_workspace_control_and_table_colors(): void
    {
        $settings = BrandingSettings::fromConfig('lab');
        $settings->extra['theme_colors_enabled'] = true;
        $settings->primaryColor = '#1b7203';
        $settings->secondaryColor = '#4b92be';
        $settings->accentColor = '#84c6d7';

        $css = (new BrandingTheme())->renderStyleTag($settings);

        foreach ([
            '--primary-button-start: #1b7203;',
            '--case-modal-header-bg: #0c3301;',
            '--sidebar-hover: #edf4f9;',
            '--sidebar-label: #386e8f;',
            '--sidebar-border: #d7e7f1;',
            '--chart-axis: #9cc3db;',
            '--control-border: #aecee2;',
            '--control-focus: #84c6d7;',
            '--control-inset-shadow: #edf4f9;',
            '--table-heading-bg: #d2e4ef;',
        ] as $declaration) {
            $this->assertStringContainsString($declaration, $css);
        }
    }

    public function test_new_branding_rows_can_be_created_without_uploading_logos(): void
    {
        $service = new TenantColorScheme();
        $service->save('colors_a', 'new-lab', 'New Lab', ['enabled' => 1] + TenantColorScheme::DEFAULTS);
        $this->assertTrue($service->read('colors_a', 'new-lab')['enabled']);
        $this->assertSame(2, DB::connection('colors_a')->table('brand_settings')->count());
    }

    public function test_color_validation_rejects_css_and_markup_payloads_and_missing_values(): void
    {
        foreach (['red', '#123', '#123456; color:red', '</style><script>alert(1)</script>', '', ['#123456']] as $invalid) {
            $input = array_replace(['enabled' => 1] + TenantColorScheme::DEFAULTS, ['primary_color' => $invalid]);
            $this->assertTrue(Validator::make($input, TenantColorScheme::rules())->fails());
        }
        $this->assertTrue(Validator::make(['enabled' => 1] + TenantColorScheme::DEFAULTS, TenantColorScheme::rules())->passes());
    }

    public function test_legacy_tenants_keep_the_shared_theme_and_invalid_stored_colors_cannot_escape_styles(): void
    {
        $settings = BrandingSettings::fromConfig('lab');
        $theme = new BrandingTheme();
        $this->assertStringNotContainsString('--accent:', $theme->renderStyleTag($settings));
        $settings->extra['theme_colors_enabled'] = true;
        $settings->primaryColor = '</style><script>alert(1)</script>';
        $css = $theme->renderStyleTag($settings);
        $this->assertStringNotContainsString('<script>', $css);
        $this->assertStringContainsString('--accent: #696355;', $css);
    }

    public function test_color_routes_require_platform_administration_on_the_admin_host(): void
    {
        foreach (['edit', 'update'] as $action) {
            $route = Route::getRoutes()->getByName('system.tenants.colors.' . $action);
            $this->assertSame('admin.solentjo.com', $route->getDomain());
            $this->assertContains('platform.admin', $route->gatherMiddleware());
            $this->assertContains('auth', $route->gatherMiddleware());
        }
    }

    public function test_editor_can_redisplay_validation_errors_for_non_string_color_input(): void
    {
        $user = new \App\User(['first_name' => 'Admin', 'is_admin' => 1]); $user->id = 99;
        $this->actingAs($user);
        $tenant = new Tenant(['name' => 'Lab', 'slug' => 'lab']); $tenant->id = 42;
        $tenant->setRelation('primaryDomain', null);
        session()->flashInput(['primary_color' => ['invalid']]);
        $html = view('system.tenants.colors', [
            'tenant' => $tenant, 'scheme' => ['enabled' => true, 'colors' => TenantColorScheme::DEFAULTS],
            'errors' => new \Illuminate\Support\ViewErrorBag(),
        ])->render();
        $this->assertStringContainsString('Save color scheme', $html);
        $this->assertStringContainsString('value="#696355"', $html);
    }

    public function test_controller_saves_in_the_selected_tenant_database_without_changing_the_platform_database(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'tenant-colors-');
        $configuration = ['driver' => 'sqlite', 'database' => $file, 'prefix' => ''];
        config(['database.connections.color_target' => $configuration]);
        try {
            Schema::connection('color_target')->create('brand_settings', function ($table) {
                $table->increments('id'); $table->string('tenant')->unique(); $table->string('name');
                foreach (TenantColorScheme::DEFAULTS as $field => $default) $table->string($field);
                $table->text('extra'); $table->timestamps();
            });
            $tenant = new Tenant(['name' => 'Selected Lab', 'slug' => 'selected', 'branding_key' => 'selected', 'database_name' => 'selected_db']);
            $tenant->id = 42; $tenant->setRelation('primaryDomain', null);
            $databases = \Mockery::mock(TenantDatabaseManager::class);
            $databases->shouldReceive('buildTenantConnectionConfig')->once()->andReturn($configuration);
            $request = Request::create('https://admin.solentjo.com/system/tenants/42/colors', 'PUT', ['enabled' => 1] + TenantColorScheme::DEFAULTS);
            $response = (new TenantController())->updateColors($request, $tenant, $databases, new TenantColorScheme());
            $this->assertSame(302, $response->getStatusCode());
            $this->assertStringContainsString('/system/tenants/42/colors', $response->getTargetUrl());
            $this->assertSame('#696355', DB::connection('color_target')->table('brand_settings')->where('tenant', 'selected')->value('primary_color'));
            $this->assertNull(DB::connection('colors_a')->table('brand_settings')->where('tenant', 'lab')->value('primary_color'));
        } finally {
            DB::purge('tenant'); DB::purge('color_target'); unlink($file);
        }
    }
}
