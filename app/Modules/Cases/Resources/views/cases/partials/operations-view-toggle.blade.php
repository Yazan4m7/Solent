@push('theme-scopes') cases-cases-partials-operations-view-toggle @endpush
<nav class="operations-view-toggle" aria-label="{{ __('workspace.operations_view') }}">
    <a href="{{ route('admin-dashboard-v2', ['view' => 'new']) }}"
       @if($operationsView === 'new') aria-current="page" @endif>{{ __('workspace.new_view') }}</a>
    <a href="{{ route('admin-dashboard-v2', ['view' => 'classic']) }}"
       @if($operationsView === 'classic') aria-current="page" @endif>{{ __('workspace.classic_view') }}</a>
</nav>

@once

@endonce
