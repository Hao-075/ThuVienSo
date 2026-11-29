<?php

require_once __DIR__ . "/includes/functions.php";

if (!empty($_SESSION["user_id"]) && !empty($_SESSION["role"])) {
    redirect($_SESSION["role"] . "/dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?> - Hệ thống quản lý thư viện trực tuyến</title>
    <link rel="stylesheet" href="assets/css/tailwind.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="index.php" class="text-lg font-bold tracking-wide text-slate-900">THƯ VIỆN SỐ</a>
            <nav class="flex items-center gap-5 text-sm font-medium text-slate-600">
                <a href="index.php" class="hover:text-slate-900">Trang chủ</a>
                <a href="auth/reader_login.php" class="hover:text-slate-900">Đăng nhập</a>
                <a href="auth/reader_register.php" class="rounded-lg bg-emerald-600 px-4 py-2 text-white hover:bg-emerald-700">Đăng ký</a>
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-900 py-20 text-center text-white">
        <div class="mx-auto max-w-3xl px-6">
            <h1 class="text-4xl font-bold sm:text-5xl">Hệ thống quản lý thư viện trực tuyến</h1>
            <p class="mt-5 text-lg text-slate-300">Tra cứu sách, gửi yêu cầu mượn và theo dõi tình trạng mượn – trả ngay trên trình duyệt.</p>
            <a href="auth/reader_register.php" class="mt-8 inline-block rounded-lg bg-emerald-500 px-6 py-3 font-semibold text-white hover:bg-emerald-600">Tham gia cộng đồng của chúng tôi ngay hôm nay</a>
        </div>
    </section>

    <section class="mx-auto grid max-w-4xl gap-6 px-6 py-16 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Quản trị viên</div>
            <p class="mt-3 text-sm text-slate-600">Quản lý sách, thành viên, duyệt yêu cầu mượn, theo dõi trả sách và phí phạt.</p>
            <div class="mt-6 flex flex-col gap-3">
                <a href="auth/admin_login.php" class="rounded-lg bg-indigo-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-indigo-700">Đăng nhập quản trị</a>
                <a href="auth/admin_register.php" class="rounded-lg border border-indigo-200 px-4 py-2 text-center text-sm font-medium text-indigo-700 hover:bg-indigo-50">Đăng ký quản trị</a>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="text-sm font-semibold uppercase tracking-widest text-emerald-600">Độc giả</div>
            <p class="mt-3 text-sm text-slate-600">Tìm kiếm sách, gửi yêu cầu mượn, xem sách đang mượn, lịch sử đọc và tiền phạt.</p>
            <div class="mt-6 flex flex-col gap-3">
                <a href="auth/reader_login.php" class="rounded-lg bg-emerald-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-emerald-700">Đăng nhập độc giả</a>
                <a href="auth/reader_register.php" class="rounded-lg border border-emerald-200 px-4 py-2 text-center text-sm font-medium text-emerald-700 hover:bg-emerald-50">Đăng ký độc giả</a>
            </div>
        </div>
    </section>
</body>
</html>
