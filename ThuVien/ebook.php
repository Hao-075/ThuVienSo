<?php

// Đọc / tải sách điện tử. Tệp nằm trong storage/ebooks (bị chặn truy cập trực tiếp),
// chỉ thành viên đã đăng nhập mới tải được qua trang này.

require_once __DIR__ . "/includes/functions.php";

$role = $_SESSION["role"] ?? "";
if (empty($_SESSION["user_id"]) || !in_array($role, ["admin", "reader"], true)) {
    flash("warning", "Vui lòng đăng nhập để đọc sách điện tử.");
    redirect("auth/reader_login.php");
}
$stmt = $conn->prepare("SELECT 1 FROM " . ($role === "admin" ? "admins" : "readers") . " WHERE id = :id");
$stmt->execute([":id" => $_SESSION["user_id"]]);
if (!$stmt->fetchColumn()) {
    $_SESSION = [];
    redirect("auth/reader_login.php");
}
if (!empty($_SESSION["must_change"])) {
    redirect($role . "/password.php");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $conn->prepare("SELECT title, ebook_file FROM books WHERE id = :id");
$stmt->execute([":id" => $id]);
$book = $id ? $stmt->fetch() : false;

$file = $book["ebook_file"] ?? "";
if (!$book || !preg_match('/^[a-f0-9]{24}\.pdf$/', (string)$file) || !is_file(EBOOK_DIR . "/" . $file)) {
    http_response_code(404);
    exit("Không tìm thấy sách điện tử.");
}

$path = EBOOK_DIR . "/" . $file;
$disposition = isset($_GET["dl"]) ? "attachment" : "inline";

header("Content-Type: application/pdf");
header("Content-Length: " . filesize($path));
header("Content-Disposition: $disposition; filename=\"ebook-$id.pdf\"; filename*=UTF-8''" . rawurlencode($book["title"]) . ".pdf");
header("X-Content-Type-Options: nosniff");
header("Cache-Control: private, no-store");

session_write_close();
readfile($path);
exit;
