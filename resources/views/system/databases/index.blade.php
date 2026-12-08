@push('theme-scopes') system-databases-index @endpush
@extends('layouts.app', ['pageSlug' => 'Databases', 'platformAdminPage' => true])

@section('content')
    @php
        $formatBytes = static function (?int $bytes): string {
            if ($bytes === null) {
                return 'Unavailable';
            }

            if ($bytes < 1024) {
                return $bytes . ' B';
            }

            $units = ['KB', 'MB', 'GB', 'TB'];
            $value = $bytes;
            foreach ($units as $unit) {
                $value /= 1024;
                if ($value < 1024 || $unit === 'TB') {
                    return \App\View\Presenters\DisplayNumber::format($value, $value >= 10 ? 1 : 2) . ' ' . $unit;
                }
            }

            return \App\View\Presenters\DisplayNumber::format($value, 2) . ' TB';
        };
    @endphp


    <main class="platform-databases">
        <header class="platform-databases__hero">
            <div>
                <div class="platform-databases__eyebrow">Platform administration</div>
                <h1>Databases</h1>
                <p class="platform-databases__intro">
                    Storage overview for the platform registry and registered tenant databases. Server and credential details stay hidden.
                </p>
            </div>
            <a class="platform-databases__phpmyadmin" href="{{ $phpMyAdminUrl }}" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h5v5M13 11l6-6M19 13v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/></svg>
                Open phpMyAdmin
            </a>
        </header>

        <section class="database-summary" aria-label="Database totals">
            <article class="database-summary__item">
                <span class="database-summary__label">Managed databases</span>
                <span class="database-summary__value">{{ number_format($summary['database_count']) }}</span>
            </article>
            <article class="database-summary__item">
                <span class="database-summary__label">Combined size</span>
                <span class="database-summary__value">{{ $formatBytes($summary['total_size_bytes']) }}</span>
            </article>
            <article class="database-summary__item">
                <span class="database-summary__label">Tables</span>
                <span class="database-summary__value">{{ $summary['table_count'] === null ? '—' : number_format($summary['table_count']) }}</span>
            </article>
        </section>

        @if($metadataError)
            <div class="platform-databases__notice" role="status">{{ $metadataError }}</div>
        @endif

        <section class="database-panel">
            <div class="database-panel__heading">
                <div>
                    <h2>Managed database inventory</h2>
                    <p>Only databases registered to this application are included.</p>
                </div>
                <span class="database-panel__count">{{ $summary['measured_count'] }} available</span>
            </div>

            <div class="database-table-wrap">
                <table class="database-table">
                    <thead>
                        <tr>
                            <th>Owner</th>
                            <th>Database</th>
                            <th>Status</th>
                            <th>Size</th>
                            <th>Tables</th>
                            <th>Last table update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($databaseRows as $database)
                            <tr>
                                <td data-label="Owner">
                                    <span>
                                        <span class="database-owner">{{ $database['owner_name'] }}</span>
                                        <span class="database-owner-detail">{{ $database['owner_detail'] }}</span>
                                        @if($database['domain'])
                                            <span class="database-domain">{{ $database['domain'] }}</span>
                                        @endif
                                    </span>
                                </td>
                                <td data-label="Database"><code class="database-name" title="{{ $database['database_name'] }}">{{ $database['database_name'] }}</code></td>
                                <td data-label="Status">
                                    <span class="database-status{{ $database['exists'] ? '' : ' database-status--missing' }}">
                                        {{ $database['exists'] ? 'Available' : 'Unavailable' }}
                                    </span>
                                </td>
                                <td data-label="Size"><span class="database-value">{{ $formatBytes($database['size_bytes']) }}</span></td>
                                <td data-label="Tables"><span class="database-value">{{ $database['table_count'] === null ? '—' : number_format($database['table_count']) }}</span></td>
                                <td data-label="Last table update">
                                    <span>
                                        <span class="database-updated">{{ $database['last_updated_at'] ? $database['last_updated_at']->format('Y-m-d H:i') : 'Not reported' }}</span>
                                        <span class="database-updated-note">MySQL metadata</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="database-empty" colspan="6">No managed databases are registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="database-panel__footnote">
                Database sizes include table data and indexes. “Last table update” depends on what the MySQL storage engine reports and can be unavailable even when a database is active.
            </p>
        </section>
    </main>
@endsection
