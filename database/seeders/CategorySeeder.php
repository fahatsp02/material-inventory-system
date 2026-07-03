<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Raw Material',
                'code' => 'RAW'
            ],
            [
                'name' => 'Finish Goods',
                'code' => 'FG'
            ],
            [
                'name' => 'Spares',
                'code' => 'SPR'
            ],
            [
                'name' => 'Machines',
                'code' => 'MAC'
            ],
            [
                'name' => 'Others',
                'code' => 'OTH'
            ],
        ];

        foreach ($categories as $category) {

            Category::create($category);

        }
    }
}
