<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("admin");

$tab = ($_POST["tab"] ?? "") === "overdue" ? "overdue" : "borrowing";
$back = "borrow_records.php?tab=" . $tab;
require_post($back);

$recordId = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$recordId) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect($back);
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("
        SELECT br.id, br.status, req.book_id, DATEDIFF(CURDATE(), br.due_date) AS overdue_days
        FROM borrow_records br
        JOIN borrow_requests req ON br.request_id = req.id
        WHERE br.id = :id
        FOR UPDATE
    ");
    $stmt->execute([":id" => $recordId]);
    $record = $stmt->fetch();

    if (!$record || $record["status"] !== "borrowing") {
        $conn->rollBack();
        flash("warning", "Bản ghi này đã được trả trước đó.");
        redirect($back);
    }

    $conn->prepare("SELECT id FROM books WHERE id = :id FOR UPDATE")->execute([":id" => $record["book_id"]]);

    $fineMessage = "";
    $days = (int)$record["overdue_days"];

    if ($days > 0) {
        $amount = $days * DAILY_RATE;

        $stmt = $conn->prepare("SELECT id, status FROM fines WHERE borrow_record_id = :id FOR UPDATE");
        $stmt->execute([":id" => $recordId]);
        $fine = $stmt->fetch();

        if (!$fine) {
            $conn->prepare("
                INSERT INTO fines (borrow_record_id, overdue_days, daily_rate, amount, status)
                VALUES (:id, :days, :rate, :amount, 'unpaid')
            ")->execute([":id" => $recordId, ":days" => $days, ":rate" => DAILY_RATE, ":amount" => $amount]);
        } elseif ($fine["status"] === "unpaid") {
            $conn->prepare("UPDATE fines SET overdue_days = :days, daily_rate = :rate, amount = :amount WHERE id = :id")
                 ->execute([":days" => $days, ":rate" => DAILY_RATE, ":amount" => $amount, ":id" => $fine["id"]]);
        }
        $fineMessage = " Khoản phạt " . money($amount) . " (" . $days . " ngày) đã được ghi nhận.";
    }

    $stmt = $conn->prepare("UPDATE borrow_records SET status = 'returned', return_date = CURDATE() WHERE id = :id AND status = 'borrowing'");
    $stmt->execute([":id" => $recordId]);
    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("Không thể cập nhật trạng thái trả sách.");
    }

    $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = :id")
         ->execute([":id" => $record["book_id"]]);

    $conn->commit();
    flash("success", "Đã đánh dấu sách là đã trả." . $fineMessage);
} catch (Throwable $ex) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    flash("error", "Đã xảy ra lỗi khi xử lý trả sách.");
}
redirect($back);
