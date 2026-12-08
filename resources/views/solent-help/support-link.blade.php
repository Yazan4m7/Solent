@if (!$isPlatformAdminPage && Route::has('help.index'))
    <a href="{{ route('help.index', [], false) }}">
        {{ app()->getLocale() === 'ar' ? 'فيديوهات المساعدة' : 'Help videos' }}
    </a>
@endif
