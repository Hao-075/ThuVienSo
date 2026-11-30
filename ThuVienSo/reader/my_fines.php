<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

$stmt = $conn->prepare("
    SELECT f.overdue_days, f.daily_rate, f.amount, b.title
    FROM fines f
    JOIN borrow_records br ON f.borrow_record_id = br.id
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN books b ON req.book_id = b.id
    WHERE req.reader_id = :id AND f.status = 'unpaid'
    ORDER BY f.id DESC
");
$stmt->execute([":id" => $_SESSION["user_id"]]);
$rows = $stmt->fetchAll();
$total = array_sum(array_column($rows, "amount"));

page_start("Tiền phạt của tôi", "reader", "myfines");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Tiền phạt của tôi</h1>

<?php if (!$rows): ?>
    <div class="mt-6 rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)] px-6 py-12 text-center text-green-600 shadow-sm">Bạn không có khoản phạt nào. Làm tốt lắm!</div>
<?php else: ?>
    <div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
                <tr><th class="px-4 py-3">Tên sách</th><th class="px-4 py-3">Số tiền phạt</th><th class="px-4 py-3">Trạng thái</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="px-4 py-3 font-medium"><?= e($r["title"]) ?></td>
                        <td class="px-4 py-3"><?= e(money($r["amount"])) ?> <span class="text-xs text-slate-400">(<?= (int)$r["overdue_days"] ?> ngày × <?= e(money($r["daily_rate"])) ?>)</span></td>
                        <td class="px-4 py-3"><span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600">Chưa thanh toán</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 font-semibold"><td class="px-4 py-3">Tổng cần thanh toán</td><td class="px-4 py-3 text-red-600" colspan="2"><?= e(money($total)) ?></td></tr>
            </tfoot>
        </table>
    </div>
<?php endif; ?>
<?php page_end(); ?>
