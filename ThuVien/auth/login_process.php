<?php

require_once __DIR__ . "/../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("../index.php");
}

$role = $_POST["role"] ?? "";
if (!in_array($role, ["admin", "reader"], true)) {
    redirect("../index.php");
}

$loginPage = $role === "admin" ? "admin_login.php" : "reader_login.php";

if (!csrf_valid()) {
    flash("error", "Yêu cầu không hợp lệ. Vui lòng thử lại.");
    redirect($loginPage);
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {
    $_SESSION["old"] = ["email" => $email];
    flash("error", "Vui lòng nhập đầy đủ thông tin đăng nhập");
    redirect($loginPage);
}

if (login_locked($conn, $email)) {
    $_SESSION["old"] = ["email" => $email];
    flash("error", "Đăng nhập sai quá nhiều lần. Vui lòng thử lại sau " . LOGIN_LOCK_MINUTES . " phút.");
    redirect($loginPage);
}

if ($role === "admin") {
    $stmt = $conn->prepare("SELECT id, email, password_hash, must_change_password, username AS display_name FROM admins WHERE email = :email");
} else {
    $stmt = $conn->prepare("SELECT id, email, password_hash, must_change_password, full_name AS display_name FROM readers WHERE email = :email");
}
$stmt->execute([":email" => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user["password_hash"])) {
    login_failed($conn, $email);
    $_SESSION["old"] = ["email" => $email];
    flash("error", "Email hoặc mật khẩu không đúng");
    redirect($loginPage);
}

login_cleared($conn, $email);

// Mật khẩu mẫu trong tài liệu (admin123 / 123456) bị coi là không an toàn: bắt buộc đổi ngay lần đầu
$knownDefault = in_array($password, ["admin123", "123456"], true);

session_regenerate_id(true);
$_SESSION["user_id"] = (int)$user["id"];
$_SESSION["email"] = $user["email"];
$_SESSION["name"] = $user["display_name"];
$_SESSION["role"] = $role;
$_SESSION["must_change"] = $knownDefault || (int)$user["must_change_password"] === 1;

redirect("../" . $role . "/" . (!empty($_SESSION["must_change"]) ? "password.php" : "dashboard.php"));
