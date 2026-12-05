<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @php($currencyUnitAr = (string) ($currencyContext['unit_ar'] ?? 'دينار'))
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

    <link href="{{ asset(mix('assets/css/solent-theme.css')) }}" rel="stylesheet">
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
                    📍 اربد - شارع عبده بقاعور
                </div>
            </div>
            <div class="case-id-container">
                <div class="serial-number">
                    № {{ $case->case_id }}
                </div>
            </div>
        </header>

        <section class="meta-info">
            <div class="date-field">
                التاريخ: <span class="dotted-line" style="min-width: 50px;">{{ $case->actual_delivery_date ? date('d', strtotime($case->actual_delivery_date)) : '' }}</span> /
                <span class="dotted-line" style="min-width: 50px;">{{ $case->actual_delivery_date ? date('m', strtotime($case->actual_delivery_date)) : '' }}</span> /
                {{ $case->actual_delivery_date ? date('Y', strtotime($case->actual_delivery_date)) : '۲۰۲' }}
            </div>
            <div class="doctor-field">
                الدكتور <span class="dotted-line">{{ $case->client->name }}</span> المحترم
            </div>
        </section>

        <section class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>العدد</th>
                        <th>التفاصيل</th>
                        <th>الإجمالي<br>{{ $currencyUnitAr }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($case->jobs as $job)
                    <tr>
                        <td>{{ count(explode(',', $job->unit_num)) }}</td>
                        <td>{{ $job->jobType->name }} - {{ str_replace(' لون/Color:', '', $job->material->name) }}</td>
                        <td>{{ $job->unit_price * count(explode(',', $job->unit_num)) }}</td>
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
                                <span class="checkbox"></span> نقداً
                            </div>
                            <div>
                                بموجب شيك <span class="dotted-line" style="min-width: 100px;"></span>
                                بتاريخ <span class="dotted-line" style="min-width: 30px;"></span> /
                                <span class="dotted-line" style="min-width: 30px;"></span> /
                                ۲۰۲
                            </div>
                        </td>
                        <td class="totals">
                            <div class="totals-grid">
                                <span>الرصيد المدور</span>   <span class="value">{{ $case->client->balance - $case->invoice->amount }}</span>
                                <span>دفعة</span>           <span class="value">&nbsp;</span>
                                <span>الرصيد بعد الدفعة</span> <span class="value">&nbsp;</span>
                                <span>الإجمالي</span>        <span class="value">{{ $case->invoice->amount }}</span>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <footer>
            <span style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;"><img src="https://i.ibb.co/GTP1v2n/facebook.png" alt="facebook" border="0" width="20px"> fb_id</span>
            <span style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;"><img src="https://i.ibb.co/bJpLpns/gmail.png" alt="gmail" border="0" width="20px"> email</span>
            <span style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;"><img src="https://i.ibb.co/c2p2L8t/instagram.png" alt="instagram" border="0" width="20px"> insta_id</span>
        </footer>
    </div>

</body>
</html>
