<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$q = trim($_GET["q"] ?? "");
$where = "";
$params = [];
if ($q !== "") {
    $like = like_param($q);
    $where = "WHERE (full_name LIKE :q1 OR email LIKE :q2 OR phone LIKE :q3)";
    $params = [":q1" => $like, ":q2" => $like, ":q3" => $like];
}

$stmt = $conn->prepare("SELECT COUNT(*) FROM readers $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
[$page, $pages, $offset] = paginate($total, (int)($_GET["page"] ?? 1));

$stmt = $conn->prepare("SELECT id, full_name, email, phone, created_at FROM readers $where ORDER BY id DESC LIMIT " . (int)PER_PAGE . " OFFSET " . (int)$offset);
$stmt->execute($params);
$readers = $stmt->fetchAll();

page_start("Quản lý thành viên", "admin", "readers");
?>
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-semibold text-[#2f5f93]">Quản lý thành viên</h1>
        <p class="mt-1 text-sm text-slate-500">Thêm, chỉnh sửa hồ sơ độc giả và đặt lại mật khẩu.</p>
    </div>
    <a href="reader_add.php" class="rounded-lg bg-[#e9524a] px-4 py-2 text-sm font-medium text-white hover:bg-[#d9443d]">+ Thêm thành viên</a>
</div>

<form method="GET" class="mt-5 flex flex-wrap gap-3">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo họ tên, email, số điện thoại..." class="field min-w-[220px] flex-1">
    <button type="submit" class="btn-primary">Tìm</button>
    <?php if ($q !== ""): ?><a href="readers.php" class="btn-ghost">Xoá lọc</a><?php endif; ?>
</form>
<p class="mt-3 text-sm text-slate-500"><?= $total ?> thành viên</p>

<div class="mt-3 overflow-x-auto rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)]">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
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
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400"><?= $q !== "" ? "Không tìm thấy thành viên phù hợp." : "Chưa có thành viên nào." ?></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= pager_html($page, $pages, ["q" => $q]) ?>
<?php page_end(); ?>
