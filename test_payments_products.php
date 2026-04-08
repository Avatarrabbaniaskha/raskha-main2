<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "raskha_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== ORDERS WITH PRODUCT DETAILS (First 10) ===\n\n";

// Query to get orders sorted by recent
$query = "
    SELECT 
        id as order_id,
        customer_name,
        product_name,
        amount,
        payment_method,
        status,
        shipping_status,
        resi,
        created_at,
        updated_at
    FROM orders
    ORDER BY id DESC
    LIMIT 10
";

$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}

if ($result->num_rows > 0) {
    $rowNum = 1;
    while ($row = $result->fetch_assoc()) {
        echo "Record #" . $rowNum . "\n";
        echo "Order ID: " . $row["order_id"] . "\n";
        echo "Customer Name: " . $row["customer_name"] . "\n";
        echo "Product Name: " . $row["product_name"] . "\n";
        echo "Amount: " . $row["amount"] . "\n";
        echo "Payment Method: " . $row["payment_method"] . "\n";
        echo "Status: " . $row["status"] . "\n";
        echo "Shipping Status: " . $row["shipping_status"] . "\n";
        echo "Resi: " . $row["resi"] . "\n";
        echo "Created At: " . $row["created_at"] . "\n";
        echo "Updated At: " . $row["updated_at"] . "\n";
        echo "---\n\n";
        $rowNum++;
    }
} else {
    echo "No orders found.\n";
}

// Check if any products contain "monorow" or "Monorow"
echo "\n=== SEARCHING FOR 'monorow' IN PRODUCTS ===\n\n";

$searchQuery = "
    SELECT 
        id as order_id,
        customer_name,
        product_name,
        amount,
        payment_method,
        status
    FROM orders
    WHERE LOWER(product_name) LIKE '%monorow%'
    ORDER BY id DESC
";

$searchResult = $conn->query($searchQuery);

if (!$searchResult) {
    die("Search query failed: " . $conn->error);
}

if ($searchResult->num_rows > 0) {
    echo "Found " . $searchResult->num_rows . " records matching 'monorow':\n\n";
    $resultNum = 1;
    while ($row = $searchResult->fetch_assoc()) {
        echo "Match #" . $resultNum . "\n";
        echo "Order ID: " . $row["order_id"] . "\n";
        echo "Customer Name: " . $row["customer_name"] . "\n";
        echo "Product Name: " . $row["product_name"] . "\n";
        echo "Amount: " . $row["amount"] . "\n";
        echo "Payment Method: " . $row["payment_method"] . "\n";
        echo "Status: " . $row["status"] . "\n";
        echo "---\n\n";
        $resultNum++;
    }
} else {
    echo "No products found containing 'monorow' (case-insensitive).\n";
}

// Test the search filter logic manually
echo "\n=== MANUAL FILTER LOGIC TEST ===\n\n";

// Get all unique product names to test filtering
$allProductsQuery = "SELECT DISTINCT product_name FROM orders ORDER BY product_name";
$allProducts = $conn->query($allProductsQuery);

if ($allProducts && $allProducts->num_rows > 0) {
    echo "Testing filter logic against all unique product names:\n";
    echo "Search term: 'monorow' (case-insensitive)\n\n";
    
    $matchCount = 0;
    $allProductsList = [];
    
    while ($row = $allProducts->fetch_assoc()) {
        $productName = $row["product_name"];
        $allProductsList[] = $productName;
        
        // Test the filter logic - Case-insensitive string search
        if (stripos($productName, "monorow") !== false) {
            echo "? MATCH: '$productName'\n";
            $matchCount++;
        }
    }
    
    echo "\n--- All Unique Products in Database ---\n";
    echo "Total unique products: " . count($allProductsList) . "\n";
    foreach ($allProductsList as $prod) {
        echo "• " . $prod . "\n";
    }
    
    echo "\n--- Filter Test Results ---\n";
    echo "Total matches for 'monorow': " . $matchCount . "\n";
    
    if ($matchCount === 0) {
        echo "\n? Confirmed: No products contain 'monorow' or 'Monorow' in the database.\n";
    }
} else {
    echo "No products found in database.\n";
}

// Show total statistics
echo "\n=== DATABASE STATISTICS ===\n\n";

$orderCountQuery = "SELECT COUNT(*) as total_orders FROM orders";
$orderCountResult = $conn->query($orderCountQuery);
$orderRow = $orderCountResult->fetch_assoc();
echo "Total Orders: " . $orderRow["total_orders"] . "\n";

$uniqueProductsQuery = "SELECT COUNT(DISTINCT product_name) as unique_products FROM orders";
$uniqueProductsResult = $conn->query($uniqueProductsQuery);
$uniqueRow = $uniqueProductsResult->fetch_assoc();
echo "Unique Products: " . $uniqueRow["unique_products"] . "\n";

$conn->close();
?>
