<?php
require 'config.php';
$keyword = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM books WHERE 1=1";
$params = [];
if ($keyword !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ? OR description LIKE ?)";
    $like = "%$keyword%";
    array_push($params, $like, $like, $like);
}
if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$featured = $pdo->query("SELECT * FROM books ORDER BY id DESC LIMIT 4")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BOOK WORLD | Thế giới sách</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="logo" href="index.php">BOOK<span>WORLD</span></a>
    <nav>
      <a href="index.php">Trang chủ</a>
      <a href="#sach">Sách & truyện</a>
      <a href="tu-van.php">Tư vấn sách</a>
    </nav>
    <a class="cart-link" href="gio-hang.php">Giỏ hàng (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a>
  </div>
</header>

<main>
<section class="hero">
  <div class="container hero-content">
    <div>
      <p class="eyebrow">MỞ RA THẾ GIỚI TRI THỨC</p>
      <h1>Mỗi cuốn sách<br><span>một hành trình mới</span></h1>
      <p>Khám phá sách hay, truyện hấp dẫn và tìm cuốn sách phù hợp với bạn.</p>
      <a class="btn" href="#sach">Khám phá ngay</a>
      <a class="btn btn-outline" href="tu-van.php">Tìm sách phù hợp</a>
    </div>
    <div class="hero-art">
      <div class="book-stack"><div class="book book-one">ĐỌC<br>ĐỂ LỚN</div><div class="book book-two">THẾ GIỚI<br>VĂN HỌC</div><div class="book book-three">MỖI NGÀY<br>MỘT TRANG</div></div>
    </div>
  </div>
</section>

<section class="container section">
  <div class="section-heading">
    <div><p class="eyebrow">LỰA CHỌN CỦA BẠN</p><h2>Khám phá theo danh mục</h2></div>
  </div>
  <div class="category-list">
    <?php foreach ($categories as $cat): ?>
      <a class="category-chip" href="index.php?category=<?= urlencode($cat) ?>"><?= e($cat) ?></a>
    <?php endforeach; ?>
  </div>
</section>

<section class="container section" id="sach">
  <div class="section-heading">
    <div><p class="eyebrow">TỦ SÁCH BOOK WORLD</p><h2><?= $keyword || $category ? 'Kết quả tìm kiếm' : 'Sách và truyện dành cho bạn' ?></h2></div>
    <form class="search-form" method="get">
      <input name="q" value="<?= e($keyword) ?>" placeholder="Tìm tên sách, tác giả...">
      <button class="btn" type="submit">Tìm kiếm</button>
    </form>
  </div>
  <?php if (!$books): ?><p>Chưa tìm thấy sách phù hợp. Bạn thử từ khóa khác nhé.</p><?php endif; ?>
  <div class="book-grid">
    <?php foreach ($books as $book): ?>
      <article class="book-card">
        <a href="chi-tiet.php?id=<?= $book['id'] ?>" class="cover-wrap">
          <img src="<?= e($book['image']) ?>" alt="<?= e($book['title']) ?>" onerror="this.src='assets/book-placeholder.svg'">
        </a>
        <div class="book-info">
          <span class="tag"><?= e($book['category']) ?></span>
          <h3><a href="chi-tiet.php?id=<?= $book['id'] ?>"><?= e($book['title']) ?></a></h3>
          <p class="muted"><?= e($book['author']) ?></p>
          <div class="card-bottom"><strong><?= money($book['price']) ?></strong><a href="chi-tiet.php?id=<?= $book['id'] ?>">Xem sách →</a></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="advice-band">
  <div class="container advice-inner">
    <div><p class="eyebrow">CHƯA BIẾT ĐỌC GÌ?</p><h2>Để BOOK WORLD gợi ý cuốn sách tiếp theo cho bạn.</h2><p>Chọn thể loại và mục đích đọc, chúng tôi sẽ đề xuất những tựa sách phù hợp.</p></div>
    <a class="btn btn-light" href="tu-van.php">Nhận tư vấn sách</a>
  </div>
</section>
</main>

<footer><div class="container footer-inner"><a class="logo" href="index.php">BOOK<span>WORLD</span></a><p>Không gian dành cho người yêu sách và truyện.</p><small>© <?= date('Y') ?> BOOK WORLD. Website học tập/demo.</small></div></footer>
</body>
</html>
