<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trans('ui.dom')[$pageSlug ?? ''] ?? ($pageSlug ?? 'Print') }}</title>
    @brandStyles
    @stack('css')
    <link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
</head>
<body class="print-document solent-theme" data-theme-screens="@stack('theme-scopes')">
    @yield('content')
    @stack('js')
</body>
</html>
