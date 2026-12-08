<div class="card">
    <ul class="list-group list-group-flush">
        @forelse ($movements as $movement)
            <li class="list-group-item">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    @if ($showMaterial)
                        <a class="py-2 font-weight-bold text-break" href="{{ route('stock.materials.show', $movement->stock_material_id) }}">
                            {{ $movement->name }}
                        </a>
                    @endif
                    <span class="text-break">{{ __('stock.' . $movement->type) }}
                        <bdi>{{ number_format($movement->quantity / 1000, 3) }} {{ $movement->unit }}</bdi>
                    </span>
                </div>
                <div class="small text-muted text-break"><bdi>{{ $movement->created_at }}</bdi>@if ($movement->username) · <bdi>{{ $movement->username }}</bdi>@endif</div>
                @if (isset($movement->supplier_name))
                    <div class="small text-break">{{ __('stock.supplier') }}: <bdi>{{ $movement->supplier_name }}</bdi></div>
                @endif
                @if (isset($movement->receipt_reference))
                    <div class="small text-break">{{ __('stock.receipt_reference') }}: <bdi>{{ $movement->receipt_reference }}</bdi></div>
                @endif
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
