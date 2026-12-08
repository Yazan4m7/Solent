<?php

namespace Tests\Feature;

use Tests\TestCase;

class CasesMonitorViewTest extends TestCase
{
    public function test_cases_monitor_uses_the_available_blank_layout(): void
    {
        $views = [
            'screen.blade.php',
            'defaultScreen.blade.php',
            'screenFourBoxes1Column.blade.php',
            'screenThreeColumns.blade.php',
        ];

        foreach ($views as $file) {
            $view = \Tests\Support\ThemeSources::read(resource_path('views/generic/' . $file));

            $this->assertStringContainsString("@extends('layout.mainlayout_blank')", $view);
            $this->assertStringNotContainsString("@extends('oldLayout.mainlayout_blank')", $view);
        }
    }

    public function test_cases_monitor_headers_are_rtl_safe_and_localized(): void
    {
        $view = \Tests\Support\ThemeSources::read(resource_path('views/generic/screen.blade.php'));

        $this->assertStringContainsString('class="case-monitor-header"', $view);
        $this->assertStringContainsString('case-monitor-title" dir="auto"', $view);
        $this->assertStringContainsString('overflow-wrap: anywhere;', $view);
        $this->assertStringContainsString('.case-monitor-table.dataTable thead th {', $view);
        $this->assertStringContainsString('padding: 8px 5px !important;', $view);
        $this->assertStringContainsString('white-space: normal !important;', $view);
        $this->assertStringContainsString('overflow: hidden;', $view);
        $this->assertStringContainsString('.dataTables_scrollBody .case-monitor-table.dataTable thead th {', $view);
        $this->assertStringContainsString('height: 0 !important;', $view);
        $this->assertStringContainsString('.case-monitor-date-column { width: 17% !important; }', $view);
        $this->assertStringNotContainsString('style="width:6%;text-align:center"', $view);
        $this->assertStringContainsString("$" . "ui['Doctor'] ?? 'Doctor'", $view);
        $this->assertStringContainsString("$" . "ui['Delivery date'] ?? 'Delivery date'", $view);
        $this->assertStringContainsString("$" . "ui['Status'] ?? 'Status'", $view);
    }

    public function test_cases_monitor_uses_the_application_palette(): void
    {
        $view = \Tests\Support\ThemeSources::read(resource_path('views/generic/screen.blade.php'));

        $this->assertStringContainsString('var(--color-main-bg, var(--surface-subtle))', $view);
        $this->assertStringContainsString('var(--color-primary-teal, var(--accent))', $view);
        $this->assertStringContainsString('var(--color-surface-soft, var(--accent-bg))', $view);
        $this->assertStringContainsString('case-monitor-stage-heading', $view);
        $this->assertStringNotContainsString('portlet-heading bg-info', $view);
    }

    public function test_cases_monitor_badges_match_the_cases_list_status_classes(): void
    {
        $view = \Tests\Support\ThemeSources::read(resource_path('views/generic/screen.blade.php'));

        $this->assertStringContainsString('badge badge-success solent-case-status-badge', $view);
        $this->assertStringContainsString('badge badge-primary solent-case-status-badge', $view);
        $this->assertStringContainsString('badge badge-danger solent-case-status-badge', $view);
        $this->assertStringContainsString('badge badge-warning solent-case-status-badge', $view);
        $this->assertStringContainsString('.case-monitor-card .badge-success', $view);
        $this->assertStringContainsString('background: var(--success) !important;', $view);
        $this->assertStringContainsString('background: var(--danger) !important;', $view);
    }
}
