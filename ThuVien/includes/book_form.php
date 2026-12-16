<?php

function book_form(array $book, array $categories, string $action, string $submitLabel, string $error, int $minQty): void
{
    $input = "field";
    $hasEbook = !empty($book["ebook_file"]);
    ?>
    <?php if ($error !== ""): ?>
        <div class="notice notice-err mb-4 max-w-2xl"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data" class="card max-w-2xl space-y-4 p-6">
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
                <label class="mb-1 block text-sm font-medium text-slate-700">Số lượng bản in *</label>
                <input type="number" name="total_quantity" min="<?= $minQty ?>" required value="<?= e($book["total_quantity"]) ?>" class="<?= $input ?>">
                <p class="mt-1 text-xs text-slate-400">Nhập 0 nếu sách chỉ có bản điện tử (cần tải lên PDF).</p>
            </div>
        </div>

        <div class="space-y-3 rounded-lg border border-slate-200 p-4">
            <div class="text-sm font-semibold text-[#2f5f93]">Ảnh bìa</div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Tải ảnh lên (JPG, PNG, WebP, tối đa <?= (int)COVER_MAX_MB ?> MB)</label>
                <input type="file" name="cover_file" accept="image/jpeg,image/png,image/webp" class="<?= $input ?>">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Hoặc đường dẫn ảnh / tên tệp</label>
                <input type="text" name="cover_image" maxlength="255" value="<?= e($book["cover_image"] ?? "") ?>" placeholder="https://... hoặc tên tệp trong assets/img/covers/" class="<?= $input ?>">
                <p class="mt-1 text-xs text-slate-400">Nếu vừa tải ảnh lên, ảnh tải lên sẽ được ưu tiên.</p>
            </div>
        </div>

        <div class="space-y-3 rounded-lg border border-slate-200 p-4">
            <div class="text-sm font-semibold text-[#2f5f93]">Sách điện tử (PDF)</div>
            <?php if ($hasEbook): ?>
                <p class="text-sm text-slate-600">Đã có tệp PDF. <a href="../ebook.php?id=<?= (int)($book["id"] ?? 0) ?>" target="_blank" rel="noopener" class="font-medium text-[#e9524a] hover:underline">Xem thử</a></p>
                <label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="remove_ebook" value="1"> Gỡ bản điện tử hiện tại</label>
            <?php endif; ?>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700"><?= $hasEbook ? "Thay bằng tệp PDF mới" : "Tải lên tệp PDF" ?> (tối đa <?= (int)EBOOK_MAX_MB ?> MB)</label>
                <input type="file" name="ebook_file" accept="application/pdf" class="<?= $input ?>">
                <p class="mt-1 text-xs text-slate-400">Độc giả đã đăng nhập có thể đọc trực tuyến hoặc tải về. Tệp được lưu ngoài thư mục công khai.</p>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="books.php" class="btn-ghost">Hủy</a>
            <button type="submit" class="btn-primary"><?= e($submitLabel) ?></button>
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

/** Kiểm tra (chưa lưu) ảnh bìa và PDF. Trả về [coverPrep, ebookPrep, lỗi]. */
function book_uploads_prepare(): array
{
    $cover = upload_prepare("cover_file", ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"], COVER_MAX_MB);
    if ($cover["status"] === "ok" && @getimagesize($cover["tmp"]) === false) {
        $cover = ["status" => "error", "message" => "Tệp không phải ảnh hợp lệ."];
    }
    $ebook = upload_prepare("ebook_file", ["application/pdf" => "pdf"], EBOOK_MAX_MB);

    $error = "";
    foreach (["Ảnh bìa" => $cover, "Sách điện tử" => $ebook] as $label => $prep) {
        if ($prep["status"] === "error") {
            $error = $label . ": " . $prep["message"];
            break;
        }
    }
    return [$cover, $ebook, $error];
}

function category_exists(PDO $conn, int $id): bool
{
    $stmt = $conn->prepare("SELECT id FROM categories WHERE id = :id");
    $stmt->execute([":id" => $id]);
    return (bool)$stmt->fetch();
}
