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
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --portal-ink: #163245;
            --portal-primary: #2f617d;
            --portal-muted: #64748b;
            --portal-bg: #f4f6f8;
            --portal-surface: #ffffff;
            --portal-surface-soft: #f8fafc;
            --portal-line: #e2e8f0;
            --portal-soft: rgba(22, 50, 69, 0.06);
            --portal-danger: #aa3f35;
            --portal-success: #10b981;
            --portal-warning: #f59e0b;
            --portal-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
            --portal-shadow-hover: 0 22px 48px rgba(15, 23, 42, 0.12);
            --portal-radius: 12px;
            --portal-radius-sm: 8px;
            --portal-space: 16px;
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
            font-family: 'Cairo', 'Inter', sans-serif;
            color: var(--portal-ink);
            background:
                radial-gradient(circle at top right, rgba(22, 50, 69, 0.06), transparent 28%),
                linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
            line-height: 1.6;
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
            outline: 3px solid rgba(47, 97, 125, 0.18);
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
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid var(--portal-line);
            border-radius: var(--portal-radius);
            box-shadow: var(--portal-shadow);
            transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        }

        .portal-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--portal-shadow-hover);
            border-color: rgba(47, 97, 125, 0.18);
        }

        .portal-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 48px;
            padding: 0 18px;
            border: 0;
            border-radius: 12px;
            background: var(--portal-ink);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .portal-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(22, 50, 69, 0.18);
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
            background: rgba(16, 185, 129, 0.14);
            color: var(--portal-success);
        }

        .portal-badge.warn {
            background: rgba(245, 158, 11, 0.14);
            color: var(--portal-warning);
        }

        .portal-badge.danger {
            background: rgba(170, 63, 53, 0.12);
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
            min-height: 48px;
            padding: 0 14px;
            border-radius: 12px;
            border: 1px solid var(--portal-line);
            background: #fff;
            color: var(--portal-ink);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .portal-input:focus {
            border-color: rgba(47, 97, 125, 0.45);
            box-shadow: 0 0 0 4px rgba(47, 97, 125, 0.12);
            outline: none;
        }

        .portal-stack {
            display: grid;
            gap: var(--portal-space);
        }

        .portal-section-shell {
            background: rgba(255, 255, 255, 0.58);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 16px;
            padding: 18px;
            backdrop-filter: blur(10px);
        }

        .portal-data-text {
            font-family: 'Inter', 'Cairo', sans-serif;
            font-variant-numeric: tabular-nums;
        }

        .ltr-content {
            direction: ltr;
            unicode-bidi: plaintext;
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
            background: linear-gradient(90deg, rgba(226, 232, 240, 0.8), rgba(241, 245, 249, 0.96), rgba(226, 232, 240, 0.8));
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
