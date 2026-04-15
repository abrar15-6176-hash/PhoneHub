<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce_phone');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
    // Database created or exists
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db(DB_NAME);

// Create Users Table
$usersTable = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    zipcode VARCHAR(10),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($usersTable) !== TRUE) {
    // Table creation error logged
}

// Create Categories Table
$categoryTable = "CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($categoryTable) !== TRUE) {
    // Table creation error logged
}

// Create Products Table
$productsTable = "CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    specifications TEXT,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    rating FLOAT DEFAULT 0,
    reviews INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
)";

if ($conn->query($productsTable) !== TRUE) {
    // Table creation error logged
}

// Create Cart Table
$cartTable = "CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
)";

if ($conn->query($cartTable) !== TRUE) {
    // Table creation error logged
}

// Create Orders Table
$ordersTable = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'cash_on_delivery',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($ordersTable) !== TRUE) {
    // Table creation error logged
}

// Create Order Items Table
$orderItemsTable = "CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
)";

if ($conn->query($orderItemsTable) !== TRUE) {
    // Table creation error logged
}

// Create Reviews Table
$reviewsTable = "CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT(1) NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($reviewsTable) !== TRUE) {
    // Table creation error logged
}

// Insert Sample Categories
$checkCategories = $conn->query("SELECT COUNT(*) as count FROM categories");
$result = $checkCategories->fetch_assoc();

if ($result['count'] == 0) {
    $categories = [
        "Samsung",
        "Apple",
        "Xiaomi",
        "Redmi",
        "OnePlus",
        "Oppo",
        "Vivo",
        "Motorola"
    ];
    
    foreach ($categories as $category) {
        $sql = "INSERT INTO categories (name, description) VALUES ('$category', '$category Smartphones')";
        $conn->query($sql);
    }
}

// Insert Sample Products
$checkProducts = $conn->query("SELECT COUNT(*) as count FROM products");
$result = $checkProducts->fetch_assoc();

if ($result['count'] == 0) {
    // Sample products data
    $products = [
        // Samsung
        ["Samsung Galaxy S23", 1, 79999, "Latest Samsung flagship with amazing camera", "CPU: Snapdragon 8 Gen 2, RAM: 8GB, Storage: 128GB, Display: 6.1 inch", "samsung-galaxy-s23.jpg", 50],
        ["Samsung Galaxy A13", 1, 12999, "Budget-friendly Samsung phone", "CPU: Exynos 850, RAM: 4GB, Storage: 64GB, Display: 6.5 inch", "samsung-galaxy-a13.jpg", 100],
        // Apple
        ["iPhone 14 Pro", 2, 129999, "Premium Apple smartphone", "CPU: A16 Bionic, RAM: 6GB, Storage: 128GB, Display: 6.1 inch OLED", "iphone-14-pro.jpg", 30],
        ["iPhone 13", 2, 69999, "Previous generation iPhone", "CPU: A15 Bionic, RAM: 4GB, Storage: 128GB, Display: 6.1 inch", "iphone-13.jpg", 45],
        // Xiaomi
        ["Xiaomi 12", 3, 45999, "Mid-range Xiaomi with great features", "CPU: Snapdragon 8 Gen 1, RAM: 8GB, Storage: 256GB, Display: 6.28 inch", "xiaomi-12.jpg", 60],
        // Redmi
        ["Redmi Note 12", 4, 19999, "Popular Redmi budget phone", "CPU: MediaTek Helio G99, RAM: 6GB, Storage: 128GB, Display: 6.67 inch", "redmi-note-12.jpg", 150],
        ["Redmi A1", 4, 9999, "Entry-level Redmi", "CPU: MediaTek Helio G25, RAM: 3GB, Storage: 32GB, Display: 6.5 inch", "redmi-a1.jpg", 200],
        // OnePlus
        ["OnePlus 11", 5, 61999, "Fast and smooth OnePlus flagship", "CPU: Snapdragon 8 Gen 2, RAM: 8GB, Storage: 128GB, Display: 6.7 inch", "oneplus-11.jpg", 40],
        // Oppo
        ["Oppo A16", 6, 13999, "Good battery life Oppo phone", "CPU: Helio G35, RAM: 3GB, Storage: 32GB, Display: 6.52 inch", "oppo-a16.jpg", 80],
        // Vivo
        ["Vivo Y15", 7, 11999, "Vivo budget smartphone", "CPU: Helio G35, RAM: 4GB, Storage: 64GB, Display: 6.51 inch", "vivo-y15.jpg", 120],
        // Motorola
        ["Motorola G32", 8, 14999, "Reliable Motorola phone", "CPU: MediaTek Helio G37, RAM: 4GB, Storage: 64GB, Display: 6.5 inch", "motorola-g32.jpg", 70]
    ];
    
    foreach ($products as $product) {
        $sql = "INSERT INTO products (name, category_id, price, description, specifications, image, stock) 
                VALUES ('{$product[0]}', {$product[1]}, {$product[2]}, '{$product[3]}', '{$product[4]}', '{$product[5]}', {$product[6]})";
        $conn->query($sql);
    }
}

// Create admin user if not exists
$checkAdmin = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
$result = $checkAdmin->fetch_assoc();

if ($result['count'] == 0) {
    $adminPassword = password_hash("admin123", PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@ecommerce.com', '$adminPassword', 'admin')";
    $conn->query($sql);
}

// Close connection (will be reopened when needed)
$conn->close();
?>
