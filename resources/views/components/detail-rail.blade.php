@props(['status', 'tone' => 'neutral', 'rows' => []])
<aside class="solent-detail-rail">
    <section class="solent-rail-card">
        <div class="solent-rail-card__heading">
            <h2>{{ __('workspace.quick_actions') }}</h2>
            <span class="solent-status-pill solent-tone-{{ $tone }}">{{ $status }}</span>
        </div>
        {{ $slot }}
    </section>
    <section>
        <h2 class="solent-detail-kicker solent-rail-label">{{ __('workspace.details') }}</h2>
        <dl class="solent-rail-card solent-detail-list">
            @foreach ($rows as $row)
                <div>
                    <dt><i class="{{ $row['icon'] }}" aria-hidden="true"></i>{{ $row['label'] }}</dt>
                    <dd><bdi @if (!empty($row['ltr'])) dir="ltr" @endif>{{ filled($row['value']) ? $row['value'] : '—' }}</bdi></dd>
                </div>
            @endforeach
        </dl>
    </section>
</aside>
