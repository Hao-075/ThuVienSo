<?php

require_once __DIR__ . "/../includes/layout.php";
require_once __DIR__ . "/../includes/password_form.php";
require_role("reader");

$error = handle_password_change($conn, "reader");

page_start("Đổi mật khẩu", "reader", "password");
password_change_form($error);
page_end();
