-- AgriLink: Merged Database Schema
-- Combined from database.sql, migrate_address.sql, migrate_password_reset.sql, migrate_notifications.sql, and migrate_phone.sql

-- Schema Creation
CREATE DATABASE IF NOT EXISTS agrilink CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agrilink;

-- Table Creation
-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('farmer','consumer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (role)
);

-- Add address column to users
ALTER TABLE users ADD COLUMN address TEXT DEFAULT NULL AFTER email;

-- Add phone column to users
ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER address;

-- Add password reset columns to users
ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL AFTER phone,
ADD COLUMN reset_expires DATETIME NULL AFTER reset_token;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT UNSIGNED NOT NULL,
    name VARCHAR(160) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    harvest_date DATE NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_farmer FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (farmer_id),
    INDEX (name)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    consumer_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    farmer_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_consumer FOREIGN KEY (consumer_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_orders_farmer FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_orders_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX (consumer_id),
    INDEX (farmer_id),
    INDEX (status)
);

-- Notifications table
CREATE TABLE IF NOT EXISTS notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (is_read)
);

-- Add order_id column to notifications
ALTER TABLE notifications ADD COLUMN order_id INT UNSIGNED DEFAULT NULL AFTER message;

-- Migration to add password reset tokens table
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
);

-- Additional indexes for password reset
CREATE INDEX idx_reset_token ON users(reset_token);
CREATE INDEX idx_reset_expires ON users(reset_expires);

-- Additional constraint and index for notifications
ALTER TABLE notifications ADD CONSTRAINT fk_notifications_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE;
ALTER TABLE notifications ADD INDEX (order_id);

-- Categories table for product categorization
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    icon VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (name)
);

-- Insert predefined agricultural categories
INSERT INTO categories (name, description, icon) VALUES
('Vegetables', 'Fresh vegetables and leafy greens', '🥬'),
('Fruits', 'Fresh fruits and seasonal produce', '🍎'),
('Grains', 'Rice, wheat, and other cereal grains', '🌾'),
('Pulses', 'Lentils, beans, and legumes', '🫘'),
('Dairy Products', 'Milk, cheese, and dairy items', '🥛'),
('Spices & Herbs', 'Fresh and dried spices, herbs', '🌿'),
('Nuts & Seeds', 'Almonds, cashews, and various seeds', '🥜'),
('Organic Products', 'Certified organic produce', '🌱'),
('Processed Foods', 'Pickles, jams, and processed items', '🥫'),
('Other', 'Miscellaneous agricultural products', '📦');

-- Add category_id column to products table
ALTER TABLE products ADD COLUMN category_id INT UNSIGNED DEFAULT NULL AFTER name;

-- Add foreign key constraint for category
ALTER TABLE products ADD CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL;

-- Add index for category filtering
ALTER TABLE products ADD INDEX (category_id);

-- Add quantity_unit column to products table
ALTER TABLE products ADD COLUMN quantity_unit ENUM('kg','g','ml','l','pieces','dozen','bundle') DEFAULT 'kg' AFTER quantity;

-- Add description column to products table
ALTER TABLE products ADD COLUMN description TEXT DEFAULT NULL AFTER name;

-- Add video_path column to products table for video uploads
ALTER TABLE products ADD COLUMN video_path VARCHAR(255) DEFAULT NULL AFTER image_path;