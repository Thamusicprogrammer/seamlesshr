<?php
/**
 * ============================================================
 *  Candlelight Foundation — HR Platform
 *  includes/config.php
 *  Central configuration file — load this first on every page
 * ============================================================
 */

// ── Prevent direct browser access ───────────────────────────────────────────
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403);
    exit('Direct access forbidden.');
}


// ════════════════════════════════════════════════════════════════════════════
//  1. ENVIRONMENT
// ════════════════════════════════════════════════════════════════════════════

/**
 * Set to 'development', 'staging', or 'production'.
 * Controls error reporting, debug output, and dev-only UI hints.
 *
 * Override via environment variable:
 *   export APP_ENV=production
 */
define('APP_ENV', getenv('APP_ENV') ?: 'development');

// Error reporting — verbose in dev, silent in production
if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(0);
} else {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}


// ════════════════════════════════════════════════════════════════════════════
//  2. DATABASE
// ════════════════════════════════════════════════════════════════════════════

define('DB_HOST',    getenv('DB_HOST')    ?: 'localhost');
define('DB_PORT',    getenv('DB_PORT')    ?: '3306');
define('DB_NAME',    getenv('DB_NAME')    ?: 'candlelight_hr');
define('DB_USER',    getenv('DB_USER')    ?: 'root');
define('DB_PASS',    getenv('DB_PASS')    ?: '');
define('DB_CHARSET', 'utf8mb4');

// PDO DSN (used by db.php)
define('DB_DSN', sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
));


// ════════════════════════════════════════════════════════════════════════════
//  3. APPLICATION
// ════════════════════════════════════════════════════════════════════════════

define('APP_NAME',      'Candlelight HR Platform');
define('APP_SHORT',     'CLSN HR');
define('APP_VERSION',   '1.0.0');
define('APP_TIMEZONE',  'Africa/Lagos');
define('APP_LOCALE',    'en_NG');
define('APP_CURRENCY',  'NGN');
define('APP_CURRENCY_SYMBOL', '₦');

// Base URL — trailing slash always included
$_base_url = getenv('APP_URL') ?: (
    (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
    . '/hr-platform'
);
define('APP_URL', rtrim($_base_url, '/') . '/');
unset($_base_url);

// Organisation info
define('ORG_NAME',    'Candlelight Foundation for Children with Special Needs');
define('ORG_SHORT',   'Candlelight Foundation');
define('ORG_EMAIL',   'hr@candlelightspecialneeds.org');
define('ORG_WEBSITE', 'https://candlelightspecialneeds.org');
define('ORG_PHONE',   '');       // fill in when available
define('ORG_ADDRESS', '');       // fill in when available

// Set timezone globally
date_default_timezone_set(APP_TIMEZONE);


// ════════════════════════════════════════════════════════════════════════════
//  4. PATHS  (absolute filesystem paths — no trailing slash)
// ════════════════════════════════════════════════════════════════════════════

define('ROOT_PATH',     dirname(__DIR__));                          // /var/www/hr-platform
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('CLASSES_PATH',  ROOT_PATH . '/classes');
define('ASSETS_PATH',   ROOT_PATH . '/assets');
define('UPLOADS_PATH',  ROOT_PATH . '/uploads');
define('LOGS_PATH',     ROOT_PATH . '/logs');
define('TEMP_PATH',     ROOT_PATH . '/uploads/temp');
define('DATABASE_PATH', ROOT_PATH . '/database');

// Upload sub-directories
define('UPLOAD_AVATARS',    UPLOADS_PATH . '/avatars');
define('UPLOAD_DOCUMENTS',  UPLOADS_PATH . '/documents');
define('UPLOAD_PAYSLIPS',   UPLOADS_PATH . '/payslips');

// Log files
define('LOG_ERROR',   LOGS_PATH . '/error.log');
define('LOG_AUDIT',   LOGS_PATH . '/audit.log');
define('LOG_PAYROLL', LOGS_PATH . '/payroll.log');
define('LOG_ACCESS',  LOGS_PATH . '/access.log');


// ════════════════════════════════════════════════════════════════════════════
//  5. SESSION
// ════════════════════════════════════════════════════════════════════════════

define('SESSION_NAME',     'CLSN_HR_SESSION');
define('SESSION_LIFETIME', 3600);           // 1 hour idle timeout (seconds)
define('REMEMBER_ME_DAYS', 30);             // "Keep me signed in" cookie lifetime
define('SESSION_PATH',     '/');
define('SESSION_SECURE',   APP_ENV === 'production'); // HTTPS-only in production
define('SESSION_HTTPONLY',  true);
define('SESSION_SAMESITE',  'Strict');


// ════════════════════════════════════════════════════════════════════════════
//  6. SECURITY
// ════════════════════════════════════════════════════════════════════════════

define('BCRYPT_COST',          12);         // password_hash cost factor
define('MAX_LOGIN_ATTEMPTS',    5);         // before account lockout
define('LOCKOUT_DURATION',    900);         // 15 minutes in seconds
define('CSRF_TOKEN_LENGTH',    32);         // bytes (hex = 64 chars)
define('CSRF_TOKEN_EXPIRY',  3600);         // 1 hour
define('PASSWORD_MIN_LENGTH',   8);
define('TWO_FA_ISSUER',       APP_SHORT);   // shown in authenticator apps


// ════════════════════════════════════════════════════════════════════════════
//  7. FILE UPLOADS
// ════════════════════════════════════════════════════════════════════════════

define('MAX_FILE_SIZE',       10 * 1024 * 1024);   // 10 MB in bytes
define('MAX_AVATAR_SIZE',      2 * 1024 * 1024);   //  2 MB in bytes

define('ALLOWED_DOC_EXTENSIONS', serialize([
    'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv'
]));

define('ALLOWED_IMAGE_EXTENSIONS', serialize([
    'jpg', 'jpeg', 'png', 'gif', 'webp'
]));

define('ALLOWED_MIME_TYPES', serialize([
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'text/plain',
    'text/csv',
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
]));


// ════════════════════════════════════════════════════════════════════════════
//  8. PAGINATION & DISPLAY
// ════════════════════════════════════════════════════════════════════════════

define('RECORDS_PER_PAGE',   25);
define('MAX_RECORDS_EXPORT', 10000);   // max rows in a single CSV/Excel export
define('DATE_FORMAT',        'd M Y'); // e.g. 15 Jan 2025
define('DATE_FORMAT_INPUT',  'Y-m-d'); // HTML date input value format
define('TIME_FORMAT',        'H:i');   // 24-hour
define('DATETIME_FORMAT',    'd M Y, H:i');


// ════════════════════════════════════════════════════════════════════════════
//  9. EMAIL (SMTP via PHPMailer)
// ════════════════════════════════════════════════════════════════════════════

define('MAIL_HOST',       getenv('MAIL_HOST')       ?: 'smtp.gmail.com');
define('MAIL_PORT',       getenv('MAIL_PORT')       ?: 587);
define('MAIL_USERNAME',   getenv('MAIL_USERNAME')   ?: '');
define('MAIL_PASSWORD',   getenv('MAIL_PASSWORD')   ?: '');
define('MAIL_ENCRYPTION', getenv('MAIL_ENCRYPTION') ?: 'tls');   // 'tls' or 'ssl'
define('MAIL_FROM_EMAIL', getenv('MAIL_FROM_EMAIL') ?: ORG_EMAIL);
define('MAIL_FROM_NAME',  getenv('MAIL_FROM_NAME')  ?: ORG_SHORT . ' HR');
define('MAIL_REPLY_TO',   getenv('MAIL_REPLY_TO')   ?: ORG_EMAIL);


// ════════════════════════════════════════════════════════════════════════════
//  10. PAYROLL
// ════════════════════════════════════════════════════════════════════════════

define('PAYROLL_CURRENCY',      APP_CURRENCY);
define('PAYROLL_TAX_AUTHORITY', 'FIRS');        // Federal Inland Revenue Service
define('PAYROLL_PENSION_RATE',   8.0);          // Employee pension contribution %
define('PAYROLL_EMPLOYER_PENSION', 10.0);       // Employer pension contribution %

// Nigeria PAYE tax brackets (income per annum in NGN)
// Format: [annual_income_threshold, rate_percent]
// Source: Finance Act — update if brackets change
define('PAYE_BRACKETS', serialize([
    ['threshold' => 300_000,   'rate' => 7],
    ['threshold' => 600_000,   'rate' => 11],
    ['threshold' => 1_100_000, 'rate' => 15],
    ['threshold' => 1_600_000, 'rate' => 19],
    ['threshold' => 3_200_000, 'rate' => 21],
    ['threshold' => PHP_INT_MAX, 'rate' => 24],
]));

// Consolidated Relief Allowance (CRA) — per Finance Act
define('PAYE_CRA_FIXED',      200_000);   // NGN fixed component per year
define('PAYE_CRA_PERCENTAGE',      20);   // % of gross income
define('PAYE_MIN_TAX_RATE',         1);   // minimum tax % if CRA reduces tax to 0


// ════════════════════════════════════════════════════════════════════════════
//  11. LEAVE DEFAULTS
// ════════════════════════════════════════════════════════════════════════════

define('LEAVE_ANNUAL_DEFAULT',    21);   // days per year
define('LEAVE_SICK_DEFAULT',      10);
define('LEAVE_MATERNITY_DEFAULT', 84);   // 12 weeks
define('LEAVE_PATERNITY_DEFAULT',  7);


// ════════════════════════════════════════════════════════════════════════════
//  12. ROLES  (must match `roles.name` column in database)
// ════════════════════════════════════════════════════════════════════════════

define('ROLE_SUPER_ADMIN', 'super_admin');
define('ROLE_HR_MANAGER',  'hr_manager');
define('ROLE_MANAGER',     'manager');
define('ROLE_EMPLOYEE',    'employee');

// Roles allowed to access the admin panel
define('ADMIN_ROLES', serialize([ROLE_SUPER_ADMIN, ROLE_HR_MANAGER]));


// ════════════════════════════════════════════════════════════════════════════
//  13. PDF GENERATION
// ════════════════════════════════════════════════════════════════════════════

define('PDF_LIBRARY',  'dompdf');   // 'dompdf' or 'tcpdf'
define('PDF_FONT',     'helvetica');
define('PDF_PAPER',    'A4');
define('PDF_ORIENTATION', 'portrait');


// ════════════════════════════════════════════════════════════════════════════
//  14. NOTIFICATIONS
// ════════════════════════════════════════════════════════════════════════════

define('NOTIFY_LEAVE_REQUEST',    true);
define('NOTIFY_LEAVE_APPROVED',   true);
define('NOTIFY_LEAVE_REJECTED',   true);
define('NOTIFY_PAYSLIP_READY',    true);
define('NOTIFY_REVIEW_DUE',       true);
define('NOTIFY_PROBATION_END',    true);
define('NOTIFY_CONTRACT_EXPIRY',  true);
define('NOTIFY_DAYS_BEFORE_EXPIRY', 30);  // days before contract/doc expiry to notify


// ════════════════════════════════════════════════════════════════════════════
//  15. BRANDING  (referenced in PDF headers, email templates, etc.)
// ════════════════════════════════════════════════════════════════════════════

define('BRAND_PRIMARY',   '#FFA726');   // gold
define('BRAND_SECONDARY', '#1A237E');   // navy
define('BRAND_LOGO_URL',  APP_URL . 'assets/images/logo.svg');


// ════════════════════════════════════════════════════════════════════════════
//  16. HELPER: APP DEBUG (shorthand for dev checks)
// ════════════════════════════════════════════════════════════════════════════

define('APP_DEBUG', APP_ENV !== 'production');


// ════════════════════════════════════════════════════════════════════════════
//  17. AUTOLOAD CORE INCLUDES  (each wrapped so a missing file never crashes)
// ════════════════════════════════════════════════════════════════════════════

$_coreIncludes = ['functions.php','db.php','session.php','auth.php','security.php'];
foreach ($_coreIncludes as $_file) {
    $_path = INCLUDES_PATH . '/' . $_file;
    if (file_exists($_path)) require_once $_path;
}
unset($_coreIncludes, $_file, $_path);

// ── Stubs: prevent fatal errors when includes/ not yet in place ──────────────
if (!function_exists('e')) {
    function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); }
}
if (!function_exists('isLoggedIn')) {
    function isLoggedIn(): bool { return !empty($_SESSION['user_id']); }
}
if (!function_exists('requireLogin')) {
    function requireLogin(): void {
        if (empty($_SESSION['user_id'])) { header('Location: ' . APP_URL . 'login.php'); exit; }
    }
}
if (!function_exists('requireAdmin')) {
    function requireAdmin(): void {
        if (empty($_SESSION['user_id'])) { header('Location: ' . APP_URL . 'login.php'); exit; }
        if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager'], true)) {
            header('Location: ' . APP_URL . '403.php'); exit;
        }
    }
}
if (!function_exists('currentUser')) {
    function currentUser(): array {
        return [
            'id'          => $_SESSION['user_id']    ?? null,
            'username'    => $_SESSION['username']    ?? '',
            'email'       => $_SESSION['email']       ?? '',
            'role'        => $_SESSION['role']         ?? '',
            'role_name'   => $_SESSION['role_name']    ?? '',
            'full_name'   => $_SESSION['full_name']    ?? 'User',
            'employee_id' => $_SESSION['employee_id']  ?? null,
            'avatar'      => $_SESSION['avatar']       ?? null,
        ];
    }
}
if (!function_exists('isSuperAdmin')) {
    function isSuperAdmin(): bool { return ($_SESSION['role'] ?? '') === 'super_admin'; }
}
if (!function_exists('sendSecurityHeaders')) {
    function sendSecurityHeaders(): void {
        if (!headers_sent()) {
            header('X-Frame-Options: DENY');
            header('X-Content-Type-Options: nosniff');
        }
    }
}
if (!function_exists('csrfToken')) {
    function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
}
if (!function_exists('formatCurrency')) {
    function formatCurrency(float|int|string $amount, bool $symbol = true): string {
        return ($symbol ? '₦' : '') . number_format((float)$amount, 2);
    }
}
if (!function_exists('formatDate')) {
    function formatDate(?string $date, string $fmt = 'd M Y'): string {
        if (empty($date)) return '—';
        try { return (new DateTime($date))->format($fmt); } catch (Exception) { return '—'; }
    }
}
if (!function_exists('avatarUrl')) {
    function avatarUrl(?string $path, string $name = ''): string {
        return 'https://ui-avatars.com/api/?name=' . urlencode($name ?: 'User') . '&background=1A237E&color=FFA726&bold=true&size=128';
    }
}
if (!function_exists('statusColor')) {
    function statusColor(string $s): string {
        return match(strtolower($s)) {
            'active','approved','completed','paid','present' => 'bg-green-100 text-green-800',
            'pending','draft','processing'                   => 'bg-yellow-100 text-yellow-800',
            'inactive','rejected','cancelled','terminated'   => 'bg-red-100 text-red-800',
            default                                          => 'bg-gray-100 text-gray-700',
        };
    }
}
if (!function_exists('statusBadge')) {
    function statusBadge(string $s): string {
        $label = ucwords(str_replace(['-','_'],' ',$s));
        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . statusColor($s) . '">' . $label . '</span>';
    }
}
if (!function_exists('unreadNotificationCount')) {
    function unreadNotificationCount(): int {
        if (!function_exists('db') || empty($_SESSION['user_id'])) return 0;
        try { return (int) db()->fetchColumn('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0', [$_SESSION['user_id']]); }
        catch (Throwable) { return 0; }
    }
}