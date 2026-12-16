-- Nang cap CSDL da import tu ban cu len ban moi (chay MOT LAN, khong mat du lieu).
-- phpMyAdmin: chon CSDL thu_vien_so -> tab Import -> chon file nay.
USE thu_vien_so;

ALTER TABLE admins  ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER password_hash;
ALTER TABLE readers ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER password_hash;
ALTER TABLE books   ADD COLUMN ebook_file VARCHAR(255) NULL AFTER cover_image;

CREATE TABLE IF NOT EXISTS password_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reader_id INT UNSIGNED NOT NULL,
    status ENUM('pending', 'done') NOT NULL DEFAULT 'pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_by INT UNSIGNED NULL,
    processed_at DATETIME NULL,
    CONSTRAINT fk_pwreq_reader FOREIGN KEY (reader_id) REFERENCES readers(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pwreq_admin FOREIGN KEY (processed_by) REFERENCES admins(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_email (email, attempted_at),
    INDEX idx_login_ip (ip, attempted_at)
) ENGINE=InnoDB;
