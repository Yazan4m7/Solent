<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">
<head>
    @include('components.i18n-assets')

    @include('layout.partials.head')
    @yield("head")
    @include('layout.partials.header')


    <link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
</head>


<body class="solent-theme" data-theme-screens="@stack('theme-scopes')">
@include('layout.partials.KorvexSidebar')

<!-- body content start-->
    <div class="body-content">

            @yield('content')

            <!--end Right Slidebar-->
            <!-- <footer class="footer">
                 2021 &copy; Korvex LAB.
             </footer>-->
            <!--footer section end-->
        </div><!--end container-->





    <!--end body content-->
    <!--footer section start-->



</body>
@include('layout.partials.footer-scripts')

@yield('scripts')
</html>
