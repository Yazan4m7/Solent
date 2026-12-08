<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">
<head>
    @php
        $ui = trans('ui.dom');
        $loginHost = preg_replace('/^www\./', '', strtolower(request()->getHost()));
        $isOrvaLogin = in_array($loginHost, ['orva.korviongroup.com'], true);
        $brandName = $isOrvaLogin ? 'Orva' : ($brandingName ?? 'Solent');
        $brandLogoFallback = asset(config('branding.defaults.login_logo_path'));
        $brandLogo = asset($brandingLoginLogoPath ?? config('branding.defaults.login_logo_path'));
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brandName }} | {{ $ui['Sign in'] ?? 'Sign in' }}</title>
    <link rel="icon" href="{{ asset($brandingFaviconPath ?? config('branding.defaults.favicon_path')) }}?v=20260614-login">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">


    @brandStyles
    <link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
</head>
<body class="login-page{{ $isOrvaLogin ? ' is-orva' : '' }}">
    <x-language-switcher class="login-language" />
    <main class="login-card" role="main">
        <section class="login-brand" aria-label="{{ $brandName }} branding">
            <div>
                @unless($isOrvaLogin)
                    <img class="brand-logo{{ !empty($brandingLoginLogoForceWhite) ? ' brand-logo--white' : '' }}{{ str_contains($brandLogo, 'images/brands/solent/') ? ' brand-logo--solent' : '' }}" src="{{ $brandLogo }}" alt="{{ $brandName }} login logo" onerror="this.onerror=null;this.src='{{ $brandLogoFallback }}';">
                    <bdi class="login-product-name">{{ $brandName }}</bdi>
                @else
                    <div class="brand-text">{{ $brandName }}</div>
                @endunless
                <div class="logo-underline"></div>
                <p class="tagline">{{ $ui['The smart platform for dental labs that deliver excellence.'] ?? 'The smart platform for dental labs that deliver excellence.' }}</p>
            </div>

            <div class="secure">
                <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M8 2L13 4.5V8.5C13 11.5 10.8 14 8 14C5.2 14 3 11.5 3 8.5V4.5L8 2Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                    <path d="M6.5 8.2L7.4 9.1L9.6 6.9" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>{{ $ui['Secure. Reliable. Built for dental professionals.'] ?? 'Secure. Reliable. Built for dental professionals.' }}</span>
            </div>
        </section>

        <div class="divider" aria-hidden="true"></div>

        <section class="login-form-panel" aria-label="{{ $ui['Sign in'] ?? 'Sign in' }}">
            <h1 class="welcome">{{ $ui['Welcome back'] ?? 'Welcome back' }}</h1>
            <p class="subtitle">{{ app()->isLocale('ar') ? 'سجّل الدخول إلى حسابك في' : 'Sign in to your' }} <bdi>{{ $brandName }}</bdi>{{ app()->isLocale('ar') ? '' : ' account' }}</p>

            @if (session('status'))
                <div class="alert" role="alert">{{ session('status') }}</div>
            @endif

            @if(session('unauthorized'))
                <div class="alert" role="alert">{{ $ui['Unauthorized to access admin panel'] ?? 'Unauthorized to access admin panel' }}</div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login') }}" autocomplete="on" novalidate>
                @csrf

                <div class="field">
                    <label for="username">{{ $ui['Username'] ?? 'Username' }}</label>
                    <div class="input-wrapper">
                        <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M14.5 15.5V14.25C14.5 12.7312 13.2688 11.5 11.75 11.5H8.25C6.73122 11.5 5.5 12.7312 5.5 14.25V15.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <circle cx="10" cy="7" r="2.75" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            class="@error('username') is-invalid @enderror"
                            placeholder="{{ $ui['Enter your username'] ?? 'Enter your username' }}"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                    @error('username')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">{{ $ui['Password'] ?? 'Password' }}</label>
                    <div class="input-wrapper">
                        <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="4.5" y="8.25" width="11" height="8" rx="1.8" stroke="currentColor" stroke-width="1.55"/>
                            <path d="M7 8.25V5.75C7 4.23122 8.23122 3 9.75 3H10.25C11.7688 3 13 4.23122 13 5.75V8.25" stroke="currentColor" stroke-width="1.55" stroke-linecap="round"/>
                        </svg>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input @error('password') is-invalid @enderror"
                            placeholder="{{ $ui['Enter your password'] ?? 'Enter your password' }}"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="eye-toggle" id="togglePassword" aria-label="{{ $ui['Show password'] ?? 'Show password' }}" aria-controls="password" aria-pressed="false">
                            <svg class="eye-icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M2 10C2 10 4.5 5 10 5C15.5 5 18 10 18 10C18 10 15.5 15 10 15C4.5 15 2 10 2 10Z" stroke="currentColor" stroke-width="1.6"/>
                                <circle cx="10" cy="10" r="2.75" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                            <svg class="eye-off-icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M2 10C2 10 4.5 5 10 5C15.5 5 18 10 18 10" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M3.5 3.5L16.5 16.5" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"/>
                                <path d="M6.8 13.8C7.6 14.3 8.75 14.75 10 14.75C15.5 14.75 18 10 18 10C18 10 16.8 7.8 14.6 6.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="options">
                    <label class="remember">
                        <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span class="check">
                            <svg viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M2.5 6.1L4.7 8.3L9.5 3.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>{{ $ui['Remember me'] ?? 'Remember me' }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot">{{ $ui['Forgot password?'] ?? 'Forgot password?' }}</a>
                    @endif
                </div>

                <button type="submit" class="signin-btn" id="signInBtn">{{ $ui['Sign in'] ?? 'Sign in' }}</button>
            </form>

            <p class="no-account">{{ $ui["Don't have an account?"] ?? "Don't have an account?" }} <span>{{ $ui['Contact your administrator'] ?? 'Contact your administrator' }}</span></p>
        </section>
    </main>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');
            const form = document.getElementById('loginForm');
            const signInBtn = document.getElementById('signInBtn');

            if (passwordInput && toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const shouldShow = passwordInput.type === 'password';
                    passwordInput.type = shouldShow ? 'text' : 'password';
                    toggleBtn.classList.toggle('is-visible', shouldShow);
                    toggleBtn.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
                    toggleBtn.setAttribute('aria-label', shouldShow
                        ? @json($ui['Hide password'] ?? 'Hide password')
                        : @json($ui['Show password'] ?? 'Show password'));
                });
            }

            if (form && signInBtn) {
                form.addEventListener('submit', function () {
                    signInBtn.disabled = true;
                    signInBtn.textContent = @json($ui['Signing in...'] ?? 'Signing in...');
                });
            }
        })();
    </script>
</body>
</html>
