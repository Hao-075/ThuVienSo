<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$totalCopies = (int)$conn->query("SELECT COALESCE(SUM(total_quantity), 0) FROM books")->fetchColumn();
$totalTitles = (int)$conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalReaders = (int)$conn->query("SELECT COUNT(*) FROM readers")->fetchColumn();
$pending = (int)$conn->query("SELECT COUNT(*) FROM borrow_requests WHERE status = 'pending'")->fetchColumn();
$unpaid = (float)$conn->query("SELECT COALESCE(SUM(amount), 0) FROM fines WHERE status = 'unpaid'")->fetchColumn();
$recent = $conn->query("SELECT full_name, email, phone, created_at FROM readers ORDER BY created_at DESC, id DESC LIMIT 5")->fetchAll();

$cards = [
    ["Tổng số sách", $totalCopies, $totalTitles . " đầu sách", "text-indigo-600"],
    ["Tổng số thành viên", $totalReaders, "độc giả đã đăng ký", "text-emerald-600"],
    ["Yêu cầu đang chờ", $pending, "cần xử lý", "text-amber-600"],
    ["Tiền phạt chưa thanh toán", money($unpaid), "tổng các khoản phạt chưa nộp", "text-red-600"],
];

page_start("Bảng điều khiển", "admin", "dashboard");
?>
<h1 class="text-2xl font-bold text-slate-900">Bảng điều khiển</h1>
<p class="mt-1 text-sm text-slate-500">Tình hình hoạt động của thư viện.</p>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($cards as [$label, $value, $note, $color]): ?>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-500"><?= e($label) ?></div>
            <div class="mt-2 text-3xl font-bold <?= $color ?>"><?= e($value) ?></div>
            <div class="mt-1 text-xs text-slate-400"><?= e($note) ?></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="mt-8 rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 px-5 py-4 font-semibold text-slate-900">Thành viên đăng ký gần đây</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-5 py-3">Họ tên</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Số điện thoại</th><th class="px-5 py-3">Ngày đăng ký</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($recent as $r): ?>
                    <tr>
                        <td class="px-5 py-3 font-medium"><?= e($r["full_name"]) ?></td>
                        <td class="px-5 py-3"><?= e($r["email"]) ?></td>
                        <td class="px-5 py-3"><?= e($r["phone"] ?? "") ?></td>
                        <td class="px-5 py-3"><?= e(fdate($r["created_at"])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recent): ?>
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Chưa có thành viên nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php page_end(); ?>
