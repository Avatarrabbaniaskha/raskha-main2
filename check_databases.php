<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Show all databases
$result = $conn->query("SHOW DATABASES");

echo "Available databases:\n";
while ($row = $result->fetch_row()) {
    echo "- " . $row[0] . "\n";
}

$conn->close();
?>
