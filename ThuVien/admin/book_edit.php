<?php

require_once __DIR__ . "/../includes/layout.php";
require_once __DIR__ . "/../includes/book_form.php";
require_role("admin");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id) {
    redirect("books.php");
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute([":id" => $id]);
$book = $stmt->fetch();
if (!$book) {
    flash("error", "Không tìm thấy sách.");
    redirect("books.php");
}
$oldCover = $book["cover_image"];
$oldEbook = $book["ebook_file"];

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM borrow_records br
    JOIN borrow_requests req ON br.request_id = req.id
    WHERE req.book_id = :id AND br.status = 'borrowing'
");
$stmt->execute([":id" => $id]);
$borrowed = (int)$stmt->fetchColumn();

$categories = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (upload_overflow()) {
        $error = "Tệp tải lên quá lớn so với giới hạn của máy chủ (post_max_size / upload_max_filesize trong php.ini).";
    } elseif (!csrf_valid()) {
        $error = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } else {
        $input = read_book_input();
        $qty = filter_var($input["total_quantity"], FILTER_VALIDATE_INT);
        $book = array_merge($book, $input);
        [$coverPrep, $ebookPrep, $uploadError] = book_uploads_prepare();

        $removeEbook = isset($_POST["remove_ebook"]);
        $hasEbookAfter = $ebookPrep["status"] === "ok" || ($oldEbook && !$removeEbook);
        $minQty = max($hasEbookAfter ? 0 : 1, $borrowed);

        if ($input["title"] === "" || $input["author"] === "" || $qty === false || $qty < $minQty) {
            $error = "Vui lòng nhập đầy đủ thông tin. Số lượng tối thiểu là $minQty"
                . ($borrowed > 0 ? " (đang có $borrowed cuốn được mượn)." : ($minQty === 1 ? " (sách không có bản điện tử)." : "."));
        } elseif ($uploadError !== "") {
            $error = $uploadError;
        } elseif (!category_exists($conn, $input["category_id"])) {
            $error = "Thể loại không hợp lệ.";
        } else {
            $newCover = upload_store($coverPrep, COVER_DIR);
            $newEbook = upload_store($ebookPrep, EBOOK_DIR);

            if (($coverPrep["status"] === "ok" && !$newCover) || ($ebookPrep["status"] === "ok" && !$newEbook)) {
                delete_stored(COVER_DIR, $newCover);
                delete_stored(EBOOK_DIR, $newEbook);
                $error = "Không lưu được tệp tải lên. Hãy kiểm tra quyền ghi của thư mục assets/img/covers và storage/ebooks.";
            } else {
                $cover = $newCover ?? ($input["cover_image"] !== "" ? $input["cover_image"] : null);
                $ebook = $newEbook ?? ($removeEbook ? null : $oldEbook);
                try {
                    $stmt = $conn->prepare("
                        UPDATE books SET title = :title, author = :author, category_id = :category_id, isbn = :isbn,
                            total_quantity = :qty, available_quantity = :avail, cover_image = :cover, ebook_file = :ebook
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        ":title" => $input["title"],
                        ":author" => $input["author"],
                        ":category_id" => $input["category_id"],
                        ":isbn" => $input["isbn"] !== "" ? $input["isbn"] : null,
                        ":qty" => $qty,
                        ":avail" => $qty - $borrowed,
                        ":cover" => $cover,
                        ":ebook" => $ebook,
                        ":id" => $id,
                    ]);
                    // Dọn tệp cũ đã bị thay thế / gỡ
                    if ($cover !== $oldCover) {
                        delete_stored(COVER_DIR, $oldCover);
                    }
                    if ($ebook !== $oldEbook) {
                        delete_stored(EBOOK_DIR, $oldEbook);
                    }
                    flash("success", "Cập nhật sách thành công!");
                    redirect("books.php");
                } catch (PDOException $ex) {
                    delete_stored(COVER_DIR, $newCover);
                    delete_stored(EBOOK_DIR, $newEbook);
                    $error = $ex->getCode() === "23000" ? "Mã ISBN này đã tồn tại." : "Đã xảy ra lỗi khi lưu sách.";
                }
            }
        }
    }
}

page_start("Chỉnh sửa sách", "admin", "books");
?>
<h1 class="mb-6 text-xl font-semibold text-[#2f5f93]">Chỉnh sửa sách</h1>
<?php book_form($book, $categories, "book_edit.php?id=" . $id, "Lưu thay đổi", $error, $borrowed); ?>
<?php page_end(); ?>
