@props(['title', 'message', 'tone' => 'danger'])
<aside class="solent-record-alert solent-tone-{{ $tone }}">
    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
    <div><strong>{{ $title }}</strong><p>{{ $message }}</p></div>
    @if ($slot->isNotEmpty())<div class="solent-record-alert__actions">{{ $slot }}</div>@endif
</aside>
