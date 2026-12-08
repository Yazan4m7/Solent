<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class SolentThemeIntegrationTest extends TestCase
{
    public function test_staff_layout_uses_one_versioned_theme_and_preserves_plugin_hooks(): void
    {
        $user = new User(['name' => 'Theme preview', 'is_admin' => 1]);
        $user->id = 1;
        $this->actingAs($user);

        $html = view('cases.index', [
            'clients' => collect(), 'cases' => collect(),
            'from' => '2026-08-01', 'to' => '2026-08-30',
            'errors' => new ViewErrorBag(),
        ])->render();

        $this->assertSame(1, substr_count($html, 'assets/css/solent-theme.css?id='));
        $this->assertSame(0, substr_count($html, 'assets/css/brand-overrides.css'));
        $this->assertStringContainsString('data-theme-screens=', $html);
        $this->assertStringContainsString('white-content solent-theme', $html);
        $this->assertStringContainsString('class="navbar-toggle solent-mobile-sidebar-toggle"', $html);
        $this->assertStringContainsString('class="solent-sidebar-close"', $html);
        $this->assertStringContainsString('id="casesTable"', $html);
        $this->assertStringContainsString('data-toggle="dropdown"', $html);
        $this->assertStringContainsString('selectpicker', $html);
    }

    public function test_both_login_forms_keep_their_post_destination_csrf_and_credential_fields(): void
    {
        foreach (['auth.login', 'auth.platform-login'] as $view) {
            $html = view($view, ['errors' => new ViewErrorBag()])->render();
            $this->assertSame(1, substr_count($html, 'assets/css/solent-theme.css?id='), $view);
            $this->assertStringContainsString('method="POST"', $html, $view);
            $this->assertStringContainsString('name="_token"', $html, $view);
            $this->assertStringContainsString('name="username"', $html, $view);
            $this->assertStringContainsString('name="password"', $html, $view);
            $this->assertStringContainsString('autocomplete="current-password"', $html, $view);
        }
        $staff = view('auth.login', ['errors' => new ViewErrorBag()])->render();
        $this->assertStringContainsString('id="togglePassword"', $staff);
        $this->assertStringContainsString('aria-controls="password"', $staff);
    }
}
