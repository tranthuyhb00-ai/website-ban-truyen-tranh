<?php
require 'config.php';
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header('Location: gio-hang.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['qty'] ?? [] as $id => $qty) {
        $qty = max(1, min(20, (int)$qty));
        $_SESSION['cart'][(int)$id] = $qty;
    }
    header('Location: gio-hang.php'); exit;
}
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id IN ($marks)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $book) {
        $qty = $cart[$book['id']];
        $book['quantity'] = $qty;
        $book['line_total'] = $qty * $book['price'];
        $total += $book['line_total'];
        $items[] = $book;
    }
}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Giỏ hàng | BOOK WORLD</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="site-header"><div class="container nav"><a class="logo" href="index.php">BOOK<span>WORLD</span></a><nav><a href="index.php">Tiếp tục mua sách</a></nav></div></header>
<main class="container section"><p class="eyebrow">ĐƠN HÀNG CỦA BẠN</p><h1>Giỏ hàng</h1>
<?php if (isset($_GET['added'])): ?><p class="success">Đã thêm sách vào giỏ hàng!</p><?php endif; ?>
<?php if (!$items): ?><div class="empty-state"><h2>Giỏ hàng đang trống</h2><p>Hãy chọn một cuốn sách bạn yêu thích nhé.</p><a class="btn" href="index.php">Khám phá sách</a></div>
<?php else: ?>
<form method="post"><div class="cart-table"><div class="cart-head"><span>Sản phẩm</span><span>Đơn giá</span><span>Số lượng</span><span>Thành tiền</span></div>
<?php foreach ($items as $item): ?><div class="cart-row"><div class="cart-product"><img src="<?= e($item['image']) ?>" onerror="this.src='assets/book-placeholder.svg'" alt=""><div><strong><?= e($item['title']) ?></strong><a class="remove" href="gio-hang.php?remove=<?= $item['id'] ?>">Xóa</a></div></div><span><?= money($item['price']) ?></span><input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1" max="20"><strong><?= money($item['line_total']) ?></strong></div><?php endforeach; ?></div>
<div class="cart-actions"><button class="btn btn-outline" name="update" value="1">Cập nhật giỏ hàng</button><div class="total">Tổng cộng: <strong><?= money($total) ?></strong></div></div></form>
<div class="checkout-box"><h2>Thông tin nhận hàng</h2><form method="post" action="dat-hang.php" class="checkout-form"><label>Họ và tên<input required name="customer_name" maxlength="100"></label><label>Số điện thoại<input required name="phone" maxlength="20"></label><label>Địa chỉ nhận hàng<textarea required name="address" rows="2" maxlength="255"></textarea></label><label>Ghi chú<textarea name="note" rows="2" maxlength="500"></textarea></label><button class="btn" type="submit">Đặt hàng (COD)</button></form></div>
<?php endif; ?></main><footer><div class="container footer-inner"><small>© <?= date('Y') ?> BOOK WORLD</small></div></footer></body></html>
