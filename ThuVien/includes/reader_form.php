<?php

function reader_form(array $reader, string $action, string $submitLabel, string $error, bool $isEdit): void
{
    $input = "w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2b3d5c] focus:outline-none focus:ring-1 focus:ring-[#2b3d5c]";
    ?>
    <?php if ($error !== ""): ?>
        <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= e($action) ?>" class="max-w-xl space-y-4 rounded-lg bg-white shadow-[0_2px_12px_rgba(60,90,140,0.08)] p-6 shadow-sm">
        <?= csrf_field() ?>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Họ và tên *</label>
            <input type="text" name="full_name" maxlength="150" required value="<?= e($reader["full_name"]) ?>" class="<?= $input ?>">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Email *</label>
            <input type="email" name="email" maxlength="150" required value="<?= e($reader["email"]) ?>" <?= $isEdit ? "readonly" : "" ?> class="<?= $input ?> <?= $isEdit ? "cursor-not-allowed bg-slate-100 text-slate-500" : "" ?>">
            <?php if ($isEdit): ?><p class="mt-1 text-xs text-slate-400">Email không thể thay đổi sau khi đăng ký.</p><?php endif; ?>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Số điện thoại</label>
            <input type="text" name="phone" maxlength="20" value="<?= e($reader["phone"] ?? "") ?>" class="<?= $input ?>">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700"><?= $isEdit ? "Đặt lại mật khẩu" : "Mật khẩu *" ?></label>
            <input type="password" name="password" minlength="8" <?= $isEdit ? "" : "required" ?> class="<?= $input ?>">
            <?php if ($isEdit): ?><p class="mt-1 text-xs text-slate-400">Để trống nếu không muốn đổi mật khẩu. Tối thiểu 8 ký tự; người dùng sẽ phải đổi mật khẩu khi đăng nhập lần đầu.</p><?php endif; ?>
        </div>
        <div class="flex justify-end gap-3 pt-2">
            <a href="readers.php" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Hủy</a>
            <button type="submit" class="rounded-lg bg-[#e9524a] px-4 py-2 text-sm font-medium text-white hover:bg-[#d9443d]"><?= e($submitLabel) ?></button>
        </div>
    </form>
    <?php
}

function valid_phone(string $phone): bool
{
    return $phone === "" || preg_match("/^[0-9+\s().-]{8,20}$/", $phone) === 1;
}
