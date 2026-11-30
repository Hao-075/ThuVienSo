<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

$uid = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT b.title, b.author, br.due_date, DATEDIFF(CURDATE(), br.due_date) AS overdue_days
    FROM borrow_records br
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN books b ON req.book_id = b.id
    WHERE req.reader_id = :id AND br.status = 'borrowing'
    ORDER BY br.due_date ASC
");
$stmt->execute([":id" => $uid]);
$loans = $stmt->fetchAll();
$borrowing = count($loans);
$overdue = count(array_filter($loans, fn($l) => (int)$l["overdue_days"] > 0));

$stmt = $conn->prepare("
    SELECT COALESCE(SUM(f.amount), 0) FROM fines f
    JOIN borrow_records br ON f.borrow_record_id = br.id JOIN borrow_requests req ON br.request_id = req.id
    WHERE req.reader_id = :id AND f.status = 'unpaid'
");
$stmt->execute([":id" => $uid]);
$unpaid = (float)$stmt->fetchColumn();

$stmt = $conn->prepare("
    SELECT COUNT(*) FROM borrow_records br JOIN borrow_requests req ON br.request_id = req.id
    WHERE req.reader_id = :id AND br.status = 'returned'
");
$stmt->execute([":id" => $uid]);
$read = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM borrow_requests WHERE reader_id = :id AND status = 'pending'");
$stmt->execute([":id" => $uid]);
$waiting = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM borrow_requests WHERE reader_id = :id AND status = 'rejected' AND processed_at > DATE_SUB(NOW(), INTERVAL 14 DAY)");
$stmt->execute([":id" => $uid]);
$rejectedRecent = (int)$stmt->fetchColumn();
$restriction = reader_restriction($conn, (int)$uid);

$name = $_SESSION["name"] ?? $_SESSION["email"];

page_start("Bảng điều khiển", "reader", "dashboard");
?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded bg-white px-5 py-3 text-sm text-slate-500 shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <span>Xin chào <strong class="font-medium text-slate-700"><?= e($name) ?></strong>, hôm nay là <?= e(vn_weekday()) ?>, <?= e(date("d/m/Y")) ?>.</span>
    <span class="flex gap-2"><a href="my_requests.php" class="rounded border border-slate-300 px-4 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Yêu cầu của tôi</a><a href="catalog.php" class="rounded bg-[#e9524a] px-4 py-1.5 text-xs font-medium text-white hover:bg-[#d9443d]">Tìm sách để mượn</a></span>
</div>

<?php if ($restriction !== null): ?>
    <div class="notice notice-warn mb-5"><?= e($restriction) ?></div>
<?php endif; ?>
<?php if ($rejectedRecent > 0): ?>
    <div class="notice notice-info mb-5">Có <?= $rejectedRecent ?> yêu cầu mượn bị từ chối trong 14 ngày qua. <a href="my_requests.php?s=rejected" class="font-semibold underline">Xem lý do</a></div>
<?php endif; ?>

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <?= stat_card("book", "bg-[#fdeceb] text-[#e9524a]", "Đang mượn", (string)$borrowing, $overdue > 0 ? $overdue . " cuốn đã quá hạn" : "Không có sách quá hạn", "clock") ?>
    <?= stat_card("inbox", "bg-[#f1f5e4] text-[#8fa84a]", "Yêu cầu chờ duyệt", (string)$waiting, "Xem tại Yêu cầu của tôi", "clock") ?>
    <?= stat_card("clock", "bg-[#eaf0f7] text-[#2f5f93]", "Đã đọc", (string)$read, "Sách đã trả", "book") ?>
    <?= stat_card("money", "bg-slate-100 text-[#2b3d5c]", "Tiền phạt chưa nộp", money($unpaid), $unpaid > 0 ? "Vui lòng thanh toán tại thư viện" : "Bạn không có khoản phạt nào", "money") ?>
</div>

<section class="mt-5 rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <div class="flex items-center justify-between px-6 py-4">
        <h2 class="text-[13px] font-semibold text-[#2f5f93]">Sách đang mượn</h2>
        <a href="my_books.php" class="text-xs text-slate-400 hover:text-[#2f5f93]">Xem tất cả →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
                <tr><th class="px-6 py-3">Tên sách</th><th class="px-6 py-3">Tác giả</th><th class="px-6 py-3">Hạn trả</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach (array_slice($loans, 0, 5) as $l): $late = (int)$l["overdue_days"] > 0; ?>
                    <tr>
                        <td class="px-6 py-3 font-medium"><?= e($l["title"]) ?></td>
                        <td class="px-6 py-3"><?= e($l["author"]) ?></td>
                        <td class="px-6 py-3"><span class="<?= $late ? "font-medium text-red-500" : "" ?>"><?= e(fdate($l["due_date"])) ?></span><?php if ($late): ?> <span class="ml-1 rounded-full bg-red-50 px-2 py-0.5 text-xs text-red-500">Quá hạn <?= (int)$l["overdue_days"] ?> ngày</span><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$loans): ?>
                    <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400">Bạn hiện không mượn cuốn sách nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php page_end(); ?>
