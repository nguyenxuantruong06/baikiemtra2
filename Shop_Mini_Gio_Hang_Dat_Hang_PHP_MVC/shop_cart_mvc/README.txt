HƯỚNG DẪN CHẠY WEBSITE SHOP MINI

1. Giải nén thư mục shop_cart_mvc vào:
   C:\xampp\htdocs\

2. Mở XAMPP Control Panel, bật Apache và MySQL.

3. Truy cập phpMyAdmin:
   http://localhost/phpmyadmin

4. Chọn Import, chọn file:
   shop_cart_mvc/database/shop_db.sql
   rồi nhấn Import.

5. Nếu MySQL của bạn có mật khẩu root, sửa file:
   config/database.php
   thay giá trị $password = '' thành mật khẩu tương ứng.

6. Mở website:
   http://localhost/shop_cart_mvc/

CHỨC NĂNG ĐÃ LÀM
- Hiển thị danh sách sản phẩm lấy từ MySQL.
- Thêm sản phẩm vào giỏ hàng bằng SESSION.
- Nếu sản phẩm đã có, số lượng được cộng dồn (không vượt tồn kho).
- Hiển thị đơn giá, số lượng, thành tiền từng dòng và tổng tiền.
- Xóa một sản phẩm khỏi giỏ.
- Nhập tên khách hàng và đặt hàng.
- Lưu tên khách hàng, tổng tiền vào bảng orders bằng PDO.
- Xóa giỏ hàng sau khi đặt hàng thành công.
- Giao diện Bootstrap 5, hỗ trợ tiếng Việt.

CẤU TRÚC MVC
- config/: cấu hình kết nối PDO.
- app/models/: Product và Order.
- app/controllers/: xử lý nghiệp vụ giỏ hàng/đặt hàng.
- app/views/: giao diện.
- database/: file SQL.
- assets/: CSS.
- index.php: điểm vào và điều hướng.

LƯU Ý
Đề bài chỉ yêu cầu lưu thông tin đơn hàng (tên khách hàng, tổng tiền) vào bảng orders.
Bản làm này bám theo đúng phạm vi đó; chưa tạo bảng chi tiết đơn hàng.
