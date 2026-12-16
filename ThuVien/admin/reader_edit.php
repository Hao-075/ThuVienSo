<?php

require_once __DIR__ . "/../includes/layout.php";
require_once __DIR__ . "/../includes/reader_form.php";
require_role("admin");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
}
if (!$id) {
    redirect("readers.php");
}

$stmt = $conn->prepare("SELECT id, full_name, email, phone FROM readers WHERE id = :id");
$stmt->execute([":id" => $id]);
$reader = $stmt->fetch();
if (!$reader) {
    flash("error", "Không tìm thấy độc giả.");
    redirect("readers.php");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_valid()) {
        $error = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } else {
        $reader["full_name"] = trim($_POST["full_name"] ?? "");
        $reader["phone"] = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($reader["full_name"] === "") {
            $error = "Vui lòng nhập họ tên.";
        } elseif (!valid_phone($reader["phone"])) {
            $error = "Số điện thoại không hợp lệ.";
        } elseif ($password !== "" && strlen($password) < MIN_PASSWORD_LENGTH) {
            $error = "Mật khẩu phải có ít nhất 8 ký tự.";
        } else {
            $params = [
                ":n" => $reader["full_name"],
                ":p" => $reader["phone"] !== "" ? $reader["phone"] : null,
                ":id" => $id,
            ];
            $sql = "UPDATE readers SET full_name = :n, phone = :p";
            if ($password !== "") {
                $sql .= ", password_hash = :h, must_change_password = 1";
                $params[":h"] = password_hash($password, PASSWORD_DEFAULT);
            }
            $conn->prepare($sql . " WHERE id = :id")->execute($params);
            flash("success", $password !== "" ? "Đã cập nhật hồ sơ và đặt lại mật khẩu." : "Cập nhật hồ sơ độc giả thành công!");
            redirect("readers.php");
        }
    }
}

page_start("Chỉnh sửa thành viên", "admin", "readers");
?>
<h1 class="mb-6 text-xl font-semibold text-[#2f5f93]">Chỉnh sửa thành viên</h1>
<?php reader_form($reader, "reader_edit.php?id=" . $id, "Lưu thay đổi", $error, true); ?>
<?php page_end(); ?>
