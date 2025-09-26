<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
            ['id' => 1, 'name' => 'Breakfast'],
            ['id' => 2, 'name' => 'Lunch'],
            ['id' => 3, 'name' => 'Snacks'],
            ['id' => 4, 'name' => 'Drinks'],
        ]);
    }
}
