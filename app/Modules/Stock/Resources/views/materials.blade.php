@extends('layouts.app', ['pageSlug' => 'Stock'])

@section('content')
    <x-page-header :title="__('stock.materials')">
        <a href="{{ route('stock.materials.create') }}" class="btn btn-primary">{{ __('stock.add_material') }}</a>
    </x-page-header>

    <div class="card">
        <ul class="list-group list-group-flush">
            @forelse ($materials as $material)
                <li class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col min-w-0 text-break">
                            <a class="d-inline-block py-2 font-weight-bold" href="{{ route('stock.materials.show', $material->id) }}">
                                {{ $material->name }}
                            </a>
                            <div class="small text-muted"><bdi>{{ $material->code }}</bdi></div>
                        </div>
                        <div class="col-auto text-break">
                            <bdi>{{ number_format($material->quantity / 1000, 3) }} {{ $material->unit }}</bdi>
                        </div>
                    </div>
                </li>
            @empty
                <li class="list-group-item">{{ __('stock.no_materials') }}</li>
            @endforelse
        </ul>
    </div>

    {{ $materials->links() }}
@endsection
