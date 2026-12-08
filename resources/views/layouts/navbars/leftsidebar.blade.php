<div class="sidebar" id="solent-sidebar" aria-label="{{ app()->isLocale('ar') ? 'القائمة الجانبية' : 'Sidebar' }}">
    @php
        $permissions = Cache::get('user' . Auth()->user()->id);
        $isPlatformAdminPage = !empty($platformAdminPage);
        $sidebarBrandName = $brandingName ?? config('branding.defaults.name', 'Solent');
        $sidebarBrandMarkFallback = asset(config('branding.defaults.sidebar_mark_path'));
        $sidebarMarkPath = $brandingSidebarMarkPath ?? config('branding.defaults.sidebar_mark_path');
        $sidebarMarkPath = $sidebarMarkPath === 'images/brands/solent/solent_ui_icon.png' ? 'images/brands/solent/solent-sidebar.svg' : $sidebarMarkPath;
        $sidebarBrandMark = asset($sidebarMarkPath);
        $sidebarUser = Auth()->user();
        $sidebarProfileName = trim(implode(' ', array_filter([
            $sidebarUser->first_name ?? null,
            $sidebarUser->last_name ?? null,
        ])));
        $sidebarProfileName = $sidebarProfileName !== '' ? $sidebarProfileName : ($sidebarUser->name ?? $sidebarUser->email ?? __('User'));
        $sidebarProfileInitials = mb_strtoupper(mb_substr(preg_replace('/\s+/', '', $sidebarProfileName), 0, 2));
        $sidebarProfileInitials = $sidebarProfileInitials !== '' ? $sidebarProfileInitials : 'U';
        $sidebarProfileRole = ($sidebarUser->is_admin ?? false) ? __('Administrator') : __('Regular User');
        $currentRoute = Route::currentRouteName();
        $canAccessSidebar = static function (int $permissionId) use ($permissions, $sidebarUser): bool {
            return (bool) ($sidebarUser->is_admin ?? false)
                || ($permissions && $permissions->contains('permission_id', $permissionId));
        };
        $reportsRoutes = ['num-of-units-report', 'job-types-report', 'QC-report', 'repeats-report', 'materials-report'];
        $billingRoutes = ['invoices-index', 'payments-index'];
        $settingsRoutes = ['material-index', 'job-type-index', 'implants-index', 'tags-index', 'f-causes-index'];
        $reportsExpanded = in_array($currentRoute, $reportsRoutes, true);
        $billingExpanded = in_array($currentRoute, $billingRoutes, true);
        $settingsExpanded = in_array($currentRoute, $settingsRoutes, true) || request()->routeIs('shades.*');
        $showWorkspace = $canAccessSidebar(103)
            || $canAccessSidebar(113)
            || $canAccessSidebar(109)
            || $canAccessSidebar(107);
        $showOverview = $canAccessSidebar(123) || $canAccessSidebar(106);
        $showBilling = $canAccessSidebar(104) || $canAccessSidebar(121);
        $showManagement = $canAccessSidebar(120) || $showBilling || (bool) ($sidebarUser->is_admin ?? false);
        $ui = trans('ui.dom');
    @endphp
    <div class="korvion-sidebar-brand solent-workspace-brand justify-content-center position-relative">
        <a class="korvion-sidebar-logo" href="{{ $isPlatformAdminPage ? route('system.tenants.index') : route('home') }}"
            aria-label="{{ $isPlatformAdminPage ? 'Platform administration' : $sidebarBrandName . ' home' }}">
            @if ($isPlatformAdminPage)
                <strong style="line-height:1.25;" class="su-0c4c804e40">Platform<br>Administration</strong>
            @else
                <img class="korvion-sidebar-logo-full{{ !empty($brandingSidebarLogoForceWhite) ? ' korvion-sidebar-logo-full--white' : '' }}{{ str_contains($sidebarBrandMark, 'images/brands/solent/') ? ' korvion-sidebar-logo-full--solent' : '' }}" src="{{ $sidebarBrandMark }}" alt="{{ $sidebarBrandName }} sidebar logo" onerror="this.onerror=null;this.src='{{ $sidebarBrandMarkFallback }}';">
            @endif
        </a>
        <button type="button" class="solent-sidebar-close position-absolute" aria-label="{{ $ui['Close menu'] ?? 'Close menu' }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
        </button>
    </div>
    <div class="sidebar-wrapper">
        @if ($isPlatformAdminPage)
            <ul class="nav solent-sidebar-nav">
                <li class="solent-sidebar-section-label"><span>Platform</span></li>
                <li class="{{ str_starts_with((string) $currentRoute, 'system.tenants.') ? 'active' : '' }}">
                    <a href="{{ route('system.tenants.index') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'users'])</span>
                        <span class="solent-sidebar-link-copy"><span>Tenants</span></span>
                    </a>
                </li>
                <li class="{{ str_starts_with((string) $currentRoute, 'system.databases.') ? 'active' : '' }}">
                    <a href="{{ route('system.databases.index') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'database'])</span>
                        <span class="solent-sidebar-link-copy"><span>Databases</span></span>
                    </a>
                </li>
            </ul>
        @else
        @if ($canAccessSidebar(100))
            <div class="solent-sidebar-quick-action{{ $currentRoute === 'new-case-view' ? ' active' : '' }}">
                <a href="{{ route('new-case-view') }}">
                    <span class="solent-sidebar-quick-action__icon">
                        @include('layouts.navbars.partials.sidebar-icon', ['name' => 'plus-square'])
                    </span>
                    <span class="solent-sidebar-quick-action__copy">
                        <strong>{{ $ui['Create new case'] ?? 'Create new case' }}</strong>
                    </span>
                </a>
            </div>
        @endif
        <ul class="nav solent-sidebar-nav">
            @if ($showOverview)
                <li class="solent-sidebar-section-label"><span>{{ $ui['Overview'] ?? 'Overview' }}</span></li>
            @endif

            @if ($canAccessSidebar(123))
                <li class="{{ $currentRoute === 'home' ? 'active' : '' }}">
                    <a href="{{ route('home') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'home'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Home'] ?? 'Home' }}</span></span>
                    </a>
                </li>
            @endif

            @if ($canAccessSidebar(106))
                <li class="{{ $currentRoute === 'admin-dashboard-v2' ? 'active' : '' }}">
                    <a href="{{ route('admin-dashboard-v2') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'dashboard'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Operations'] ?? 'Operations' }}</span></span>
                    </a>
                </li>
            @endif

            @if ($showWorkspace)
                <li class="solent-sidebar-divider" role="separator"></li>
                <li class="solent-sidebar-section-label"><span>{{ $ui['Workspace'] ?? 'Workspace' }}</span></li>
            @endif

            @if ($canAccessSidebar(103))
                <li class="{{ $currentRoute === 'cases-index' ? 'active' : '' }}">
                    <a href="{{ route('cases-index') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'case'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Cases'] ?? 'Cases' }}</span></span>
                    </a>
                </li>
            @endif

            @if ($canAccessSidebar(113))
                <li class="{{ $currentRoute === 'view-cases-monitor' ? 'active' : '' }}">
                    <a href="{{ route('view-cases-monitor') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'monitor'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Live monitor'] ?? 'Live monitor' }}</span></span>
                    </a>
                </li>
            @endif

            @if ($canAccessSidebar(109))
                <li class="{{ $currentRoute === 'delivery-schedule' ? 'active' : '' }}">
                    <a href="{{ route('delivery-schedule') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'clock'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Deliveries'] ?? 'Deliveries' }}</span></span>
                    </a>
                </li>
            @endif

            @if ($canAccessSidebar(107))
                <li class="{{ $currentRoute === 'clients-index' ? 'active' : '' }}">
                    <a href="{{ route('clients-index') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'users'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Clients'] ?? 'Clients' }}</span></span>
                    </a>
                </li>
            @endif

            @if ($showManagement)
                <li class="solent-sidebar-divider" role="separator"></li>
                <li class="solent-sidebar-section-label"><span>{{ $ui['Management'] ?? 'Management' }}</span></li>
            @endif

            @if ($canAccessSidebar(120))
                <li class="{{ $reportsExpanded ? 'active' : '' }}">
                    <a class="solent-sidebar-collapse-toggle" data-toggle="collapse" href="#sidebarReports"
                        aria-controls="sidebarReports" aria-expanded="{{ $reportsExpanded ? 'true' : 'false' }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'chart'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Reports'] ?? 'Reports' }}</span></span>
                        <b class="caret"></b>
                    </a>
                    <div class="collapse{{ $reportsExpanded ? ' show' : '' }}" id="sidebarReports">
                        <ul class="nav solent-sidebar-submenu">
                            <li class="{{ $currentRoute === 'num-of-units-report' ? 'active' : '' }}">
                                <a href="{{ route('num-of-units-report') }}">
                                    <span>{{ $ui['Units Summary'] ?? 'Units Summary' }}</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'job-types-report' ? 'active' : '' }}">
                                <a href="{{ route('job-types-report') }}">
                                    <span>Job Mix</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'QC-report' ? 'active' : '' }}">
                                <a href="{{ route('QC-report') }}">
                                    <span>{{ $ui['QC Summary'] ?? 'QC Summary' }}</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'repeats-report' ? 'active' : '' }}">
                                <a href="{{ route('repeats-report') }}">
                                    <span>{{ $ui['Remakes'] ?? 'Remakes' }}</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'materials-report' ? 'active' : '' }}">
                                <a href="{{ route('materials-report') }}">
                                    <span>Materials Usage</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if ($showBilling)
                <li class="{{ $billingExpanded ? 'active' : '' }}">
                    <a class="solent-sidebar-collapse-toggle" data-toggle="collapse" href="#sidebarBilling"
                        aria-controls="sidebarBilling" aria-expanded="{{ $billingExpanded ? 'true' : 'false' }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'billing'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Billing'] ?? 'Billing' }}</span></span>
                        <b class="caret"></b>
                    </a>
                    <div class="collapse{{ $billingExpanded ? ' show' : '' }}" id="sidebarBilling">
                        <ul class="nav solent-sidebar-submenu">
                            @if ($canAccessSidebar(104))
                                <li class="{{ $currentRoute === 'invoices-index' ? 'active' : '' }}">
                                    <a href="{{ route('invoices-index') }}">
                                        <span>{{ $ui['Invoices'] ?? 'Invoices' }}</span>
                                    </a>
                                </li>
                            @endif
                            @if ($canAccessSidebar(121))
                                <li class="{{ $currentRoute === 'payments-index' ? 'active' : '' }}">
                                    <a href="{{ route('payments-index') }}">
                                        <span>{{ $ui['Payments'] ?? 'Payments' }}</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif

            @if ($sidebarUser->is_admin)
                <li class="{{ request()->is('users/*') || request()->routeIs('permission-presets.*') ? 'active' : '' }}">
                    <a href="{{ route('users-index') }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'users'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Users'] ?? 'Users' }}</span></span>
                    </a>
                </li>
                <li class="{{ $settingsExpanded ? 'active' : '' }}">
                    <a class="solent-sidebar-collapse-toggle" data-toggle="collapse" href="#sidebarSettings"
                        aria-controls="sidebarSettings" aria-expanded="{{ $settingsExpanded ? 'true' : 'false' }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'settings'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ $ui['Configuration'] ?? 'Configuration' }}</span></span>
                        <b class="caret"></b>
                    </a>
                    <div class="collapse{{ $settingsExpanded ? ' show' : '' }}" id="sidebarSettings">
                        <ul class="nav solent-sidebar-submenu">
                            <li class="{{ $currentRoute === 'material-index' ? 'active' : '' }}">
                                <a href="{{ route('material-index') }}">
                                    <span>Materials</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'job-type-index' ? 'active' : '' }}">
                                <a href="{{ route('job-type-index') }}">
                                    <span>Job Types</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('shades.*') ? 'active' : '' }}">
                                <a href="{{ route('shades.index') }}">
                                    <span>{{ app()->getLocale() === 'ar' ? 'ألوان الأسنان' : 'Shades' }}</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'implants-index' ? 'active' : '' }}">
                                <a href="{{ route('implants-index') }}">
                                    <span>{{ $ui['Implants'] ?? 'Implants' }}</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'tags-index' ? 'active' : '' }}">
                                <a href="{{ route('tags-index') }}">
                                    <span>{{ $ui['Tags'] ?? 'Tags' }}</span>
                                </a>
                            </li>
                            <li class="{{ $currentRoute === 'f-causes-index' ? 'active' : '' }}">
                                <a href="{{ route('f-causes-index') }}">
                                    <span>{{ $ui['Failure Reasons'] ?? 'Failure Reasons' }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif
            @php
                $stockInstalled = \App\Modules\Stock\StockAccess::isWorkspace(request())
                    && \App\Modules\Stock\StockAccess::isInstalled();
            @endphp
            @if ($stockInstalled && \App\Modules\Stock\StockAccess::canManage($sidebarUser))
                @php($stockExpanded = request()->routeIs('stock.*'))
                <li class="{{ $stockExpanded ? 'active' : '' }}">
                    <a class="solent-sidebar-collapse-toggle" data-toggle="collapse" href="#sidebarStock"
                        aria-controls="sidebarStock" aria-expanded="{{ $stockExpanded ? 'true' : 'false' }}">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'boxes'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ __('stock.section') }}</span></span>
                        <b class="caret"></b>
                    </a>
                    <div class="collapse{{ $stockExpanded ? ' show' : '' }}" id="sidebarStock">
                        <ul class="nav">
                            <li class="{{ request()->routeIs('stock.materials.*') ? 'active' : '' }}">
                                <a href="{{ route('stock.materials.index') }}"><span>{{ __('stock.materials') }}</span></a>
                            </li>
                            <li class="{{ request()->routeIs('stock.movements.index') ? 'active' : '' }}">
                                <a href="{{ route('stock.movements.index') }}"><span>{{ __('stock.movements') }}</span></a>
                            </li>
                            @if (\App\Modules\Stock\StockAccess::suppliersInstalled())
                                <li class="{{ request()->routeIs('stock.suppliers.*') ? 'active' : '' }}">
                                    <a href="{{ route('stock.suppliers.index') }}"><span>{{ __('stock.suppliers') }}</span></a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @elseif (!$stockInstalled && $showWorkspace)
                <li>
                    <a class="solent-sidebar-disabled-link" aria-disabled="true" tabindex="-1">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'boxes'])</span>
                        <span class="solent-sidebar-link-copy"><span>{{ __('stock.section') }}</span></span>
                        <span class="solent-sidebar-soon-badge">{{ $ui['Coming soon'] ?? 'Soon' }}</span>
                    </a>
                </li>
            @endif
            @if ($showWorkspace)
                <li>
                    <a href="#" class="solent-sidebar-disabled-link" title="Coming soon" aria-disabled="true" tabindex="-1" onclick="return false;">
                        <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'agent'])</span>
                        <span class="solent-sidebar-link-copy"><span class="solent-sidebar-agent-label" dir="ltr">{{ $ui['AI Agent'] ?? 'Robik (AI agent)' }}</span></span>
                        <span class="solent-sidebar-soon-badge">{{ $ui['Coming soon'] ?? 'Soon' }}</span>
                    </a>
                </li>
            @endif
        </ul>
        @endif
    </div>
    <div class="solent-sidebar-account">
        <div class="solent-sidebar-controls">
            <button type="button" class="solent-back-top"><i class="fa-solid fa-angles-up" aria-hidden="true"></i>{{ __('workspace.back_top') }}</button>
        </div>
        <div class="dropup">
            <a href="#" class="dropdown-toggle solent-sidebar-profile" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <span class="solent-sidebar-profile__avatar" aria-hidden="true">{{ $sidebarProfileInitials }}</span>
                <span class="solent-sidebar-profile__meta">
                    <span class="solent-sidebar-profile__name">{{ $sidebarProfileName }}</span>
                    <span class="solent-sidebar-profile__role">{{ $sidebarProfileRole }}</span>
                </span>

            </a>
            <ul class="dropdown-menu">
                @if (!$isPlatformAdminPage && Route::has('help.index'))
                    <li class="px-2">
                        <a href="{{ route('help.index', [], false) }}" class="solent-language-switcher solent-sidebar-language" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" @if (request()->routeIs('help.index', 'solent-help.index')) aria-current="page" @endif>
                            <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
                            <span>{{ app()->isLocale('ar') ? 'المساعدة' : 'Help' }}</span>
                        </a>
                    </li>
                @endif
                <li class="solent-sidebar-language-menu-item">
                    <x-language-switcher class="solent-sidebar-language" />
                </li>
                <li>
                    <a href="{{ route('logout') }}" class="dropdown-item"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ $ui['Log out'] ?? 'Log out' }}</a>
                </li>
            </ul>
        </div>
    </div>
</div>
