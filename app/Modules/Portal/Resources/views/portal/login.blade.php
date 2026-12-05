@extends('layouts.portal')

@php
    $portalLocale = in_array(app()->getLocale(), ['ar', 'en'], true) ? app()->getLocale() : 'ar';
    $portalIsRtl = $portalLocale === 'ar';
    $partnersRoutePrefix = 'portal.';
@endphp

@push('styles')
    <style>
        .login-screen {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 0;
            background-image:
                linear-gradient(rgba(20, 59, 84, 0.85), rgba(106, 148, 175, 0.3)),
                url('{{ asset('assets/partners-portal/background.jpg') }}');
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .login-screen::before,
        .login-screen::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
            z-index: 1;
        }

        .login-screen::before {
            top: 10%;
            left: 10%;
        }

        .login-screen::after {
            right: 10%;
            bottom: 10%;
            animation-delay: 3s;
        }

        .login-stage {
            width: min(640px, 100%);
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .login-panel {
            padding: 38px 36px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 26px;
        }

        .login-logo {
            display: block;
            width: min(224px, 70%);
            height: 96px;
            object-fit: contain;
            margin:24px auto 21px;
        }

        .login-header h1 {
            font-family:  'Inter', sans-serif;
            margin: 0;
            color: #3a3a3a;
            letter-spacing: 2px;
            font-size: clamp(1.3rem, 4vw, 1.8rem);
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .login-form {
            display: grid;
            gap: 18px;
        }

        .login-panel,
        .login-form {
            direction: inherit;
        }

        .field-label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            text-align: start;
        }

        .portal-input {
            width: 100%;
            padding: 14px 15px;
            border-radius: 16px;
            border: 1px solid var(--portal-line);
            background: #fff;
            color: var(--portal-ink);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .portal-input:focus {
            outline: none;
            border-color: rgba(47, 97, 125, 0.5);
            box-shadow: 0 0 0 4px rgba(47, 97, 125, 0.12);
        }

        .portal-check {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.92rem;
            color: rgba(22, 50, 69, 0.78);
            justify-content: flex-start;
        }

        .portal-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 18px;
            border: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--portal-primary), var(--portal-ink));
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .login-error {
            padding: 12px 14px;
            border-radius: 16px;
            background: rgba(170, 63, 53, 0.1);
            border: 1px solid rgba(170, 63, 53, 0.18);
            color: var(--portal-danger);
            font-size: 0.92rem;
        }

        @media (max-width: 900px) {
            .login-panel {
                padding: 28px 22px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="login-screen">
        <div class="portal-wrap">
            <div class="login-stage">
                <section class="portal-card login-panel">
                    <div class="login-header">
                        <img src="{{ asset($brandingLogoPath ?? config('branding.defaults.logo_path')) }}" alt="{{ $brandingName ?? config('branding.defaults.name', 'Solent') }}" class="login-logo">
                        <h1>{{ __('partners_portal.auth.sign_in_title') }}</h1>
                    </div>

                    <form method="POST" action="{{ route($partnersRoutePrefix.'login.store') }}" class="login-form">
                        @csrf
                        <input type="hidden" name="lang" value="{{ $portalLocale }}">

                        @if ($errors->any())
                            <div class="login-error">
                                {{ $errors->first('phone') ?: $errors->first('password') }}
                            </div>
                        @endif

                        <div>
                            <label for="phone" class="field-label">{{ __('partners_portal.auth.phone_number') }}</label>
                            <input
                                id="phone"
                                type="tel"
                                inputmode="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="portal-input"
                                autocomplete="tel"
                                placeholder="{{ __('partners_portal.auth.phone_placeholder') }}"
                                required
                            >
                        </div>

                        <div>
                            <label for="password" class="field-label">{{ __('partners_portal.auth.password') }}</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="portal-input"
                                autocomplete="current-password"
                                placeholder="{{ __('partners_portal.auth.password_placeholder') }}"
                                required
                            >
                        </div>

                        <label class="portal-check" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            {{ __('partners_portal.auth.keep_signed_in') }}
                        </label>

                        <button type="submit" class="portal-button">{{ __('partners_portal.auth.sign_in') }}</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
