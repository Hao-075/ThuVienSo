<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

$books = $conn->query("
    SELECT b.id, b.title, b.author, b.cover_image, b.available_quantity, c.name AS category_name
    FROM books b LEFT JOIN categories c ON b.category_id = c.id
    ORDER BY b.title ASC
")->fetchAll();

page_start("Tìm sách", "reader", "catalog");
?>
<h1 class="text-2xl font-bold text-slate-900">Danh mục sách</h1>

<div class="mt-5 flex flex-wrap gap-3">
    <input id="search" type="search" placeholder="Tìm kiếm sách..." autocomplete="off"
           class="min-w-[220px] flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
    <select id="field" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
        <option value="all">Tất cả</option>
        <option value="title">Tên sách</option>
        <option value="author">Tác giả</option>
        <option value="category">Thể loại</option>
    </select>
</div>

<div id="grid" class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    <?php foreach ($books as $b): $n = (int)$b["available_quantity"]; ?>
        <article class="book-card flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
                 data-title="<?= e(mb_strtolower($b["title"])) ?>"
                 data-author="<?= e(mb_strtolower($b["author"])) ?>"
                 data-category="<?= e(mb_strtolower($b["category_name"] ?? "")) ?>">
            <?= book_cover_html($b, "h-44 w-full") ?>
            <div class="flex flex-1 flex-col p-4">
                <h2 class="font-semibold leading-snug text-slate-900"><?= e($b["title"]) ?></h2>
                <p class="mt-1 text-sm text-slate-500"><?= e($b["author"]) ?></p>
                <p class="mt-1"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600"><?= e($b["category_name"] ?? "Chưa phân loại") ?></span></p>
                <p class="mt-3 text-sm font-medium <?= $n > 0 ? "text-emerald-600" : "text-slate-400" ?>"><?= $n > 0 ? $n . " cuốn có sẵn" : "Hết sách" ?></p>
                <div class="mt-auto pt-4">
                    <?php if ($n > 0): ?>
                        <form method="POST" action="borrow_request.php">
                            <?= csrf_field() ?>
                            <input type="hidden" name="book_id" value="<?= (int)$b["id"] ?>">
                            <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Yêu cầu mượn</button>
                        </form>
                    <?php else: ?>
                        <div class="w-full rounded-lg bg-slate-100 px-4 py-2 text-center text-sm text-slate-400">Tạm thời chưa thể mượn</div>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<p id="empty" class="<?= $books ? "hidden " : "" ?>mt-10 text-center text-slate-400">Không tìm thấy sách nào.</p>

<script>
(function () {
    var search = document.getElementById("search");
    var field = document.getElementById("field");
    var cards = Array.prototype.slice.call(document.querySelectorAll(".book-card"));
    var empty = document.getElementById("empty");

    function apply() {
        var q = search.value.trim().toLowerCase();
        var f = field.value;
        var shown = 0;
        cards.forEach(function (card) {
            var hay = f === "all"
                ? card.dataset.title + " " + card.dataset.author + " " + card.dataset.category
                : card.dataset[f];
            var ok = q === "" || hay.indexOf(q) !== -1;
            card.classList.toggle("hidden", !ok);
            if (ok) { shown++; }
        });
        empty.classList.toggle("hidden", shown > 0);
    }
    search.addEventListener("input", apply);
    field.addEventListener("change", apply);
})();
</script>
<?php page_end(); ?>
