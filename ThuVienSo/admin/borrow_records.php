<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$tab = ($_GET["tab"] ?? "borrowing") === "overdue" ? "overdue" : "borrowing";

$sql = "
    SELECT br.id, br.borrow_date, br.due_date, DATEDIFF(CURDATE(), br.due_date) AS overdue_days,
           r.full_name, r.email, b.title, b.author, f.id AS fine_id, f.amount AS fine_amount
    FROM borrow_records br
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN readers r ON req.reader_id = r.id
    JOIN books b ON req.book_id = b.id
    LEFT JOIN fines f ON f.borrow_record_id = br.id
    WHERE br.status = 'borrowing'
";
if ($tab === "overdue") {
    $sql .= " AND br.due_date < CURDATE()";
}
$sql .= " ORDER BY br.due_date ASC, br.id ASC";
$records = $conn->query($sql)->fetchAll();

page_start("Trả sách & Tiền phạt", "admin", "returns");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Trả sách & Tiền phạt</h1>
<p class="mt-1 mb-5 text-sm text-slate-500">
    Mức phạt <?= e(money(DAILY_RATE)) ?>/ngày quá hạn. Khi đánh dấu trả một cuốn sách quá hạn, hệ thống tự tạo khoản phạt (hoặc cập nhật khoản đã tạo trước đó).
</p>
<?php admin_returns_tabs($tab); ?>

<div class="overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr>
                <th class="px-4 py-3">Sách</th><th class="px-4 py-3">Thành viên</th><th class="px-4 py-3">Ngày mượn</th><th class="px-4 py-3">Hạn trả</th>
                <?php if ($tab === "overdue"): ?><th class="px-4 py-3">Số ngày quá hạn</th><th class="px-4 py-3">Khoản phạt</th><?php endif; ?>
                <th class="px-4 py-3">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($records as $rec): $late = (int)$rec["overdue_days"] > 0; ?>
                <tr>
                    <td class="px-4 py-3"><div class="font-medium"><?= e($rec["title"]) ?></div><div class="text-xs text-slate-500"><?= e($rec["author"]) ?></div></td>
                    <td class="px-4 py-3"><div><?= e($rec["full_name"]) ?></div><div class="text-xs text-slate-500"><?= e($rec["email"]) ?></div></td>
                    <td class="px-4 py-3"><?= e(fdate($rec["borrow_date"])) ?></td>
                    <td class="px-4 py-3">
                        <?= e(fdate($rec["due_date"])) ?>
                        <?php if ($late && $tab === "borrowing"): ?>
                            <span class="ml-1 rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600">Quá hạn</span>
                        <?php endif; ?>
                    </td>
                    <?php if ($tab === "overdue"): ?>
                        <td class="px-4 py-3"><span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-600"><?= (int)$rec["overdue_days"] ?> ngày</span></td>
                        <td class="px-4 py-3">
                            <?php if ($rec["fine_id"]): ?>
                                <span class="text-slate-700"><?= e(money($rec["fine_amount"])) ?></span>
                            <?php else: ?>
                                <span class="text-slate-400">Chưa tạo (dự kiến <?= e(money($rec["overdue_days"] * DAILY_RATE)) ?>)</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <?php if ($tab === "overdue" && !$rec["fine_id"]): ?>
                                <form method="POST" action="fine_create.php" data-confirm="Tạo phiếu phạt <?= e(money($rec["overdue_days"] * DAILY_RATE)) ?> (<?= (int)$rec["overdue_days"] ?> ngày × <?= e(money(DAILY_RATE)) ?>) cho <?= e($rec["full_name"]) ?>?" data-confirm-ok="Tạo phiếu phạt">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="record_id" value="<?= (int)$rec["id"] ?>">
                                    <button type="submit" class="rounded-md bg-[#e9524a] px-3 py-1 text-xs font-medium text-white hover:bg-[#d9443d]">Tạo phiếu phạt</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" action="borrow_return.php" data-confirm="Xác nhận độc giả đã trả «<?= e($rec["title"]) ?>»?<?= $late ? " Sách đã quá hạn " . (int)$rec["overdue_days"] . " ngày, hệ thống sẽ ghi nhận khoản phạt." : "" ?>" data-confirm-ok="Đánh dấu đã trả">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$rec["id"] ?>">
                                <input type="hidden" name="tab" value="<?= e($tab) ?>">
                                <button type="submit" class="rounded-md bg-[#e9524a] px-3 py-1 text-xs font-medium text-white hover:bg-[#d9443d]">Đánh dấu đã trả</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$records): ?>
                <tr><td colspan="<?= $tab === "overdue" ? 7 : 5 ?>" class="px-4 py-10 text-center text-slate-400"><?= $tab === "overdue" ? "Không có sách nào quá hạn." : "Hiện không có sách nào đang được mượn." ?></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
