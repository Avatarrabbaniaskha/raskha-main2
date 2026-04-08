<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=raskhaa_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check orders table structure
    echo "ORDERS TABLE COLUMNS:" . PHP_EOL;
    $sql = "DESCRIBE orders";
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row["Field"] . " (" . $row["Type"] . ")" . PHP_EOL;
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
?>
