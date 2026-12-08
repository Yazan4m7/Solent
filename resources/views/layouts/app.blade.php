<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (!empty($tenantDataContextToken))
        <meta name="data-context" content="{{ $tenantDataContextToken }}">
        <script src="{{ asset('assets/js/tenant-data-context.js') }}?v=1"></script>
    @endif
    <link rel="icon" href="{{ asset($brandingFaviconPath ?? config('branding.defaults.favicon_path')) }}?v=20260603-favwhite1">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @brandStyles

    @php($isPlatformAdminPage = !empty($platformAdminPage))
    @php($pageTitle = $isPlatformAdminPage ? 'Platform Administration' : ($pageSlug ?? ($brandingName ?? config('site_vars.projectNameShort'))))
    <title>{{ trans('ui.dom')[$pageTitle] ?? $pageTitle }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

    <!-- Core Framework CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" media="all"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l')" crossorigin="anonymous">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">

    <!-- Third-party/Plugin CSS -->
    <link href="{{ asset('assets/css/jquery.datetimepicker.min.css') }}" rel="stylesheet">
    <link href="//cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="//cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css" rel="stylesheet"
        type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets') }}/css/sweetalert2.min.css" rel="stylesheet" />

    <!-- Theme CSS -->
    <link href="{{ asset('assets') }}/css/white-dashboard.css" rel="stylesheet" />

    <link href="{{ asset('assets') }}/css/nucleo-icons.css" rel="stylesheet" />

    @stack('css')

    @include('components.solent-theme-assets')
    @auth
        <script defer src="{{ asset(mix('assets/js/solent-workspace.js')) }}"></script>
    @endauth

    <script>
        window.SolentI18n = {!! json_encode([
            'locale' => app()->getLocale(),
            'direction' => trans('ui.direction'),
            'messages' => trans('ui.dom'),
            'dataTables' => trans('ui.datatables'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
    </script>

</head>
{{-- <div class="overlay" id="overlay"></div> --}}

<body {{-- onload="myFunction()" --}} class="white-content solent-theme {{ trim($class ?? '') }}{{ ($pageSlug ?? null) === 'Dashboard' ? ' solent-dashboard-page' : '' }}{{ $isPlatformAdminPage ? ' platform-admin-page' : '' }}" data-theme-screens="layouts-app @stack('theme-scopes')">

    @auth()
        @include('components.processing-overlay')

        <!-- Loading Overlay -->
        <!-- Loading Spinner Overlay -->
        {{--    <div class="YSH-spinner-overlay" id="loadingOverlay" style="display: none;"> --}}
        {{--        <div class="YSH-spinner"> --}}
        {{--            <div></div> --}}
        {{--            <div></div> --}}
        {{--            <div></div> --}}
        {{--            <div></div> --}}
        {{--            <div></div> --}}
        {{--            <div></div> --}}
        {{--        </div> --}}
        {{--    </div> --}}
        <div class="wrapper" {{-- onload="myFunction()" --}}>
            <div class="overlay" id="overlay"></div>
            @include('layouts.navbars.leftsidebar')

            <div class="main-panel">
                @php($ui = trans('ui.dom'))
                <div class="solent-floating-topbar" aria-label="{{ $ui['Workspace actions'] ?? 'Workspace actions' }}">
                    <button type="button" class="navbar-toggle solent-mobile-sidebar-toggle" aria-controls="solent-sidebar" aria-label="{{ $ui['Open menu'] ?? 'Open menu' }}">
                        <span class="navbar-toggler-bar bar1"></span>
                        <span class="navbar-toggler-bar bar2"></span>
                        <span class="navbar-toggler-bar bar3"></span>
                    </button>
                    <details class="solent-desktop-sidebar-toggle">
                        <summary class="solent-topbar-control" aria-label="{{ app()->getLocale() === 'ar' ? 'إظهار أو إخفاء القائمة الجانبية' : 'Toggle sidebar' }}">
                            @include('layouts.navbars.partials.sidebar-icon', ['name' => 'menu'])
                        </summary>
                    </details>
                    <nav class="solent-breadcrumb" aria-label="{{ app()->getLocale() === 'ar' ? 'مسار الصفحة' : 'Breadcrumb' }}">
                        <span>{{ $ui['Workspace'] ?? 'Workspace' }}</span>
                        <span aria-hidden="true">/</span>
                        <strong class="su-231db83012" aria-current="page">{{ $ui[$pageSlug ?? $pageTitle] ?? $pageSlug ?? $pageTitle }}</strong>
                    </nav>
                    @unless ($isPlatformAdminPage)
                        {{-- The mobile quick links remain available below the topbar. --}}
                        <form class="solent-floating-search" action="{{ route('global-search') }}" method="GET">
                            <div id="wrapp" class="searchBox2">
                                <div class="SBF2">
                                    <input id="search" name="searchText" type="text" value="{{ $searchText ?? '' }}" aria-keyshortcuts="Control+K Meta+K" aria-label="{{ $ui['Search cases, doctors...'] ?? 'Search cases, doctors...' }}" placeholder="{{ $ui['Search cases, doctors...'] ?? 'Search cases, doctors...' }}">
                                    <span id="search_submit" aria-hidden="true"></span>
                                    <kbd class="solent-shortcut solent-search-shortcut" dir="ltr" aria-hidden="true">Ctrl K</kbd>
                                </div>
                            </div>
                        </form>
                    @endunless
                    <button type="button" class="solent-topbar-control solent-theme-toggle"
                        aria-label="{{ app()->getLocale() === 'ar' ? 'الوضع الداكن' : 'Dark mode' }}"
                        title="{{ app()->getLocale() === 'ar' ? 'الوضع الداكن' : 'Dark mode' }}" aria-pressed="false" hidden>
                        <i class="fa-regular fa-moon solent-theme-icon-dark" aria-hidden="true"></i>
                        <i class="fa-regular fa-sun solent-theme-icon-light" aria-hidden="true"></i>
                    </button>
                    <div class="dropdown solent-topbar-notifications">
                        <button type="button" class="solent-topbar-control dropdown-toggle" data-toggle="dropdown" aria-controls="solent-notifications-menu" aria-expanded="false" aria-label="{{ app()->getLocale() === 'ar' ? 'الإشعارات' : 'Notifications' }}">
                            @include('layouts.navbars.partials.sidebar-icon', ['name' => 'bell'])
                        </button>
                        <div id="solent-notifications-menu" tabindex="-1" class="dropdown-menu dropdown-menu-right">
                            <strong>{{ app()->getLocale() === 'ar' ? 'الإشعارات' : 'Notifications' }}</strong>
                            @forelse (collect(session()->only(['error', 'success']))->filter() as $message)
                                <p>{{ $ui[trim((string) $message)] ?? $message }}</p>
                            @empty
                                <p>{{ app()->getLocale() === 'ar' ? 'لا توجد إشعارات جديدة' : 'No new notifications' }}</p>
                            @endforelse
                        </div>
                    </div>
                    <x-language-switcher class="solent-topbar-language" compact />
                    @unless ($isPlatformAdminPage)
                        <a href="{{ route('help.index') }}" class="solent-topbar-control solent-topbar-help"
                            aria-label="{{ $ui['Help'] ?? 'Help' }}" title="{{ $ui['Help'] ?? 'Help' }}"
                            @if (request()->routeIs('help.index')) aria-current="page" @endif>
                            <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
                        </a>
                    @endunless
                    @include('layouts.navbars.workspace-account')
                </div>

                {{-- <div id="loader"></div> --}}
                <div class="content{{ ($pageSlug ?? null) === 'Dashboard' ? ' solent-dashboard-content' : '' }}" {{-- style="display:none;"  id="myDiv" --}}>
                    @unless ($isPlatformAdminPage)
                        @include('layouts.navbars.quicknav', ['quickNavVariant' => 'mobile'])
                    @endunless
                    @if (session()->has('error') || session()->has('success'))
                        <div class="solent-flash-stack">
                            @foreach (['error' => 'danger', 'success' => 'success'] as $key => $tone)
                                @if (session()->has($key))
                                    @php($message = session()->get($key))
                                    <div class="alert alert-{{ $tone }} solent-flash solent-tone-{{ $tone }}" role="{{ $key === 'error' ? 'alert' : 'status' }}">
                                        @include('layouts.navbars.partials.sidebar-icon', ['name' => $key === 'error' ? 'alert' : 'check'])
                                        <span>{{ $ui[trim((string) $message)] ?? $message }}</span>
                                        <button type="button" class="solent-flash__close" data-dismiss="alert" aria-label="{{ app()->isLocale('ar') ? 'إغلاق الرسالة' : 'Dismiss message' }}">
                                            @include('layouts.navbars.partials.sidebar-icon', ['name' => 'close'])
                                        </button>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @yield('content')

                </div>
                @include('layouts.workspace-extras')
            </div>

        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" {{-- style="display: none;"  id="myDiv" --}}>
            @csrf
        </form>
    @else
        @include('layouts.navbars.navbar')

        <div class="wrapper wrapper-full-page animate-bottom" {{-- style="display:none;" --}}>
            <div class="overlay" id="overlay"></div>
            <div class="full-page {{ $contentClass ?? '' }}">

                <div class="content">

                    <div class="container">

                    </div>
                    @yield('content')
                </div>
            </div>
        </div>
    @endauth

</body>

@include('layouts.footer')

</html>
