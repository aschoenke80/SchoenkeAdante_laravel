<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $categories = [
            'Electronics',
            'Home & Kitchen',
            'Fashion',
            'Sports & Outdoors',
            'Health & Beauty',
            'Toys & Games',
            'Office Supplies',
            'Pet Supplies',
            'Books',
            'Automotive',
        ];

        return [
            'name' => fake()->randomElement($categories),
            'description' => fake()->sentence(10),
        ];
    }
}
