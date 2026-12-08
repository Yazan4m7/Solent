@props(['icon', 'label', 'title', 'status', 'tone' => 'neutral', 'facts' => []])
<header class="solent-detail-heading">
    <div class="solent-detail-heading__identity">
        <div class="solent-detail-heading__icon" aria-hidden="true"><i class="{{ $icon }}"></i></div>
        <div>
            <span class="solent-detail-kicker">{{ $label }}</span>
            <h1>{{ $title }}</h1>
            <ul class="solent-detail-meta">
                <li><span class="solent-status-dot solent-tone-{{ $tone }}"></span>{{ $status }}</li>
                @foreach ($facts as $fact)
                    @if (filled($fact['value']))
                        <li>{{ $fact['label'] }} <bdi @if (!empty($fact['ltr'])) dir="ltr" @endif>{{ $fact['value'] }}</bdi></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
    @if ($slot->isNotEmpty())<div class="solent-detail-heading__actions">{{ $slot }}</div>@endif
</header>
