<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    session_set_cookie_params([
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    ]);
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
    // Tài khoản đã bị xoá thì phiên cũ không còn hiệu lực
    global $conn;
    $stmt = $conn->prepare("SELECT 1 FROM " . ($role === "admin" ? "admins" : "readers") . " WHERE id = :id");
    $stmt->execute([":id" => $_SESSION["user_id"]]);
    if (!$stmt->fetchColumn()) {
        $_SESSION = [];
        redirect($role === "admin" ? "../auth/admin_login.php" : "../auth/reader_login.php");
    }
    // Tài khoản vừa được cấp mật khẩu tạm / dùng mật khẩu mặc định: bắt buộc đổi trước
    if (!empty($_SESSION["must_change"]) && basename($_SERVER["SCRIPT_NAME"] ?? "") !== "password.php") {
        flash("warning", "Vui lòng đổi mật khẩu trước khi tiếp tục.");
        redirect("password.php");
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

/** Bìa tự vẽ (SVG) cho sách chưa có ảnh: không cần tệp ảnh hay sửa database. */
function generated_cover_uri(string $title, string $author): string
{
    $colors = ["#1f3a5f", "#7a2e2e", "#2f5d50", "#5b3a70", "#8a5a1c", "#1d5c72", "#6b2d4f", "#3d4451"];
    $color = $colors[abs(crc32($title)) % count($colors)];

    $lines = [""];
    foreach (preg_split('/\s+/u', trim($title)) as $word) {
        $i = count($lines) - 1;
        $try = trim($lines[$i] . " " . $word);
        if ($lines[$i] !== "" && mb_strlen($try) > 14) {
            $lines[] = $word;
        } else {
            $lines[$i] = $try;
        }
    }
    if (count($lines) > 6) {
        $lines = array_slice($lines, 0, 6);
        $lines[5] .= "…";
    }

    $x = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES | ENT_XML1, "UTF-8");
    $fit = fn(string $t, int $max): string => mb_strlen($t) > $max ? ' textLength="168" lengthAdjust="spacingAndGlyphs"' : "";

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 300" width="200" height="300">'
         . '<rect width="200" height="300" fill="' . $color . '"/>'
         . '<rect width="10" height="300" fill="#000" opacity=".25"/>'
         . '<rect x="18" y="10" width="174" height="280" fill="none" stroke="#f3e3b5" stroke-width="1.5"/>'
         . '<g fill="#fff" font-family="Georgia, serif" text-anchor="middle">';
    $y = 120 - (count($lines) - 1) * 13;
    foreach ($lines as $line) {
        $svg .= '<text x="105" y="' . $y . '" font-size="20" font-weight="bold"' . $fit($line, 14) . '>' . $x($line) . '</text>';
        $y += 26;
    }
    $svg .= '<text x="105" y="262" font-size="13" fill="#f3e3b5"' . $fit($author, 24) . '>' . $x($author) . '</text></g></svg>';

    return "data:image/svg+xml;base64," . base64_encode($svg);
}

/** Script tìm bìa thật (Google Books, Open Library), chỉ chèn một lần mỗi trang. */
function real_cover_script(): string
{
    static $done = false;
    if ($done) {
        return "";
    }
    $done = true;
    return <<<'HTML'
<script>
document.addEventListener("DOMContentLoaded", async () => {
    const norm = s => (s || "").normalize("NFC").toLowerCase().replace(/[^\p{L}\p{N}]+/gu, " ").trim();
    const same = (a, b) => norm(a) === norm(b) || norm(a).startsWith(norm(b) + " ");
    const get = async url => { const r = await fetch(url); if (!r.ok) throw new Error(r.status); return r.json(); };
    const google = async (t, a) => {
        let q = 'intitle:"' + t + '"';
        if (a && a !== "Nhiều tác giả") q += ' inauthor:"' + a + '"';
        const d = await get("https://www.googleapis.com/books/v1/volumes?maxResults=5&q=" + encodeURIComponent(q));
        const hit = (d.items || []).map(i => i.volumeInfo).find(v => v.imageLinks && same(v.title, t));
        return hit ? hit.imageLinks.thumbnail.replace("http://", "https://") : null;
    };
    const openLib = async (t, a) => {
        const q = new URLSearchParams({ title: t, limit: 5, fields: "title,cover_i" });
        if (a && a !== "Nhiều tác giả") q.set("author", a);
        const d = await get("https://openlibrary.org/search.json?" + q);
        const hit = (d.docs || []).find(b => b.cover_i && same(b.title, t));
        return hit ? "https://covers.openlibrary.org/b/id/" + hit.cover_i + "-M.jpg" : null;
    };
    for (const img of document.querySelectorAll("img[data-find]")) {
        const t = img.alt, a = img.dataset.author, key = "bia:" + t + "|" + a;
        let url = null;
        try { url = localStorage.getItem(key); } catch (e) {}
        for (const source of [google, openLib]) {
            if (url) break;
            try { url = await source(t, a); } catch (e) {}
        }
        if (url) {
            img.src = url;
            try { localStorage.setItem(key, url); } catch (e) {}
        }
    }
});
</script>
HTML;
}

function book_cover_html(array $book, string $classes = "h-40 w-full", string $root = "../"): string
{
    $title = (string)($book["title"] ?? "?");
    $auto = generated_cover_uri($title, (string)($book["author"] ?? ""));
    $url = cover_url($book["cover_image"] ?? null, $root) ?? $auto;

    $find = empty($book["cover_image"]) ? ' data-find data-author="' . e($book["author"] ?? "") . '"' : "";

    return real_cover_script() . '<img' . $find . ' src="' . e($url) . '" alt="' . e($title) . '" class="' . $classes . ' object-contain bg-slate-100" style="object-fit:contain" loading="lazy" data-fb="' . e($auto) . '" onerror="this.onerror=null;this.src=this.dataset.fb">';
}

function icon(string $name, string $class = "h-5 w-5"): string
{
    static $paths = [
        "home" => "m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25",
        "inbox" => "M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H6.911a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661Z",
        "book" => "M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25",
        "tag" => "M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3ZM6 6h.008v.008H6V6Z",
        "users" => "M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z",
        "return" => "M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3",
        "chart" => "M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z",
        "search" => "m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z",
        "clock" => "M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z",
        "money" => "M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z",
        "bell" => "M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0",
        "user" => "M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z",
        "logout" => "M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75",
        "plus" => "M12 4.5v15m7.5-7.5h-15",
        "cube" => "m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9",
        "login" => "M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25",
        "shield" => "M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z",
        "userplus" => "M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z",
        "chevl" => "M15.75 19.5 8.25 12l7.5-7.5",
        "chevr" => "m8.25 4.5 7.5 7.5-7.5 7.5",
        "menu" => "M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5",
        "bookmark" => "M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z",
        "list" => "M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z",
    ];
    $d = $paths[$name] ?? $paths["list"];
    return '<svg class="' . $class . '" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';
}

function vn_weekday(?int $w = null): string
{
    $names = ["Chủ nhật", "Thứ hai", "Thứ ba", "Thứ tư", "Thứ năm", "Thứ sáu", "Thứ bảy"];
    return $names[$w ?? (int)date("w")];
}

function initial_of(string $name): string
{
    $name = trim($name);
    return $name === "" ? "?" : mb_strtoupper(mb_substr($name, 0, 1));
}

function stat_card(string $iconName, string $tint, string $label, string $value, string $note, string $noteIcon = "clock"): string
{
    return '<div class="rounded-lg bg-white px-6 pt-5 pb-4 shadow-[0_2px_12px_rgba(60,90,140,0.08)]">'
        . '<div class="flex items-start justify-between gap-3">'
        . '<div class="flex h-12 w-12 items-center justify-center rounded-lg ' . $tint . '">' . icon($iconName, "h-7 w-7") . '</div>'
        . '<div class="text-right"><div class="text-[13px] text-slate-600">' . e($label) . '</div><div class="mt-0.5 text-3xl font-medium text-slate-800">' . e($value) . '</div></div>'
        . '</div>'
        . '<div class="mt-5 flex items-center gap-2 text-xs text-slate-400">' . icon($noteIcon, "h-3.5 w-3.5") . e($note) . '</div>'
        . '</div>';
}


// ===================== Phân trang & tìm kiếm =====================

function like_param(string $q): string
{
    return "%" . addcslashes($q, "%_\\") . "%";
}

function paginate(int $total, int $page, int $perPage = PER_PAGE): array
{
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min(max(1, $page), $pages);
    return [$page, $pages, ($page - 1) * $perPage];
}

function pager_html(int $page, int $pages, array $params = []): string
{
    if ($pages <= 1) {
        return "";
    }
    unset($params["page"]);
    $link = function (int $p, string $label, string $cls = "") use ($params): string {
        $url = "?" . http_build_query($params + ["page" => $p]);
        return '<a href="' . e($url) . '" class="pg ' . $cls . '">' . $label . '</a>';
    };
    $out = '<nav class="mt-5 flex flex-wrap items-center gap-1.5" aria-label="Phân trang">';
    $out .= $page > 1 ? $link($page - 1, "‹ Trước") : '<span class="pg pg-off">‹ Trước</span>';
    $shown = [];
    foreach ([1, $page - 2, $page - 1, $page, $page + 1, $page + 2, $pages] as $p) {
        if ($p >= 1 && $p <= $pages) {
            $shown[$p] = true;
        }
    }
    ksort($shown);
    $prev = 0;
    foreach (array_keys($shown) as $p) {
        if ($p - $prev > 1) {
            $out .= '<span class="px-1 text-slate-400">…</span>';
        }
        $out .= $link($p, (string)$p, $p === $page ? "pg-active" : "");
        $prev = $p;
    }
    $out .= $page < $pages ? $link($page + 1, "Sau ›") : '<span class="pg pg-off">Sau ›</span>';
    return $out . '</nav>';
}

// ===================== Tải tệp lên =====================

function upload_overflow(): bool
{
    return ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && empty($_POST) && empty($_FILES)
        && (int)($_SERVER["CONTENT_LENGTH"] ?? 0) > 0;
}

/** Kiểm tra (chưa lưu) tệp tải lên. $mimeToExt: ["application/pdf" => "pdf"] */
function upload_prepare(string $key, array $mimeToExt, int $maxMb): array
{
    $f = $_FILES[$key] ?? null;
    if (!$f || ($f["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ["status" => "none"];
    }
    if (in_array($f["error"], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        return ["status" => "error", "message" => "Tệp vượt quá giới hạn tải lên của máy chủ (upload_max_filesize trong php.ini)."];
    }
    if ($f["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($f["tmp_name"])) {
        return ["status" => "error", "message" => "Tải tệp lên thất bại. Vui lòng thử lại."];
    }
    if ($f["size"] > $maxMb * 1048576) {
        return ["status" => "error", "message" => "Tệp vượt quá $maxMb MB."];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]);
    if (!isset($mimeToExt[$mime])) {
        return ["status" => "error", "message" => "Định dạng tệp không được hỗ trợ."];
    }
    return ["status" => "ok", "tmp" => $f["tmp_name"], "ext" => $mimeToExt[$mime]];
}

function upload_store(array $prep, string $dir): ?string
{
    if (($prep["status"] ?? "") !== "ok") {
        return null;
    }
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return null;
    }
    $name = bin2hex(random_bytes(12)) . "." . $prep["ext"];
    return move_uploaded_file($prep["tmp"], $dir . "/" . $name) ? $name : null;
}

/** Chỉ xoá tệp do hệ thống tự đặt tên (24 ký tự hex + đuôi), không đụng tệp khác. */
function delete_stored(string $dir, ?string $name): void
{
    if ($name && preg_match('/^[a-f0-9]{24}\.[a-z0-9]{3,4}$/', $name)) {
        $path = $dir . "/" . $name;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

// ===================== Bảo mật tài khoản =====================

function client_ip(): string
{
    return substr($_SERVER["REMOTE_ADDR"] ?? "", 0, 45);
}

function login_key(string $email): string
{
    return mb_substr(mb_strtolower(trim($email)), 0, 150);
}

function login_locked(PDO $conn, string $email): bool
{
    $win = (int)LOGIN_LOCK_MINUTES;
    $stmt = $conn->prepare("SELECT COUNT(*) FROM login_attempts WHERE email = :e AND attempted_at > DATE_SUB(NOW(), INTERVAL $win MINUTE)");
    $stmt->execute([":e" => login_key($email)]);
    if ((int)$stmt->fetchColumn() >= LOGIN_MAX_ATTEMPTS) {
        return true;
    }
    // Giới hạn rộng hơn theo IP để chặn dò nhiều tài khoản (nhưng không khoá cả mạng LAN chung)
    $stmt = $conn->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND attempted_at > DATE_SUB(NOW(), INTERVAL $win MINUTE)");
    $stmt->execute([":ip" => client_ip()]);
    return (int)$stmt->fetchColumn() >= LOGIN_MAX_ATTEMPTS * 4;
}

function login_failed(PDO $conn, string $email): void
{
    $conn->prepare("INSERT INTO login_attempts (email, ip) VALUES (:e, :ip)")
         ->execute([":e" => login_key($email), ":ip" => client_ip()]);
    $conn->exec("DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 1 DAY)");
}

function login_cleared(PDO $conn, string $email): void
{
    $conn->prepare("DELETE FROM login_attempts WHERE email = :e")->execute([":e" => login_key($email)]);
}

function random_password(int $length = 10): string
{
    $alphabet = "abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $max = strlen($alphabet) - 1;
    $out = "";
    for ($i = 0; $i < $length; $i++) {
        $out .= $alphabet[random_int(0, $max)];
    }
    return $out;
}

/** Mật khẩu tạm chỉ hiển thị một lần, trên trang kế tiếp (không dùng toast vì tự biến mất). */
function set_secret(string $title, string $password): void
{
    $_SESSION["secret"] = ["title" => $title, "password" => $password];
}

function secret_box_html(): string
{
    $secret = $_SESSION["secret"] ?? null;
    unset($_SESSION["secret"]);
    if (!$secret) {
        return "";
    }
    return '<div class="notice notice-warn mb-5"><div class="font-semibold">' . e($secret["title"]) . '</div>'
        . '<div class="mt-1">Mật khẩu tạm: <code class="rounded bg-white px-2 py-0.5 text-base font-semibold tracking-wide text-slate-900">' . e($secret["password"]) . '</code></div>'
        . '<div class="mt-1 text-xs">Hãy gửi cho người dùng qua kênh an toàn. Mật khẩu chỉ hiện một lần; người dùng sẽ bị yêu cầu đổi mật khẩu ở lần đăng nhập đầu tiên.</div></div>';
}

// ===================== Quy tắc mượn sách =====================

/** Lý do độc giả bị tạm khoá mượn thêm (quá hạn / nợ phạt), hoặc null nếu được mượn. */
function reader_restriction(PDO $conn, int $readerId): ?string
{
    $stmt = $conn->prepare("
        SELECT COUNT(*) FROM borrow_records br JOIN borrow_requests req ON br.request_id = req.id
        WHERE req.reader_id = :id AND br.status = 'borrowing' AND br.due_date < CURDATE()
    ");
    $stmt->execute([":id" => $readerId]);
    $overdue = (int)$stmt->fetchColumn();
    if ($overdue > 0) {
        return "Bạn đang có $overdue cuốn sách quá hạn. Hãy trả sách trước khi mượn thêm.";
    }

    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(f.amount), 0) FROM fines f
        JOIN borrow_records br ON f.borrow_record_id = br.id JOIN borrow_requests req ON br.request_id = req.id
        WHERE req.reader_id = :id AND f.status = 'unpaid'
    ");
    $stmt->execute([":id" => $readerId]);
    $unpaid = (float)$stmt->fetchColumn();
    if ($unpaid > 0) {
        return "Bạn còn khoản phạt chưa thanh toán (" . money($unpaid) . "). Hãy nộp phạt tại thư viện trước khi mượn thêm.";
    }
    return null;
}

/** Số sách đang mượn + yêu cầu đang chờ duyệt. */
function reader_active_count(PDO $conn, int $readerId): int
{
    $stmt = $conn->prepare("
        SELECT
          (SELECT COUNT(*) FROM borrow_records br JOIN borrow_requests req ON br.request_id = req.id
            WHERE req.reader_id = :a AND br.status = 'borrowing')
          +
          (SELECT COUNT(*) FROM borrow_requests WHERE reader_id = :b AND status = 'pending')
    ");
    $stmt->execute([":a" => $readerId, ":b" => $readerId]);
    return (int)$stmt->fetchColumn();
}

/** Trạng thái của từng đầu sách đối với độc giả: [book_id => "borrowing" | "pending"]. */
function reader_book_states(PDO $conn, int $readerId): array
{
    $states = [];
    $stmt = $conn->prepare("SELECT req.book_id FROM borrow_records br JOIN borrow_requests req ON br.request_id = req.id WHERE req.reader_id = :id AND br.status = 'borrowing'");
    $stmt->execute([":id" => $readerId]);
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $bid) {
        $states[(int)$bid] = "borrowing";
    }
    $stmt = $conn->prepare("SELECT book_id FROM borrow_requests WHERE reader_id = :id AND status = 'pending'");
    $stmt->execute([":id" => $readerId]);
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $bid) {
        $states[(int)$bid] ??= "pending";
    }
    return $states;
}
