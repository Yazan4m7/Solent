<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Modules\System\Http\Controllers\TenantController;
use App\Support\Tenancy\TenantProvisioningService;
use Illuminate\Support\Facades\Route;
use Mockery;
use Tests\TestCase;

class TenantProvisioningCredentialsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
        Route::post('/tenant-credentials-test', [TenantController::class, 'store']);
    }

    /** @dataProvider shortCredentialProvider */
    public function test_creation_form_accepts_short_admin_and_client_credentials(string $username, string $password): void
    {
        $tenant = new Tenant();
        $tenant->id = 99999;
        $service = Mockery::mock(TenantProvisioningService::class);
        $service->shouldReceive('create')->once()->withArgs(function (array $payload, bool $resume) use ($username, $password): bool {
            return $payload['admin_username'] === $username
                && $payload['admin_password'] === $password
                && $payload['client_password'] === $password
                && !$resume;
        })->andReturn($tenant);
        $this->app->instance(TenantProvisioningService::class, $service);

        $this->post('/tenant-credentials-test', $this->payload($username, $password))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('system.tenants.show', $tenant));
    }

    public function shortCredentialProvider(): array
    {
        return [['skillslab', '9090'], ['a', '0']];
    }

    public function test_creation_form_still_requires_credentials(): void
    {
        $service = Mockery::mock(TenantProvisioningService::class);
        $service->shouldNotReceive('create');
        $this->app->instance(TenantProvisioningService::class, $service);

        $this->post('/tenant-credentials-test', $this->payload('', ''))
            ->assertSessionHasErrors(['admin_username', 'admin_password']);

        $this->post('/tenant-credentials-test', array_merge($this->payload('skillslab', '9090'), [
            'client_password' => '',
        ]))->assertSessionHasErrors(['client_password']);
    }

    private function payload(string $username, string $password): array
    {
        return [
            'slug' => 'skillslab',
            'name' => 'Skillslab',
            'domain' => 'skillslab.korviongroup.com',
            'database' => 'skillslab_kordent',
            'currency_code' => 'JOD',
            'admin_name' => 'Skillslab Admin',
            'admin_username' => $username,
            'admin_email' => 'admin@skillslab.test',
            'admin_password' => $password,
            'client_name' => 'Client',
            'client_username' => 'c',
            'client_password' => $password,
        ];
    }
}
