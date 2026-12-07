<?php
/**
 * Shared helpers: session, auth guard, CSRF, flash messages, audit log.
 * Every page starts with:  require_once __DIR__ . '/../includes/functions.php';
 */

require_once __DIR__ . '/../config/database.php';

/** Turn on while testing admin pages BEFORE login.php exists. Keep false when submitting. */
const DEV_AUTO_ADMIN = true;

const LOGIN_PAGE = 'login.php';      // rename target once login is converted
const MAX_PDF_MB = 25;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (DEV_AUTO_ADMIN && empty($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;          // admin01 from spmcentre.sql
    $_SESSION['role']    = 'Admin';
    $_SESSION['name']    = 'Sarah Ahmad';
}

/* ---------- output ---------- */

/** Escape for HTML. Use on EVERY value printed from the database or the URL. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ---------- auth ---------- */

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'Admin';
}

/** Put at the top of every admin page. Non-admins are sent to login. */
function require_admin(): void
{
    if (!is_logged_in()) {
        redirect(LOGIN_PAGE);
    }
    if (!is_admin()) {
        http_response_code(403);
        exit('403 - Admins only.');
    }
}

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

/* ---------- CSRF (for every POST form) ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Invalid or expired form. Go back, refresh the page and try again.');
    }
}

/* ---------- flash messages (one-time banner after redirect) ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_render(): string
{
    $html = '';
    foreach ($_SESSION['flash'] ?? [] as $f) {
        $cls = $f['type'] === 'error' ? 'alert alert-error' : 'alert alert-success';
        $html .= '<div class="' . $cls . '" role="alert">' . e($f['message']) . '</div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

/* ---------- audit log (BR-04) ---------- */

/**
 * Write one row to audit_logs.
 * $type must be one of the ENUM values in the schema:
 * Register, Login, Logout, Update Profile, Preview, Download,
 * Download Scheme, Upload, Edit, Delete.
 */
function log_activity(string $type, ?int $paperId, string $description, ?int $userId = null): void
{
    $stmt = db()->prepare(
        'INSERT INTO audit_logs (user_id, paper_id, activity_type, activity_description)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $userId ?? current_user_id(),
        $paperId,
        $type,
        mb_substr($description, 0, 255),
    ]);
}

/* ---------- small formatting helpers ---------- */

function format_minutes(?int $min): string
{
    if ($min === null) return '—';
    $h = intdiv($min, 60);
    $m = $min % 60;
    return $h > 0 ? ($m > 0 ? "{$h}h {$m}m" : "{$h}h") : "{$m}m";
}

function format_size_kb(?int $kb): string
{
    if ($kb === null) return '—';
    return $kb >= 1024 ? number_format($kb / 1024, 1) . ' MB' : $kb . ' KB';
}
