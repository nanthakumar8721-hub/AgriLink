<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';

// Start session and get current user
start_session_once();
$current_user = current_user();

echo "<h2>User Session Debug Information</h2>";
echo "<h3>Session Data:</h3>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";

echo "<h3>Current User Function Result:</h3>";
echo "<pre>";
var_dump($current_user);
echo "</pre>";

if ($current_user) {
    echo "<h3>Database Verification:</h3>";
    $pdo = get_pdo();
    
    // Check if user exists in database
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$current_user['id']]);
    $db_user = $stmt->fetch();
    
    echo "<strong>User ID from session:</strong> " . $current_user['id'] . "<br>";
    echo "<strong>User exists in database:</strong> " . ($db_user ? 'YES' : 'NO') . "<br>";
    
    if ($db_user) {
        echo "<strong>Database user data:</strong><br>";
        echo "<pre>";
        var_dump($db_user);
        echo "</pre>";
        
        // Check if user role matches
        if ($db_user['role'] === 'farmer') {
            echo "<strong>User role verification:</strong> ✅ User is a farmer<br>";
            
            // Check existing products for this farmer
            $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM products WHERE farmer_id = ?');
            $stmt->execute([$current_user['id']]);
            $product_count = $stmt->fetch();
            echo "<strong>Existing products count:</strong> " . $product_count['count'] . "<br>";
        } else {
            echo "<strong>User role verification:</strong> ❌ User is not a farmer (role: " . $db_user['role'] . ")<br>";
        }
    } else {
        echo "<strong>❌ PROBLEM FOUND:</strong> User ID " . $current_user['id'] . " does not exist in the users table!<br>";
        
        // Show all users in database for debugging
        echo "<h3>All Users in Database:</h3>";
        $stmt = $pdo->prepare('SELECT id, name, email, role FROM users ORDER BY id');
        $stmt->execute();
        $all_users = $stmt->fetchAll();
        echo "<pre>";
        var_dump($all_users);
        echo "</pre>";
    }
} else {
    echo "<h3>❌ No user logged in</h3>";
}

echo "<h3>Database Connection Test:</h3>";
try {
    $pdo = get_pdo();
    echo "✅ Database connection successful<br>";
    
    // Test the foreign key constraint
    echo "<h3>Foreign Key Constraint Test:</h3>";
    $stmt = $pdo->prepare('SHOW CREATE TABLE products');
    $stmt->execute();
    $table_info = $stmt->fetch();
    echo "<pre>";
    echo htmlspecialchars($table_info['Create Table']);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}
?>