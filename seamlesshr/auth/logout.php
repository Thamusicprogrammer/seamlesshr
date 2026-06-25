<?php
// ============================================================
//  auth/logout.php — Logout
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_name('CLSN_HR_SESSION');
    session_start();
}

// Clear remember-me cookie if exists
if (!empty($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/', '', true, true);
}

// Destroy session
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Redirect to login with logout message
header('Location: ../login.php?logged_out=1');
exit;