@push('theme-scopes') cases-cases-partials-operations-view-toggle @endpush
<nav class="operations-view-toggle" aria-label="Operations dashboard view">
    <a href="{{ route('admin-dashboard-v2', ['view' => 'new']) }}"
       @if($operationsView === 'new') aria-current="page" @endif>New view</a>
    <a href="{{ route('admin-dashboard-v2', ['view' => 'classic']) }}"
       @if($operationsView === 'classic') aria-current="page" @endif>Classic view</a>
</nav>

@once

@endonce
