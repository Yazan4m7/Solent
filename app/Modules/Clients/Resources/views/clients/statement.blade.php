@push('theme-scopes') clients-clients-statement @endpush
@extends(($printMode ?? false) ? 'layouts.print' : 'layouts.app', ['pageSlug' => 'Statement Of Account'])

@section('content')
    @php
        $currencyLabel = $currencyLabel ?? (string) ($currencyContext['display'] ?? $currencyContext['code'] ?? 'JOD');
        $statementLogo = asset($brandingLogoPath ?? config('branding.defaults.logo_path'));
        $statementBrand = $brandingName ?? config('branding.defaults.name', 'Solent');
        $invoicesAmount = $transactions
            ? $transactions->whereNotNull('case_id')->whereNull('discount_title')->sum('amount')
            : 0;
        $discounts = $transactions
            ? $transactions->whereNotNull('case_id')->whereNotNull('discount_title')->sum('amount')
            : 0;
        $amountPaid = $transactions ? $transactions->whereNull('case_id')->sum('amount') : 0;
        $openingBalance = $openingBalance ?? 0;
        $balanceDue = $invoicesAmount - $amountPaid + $openingBalance + $discounts;
        $runningBalance = $openingBalance;
        $discountExists = false;
        $statementUi = trans('ui.dom');
        $statementText = static function (string $key) use ($statementUi): string {
            return (string) ($statementUi[$key] ?? $key);
        };
        $statementPrintUrl = route('client-statement-admin', [
            'id' => $client->id,
            'from' => substr($from, 0, 10),
            'to' => substr($to, 0, 10),
            'print' => 1,
        ]);

        $clientRawName = trim((string) $client->name);
        $doctorPrefix = $statementText('Doctor prefix');
        if (preg_match('/^(د[\.\s\/]|Dr[\.\s\/]|Doctor\s)/iu', $clientRawName)) {
            $clientDisplayName = $clientRawName;
        } else {
            $clientDisplayName = $doctorPrefix . ' ' . $clientRawName;
        }
    @endphp


    <main class="statement-page">
        <form class="statement-toolbar" method="GET" action="{{ route('client-statement-admin', $client->id) }}">
            <input type="hidden" name="id" value="{{ $client->id }}">

            <div class="statement-field">
                <label class="solent-filter-label" for="statement-from"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>{{ $statementText('From date') }}</span></label>
                <input dir="ltr" class="form-control" id="statement-from" type="date" name="from" value="{{ $from }}">
            </div>

            <div class="statement-field">
                <label class="solent-filter-label" for="statement-to"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>{{ $statementText('To date') }}</span></label>
                <input dir="ltr" class="form-control" id="statement-to" type="date" name="to" value="{{ $to }}">
            </div>

            <div class="statement-actions">
                <button class="btn statement-action statement-action--filter" type="submit">
                    <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    {{ $statementText('Apply') }}
                </button>
                <button class="btn statement-action statement-action--all" type="button"
                    onclick="window.location='{{ route('client-statement-admin', ['id' => $client->id, 'allTime' => 1]) }}'">
                    {{ $statementText('All time') }}
                </button>
                <a class="btn statement-action statement-action--print" href="{{ $statementPrintUrl }}" target="_blank"
                    rel="noopener" aria-label="{{ $statementText('Print account statement') }}">
                    <i class="fa-solid fa-print" aria-hidden="true"></i>
                    {{ $statementText('Print') }}
                </a>
            </div>
        </form>

        <article class="statement-document">
            <div class="statement-accent-stripe"></div>

            <header class="statement-header">
                <div class="statement-brand">
                    <img class="statement-brand__logo" src="{{ $statementLogo }}" alt="{{ $statementBrand }} {{ $statementText('logo') }}">
                    <div class="statement-brand__divider"></div>
                    <div class="statement-brand__copy">
                        <strong>{{ $statementBrand }}</strong>
                        <span>{{ app()->isLocale('ar') ? 'مختبرات صناعة وتجميل الأسنان' : config('branding.defaults.copy.tagline', 'Precision dental labs, refined.') }}</span>
                    </div>
                </div>

                <div class="statement-heading">
                    <h1>{{ $statementText('Account Statement') }}</h1>
                    <div class="statement-heading__badge">
                        <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>
                        <span>{{ substr($from, 0, 10) }} — {{ substr($to, 0, 10) }}</span>
                    </div>
                </div>
            </header>

            <div class="statement-content">
                <section class="statement-recipient-card" aria-label="{{ $statementText('Account overview') }}">
                    <div class="statement-recipient-info">
                        <div class="statement-recipient-eyebrow">
                            <i class="fa-solid fa-user-doctor" aria-hidden="true"></i>
                            <span>{{ $statementText('Prepared for') }}</span>
                        </div>
                        <h2 class="statement-recipient-name">{{ $clientDisplayName }}</h2>
                        <p class="statement-recipient-sub">{{ $statementText('A complete record of invoices, payments, discounts, and the resulting account balance.') }}</p>
                    </div>

                    <div class="statement-recipient-meta">
                        <div class="statement-recipient-meta__item">
                            {{ $statementText('Doctor ID') }}: <strong dir="ltr">#{{ $client->id }}</strong>
                        </div>
                        @if (!empty($client->phone))
                            <div class="statement-recipient-meta__item">
                                <span dir="ltr">{{ $client->phone }}</span>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="statement-summary" aria-label="{{ $statementText('Account overview') }}">
                    <div class="statement-metric">
                        <span class="statement-metric__label">{{ $statementText('Opening balance') }}</span>
                        <div class="statement-metric__value{{ $openingBalance < 0 ? ' solent-negative' : '' }}" dir="ltr">
                            {{ \App\View\Presenters\DisplayNumber::format((float) $openingBalance, 2) }}
                            <span class="statement-metric__unit">{{ $currencyLabel }}</span>
                        </div>
                    </div>
                    <div class="statement-metric">
                        <span class="statement-metric__label">{{ $statementText('Invoices') }} (+)</span>
                        <div class="statement-metric__value" dir="ltr">
                            {{ \App\View\Presenters\DisplayNumber::format((float) $invoicesAmount, 2) }}
                            <span class="statement-metric__unit">{{ $currencyLabel }}</span>
                        </div>
                    </div>
                    <div class="statement-metric">
                        <span class="statement-metric__label">{{ $statementText('Payments') }} (&minus;)</span>
                        <div class="statement-metric__value" dir="ltr">
                            {{ \App\View\Presenters\DisplayNumber::format((float) $amountPaid, 2) }}
                            <span class="statement-metric__unit">{{ $currencyLabel }}</span>
                        </div>
                    </div>
                    <div class="statement-metric">
                        <span class="statement-metric__label">{{ $statementText('Discounts') }} (&minus;)</span>
                        <div class="statement-metric__value" dir="ltr">
                            {{ \App\View\Presenters\DisplayNumber::format((float) $discounts, 2) }}
                            <span class="statement-metric__unit">{{ $currencyLabel }}</span>
                        </div>
                    </div>
                    <div class="statement-metric statement-metric--balance">
                        <span class="statement-metric__label">{{ $statementText('Balance due') }}</span>
                        <div class="statement-metric__value{{ $balanceDue < 0 ? ' solent-negative' : '' }}" dir="ltr">
                            {{ \App\View\Presenters\DisplayNumber::format((float) $balanceDue, 2) }}
                            <span class="statement-metric__unit">{{ $currencyLabel }}</span>
                        </div>
                    </div>
                </section>

                <section class="statement-table-section" aria-labelledby="statement-transactions-title">
                    <div class="statement-table-heading">
                        <h2 id="statement-transactions-title">{{ $statementText('Transaction history') }}</h2>
                        <span class="statement-table-heading__count">
                            {{ str_replace(':count', $transactions->count(), $statementText('Transactions count')) }}
                        </span>
                    </div>

                    <div class="statement-table-wrap">
                        <table class="statement-table">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 14%;">{{ $statementText('Date') }}</th>
                                    <th scope="col" style="width: 13%;">{{ $statementText('Transaction') }}</th>
                                    <th scope="col" style="width: 33%;">{{ $statementText('Description') }}</th>
                                    <th class="statement-col-amount" scope="col" style="width: 13%;">{{ $statementText('Payment') }}</th>
                                    <th class="statement-col-amount" scope="col" style="width: 13%;">{{ $statementText('Amount') }}</th>
                                    <th class="statement-col-amount" scope="col" style="width: 14%;">{{ $statementText('Balance') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $transaction)
                                    @php
                                        if (isset($transaction->case_id)) {
                                            $runningBalance += $transaction->amount;
                                        } else {
                                            $runningBalance -= $transaction->amount;
                                        }

                                        if (isset($transaction->discount)) {
                                            $discountExists = true;
                                        }

                                        $isInvoice = isset($transaction->case_id) && isset($transaction->case);
                                        $isDiscount = isset($transaction->case_id) && !isset($transaction->case);
                                        $isPayment = !isset($transaction->case_id);

                                        $transactionType = $isInvoice
                                            ? $statementText('Invoice')
                                            : ($isDiscount ? $statementText('Discount') : $statementText('Payment'));

                                        $description = isset($transaction->case_id)
                                            ? (isset($transaction->case)
                                                ? ($transaction->rejection_invoice == 1
                                                    ? $transaction->case->patient_name . ' / مرتجع'
                                                    : str_replace('/ تعديل', '', $transaction->case->patient_name))
                                                : $transaction->discount_title)
                                            : $transaction->notes;

                                        $badgeClass = $isInvoice
                                            ? 'statement-badge--invoice'
                                            : ($isDiscount ? 'statement-badge--discount' : 'statement-badge--payment');
                                    @endphp
                                    <tr>
                                        <td class="statement-col-date" dir="ltr">{{ substr($transaction->created_at, 0, 10) }}</td>
                                        <td>
                                            <span class="statement-badge {{ $badgeClass }}">{{ $transactionType }}</span>
                                        </td>
                                        <td>{{ $description }}</td>
                                        <td class="su-3b80c65a5c statement-col-amount" dir="ltr" >
                                            {{ isset($transaction->case_id) ? '—' : \App\View\Presenters\DisplayNumber::format((float) $transaction->amount, 2) }}
                                        </td>
                                        <td class="statement-col-amount" dir="ltr">
                                            {{ isset($transaction->case_id) ? \App\View\Presenters\DisplayNumber::format((float) $transaction->amount, 2) : '—' }}
                                            {{ isset($transaction->discount) ? '*' : '' }}
                                        </td>
                                        <td class="statement-col-amount statement-col-balance{{ $runningBalance < 0 ? ' solent-negative' : '' }}" dir="ltr">
                                            {{ \App\View\Presenters\DisplayNumber::format((float) $runningBalance, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="statement-empty" colspan="6">
                                            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
                                            <span>{{ $statementText('No transactions were recorded for this period.') }}</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <footer class="statement-footer">
                        <div class="statement-footer__note">
                            {{ $discountExists ? $statementText('* Discount applied to one or more transactions.') : $statementText('Generated from the account ledger for the selected period.') }}
                        </div>
                        <div class="statement-footer__balance">
                            <span class="statement-footer__balance-label">{{ $statementText('Closing balance') }}:</span>
                            <div class="statement-footer__balance-amount{{ $runningBalance < 0 ? ' solent-negative' : '' }}" dir="ltr">
                                {{ \App\View\Presenters\DisplayNumber::format((float) $runningBalance, 2) }}
                                <span>{{ $currencyLabel }}</span>
                            </div>
                        </div>
                    </footer>
                </section>
            </div>
        </article>
    </main>
@endsection

@push('js')
    @if ($printMode ?? false)
    <script>
        window.addEventListener('load', function () {
            window.print();
        });

        window.addEventListener('afterprint', function () {
            window.close();
        });
    </script>
    @endif
@endpush
