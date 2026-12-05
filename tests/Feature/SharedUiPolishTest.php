<?php

namespace Tests\Feature;

use Tests\TestCase;

class SharedUiPolishTest extends TestCase
{
    public function test_shared_case_badges_use_one_compact_width_and_monitor_columns_reserve_space(): void
    {
        $css = file_get_contents(resource_path('css/solent/components.css'));

        $this->assertStringContainsString('inline-size: 104px !important;', $css);
        $this->assertStringContainsString('width: 104px !important;', $css);
        $this->assertStringContainsString('body.solent-theme th.solent-case-status-column', $css);
        $theme = \Tests\Support\ThemeSources::read(resource_path('css/solent/components.css'));
        $this->assertStringContainsString('inline-size: 104px !important;', $theme);
        $this->assertStringContainsString('body.solent-theme th.solent-case-status-column', $theme);

        foreach ([
            'screen.blade.php',
            'defaultScreen.blade.php',
            'screenThreeColumns.blade.php',
            'screenFourBoxes1Column.blade.php',
        ] as $view) {
            $markup = \Tests\Support\ThemeSources::read(resource_path("views/generic/{$view}"));

            $this->assertMatchesRegularExpression('/<th class="[^"]*solent-case-status-column[^"]*"[^>]*>.*?Status/s', $markup, $view);
            $this->assertMatchesRegularExpression('/<td class="[^"]*solent-case-status-column[^"]*"/', $markup, $view);
            $this->assertStringContainsString('box-sizing: border-box;', $markup, $view);
            $this->assertStringContainsString('width: 100%;', $markup, $view);
        }
    }
}
