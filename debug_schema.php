<?php
require_once __DIR__ . '/config/db.php';

echo "=== Database Schema Diagnostic ===\n";

try {
    $pdo = get_pdo();
    
    // Check if users table exists and get its structure
    echo "\n1. Checking users table structure:\n";
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $columnNames = [];
    foreach ($columns as $column) {
        $columnNames[] = $column['Field'];
        echo "   - {$column['Field']} ({$column['Type']})\n";
    }
    
    // Check for missing columns
    echo "\n2. Checking for required columns:\n";
    $requiredColumns = ['name', 'email', 'password_hash', 'role', 'address', 'phone'];
    $missingColumns = [];

    foreach ($requiredColumns as $required) {
        if (in_array($required, $columnNames)) {
            echo "   ✓ $required - EXISTS\n";
        } else {
            echo "   ✗ $required - MISSING\n";
            $missingColumns[] = $required;
        }
    }
    
    if (empty($missingColumns)) {
        echo "\n✓ All required columns exist!\n";
    } else {
        echo "\n✗ Missing columns: " . implode(', ', $missingColumns) . "\n";
        echo "\nSolution: Run the migration scripts to add missing columns.\n";
    }
    
    // Test the problematic query
    echo "\n3. Testing the fixed INSERT query:\n";
    try {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, address, phone) VALUES (?, ?, ?, ?, ?, ?)');
        echo "   ✓ Query preparation successful\n";
    } catch (PDOException $e) {
        echo "   ✗ Query preparation failed: " . $e->getMessage() . "\n";
    }
    
} catch (PDOException $e) {
    echo "Database connection error: " . $e->getMessage() . "\n";
}
?>