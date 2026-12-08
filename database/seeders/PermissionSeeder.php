<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // IDs are referenced directly by workflow middleware; never renumber them.
        $permissions = [
            1 => 'Designing',
            2 => 'Milling',
            3 => '3D Printing',
            4 => 'Sintering Furnace',
            5 => 'Pressing Furnace',
            6 => 'Finish & Build up',
            7 => 'Quality Control',
            8 => 'Delivery',
            9 => 'Delivery Monitor',
            100 => 'Create a new case',
            102 => 'Edit cases before completion',
            103 => 'View Cases List',
            104 => 'View Invoices List',
            105 => 'Receive payments from delivery',
            106 => 'Lab Workflow',
            107 => 'View Doctors List',
            109 => 'View Delivery Schedule',
            110 => 'Edit delivery date in Delivey Schedule',
            111 => 'Take payments from doctors',
            113 => 'View Cases Screen Monitor',
            114 => 'Create case discounts',
            115 => 'Edit before & after completion',
            116 => 'Reject Cases',
            117 => 'Repeat Cases',
            118 => 'Modify Cases',
            119 => 'Re-do Cases',
            120 => 'Reports',
            121 => 'View Payments',
            122 => 'View all cases in work dashboard',
            123 => 'Main Dashboard',
            124 => 'View Rejected Cases List',
            125 => 'View Abutments Deliveries',
            126 => 'Order Abutments',
            127 => 'Receive Abutments From Delivery',
            128 => 'View Vouchers',
            129 => 'View Waiting Delivery Cases',
            130 => 'Lock & Unlock Cases',
            131 => 'Main Delivery Role',
            133 => 'View Devices Monitor',
        ];

        $now = now();
        $rows = [];
        foreach ($permissions as $id => $name) {
            $rows[] = ['id' => $id, 'name' => $name, 'created_at' => $now, 'updated_at' => $now];
        }
        DB::table('permissions')->insertOrIgnore($rows);
    }
}
