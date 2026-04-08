<?php
require 'bootstrap/app.php';

// Simple way to populate order_items from existing orders
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

// Get all products to create dummy items
$products = Product::limit(8)->get()->toArray();

// Get all orders without items
$orders = Order::with('items')->get();

foreach ($orders as $order) {
    // Skip if already has items
    if ($order->items->count() > 0) {
        echo "Order #{$order->id} already has items, skipping\n";
        continue;
    }
    
    // Parse product names and create order items
    $productNames = explode(', ', $order->product_name);
    
    foreach ($productNames as $productName) {
        $productName = trim($productName);
        
        // Find product by name
        $product = Product::where('name', 'LIKE', '%' . $productName . '%')->first();
        
        if ($product) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_image' => $product->image ?? 'css/tas1.jpeg',
                'price' => $product->price,
                'quantity' => 1,
            ]);
            echo "Created OrderItem for Order #{$order->id}: {$productName}\n";
        } else {
            echo "Product not found: {$productName} for Order #{$order->id}\n";
        }
    }
}

echo "Done!\n";
