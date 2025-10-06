<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; 
use Faker\Factory as Faker;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        
        for ($i = 0; $i < 20; $i++) {
            Category::create([
                'name' => $faker->unique()->word(),
            ]);
        }
    }
}
