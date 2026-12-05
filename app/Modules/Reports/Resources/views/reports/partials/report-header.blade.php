<header class="report-page-header">
    <div class="report-page-heading">
        <span class="report-page-icon" aria-hidden="true">
            <i class="{{ $icon ?? 'fas fa-chart-bar' }}"></i>
        </span>
        <div class="report-page-heading-copy">
            <span class="report-page-eyebrow">Reports</span>
            <h1>{{ $title ?? 'Report' }}</h1>
            @if(!empty($description))
                <p>{{ $description }}</p>
            @endif
        </div>
    </div>
</header>
