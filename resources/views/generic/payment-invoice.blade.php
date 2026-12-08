<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @php
        $brandLogo = asset($brandingLogoPath ?? config('branding.defaults.logo_path'));
        $brandTitle = $brandingName ?? config('branding.defaults.name');
        $currencyLabel = (string) ($currencyContext['display'] ?? $currencyContext['code'] ?? 'JOD');
        $currencyUnitAr = (string) ($currencyContext['unit_ar'] ?? 'دينار');
        $currencyNameAr = (string) ($currencyContext['name_ar'] ?? 'دينار أردني');
        $currencyPhraseAr = $currencyNameAr . ' لا غير';
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brandTitle }} | Invoice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

@include('components.solent-theme-assets')
</head>
<body class="solent-theme solent-invoice-document" data-theme-screens="generic-payment-invoice" style="--document-watermark: url(&quot;{{ $brandLogo }}&quot;)">

    <button class="print-button" onclick="window.print()">print</button>

    <div class="invoice-box">
        <div class="top-bar"></div>

        <header>
            <div class="logo-area">
                <img src="{{ $brandLogo }}" alt="{{ $brandingName ?? 'Brand' }} Logo" class="logo">
                <div class="serial-number">
                    سند دفع / Payment
                </div>
            </div>

            <div class="title">

                <h2>{{ $brandTitle }}</h2>
                <div class="address">Digital dental laboratory</div>
            </div>

            <div class="contact-info">
                <div class="su-99ff2f677f phones" >
                    <span>{{ $brandTitle }} Digital Dental Lab</span>
                    <span>Precision - Reliability - Speed</span>
                </div>
            </div>
        </header>

        <section class="meta-info">
            <div class="doctor-field">
                الدكتور <span class="dotted-line">{{ $client->name }}</span> المحترم
            </div>
            <div class="date-field" style="float: left;">
                التاريخ: <span class="dotted-line" style="min-width: 50px;">{{ now()->format('d / m / Y') }}</span>
            </div>
        </section>

        <section class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>الإجمالي<br>{{ $currencyUnitAr }}</th>
                        <th>التفاصيل</th>
                        <th>العدد</th>
                    </tr>
                </thead>
                <tbody>
                    @for($j = 0; $j < 7; $j++)
                        <tr><td>&nbsp;</td><td></td><td></td></tr>
                    @endfor
                </tbody>
                <tfoot>
                    @php
                        $clientBalance = $client->balance ?? 0;
                        $previousBalance = $clientBalance;
                        $balanceAfterCase = $clientBalance;
                    @endphp

                    <!-- Previous Balance Row -->
                    <tr>
                        <td style="padding: 8px;" class="su-65f9d5a3d9">
                            <span id="previousBalance" class="editable-value" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format($previousBalance, 2) }}</span><span class="edit-icon">✏️</span>
                        </td>
                        <td colspan="2" style="padding: 8px;border-left: 1px solid #333;" class="su-30489cbd39">
                            الرصيد المدور
                        </td>
                    </tr>

                    <!-- Payment Row (Cash) -->
                    <tr >
                        <td style="padding: 8px;" class="su-65f9d5a3d9">
                            <input dir="ltr" type="number"
                                   id="paymentAmount"
                                   step="0.01"
                                   placeholder="0.00"
                                   style="width: 80px;border-bottom: 1px dotted #333;padding: 4px;" class="su-9d00c18210">
                        </td>
                        <td colspan="2" style="padding: 8px;border-left: 1px solid #333;" class="su-30489cbd39">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="flex: 1;" class="su-30489cbd39">
                                    دفعة <span id="paymentInWords" style="display: inline-block;">............................................................ {{ $currencyPhraseAr }}</span>
                                </span>
                                <span style="margin-left:18px" >نقداً</span>
                            </div>
                            <div style="margin-top: 5px;">
                                بموجب شيك  ..............................................................................................  بتاريخ &nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;&nbsp;  202
                            </div>
                        </td>


                    </tr>

                    <!-- Balance After Payment Row -->
                    <tr>
                        <td style="padding: 8px;" class="su-65f9d5a3d9">
                            <span id="balanceAfterPayment" class="editable-value" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format($balanceAfterCase, 2) }}</span><span class="edit-icon">✏️</span>
                        </td>
                        <td colspan="2" style="padding: 8px;border-left: 1px solid #333;" class="su-30489cbd39">
                            الرصيد بعد الدفعة
                        </td>
                    </tr>

                    <!-- Total Row -->
                    <tr>
                        <td style="padding: 8px;" class="su-ca2a0f789b">
                            <span id="netTotal" class="editable-value" dir="ltr">{{ \App\View\Presenters\DisplayNumber::format($client->balance, 2) }}</span><span class="edit-icon">✏️</span>
                        </td>
                        <td colspan="2" style="padding: 8px;border-left: 1px solid #333;" class="su-3749eeb137">
                            الإجمالي
                        </td>
                    </tr>
                </tfoot>
            </table>
            </section>

            <footer>

                <span>Precision dental restorations</span>
                <span>Trusted digital workflows</span>
            </footer>
        </div>

        <script>
            function numberToWords(num) {
                if (num === 0) return "صفر";

                let ones = ["", "واحد", "اثنان", "ثلاثة", "أربعة", "خمسة", "ستة", "سبعة", "ثمانية", "تسعة",
                    "عشرة", "أحد عشر", "اثنا عشر", "ثلاثة عشر", "أربعة عشر", "خمسة عشر",
                    "ستة عشر", "سبعة عشر", "ثمانية عشر", "تسعة عشر"];
                let tens = ["", "", "عشرون", "ثلاثون", "أربعون", "خمسون", "ستون", "سبعون", "ثمانون", "تسعون"];

                function under100(n) {
                    if (n < 20) return ones[n];
                    let t = Math.floor(n / 10);
                    let o = n % 10;
                    if (o === 0) return tens[t];
                    return ones[o] + " و" + tens[t];
                }

                function under1000(n) {
                    if (n < 100) return under100(n);
                    let h = Math.floor(n / 100);
                    let rest = n % 100;

                    let hundredWord = "";
                    if (h === 1) hundredWord = "مئة";
                    else if (h === 2) hundredWord = "مئتان";
                    else hundredWord = ones[h] + " مئة";

                    if (rest === 0) return hundredWord;
                    return hundredWord + " و" + under100(rest);
                }

                // Thousands
                if (num < 1000) return under1000(num);

                let thousands = Math.floor(num / 1000);
                let rest = num % 1000;

                let thousandWord = "";
                if (thousands === 1) thousandWord = "ألف";
                else if (thousands === 2) thousandWord = "ألفان";
                else if (thousands < 11) thousandWord = ones[thousands] + " آلاف";
                else thousandWord = under1000(thousands) + " ألف";

                if (rest === 0) return thousandWord;
                return thousandWord + " و" + under1000(rest);
            }

            document.getElementById("paymentAmount").addEventListener("input", function () {
                const value = parseInt(this.value) || 0;
                const paymentInWordsSpan = document.getElementById("paymentInWords");
                const currencyPhraseAr = @json($currencyPhraseAr);

                if (value > 0) {
                    paymentInWordsSpan.innerText = numberToWords(value) + " " + currencyPhraseAr;
                } else {
                    paymentInWordsSpan.innerText = "............................................................ " + currencyPhraseAr;
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                // Make totals editable when clicking pencil icons
                function makeEditable(spanElement) {
                    const initialValue = spanElement.textContent.trim().replace(/,/g, '');
                    const input = document.createElement('input');
                    input.type = 'number';
                    input.step = '0.01';
                    input.className = 'editable-input';
                    input.value = initialValue;
                    input.style.width = '100px';
                    input.style.textAlign = 'center';
                    input.style.fontFamily = 'Cairo, sans-serif';
                    input.style.fontSize = '1em';

                    spanElement.style.display = 'none';
                    spanElement.parentNode.insertBefore(input, spanElement.nextSibling);
                    input.focus();
                    input.select();

                    const saveChanges = function() {
                        const newValue = parseFloat(input.value) || 0;
                        spanElement.textContent = newValue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).replace(/\.00$/, '');
                        spanElement.style.display = 'inline-block';
                        input.remove();
                    };

                    input.addEventListener('blur', saveChanges);
                    input.addEventListener('keypress', function(e) {
                        if (e.key === 'Enter') {
                            saveChanges();
                        }
                    });
                }

                // Attach click handlers to all edit icons
                document.querySelectorAll('.edit-icon').forEach(icon => {
                    icon.addEventListener('click', function() {
                        const span = this.previousElementSibling; // The span right before the icon
                        if (span && span.classList.contains('editable-value')) {
                            makeEditable(span);
                        }
                    });
                });

                // Payment calculation
                const paymentInput = document.getElementById('paymentAmount');
                const initialBalance = {{ $clientBalance }};

                if (paymentInput) {
                    paymentInput.addEventListener('input', function() {
                        const paymentAmount = parseFloat(this.value) || 0;

                        // Update balance after payment
                        const newBalance = initialBalance - paymentAmount;
                        document.getElementById('balanceAfterPayment').textContent = newBalance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).replace(/\.00$/, '');

                        // Update net total
                        document.getElementById('netTotal').textContent = newBalance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).replace(/\.00$/, '');
                    });
                }
            });
        </script>
    </body>
</html>
