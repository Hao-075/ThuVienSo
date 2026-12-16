<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("reader");
require_post("my_requests.php");

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$stmt = $conn->prepare("DELETE FROM borrow_requests WHERE id = :id AND reader_id = :r AND status = 'pending'");
$stmt->execute([":id" => $id, ":r" => $_SESSION["user_id"]]);

if ($id && $stmt->rowCount() === 1) {
    flash("success", "Đã huỷ yêu cầu mượn sách.");
} else {
    flash("warning", "Không thể huỷ: yêu cầu không tồn tại hoặc đã được xử lý.");
}
redirect("my_requests.php");
