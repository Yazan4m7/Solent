@extends('layouts.app', ['pageSlug' => 'Stock'])

@section('content')
    <x-page-header :title="__('stock.add_material')">
        <a href="{{ route('stock.materials.index') }}" class="btn btn-outline-secondary">{{ __('stock.materials') }}</a>
    </x-page-header>

    <form method="POST" action="{{ route('stock.materials.store') }}" class="card">
        <div class="card-body">
            @include('stock::form-context')
            <div class="form-row">
                @foreach (['name' => 120, 'code' => 40, 'unit' => 24] as $field => $limit)
                    <div class="form-group col-md-4">
                        <label for="stock-{{ $field }}">{{ __('stock.' . $field) }}</label>
                        <input id="stock-{{ $field }}" name="{{ $field }}" class="form-control" type="text"
                            value="{{ old($field) }}" maxlength="{{ $limit }}" required
                            @if ($field === 'code') dir="ltr" aria-describedby="stock-code-hint" @endif>
                        @if ($field === 'code')
                            <small id="stock-code-hint" class="form-text text-muted">{{ __('stock.code_hint') }}</small>
                        @endif
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary">{{ __('stock.save_material') }}</button>
        </div>
    </form>
@endsection
