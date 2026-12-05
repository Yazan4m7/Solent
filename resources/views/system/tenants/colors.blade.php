@push('theme-scopes') system-tenants-colors @endpush
@extends('layouts.app', ['pageSlug' => 'Tenant Colors', 'platformAdminPage' => true])

@section('content')
    <div class="container-fluid py-3 tenant-colors-page">
        <div class="tenant-colors-heading">
            <div>
                <h1 class="h3 mb-1">Tenant color scheme</h1>
                <p class="text-muted mb-0">{{ $tenant->name }} · {{ optional($tenant->primaryDomain)->host }}</p>
            </div>
            <a href="{{ route('system.tenants.show', $tenant) }}" class="btn btn-outline-secondary">Back</a>
        </div>

        <form method="POST" action="{{ route('system.tenants.colors.update', $tenant) }}" class="card tenant-colors-form" data-tenant-colors>
            @csrf
            @method('PUT')
            <label class="tenant-colors-toggle">
                <input type="hidden" name="enabled" value="0">
                <input type="checkbox" name="enabled" value="1" {{ old('enabled', $scheme['enabled']) ? 'checked' : '' }} data-colors-enabled>
                <span><strong>Use custom colors</strong><small>Turn off to use the default Solent scheme. Logos stay unchanged.</small></span>
            </label>
            @error('enabled')<p class="text-danger" role="alert">{{ $message }}</p>@enderror

            <div class="tenant-colors-layout">
                <div class="tenant-colors-fields">
                    @foreach([
                        'primary_color' => ['Primary', 'Buttons and selected controls.'],
                        'secondary_color' => ['Secondary', 'Secondary text and subtle surfaces.'],
                        'accent_color' => ['Accent', 'Highlights, focus outlines, and selected backgrounds.'],
                        'background_color' => ['Background', 'The page background behind cards.'],
                    ] as $field => [$label, $help])
                        @php($value = old($field, $scheme['colors'][$field]))
                        @php($value = is_string($value) ? $value : $scheme['colors'][$field])
                        <div class="tenant-color-field" data-color-field>
                            <label for="{{ $field }}">{{ $label }}</label>
                            <div class="tenant-color-inputs">
                                <input type="color" value="{{ \App\Support\Branding\TenantColorScheme::valid($value) ? $value : $scheme['colors'][$field] }}" aria-label="Choose {{ strtolower($label) }} color" data-color-picker>
                                <input id="{{ $field }}" class="form-control" name="{{ $field }}" value="{{ $value }}" type="text" required maxlength="7" pattern="#[0-9a-fA-F]{6}" spellcheck="false" autocomplete="off" aria-describedby="{{ $field }}-help" data-color-hex>
                            </div>
                            <small id="{{ $field }}-help">{{ $help }}</small>
                            @error($field)<div class="text-danger" role="alert">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>

                <div>
                    <h2 class="h5">Preview</h2>
                    <div class="tenant-color-preview" data-color-preview>
                        <div class="tenant-color-preview__panel">
                            <strong>{{ $tenant->name }}</strong>
                            <p>See how your colors work together.</p>
                            <span class="tenant-color-preview__selection">Selected item</span>
                            <span class="tenant-color-preview__button">Primary button</span>
                        </div>
                    </div>
                    <p class="text-muted mt-2">Applies only to this tenant after saving. Choose dark primary and secondary colors with a light background for readable text.</p>
                </div>
            </div>
            <div class="tenant-colors-actions">
                <a href="{{ route('system.tenants.show', $tenant) }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save color scheme</button>
            </div>
        </form>
    </div>
    <script>
        (function () {
            const form = document.querySelector('[data-tenant-colors]');
            const preview = form.querySelector('[data-color-preview]');
            const enabled = form.querySelector('[data-colors-enabled]');
            const defaults = @json(\App\Support\Branding\TenantColorScheme::DEFAULTS);
            const fields = form.querySelectorAll('[data-color-field]');
            function updatePreview() {
                fields.forEach(function (field) {
                    const hex = field.querySelector('[data-color-hex]');
                    const value = enabled.checked ? hex.value : defaults[hex.name];
                    if (/^#[0-9a-f]{6}$/i.test(value)) {
                        preview.style.setProperty('--preview-' + hex.name.replace('_color', ''), value);
                    }
                });
            }
            fields.forEach(function (field) {
                const hex = field.querySelector('[data-color-hex]');
                const picker = field.querySelector('[data-color-picker]');
                picker.addEventListener('input', function () { hex.value = picker.value; updatePreview(); });
                hex.addEventListener('input', function () {
                    if (/^#[0-9a-f]{6}$/i.test(hex.value)) picker.value = hex.value;
                    updatePreview();
                });
            });
            enabled.addEventListener('change', updatePreview);
            updatePreview();
        })();
    </script>
@endsection
