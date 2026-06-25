<?php
/**
 * ============================================================
 *  includes/security.php
 *  CSRF protection, XSS helpers, security headers, rate limiting
 * ============================================================
 */

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403); exit('Direct access forbidden.');
}


// ════════════════════════════════════════════════════════════════════════════
//  SECURITY HEADERS
//  Call sendSecurityHeaders() at the top of any public-facing page.
// ════════════════════════════════════════════════════════════════════════════

function sendSecurityHeaders(): void
{
    if (headers_sent()) return;

    // Prevent clickjacking
    header('X-Frame-Options: DENY');

    // Block MIME sniffing
    header('X-Content-Type-Options: nosniff');

    // Force HTTPS in production
    if (APP_ENV === 'production') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
    }

    // XSS protection (legacy browsers)
    header('X-XSS-Protection: 1; mode=block');

    // Referrer policy
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // Permissions policy — restrict sensitive browser APIs
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

    // Content Security Policy
    // Adjust script-src / style-src as CDN usage changes
    $csp = implode('; ', [
        "default-src 'self'",
        "script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://code.jquery.com",
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
        "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com",
        "img-src 'self' data: blob:",
        "connect-src 'self'",
        "frame-ancestors 'none'",
        "base-uri 'self'",
        "form-action 'self'",
    ]);
    header("Content-Security-Policy: {$csp}");
}


// ════════════════════════════════════════════════════════════════════════════
//  CSRF  (Cross-Site Request Forgery)
// ════════════════════════════════════════════════════════════════════════════

/**
 * Return current CSRF token (generates one if missing).
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token']      = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render a hidden CSRF input field — drop into any <form>.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

/**
 * Validate CSRF token from POST/header. Dies with 403 on failure.
 * Accepts token from POST body or X-CSRF-Token header (for AJAX).
 */
function verifyCsrf(): void
{
    $token = $_POST['csrf_token']
          ?? $_SERVER['HTTP_X_CSRF_TOKEN']
          ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        if (isAjax()) {
            header('Content-Type: application/json');
            exit(json_encode(['success' => false, 'message' => 'CSRF token mismatch. Please refresh and try again.']));
        }
        exit('403 Forbidden — invalid CSRF token.');
    }
}

/**
 * Validate CSRF and return bool instead of dying (useful in forms that
 * want to show an error message rather than a hard exit).
 */
function checkCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}


// ════════════════════════════════════════════════════════════════════════════
//  XSS & OUTPUT ESCAPING
// ════════════════════════════════════════════════════════════════════════════

/**
 * Escape a value for safe HTML output.
 * Use in all <?= ?> echo points.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Escape for use inside a JavaScript string literal.
 */
function ej(mixed $value): string
{
    return json_encode((string) $value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
}

/**
 * Escape for use in a URL parameter.
 */
function eu(mixed $value): string
{
    return urlencode((string) $value);
}

/**
 * Sanitize a string — strip tags, trim whitespace.
 */
function sanitize(mixed $value): string
{
    return trim(strip_tags((string) $value));
}

/**
 * Sanitize an integer.
 */
function sanitizeInt(mixed $value): int
{
    return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
}

/**
 * Sanitize a float.
 */
function sanitizeFloat(mixed $value): float
{
    return (float) filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
}

/**
 * Sanitize an email address.
 */
function sanitizeEmail(mixed $value): string
{
    return strtolower(trim((string) filter_var($value, FILTER_SANITIZE_EMAIL)));
}

/**
 * Sanitize a filename (remove path traversal characters).
 */
function sanitizeFilename(string $filename): string
{
    $name = preg_replace('/[^a-zA-Z0-9._\-]/', '_', basename($filename));
    return ltrim($name, '.');
}


// ════════════════════════════════════════════════════════════════════════════
//  INPUT VALIDATION HELPERS
// ════════════════════════════════════════════════════════════════════════════

function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function isValidDate(string $date, string $format = 'Y-m-d'): bool
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function isValidPhone(string $phone): bool
{
    // Accepts Nigerian formats: +234..., 0...  (7-15 digits)
    return (bool) preg_match('/^(\+234|0)[0-9]{7,14}$/', preg_replace('/[\s\-()]/', '', $phone));
}

function isStrongPassword(string $password): array
{
    $errors = [];
    if (strlen($password) < PASSWORD_MIN_LENGTH)     $errors[] = 'At least ' . PASSWORD_MIN_LENGTH . ' characters required.';
    if (!preg_match('/[A-Z]/', $password))            $errors[] = 'Must contain at least one uppercase letter.';
    if (!preg_match('/[a-z]/', $password))            $errors[] = 'Must contain at least one lowercase letter.';
    if (!preg_match('/[0-9]/', $password))            $errors[] = 'Must contain at least one number.';
    if (!preg_match('/[^A-Za-z0-9]/', $password))    $errors[] = 'Must contain at least one special character.';
    return $errors;
}


// ════════════════════════════════════════════════════════════════════════════
//  RATE LIMITING  (session-based, lightweight)
//  For production, replace with Redis-backed rate limiting.
// ════════════════════════════════════════════════════════════════════════════

/**
 * Check if an action is rate-limited.
 *
 * @param  string $key      Unique action identifier (e.g. 'login', 'forgot_password')
 * @param  int    $maxHits  Max allowed attempts
 * @param  int    $window   Time window in seconds
 * @return bool             true = rate limited (block the action)
 */
function isRateLimited(string $key, int $maxHits = 5, int $window = 300): bool
{
    $sessionKey = '_rl_' . $key;
    $now        = time();

    if (!isset($_SESSION[$sessionKey])) {
        $_SESSION[$sessionKey] = ['hits' => 0, 'window_start' => $now];
    }

    $rl = &$_SESSION[$sessionKey];

    // Reset window if expired
    if (($now - $rl['window_start']) > $window) {
        $rl = ['hits' => 0, 'window_start' => $now];
    }

    $rl['hits']++;

    return $rl['hits'] > $maxHits;
}

/**
 * Reset rate limit counter for an action (e.g. after successful login).
 */
function resetRateLimit(string $key): void
{
    unset($_SESSION['_rl_' . $key]);
}

/**
 * Seconds remaining in the current rate-limit window.
 */
function rateLimitRetryAfter(string $key, int $window = 300): int
{
    $rl = $_SESSION['_rl_' . $key] ?? null;
    if (!$rl) return 0;
    $elapsed = time() - ($rl['window_start'] ?? 0);
    return max(0, $window - $elapsed);
}


// ════════════════════════════════════════════════════════════════════════════
//  FILE UPLOAD SECURITY
// ════════════════════════════════════════════════════════════════════════════

/**
 * Validate an uploaded file against allowed types and size limits.
 * Returns array of errors (empty = valid).
 */
function validateUpload(array $file, string $context = 'document'): array
{
    $errors = [];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form upload limit.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION  => 'Upload blocked by server extension.',
        ];
        $errors[] = $uploadErrors[$file['error']] ?? 'Unknown upload error.';
        return $errors;
    }

    // Size check
    $maxSize = ($context === 'avatar') ? MAX_AVATAR_SIZE : MAX_FILE_SIZE;
    if ($file['size'] > $maxSize) {
        $errors[] = 'File size exceeds the limit of ' . formatBytes($maxSize) . '.';
    }

    // Extension check
    $ext              = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ($context === 'avatar')
        ? unserialize(ALLOWED_IMAGE_EXTENSIONS)
        : unserialize(ALLOWED_DOC_EXTENSIONS);

    if (!in_array($ext, $allowedExtensions, true)) {
        $errors[] = 'File type .{$ext} is not allowed.';
    }

    // MIME type check (finfo is more reliable than $_FILES['type'])
    if (function_exists('finfo_open')) {
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = unserialize(ALLOWED_MIME_TYPES);
        if (!in_array($mimeType, $allowedMimes, true)) {
            $errors[] = "File MIME type '{$mimeType}' is not permitted.";
        }
    }

    return $errors;
}

/**
 * Generate a secure, unique filename for storage.
 */
function generateUploadFilename(string $originalName): string
{
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    return bin2hex(random_bytes(16)) . '_' . time() . '.' . $ext;
}


// ════════════════════════════════════════════════════════════════════════════
//  MISC SECURITY UTILITIES
// ════════════════════════════════════════════════════════════════════════════

/**
 * Detect AJAX / fetch requests.
 */
function isAjax(): bool
{
    return (
        (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') ||
        (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json'))
    );
}

/**
 * Safe redirect — only allows relative paths or same-origin URLs.
 */
function safeRedirect(string $url, int $code = 302): never
{
    // Block absolute URLs to external domains
    if (preg_match('/^https?:\/\//i', $url)) {
        $host    = parse_url($url, PHP_URL_HOST);
        $myHost  = $_SERVER['HTTP_HOST'] ?? '';
        if ($host !== $myHost) {
            $url = APP_URL;  // fallback to home
        }
    }
    header("Location: {$url}", true, $code);
    exit;
}

/**
 * Output a JSON response and halt execution.
 */
function jsonResponse(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    exit(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

/**
 * Abort with HTTP error code.
 */
function abort(int $code = 403, string $message = ''): never
{
    http_response_code($code);
    if (isAjax()) {
        jsonResponse(['success' => false, 'message' => $message ?: "HTTP {$code}"], $code);
    }
    $messages = [403 => 'Forbidden', 404 => 'Not Found', 500 => 'Server Error'];
    exit($message ?: ($messages[$code] ?? "HTTP {$code}"));
}

/**
 * Mask sensitive string for logging (e.g. account numbers, emails).
 * "john.doe@example.com" → "jo***@example.com"
 */
function maskSensitive(string $value): string
{
    if (str_contains($value, '@')) {
        [$local, $domain] = explode('@', $value, 2);
        return substr($local, 0, 2) . '***@' . $domain;
    }
    $len = strlen($value);
    return substr($value, 0, 2) . str_repeat('*', max(0, $len - 4)) . substr($value, -2);
}