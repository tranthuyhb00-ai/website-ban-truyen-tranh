BOOK WORLD - WEBSITE MUA BÁN VÀ TƯ VẤN SÁCH TRUYỆN
=================================================

1. YÊU CẦU
- XAMPP (Apache và MySQL)
- Visual Studio Code (để chỉnh sửa mã nguồn)
- Trình duyệt web

2. CÀI ĐẶT
Bước 1: Giải nén thư mục book_world.
Bước 2: Chép thư mục book_world vào:
        C:\xampp\htdocs\
Bước 3: Mở XAMPP Control Panel, nhấn Start tại Apache và MySQL.
Bước 4: Mở trình duyệt:
        http://localhost/phpmyadmin
Bước 5: Chọn tab Import (Nhập), chọn file database.sql trong thư mục book_world,
        nhấn Import/Go để tạo cơ sở dữ liệu và dữ liệu mẫu.
Bước 6: Mở website:
        http://localhost/book_world/

3. CẤU TRÚC THƯ MỤC
book_world/
|-- assets/
|   |-- style.css
|   `-- book-placeholder.svg
|-- config.php
|-- index.php
|-- chi-tiet.php
|-- tu-van.php
|-- gio-hang.php
|-- dat-hang.php
|-- database.sql
`-- README.txt

4. CÁCH SỬ DỤNG
- Trang chủ: xem và tìm kiếm sách.
- Nhấn Xem sách: mở trang chi tiết.
- Thêm vào giỏ hàng: chọn số lượng.
- Giỏ hàng: cập nhật hoặc xóa sản phẩm.
- Nhập thông tin nhận hàng và nhấn Đặt hàng (COD).
- Tư vấn sách: chọn thể loại và mục đích đọc để xem gợi ý.

5. KIỂM TRA ĐƠN HÀNG
Mở phpMyAdmin > cơ sở dữ liệu book_world > bảng orders.
Chi tiết từng sản phẩm nằm trong bảng order_items.

6. LƯU Ý
- Đây là bản demo học tập, chưa có đăng ký/đăng nhập, trang quản trị, tích hợp vận chuyển
  hoặc thanh toán trực tuyến.
- Ảnh bìa mẫu đang dùng ảnh minh họa từ placehold.co; cần thay bằng ảnh bìa có quyền sử dụng
  trước khi đưa website lên Internet.
- Website dùng COD để minh họa quy trình đặt hàng.
- Không dùng cho giao dịch thật khi chưa bổ sung bảo mật, xác thực và kiểm thử đầy đủ.

7. DANH MỤC SÁCH MẪU ĐÃ ĐƯỢC ĐIỀU CHỈNH
- Website hiện có dữ liệu mẫu thuộc hai bộ truyện Doraemon và Demon Slayer.
- Muốn nạp dữ liệu mới, mở phpMyAdmin > book_world > Import và nhập lại database.sql.
- Lưu ý: thao tác Import lại sẽ xóa các đơn hàng và dữ liệu sách cũ do file SQL tạo lại các bảng.
