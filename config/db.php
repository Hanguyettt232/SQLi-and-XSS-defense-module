<?php

$host = "db";
$dbname = "sqli_db";
$user = "root";
$pass = "root_pass";

try {

    $conn = new PDO(      // Tạo kết nối PDO tới MySQL
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",    // Chuỗi kết nối database
        $user,
        $pass
    );
  // Bật chế độ báo lỗi Exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES 'utf8mb4'"); 
} catch(PDOException $e) {

    die("Lỗi kết nối: " . $e->getMessage());
}
?>