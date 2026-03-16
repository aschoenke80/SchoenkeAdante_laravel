<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Devices, gadgets, and accessories.'],
            ['name' => 'Home & Kitchen', 'description' => 'Appliances and home essentials.'],
            ['name' => 'Fashion', 'description' => 'Clothing, shoes, and accessories.'],
            ['name' => 'Sports & Outdoors', 'description' => 'Fitness and outdoor gear.'],
            ['name' => 'Health & Beauty', 'description' => 'Personal care and wellness.'],
            ['name' => 'Toys & Games', 'description' => 'Fun for kids and families.'],
            ['name' => 'Office Supplies', 'description' => 'Workspace and school supplies.'],
            ['name' => 'Pet Supplies', 'description' => 'Food, toys, and accessories for pets.'],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
