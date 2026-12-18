<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        // 25 ulasan acak reguler
        Review::factory()
            ->count(25)
            ->recycle($users)
            ->recycle($products)
            ->create();

        // 5 ulasan acak negatif (rating 1-2)
        Review::factory()
            ->count(5)
            ->negative()
            ->recycle($users)
            ->recycle($products)
            ->create();
    }
}