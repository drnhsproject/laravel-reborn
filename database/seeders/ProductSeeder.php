<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('products')->truncate();

         $faker = Faker::create();
         for ($i = 0; $i < 10; $i++) {
             Product::create([
                 'name' => $faker->sentence,
                 'details' => $faker->paragraph,
             ]);
         }
    }
}
