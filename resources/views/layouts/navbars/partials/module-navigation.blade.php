@php
    $modulesHost = strtolower(trim((string) config('module_navigation.host')));
    $visibleModules = $modulesHost === strtolower(request()->getHost())
        ? array_filter(config('module_navigation.entries', []), static fn (array $entry): bool => (bool) $entry['enabled'])
        : [];
@endphp

@if ($visibleModules)
    <li>
        <a class="solent-sidebar-collapse-toggle" data-toggle="collapse" href="#sidebarModules"
            aria-controls="sidebarModules" aria-expanded="false">
            <span class="solent-sidebar-icon-shell">@include('layouts.navbars.partials.sidebar-icon', ['name' => 'layers'])</span>
            <span class="solent-sidebar-link-copy"><span>{{ __('module_navigation.title') }}</span></span>
            <b class="caret"></b>
        </a>
        <div class="collapse" id="sidebarModules">
            <ul class="nav solent-sidebar-submenu">
                @foreach ($visibleModules as $key => $entry)
                    <li><a href="{{ $entry['path'] }}"><span>{{ __('module_navigation.' . $key) }}</span></a></li>
                @endforeach
            </ul>
        </div>
    </li>
@endif
