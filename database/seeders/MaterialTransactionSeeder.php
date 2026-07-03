<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\MaterialTransaction;
use Illuminate\Database\Seeder;

class MaterialTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $steelRod = Material::where('name', 'Steel Rod')->first();
        $copperWire = Material::where('name', 'Copper Wire')->first();
        $electricMotor = Material::where('name', 'Electric Motor')->first();
        $waterPump = Material::where('name', 'Water Pump')->first();

        MaterialTransaction::insert([

            // Steel Rod
            [
                'material_id' => $steelRod->id,
                'quantity' => 50.00,
                'transaction_date' => now()->subDays(7),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'material_id' => $steelRod->id,
                'quantity' => -20.00,
                'transaction_date' => now()->subDays(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Copper Wire
            [
                'material_id' => $copperWire->id,
                'quantity' => 30.00,
                'transaction_date' => now()->subDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'material_id' => $copperWire->id,
                'quantity' => -15.00,
                'transaction_date' => now()->subDays(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Electric Motor
            [
                'material_id' => $electricMotor->id,
                'quantity' => 10.00,
                'transaction_date' => now()->subDays(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'material_id' => $electricMotor->id,
                'quantity' => -5.00,
                'transaction_date' => now()->subDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Water Pump
            [
                'material_id' => $waterPump->id,
                'quantity' => 25.00,
                'transaction_date' => now()->subDay(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'material_id' => $waterPump->id,
                'quantity' => -10.00,
                'transaction_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
