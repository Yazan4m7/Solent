<?php

namespace App\Modules\Portal\Services;

use App\client;
use App\payment;
use App\Services\AccountStatementService;
use App\sCase;

class PartnersPortalService
{
    public function __construct(private readonly AccountStatementService $accountStatementService)
    {
    }

    public function findClientByPhone(string $phone): ?client
    {
        $normalizedPhone = $this->normalizePhone($phone);

        if ($normalizedPhone === '') {
            return null;
        }

        $matches = client::query()
            ->where('active', '!=', 0)
            ->get(['id', 'name', 'phone', 'clinic_phone', 'password', 'remember_token', 'active'])
            ->filter(function (client $client) use ($normalizedPhone) {
                return $this->phoneMatches($normalizedPhone, $client->phone)
                    || $this->phoneMatches($normalizedPhone, $client->clinic_phone);
            })
            ->values();

        return $matches->count() === 1 ? $matches->first() : null;
    }

    public function buildDashboardData(client $client, array $statementFilters = []): array
    {
        $inProgressCases = sCase::with([
            'jobs.assignedTo',
            'jobs.jobType',
            'jobs.material',
            'jobs.abutmentR',
            'jobs.abutmentDelivery.implant',
            'jobs.abutmentDelivery.abutment',
            'jobs.originalJob.abutmentDelivery.implant',
            'jobs.originalJob.abutmentDelivery.abutment',
            'invoice',
        ])
            ->where('doctor_id', $client->id)
            ->whereNull('actual_delivery_date')
            ->orderBy('initial_delivery_date')
            ->get();

        $completedCases = sCase::with([
            'jobs.assignedTo',
            'jobs.jobType',
            'jobs.material',
            'jobs.abutmentR',
            'jobs.abutmentDelivery.implant',
            'jobs.abutmentDelivery.abutment',
            'jobs.originalJob.abutmentDelivery.implant',
            'jobs.originalJob.abutmentDelivery.abutment',
            'invoice',
        ])
            ->where('doctor_id', $client->id)
            ->whereNotNull('actual_delivery_date')
            ->orderByDesc('actual_delivery_date')
            ->get();

        $payments = payment::query()
            ->where('doctor_id', $client->id)
            ->orderByDesc('created_at')
            ->get();

        return array_merge([
            'currentBalance' => $client->balanceAt(now()),
            'inProgressCases' => $inProgressCases,
            'completedCases' => $completedCases,
            'payments' => $payments,
        ], $this->accountStatementService->buildForClient($client, $statementFilters));
    }

    private function phoneMatches(string $normalizedInput, ?string $candidate): bool
    {
        if ($candidate === null || trim($candidate) === '') {
            return false;
        }

        $candidateVariants = $this->phoneVariants($candidate);

        foreach ($this->phoneVariants($normalizedInput) as $inputVariant) {
            if (in_array($inputVariant, $candidateVariants, true)) {
                return true;
            }
        }

        return false;
    }

    private function phoneVariants(string $phone): array
    {
        $normalized = $this->normalizePhone($phone);

        if ($normalized === '') {
            return [];
        }

        $variants = [$normalized];

        if (str_starts_with($normalized, '962') && strlen($normalized) > 3) {
            $variants[] = '0'.substr($normalized, 3);
        }

        if (str_starts_with($normalized, '0') && strlen($normalized) > 1) {
            $variants[] = '962'.substr($normalized, 1);
        }

        if (strlen($normalized) >= 9) {
            $variants[] = substr($normalized, -9);
        }

        if (strlen($normalized) >= 7) {
            $variants[] = substr($normalized, -7);
        }

        return array_values(array_unique(array_filter($variants)));
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', trim($phone)) ?? '';
    }
}
