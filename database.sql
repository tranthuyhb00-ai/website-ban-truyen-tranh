CREATE DATABASE IF NOT EXISTS book_world CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_world;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS books;

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(500) DEFAULT '',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address VARCHAR(255) NOT NULL,
  note VARCHAR(500),
  total DECIMAL(12,2) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Mới',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  book_id INT NOT NULL,
  book_title VARCHAR(200) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  quantity INT NOT NULL,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id),
  CONSTRAINT fk_order_items_book FOREIGN KEY (book_id) REFERENCES books(id)
) ENGINE=InnoDB;

-- Dữ liệu mẫu: chỉ gồm hai bộ truyện người dùng lựa chọn.
-- Ảnh bìa dùng ảnh minh họa tự tạo bằng placeholder, không phải bìa xuất bản chính thức.
INSERT INTO books (title, author, category, price, stock, image, description) VALUES
('Doraemon - Tập 1', 'Fujiko F. Fujio', 'Doraemon', 22000, 30, 'https://placehold.co/400x560/dcecff/245b8a?text=DORAEMON%0ATAP+1', 'Tập truyện mở đầu với chú mèo máy Doraemon đến từ tương lai và cậu bé Nobita. Những bảo bối kỳ thú mở ra nhiều câu chuyện hài hước, gần gũi.'),
('Doraemon - Tập 2', 'Fujiko F. Fujio', 'Doraemon', 22000, 25, 'https://placehold.co/400x560/dcecff/245b8a?text=DORAEMON%0ATAP+2', 'Tiếp tục những cuộc phiêu lưu vui nhộn của Doraemon, Nobita và nhóm bạn qua các bảo bối độc đáo.'),
('Doraemon - Truyện dài: Nobita và cuộc phiêu lưu vào xứ quỷ', 'Fujiko F. Fujio', 'Doraemon', 35000, 15, 'https://placehold.co/400x560/dcecff/245b8a?text=DORAEMON%0A TRUYEN DAI', 'Một chuyến phiêu lưu kỳ ảo của Nobita và những người bạn. Cả nhóm cùng đối mặt thử thách và học cách đoàn kết.'),
('Doraemon - Tuyển tập truyện ngắn', 'Fujiko F. Fujio', 'Doraemon', 45000, 20, 'https://placehold.co/400x560/dcecff/245b8a?text=DORAEMON%0ATUYEN TAP', 'Tuyển chọn các câu chuyện ngắn vui nhộn về tình bạn, gia đình và những bảo bối đến từ tương lai.'),
('Demon Slayer: Kimetsu no Yaiba - Tập 1', 'Koyoharu Gotouge', 'Demon Slayer', 30000, 20, 'https://placehold.co/400x560/f4e3df/8b302b?text=DEMON+SLAYER%0ATAP+1', 'Mở đầu hành trình của Tanjiro Kamado sau biến cố với gia đình. Cậu quyết tâm tìm cách cứu em gái Nezuko và đối mặt với thế giới quỷ.'),
('Demon Slayer: Kimetsu no Yaiba - Tập 2', 'Koyoharu Gotouge', 'Demon Slayer', 30000, 18, 'https://placehold.co/400x560/f4e3df/8b302b?text=DEMON+SLAYER%0ATAP+2', 'Tanjiro tiếp tục rèn luyện và bước vào những thử thách mới trên con đường trở thành kiếm sĩ diệt quỷ.'),
('Demon Slayer: Kimetsu no Yaiba - Tập 3', 'Koyoharu Gotouge', 'Demon Slayer', 30000, 18, 'https://placehold.co/400x560/f4e3df/8b302b?text=DEMON+SLAYER%0ATAP+3', 'Những cuộc chạm trán ngày càng cam go thử thách lòng dũng cảm, kỹ năng và ý chí bảo vệ người thân của Tanjiro.'),
('Demon Slayer: Kimetsu no Yaiba - Tập 4', 'Koyoharu Gotouge', 'Demon Slayer', 30000, 16, 'https://placehold.co/400x560/f4e3df/8b302b?text=DEMON+SLAYER%0ATAP+4', 'Câu chuyện tiếp tục với những trận chiến và cuộc gặp gỡ mới trong hành trình diệt quỷ của Tanjiro cùng đồng đội.');
