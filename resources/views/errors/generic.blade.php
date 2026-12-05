<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">
<head>
    @include('components.i18n-assets')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Something Went Wrong</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
</head>
<body class="solent-theme solent-status">
<div class="wrapper">
    <div class="card">
        <p class="status">{{ $statusCode ?? 500 }}</p>
        <h1 class="title">Sorry</h1>
        <p class="msg">
            {{ __('Something went wrong. Please try again or return to the previous page.') }}
        </p>
        @if(!empty($developerMessage))
            <p class="dev-hint"><strong>What went wrong:</strong> {{ $developerMessage }}</p>
        @endif
    </div>
</div>
</body>
</html>
