<?php

require_once __DIR__ . "/../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("../index.php");
}

// Đăng ký công khai CHỈ dành cho độc giả. Tài khoản quản trị do admin đã đăng nhập tạo (admin/admins.php).
if (($_POST["role"] ?? "") !== "reader") {
    redirect("../index.php");
}

$isAdmin = false;
$registerPage = "reader_register.php";
$loginPage = "reader_login.php";

if (!csrf_valid()) {
    flash("error", "Yêu cầu không hợp lệ. Vui lòng thử lại.");
    redirect($registerPage);
}

$name = trim($_POST[$isAdmin ? "username" : "full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirm = $_POST["password_confirm"] ?? "";

$_SESSION["old"] = [
    ($isAdmin ? "username" : "full_name") => $name,
    "email" => $email,
    "phone" => $phone,
];

function fail(string $message, string $page): void
{
    flash("error", $message);
    redirect($page);
}

if ($name === "" || $email === "" || $password === "" || $confirm === "") {
    fail("Vui lòng nhập đầy đủ thông tin", $registerPage);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fail("Email không hợp lệ", $registerPage);
}
if (strlen($password) < MIN_PASSWORD_LENGTH) {
    fail("Mật khẩu phải có ít nhất 8 ký tự", $registerPage);
}
if ($password !== $confirm) {
    fail("Mật khẩu xác nhận không khớp", $registerPage);
}
if (!$isAdmin && $phone !== "" && !preg_match("/^[0-9+\s().-]{8,20}$/", $phone)) {
    fail("Số điện thoại không hợp lệ", $registerPage);
}

$table = $isAdmin ? "admins" : "readers";
$check = $conn->prepare("SELECT id FROM $table WHERE email = :email");
$check->execute([":email" => $email]);
if ($check->fetch()) {
    fail("Email này đã được dùng cho một tài khoản khác", $registerPage);
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($isAdmin) {
        $stmt = $conn->prepare("INSERT INTO admins (username, email, password_hash) VALUES (:n, :e, :h)");
        $stmt->execute([":n" => $name, ":e" => $email, ":h" => $hash]);
    } else {
        $stmt = $conn->prepare("INSERT INTO readers (full_name, email, phone, password_hash) VALUES (:n, :e, :p, :h)");
        $stmt->execute([":n" => $name, ":e" => $email, ":p" => $phone !== "" ? $phone : null, ":h" => $hash]);
    }
} catch (PDOException $ex) {
    if ($ex->getCode() === "23000") {
        fail($isAdmin ? "Tên đăng nhập hoặc email đã được sử dụng" : "Email này đã được dùng cho một tài khoản khác", $registerPage);
    }
    fail($isAdmin ? "Đã xảy ra lỗi khi đăng ký. Vui lòng thử lại." : "Đăng ký thất bại. Vui lòng thử lại.", $registerPage);
}

unset($_SESSION["old"]);
flash("success", "Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.");
redirect($loginPage);
