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

        // Check if database exists
        $result = $conn->query("SHOW DATABASES LIKE 'agrilink'");
        if ($result->num_rows > 0) {
            echo "Database 'agrilink' already exists.\n";
            // Switch to database
            $conn->select_db('agrilink');
            // Check tables
            $tables = $conn->query("SHOW TABLES");
            echo "Tables:\n";
            while ($row = $tables->fetch_array()) {
                echo "- " . $row[0] . "\n";
            }
            // Check users columns
            $columns = $conn->query("DESCRIBE users");
            echo "Users columns:\n";
            while ($row = $columns->fetch_assoc()) {
                echo "- " . $row['Field'] . " " . $row['Type'] . "\n";
            }
        } else {
            // Run the SQL file
            $sql = file_get_contents(__DIR__ . '/final_database.sql');
            if ($conn->multi_query($sql)) {
                echo "Database setup completed!\n";
                do {
                    if ($result = $conn->store_result()) {
                        $result->free();
                    }
                } while ($conn->more_results() && $conn->next_result());
            } else {
                echo "Error setting up database: " . $conn->error . "\n";
            }
        }

        $conn->close();
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
?>