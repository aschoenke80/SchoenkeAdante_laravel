<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sellerIds = User::query()->where('role', 'seller')->pluck('id');
        $categoryIds = Category::query()->pluck('id');

        if ($sellerIds->isEmpty() || $categoryIds->isEmpty()) {
            return;
        }

        Product::factory(20)->make()->each(function (Product $product) use ($sellerIds, $categoryIds): void {
            $product->user_id = $sellerIds->random();
            $product->category_id = $categoryIds->random();
            $product->save();
        });
    }
}
