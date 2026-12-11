<?php
require 'config.php';
$recommendations = [];
$selected = '';
$goal = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = trim($_POST['category'] ?? '');
    $goal = trim($_POST['goal'] ?? '');
    if ($selected !== '') {
        $stmt = $pdo->prepare("SELECT * FROM books WHERE category = ? ORDER BY id DESC LIMIT 6");
        $stmt->execute([$selected]);
        $recommendations = $stmt->fetchAll();
    }
}
$categories = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tư vấn sách | BOOK WORLD</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="site-header"><div class="container nav"><a class="logo" href="index.php">BOOK<span>WORLD</span></a><nav><a href="index.php">Trang chủ</a><a href="gio-hang.php">Giỏ hàng</a></nav></div></header>
<main class="container section"><div class="consult-hero"><p class="eyebrow">GÓC TƯ VẤN ĐỌC SÁCH</p><h1>Tìm cuốn sách dành cho bạn</h1><p>Chia sẻ sở thích của bạn, BOOK WORLD sẽ lọc những cuốn sách phù hợp trong cửa hàng.</p></div>
<form method="post" class="consult-form"><label>Bạn yêu thích thể loại nào?<select name="category" required><option value="">-- Chọn thể loại --</option><?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>" <?= $selected === $cat ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></label><label>Bạn đọc sách với mục đích gì?<select name="goal"><option value="Giải trí">Giải trí, thư giãn</option><option value="Học tập">Học tập, mở rộng kiến thức</option><option value="Phát triển bản thân">Phát triển bản thân</option><option value="Tặng quà">Chọn sách làm quà</option></select></label><button class="btn" type="submit">Gợi ý sách cho tôi</button></form>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?><section class="section"><h2>Gợi ý dành cho bạn</h2><p class="muted">Dựa trên thể loại bạn chọn: <?= e($selected) ?>. Mục đích đọc: <?= e($goal) ?>.</p><?php if ($recommendations): ?><div class="book-grid"><?php foreach ($recommendations as $book): ?><article class="book-card"><a class="cover-wrap" href="chi-tiet.php?id=<?= $book['id'] ?>"><img src="<?= e($book['image']) ?>" alt="<?= e($book['title']) ?>" onerror="this.src='assets/book-placeholder.svg'"></a><div class="book-info"><span class="tag"><?= e($book['category']) ?></span><h3><a href="chi-tiet.php?id=<?= $book['id'] ?>"><?= e($book['title']) ?></a></h3><p class="muted"><?= e($book['author']) ?></p><strong><?= money($book['price']) ?></strong></div></article><?php endforeach; ?></div><?php else: ?><p>Chưa có sách thuộc thể loại này. Hãy chọn thể loại khác.</p><?php endif; ?></section><?php endif; ?>
</main><footer><div class="container footer-inner"><small>© <?= date('Y') ?> BOOK WORLD</small></div></footer></body></html>
