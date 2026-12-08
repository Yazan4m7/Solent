@extends('layouts.app', ['pageSlug' => 'مساعدة سولينت'])

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/solent-help.css') }}?v=2">
    <div class="solent-tutorials" lang="ar" dir="rtl" data-solent-tutorials>
        <header class="solent-tutorials__intro">
            <h1>مساعدة سولينت</h1>
            <p>اختر عنوان الفيديو لعرض الشرح في هذه الصفحة.</p>
        </header>

        @foreach ($sections as $section)
            <section class="solent-tutorials__section" aria-labelledby="solent-help-heading-{{ $loop->iteration }}">
                <h2 id="solent-help-heading-{{ $loop->iteration }}">{{ $section['title'] }}</h2>
                <div class="solent-tutorials__rows">
                    @foreach ($section['videos'] as $id => $title)
                        @if ($ready[$id])
                            <details class="solent-tutorials__lesson" name="solent-help-library">
                                <summary><span>{{ $title }}</span></summary>
                                <div class="solent-tutorials__player">
                                    <div class="solent-tutorials__screen">
                                        <video controls playsinline preload="none" aria-label="{{ $title }}" src="{{ route('solent-help.video', ['id' => $id], false) }}"></video>
                                        <button type="button" class="solent-tutorials__play" aria-label="تشغيل {{ $title }}" hidden>
                                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M8 4.8v14.4L20 12z"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </details>
                        @else
                            <div class="solent-tutorials__lesson solent-tutorials__lesson--pending">
                                <span>{{ $title }}</span><small>غير متاح بعد</small>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
    <script defer src="{{ asset('assets/js/solent-help.js') }}?v=3"></script>
@endsection
