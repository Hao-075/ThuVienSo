<?php

define("APP_NAME", "Thư viện số");
define("DAILY_RATE", 5000);
define("LOAN_DAYS", 14);

// Giới hạn mượn: tổng số sách đang mượn + yêu cầu đang chờ duyệt của mỗi độc giả
define("MAX_ACTIVE_LOANS", 5);

// Chống dò mật khẩu: khoá đăng nhập sau N lần sai trong M phút
define("LOGIN_MAX_ATTEMPTS", 5);
define("LOGIN_LOCK_MINUTES", 15);

// Phân trang
define("PER_PAGE", 10);

// Tệp tải lên (cần khớp upload_max_filesize / post_max_size trong php.ini)
define("EBOOK_MAX_MB", 20);
define("COVER_MAX_MB", 3);
define("COVER_DIR", dirname(__DIR__) . "/assets/img/covers");
define("EBOOK_DIR", dirname(__DIR__) . "/storage/ebooks");

// Độ dài mật khẩu tối thiểu
define("MIN_PASSWORD_LENGTH", 8);
