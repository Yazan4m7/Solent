@php
    $workspaceBrand = $brandingName ?? config('branding.defaults.name', 'Solent');
    $workspaceContact = data_get($brandingSettings ?? null, 'copy.contact');
    $contact = is_string($workspaceContact) ? trim($workspaceContact) : '';
    $contactHref = null;
    if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
        $contactHref = 'mailto:' . $contact;
    } elseif (preg_match('/^[+0-9() .-]+$/D', $contact)) {
        $contactNumber = preg_replace('/[^+0-9]/', '', $contact);
        if (preg_match('/^\+?[0-9]{7,}$/D', $contactNumber)) {
            $contactHref = 'tel:' . $contactNumber;
        }
    }
@endphp
<footer class="solent-workspace-footer">
    <span><bdi dir="ltr">© {{ now()->year }}</bdi> {{ $workspaceBrand }}</span>
</footer>
<div class="modal fade" id="solent-workspace-support" tabindex="-1" role="dialog" aria-labelledby="solent-workspace-support-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="solent-workspace-support-title">{{ __('workspace.support') }}</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="{{ __('workspace.close') }}">&times;</button>
            </div>
            <div class="modal-body">
                @if ($contactHref)
                    <a href="{{ $contactHref }}"><bdi dir="ltr">{{ $contact }}</bdi></a>
                @elseif ($contact !== '')
                    <p>{{ $contact }}</p>
                @else
                    <p>{{ __('workspace.support_contact') }}</p>
                @endif
                @if (auth()->user()->is_admin && !$isPlatformAdminPage)
                    <a href="{{ route('documentation.features') }}">{{ __('workspace.guide') }}</a>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="solent-workspace-profile" tabindex="-1" role="dialog" aria-labelledby="solent-workspace-profile-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="solent-workspace-profile-title">{{ __('workspace.profile') }}</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="{{ __('workspace.close') }}">&times;</button>
            </div>
            <div class="modal-body">
                <dl class="solent-detail-list">
                    <div><dt>{{ __('workspace.account_name') }}</dt><dd>{{ trim(auth()->user()->fullName()) ?: (auth()->user()->name ?: auth()->user()->username) }}</dd></div>
                    <div><dt>{{ __('workspace.username') }}</dt><dd><bdi dir="ltr">{{ auth()->user()->username ?: '—' }}</bdi></dd></div>
                    <div><dt>{{ __('workspace.email') }}</dt><dd><bdi dir="ltr">{{ auth()->user()->email ?: '—' }}</bdi></dd></div>
                </dl>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('workspace.close') }}</button></div>
        </div>
    </div>
</div>
