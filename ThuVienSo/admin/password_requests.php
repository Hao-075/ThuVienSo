<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_post("password_requests.php");
    $requestId = filter_input(INPUT_POST, "request_id", FILTER_VALIDATE_INT);

    try {
        $conn->beginTransaction();
        $stmt = $conn->prepare("
            SELECT pr.id, pr.reader_id, r.full_name, r.email
            FROM password_requests pr JOIN readers r ON pr.reader_id = r.id
            WHERE pr.id = :id AND pr.status = 'pending' FOR UPDATE
        ");
        $stmt->execute([":id" => $requestId]);
        $req = $requestId ? $stmt->fetch() : false;

        if (!$req) {
            $conn->rollBack();
            flash("warning", "Yêu cầu không tồn tại hoặc đã được xử lý.");
        } else {
            $temp = random_password();
            $conn->prepare("UPDATE readers SET password_hash = :h, must_change_password = 1 WHERE id = :id")
                 ->execute([":h" => password_hash($temp, PASSWORD_DEFAULT), ":id" => $req["reader_id"]]);
            $conn->prepare("UPDATE password_requests SET status = 'done', processed_by = :a, processed_at = NOW() WHERE id = :id")
                 ->execute([":a" => $_SESSION["user_id"], ":id" => $req["id"]]);
            $conn->commit();
            set_secret("Đã cấp mật khẩu tạm cho " . $req["full_name"] . " (" . $req["email"] . ")", $temp);
        }
    } catch (Throwable $ex) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        flash("error", "Đã xảy ra lỗi khi cấp mật khẩu.");
    }
    redirect("password_requests.php");
}

$pending = $conn->query("
    SELECT pr.id, pr.requested_at, r.full_name, r.email, r.phone
    FROM password_requests pr JOIN readers r ON pr.reader_id = r.id
    WHERE pr.status = 'pending' ORDER BY pr.id ASC
")->fetchAll();

$done = $conn->query("
    SELECT pr.processed_at, r.full_name, r.email, a.username
    FROM password_requests pr JOIN readers r ON pr.reader_id = r.id LEFT JOIN admins a ON pr.processed_by = a.id
    WHERE pr.status = 'done' ORDER BY pr.processed_at DESC LIMIT 10
")->fetchAll();

page_start("Yêu cầu mật khẩu", "admin", "pwreq");
echo secret_box_html();
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Yêu cầu cấp lại mật khẩu</h1>
<p class="mt-1 text-sm text-slate-500">Độc giả quên mật khẩu gửi yêu cầu từ trang đăng nhập. Hãy xác minh danh tính (ví dụ qua thẻ thư viện) rồi mới cấp mật khẩu tạm.</p>

<div class="card mt-6 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr><th class="px-4 py-3">Độc giả</th><th class="px-4 py-3">Điện thoại</th><th class="px-4 py-3">Gửi lúc</th><th class="px-4 py-3">Thao tác</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($pending as $r): ?>
                <tr>
                    <td class="px-4 py-3"><div class="font-medium"><?= e($r["full_name"]) ?></div><div class="text-xs text-slate-500"><?= e($r["email"]) ?></div></td>
                    <td class="px-4 py-3"><?= e($r["phone"] ?? "—") ?></td>
                    <td class="px-4 py-3"><?= e(fdate($r["requested_at"])) ?></td>
                    <td class="px-4 py-3">
                        <form method="POST" data-confirm="Cấp mật khẩu tạm cho <?= e($r["full_name"]) ?>? Mật khẩu cũ sẽ không dùng được nữa." data-confirm-ok="Cấp mật khẩu">
                            <?= csrf_field() ?>
                            <input type="hidden" name="request_id" value="<?= (int)$r["id"] ?>">
                            <button type="submit" class="btn-action btn-sm">Cấp mật khẩu tạm</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pending): ?>
                <tr><td colspan="4" class="px-4 py-10 text-center text-slate-400">Không có yêu cầu nào đang chờ.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($done): ?>
    <h2 class="mt-8 mb-3 text-[13px] font-semibold text-[#2f5f93]">Đã xử lý gần đây</h2>
    <div class="card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($done as $d): ?>
                    <tr>
                        <td class="px-4 py-3"><?= e($d["full_name"]) ?> <span class="text-xs text-slate-500">(<?= e($d["email"]) ?>)</span></td>
                        <td class="px-4 py-3 text-slate-500"><?= e(fdate($d["processed_at"])) ?> · bởi <?= e($d["username"] ?? "—") ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php page_end(); ?>
