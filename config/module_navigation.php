<?php

return [
    'host' => env('SOLENT_MODULES_HOST'),

    'entries' => [
        'inventory' => [
            'enabled' => env('SOLENT_MODULES_INVENTORY', false),
            'path' => '/modules/inventory/',
        ],
        'accounting' => [
            'enabled' => env('SOLENT_MODULES_ACCOUNTING', false),
            'path' => '/modules/accounting/',
        ],
        'payroll' => [
            'enabled' => env('SOLENT_MODULES_PAYROLL', false),
            'path' => '/modules/payroll/',
        ],
    ],
];
