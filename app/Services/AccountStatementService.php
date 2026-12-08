<?php

namespace App\Services;

use App\client;
use App\invoice;
use App\payment;

class AccountStatementService
{
    public function buildForClient(client $client, array $filters = []): array
    {
        [$from, $to] = $this->resolveDateRange($filters);

        $invoices = invoice::with('case')
            ->where('doctor_id', $client->id)
            ->where('status', 1)
            ->whereBetween('date_applied', [$from.' 00:00:00', $to.' 23:59:59'])
            ->get();

        $payments = payment::query()
            ->where('doctor_id', $client->id)
            ->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
            ->get();

        $transactions = $invoices->toBase()
            ->merge($payments)
            ->transform(function ($item) {
                if (!empty($item->date_applied)) {
                    $item->created_at = $item->date_applied;
                } elseif (!empty(optional($item->case)->actual_delivery_date)) {
                    $item->created_at = $item->case->actual_delivery_date;
                }

                return $item;
            })
            ->sortBy('created_at')
            ->values();

        $amountDuePreDate = invoice::query()
            ->where('doctor_id', $client->id)
            ->where('date_applied', '<', $from.' 00:00')
            ->where('status', 1)
            ->sum('amount');

        $amountPaidPreDate = payment::query()
            ->where('doctor_id', $client->id)
            ->where('created_at', '<', $from.' 00:00')
            ->sum('amount');

        $openingBalance = (float) ($amountDuePreDate - $amountPaidPreDate);
        $invoicesAmount = (float) $invoices->whereNull('discount_title')->sum('amount');
        $discounts = (float) $invoices->whereNotNull('discount_title')->sum('amount');
        $amountPaid = (float) $payments->sum('amount');

        return [
            'statementFrom' => $from,
            'statementTo' => $to,
            'statementInvoices' => $invoices,
            'statementPayments' => $payments,
            'statementTransactions' => $transactions,
            'statementAmountDuePreDate' => (float) $amountDuePreDate,
            'statementAmountPaidPreDate' => (float) $amountPaidPreDate,
            'statementOpeningBalance' => $openingBalance,
            'statementInvoicesAmount' => $invoicesAmount,
            'statementDiscounts' => $discounts,
            'statementAmountPaid' => $amountPaid,
            'statementBalanceDue' => (float) ($invoicesAmount - $amountPaid + $openingBalance + $discounts),
        ];
    }

    private function resolveDateRange(array $filters): array
    {
        if ((int) ($filters['allTime'] ?? 0) === 1) {
            return [date('Y-m-d', strtotime('01-01-2021')), now()->toDateString()];
        }

        if (!empty($filters['from']) && !empty($filters['to'])) {
            return [(string) $filters['from'], (string) $filters['to']];
        }

        return [date('Y-m-d', strtotime('first day of this month')), now()->toDateString()];
    }
}
