<?php
/**
 * ============================================================
 *  includes/auth.php
 *  Authentication & authorisation — login, logout, RBAC,
 *  remember-me cookies, account lockout, 2FA checks
 * ============================================================
 */

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403); exit('Direct access forbidden.');
}


// ════════════════════════════════════════════════════════════════════════════
//  SESSION CHECK HELPERS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Check if a user is currently logged in.
 */
function isLoggedIn(): bool
{
    // Check session
    if (isset($_SESSION['user_id'], $_SESSION['role'])) {
        return true;
    }

    // Check remember-me cookie
    return _checkRememberMeCookie();
}

/**
 * Require a valid login — redirect to login page if not authenticated.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setRedirectAfterLogin($_SERVER['REQUEST_URI'] ?? '');
        setFlash('Please sign in to continue.', 'info');
        safeRedirect(APP_URL . 'auth/login.php');
    }
}

/**
 * Require a specific role (or one of many roles).
 * Redirects to 403 page on failure.
 *
 * Usage:
 *   requireRole(ROLE_SUPER_ADMIN);
 *   requireRole([ROLE_SUPER_ADMIN, ROLE_HR_MANAGER]);
 */
function requireRole(string|array $roles): void
{
    requireLogin();

    $roles = (array) $roles;
    if (!in_array($_SESSION['role'], $roles, true)) {
        auditLog('UNAUTHORISED_ACCESS', '', 0, [], [
            'required_roles' => $roles,
            'user_role'      => $_SESSION['role'],
            'url'            => $_SERVER['REQUEST_URI'] ?? '',
        ]);

        if (isAjax()) {
            jsonResponse(['success' => false, 'message' => 'You do not have permission to perform this action.'], 403);
        }

        safeRedirect(APP_URL . '403.php');
    }
}

/**
 * Require admin panel access (Super Admin or HR Manager).
 */
function requireAdmin(): void
{
    requireRole(unserialize(ADMIN_ROLES));
}

/**
 * Check if current user has a specific role (non-blocking).
 */
function hasRole(string|array $roles): bool
{
    $roles = (array) $roles;
    return isset($_SESSION['role']) && in_array($_SESSION['role'], $roles, true);
}

/**
 * Shorthand role checks.
 */
function isSuperAdmin(): bool { return hasRole(ROLE_SUPER_ADMIN); }
function isHrManager():  bool { return hasRole([ROLE_SUPER_ADMIN, ROLE_HR_MANAGER]); }
function isManager():    bool { return hasRole([ROLE_SUPER_ADMIN, ROLE_HR_MANAGER, ROLE_MANAGER]); }

/**
 * Get current user ID (null if not logged in).
 */
function currentUserId(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

/**
 * Get current user role slug.
 */
function currentRole(): ?string
{
    return $_SESSION['role'] ?? null;
}

/**
 * Get current user's employee ID (null if no linked employee record).
 */
function currentEmployeeId(): ?int
{
    return isset($_SESSION['employee_id']) ? (int) $_SESSION['employee_id'] : null;
}

/**
 * Get full current user data from session.
 */
function currentUser(): array
{
    return [
        'id'          => $_SESSION['user_id']      ?? null,
        'username'    => $_SESSION['username']      ?? '',
        'email'       => $_SESSION['email']         ?? '',
        'role'        => $_SESSION['role']           ?? '',
        'role_name'   => $_SESSION['role_name']      ?? '',
        'full_name'   => $_SESSION['full_name']      ?? '',
        'employee_id' => $_SESSION['employee_id']    ?? null,
        'avatar'      => $_SESSION['avatar']         ?? null,
    ];
}


// ════════════════════════════════════════════════════════════════════════════
//  LOGIN
// ════════════════════════════════════════════════════════════════════════════

/**
 * Attempt to log in a user.
 *
 * @return array{success: bool, message: string, requires_2fa?: bool}
 */
function loginUser(string $email, string $password, bool $remember = false): array
{
    $email = strtolower(trim($email));

    // Rate limiting — max 5 attempts per 10 minutes per session
    if (isRateLimited('login', MAX_LOGIN_ATTEMPTS, 600)) {
        $retryAfter = rateLimitRetryAfter('login', 600);
        $mins       = ceil($retryAfter / 60);
        return [
            'success' => false,
            'message' => "Too many login attempts. Please wait {$mins} minute(s) before trying again.",
        ];
    }

    // Fetch user + role
    $user = db()->fetchOne(
        "SELECT u.*, r.name AS role_slug, r.display_name AS role_name
         FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.email = ? AND u.status != 'suspended'
         LIMIT 1",
        [$email]
    );

    if (!$user) {
        // Generic message prevents email enumeration
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }

    // Check account lock
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $remaining = ceil((strtotime($user['locked_until']) - time()) / 60);
        return [
            'success' => false,
            'message' => "Account temporarily locked. Try again in {$remaining} minute(s).",
        ];
    }

    // Check account status
    if ($user['status'] !== 'active') {
        return ['success' => false, 'message' => 'Your account is inactive. Please contact HR.'];
    }

    // Verify password
    if (!password_verify($password, $user['password_hash'])) {
        _handleFailedLogin($user);
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }

    // Rehash if bcrypt cost has changed
    if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST])) {
        $newHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        db()->update('users', ['password_hash' => $newHash], ['id' => $user['id']]);
    }

    // 2FA check — if enabled, redirect to verify-2fa instead of logging in fully
    if ($user['two_factor_enabled']) {
        $_SESSION['pending_2fa_user_id'] = $user['id'];
        $_SESSION['pending_2fa_remember'] = $remember;
        return ['success' => true, 'requires_2fa' => true, 'message' => ''];
    }

    // All good — establish session
    _establishSession($user);

    // Remember me
    if ($remember) {
        _setRememberMeCookie($user['id']);
    }

    // Reset failed attempts + rate limiter
    db()->update('users', ['failed_login_attempts' => 0, 'locked_until' => null], ['id' => $user['id']]);
    resetRateLimit('login');

    // Update last login
    db()->update('users', ['last_login' => date('Y-m-d H:i:s')], ['id' => $user['id']]);

    auditLog('LOGIN', 'users', $user['id']);

    return ['success' => true, 'message' => 'Login successful.'];
}


// ════════════════════════════════════════════════════════════════════════════
//  LOGOUT
// ════════════════════════════════════════════════════════════════════════════

/**
 * Log out the current user — clears session + remember-me cookie.
 */
function logoutUser(): void
{
    $userId = currentUserId();

    if ($userId) {
        auditLog('LOGOUT', 'users', $userId);
    }

    // Delete remember-me token from DB
    _clearRememberMeCookie();

    destroySession();
}


// ════════════════════════════════════════════════════════════════════════════
//  PASSWORD MANAGEMENT
// ════════════════════════════════════════════════════════════════════════════

/**
 * Hash a plain-text password.
 */
function hashPassword(string $password): string
{
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
}

/**
 * Verify a plain-text password against a hash.
 */
function verifyPassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

/**
 * Generate a signed password-reset token and store it in the DB.
 * Returns the raw token (to be emailed to the user).
 */
function generatePasswordResetToken(string $email): ?string
{
    $user = db()->fetchOne(
        "SELECT id FROM users WHERE email = ? AND status = 'active' LIMIT 1",
        [strtolower(trim($email))]
    );

    if (!$user) return null;

    $token     = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $expiry    = date('Y-m-d H:i:s', time() + 3600); // 1 hour

    // Reuse password_resets table (create if needed in schema)
    db()->execute(
        "INSERT INTO password_resets (user_id, token, expires_at)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE token = VALUES(token), expires_at = VALUES(expires_at)",
        [$user['id'], $tokenHash, $expiry]
    );

    return $token;
}

/**
 * Reset a password using a valid token.
 * Returns true on success.
 */
function resetPassword(string $token, string $newPassword): bool
{
    $tokenHash = hash('sha256', $token);

    $reset = db()->fetchOne(
        "SELECT * FROM password_resets
         WHERE token = ? AND expires_at > NOW() AND used_at IS NULL
         LIMIT 1",
        [$tokenHash]
    );

    if (!$reset) return false;

    $hash = hashPassword($newPassword);

    db()->transaction(function ($db) use ($reset, $hash, $tokenHash) {
        $db->update('users', ['password_hash' => $hash, 'failed_login_attempts' => 0, 'locked_until' => null], ['id' => $reset['user_id']]);
        $db->update('password_resets', ['used_at' => date('Y-m-d H:i:s')], ['token' => $tokenHash]);
    });

    auditLog('PASSWORD_RESET', 'users', (int) $reset['user_id']);
    return true;
}

/**
 * Change a user's own password (requires current password).
 */
function changePassword(int $userId, string $currentPassword, string $newPassword): array
{
    $user = db()->fetchOne(
        'SELECT password_hash FROM users WHERE id = ? LIMIT 1',
        [$userId]
    );

    if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Current password is incorrect.'];
    }

    $errors = isStrongPassword($newPassword);
    if ($errors) {
        return ['success' => false, 'message' => implode(' ', $errors)];
    }

    db()->update('users', ['password_hash' => hashPassword($newPassword)], ['id' => $userId]);
    auditLog('PASSWORD_CHANGE', 'users', $userId);

    return ['success' => true, 'message' => 'Password changed successfully.'];
}


// ════════════════════════════════════════════════════════════════════════════
//  REMEMBER ME
// ════════════════════════════════════════════════════════════════════════════

function _setRememberMeCookie(int $userId): void
{
    $token     = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $expiry    = time() + (REMEMBER_ME_DAYS * 86400);

    // Store hashed token in DB (create remember_tokens table in schema)
    db()->execute(
        "INSERT INTO remember_tokens (user_id, token, expires_at)
         VALUES (?, ?, FROM_UNIXTIME(?))
         ON DUPLICATE KEY UPDATE token = VALUES(token), expires_at = VALUES(expires_at)",
        [$userId, $tokenHash, $expiry]
    );

    setcookie(
        'remember_token',
        $userId . ':' . $token,
        [
            'expires'  => $expiry,
            'path'     => '/',
            'secure'   => SESSION_SECURE,
            'httponly' => true,
            'samesite' => 'Strict',
        ]
    );
}

function _checkRememberMeCookie(): bool
{
    if (empty($_COOKIE['remember_token'])) return false;

    $parts = explode(':', $_COOKIE['remember_token'], 2);
    if (count($parts) !== 2) return false;

    [$userId, $token] = $parts;
    $tokenHash = hash('sha256', $token);

    $record = db()->fetchOne(
        "SELECT rt.*, u.status
         FROM remember_tokens rt
         JOIN users u ON u.id = rt.user_id
         WHERE rt.user_id = ? AND rt.token = ? AND rt.expires_at > NOW()
         LIMIT 1",
        [(int) $userId, $tokenHash]
    );

    if (!$record || $record['status'] !== 'active') {
        _clearRememberMeCookie();
        return false;
    }

    // Rotate token on use (security best practice)
    $user = db()->fetchOne(
        "SELECT u.*, r.name AS role_slug, r.display_name AS role_name
         FROM users u JOIN roles r ON r.id = u.role_id
         WHERE u.id = ? LIMIT 1",
        [(int) $userId]
    );

    if (!$user) return false;

    _establishSession($user);
    _setRememberMeCookie((int) $userId); // rotate
    return true;
}

function _clearRememberMeCookie(): void
{
    if (!empty($_COOKIE['remember_token'])) {
        $parts = explode(':', $_COOKIE['remember_token'], 2);
        if (count($parts) === 2) {
            [$userId, $token] = $parts;
            $tokenHash = hash('sha256', $token);
            try {
                db()->execute(
                    'DELETE FROM remember_tokens WHERE user_id = ? AND token = ?',
                    [(int) $userId, $tokenHash]
                );
            } catch (Throwable) {}
        }
    }

    setcookie('remember_token', '', time() - 3600, '/', '', SESSION_SECURE, true);
}


// ════════════════════════════════════════════════════════════════════════════
//  INTERNAL HELPERS
// ════════════════════════════════════════════════════════════════════════════

/**
 * Populate session with user data after successful authentication.
 */
function _establishSession(array $user): void
{
    // Fetch linked employee record (if any)
    $employee = db()->fetchOne(
        "SELECT id, first_name, last_name, avatar
         FROM employees WHERE user_id = ? LIMIT 1",
        [$user['id']]
    );

    $_SESSION['user_id']     = (int) $user['id'];
    $_SESSION['username']    = $user['username'];
    $_SESSION['email']       = $user['email'];
    $_SESSION['role']        = $user['role_slug'];
    $_SESSION['role_name']   = $user['role_name'];
    $_SESSION['full_name']   = $employee
        ? trim($employee['first_name'] . ' ' . $employee['last_name'])
        : $user['username'];
    $_SESSION['employee_id'] = $employee ? (int) $employee['id'] : null;
    $_SESSION['avatar']      = $employee['avatar'] ?? null;
    $_SESSION['login_time']  = time();
}

/**
 * Handle a failed login attempt — increment counter and lock if threshold hit.
 */
function _handleFailedLogin(array $user): void
{
    $attempts = (int) $user['failed_login_attempts'] + 1;

    $update = ['failed_login_attempts' => $attempts];

    if ($attempts >= MAX_LOGIN_ATTEMPTS) {
        $update['locked_until'] = date('Y-m-d H:i:s', time() + LOCKOUT_DURATION);
    }

    db()->update('users', $update, ['id' => $user['id']]);

    auditLog('LOGIN_FAILED', 'users', $user['id'], [], ['attempts' => $attempts]);
}


// ════════════════════════════════════════════════════════════════════════════
//  DASHBOARD REDIRECT HELPER
// ════════════════════════════════════════════════════════════════════════════

/**
 * Return the correct dashboard URL for the current user's role.
 */
function dashboardUrl(): string
{
    return match (currentRole()) {
        ROLE_SUPER_ADMIN, ROLE_HR_MANAGER => APP_URL . 'admin/index.php',
        ROLE_MANAGER                      => APP_URL . 'manager/index.php',
        ROLE_EMPLOYEE                     => APP_URL . 'employee/index.php',
        default                           => APP_URL . 'admin/index.php',
    };
}