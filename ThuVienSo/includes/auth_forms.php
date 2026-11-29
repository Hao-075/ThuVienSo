<?php

require_once __DIR__ . "/functions.php";

function render_auth(string $role, string $mode): void
{
    if (!empty($_SESSION["user_id"]) && !empty($_SESSION["role"])) {
        redirect("../" . $_SESSION["role"] . "/dashboard.php");
    }

    $isAdmin = $role === "admin";
    $isLogin = $mode === "login";
    $old = $_SESSION["old"] ?? [];
    unset($_SESSION["old"]);
    $flash = take_flash();

    $roleLabel = $isAdmin ? "quản trị" : "độc giả";
    $title = ($isLogin ? "Đăng nhập " : "Đăng ký ") . $roleLabel;
    $accent = $isAdmin ? "indigo" : "emerald";
    $loginPage = $isAdmin ? "admin_login.php" : "reader_login.php";
    $registerPage = $isAdmin ? "admin_register.php" : "reader_register.php";
    $action = $isLogin ? "login_process.php" : "register_process.php";
    $cancel = $isLogin ? "../index.php" : $loginPage;

    $fields = [];
    if (!$isLogin) {
        if ($isAdmin) {
            $fields[] = ["username", "Tên đăng nhập", "text", "Nhập tên đăng nhập"];
        } else {
            $fields[] = ["full_name", "Họ và tên", "text", "Nhập họ và tên"];
        }
    }
    $fields[] = ["email", "Email", "email", $isAdmin ? "Nhập email quản trị" : "Nhập email của bạn"];
    if (!$isLogin && !$isAdmin) {
        $fields[] = ["phone", "Số điện thoại", "text", "Nhập số điện thoại"];
    }
    $fields[] = ["password", "Mật khẩu", "password", "Nhập mật khẩu"];
    if (!$isLogin) {
        $fields[] = ["password_confirm", "Xác nhận mật khẩu", "password", "Nhập lại mật khẩu"];
    }
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="../assets/css/tailwind.css">
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-<?= $accent ?>-900 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
        <div class="text-center">
            <div class="text-sm font-semibold uppercase tracking-widest text-<?= $accent ?>-600">Thư viện số</div>
            <h1 class="mt-1 text-2xl font-bold text-slate-900"><?= e($title) ?></h1>
        </div>

        <?php if ($flash): ?>
            <div class="mt-5 rounded-lg border px-4 py-3 text-sm <?= $flash["type"] === "success" ? "border-emerald-300 bg-emerald-50 text-emerald-800" : "border-red-300 bg-red-50 text-red-700" ?>">
                <?= e($flash["message"]) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= e($action) ?>" class="mt-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="role" value="<?= e($role) ?>">
            <?php foreach ($fields as [$name, $label, $type, $placeholder]): ?>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700"><?= e($label) ?></label>
                    <input type="<?= e($type) ?>" name="<?= e($name) ?>" placeholder="<?= e($placeholder) ?>"
                           value="<?= $type === "password" ? "" : e($old[$name] ?? "") ?>"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-<?= $accent ?>-500 focus:outline-none focus:ring-1 focus:ring-<?= $accent ?>-500">
                </div>
            <?php endforeach; ?>
            <div class="flex gap-3 pt-2">
                <a href="<?= e($cancel) ?>" class="flex-1 rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</a>
                <button type="submit" class="flex-1 rounded-lg bg-<?= $accent ?>-600 px-4 py-2 text-sm font-medium text-white hover:bg-<?= $accent ?>-700"><?= $isLogin ? "Đăng nhập" : "Đăng ký" ?></button>
            </div>
        </form>

        <p class="mt-5 text-center text-sm text-slate-500">
            <?php if ($isLogin): ?>
                Chưa có tài khoản? <a href="<?= e($registerPage) ?>" class="font-medium text-<?= $accent ?>-600 hover:underline">Đăng ký tại đây</a>
            <?php else: ?>
                Đã có tài khoản? <a href="<?= e($loginPage) ?>" class="font-medium text-<?= $accent ?>-600 hover:underline">Đăng nhập</a>
            <?php endif; ?>
        </p>
    </div>
</body>
</html>
    <?php
}
