<?php
// Synthetic presentation fixtures only. No guard bypass or saved business data.
require __DIR__ . '/render-mobile-previews.php';
$tenant = new \App\Models\Tenant([
    'id' => 999999, 'name' => 'Solent layout fixture', 'slug' => 'layout-fixture',
    'uuid' => '00000000-0000-0000-0000-000000000001', 'status' => 'active',
    'database_name' => 'fixture_database', 'currency_code' => 'JOD', 'branding' => [],
]);
$tenant->setRelation('primaryDomain', null);
$tenant->id = 999999;
$tenant->setRelation('domains', collect());
$tenant->setRelation('provisioningEvents', collect());
$fixtureViews = [
    'platform-tenants' => ['system.tenants.index', ['tenants' => new \Illuminate\Pagination\LengthAwarePaginator([$tenant], 1, 15), 'showDisabled' => false]],
    'platform-new-tenant' => ['system.tenants.create', []],
    'platform-tenant' => ['system.tenants.show', ['tenant' => $tenant]],
    'platform-logo' => ['system.tenants.logo', ['tenant' => $tenant, 'currentLoginLogoForceWhite' => false, 'currentSidebarLogoForceWhite' => false, 'currentLoginLogoPath' => config('branding.defaults.login_logo_path'), 'currentSidebarLogoPath' => config('branding.defaults.sidebar_mark_path')]],
    'platform-databases' => ['system.databases.index', ['metadataError' => null, 'phpMyAdminUrl' => '#', 'databaseRows' => [], 'summary' => ['database_count' => 0, 'total_size_bytes' => 0, 'measured_count' => 0, 'missing_count' => 0, 'table_count' => 0, 'unavailable_count' => 0]]],
    'portal-login' => ['portal.login', []],
    'portal-dashboard' => ['portal.dashboard', ['client' => (object) ['name' => 'Layout fixture'], 'balance' => 0, 'invoices' => collect(), 'payments' => collect()]],
    'password-email' => ['auth.passwords.email', []],
    'password-reset' => ['auth.passwords.reset', ['token' => 'layout-fixture-token']],
    'status-maintenance' => ['errors.maintenance', ['retryAfter' => 60]],
    'status-domain' => ['errors.domain-selection', ['reason' => 'unmapped_host', 'requestedHost' => 'layout.solent.test', 'domainOptions' => []]],
    'status-tenant' => ['errors.tenant-status', ['tenantContext' => (object) ['status' => 'disabled']]],
    'status-demo' => ['errors.tenant-demo-unavailable', []],
];
foreach ($fixtureViews as $name => [$view, $data]) {
    try {
        if (str_starts_with($name, 'password-')) {
            \Illuminate\Support\Facades\Auth::logout();
        } else {
            \Illuminate\Support\Facades\Auth::setUser($user);
        }
        $html = view($view, $data + $shared)->render();
        file_put_contents($previewDirectory . '/' . $name . '.html', $html);
        echo $name . " rendered\n";
    } catch (\Throwable $error) {
        echo $name . ': ' . $error->getMessage() . "\n";
        $fixtureFailed = true;
    }
}
exit(empty($fixtureFailed) ? 0 : 1);
