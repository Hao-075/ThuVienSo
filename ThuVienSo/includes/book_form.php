<?php

function book_form(array $book, array $categories, string $action, string $submitLabel, string $error, int $minQty): void
{
    $input = "w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500";
    ?>
    <?php if ($error !== ""): ?>
        <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= e($action) ?>" class="max-w-2xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <?= csrf_field() ?>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Tên sách *</label>
            <input type="text" name="title" maxlength="255" required value="<?= e($book["title"]) ?>" class="<?= $input ?>">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Tác giả *</label>
            <input type="text" name="author" maxlength="150" required value="<?= e($book["author"]) ?>" class="<?= $input ?>">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Thể loại *</label>
            <select name="category_id" required class="<?= $input ?>">
                <option value="">-- Chọn thể loại --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c["id"] ?>" <?= (int)$book["category_id"] === (int)$c["id"] ? "selected" : "" ?>><?= e($c["name"]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Mã ISBN</label>
                <input type="text" name="isbn" maxlength="30" value="<?= e($book["isbn"]) ?>" class="<?= $input ?>">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Số lượng *</label>
                <input type="number" name="total_quantity" min="<?= $minQty ?>" required value="<?= e($book["total_quantity"]) ?>" class="<?= $input ?>">
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Ảnh bìa</label>
            <input type="text" name="cover_image" maxlength="255" value="<?= e($book["cover_image"]) ?>" placeholder="Tên tệp trong assets/img/covers/ hoặc đường dẫn https://..." class="<?= $input ?>">
        </div>
        <div class="flex justify-end gap-3 pt-2">
            <a href="books.php" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"><?= e($submitLabel) ?></button>
        </div>
    </form>
    <?php
}

function read_book_input(): array
{
    return [
        "title" => trim($_POST["title"] ?? ""),
        "author" => trim($_POST["author"] ?? ""),
        "category_id" => (int)($_POST["category_id"] ?? 0),
        "isbn" => trim($_POST["isbn"] ?? ""),
        "total_quantity" => $_POST["total_quantity"] ?? "",
        "cover_image" => trim($_POST["cover_image"] ?? ""),
    ];
}

function category_exists(PDO $conn, int $id): bool
{
    $stmt = $conn->prepare("SELECT id FROM categories WHERE id = :id");
    $stmt->execute([":id" => $id]);
    return (bool)$stmt->fetch();
}
