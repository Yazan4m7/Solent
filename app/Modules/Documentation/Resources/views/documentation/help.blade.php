@extends('layouts.app', ['pageSlug' => 'Help'])

@section('content')
    @php($isArabic = app()->isLocale('ar'))

    <x-page-header :title="$isArabic ? 'فيديوهات شرح Solent' : 'Solent Video Guides'">
        <a class="btn btn-outline-secondary" href="{{ route('solent-help.index') }}">
            {{ $isArabic ? 'مكتبة التدريب' : 'Training library' }}
        </a>
    </x-page-header>

    <section class="solent-help-videos" aria-label="{{ $isArabic ? 'فيديوهات الشرح' : 'Video guides' }}">
        @forelse ($videos as $key => $video)
            @php($title = $video['title'][$isArabic ? 'ar' : 'en'])
            <details class="solent-help-video">
                <summary>
                    <i class="fa-regular fa-circle-play" aria-hidden="true"></i>
                    <span>{{ $title }}</span>
                    <i class="fa-solid fa-chevron-down solent-help-video__chevron" aria-hidden="true"></i>
                </summary>
                <div class="solent-help-video__media">
                    <video controls playsinline preload="none" aria-label="{{ $title }}">
                        <source src="{{ route('help.video', $key) }}" type="video/mp4">
                        {{ $isArabic ? 'متصفحك لا يدعم تشغيل الفيديو.' : 'Your browser does not support video playback.' }}
                    </video>
                </div>
            </details>
        @empty
            <p>{{ $isArabic ? 'لا توجد فيديوهات شرح متاحة حالياً.' : 'No video guides are available yet.' }}</p>
        @endforelse
    </section>
@endsection

@push('js')
    <script>
        document.querySelectorAll('.solent-help-video').forEach((guide) => {
            guide.addEventListener('toggle', () => {
                if (!guide.open) guide.querySelector('video').pause();
            });
        });
    </script>
@endpush
