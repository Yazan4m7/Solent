<?php

namespace Tests\Feature;

use App\Exceptions\Handler;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Tests\TestCase;

class ExceptionMessagingTest extends TestCase
{
    public function test_generic_errors_do_not_claim_features_are_disabled_in_the_demo(): void
    {
        $tenantPage = view('errors.generic', [
            'statusCode' => 500,
            'isDemoRequest' => false,
            'developerMessage' => null,
        ])->render();
        $demoPage = view('errors.generic', [
            'statusCode' => 500,
            'isDemoRequest' => true,
            'developerMessage' => null,
        ])->render();
        $handler = file_get_contents(app_path('Exceptions/Handler.php'));

        $this->assertStringContainsString('Something went wrong. Please try again or return to the previous page.', $tenantPage);
        $this->assertStringNotContainsString('not available in the demo version', $tenantPage);
        $this->assertStringContainsString('Something went wrong. Please try again or return to the previous page.', $demoPage);
        $this->assertStringNotContainsString('not available in the demo version', $demoPage);
        $this->assertStringContainsString('DemoMode::isDemoRequest($request)', $handler);
    }

    public function test_unauthenticated_demo_visitors_are_redirected_to_login(): void
    {
        $request = Request::create('https://demo.solentjo.com/users/new');
        $this->app->instance('request', $request);

        $response = app(Handler::class)->render($request, new AuthenticationException());

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame(route('login'), $response->headers->get('Location'));
    }

    public function test_unauthenticated_json_requests_return_401_instead_of_500(): void
    {
        $request = Request::create('https://demo.solentjo.com/users/edit', 'POST', [], [], [], [
            'HTTP_ACCEPT' => 'application/json',
        ]);

        $response = app(Handler::class)->render($request, new AuthenticationException());

        $this->assertSame(401, $response->getStatusCode());
        $this->assertSame('Unauthenticated.', $response->getData(true)['message']);
    }
}
