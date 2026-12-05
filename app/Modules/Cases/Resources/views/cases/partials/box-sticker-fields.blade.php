@php
    $isArabic = app()->getLocale() === 'ar';
    $stickerFields = [
        'clinic_name' => [$isArabic ? 'اسم العيادة' : 'Clinic name', 'text', 160, $case->clinic_name ?? ''],
        'patient_file_number' => [$isArabic ? 'رقم ملف المريض' : 'Patient file number', 'text', 80, $case->patient_file_number ?? ''],
        'received_on' => [$isArabic ? 'تاريخ الاستلام' : 'Receipt date', 'date', null, $case->received_on ?? ($case ?? null)?->createdAtDate() ?? now()->toDateString()],
    ];
@endphp

@foreach ($stickerFields as $field => [$label, $type, $maxLength, $value])
    <div class="{{ $fieldClass }}">
        <label class="{{ $labelClass ?? '' }}" for="sticker-{{ $field }}">{{ $label }}</label>
        <input class="form-control {{ $inputClass ?? '' }} @error($field) is-invalid @enderror"
            id="sticker-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $value) }}"
            @if ($maxLength) maxlength="{{ $maxLength }}" @endif>
        @error($field)
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
@endforeach
