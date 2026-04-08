<?php
require 'bootstrap/app.php';

$app = new \Illuminate\Contracts\Foundation\Application(
    dirname(__DIR__)
);

require 'bootstrap/providers.php';

$orders = \App\Models\Order::all();
echo "Total Orders: " . count($orders) . "\n";
foreach ($orders as $order) {
    echo "Order #" . $order->id . ": " . $order->customer_name . " (" . count($order->items) . " items)\n";
}

if (count($orders) == 0) {
    echo "Belum ada pesanan di database\n";
}
