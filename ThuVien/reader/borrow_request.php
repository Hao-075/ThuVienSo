<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("reader");

// Quay lại đúng trang danh mục (giữ từ khoá tìm kiếm và số trang)
$backParams = array_filter([
    "q" => trim($_POST["q"] ?? ""),
    "field" => $_POST["field"] ?? "",
    "page" => (int)($_POST["page"] ?? 0) > 1 ? (int)$_POST["page"] : "",
], fn($v) => $v !== "");
$back = "catalog.php" . ($backParams ? "?" . http_build_query($backParams) : "");

require_post($back);

$bookId = filter_input(INPUT_POST, "book_id", FILTER_VALIDATE_INT);
$uid = (int)$_SESSION["user_id"];
if (!$bookId) {
    flash("error", "Yêu cầu không hợp lệ.");
    redirect($back);
}

$deny = function (string $type, string $message) use ($conn, $back): void {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    flash($type, $message);
    redirect($back);
};

try {
    $conn->beginTransaction();
    // Khoá hàng độc giả để các yêu cầu cùng lúc của một người được xử lý lần lượt (không vượt giới hạn / không trùng)
    $conn->prepare("SELECT id FROM readers WHERE id = :id FOR UPDATE")->execute([":id" => $uid]);

    $stmt = $conn->prepare("SELECT available_quantity FROM books WHERE id = :id");
    $stmt->execute([":id" => $bookId]);
    $book = $stmt->fetch();
    if (!$book) {
        $deny("error", "Không tìm thấy sách.");
    }

    $restriction = reader_restriction($conn, $uid);
    if ($restriction !== null) {
        $deny("warning", $restriction);
    }

    $state = reader_book_states($conn, $uid)[$bookId] ?? null;
    if ($state === "pending") {
        $deny("warning", "Bạn đã yêu cầu mượn cuốn sách này rồi.");
    }
    if ($state === "borrowing") {
        $deny("warning", "Bạn đang mượn cuốn sách này, hãy trả sách trước khi mượn lại.");
    }

    if (reader_active_count($conn, $uid) >= MAX_ACTIVE_LOANS) {
        $deny("warning", "Bạn đã đạt giới hạn " . MAX_ACTIVE_LOANS . " sách (đang mượn + chờ duyệt). Hãy trả sách hoặc huỷ yêu cầu cũ.");
    }

    if ((int)$book["available_quantity"] <= 0) {
        $deny("warning", "Sách hiện không còn để mượn.");
    }

    $conn->prepare("INSERT INTO borrow_requests (reader_id, book_id, status) VALUES (:r, :b, 'pending')")
         ->execute([":r" => $uid, ":b" => $bookId]);
    $conn->commit();

    flash("success", "Gửi yêu cầu mượn sách thành công! Theo dõi tại mục \"Yêu cầu của tôi\".");
} catch (PDOException $ex) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    flash("error", "Đã xảy ra lỗi khi gửi yêu cầu. Vui lòng thử lại.");
}
redirect($back);
