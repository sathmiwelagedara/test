<?php
// Database initialization script
// This file creates tables if they don't exist

require_once 'db.php';

try {
    // Create categories table
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create bouquets table
    $pdo->exec("CREATE TABLE IF NOT EXISTS bouquets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        title VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category_id INT,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
    )");
    
    // Check if categories table is empty and insert sample data
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        // Insert sample categories
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $categories = ['Roses', 'Mixed Bouquets', 'Sunflowers', 'Orchids', 'Carnations'];
        foreach ($categories as $category) {
            $stmt->execute([$category]);
        }
    }
    
    // Check if bouquets table is empty and insert sample data
    $stmt = $pdo->query("SELECT COUNT(*) FROM bouquets");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        // Insert sample bouquets
        $stmt = $pdo->prepare("INSERT INTO bouquets (name, title, description, price, category_id, image) VALUES (?, ?, ?, ?, ?, ?)");
        $bouquets = [
            ['Red Rose Bouquet', 'Red Rose Bouquet', 'Beautiful red roses arranged in a stunning bouquet', 2500.00, 1, 'Red Rose Bouquet.webp'],
            ['White Rose Bouquet', 'White Rose Bouquet', 'Elegant white roses for special occasions', 2800.00, 1, 'White Rose Bouquet.jpeg'],
            ['Yellow Rose Bouquet', 'Yellow Rose Bouquet', 'Bright yellow roses to spread happiness', 2200.00, 1, 'Yellow Rose Bouquet.jpg'],
            ['Blue Rose Bouquet', 'Blue Rose Bouquet', 'Unique blue roses for that special someone', 3500.00, 1, 'Blue Rose Bouquet.jpg'],
            ['Mixed Color Rose Bouquet', 'Mixed Color Rose Bouquet', 'Beautiful mix of colorful roses', 3000.00, 2, 'Mixed Color Rose Bouquet.webp'],
            ['Sunflower Bouquet', 'Sunflower Bouquet', 'Cheerful sunflowers to brighten your day', 1800.00, 3, 'Sunflower Bouquet.avif'],
            ['Orchids Bouquet', 'Orchids Bouquet', 'Exotic orchids for elegant occasions', 4000.00, 4, 'Orchids Bouquet.webp'],
            ['Lotus Bouquet', 'Lotus Bouquet', 'Sacred lotus flowers for spiritual occasions', 3200.00, 2, 'Lotus Bouquet.jpg'],
            ['Carnation Bouquet', 'Carnation Bouquet', 'Colorful carnations in a beautiful arrangement', 2000.00, 5, 'Carnation Bouquet.jpg']
        ];
        
        foreach ($bouquets as $bouquet) {
            $stmt->execute($bouquet);
        }
    }
    
} catch (PDOException $e) {
    error_log("Database initialization failed: " . $e->getMessage());
}
?>