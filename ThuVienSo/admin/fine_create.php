<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("admin");
require_post("borrow_records.php?tab=overdue");

$back = "borrow_records.php?tab=overdue";
$recordId = filter_input(INPUT_POST, "record_id", FILTER_VALIDATE_INT);
if (!$recordId) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect($back);
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("SELECT id, status, DATEDIFF(CURDATE(), due_date) AS overdue_days FROM borrow_records WHERE id = :id FOR UPDATE");
    $stmt->execute([":id" => $recordId]);
    $record = $stmt->fetch();

    if (!$record || $record["status"] !== "borrowing" || (int)$record["overdue_days"] <= 0) {
        $conn->rollBack();
        flash("warning", "Sách chưa quá hạn hoặc đã được trả.");
        redirect($back);
    }

    $stmt = $conn->prepare("SELECT id FROM fines WHERE borrow_record_id = :id");
    $stmt->execute([":id" => $recordId]);
    if ($stmt->fetch()) {
        $conn->rollBack();
        flash("warning", "Bản ghi mượn này đã có khoản phạt.");
        redirect($back);
    }

    $days = (int)$record["overdue_days"];
    $amount = $days * DAILY_RATE;
    $conn->prepare("
        INSERT INTO fines (borrow_record_id, overdue_days, daily_rate, amount, status)
        VALUES (:id, :days, :rate, :amount, 'unpaid')
    ")->execute([":id" => $recordId, ":days" => $days, ":rate" => DAILY_RATE, ":amount" => $amount]);

    $conn->commit();
    flash("success", "Đã tạo khoản phạt " . money($amount) . " thành công.");
} catch (Throwable $ex) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    flash("error", "Đã xảy ra lỗi khi tạo khoản phạt.");
}
redirect($back);
