<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Tests\TestCase;

class UiRefreshBehaviorTest extends TestCase
{
    public function test_language_switcher_preserves_filters_after_transport_query_is_removed(): void
    {
        $request = Request::create('http://solent.test/operations-dashboard?_data_context=old-token&view=classic');
        $request->query->remove('_data_context');
        app()->instance('request', $request);
        app()->setLocale('en');

        $html = view('components.language-switcher')->render();
        preg_match('/href="([^"]+)"/', $html, $match);
        $url = html_entity_decode($match[1]);
        parse_str(parse_url($url, PHP_URL_QUERY), $query);

        $this->assertSame('/operations-dashboard', parse_url($url, PHP_URL_PATH));
        $this->assertSame(['view' => 'classic', 'ui_locale' => 'ar'], $query);
        $this->assertSame(1, substr_count($url, '?'));
    }

    public function test_language_switcher_works_when_transport_was_the_only_query_parameter(): void
    {
        $request = Request::create('http://solent.test/home?_data_context=old-token');
        $request->query->remove('_data_context');
        app()->instance('request', $request);
        app()->setLocale('ar');

        $html = view('components.language-switcher')->render();

        $this->assertStringContainsString('href="http://solent.test/home?ui_locale=en"', $html);
        $this->assertStringNotContainsString('old-token', $html);
    }
}
