<?php
// ============================================================
//  admin/settings/audit-logs.php — Audit Trail
//  Candlelight Foundation HR Platform
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatDate')) { function formatDate($d,$f='d M Y H:i'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];

// ── Filters ───────────────────────────────────────────────────────────────────
$filterAction   = $_GET['action']   ?? '';
$filterUser     = $_GET['user']     ?? '';
$filterModule   = $_GET['module']   ?? '';
$filterDate     = $_GET['date']     ?? '';
$search         = trim($_GET['search'] ?? '');
$page           = max(1, (int)($_GET['page'] ?? 1));
$perPage        = 20;

// ── Action type config ────────────────────────────────────────────────────────
$actionConfig = [
    'LOGIN'             => ['bg'=>'bg-green-100', 'text'=>'text-green-700', 'icon'=>'sign-in-alt',    'label'=>'Login'],
    'LOGOUT'            => ['bg'=>'bg-gray-100',  'text'=>'text-gray-600',  'icon'=>'sign-out-alt',   'label'=>'Logout'],
    'CREATE_EMPLOYEE'   => ['bg'=>'bg-blue-100',  'text'=>'text-blue-700',  'icon'=>'user-plus',      'label'=>'Create Employee'],
    'UPDATE_EMPLOYEE'   => ['bg'=>'bg-yellow-100','text'=>'text-yellow-700','icon'=>'user-edit',      'label'=>'Update Employee'],
    'DELETE_EMPLOYEE'   => ['bg'=>'bg-red-100',   'text'=>'text-red-700',   'icon'=>'user-times',     'label'=>'Delete Employee'],
    'APPROVE_LEAVE'     => ['bg'=>'bg-green-100', 'text'=>'text-green-700', 'icon'=>'calendar-check', 'label'=>'Approve Leave'],
    'REJECT_LEAVE'      => ['bg'=>'bg-red-100',   'text'=>'text-red-700',   'icon'=>'calendar-times', 'label'=>'Reject Leave'],
    'RUN_PAYROLL'       => ['bg'=>'bg-purple-100','text'=>'text-purple-700','icon'=>'money-bill-wave','label'=>'Run Payroll'],
    'UPDATE_SETTINGS'   => ['bg'=>'bg-orange-100','text'=>'text-orange-700','icon'=>'cog',            'label'=>'Update Settings'],
    'CREATE_USER'       => ['bg'=>'bg-blue-100',  'text'=>'text-blue-700',  'icon'=>'user-shield',    'label'=>'Create User'],
    'RESET_PASSWORD'    => ['bg'=>'bg-yellow-100','text'=>'text-yellow-700','icon'=>'key',            'label'=>'Reset Password'],
    'EXPORT_REPORT'     => ['bg'=>'bg-teal-100',  'text'=>'text-teal-700',  'icon'=>'download',       'label'=>'Export Report'],
    'VIEW_PAYSLIP'      => ['bg'=>'bg-indigo-100','text'=>'text-indigo-700','icon'=>'file-invoice',   'label'=>'View Payslip'],
    'UPDATE_ATTENDANCE' => ['bg'=>'bg-yellow-100','text'=>'text-yellow-700','icon'=>'clock',          'label'=>'Update Attendance'],
    'CREATE_JOB'        => ['bg'=>'bg-blue-100',  'text'=>'text-blue-700',  'icon'=>'briefcase',      'label'=>'Post Job'],
    'HIRE_CANDIDATE'    => ['bg'=>'bg-green-100', 'text'=>'text-green-700', 'icon'=>'user-check',     'label'=>'Hire Candidate'],
];

// ── Demo audit log data (replace with DB query) ───────────────────────────────
$allLogs = [
    ['id'=>1, 'timestamp'=>'2025-04-28 09:15:22','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'LOGIN',           'module'=>'Auth',       'description'=>'Successful login from IP 102.89.45.12','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>2, 'timestamp'=>'2025-04-28 09:18:04','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'UPDATE_SETTINGS',  'module'=>'Settings',   'description'=>'Updated payroll configuration — pension rate changed from 7.5% to 8%','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>3, 'timestamp'=>'2025-04-28 09:32:47','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'CREATE_EMPLOYEE',  'module'=>'Employees',  'description'=>'Created new employee record: Ngozi Adeleke (CLSN-2025-0011)','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>4, 'timestamp'=>'2025-04-28 10:05:13','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'RUN_PAYROLL',      'module'=>'Payroll',    'description'=>'Payroll run completed for April 2025 — 10 employees processed, total net ₦3,425,600','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>5, 'timestamp'=>'2025-04-28 10:22:38','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'APPROVE_LEAVE',    'module'=>'Leave',      'description'=>'Approved sick leave for Bayo Nwosu (23–24 Apr, 2 days)','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>6, 'timestamp'=>'2025-04-28 10:45:09','user'=>'Team Manager',        'user_role'=>'Manager',    'action'=>'REJECT_LEAVE',     'module'=>'Leave',      'description'=>'Rejected annual leave request from James Taiwo — reason: insufficient cover','ip'=>'102.89.60.3','status'=>'success'],
    ['id'=>7, 'timestamp'=>'2025-04-28 11:00:52','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'CREATE_USER',      'module'=>'Settings',   'description'=>'Created new system user: Department Head account for Fatima Kabiru','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>8, 'timestamp'=>'2025-04-28 11:15:30','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'EXPORT_REPORT',    'module'=>'Reports',    'description'=>'Exported PAYE Tax Report for April 2025 as PDF','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>9, 'timestamp'=>'2025-04-28 11:44:17','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'UPDATE_EMPLOYEE',  'module'=>'Employees',  'description'=>'Updated employee record: Amaka Okonkwo — salary increased from ₦350,000 to ₦380,000','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>10,'timestamp'=>'2025-04-28 12:02:05','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'VIEW_PAYSLIP',     'module'=>'Payroll',    'description'=>'Viewed payslip for David Adeleke — April 2025','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>11,'timestamp'=>'2025-04-28 12:30:44','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'UPDATE_ATTENDANCE','module'=>'Attendance', 'description'=>'Manually corrected attendance for Grace Nnamdi — 28 Apr check-in updated to 08:00','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>12,'timestamp'=>'2025-04-28 13:10:22','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'CREATE_JOB',       'module'=>'Recruitment','description'=>'Posted new job: Physiotherapist (1 opening, Therapy Services dept)','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>13,'timestamp'=>'2025-04-28 13:45:58','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'RESET_PASSWORD',   'module'=>'Settings',   'description'=>'Admin password reset initiated for user: staff@candlelightspecialneeds.org','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>14,'timestamp'=>'2025-04-28 14:02:11','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'APPROVE_LEAVE',    'module'=>'Leave',      'description'=>'Approved compassionate leave for Fatima Kabiru (25–27 Apr, 3 days)','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>15,'timestamp'=>'2025-04-28 14:22:39','user'=>'Team Manager',        'user_role'=>'Manager',    'action'=>'LOGIN',            'module'=>'Auth',       'description'=>'Successful login from IP 102.89.60.3','ip'=>'102.89.60.3','status'=>'success'],
    ['id'=>16,'timestamp'=>'2025-04-27 16:55:03','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'DELETE_EMPLOYEE',  'module'=>'Employees',  'description'=>'Deleted employee record: John Placeholder (CLSN-2024-0099) — account deactivated','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>17,'timestamp'=>'2025-04-27 15:30:19','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'HIRE_CANDIDATE',   'module'=>'Recruitment','description'=>'Converted candidate Adaeze Nwofor to employee — offer accepted','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>18,'timestamp'=>'2025-04-27 11:12:44','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'RUN_PAYROLL',      'module'=>'Payroll',    'description'=>'Payroll run completed for March 2025 — 10 employees, total net ₦3,380,560','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>19,'timestamp'=>'2025-04-26 09:44:27','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'UPDATE_EMPLOYEE',  'module'=>'Employees',  'description'=>'Updated employment status: Chioma Ibe — changed to Senior Office Manager','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>20,'timestamp'=>'2025-04-25 17:01:55','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'EXPORT_REPORT',    'module'=>'Reports',    'description'=>'Exported Payroll Summary Report for March 2025 as CSV','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>21,'timestamp'=>'2025-04-25 14:38:12','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'UPDATE_SETTINGS',  'module'=>'Settings',   'description'=>'Updated SMTP settings — email host configured for candlelightspecialneeds.org','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>22,'timestamp'=>'2025-04-24 10:05:48','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'CREATE_EMPLOYEE',  'module'=>'Employees',  'description'=>'Created new employee record: Tunde Bello (CLSN-2025-0010)','ip'=>'102.89.51.8','status'=>'success'],
    ['id'=>23,'timestamp'=>'2025-04-23 16:22:30','user'=>'Team Manager',        'user_role'=>'Manager',    'action'=>'APPROVE_LEAVE',    'module'=>'Leave',      'description'=>'Approved annual leave for Amaka Okonkwo (28 Apr – 02 May, 5 days)','ip'=>'102.89.60.3','status'=>'success'],
    ['id'=>24,'timestamp'=>'2025-04-22 11:45:17','user'=>'System Administrator','user_role'=>'Super Admin','action'=>'LOGIN',            'module'=>'Auth',       'description'=>'Successful login from IP 102.89.45.12','ip'=>'102.89.45.12','status'=>'success'],
    ['id'=>25,'timestamp'=>'2025-04-21 09:30:04','user'=>'HR Manager',          'user_role'=>'HR Manager', 'action'=>'EXPORT_REPORT',    'module'=>'Reports',    'description'=>'Exported Employee Headcount Report for Q1 2025 as PDF','ip'=>'102.89.51.8','status'=>'success'],
];

// ── Apply filters ─────────────────────────────────────────────────────────────
$filtered = array_filter($allLogs, function($log) use ($filterAction,$filterUser,$filterModule,$filterDate,$search) {
    if ($filterAction && $log['action'] !== $filterAction) return false;
    if ($filterModule && $log['module'] !== $filterModule) return false;
    if ($filterUser   && stripos($log['user'], $filterUser) === false) return false;
    if ($filterDate   && !str_starts_with($log['timestamp'], $filterDate)) return false;
    if ($search) {
        $haystack = strtolower($log['user'].' '.$log['description'].' '.$log['action'].' '.$log['ip']);
        if (stripos($haystack, $search) === false) return false;
    }
    return true;
});
$filtered   = array_values($filtered);
$totalLogs  = count($filtered);
$totalPages = max(1, ceil($totalLogs / $perPage));
$pageLogs   = array_slice($filtered, ($page-1)*$perPage, $perPage);

// ── Summary stats ─────────────────────────────────────────────────────────────
$todayStr = date('Y-m-d');
$stats = [
    'today'    => count(array_filter($allLogs, fn($l) => str_starts_with($l['timestamp'], $todayStr))),
    'total'    => count($allLogs),
    'logins'   => count(array_filter($allLogs, fn($l) => $l['action'] === 'LOGIN')),
    'critical' => count(array_filter($allLogs, fn($l) => in_array($l['action'],['DELETE_EMPLOYEE','RESET_PASSWORD','RUN_PAYROLL','UPDATE_SETTINGS']))),
];

$modules  = array_unique(array_column($allLogs, 'module'));
$users    = array_unique(array_column($allLogs, 'user'));
sort($modules); sort($users);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Audit Logs — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script>
tailwind.config = {
    theme: { extend: {
        colors: {
            navy: { DEFAULT:'#1A237E', medium:'#283593', light:'#3949AB', xlight:'#E8EAF6' },
            gold: { DEFAULT:'#FFA726', dark:'#FB8C00' }
        },
        fontFamily: { display:['"Playfair Display"','serif'], body:['"DM Sans"','sans-serif'] }
    }}
}
</script>
<style>
*,*::before,*::after { box-sizing:border-box; }
body { font-family:'DM Sans',sans-serif; background:#F0F2F8; color:#1F2937; overflow-x:hidden; }

/* Sidebar */
.sidebar { width:260px; min-height:100vh; background:#1A237E; position:fixed; top:0; left:0; display:flex; flex-direction:column; z-index:50; box-shadow:4px 0 24px rgba(26,35,126,.15); transition:transform .3s; }
.main-content { margin-left:260px; min-height:100vh; }
.nav-section-label { font-size:9px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.3); padding:1rem 1.5rem .4rem; }
.nav-item { display:flex; align-items:center; gap:.75rem; padding:.65rem 1.5rem; color:rgba(255,255,255,.55); font-size:.875rem; font-weight:500; text-decoration:none; border-left:3px solid transparent; transition:all .2s; }
.nav-item:hover { color:#fff; background:rgba(255,255,255,.06); border-left-color:rgba(255,167,38,.5); }
.nav-item.active { color:#FFA726; background:rgba(255,167,38,.1); border-left-color:#FFA726; }
.nav-icon { width:18px; text-align:center; font-size:.9rem; flex-shrink:0; }

/* Topbar */
.topbar { background:#fff; border-bottom:1px solid #E5E7EB; padding:0 1.5rem; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:40; box-shadow:0 1px 8px rgba(0,0,0,.06); }

/* Cards */
.card { background:#fff; border-radius:20px; border:1px solid rgba(0,0,0,.04); box-shadow:0 2px 12px rgba(0,0,0,.05); }
.stat-card { background:#fff; border-radius:16px; padding:1.25rem; border:1px solid rgba(0,0,0,.04); box-shadow:0 2px 12px rgba(0,0,0,.05); opacity:0; transform:translateY(16px); will-change:opacity,transform; }

/* Buttons */
.btn-primary { display:inline-flex; align-items:center; gap:.5rem; padding:.625rem 1.25rem; background:linear-gradient(135deg,#FFA726,#FB8C00); color:#fff; font-size:.875rem; font-weight:600; border-radius:12px; border:none; cursor:pointer; transition:all .2s; text-decoration:none; }
.btn-primary:hover { transform:translateY(-1px); box-shadow:0 8px 24px rgba(255,167,38,.35); }
.btn-secondary { display:inline-flex; align-items:center; gap:.5rem; padding:.5rem 1rem; background:#F3F4F6; color:#374151; font-size:.875rem; font-weight:500; border-radius:10px; border:1px solid #E5E7EB; cursor:pointer; transition:all .2s; text-decoration:none; }
.btn-secondary:hover { background:#E5E7EB; }

/* Filters */
.filter-input { background:#F9FAFB; border:1px solid #E5E7EB; border-radius:10px; padding:.5rem .875rem; font-size:.875rem; outline:none; font-family:'DM Sans',sans-serif; color:#374151; transition:all .2s; }
.filter-input:focus { border-color:#3949AB; box-shadow:0 0 0 3px rgba(57,73,171,.08); background:#fff; }

/* Log table */
.log-table { width:100%; border-collapse:collapse; }
.log-table th { font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:#9CA3AF; padding:.75rem 1.25rem; text-align:left; border-bottom:1px solid #F3F4F6; white-space:nowrap; }
.log-table td { padding:.875rem 1.25rem; font-size:.8rem; border-bottom:1px solid #F9FAFB; color:#374151; vertical-align:top; }
.log-table tr:last-child td { border-bottom:none; }
.log-table tbody tr { transition:background .15s; }
.log-table tbody tr:hover td { background:#F8F9FF; }

/* Action badge */
.action-badge { display:inline-flex; align-items:center; gap:.375rem; padding:.3rem .75rem; border-radius:100px; font-size:.7rem; font-weight:600; white-space:nowrap; }
.action-badge i { font-size:.6rem; }

/* Pagination */
.page-btn { width:32px; height:32px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; font-size:.8rem; font-weight:600; border:1px solid #E5E7EB; cursor:pointer; transition:all .2s; text-decoration:none; color:#374151; background:#fff; }
.page-btn:hover { background:#E8EAF6; border-color:#3949AB; color:#1A237E; }
.page-btn.active { background:#1A237E; border-color:#1A237E; color:#FFA726; }
.page-btn.disabled { opacity:.4; cursor:not-allowed; pointer-events:none; }

/* Detail modal */
.log-detail { border-left:3px solid #E5E7EB; padding-left:1rem; margin-top:.375rem; }

::-webkit-scrollbar { width:5px; } ::-webkit-scrollbar-thumb { background:#D1D5DB; border-radius:3px; }
@media(max-width:1024px) { .sidebar{transform:translateX(-260px)} .sidebar.open{transform:translateX(0)} .main-content{margin-left:0} }
</style>
</head>

<body x-data="{
    sidebarOpen: false,
    expandedRow: null,
    toggleRow(id) { this.expandedRow = this.expandedRow === id ? null : id; }
}">

<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#FFA726,#FB8C00);">
                <i class="fas fa-users-cog text-white text-lg"></i>
            </div>
            <div>
                <div class="font-display text-white font-bold text-base leading-tight">CLSN HR</div>
                <div style="font-size:10px;color:rgba(255,255,255,.35);">Platform v1.0</div>
            </div>
        </div>
    </div>
    <nav style="flex:1;padding:1rem 0;overflow-y:auto;">
        <div class="nav-section-label">Main</div>
        <a href="../index.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Dashboard</a>
        <div class="nav-section-label">People</div>
        <a href="../employees/index.php" class="nav-item"><i class="fas fa-users nav-icon"></i> Employees</a>
        <a href="../departments/index.php" class="nav-item"><i class="fas fa-sitemap nav-icon"></i> Departments</a>
        <a href="../recruitment/index.php" class="nav-item"><i class="fas fa-user-plus nav-icon"></i> Recruitment</a>
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <div class="nav-section-label">Finance</div>
        <a href="../payroll/index.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
        <div class="nav-section-label">Performance</div>
        <a href="../performance/index.php" class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
        <div class="nav-section-label">System</div>
        <a href="../reports/index.php" class="nav-item"><i class="fas fa-file-alt nav-icon"></i> Reports</a>
        <a href="index.php" class="nav-item"><i class="fas fa-cog nav-icon"></i> Settings</a>
        <a href="audit-logs.php" class="nav-item active"><i class="fas fa-shield-alt nav-icon"></i> Audit Logs</a>
    </nav>
    <div style="padding:1rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>" class="w-9 h-9 rounded-xl object-cover">
            <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['role_name']) ?></div>
            </div>
            <a href="../../auth/logout.php" class="text-white/30 hover:text-white/70 text-sm"><i class="fas fa-right-from-bracket"></i></a>
        </div>
    </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen=!sidebarOpen" class="text-gray-500 hover:text-navy transition-colors lg:hidden">
                <i class="fas fa-bars text-lg"></i>
            </button>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="index.php" class="hover:text-navy transition-colors">Settings</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-semibold">Audit Logs</span>
            </div>
        </div>
        <div class="flex gap-2">
            <button onclick="exportLogs()" class="btn-secondary">
                <i class="fas fa-download"></i> Export CSV
            </button>
            <button onclick="window.location.reload()" class="btn-secondary">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </header>

    <div class="p-6 space-y-5">

        <!-- Header -->
        <div class="flex items-start justify-between flex-wrap gap-4" id="pageHeader">
            <div>
                <h1 class="font-display font-bold text-gray-900 text-2xl">Audit Trail</h1>
                <p class="text-sm text-gray-400 mt-1">Complete record of all system actions and user activity</p>
            </div>
            <div class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold"
                 style="background:#FFF8EE;border:1px solid #FFE0B2;color:#FB8C00;">
                <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
                <?= $stats['total'] ?> total entries · Live tracking
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" id="statsRow">
            <?php
            $statCards = [
                ['label'=>'Today\'s Activity', 'value'=>$stats['today'],    'icon'=>'calendar-day',  'bg'=>'#E8EAF6','color'=>'#3949AB','sub'=>'Actions logged today'],
                ['label'=>'Total Entries',      'value'=>$stats['total'],   'icon'=>'list-alt',      'bg'=>'#E8F5E9','color'=>'#43A047','sub'=>'All time audit trail'],
                ['label'=>'Login Events',        'value'=>$stats['logins'],  'icon'=>'sign-in-alt',   'bg'=>'#FFF8EE','color'=>'#FB8C00','sub'=>'Authentication events'],
                ['label'=>'Critical Actions',    'value'=>$stats['critical'],'icon'=>'exclamation-triangle','bg'=>'#FEE2E2','color'=>'#DC2626','sub'=>'High-impact changes'],
            ];
            foreach($statCards as $sc): ?>
            <div class="stat-card flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:<?= $sc['bg'] ?>;">
                    <i class="fas fa-<?= $sc['icon'] ?>" style="color:<?= $sc['color'] ?>;"></i>
                </div>
                <div>
                    <div class="font-display font-bold text-2xl text-gray-900 leading-tight"><?= $sc['value'] ?></div>
                    <div class="text-xs text-gray-500 font-medium"><?= $sc['label'] ?></div>
                    <div class="text-xs text-gray-400"><?= $sc['sub'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Filters -->
        <div class="card p-4" id="filterCard">
            <form method="GET" action="" class="flex flex-wrap items-center gap-3">
                <!-- Search -->
                <div class="relative flex-1 min-w-48">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?= e($search) ?>"
                           placeholder="Search by user, action, description or IP…"
                           class="filter-input w-full pl-8">
                </div>

                <!-- Action filter -->
                <select name="action" class="filter-input" onchange="this.form.submit()">
                    <option value="">All Actions</option>
                    <?php foreach($actionConfig as $key=>$cfg): ?>
                    <option value="<?= $key ?>" <?= $filterAction===$key?'selected':'' ?>><?= $cfg['label'] ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Module filter -->
                <select name="module" class="filter-input" onchange="this.form.submit()">
                    <option value="">All Modules</option>
                    <?php foreach($modules as $m): ?>
                    <option value="<?= e($m) ?>" <?= $filterModule===$m?'selected':'' ?>><?= e($m) ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- User filter -->
                <select name="user" class="filter-input" onchange="this.form.submit()">
                    <option value="">All Users</option>
                    <?php foreach($users as $u): ?>
                    <option value="<?= e($u) ?>" <?= $filterUser===$u?'selected':'' ?>><?= e($u) ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Date filter -->
                <input type="date" name="date" value="<?= e($filterDate) ?>"
                       class="filter-input" onchange="this.form.submit()">

                <button type="submit" class="btn-secondary">
                    <i class="fas fa-filter"></i> Filter
                </button>

                <?php if($search||$filterAction||$filterModule||$filterUser||$filterDate): ?>
                <a href="audit-logs.php" class="btn-secondary text-red-500 hover:bg-red-50 hover:border-red-200">
                    <i class="fas fa-times"></i> Clear
                </a>
                <?php endif; ?>

                <div class="ml-auto text-xs text-gray-400 font-medium">
                    <?= $totalLogs ?> result<?= $totalLogs!==1?'s':'' ?> found
                </div>
            </form>
        </div>

        <!-- Logs table -->
        <div class="card overflow-hidden" id="logsCard">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-display font-bold text-gray-900">Activity Log</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Showing <?= min($totalLogs, ($page-1)*$perPage+1) ?>–<?= min($totalLogs, $page*$perPage) ?> of <?= $totalLogs ?> entries
                        <?php if($filterAction||$filterModule||$filterUser||$filterDate||$search): ?>
                        · <span class="text-blue-600 font-semibold">Filtered</span>
                        <?php endif; ?>
                    </p>
                </div>
                <!-- Live indicator -->
                <div class="flex items-center gap-1.5 text-xs text-gray-400">
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    Live · Auto-refreshes every 60s
                </div>
            </div>

            <?php if(empty($pageLogs)): ?>
            <div class="text-center py-16 text-gray-400">
                <i class="fas fa-shield-alt text-4xl mb-3 opacity-20"></i>
                <p class="font-medium">No audit entries found</p>
                <p class="text-sm mt-1">Try adjusting your filters or search term</p>
                <a href="audit-logs.php" class="btn-secondary mt-4 inline-flex">Clear Filters</a>
            </div>
            <?php else: ?>

            <div class="overflow-x-auto">
                <table class="log-table">
                    <thead>
                        <tr>
                            <th style="width:160px;">Timestamp</th>
                            <th>User</th>
                            <th style="width:180px;">Action</th>
                            <th style="width:100px;">Module</th>
                            <th>Description</th>
                            <th style="width:120px;">IP Address</th>
                            <th style="width:40px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pageLogs as $log):
                            $ac = $actionConfig[$log['action']] ?? ['bg'=>'bg-gray-100','text'=>'text-gray-600','icon'=>'circle','label'=>$log['action']];
                        ?>
                        <tr>
                            <!-- Timestamp -->
                            <td>
                                <div class="font-mono text-xs text-gray-700 font-medium">
                                    <?= date('d M Y', strtotime($log['timestamp'])) ?>
                                </div>
                                <div class="font-mono text-xs text-gray-400">
                                    <?= date('H:i:s', strtotime($log['timestamp'])) ?>
                                </div>
                            </td>

                            <!-- User -->
                            <td>
                                <div class="flex items-center gap-2">
                                    <img src="<?= e(avatarUrl(null, $log['user'])) ?>"
                                         class="w-7 h-7 rounded-lg object-cover flex-shrink-0">
                                    <div>
                                        <div class="font-semibold text-gray-800 text-xs"><?= e($log['user']) ?></div>
                                        <div class="text-xs text-gray-400"><?= e($log['user_role']) ?></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Action badge -->
                            <td>
                                <span class="action-badge <?= $ac['bg'].' '.$ac['text'] ?>">
                                    <i class="fas fa-<?= $ac['icon'] ?>"></i>
                                    <?= $ac['label'] ?>
                                </span>
                            </td>

                            <!-- Module -->
                            <td>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600">
                                    <?= e($log['module']) ?>
                                </span>
                            </td>

                            <!-- Description -->
                            <td>
                                <div class="text-xs text-gray-700 leading-relaxed max-w-sm">
                                    <?= e($log['description']) ?>
                                </div>
                            </td>

                            <!-- IP -->
                            <td>
                                <span class="font-mono text-xs text-gray-400"><?= e($log['ip']) ?></span>
                            </td>

                            <!-- Expand toggle -->
                            <td>
                                <button @click="toggleRow(<?= $log['id'] ?>)"
                                        class="w-7 h-7 rounded-lg bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors border-none cursor-pointer text-xs">
                                    <i :class="expandedRow===<?= $log['id'] ?> ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Expanded detail row -->
                        <tr x-show="expandedRow===<?= $log['id'] ?>" x-cloak>
                            <td colspan="7" style="background:#F8F9FF;padding:.75rem 1.25rem;">
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                                    <div>
                                        <span class="font-bold text-gray-500 uppercase tracking-wider text-xs">Log ID</span>
                                        <div class="font-mono text-gray-700 mt-0.5">#<?= str_pad($log['id'],6,'0',STR_PAD_LEFT) ?></div>
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-500 uppercase tracking-wider text-xs">Full Timestamp</span>
                                        <div class="font-mono text-gray-700 mt-0.5"><?= e($log['timestamp']) ?></div>
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-500 uppercase tracking-wider text-xs">Action Code</span>
                                        <div class="font-mono text-gray-700 mt-0.5"><?= e($log['action']) ?></div>
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-500 uppercase tracking-wider text-xs">Status</span>
                                        <div class="mt-0.5">
                                            <span class="inline-flex items-center gap-1 text-green-600 font-semibold">
                                                <i class="fas fa-check-circle text-xs"></i> <?= ucfirst($log['status']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-span-2 md:col-span-4">
                                        <span class="font-bold text-gray-500 uppercase tracking-wider text-xs">Full Description</span>
                                        <div class="text-gray-700 mt-0.5 leading-relaxed"><?= e($log['description']) ?></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
            <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100">
                <p class="text-xs text-gray-500">
                    Page <?= $page ?> of <?= $totalPages ?>
                </p>
                <div class="flex items-center gap-1">
                    <!-- Prev -->
                    <?php
                    $qBase = http_build_query(array_filter(['search'=>$search,'action'=>$filterAction,'module'=>$filterModule,'user'=>$filterUser,'date'=>$filterDate]));
                    $qBase = $qBase ? '&'.$qBase : '';
                    ?>
                    <a href="?page=<?= max(1,$page-1) ?><?= $qBase ?>"
                       class="page-btn <?= $page<=1?'disabled':'' ?>">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </a>

                    <?php
                    $start = max(1, $page-2);
                    $end   = min($totalPages, $page+2);
                    if($start>1): ?>
                    <a href="?page=1<?= $qBase ?>" class="page-btn">1</a>
                    <?php if($start>2): ?><span class="text-gray-400 text-sm px-1">…</span><?php endif; ?>
                    <?php endif; ?>

                    <?php for($p=$start;$p<=$end;$p++): ?>
                    <a href="?page=<?= $p ?><?= $qBase ?>"
                       class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
                    <?php endfor; ?>

                    <?php if($end<$totalPages): ?>
                    <?php if($end<$totalPages-1): ?><span class="text-gray-400 text-sm px-1">…</span><?php endif; ?>
                    <a href="?page=<?= $totalPages ?><?= $qBase ?>" class="page-btn"><?= $totalPages ?></a>
                    <?php endif; ?>

                    <!-- Next -->
                    <a href="?page=<?= min($totalPages,$page+1) ?><?= $qBase ?>"
                       class="page-btn <?= $page>=$totalPages?'disabled':'' ?>">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <?php endif; ?>
        </div>

        <!-- Security notice -->
        <div class="card p-4 flex items-start gap-3" id="secNote">
            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info-circle text-blue-600 text-sm"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">Audit log retention policy</p>
                <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">
                    All actions are permanently recorded and cannot be edited or deleted. Logs are retained for a minimum of 24 months for compliance purposes.
                    Once the database is connected, logs will be written automatically on every user action across all modules.
                </p>
            </div>
        </div>

    </div>
</div>

<script>
// GSAP entrance
(function() {
    function run() {
        gsap.to('.stat-card', { opacity:1, y:0, stagger:.08, duration:.45, ease:'back.out(1.3)', delay:.05, clearProps:'will-change' });
        gsap.from(['#filterCard','#logsCard','#secNote'], { opacity:0, y:16, stagger:.07, duration:.4, ease:'power2.out', delay:.25 });
        gsap.from('#pageHeader', { opacity:0, y:-10, duration:.4, ease:'power2.out', delay:.05 });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => requestAnimationFrame(() => requestAnimationFrame(run)));
    } else {
        requestAnimationFrame(() => requestAnimationFrame(run));
    }
})();

// Auto-refresh every 60s
setTimeout(() => window.location.reload(), 60000);

// CSV export
function exportLogs() {
    const rows = [['Timestamp','User','Role','Action','Module','Description','IP','Status']];
    <?php foreach($filtered as $log): ?>
    rows.push([
        '<?= addslashes($log['timestamp']) ?>',
        '<?= addslashes($log['user']) ?>',
        '<?= addslashes($log['user_role']) ?>',
        '<?= addslashes($log['action']) ?>',
        '<?= addslashes($log['module']) ?>',
        '<?= addslashes(str_replace("'","\'", $log['description'])) ?>',
        '<?= addslashes($log['ip']) ?>',
        '<?= addslashes($log['status']) ?>',
    ]);
    <?php endforeach; ?>
    const csv = rows.map(r => r.map(c => '"'+String(c).replace(/"/g,'""')+'"').join(',')).join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'audit_logs_<?= date('Y-m-d') ?>.csv';
    a.click();
}
</script>
</body>
</html>