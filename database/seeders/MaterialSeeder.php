<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        // Raw Material
        $rawMaterial = Category::where('code', 'RAW')->first();

        Material::create([
            'category_id' => $rawMaterial->id,
            'name' => 'Steel Rod',
            'opening_balance' => 100.00,
        ]);

        Material::create([
            'category_id' => $rawMaterial->id,
            'name' => 'Copper Wire',
            'opening_balance' => 200.00,
        ]);

        // Finish Goods
        $finishGoods = Category::where('code', 'FG')->first();

        Material::create([
            'category_id' => $finishGoods->id,
            'name' => 'Electric Motor',
            'opening_balance' => 50.00,
        ]);

        Material::create([
            'category_id' => $finishGoods->id,
            'name' => 'Water Pump',
            'opening_balance' => 75.00,
        ]);

        // Spares
        $spares = Category::where('code', 'SPR')->first();

        Material::create([
            'category_id' => $spares->id,
            'name' => 'Bearing Kit',
            'opening_balance' => 150.00,
        ]);

        Material::create([
            'category_id' => $spares->id,
            'name' => 'Rubber Gasket',
            'opening_balance' => 300.00,
        ]);
    }
}
