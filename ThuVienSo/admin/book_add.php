<?php

require_once __DIR__ . "/../includes/layout.php";
require_once __DIR__ . "/../includes/book_form.php";
require_role("admin");

$categories = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$book = ["title" => "", "author" => "", "category_id" => 0, "isbn" => "", "total_quantity" => 1, "cover_image" => ""];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_valid()) {
        $error = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } else {
        $book = read_book_input();
        $qty = filter_var($book["total_quantity"], FILTER_VALIDATE_INT);

        if ($book["title"] === "" || $book["author"] === "" || $qty === false || $qty < 1) {
            $error = "Vui lòng nhập đầy đủ tên sách, tác giả và số lượng (tối thiểu 1).";
        } elseif (!category_exists($conn, $book["category_id"])) {
            $error = "Thể loại không hợp lệ.";
        } else {
            try {
                $stmt = $conn->prepare("
                    INSERT INTO books (title, author, category_id, isbn, total_quantity, available_quantity, cover_image)
                    VALUES (:title, :author, :category_id, :isbn, :qty, :qty2, :cover)
                ");
                $stmt->execute([
                    ":title" => $book["title"],
                    ":author" => $book["author"],
                    ":category_id" => $book["category_id"],
                    ":isbn" => $book["isbn"] !== "" ? $book["isbn"] : null,
                    ":qty" => $qty,
                    ":qty2" => $qty,
                    ":cover" => $book["cover_image"] !== "" ? $book["cover_image"] : null,
                ]);
                flash("success", "Thêm sách thành công!");
                redirect("books.php");
            } catch (PDOException $ex) {
                $error = $ex->getCode() === "23000" ? "Mã ISBN này đã tồn tại." : "Đã xảy ra lỗi khi lưu sách.";
            }
        }
    }
}

page_start("Thêm sách", "admin", "books");
?>
<h1 class="mb-6 text-2xl font-bold text-slate-900">Thêm sách</h1>
<?php book_form($book, $categories, "book_add.php", "Lưu sách", $error, 1); ?>
<?php page_end(); ?>
