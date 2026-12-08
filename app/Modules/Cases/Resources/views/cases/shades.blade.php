@extends('layouts.app', ['pageSlug' => 'Shades'])

@section('content')
    <x-page-header :title="__('Dental Shades')" />

    @include('alerts.errors')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="card p-3">
        <form method="POST" action="{{ route('shades.store') }}" class="mb-4">
            @csrf
            <label for="new-shade">{{ __('New shade code') }}</label>
            <div class="row align-items-center">
                <div class="col-sm-6 col-md-4 mb-2">
                    <input class="form-control" id="new-shade" name="code" required maxlength="40">
                </div>
                <div class="col-sm-auto mb-2">
                    <button class="btn btn-primary" type="submit">{{ __('Add Shade') }}</button>
                </div>
            </div>
        </form>

        @forelse ($shades as $shade)
            <div class="row align-items-center border-top py-2">
                @if ($shade->trashed())
                    <div class="col-sm-6 mb-2 mb-sm-0">
                        <bdi>{{ $shade->code }}</bdi> <span class="text-muted">{{ __('Archived') }}</span>
                    </div>
                    <form method="POST" action="{{ route('shades.restore', $shade->id) }}" class="col-sm-auto">
                        @csrf
                        <button type="submit" class="btn btn-secondary">{{ __('Restore') }}</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('shades.update', $shade) }}" class="col-12 col-sm-8 col-lg-6 mb-2 mb-sm-0">
                        @csrf
                        @method('PATCH')
                        <div class="d-flex align-items-center">
                            <label for="shade-{{ $shade->id }}" class="sr-only">{{ __('Shade code') }} {{ $shade->code }}</label>
                            <input class="form-control mr-2" id="shade-{{ $shade->id }}" name="code" value="{{ $shade->code }}" required maxlength="40">
                            <button type="submit" class="btn btn-secondary m-0">{{ __('Save') }}</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('shades.archive', $shade) }}" class="col-sm-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-secondary">{{ __('Archive') }}</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="mb-0">{{ __('No shades have been added.') }}</p>
        @endforelse
    </div>
@endsection
