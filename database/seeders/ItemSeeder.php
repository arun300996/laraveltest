<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Category::all() as $category) {
            for ($i = 1; $i <= 10; $i++) {
                Item::create([
                    'category_id' => $category->id,
                    'name' => $category->name . ' Item ' . $i,
                    'description' => 'Description for ' . $category->name . ' item ' . $i,
                    'price' => rand(100, 9999),
                ]);
            }
        }
    }
}
