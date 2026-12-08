@extends('layouts.app', ['pageSlug' => 'Stock'])

@section('content')
    <x-page-header :title="__('stock.suppliers')">
        <a href="{{ route('stock.materials.index') }}" class="btn btn-outline-secondary">{{ __('stock.materials') }}</a>
    </x-page-header>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('stock.suppliers.store') }}" class="card">
        <div class="card-body">
            @include('stock::form-context')
            <h2 class="h5">{{ __('stock.add_supplier') }}</h2>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="stock-supplier-name">{{ __('stock.supplier_name') }}</label>
                    <input id="stock-supplier-name" name="name" class="form-control" value="{{ old('name') }}" maxlength="120" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="stock-supplier-phone">{{ __('stock.supplier_phone') }}</label>
                    <input id="stock-supplier-phone" type="tel" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="32" dir="ltr">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('stock.save_supplier') }}</button>
        </div>
    </form>

    <div class="card">
        <ul class="list-group list-group-flush">
            @forelse ($suppliers as $supplier)
                <li class="list-group-item text-break">
                    <strong>{{ $supplier->name }}</strong>
                    @if ($supplier->phone) <span class="ml-2"><bdi>{{ $supplier->phone }}</bdi></span> @endif
                </li>
            @empty
                <li class="list-group-item">{{ __('stock.no_suppliers') }}</li>
            @endforelse
        </ul>
    </div>
    {{ $suppliers->links() }}
@endsection
