<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$q = trim($_GET["q"] ?? "");
$cat = (int)($_GET["cat"] ?? 0);
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$conds = [];
$params = [];
if ($q !== "") {
    $like = like_param($q);
    $conds[] = "(b.title LIKE :q1 OR b.author LIKE :q2 OR b.isbn LIKE :q3)";
    $params += [":q1" => $like, ":q2" => $like, ":q3" => $like];
}
if ($cat > 0) {
    $conds[] = "b.category_id = :cat";
    $params[":cat"] = $cat;
}
$where = $conds ? "WHERE " . implode(" AND ", $conds) : "";

$stmt = $conn->prepare("SELECT COUNT(*) FROM books b $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
[$page, $pages, $offset] = paginate($total, (int)($_GET["page"] ?? 1));

$stmt = $conn->prepare("
    SELECT b.*, c.name AS category_name
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
    $where
    ORDER BY b.id DESC
    LIMIT " . (int)PER_PAGE . " OFFSET " . (int)$offset . "
");
$stmt->execute($params);
$books = $stmt->fetchAll();

page_start("Quản lý sách", "admin", "books");
?>
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-semibold text-[#2f5f93]">Quản lý sách</h1>
        <p class="mt-1 text-sm text-slate-500">Thêm, chỉnh sửa và xóa sách khỏi danh mục thư viện.</p>
    </div>
    <a href="book_add.php" class="rounded-lg bg-[#e9524a] px-4 py-2 text-sm font-medium text-white hover:bg-[#d9443d]">+ Thêm sách</a>
</div>

<form method="GET" class="mt-5 flex flex-wrap gap-3">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tên sách, tác giả, ISBN..." class="field min-w-[220px] flex-1">
    <select name="cat" class="field w-auto">
        <option value="0">Tất cả thể loại</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c["id"] ?>" <?= $cat === (int)$c["id"] ? "selected" : "" ?>><?= e($c["name"]) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn-primary">Tìm</button>
    <?php if ($q !== "" || $cat > 0): ?><a href="books.php" class="btn-ghost">Xoá lọc</a><?php endif; ?>
</form>
<p class="mt-3 text-sm text-slate-500"><?= $total ?> đầu sách</p>

<div class="mt-3 overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr>
                <th class="px-4 py-3">Bìa</th><th class="px-4 py-3">Tên sách</th><th class="px-4 py-3">Tác giả</th>
                <th class="px-4 py-3">Thể loại</th><th class="px-4 py-3">ISBN</th>
                <th class="px-4 py-3 text-center">Tổng</th><th class="px-4 py-3 text-center">Còn</th><th class="px-4 py-3">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($books as $b): ?>
                <tr>
                    <td class="px-4 py-2"><?= book_cover_html($b, "h-14 w-10 rounded text-lg") ?></td>
                    <td class="px-4 py-3 font-medium"><?= e($b["title"]) ?><?php if ($b["ebook_file"]): ?> <span class="badge badge-info">PDF</span><?php endif; ?></td>
                    <td class="px-4 py-3"><?= e($b["author"]) ?></td>
                    <td class="px-4 py-3"><?= e($b["category_name"] ?? "") ?></td>
                    <td class="px-4 py-3"><?= e($b["isbn"] ?? "") ?></td>
                    <td class="px-4 py-3 text-center"><?= (int)$b["total_quantity"] ?></td>
                    <td class="px-4 py-3 text-center"><?= (int)$b["available_quantity"] ?></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="book_edit.php?id=<?= (int)$b["id"] ?>" class="rounded-md border border-slate-300 px-3 py-1 text-xs font-medium hover:bg-slate-50">Sửa</a>
                            <form method="POST" action="book_delete.php"
                                  data-confirm="Bạn có chắc chắn muốn xóa cuốn sách này không? «<?= e($b["title"]) ?>» – <?= e($b["author"]) ?> (<?= (int)$b["total_quantity"] ?> cuốn)"
                                  data-confirm-ok="Xóa sách">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$b["id"] ?>">
                                <button type="submit" class="rounded-md bg-red-50 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-100">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$books): ?>
                <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400"><?= $q !== "" || $cat > 0 ? "Không tìm thấy sách phù hợp." : "Thư viện chưa có sách nào." ?></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= pager_html($page, $pages, ["q" => $q, "cat" => $cat ?: ""]) ?>
<?php page_end(); ?>
