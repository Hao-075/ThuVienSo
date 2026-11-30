<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("admin");
require_post("borrow_requests.php");

$requestId = filter_input(INPUT_POST, "request_id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";
$reason = trim($_POST["reject_reason"] ?? "");

if (!$requestId || !in_array($action, ["approve", "reject"], true)) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect("borrow_requests.php");
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("SELECT id, reader_id, book_id, status FROM borrow_requests WHERE id = :id FOR UPDATE");
    $stmt->execute([":id" => $requestId]);
    $request = $stmt->fetch();

    if (!$request || $request["status"] !== "pending") {
        $conn->rollBack();
        flash("warning", "Yêu cầu này đã được xử lý trước đó.");
        redirect("borrow_requests.php");
    }

    if ($action === "reject") {
        $stmt = $conn->prepare("
            UPDATE borrow_requests
            SET status = 'rejected', processed_by = :admin, processed_at = NOW(), reject_reason = :reason
            WHERE id = :id
        ");
        $stmt->execute([":admin" => $_SESSION["user_id"], ":reason" => $reason !== "" ? $reason : null, ":id" => $requestId]);
        $conn->commit();
        flash("success", "Yêu cầu đã bị từ chối.");
        redirect("borrow_requests.php");
    }

    $restriction = reader_restriction($conn, (int)$request["reader_id"]);
    if ($restriction !== null) {
        $conn->rollBack();
        flash("error", "Không thể duyệt: độc giả đang bị hạn chế mượn (còn sách quá hạn hoặc khoản phạt chưa nộp). Hãy từ chối yêu cầu hoặc chờ độc giả xử lý.");
        redirect("borrow_requests.php");
    }

    $stmt = $conn->prepare("SELECT available_quantity FROM books WHERE id = :id FOR UPDATE");
    $stmt->execute([":id" => $request["book_id"]]);
    $book = $stmt->fetch();

    if (!$book || (int)$book["available_quantity"] <= 0) {
        $conn->rollBack();
        flash("error", "Sách đã hết, không thể duyệt yêu cầu này.");
        redirect("borrow_requests.php");
    }

    $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = :id")
         ->execute([":id" => $request["book_id"]]);

    $conn->prepare("UPDATE borrow_requests SET status = 'approved', processed_by = :admin, processed_at = NOW() WHERE id = :id")
         ->execute([":admin" => $_SESSION["user_id"], ":id" => $requestId]);

    $conn->prepare("
        INSERT INTO borrow_records (request_id, borrow_date, due_date, status)
        VALUES (:id, CURDATE(), DATE_ADD(CURDATE(), INTERVAL " . (int)LOAN_DAYS . " DAY), 'borrowing')
    ")->execute([":id" => $requestId]);

    $conn->commit();
    flash("success", "Đã duyệt yêu cầu. Hạn trả sau " . LOAN_DAYS . " ngày.");
} catch (PDOException $ex) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    flash("error", "Đã xảy ra lỗi khi xử lý yêu cầu.");
}
redirect("borrow_requests.php");
