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
            @if ($suppliers !== null)
                <fieldset id="stock-receipt-details">
                    <legend class="h6">{{ __('stock.receipt_details') }}</legend>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="stock-supplier">{{ __('stock.supplier') }}</label>
                            <select id="stock-supplier" name="stock_supplier_id" class="form-control">
                                <option value="">{{ __('stock.no_supplier_selected') }}</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @if ((string) old('stock_supplier_id') === (string) $supplier->id) selected @endif>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="stock-receipt-reference">{{ __('stock.receipt_reference') }}</label>
                            <input id="stock-receipt-reference" name="receipt_reference" class="form-control" maxlength="80" value="{{ old('receipt_reference') }}">
                        </div>
                    </div>
                </fieldset>
                <script>
                    (() => {
                        const type = document.getElementById('stock-type');
                        const details = document.getElementById('stock-receipt-details');
                        const sync = () => { details.disabled = details.hidden = type.value !== 'receive'; };
                        type.addEventListener('change', sync);
                        sync();
                    })();
                </script>
            @endif
            <div class="form-group">
                <label for="stock-notes">{{ __('stock.notes') }}</label>
                <textarea id="stock-notes" name="notes" class="form-control" maxlength="500" rows="2">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('stock.save_movement') }}</button>
        </div>
    </form>
    <h2 class="h5 mt-4">{{ __('stock.movements') }}</h2>
    @include('stock::movement-list', ['showMaterial' => false])
@endsection
