SET NAMES 'utf8mb4';
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS sqli_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sqli_db;

-- Sửa lại bảng users đầy đủ cột, không thừa dấu ;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(20) DEFAULT 'user'
) ;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    price DECIMAL(10,2),
    description TEXT
) ;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ;
CREATE TABLE comments (
   id INT AUTO_INCREMENT PRIMARY KEY,
   username VARCHAR(100),
   content TEXT,
   created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO products (id, name, price, description)
VALUES
    (1, 'Laptop Dell', 1500.00, 'Laptop văn phòng'),
    (2, 'iPhone 15', 1200.00, 'Điện thoại Apple'),
    (3, 'Bàn phím cơ', 100.00, 'Keyboard gaming');

INSERT INTO users (id, username, password, role) VALUES
(3, 'kieuanh', '123', 'user'),
(4, 'admin', '456', 'user');