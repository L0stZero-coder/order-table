<?php

namespace Database\Seeders;

use App\Models\Courier;
use App\Models\Manager;
use App\Models\OrderStatus;
use App\Models\OrderType;
use App\Models\PauseReason;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndLookupSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@wye.local'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        foreach ([
            ['name' => 'Unit 1', 'code' => 'U1'],
            ['name' => 'Unit 2', 'code' => 'U2'],
            ['name' => 'Unit 3', 'code' => 'U3'],
        ] as $unit) {
            Unit::firstOrCreate(['code' => $unit['code']], $unit + ['is_active' => true]);
        }

        foreach (['Standard', 'Priority', 'Bulk', 'Return'] as $type) {
            OrderType::firstOrCreate(['name' => $type]);
        }

        foreach ([
            ['name' => 'New', 'slug' => 'new', 'color' => 'slate', 'sort_order' => 1],
            ['name' => 'Picking', 'slug' => 'picking', 'color' => 'amber', 'sort_order' => 2],
            ['name' => 'Packing', 'slug' => 'packing', 'color' => 'blue', 'sort_order' => 3],
            ['name' => 'Ready to Dispatch', 'slug' => 'ready-to-dispatch', 'color' => 'indigo', 'sort_order' => 4],
            ['name' => 'Dispatched', 'slug' => 'dispatched', 'color' => 'emerald', 'sort_order' => 5],
            ['name' => 'Completed', 'slug' => 'completed', 'color' => 'green', 'sort_order' => 6],
            ['name' => 'Paused Picking', 'slug' => 'paused-picking', 'color' => 'orange', 'sort_order' => 7],
            ['name' => 'Paused Packing', 'slug' => 'paused-packing', 'color' => 'orange', 'sort_order' => 8],
            ['name' => 'Cancelled', 'slug' => 'cancelled', 'color' => 'red', 'sort_order' => 9],
        ] as $status) {
            OrderStatus::firstOrCreate(['slug' => $status['slug']], $status);
        }

        foreach ([
            ['name' => 'Missing stock', 'category' => 'picking'],
            ['name' => 'Damaged item', 'category' => 'packing'],
            ['name' => 'Waiting for approval', 'category' => 'general'],
            ['name' => 'PDF issue', 'category' => 'general'],
            ['name' => 'Wrong order details', 'category' => 'general'],
            ['name' => 'Staff issue', 'category' => 'general'],
            ['name' => 'Other', 'category' => 'general'],
        ] as $reason) {
            PauseReason::firstOrCreate(['name' => $reason['name']], $reason + ['is_active' => true]);
        }

        foreach (['DPD', 'FedEx', 'Royal Mail', 'DHL'] as $courier) {
            Courier::firstOrCreate(['name' => $courier], ['is_active' => true]);
        }

        foreach (['Manager A', 'Manager B', 'Manager C'] as $manager) {
            Manager::firstOrCreate(['name' => $manager], ['is_active' => true]);
        }
    }
}
