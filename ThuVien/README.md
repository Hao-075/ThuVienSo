# Thư viện số – Hệ thống quản lý thư viện trực tuyến (Nhóm 3)

PHP 7.4+ (khuyến nghị 8.x) + MySQL (PDO) + Tailwind CSS (đã build sẵn, không cần internet hay Node).

## Cài đặt demo (XAMPP / Laragon)

1. Giải nén thư mục `ThuVienSo` vào `htdocs` (XAMPP) hoặc `www` (Laragon).
2. Bật Apache và MySQL, mở phpMyAdmin → tab **Import** → chọn `database/thu_vien_so.sql` → **Go**.
   (File tự tạo CSDL `thu_vien_so`, các bảng và dữ liệu mẫu. Import lại bất kỳ lúc nào để đưa dữ liệu về ban đầu.)
3. Nếu MySQL có mật khẩu root, sửa `config/database.php` hoặc tạo `config/local.php` (xem `config/local.php.example`).
4. Mở http://localhost/ThuVienSo/

### Nâng cấp từ phiên bản cũ (giữ nguyên dữ liệu)

Import thêm `database/upgrade_v2.sql` **một lần** vào CSDL `thu_vien_so` (thêm cột/bảng mới). Chưa chạy file này thì trang quản trị sẽ báo lỗi.

## Tài khoản mẫu (chỉ để demo)

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | admin@thuvien.vn | admin123 |
| Độc giả | an@example.com, binh@example.com, cuong@example.com, dung@example.com, huy@example.com, lan@example.com, minh@example.com | 123456 |

Đăng nhập bằng mật khẩu mẫu (`admin123`, `123456`) sẽ **bị bắt buộc đổi mật khẩu ngay** trước khi dùng tiếp.

Dữ liệu mẫu: 8 đầu sách (33 cuốn), 7 độc giả, 5 yêu cầu đang chờ, 75.000 ₫ tiền phạt chưa thanh toán.
Sách của Trần Thị Bình (Clean Code) đang quá hạn 6 ngày để thử chức năng phí phạt.
Ngày mượn/hạn trả trong dữ liệu mẫu tính theo ngày import nên luôn có sách quá hạn để demo.
Lưu ý: độc giả Bình đang quá hạn và Cường, Dung còn phạt chưa nộp nên sẽ bị chặn mượn thêm (đúng quy tắc bên dưới).

## Triển khai thật (checklist)

1. Import `database/thu_vien_so_schema.sql` (chỉ cấu trúc, **không có tài khoản mẫu**), không import `thu_vien_so.sql`.
2. Tạo quản trị viên đầu tiên bằng dòng lệnh: `php database/create_admin.php`.
3. Tạo user MySQL riêng cho ứng dụng (không dùng `root` + mật khẩu rỗng) và khai báo trong `config/local.php` hoặc biến môi trường `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Dùng HTTPS (cookie phiên tự bật cờ `secure` khi chạy HTTPS; luôn có `HttpOnly` và `SameSite=Lax`).
5. Bảo đảm Apache cho phép `.htaccess` (`AllowOverride All`). Các tệp `.htaccess` đi kèm chặn truy cập trực tiếp `config/`, `includes/`, `database/`, `storage/` và chặn chạy mã trong thư mục ảnh bìa. Với Nginx cần cấu hình tương đương.
6. Nếu cho tải PDF lớn, tăng `upload_max_filesize` và `post_max_size` trong `php.ini` (mặc định XAMPP chỉ 2–8 MB; ứng dụng cho phép tối đa 20 MB mỗi PDF, chỉnh `EBOOK_MAX_MB` trong `config/config.php`).

## Quy tắc nghiệp vụ (chỉnh trong `config/config.php`)

- `LOAN_DAYS = 14`: hạn trả mặc định kể từ ngày duyệt.
- `DAILY_RATE = 5000`: mức phạt mỗi ngày quá hạn.
- `MAX_ACTIVE_LOANS = 5`: tối đa 5 sách mỗi độc giả (đang mượn + yêu cầu chờ duyệt).
- Độc giả **không thể gửi yêu cầu mượn** khi: đang có sách quá hạn, còn tiền phạt chưa nộp, đang mượn đúng cuốn đó, đã có yêu cầu chờ cho cuốn đó, hoặc đã chạm giới hạn. Quản trị viên cũng không duyệt được yêu cầu của độc giả đang bị hạn chế.
- Khi **đánh dấu đã trả** một cuốn sách quá hạn, hệ thống tự tạo khoản phạt = số ngày quá hạn × mức phạt.
  Nếu quản trị viên đã bấm **Tạo phiếu phạt** trước đó (tab *Sách quá hạn*) và khoản phạt chưa nộp, số tiền được cập nhật theo số ngày quá hạn thực tế. Mỗi lượt mượn chỉ có tối đa một khoản phạt.
- `LOGIN_MAX_ATTEMPTS = 5`, `LOGIN_LOCK_MINUTES = 15`: sai mật khẩu quá 5 lần với một email sẽ bị khoá 15 phút (có thêm giới hạn rộng hơn theo IP).
- `MIN_PASSWORD_LENGTH = 8`: độ dài mật khẩu tối thiểu.

## Tài khoản & mật khẩu

- **Không có đăng ký công khai cho quản trị viên.** Chỉ quản trị viên đã đăng nhập mới tạo được admin mới tại *Quản trị viên* (`admin/admins.php`); admin mới phải đổi mật khẩu ở lần đăng nhập đầu.
- Mọi người dùng có thể **đổi mật khẩu** (mục *Đổi mật khẩu* ở thanh bên).
- **Quên mật khẩu (độc giả):** gửi yêu cầu từ trang đăng nhập → quản trị viên vào *Yêu cầu mật khẩu*, xác minh danh tính rồi cấp mật khẩu tạm (hiện một lần) → độc giả phải đổi ngay khi đăng nhập. Hệ thống không gửi email nên không có liên kết đặt lại qua thư.
- **Quên mật khẩu (quản trị viên):** quản trị viên khác bấm *Cấp lại mật khẩu* tại *Quản trị viên*. Không thể xoá hoặc cấp lại mật khẩu cho chính mình; tài khoản bị xoá sẽ mất phiên đăng nhập ngay.

## Độc giả

- *Yêu cầu của tôi*: xem mọi yêu cầu mượn kèm trạng thái (chờ duyệt / đã duyệt – đang mượn / đã trả / bị từ chối **kèm lý do**), lọc theo trạng thái, huỷ yêu cầu đang chờ.
- *Tìm sách*: tìm kiếm trên toàn bộ danh mục phía máy chủ (tên, tác giả, thể loại) có phân trang; hiển thị rõ sách đang mượn / đã gửi yêu cầu.

## Sách điện tử và ảnh bìa

- Khi thêm/sửa sách, quản trị viên có thể **tải lên PDF** (tối đa 20 MB) và **ảnh bìa** (JPG/PNG/WebP, tối đa 3 MB), hoặc vẫn nhập URL ảnh như trước.
- Sách chỉ có bản điện tử: nhập số lượng bản in = `0` kèm tệp PDF.
- PDF lưu trong `storage/ebooks/` (bị chặn truy cập trực tiếp); độc giả/quản trị viên **đã đăng nhập** đọc trực tuyến hoặc tải về qua `ebook.php`. Khách chưa đăng nhập chỉ thấy nút đăng nhập.
- Tệp được kiểm tra loại thật (không chỉ đuôi tệp), đặt tên ngẫu nhiên, và tự dọn khi sách bị xoá/thay tệp.

## Cấu trúc thư mục

```
config/      cấu hình kết nối CSDL (config.php, database.php, local.php.example) và quy tắc nghiệp vụ
includes/    hàm dùng chung (CSRF, phiên, phân trang, tải tệp, quy tắc mượn), bố cục, form dùng lại
auth/        đăng nhập, đăng ký độc giả, quên mật khẩu, đăng xuất
admin/       sách, thể loại, thành viên, quản trị viên, yêu cầu mượn, trả sách & phạt, yêu cầu mật khẩu, báo cáo
reader/      tìm sách, yêu cầu của tôi, sách đang mượn, lịch sử, tiền phạt, hồ sơ, đổi mật khẩu
assets/      CSS (tailwind.css build sẵn + app.css bổ sung), JavaScript, ảnh bìa (assets/img/covers/)
storage/     tệp sách điện tử (không truy cập trực tiếp được)
database/    thu_vien_so.sql (demo), thu_vien_so_schema.sql (triển khai thật), upgrade_v2.sql, create_admin.php
ebook.php    đọc / tải sách điện tử (yêu cầu đăng nhập)
```

## Bảo mật đã áp dụng

Mật khẩu băm bằng `password_hash`; truy vấn dùng prepared statements; mọi thao tác ghi dùng POST kèm CSRF token (kể cả đăng nhập, đăng ký, đăng xuất); xuất HTML qua `htmlspecialchars`; phân quyền theo vai trò ở từng trang và kiểm tra tài khoản còn tồn tại ở mỗi yêu cầu; giao dịch `FOR UPDATE` khi duyệt, trả sách, tạo phạt, gửi yêu cầu mượn; giới hạn đăng nhập sai; cookie phiên `HttpOnly` + `SameSite`; tệp tải lên kiểm tra MIME thật và lưu tên ngẫu nhiên; `.htaccess` chặn thư mục nhạy cảm.

## Giao diện

Toàn bộ hệ thống dùng chung một bảng màu: navy `#2b3d5c` (nền, sidebar, tiêu đề bảng), coral `#e9524a` (điểm nhấn, nút chính), olive `#9db756` và xanh lá `#6ab04c` (nút hành động), xanh thép `#2f5f93` (tiêu đề). Font Open Sans tải từ Google Fonts (không có mạng sẽ dùng font hệ thống).
CSS build sẵn trong `assets/css/tailwind.css`; các thành phần mới nằm trong `assets/css/app.css` nên không cần cài Node.js.

## Trang chủ công khai

`index.php` là trang chủ cho khách: danh mục sách, tìm kiếm, lọc thể loại, hướng dẫn mượn sách. `book_detail.php` là trang chi tiết sách. Khách phải đăng nhập mới mượn hoặc đọc sách điện tử.
