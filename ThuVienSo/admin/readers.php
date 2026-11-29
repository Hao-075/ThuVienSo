<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$readers = $conn->query("SELECT id, full_name, email, phone, created_at FROM readers ORDER BY id DESC")->fetchAll();

page_start("Quản lý thành viên", "admin", "readers");
?>
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Quản lý thành viên</h1>
        <p class="mt-1 text-sm text-slate-500">Thêm, chỉnh sửa hồ sơ độc giả và đặt lại mật khẩu.</p>
    </div>
    <a href="reader_add.php" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ Thêm thành viên</a>
</div>

<div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr><th class="px-4 py-3">Họ tên</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Số điện thoại</th><th class="px-4 py-3">Ngày đăng ký</th><th class="px-4 py-3">Thao tác</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($readers as $r): ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><?= e($r["full_name"]) ?></td>
                    <td class="px-4 py-3"><?= e($r["email"]) ?></td>
                    <td class="px-4 py-3"><?= e($r["phone"] ?? "") ?></td>
                    <td class="px-4 py-3"><?= e(fdate($r["created_at"])) ?></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="reader_edit.php?id=<?= (int)$r["id"] ?>" class="rounded-md border border-slate-300 px-3 py-1 text-xs font-medium hover:bg-slate-50">Sửa</a>
                            <form method="POST" action="reader_delete.php" data-confirm="Xóa thành viên «<?= e($r["full_name"]) ?>»?" data-confirm-ok="Xóa">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                                <button type="submit" class="rounded-md bg-red-50 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-100">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$readers): ?>
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Chưa có thành viên nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
