@php($selectedShade = (string) ($selectedShade ?? '0'))
<option value="0" {{ in_array($selectedShade, ['', '0'], true) ? 'selected' : '' }}>{{ __('None') }}</option>
@if ($selectedShade !== '' && $selectedShade !== '0' && !in_array($selectedShade, $shadeCodes, true))
    <option value="{{ $selectedShade }}" selected>{{ $selectedShade }}</option>
@endif
@foreach ($shadeCodes as $shadeCode)
    <option value="{{ $shadeCode }}" {{ $selectedShade === $shadeCode ? 'selected' : '' }}>{{ $shadeCode }}</option>
@endforeach
