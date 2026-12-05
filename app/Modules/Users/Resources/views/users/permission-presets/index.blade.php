@extends('layouts.app', ['pageSlug' => 'Role Presets'])

@section('content')
    <x-page-header :title="__('Role Presets')">
        <a class="btn btn-secondary" href="{{ route('users-index') }}">{{ __('Users') }}</a>
        <a class="btn btn-primary" href="{{ route('permission-presets.create') }}">{{ __('Add Preset') }}</a>
    </x-page-header>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="card p-3">
        @forelse ($presets as $preset)
            <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                <strong><bdi>{{ $preset->name }}</bdi></strong>
                <a class="btn btn-secondary" href="{{ route('permission-presets.edit', $preset) }}">{{ __('Edit') }}</a>
            </div>
        @empty
            <p class="mb-0">{{ __('No role presets have been added.') }}</p>
        @endforelse
    </div>
@endsection
