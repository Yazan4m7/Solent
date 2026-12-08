@php
    $currentLocale = app()->getLocale();
    $targetLocale = $currentLocale === 'ar' ? 'en' : 'ar';
    $switchLabel = $targetLocale === 'ar' ? 'العربية' : 'English';
    // The data-context middleware can remove transport parameters from the query
    // bag while the original URI still contains them. Build from the clean path.
    $switchQuery = request()->query();
    unset($switchQuery['_data_context']);
    $switchQuery[config('localization.query_parameter', 'ui_locale')] = $targetLocale;
    $switchUrl = request()->url() . '?' . http_build_query($switchQuery);
@endphp
@if (isset($segmented))
    <div class="solent-language-segments" dir="ltr" role="group" aria-label="{{ __('workspace.language') }}">
        @foreach (['ar' => 'العربية', 'en' => 'English'] as $language => $label)
            <a href="{{ request()->url() . '?' . http_build_query(array_replace($switchQuery, [config('localization.query_parameter', 'ui_locale') => $language])) }}"
                class="solent-language-switcher" lang="{{ $language }}" hreflang="{{ $language }}"
                aria-label="{{ $label }}" @if ($language === $currentLocale) aria-current="true" @endif>{{ strtoupper($language) }}</a>
        @endforeach
    </div>
@else
<a href="{{ $switchUrl }}" class="solent-language-switcher {{ $class ?? '' }}" lang="{{ $targetLocale }}"
    dir="{{ $targetLocale === 'ar' ? 'rtl' : 'ltr' }}" hreflang="{{ $targetLocale }}"
    aria-label="{{ $targetLocale === 'ar' ? 'التبديل إلى العربية' : 'Switch to English' }}">
    <i class="fa-solid fa-language" aria-hidden="true"></i>
    <span>{{ isset($compact) ? strtoupper($targetLocale) : $switchLabel }}</span>
</a>
@endif
