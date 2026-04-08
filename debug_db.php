<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=raskhaa_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "=== DATABASE DEBUG SCRIPT ===" . PHP_EOL . PHP_EOL;
    
    // 1. First 5 orders with product_name
    echo "1. FIRST 5 ORDERS WITH PRODUCT NAMES:" . PHP_EOL;
    echo "=====================================" . PHP_EOL;
    $sql = "SELECT id, product_id, product_name, qty, total_price FROM orders ORDER BY id ASC LIMIT 5";
    $stmt = $pdo->query($sql);
    $found = 0;
    if ($stmt) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "Order ID: " . $row["id"] . " | Product: " . $row["product_name"] . " | Qty: " . $row["qty"] . " | Price: " . $row["total_price"] . PHP_EOL;
            $found++;
        }
        if ($found == 0) echo "No orders found" . PHP_EOL;
    }
    echo PHP_EOL;
    
    // 2. First 5 payments with order_id and status
    echo "2. FIRST 5 PAYMENTS WITH ORDER_ID AND STATUS:" . PHP_EOL;
    echo "=============================================" . PHP_EOL;
    $sql = "SELECT id, order_id, status, payment_proof FROM payments ORDER BY id ASC LIMIT 5";
    $stmt = $pdo->query($sql);
    $found = 0;
    if ($stmt) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "Payment ID: " . $row["id"] . " | Order: " . $row["order_id"] . " | Status: " . $row["status"] . " | Proof: " . $row["payment_proof"] . PHP_EOL;
            $found++;
        }
        if ($found == 0) echo "No payments found" . PHP_EOL;
    }
    echo PHP_EOL;
    
    // 3. Check for monorow in product names
    echo "3. PRODUCTS CONTAINING MONOROW:" . PHP_EOL;
    echo "================================" . PHP_EOL;
    $sql = "SELECT id, product_name FROM products WHERE LOWER(product_name) LIKE LOWER(\"%monorow%\") ORDER BY id";
    $stmt = $pdo->query($sql);
    $count = 0;
    if ($stmt) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "Product ID: " . $row["id"] . " | Name: " . $row["product_name"] . PHP_EOL;
            $count++;
        }
        if ($count == 0) {
            echo "No products found containing monorow" . PHP_EOL;
        } else {
            echo "Total: " . $count . " product(s) found" . PHP_EOL;
        }
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
?>
