<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $productNames = [
            'Wireless Earbuds',
            'Smart Watch',
            'Bluetooth Speaker',
            'Gaming Mouse',
            '4K Monitor',
            'Mechanical Keyboard',
            'Portable Charger',
            'Coffee Maker',
            'Air Fryer',
            'Stainless Steel Bottle',
            'Yoga Mat',
            'Running Shoes',
            'Backpack',
            'Desk Lamp',
            'Noise Cancelling Headphones',
            'Smart Home Plug',
            'Electric Toothbrush',
            'Skin Care Set',
            'Action Camera',
            'Travel Duffel Bag',
        ];

        $brands = [
            'Aurora',
            'Summit',
            'Evergreen',
            'Northwind',
            'Brightline',
            'Nimbus',
            'Silverpeak',
            'Coastal',
            'UrbanTrail',
            'Redwood',
        ];

        return [
            'category_id' => Category::factory(),
            'user_id' => User::factory()->state(['role' => 'seller']),
            'name' => fake()->randomElement($productNames),
            'description' => fake()->sentence(16),
            'price' => fake()->randomFloat(2, 10, 1500),
            'stock' => fake()->numberBetween(1, 100),
            'image' => null,
            'brand' => fake()->randomElement($brands),
        ];
    }
}
