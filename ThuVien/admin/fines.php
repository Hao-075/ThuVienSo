<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$fines = $conn->query("
    SELECT f.id, f.overdue_days, f.daily_rate, f.amount, f.status, f.created_at, r.full_name, r.email, b.title
    FROM fines f
    JOIN borrow_records br ON f.borrow_record_id = br.id
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN readers r ON req.reader_id = r.id
    JOIN books b ON req.book_id = b.id
    ORDER BY f.status ASC, f.id DESC
")->fetchAll();

page_start("Trả sách & Tiền phạt", "admin", "returns");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Trả sách & Tiền phạt</h1>
<p class="mt-1 mb-5 text-sm text-slate-500">Danh sách khoản phạt và xác nhận khi độc giả đã nộp tiền.</p>
<?php admin_returns_tabs("fines"); ?>

<div class="overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr><th class="px-4 py-3">Thành viên</th><th class="px-4 py-3">Sách</th><th class="px-4 py-3 text-center">Ngày quá hạn</th><th class="px-4 py-3">Mức phạt/ngày</th><th class="px-4 py-3">Tổng tiền</th><th class="px-4 py-3">Ngày tạo</th><th class="px-4 py-3">Trạng thái</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($fines as $f): ?>
                <tr>
                    <td class="px-4 py-3"><div class="font-medium"><?= e($f["full_name"]) ?></div><div class="text-xs text-slate-500"><?= e($f["email"]) ?></div></td>
                    <td class="px-4 py-3"><?= e($f["title"]) ?></td>
                    <td class="px-4 py-3 text-center"><?= (int)$f["overdue_days"] ?></td>
                    <td class="px-4 py-3"><?= e(money($f["daily_rate"])) ?></td>
                    <td class="px-4 py-3 font-semibold"><?= e(money($f["amount"])) ?></td>
                    <td class="px-4 py-3"><?= e(fdate($f["created_at"])) ?></td>
                    <td class="px-4 py-3">
                        <?php if ($f["status"] === "paid"): ?>
                            <span class="rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">Đã thanh toán</span>
                        <?php else: ?>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600">Chưa thanh toán</span>
                                <form method="POST" action="fine_payment.php" data-confirm="Xác nhận <?= e($f["full_name"]) ?> đã thanh toán khoản phạt <?= e(money($f["amount"])) ?>?" data-confirm-ok="Xác nhận">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="fine_id" value="<?= (int)$f["id"] ?>">
                                    <button type="submit" class="rounded-md bg-[#e9524a] px-3 py-1 text-xs font-medium text-white hover:bg-[#d9443d]">Đã thu tiền</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$fines): ?>
                <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">Chưa có khoản phạt nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
