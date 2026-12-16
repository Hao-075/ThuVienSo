<?php

require_once __DIR__ . "/../includes/layout.php";
require_once __DIR__ . "/../includes/password_form.php";
require_role("admin");

$error = handle_password_change($conn, "admin");

page_start("Đổi mật khẩu", "admin", "password");
password_change_form($error);
page_end();
