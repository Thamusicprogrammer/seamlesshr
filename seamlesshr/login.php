<?php
// ============================================================
//  login.php — Candlelight Foundation HR Platform
//  Hardcoded login — no database required
//  Upgrade: replace $DEMO_USERS with real DB call later
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_name('CLSN_HR_SESSION');
    session_start();
}

if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!defined('APP_ENV'))  define('APP_ENV',  'development');

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Already logged in → go straight to dashboard
if (!empty($_SESSION['user_id'])) {
    header('Location: admin/index.php');
    exit;
}

// ── Demo users (replace with DB query once database is ready) ────────────────
$DEMO_USERS = [
    [
        'email'     => 'admin@candlelightspecialneeds.org',
        'password'  => 'Admin@123',
        'role'      => 'super_admin',
        'role_name' => 'Super Admin',
        'full_name' => 'System Administrator',
        'redirect'  => 'admin/dashboard.php',
    ],
    [
        'email'     => 'hr@candlelightspecialneeds.org',
        'password'  => 'Hr@123456',
        'role'      => 'hr_manager',
        'role_name' => 'HR Manager',
        'full_name' => 'HR Manager',
        'redirect'  => 'admin/dashboard.php',
    ],
    [
        'email'     => 'manager@candlelightspecialneeds.org',
        'password'  => 'Manager@123',
        'role'      => 'manager',
        'role_name' => 'Manager',
        'full_name' => 'Team Manager',
        'redirect'  => 'manager/index.php',
    ],
    [
        'email'     => 'staff@candlelightspecialneeds.org',
        'password'  => 'Staff@123',
        'role'      => 'employee',
        'role_name' => 'Hris',
        'full_name' => 'Hris',
        'redirect'  => 'employee/index.php',
    ],
];

$error   = '';
$success = '';

if (isset($_GET['reset']) && $_GET['reset'] === 'success') {
    $success = 'Password reset successful. Please sign in with your new password.';
}
if (isset($_GET['timeout'])) {
    $error = 'Your session expired. Please sign in again.';
}

// ── Handle form submission ────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Please enter both email and password.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $matched     = null;
            $matchedIndex = 0;

            foreach ($DEMO_USERS as $i => $demo) {
                if ($email === strtolower($demo['email']) && $password === $demo['password']) {
                    $matched      = $demo;
                    $matchedIndex = $i;
                    break;
                }
            }

            if ($matched) {
                session_regenerate_id(true);
                $_SESSION['user_id']    = $matchedIndex + 1;
                $_SESSION['username']   = explode('@', $matched['email'])[0];
                $_SESSION['email']      = $matched['email'];
                $_SESSION['role']       = $matched['role'];
                $_SESSION['role_name']  = $matched['role_name'];
                $_SESSION['full_name']  = $matched['full_name'];
                $_SESSION['employee_id'] = null;
                $_SESSION['avatar']     = null;
                $_SESSION['login_time'] = time();
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header('Location: ' . $matched['redirect']);
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" x-data="loginApp()" x-init="init()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — <?= htmlspecialchars(APP_NAME) ?></title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Fonts: Playfair Display + DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- GSAP + plugins -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/CustomEase.min.js"></script>

    <!-- Anime.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold:  { DEFAULT: '#FFA726', dark: '#FB8C00', light: '#FFD54F' },
                        navy:  { DEFAULT: '#1A237E', medium: '#283593', light: '#3949AB', xlight: '#5C6BC0' },
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        body:    ['"DM Sans"', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #0D1547;
            overflow: hidden;
            height: 100vh;
        }

        #particleCanvas {
            position: fixed; inset: 0;
            z-index: 0; pointer-events: none;
        }

        .orb {
            position: fixed; border-radius: 50%;
            filter: blur(80px); pointer-events: none; z-index: 0;
        }
        .orb-1 {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,167,38,0.18) 0%, transparent 70%);
            top: -200px; left: -200px;
        }
        .orb-2 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(92,107,192,0.25) 0%, transparent 70%);
            bottom: -150px; right: -150px;
        }
        .orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(255,213,79,0.12) 0%, transparent 70%);
            top: 40%; left: 60%;
        }

        .grid-overlay {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .grain-overlay {
            position: fixed; inset: 0; z-index: 1;
            pointer-events: none; opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='1'/%3E%3C/svg%3E");
            background-repeat: repeat; background-size: 150px 150px;
        }

        .page-wrapper {
            position: relative; z-index: 10;
            display: grid; grid-template-columns: 1fr 1fr;
            height: 100vh; opacity: 0;
        }

        .brand-panel {
            display: flex; flex-direction: column;
            justify-content: center;
            padding: 3rem 4rem;
            position: relative; overflow: hidden;
        }
        .brand-panel::after {
            content: ''; position: absolute;
            right: 0; top: 10%; bottom: 10%; width: 1px;
            background: linear-gradient(to bottom, transparent, rgba(255,167,38,0.4), transparent);
        }

        .stat-pill {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.5rem 1rem; border-radius: 100px;
            font-size: 0.8rem; font-weight: 600;
            letter-spacing: 0.02em; opacity: 0;
        }

        .feature-item {
            display: flex; align-items: flex-start; gap: 1rem;
            opacity: 0; transform: translateX(-30px);
        }

        .feature-icon-wrap {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 1.1rem;
        }

        .login-panel {
            display: flex; align-items: center;
            justify-content: center; padding: 2rem;
        }

        .login-card {
            width: 100%; max-width: 440px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 28px; padding: 2.5rem;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow:
                0 0 0 1px rgba(255,167,38,0.08),
                0 32px 64px rgba(0,0,0,0.4),
                inset 0 1px 0 rgba(255,255,255,0.08);
            opacity: 0; transform: translateY(40px);
        }

        .input-wrapper { position: relative; }

        .form-input {
            width: 100%;
            background: rgba(255,255,255,0.06);
            border: 1.5px solid rgba(255,255,255,0.12);
            border-radius: 14px; color: #fff;
            padding: 0.875rem 1rem 0.875rem 3rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.925rem; transition: all 0.25s ease; outline: none;
        }
        .form-input::placeholder { color: rgba(255,255,255,0.3); }
        .form-input:focus {
            border-color: rgba(255,167,38,0.6);
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 4px rgba(255,167,38,0.08), 0 0 20px rgba(255,167,38,0.06);
        }
        .form-input.input-error {
            border-color: rgba(244,67,54,0.6);
            box-shadow: 0 0 0 4px rgba(244,67,54,0.08);
        }

        .input-icon {
            position: absolute; left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.35); font-size: 0.9rem;
            pointer-events: none; transition: color 0.2s;
        }
        .form-input:focus ~ .input-icon,
        .input-wrapper:focus-within .input-icon { color: rgba(255,167,38,0.8); }

        .toggle-password {
            position: absolute; right: 1rem; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3);
            background: none; border: none; cursor: pointer;
            transition: color 0.2s; font-size: 0.85rem; padding: 0;
        }
        .toggle-password:hover { color: rgba(255,167,38,0.9); }

        .form-label {
            display: block; font-size: 0.8rem; font-weight: 600;
            color: rgba(255,255,255,0.55); letter-spacing: 0.06em;
            text-transform: uppercase; margin-bottom: 0.5rem;
        }

        .btn-signin {
            width: 100%; padding: 1rem; border-radius: 14px;
            background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
            color: #fff; font-family: 'DM Sans', sans-serif;
            font-size: 0.975rem; font-weight: 700;
            letter-spacing: 0.03em; border: none; cursor: pointer;
            position: relative; overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 24px rgba(255,167,38,0.25);
        }
        .btn-signin::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s;
        }
        .btn-signin:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(255,167,38,0.4);
        }
        .btn-signin:hover:not(:disabled)::before { opacity: 1; }
        .btn-signin:active:not(:disabled) { transform: translateY(0); }
        .btn-signin:disabled { opacity: 0.7; cursor: not-allowed; }

        .btn-shimmer {
            position: absolute; top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
            transform: skewX(-20deg); pointer-events: none;
        }

        .alert-box {
            border-radius: 14px; padding: 0.875rem 1rem;
            display: flex; align-items: flex-start; gap: 0.75rem;
            font-size: 0.875rem; font-weight: 500;
            opacity: 0; transform: translateY(-8px);
            animation: alertIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        @keyframes alertIn { to { opacity: 1; transform: translateY(0); } }
        .alert-error  { background: rgba(244,67,54,0.12);  border: 1px solid rgba(244,67,54,0.3);  color: #ff8a80; }
        .alert-success{ background: rgba(76,175,80,0.12);  border: 1px solid rgba(76,175,80,0.3);  color: #a5d6a7; }

        .logo-ring {
            position: absolute; inset: -4px; border-radius: 50%;
            border: 2px solid transparent;
            background: linear-gradient(135deg, #FFA726, #FB8C00) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: destination-out;
            mask-composite: exclude;
        }

        .headline-ticker {
            display: flex; gap: 2rem; white-space: nowrap;
            overflow: hidden; position: absolute;
            bottom: 2rem; left: 0; right: 0;
        }
        .ticker-inner {
            display: flex; gap: 2rem;
            animation: ticker 20s linear infinite;
        }
        @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        .divider { display: flex; align-items: center; gap: 1rem; margin: 1.25rem 0; }
        .divider-line { flex: 1; height: 1px; background: rgba(255,255,255,0.1); }
        .divider-text { font-size: 0.75rem; color: rgba(255,255,255,0.3); font-weight: 500; }

        .custom-checkbox {
            width: 18px; height: 18px; border-radius: 6px;
            border: 1.5px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05);
            appearance: none; cursor: pointer;
            transition: all 0.2s; flex-shrink: 0; position: relative;
        }
        .custom-checkbox:checked {
            background: linear-gradient(135deg, #FFA726, #FB8C00);
            border-color: transparent;
        }
        .custom-checkbox:checked::after {
            content: ''; position: absolute;
            top: 3px; left: 6px; width: 5px; height: 8px;
            border: 2px solid white; border-top: none; border-left: none;
            transform: rotate(45deg);
        }

        .brand-tag {
            font-size: 0.72rem; font-weight: 700;
            letter-spacing: 0.14em; text-transform: uppercase; color: #FFA726;
        }

        .counter-num {
            font-family: 'Playfair Display', serif;
            font-size: 2rem; font-weight: 800; color: #FFA726; line-height: 1;
        }

        .spinner {
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff; border-radius: 50%;
            animation: spin 0.7s linear infinite; display: inline-block;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 900px) {
            .page-wrapper { grid-template-columns: 1fr; }
            .brand-panel  { display: none; }
            body { overflow: auto; }
        }
    </style>
</head>

<body>
    <canvas id="particleCanvas"></canvas>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="grid-overlay"></div>
    <div class="grain-overlay"></div>

    <div class="page-wrapper" id="pageWrapper" x-cloak>

        <!-- ═══════════════════════════════════════
             LEFT — BRAND PANEL
        ════════════════════════════════════════ -->
        <div class="brand-panel" id="brandPanel">

            <div class="mb-10" id="brandLogo">
                <div class="brand-tag mb-4">Candlelight Foundation</div>
                <div class="inline-flex items-center gap-3 mb-6">
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
                            style=" box-shadow: 0 8px 32px rgba(255,167,38,0.35);">
                            <img src="assets/logo.svg"
                                alt="Logo"
                                style="width:45px;height:45px;object-fit:contain;">
                        </div>
                    </div>
                    <div>
                        <div class="font-display text-white text-xl font-bold leading-tight">HR Platform</div>
                        <div class="text-white/40 text-xs">People Operations Suite</div>
                    </div>
                </div>

                <h1 class="font-display text-white leading-tight mb-4" style="font-size: clamp(2.2rem, 3.5vw, 3rem);">
                    Empowering the<br>
                    <span style="background: linear-gradient(135deg,#FFA726,#FFD54F); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; color:#FFA726;">
                        People Behind<br>the Mission
                    </span>
                </h1>

                <p class="text-white/50 text-sm leading-relaxed max-w-xs">
                    A unified HR platform built for Candlelight Foundation — streamlining payroll, attendance, leave, and performance for your team.
                </p>
            </div>

            <div class="flex gap-4 mb-10" id="statsRow">
                <div class="stat-pill" style="background:rgba(255,167,38,0.12); border:1px solid rgba(255,167,38,0.2); color:#FFA726;">
                    <i class="fas fa-users text-xs"></i><span>500+ Staff</span>
                </div>
                <div class="stat-pill" style="background:rgba(92,107,192,0.15); border:1px solid rgba(92,107,192,0.25); color:#9FA8DA;">
                    <i class="fas fa-shield-alt text-xs"></i><span>99% Uptime</span>
                </div>
                <div class="stat-pill" style="background:rgba(76,175,80,0.12); border:1px solid rgba(76,175,80,0.2); color:#A5D6A7;">
                    <i class="fas fa-lock text-xs"></i><span>Encrypted</span>
                </div>
            </div>

            <div class="space-y-5" id="featureList">
                <div class="feature-item">
                    <div class="feature-icon-wrap" style="background:rgba(255,167,38,0.12);">
                        <i class="fas fa-money-bill-wave" style="color:#FFA726;"></i>
                    </div>
                    <div>
                        <div class="text-white font-semibold text-sm">Automated Payroll</div>
                        <div class="text-white/40 text-xs mt-0.5">PAYE-compliant salary runs with one-click payslips</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon-wrap" style="background:rgba(92,107,192,0.15);">
                        <i class="fas fa-clock" style="color:#9FA8DA;"></i>
                    </div>
                    <div>
                        <div class="text-white font-semibold text-sm">Attendance & Leave</div>
                        <div class="text-white/40 text-xs mt-0.5">Real-time time tracking and leave workflow approvals</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon-wrap" style="background:rgba(76,175,80,0.12);">
                        <i class="fas fa-chart-line" style="color:#A5D6A7;"></i>
                    </div>
                    <div>
                        <div class="text-white font-semibold text-sm">Performance Reviews</div>
                        <div class="text-white/40 text-xs mt-0.5">Goal tracking and 360° review cycles</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon-wrap" style="background:rgba(244,67,54,0.1);">
                        <i class="fas fa-user-shield" style="color:#EF9A9A;"></i>
                    </div>
                    <div>
                        <div class="text-white font-semibold text-sm">Role-Based Access</div>
                        <div class="text-white/40 text-xs mt-0.5">Granular permissions for Admin, HR, Manager & Staff</div>
                    </div>
                </div>
            </div>

            <div class="headline-ticker" style="mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);">
                <div class="ticker-inner">
                    <?php
                    $tickers = ['Employee Management','Payroll Processing','Leave Management','Attendance Tracking','Performance Reviews','Recruitment & Onboarding','Analytics & Reports','Secure & Compliant'];
                    $double  = array_merge($tickers, $tickers);
                    foreach ($double as $t): ?>
                    <span class="text-xs font-semibold uppercase tracking-widest" style="color:rgba(255,167,38,0.4);">
                        <i class="fas fa-circle text-[5px] mr-2" style="color:rgba(255,167,38,0.3);"></i><?= $t ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════
             RIGHT — LOGIN PANEL
        ════════════════════════════════════════ -->
        <div class="login-panel">
            <div class="login-card" id="loginCard">

                <div class="mb-7" id="cardHeader">
                    <div class="flex items-center justify-between mb-1">
                        <div class="brand-tag">Secure Access</div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            <span class="text-white/30 text-xs">System Online</span>
                        </div>
                    </div>
                    <h2 class="font-display text-white text-3xl font-bold mt-3">Welcome back</h2>
                    <p class="text-white/40 text-sm mt-1">Sign in to your HR dashboard</p>
                </div>

                <?php if ($error): ?>
                <div class="alert-box alert-error mb-5" id="phpAlert">
                    <i class="fas fa-exclamation-triangle mt-0.5 flex-shrink-0"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
                <?php endif; ?>

                <?php if ($success): ?>
                <div class="alert-box alert-success mb-5" id="phpAlert">
                    <i class="fas fa-check-circle mt-0.5 flex-shrink-0"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
                <?php endif; ?>

                <div x-show="alertMsg" x-cloak
                     :class="alertType === 'error' ? 'alert-error' : 'alert-success'"
                     class="alert-box mb-5">
                    <i :class="alertType === 'error' ? 'fas fa-exclamation-triangle' : 'fas fa-check-circle'"
                       class="mt-0.5 flex-shrink-0"></i>
                    <span x-text="alertMsg"></span>
                </div>

                <form method="POST" action="" @submit.prevent="handleSubmit" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <div class="mb-5">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" id="email" name="email"
                                   autocomplete="email"
                                   placeholder="you@candlelightspecialneeds.org"
                                   required autofocus
                                   :class="{ 'input-error': errors.email }"
                                   class="form-input"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   x-model="form.email"
                                   @blur="validateEmail">
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                        <p x-show="errors.email" x-text="errors.email"
                           class="text-red-400 text-xs mt-1.5 ml-1" x-cloak></p>
                    </div>

                    <div class="mb-5">
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="form-label" style="margin:0;">Password</label>
                            <a href="auth/forgot-password.php"
                               class="text-xs font-semibold transition-colors"
                               style="color:rgba(255,167,38,0.7);"
                               onmouseover="this.style.color='#FFA726'"
                               onmouseout="this.style.color='rgba(255,167,38,0.7)'">
                                Forgot password?
                            </a>
                        </div>
                        <div class="input-wrapper">
                            <input :type="showPassword ? 'text' : 'password'"
                                   id="password" name="password"
                                   autocomplete="current-password"
                                   placeholder="Enter your password"
                                   required
                                   :class="{ 'input-error': errors.password }"
                                   class="form-input"
                                   x-model="form.password"
                                   @blur="validatePassword">
                            <i class="fas fa-lock input-icon"></i>
                            <button type="button" class="toggle-password"
                                    @click="showPassword = !showPassword" tabindex="-1">
                                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                        <p x-show="errors.password" x-text="errors.password"
                           class="text-red-400 text-xs mt-1.5 ml-1" x-cloak></p>
                    </div>

                    <div class="flex items-center gap-2.5 mb-7">
                        <input type="checkbox" id="remember" name="remember"
                               class="custom-checkbox" x-model="form.remember">
                        <label for="remember" class="text-white/50 text-sm cursor-pointer select-none">
                            Keep me signed in for 30 days
                        </label>
                    </div>

                    <button type="submit" class="btn-signin" :disabled="loading" id="submitBtn">
                        <span class="btn-shimmer" id="btnShimmer"></span>
                        <span x-show="!loading" class="flex items-center justify-center gap-2.5">
                            <i class="fas fa-arrow-right-to-bracket"></i>
                            Sign In to Dashboard
                        </span>
                        <span x-show="loading" class="flex items-center justify-center gap-2.5" x-cloak>
                            <span class="spinner"></span>
                            Authenticating…
                        </span>
                    </button>
                </form>

                <div class="divider">
                    <div class="divider-line"></div>
                    <span class="divider-text">PROTECTED BY</span>
                    <div class="divider-line"></div>
                </div>

                <div class="flex items-center justify-center gap-4">
                    <div class="flex items-center gap-1.5 text-white/25 text-xs">
                        <i class="fas fa-shield-alt" style="color:rgba(255,167,38,0.4);"></i>
                        <span>256-bit SSL</span>
                    </div>
                    <div class="w-1 h-1 rounded-full bg-white/15"></div>
                    <div class="flex items-center gap-1.5 text-white/25 text-xs">
                        <i class="fas fa-lock" style="color:rgba(255,167,38,0.4);"></i>
                        <span>CSRF Protected</span>
                    </div>
                    <div class="w-1 h-1 rounded-full bg-white/15"></div>
                    <div class="flex items-center gap-1.5 text-white/25 text-xs">
                        <i class="fas fa-user-shield" style="color:rgba(255,167,38,0.4);"></i>
                        <span>2FA Ready</span>
                    </div>
                </div>

                <!-- Login credentials hint — always visible until DB is live -->
                <div class="mt-5 p-4 rounded-2xl" style="background:rgba(255,167,38,0.06); border:1px solid rgba(255,167,38,0.15);">
                    <p class="text-xs font-bold mb-2 uppercase tracking-wider" style="color:rgba(255,167,38,0.7);">
                        <i class="fas fa-key mr-1.5"></i>Login Credentials
                    </p>
                    <div class="space-y-2">
                        <?php foreach ($DEMO_USERS as $u): ?>
                        <div class="flex items-center justify-between cursor-pointer group"
                             onclick="fillLogin('<?= htmlspecialchars($u['email']) ?>','<?= htmlspecialchars($u['password']) ?>')">
                            <div class="min-w-0">
                                <span class="text-xs font-semibold" style="color:rgba(255,255,255,0.6);">
                                    <?= htmlspecialchars($u['role_name']) ?>
                                </span>
                                <span class="text-xs font-mono ml-2 truncate" style="color:rgba(255,255,255,0.3);">
                                    <?= htmlspecialchars($u['email']) ?>
                                </span>
                            </div>
                            <span class="text-xs font-mono px-2 py-0.5 rounded-lg ml-2 flex-shrink-0
                                         opacity-0 group-hover:opacity-100 transition-opacity"
                                  style="background:rgba(255,167,38,0.15); color:#FFA726;">
                                click to fill
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-xs mt-2" style="color:rgba(255,255,255,0.2);">
                        Click any row to auto-fill · Password shown on hover
                    </p>
                </div>

            </div><!-- /login-card -->

            <div class="absolute bottom-5 text-center w-full" id="footerNote">
                <p class="text-xs" style="color:rgba(255,255,255,0.2);">
                    © <?= date('Y') ?> Candlelight Foundation for Children with Special Needs
                </p>
            </div>
        </div>

    </div><!-- /page-wrapper -->


    <script>
    function fillLogin(email, password) {
        document.getElementById('email').value    = email;
        document.getElementById('password').value = password;
        // Also sync into Alpine model
        document.getElementById('email').dispatchEvent(new Event('input'));
        document.getElementById('password').dispatchEvent(new Event('input'));
    }
    </script>

    <script>
    function loginApp() {
        return {
            form:         { email: '', password: '', remember: false },
            errors:       { email: '', password: '' },
            showPassword: false,
            loading:      false,
            alertMsg:     '',
            alertType:    'error',

            init() {
                const emailInput = document.getElementById('email');
                if (emailInput && emailInput.value) this.form.email = emailInput.value;
            },

            validateEmail() {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!this.form.email) {
                    this.errors.email = 'Email address is required.';
                } else if (!re.test(this.form.email)) {
                    this.errors.email = 'Please enter a valid email address.';
                } else {
                    this.errors.email = '';
                }
            },

            validatePassword() {
                if (!this.form.password) {
                    this.errors.password = 'Password is required.';
                } else if (this.form.password.length < 6) {
                    this.errors.password = 'Password must be at least 6 characters.';
                } else {
                    this.errors.password = '';
                }
            },

            async handleSubmit(e) {
                this.validateEmail();
                this.validatePassword();
                if (this.errors.email || this.errors.password) return;

                this.loading  = true;
                this.alertMsg = '';

                gsap.fromTo('#btnShimmer', { left: '-100%' }, { left: '150%', duration: 0.6, ease: 'power2.out' });

                await new Promise(r => setTimeout(r, 500));
                e.target.submit();
            }
        };
    }
    </script>

    <script>
    (function() {
        const canvas = document.getElementById('particleCanvas');
        const ctx    = canvas.getContext('2d');
        let W, H, particles = [];

        function resize() {
            W = canvas.width  = window.innerWidth;
            H = canvas.height = window.innerHeight;
        }

        class Particle {
            constructor() { this.reset(true); }
            reset(random = false) {
                this.x     = Math.random() * W;
                this.y     = random ? Math.random() * H : H + 10;
                this.r     = Math.random() * 1.5 + 0.3;
                this.speed = Math.random() * 0.4 + 0.1;
                this.drift = (Math.random() - 0.5) * 0.3;
                this.alpha = Math.random() * 0.5 + 0.1;
                this.gold  = Math.random() > 0.7;
            }
            update() {
                this.y -= this.speed;
                this.x += this.drift;
                if (this.y < -10) this.reset();
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
                ctx.fillStyle = this.gold
                    ? `rgba(255,167,38,${this.alpha})`
                    : `rgba(255,255,255,${this.alpha * 0.6})`;
                ctx.fill();
            }
        }

        function init() {
            resize();
            particles = Array.from({ length: 120 }, () => new Particle());
            loop();
        }

        function loop() {
            ctx.clearRect(0, 0, W, H);
            particles.forEach(p => { p.update(); p.draw(); });
            requestAnimationFrame(loop);
        }

        window.addEventListener('resize', resize);
        init();
    })();
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        CustomEase.create('dramatic', 'M0,0 C0.14,0 0.242,0.438 0.272,0.561 0.313,0.728 0.354,0.963 1,1');

        const tl = gsap.timeline({ defaults: { ease: 'dramatic' } });

        tl.to('#pageWrapper', { opacity: 1, duration: 0.5 })
          .from('#brandLogo', { x: -60, opacity: 0, duration: 0.7 }, '-=0.2')
          .to('#statsRow .stat-pill', {
              opacity: 1, y: 0,
              stagger: 0.1, duration: 0.5,
              from: { opacity: 0, y: 20 }
          }, '-=0.3')
          .to('#featureList .feature-item', {
              opacity: 1, x: 0,
              stagger: 0.1, duration: 0.5
          }, '-=0.2')
          .to('#loginCard', {
              opacity: 1, y: 0, duration: 0.8,
              ease: 'back.out(1.4)'
          }, '-=0.4')
          .from('#cardHeader', { y: 20, opacity: 0, duration: 0.5 }, '-=0.4')
          .from('#footerNote', { opacity: 0, duration: 0.5 }, '-=0.2');

        gsap.to('#btnShimmer', {
            left: '200%', duration: 2,
            ease: 'power1.inOut', repeat: -1, repeatDelay: 3, delay: 2
        });

        anime({ targets: '.orb-1', translateX: [0,40,0], translateY: [0,30,0],   duration: 12000, easing: 'easeInOutSine', loop: true });
        anime({ targets: '.orb-2', translateX: [0,-30,0], translateY: [0,-40,0], duration: 15000, easing: 'easeInOutSine', loop: true });
        anime({ targets: '.orb-3', translateX: [0,20,-20,0], translateY: [0,-20,10,0], duration: 10000, easing: 'easeInOutSine', loop: true });

        const phpAlert = document.getElementById('phpAlert');
        if (phpAlert) {
            gsap.delayedCall(5, () => {
                gsap.to(phpAlert, { opacity: 0, y: -10, duration: 0.4, onComplete: () => phpAlert.remove() });
            });
        }

        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', () => gsap.to(input.closest('.input-wrapper'), { scale: 1.01, duration: 0.2 }));
            input.addEventListener('blur',  () => gsap.to(input.closest('.input-wrapper'), { scale: 1,    duration: 0.2 }));
        });
    });
    </script>

</body>
</html>