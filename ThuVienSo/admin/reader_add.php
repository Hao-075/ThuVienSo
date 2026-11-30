<?php

require_once __DIR__ . "/../includes/layout.php";
require_once __DIR__ . "/../includes/reader_form.php";
require_role("admin");

$reader = ["full_name" => "", "email" => "", "phone" => ""];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_valid()) {
        $error = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } else {
        $reader = [
            "full_name" => trim($_POST["full_name"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
        ];
        $password = $_POST["password"] ?? "";

        if ($reader["full_name"] === "" || !filter_var($reader["email"], FILTER_VALIDATE_EMAIL) || strlen($password) < MIN_PASSWORD_LENGTH) {
            $error = "Vui lòng nhập đầy đủ thông tin. Mật khẩu phải có ít nhất 8 ký tự.";
        } elseif (!valid_phone($reader["phone"])) {
            $error = "Số điện thoại không hợp lệ.";
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO readers (full_name, email, phone, password_hash, must_change_password) VALUES (:n, :e, :p, :h, 1)");
                $stmt->execute([
                    ":n" => $reader["full_name"],
                    ":e" => $reader["email"],
                    ":p" => $reader["phone"] !== "" ? $reader["phone"] : null,
                    ":h" => password_hash($password, PASSWORD_DEFAULT),
                ]);
                flash("success", "Thêm hồ sơ độc giả thành công!");
                redirect("readers.php");
            } catch (PDOException $ex) {
                $error = $ex->getCode() === "23000" ? "Email này đã được sử dụng." : "Không thể thêm độc giả.";
            }
        }
    }
}

page_start("Thêm thành viên", "admin", "readers");
?>
<h1 class="mb-6 text-xl font-semibold text-[#2f5f93]">Thêm thành viên</h1>
<?php reader_form($reader, "reader_add.php", "Lưu hồ sơ", $error, false); ?>
<?php page_end(); ?>
