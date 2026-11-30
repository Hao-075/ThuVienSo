<?php

require_once __DIR__ . "/includes/public_layout.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$book = null;
if ($id) {
    $stmt = $conn->prepare("
        SELECT b.*, c.name AS category_name
        FROM books b LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.id = :id
    ");
    $stmt->execute([":id" => $id]);
    $book = $stmt->fetch();
}
if (!$book) {
    http_response_code(404);
}

public_start($book ? $book["title"] : "Không tìm thấy sách");
?>
<div class="p-4 sm:p-8">
    <?php if (!$book): ?>
        <div class="py-16 text-center">
            <h1 class="text-3xl font-semibold text-[#2f5f93]">Không tìm thấy sách</h1>
            <a href="index.php" class="mt-6 inline-block bg-[#2b3d5c] px-5 py-2 text-sm font-semibold text-white hover:bg-[#1f2e48]">← Về danh mục</a>
        </div>
    <?php else: $n = (int)$book["available_quantity"]; ?>
        <a href="index.php#danh-muc" class="text-sm font-semibold text-[#e9524a] hover:underline">← Danh mục sách</a>
        <div class="mt-4 grid gap-8 md:grid-cols-[240px_1fr]">
            <div class="overflow-hidden border border-slate-200"><?= book_cover_html($book, "h-80 w-full", "") ?></div>
            <div>
                <h1 class="text-4xl font-semibold text-[#2f5f93]"><?= e($book["title"]) ?></h1>
                <p class="mt-1 text-lg text-slate-500"><?= e($book["author"]) ?></p>
                <dl class="mt-6 grid grid-cols-[140px_1fr] gap-y-3 border-t border-slate-200 pt-5">
                    <dt class="text-slate-500">Thể loại</dt><dd><?= e($book["category_name"] ?? "Chưa phân loại") ?></dd>
                    <dt class="text-slate-500">Mã ISBN</dt><dd><?= e($book["isbn"] ?? "—") ?></dd>
                    <dt class="text-slate-500">Tổng số cuốn</dt><dd><?= (int)$book["total_quantity"] ?></dd>
                    <dt class="text-slate-500">Còn lại</dt><dd class="font-semibold <?= $n > 0 ? "text-[#6ab04c]" : "text-[#e9524a]" ?>"><?= $n > 0 ? $n . " cuốn có sẵn" : ((int)$book["total_quantity"] === 0 ? "Chỉ có bản điện tử" : "Hết sách") ?></dd>
                </dl>
                <div class="mt-8 flex flex-wrap gap-3">
                    <?php if ($book["ebook_file"]): ?>
                        <?php if (!empty($_SESSION["role"])): ?>
                            <a href="ebook.php?id=<?= (int)$book["id"] ?>" target="_blank" rel="noopener" class="bg-[#2b3d5c] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1f2e48]">Đọc sách điện tử</a>
                            <a href="ebook.php?id=<?= (int)$book["id"] ?>&amp;dl=1" class="border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tải về (PDF)</a>
                        <?php else: ?>
                            <a href="auth/reader_login.php" class="bg-[#2b3d5c] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1f2e48]">Đăng nhập để đọc sách điện tử</a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if ((int)$book["total_quantity"] === 0 && $n <= 0): ?>
                        <?php /* chỉ có bản điện tử */ ?>
                    <?php elseif (($_SESSION["role"] ?? "") === "reader"): ?>
                        <a href="reader/catalog.php" class="bg-[#9db756] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#8fa84a]">Mượn trong danh mục</a>
                    <?php elseif (empty($_SESSION["role"])): ?>
                        <a href="auth/reader_login.php" class="bg-[#9db756] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#8fa84a]">Đăng nhập để mượn sách</a>
                        <a href="auth/reader_register.php" class="border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Đăng ký</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php public_end(); ?>
