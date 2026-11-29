<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("reader");
require_post("catalog.php");

$bookId = filter_input(INPUT_POST, "book_id", FILTER_VALIDATE_INT);
if (!$bookId) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect("catalog.php");
}

try {
    $stmt = $conn->prepare("SELECT available_quantity FROM books WHERE id = :id");
    $stmt->execute([":id" => $bookId]);
    $book = $stmt->fetch();

    if (!$book || (int)$book["available_quantity"] <= 0) {
        flash("warning", "Sách hiện không còn để mượn.");
        redirect("catalog.php");
    }

    $stmt = $conn->prepare("SELECT id FROM borrow_requests WHERE reader_id = :r AND book_id = :b AND status = 'pending' LIMIT 1");
    $stmt->execute([":r" => $_SESSION["user_id"], ":b" => $bookId]);
    if ($stmt->fetch()) {
        flash("warning", "Bạn đã yêu cầu mượn cuốn sách này rồi.");
        redirect("catalog.php");
    }

    $conn->prepare("INSERT INTO borrow_requests (reader_id, book_id, status) VALUES (:r, :b, 'pending')")
         ->execute([":r" => $_SESSION["user_id"], ":b" => $bookId]);

    flash("success", "Gửi yêu cầu mượn sách thành công!");
} catch (PDOException $ex) {
    flash("error", "Đã xảy ra lỗi khi gửi yêu cầu. Vui lòng thử lại.");
}
redirect("catalog.php");
