<?php
// Cấu hình kết nối cơ sở dữ liệu
$host = 'localhost';
$db   = 'book_world';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('Không thể kết nối cơ sở dữ liệu. Hãy kiểm tra XAMPP và file config.php.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($amount) {
    return number_format((float)$amount, 0, ',', '.') . '₫';
}
?>
