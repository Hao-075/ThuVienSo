<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function money($amount): string
{
    return number_format((float)$amount, 0, ",", ".") . " ₫";
}

function fdate($date): string
{
    if (!$date) {
        return "";
    }
    return date("d/m/Y", strtotime($date));
}

function csrf_token(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST["csrf_token"])
        && !empty($_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]);
}

function flash(string $type, string $message): void
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function take_flash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

function redirect(string $url): void
{
    header("Location: " . $url);
    exit;
}

function require_role(string $role): void
{
    if (($_SESSION["role"] ?? "") !== $role || empty($_SESSION["user_id"])) {
        redirect($role === "admin" ? "../auth/admin_login.php" : "../auth/reader_login.php");
    }
}

function require_post(string $backUrl): void
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        redirect($backUrl);
    }
    if (!csrf_valid()) {
        flash("error", "Yêu cầu không hợp lệ. Vui lòng tải lại trang.");
        redirect($backUrl);
    }
}

function cover_url(?string $cover, string $root = "../"): ?string
{
    if (!$cover) {
        return null;
    }
    if (preg_match("#^https?://#i", $cover)) {
        return $cover;
    }
    return $root . "assets/img/covers/" . rawurlencode(basename($cover));
}

function book_cover_html(array $book, string $classes = "h-40 w-full", string $root = "../"): string
{
    $url = cover_url($book["cover_image"] ?? null, $root);
    $initial = mb_strtoupper(mb_substr($book["title"] ?? "?", 0, 1));
    $fallback = '<div class="' . $classes . ' flex items-center justify-center bg-gradient-to-br from-indigo-500 to-violet-600 text-4xl font-bold text-white">' . e($initial) . '</div>';
    if (!$url) {
        return $fallback;
    }
    return '<img src="' . e($url) . '" alt="' . e($book["title"]) . '" class="' . $classes . ' object-cover" loading="lazy" onerror="this.outerHTML=this.dataset.fb" data-fb="' . e($fallback) . '">';
}
