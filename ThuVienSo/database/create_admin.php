<?php

// Tạo tài khoản quản trị đầu tiên (hoặc thêm admin) bằng dòng lệnh:
//     php database/create_admin.php
// Chỉ chạy được từ CLI, không truy cập được qua trình duyệt.

if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Chỉ chạy bằng dòng lệnh.");
}

require_once __DIR__ . "/../config/database.php";

function ask(string $label, bool $hidden = false): string
{
    echo $label . ": ";
    if ($hidden && DIRECTORY_SEPARATOR === "/") {
        system("stty -echo");
        $value = trim((string)fgets(STDIN));
        system("stty echo");
        echo "\n";
        return $value;
    }
    return trim((string)fgets(STDIN));
}

$username = ask("Tên đăng nhập");
$email = ask("Email");
$password = ask("Mật khẩu (tối thiểu 8 ký tự)", true);

if ($username === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    exit("Thông tin không hợp lệ (email đúng định dạng, mật khẩu >= 8 ký tự).\n");
}

try {
    $conn->prepare("INSERT INTO admins (username, email, password_hash) VALUES (:u, :e, :h)")
         ->execute([":u" => $username, ":e" => $email, ":h" => password_hash($password, PASSWORD_DEFAULT)]);
    echo "Đã tạo quản trị viên $email.\n";
} catch (PDOException $ex) {
    echo "Không tạo được (tên đăng nhập hoặc email đã tồn tại?).\n";
}
