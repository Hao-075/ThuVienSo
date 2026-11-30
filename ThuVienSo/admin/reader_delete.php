<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("admin");
require_post("readers.php");

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect("readers.php");
}

$check = $conn->prepare("SELECT id FROM borrow_requests WHERE reader_id = :id LIMIT 1");
$check->execute([":id" => $id]);
if ($check->fetch()) {
    flash("error", "Không thể xóa độc giả đã có lịch sử mượn sách.");
    redirect("readers.php");
}

try {
    $stmt = $conn->prepare("DELETE FROM readers WHERE id = :id");
    $stmt->execute([":id" => $id]);
    flash($stmt->rowCount() > 0 ? "success" : "error", $stmt->rowCount() > 0 ? "Đã xóa độc giả." : "Không tìm thấy độc giả.");
} catch (PDOException $ex) {
    flash("error", "Đã xảy ra lỗi khi xóa độc giả.");
}
redirect("readers.php");
