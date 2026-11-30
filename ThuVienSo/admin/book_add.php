<?php

require_once __DIR__ . "/../includes/layout.php";
require_once __DIR__ . "/../includes/book_form.php";
require_role("admin");

$categories = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$book = ["title" => "", "author" => "", "category_id" => 0, "isbn" => "", "total_quantity" => 1, "cover_image" => "", "ebook_file" => null];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (upload_overflow()) {
        $error = "Tệp tải lên quá lớn so với giới hạn của máy chủ (post_max_size / upload_max_filesize trong php.ini).";
    } elseif (!csrf_valid()) {
        $error = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } else {
        $book = array_merge($book, read_book_input());
        $qty = filter_var($book["total_quantity"], FILTER_VALIDATE_INT);
        [$coverPrep, $ebookPrep, $uploadError] = book_uploads_prepare();
        $hasEbook = $ebookPrep["status"] === "ok";

        if ($book["title"] === "" || $book["author"] === "" || $qty === false) {
            $error = "Vui lòng nhập đầy đủ tên sách, tác giả và số lượng.";
        } elseif ($qty < ($hasEbook ? 0 : 1)) {
            $error = "Số lượng tối thiểu là 1 (hoặc 0 nếu sách chỉ có bản điện tử và đã chọn tệp PDF).";
        } elseif ($uploadError !== "") {
            $error = $uploadError;
        } elseif (!category_exists($conn, $book["category_id"])) {
            $error = "Thể loại không hợp lệ.";
        } else {
            $newCover = upload_store($coverPrep, COVER_DIR);
            $newEbook = upload_store($ebookPrep, EBOOK_DIR);

            if (($coverPrep["status"] === "ok" && !$newCover) || ($hasEbook && !$newEbook)) {
                delete_stored(COVER_DIR, $newCover);
                delete_stored(EBOOK_DIR, $newEbook);
                $error = "Không lưu được tệp tải lên. Hãy kiểm tra quyền ghi của thư mục assets/img/covers và storage/ebooks.";
            } else {
                try {
                    $cover = $newCover ?? ($book["cover_image"] !== "" ? $book["cover_image"] : null);
                    $stmt = $conn->prepare("
                        INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image, ebook_file)
                        VALUES (:title, :author, :category_id, :isbn, :qty, :qty2, :cover, :ebook)
                    ");
                    $stmt->execute([
                        ":title" => $book["title"],
                        ":author" => $book["author"],
                        ":category_id" => $book["category_id"],
                        ":isbn" => $book["isbn"] !== "" ? $book["isbn"] : null,
                        ":qty" => $qty,
                        ":qty2" => $qty,
                        ":cover" => $cover,
                        ":ebook" => $newEbook,
                    ]);
                    flash("success", "Thêm sách thành công!");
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

page_start("Thêm sách", "admin", "books");
?>
<h1 class="mb-6 text-xl font-semibold text-[#2f5f93]">Thêm sách</h1>
<?php book_form($book, $categories, "book_add.php", "Lưu sách", $error, 0); ?>
<?php page_end(); ?>
