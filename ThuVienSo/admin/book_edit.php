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
    if (!csrf_valid()) {
        $error = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } else {
        $input = read_book_input();
        $qty = filter_var($input["total_quantity"], FILTER_VALIDATE_INT);
        $book = array_merge($book, $input);

        if ($input["title"] === "" || $input["author"] === "" || $qty === false || $qty < max(1, $borrowed)) {
            $minQty = max(1, $borrowed);
            $error = "Vui lòng nhập đầy đủ thông tin. Số lượng tối thiểu là $minQty" . ($borrowed > 0 ? " (đang có $borrowed cuốn được mượn)." : ".");
        } elseif (!category_exists($conn, $input["category_id"])) {
            $error = "Thể loại không hợp lệ.";
        } else {
            try {
                $stmt = $conn->prepare("
                    UPDATE books SET title = :title, author = :author, category_id = :category_id, isbn = :isbn,
                        total_quantity = :qty, available_quantity = :avail, cover_image = :cover
                    WHERE id = :id
                ");
                $stmt->execute([
                    ":title" => $input["title"],
                    ":author" => $input["author"],
                    ":category_id" => $input["category_id"],
                    ":isbn" => $input["isbn"] !== "" ? $input["isbn"] : null,
                    ":qty" => $qty,
                    ":avail" => $qty - $borrowed,
                    ":cover" => $input["cover_image"] !== "" ? $input["cover_image"] : null,
                    ":id" => $id,
                ]);
                flash("success", "Cập nhật sách thành công!");
                redirect("books.php");
            } catch (PDOException $ex) {
                $error = $ex->getCode() === "23000" ? "Mã ISBN này đã tồn tại." : "Đã xảy ra lỗi khi lưu sách.";
            }
        }
    }
}

page_start("Chỉnh sửa sách", "admin", "books");
?>
<h1 class="mb-6 text-2xl font-bold text-slate-900">Chỉnh sửa sách</h1>
<?php book_form($book, $categories, "book_edit.php?id=" . $id, "Lưu thay đổi", $error, max(1, $borrowed)); ?>
<?php page_end(); ?>
