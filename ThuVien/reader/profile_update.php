<?php

require_once __DIR__ . "/../includes/functions.php";
require_role("reader");
require_post("dashboard.php");

$back = $_SERVER["HTTP_REFERER"] ?? "dashboard.php";
$back = basename(parse_url($back, PHP_URL_PATH) ?? "dashboard.php");
if (!preg_match("/^[a-z_]+\.php$/", $back) || $back === "profile_update.php") {
    $back = "dashboard.php";
}

$name = trim($_POST["full_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");

if ($name === "") {
    flash("error", "Vui lòng nhập họ tên");
    redirect($back);
}
if ($phone !== "" && !preg_match("/^[0-9+\s().-]{8,20}$/", $phone)) {
    flash("error", "Số điện thoại không hợp lệ");
    redirect($back);
}

$conn->prepare("UPDATE readers SET full_name = :n, phone = :p WHERE id = :id")
     ->execute([":n" => $name, ":p" => $phone !== "" ? $phone : null, ":id" => $_SESSION["user_id"]]);

$_SESSION["name"] = $name;
flash("success", "Cập nhật hồ sơ thành công!");
redirect($back);
