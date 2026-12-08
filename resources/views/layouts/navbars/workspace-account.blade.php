@php
    $workspaceUser = auth()->user();
    $workspaceName = trim($workspaceUser->fullName()) ?: ($workspaceUser->name ?: $workspaceUser->username);
    $workspaceInitial = mb_strtoupper(mb_substr($workspaceName ?: 'S', 0, 1));
    $workspaceRole = __('workspace.' . ($workspaceUser->is_admin ? 'admin' : 'staff'));
@endphp
<div class="dropdown solent-topbar-account">
    <button type="button" class="solent-topbar-control dropdown-toggle" data-toggle="dropdown" aria-controls="solent-account-menu" aria-expanded="false" aria-label="{{ $ui['Account menu'] ?? (app()->isLocale('ar') ? 'قائمة الحساب' : 'Account menu') }}">
        <i class="fa-regular fa-user" aria-hidden="true"></i>
        <span>{{ $workspaceUser->first_name ?? $workspaceName }}</span>
    </button>
    <div id="solent-account-menu" class="dropdown-menu dropdown-menu-right solent-account-menu">
        <div class="solent-account-menu__identity">
            <span class="solent-sidebar-profile__avatar" aria-hidden="true">{{ $workspaceInitial }}</span>
            <div>
                <strong>{{ $workspaceName }}</strong>
                @if ($workspaceUser->email)<small><bdi dir="ltr">{{ $workspaceUser->email }}</bdi></small>@endif
            </div>
            <span class="badge badge-secondary">{{ $workspaceRole }}</span>
        </div>

        <button type="button" class="dropdown-item solent-account-menu__row" data-toggle="modal" data-target="#solent-workspace-profile">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
            <span><strong>{{ __('workspace.profile') }}</strong><small>{{ __('workspace.profile_hint') }}</small></span>
            <i class="fa-solid fa-chevron-right solent-account-menu__chevron" aria-hidden="true"></i>
        </button>
        @if (!$isPlatformAdminPage && ($workspaceUser->is_admin || Cache::get('user' . $workspaceUser->id)?->contains('permission_id', 104)))
            <a class="dropdown-item solent-account-menu__row" href="{{ route('invoices-index') }}">
                <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                <span><strong>{{ __('workspace.billing') }}</strong><small>{{ __('workspace.billing_hint') }}</small></span>
                <i class="fa-solid fa-chevron-right solent-account-menu__chevron" aria-hidden="true"></i>
            </a>
        @endif
        <button type="button" class="dropdown-item solent-account-menu__row solent-open-help" data-toggle="modal" data-target="#solent-workspace-support">
            <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
            <span><strong>{{ __('workspace.support') }}</strong><small>{{ __('workspace.support_hint') }}</small></span>
            <i class="fa-solid fa-chevron-right solent-account-menu__chevron" aria-hidden="true"></i>
        </button>
        <div class="solent-account-menu__language">
            <span>{{ __('workspace.language') }}</span>
            <x-language-switcher segmented />
        </div>
        <a href="{{ route('logout') }}" class="dropdown-item solent-account-menu__logout"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>{{ __('workspace.logout') }}
        </a>
    </div>
</div>
