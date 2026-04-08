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

echo "=== TABLES IN raskha_db ===\n\n";

// Show all tables
$result = $conn->query("SHOW TABLES");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_row()) {
        echo "- " . $row[0] . "\n";
    }
} else {
    echo "No tables found.\n";
}

echo "\n=== CHECKING TABLE STRUCTURE ===\n\n";

// Check if payments and orders tables exist
$tables = ["payments", "orders"];

foreach ($tables as $table) {
    $checkQuery = "SHOW TABLES LIKE '$table'";
    $checkResult = $conn->query($checkQuery);
    
    if ($checkResult->num_rows > 0) {
        echo "Table: $table\n";
        $structQuery = "DESCRIBE $table";
        $structResult = $conn->query($structQuery);
        
        while ($col = $structResult->fetch_assoc()) {
            echo "  - " . $col["Field"] . " (" . $col["Type"] . ")\n";
        }
        echo "\n";
    } else {
        echo "Table '$table' not found.\n\n";
    }
}

$conn->close();
?>
