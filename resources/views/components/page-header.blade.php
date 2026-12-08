@props(['title', 'subtitle' => null, 'eyebrow' => null])
<header {{ $attributes->class(['solent-page-header']) }}>
    <div class="solent-page-header__copy">
        @if ($eyebrow)<span class="solent-eyebrow">{{ $eyebrow }}</span>@endif
        <h1>{{ $title }}</h1>
        @if ($subtitle)<p>{{ $subtitle }}</p>@endif
    </div>
    @if ($slot->isNotEmpty())<div class="solent-page-actions">{{ $slot }}</div>@endif
</header>
