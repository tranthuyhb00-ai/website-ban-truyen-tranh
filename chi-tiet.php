<?php
require 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) { http_response_code(404); exit('Không tìm thấy sách. <a href="index.php">Quay lại</a>'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, min(20, (int)($_POST['quantity'] ?? 1)));
    $_SESSION['cart'][$book['id']] = ($_SESSION['cart'][$book['id']] ?? 0) + $qty;
    header('Location: gio-hang.php?added=1'); exit;
}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($book['title']) ?> | BOOK WORLD</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="site-header"><div class="container nav"><a class="logo" href="index.php">BOOK<span>WORLD</span></a><nav><a href="index.php">Trang chủ</a><a href="tu-van.php">Tư vấn sách</a></nav><a class="cart-link" href="gio-hang.php">Giỏ hàng</a></div></header>
<main class="container section">
  <p class="breadcrumb"><a href="index.php">Trang chủ</a> / Chi tiết sách</p>
  <div class="detail-layout">
    <div class="detail-cover"><img src="<?= e($book['image']) ?>" alt="<?= e($book['title']) ?>" onerror="this.src='assets/book-placeholder.svg'"></div>
    <div class="detail-content"><span class="tag"><?= e($book['category']) ?></span><h1><?= e($book['title']) ?></h1><p class="muted">Tác giả: <?= e($book['author']) ?></p><h2 class="price"><?= money($book['price']) ?></h2><p><?= nl2br(e($book['description'])) ?></p><p><strong>Số lượng còn:</strong> <?= (int)$book['stock'] ?></p>
      <?php if ($book['stock'] > 0): ?><form method="post" class="buy-form"><label>Số lượng <input type="number" name="quantity" value="1" min="1" max="<?= min(20, (int)$book['stock']) ?>"></label><button class="btn" type="submit">Thêm vào giỏ hàng</button></form><?php else: ?><p class="notice">Sản phẩm tạm hết hàng.</p><?php endif; ?>
    </div>
  </div>
</main><footer><div class="container footer-inner"><a class="logo" href="index.php">BOOK<span>WORLD</span></a><small>© <?= date('Y') ?> BOOK WORLD</small></div></footer></body></html>
