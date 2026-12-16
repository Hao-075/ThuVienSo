-- Thu vien so - co so du lieu va du lieu mau
-- Import bang phpMyAdmin (tab Import) hoac: mysql -u root < thu_vien_so.sql

CREATE DATABASE IF NOT EXISTS thu_vien_so
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE thu_vien_so;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS password_requests;
DROP TABLE IF EXISTS fines;
DROP TABLE IF EXISTS borrow_records;
DROP TABLE IF EXISTS borrow_requests;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS readers;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE readers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    isbn VARCHAR(30) UNIQUE,
    total_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    available_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    cover_image VARCHAR(255),
    ebook_file VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE borrow_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reader_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_by INT UNSIGNED NULL,
    processed_at DATETIME NULL,
    reject_reason TEXT NULL,
    CONSTRAINT fk_requests_reader FOREIGN KEY (reader_id) REFERENCES readers(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_requests_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_requests_admin FOREIGN KEY (processed_by) REFERENCES admins(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE borrow_records (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    request_id INT UNSIGNED NOT NULL UNIQUE,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowing', 'returned') NOT NULL DEFAULT 'borrowing',
    CONSTRAINT fk_records_request FOREIGN KEY (request_id) REFERENCES borrow_requests(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE fines (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    borrow_record_id INT UNSIGNED NOT NULL UNIQUE,
    overdue_days INT UNSIGNED NOT NULL,
    daily_rate DECIMAL(12,2) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    status ENUM('unpaid', 'paid') NOT NULL DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fines_record FOREIGN KEY (borrow_record_id) REFERENCES borrow_records(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE password_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reader_id INT UNSIGNED NOT NULL,
    status ENUM('pending', 'done') NOT NULL DEFAULT 'pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_by INT UNSIGNED NULL,
    processed_at DATETIME NULL,
    CONSTRAINT fk_pwreq_reader FOREIGN KEY (reader_id) REFERENCES readers(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pwreq_admin FOREIGN KEY (processed_by) REFERENCES admins(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_email (email, attempted_at),
    INDEX idx_login_ip (ip, attempted_at)
) ENGINE=InnoDB;

-- ========== DU LIEU MAU ==========
-- Quan tri vien: admin@thuvien.vn / admin123
INSERT INTO admins (username, email, password_hash) VALUES
('quantri', 'admin@thuvien.vn', '$2y$10$S4SwDI3e4DJnz1BTY0JoUOBFDIBrMoWTtFheM2G5et3H9m9OEW8zW');

-- Doc gia (mat khau chung: 123456)
INSERT INTO readers (full_name, email, phone, password_hash, created_at) VALUES
('Nguyễn Văn An',   'an@example.com',    '0901234501', '$2y$10$hbmUxjUEFeqESErBA3F/5O1Y5kFbB4feeZ9183TQDJk4LeP6YDCku', DATE_SUB(NOW(), INTERVAL 60 DAY)),
('Trần Thị Bình',   'binh@example.com',  '0901234502', '$2y$10$hbmUxjUEFeqESErBA3F/5O1Y5kFbB4feeZ9183TQDJk4LeP6YDCku', DATE_SUB(NOW(), INTERVAL 50 DAY)),
('Lê Minh Cường',   'cuong@example.com', '0901234503', '$2y$10$hbmUxjUEFeqESErBA3F/5O1Y5kFbB4feeZ9183TQDJk4LeP6YDCku', DATE_SUB(NOW(), INTERVAL 45 DAY)),
('Phạm Thu Dung',   'dung@example.com',  '0901234504', '$2y$10$hbmUxjUEFeqESErBA3F/5O1Y5kFbB4feeZ9183TQDJk4LeP6YDCku', DATE_SUB(NOW(), INTERVAL 40 DAY)),
('Hoàng Gia Huy',   'huy@example.com',   '0901234505', '$2y$10$hbmUxjUEFeqESErBA3F/5O1Y5kFbB4feeZ9183TQDJk4LeP6YDCku', DATE_SUB(NOW(), INTERVAL 30 DAY)),
('Võ Thanh Lan',    'lan@example.com',   '0901234506', '$2y$10$hbmUxjUEFeqESErBA3F/5O1Y5kFbB4feeZ9183TQDJk4LeP6YDCku', DATE_SUB(NOW(), INTERVAL 20 DAY)),
('Đặng Quốc Minh',  'minh@example.com',  '0901234507', '$2y$10$hbmUxjUEFeqESErBA3F/5O1Y5kFbB4feeZ9183TQDJk4LeP6YDCku', DATE_SUB(NOW(), INTERVAL 10 DAY));

INSERT INTO categories (name) VALUES
('Văn học'), ('Kỹ năng sống'), ('Khoa học'), ('Công nghệ thông tin'), ('Thiếu nhi');

-- 8 dau sach, tong 33 cuon (available = total - so cuon dang cho muon)
INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image) VALUES
('Nhà giả kim',                        'Paulo Coelho',        1, '978-0-00-000001-1', 5, 5, NULL),
('Đắc nhân tâm',                       'Dale Carnegie',       2, '978-0-00-000002-2', 5, 4, NULL),
('Sapiens: Lược sử loài người',        'Yuval Noah Harari',   3, '978-0-00-000003-3', 4, 4, NULL),
('Clean Code',                         'Robert C. Martin',    4, '978-0-00-000004-4', 4, 3, NULL),
('Dế Mèn phiêu lưu ký',                'Tô Hoài',             5, '978-0-00-000005-5', 4, 4, NULL),
('Lược sử thời gian',                  'Stephen Hawking',     3, '978-0-00-000006-6', 3, 3, NULL),
('Tuổi trẻ đáng giá bao nhiêu',        'Rosie Nguyễn',        2, '978-0-00-000007-7', 4, 4, NULL),
('Cấu trúc dữ liệu và giải thuật',     'Nhiều tác giả',       4, '978-0-00-000008-8', 4, 3, NULL);

-- Yeu cau da duyet (id 1-7) -> tao ban ghi muon; yeu cau cho (id 8-12); bi tu choi (id 13)
INSERT INTO borrow_requests (reader_id, book_id, status, requested_at, processed_by, processed_at, reject_reason) VALUES
(1, 2, 'approved', DATE_SUB(NOW(), INTERVAL 5 DAY),  1, DATE_SUB(NOW(), INTERVAL 5 DAY),  NULL),
(2, 4, 'approved', DATE_SUB(NOW(), INTERVAL 20 DAY), 1, DATE_SUB(NOW(), INTERVAL 20 DAY), NULL),
(3, 3, 'approved', DATE_SUB(NOW(), INTERVAL 40 DAY), 1, DATE_SUB(NOW(), INTERVAL 40 DAY), NULL),
(4, 5, 'approved', DATE_SUB(NOW(), INTERVAL 35 DAY), 1, DATE_SUB(NOW(), INTERVAL 35 DAY), NULL),
(6, 7, 'approved', DATE_SUB(NOW(), INTERVAL 30 DAY), 1, DATE_SUB(NOW(), INTERVAL 30 DAY), NULL),
(7, 8, 'approved', DATE_SUB(NOW(), INTERVAL 3 DAY),  1, DATE_SUB(NOW(), INTERVAL 3 DAY),  NULL),
(5, 6, 'approved', DATE_SUB(NOW(), INTERVAL 50 DAY), 1, DATE_SUB(NOW(), INTERVAL 50 DAY), NULL),
(1, 1, 'pending',  DATE_SUB(NOW(), INTERVAL 2 DAY),  NULL, NULL, NULL),
(2, 3, 'pending',  DATE_SUB(NOW(), INTERVAL 2 DAY),  NULL, NULL, NULL),
(3, 4, 'pending',  DATE_SUB(NOW(), INTERVAL 1 DAY),  NULL, NULL, NULL),
(4, 2, 'pending',  DATE_SUB(NOW(), INTERVAL 1 DAY),  NULL, NULL, NULL),
(5, 6, 'pending',  NOW(),                            NULL, NULL, NULL),
(7, 1, 'rejected', DATE_SUB(NOW(), INTERVAL 15 DAY), 1, DATE_SUB(NOW(), INTERVAL 14 DAY), 'Sách đang được giữ cho lớp học phần.');

INSERT INTO borrow_records (request_id, borrow_date, due_date, return_date, status) VALUES
(1, DATE_SUB(CURDATE(), INTERVAL 5 DAY),  DATE_ADD(CURDATE(), INTERVAL 9 DAY),   NULL, 'borrowing'),
(2, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 6 DAY),   NULL, 'borrowing'),
(3, DATE_SUB(CURDATE(), INTERVAL 40 DAY), DATE_SUB(CURDATE(), INTERVAL 26 DAY),  DATE_SUB(CURDATE(), INTERVAL 17 DAY), 'returned'),
(4, DATE_SUB(CURDATE(), INTERVAL 35 DAY), DATE_SUB(CURDATE(), INTERVAL 21 DAY),  DATE_SUB(CURDATE(), INTERVAL 15 DAY), 'returned'),
(5, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 16 DAY),  DATE_SUB(CURDATE(), INTERVAL 20 DAY), 'returned'),
(6, DATE_SUB(CURDATE(), INTERVAL 3 DAY),  DATE_ADD(CURDATE(), INTERVAL 11 DAY),  NULL, 'borrowing'),
(7, DATE_SUB(CURDATE(), INTERVAL 50 DAY), DATE_SUB(CURDATE(), INTERVAL 36 DAY),  DATE_SUB(CURDATE(), INTERVAL 34 DAY), 'returned');

-- Muc phat 5.000 d/ngay: 9 ngay = 45.000 (chua nop), 6 ngay = 30.000 (chua nop), 2 ngay = 10.000 (da nop)
INSERT INTO fines (borrow_record_id, overdue_days, daily_rate, amount, status, created_at) VALUES
(3, 9, 5000, 45000, 'unpaid', DATE_SUB(NOW(), INTERVAL 17 DAY)),
(4, 6, 5000, 30000, 'unpaid', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(7, 2, 5000, 10000, 'paid',   DATE_SUB(NOW(), INTERVAL 34 DAY));
