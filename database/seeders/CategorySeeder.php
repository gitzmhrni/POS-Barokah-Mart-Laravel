<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Sembako', 'Minuman', 'Makanan Ringan', 'Kebutuhan Rumah Tangga'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
