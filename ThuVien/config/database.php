<?php

// Thông số kết nối: ưu tiên biến môi trường (DB_HOST, DB_NAME, DB_USER, DB_PASS),
// sau đó tệp config/local.php (không đưa lên git). Xem config/local.php.example.
$db = [
    "host" => getenv("DB_HOST") ?: "localhost",
    "name" => getenv("DB_NAME") ?: "thu_vien_so",
    "user" => getenv("DB_USER") ?: "root",
    "pass" => getenv("DB_PASS") !== false ? getenv("DB_PASS") : "",
];
if (is_file(__DIR__ . "/local.php")) {
    $override = require __DIR__ . "/local.php";
    if (is_array($override)) {
        $db = array_merge($db, $override);
    }
}

try {
    $conn = new PDO(
        "mysql:host={$db["host"]};dbname={$db["name"]};charset=utf8mb4",
        $db["user"],
        $db["pass"],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die("Không thể kết nối cơ sở dữ liệu. Hãy kiểm tra MySQL đã chạy, đã import database/thu_vien_so.sql và thông số trong config/database.php (hoặc config/local.php).");
}
unset($db, $override);
