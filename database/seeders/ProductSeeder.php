<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $categories = Category::all();

        if ($categories->count() === 0) {
            $this->command->info('Pas de catégories, créez-en avant de lancer ce seeder.');
            return;
        }

        for ($i = 0; $i < 50; $i++) {
            Product::create([
                'name' => $faker->words(3, true), // <-- corrigé ici
                'price' => $faker->randomFloat(2, 100, 10000),
                'quantity' => $faker->numberBetween(0, 100),
                'description' => $faker->sentence(),
                'category_id' => $categories->random()->id,
            ]);
        }
    }
}
