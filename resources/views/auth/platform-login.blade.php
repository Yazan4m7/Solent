<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">
<head>
    @php
        $ui = trans('ui.dom');
        $tenantLogin = $tenantLogin ?? false;
        $brandName = $tenantLogin ? ($brandingName ?? 'Solent') : 'Solent';
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $tenantLogin ? $brandName : ($ui['Platform Administration'] ?? 'Platform Administration') }} | {{ $ui['Sign in'] ?? 'Sign in' }}</title>
    @if ($tenantLogin)
        <link rel="icon" href="{{ asset($brandingFaviconPath ?? config('branding.defaults.favicon_path')) }}">
    @else
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%230d172a'/%3E%3Cpath d='M43 19H27c-5 0-9 3-9 8s4 7 9 8l8 2c2 .5 3 1 3 3s-2 3-5 3H20v6h14c7 0 11-4 11-10 0-5-3-7-9-9l-8-2c-2-.5-3-1-3-2 0-2 2-2 4-2h14z' fill='%2366e3ff'/%3E%3C/svg%3E">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if ($tenantLogin)
        @brandStyles
    @endif
    <link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
    @if ($tenantLogin)
        <style>
            .tenant-login__identity {
                justify-content: center;
                align-items: center;
            }

            .tenant-login__logo {
                display: block;
                width: min(100%, 300px);
                height: auto;
                max-height: 225px;
                object-fit: contain;
            }

            @media (max-width: 820px) {
                .tenant-login__logo {
                    width: min(100%, 230px);
                    max-height: 145px;
                }
            }

            .platform-login__form-panel .tenant-login__heading {
                font-size: 29px;
                line-height: 1.2;
                margin: 0 0 28px;
            }
        </style>
    @endif
</head>
<body class="platform-login" data-portal="{{ $tenantLogin ? 'tenant' : 'platform-admin' }}">
    <x-language-switcher class="platform-login__language" />

    <main class="platform-login__shell">
        @if ($tenantLogin)
            <section class="platform-login__identity tenant-login__identity" aria-label="{{ $brandName }}">
                <img class="tenant-login__logo"
                     src="{{ asset($brandingLoginLogoPath ?? config('branding.defaults.login_logo_path')) }}"
                     alt="{{ $brandName }}"
                     onerror="this.onerror=null;this.src='{{ asset(config('branding.defaults.login_logo_path')) }}';">
            </section>
        @else
            <section class="platform-login__identity" aria-label="{{ $ui['Solent Platform Administration'] ?? 'Solent Platform Administration' }}">
                <div>
                    <div class="platform-login__wordmark">
                        <span class="platform-login__mark" aria-hidden="true">S</span>
                        <span>
                            <strong class="platform-login__brand-name">{{ $brandName }}</strong>
                            <span class="platform-login__brand-label">{{ $ui['Platform Administration'] ?? 'Platform Administration' }}</span>
                        </span>
                    </div>

                    <div class="platform-login__intro">
                        <h1>{{ $ui['Tenant Control Center'] ?? 'Tenant Control Center' }}</h1>
                        <p>{{ $ui['Manage tenant provisioning, domains, and account isolation from one secure workspace.'] ?? 'Manage tenant provisioning, domains, and account isolation from one secure workspace.' }}</p>
                    </div>
                </div>

                <div class="platform-login__security">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M10 2.5L16 5.2v4.6c0 3.5-2.5 6.4-6 7.7-3.5-1.3-6-4.2-6-7.7V5.2L10 2.5Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M7.4 10l1.7 1.7 3.7-3.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ $ui['Isolated from all tenant workspaces.'] ?? 'Isolated from all tenant workspaces.' }}</span>
                </div>
            </section>
        @endif

        <section class="platform-login__form-panel" aria-label="{{ $tenantLogin ? ($ui['Sign in'] ?? 'Sign in') : ($ui['Administrator sign in'] ?? 'Administrator sign in') }}">
            @if ($tenantLogin)
                <h1 class="tenant-login__heading">{{ $ui['Sign in'] ?? 'Sign in' }}</h1>
            @else
                <p class="platform-login__eyebrow">{{ $ui['Authorized administrators only'] ?? 'Authorized administrators only' }}</p>
                <h2>{{ $ui['Welcome back'] ?? 'Welcome back' }}</h2>
                <p class="platform-login__subtitle">{{ $ui['Sign in to manage Solent tenants.'] ?? 'Sign in to manage Solent tenants.' }}</p>
            @endif

            @if (session('status'))
                <div class="platform-login__alert" role="alert">{{ session('status') }}</div>
            @endif

            @if (session('unauthorized'))
                <div class="platform-login__alert" role="alert">{{ $ui['Unauthorized to access admin panel'] ?? 'Unauthorized to access admin panel' }}</div>
            @endif

            <form id="platformLoginForm" method="POST" action="{{ route('login') }}" autocomplete="on" novalidate>
                @csrf

                <div class="platform-login__field">
                    <label for="username">{{ $ui['Username'] ?? 'Username' }}</label>
                    <div class="platform-login__input">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <circle cx="10" cy="6.5" r="3" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M4.5 16v-1.5A3.5 3.5 0 018 11h4a3.5 3.5 0 013.5 3.5V16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" class="@error('username') is-invalid @enderror" placeholder="{{ $ui['Enter your username'] ?? 'Enter your username' }}" required autofocus autocomplete="username">
                    </div>
                    @error('username')
                        <span class="platform-login__error" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="platform-login__field">
                    <label for="password">{{ $ui['Password'] ?? 'Password' }}</label>
                    <div class="platform-login__input">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <rect x="4.5" y="8.5" width="11" height="8" rx="2" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M7 8.5V6a3 3 0 016 0v2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <input type="password" id="password" name="password" class="@error('password') is-invalid @enderror" placeholder="{{ $ui['Enter your password'] ?? 'Enter your password' }}" required autocomplete="current-password">
                    </div>
                    @error('password')
                        <span class="platform-login__error" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="platform-login__options">
                    <label class="platform-login__remember">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>{{ $ui['Remember me'] ?? 'Remember me' }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="platform-login__forgot" href="{{ route('password.request') }}">{{ $ui['Forgot password?'] ?? 'Forgot password?' }}</a>
                    @endif
                </div>

                <button class="platform-login__submit" id="platformLoginSubmit" type="submit">{{ $ui['Sign in'] ?? 'Sign in' }}</button>
            </form>

            @unless ($tenantLogin)
                <p class="platform-login__notice">{{ $ui['This portal is separate from tenant and laboratory accounts.'] ?? 'This portal is separate from tenant and laboratory accounts.' }}</p>
            @endunless
        </section>
    </main>

    <script>
        (function () {
            const form = document.getElementById('platformLoginForm');
            const submit = document.getElementById('platformLoginSubmit');

            if (form && submit) {
                form.addEventListener('submit', function () {
                    submit.disabled = true;
                    submit.textContent = @json($ui['Signing in...'] ?? 'Signing in...');
                });
            }
        })();
    </script>
</body>
</html>
