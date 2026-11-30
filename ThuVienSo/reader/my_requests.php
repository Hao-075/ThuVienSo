<?php

require_once __DIR__ . "/../includes/layout.php";
require_role("reader");

$uid = (int)$_SESSION["user_id"];
$filters = ["" => "Tất cả", "pending" => "Đang chờ duyệt", "approved" => "Đã duyệt", "rejected" => "Bị từ chối"];
$status = $_GET["s"] ?? "";
if (!isset($filters[$status])) {
    $status = "";
}

$where = "WHERE req.reader_id = :id" . ($status !== "" ? " AND req.status = :s" : "");
$params = [":id" => $uid] + ($status !== "" ? [":s" => $status] : []);

$stmt = $conn->prepare("SELECT COUNT(*) FROM borrow_requests req $where");
$stmt->execute($params);
[$page, $pages, $offset] = paginate((int)$stmt->fetchColumn(), (int)($_GET["page"] ?? 1));

$stmt = $conn->prepare("
    SELECT req.id, req.status, req.requested_at, req.processed_at, req.reject_reason,
           b.title, b.author, br.due_date, br.return_date, br.status AS loan_status,
           DATEDIFF(CURDATE(), br.due_date) AS overdue_days
    FROM borrow_requests req
    JOIN books b ON req.book_id = b.id
    LEFT JOIN borrow_records br ON br.request_id = req.id
    $where
    ORDER BY req.requested_at DESC, req.id DESC
    LIMIT " . (int)PER_PAGE . " OFFSET " . (int)$offset . "
");
$stmt->execute($params);
$rows = $stmt->fetchAll();

page_start("Yêu cầu của tôi", "reader", "myrequests");
?>
<h1 class="text-xl font-semibold text-[#2f5f93]">Yêu cầu của tôi</h1>
<p class="mt-1 text-sm text-slate-500">Theo dõi trạng thái các yêu cầu mượn sách và lý do nếu bị từ chối.</p>

<div class="mt-5 flex flex-wrap gap-2">
    <?php foreach ($filters as $key => $label): ?>
        <a href="?<?= e(http_build_query($key === "" ? [] : ["s" => $key])) ?>" class="pg <?= $key === $status ? "pg-active" : "" ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div>

<div class="card mt-5 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#2b3d5c] text-xs uppercase text-white/90">
            <tr><th class="px-4 py-3">Sách</th><th class="px-4 py-3">Ngày gửi</th><th class="px-4 py-3">Trạng thái</th><th class="px-4 py-3">Chi tiết</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="px-4 py-3"><div class="font-medium"><?= e($r["title"]) ?></div><div class="text-xs text-slate-500"><?= e($r["author"]) ?></div></td>
                    <td class="px-4 py-3"><?= e(fdate($r["requested_at"])) ?></td>
                    <td class="px-4 py-3">
                        <?php if ($r["status"] === "pending"): ?>
                            <span class="badge badge-wait">Đang chờ duyệt</span>
                        <?php elseif ($r["status"] === "rejected"): ?>
                            <span class="badge badge-no">Bị từ chối</span>
                        <?php elseif ($r["loan_status"] === "returned"): ?>
                            <span class="badge badge-info">Đã trả</span>
                        <?php else: ?>
                            <span class="badge badge-ok">Đã duyệt · đang mượn</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-slate-600">
                        <?php if ($r["status"] === "pending"): ?>
                            Chờ thủ thư xử lý.
                        <?php elseif ($r["status"] === "rejected"): ?>
                            <span class="text-xs text-slate-400"><?= e(fdate($r["processed_at"])) ?></span><br>
                            Lý do: <?= e($r["reject_reason"] ?: "Thủ thư không nêu lý do.") ?>
                        <?php elseif ($r["loan_status"] === "returned"): ?>
                            Trả ngày <?= e(fdate($r["return_date"])) ?>.
                        <?php else: $late = (int)$r["overdue_days"] > 0; ?>
                            Hạn trả: <span class="<?= $late ? "font-semibold text-red-600" : "" ?>"><?= e(fdate($r["due_date"])) ?></span>
                            <?php if ($late): ?><span class="badge badge-no ml-1">Quá hạn <?= (int)$r["overdue_days"] ?> ngày</span><?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <?php if ($r["status"] === "pending"): ?>
                            <form method="POST" action="request_cancel.php" data-confirm="Huỷ yêu cầu mượn «<?= e($r["title"]) ?>»?" data-confirm-ok="Huỷ yêu cầu">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                                <button type="submit" class="rounded-md bg-red-50 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-100">Huỷ</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Chưa có yêu cầu nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= pager_html($page, $pages, ["s" => $status]) ?>
<?php page_end(); ?>
