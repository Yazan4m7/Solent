@extends('layouts.portal')

@php
    $portalLocale = in_array(app()->getLocale(), ['ar', 'en'], true) ? app()->getLocale() : 'ar';
    $portalIsRtl = $portalLocale === 'ar';
    $partnersRoutePrefix = 'portal.';
    $activeTab = in_array(request('tab'), ['statement', 'cases', 'payments'], true) ? request('tab') : 'cases';
    $t = static fn (string $key, array $replace = []) => __("partners_portal.$key", $replace);
    $formatPortalDateDisplay = static fn ($dateValue) => \Illuminate\Support\Carbon::make($dateValue)?->format('j-M, Y') ?? '';
    $primaryPhone = trim((string) ($client->phone ?: $client->clinic_phone ?: ''));
    $statementFrom = $statementFrom ?? now()->startOfMonth()->toDateString();
    $statementTo = $statementTo ?? now()->toDateString();
    $statementTransactions = $statementTransactions ?? collect();
    $statementPayments = $statementPayments ?? collect();
    $statementOpeningBalance = (float) ($statementOpeningBalance ?? 0);
    $statementInvoicesAmount = (float) ($statementInvoicesAmount ?? 0);
    $statementDiscounts = (float) ($statementDiscounts ?? 0);
    $statementAmountPaid = (float) ($statementAmountPaid ?? $statementPayments->sum('amount'));
    $statementBalanceDue = (float) ($statementBalanceDue ?? 0);
    $totalCases = $inProgressCases->count() + $completedCases->count();
    $orderedCases = $inProgressCases->concat($completedCases);
    $casesFrom = request('cases_from', now()->startOfMonth()->toDateString());
    $casesTo = request('cases_to', now()->toDateString());
    $dashboardJsMessages = [
        'loading' => $t('dashboard.loading'),
        'caseEmptyAll' => $t('dashboard.cases.toast.all_empty'),
        'caseEmptyInProgress' => $t('dashboard.cases.toast.in_progress_empty'),
        'caseEmptyCompleted' => $t('dashboard.cases.toast.completed_empty'),
    ];
@endphp

@push('styles')
    <style>
        .dashboard {
            padding: 12px 0 28px;
        }

        .dashboard-shell {
            display: grid;
            gap: 16px;
            background: var(--portal-bg);
            padding: 16px;
            border-radius: 1%;
            box-shadow: none;
        }

        .portal-data-text {
            font-size: 1.4rem;
            line-height: 1;
        }
        .balance-top{
            justify-content: flex-start;
        }

        .header {
            position: relative;
            top: auto;
            z-index: 1;
            padding: 10px 14px;
            background: var(--portal-surface-soft);
            border: 1px solid rgba(226, 232, 240, 0.92);
            border-radius: 16px;
            backdrop-filter: blur(12px);
        }

        .header-main {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            align-items: center;
            gap: 12px;
            direction: ltr;
        }

        .logout-form {
            display: flex;
            align-items: center;
        }

        .logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            padding: 0;
            border-radius: 12px;
            border: 1px solid var(--portal-line);
            background: var(--portal-surface);
            color: var(--portal-ink);
            cursor: pointer;
        }

        .logout svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .header-copy {
            display: grid;
            gap: 6px;
            direction: rtl;
        }

        .identity-top,
        .identity-bottom,
        .balance-top,
        .case-toolbar,
        .entry-head,
        .panel-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .brand-wordmark {
            font-size: 1rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .client-label {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 999px;
            background: var(--portal-soft);
            color: var(--portal-muted);
            font-size: 0.76rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .client-name {
            margin: 0;
            font-size: clamp(1.16rem, 2.8vw, 1.6rem);
            line-height: 1.1;
            font-weight: 800;
        }

        .client-contact {
            display: inline-flex;
            align-items: center;
            color: var(--portal-primary);
        }

        .client-contact .portal-data-text {
            font-size: 1rem;
        }

        .brand-media {
            display: grid;
            place-items: center;
        }

        .brand-logo {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            background: var(--portal-surface);
            border: 1px solid rgba(47, 97, 125, 0.18);
            display: grid;
            place-items: center;
            overflow: hidden;
            box-shadow: var(--panel-shadow);
        }

        .brand-logo img {
            width: auto;
            max-width: 58px;
            max-height: 58px;
            height: auto;
            object-fit: contain;
        }

        .balance {
            position: relative;
            overflow: hidden;
            padding: 16px 18px;
            background: var(--portal-surface);
            color: var(--portal-ink);
            border: 1px solid var(--portal-line);
        }

        .balance-top h1,
        .panel-title h2 {
            margin: 0;
            font-weight: 800;
        }

        .balance-top h1 {
            font-size: 0.9rem;
            color: var(--portal-muted);
        }

        .currency,
        .period-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            padding: 5px 9px;
            border-radius: 999px;
            background: var(--portal-soft);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .period-pill {
            background: var(--portal-soft);
            color: var(--portal-muted);
        }

        .period-pill .portal-data-text,
        .field .portal-data-text,
        .summary-item .portal-data-text,
        .meta .portal-data-text,
        .entry-head .portal-data-text,
        .case-reference-date.portal-data-text {
            font-size: 1rem;
        }

        .balance-value {
            position: relative;
            z-index: 1;
            margin: 0;
            font-size: clamp(2.2rem, 6vw, 3.2rem);
            line-height: 0.95;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .balance-sub {
            position: relative;
            z-index: 1;
            margin: 4px 0 0;
            color: var(--portal-muted);
            font-size: 0.84rem;
            line-height: 1.35;
        }

        .glance {
            position: relative;
            z-index: 1;
            margin-top: 10px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.8rem;
        }

        .glance-item {
            min-width: 0;
            padding: 10px 11px;
            border-radius: 10px;
            background: var(--portal-soft);
            border: 1px solid var(--portal-line);
        }

        .glance-item strong {
            display: block;
            margin-bottom: 1px;
            line-height: 0.95;
            font-size: 1.4rem;
        }

        .glance-item span {
            display: block;
            color: var(--portal-muted);
            font-size: 0.72rem;
            line-height: 1.2;
        }

        .tabs-shell {
            display: grid;
            gap: 12px;
        }

        .tabs {
            position: sticky;
            top: 12px;
            z-index: 25;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            padding: 5px;
            background: var(--portal-surface);
            border: 1px solid rgba(226, 232, 240, 0.94);
            border-radius: 16px;
            backdrop-filter: blur(14px);
        }

        .tab {
            border: 0;
            background: transparent;
            border-radius: 12px;
            padding: 11px 10px;
            color: var(--portal-muted);
            font-weight: 700;
            cursor: pointer;
            transition: .24s;
        }

        .tab[aria-selected=true] {
            color: var(--portal-ink);
            background: var(--portal-primary);
            color: var(--on-primary);
            box-shadow: none;
        }

        .viewport {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            transition: height .35s ease;
            direction: ltr;
        }

        .track {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: 100%;
            transition: transform .36s ease;
            direction: ltr;
        }

        .panel {
            min-width: 0;
            direction: rtl;
        }

        .panel-shell {
            display: grid;
            gap: 12px;
        }

        .panel-title {
            position: relative;
            z-index: 1;
        }

        .title-copy {
            display: grid;
            gap: 6px;
            justify-items: start;
        }

        .loader {
            position: absolute;
            inset: 0;
            display: grid;
            gap: 12px;
            align-content: start;
            padding: 18px;
            background: var(--portal-surface-soft);
            border-radius: 20px;
            opacity: 0;
            pointer-events: none;
            transition: opacity .24s ease;
            z-index: 4;
        }

        .dashboard-root[data-ready=false] .loader,
        .dashboard-root[data-loading=true] .loader {
            opacity: 1;
        }

        .dashboard-root[data-ready=false] .panel-content,
        .dashboard-root[data-loading=true] .panel-content {
            opacity: .35;
        }

        .loader .portal-skeleton-block {
            height: 72px;
        }

        .filter-shell,
        .summary-grid,
        .list {
            display: grid;
            gap: 12px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 16px;
            row-gap: 10px;
        }

        .field {
            display: grid;
            min-width: 0;
            gap: 8px;
        }

        .field label {
            color: var(--portal-muted);
            font-size: 0.8rem;
            font-weight: 700;
        }

        .actions,
        .case-filters,
        .case-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .actions .portal-button {
            min-width: 0;
            min-height: 38px;
            padding: 0 12px;
        }

        .case-toolbar-shell {
            display: grid;
            gap: 10px;
        }

        .case-range-field {
            display: grid;
            gap: 8px;
        }

        .case-range-field label {
            color: var(--portal-muted);
            font-size: 0.8rem;
            font-weight: 700;
        }

        .case-range-inputs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr)) auto;
            gap: 8px;
            align-items: center;
        }

        .case-range-field .portal-input {
            min-height: 40px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .summary-item {
            padding: 14px;
            border-radius: 14px;
            background: var(--portal-soft);
            border: 1px solid rgba(191, 219, 254, 0.8);
            box-shadow: var(--panel-shadow);
        }

        .entry-card,
        .payment-card {
            padding: 13px;
            border-radius: 12px;
            background: var(--portal-surface);
            border: 1px solid rgba(226, 232, 240, 0.92);
        }

        .entry-card,
        .payment-card {
            display: grid;
            gap: 12px;
        }

        .summary-item span,
        .meta span {
            display: block;
            color: var(--portal-muted);
            font-size: 0.76rem;
            margin-bottom: 4px;
        }

        .summary-item strong,
        .meta strong {
            display: block;
            font-size: 1.02rem;
            font-weight: 800;
        }

        .entry-type,
        .payment-amount {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
        }

        .entry-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .case-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 8px;
        }

        .case-filter {
            border: 1px solid rgba(226, 232, 240, 0.96);
            background: var(--portal-surface);
            color: var(--portal-muted);
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .case-filter.is-active {
            color: var(--portal-ink);
            background: var(--portal-soft);
            border-color: rgba(47, 97, 125, 0.22);
        }

        .cases {
            display: grid;
            gap: 12px;
        }

        .case-card {
            display: grid;
            gap: 10px;
            padding: 12px;
            border: 1px solid rgba(226, 232, 240, 0.92);
            border-radius: 12px;
            background: var(--portal-surface);
        }

        .case-summary,
        .case-main-copy,
        .case-jobs {
            display: grid;
            gap: 6px;
        }

        .case-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: flex-start;
        }

        .case-meta {
            display: flex;
            align-items: flex-start;
        }

        .case-name {
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
        }

        .case-stage-strip {
            display: inline-flex;
            align-items: flex-end;
            gap: 6px;
            flex-wrap: wrap;
        }

        .case-stage-strip:empty {
            display: none;
        }

        .case-reference-date {
            color: var(--portal-muted);
            font-size: 0.74rem;
            line-height: 1;
            opacity: 0.9;
        }

        .case-expand-row {
            display: flex;
            justify-content: flex-end;
        }

        .case-expand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 30px;
            padding: 0 11px;
            border: 1px solid rgba(47, 97, 125, 0.16);
            border-radius: 999px;
            background: rgba(47, 97, 125, 0.04);
            color: var(--portal-ink);
            cursor: pointer;
            font-weight: 700;
            font-size: 0.84rem;
        }

        .case-toggle {
            color: var(--portal-muted);
            transition: transform .2s ease;
        }

        .case-card.is-open .case-toggle {
            transform: rotate(180deg);
        }

        .case-body {
            display: grid;
            gap: 10px;
        }

        .case-body[hidden] {
            display: none !important;
        }

        .case-jobs-shell {
            overflow-x: auto;
            direction: ltr;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 10px;
            background: var(--portal-surface-soft);
        }

        .case-jobs-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            direction: ltr;
        }

        .case-jobs-table th,
        .case-jobs-table td {
            padding: 10px 12px;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid rgba(226, 232, 240, 0.92);
            font-size: 0.82rem;
        }

        .case-jobs-table th {
            color: var(--portal-muted);
            font-size: 0.74rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .case-jobs-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .case-job-status-cell {
            color: var(--portal-primary);
            font-weight: 700;
            white-space: nowrap;
        }

        .case-job-others {
            display: grid;
            gap: 4px;
            color: var(--portal-muted);
        }

        .case-job-empty {
            color: var(--portal-muted);
        }

        .case-foot {
            display: flex;
            justify-content: flex-start;
            direction: ltr;
        }

        .case-reference {
            color: var(--portal-muted);
            font-size: 0.78rem;
            line-height: 1;
            opacity: 0.9;
        }

        .empty {
            padding: 18px 14px;
            text-align: center;
            color: var(--portal-muted);
            border: 1px dashed rgba(203, 213, 225, 0.9);
            border-radius: 12px;
            background: var(--portal-surface);
        }

        body.portal-ltr .header-copy {
            direction: ltr;
            text-align: left;
        }

        body.portal-ltr .logout-form {
            order: 3;
            justify-content: flex-end;
        }

        body.portal-ltr .brand-media {
            order: 1;
        }

        body.portal-ltr .header-copy {
            order: 2;
        }

        body.portal-ltr .panel,
        body.portal-ltr .panel-shell,
        body.portal-ltr .case-card,
        body.portal-ltr .entry-card,
        body.portal-ltr .payment-card,
        body.portal-ltr .balance,
        body.portal-ltr .field,
        body.portal-ltr .summary-item,
        body.portal-ltr .meta,
        body.portal-ltr .title-copy {
            direction: ltr;
            text-align: left;
        }

        body.portal-ltr .identity-top,
        body.portal-ltr .identity-bottom,
        body.portal-ltr .balance-top,
        body.portal-ltr .case-toolbar,
        body.portal-ltr .entry-head,
        body.portal-ltr .panel-foot,
        body.portal-ltr .case-stage-strip,
        body.portal-ltr .case-range-inputs {
            direction: ltr;
        }
        .identity-top{
            gap: 7.5rem;
        }

        body.portal-ltr .case-meta {
            justify-content: flex-end;
        }
        .entry-card{

        }

        body.portal-ltr .case-head {
            direction: ltr;
        }

        body.portal-ltr .case-jobs-shell,
        body.portal-ltr .case-jobs-table {
            direction: ltr;
        }

        @media (min-width: 640px) {
            .summary-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (min-width: 768px) {
            .filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                align-items: end;
            }

            .filter-grid .actions {
                grid-column: auto;
            }

            .entry-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .dashboard-shell {
                gap: 18px;
                padding: 18px;
            }

            .brand-logo {
                width: 80px;
                height: 80px;
            }

            .brand-logo img {
                max-width: 62px;
                max-height: 62px;
            }
        }

        @media (max-width: 767.98px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .dashboard {
                padding: 10px 0 22px;
            }

            .dashboard-shell {
                gap: 12px;
                padding: 12px;
            }

            .header {
                padding: 9px 11px;
            }

            .header-main {
                grid-template-columns: auto minmax(0, 1fr);
            }

            .brand-media {
                display: none;
            }

            .brand-wordmark {
                font-size: 0.92rem;
            }

            .client-label {
                font-size: 0.68rem;
                padding: 4px 8px;
            }

            .client-name {
                font-size: 1.04rem;
            }

            .client-contact .portal-data-text {
                font-size: 0.92rem;
            }

            .logout {
                width: 34px;
                height: 34px;
            }

            .balance {
                padding: 14px;
            }

            .currency,
            .period-pill {
                font-size: 0.72rem;
                padding: 4px 8px;
            }

            .period-pill .portal-data-text,
            .field .portal-data-text,
            .summary-item .portal-data-text,
            .meta .portal-data-text,
            .entry-head .portal-data-text,
            .case-reference-date.portal-data-text {
                font-size: 0.88rem;
            }

            .balance-value {
                font-size: clamp(1.95rem, 10vw, 2.5rem);
            }

            .balance-sub {
                font-size: 0.78rem;
            }

            .glance-item {
                padding: 9px 8px;
            }

            .glance-item strong {
                font-size: 1.15rem;
            }

            .glance-item span {
                font-size: 0.64rem;
            }

            .tabs {
                top: 8px;
                gap: 6px;
                padding: 4px;
                border-radius: 14px;
            }

            .tab {
                padding: 10px 8px;
                font-size: 0.83rem;
            }

            .filter-grid .actions {
                grid-column: 1 / -1;
                width: 100%;
            }

            .actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .case-range-inputs {
                grid-template-columns: 1fr;
            }

            .actions .portal-button {
                width: 100%;
                min-height: 44px;
                padding: 0 10px;
                font-size: 0.8rem;
                white-space: nowrap;
            }

            .summary-item,
            .entry-card,
            .payment-card,
            .case-card {
                padding: 11px;
            }

            .summary-item span,
            .meta span {
                font-size: 0.72rem;
            }

            .summary-item strong,
            .meta strong {
                font-size: 0.9rem;
            }

            .case-toolbar,
            .entry-head,
            .identity-top,
            .identity-bottom {
                align-items: center;
            }

            .case-head {
                gap: 8px;
            }

            .case-meta {
                gap: 0;
            }

            .entry-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .case-jobs-table {
                min-width: 650px;
            }

            .case-jobs-table th,
            .case-jobs-table td {
                padding: 5px 4px;
                font-size: 0.68rem;
                line-height: 1.1;
            }

            .case-reference {
                font-size: 0.72rem;
            }

            .case-expand {
                min-height: 44px;
                padding: 0 10px;
                font-size: 0.8rem;
            }
        }
    </style>
@endpush

@section('content')
    <main class="dashboard dashboard-root" id="portal-dashboard" data-ready="false" data-loading="false" data-active-tab="{{ $activeTab }}">
        <div class="portal-wrap">
            <div class="dashboard-shell">
                @if ($errors->any())
                    <div class="portal-card" role="alert" style="padding: 16px; color: var(--portal-danger)">{{ $errors->first() }}</div>
                @endif
                <header class="header">
                    <div class="header-main">
                        <form method="POST" action="{{ route($partnersRoutePrefix.'logout') }}" class="logout-form">
                            @csrf
                            <input type="hidden" name="lang" value="{{ $portalLocale }}">
                            <button type="submit" class="logout" aria-label="{{ $t('meta.logout') }}" title="{{ $t('meta.logout') }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3v8" />
                                    <path d="M8.5 5.5a7 7 0 1 0 7 0" />
                                </svg>
                                <span class="sr-only">{{ $t('meta.logout') }}</span>
                            </button>
                        </form>
                        <div class="header-copy">
                            <div class="identity-top">
                                <strong class="brand-wordmark">{{ $brandingName ?? config('branding.defaults.name', 'Solent') }}</strong>
                                <span class="client-label">{{ $t('meta.portal_name') }}</span>
                            </div>
                            <div class="identity-bottom">
                                <h1 class="client-name">{{ $t('meta.doctor_prefix') }} {{ $client->name }}</h1>
                                @if ($primaryPhone !== '')
                                    <span class="client-contact"><span class="ltr-content portal-data-text" dir="ltr">{{ $primaryPhone }}</span></span>
                                @endif
                            </div>
                        </div>
                        <div class="brand-media">
                            <div class="brand-logo"><img src="{{ asset($brandingLogoPath ?? config('branding.defaults.logo_path')) }}" alt="{{ $brandingName ?? config('branding.defaults.name', 'Solent') }}"></div>
                        </div>
                    </div>
                </header>

                <section class="portal-card balance" aria-labelledby="balance-title">

                    <p class="balance-value portal-data-text ltr-content{{ $currentBalance < 0 ? ' solent-negative' : '' }}" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format((float) $currentBalance, 3) }}</p><div class="balance-top"><h1 id="balance-title">{{ $t('dashboard.current_balance') }}</h1><span class="currency portal-data-text">JOD</span></div>
                    <p class="balance-sub">{{ $t('dashboard.live_balance') }}</p>
                    <div class="glance">
                        <div class="glance-item"><strong class="portal-data-text">{{ $inProgressCases->count() }}</strong><span>{{ $t('dashboard.in_progress_cases') }}</span></div>
                        <div class="glance-item"><strong class="portal-data-text">{{ $completedCases->count() }}</strong><span>{{ $t('dashboard.completed_cases') }}</span></div>
                        <div class="glance-item"><strong class="portal-data-text">{{ \App\View\Presenters\DisplayNumber::format((float) $statementAmountPaid, 2) }}</strong><span>{{ $t('dashboard.period_payments') }}</span></div>
                    </div>
                </section>

                <section class="tabs-shell" id="portal-tabs">
                    <div class="tabs" role="tablist" aria-label="{{ $t('dashboard.tabs.aria_label') }}">
                        <button type="button" class="tab" role="tab" id="tab-statement" aria-controls="panel-statement" aria-selected="{{ $activeTab === 'statement' ? 'true' : 'false' }}" data-tab="statement">{{ $t('dashboard.tabs.statement') }}</button>
                        <button type="button" class="tab" role="tab" id="tab-cases" aria-controls="panel-cases" aria-selected="{{ $activeTab === 'cases' ? 'true' : 'false' }}" data-tab="cases">{{ $t('dashboard.tabs.cases') }}</button>
                        <button type="button" class="tab" role="tab" id="tab-payments" aria-controls="panel-payments" aria-selected="{{ $activeTab === 'payments' ? 'true' : 'false' }}" data-tab="payments">{{ $t('dashboard.tabs.payments') }}</button>
                    </div>

                    <div class="viewport" id="portal-panels-viewport">
                        <div class="track" id="portal-panels-track">
                            <section class="panel" id="panel-statement" role="tabpanel" aria-labelledby="tab-statement" data-panel="statement" tabindex="0">
                                <div class="loader" aria-hidden="true"><div class="portal-skeleton-block"></div><div class="portal-skeleton-block"></div><div class="portal-skeleton-block"></div></div>
                                <div class="panel-shell panel-content">
                                    <div class="portal-section-shell filter-shell">
                                        <form method="GET" action="{{ route($partnersRoutePrefix.'dashboard') }}#portal-tabs" class="filter-grid" data-loading-form>
                                            <input type="hidden" name="lang" value="{{ $portalLocale }}">
                                            <input type="hidden" name="tab" value="statement">
                                            <div class="field"><label for="statement-from">{{ $t('dashboard.filters.from') }}</label><input dir="ltr" id="statement-from" type="date" name="from" value="{{ $statementFrom }}" class="portal-input portal-data-text"></div>
                                            <div class="field"><label for="statement-to">{{ $t('dashboard.filters.to') }}</label><input dir="ltr" id="statement-to" type="date" name="to" value="{{ $statementTo }}" class="portal-input portal-data-text"></div>
                                            <div class="actions"><button type="submit" class="portal-button">{{ $t('dashboard.filters.apply') }}</button></div>
                                        </form>
                                    </div>
                                    <div class="summary-grid">
                                        <div class="summary-item"><span>{{ $t('dashboard.statement.total_invoices') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format((float) $statementInvoicesAmount, 2) }} JOD</strong></div>
                                        <div class="summary-item"><span>{{ $t('dashboard.statement.total_payments') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format((float) $statementAmountPaid, 2) }} JOD</strong></div>
                                    </div>
                                    @php
                                        $hasDiscounts = (float) $statementDiscounts !== 0.0;
                                    @endphp


                                    <div class="list">
                                        @php $statementRunningBalance = (float) $statementOpeningBalance; @endphp
                                        @if ($statementTransactions->isEmpty())
                                            <div class="empty">{{ $t('dashboard.statement.no_activity') }}</div>
                                        @else
                                            @foreach ($statementTransactions as $transaction)
                                                @php
                                                    $isInvoiceLike = $transaction instanceof \App\invoice;
                                                    $statementRunningBalance = $isInvoiceLike ? $statementRunningBalance + (float) $transaction->amount : $statementRunningBalance - (float) $transaction->amount;
                                                    $transactionLabel = $isInvoiceLike ? (isset($transaction->case) ? $t('dashboard.statement.invoice') : $t('dashboard.statement.discount')) : $t('dashboard.statement.payment');
                                                    $transactionDescription = $isInvoiceLike
                                                        ? (
                                                            isset($transaction->case)
                                                                ? (
                                                                    $transaction->rejection_invoice == 1
                                                                        ? $transaction->case->patient_name.' / '.$t('dashboard.statement.rejected_suffix')
                                                                        : trim(str_replace(['/ تعديل', '/ Edit', ' / تعديل', ' / Edit'], '', $transaction->case->patient_name))
                                                                )
                                                                : $transaction->discount_title
                                                        )
                                                        : ($transaction->notes ?: $transaction->additional_notes ?: $t('dashboard.statement.recorded_payment'));
                                                    $transactionCreatedAt = \Illuminate\Support\Carbon::make($transaction->created_at);
                                                    $transactionDate = $transactionCreatedAt ? $transactionCreatedAt->format('Y-m-d H:i') : '-';
                                                    $isOpeningBalanceAdjustment = $isInvoiceLike
                                                        && ! isset($transaction->case)
                                                        && (
                                                            str_contains(strtolower((string) $transaction->discount_title), 'opening')
                                                            || str_contains((string) $transaction->discount_title, 'افتتاح')
                                                        );
                                                    $transactionDebit = $isInvoiceLike ? \App\View\Presenters\DisplayNumber::format((float) $transaction->amount, 2) . ' JOD' : '-';
                                                    $transactionCredit = $isInvoiceLike ? '-' : \App\View\Presenters\DisplayNumber::format((float) $transaction->amount, 2) . ' JOD';
                                                    $transactionReference = '-';

                                                    if ($isInvoiceLike && isset($transaction->case)) {
                                                        $transactionReference = '#' . $transaction->case_id;
                                                    } elseif (! $isInvoiceLike) {
                                                        $transactionReference = '#' . $transaction->id;
                                                    }
                                                @endphp
                                                <article class="portal-card entry-card">
                                                    <div class="entry-head">
                                                        <div class="entry-type">
                                                            @if (! $isOpeningBalanceAdjustment)
                                                                <span class="portal-badge {{ $isInvoiceLike ? 'warn' : 'success' }}">{{ $transactionLabel }}</span>
                                                            @endif
                                                            <strong>{{ $transactionDescription }}</strong>
                                                        </div>
                                                        <span class="period-pill portal-data-text ltr-content" dir="ltr">{{ $transactionDate }}</span>
                                                    </div>
                                                    <div class="entry-grid">
                                                        <div class="meta"><span>{{ $t('dashboard.statement.value') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ $transactionDebit }}</strong></div>
                                                        <div class="meta"><span>{{ $t('dashboard.statement.payment_value') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ $transactionCredit }}</strong></div>
                                                        <div class="meta"><span>{{ $t('dashboard.statement.balance') }}</span><strong class="portal-data-text ltr-content{{ $statementRunningBalance < 0 ? ' solent-negative' : '' }}" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format((float) $statementRunningBalance, 2) }} JOD</strong></div>
                                                        <div class="meta">
                                                            <span>{{ $t('dashboard.statement.reference') }}</span>
                                                            <strong class="portal-data-text ltr-content" dir="ltr">{{ $transactionReference }}</strong>
                                                        </div>
                                                    </div>
                                                </article>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </section>

                            <section class="panel" id="panel-cases" role="tabpanel" aria-labelledby="tab-cases" data-panel="cases" tabindex="0">
                                <div class="loader" aria-hidden="true"><div class="portal-skeleton-block"></div><div class="portal-skeleton-block"></div><div class="portal-skeleton-block"></div></div>
                                <div class="panel-shell panel-content">
                                    <div class="panel-title"><div class="title-copy"><h2>{{ $t('dashboard.cases.title') }}</h2><span class="period-pill"><span>{{ $t('dashboard.cases.total_cases') }}</span><span class="portal-data-text">{{ $totalCases }}</span></span></div></div>
                                    <div class="portal-section-shell case-toolbar-shell">
                                        <div class="case-toolbar">
                                            <div class="case-filters" role="group" aria-label="{{ $t('dashboard.cases.filters.group_label') }}">
                                                <button type="button" class="case-filter is-active" data-case-filter="all">{{ $t('dashboard.cases.filters.all') }} (<span data-case-count-all>{{ $totalCases }}</span>)</button>
                                                <button type="button" class="case-filter" data-case-filter="in-progress">{{ $t('dashboard.cases.filters.in_progress') }} (<span data-case-count-in-progress>{{ $inProgressCases->count() }}</span>)</button>
                                                <button type="button" class="case-filter" data-case-filter="completed">{{ $t('dashboard.cases.filters.completed') }} (<span data-case-count-completed>{{ $completedCases->count() }}</span>)</button>
                                            </div>
                                        </div>
                                        <div class="filter-grid">
                                            <div class="field"><label for="cases-date-from">{{ $t('dashboard.filters.from') }}</label><input dir="ltr" id="cases-date-from" type="date" class="portal-input portal-data-text" data-case-date-from value="{{ $casesFrom }}"></div>
                                            <div class="field"><label for="cases-date-to">{{ $t('dashboard.filters.to') }}</label><input dir="ltr" id="cases-date-to" type="date" class="portal-input portal-data-text" data-case-date-to value="{{ $casesTo }}"></div>
                                            <div class="actions"><button type="button" class="portal-button" data-case-date-apply>{{ $t('dashboard.filters.apply') }}</button></div>
                                        </div>
                                    </div>
                                    <div class="cases" id="portal-cases-grid">
                                        @if ($orderedCases->isEmpty())
                                            <div class="empty">{{ $t('dashboard.cases.no_cases') }}</div>
                                        @else
                                            @foreach ($orderedCases as $case)
                                                @php
                                                    $isCompletedCase = ! is_null($case->actual_delivery_date);
                                                    $caseStatusKey = $isCompletedCase ? 'completed' : 'in-progress';
                                                    $caseStatusBadgeClass = $isCompletedCase ? 'success' : 'warn';
                                                    $caseStatusLabel = $t('dashboard.cases.status.'.$caseStatusKey);
                                                    $caseDateValue = $isCompletedCase ? $case->actual_delivery_date : $case->initial_delivery_date;
                                                    $caseReferenceDate = \Illuminate\Support\Carbon::make($caseDateValue);
                                                    $caseReferenceDate = $caseReferenceDate ? $caseReferenceDate->format('Y-m-d H:i') : '-';
                                                    $caseFilterDate = \Illuminate\Support\Carbon::make($caseDateValue);
                                                    $caseFilterDate = $caseFilterDate ? $caseFilterDate->format('Y-m-d') : '';
                                                    $caseExpectedDate = \Illuminate\Support\Carbon::make($case->initial_delivery_date);
                                                    $caseExpectedDate = $caseExpectedDate ? $caseExpectedDate->format('Y-m-d H:i') : '-';
                                                    $caseStageName = trim((string) $case->status());
                                                    $caseReference = '#'.($case->case_id ?: $case->id);

                                                    foreach (['Waiting in ', 'Active in '] as $statusPrefix) {
                                                        if (strpos($caseStageName, $statusPrefix) === 0) {
                                                            $caseStageName = substr($caseStageName, strlen($statusPrefix));
                                                            break;
                                                        }
                                                    }

                                                    if (stripos($caseStageName, 'Assigned') === 0) {
                                                        $caseStageName = 'Delivery';
                                                    }

                                                    if (strcasecmp($caseStageName, 'Completed') === 0) {
                                                        $caseStageName = '';
                                                    }

                                                    $caseJobs = $case->jobs->sortBy(function ($job) {
                                                        return $job->stage == -1 ? 99 : (int) $job->stage;
                                                    })->values();
                                                @endphp
                                                <article class="case-card" data-case-status="{{ $caseStatusKey }}" data-case-date="{{ $caseFilterDate }}">
                                                    <div class="case-summary">
                                                        <div class="case-head">
                                                            <div class="case-main-copy">
                                                                <p class="case-name">{{ $case->patient_name }}</p>
                                                                <div class="case-stage-strip">
                                                                    @if ($caseStageName !== '')
                                                                        <span class="portal-badge">{{ $caseStageName }}</span>
                                                                    @endif
                                                                    <span class="case-reference-date portal-data-text ltr-content" dir="ltr">{{ $caseReferenceDate }}</span>
                                                                </div>
                                                            </div>
                                                            <div class="case-meta">
                                                                <span class="portal-badge {{ $caseStatusBadgeClass }}">{{ $caseStatusLabel }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="case-expand-row">
                                                        <button type="button" class="case-expand" data-case-toggle aria-expanded="false">
                                                            <span>{{ $t('dashboard.cases.details') }}</span>
                                                            <span class="case-toggle">&#9662;</span>
                                                        </button>
                                                    </div>
                                                    <div class="case-body" hidden>
                                                        <div class="case-grid">
                                                            <div class="meta"><span>{{ $t('dashboard.cases.expected_delivery') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ $caseExpectedDate }}</strong></div>
                                                        </div>
                                                        <div class="case-jobs">
                                                            <div class="case-jobs-shell">
                                                                <table class="case-jobs-table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>{{ $t('dashboard.cases.job_headers.unit_num') }}</th>
                                                                            <th>{{ $t('dashboard.cases.job_headers.job_type') }}</th>
                                                                            <th>{{ $t('dashboard.cases.job_headers.material') }}</th>
                                                                            <th>{{ $t('dashboard.cases.job_headers.color') }}</th>
                                                                            <th>{{ $t('dashboard.cases.job_headers.style') }}</th>
                                                                            <th>{{ $t('dashboard.cases.job_headers.status') }}</th>
                                                                            <th>{{ $t('dashboard.cases.job_headers.others') }}</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse ($caseJobs as $job)
                                                                            @php
                                                                                $jobTypeName = data_get($job, 'jobType.name', '-');
                                                                                $jobMaterialName = data_get($job, 'material.name', '-');
                                                                                $jobColor = blank($job->color) || $job->color === '0' ? $t('dashboard.cases.job_tokens.no_color') : $job->color;
                                                                                $jobStyle = filled($job->style) ? $job->style : '-';
                                                                                $jobStatus = $job->status();
                                                                                $jobOtherDetails = collect();

                                                                                foreach (collect(data_get($job, 'abutmentDelivery', [])) as $delivery) {
                                                                                    $deliveryDetails = array_values(array_filter([
                                                                                        data_get($delivery, 'implant.name'),
                                                                                        data_get($delivery, 'abutment.name'),
                                                                                        data_get($delivery, 'code'),
                                                                                    ], function ($value) {
                                                                                        return filled($value);
                                                                                    }));

                                                                                    $jobOtherDetails->push($deliveryDetails ? implode(' - ', $deliveryDetails) : $t('dashboard.cases.job_tokens.none'));
                                                                                }

                                                                                foreach (collect(data_get($job, 'originalJob.abutmentDelivery', [])) as $delivery) {
                                                                                    $deliveryDetails = array_values(array_filter([
                                                                                        data_get($delivery, 'implant.name'),
                                                                                        data_get($delivery, 'abutment.name'),
                                                                                        data_get($delivery, 'code'),
                                                                                    ], function ($value) {
                                                                                        return filled($value);
                                                                                    }));

                                                                                    $jobOtherDetails->push($deliveryDetails ? implode(' - ', $deliveryDetails) : $t('dashboard.cases.job_tokens.none'));
                                                                                }

                                                                                if ((int) data_get($job, 'jobType.id') === 6 && filled(data_get($job, 'abutmentR.name'))) {
                                                                                    $jobOtherDetails->push($t('dashboard.cases.job_tokens.abutment_type', ['name' => data_get($job, 'abutmentR.name')]));
                                                                                }

                                                                                if ($job->has_been_rejected) {
                                                                                    $jobOtherDetails->push($t('dashboard.cases.job_tokens.rejected'));
                                                                                }

                                                                                if ($job->is_repeat) {
                                                                                    $jobOtherDetails->push($t('dashboard.cases.job_tokens.repeat'));
                                                                                }

                                                                                if ($job->is_modification) {
                                                                                    $jobOtherDetails->push($t('dashboard.cases.job_tokens.modification'));
                                                                                }

                                                                                if ($job->is_redo) {
                                                                                    $jobOtherDetails->push($t('dashboard.cases.job_tokens.redo'));
                                                                                }

                                                                                if (filled($job->redone_job_id)) {
                                                                                    $jobOtherDetails->push($t('dashboard.cases.job_tokens.redo_below'));
                                                                                }

                                                                                $jobOtherDetails = $jobOtherDetails->filter(function ($value) {
                                                                                    return filled($value);
                                                                                })->values();
                                                                            @endphp
                                                                            <tr>
                                                                                <td class="ltr-content">{{ $job->unit_num ?: '-' }}</td>
                                                                                <td>{{ $jobTypeName }}</td>
                                                                                <td>{{ $jobMaterialName }}</td>
                                                                                <td>{{ $jobColor }}</td>
                                                                                <td>{{ $jobStyle }}</td>
                                                                                <td class="case-job-status-cell">{{ $jobStatus }}</td>
                                                                                <td>
                                                                                    @if ($jobOtherDetails->isEmpty())
                                                                                        <span class="case-job-empty">-</span>
                                                                                    @else
                                                                                        <div class="case-job-others">
                                                                                            @foreach ($jobOtherDetails as $jobOtherDetail)
                                                                                                <span>{{ $jobOtherDetail }}</span>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                        @empty
                                                                            <tr>
                                                                                <td colspan="7" class="case-job-empty">{{ $t('dashboard.cases.no_jobs') }}</td>
                                                                            </tr>
                                                                        @endforelse
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="case-foot">
                                                        <span class="case-reference ltr-content" dir="ltr">{{ $caseReference }}</span>
                                                    </div>
                                                </article>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="empty" id="portal-cases-empty" hidden>{{ $t('dashboard.cases.no_filter_cases') }}</div>
                                </div>
                            </section>

                            <section class="panel" id="panel-payments" role="tabpanel" aria-labelledby="tab-payments" data-panel="payments" tabindex="0">
                                <div class="loader" aria-hidden="true"><div class="portal-skeleton-block"></div><div class="portal-skeleton-block"></div><div class="portal-skeleton-block"></div></div>
                                <div class="panel-shell panel-content">
                                    <div class="panel-title"><div class="title-copy"><h2>{{ $t('dashboard.payments.title') }}</h2><span class="period-pill"><span>{{ $t('dashboard.payments.count') }}</span><span class="portal-data-text">{{ $statementPayments->count() }}</span></span></div></div>
                                    <div class="portal-section-shell filter-shell">
                                        <form method="GET" action="{{ route($partnersRoutePrefix.'dashboard') }}#portal-tabs" class="filter-grid" data-loading-form>
                                            <input type="hidden" name="lang" value="{{ $portalLocale }}">
                                            <input type="hidden" name="tab" value="payments">
                                            <div class="field"><label for="payments-from">{{ $t('dashboard.filters.from') }}</label><input dir="ltr" id="payments-from" type="date" name="from" value="{{ $statementFrom }}" class="portal-input portal-data-text"></div>
                                            <div class="field"><label for="payments-to">{{ $t('dashboard.filters.to') }}</label><input dir="ltr" id="payments-to" type="date" name="to" value="{{ $statementTo }}" class="portal-input portal-data-text"></div>
                                            <div class="actions"><button type="submit" class="portal-button">{{ $t('dashboard.filters.apply') }}</button></div>
                                        </form>
                                    </div>
                                    <div class="summary-grid">
                                        <div class="summary-item"><span>{{ $t('dashboard.payments.total_period') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format((float) $statementPayments->sum('amount'), 2) }} JOD</strong></div>
                                        <div class="summary-item"><span>{{ $t('dashboard.statement.balance_until', ['date' => $statementTo]) }}</span><strong class="portal-data-text ltr-content{{ $statementBalanceDue < 0 ? ' solent-negative' : '' }}" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format((float) $statementBalanceDue, 2) }} JOD</strong></div>
                                    </div>
                                    <div class="list">
                                        @if ($statementPayments->isEmpty())
                                            <div class="empty">{{ $t('dashboard.payments.no_payments') }}</div>
                                        @else
                                            @foreach ($statementPayments->sortByDesc('created_at') as $payment)
                                                <article class="portal-card payment-card">
                                                    <div class="entry-head"><div class="payment-amount"><span class="portal-badge success">{{ $t('dashboard.statement.payment') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format((float) $payment->amount, 2) }} JOD</strong></div><span class="period-pill portal-data-text ltr-content" dir="ltr">{{ \Illuminate\Support\Carbon::parse($payment->created_at)->format('Y-m-d H:i') }}</span></div>
                                                    <div class="entry-grid">
                                                        <div class="meta"><span>{{ $t('dashboard.payments.payment_number') }}</span><strong class="portal-data-text ltr-content" dir="ltr">#{{ $payment->id }}</strong></div>
                                                        <div class="meta"><span>{{ $t('dashboard.payments.note') }}</span><strong>{{ $payment->notes ?: '-' }}</strong></div>
                                                        <div class="meta"><span>{{ $t('dashboard.payments.additional_details') }}</span><strong>{{ $payment->additional_notes ?: '-' }}</strong></div>
                                                        <div class="meta"><span>{{ $t('dashboard.payments.date') }}</span><strong class="portal-data-text ltr-content" dir="ltr">{{ \Illuminate\Support\Carbon::parse($payment->created_at)->format('Y-m-d') }}</strong></div>
                                                    </div>
                                                </article>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        (function(){const root=document.getElementById('portal-dashboard');if(!root)return;const tabs=[...document.querySelectorAll('.tab')],panels=[...document.querySelectorAll('.panel')],track=document.getElementById('portal-panels-track'),viewport=document.getElementById('portal-panels-viewport'),caseFilters=[...document.querySelectorAll('.case-filter')],caseCards=[...document.querySelectorAll('.case-card')],caseToggleButtons=[...document.querySelectorAll('[data-case-toggle]')],toastArea=document.getElementById('portal-toast-area'),forms=[...document.querySelectorAll('[data-loading-form]')],caseDateFrom=document.querySelector('[data-case-date-from]'),caseDateTo=document.querySelector('[data-case-date-to]'),caseDateApply=document.querySelector('[data-case-date-apply]'),allCountNode=document.querySelector('[data-case-count-all]'),inProgressCountNode=document.querySelector('[data-case-count-in-progress]'),completedCountNode=document.querySelector('[data-case-count-completed]'),messages=@json($dashboardJsMessages),order=['statement','cases','payments'];let active=root.dataset.activeTab||'cases',activeCaseFilter='all';
            function toast(message,variant=''){if(!toastArea||!message)return;const t=document.createElement('div');t.className='portal-toast'+(variant?' '+variant:'');t.textContent=message;toastArea.appendChild(t);requestAnimationFrame(()=>t.classList.add('show'));setTimeout(()=>{t.classList.remove('show');setTimeout(()=>t.remove(),260)},2400)}
            function syncHeight(){const current=panels.find(panel=>panel.dataset.panel===active);if(current&&viewport)viewport.style.height=current.offsetHeight+'px'}
            function activate(tabName,replace=true){const index=order.indexOf(tabName);if(index===-1||!track)return;active=tabName;root.dataset.activeTab=tabName;tabs.forEach(tab=>tab.setAttribute('aria-selected',tab.dataset.tab===tabName?'true':'false'));track.style.transform='translateX('+(index*-100)+'%)';const url=new URL(window.location.href);url.searchParams.set('tab',tabName);if(replace)window.history.replaceState({},'',url.toString());requestAnimationFrame(syncHeight)}
            const caseEmpty=document.getElementById('portal-cases-empty');
            function applyCaseFilters(showToast=false){let visible=0;let countAll=0;let countInProgress=0;let countCompleted=0;const fromValue=caseDateFrom&&caseDateFrom.value?caseDateFrom.value:'';const toValue=caseDateTo&&caseDateTo.value?caseDateTo.value:'';caseFilters.forEach(btn=>btn.classList.toggle('is-active',btn.dataset.caseFilter===activeCaseFilter));caseCards.forEach(card=>{const cardStatus=card.dataset.caseStatus||'';const cardDate=card.dataset.caseDate||'';const fromMatch=!fromValue||!cardDate||cardDate>=fromValue;const toMatch=!toValue||!cardDate||cardDate<=toValue;const inDateRange=fromMatch&&toMatch;if(inDateRange){countAll++;if(cardStatus==='in-progress')countInProgress++;if(cardStatus==='completed')countCompleted++;}const statusMatch=activeCaseFilter==='all'||cardStatus===activeCaseFilter;const show=statusMatch&&inDateRange;card.hidden=!show;if(show)visible++});if(allCountNode)allCountNode.textContent=String(countAll);if(inProgressCountNode)inProgressCountNode.textContent=String(countInProgress);if(completedCountNode)completedCountNode.textContent=String(countCompleted);if(caseEmpty)caseEmpty.hidden=visible!==0;requestAnimationFrame(syncHeight);if(showToast&&visible===0){toast(activeCaseFilter==='all'?messages.caseEmptyAll:(activeCaseFilter==='in-progress'?messages.caseEmptyInProgress:messages.caseEmptyCompleted),'warn')}}
            function filterCases(filter){activeCaseFilter=filter;applyCaseFilters(true)}
            function toggleCase(button){const card=button.closest('.case-card');const body=card?card.querySelector('.case-body'):null;if(!card||!body)return;const isExpanded=button.getAttribute('aria-expanded')==='true';button.setAttribute('aria-expanded',isExpanded?'false':'true');card.classList.toggle('is-open',!isExpanded);body.hidden=isExpanded;requestAnimationFrame(syncHeight)}
            tabs.forEach(tab=>tab.addEventListener('click',function(){activate(this.dataset.tab)}));
            caseFilters.forEach(button=>button.addEventListener('click',function(){filterCases(this.dataset.caseFilter)}));
            caseToggleButtons.forEach(button=>button.addEventListener('click',function(){toggleCase(this)}));
            if(caseDateApply)caseDateApply.addEventListener('click',function(){applyCaseFilters(false)});
            forms.forEach(form=>form.addEventListener('submit',function(){root.dataset.loading='true';document.body.classList.add('portal-loading');toast(messages.loading,'warn')}));
            window.addEventListener('resize',syncHeight);window.addEventListener('load',syncHeight);
            document.body.classList.add('portal-loading');applyCaseFilters(false);activate(active,false);setTimeout(()=>{root.dataset.ready='true';root.dataset.loading='false';document.body.classList.remove('portal-loading');syncHeight()},260);
        })();
    </script>
@endpush
