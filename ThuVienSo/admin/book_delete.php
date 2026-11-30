<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("admin");
require_post("books.php");

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect("books.php");
}

$check = $conn->prepare("SELECT id FROM borrow_requests WHERE book_id = :id LIMIT 1");
$check->execute([":id" => $id]);
if ($check->fetch()) {
    flash("error", "Không thể xóa sách đã có lịch sử mượn.");
    redirect("books.php");
}

try {
    $files = $conn->prepare("SELECT cover_image, ebook_file FROM books WHERE id = :id");
    $files->execute([":id" => $id]);
    $old = $files->fetch();

    $stmt = $conn->prepare("DELETE FROM books WHERE id = :id");
    $stmt->execute([":id" => $id]);
    if ($old && $stmt->rowCount() > 0) {
        delete_stored(COVER_DIR, $old["cover_image"]);
        delete_stored(EBOOK_DIR, $old["ebook_file"]);
    }
    flash($stmt->rowCount() > 0 ? "success" : "error", $stmt->rowCount() > 0 ? "Đã xóa sách." : "Không tìm thấy sách.");
} catch (PDOException $ex) {
    flash("error", "Đã xảy ra lỗi khi xóa sách.");
}
redirect("books.php");
