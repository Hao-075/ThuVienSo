<?php

require_once __DIR__ . "/functions.php";

function page_start(string $title, string $role, string $active = "", string $root = "../"): void
{
    global $conn;

    $isAdmin = $role === "admin";
    $accent = $isAdmin ? "indigo" : "emerald";

    if ($isAdmin) {
        $pending = (int)$conn->query("SELECT COUNT(*) FROM borrow_requests WHERE status = 'pending'")->fetchColumn();
        $menu = [
            "dashboard" => ["dashboard.php", "Bảng điều khiển", 0],
            "requests" => ["borrow_requests.php", "Yêu cầu mượn sách", $pending],
            "books" => ["books.php", "Quản lý sách", 0],
            "categories" => ["categories.php", "Thể loại sách", 0],
            "readers" => ["readers.php", "Quản lý thành viên", 0],
            "returns" => ["borrow_records.php", "Trả sách & Tiền phạt", 0],
            "reports" => ["reports.php", "Báo cáo", 0],
        ];
        $displayName = $_SESSION["name"] ?? $_SESSION["email"];
        $portal = "Quản trị";
    } else {
        $menu = [
            "dashboard" => ["dashboard.php", "Bảng điều khiển", 0],
            "catalog" => ["catalog.php", "Tìm sách", 0],
            "mybooks" => ["my_books.php", "Sách đang mượn", 0],
            "history" => ["history.php", "Lịch sử đọc", 0],
            "myfines" => ["my_fines.php", "Tiền phạt của tôi", 0],
        ];
        $stmt = $conn->prepare("SELECT full_name, email, phone, created_at FROM readers WHERE id = :id");
        $stmt->execute([":id" => $_SESSION["user_id"]]);
        $profile = $stmt->fetch();
        $displayName = $profile["full_name"] ?? $_SESSION["email"];
        $portal = "Độc giả";
    }

    $flash = take_flash();
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e($root) ?>assets/css/tailwind.css">
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<div class="flex min-h-screen">
    <aside class="hidden w-64 shrink-0 flex-col bg-slate-900 text-slate-300 md:flex">
        <div class="border-b border-slate-800 px-6 py-5">
            <div class="text-lg font-bold tracking-wide text-white">THƯ VIỆN SỐ</div>
            <div class="text-xs uppercase tracking-widest text-<?= $accent ?>-400"><?= e($portal) ?></div>
        </div>
        <nav class="flex-1 space-y-1 p-3">
            <?php foreach ($menu as $key => [$href, $label, $badge]): ?>
                <a href="<?= e($href) ?>"
                   class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition <?= $key === $active ? "bg-" . $accent . "-600 text-white" : "hover:bg-slate-800 hover:text-white" ?>">
                    <span><?= e($label) ?></span>
                    <?php if ($badge > 0): ?>
                        <span class="rounded-full bg-red-500 px-2 py-0.5 text-xs font-semibold text-white"><?= (int)$badge ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 sm:px-8">
            <div class="flex items-center gap-3 md:hidden">
                <span class="font-bold text-slate-900">THƯ VIỆN SỐ</span>
            </div>
            <div class="hidden text-sm text-slate-500 md:block"><?= e($title) ?></div>
            <div class="flex items-center gap-3">
                <?php if (!$isAdmin): ?>
                    <button type="button" data-modal-open="profile-modal" title="Hồ sơ của tôi"
                            class="rounded-full p-1 text-slate-500 hover:bg-slate-100 hover:text-emerald-600">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                    </button>
                <?php endif; ?>
                <span class="hidden text-sm text-slate-600 sm:inline"><?= e($displayName) ?></span>
                <form method="POST" action="../auth/logout.php">
                    <?= csrf_field() ?>
                    <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Đăng xuất</button>
                </form>
            </div>
        </header>

        <nav class="flex gap-1 overflow-x-auto border-b border-slate-200 bg-white px-3 py-2 md:hidden">
            <?php foreach ($menu as $key => [$href, $label, $badge]): ?>
                <a href="<?= e($href) ?>" class="whitespace-nowrap rounded-lg px-3 py-1.5 text-sm <?= $key === $active ? "bg-" . $accent . "-600 text-white" : "text-slate-600" ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <main class="flex-1 p-4 sm:p-8">
    <?php
    if (!$isAdmin) {
        $GLOBALS["__profile"] = $profile;
    }
    $GLOBALS["__flash"] = $flash;
    $GLOBALS["__role"] = $role;
}

function page_end(): void
{
    $flash = $GLOBALS["__flash"] ?? null;
    $role = $GLOBALS["__role"] ?? "";
    $profile = $GLOBALS["__profile"] ?? null;
    ?>
        </main>
    </div>
</div>

<div id="confirm-modal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <h3 class="text-lg font-semibold text-slate-900">Xác nhận</h3>
        <p id="confirm-message" class="mt-2 text-sm text-slate-600"></p>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" data-modal-close class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</button>
            <button type="button" id="confirm-ok" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Đồng ý</button>
        </div>
    </div>
</div>

<?php if ($role === "reader" && $profile): ?>
<div id="profile-modal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <form method="POST" action="profile_update.php" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <?= csrf_field() ?>
        <h3 class="text-lg font-semibold text-slate-900">Hồ sơ của tôi</h3>
        <div class="mt-4 space-y-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Họ và tên</label>
                <input type="text" name="full_name" maxlength="150" value="<?= e($profile["full_name"]) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Số điện thoại</label>
                <input type="text" name="phone" maxlength="20" value="<?= e($profile["phone"] ?? "") ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                <input type="text" value="<?= e($profile["email"]) ?>" readonly class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
            </div>
            <p class="text-sm text-slate-500">Tham gia từ: <?= e(fdate($profile["created_at"])) ?></p>
        </div>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" data-modal-close class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</button>
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Lưu thay đổi</button>
        </div>
    </form>
</div>
<?php endif; ?>

<?php if ($flash): ?>
    <?php
    $colors = ["success" => "bg-emerald-600", "error" => "bg-red-600", "warning" => "bg-amber-500"];
    ?>
    <div id="toast" class="fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-lg px-5 py-3 text-sm font-medium text-white shadow-lg transition-opacity duration-500 <?= $colors[$flash["type"]] ?? "bg-slate-800" ?>">
        <?= e($flash["message"]) ?>
    </div>
<?php endif; ?>

<script src="../assets/js/app.js"></script>
</body>
</html>
    <?php
}

function admin_returns_tabs(string $active): void
{
    $tabs = [
        "borrowing" => ["borrow_records.php?tab=borrowing", "Đang mượn"],
        "overdue" => ["borrow_records.php?tab=overdue", "Sách quá hạn"],
        "fines" => ["fines.php", "Khoản phạt"],
    ];
    echo '<div class="mb-5 inline-flex rounded-lg bg-slate-200 p-1">';
    foreach ($tabs as $key => [$href, $label]) {
        $cls = $key === $active ? "bg-white text-indigo-700 shadow-sm" : "text-slate-600 hover:text-slate-900";
        echo '<a href="' . e($href) . '" class="rounded-md px-4 py-1.5 text-sm font-medium ' . $cls . '">' . e($label) . '</a>';
    }
    echo '</div>';
}
