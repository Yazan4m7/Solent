<?php

namespace App\Support;

use App\sCase;
use Illuminate\Support\Collection;

class DashboardDeliverySchedule
{
    public function days(): Collection
    {
        $start = now()->startOfDay();
        $casesByDate = sCase::with(['client:id,name'])
            ->where('initial_delivery_date', '>=', $start->toDateString())
            ->where('initial_delivery_date', '<', $start->copy()->addDays(4)->toDateString())
            ->orderBy('initial_delivery_date')
            ->get()
            ->groupBy(fn (sCase $case): string => substr($case->getRawOriginal('initial_delivery_date'), 0, 10));

        return collect(['today', 'tomorrow', 'following', 'third'])->map(function (string $key, int $offset) use ($casesByDate, $start): array {
            $date = $start->copy()->addDays($offset)->toDateString();
            $cases = $casesByDate->get($date, collect());
            [$delivered, $pending] = $cases->partition(fn (sCase $case): bool => (int) $case->delivered_to_client === 1);

            return [
                'key' => $key,
                'date' => $date,
                'cases' => $pending->values(),
                'delivered' => $delivered->count(),
            ];
        });
    }
}
