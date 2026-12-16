<?php

require_once __DIR__ . "/functions.php";

function public_logo(string $class = "h-14 w-16 shrink-0"): string
{
    return '<svg class="' . $class . '" viewBox="0 0 64 56" fill="#e9524a" aria-hidden="true">'
        . '<path d="M32 4c-3 8-3 18 0 28 3-10 3-20 0-28z"/>'
        . '<path d="M24 8c-6 7-8 17-5 26 4-8 7-17 5-26z"/><path d="M40 8c6 7 8 17 5 26-4-8-7-17-5-26z"/>'
        . '<path d="M16 14c-6 5-10 14-9 22 6-6 10-14 9-22z"/><path d="M48 14c6 5 10 14 9 22-6-6-10-14-9-22z"/>'
        . '<path d="M2 36c8-3 18-1 30 6 12-7 22-9 30-6-1 8-3 14-6 18H8c-3-4-5-10-6-18z" opacity=".9"/></svg>';
}

function public_start(string $title, string $q = ""): void
{
    $dash = !empty($_SESSION["role"]) ? $_SESSION["role"] . "/dashboard.php" : null;
    $navItems = [
        ["index.php", "Trang chủ"],
        ["index.php#danh-muc", "Danh mục sách"],
        ["index.php#the-loai", "Thể loại"],
        ["index.php#huong-dan", "Hướng dẫn mượn"],
        [$dash ?? "auth/reader_login.php", $dash ? "Vào hệ thống" : "Tài khoản của tôi"],
    ];
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tailwind.css">
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body class="public min-h-screen text-slate-700">
    <header class="mx-auto max-w-[1180px] px-5 pt-5 pb-3 text-white">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <a href="index.php" class="flex items-center gap-3">
                <?= public_logo() ?>
                <span class="leading-none">
                    <span class="block text-4xl font-semibold tracking-tight text-[#e9524a]">THƯ VIỆN</span>
                    <span class="block text-xl tracking-wide text-[#e9524a]">SỐ</span>
                </span>
            </a>
            <div class="flex items-center gap-2 pt-1">
                <?php if ($dash): ?>
                    <a href="<?= e($dash) ?>" class="flex items-center gap-2 rounded bg-[#e9524a] px-4 py-2 text-sm font-semibold text-white hover:bg-[#d9443d]"><?= icon("home", "h-4 w-4") ?>Vào hệ thống</a>
                <?php else: ?>
                    <a href="auth/reader_register.php" class="flex items-center gap-2 rounded bg-[#e9524a] px-3 py-2 text-sm font-semibold text-white hover:bg-[#d9443d]"><?= icon("userplus", "h-4 w-4") ?>Đăng ký</a>
                    <a href="auth/reader_login.php" class="flex items-center gap-2 rounded bg-[#e9524a] px-3 py-2 text-sm font-semibold text-white hover:bg-[#d9443d]"><?= icon("login", "h-4 w-4") ?>Đăng nhập</a>
                    <a href="auth/admin_login.php" class="flex items-center gap-2 rounded bg-[#e9524a] px-3 py-2 text-sm font-semibold text-white hover:bg-[#d9443d]"><?= icon("shield", "h-4 w-4") ?>Quản trị</a>
                <?php endif; ?>
            </div>
        </div>
        <p class="mt-3 text-lg text-[#e9524a]/90">Hệ thống quản lý thư viện trực tuyến</p>

        <button type="button" id="menu-toggle" class="mt-3 flex w-full items-center justify-center gap-2 bg-white py-3 text-slate-800 md:hidden"><?= icon("menu", "h-5 w-5") ?> Menu</button>
        <nav id="main-nav" class="mt-4 hidden flex-col gap-1 bg-white p-2 md:flex md:flex-row md:flex-wrap md:gap-x-9 md:bg-transparent md:p-0">
            <?php foreach ($navItems as [$href, $label]): ?>
                <a href="<?= e($href) ?>" class="px-2 py-2 text-slate-800 hover:text-[#e9524a] md:px-0 md:py-1 md:text-white md:hover:text-[#f3a29d]"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <a href="<?= $dash ? e($dash) : "auth/reader_register.php" ?>" class="fixed top-72 right-0 z-30 hidden rounded-l-md bg-[#6ab04c] px-2.5 py-5 text-lg font-bold text-white shadow-lg hover:bg-[#5c9c41] sm:block" style="writing-mode: vertical-rl; transform: rotate(180deg); border-radius: 0 6px 6px 0;"><?= $dash ? "Vào hệ thống" : "Đăng ký ngay!" ?></a>

    <div class="mx-auto max-w-[1180px] bg-white">
    <?php
}

function public_end(): void
{
    ?>
    </div>
    <footer class="mx-auto max-w-[1180px] px-5 py-8 text-sm text-white/80">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p>© <?= date("Y") ?> Thư viện số · Hệ thống quản lý thư viện trực tuyến</p>
            <p class="flex gap-5">
                <a href="index.php" class="hover:text-white">Trang chủ</a>
                <a href="auth/reader_login.php" class="hover:text-white">Độc giả</a>
                <a href="auth/admin_login.php" class="hover:text-white">Quản trị</a>
            </p>
        </div>
    </footer>
    <script>
        (function () {
            var t = document.getElementById("menu-toggle"), n = document.getElementById("main-nav");
            if (t && n) { t.addEventListener("click", function () { n.classList.toggle("hidden"); n.classList.toggle("flex"); }); }
        })();
    </script>
</body>
</html>
    <?php
}
