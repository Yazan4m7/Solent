<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ trans('ui.direction') }}">
<head>
    @php
        $isArabic = app()->isLocale('ar');
        $currencyUnit = $isArabic ? ($currencyContext['unit_ar'] ?? 'دينار') : ($currencyContext['code'] ?? 'JOD');
        $amount = static fn ($value) => \App\View\Presenters\DisplayNumber::format((float) $value, 3);
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isArabic ? 'فاتورة' : 'Invoice' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @include('components.solent-theme-assets')
</head>
<body class="solent-theme" data-theme-screens="cases-cases-invoice">

    <div class="invoice-box">
        <div class="top-bar"></div>

        <header>
            <div class="logo-container">
                <svg class="logo" viewBox="0 0 60 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M52.1 19.3C52.1 9.4 43.6 2.3 32.7 2.3C21.8 2.3 10.6 9.5 10.6 21.6C10.6 28.1 13 32.7 15.1 36.6C10.2 40.5 5 47.3 5 56.4C5 63.9 11.2 70 19.2 70C24.4 70 28.5 67 31.4 63.2C34.2 67 38.3 70 43.5 70C51.5 70 57.7 63.9 57.7 56.4C57.7 47.3 52.5 40.5 47.6 36.6C49.7 32.7 52.1 28.1 52.1 21.6V19.3Z" fill="#8a9bbf"/>
                  <path d="M19.1 41.6C23.6 37.1 30.7 37.1 39.5 41.6C37.6 37.7 35.3 34.3 32.7 31.5C30 28.6 26.6 28.2 23.1 31.5C22.7 34.3 21 37.7 19.1 41.6Z" fill="white"/>
                </svg>
                <div class="address">
                    {{ $isArabic ? 'اربد - شارع عبده بقاعور' : 'Irbid · Abdo Baqour Street' }}
                </div>
            </div>
            <div class="case-id-container">
                <div class="serial-number">
                    <bdi dir="ltr">№ {{ $case->case_id }}</bdi>
                </div>
            </div>
        </header>

        <section class="meta-info">
            <div class="date-field">
                {{ $isArabic ? 'التاريخ' : 'Date' }}
                <bdi class="dotted-line invoice-date" dir="ltr">{{ $case->actual_delivery_date ? date('d/m/Y', strtotime($case->actual_delivery_date)) : '—' }}</bdi>
            </div>
            <div class="doctor-field">
                {{ $isArabic ? 'الدكتور' : 'Doctor' }} <bdi class="dotted-line">{{ $case->client->name }}</bdi>
            </div>
        </section>

        <section class="table-container">
            <table>
                <thead>
                    <tr>
                        <th scope="col">{{ $isArabic ? 'العدد' : 'Qty' }}</th>
                        <th scope="col">{{ $isArabic ? 'التفاصيل' : 'Details' }}</th>
                        <th scope="col">{{ $isArabic ? 'الإجمالي' : 'Total' }} <bdi>{{ $currencyUnit }}</bdi></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($case->jobs as $job)
                    <tr>
                        <td class="solent-number-cell"><bdi dir="ltr">{{ $amount(count(explode(',', $job->unit_num))) }}</bdi></td>
                        <td>{{ $job->jobType->name }} - {{ str_replace(' لون/Color:', '', $job->material->name) }}</td>
                        <td class="solent-number-cell"><bdi dir="ltr">{{ $amount($job->unit_price * count(explode(',', $job->unit_num))) }}</bdi></td>
                    </tr>
                    @endforeach
                    @for ($i = 0; $i < (7 - $case->jobs->count()); $i++)
                    <tr><td>&nbsp;</td><td></td><td></td></tr>
                    @endfor
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="payment-details">
                            <div>
                                <span class="checkbox" aria-hidden="true"></span> {{ $isArabic ? 'نقداً' : 'Cash' }}
                            </div>
                            <div>
                                {{ $isArabic ? 'بموجب شيك' : 'Cheque' }} <span class="dotted-line invoice-blank-line"></span>
                                {{ $isArabic ? 'بتاريخ' : 'Date' }} <bdi class="dotted-line invoice-blank-line" dir="ltr">&nbsp;</bdi>
                            </div>
                        </td>
                        <td class="totals">
                            <div class="totals-grid">
                                <span>{{ $isArabic ? 'الرصيد المدور' : 'Balance brought forward' }}</span><span class="value"><bdi dir="ltr">{{ $amount($case->client->balance - $case->invoice->amount) }}</bdi></span>
                                <span>{{ $isArabic ? 'دفعة' : 'Payment' }}</span><span class="value">&nbsp;</span>
                                <span>{{ $isArabic ? 'الرصيد بعد الدفعة' : 'Balance after payment' }}</span><span class="value">&nbsp;</span>
                                <span>{{ $isArabic ? 'الإجمالي' : 'Total' }}</span><span class="value"><bdi dir="ltr">{{ $amount($case->invoice->amount) }}</bdi></span>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <footer>
            <bdi>{{ $brandingName ?? config('branding.defaults.name') }}</bdi>
            @if ($contact = data_get($brandingSettings ?? null, 'copy.contact'))
                <bdi>{{ $contact }}</bdi>
            @endif
        </footer>
    </div>

</body>
</html>
