@php
    $isArabic = app()->getLocale() === 'ar';
    $title = $isArabic ? 'ملصق الصندوق' : 'Box Sticker';
    $fields = [
        ($isArabic ? 'الاستلام' : 'Received') => $case->received_on ?? $case->createdAtDate(),
        ($isArabic ? 'التسليم' : 'Due') => $case->initial_delivery_date
            ? \Carbon\Carbon::parse($case->initial_delivery_date)->format('Y-m-d H:i')
            : null,
        ($isArabic ? 'العيادة' : 'Clinic') => $case->clinic_name,
        ($isArabic ? 'الطبيب' : 'Doctor') => $case->client?->name,
        ($isArabic ? 'رقم الملف' : 'File number') => $case->patient_file_number,
        ($isArabic ? 'المريض' : 'Patient') => $case->patient_name,
    ];
@endphp
<!doctype html>
<html lang="{{ $isArabic ? 'ar' : 'en' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} #{{ $case->id }}</title>
    @include('components.solent-theme-assets', ['themeMedia' => 'screen'])
    <style>
        @page { size: 100mm 75mm; margin: 3mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #111; font: 10pt/1.25 Arial, sans-serif; }
        main { width: 100%; max-width: 94mm; margin-inline: auto; overflow-wrap: anywhere; }
        h1 { margin: 0 0 2mm; font-size: 15pt; border-bottom: 1px solid; padding-bottom: 1mm; }
        dl { display: grid; grid-template-columns: 1fr 1fr; gap: 1.3mm 2.5mm; margin: 0; }
        dt { font-size: 8pt; font-weight: bold; }
        dd { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 2mm; }
        th, td { text-align: start; border-top: 1px solid; padding: 0.6mm 0; }
        th:last-child, td:last-child { width: 17mm; text-align: end; }
        @media screen {
            body { padding: 16px; background: var(--surface-raised); color: var(--text-1); font-family: var(--solent-font-family); }
            main { box-sizing: content-box; inline-size: auto; padding: 18px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-panel); box-shadow: var(--panel-shadow); }
            h1, th, td { border-color: var(--border); }
            button { display: block; min-block-size: 44px; margin: 16px auto; padding: 10px 18px; border: 1px solid var(--primary-fill); border-radius: var(--radius-control); background: var(--primary-fill); color: var(--on-primary); font: inherit; cursor: pointer; }
            button:hover { background: var(--primary-fill-hover); }
        }
        @media print { body > :not(main) { display: none; } }
    </style>
</head>
<body>
    <main>
        <h1><bdi>{{ $case->case_id ?: '#' . $case->id }}</bdi></h1>
        <dl>
            @foreach ($fields as $label => $value)
                <div><dt>{{ $label }}</dt><dd><bdi>{{ filled($value) ? $value : '—' }}</bdi></dd></div>
            @endforeach
        </dl>
        <table>
            <thead>
                <tr><th scope="col">{{ $isArabic ? 'نوع الحالة' : 'Job type' }}</th><th scope="col">{{ $isArabic ? 'العدد' : 'Quantity' }}</th></tr>
            </thead>
            <tbody>
                @forelse ($jobLines as $name => $quantity)
                    <tr><td><bdi>{{ $name }}</bdi></td><td>{{ $quantity }}</td></tr>
                @empty
                    <tr><td colspan="2">—</td></tr>
                @endforelse
            </tbody>
        </table>
    </main>
    <button type="button" onclick="window.print()">{{ $isArabic ? 'طباعة الملصق' : 'Print Sticker' }}</button>
    <script>window.addEventListener('load', () => window.print(), { once: true });</script>
</body>
</html>
