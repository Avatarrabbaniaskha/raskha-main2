<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Monorow Brown',
            'price' => 2950000,
            'stock' => 10,
            'image' => 'css/tas1.jpeg',
        ]);

        Product::create([
            'name' => 'Monorow Black',
            'price' => 2950000,
            'stock' => 10,
            'image' => 'css/tas2.jpeg',
        ]);

        Product::create([
            'name' => 'Monorow Dark Grey',
            'price' => 2950000,
            'stock' => 10,
            'image' => 'css/tas3.jpeg',
        ]);

        Product::create([
            'name' => 'Monorow Navy',
            'price' => 2950000,
            'stock' => 10,
            'image' => 'css/tas4.jpeg',
        ]);

        Product::create([
            'name' => 'Coach Brown',
            'price' => 2250000,
            'stock' => 8,
            'image' => 'css/tas5.jpeg',
        ]);

        Product::create([
            'name' => 'Coach Light Brown',
            'price' => 2950000,
            'stock' => 8,
            'image' => 'css/tas6.jpeg',
        ]);

        Product::create([
            'name' => 'Annalee Blue',
            'price' => 1950000,
            'stock' => 12,
            'image' => 'css/tas7.jpeg',
        ]);

        Product::create([
            'name' => 'Annalee White',
            'price' => 1950000,
            'stock' => 12,
            'image' => 'css/tas8.jpeg',
        ]);

        Product::create([
            'name' => 'Lifework Black',
            'price' => 950000,
            'stock' => 15,
            'image' => 'css/tas9.jpeg',
        ]);

        Product::create([
            'name' => 'Lifework White',
            'price' => 950000,
            'stock' => 15,
            'image' => 'css/tas10.jpeg',
        ]);

        Product::create([
            'name' => 'Lifework Green',
            'price' => 1550000,
            'stock' => 12,
            'image' => 'css/tas11.jpeg',
        ]);

        Product::create([
            'name' => 'Lifework Cream',
            'price' => 1950000,
            'stock' => 12,
            'image' => 'css/tas12.jpeg',
        ]);
    }
}
