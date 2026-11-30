<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$me = (int)$_SESSION["user_id"];
$form = ["username" => "", "email" => ""];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_post("admins.php");
    $action = $_POST["action"] ?? "";

    if ($action === "add") {
        $form["username"] = trim($_POST["username"] ?? "");
        $form["email"] = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($form["username"] === "" || !filter_var($form["email"], FILTER_VALIDATE_EMAIL)) {
            $error = "Vui lòng nhập tên đăng nhập và email hợp lệ.";
        } elseif (strlen($password) < MIN_PASSWORD_LENGTH) {
            $error = "Mật khẩu phải có ít nhất " . MIN_PASSWORD_LENGTH . " ký tự.";
        } else {
            try {
                $conn->prepare("INSERT INTO admins (username, email, password_hash, must_change_password) VALUES (:u, :e, :h, 1)")
                     ->execute([":u" => $form["username"], ":e" => $form["email"], ":h" => password_hash($password, PASSWORD_DEFAULT)]);
                flash("success", "Đã thêm quản trị viên. Họ sẽ phải đổi mật khẩu khi đăng nhập lần đầu.");
                redirect("admins.php");
            } catch (PDOException $ex) {
                $error = $ex->getCode() === "23000" ? "Tên đăng nhập hoặc email đã được sử dụng." : "Không thể thêm quản trị viên.";
            }
        }
    } else {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $stmt = $conn->prepare("SELECT id, username, email FROM admins WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $target = $id ? $stmt->fetch() : false;

        if (!$target) {
            flash("error", "Không tìm thấy quản trị viên.");
        } elseif ((int)$target["id"] === $me) {
            flash("warning", $action === "reset"
                ? "Hãy dùng trang \"Đổi mật khẩu\" để đổi mật khẩu của chính bạn."
                : "Bạn không thể tự xoá tài khoản đang đăng nhập.");
        } elseif ($action === "reset") {
            $temp = random_password();
            $conn->prepare("UPDATE admins SET password_hash = :h, must_change_password = 1 WHERE id = :id")
                 ->execute([":h" => password_hash($temp, PASSWORD_DEFAULT), ":id" => $target["id"]]);
            set_secret("Đã đặt lại mật khẩu cho " . $target["username"] . " (" . $target["email"] . ")", $temp);
        } elseif ($action === "delete") {
            $conn->prepare("DELETE FROM admins WHERE id = :id")->execute([":id" => $target["id"]]);
            flash("success", "Đã xoá quản trị viên.");
        }
        redirect("admins.php");
    }
}

$admins = $conn->query("SELECT id, username, email, created_at FROM admins ORDER BY id ASC")->fetchAll();

page_start("Quản trị viên", "admin", "admins");
echo secret_box_html();
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Quản trị viên</h1>
<p class="mt-1 text-sm text-slate-500">Chỉ quản trị viên đã đăng nhập mới tạo được tài khoản quản trị mới. Khi cấp lại mật khẩu, mật khẩu tạm chỉ hiện một lần.</p>

<?php if ($error !== ""): ?>
    <div class="notice notice-err mt-4 max-w-3xl"><?= e($error) ?></div>
<?php endif; ?>
<form method="POST" class="card mt-5 grid max-w-3xl gap-4 p-5 sm:grid-cols-4">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <input type="text" name="username" maxlength="100" required placeholder="Tên đăng nhập" value="<?= e($form["username"]) ?>" class="field">
    <input type="email" name="email" maxlength="150" required placeholder="Email" value="<?= e($form["email"]) ?>" class="field">
    <input type="password" name="password" required minlength="<?= (int)MIN_PASSWORD_LENGTH ?>" placeholder="Mật khẩu ban đầu" autocomplete="new-password" class="field">
    <button type="submit" class="btn-action">+ Thêm quản trị viên</button>
</form>

<div class="card mt-6 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr><th class="px-4 py-3">Tên đăng nhập</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Ngày tạo</th><th class="px-4 py-3">Thao tác</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($admins as $a): $self = (int)$a["id"] === $me; ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><?= e($a["username"]) ?> <?php if ($self): ?><span class="badge badge-info">Bạn</span><?php endif; ?></td>
                    <td class="px-4 py-3"><?= e($a["email"]) ?></td>
                    <td class="px-4 py-3"><?= e(fdate($a["created_at"])) ?></td>
                    <td class="px-4 py-3">
                        <?php if ($self): ?>
                            <a href="password.php" class="btn-ghost btn-sm">Đổi mật khẩu</a>
                        <?php else: ?>
                            <div class="flex items-center gap-2">
                                <form method="POST" data-confirm="Cấp lại mật khẩu cho «<?= e($a["username"]) ?>»? Mật khẩu cũ sẽ không dùng được nữa." data-confirm-ok="Cấp lại">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="reset">
                                    <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                                    <button type="submit" class="btn-ghost btn-sm">Cấp lại mật khẩu</button>
                                </form>
                                <form method="POST" data-confirm="Xoá quản trị viên «<?= e($a["username"]) ?>»?" data-confirm-ok="Xoá">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                                    <button type="submit" class="rounded-md bg-red-50 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-100">Xoá</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php page_end(); ?>
