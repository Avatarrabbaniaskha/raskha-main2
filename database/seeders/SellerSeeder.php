<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Seller::create([
            'name' => 'Monorow',
            'email' => 'monorow@gmail.com',
            'registered_at' => now()->subDays(10),
            'verified' => false,
        ]);

        Seller::create([
            'name' => 'Coach',
            'email' => 'coach@gmail.com',
            'registered_at' => now()->subDays(9),
            'verified' => false,
        ]);

        Seller::create([
            'name' => 'Lifework',
            'email' => 'lifework@gmail.com',
            'registered_at' => now()->subDays(8),
            'verified' => false,
        ]);

        Seller::create([
            'name' => 'Annalee',
            'email' => 'annalee@gmail.com',
            'registered_at' => now()->subDays(7),
            'verified' => false,
        ]);
    }
}
