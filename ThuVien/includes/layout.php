<?php

require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/public_layout.php";

function page_start(string $title, string $role, string $active = "", string $root = "../"): void
{
    global $conn;

    $isAdmin = $role === "admin";
    $current = basename($_SERVER["SCRIPT_NAME"] ?? "");

    if ($isAdmin) {
        $pending = (int)$conn->query("SELECT COUNT(*) FROM borrow_requests WHERE status = 'pending'")->fetchColumn();
        $pwPending = (int)$conn->query("SELECT COUNT(*) FROM password_requests WHERE status = 'pending'")->fetchColumn();
        $menu = [
            "dashboard" => ["dashboard.php", "Bảng điều khiển", "home", 0],
            "requests" => ["borrow_requests.php", "Yêu cầu mượn sách", "inbox", $pending],
            "books" => ["books.php", "Quản lý sách", "book", 0],
            "categories" => ["categories.php", "Thể loại sách", "tag", 0],
            "readers" => ["readers.php", "Quản lý thành viên", "users", 0],
            "returns" => ["borrow_records.php", "Trả sách & Tiền phạt", "return", 0],
            "reports" => ["reports.php", "Báo cáo", "chart", 0],
            "admins" => ["admins.php", "Quản trị viên", "shield", 0],
            "pwreq" => ["password_requests.php", "Yêu cầu mật khẩu", "bell", $pwPending],
            "password" => ["password.php", "Đổi mật khẩu", "user", 0],
        ];
        $topTabs = [
            ["borrow_requests.php", "Yêu cầu mượn", $pending > 0 ? "Mới" : ""],
            ["reports.php", "Báo cáo", ""],
            ["fines.php", "Tiền phạt", ""],
        ];
        $cta = ["book_add.php", "Thêm sách"];
        $displayName = $_SESSION["name"] ?? $_SESSION["email"];
        $roleLabel = "Quản trị viên";
        $bell = ["borrow_requests.php", $pending];
    } else {
        $stmt = $conn->prepare("SELECT full_name, email, phone, created_at FROM readers WHERE id = :id");
        $stmt->execute([":id" => $_SESSION["user_id"]]);
        $profile = $stmt->fetch();
        $stmt = $conn->prepare("
            SELECT COUNT(*) FROM borrow_records br JOIN borrow_requests req ON br.request_id = req.id
            WHERE req.reader_id = :id AND br.status = 'borrowing' AND br.due_date < CURDATE()
        ");
        $stmt->execute([":id" => $_SESSION["user_id"]]);
        $overdue = (int)$stmt->fetchColumn();
        $menu = [
            "dashboard" => ["dashboard.php", "Bảng điều khiển", "home", 0],
            "catalog" => ["catalog.php", "Tìm sách", "search", 0],
            "mybooks" => ["my_books.php", "Sách đang mượn", "book", $overdue],
            "history" => ["history.php", "Lịch sử đọc", "clock", 0],
            "myfines" => ["my_fines.php", "Tiền phạt của tôi", "money", 0],
            "myrequests" => ["my_requests.php", "Yêu cầu của tôi", "inbox", 0],
            "password" => ["password.php", "Đổi mật khẩu", "shield", 0],
        ];
        $topTabs = [
            ["catalog.php", "Tìm sách", ""],
            ["my_books.php", "Sách đang mượn", ""],
            ["my_fines.php", "Tiền phạt", ""],
        ];
        $cta = ["catalog.php", "Mượn sách"];
        $displayName = $profile["full_name"] ?? $_SESSION["email"];
        $roleLabel = "Độc giả";
        $bell = ["my_books.php", $overdue];
    }

    $flash = take_flash();
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($root) ?>assets/css/tailwind.css">
    <link rel="stylesheet" href="<?= e($root) ?>assets/css/public.css">
    <link rel="stylesheet" href="<?= e($root) ?>assets/css/app.css">
</head>
<body class="min-h-screen bg-[#eef1f6] font-sans text-slate-700">
<div class="flex min-h-screen">
    <aside class="hidden w-60 shrink-0 flex-col bg-[#2b3d5c] md:flex">
        <a href="../index.php" class="flex h-16 items-center gap-2 px-6">
            <?= public_logo("h-8 w-9 shrink-0") ?>
            <span class="text-lg font-semibold leading-none text-[#e9524a]">THƯ VIỆN SỐ</span>
        </a>

        <div class="flex items-center gap-3 px-6 py-5">
            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#e9524a] text-lg font-semibold text-white"><?= e(initial_of($displayName)) ?></div>
            <div class="min-w-0">
                <div class="truncate text-[13px] font-semibold text-white"><?= e($displayName) ?></div>
                <div class="flex items-center gap-1.5 text-xs text-white/60"><?= e($roleLabel) ?> <span class="h-1.5 w-1.5 rounded-full bg-[#6ab04c]"></span></div>
            </div>
        </div>

        <div class="px-6 pb-5">
            <a href="<?= e($cta[0]) ?>" class="flex items-center justify-center gap-1 rounded bg-[#9db756] px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#8fa84a]"><?= e($cta[1]) ?> <?= icon("plus", "h-3.5 w-3.5") ?></a>
        </div>

        <nav class="flex-1 space-y-0.5 px-3">
            <?php foreach ($menu as $key => [$href, $label, $ico, $badge]): ?>
                <a href="<?= e($href) ?>"
                   class="flex items-center justify-between rounded px-3 py-2.5 text-[13px] transition <?= $key === $active ? "bg-[#e9524a] font-semibold text-white" : "text-white/75 hover:bg-white/10 hover:text-white" ?>">
                    <span class="flex items-center gap-3"><?= icon($ico, "h-[18px] w-[18px]") ?><?= e($label) ?></span>
                    <?php if ($badge > 0): ?>
                        <span class="rounded-full bg-[#e9524a] px-1.5 py-0.5 text-[11px] font-semibold leading-none text-white ring-1 ring-white/40"><?= (int)$badge ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex h-16 items-center justify-between border-b-4 border-[#e9524a] bg-white px-4 text-slate-700 sm:px-8">
            <div class="flex items-center gap-1">
                <span class="mr-2 font-semibold text-[#e9524a] md:hidden">THƯ VIỆN SỐ</span>
                <?php foreach ($topTabs as [$href, $label, $tag]): ?>
                    <a href="<?= e($href) ?>" class="hidden items-center gap-2 rounded px-4 py-2 text-xs font-medium sm:flex <?= $current === $href ? "bg-[#2b3d5c] text-white" : "text-slate-600 hover:bg-slate-100" ?>">
                        <?= e($label) ?>
                        <?php if ($tag !== ""): ?><span class="rounded bg-[#e9524a] px-1.5 py-0.5 text-[10px] font-semibold text-white"><?= e($tag) ?></span><?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?= e($bell[0]) ?>" class="relative text-[#2b3d5c] hover:opacity-70" title="Thông báo">
                    <?= icon("bell", "h-5 w-5") ?>
                    <?php if ($bell[1] > 0): ?><span class="absolute -top-2 -right-2 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#e9524a] px-1 text-white text-[10px] font-semibold leading-none"><?= (int)$bell[1] ?></span><?php endif; ?>
                </a>
                <?php if (!$isAdmin): ?>
                    <button type="button" data-modal-open="profile-modal" title="Hồ sơ của tôi" class="text-[#2b3d5c] hover:opacity-70"><?= icon("user", "h-6 w-6") ?></button>
                <?php endif; ?>
                <span class="hidden text-xs sm:inline">Xin chào, <?= e($displayName) ?></span>
                <form method="POST" action="../auth/logout.php">
                    <?= csrf_field() ?>
                    <button type="submit" title="Đăng xuất" class="flex items-center gap-1.5 rounded bg-[#e9524a] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#d9443d]"><?= icon("logout", "h-4 w-4") ?><span class="hidden sm:inline">Đăng xuất</span></button>
                </form>
            </div>
        </header>

        <nav class="flex gap-1 overflow-x-auto bg-white px-3 py-2 shadow-sm md:hidden">
            <?php foreach ($menu as $key => [$href, $label, $ico, $badge]): ?>
                <a href="<?= e($href) ?>" class="whitespace-nowrap rounded px-3 py-1.5 text-xs <?= $key === $active ? "bg-[#e9524a] font-semibold text-white" : "text-slate-500" ?>"><?= e($label) ?></a>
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
                <input type="text" name="full_name" maxlength="150" value="<?= e($profile["full_name"]) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2b3d5c] focus:outline-none focus:ring-1 focus:ring-[#2b3d5c]">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Số điện thoại</label>
                <input type="text" name="phone" maxlength="20" value="<?= e($profile["phone"] ?? "") ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2b3d5c] focus:outline-none focus:ring-1 focus:ring-[#2b3d5c]">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                <input type="text" value="<?= e($profile["email"]) ?>" readonly class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
            </div>
            <p class="text-sm text-slate-500">Tham gia từ: <?= e(fdate($profile["created_at"])) ?></p>
        </div>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" data-modal-close class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</button>
            <button type="submit" class="rounded-lg bg-[#6ab04c] px-4 py-2 text-sm font-medium text-white hover:bg-[#5a9a3f]">Lưu thay đổi</button>
        </div>
    </form>
</div>
<?php endif; ?>

<?php if ($flash): ?>
    <?php
    $colors = ["success" => "bg-[#6ab04c]", "error" => "bg-red-600", "warning" => "bg-amber-500"];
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
        $cls = $key === $active ? "bg-white text-[#2f5f93] shadow-sm" : "text-slate-600 hover:text-slate-900";
        echo '<a href="' . e($href) . '" class="rounded-md px-4 py-1.5 text-sm font-medium ' . $cls . '">' . e($label) . '</a>';
    }
    echo '</div>';
}
