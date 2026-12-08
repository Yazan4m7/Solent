@extends('layouts.app', ['pageSlug' => 'Stock'])

@section('content')
    <x-page-header :title="$material->name" :subtitle="$material->code">
        <a href="{{ route('stock.materials.index') }}" class="btn btn-outline-secondary">{{ __('stock.materials') }}</a>
    </x-page-header>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('stock.movements.store', $material->id) }}" class="card">
        <div class="card-body">
            <p>{{ __('stock.on_hand') }} <strong><bdi>{{ number_format($material->quantity / 1000, 3) }} {{ $material->unit }}</bdi></strong></p>
            <h2 class="h5">{{ __('stock.record_movement') }}</h2>
            @include('stock::form-context')
            <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="stock-type">{{ __('stock.type') }}</label>
                    <select id="stock-type" name="type" class="form-control" required>
                        <option value="receive" @if (old('type') === 'receive') selected @endif>{{ __('stock.receive') }}</option>
                        <option value="issue" @if (old('type') === 'issue') selected @endif>{{ __('stock.issue') }}</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="stock-quantity">{{ __('stock.quantity') }}</label>
                    <input id="stock-quantity" name="quantity" class="form-control" type="text" inputmode="decimal"
                        value="{{ old('quantity') }}" maxlength="13" dir="ltr" required>
                </div>
            </div>
            <div class="form-group">
                <label for="stock-notes">{{ __('stock.notes') }}</label>
                <textarea id="stock-notes" name="notes" class="form-control" maxlength="500" rows="2">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('stock.save_movement') }}</button>
        </div>
    </form>
@endsection
