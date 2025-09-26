<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Tea / Drinks / Snacks
            ['name' => 'Tea', 'description' => 'Hot tea', 'price' => 10.00, 'category_id' => 1,'image' => 'meals/tea.avif',
],
            ['name' => 'Porridge', 'description' => 'Fresh porridge', 'price' => 20.00, 'category_id' => 1,'image' => 'meals/porridge.jpeg'],
            ['name' => 'Mandazi', 'description' => 'Sweat seasoned mandazi', 'price' => 10.00, 'category_id' => 3,'image' => 'meals/mandazi.jpeg'],
            ['name' => 'Chapati', 'description' => 'Soft chapati', 'price' => 20.00, 'category_id' => 3,'image' => 'meals/chapati.jpeg'],
            ['name' => 'Boiled Maize', 'description' => 'Properly boiled maize', 'price' => 20.00, 'category_id' => 3,'image' => 'meals/boiled maize.jpeg'],
            ['name' => 'Smocha', 'description' => 'Chapati + smokie optional(kachumbari and sauces)', 'price' => 50.00, 'category_id' => 3,'image' => 'meals/smocha.jpeg'],
            ['name' => 'Smokies', 'description' => 'Grilled smokies', 'price' => 30.00, 'category_id' => 3,'image' => 'meals/smokies.jpeg'],
            ['name' => 'Sausage', 'description' => 'Fried sausage', 'price' => 40.00, 'category_id' => 3,'image' => 'meals/sausage.jpeg'],
            ['name' => 'Sweet potatoes (Ngwashe)', 'description' => 'Boiled sweet potatoes(gwashe) brings the kikuyu culture', 'price' => 20.00, 'category_id' => 3,'image' => 'meals/boiled sweet potatoes.jpeg'],
            ['name' => 'Boiled Eggs', 'description' => 'Boiled eggs', 'price' => 30.00, 'category_id' => 3,'image' => 'meals/boiled eggs.avif'],
            ['name' => 'Fried Eggs', 'description' => 'Fried eggs', 'price' => 40.00, 'category_id' => 3,'image' => 'meals/fried eggs.jpeg'],
            ['name' => 'Soda Mirinda', 'description' => 'Soda Mirinda', 'price' => 50.00, 'category_id' => 4,'image' => 'meals/mirinda soda.jpeg'],
            ['name' => 'Soda (Mwala)', 'description' => 'Soda Mwala', 'price' => 50.00, 'category_id' => 4,'image' => 'meals/soda mwala.jpeg'],
            ['name' => 'Soda (Breakable)', 'description' => 'Soda in glass bottle', 'price' => 50.00, 'category_id' => 4,'image' => 'meals/soda in glass bottle.jpeg'],
            ['name' => 'Fresh Juice', 'description' => 'Fresh juice', 'price' => 30.00, 'category_id' => 4,'image' => 'meals/fresh juice.jpeg'],

            // Lunch
            ['name' => 'Rice/Beef', 'description' => 'Rice with beef stew', 'price' => 130.00, 'category_id' => 2,'image' => 'meals/rice and beef.jpeg'],
            ['name' => 'Ugali/Beef', 'description' => 'Ugali with beef stew', 'price' => 130.00, 'category_id' => 2,'image' => 'meals/ugali and beef.jpeg'],
            ['name' => 'Rice/Matumbo', 'description' => 'Rice with matumbo stew', 'price' => 100.00, 'category_id' => 2,'image' => 'meals/rice and matumbo.jpeg'],
            ['name' => 'Ugali/Matumbo', 'description' => 'Ugali with matumbo stew', 'price' => 100.00, 'category_id' => 2,'image' => 'meals/ugali and matumbo.jpeg'],
            ['name' => 'Rice/Beans', 'description' => 'Rice with beans', 'price' => 70.00, 'category_id' => 2,'image' => 'meals/rice and beans.jpg'],
            ['name' => 'Githeri', 'description' => 'Kenyan githeri', 'price' => 70.00, 'category_id' => 2,'image' => 'meals/githeri.jpeg'],
            ['name' => 'Rice/Ndengu', 'description' => 'Rice with ndengu', 'price' => 70.00, 'category_id' => 2,'image' => 'meals/rice and ndengu.jpeg'],
            ['name' => 'Ugali/Omena', 'description' => 'Ugali with omena', 'price' => 100.00, 'category_id' => 2,'image' => 'meals/ugali and omena.jpeg'],
            ['name' => 'Chapo/Beef', 'description' => 'Chapati with beef stew', 'price' => 130.00, 'category_id' => 2,'image' => 'meals/chapati and beef stew.jpeg'],
            ['name' => '2 Chapo/Matumbo', 'description' => 'Two chapati with matumbo', 'price' => 120.00, 'category_id' => 2,'image' => 'meals/chapo matumbo.jpeg'],
            ['name' => '2 Chapo/Beans', 'description' => 'Two chapati with beans', 'price' => 80.00, 'category_id' => 2,'image' => 'meals/chapati beans.jpeg'],
            ['name' => '2 Chapo/Ndengu', 'description' => 'Two chapati with ndengu', 'price' => 80.00, 'category_id' => 2,'image' => 'meals/chapati ndengu.jpeg'],
            ['name' => 'Ugali/Sukuma', 'description' => 'Ugali with sukuma wiki', 'price' => 60.00, 'category_id' => 2,'image' => 'meals/ugali sukuma.jpeg'],
            ['name' => 'Ugali/Cabbage', 'description' => 'Ugali with cabbage', 'price' => 60.00, 'category_id' => 2,'image' => 'meals/ugali cabbage.jpeg'],
            ['name' => 'Ugali/Ndengu', 'description' => 'Ugali with ndengu', 'price' => 60.00, 'category_id' => 2,'image' => 'meals/ugali ndengu.jpeg'],
            ['name' => 'Ripe Bananas', 'description' => 'Fresh ripe bananas', 'price' => 10.00, 'category_id' => 3,'image' => 'meals/ripe bananas.avif'],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}


