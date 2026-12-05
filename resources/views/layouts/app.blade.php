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

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

    <link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet" />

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
                    <button type="button" class="navbar-toggle solent-mobile-sidebar-toggle" aria-label="{{ $ui['Open menu'] ?? 'Open menu' }}">
                        <span class="navbar-toggler-bar bar1"></span>
                        <span class="navbar-toggler-bar bar2"></span>
                        <span class="navbar-toggler-bar bar3"></span>
                    </button>
                    @if ($isPlatformAdminPage)
                        <strong  class="su-231db83012">Platform Administration</strong>
                    @else
                        @include('layouts.navbars.quicknav', ['quickNavVariant' => 'desktop'])
                        <form class="solent-floating-search" action="{{ route('global-search') }}" method="GET">
                            <div id="wrapp" class="searchBox2">
                                <div class="SBF2">
                                    <input id="search" name="searchText" type="text" placeholder="{{ $ui['Search cases, doctors...'] ?? 'Search cases, doctors...' }}">
                                    <span id="search_submit" aria-hidden="true"></span>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>

                {{-- <div id="loader"></div> --}}
                <div class="content{{ ($pageSlug ?? null) === 'Dashboard' ? ' solent-dashboard-content' : '' }}" {{-- style="display:none;"  id="myDiv" --}}>
                    @unless ($isPlatformAdminPage)
                        @include('layouts.navbars.quicknav', ['quickNavVariant' => 'mobile'])
                    @endunless
                    @if (session()->has('error'))
                        <div class="alert alert-danger" role="alert">
                            @php($flashError = trim((string) session()->get('error')))
                            {{ $ui[$flashError] ?? session()->get('error') }}
                        </div>
                    @endif
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            @php($flashSuccess = trim((string) session()->get('success')))
                            {{ $ui[$flashSuccess] ?? session()->get('success') }}
                        </div>
                    @endif

                    @yield('content')

                </div>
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
