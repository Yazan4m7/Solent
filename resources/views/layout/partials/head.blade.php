@push('theme-scopes') layout-partials-head @endpush
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<meta name="description" content="">
<meta name="author" content="Mannat Themes">
<meta name="keyword" content="">
<link href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css" rel="stylesheet" type="text/css" />


<title>{{ $brandingName ?? 'Korvex' }}</title>

<link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css')}}" media="all" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l')" crossorigin="anonymous">

<link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css')}}">
<link href="{{asset('assets/css/fontawesome-iconpicker.css')}}" rel="stylesheet">

<!-- Theme icon -->
<link rel="shortcut icon" href="{{ asset($brandingFaviconPath ?? config('branding.defaults.favicon_path')) }}?v=20260603-favwhite1">
<link href="{{asset('assets/css/jquery.datetimepicker.min.css')}}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('assets/css/sweetalert2.min.css')}}">
<!-- Theme Css -->
<link href="{{asset('assets/css/slidebars.min.css')}}" rel="stylesheet">
<link href="{{asset('assets/css/icons.css')}}" rel="stylesheet">
<link href="{{asset('assets/icons/css/themify-icons.css')}}" rel="stylesheet">
<link href="{{asset('assets/css/menu.css')}}" rel="stylesheet" type="text/css">
<link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
