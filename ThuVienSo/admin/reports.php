<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("admin");

$topBooks = $conn->query("
    SELECT b.title, COUNT(*) AS total
    FROM borrow_records br
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN books b ON req.book_id = b.id
    GROUP BY b.id, b.title
    ORDER BY total DESC, b.title ASC
    LIMIT 5
")->fetchAll();

$topReaders = $conn->query("
    SELECT r.full_name, COUNT(*) AS total
    FROM borrow_records br
    JOIN borrow_requests req ON br.request_id = req.id
    JOIN readers r ON req.reader_id = r.id
    GROUP BY r.id, r.full_name
    ORDER BY total DESC, r.full_name ASC
    LIMIT 5
")->fetchAll();

function bar_list(array $rows, string $labelKey, string $color, string $unit): void
{
    if (!$rows) {
        echo '<p class="py-6 text-center text-sm text-slate-400">Chưa có lượt mượn.</p>';
        return;
    }
    $max = max(array_column($rows, "total"));
    echo '<ul class="space-y-4">';
    foreach ($rows as $row) {
        $pct = $max > 0 ? round($row["total"] / $max * 100) : 0;
        echo '<li><div class="mb-1 flex justify-between text-sm"><span class="font-medium text-slate-700">' . e($row[$labelKey]) . '</span><span class="text-slate-500">' . (int)$row["total"] . ' ' . e($unit) . '</span></div>';
        echo '<div class="h-3 rounded-full bg-slate-100"><div class="h-3 rounded-full ' . $color . '" style="width: ' . $pct . '%"></div></div></li>';
    }
    echo '</ul>';
}

page_start("Báo cáo thống kê", "admin", "reports");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Báo cáo thống kê</h1>
<p class="mt-1 text-sm text-slate-500">Thống kê dựa trên các lượt mượn đã được duyệt.</p>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)] p-6 shadow-sm">
        <h2 class="mb-5 font-semibold text-slate-900">Top 5 sách được mượn nhiều nhất</h2>
        <?php bar_list($topBooks, "title", "bg-[#2f5f93]", "lượt"); ?>
    </section>
    <section class="rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)] p-6 shadow-sm">
        <h2 class="mb-5 font-semibold text-slate-900">Top 5 thành viên tích cực nhất</h2>
        <?php bar_list($topReaders, "full_name", "bg-[#6ab04c]", "sách"); ?>
    </section>
</div>
<?php page_end(); ?>
