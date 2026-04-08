<?php
require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\Product;
use Illuminate\Support\Facades\DB;

// Hapus semua produk
DB::table('products')->truncate();

// Insert produk baru
$products = [
    ['name' => 'Monorow Brown', 'price' => 2950000, 'stock' => 10],
    ['name' => 'Monorow Black', 'price' => 2950000, 'stock' => 10],
    ['name' => 'Monorow Dark Grey', 'price' => 2950000, 'stock' => 10],
    ['name' => 'Monorow Navy', 'price' => 2950000, 'stock' => 10],
    ['name' => 'Coach Brown', 'price' => 2250000, 'stock' => 8],
    ['name' => 'Coach Light Brown', 'price' => 2950000, 'stock' => 8],
    ['name' => 'Annalee Blue', 'price' => 1950000, 'stock' => 12],
    ['name' => 'Annalee White', 'price' => 1950000, 'stock' => 12],
    ['name' => 'Lifework Black', 'price' => 950000, 'stock' => 15],
    ['name' => 'Lifework White', 'price' => 950000, 'stock' => 15],
    ['name' => 'Lifework Green', 'price' => 1550000, 'stock' => 12],
    ['name' => 'Lifework Cream', 'price' => 1950000, 'stock' => 12],
];

foreach ($products as $product) {
    Product::create($product);
}

echo "Products refreshed successfully!";
