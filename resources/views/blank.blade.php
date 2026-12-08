@extends('layouts.app', ['pageSlug' => 'Welcome Screen'])
@section('content')
    <x-page-header :title="'Welcome to ' . ($brandingName ?? config('branding.defaults.name', 'Solent'))"
        subtitle="Click on one of the options in the sidebar to get started. If none exist, contact your administrator." />
    <div class="card"><div class="card-body">
        <img class="solent-brand-image mb-3" src="{{ asset($brandingLogoPath ?? config('branding.defaults.logo_path')) }}" alt="{{ $brandingName ?? 'Solent' }}">
        <p class="mb-0 text-muted">Your workspace is ready.</p>
    </div></div>
@endsection
