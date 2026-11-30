<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$totalCopies = (int)$conn->query("SELECT COALESCE(SUM(total_quantity), 0) FROM books")->fetchColumn();
$availCopies = (int)$conn->query("SELECT COALESCE(SUM(available_quantity), 0) FROM books")->fetchColumn();
$totalTitles = (int)$conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalReaders = (int)$conn->query("SELECT COUNT(*) FROM readers")->fetchColumn();
$pending = (int)$conn->query("SELECT COUNT(*) FROM borrow_requests WHERE status = 'pending'")->fetchColumn();
$unpaid = (float)$conn->query("SELECT COALESCE(SUM(amount), 0) FROM fines WHERE status = 'unpaid'")->fetchColumn();
$borrowing = (int)$conn->query("SELECT COUNT(*) FROM borrow_records WHERE status = 'borrowing'")->fetchColumn();
$overdue = (int)$conn->query("SELECT COUNT(*) FROM borrow_records WHERE status = 'borrowing' AND due_date < CURDATE()")->fetchColumn();
$returned = (int)$conn->query("SELECT COUNT(*) FROM borrow_records WHERE status = 'returned'")->fetchColumn();
$onTime = (int)$conn->query("SELECT COUNT(*) FROM borrow_records WHERE status = 'returned' AND return_date <= due_date")->fetchColumn();
$recent = $conn->query("SELECT full_name, email, phone, created_at FROM readers ORDER BY created_at DESC, id DESC LIMIT 5")->fetchAll();

$week = [];
for ($i = 6; $i >= 0; $i--) {
    $ts = strtotime("-$i day");
    $week[date("Y-m-d", $ts)] = ["label" => ["CN", "T2", "T3", "T4", "T5", "T6", "T7"][(int)date("w", $ts)], "count" => 0];
}
foreach ($conn->query("SELECT borrow_date, COUNT(*) AS c FROM borrow_records WHERE borrow_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY borrow_date") as $row) {
    if (isset($week[$row["borrow_date"]])) {
        $week[$row["borrow_date"]]["count"] = (int)$row["c"];
    }
}

$loanedPct = $totalCopies > 0 ? (int)round(($totalCopies - $availCopies) / $totalCopies * 100) : 0;
$onTimePct = $returned > 0 ? (int)round($onTime / $returned * 100) : 100;

page_start("Bảng điều khiển", "admin", "dashboard");
?>
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <?= stat_card("cube", "bg-[#fdeceb] text-[#e9524a]", "Tổng số sách", (string)$totalCopies, $totalTitles . " đầu sách trong thư viện", "book") ?>
    <?= stat_card("users", "bg-[#f1f5e4] text-[#8fa84a]", "Thành viên", (string)$totalReaders, "Độc giả đã đăng ký", "users") ?>
    <?= stat_card("inbox", "bg-[#eaf0f7] text-[#2f5f93]", "Yêu cầu đang chờ", (string)$pending, "Cần duyệt hoặc từ chối", "clock") ?>
    <?= stat_card("money", "bg-slate-100 text-[#2b3d5c]", "Tiền phạt chưa nộp", money($unpaid), "Các khoản phạt chưa thanh toán", "money") ?>
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-3">
    <section class="overflow-hidden rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)] lg:col-span-2">
        <div class="shelf relative h-72">
            <div class="absolute top-8 left-1/2 w-[86%] -translate-x-1/2 rounded-lg bg-white px-6 py-4 text-center shadow-lg">
                <div class="text-3xl font-bold leading-tight text-[#2f5f93]"><?= e(vn_weekday()) ?></div>
                <div class="mt-1 text-sm text-slate-500"><?= e(date("d") . " tháng " . date("n") . ", " . date("Y")) ?></div>
                <div class="mt-3 text-xl font-bold text-[#e9524a]"><?= $borrowing ?> sách đang mượn</div>
            </div>
            <div class="absolute right-0 bottom-0 left-0 bg-black/70 px-5 py-3 text-white"><?= $overdue > 0 ? $overdue . " lượt mượn đã quá hạn" : "Không có sách quá hạn" ?></div>
        </div>
        <div class="grid grid-cols-7 divide-x divide-slate-100 border-t border-slate-100 text-center">
            <?php foreach ($week as $d): ?>
                <div class="px-1 py-4">
                    <div class="text-xs text-slate-500"><?= e($d["label"]) ?></div>
                    <div class="mt-2 text-lg font-semibold <?= $d["count"] > 0 ? "text-[#e9524a]" : "text-slate-300" ?>"><?= $d["count"] ?></div>
                    <div class="text-[10px] text-slate-400">lượt mượn</div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="rounded-lg bg-white p-6 shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
        <h2 class="text-[13px] font-semibold text-[#2f5f93]">Tình hình mượn trả</h2>
        <div class="mt-6">
            <div class="flex items-baseline justify-between"><span class="text-xs text-slate-600">Đang mượn</span><span class="text-xs text-slate-300"><?= $totalCopies - $availCopies ?>/<?= $totalCopies ?> cuốn</span></div>
            <div class="mt-1 text-3xl font-light text-slate-800"><?= $borrowing ?></div>
        </div>
        <div class="mt-5">
            <div class="flex items-baseline justify-between"><span class="text-xs text-slate-600">Quá hạn</span><span class="text-xs text-slate-300">hôm nay</span></div>
            <div class="mt-1 text-3xl font-light <?= $overdue > 0 ? "text-red-500" : "text-slate-800" ?>"><?= $overdue > 0 ? "-" . $overdue : "0" ?></div>
        </div>
        <div class="mt-7">
            <div class="mb-1 flex justify-between text-xs"><span class="text-slate-600">Tỷ lệ sách đang cho mượn</span><span class="font-medium text-[#2f5f93]"><?= $loanedPct ?>%</span></div>
            <div class="h-1.5 rounded-full bg-slate-100"><div class="h-1.5 rounded-full bg-[#2f5f93]" style="width: <?= $loanedPct ?>%"></div></div>
        </div>
        <div class="mt-5">
            <div class="mb-1 flex justify-between text-xs"><span class="text-slate-600">Trả đúng hạn</span><span class="font-medium text-green-500"><?= $onTimePct ?>%</span></div>
            <div class="h-1.5 rounded-full bg-slate-100"><div class="h-1.5 rounded-full bg-[#6ab04c]" style="width: <?= $onTimePct ?>%"></div></div>
        </div>
    </section>
</div>

<section class="mt-5 rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <div class="px-6 py-4 text-[13px] font-semibold text-[#2f5f93]">Thành viên đăng ký gần đây</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
                <tr><th class="px-6 py-3">Họ tên</th><th class="px-6 py-3">Email</th><th class="px-6 py-3">Số điện thoại</th><th class="px-6 py-3">Ngày đăng ký</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($recent as $r): ?>
                    <tr>
                        <td class="px-6 py-3 font-medium"><?= e($r["full_name"]) ?></td>
                        <td class="px-6 py-3"><?= e($r["email"]) ?></td>
                        <td class="px-6 py-3"><?= e($r["phone"] ?? "") ?></td>
                        <td class="px-6 py-3"><?= e(fdate($r["created_at"])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recent): ?>
                    <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">Chưa có thành viên nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php page_end(); ?>
