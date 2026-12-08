@php
    $portalLocale = in_array(app()->getLocale(), ['ar', 'en'], true) ? app()->getLocale() : 'ar';
    $portalIsRtl = $portalLocale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $portalLocale }}" dir="{{ $portalIsRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $brandingName ?? config('branding.defaults.name', 'Solent') }} | {{ __('partners_portal.meta.portal_name') }}</title>
    <link rel="icon" href="{{ asset($brandingFaviconPath ?? config('branding.defaults.favicon_path')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @include('components.solent-theme-assets')
    <style>
        :root {
            --portal-ink: var(--text-1);
            --portal-primary: var(--primary-fill);
            --portal-muted: var(--text-2);
            --portal-bg: var(--surface-raised);
            --portal-surface: var(--surface);
            --portal-surface-soft: var(--surface-subtle);
            --portal-line: var(--border);
            --portal-soft: var(--surface-inner);
            --portal-danger: var(--danger);
            --portal-success: var(--success);
            --portal-warning: var(--warning);
            --portal-shadow: var(--panel-shadow);
            --portal-radius: var(--radius-panel);
            --portal-radius-sm: var(--radius-control);
            --portal-space: var(--space-4);
        }

        * {
            box-sizing: border-box;
        }

        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font: 14px/1.6 var(--solent-font-family);
            color: var(--portal-ink);
            background: var(--portal-bg);
            min-width: 320px;
        }

        body.portal-loading .portal-skeleton-block {
            animation-play-state: running;
            opacity: 1;
        }

        a {
            color: inherit;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        :focus-visible {
            outline: 3px solid var(--accent-ring);
            outline-offset: 2px;
        }

        .portal-shell {
            min-height: 100vh;
        }

        .portal-wrap {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
        }

        .portal-card {
            background: var(--portal-surface);
            border: 1px solid var(--portal-line);
            border-radius: var(--portal-radius);
            box-shadow: var(--portal-shadow);

        }

        .portal-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 18px;
            border: 0;
            border-radius: var(--radius-control);
            background: var(--portal-primary);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            transition: background-color var(--ui-transition);
        }

        .portal-button:hover {
            background: var(--primary-fill-hover);
        }

        .portal-button.secondary {
            background: var(--portal-surface);
            color: var(--portal-ink);
            border: 1px solid var(--portal-line);
            box-shadow: none;
        }

        .portal-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 999px;
            background: var(--portal-soft);
            font-size: 0.86rem;
            font-weight: 600;
        }

        .portal-badge.success {
            background: var(--success-bg);
            color: var(--portal-success);
        }

        .portal-badge.warn {
            background: var(--warning-bg);
            color: var(--portal-warning);
        }

        .portal-badge.danger {
            background: var(--danger-bg);
            color: var(--portal-danger);
        }

        .portal-empty {
            padding: 24px 0;
            color: var(--portal-muted);
            text-align: center;
        }

        .portal-input {
            width: 100%;
            min-width: 0;
            min-height: 40px;
            padding: 0 14px;
            border-radius: var(--radius-control);
            border: 1px solid var(--portal-line);
            background: var(--portal-surface);
            color: var(--portal-ink);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .portal-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-ring);
            outline: none;
        }

        .portal-stack {
            display: grid;
            gap: var(--portal-space);
        }

        .portal-section-shell {
            background: var(--portal-surface-soft);
            border: 1px solid var(--portal-line);
            border-radius: 16px;
            padding: 18px;
        }

        .portal-data-text {
            font-family: 'Inter', 'IBM Plex Sans Arabic', sans-serif;
            font-variant-numeric: tabular-nums;
        }

        .ltr-content {
            direction: ltr;
            unicode-bidi: isolate;
            text-align: left;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .portal-toast-area {
            position: fixed;
            top: 88px;
            left: 16px;
            right: 16px;
            display: grid;
            gap: 10px;
            z-index: 1200;
            pointer-events: none;
        }

        .portal-toast {
            margin-inline-start: auto;
            min-width: min(340px, 100%);
            max-width: 420px;
            padding: 14px 16px;
            border-radius: 12px;
            background: rgba(22, 50, 69, 0.94);
            color: #fff;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.18);
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .portal-toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        .portal-toast.success {
            background: rgba(16, 185, 129, 0.94);
        }

        .portal-toast.warn {
            background: rgba(245, 158, 11, 0.96);
            color: #1f2937;
        }

        .portal-pull-indicator {
            position: fixed;
            top: 16px;
            right: 50%;
            transform: translateX(50%) translateY(-140%);
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(22, 50, 69, 0.9);
            color: #fff;
            font-size: 0.85rem;
            z-index: 1250;
            transition: transform 0.22s ease, opacity 0.22s ease;
            opacity: 0;
        }

        .portal-pull-indicator.visible {
            opacity: 1;
            transform: translateX(50%) translateY(0);
        }

        .portal-skeleton-block {
            position: relative;
            overflow: hidden;
            background: linear-gradient(90deg, var(--surface-inner), var(--surface-subtle), var(--surface-inner));
            background-size: 200% 100%;
            animation: portal-shimmer 1.4s linear infinite paused;
            border-radius: 12px;
        }

        @keyframes portal-shimmer {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }

        @media (max-width: 1024px) {
            .portal-wrap {
                width: min(100% - 24px, 1180px);
            }
        }

        @media (max-width: 768px) {
            .portal-wrap {
                width: min(100% - 20px, 1180px);
            }
        }

        @media (max-width: 640px) {
            .portal-toast-area {
                top: 78px;
                left: 12px;
                right: 12px;
            }

            .portal-section-shell {
                padding: 14px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="{{ $portalIsRtl ? 'portal-rtl' : 'portal-ltr' }}">
<div class="portal-shell">
    @yield('content')
</div>
<div class="portal-toast-area" id="portal-toast-area" aria-live="polite" aria-atomic="true"></div>
<div class="portal-pull-indicator" id="portal-pull-indicator">{{ __('partners_portal.pull_to_refresh') }}</div>
@stack('scripts')
</body>
</html>
