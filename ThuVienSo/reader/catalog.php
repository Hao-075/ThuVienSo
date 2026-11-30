<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

const CATALOG_PER_PAGE = 12;

$uid = (int)$_SESSION["user_id"];
$q = trim($_GET["q"] ?? "");
$field = $_GET["field"] ?? "all";
if (!in_array($field, ["all", "title", "author", "category"], true)) {
    $field = "all";
}

// Tìm kiếm phía máy chủ (toàn bộ danh mục, không chỉ trang đang hiển thị)
$where = "";
$params = [];
if ($q !== "") {
    $like = like_param($q);
    if ($field === "title") {
        $where = "WHERE b.title LIKE :q1";
        $params = [":q1" => $like];
    } elseif ($field === "author") {
        $where = "WHERE b.author LIKE :q1";
        $params = [":q1" => $like];
    } elseif ($field === "category") {
        $where = "WHERE c.name LIKE :q1";
        $params = [":q1" => $like];
    } else {
        $where = "WHERE (b.title LIKE :q1 OR b.author LIKE :q2 OR c.name LIKE :q3)";
        $params = [":q1" => $like, ":q2" => $like, ":q3" => $like];
    }
}

$stmt = $conn->prepare("SELECT COUNT(*) FROM books b LEFT JOIN categories c ON b.category_id = c.id $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
[$page, $pages, $offset] = paginate($total, (int)($_GET["page"] ?? 1), CATALOG_PER_PAGE);

$stmt = $conn->prepare("
    SELECT b.id, b.title, b.author, b.cover_image, b.total_quantity, b.available_quantity, b.ebook_file, c.name AS category_name
    FROM books b LEFT JOIN categories c ON b.category_id = c.id
    $where
    ORDER BY b.title ASC
    LIMIT " . (int)CATALOG_PER_PAGE . " OFFSET " . (int)$offset . "
");
$stmt->execute($params);
$books = $stmt->fetchAll();

$states = reader_book_states($conn, $uid);
$restriction = reader_restriction($conn, $uid);
$active = reader_active_count($conn, $uid);

page_start("Tìm sách", "reader", "catalog");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Danh mục sách</h1>

<?php if ($restriction !== null): ?>
    <div class="notice notice-warn mt-4"><?= e($restriction) ?></div>
<?php elseif ($active >= MAX_ACTIVE_LOANS): ?>
    <div class="notice notice-info mt-4">Bạn đã đạt giới hạn <?= (int)MAX_ACTIVE_LOANS ?> sách (đang mượn + chờ duyệt). Hãy trả sách hoặc huỷ yêu cầu cũ để mượn thêm.</div>
<?php endif; ?>

<form method="GET" class="mt-5 flex flex-wrap gap-3">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm kiếm sách..." autocomplete="off" class="field min-w-[220px] flex-1">
    <select name="field" class="field w-auto">
        <?php foreach (["all" => "Tất cả", "title" => "Tên sách", "author" => "Tác giả", "category" => "Thể loại"] as $k => $label): ?>
            <option value="<?= e($k) ?>" <?= $k === $field ? "selected" : "" ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn-primary">Tìm</button>
    <?php if ($q !== ""): ?><a href="catalog.php" class="btn-ghost">Xoá lọc</a><?php endif; ?>
</form>
<p class="mt-3 text-sm text-slate-500"><?= $total ?> đầu sách<?= $q !== "" ? " phù hợp với «" . e($q) . "»" : "" ?></p>

<div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    <?php foreach ($books as $b): $n = (int)$b["available_quantity"]; $state = $states[(int)$b["id"]] ?? null; $bid = (int)$b["id"]; ?>
        <article class="flex flex-col overflow-hidden rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
            <?= book_cover_html($b, "h-44 w-full") ?>
            <div class="flex flex-1 flex-col p-4">
                <h2 class="font-semibold leading-snug text-slate-900"><?= e($b["title"]) ?></h2>
                <p class="mt-1 text-sm text-slate-500"><?= e($b["author"]) ?></p>
                <p class="mt-1"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600"><?= e($b["category_name"] ?? "Chưa phân loại") ?></span>
                    <?php if ($b["ebook_file"]): ?><span class="badge badge-info">E-book</span><?php endif; ?></p>
                <p class="mt-3 text-sm font-medium <?= $n > 0 ? "text-green-600" : "text-slate-400" ?>">
                    <?= $n > 0 ? $n . " cuốn có sẵn" : ((int)$b["total_quantity"] === 0 ? "Chỉ có bản điện tử" : "Hết sách") ?>
                </p>
                <div class="mt-auto space-y-2 pt-4">
                    <?php if ($b["ebook_file"]): ?>
                        <div class="flex gap-2">
                            <a href="../ebook.php?id=<?= $bid ?>" target="_blank" rel="noopener" class="btn-ghost btn-sm flex-1">Đọc online</a>
                            <a href="../ebook.php?id=<?= $bid ?>&amp;dl=1" class="btn-ghost btn-sm flex-1">Tải về</a>
                        </div>
                    <?php endif; ?>
                    <?php if ((int)$b["total_quantity"] === 0 && $n <= 0): ?>
                        <?php /* sách chỉ có bản điện tử: không có gì để mượn */ ?>
                    <?php elseif ($state === "borrowing"): ?>
                        <div class="w-full rounded-lg bg-slate-100 px-4 py-2 text-center text-sm text-slate-500">Bạn đang mượn cuốn này</div>
                    <?php elseif ($state === "pending"): ?>
                        <div class="w-full rounded-lg bg-slate-100 px-4 py-2 text-center text-sm text-slate-500">Đã gửi yêu cầu · chờ duyệt</div>
                    <?php elseif ($n <= 0): ?>
                        <div class="w-full rounded-lg bg-slate-100 px-4 py-2 text-center text-sm text-slate-400">Tạm thời chưa thể mượn</div>
                    <?php elseif ($restriction !== null || $active >= MAX_ACTIVE_LOANS): ?>
                        <div class="w-full rounded-lg bg-slate-100 px-4 py-2 text-center text-sm text-slate-400">Chưa thể mượn thêm</div>
                    <?php else: ?>
                        <form method="POST" action="borrow_request.php">
                            <?= csrf_field() ?>
                            <input type="hidden" name="book_id" value="<?= $bid ?>">
                            <input type="hidden" name="q" value="<?= e($q) ?>">
                            <input type="hidden" name="field" value="<?= e($field) ?>">
                            <input type="hidden" name="page" value="<?= (int)$page ?>">
                            <button type="submit" class="btn-action w-full">Yêu cầu mượn</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php if (!$books): ?>
    <p class="mt-10 text-center text-slate-400">Không tìm thấy sách nào.</p>
<?php endif; ?>
<?= pager_html($page, $pages, ["q" => $q, "field" => $field]) ?>
<?php page_end(); ?>
