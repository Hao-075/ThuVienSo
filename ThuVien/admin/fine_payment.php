<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("admin");
require_post("fines.php");

$fineId = filter_input(INPUT_POST, "fine_id", FILTER_VALIDATE_INT);
if (!$fineId) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect("fines.php");
}

$stmt = $conn->prepare("UPDATE fines SET status = 'paid' WHERE id = :id AND status = 'unpaid'");
$stmt->execute([":id" => $fineId]);

if ($stmt->rowCount() === 1) {
    flash("success", "Đã xác nhận thanh toán khoản phạt.");
} else {
    flash("warning", "Khoản phạt không tồn tại hoặc đã được thanh toán.");
}
redirect("fines.php");
