<?php

require_once __DIR__ . "/functions.php";

function render_auth(string $role, string $mode): void
{
    if (!empty($_SESSION["user_id"]) && !empty($_SESSION["role"])) {
        redirect("../" . $_SESSION["role"] . "/dashboard.php");
    }

    $isAdmin = $role === "admin";
    $isLogin = $mode === "login";
    $isForgot = $mode === "forgot";
    // Quản trị viên không có trang đăng ký công khai: chỉ admin đã đăng nhập mới tạo được admin mới
    if ($isAdmin && !$isLogin) {
        redirect("admin_login.php");
    }
    $old = $_SESSION["old"] ?? [];
    unset($_SESSION["old"]);
    $flash = take_flash();

    $roleLabel = $isAdmin ? "quản trị" : "độc giả";
    $title = $isForgot ? "Quên mật khẩu" : ($isLogin ? "Đăng nhập " : "Đăng ký ") . $roleLabel;
    $accent = "blue";
    $loginPage = $isAdmin ? "admin_login.php" : "reader_login.php";
    $registerPage = "reader_register.php";
    $action = $isForgot ? "forgot_process.php" : ($isLogin ? "login_process.php" : "register_process.php");
    $cancel = $isLogin ? "../index.php" : $loginPage;

    $fields = [];
    if (!$isLogin && !$isForgot) {
        $fields[] = ["full_name", "Họ và tên", "text", "Nhập họ và tên"];
    }
    $fields[] = ["email", "Email", "email", $isAdmin ? "Nhập email quản trị" : "Nhập email của bạn"];
    if (!$isLogin && !$isForgot) {
        $fields[] = ["phone", "Số điện thoại", "text", "Nhập số điện thoại"];
    }
    if (!$isForgot) {
        $fields[] = ["password", "Mật khẩu", "password", "Nhập mật khẩu"];
    }
    if (!$isLogin && !$isForgot) {
        $fields[] = ["password_confirm", "Xác nhận mật khẩu", "password", "Nhập lại mật khẩu"];
    }
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/tailwind.css">
</head>
<body class="flex min-h-screen items-center font-sans justify-center bg-[#2b3d5c] p-4">
    <div class="w-full max-w-md rounded bg-white p-8 shadow-xl">
        <div class="text-center">
            <div class="text-sm font-semibold uppercase tracking-widest text-[#e9524a]">Thư viện số</div>
            <h1 class="mt-1 text-xl font-semibold text-[#2f5f93]"><?= e($title) ?></h1>
        </div>

        <?php if ($flash): ?>
            <div class="mt-5 rounded-lg border px-4 py-3 text-sm <?= $flash["type"] === "success" ? "border-green-300 bg-green-50 text-green-800" : "border-red-300 bg-red-50 text-red-700" ?>">
                <?= e($flash["message"]) ?>
            </div>
        <?php endif; ?>

        <?php if ($isForgot): ?>
            <p class="mt-4 text-sm text-slate-500">Nhập email đã đăng ký. Thủ thư sẽ cấp mật khẩu tạm cho bạn; hãy liên hệ thư viện để nhận mật khẩu đó.</p>
        <?php endif; ?>
        <form method="POST" action="<?= e($action) ?>" class="mt-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="role" value="<?= e($role) ?>">
            <?php foreach ($fields as [$name, $label, $type, $placeholder]): ?>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700"><?= e($label) ?></label>
                    <input type="<?= e($type) ?>" name="<?= e($name) ?>" placeholder="<?= e($placeholder) ?>"
                           value="<?= $type === "password" ? "" : e($old[$name] ?? "") ?>"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2b3d5c] focus:outline-none focus:ring-1 focus:ring-[#2b3d5c]">
                </div>
            <?php endforeach; ?>
            <div class="flex gap-3 pt-2">
                <a href="<?= e($cancel) ?>" class="flex-1 rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</a>
                <button type="submit" class="flex-1 rounded-lg bg-[#e9524a] px-4 py-2 text-sm font-medium text-white hover:bg-[#d9443d]"><?= $isForgot ? "Gửi yêu cầu" : ($isLogin ? "Đăng nhập" : "Đăng ký") ?></button>
            </div>
        </form>

        <p class="mt-5 text-center text-sm text-slate-500">
            <?php if ($isLogin && $isAdmin): ?>
                Quên mật khẩu? Hãy nhờ một quản trị viên khác cấp lại mật khẩu cho bạn.
            <?php elseif ($isLogin): ?>
                Chưa có tài khoản? <a href="<?= e($registerPage) ?>" class="font-medium text-[#e9524a] hover:underline">Đăng ký tại đây</a><br>
                <a href="reader_forgot.php" class="font-medium text-[#e9524a] hover:underline">Quên mật khẩu?</a>
            <?php else: ?>
                Đã có tài khoản? <a href="<?= e($loginPage) ?>" class="font-medium text-[#e9524a] hover:underline">Đăng nhập</a>
            <?php endif; ?>
        </p>
    </div>
</body>
</html>
    <?php
}
