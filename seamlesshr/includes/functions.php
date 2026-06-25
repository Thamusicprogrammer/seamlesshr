<?php
/**
 * ============================================================
 *  includes/functions.php
 *  Global helper functions — available everywhere after config
 * ============================================================
 */

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403); exit('Direct access forbidden.');
}


// ════════════════════════════════════════════════════════════════════════════
//  CURRENCY & NUMBER FORMATTING
// ════════════════════════════════════════════════════════════════════════════

/**
 * Format a number as Nigerian Naira.
 * formatCurrency(150000) → "₦150,000.00"
 */
function formatCurrency(float|int|string $amount, bool $symbol = true): string
{
    $formatted = number_format((float) $amount, 2);
    return $symbol ? APP_CURRENCY_SYMBOL . $formatted : $formatted;
}

/**
 * Format a large number with short suffix.
 * formatShortNumber(1500000) → "1.5M"
 */
function formatShortNumber(float|int $num): string
{
    if ($num >= 1_000_000_000) return round($num / 1_000_000_000, 1) . 'B';
    if ($num >= 1_000_000)     return round($num / 1_000_000,     1) . 'M';
    if ($num >= 1_000)         return round($num / 1_000,         1) . 'K';
    return (string) $num;
}

/**
 * Format file size in human-readable form.
 * formatBytes(1048576) → "1 MB"
 */
function formatBytes(int $bytes, int $precision = 1): string
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i     = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, $precision) . ' ' . $units[$i];
}

/**
 * Parse a currency string back to float.
 * parseCurrency("₦150,000.00") → 150000.00
 */
function parseCurrency(string $value): float
{
    return (float) preg_replace('/[^0-9.]/', '', $value);
}


// ════════════════════════════════════════════════════════════════════════════
//  DATE & TIME HELPERS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Format a date string or timestamp for display.
 * formatDate('2025-01-15') → "15 Jan 2025"
 */
function formatDate(string|int|null $date, string $format = DATE_FORMAT): string
{
    if (empty($date)) return '—';
    try {
        $dt = is_numeric($date)
            ? (new DateTime())->setTimestamp((int) $date)
            : new DateTime($date);
        return $dt->format($format);
    } catch (Exception) {
        return '—';
    }
}

/**
 * Format a datetime string for display.
 */
function formatDateTime(string|int|null $datetime): string
{
    return formatDate($datetime, DATETIME_FORMAT);
}

/**
 * Human-readable time difference.
 * timeAgo('2025-01-10 08:00:00') → "5 days ago"
 */
function timeAgo(string|int $datetime): string
{
    $time   = is_numeric($datetime) ? (int) $datetime : strtotime($datetime);
    $diff   = time() - $time;

    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff / 60)   . ' minute'  . (floor($diff / 60)   !== 1 ? 's' : '') . ' ago';
    if ($diff < 86400)  return floor($diff / 3600)  . ' hour'    . (floor($diff / 3600)  !== 1 ? 's' : '') . ' ago';
    if ($diff < 604800) return floor($diff / 86400) . ' day'     . (floor($diff / 86400) !== 1 ? 's' : '') . ' ago';
    if ($diff < 2592000) return floor($diff / 604800) . ' week'   . (floor($diff / 604800) !== 1 ? 's' : '') . ' ago';
    if ($diff < 31536000) return floor($diff / 2592000) . ' month' . (floor($diff / 2592000) !== 1 ? 's' : '') . ' ago';
    return floor($diff / 31536000) . ' year' . (floor($diff / 31536000) !== 1 ? 's' : '') . ' ago';
}

/**
 * Calculate number of working days between two dates (Mon–Fri).
 */
function workingDaysBetween(string $startDate, string $endDate): int
{
    $start = new DateTime($startDate);
    $end   = new DateTime($endDate);
    $end->modify('+1 day'); // include end date
    $days  = 0;

    $interval = new DateInterval('P1D');
    $period   = new DatePeriod($start, $interval, $end);

    foreach ($period as $day) {
        $dow = (int) $day->format('N'); // 1=Mon, 7=Sun
        if ($dow <= 5) $days++;
    }

    return $days;
}

/**
 * Get current financial year as a string.
 * In Nigeria the tax year follows the calendar year.
 */
function currentFinancialYear(): string
{
    return date('Y');
}

/**
 * Check if a date is in the past.
 */
function isPast(string $date): bool
{
    return strtotime($date) < time();
}

/**
 * Check if a date is within N days from now.
 */
function isWithinDays(string $date, int $days): bool
{
    $ts = strtotime($date);
    return $ts >= time() && $ts <= strtotime("+{$days} days");
}


// ════════════════════════════════════════════════════════════════════════════
//  STRING HELPERS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Get initials from a full name.
 * initials('Amaka Okonkwo') → "AO"
 */
function initials(string $name, int $max = 2): string
{
    $parts    = array_filter(explode(' ', trim($name)));
    $initials = '';
    foreach (array_slice($parts, 0, $max) as $part) {
        $initials .= strtoupper(mb_substr($part, 0, 1));
    }
    return $initials ?: '?';
}

/**
 * Truncate a string to a max length, appending ellipsis.
 */
function truncate(string $str, int $max = 80, string $ellipsis = '…'): string
{
    if (mb_strlen($str) <= $max) return $str;
    return mb_substr($str, 0, $max) . $ellipsis;
}

/**
 * Convert snake_case or kebab-case to Title Case.
 * slugToTitle('hr_manager') → "Hr Manager"
 */
function slugToTitle(string $slug): string
{
    return ucwords(str_replace(['_', '-'], ' ', $slug));
}

/**
 * Generate a unique employee number.
 * Format: CLSN-YYYY-NNNN (e.g. CLSN-2025-0042)
 */
function generateEmployeeNumber(): string
{
    $year = date('Y');
    $last = db()->fetchColumn(
        "SELECT employee_number FROM employees
         WHERE employee_number LIKE ? ORDER BY id DESC LIMIT 1",
        ["CLSN-{$year}-%"]
    );

    if ($last) {
        $seq = (int) substr($last, -4) + 1;
    } else {
        $seq = 1;
    }

    return sprintf('CLSN-%s-%04d', $year, $seq);
}

/**
 * Generate a random temporary password.
 */
function generateTempPassword(int $length = 12): string
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%';
    $pass  = '';
    $max   = strlen($chars) - 1;
    for ($i = 0; $i < $length; $i++) {
        $pass .= $chars[random_int(0, $max)];
    }
    return $pass;
}

/**
 * Convert a PHP array to a JSON string safe for inline HTML attributes.
 */
function toJson(mixed $data): string
{
    return htmlspecialchars(
        json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ENT_QUOTES,
        'UTF-8'
    );
}


// ════════════════════════════════════════════════════════════════════════════
//  AVATAR / IMAGE HELPERS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Get employee avatar URL, falling back to an initials-based placeholder URL.
 */
function avatarUrl(?string $avatarPath, string $fullName = ''): string
{
    if ($avatarPath && file_exists(UPLOAD_AVATARS . '/' . $avatarPath)) {
        return APP_URL . 'uploads/avatars/' . urlencode($avatarPath);
    }

    // Use UI Avatars API as fallback
    $name = urlencode($fullName ?: 'HR User');
    return "https://ui-avatars.com/api/?name={$name}&background=1A237E&color=FFA726&bold=true&size=128";
}


// ════════════════════════════════════════════════════════════════════════════
//  STATUS BADGE HELPERS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Return a Tailwind CSS colour class for a given status string.
 */
function statusColor(string $status): string
{
    return match (strtolower($status)) {
        'active', 'approved', 'completed', 'paid', 'present'
            => 'bg-green-100 text-green-800',
        'pending', 'draft', 'processing', 'on-leave'
            => 'bg-yellow-100 text-yellow-800',
        'inactive', 'rejected', 'cancelled', 'terminated', 'absent'
            => 'bg-red-100 text-red-800',
        'suspended', 'late', 'half-day'
            => 'bg-orange-100 text-orange-800',
        'in-progress', 'not-started'
            => 'bg-blue-100 text-blue-800',
        default
            => 'bg-gray-100 text-gray-700',
    };
}

/**
 * Render a status badge span.
 */
function statusBadge(string $status): string
{
    $label = ucwords(str_replace(['-', '_'], ' ', $status));
    $class = statusColor($status);
    return "<span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {$class}\">{$label}</span>";
}


// ════════════════════════════════════════════════════════════════════════════
//  PAGINATION HTML HELPER
// ════════════════════════════════════════════════════════════════════════════

/**
 * Render Bootstrap/Tailwind-compatible pagination links.
 *
 * @param array $meta  Result from Database::paginate()
 * @param string $url  Base URL; page number appended as ?page=N
 */
function renderPagination(array $meta, string $url = ''): string
{
    if ($meta['total_pages'] <= 1) return '';

    $url     = $url ?: strtok($_SERVER['REQUEST_URI'], '?');
    $params  = $_GET;
    $page    = $meta['page'];
    $total   = $meta['total_pages'];
    $html    = '<nav aria-label="Pagination"><ul class="flex items-center gap-1">';

    // Previous
    $prevClass = $meta['has_prev'] ? '' : 'opacity-40 pointer-events-none';
    $prevPage  = $page - 1;
    $params['page'] = $prevPage;
    $html .= "<li><a href=\"{$url}?" . http_build_query($params) . "\" class=\"px-3 py-1.5 rounded-lg text-sm border border-gray-200 hover:bg-gray-50 {$prevClass}\">‹ Prev</a></li>";

    // Page numbers (show window around current page)
    $window = 2;
    for ($i = 1; $i <= $total; $i++) {
        if ($i === 1 || $i === $total || abs($i - $page) <= $window) {
            $active = ($i === $page)
                ? 'bg-navy text-white border-navy'
                : 'border-gray-200 hover:bg-gray-50';
            $params['page'] = $i;
            $html .= "<li><a href=\"{$url}?" . http_build_query($params) . "\" class=\"px-3 py-1.5 rounded-lg text-sm border {$active}\">{$i}</a></li>";
        } elseif (abs($i - $page) === $window + 1) {
            $html .= '<li><span class="px-2 text-gray-400">…</span></li>';
        }
    }

    // Next
    $nextClass = $meta['has_next'] ? '' : 'opacity-40 pointer-events-none';
    $params['page'] = $page + 1;
    $html .= "<li><a href=\"{$url}?" . http_build_query($params) . "\" class=\"px-3 py-1.5 rounded-lg text-sm border border-gray-200 hover:bg-gray-50 {$nextClass}\">Next ›</a></li>";

    $html .= '</ul>';
    $html .= "<p class=\"text-xs text-gray-500 mt-2\">Showing page {$page} of {$total} ({$meta['total']} records)</p>";
    $html .= '</nav>';

    return $html;
}


// ════════════════════════════════════════════════════════════════════════════
//  AUDIT LOGGING
// ════════════════════════════════════════════════════════════════════════════

/**
 * Write an entry to the audit_logs table.
 *
 * @param string $action     e.g. 'UPDATE', 'DELETE', 'LOGIN', 'PAYROLL_RUN'
 * @param string $table      Table affected (empty for non-DB actions)
 * @param int    $recordId   Primary key of affected row
 * @param array  $oldValues  Previous values
 * @param array  $newValues  New values
 */
function auditLog(
    string $action,
    string $table     = '',
    int    $recordId  = 0,
    array  $oldValues = [],
    array  $newValues = []
): void {
    try {
        db()->insert('audit_logs', [
            'user_id'    => $_SESSION['user_id'] ?? null,
            'action'     => strtoupper($action),
            'table_name' => $table,
            'record_id'  => $recordId ?: null,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
        ]);
    } catch (Throwable) {
        // Audit logging should never break the application
    }
}

/**
 * Write a payroll-specific log entry to the log file.
 */
function payrollLog(string $message, array $context = []): void
{
    $entry = sprintf(
        "[%s] [USER:%s] %s %s\n",
        date('Y-m-d H:i:s'),
        $_SESSION['user_id'] ?? 'system',
        $message,
        $context ? '| ' . json_encode($context) : ''
    );
    @error_log($entry, 3, LOG_PAYROLL);
}


// ════════════════════════════════════════════════════════════════════════════
//  NOTIFICATION HELPER
// ════════════════════════════════════════════════════════════════════════════

/**
 * Create an in-app notification for a user.
 */
function createNotification(
    int    $userId,
    string $type,
    string $title,
    string $message,
    string $link = ''
): void {
    try {
        db()->insert('notifications', [
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
        ]);
    } catch (Throwable) {
        // Non-critical — don't break the request
    }
}

/**
 * Get unread notification count for the current user.
 */
function unreadNotificationCount(): int
{
    $userId = $_SESSION['user_id'] ?? 0;
    if (!$userId) return 0;

    try {
        return (int) db()->fetchColumn(
            'SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0',
            [$userId]
        );
    } catch (Throwable) {
        return 0;
    }
}


// ════════════════════════════════════════════════════════════════════════════
//  MISC UTILITIES
// ════════════════════════════════════════════════════════════════════════════

/**
 * Get client IP address (handles proxies / load balancers).
 */
function clientIp(): string
{
    $keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return '0.0.0.0';
}

/**
 * Dump and die (dev only).
 */
function dd(mixed ...$vars): never
{
    if (!APP_DEBUG) exit;
    echo '<pre style="background:#1A237E;color:#FFA726;padding:1rem;border-radius:8px;font-size:13px;">';
    foreach ($vars as $var) {
        var_dump($var);
    }
    echo '</pre>';
    exit;
}

/**
 * Dump without dying (dev only).
 */
function dump(mixed ...$vars): void
{
    if (!APP_DEBUG) return;
    echo '<pre style="background:#1A237E;color:#FFA726;padding:1rem;border-radius:8px;font-size:13px;">';
    foreach ($vars as $var) {
        var_dump($var);
    }
    echo '</pre>';
}