<?php
require_once __DIR__ . '/config/config.php';

echo "Testing database connection...\n";

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);
    if ($conn->connect_error) {
        echo "Connection failed: " . $conn->connect_error . "\n";
    } else {
        echo "Connected successfully!\n";
        echo "MySQL version: " . $conn->server_info . "\n";
        $conn->close();
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
?>