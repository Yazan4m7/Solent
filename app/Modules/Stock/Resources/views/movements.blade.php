@extends('layouts.app', ['pageSlug' => 'Stock'])

@section('content')
    <x-page-header :title="__('stock.movements')">
        <a href="{{ route('stock.materials.index') }}" class="btn btn-outline-secondary">{{ __('stock.materials') }}</a>
    </x-page-header>

    <div class="card">
        <ul class="list-group list-group-flush">
            @forelse ($movements as $movement)
                <li class="list-group-item">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <a class="py-2 font-weight-bold text-break" href="{{ route('stock.materials.show', $movement->stock_material_id) }}">
                            {{ $movement->name }}
                        </a>
                        <span class="text-break">{{ __('stock.' . $movement->type) }}
                            <bdi>{{ number_format($movement->quantity / 1000, 3) }} {{ $movement->unit }}</bdi>
                        </span>
                    </div>
                    <div class="small text-muted text-break"><bdi>{{ $movement->created_at }}</bdi>@if ($movement->username) · <bdi>{{ $movement->username }}</bdi>@endif</div>
                    @if ($movement->notes)
                        <p class="mt-2 mb-0 text-break">{{ $movement->notes }}</p>
                    @endif
                </li>
            @empty
                <li class="list-group-item">{{ __('stock.no_movements') }}</li>
            @endforelse
        </ul>
    </div>

    {{ $movements->links() }}
@endsection
