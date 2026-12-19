<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'slug' => 'keychron-k2',
            'name' => 'Keychron K2',
            'price' => 349900,
            'stock' => 5,
        ]);
        Product::create([
           'slug' => 'ajazz-ak680-max',
            'name' => 'Ajazz AK680 Max',
            'price' => 159900,
            'stock' => 0, 
        ]);
    }
}
