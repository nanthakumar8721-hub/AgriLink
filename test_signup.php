<?php
require_once __DIR__ . '/config/auth.php';

echo "=== Testing Signup Functionality ===\n";

// Test data
$testName = "Test User " . time();
$testEmail = "test" . time() . "@example.com";
$testPassword = "password123";
$testRole = "farmer";
$testAddress = "123 Test Street";
$testPhone = "1234567890";

echo "\nTesting signup with:\n";
echo "Name: $testName\n";
echo "Email: $testEmail\n";
echo "Role: $testRole\n";
echo "Address: $testAddress\n";
echo "Phone: $testPhone\n";

try {
    $result = signup_user($testName, $testEmail, $testPassword, $testRole, $testAddress, $testPhone);
    
    if ($result) {
        echo "\n✓ Signup successful!\n";
        
        // Test login with the new user
        echo "\nTesting login with new user...\n";
        $loginResult = login_user($testEmail, $testPassword);
        
        if ($loginResult) {
            echo "✓ Login successful!\n";
            $user = current_user();
            echo "Logged in user: " . $user['name'] . " (" . $user['role'] . ")\n";
        } else {
            echo "✗ Login failed\n";
        }
        
    } else {
        echo "\n✗ Signup failed\n";
    }
    
} catch (Exception $e) {
    echo "\n✗ Error during signup: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n";
?>