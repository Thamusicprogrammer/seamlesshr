<?php
/**
 * ============================================================
 *  includes/session.php
 *  Secure session bootstrap — include via config.php autoload
 * ============================================================
 */

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403); exit('Direct access forbidden.');
}

// ── Only configure & start once ─────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {

    // Cookie parameters (must be set BEFORE session_start)
    session_set_cookie_params([
        'lifetime' => 0,                       // browser-session cookie (JS handles expiry)
        'path'     => SESSION_PATH,
        'domain'   => '',                      // current domain only
        'secure'   => SESSION_SECURE,          // HTTPS-only in production
        'httponly' => SESSION_HTTPONLY,        // JS cannot read cookie
        'samesite' => SESSION_SAMESITE,        // CSRF mitigation
    ]);

    session_name(SESSION_NAME);

    // Use file-based sessions (default); swap handler here for Redis/DB if needed
    session_save_path(sys_get_temp_dir());

    session_start();

    // ── Session fixation guard ───────────────────────────────────────────────
    // Regenerate ID on first visit so pre-auth session ID is never privileged
    if (!isset($_SESSION['_initiated'])) {
        session_regenerate_id(true);
        $_SESSION['_initiated'] = true;
    }

    // ── Idle timeout ────────────────────────────────────────────────────────
    if (isset($_SESSION['_last_activity'])) {
        $idle = time() - $_SESSION['_last_activity'];
        if ($idle > SESSION_LIFETIME) {
            session_unset();
            session_destroy();
            session_start();
            $_SESSION['_timeout'] = true;   // flag for login page to show message
        }
    }
    $_SESSION['_last_activity'] = time();

    // ── Browser / IP fingerprint ─────────────────────────────────────────────
    // Detects session hijacking across different user agents or IPs
    $fingerprint = _buildFingerprint();
    if (!isset($_SESSION['_fingerprint'])) {
        $_SESSION['_fingerprint'] = $fingerprint;
    } elseif (!hash_equals($_SESSION['_fingerprint'], $fingerprint)) {
        // Fingerprint mismatch — destroy and restart clean
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['_hijack_detected'] = true;
    }

    // ── CSRF token bootstrap ────────────────────────────────────────────────
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token']      = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
        $_SESSION['csrf_token_time'] = time();
    }

    // Rotate CSRF token if it has expired
    if (isset($_SESSION['csrf_token_time']) &&
        (time() - $_SESSION['csrf_token_time']) > CSRF_TOKEN_EXPIRY) {
        $_SESSION['csrf_token']      = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
        $_SESSION['csrf_token_time'] = time();
    }
}


// ════════════════════════════════════════════════════════════════════════════
//  SESSION HELPER FUNCTIONS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Set a flash message (shown once on next page load).
 * Types: 'success' | 'error' | 'warning' | 'info'
 */
function setFlash(string $message, string $type = 'success'): void
{
    $_SESSION['_flash'][] = ['message' => $message, 'type' => $type];
}

/**
 * Retrieve and clear all flash messages.
 */
function getFlash(): array
{
    $flashes = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $flashes;
}

/**
 * Check if there are pending flash messages.
 */
function hasFlash(): bool
{
    return !empty($_SESSION['_flash']);
}

/**
 * Store the current URL so the user is redirected back after login.
 */
function setRedirectAfterLogin(string $url): void
{
    // Only store relative URLs to prevent open redirect
    if (!str_starts_with($url, 'http')) {
        $_SESSION['redirect_after_login'] = $url;
    }
}

/**
 * Get and clear the post-login redirect URL.
 */
function getRedirectAfterLogin(string $default = 'admin/dashboard.php'): string
{
    $url = $_SESSION['redirect_after_login'] ?? $default;
    unset($_SESSION['redirect_after_login']);
    return $url;
}

/**
 * Destroy session completely and optionally redirect.
 */
function destroySession(?string $redirectTo = null): void
{
    $_SESSION = [];

    // Delete the session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }

    session_destroy();

    if ($redirectTo !== null) {
        header('Location: ' . $redirectTo);
        exit;
    }
}

/**
 * Get a session value safely.
 */
function sessionGet(string $key, mixed $default = null): mixed
{
    return $_SESSION[$key] ?? $default;
}

/**
 * Set a session value.
 */
function sessionSet(string $key, mixed $value): void
{
    $_SESSION[$key] = $value;
}

/**
 * Remove a session key.
 */
function sessionForget(string $key): void
{
    unset($_SESSION[$key]);
}


// ════════════════════════════════════════════════════════════════════════════
//  INTERNAL HELPERS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Build a browser fingerprint for session binding.
 * Uses User-Agent + first two octets of IP (handles NAT changes gracefully).
 */
function _buildFingerprint(): string
{
    $ua      = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $ip      = $_SERVER['REMOTE_ADDR']     ?? '0.0.0.0';
    $ipChunk = implode('.', array_slice(explode('.', $ip), 0, 2)); // e.g. "196.52"

    return hash_hmac('sha256', $ua . '|' . $ipChunk, SESSION_NAME);
}