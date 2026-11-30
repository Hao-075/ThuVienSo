<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_post("categories.php");
    $action = $_POST["action"] ?? "";

    if ($action === "add") {
        $name = trim($_POST["name"] ?? "");
        if ($name === "") {
            flash("error", "Vui lòng nhập tên thể loại.");
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (:name)");
                $stmt->execute([":name" => $name]);
                flash("success", "Đã thêm thể loại.");
            } catch (PDOException $ex) {
                flash("error", $ex->getCode() === "23000" ? "Thể loại này đã tồn tại." : "Đã xảy ra lỗi.");
            }
        }
    } elseif ($action === "delete") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $used = $conn->prepare("SELECT COUNT(*) FROM books WHERE category_id = :id");
        $used->execute([":id" => $id]);
        if ($used->fetchColumn() > 0) {
            flash("error", "Không thể xóa thể loại đang có sách.");
        } else {
            $stmt = $conn->prepare("DELETE FROM categories WHERE id = :id");
            $stmt->execute([":id" => $id]);
            flash("success", "Đã xóa thể loại.");
        }
    }
    redirect("categories.php");
}

$categories = $conn->query("
    SELECT c.id, c.name, COUNT(b.id) AS book_count
    FROM categories c LEFT JOIN books b ON b.category_id = c.id
    GROUP BY c.id, c.name ORDER BY c.name
")->fetchAll();

page_start("Thể loại sách", "admin", "categories");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Thể loại sách</h1>
<form method="POST" class="mt-6 flex max-w-lg gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <input type="text" name="name" maxlength="100" required placeholder="Tên thể loại mới" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2b3d5c] focus:outline-none focus:ring-1 focus:ring-[#2b3d5c]">
    <button type="submit" class="rounded-lg bg-[#e9524a] px-4 py-2 text-sm font-medium text-white hover:bg-[#d9443d]">Thêm</button>
</form>

<div class="mt-6 max-w-lg overflow-hidden rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr><th class="px-4 py-3">Thể loại</th><th class="px-4 py-3 text-center">Số đầu sách</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><?= e($c["name"]) ?></td>
                    <td class="px-4 py-3 text-center"><?= (int)$c["book_count"] ?></td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" data-confirm="Xóa thể loại «<?= e($c["name"]) ?>»?" data-confirm-ok="Xóa">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$c["id"] ?>">
                            <button type="submit" class="rounded-md bg-red-50 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-100">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
