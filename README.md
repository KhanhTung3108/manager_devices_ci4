# DEVICE MANAGER

**Website quản lý thiết bị nội bộ doanh nghiệp**

Device Manager là ứng dụng web được xây dựng nhằm hỗ trợ doanh nghiệp quản lý thông tin thiết bị, danh mục, nhà cung cấp, nhân viên và quá trình bảo trì thiết bị. Hệ thống giúp quản lý tài sản tập trung, theo dõi tình trạng thiết bị và hỗ trợ quá trình sử dụng thiết bị hiệu quả hơn.

## 1. Công nghệ sử dụng

- **Backend:** PHP 8.3, CodeIgniter 4.7.7
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap
- **UI Framework:** AdminLTE 4
- **Database Access:** CodeIgniter Model, Query Builder
- **Architecture:** MVC (Model - View - Controller)
- **Development Environment:** Laragon, Visual Studio Code

## 2. Chức năng chính

### 2.1. Quản lý thiết bị
- Xem danh sách thiết bị.
- Thêm, sửa và xóa thiết bị.
- Quản lý mã tài sản, tên thiết bị, thương hiệu, model và số serial.
- Theo dõi tình trạng thiết bị.
- Quản lý thông tin mua hàng và bảo hành.

### 2.2. Quản lý danh mục
- Xem danh sách danh mục thiết bị.
- Thêm, sửa và xóa danh mục.
- Phân loại thiết bị theo từng nhóm.

### 2.3. Quản lý nhà cung cấp
- Quản lý thông tin nhà cung cấp.
- Thêm, sửa và xóa nhà cung cấp.
- Lưu trữ thông tin liên hệ và địa chỉ.

### 2.4. Quản lý nhân viên
- Quản lý thông tin nhân viên.
- Liên kết tài khoản với hồ sơ nhân viên.
- Theo dõi trạng thái làm việc.

### 2.5. Quản lý mượn và trả thiết bị
- Quản lý phiếu mượn thiết bị.
- Theo dõi trạng thái phiếu mượn.
- Quản lý quá trình bàn giao và trả thiết bị.
- Theo dõi lịch sử mượn trả.

### 2.6. Quản lý bảo trì
- Tạo yêu cầu bảo trì thiết bị.
- Phân loại sửa chữa và bảo dưỡng.
- Theo dõi trạng thái xử lý.
- Lưu thông tin chi phí và kết quả bảo trì.

## 3. Cấu trúc dự án

Dự án được tổ chức theo mô hình MVC của CodeIgniter 4:

```text
manager-devices-ci4/
│
├── app/
│   ├── Config/
│   │   └── Routes.php
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   └── Database/
│       ├── Migrations/
│       └── Seeds/
│
├── public/
│   ├── assets/
│   └── index.php
│
├── tests/
├── vendor/
├── writable/
├── .env
├── composer.json
└── spark
```

## 4. Cài đặt và chạy dự án

### Bước 1: Clone repository

```bash
git clone <repository-url>
```

Di chuyển vào thư mục dự án:

```bash
cd manager-devices-ci4
```

### Bước 2: Cài đặt dependencies

```bash
composer install
```

### Bước 3: Cấu hình môi trường

Sao chép file `env` thành `.env`:

```bash
copy env .env
```

Mở file `.env` và cấu hình:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://php.test/manager-devices-ci4/public/'

database.default.hostname = localhost
database.default.database = manager_devices_ci4
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Điều chỉnh thông tin database theo môi trường máy tính đang sử dụng.

### Bước 4: Tạo database

Tạo database MySQL với tên:

```sql
CREATE DATABASE manager_devices_ci4
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### Bước 5: Chạy Migration

```bash
php spark migrate
```

### Bước 6: Thêm dữ liệu mẫu

```bash
php spark db:seed DatabaseSeeder
```

Seeder tạo dữ liệu mẫu cho danh mục, nhà cung cấp và thiết bị.

### Bước 7: Chạy dự án

Có thể sử dụng Laragon hoặc chạy trực tiếp bằng lệnh:

```bash
php spark serve
```

Sau đó truy cập:

```text
http://localhost:8080
```

Nếu sử dụng Virtual Host trên Laragon, truy cập địa chỉ đã cấu hình tương ứng.

## 5. Yêu cầu hệ thống

- PHP 8.2 trở lên.
- Composer.
- MySQL 8.0 trở lên.
- Các PHP Extension cần thiết: `intl`, `mbstring`, `json`, `mysqli`.
- Web Server: Apache hoặc PHP Development Server.

## 6. Tác giả

**Device Manager** – Dự án học tập xây dựng ứng dụng web quản lý thiết bị nội bộ doanh nghiệp.

**Framework:** CodeIgniter 4.