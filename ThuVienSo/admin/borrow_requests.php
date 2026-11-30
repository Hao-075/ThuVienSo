<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$base = "
    SELECT req.id, req.status, req.requested_at, req.processed_at, req.reject_reason,
           r.full_name, r.email, b.title, b.author, b.available_quantity, a.username AS admin_name
    FROM borrow_requests req
    JOIN readers r ON req.reader_id = r.id
    JOIN books b ON req.book_id = b.id
    LEFT JOIN admins a ON req.processed_by = a.id
";
$pending = $conn->query($base . " WHERE req.status = 'pending' ORDER BY req.requested_at ASC, req.id ASC")->fetchAll();
$processed = $conn->query($base . " WHERE req.status <> 'pending' ORDER BY req.processed_at DESC, req.id DESC LIMIT 15")->fetchAll();

page_start("Yêu cầu mượn sách", "admin", "requests");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Yêu cầu mượn sách</h1>
<p class="mt-1 text-sm text-slate-500">Phê duyệt hoặc từ chối các yêu cầu đang chờ từ độc giả.</p>

<h2 class="mt-6 mb-3 font-semibold text-slate-900">Đang chờ xử lý (<?= count($pending) ?>)</h2>
<div class="overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr><th class="px-4 py-3">Sách</th><th class="px-4 py-3">Thành viên</th><th class="px-4 py-3">Ngày yêu cầu</th><th class="px-4 py-3 text-center">Còn lại</th><th class="px-4 py-3">Thao tác</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($pending as $q): ?>
                <tr>
                    <td class="px-4 py-3"><div class="font-medium"><?= e($q["title"]) ?></div><div class="text-xs text-slate-500"><?= e($q["author"]) ?></div></td>
                    <td class="px-4 py-3"><div><?= e($q["full_name"]) ?></div><div class="text-xs text-slate-500"><?= e($q["email"]) ?></div></td>
                    <td class="px-4 py-3"><?= e(fdate($q["requested_at"])) ?></td>
                    <td class="px-4 py-3 text-center"><?= (int)$q["available_quantity"] ?></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <form method="POST" action="borrow_request_process.php" data-confirm="Duyệt yêu cầu mượn «<?= e($q["title"]) ?>» của <?= e($q["full_name"]) ?>?" data-confirm-ok="Duyệt">
                                <?= csrf_field() ?>
                                <input type="hidden" name="request_id" value="<?= (int)$q["id"] ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="rounded-md bg-[#6ab04c] px-3 py-1 text-xs font-medium text-white hover:bg-[#5a9a3f]">Duyệt</button>
                            </form>
                            <button type="button" data-modal-open="reject-modal"
                                    data-fill-request_id="<?= (int)$q["id"] ?>"
                                    data-fill-info="<?= e($q["title"] . " – " . $q["full_name"] . " – " . fdate($q["requested_at"])) ?>"
                                    class="rounded-md bg-red-50 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-100">Từ chối</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pending): ?>
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Không có yêu cầu nào đang chờ.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h2 class="mt-8 mb-3 font-semibold text-slate-900">Đã xử lý gần đây</h2>
<div class="overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr><th class="px-4 py-3">Sách</th><th class="px-4 py-3">Thành viên</th><th class="px-4 py-3">Kết quả</th><th class="px-4 py-3">Người xử lý</th><th class="px-4 py-3">Ngày xử lý</th><th class="px-4 py-3">Lý do từ chối</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($processed as $q): ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><?= e($q["title"]) ?></td>
                    <td class="px-4 py-3"><?= e($q["full_name"]) ?></td>
                    <td class="px-4 py-3">
                        <?php if ($q["status"] === "approved"): ?>
                            <span class="rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">Đã duyệt</span>
                        <?php else: ?>
                            <span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600">Đã từ chối</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3"><?= e($q["admin_name"] ?? "") ?></td>
                    <td class="px-4 py-3"><?= e(fdate($q["processed_at"])) ?></td>
                    <td class="px-4 py-3 text-slate-500"><?= e($q["reject_reason"] ?? "") ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$processed): ?>
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Chưa có yêu cầu nào được xử lý.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="reject-modal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <form method="POST" action="borrow_request_process.php" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="reject">
        <input type="hidden" name="request_id" value="" data-target="request_id">
        <h3 class="text-lg font-semibold text-slate-900">Từ chối yêu cầu mượn</h3>
        <p class="mt-2 rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600" data-target="info"></p>
        <label class="mt-4 mb-1 block text-sm font-medium text-slate-700">Lý do từ chối (không bắt buộc)</label>
        <textarea name="reject_reason" rows="3" maxlength="1000" placeholder="Ví dụ: Sách đang được giữ cho lớp học phần..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500"></textarea>
        <div class="mt-5 flex justify-end gap-3">
            <button type="button" data-modal-close class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</button>
            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Xác nhận từ chối</button>
        </div>
    </form>
</div>
<?php page_end(); ?>
