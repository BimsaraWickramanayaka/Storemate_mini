<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryDemoSeeder extends Seeder
{
    public function run()
    {
        DB::connection('tenant')->transaction(function () {
            // Product 1
            $macbook = DB::connection('tenant')->table('inventory.products')->insertGetId([
                'id'          => Str::uuid(),
                'sku'         => 'MBP-2024',
                'name'        => 'MacBook Pro 16"',
                'price'       => 2499.99,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // Product 2
            $mouse = DB::connection('tenant')->table('inventory.products')->insertGetId([
                'id'          => Str::uuid(),
                'sku'         => 'MOUSE-MX3',
                'name'        => 'MX Master 3 Mouse',
                'price'       => 99.99,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // Stock for MacBook
            DB::connection('tenant')->table('inventory.stocks')->insert([
                ['id' => Str::uuid(), 'product_id' => $macbook, 'quantity' => 10, 'batch_code' => 'BATCH-001', 'received_at' => now()->subDays(10)],
                ['id' => Str::uuid(), 'product_id' => $macbook, 'quantity' => 5,  'batch_code' => 'BATCH-002', 'received_at' => now()],
            ]);

            // Stock for Mouse
            DB::connection('tenant')->table('inventory.stocks')->insert([
                ['id' => Str::uuid(), 'product_id' => $mouse, 'quantity' => 50, 'batch_code' => 'MOUSE-A', 'received_at' => now()],
            ]);
        });
    }
}