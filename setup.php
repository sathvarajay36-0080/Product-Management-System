<?php
define('SETUP', true);
require 'db.php';
$queries = [
 "CREATE DATABASE IF NOT EXISTS user_db",
 "USE user_db",
 "CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, phone VARCHAR(15), gender VARCHAR(10),
  role VARCHAR(10) NOT NULL DEFAULT 'user')",
 "CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL, category VARCHAR(50) NOT NULL, quantity INT NOT NULL DEFAULT 0)",
 "CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL,
  product_id INT NOT NULL, product_name VARCHAR(100) NOT NULL, price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)"
];
foreach ($queries as $q) {
    if (!mysqli_query($conn, $q)) die("Setup error: " . mysqli_error($conn));
}
if (mysqli_num_rows(mysqli_query($conn, "SELECT 1 FROM users WHERE role='admin'")) === 0) {
    $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
    if (!mysqli_query($conn, "INSERT INTO users (username,email,password,role) VALUES ('admin','admin@example.com','$hash','admin')"))
        die("Could not create admin: " . mysqli_error($conn));
    echo "Admin created: admin / Admin@123<br>";
}
echo 'Setup complete. <a href="login.php">Go to login</a>';
