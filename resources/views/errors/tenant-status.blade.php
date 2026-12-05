<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tenantContext->status === 'disabled' ? 'Workspace disabled' : 'Workspace unavailable' }}</title>

<link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
</head>
<body class="solent-theme solent-status">
<main>
    @if($tenantContext->status === 'disabled')
        <h1>This workspace is disabled</h1>
        <p>Please contact the Korvion team to restore access.</p>
    @else
        <h1>This workspace is unavailable</h1>
        <p>Please contact the Korvion team for assistance.</p>
    @endif
</main>
</body>
</html>
