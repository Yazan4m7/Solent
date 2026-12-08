@props(['label', 'value', 'icon', 'unit' => null, 'bad' => false, 'decimals' => 0, 'progress' => null, 'caption' => null])
<article {{ $attributes->class(['solent-metric']) }}>
    <div class="solent-metric__label"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</div>
    <div class="solent-metric__value" dir="ltr">
        <strong @class(['solent-negative' => $bad])>{{ \App\View\Presenters\DisplayNumber::format((float) $value, $decimals) }}</strong>
        @if (filled($unit))<small>{{ $unit }}</small>@endif
    </div>
    @if ($progress !== null)<progress value="{{ $progress }}" max="100" aria-label="{{ $caption ?? $label }}"></progress>@endif
    @if ($caption)<div class="solent-metric__caption">{{ $caption }}</div>@endif
</article>
