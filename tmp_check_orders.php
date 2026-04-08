<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$orders = App\Models\Order::all();
echo "Total Orders: " . count($orders) . "\n";
foreach ($orders as $order) {
    echo "Order #" . $order->id . ": " . $order->customer_name . " (" . count($order->items) . " items)\n";
}
if (count($orders) === 0) {
    echo "Belum ada pesanan di database\n";
}
