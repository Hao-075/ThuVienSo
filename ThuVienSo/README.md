# Thư viện số – Hệ thống quản lý thư viện trực tuyến (Nhóm 3)

PHP + MySQL (PDO) + Tailwind CSS (đã build sẵn, không cần internet hay Node).

## Cài đặt (XAMPP / Laragon)

1. Giải nén thư mục `ThuVienSo` vào `htdocs` (XAMPP) hoặc `www` (Laragon).
2. Bật Apache và MySQL, mở phpMyAdmin → tab **Import** → chọn `database/thu_vien_so.sql` → **Go**.
   (File tự tạo CSDL `thu_vien_so`, các bảng và dữ liệu mẫu. Import lại bất kỳ lúc nào để đưa dữ liệu về ban đầu.)
3. Nếu MySQL có mật khẩu root, sửa `config/database.php`.
4. Mở http://localhost/ThuVienSo/

## Tài khoản mẫu

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | admin@thuvien.vn | admin123 |
| Độc giả | an@example.com, binh@example.com, cuong@example.com, dung@example.com, huy@example.com, lan@example.com, minh@example.com | 123456 |

Dữ liệu mẫu: 8 đầu sách (33 cuốn), 7 độc giả, 5 yêu cầu đang chờ, 75.000 ₫ tiền phạt chưa thanh toán.
Sách của Trần Thị Bình (Clean Code) đang quá hạn 6 ngày để thử chức năng phí phạt.
Ngày mượn/hạn trả trong dữ liệu mẫu tính theo ngày import nên luôn có sách quá hạn để demo.

## Quy tắc nghiệp vụ (chỉnh trong `config/config.php`)

- `LOAN_DAYS = 14`: hạn trả mặc định kể từ ngày duyệt.
- `DAILY_RATE = 5000`: mức phạt mỗi ngày quá hạn.
- Khi **đánh dấu đã trả** một cuốn sách quá hạn, hệ thống tự tạo khoản phạt = số ngày quá hạn × mức phạt.
  Nếu quản trị viên đã bấm **Tạo phiếu phạt** trước đó (tab *Sách quá hạn*) và khoản phạt chưa nộp, số tiền được cập nhật theo số ngày quá hạn thực tế. Mỗi lượt mượn chỉ có tối đa một khoản phạt.

## Cấu trúc thư mục

```
config/      cấu hình kết nối CSDL và quy tắc (hạn mượn, mức phạt)
includes/    hàm dùng chung (CSRF, phiên, định dạng), bố cục trang, form dùng lại
auth/        đăng nhập, đăng ký, đăng xuất (quản trị và độc giả)
admin/       cổng quản trị: sách, thể loại, thành viên, yêu cầu mượn, trả sách & phạt, báo cáo
reader/      cổng độc giả: tìm sách, sách đang mượn, lịch sử đọc, tiền phạt, hồ sơ
assets/      CSS (Tailwind đã build), JavaScript, ảnh bìa sách (assets/img/covers/)
database/    thu_vien_so.sql
```

## Ảnh bìa sách

Ô "Ảnh bìa" nhận tên tệp nằm trong `assets/img/covers/` (ví dụ `nha-gia-kim.jpg`) hoặc một đường dẫn `https://...`.
Sách chưa có ảnh bìa hiển thị ô màu kèm chữ cái đầu của tên sách.

## Bảo mật đã áp dụng

Mật khẩu băm bằng `password_hash`; truy vấn dùng prepared statements; mọi thao tác ghi dùng POST kèm CSRF token (kể cả đăng nhập, đăng ký, đăng xuất); xuất HTML qua `htmlspecialchars`; phân quyền theo vai trò ở từng trang; giao dịch `FOR UPDATE` khi duyệt yêu cầu, trả sách, tạo phạt.
