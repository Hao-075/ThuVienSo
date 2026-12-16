<?php

require_once __DIR__ . "/../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("reader_forgot.php");
}
if (!csrf_valid()) {
    flash("error", "Yêu cầu không hợp lệ. Vui lòng thử lại.");
    redirect("reader_forgot.php");
}

$email = trim($_POST["email"] ?? "");
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash("error", "Email không hợp lệ");
    redirect("reader_forgot.php");
}

// Luôn trả lời giống nhau để không lộ email nào đã đăng ký
$stmt = $conn->prepare("SELECT id FROM readers WHERE email = :e");
$stmt->execute([":e" => $email]);
$reader = $stmt->fetch();
if ($reader) {
    $stmt = $conn->prepare("SELECT id FROM password_requests WHERE reader_id = :r AND status = 'pending' LIMIT 1");
    $stmt->execute([":r" => $reader["id"]]);
    if (!$stmt->fetch()) {
        $conn->prepare("INSERT INTO password_requests (reader_id) VALUES (:r)")->execute([":r" => $reader["id"]]);
    }
}

flash("success", "Nếu email đã đăng ký, yêu cầu cấp lại mật khẩu đã được gửi tới thủ thư. Vui lòng liên hệ thư viện để nhận mật khẩu tạm.");
redirect("reader_login.php");
