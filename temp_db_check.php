<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=raskhaa_db;charset=utf8","root",");
foreach ($pdo->query("SELECT id, order_id, payment_proof, status FROM payments ORDER BY id DESC LIMIT 10") as $row) {
    echo $row['id'] . " | " . $row['order_id'] . " | " . $row['payment_proof'] . " | " . $row['status'] . PHP_EOL;
}
