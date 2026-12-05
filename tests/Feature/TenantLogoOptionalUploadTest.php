<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Modules\System\Http\Controllers\TenantController;
use App\Support\Tenancy\TenantDatabaseManager;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class TenantLogoOptionalUploadTest extends TestCase
{
    /** @dataProvider uploadChoices */
    public function test_existing_images_are_preserved_unless_their_replacement_is_uploaded(?string $field): void
    {
        $file = tempnam(sys_get_temp_dir(), 'logo-edit-');
        $configuration = ['driver' => 'sqlite', 'database' => $file, 'prefix' => ''];
        config([
            'tenancy.landlord_connection' => 'logo_landlord',
            'database.connections.logo_landlord' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
            'database.connections.logo_target' => $configuration,
        ]);
        Schema::connection('logo_landlord')->create('tenants', function ($table) {
            $table->increments('id'); $table->string('name'); $table->string('uuid');
            $table->string('slug'); $table->string('branding_key'); $table->string('database_name');
            $table->string('status'); $table->text('branding'); $table->timestamps();
        });
        Schema::connection('logo_landlord')->create('tenant_provisioning_events', function ($table) {
            $table->increments('id'); $table->integer('tenant_id'); $table->string('step');
            $table->string('status'); $table->text('message'); $table->text('payload'); $table->timestamps();
        });
        Schema::connection('logo_target')->create('brand_settings', function ($table) {
            $table->increments('id'); $table->string('tenant')->unique(); $table->string('name');
            $table->string('logo_path'); $table->text('extra'); $table->string('primary_color'); $table->timestamps();
        });
        $extra = ['login_logo_path' => 'old-login.png', 'sidebar_mark_path' => 'old-sidebar.png',
            'login_logo_force_white' => false, 'sidebar_logo_force_white' => true, 'theme_colors_enabled' => true];
        DB::connection('logo_target')->table('brand_settings')->insert([
            'tenant' => 'test-logo', 'name' => 'Test Lab', 'logo_path' => 'old-login.png',
            'extra' => json_encode($extra), 'primary_color' => '#123456',
        ]);
        $tenant = Tenant::create(['name' => 'Test Lab', 'uuid' => 'logo-test-' . Str::uuid(),
            'slug' => 'test-logo', 'branding_key' => 'test-logo', 'database_name' => 'isolated-test',
            'status' => 'active', 'branding' => ['logo_path' => 'old-login.png'] + $extra]);
        $tenant->setRelation('primaryDomain', null);
        $directory = public_path('tenants/' . $tenant->uuid . '/branding');
        try {
            $files = $field ? [$field => UploadedFile::fake()->image('replacement.png', 128, 128)] : [];
            $request = Request::create('https://admin.solentjo.com/system/tenants/' . $tenant->id . '/logo', 'PUT',
                ['login_logo_force_white' => 1, 'sidebar_logo_force_white' => 0], [], $files);
            $databases = \Mockery::mock(TenantDatabaseManager::class);
            $databases->shouldReceive('buildTenantConnectionConfig')->once()->andReturn($configuration);
            $response = (new TenantController())->updateLogo($request, $tenant, $databases);
            $this->assertSame(302, $response->getStatusCode());
            $row = DB::connection('logo_target')->table('brand_settings')->first();
            $saved = json_decode($row->extra, true);
            $registry = $tenant->fresh()->branding;
            $this->assertTrue($saved['login_logo_force_white']);
            $this->assertFalse($saved['sidebar_logo_force_white']);
            $this->assertTrue($registry['login_logo_force_white']);
            $this->assertFalse($registry['sidebar_logo_force_white']);
            $this->assertTrue($saved['theme_colors_enabled']);
            $this->assertSame('#123456', $row->primary_color);
            foreach (['login_logo' => 'login_logo_path', 'sidebar_logo' => 'sidebar_mark_path'] as $upload => $key) {
                if ($upload === $field) {
                    $this->assertNotSame($extra[$key], $saved[$key]);
                    $this->assertFileExists(public_path($saved[$key]));
                } else {
                    $this->assertSame($extra[$key], $saved[$key]);
                }
                $this->assertSame($saved[$key], $registry[$key]);
            }
            $this->assertSame($saved['login_logo_path'], $row->logo_path);
        } finally {
            foreach ($files ?? [] as $upload) {
                if (is_resource($upload->tempFile)) fclose($upload->tempFile);
            }
            DB::purge('tenant'); DB::purge('logo_target'); DB::purge('logo_landlord');
            unlink($file);
            if (is_dir($directory)) {
                $this->assertStringStartsWith(realpath(public_path('tenants')) . DIRECTORY_SEPARATOR, realpath($directory));
                foreach (File::files($directory) as $image) {
                    unlink($image->getPathname());
                }
                rmdir($directory);
                rmdir(dirname($directory));
            }
        }
    }

    public function uploadChoices(): array
    {
        return ['checkboxes only' => [null], 'login only' => ['login_logo'], 'sidebar only' => ['sidebar_logo']];
    }
}
