@extends('layouts.app', ['pageSlug' => 'Role Presets'])

@push('css')
    @include('users._form-styles')
@endpush

@section('content')
    <x-page-header :title="$preset->exists ? __('Edit Role Preset') : __('Add Role Preset')">
        <a class="btn btn-secondary" href="{{ route('permission-presets.index') }}">{{ __('Back') }}</a>
    </x-page-header>

    <form class="card p-3" method="POST" action="{{ $preset->exists ? route('permission-presets.update', $preset) : route('permission-presets.store') }}">
        @csrf
        @if ($preset->exists)
            @method('PUT')
        @endif
        @include('alerts.errors')

        <div class="form-group">
            <label for="preset-name">{{ __('Preset name') }}</label>
            <input class="form-control" id="preset-name" name="name" required maxlength="100" value="{{ old('name', $preset->name) }}">
        </div>

        <fieldset class="mb-3">
            <legend class="h5">{{ __('Permissions') }}</legend>
            @include('users._permissions-box', [
                'permissionInputPrefix' => 'role-preset',
                'selectedPermissionIds' => array_map('strval', (array) old('permission', $preset->permission_ids)),
            ])
        </fieldset>
        <div>
            <button class="btn btn-primary" type="submit">{{ __('Save Preset') }}</button>
        </div>
    </form>
@endsection
