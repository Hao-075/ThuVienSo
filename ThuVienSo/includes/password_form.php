<?php

/** Xử lý form đổi mật khẩu của chính người đang đăng nhập. Trả về thông báo lỗi ("" nếu chưa gửi form). */
function handle_password_change(PDO $conn, string $role): string
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        return "";
    }
    if (!csrf_valid()) {
        return "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    }

    $current = $_POST["current_password"] ?? "";
    $new = $_POST["new_password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    $table = $role === "admin" ? "admins" : "readers";

    $stmt = $conn->prepare("SELECT password_hash FROM $table WHERE id = :id");
    $stmt->execute([":id" => $_SESSION["user_id"]]);
    $row = $stmt->fetch();

    if (!$row || !password_verify($current, $row["password_hash"])) {
        return "Mật khẩu hiện tại không đúng.";
    }
    if (strlen($new) < MIN_PASSWORD_LENGTH) {
        return "Mật khẩu mới phải có ít nhất " . MIN_PASSWORD_LENGTH . " ký tự.";
    }
    if (in_array($new, ["admin123", "123456"], true) || $new === $current) {
        return "Hãy chọn mật khẩu mới khác mật khẩu hiện tại và không dùng mật khẩu mẫu.";
    }
    if ($new !== $confirm) {
        return "Mật khẩu xác nhận không khớp.";
    }

    $conn->prepare("UPDATE $table SET password_hash = :h, must_change_password = 0 WHERE id = :id")
         ->execute([":h" => password_hash($new, PASSWORD_DEFAULT), ":id" => $_SESSION["user_id"]]);

    unset($_SESSION["must_change"]);
    session_regenerate_id(true);
    flash("success", "Đổi mật khẩu thành công!");
    redirect("dashboard.php");
}

function password_change_form(string $error): void
{
    ?>
    <h1 class="text-xl font-semibold text-[#2f5f93]">Đổi mật khẩu</h1>
    <?php if (!empty($_SESSION["must_change"])): ?>
        <div class="notice notice-warn mt-4 max-w-xl">Tài khoản của bạn đang dùng mật khẩu tạm hoặc mật khẩu mặc định. Hãy đặt mật khẩu mới để tiếp tục sử dụng hệ thống.</div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="notice notice-err mt-4 max-w-xl"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="card mt-5 max-w-xl space-y-4 p-6">
        <?= csrf_field() ?>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Mật khẩu hiện tại *</label>
            <input type="password" name="current_password" required autocomplete="current-password" class="field">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Mật khẩu mới *</label>
            <input type="password" name="new_password" required minlength="<?= (int)MIN_PASSWORD_LENGTH ?>" autocomplete="new-password" class="field">
            <p class="mt-1 text-xs text-slate-400">Tối thiểu <?= (int)MIN_PASSWORD_LENGTH ?> ký tự.</p>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Nhập lại mật khẩu mới *</label>
            <input type="password" name="confirm_password" required autocomplete="new-password" class="field">
        </div>
        <div class="flex justify-end pt-2">
            <button type="submit" class="btn-primary">Đổi mật khẩu</button>
        </div>
    </form>
    <?php
}
