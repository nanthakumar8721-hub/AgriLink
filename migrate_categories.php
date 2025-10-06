<?php
require_once 'config/db.php';

try {
    $pdo = get_pdo();
    
    echo "Starting category migration...\n";
    
    // Create categories table
    $sql = "CREATE TABLE IF NOT EXISTS categories (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        description TEXT DEFAULT NULL,
        icon VARCHAR(50) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (name)
    )";
    $pdo->exec($sql);
    echo "✓ Categories table created\n";
    
    // Insert predefined categories
    $categories = [
        ['Vegetables', 'Fresh vegetables and leafy greens', '🥬'],
        ['Fruits', 'Fresh fruits and seasonal produce', '🍎'],
        ['Grains', 'Rice, wheat, and other cereal grains', '🌾'],
        ['Pulses', 'Lentils, beans, and legumes', '🫘'],
        ['Dairy Products', 'Milk, cheese, and dairy items', '🥛'],
        ['Spices & Herbs', 'Fresh and dried spices, herbs', '🌿'],
        ['Nuts & Seeds', 'Almonds, cashews, and various seeds', '🥜'],
        ['Organic Products', 'Certified organic produce', '🌱'],
        ['Processed Foods', 'Pickles, jams, and processed items', '🥫'],
        ['Other', 'Miscellaneous agricultural products', '📦']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, description, icon) VALUES (?, ?, ?)");
    foreach ($categories as $cat) {
        $stmt->execute($cat);
    }
    echo "✓ Categories inserted\n";
    
    // Add category_id column to products table
    try {
        $pdo->exec("ALTER TABLE products ADD COLUMN category_id INT UNSIGNED DEFAULT NULL AFTER name");
        echo "✓ Category column added to products table\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            echo "✓ Category column already exists in products table\n";
        } else {
            throw $e;
        }
    }
    
    // Add foreign key constraint
    try {
        $pdo->exec("ALTER TABLE products ADD CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL");
        echo "✓ Foreign key constraint added\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate foreign key constraint name') !== false) {
            echo "✓ Foreign key constraint already exists\n";
        } else {
            throw $e;
        }
    }
    
    // Add index for category filtering
    try {
        $pdo->exec("ALTER TABLE products ADD INDEX (category_id)");
        echo "✓ Category index added\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate key name') !== false) {
            echo "✓ Category index already exists\n";
        } else {
            throw $e;
        }
    }
    
    echo "\n🎉 Migration completed successfully!\n";
    echo "Categories available:\n";
    
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    $categories = $stmt->fetchAll();
    foreach ($categories as $cat) {
        echo "- {$cat['icon']} {$cat['name']}\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}