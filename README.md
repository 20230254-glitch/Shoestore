# Cửa Hàng Giày Online - Hướng Dẫn Sử Dụng

Đây là một website bán giày hoàn chỉnh với chức năng quản lý sản phẩm, đơn hàng, người dùng và phân quyền admin/user.

## 🎯 Tính Năng

### Cho Người Dùng Thường (User)
- ✅ Đăng ký/Đăng nhập tài khoản
- ✅ Xem danh sách giày và tìm kiếm
- ✅ Lọc giày theo danh mục
- ✅ Xem chi tiết sản phẩm
- ✅ Thêm sản phẩm vào giỏ hàng
- ✅ Quản lý giỏ hàng (thêm, xóa, xóa tất cả)
- ✅ Thanh toán đơn hàng
- ✅ Xem lịch sử đơn hàng

### Cho Quản Trị Viên (Admin)
- ✅ Dashboard với thống kê
- ✅ Quản lý sản phẩm (thêm, sửa, xóa)
- ✅ Quản lý danh mục
- ✅ Quản lý đơn hàng (cập nhật trạng thái)
- ✅ Quản lý người dùng (kích hoạt/vô hiệu)

## 📋 Cấu Trúc Dự Án (MVC - Model-View-Controller)

```
bookstore/
├── app/
│   ├── core/
│   │   └── bootstrap.php          # Load config + helper
│   ├── controllers/               # CONTROLLER - Xử lý logic
│   │   ├── Controller.php         # Base controller
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── OrderController.php
│   │   ├── ArticleController.php
│   │   └── Admin/
│   │       └── DashboardController.php
│   └── models/                    # MODEL - Xử lý dữ liệu
│       ├── Product.php
│       ├── Category.php
│       ├── User.php
│       ├── Order.php
│       └── Article.php
├── config/
│   ├── app.php                    # BASE_URL, ROOT_PATH
│   └── Database.php               # Kết nối database
├── views/                         # VIEW - Giao diện
│   ├── layout/
│   │   ├── header.php
│   │   └── footer.php
│   ├── home/
│   │   └── index.php
│   ├── user/
│   │   ├── products.php, product_detail.php
│   │   ├── cart.php, orders.php
│   │   ├── article_list.php, article_detail.php
│   ├── auth/
│   │   ├── login.php, register.php
│   └── admin/
│       └── dashboard.php
├── includes/
│   ├── header.php, footer.php     # Dùng cho admin (BASE_URL)
│   └── helper.php                 # Hàm hỗ trợ, requireLogin, requireAdmin
├── assets/
│   ├── css/, js/, images/
├── admin/                         # Entry points admin (dùng includes + BASE_URL)
│   ├── index.php                  # → DashboardController
│   ├── products.php, orders.php, users.php, categories.php
│   └── articles/
├── user/                          # Entry points user (→ Controllers)
│   ├── products.php, product-detail.php, cart.php
│   ├── checkout.php, orders.php
│   ├── article.php, article-detail.php
│   └── remove_from_cart.php
├── database/
│   └── bookstore.sql
├── index.php                      # → HomeController
├── login.php                      # → AuthController
├── register.php                   # → AuthController
├── logout.php                     # → AuthController
└── README.md
```

## 🚀 Hướng Dẫn Cài Đặt

### 1. Chuẩn Bị Môi Trường
- Cài đặt XAMPP (hoặc AMP tương tự)
- Đảm bảo Apache và MySQL đang chạy
- Có PHP 7.4+ và MySQL 5.7+

### 2. Tải Database

**Cách 1: Sử dụng phpMyAdmin**
1. Mở `http://localhost/phpmyadmin`
2. Tạo database mới tên `shoestore`
3. Chọn database `shoestore`
4. Vào tab `Import`
5. Chọn file `database/bookstore.sql` từ dự án
6. Nhấn `Go`

**Cách 2: Sử dụng Command Line**
```bash
mysql -u root -p < database/bookstore.sql
```

### 3. Cấu Hình Database

Mở file `config/Database.php` và kiểm tra:
```php
private $host = 'localhost';
private $db_name = 'shoestore';
private $username = 'root';
private $password = '';  // Thay đổi nếu có mật khẩu MySQL
```

### 4. Truy Cập Website

1. Copy toàn bộ thư mục `bookstore` vào `c:\xampp\htdocs\`
2. Mở trình duyệt: `http://localhost/bookstore`
3. Bắt đầu sử dụng!

## 👥 Tài Khoản Thử Nghiệm

Sau khi cài database, bạn có các tài khoản mặc định:

### Admin Account
- **Username:** `admin`
- **Password:** `123456`
- **URL:** `http://localhost/bookstore/admin/index.php`

### User Account
- **Username:** `user1`
- **Password:** `123456`

- **Username:** `user2`
- **Password:** `123456`

## 📖 Hướng Dẫn Sử Dụng Chính

### Cho Người Dùng

#### Đăng Ký Tài Khoản
1. Truy cập `http://localhost/bookstore/register.php`
2. Nhập đầy đủ thông tin (Họ tên, Email, Tên đăng nhập, Mật khẩu)
3. Mật khẩu phải ≥ 6 ký tự
4. Nhấn "Đăng Ký"

#### Mua Sắm
1. Truy cập `http://localhost/bookstore/index.php`
2. Xem giày nổi bật hoặc vào "Sản Phẩm"
3. Tìm kiếm/Lọc theo danh mục
4. Nhấn "Xem Chi Tiết" để xem thông tin chi tiết
5. Nhập số lượng và "Thêm Vào Giỏ Hàng"

#### Thanh Toán
1. Vào "Giỏ Hàng" (biểu tượng 🛒)
2. Kiểm tra sản phẩm và tổng tiền
3. Nhấn "Thanh Toán"
4. Nhập địa chỉ giao hàng và số điện thoại
5. Nhấn "Xác Nhận Đặt Hàng"

#### Xem Lịch Sử Đơn Hàng
1. Vào "Đơn Hàng" trong menu
2. Xem danh sách các đơn hàng đã đặt
3. Nhấn "Xem Chi Tiết" để xem chi tiết từng đơn

### Cho Quản Trị Viên

#### Truy Cập Admin Panel
1. Đăng nhập với tài khoản admin
2. Tự động chuyển hướng đến dashboard admin
3. Hoặc truy cập trực tiếp: `http://localhost/bookstore/admin/index.php`

#### Quản Lý Sản Phẩm
1. Vào "Sản Phẩm" trong menu admin
2. **Thêm sản phẩm mới:**
   - Điền thông tin (Danh mục, Tên, Thương hiệu, Giá, Size, Màu, Số lượng)
   - Nhấn "Lưu Sản Phẩm"
3. **Xóa sản phẩm:**
   - Nhấn "Xóa" ở hàng sản phẩm cần xóa

#### Quản Lý Đơn Hàng
1. Vào "Đơn Hàng"
2. Thay đổi trạng thái từ dropdown:
   - **Chờ Xử Lý:** Đơn vừa được đặt
   - **Hoàn Thành:** Đơn đã giao
   - **Hủy:** Đơn bị hủy
3. Thay đổi sẽ tự động lưu

#### Quản Lý Người Dùng
1. Vào "Người Dùng"
2. **Thay đổi trạng thái:**
   - Chọn "Kích Hoạt" hoặc "Vô Hiệu" từ dropdown
3. **Xóa người dùng:**
   - Nhấn "Xóa" (không thể xóa admin account hiện tại)

#### Quản Lý Danh Mục
1. Vào "Danh Mục"
2. **Thêm danh mục:**
   - Điền tên và mô tả
   - Chọn trạng thái
   - Nhấn "Lưu Danh Mục"
3. **Xóa danh mục:**
   - Nhấn "Xóa" ở danh mục cần xóa

## 💾 Dữ Liệu Mẫu

Database đã có sẵn dữ liệu mẫu:

### Danh Mục
- Giày Nam
- Giày Nữ
- Giày Thể Thao
- Giày Tây

### Sản Phẩm Mẫu (8 mẫu giày)
- Giày Sneaker Nam Cao Cấp
- Giày Lười Nam Đặc Sắc
- Giày Cao Gót Nam 5cm
- Giày Sandal Nữ Hè
- Giày Búp Bê Nữ Xinh Xắn
- Giày Chạy Bộ Thoáng Khí
- Giày Oxford Cổ Điển
- Giày Derby Đầu Màu

## 🔒 Bảo Mật

- ✅ Session-based authentication
- ✅ Input sanitization (XSS prevention)
- ✅ SQL injection prevention bằng prepared statements
- ✅ Phân quyền admin/user
- ⚠️ Mật khẩu hiện đang lưu dạng plain text trong dữ liệu mẫu (demo). Nên băm mật khẩu (bcrypt) khi triển khai thật.

## 🐛 Khắc Phục Sự Cố

### Lỗi: "Connection failed"
- Kiểm tra MySQL có đang chạy không
- Kiểm tra username/password trong `config/Database.php`
- Kiểm tra database `shoestore` đã được tạo chưa

### Lỗi: "Tên đăng nhập không tồn tại"
- Sử dụng tài khoản thử nghiệm: `admin` hoặc `user1`
- Hoặc đăng ký tài khoản mới

### Giỏ hàng trống sau khi thoát
- Giỏ hàng được lưu trong session, sẽ mất khi đóng trình duyệt
- Thực hiện thanh toán để lưu đơn hàng

### Admin pages không hiển thị
- Kiểm tra bạn đã đăng nhập với tài khoản admin chưa
- Rõ ràng URL phải là `/admin/` không phải `/user/`

## 📱 Responsive Design

Website hỗ trợ tốt các thiết bị:
- 💻 Desktop
- 📱 Tablet
- 📲 Mobile

## 🎨 Công Nghệ Sử Dụng

- **Backend:** PHP 7.4+
- **Database:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Security:** bcrypt hashing, prepared statements

## 📝 Ghi Chú Quan Trọng

1. **Thay đổi mật khẩu MySQL:**
   - Cập nhật `config/Database.php` nếu MySQL có mật khẩu

2. **Thêm nhiều sản phẩm:**
   - Sử dụng admin panel hoặc chỉnh sửa file `database/bookstore.sql`

3. **Backup Database:**
   - Sử dụng phpMyAdmin hoặc `mysqldump` để backup

4. **Deploy Lên Server:**
   - Thay đổi thông tin database phù hợp
   - Đảm bảo file permissions chính xác
   - Sử dụng HTTPS trong production

## 📞 Liên Hệ & Hỗ Trợ

Nếu có vấn đề, hãy kiểm tra:
1. Cấu hình database
2. Quyền truy cập file/folder
3. Phiên bản PHP và MySQL
4. Xóa session và thử lại (F5 refresh)

---

**Created:** 2025  
**Version:** 1.0  
**License:** Free to use for learning purposes


