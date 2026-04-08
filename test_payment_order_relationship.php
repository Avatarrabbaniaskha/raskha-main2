<?php
$host = "127.0.0.1";
$db = "raskhaa_db";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "========================================\n";
    echo "PAYMENT-ORDER RELATIONSHIP TEST\n";
    echo "========================================\n\n";
    
    // Test 1: Count total payments
    $result = $pdo->query("SELECT COUNT(*) as count FROM payments");
    $totalPayments = $result->fetch(PDO::FETCH_ASSOC)["count"];
    echo "Total Payments: $totalPayments\n\n";
    
    // Test 2: Count payments with order_id
    $result = $pdo->query("SELECT COUNT(*) as count FROM payments WHERE order_id IS NOT NULL");
    $paymentsWithOrderId = $result->fetch(PDO::FETCH_ASSOC)["count"];
    echo "Payments with order_id (not null): $paymentsWithOrderId\n\n";
    
    // Test 3: Count total orders
    $result = $pdo->query("SELECT COUNT(*) as count FROM orders");
    $totalOrders = $result->fetch(PDO::FETCH_ASSOC)["count"];
    echo "Total Orders: $totalOrders\n\n";
    
    // Test 4: Show first 3 payments with order details
    echo "========================================\n";
    echo "FIRST 3 PAYMENTS WITH ORDER DETAILS\n";
    echo "========================================\n\n";
    
    $sql = "SELECT p.id, p.order_id, p.amount, p.status, p.method, p.date,
                   o.id as order_id_check, o.customer_name, o.product_name, o.status as order_status, o.amount as order_amount
            FROM payments p
            LEFT JOIN orders o ON p.order_id = o.id
            ORDER BY p.id ASC LIMIT 3";
    
    $result = $pdo->query($sql);
    $payments = $result->fetchAll(PDO::FETCH_ASSOC);
    
    if(empty($payments)) {
        echo "No payments found.\n";
    } else {
        foreach($payments as $index => $payment) {
            $num = $index + 1;
            echo "Payment #$num:\n";
            echo "  Payment ID: " . $payment["id"] . "\n";
            echo "  Order ID: " . $payment["order_id"] . "\n";
            echo "  Amount: " . $payment["amount"] . "\n";
            echo "  Status: " . $payment["status"] . "\n";
            echo "  Method: " . $payment["method"] . "\n";
            echo "  Date: " . $payment["date"] . "\n";
            
            if($payment["order_id_check"]) {
                echo "  --- Associated Order Details ---\n";
                echo "    Order ID: " . $payment["order_id_check"] . "\n";
                echo "    Customer Name: " . $payment["customer_name"] . "\n";
                echo "    Product Name: " . $payment["product_name"] . "\n";
                echo "    Order Status: " . $payment["order_status"] . "\n";
                echo "    Order Amount: " . $payment["order_amount"] . "\n";
            } else {
                echo "  WARNING: Order with ID " . $payment["order_id"] . " NOT FOUND!\n";
            }
            echo "\n";
        }
    }
    
    // Test 5: Check data integrity
    echo "========================================\n";
    echo "DATA INTEGRITY CHECK\n";
    echo "========================================\n\n";
    
    $sql = "SELECT COUNT(*) as count FROM payments p
             WHERE p.order_id IS NOT NULL
             AND NOT EXISTS (SELECT 1 FROM orders o WHERE o.id = p.order_id)";
    
    $result = $pdo->query($sql);
    $orphanedPayments = $result->fetch(PDO::FETCH_ASSOC)["count"];
    
    echo "Orphaned Payments (have order_id but order doesn't exist): $orphanedPayments\n";
    
    if($orphanedPayments > 0) {
        echo "WARNING: Found orphaned payments!\n";
    } else {
        echo "OK: All payments have valid order references.\n";
    }
    
} catch(Exception $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
?>
