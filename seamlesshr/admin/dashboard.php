<?php
// ============================================================
//  dashboard.php — Admin Dashboard
//  Candlelight Foundation HR Platform
//  Standalone — no database or config.php required yet
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_name('CLSN_HR_SESSION');
    session_start();
}

// Not logged in? Back to login
if (empty($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// Only admin roles allowed
$adminRoles = ['super_admin', 'hr_manager'];
if (!in_array($_SESSION['role'] ?? '', $adminRoles, true)) {
    header('Location: ../login.php');
    exit;
}

if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!defined('APP_ENV'))  define('APP_ENV',  'development');
if (!defined('APP_CURRENCY_SYMBOL')) define('APP_CURRENCY_SYMBOL', '₦');
if (!defined('DATE_FORMAT')) define('DATE_FORMAT', 'd M Y');

// ── Stub functions (safe no-ops until DB is connected) ──────────────────────
if (!function_exists('e')) {
    function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); }
}
if (!function_exists('isSuperAdmin')) {
    function isSuperAdmin(): bool { return ($_SESSION['role'] ?? '') === 'super_admin'; }
}
if (!function_exists('sendSecurityHeaders')) {
    function sendSecurityHeaders(): void {}
}
if (!function_exists('csrfToken')) {
    function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
}
if (!function_exists('formatCurrency')) {
    function formatCurrency(float|int|string $a, bool $s = true): string {
        return ($s ? '₦' : '') . number_format((float)$a, 2);
    }
}
if (!function_exists('formatDate')) {
    function formatDate(?string $d, string $f = 'd M Y'): string {
        if (empty($d)) return '—';
        try { return (new DateTime($d))->format($f); } catch (Exception) { return '—'; }
    }
}
if (!function_exists('avatarUrl')) {
    function avatarUrl(?string $p, string $n = ''): string {
        return 'https://ui-avatars.com/api/?name=' . urlencode($n ?: 'User') . '&background=1A237E&color=FFA726&bold=true&size=128';
    }
}
if (!function_exists('statusColor')) {
    function statusColor(string $s): string {
        return match(strtolower($s)) {
            'active','approved','completed','paid','present' => 'bg-green-100 text-green-800',
            'pending','draft'                                => 'bg-yellow-100 text-yellow-800',
            'inactive','rejected','terminated'               => 'bg-red-100 text-red-800',
            default                                          => 'bg-gray-100 text-gray-700',
        };
    }
}
if (!function_exists('statusBadge')) {
    function statusBadge(string $s): string {
        $l = ucwords(str_replace(['-','_'],' ',$s));
        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . statusColor($s) . '">' . $l . '</span>';
    }
}
if (!function_exists('unreadNotificationCount')) {
    function unreadNotificationCount(): int { return 0; }
}

sendSecurityHeaders();

// ── Build user from session ──────────────────────────────────────────────────
$user = [
    'id'          => $_SESSION['user_id']    ?? 1,
    'username'    => $_SESSION['username']   ?? 'admin',
    'email'       => $_SESSION['email']      ?? '',
    'role'        => $_SESSION['role']        ?? 'super_admin',
    'role_name'   => $_SESSION['role_name']   ?? 'Super Admin',
    'full_name'   => $_SESSION['full_name']   ?? 'System Administrator',
    'employee_id' => $_SESSION['employee_id'] ?? null,
    'avatar'      => $_SESSION['avatar']      ?? null,
];

// ── Pull live stats (gracefully falls back to 0 if DB not ready) ────────────
function dbStat(string $sql, array $p = []): int|string {
    try { return db()->fetchColumn($sql, $p) ?? 0; }
    catch (Throwable) { return 0; }
}

function dbRows(string $sql, array $p = []): array {
    try { return db()->fetchAll($sql, $p); }
    catch (Throwable) { return []; }
}

$stats = [
    'total_employees'  => dbStat("SELECT COUNT(*) FROM employees WHERE employment_status = 'active'"),
    'on_leave'         => dbStat("SELECT COUNT(*) FROM leave_requests WHERE status = 'approved'
                                 AND start_date <= CURDATE() AND end_date >= CURDATE()"),
    'pending_leaves'   => dbStat("SELECT COUNT(*) FROM leave_requests WHERE status = 'pending'"),
    'present_today'    => dbStat("SELECT COUNT(*) FROM attendance_records WHERE date = CURDATE() AND status = 'present'"),
    'payroll_this_month' => dbStat("SELECT COALESCE(SUM(net_pay),0) FROM payroll_items pi
                                   JOIN payroll_runs pr ON pr.id = pi.payroll_run_id
                                   WHERE MONTH(pr.created_at) = MONTH(CURDATE())
                                   AND YEAR(pr.created_at)  = YEAR(CURDATE())"),
    'new_this_month'   => dbStat("SELECT COUNT(*) FROM employees
                                 WHERE MONTH(hire_date) = MONTH(CURDATE())
                                 AND YEAR(hire_date)  = YEAR(CURDATE())"),
    'open_jobs'        => dbStat("SELECT COUNT(*) FROM job_postings WHERE status = 'published'"),
    'pending_reviews'  => dbStat("SELECT COUNT(*) FROM performance_reviews WHERE status = 'draft'"),
];

// Attendance last 7 days for chart
$attendance7 = dbRows(
    "SELECT date, COUNT(*) AS present,
            SUM(status = 'absent') AS absent,
            SUM(status = 'late')   AS late
     FROM attendance_records
     WHERE date >= CURDATE() - INTERVAL 6 DAY
     GROUP BY date ORDER BY date ASC"
);

// Dept headcount for doughnut
$deptData = dbRows(
    "SELECT d.name, COUNT(e.id) AS total
     FROM departments d
     LEFT JOIN employees e ON e.department_id = d.id AND e.employment_status = 'active'
     GROUP BY d.id ORDER BY total DESC LIMIT 7"
);

// Recent leave requests
$recentLeaves = dbRows(
    "SELECT lr.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
            lt.name AS leave_type, lt.color,
            e.avatar, d.name AS department
     FROM leave_requests lr
     JOIN employees  e  ON e.id  = lr.employee_id
     JOIN leave_types lt ON lt.id = lr.leave_type_id
     LEFT JOIN departments d ON d.id = e.department_id
     ORDER BY lr.created_at DESC LIMIT 6"
);

// Recent hires
$recentHires = dbRows(
    "SELECT e.*, d.name AS department, j.title AS job_title
     FROM employees e
     LEFT JOIN departments d ON d.id = e.department_id
     LEFT JOIN jobs j ON j.id = e.job_id
     ORDER BY e.created_at DESC LIMIT 5"
);

$unread = unreadNotificationCount();
?>
<!DOCTYPE html>
<html lang="en" x-data="dashboard()" x-init="init()">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — <?= e(APP_NAME) ?></title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Alpine -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
tailwind.config = {
    theme: {
        extend: {
            colors: {
                gold:  { DEFAULT:'#FFA726', dark:'#FB8C00', light:'#FFE0A3', xlight:'#FFF8EE' },
                navy:  { DEFAULT:'#1A237E', medium:'#283593', light:'#3949AB', xlight:'#E8EAF6' },
            },
            fontFamily: {
                display: ['"Playfair Display"','serif'],
                body:    ['"DM Sans"','sans-serif'],
            },
        }
    }
}
</script>

<style>
*, *::before, *::after { box-sizing: border-box; }

body {
    font-family: 'DM Sans', sans-serif;
    background: #F0F2F8;
    color: #1F2937;
    overflow-x: hidden;
}

/* ── Sidebar ── */
.sidebar {
    width: 260px;
    min-height: 100vh;
    background: #1A237E;
    position: fixed;
    top: 0; left: 0;
    display: flex;
    flex-direction: column;
    z-index: 50;
    transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
    box-shadow: 4px 0 24px rgba(26,35,126,0.15);
}

.sidebar-collapsed { transform: translateX(-260px); }

.sidebar-logo {
    padding: 1.5rem 1.5rem 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.sidebar-nav { flex: 1; padding: 1rem 0; overflow-y: auto; }
.sidebar-nav::-webkit-scrollbar { width: 3px; }
.sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 2px; }

.nav-section-label {
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.3);
    padding: 1rem 1.5rem 0.4rem;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.65rem 1.5rem;
    color: rgba(255,255,255,0.55);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    border-left: 3px solid transparent;
    transition: all 0.2s ease;
    position: relative;
}

.nav-item:hover {
    color: #fff;
    background: rgba(255,255,255,0.06);
    border-left-color: rgba(255,167,38,0.5);
}

.nav-item.active {
    color: #FFA726;
    background: rgba(255,167,38,0.1);
    border-left-color: #FFA726;
}

.nav-item .nav-icon {
    width: 18px;
    text-align: center;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.nav-badge {
    margin-left: auto;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 100px;
    background: #FFA726;
    color: #1A237E;
    line-height: 1.4;
}

/* ── Main content ── */
.main-content {
    margin-left: 260px;
    min-height: 100vh;
    transition: margin-left 0.3s cubic-bezier(0.4,0,0.2,1);
}

.main-collapsed { margin-left: 0; }

/* ── Topbar ── */
.topbar {
    background: #fff;
    border-bottom: 1px solid #E5E7EB;
    padding: 0 1.5rem;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 40;
    box-shadow: 0 1px 8px rgba(0,0,0,0.06);
}

/* ── Stat cards ── */
.stat-card {
    background: #fff;
    border-radius: 20px;
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.04);
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    opacity: 0;
    transform: translateY(24px);
    transition: box-shadow 0.25s, transform 0.25s;
}

.stat-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    transform: translateY(-2px) !important;
}

.stat-card-accent {
    position: absolute;
    top: 0; right: 0;
    width: 100px; height: 100px;
    border-radius: 50%;
    opacity: 0.08;
    transform: translate(30px, -30px);
}

.stat-value {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    color: #111827;
}

.stat-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

/* ── Chart cards ── */
.chart-card {
    background: #fff;
    border-radius: 20px;
    padding: 1.5rem;
    border: 1px solid rgba(0,0,0,0.04);
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    opacity: 0;
    transform: translateY(24px);
}

/* ── Table ── */
.data-table { width: 100%; border-collapse: collapse; }
.data-table th {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #9CA3AF;
    padding: 0 1rem 0.75rem;
    text-align: left;
    border-bottom: 1px solid #F3F4F6;
}
.data-table td {
    padding: 0.875rem 1rem;
    font-size: 0.875rem;
    border-bottom: 1px solid #F9FAFB;
    color: #374151;
}
.data-table tr:last-child td { border-bottom: none; }
.data-table tr:hover td { background: #FAFBFF; }

/* ── Avatar ── */
.avatar {
    width: 36px; height: 36px;
    border-radius: 10px;
    object-fit: cover;
    background: #E8EAF6;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; color: #3949AB;
    flex-shrink: 0;
}

/* ── Status pill ── */
.pill {
    display: inline-flex; align-items: center;
    padding: 3px 10px;
    border-radius: 100px;
    font-size: 11px;
    font-weight: 600;
}

/* ── Notification dot ── */
.notif-dot {
    position: absolute;
    top: -2px; right: -2px;
    width: 8px; height: 8px;
    background: #FFA726;
    border-radius: 50%;
    border: 2px solid #fff;
}

/* ── Progress bar ── */
.progress-bar {
    height: 6px;
    border-radius: 100px;
    background: #E8EAF6;
    overflow: hidden;
}
.progress-fill {
    height: 100%;
    border-radius: 100px;
    background: linear-gradient(90deg, #FFA726, #FB8C00);
    width: 0%;
    transition: width 1.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── Scrollbar ── */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 3px; }

/* ── Mobile overlay ── */
.sidebar-overlay {
    display: none;
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 49;
}

@media (max-width: 1024px) {
    .sidebar { transform: translateX(-260px); }
    .sidebar.mobile-open { transform: translateX(0); }
    .main-content { margin-left: 0 !important; }
    .sidebar-overlay.show { display: block; }
}

/* ── Quick action buttons ── */
.quick-btn {
    display: flex; flex-direction: column; align-items: center;
    gap: 0.5rem; padding: 1rem 0.75rem;
    border-radius: 16px; border: none; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px; font-weight: 600;
    transition: all 0.2s ease;
    text-decoration: none;
}
.quick-btn:hover { transform: translateY(-3px); }
</style>
</head>

<body x-cloak>

<!-- ── Sidebar overlay (mobile) ── -->
<div class="sidebar-overlay" :class="{ show: sidebarOpen }" @click="sidebarOpen = false"></div>

<!-- ══════════════════════════════════════════════
     SIDEBAR
══════════════════════════════════════════════ -->
<aside class="sidebar" :class="{ 'mobile-open': sidebarOpen }" id="sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:linear-gradient(135deg,#FFA726,#FB8C00); box-shadow:0 4px 14px rgba(255,167,38,0.35);">
                <i class="fas fa-users-cog text-white text-lg"></i>
            </div>
            <div>
                <div class="font-display text-white font-bold text-base leading-tight">CLSN HR</div>
                <div style="font-size:10px; color:rgba(255,255,255,0.35);">Platform v1.0</div>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav class="sidebar-nav">

        <div class="nav-section-label">Main</div>
        <a href="dashboard.php" class="nav-item active">
            <i class="fas fa-th-large nav-icon"></i> Dashboard
        </a>

        <div class="nav-section-label">People</div>
        <a href="employees/index.php" class="nav-item">
            <i class="fas fa-users nav-icon"></i> Employees
        </a>
        <a href="departments/index.php" class="nav-item">
            <i class="fas fa-sitemap nav-icon"></i> Departments
        </a>
        <a href="recruitment/index.php" class="nav-item">
            <i class="fas fa-user-plus nav-icon"></i> Recruitment
            <?php if($stats['open_jobs'] > 0): ?>
            <span class="nav-badge"><?= $stats['open_jobs'] ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label">Time & Leave</div>
        <a href="attendance/index.php" class="nav-item">
            <i class="fas fa-clock nav-icon"></i> Attendance
        </a>
        <a href="leave/index.php" class="nav-item">
            <i class="fas fa-calendar-minus nav-icon"></i> Leave
            <?php if($stats['pending_leaves'] > 0): ?>
            <span class="nav-badge"><?= $stats['pending_leaves'] ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label">Finance</div>
        <a href="../payroll/login.php" class="nav-item">
            <i class="fas fa-money-bill-wave nav-icon"></i> Payroll
        </a>

        <div class="nav-section-label">Performance</div>
        <a href="performance/index.php" class="nav-item">
            <i class="fas fa-chart-line nav-icon"></i> Performance
            <?php if($stats['pending_reviews'] > 0): ?>
            <span class="nav-badge"><?= $stats['pending_reviews'] ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label">System</div>
        <a href="reports/index.php" class="nav-item">
            <i class="fas fa-file-chart-column nav-icon"></i> Reports
        </a>
        <a href="settings/index.php" class="nav-item">
            <i class="fas fa-cog nav-icon"></i> Settings
        </a>
        <?php if(isSuperAdmin()): ?>
        <a href="settings/audit-logs.php" class="nav-item">
            <i class="fas fa-shield-alt nav-icon"></i> Audit Logs
        </a>
        <?php endif; ?>

    </nav>

    <!-- User card at bottom -->
    <div style="padding:1rem 1.25rem; border-top:1px solid rgba(255,255,255,0.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'], $user['full_name'])) ?>"
                 alt="avatar"
                 class="w-9 h-9 rounded-xl object-cover">
            <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px; color:rgba(255,255,255,0.4);"><?= e($user['role_name']) ?></div>
            </div>
            <a href="../auth/logout.php" title="Sign out"
               class="text-white/30 hover:text-white/70 transition-colors text-sm">
                <i class="fas fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>


<!-- ══════════════════════════════════════════════
     MAIN
══════════════════════════════════════════════ -->
<div class="main-content" id="mainContent">

    <!-- ── Topbar ── -->
    <header class="topbar">
        <div class="flex items-center gap-4">
            <!-- Hamburger -->
            <button @click="sidebarOpen = !sidebarOpen"
                    class="text-gray-500 hover:text-navy transition-colors lg:hidden">
                <i class="fas fa-bars text-lg"></i>
            </button>

            <!-- Page title -->
            <div>
                <h1 class="font-display font-bold text-gray-900 text-lg leading-tight">Dashboard</h1>
                <p class="text-xs text-gray-400"><?= date('l, d F Y') ?></p>
            </div>
        </div>

        <div class="flex items-center gap-3">

            <!-- Search -->
            <div class="relative hidden md:block">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" placeholder="Search employees…"
                       class="bg-gray-50 border border-gray-200 rounded-xl text-sm pl-8 pr-4 py-2 w-52
                              focus:outline-none focus:border-navy focus:ring-2 focus:ring-navy/10 transition-all">
            </div>

            <!-- Notifications -->
            <button class="relative w-10 h-10 rounded-xl bg-gray-50 border border-gray-200
                           flex items-center justify-center text-gray-500 hover:bg-navy hover:text-white
                           hover:border-navy transition-all">
                <i class="fas fa-bell text-sm"></i>
                <?php if($unread > 0): ?>
                <span class="notif-dot"></span>
                <?php endif; ?>
            </button>

            <!-- Profile -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                        class="flex items-center gap-2.5 pl-1 pr-3 py-1 rounded-xl
                               hover:bg-gray-50 transition-all border border-transparent hover:border-gray-200">
                    <img src="<?= e(avatarUrl($user['avatar'], $user['full_name'])) ?>"
                         class="w-8 h-8 rounded-lg object-cover">
                    <span class="text-sm font-semibold text-gray-700 hidden sm:block">
                        <?= e(explode(' ', $user['full_name'])[0]) ?>
                    </span>
                    <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                </button>

                <!-- Dropdown -->
                <div x-show="open" @click.away="open = false"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50"
                     x-cloak>
                    <div class="px-4 py-2 border-b border-gray-50 mb-1">
                        <p class="text-sm font-semibold text-gray-800"><?= e($user['full_name']) ?></p>
                        <p class="text-xs text-gray-400"><?= e($user['email']) ?></p>
                    </div>
                    <a href="profile.php" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-navy">
                        <i class="fas fa-user w-4 text-center"></i> My Profile
                    </a>
                    <a href="settings/index.php" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-navy">
                        <i class="fas fa-cog w-4 text-center"></i> Settings
                    </a>
                    <div class="border-t border-gray-100 mt-1 pt-1">
                        <a href="../auth/logout.php"
                           class="flex items-center gap-3 px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                            <i class="fas fa-right-from-bracket w-4 text-center"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>


    <!-- ── Page body ── -->
    <div class="p-6 space-y-6">

        <!-- Welcome banner -->
        <div id="welcomeBanner" class="rounded-2xl p-6 flex items-center justify-between overflow-hidden relative opacity-0"
             style="background:linear-gradient(135deg,#1A237E 0%,#283593 60%,#3949AB 100%);">
            <!-- Background circles -->
            <div class="absolute right-0 top-0 w-64 h-64 rounded-full opacity-10"
                 style="background:radial-gradient(circle,#FFA726,transparent); transform:translate(30%,-30%)"></div>
            <div class="absolute right-32 bottom-0 w-40 h-40 rounded-full opacity-10"
                 style="background:radial-gradient(circle,#FFA726,transparent); transform:translateY(40%)"></div>

            <div class="relative z-10">
                <p class="text-white/60 text-sm mb-1">Good <?= date('H') < 12 ? 'morning' : (date('H') < 17 ? 'afternoon' : 'evening') ?>,</p>
                <h2 class="font-display text-white text-2xl font-bold mb-3">
                    <?= e($user['full_name']) ?> 👋
                </h2>
                <div class="flex flex-wrap gap-3">
                    <?php if($stats['pending_leaves'] > 0): ?>
                    <a href="leave/index.php"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all"
                       style="background:rgba(255,167,38,0.2); color:#FFD54F; border:1px solid rgba(255,167,38,0.3);">
                        <i class="fas fa-hourglass-half text-xs"></i>
                        <?= $stats['pending_leaves'] ?> leave request<?= $stats['pending_leaves'] != 1 ? 's' : '' ?> awaiting
                    </a>
                    <?php endif; ?>
                    <a href="payroll/run.php"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all"
                       style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.15);">
                        <i class="fas fa-play text-xs"></i>
                        Run Payroll
                    </a>
                </div>
            </div>

            <div class="relative z-10 hidden md:flex flex-col items-end gap-2">
                <div class="text-right">
                    <div class="text-white/50 text-xs">This month's payroll</div>
                    <div class="font-display text-white text-2xl font-bold">
                        <?= formatCurrency($stats['payroll_this_month']) ?>
                    </div>
                </div>
            </div>
        </div>


        <!-- ── Stat cards ── -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" id="statGrid">

            <!-- Total Employees -->
            <div class="stat-card">
                <div class="stat-card-accent" style="background:#1A237E;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="stat-icon" style="background:#E8EAF6;">
                        <i class="fas fa-users" style="color:#3949AB;"></i>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-lg" style="background:#E8EAF6; color:#3949AB;">
                        +<?= $stats['new_this_month'] ?> this month
                    </span>
                </div>
                <div class="stat-value" id="count-employees">0</div>
                <div class="text-gray-500 text-sm mt-1 font-medium">Total Employees</div>
                <div class="progress-bar mt-3">
                    <div class="progress-fill" style="background:linear-gradient(90deg,#3949AB,#1A237E);"
                         data-width="<?= min(100, ($stats['total_employees'] / max(1,500)) * 100) ?>"></div>
                </div>
            </div>

            <!-- Present Today -->
            <div class="stat-card">
                <div class="stat-card-accent" style="background:#4CAF50;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="stat-icon" style="background:#E8F5E9;">
                        <i class="fas fa-user-check" style="color:#43A047;"></i>
                    </div>
                    <?php
                    $attendRate = $stats['total_employees'] > 0
                        ? round(($stats['present_today'] / $stats['total_employees']) * 100)
                        : 0;
                    ?>
                    <span class="text-xs font-semibold px-2 py-1 rounded-lg" style="background:#E8F5E9; color:#43A047;">
                        <?= $attendRate ?>% rate
                    </span>
                </div>
                <div class="stat-value" id="count-present">0</div>
                <div class="text-gray-500 text-sm mt-1 font-medium">Present Today</div>
                <div class="progress-bar mt-3">
                    <div class="progress-fill" style="background:linear-gradient(90deg,#66BB6A,#43A047);"
                         data-width="<?= $attendRate ?>"></div>
                </div>
            </div>

            <!-- On Leave -->
            <div class="stat-card">
                <div class="stat-card-accent" style="background:#FFA726;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="stat-icon" style="background:#FFF8EE;">
                        <i class="fas fa-plane-departure" style="color:#FB8C00;"></i>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-lg" style="background:#FFF8EE; color:#FB8C00;">
                        <?= $stats['pending_leaves'] ?> pending
                    </span>
                </div>
                <div class="stat-value" id="count-leave">0</div>
                <div class="text-gray-500 text-sm mt-1 font-medium">On Leave Today</div>
                <div class="progress-bar mt-3">
                    <div class="progress-fill" data-width="<?= min(100, ($stats['on_leave'] / max(1,$stats['total_employees'])) * 100) ?>"></div>
                </div>
            </div>

            <!-- Open Positions -->
            <div class="stat-card">
                <div class="stat-card-accent" style="background:#9C27B0;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="stat-icon" style="background:#F3E5F5;">
                        <i class="fas fa-briefcase" style="color:#8E24AA;"></i>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-lg" style="background:#F3E5F5; color:#8E24AA;">
                        Active
                    </span>
                </div>
                <div class="stat-value" id="count-jobs">0</div>
                <div class="text-gray-500 text-sm mt-1 font-medium">Open Positions</div>
                <div class="progress-bar mt-3">
                    <div class="progress-fill" style="background:linear-gradient(90deg,#BA68C8,#8E24AA);"
                         data-width="<?= min(100, $stats['open_jobs'] * 10) ?>"></div>
                </div>
            </div>

        </div>


        <!-- ── Charts row ── -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            <!-- Attendance chart (2/3 width) -->
            <div class="chart-card lg:col-span-2" id="attendanceChartCard">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-display font-bold text-gray-900 text-lg">Attendance Overview</h3>
                        <p class="text-gray-400 text-xs mt-0.5">Last 7 days</p>
                    </div>
                    <div class="flex gap-3 text-xs font-semibold">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm" style="background:#3949AB;"></span>
                            Present
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm" style="background:#FFA726;"></span>
                            Late
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm" style="background:#EF5350;"></span>
                            Absent
                        </span>
                    </div>
                </div>
                <canvas id="attendanceChart" height="120"></canvas>
            </div>

            <!-- Dept doughnut (1/3 width) -->
            <div class="chart-card" id="deptChartCard">
                <div class="mb-5">
                    <h3 class="font-display font-bold text-gray-900 text-lg">By Department</h3>
                    <p class="text-gray-400 text-xs mt-0.5">Headcount breakdown</p>
                </div>
                <canvas id="deptChart" height="190"></canvas>
                <!-- Legend -->
                <div class="mt-4 space-y-2" id="deptLegend"></div>
            </div>

        </div>


        <!-- ── Quick actions ── -->
        <div class="chart-card opacity-100" id="quickActions">
            <h3 class="font-display font-bold text-gray-900 text-base mb-4">Quick Actions</h3>
            <div class="grid grid-cols-4 sm:grid-cols-8 gap-2">
                <?php
                $actions = [
                    ['icon'=>'user-plus',      'label'=>'Add Employee',  'href'=>'employees/add.php',     'bg'=>'#E8EAF6', 'color'=>'#3949AB'],
                    ['icon'=>'money-bill-wave', 'label'=>'Run Payroll',   'href'=>'../payroll/login.php',       'bg'=>'#E8F5E9', 'color'=>'#43A047'],
                    ['icon'=>'calendar-plus',  'label'=>'Leave Request', 'href'=>'leave/index.php',       'bg'=>'#FFF8EE', 'color'=>'#FB8C00'],
                    ['icon'=>'clock',          'label'=>'Attendance',    'href'=>'attendance/index.php',  'bg'=>'#E3F2FD', 'color'=>'#1E88E5'],
                    ['icon'=>'file-invoice',   'label'=>'Payslip',       'href'=>'payroll/history.php',   'bg'=>'#F3E5F5', 'color'=>'#8E24AA'],
                    ['icon'=>'chart-bar',      'label'=>'Reports',       'href'=>'reports/index.php',     'bg'=>'#FCE4EC', 'color'=>'#E91E63'],
                    ['icon'=>'user-tie',       'label'=>'Recruitment',   'href'=>'recruitment/index.php', 'bg'=>'#E0F7FA', 'color'=>'#00897B'],
                    ['icon'=>'cog',            'label'=>'Settings',      'href'=>'settings/index.php',    'bg'=>'#F5F5F5', 'color'=>'#757575'],
                ];
                foreach($actions as $a): ?>
                <a href="<?= e($a['href']) ?>" class="quick-btn" style="background:<?= $a['bg'] ?>; color:<?= $a['color'] ?>;">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg"
                         style="background:<?= $a['color'] ?>20;">
                        <i class="fas fa-<?= $a['icon'] ?>"></i>
                    </div>
                    <span style="color:#4B5563;"><?= $a['label'] ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>


        <!-- ── Bottom row: Leave requests + Recent hires ── -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            <!-- Leave requests -->
            <div class="chart-card" id="leaveCard">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-display font-bold text-gray-900 text-lg">Leave Requests</h3>
                        <p class="text-gray-400 text-xs mt-0.5">Recent submissions</p>
                    </div>
                    <a href="leave/index.php"
                       class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-all"
                       style="background:#E8EAF6; color:#3949AB;">
                        View all
                    </a>
                </div>

                <?php if(empty($recentLeaves)): ?>
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-calendar-check text-3xl mb-2 opacity-30"></i>
                    <p class="text-sm">No leave requests yet</p>
                </div>
                <?php else: ?>
                <div class="space-y-3">
                    <?php foreach($recentLeaves as $lr): ?>
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <img src="<?= e(avatarUrl($lr['avatar'], $lr['employee_name'])) ?>"
                             class="w-9 h-9 rounded-xl object-cover flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-800 truncate"><?= e($lr['employee_name']) ?></div>
                            <div class="text-xs text-gray-400">
                                <?= e($lr['leave_type']) ?> •
                                <?= formatDate($lr['start_date']) ?> – <?= formatDate($lr['end_date']) ?>
                                (<?= $lr['days'] ?> day<?= $lr['days'] != 1 ? 's' : '' ?>)
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-1.5">
                            <span class="pill <?= statusColor($lr['status']) ?>">
                                <?= ucfirst($lr['status']) ?>
                            </span>
                            <?php if($lr['status'] === 'pending'): ?>
                            <div class="flex gap-1">
                                <button onclick="approveLeave(<?= $lr['id'] ?>)"
                                        class="w-6 h-6 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 transition-colors text-xs flex items-center justify-center">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button onclick="rejectLeave(<?= $lr['id'] ?>)"
                                        class="w-6 h-6 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition-colors text-xs flex items-center justify-center">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Recent hires -->
            <div class="chart-card" id="hiresCard">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-display font-bold text-gray-900 text-lg">Recent Hires</h3>
                        <p class="text-gray-400 text-xs mt-0.5">Latest onboarded employees</p>
                    </div>
                    <a href="employees/index.php"
                       class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-all"
                       style="background:#E8EAF6; color:#3949AB;">
                        View all
                    </a>
                </div>

                <?php if(empty($recentHires)): ?>
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-users text-3xl mb-2 opacity-30"></i>
                    <p class="text-sm">No employees yet</p>
                </div>
                <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Joined</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentHires as $emp): ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <img src="<?= e(avatarUrl($emp['avatar'], $emp['first_name'].' '.$emp['last_name'])) ?>"
                                         class="w-8 h-8 rounded-lg object-cover flex-shrink-0">
                                    <div>
                                        <div class="font-semibold text-gray-800 text-sm">
                                            <?= e($emp['first_name'].' '.$emp['last_name']) ?>
                                        </div>
                                        <div class="text-xs text-gray-400"><?= e($emp['job_title'] ?? '—') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-gray-500"><?= e($emp['department'] ?? '—') ?></td>
                            <td class="text-gray-500"><?= formatDate($emp['hire_date']) ?></td>
                            <td><?= statusBadge($emp['employment_status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

        </div>

    </div><!-- /page body -->
</div><!-- /main-content -->


<!-- ══════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════ -->

<!-- Chart data from PHP -->
<script>
const ATTENDANCE_DATA = <?= json_encode($attendance7) ?>;
const DEPT_DATA       = <?= json_encode($deptData) ?>;
const STATS           = <?= json_encode($stats) ?>;
</script>

<script>
// ── Alpine dashboard component ───────────────────────────────────────────
function dashboard() {
    return {
        sidebarOpen: false,
        init() {
            // Close sidebar on large screens
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) this.sidebarOpen = false;
            });
        }
    }
}
</script>

<script>
// ── GSAP entrance animations ─────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    gsap.registerPlugin(ScrollTrigger);

    const ease = 'power3.out';

    // Welcome banner
    gsap.to('#welcomeBanner', { opacity:1, y:0, duration:0.7, ease, delay:0.1 });

    // Stat cards stagger
    gsap.to('#statGrid .stat-card', {
        opacity:1, y:0,
        stagger:0.1, duration:0.6, ease:'back.out(1.3)',
        delay:0.3,
        onComplete: () => {
            // Animate counters
            animateCounter('count-employees', STATS.total_employees);
            animateCounter('count-present',   STATS.present_today);
            animateCounter('count-leave',     STATS.on_leave);
            animateCounter('count-jobs',      STATS.open_jobs);

            // Animate progress bars
            document.querySelectorAll('.progress-fill').forEach(bar => {
                bar.style.width = (bar.dataset.width || 0) + '%';
            });
        }
    });

    // Chart cards
    gsap.to('#attendanceChartCard, #deptChartCard', {
        opacity:1, y:0,
        stagger:0.15, duration:0.6, ease,
        delay:0.6,
        onComplete: buildCharts
    });

    // Bottom cards
    gsap.to('#leaveCard, #hiresCard', {
        opacity:1, y:0,
        stagger:0.1, duration:0.6, ease,
        delay:0.8
    });
});

// ── Animated counter ─────────────────────────────────────────────────────
function animateCounter(id, target) {
    const el  = document.getElementById(id);
    if (!el) return;
    const num = parseInt(target) || 0;
    let current = 0;
    const step  = Math.ceil(num / 40);
    const timer = setInterval(() => {
        current = Math.min(current + step, num);
        el.textContent = current.toLocaleString();
        if (current >= num) clearInterval(timer);
    }, 30);
}
</script>

<script>
// ── Chart.js ─────────────────────────────────────────────────────────────
function buildCharts() {

    // ── Attendance Bar Chart ──────────────────────────────────────────
    const attLabels  = ATTENDANCE_DATA.map(r => {
        const d = new Date(r.date);
        return d.toLocaleDateString('en-NG', { weekday:'short', day:'numeric' });
    });
    const attPresent = ATTENDANCE_DATA.map(r => parseInt(r.present) || 0);
    const attLate    = ATTENDANCE_DATA.map(r => parseInt(r.late)    || 0);
    const attAbsent  = ATTENDANCE_DATA.map(r => parseInt(r.absent)  || 0);

    // Fill missing days with zeros if no data
    const today = new Date();
    if (attLabels.length === 0) {
        for (let i = 6; i >= 0; i--) {
            const d = new Date(today); d.setDate(today.getDate() - i);
            attLabels.push(d.toLocaleDateString('en-NG', { weekday:'short', day:'numeric' }));
            attPresent.push(0); attLate.push(0); attAbsent.push(0);
        }
    }

    new Chart(document.getElementById('attendanceChart'), {
        type: 'bar',
        data: {
            labels: attLabels,
            datasets: [
                {
                    label: 'Present',
                    data: attPresent,
                    backgroundColor: '#3949AB',
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    label: 'Late',
                    data: attLate,
                    backgroundColor: '#FFA726',
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    label: 'Absent',
                    data: attAbsent,
                    backgroundColor: '#EF5350',
                    borderRadius: 6,
                    borderSkipped: false,
                },
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1A237E',
                    titleColor: '#FFA726',
                    bodyColor: '#fff',
                    cornerRadius: 10,
                    padding: 10,
                }
            },
            scales: {
                x: {
                    stacked: false,
                    grid: { display: false },
                    ticks: { font: { family: 'DM Sans', size: 11 }, color: '#9CA3AF' }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#F3F4F6' },
                    ticks: { font: { family: 'DM Sans', size: 11 }, color: '#9CA3AF', stepSize: 1 }
                }
            }
        }
    });

    // ── Department Doughnut ───────────────────────────────────────────
    const DEPT_COLORS = [
        '#1A237E','#3949AB','#FFA726','#43A047',
        '#E91E63','#00897B','#8E24AA'
    ];

    const deptLabels = DEPT_DATA.map(r => r.name);
    const deptCounts = DEPT_DATA.map(r => parseInt(r.total) || 0);

    // Fallback if no data
    const hasData = deptCounts.some(v => v > 0);

    new Chart(document.getElementById('deptChart'), {
        type: 'doughnut',
        data: {
            labels: hasData ? deptLabels : ['No data'],
            datasets: [{
                data:            hasData ? deptCounts : [1],
                backgroundColor: hasData ? DEPT_COLORS : ['#E8EAF6'],
                borderWidth: 3,
                borderColor: '#fff',
                hoverBorderWidth: 4,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1A237E',
                    titleColor: '#FFA726',
                    bodyColor: '#fff',
                    cornerRadius: 10,
                    padding: 10,
                }
            }
        }
    });

    // Custom legend
    const legendEl = document.getElementById('deptLegend');
    if (legendEl && hasData) {
        const total = deptCounts.reduce((a,b) => a+b, 0);
        deptLabels.slice(0,5).forEach((label, i) => {
            const pct = total > 0 ? Math.round((deptCounts[i]/total)*100) : 0;
            legendEl.innerHTML += `
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-sm flex-shrink-0" style="background:${DEPT_COLORS[i]};"></span>
                  <span class="text-xs text-gray-600 truncate">${label}</span>
                </div>
                <span class="text-xs font-bold text-gray-800">${deptCounts[i]} <span class="text-gray-400 font-normal">(${pct}%)</span></span>
              </div>`;
        });
    }
}
</script>

<script>
// ── Leave actions ────────────────────────────────────────────────────────
function approveLeave(id) {
    Swal.fire({
        title: 'Approve Leave?',
        text:  'This will notify the employee immediately.',
        icon:  'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Approve',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#43A047',
        cancelButtonColor:  '#9CA3AF',
        borderRadius: '16px',
    }).then(result => {
        if (result.isConfirmed) {
            fetch(`../api/leave/approve.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= e(csrfToken()) ?>'
                },
                body: JSON.stringify({ id })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon:'success', title:'Approved!', text:'Leave has been approved.', timer:2000, showConfirmButton:false });
                    setTimeout(() => location.reload(), 2000);
                } else {
                    Swal.fire({ icon:'error', title:'Error', text: data.message || 'Something went wrong.' });
                }
            })
            .catch(() => Swal.fire({ icon:'error', title:'Network Error', text:'Could not connect to server.' }));
        }
    });
}

function rejectLeave(id) {
    Swal.fire({
        title: 'Reject Leave?',
        input: 'textarea',
        inputLabel: 'Reason for rejection (optional)',
        inputPlaceholder: 'Enter reason…',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#EF5350',
        cancelButtonColor:  '#9CA3AF',
    }).then(result => {
        if (result.isConfirmed) {
            fetch(`../api/leave/reject.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= e(csrfToken()) ?>'
                },
                body: JSON.stringify({ id, reason: result.value })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon:'success', title:'Rejected', text:'Leave has been rejected.', timer:2000, showConfirmButton:false });
                    setTimeout(() => location.reload(), 2000);
                } else {
                    Swal.fire({ icon:'error', title:'Error', text: data.message || 'Something went wrong.' });
                }
            });
        }
    });
}
</script>

</body>
</html>