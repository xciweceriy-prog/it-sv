<?php
$host = 'localhost';
$dbname = 'it_service';
$username = 'root';
$password = ''; // ค่าเริ่มต้นของ XAMPP ส่วนใหญ่ไม่มีรหัสผ่าน
$charset = 'utf8mb4';
$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('เชื่อมต่อฐานข้อมูลไม่สำเร็จ กรุณาตรวจสอบการตั้งค่าใน includes/db.php และนำเข้า database.sql ใน phpMyAdmin');
}
