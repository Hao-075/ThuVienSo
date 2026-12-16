<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

$stmt = $conn->prepare("
    SELECT b.title, b.author, br.borrow_date, br.return_date
    FROM borrow_records br
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN books b ON req.book_id = b.id
    WHERE req.reader_id = :id AND br.status = 'returned'
    ORDER BY br.return_date DESC, br.id DESC
");
$stmt->execute([":id" => $_SESSION["user_id"]]);
$rows = $stmt->fetchAll();

page_start("Lịch sử đọc", "reader", "history");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Lịch sử đọc</h1>

<?php if (!$rows): ?>
    <div class="mt-6 rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)] px-6 py-12 text-center text-slate-400 shadow-sm">Bạn chưa có lịch sử đọc.</div>
<?php else: ?>
    <div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
                <tr><th class="px-4 py-3">Tên sách</th><th class="px-4 py-3">Tác giả</th><th class="px-4 py-3">Ngày mượn</th><th class="px-4 py-3">Ngày trả</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="px-4 py-3 font-medium"><?= e($r["title"]) ?></td>
                        <td class="px-4 py-3"><?= e($r["author"]) ?></td>
                        <td class="px-4 py-3"><?= e(fdate($r["borrow_date"])) ?></td>
                        <td class="px-4 py-3"><?= e(fdate($r["return_date"])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php page_end(); ?>
