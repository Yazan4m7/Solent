<?php

namespace App\Support;

use App\client;

class DashboardRegionActivity
{
    private const REGIONS = [
        'Amman' => ['amman', 'عمان', 'عمّان'],
        'Irbid' => ['irbid', 'اربد', 'إربد'],
        'Zarqa' => ['zarqa', 'az zarqa', 'الزرقاء'],
        'Salt' => ['salt', 'as-salt', 'balqa', 'balqaa', 'السلط', 'البلقاء'],
        'Madaba' => ['madaba', 'مادبا'],
        'Mafraq' => ['mafraq', 'المفرق'],
        'Jerash' => ['jerash', 'jarash', 'جرش'],
        'Ajloun' => ['ajloun', 'ajlun', 'عجلون'],
        'Karak' => ['karak', 'الكرك'],
        'Tafilah' => ['tafilah', 'tafileh', 'الطفيلة'],
        'Maan' => ['maan', "ma'an", 'معان'],
        'Aqaba' => ['aqaba', 'العقبة'],
    ];

    public function rows(): array
    {
        $totals = [];
        $clients = client::query()->select(['id', 'address'])->withCount([
            'cases as active_case_count' => function ($query) {
                $query->where('delivered_to_client', 0)
                    ->whereHas('jobs', fn ($jobs) => $jobs->where('stage', '!=', -1));
            },
        ])->get();
        foreach ($clients as $client) {
            $count = (int) $client->active_case_count;
            if (!$count) continue;
            foreach (self::REGIONS as $name => $aliases) {
                $pattern = '/(?<![\pL\pN])(?:' . implode('|', array_map(fn ($alias) => preg_quote($alias, '/'), $aliases)) . ')(?![\pL\pN])/iu';
                if (preg_match($pattern, (string) $client->address)) {
                    $totals[$name] = ($totals[$name] ?? 0) + $count;
                    break;
                }
            }
        }
        return collect($totals)->map(fn ($count, $name) => ['name' => $name, 'value' => $count])->values()->all();
    }
}
