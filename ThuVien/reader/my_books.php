<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

$stmt = $conn->prepare("
    SELECT b.title, b.author, br.borrow_date, br.due_date, DATEDIFF(CURDATE(), br.due_date) AS overdue_days
    FROM borrow_records br
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN books b ON req.book_id = b.id
    WHERE req.reader_id = :id AND br.status = 'borrowing'
    ORDER BY br.due_date ASC
");
$stmt->execute([":id" => $_SESSION["user_id"]]);
$rows = $stmt->fetchAll();

page_start("Sách đang mượn", "reader", "mybooks");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Sách đang mượn</h1>

<?php if (!$rows): ?>
    <div class="mt-6 rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)] px-6 py-12 text-center text-slate-400 shadow-sm">Bạn hiện không mượn cuốn sách nào.</div>
<?php else: ?>
    <div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
                <tr><th class="px-4 py-3">Tên sách</th><th class="px-4 py-3">Ngày mượn</th><th class="px-4 py-3">Hạn trả</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($rows as $r): $late = (int)$r["overdue_days"] > 0; ?>
                    <tr class="<?= $late ? "bg-red-50" : "" ?>">
                        <td class="px-4 py-3"><div class="font-medium"><?= e($r["title"]) ?></div><div class="text-xs text-slate-500"><?= e($r["author"]) ?></div></td>
                        <td class="px-4 py-3"><?= e(fdate($r["borrow_date"])) ?></td>
                        <td class="px-4 py-3">
                            <span class="<?= $late ? "font-semibold text-red-600" : "" ?>"><?= e(fdate($r["due_date"])) ?></span>
                            <?php if ($late): ?><span class="ml-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-600">Quá hạn <?= (int)$r["overdue_days"] ?> ngày</span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php page_end(); ?>
