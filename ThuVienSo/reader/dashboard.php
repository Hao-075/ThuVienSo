<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

$uid = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT COUNT(*) FROM borrow_records br JOIN borrow_requests req ON br.request_id = req.id
    WHERE req.reader_id = :id AND br.status = 'borrowing'
");
$stmt->execute([":id" => $uid]);
$borrowing = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("
    SELECT COALESCE(SUM(f.amount), 0) FROM fines f
    JOIN borrow_records br ON f.borrow_record_id = br.id JOIN borrow_requests req ON br.request_id = req.id
    WHERE req.reader_id = :id AND f.status = 'unpaid'
");
$stmt->execute([":id" => $uid]);
$unpaid = (float)$stmt->fetchColumn();

$titles = (int)$conn->query("SELECT COUNT(*) FROM books")->fetchColumn();

$stmt = $conn->prepare("SELECT full_name FROM readers WHERE id = :id");
$stmt->execute([":id" => $uid]);
$name = $stmt->fetchColumn() ?: $_SESSION["email"];

page_start("Bảng điều khiển", "reader", "dashboard");
?>
<h1 class="text-2xl font-bold text-slate-900">Xin chào, <?= e($name) ?>!</h1>
<p class="mt-1 text-sm text-slate-500">Tình hình mượn sách và tiền phạt của bạn.</p>

<div class="mt-6 grid gap-4 md:grid-cols-3">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="text-sm text-slate-500">Đang mượn</div>
        <div class="mt-2 text-4xl font-bold text-emerald-600"><?= $borrowing ?></div>
        <a href="my_books.php" class="mt-4 inline-block text-sm font-medium text-emerald-700 hover:underline">Xem chi tiết →</a>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="text-sm text-slate-500">Tiền phạt chưa nộp</div>
        <div class="mt-2 text-4xl font-bold <?= $unpaid > 0 ? "text-red-600" : "text-slate-800" ?>"><?= e(money($unpaid)) ?></div>
        <a href="my_fines.php" class="mt-4 inline-block text-sm font-medium text-emerald-700 hover:underline">Xem tiền phạt →</a>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="text-sm text-slate-500">Khám phá bộ sưu tập</div>
        <div class="mt-2 text-4xl font-bold text-indigo-600"><?= $titles ?> <span class="text-base font-medium text-slate-400">đầu sách</span></div>
        <a href="catalog.php" class="mt-4 inline-block text-sm font-medium text-emerald-700 hover:underline">Tìm sách →</a>
    </div>
</div>
<?php page_end(); ?>
