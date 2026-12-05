<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">
<head>
    @include('components.i18n-assets')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Maintenance | {{ config('branding.defaults.name', 'Solent') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
</head>
<body class="solent-theme solent-status">
<div class="wrapper">
    <main class="card" role="main" aria-labelledby="maintenance-title">
        <h1 class="title" id="maintenance-title">{{ config('branding.defaults.name', 'Solent') }} is under maintenance</h1>
        <p class="msg">
            We are updating the system right now. Please check back shortly.
            @if(!empty($retryAfter))
                Try again in about {{ $retryAfter }} seconds.
            @endif
        </p>
    </main>
</div>
</body>
</html>
