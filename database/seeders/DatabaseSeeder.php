<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->createMany([
            ['name' => 'Abdul', 'email' => 'abdul@example.com', 'password' => bcrypt('password')],
            ['name' => 'Rashkaa', 'email' => 'rashkaa@example.com', 'password' => bcrypt('password')],
            ['name' => 'Joseph', 'email' => 'joseph@example.com', 'password' => bcrypt('password')],
            ['name' => 'Anisa', 'email' => 'anisa@example.com', 'password' => bcrypt('password')],
        ]);

        // Admin account: username=admin password=admin123
        \App\Models\Admin::create([
            'username' => 'admin',
            'password' => bcrypt('admin123'),
        ]);

        // Call ProductSeeder
        $this->call(ProductSeeder::class);

        \App\Models\Order::create([
            'customer_name' => 'Abdul',
            'product_name' => 'Tas',
            'resi' => '123456789',
            'status' => 'Berhasil',
            'amount' => 100000,
            'payment_method' => 'E-wallet',
            'shipping_status' => 'Delivered',
        ]);

        \App\Models\Order::create([
            'customer_name' => 'Rashkaa',
            'product_name' => 'Sepatu',
            'resi' => '987654321',
            'status' => 'Dikirim',
            'amount' => 120000,
            'payment_method' => 'BCA',
            'shipping_status' => 'Shipped',
        ]);

        \App\Models\Order::create([
            'customer_name' => 'Joseph',
            'product_name' => 'Kemeja',
            'resi' => '456789123',
            'status' => 'Batal',
            'amount' => 75000,
            'payment_method' => 'Dana',
            'shipping_status' => 'Canceled',
        ]);

        \App\Models\Order::create([
            'customer_name' => 'Anisa',
            'product_name' => 'Dress',
            'resi' => '112233445',
            'status' => 'Sedang Diproses',
            'amount' => 180000,
            'payment_method' => 'E-wallet',
            'shipping_status' => 'Processing',
        ]);

        // Products
        \App\Models\Product::create(['name' => 'Backpack Kulit', 'price' => 350000, 'stock' => 15]);
        \App\Models\Product::create(['name' => 'Tote Bag', 'price' => 250000, 'stock' => 22]);
        \App\Models\Product::create(['name' => 'Sling Bag', 'price' => 180000, 'stock' => 18]);
        \App\Models\Product::create(['name' => 'Tas Ransel', 'price' => 280000, 'stock' => 25]);
        \App\Models\Product::create(['name' => 'Tas Kerja', 'price' => 320000, 'stock' => 14]);
        \App\Models\Product::create(['name' => 'Travel Bag', 'price' => 450000, 'stock' => 10]);
        \App\Models\Product::create(['name' => 'Clutch Bag', 'price' => 150000, 'stock' => 30]);
        \App\Models\Product::create(['name' => 'Hobo Bag', 'price' => 290000, 'stock' => 20]);

        // Customers
        \App\Models\Customer::create(['name' => 'Abdul', 'email' => 'abdul@gmail.com', 'join_date' => '2025-10-15', 'orders_count' => 1, 'spent_amount' => 2950000]);
        \App\Models\Customer::create(['name' => 'Fatima', 'email' => 'fatima@gmail.com', 'join_date' => '2025-12-20', 'orders_count' => 2, 'spent_amount' => 2500000]);
        \App\Models\Customer::create(['name' => 'Pahlumi', 'email' => 'pahlumi@gmail.com', 'join_date' => '2025-10-10', 'orders_count' => 1, 'spent_amount' => 3950000]);
        \App\Models\Customer::create(['name' => 'Joseph', 'email' => 'joseph@gmail.com', 'join_date' => '2025-10-05', 'orders_count' => 2, 'spent_amount' => 2450000]);
        \App\Models\Customer::create(['name' => 'Jokaro', 'email' => 'jokaro@gmail.com', 'join_date' => '2025-10-15', 'orders_count' => 1, 'spent_amount' => 2300000]);
        \App\Models\Customer::create(['name' => 'Kalyani', 'email' => 'kalyani@gmail.com', 'join_date' => '2025-12-15', 'orders_count' => 2, 'spent_amount' => 2200000]);

        // Payments - menggunakan ID order yang benar
        \App\Models\Payment::create(['order_id' => 1, 'customer_name' => 'Abdul', 'method' => 'E-wallet', 'amount' => 100000, 'date' => '2026-05-10', 'status' => 'Berhasil']);
        \App\Models\Payment::create(['order_id' => 2, 'customer_name' => 'Rashkaa', 'method' => 'BCA', 'amount' => 120000, 'date' => '2026-05-10', 'status' => 'Berhasil']);
        \App\Models\Payment::create(['order_id' => 3, 'customer_name' => 'Joseph', 'method' => 'Dana', 'amount' => 75000, 'date' => '2026-05-10', 'status' => 'Batal']);
        \App\Models\Payment::create(['order_id' => 4, 'customer_name' => 'Anisa', 'method' => 'E-wallet', 'amount' => 180000, 'date' => '2026-05-10', 'status' => 'Sedang Diproses']);

        // Shippings - menggunakan ID order yang benar
        \App\Models\Shipping::create(['order_id' => '1', 'customer_name' => 'Abdul', 'product_name' => 'Tas', 'resi' => '123456789', 'status' => 'Berhasil']);
        \App\Models\Shipping::create(['order_id' => '2', 'customer_name' => 'Rashkaa', 'product_name' => 'Sepatu', 'resi' => '987654321', 'status' => 'Dikirim']);
        \App\Models\Shipping::create(['order_id' => '3', 'customer_name' => 'Joseph', 'product_name' => 'Kemeja', 'resi' => '234567890', 'status' => 'Batal']);
        \App\Models\Shipping::create(['order_id' => '4', 'customer_name' => 'Anisa', 'product_name' => 'Dress', 'resi' => '112233445', 'status' => 'Sedang Diproses']);
    }
}
