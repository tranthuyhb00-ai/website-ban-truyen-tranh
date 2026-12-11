<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: gio-hang.php'); exit; }
$cart = $_SESSION['cart'] ?? [];
$name = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$note = trim($_POST['note'] ?? '');
if (!$cart || $name === '' || $phone === '' || $address === '') { exit('Thông tin chưa hợp lệ. <a href="gio-hang.php">Quay lại giỏ hàng</a>'); }

try {
    $pdo->beginTransaction();
    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id IN ($marks) FOR UPDATE");
    $stmt->execute($ids);
    $books = $stmt->fetchAll();
    $total = 0;
    $lines = [];
    foreach ($books as $book) {
        $qty = (int)$cart[$book['id']];
        if ($qty < 1 || $qty > (int)$book['stock']) throw new Exception('Số lượng tồn kho không đủ cho: '.$book['title']);
        $total += $qty * $book['price'];
        $lines[] = [$book, $qty];
    }
    $stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, address, note, total, status) VALUES (?, ?, ?, ?, ?, 'Mới')");
    $stmt->execute([$name, $phone, $address, $note, $total]);
    $orderId = $pdo->lastInsertId();
    $insert = $pdo->prepare("INSERT INTO order_items (order_id, book_id, book_title, price, quantity) VALUES (?, ?, ?, ?, ?)");
    $update = $pdo->prepare("UPDATE books SET stock = stock - ? WHERE id = ?");
    foreach ($lines as [$book, $qty]) {
        $insert->execute([$orderId, $book['id'], $book['title'], $book['price'], $qty]);
        $update->execute([$qty, $book['id']]);
    }
    $pdo->commit();
    unset($_SESSION['cart']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    exit('Không thể tạo đơn hàng: '.e($e->getMessage()).' <a href="gio-hang.php">Quay lại</a>');
}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Đặt hàng thành công</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="container section"><div class="empty-state"><div class="success-icon">✓</div><p class="eyebrow">BOOK WORLD</p><h1>Đặt hàng thành công!</h1><p>Mã đơn hàng của bạn: <strong>#<?= (int)$orderId ?></strong></p><p>Chúng tôi đã ghi nhận đơn hàng. Hình thức thanh toán: nhận hàng trả tiền (COD).</p><a class="btn" href="index.php">Tiếp tục mua sách</a></div></main></body></html>
