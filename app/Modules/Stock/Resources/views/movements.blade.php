@extends('layouts.app', ['pageSlug' => 'Stock'])

@section('content')
    <x-page-header :title="__('stock.movements')">
        <a href="{{ route('stock.materials.index') }}" class="btn btn-outline-secondary">{{ __('stock.materials') }}</a>
    </x-page-header>

    @include('stock::movement-list', ['showMaterial' => true])
@endsection
