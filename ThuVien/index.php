<?php

require_once __DIR__ . "/includes/public_layout.php";

$q = trim($_GET["q"] ?? "");
$cat = filter_input(INPUT_GET, "c", FILTER_VALIDATE_INT) ?: 0;

$categories = $conn->query("
    SELECT c.id, c.name, COUNT(b.id) AS total
    FROM categories c LEFT JOIN books b ON b.category_id = c.id
    GROUP BY c.id, c.name ORDER BY c.name
")->fetchAll();

$where = [];
$params = [];
if ($q !== "") {
    $like = "%" . addcslashes($q, "%_\\") . "%";
    $where[] = "(b.title LIKE :q1 OR b.author LIKE :q2 OR c.name LIKE :q3)";
    $params[":q1"] = $like;
    $params[":q2"] = $like;
    $params[":q3"] = $like;
}
if ($cat > 0) {
    $where[] = "b.category_id = :cat";
    $params[":cat"] = $cat;
}
$sql = "
    SELECT b.id, b.title, b.author, b.cover_image, b.total_quantity, b.available_quantity, b.ebook_file, c.name AS category_name
    FROM books b LEFT JOIN categories c ON b.category_id = c.id
";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY b.title ASC LIMIT 200";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$newest = $conn->query("SELECT id, title, author FROM books ORDER BY id DESC LIMIT 4")->fetchAll();
$slides = [["Chào mừng đến Thư viện số", "Mượn sách trực tuyến nhanh gọn", "Thư viện số – Mượn sách trực tuyến", "shelf", "index.php#danh-muc"]];
foreach ($newest as $i => $nb) {
    $slides[] = [$nb["title"], $nb["author"], "Sách mới: " . $nb["title"], ["shelf-b", "shelf-c", "shelf", "shelf-b"][$i % 4], "book_detail.php?id=" . (int)$nb["id"]];
}

$dash = !empty($_SESSION["role"]) ? $_SESSION["role"] : null;
$filtering = $q !== "" || $cat > 0;

public_start("Trang chủ", $q);
?>
<div class="p-4 sm:p-6">
    <div class="grid gap-5 lg:grid-cols-[1fr_300px]">
        <div>
            <div id="carousel" class="relative overflow-hidden bg-slate-200" style="height: 400px">
                <?php foreach ($slides as $i => [$head, $sub, $caption, $bg, $href]): ?>
                    <a href="<?= e($href) ?>" style="background:url('assets/img/banners/banner-<?= $i % 5 + 1 ?>.svg') center/cover no-repeat" class="slide absolute inset-0 block <?= $i === 0 ? "opacity-100" : "pointer-events-none opacity-0" ?>" data-slide>
                        <div class="absolute top-12 left-1/2 w-[82%] -translate-x-1/2 rounded-lg bg-white px-6 py-5 text-center shadow-lg">
                            <div class="text-2xl font-bold leading-tight text-[#2f5f93] sm:text-4xl"><?= e($head) ?></div>
                            <div class="mt-2 text-lg font-bold text-[#e9524a] sm:text-2xl"><?= e($sub) ?></div>
                        </div>
                        <div class="absolute right-0 bottom-0 left-0 bg-black/70 px-4 py-4 text-lg text-white"><?= e($caption) ?></div>
                    </a>
                <?php endforeach; ?>
                <button type="button" id="prev" class="absolute top-1/2 left-3 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white shadow-lg" aria-label="Trước"><?= icon("chevl", "h-5 w-5 text-slate-900") ?></button>
                <button type="button" id="next" class="absolute top-1/2 right-3 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white shadow-lg" aria-label="Sau"><?= icon("chevr", "h-5 w-5 text-slate-900") ?></button>
            </div>
            <div id="dots" class="mt-4 flex justify-center gap-2">
                <?php foreach ($slides as $i => $s): ?>
                    <button type="button" data-dot="<?= $i ?>" class="h-3 w-3 rounded-full border border-slate-400 <?= $i === 0 ? "bg-slate-800" : "bg-white" ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>

        <aside class="space-y-3">
            <form method="GET" action="index.php#danh-muc" class="flex items-center border border-slate-300 bg-white">
                <span class="px-3 text-[#6ab04c]"><?= icon("search", "h-5 w-5") ?></span>
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm trong danh mục sách" class="w-full py-3 pr-3 text-slate-700 focus:outline-none">
            </form>
            <form method="GET" action="index.php#danh-muc" class="flex items-center border border-slate-300 bg-white">
                <span class="px-3 text-[#6ab04c]"><?= icon("tag", "h-5 w-5") ?></span>
                <select name="c" onchange="this.form.submit()" class="w-full bg-white py-3 pr-3 text-slate-700 focus:outline-none">
                    <option value="0">Lọc theo thể loại</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c["id"] ?>" <?= $cat === (int)$c["id"] ? "selected" : "" ?>><?= e($c["name"]) ?> (<?= (int)$c["total"] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </form>
            <?php
            $tiles = [
                [$dash ? $dash . "/dashboard.php" : "auth/reader_register.php", "userplus", "Đăng ký thẻ độc giả", "Miễn phí, mượn sách ngay"],
                [$dash === "reader" ? "reader/catalog.php" : "auth/reader_login.php", "book", "Gửi yêu cầu mượn sách", "Chọn sách và chờ thủ thư duyệt"],
                ["index.php#huong-dan", "clock", "Hạn trả & tiền phạt", LOAN_DAYS . " ngày, phạt " . money(DAILY_RATE) . "/ngày"],
                ["auth/admin_login.php", "shield", "Dành cho quản trị viên", "Quản lý sách, thành viên, mượn trả"],
            ];
            foreach ($tiles as [$href, $ico, $t1, $t2]): ?>
                <a href="<?= e($href) ?>" class="flex items-center gap-4 bg-[#9db756] px-4 py-5 text-white hover:bg-[#8fa84a]">
                    <?= icon($ico, "h-12 w-12 shrink-0") ?>
                    <span class="leading-snug"><span class="block font-bold"><?= e($t1) ?></span><span class="block text-sm text-white/90"><?= e($t2) ?></span></span>
                </a>
            <?php endforeach; ?>
        </aside>
    </div>
</div>

<section id="danh-muc" class="border-t border-slate-200 p-4 sm:p-6">
    <div class="flex flex-wrap items-end justify-between gap-2">
        <h2 class="text-3xl font-semibold text-[#2f5f93]"><?= $filtering ? "Kết quả tìm kiếm" : "Danh mục sách" ?></h2>
        <?php if ($filtering): ?>
            <p class="text-sm text-slate-500"><?= count($books) ?> kết quả<?= $q !== "" ? " cho «" . e($q) . "»" : "" ?> · <a href="index.php#danh-muc" class="font-semibold text-[#e9524a] hover:underline">Xem tất cả</a></p>
        <?php endif; ?>
    </div>

    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($books as $b): $n = (int)$b["available_quantity"]; ?>
            <article class="flex flex-col border border-slate-200 bg-white">
                <?= book_cover_html($b, "h-48 w-full", "") ?>
                <div class="flex flex-1 flex-col p-4">
                    <h3 class="font-bold leading-snug text-slate-800"><?= e($b["title"]) ?></h3>
                    <p class="mt-1 text-sm text-slate-500"><?= e($b["author"]) ?></p>
                    <p class="mt-2"><span class="bg-slate-100 px-2 py-0.5 text-xs text-slate-600"><?= e($b["category_name"] ?? "Chưa phân loại") ?></span></p>
                    <p class="mt-2 text-sm font-semibold <?= $n > 0 ? "text-[#6ab04c]" : "text-[#e9524a]" ?>"><?= $n > 0 ? $n . " cuốn có sẵn" : ((int)$b["total_quantity"] === 0 ? "Chỉ có bản điện tử" : "Hết sách") ?><?php if ($b["ebook_file"]): ?> · E-book<?php endif; ?></p>
                    <div class="mt-auto pt-4"><a href="book_detail.php?id=<?= (int)$b["id"] ?>" class="block bg-[#2b3d5c] py-2 text-center text-sm font-semibold text-white hover:bg-[#1f2e48]">Chi tiết</a></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (!$books): ?>
        <p class="py-12 text-center text-slate-400">Không tìm thấy sách nào.</p>
    <?php endif; ?>
</section>

<section id="the-loai" class="border-t border-slate-200 p-4 sm:p-6">
    <h2 class="text-3xl font-semibold text-[#2f5f93]">Thể loại</h2>
    <div class="mt-5 flex flex-wrap gap-3">
        <?php foreach ($categories as $c): ?>
            <a href="index.php?c=<?= (int)$c["id"] ?>#danh-muc" class="border px-4 py-2 text-sm font-semibold <?= $cat === (int)$c["id"] ? "border-[#e9524a] bg-[#e9524a] text-white" : "border-slate-300 text-slate-700 hover:border-[#e9524a] hover:text-[#e9524a]" ?>">
                <?= e($c["name"]) ?> <span class="font-normal opacity-70">(<?= (int)$c["total"] ?>)</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section id="huong-dan" class="border-t border-slate-200 p-4 pb-10 sm:p-6 sm:pb-12">
    <h2 class="text-3xl font-semibold text-[#2f5f93]">Hướng dẫn mượn sách</h2>
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <?php
        $steps = [
            ["Đăng ký tài khoản", "Tạo tài khoản độc giả bằng email và mật khẩu."],
            ["Chọn sách", "Tìm trong danh mục và bấm “Yêu cầu mượn” khi sách còn."],
            ["Chờ duyệt", "Thủ thư xem và duyệt yêu cầu của bạn."],
            ["Nhận và trả sách", "Hạn trả " . LOAN_DAYS . " ngày. Trả trễ bị phạt " . money(DAILY_RATE) . " mỗi ngày."],
        ];
        foreach ($steps as $i => [$t, $d]): ?>
            <div class="border-t-4 border-[#9db756] bg-slate-50 p-5">
                <div class="text-3xl font-bold text-[#e9524a]"><?= $i + 1 ?></div>
                <div class="mt-2 font-bold text-slate-800"><?= e($t) ?></div>
                <p class="mt-1 text-sm text-slate-600"><?= e($d) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
(function () {
    var slides = Array.prototype.slice.call(document.querySelectorAll("[data-slide]"));
    var dots = Array.prototype.slice.call(document.querySelectorAll("[data-dot]"));
    var i = 0, timer;
    function show(n) {
        i = (n + slides.length) % slides.length;
        slides.forEach(function (s, k) {
            s.classList.toggle("opacity-100", k === i);
            s.classList.toggle("opacity-0", k !== i);
            s.classList.toggle("pointer-events-none", k !== i);
        });
        dots.forEach(function (d, k) {
            d.classList.toggle("bg-slate-800", k === i);
            d.classList.toggle("bg-white", k !== i);
        });
    }
    function restart() { clearInterval(timer); timer = setInterval(function () { show(i + 1); }, 5000); }
    document.getElementById("prev").addEventListener("click", function () { show(i - 1); restart(); });
    document.getElementById("next").addEventListener("click", function () { show(i + 1); restart(); });
    dots.forEach(function (d) { d.addEventListener("click", function () { show(parseInt(d.dataset.dot, 10)); restart(); }); });
    restart();
})();
</script>
<?php public_end(); ?>
