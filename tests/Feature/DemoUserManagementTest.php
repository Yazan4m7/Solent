<?php

namespace Tests\Feature;

use App\Http\Middleware\ApplyDomainContext;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DemoUserManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Exercise the real routes against an isolated, disposable database.
        config([
            'database.default' => 'demo_users_test',
            'database.connections.demo_users_test' => [
                'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
            ],
            'domain_context.demo.enabled' => true,
            'domain_context.demo.read_only' => false,
        ]);
        $this->withoutMiddleware(ApplyDomainContext::class);

        Schema::create('users', function ($table) {
            $table->increments('id');
            $table->string('username')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('password');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('name_initials')->nullable();
            $table->boolean('is_admin')->default(false);
            $table->boolean('status')->default(true);
            $table->boolean('has_photo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('permissions', function ($table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('user_permissions', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('permission_id');
            $table->timestamps();
        });
        DB::table('permissions')->insert(['id' => 103, 'name' => 'View cases']);

        $this->actingAs(User::create([
            'username' => 'demo-admin', 'first_name' => 'Demo', 'last_name' => 'Admin',
            'password' => Hash::make('secret'), 'is_admin' => true, 'status' => true,
        ]));
    }

    protected function tearDown(): void
    {
        DB::purge('demo_users_test');
        parent::tearDown();
    }

    public function test_demo_admin_can_create_and_edit_a_user_with_permissions(): void
    {
        $this->post('https://demo.solentjo.com/users/new-post', [
            'username' => 'new-technician', 'first_name' => 'New', 'last_name' => 'Technician',
            'password' => 'initial-secret', 'password_confirmation' => 'initial-secret',
            'permission' => [103], 'status_control_present' => 1, 'status' => 'on',
        ])->assertSessionHasNoErrors()->assertRedirect(route('users-index'));

        $user = User::where('username', 'new-technician')->firstOrFail();
        $this->assertTrue(Hash::check('initial-secret', $user->password));
        $this->assertSame(103, (int) $user->permissions()->firstOrFail()->permission_id);

        $this->from('https://demo.solentjo.com/users/edit/' . $user->id)
            ->post('https://demo.solentjo.com/users/edit', [
                'id' => $user->id, 'first_name' => 'Updated', 'last_name' => 'Technician',
                'permission' => [103], 'status' => 'on',
                'password' => 'changed-secret', 'password_confirmation' => 'changed-secret',
            ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame('Updated', $user->fresh()->first_name);
        $this->assertTrue(Hash::check('changed-secret', $user->fresh()->password));
    }

    public function test_demo_admin_sees_users_in_the_sidebar(): void
    {
        $this->get('https://demo.solentjo.com/users/index')
            ->assertOk()->assertSee(route('users-index'), false)->assertSee('sidebarSettings', false);
        $this->get('https://demo.solentjo.com/users/new')->assertOk();
        $this->get('https://demo.solentjo.com/users/edit/' . auth()->id())->assertOk();
    }

    public function test_demo_user_management_still_requires_admin_access(): void
    {
        auth()->user()->is_admin = false;

        $this->get('https://demo.solentjo.com/users/index')->assertForbidden();
        $this->post('https://demo.solentjo.com/users/new-post', [])->assertForbidden();
        $this->post('https://demo.solentjo.com/users/edit', [])->assertForbidden();
    }
}
