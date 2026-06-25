<?php
// ============================================================
//  employee/index.php â€” Employee Self-Service Portal
//  Candlelight Foundation HR Platform
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id']))           { header('Location: ../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e'))              { function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl'))      { function avatarUrl(?string $p, string $n = ''): string { return 'https://ui-avatars.com/api/?name='.urlencode($n ?: 'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatCurrency')) { function formatCurrency(float $a, bool $s = true): string { return ($s ? 'â‚¦' : '').number_format($a, 2); } }
if (!function_exists('formatDate'))     { function formatDate(string $d, string $f = 'd M Y'): string { if (empty($d)) return 'â€”'; try { return (new DateTime($d))->format($f); } catch (Exception $ex) { return 'â€”'; } } }

$user = [
    'full_name'   => $_SESSION['full_name']  ?? 'Staff Member',
    'role_name'   => $_SESSION['role_name']  ?? 'Employee',
    'avatar'      => $_SESSION['avatar']     ?? null,
    'email'       => $_SESSION['email']      ?? 'staff@candlelightspecialneeds.org',
    'employee_no' => 'CLSN-2025-0006',
    'department'  => 'Special Education',
    'job_title'   => 'Teaching Assistant',
    'hire_date'   => '2024-04-14',
    'phone'       => '08067890123',
    'manager'     => 'Amaka Okonkwo',
    'location'    => 'Office â€“ Lagos',
];

$today    = date('Y-m-d');
$greeting = date('H') < 12 ? 'Good morning' : (date('H') < 17 ? 'Good afternoon' : 'Good evening');
$activeTab = $_GET['tab'] ?? 'overview';

$leaveBalances = [
    ['type'=>'Annual Leave', 'used'=>3, 'total'=>20,'color'=>'#3949AB','bg'=>'#E8EAF6'],
    ['type'=>'Sick Leave',   'used'=>0, 'total'=>10,'color'=>'#43A047','bg'=>'#E8F5E9'],
    ['type'=>'Compassionate','used'=>0, 'total'=>3, 'color'=>'#E91E63','bg'=>'#FCE4EC'],
    ['type'=>'Study Leave',  'used'=>0, 'total'=>5, 'color'=>'#8E24AA','bg'=>'#F3E5F5'],
];
$recentLeave = [
    ['type'=>'Annual Leave','start'=>'2025-04-28','end'=>'2025-05-02','days'=>5,'status'=>'pending', 'applied'=>'2025-04-20',
     'relief_officer'=>'Ngozi Adeleke','handover_note'=>'Please cover the Monday morning IEP review session for Room 4B. All student files are in the shared folder. Contact Amaka if any issues arise.'],
    ['type'=>'Sick Leave',  'start'=>'2025-03-10','end'=>'2025-03-11','days'=>2,'status'=>'approved','applied'=>'2025-03-10',
     'relief_officer'=>'James Taiwo',  'handover_note'=>'James to handle the Tuesday afternoon therapy liaison meeting. Agenda document sent to his email.'],
];

// Team members available as relief officers (same department)
$reliefOfficers = [
    ['id'=>'2','name'=>'Ngozi Adeleke',  'role'=>'Classroom Assistant'],
    ['id'=>'3','name'=>'James Taiwo',    'role'=>'Special Needs Educator'],
    ['id'=>'4','name'=>'Tunde Bello',    'role'=>'Therapy Liaison Officer'],
    ['id'=>'5','name'=>'Yemi Adeyemi',   'role'=>'Programme Coordinator'],
    ['id'=>'6','name'=>'Amaka Okonkwo',  'role'=>'Head of Special Education'],
];
$payslips = [
    ['period'=>'April 2025',   'gross'=>418000,'paye'=>42000,'pension'=>33440,'net'=>342560,'date'=>'2025-04-25','status'=>'paid'],
    ['period'=>'March 2025',   'gross'=>418000,'paye'=>42000,'pension'=>33440,'net'=>342560,'date'=>'2025-03-25','status'=>'paid'],
    ['period'=>'February 2025','gross'=>418000,'paye'=>42000,'pension'=>33440,'net'=>342560,'date'=>'2025-02-25','status'=>'paid'],
    ['period'=>'January 2025', 'gross'=>418000,'paye'=>42000,'pension'=>33440,'net'=>342560,'date'=>'2025-01-25','status'=>'paid'],
];
$attendance = [
    ['date'=>'Mon 28 Apr','in'=>'08:02','out'=>'17:05','hrs'=>'9h 03m','status'=>'present'],
    ['date'=>'Tue 29 Apr','in'=>'08:15','out'=>'17:00','hrs'=>'8h 45m','status'=>'present'],
    ['date'=>'Wed 30 Apr','in'=>'09:20','out'=>'17:10','hrs'=>'7h 50m','status'=>'late'],
    ['date'=>'Thu 01 May','in'=>'â€”',    'out'=>'â€”',    'hrs'=>'â€”',     'status'=>'holiday'],
    ['date'=>'Fri 02 May','in'=>'08:00','out'=>'17:02','hrs'=>'9h 02m','status'=>'present'],
];
$goals = [
    ['title'=>'Complete classroom IEP updates for Q2','progress'=>65, 'due'=>'2025-06-30','priority'=>'high'],
    ['title'=>'Attend special needs educator workshop','progress'=>100,'due'=>'2025-04-15','priority'=>'medium'],
    ['title'=>'Submit monthly student progress reports','progress'=>30, 'due'=>'2025-05-15','priority'=>'high'],
];
$notifications = [
    ['icon'=>'check-circle',  'color'=>'#43A047','bg'=>'#E8F5E9','text'=>'Your March payslip is ready to download',     'time'=>'2 hours ago','unread'=>true],
    ['icon'=>'calendar-check','color'=>'#3949AB','bg'=>'#E8EAF6','text'=>'Leave request approved by Amaka Okonkwo',       'time'=>'Yesterday',  'unread'=>true],
    ['icon'=>'bell',          'color'=>'#FB8C00','bg'=>'#FFF8EE','text'=>'Performance review due in 2 weeks',              'time'=>'2 days ago', 'unread'=>false],
];
$statusStyle = [
    'present' => ['bg'=>'bg-green-100', 'text'=>'text-green-700'],
    'late'    => ['bg'=>'bg-yellow-100','text'=>'text-yellow-700'],
    'absent'  => ['bg'=>'bg-red-100',   'text'=>'text-red-700'],
    'holiday' => ['bg'=>'bg-blue-100',  'text'=>'text-blue-700'],
];
$unreadCount = count(array_filter($notifications, fn($n) => $n['unread']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Portal â€” <?= e(APP_NAME) ?></title>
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
        fontFamily: { display:['"Playfair Display"','serif'], body:['"DM Sans"','sans-serif'] },
        screens: { 'xs': '480px' }
    }}
}
</script>

<style>
*, *::before, *::after { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; }
body { font-family:'DM Sans',sans-serif; background:#F0F2F8; color:#1F2937; overflow-x:hidden; }

/* â”€â”€ SIDEBAR â”€â”€ */
.sidebar {
    width: 240px; min-height: 100vh;
    background: #1A237E;
    position: fixed; top:0; left:0;
    display: flex; flex-direction: column;
    z-index: 50;
    box-shadow: 4px 0 24px rgba(26,35,126,.15);
    transition: transform .3s cubic-bezier(.4,0,.2,1);
}
.main-content { margin-left: 240px; min-height: 100vh; }

.nav-section-label {
    font-size:9px; font-weight:700; letter-spacing:.14em;
    text-transform:uppercase; color:rgba(255,255,255,.3);
    padding:.875rem 1.25rem .35rem;
}
.nav-item {
    display:flex; align-items:center; gap:.75rem;
    padding:.6rem 1.25rem;
    color:rgba(255,255,255,.55); font-size:.85rem; font-weight:500;
    text-decoration:none; border-left:3px solid transparent;
    transition:all .2s; cursor:pointer;
    background:none; border-top:none; border-right:none; border-bottom:none;
    width:100%; text-align:left;
}
.nav-item:hover { color:#fff; background:rgba(255,255,255,.06); border-left-color:rgba(255,167,38,.5); }
.nav-item.active { color:#FFA726; background:rgba(255,167,38,.1); border-left-color:#FFA726; }
.nav-icon { width:18px; text-align:center; font-size:.875rem; flex-shrink:0; }
.nav-badge {
    margin-left:auto; font-size:10px; font-weight:700;
    padding:2px 6px; border-radius:100px;
    background:#FFA726; color:#1A237E;
}

/* â”€â”€ Dropdown sections in sidebar â”€â”€ */
.nav-dropdown { overflow:hidden; }
.nav-chevron {
    margin-left:auto; font-size:.65rem;
    transition:transform .28s ease; opacity:.6;
    flex-shrink:0;
}
.nav-dropdown.open .nav-chevron { transform:rotate(180deg); }
.nav-submenu {
    max-height:0; overflow:hidden;
    transition: max-height .35s ease, opacity .28s ease;
    opacity:0;
}
.nav-dropdown.open .nav-submenu { max-height:600px; opacity:1; }
.nav-sub {
    padding-left:2.75rem !important;
    font-size:.78rem !important;
    position:relative;
}
.nav-sub::before {
    content:''; position:absolute;
    left:1.5rem; top:50%;
    width:8px; height:1px;
    background:rgba(255,255,255,.16);
}
.nav-dropdown-toggle.is-active {
    color:#FFA726;
    background:rgba(255,167,38,.08);
    border-left-color:#FFA726;
}

/* â”€â”€ TOPBAR â”€â”€ */
.topbar {
    background:#fff; border-bottom:1px solid #E5E7EB;
    padding:0 1rem 0 1.25rem;
    height:60px; display:flex; align-items:center; justify-content:space-between;
    position:sticky; top:0; z-index:40;
    box-shadow:0 1px 8px rgba(0,0,0,.06);
}

/* â”€â”€ HAMBURGER (always present, hidden on lg) â”€â”€ */
.hamburger-btn {
    display:flex; align-items:center; justify-content:center;
    width:38px; height:38px; border-radius:10px;
    background:transparent; border:none; cursor:pointer;
    color:#374151; font-size:1.1rem;
    transition:background .2s, color .2s;
    flex-shrink:0;
}
.hamburger-btn:hover { background:#F3F4F6; color:#1A237E; }

/* â”€â”€ CARDS â”€â”€ */
.card { background:#fff; border-radius:20px; border:1px solid rgba(0,0,0,.04); box-shadow:0 2px 12px rgba(0,0,0,.05); }
.anim-card { opacity:0; transform:translateY(16px); will-change:opacity,transform; }

/* â”€â”€ BUTTONS â”€â”€ */
.btn-primary {
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.6rem 1.2rem;
    background:linear-gradient(135deg,#FFA726,#FB8C00);
    color:#fff; font-size:.85rem; font-weight:600;
    border-radius:12px; border:none; cursor:pointer;
    transition:all .2s; text-decoration:none; white-space:nowrap;
}
.btn-primary:hover { transform:translateY(-1px); box-shadow:0 8px 24px rgba(255,167,38,.35); }
.btn-ghost {
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.5rem .875rem;
    background:transparent; color:#6B7280; font-size:.8rem; font-weight:500;
    border-radius:10px; border:1px solid #E5E7EB;
    cursor:pointer; transition:all .2s; text-decoration:none;
}
.btn-ghost:hover { background:#F3F4F6; }

/* â”€â”€ CLOCK WIDGET â”€â”€ */
.clock-widget {
    background:linear-gradient(135deg,#1A237E,#3949AB);
    border-radius:20px; padding:1.5rem; color:#fff;
    position:relative; overflow:hidden;
}
.clock-time {
    font-family:'Playfair Display',serif;
    font-size:2.75rem; font-weight:800; color:#fff;
    line-height:1; letter-spacing:-.02em;
}

/* â”€â”€ PROGRESS BAR â”€â”€ */
.prog-bar { height:6px; border-radius:100px; background:#E8EAF6; overflow:hidden; }
.prog-fill { height:100%; border-radius:100px; width:0; transition:width 1.2s cubic-bezier(.4,0,.2,1); }

/* â”€â”€ PAYSLIP ROW â”€â”€ */
.payslip-row { display:flex; align-items:center; gap:1rem; padding:.875rem 0; border-bottom:1px solid #F9FAFB; }
.payslip-row:last-child { border-bottom:none; }

/* â”€â”€ BADGE â”€â”€ */
.badge { display:inline-flex; align-items:center; padding:.25rem .75rem; border-radius:100px; font-size:.7rem; font-weight:600; white-space:nowrap; }

/* â”€â”€ MODAL â”€â”€ */
.modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:100; display:flex; align-items:center; justify-content:center; padding:1rem; }
.form-input { width:100%; border:1.5px solid #E5E7EB; border-radius:10px; padding:.6rem .875rem; font-size:.875rem; font-family:'DM Sans',sans-serif; outline:none; transition:all .2s; }
.form-input:focus { border-color:#3949AB; box-shadow:0 0 0 3px rgba(57,73,171,.08); }
.form-label { display:block; font-size:.78rem; font-weight:600; color:#374151; margin-bottom:.35rem; }

/* â”€â”€ SCROLLBAR â”€â”€ */
::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-thumb { background:#D1D5DB; border-radius:3px; }

/* â”€â”€ RESPONSIVE â”€â”€ */
@media (max-width:1023px) {
    .sidebar { transform:translateX(-240px); }
    .sidebar.open { transform:translateX(0); }
    .main-content { margin-left:0; }
}

/* Mobile: reduce padding */
@media (max-width:639px) {
    .topbar { padding:0 .875rem; }
    .page-pad { padding:1rem; }
    .clock-time { font-size:2.2rem; }
    .card { border-radius:16px; }
    /* Stack payslip row on tiny screens */
    .payslip-row { flex-wrap:wrap; }
}

/* Touch: bigger tap targets on mobile */
@media (hover:none) {
    .nav-item { padding:.7rem 1.25rem; }
    .btn-primary, .btn-ghost { padding:.65rem 1.1rem; }
}
</style>
</head>

<body x-data="{
    sidebarOpen: false,
    activeTab: '<?= e($activeTab) ?>',
    leaveModal: false,
    payslipModal: false,
    selectedPayslip: null,
    clockedIn: false,
    clockInTime: null,
    perfOpen: true,
    companyOpen: true,
    setTab(t) {
        this.activeTab = t;
        this.sidebarOpen = false;
        history.replaceState(null,'','?tab='+t);
    }
}">

<!-- â”€â”€ Mobile sidebar overlay â”€â”€ -->
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden"
     x-show="sidebarOpen"
     @click="sidebarOpen=false"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     x-cloak></div>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     SIDEBAR
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<aside class="sidebar" :class="{'open': sidebarOpen}">

    <!-- Brand -->
    <div style="padding:1.25rem 1.25rem .875rem;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <div style="width:59px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <img src="../assets/logo.svg"
                    alt="Logo"
                    style="width:50px;height:50px;object-fit:contain;">
            </div>
            <div>
                <div class="font-display text-white font-bold text-sm leading-tight">CLSN HR</div>
                <div style="font-size:9px;color:rgba(255,255,255,.35);">HRIS Portal</div>
            </div>
        </div>
    </div>

    <!-- Mobile close button â€” only visible on mobile -->
    <div class="lg:hidden" style="padding:.5rem 1rem;background:rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:.7rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.35);">Navigation</span>
        <button @click="sidebarOpen=false"
                style="display:flex;align-items:center;gap:.35rem;padding:.35rem .75rem;border-radius:8px;background:rgba(255,255,255,.08);border:none;cursor:pointer;color:rgba(255,255,255,.65);font-size:.76rem;font-weight:500;transition:background .2s;"
                onmouseover="this.style.background='rgba(255,255,255,.14)'"
                onmouseout="this.style.background='rgba(255,255,255,.08)'">
            <i class="fas fa-times" style="font-size:.75rem;"></i> Close
        </button>
    </div>

    <!-- Mini profile -->
    <div style="padding:.875rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>"
                 style="width:38px;height:38px;border-radius:12px;object-fit:cover;flex-shrink:0;border:2px solid rgba(255,167,38,.4);">
            <div style="min-width:0;">
                <div style="color:#fff;font-size:.84rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($user['full_name']) ?></div>
                <div style="font-size:.65rem;color:rgba(255,255,255,.4);"><?= e($user['job_title']) ?></div>
                <div style="font-size:.62rem;color:rgba(255,167,38,.6);"><?= e($user['employee_no']) ?></div>
            </div>
        </div>
    </div>

    <!-- Nav (scrollable) -->
    <nav style="flex:1;padding:.625rem 0;overflow-y:auto;overflow-x:hidden;">

        <div class="nav-section-label">My Portal</div>

        <button @click="setTab('overview')" :class="activeTab==='overview'?'active':''" class="nav-item">
            <i class="fas fa-th-large nav-icon"></i> Overview
        </button>
        <button @click="setTab('payslips')" :class="activeTab==='payslips'?'active':''" class="nav-item">
            <i class="fas fa-file-invoice nav-icon"></i> My Payslips
        </button>
        <button @click="setTab('leave')" :class="activeTab==='leave'?'active':''" class="nav-item">
            <i class="fas fa-calendar-minus nav-icon"></i> Leave
            <span class="nav-badge">1</span>
        </button>
        <button @click="setTab('attendance')" :class="activeTab==='attendance'?'active':''" class="nav-item">
            <i class="fas fa-clock nav-icon"></i> Attendance
        </button>
        <button @click="setTab('goals')" :class="activeTab==='goals'?'active':''" class="nav-item">
            <i class="fas fa-bullseye nav-icon"></i> My Goals
        </button>

        <!-- â”€â”€ Performance dropdown â”€â”€ -->
        <div class="nav-section-label">Performance</div>
        <div class="nav-dropdown" :class="perfOpen ? 'open' : ''">
            <a href="performance.php"
               class="nav-item nav-dropdown-toggle"
               :class="perfOpen ? 'is-active' : ''"
               @click.prevent="perfOpen = !perfOpen">
                <i class="fas fa-chart-line nav-icon"></i>
                <span>Performance</span>
                <i class="fas fa-chevron-down nav-chevron"></i>
            </a>
            <div class="nav-submenu">
                <a href="performance-objectives.php"   class="nav-item nav-sub"><i class="fas fa-bullseye nav-icon" style="font-size:.7rem;"></i> Objectives</a>
                <a href="performance-appraisal.php"    class="nav-item nav-sub"><i class="fas fa-clipboard-check nav-icon" style="font-size:.7rem;"></i> Self-Appraisal</a>
                <a href="performance-reviews.php"      class="nav-item nav-sub"><i class="fas fa-star nav-icon" style="font-size:.7rem;"></i> Reviews</a>
                <a href="performance-evaluations.php"  class="nav-item nav-sub"><i class="fas fa-comments nav-icon" style="font-size:.7rem;"></i> Evaluations</a>
                <a href="performance-achievements.php" class="nav-item nav-sub"><i class="fas fa-trophy nav-icon" style="font-size:.7rem;"></i> Achievements</a>
                <a href="performance-pip.php"          class="nav-item nav-sub"><i class="fas fa-road nav-icon" style="font-size:.7rem;"></i> Improvement Plan</a>
            </div>
        </div>

        <!-- â”€â”€ Company dropdown â”€â”€ -->
        <div class="nav-section-label">Company</div>
        <div class="nav-dropdown" :class="companyOpen ? 'open' : ''">
            <button type="button"
                    class="nav-item nav-dropdown-toggle"
                    :class="companyOpen ? 'is-active' : ''"
                    @click="companyOpen = !companyOpen">
                <i class="fas fa-building nav-icon"></i>
                <span>Company</span>
                <i class="fas fa-chevron-down nav-chevron"></i>
            </button>
            <div class="nav-submenu">
                <a href="company-documents.php"  class="nav-item nav-sub"><i class="fas fa-folder-open nav-icon" style="font-size:.7rem;"></i> Documents</a>
                <a href="company-organogram.php" class="nav-item nav-sub"><i class="fas fa-sitemap nav-icon" style="font-size:.7rem;"></i> Organogram</a>
            </div>
        </div>

        <div class="nav-section-label">Account</div>
        <button @click="setTab('profile')" :class="activeTab==='profile'?'active':''" class="nav-item">
            <i class="fas fa-user nav-icon"></i> My Profile
        </button>
        <button @click="setTab('notifications')" :class="activeTab==='notifications'?'active':''" class="nav-item">
            <i class="fas fa-bell nav-icon"></i> Notifications
            <span class="nav-badge"><?= $unreadCount ?></span>
        </button>

    </nav>

    <!-- Logout -->
    <div style="padding:.875rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <a href="../auth/logout.php"
           style="display:flex;align-items:center;gap:.625rem;color:rgba(255,255,255,.38);font-size:.84rem;font-weight:500;text-decoration:none;transition:color .2s;"
           onmouseover="this.style.color='rgba(255,255,255,.75)'" onmouseout="this.style.color='rgba(255,255,255,.38)'">
            <i class="fas fa-right-from-bracket" style="width:18px;text-align:center;"></i> Sign Out
        </a>
    </div>
</aside>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     MAIN CONTENT
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:.625rem;">

            <!-- â”€â”€ HAMBURGER â€” visible on all screens <1024px â”€â”€ -->
            <button
                    @click="sidebarOpen = !sidebarOpen"
                    :aria-expanded="sidebarOpen"
                    aria-label="Toggle navigation"
                    style="display:flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;background:transparent;border:none;cursor:pointer;color:#374151;transition:background .2s, color .2s;flex-shrink:0;"
                    onmouseover="this.style.background='#F3F4F6';this.style.color='#1A237E'"
                    onmouseout="this.style.background='transparent';this.style.color='#374151'"
                    class="lg:hidden">
                <!-- Animated 3-bar hamburger â†’ X -->
                <span style="display:flex;flex-direction:column;justify-content:center;gap:5px;width:20px;height:20px;">
                    <span :style="sidebarOpen
                        ? 'transform:translateY(7px) rotate(45deg);'
                        : ''"
                          style="display:block;height:2px;width:20px;background:#374151;border-radius:2px;transition:transform .28s ease, opacity .2s ease;"></span>
                    <span :style="sidebarOpen ? 'opacity:0;' : ''"
                          style="display:block;height:2px;width:14px;background:#374151;border-radius:2px;transition:opacity .2s ease;"></span>
                    <span :style="sidebarOpen
                        ? 'transform:translateY(-7px) rotate(-45deg);'
                        : ''"
                          style="display:block;height:2px;width:20px;background:#374151;border-radius:2px;transition:transform .28s ease;"></span>
                </span>
            </button>

            <!-- Page title -->
            <div>
                <h1 class="font-display font-bold text-gray-900 leading-tight"
                    style="font-size:1rem;"
                    x-text="{
                        overview:'Overview',payslips:'My Payslips',
                        leave:'Leave',attendance:'Attendance',
                        goals:'My Goals',profile:'My Profile',
                        notifications:'Notifications'
                    }[activeTab] ?? 'Overview'">
                </h1>
                <p class="text-xs text-gray-400 hidden sm:block"><?= date('l, d F Y') ?></p>
            </div>
        </div>

        <!-- Right side -->
        <div style="display:flex;align-items:center;gap:.625rem;">
            <!-- Notifications bell -->
            <button @click="setTab('notifications')"
                    style="position:relative;width:36px;height:36px;border-radius:10px;background:#F9FAFB;border:1px solid #E5E7EB;display:flex;align-items:center;justify-content:center;color:#6B7280;cursor:pointer;transition:all .2s;flex-shrink:0;"
                    onmouseover="this.style.background='#1A237E';this.style.color='#FFA726';this.style.borderColor='#1A237E'"
                    onmouseout="this.style.background='#F9FAFB';this.style.color='#6B7280';this.style.borderColor='#E5E7EB'">
                <i class="fas fa-bell" style="font-size:.85rem;"></i>
                <?php if($unreadCount): ?>
                <span style="position:absolute;top:2px;right:2px;width:8px;height:8px;border-radius:50%;background:#FFA726;border:1.5px solid #fff;"></span>
                <?php endif; ?>
            </button>
            <!-- Avatar -->
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>"
                 style="width:32px;height:32px;border-radius:10px;object-fit:cover;cursor:pointer;flex-shrink:0;border:2px solid #E8EAF6;transition:border-color .2s;"
                 @click="setTab('profile')"
                 onmouseover="this.style.borderColor='#FFA726'"
                 onmouseout="this.style.borderColor='#E8EAF6'"
                 title="My Profile">
        </div>
    </header>

    <!-- â•â•â•â• PAGE CONTENT â•â•â•â• -->
    <div class="page-pad" style="padding:1.25rem 1.25rem 2rem;">
        <div style="display:flex;flex-direction:column;gap:1.25rem;">

        <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ OVERVIEW â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
        <div x-show="activeTab==='overview'" style="display:flex;flex-direction:column;gap:1.25rem;">

            <!-- Welcome + clock-in -->
            <div style="display:grid;grid-template-columns:1fr;gap:1rem;" class="lg:grid-cols-3">

                <!-- Welcome banner (spans 2 cols on lg) -->
                <div class="anim-card" data-welcome style="border-radius:20px;padding:1.25rem 1.5rem;position:relative;overflow:hidden;background:linear-gradient(135deg,#1A237E,#3949AB);">
                    <div style="position:absolute;top:0;right:0;width:160px;height:160px;border-radius:50%;background:radial-gradient(#FFA726,transparent);opacity:.1;transform:translate(30%,-30%);pointer-events:none;"></div>
                    <div style="position:relative;z-index:1;">
                        <p style="color:rgba(255,255,255,.55);font-size:.82rem;"><?= $greeting ?>,</p>
                        <h2 class="font-display" style="color:#fff;font-weight:800;font-size:clamp(1.2rem,3vw,1.5rem);margin-top:.2rem;"><?= e($user['full_name']) ?> ðŸ‘‹</h2>
                        <p style="color:rgba(255,255,255,.58);font-size:.78rem;margin-top:.35rem;"><?= e($user['job_title']) ?> &nbsp;Â·&nbsp; <?= e($user['department']) ?></p>
                        <div style="display:flex;flex-wrap:wrap;gap:.625rem;margin-top:1rem;">
                            <button @click="leaveModal=true" class="btn-primary" style="font-size:.8rem;padding:.5rem 1rem;">
                                <i class="fas fa-calendar-plus"></i> Request Leave
                            </button>
                            <button @click="setTab('payslips')" class="btn-ghost" style="color:rgba(255,255,255,.75);border-color:rgba(255,255,255,.25);font-size:.8rem;">
                                <i class="fas fa-file-invoice"></i> Payslips
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Clock-in widget -->
                <div class="clock-widget anim-card">
                    <div style="position:absolute;top:0;right:0;width:120px;height:120px;border-radius:50%;background:radial-gradient(#FFA726,transparent);opacity:.1;transform:translate(40%,-40%);pointer-events:none;"></div>
                    <div style="position:relative;z-index:1;">
                        <div style="color:rgba(255,255,255,.5);font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.25rem;">Current Time</div>
                        <div class="clock-time" id="liveClock">--:--</div>
                        <div style="color:rgba(255,255,255,.5);font-size:.72rem;margin-top:.3rem;"><?= date('D, d M Y') ?></div>
                        <div style="margin-top:1rem;">
                            <div x-show="!clockedIn">
                                <button @click="clockedIn=true;clockInTime=new Date()"
                                        style="width:100%;padding:.625rem;border-radius:12px;background:rgba(255,255,255,.14);color:#fff;font-weight:700;font-size:.82rem;border:none;cursor:pointer;backdrop-filter:blur(8px);transition:background .2s;"
                                        onmouseover="this.style.background='rgba(255,255,255,.22)'"
                                        onmouseout="this.style.background='rgba(255,255,255,.14)'">
                                    <i class="fas fa-sign-in-alt" style="margin-right:.4rem;"></i>Clock In
                                </button>
                            </div>
                            <div x-show="clockedIn" x-cloak>
                                <div style="color:rgba(255,255,255,.6);font-size:.72rem;margin-bottom:.5rem;">
                                    Clocked in at <span style="color:#fff;font-weight:600;" x-text="clockInTime ? clockInTime.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'}) : ''"></span>
                                </div>
                                <button @click="clockedIn=false;clockInTime=null"
                                        style="width:100%;padding:.625rem;border-radius:12px;background:rgba(239,68,68,.22);color:#FCA5A5;font-weight:700;font-size:.82rem;border:none;cursor:pointer;transition:background .2s;"
                                        onmouseover="this.style.background='rgba(239,68,68,.35)'"
                                        onmouseout="this.style.background='rgba(239,68,68,.22)'">
                                    <i class="fas fa-sign-out-alt" style="margin-right:.4rem;"></i>Clock Out
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stat cards â€” 2 cols on mobile, 4 on md+ -->
            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:.875rem;" class="md:grid-cols-4">
                <?php
                $stats = [
                    ['label'=>'Annual Leave Left','value'=>'17 days',           'icon'=>'umbrella-beach', 'bg'=>'#E8EAF6','color'=>'#3949AB'],
                    ['label'=>'Sick Leave Left',  'value'=>'10 days',           'icon'=>'heartbeat',      'bg'=>'#E8F5E9','color'=>'#43A047'],
                    ['label'=>'This Month Salary','value'=>formatCurrency(342560),'icon'=>'money-bill-wave','bg'=>'#FFF8EE','color'=>'#FB8C00'],
                    ['label'=>'Attendance Rate',  'value'=>'96%',               'icon'=>'user-check',     'bg'=>'#F3E5F5','color'=>'#8E24AA'],
                ];
                foreach($stats as $s): ?>
                <div class="card p-4 anim-card">
                    <div style="width:38px;height:38px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:.75rem;background:<?= $s['bg'] ?>;">
                        <i class="fas fa-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;font-size:.9rem;"></i>
                    </div>
                    <div class="font-display font-bold text-gray-900" style="font-size:clamp(1rem,3vw,1.25rem);line-height:1.1;"><?= $s['value'] ?></div>
                    <div style="font-size:.72rem;color:#6B7280;margin-top:.2rem;"><?= $s['label'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Payslips + Leave -->
            <div style="display:grid;grid-template-columns:1fr;gap:1rem;" class="md:grid-cols-2">

                <!-- Recent payslips -->
                <div class="card p-5 anim-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                        <h3 class="font-display font-bold text-gray-900">Recent Payslips</h3>
                        <button @click="setTab('payslips')" style="font-size:.75rem;font-weight:600;color:#1A237E;background:none;border:none;cursor:pointer;">View all</button>
                    </div>
                    <?php foreach(array_slice($payslips,0,3) as $ps): ?>
                    <div class="payslip-row">
                        <div style="width:34px;height:34px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-file-pdf" style="color:#EF4444;font-size:.85rem;"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:.84rem;color:#1F2937;"><?= $ps['period'] ?></div>
                            <div style="font-size:.72rem;color:#9CA3AF;">Gross: <?= formatCurrency($ps['gross']) ?></div>
                        </div>
                        <div style="text-align:right;flex-shrink:0;">
                            <div style="font-weight:700;font-size:.84rem;color:#1A237E;"><?= formatCurrency($ps['net']) ?></div>
                            <div style="font-size:.68rem;color:#43A047;">Paid</div>
                        </div>
                        <button @click="selectedPayslip=<?= htmlspecialchars(json_encode($ps),ENT_QUOTES) ?>;payslipModal=true"
                                style="width:30px;height:30px;border-radius:9px;background:#F3F4F6;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#9CA3AF;font-size:.75rem;flex-shrink:0;transition:all .2s;"
                                onmouseover="this.style.background='#E8EAF6';this.style.color='#1A237E'"
                                onmouseout="this.style.background='#F3F4F6';this.style.color='#9CA3AF'">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Leave requests -->
                <div class="card p-5 anim-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                        <h3 class="font-display font-bold text-gray-900">Leave Requests</h3>
                        <button @click="leaveModal=true"
                                style="font-size:.72rem;font-weight:600;padding:.35rem .875rem;border-radius:9px;background:#E8EAF6;color:#3949AB;border:none;cursor:pointer;">
                            + New
                        </button>
                    </div>
                    <?php foreach($recentLeave as $li): $ip = $li['status']==='pending'; ?>
                    <div style="display:flex;align-items:center;gap:.75rem;padding:.75rem 0;border-bottom:1px solid #F9FAFB;">
                        <div style="width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:<?= $ip?'#FFF8EE':'#E8F5E9' ?>;">
                            <i class="fas fa-calendar-<?= $ip?'day':'check' ?>" style="color:<?= $ip?'#FB8C00':'#43A047' ?>;font-size:.82rem;"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:.84rem;color:#1F2937;"><?= e($li['type']) ?></div>
                            <div style="font-size:.7rem;color:#9CA3AF;"><?= formatDate($li['start']) ?> â€“ <?= formatDate($li['end']) ?> (<?= $li['days'] ?> days)</div>
                            <?php if(!empty($li['relief_officer'])): ?>
                            <div style="font-size:.68rem;color:#6B7280;margin-top:.2rem;">
                                <i class="fas fa-user-shield" style="color:#9CA3AF;margin-right:.25rem;font-size:.6rem;"></i>Relief: <span style="font-weight:600;"><?= e($li['relief_officer']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <span class="badge <?= $ip?'bg-yellow-100 text-yellow-700':'bg-green-100 text-green-700' ?>">
                            <?= ucfirst($li['status']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Performance quick access -->
            <div class="card p-5 anim-card">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                    <h3 class="font-display font-bold text-gray-900">My Performance</h3>
                    <a href="performance.php" style="font-size:.75rem;font-weight:600;color:#1A237E;text-decoration:none;">View all</a>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;">
                    <a href="performance-objectives.php" style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:.875rem .5rem;border-radius:14px;background:#F9FAFB;border:1.5px solid transparent;transition:all .25s;text-decoration:none;text-align:center;"
                       onmouseover="this.style.background='#EFF6FF';this.style.borderColor='#BFDBFE'"
                       onmouseout="this.style.background='#F9FAFB';this.style.borderColor='transparent'">
                        <div style="width:34px;height:34px;border-radius:10px;background:#DBEAFE;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bullseye" style="color:#2563EB;font-size:.85rem;"></i></div>
                        <span style="font-size:.74rem;font-weight:600;color:#374151;">Objectives</span>
                        <span style="font-size:.68rem;color:#9CA3AF;">Q2 Active</span>
                    </a>
                    <a href="performance-appraisal.php" style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:.875rem .5rem;border-radius:14px;background:#F9FAFB;border:1.5px solid transparent;transition:all .25s;text-decoration:none;text-align:center;"
                       onmouseover="this.style.background='#FFF7ED';this.style.borderColor='#FED7AA'"
                       onmouseout="this.style.background='#F9FAFB';this.style.borderColor='transparent'">
                        <div style="width:34px;height:34px;border-radius:10px;background:#FFEDD5;display:flex;align-items:center;justify-content:center;"><i class="fas fa-clipboard-check" style="color:#EA580C;font-size:.85rem;"></i></div>
                        <span style="font-size:.74rem;font-weight:600;color:#374151;">Appraisal</span>
                        <span style="font-size:.68rem;color:#EA580C;font-weight:600;">Due Jun 30</span>
                    </a>
                    <a href="performance-achievements.php" style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:.875rem .5rem;border-radius:14px;background:#F9FAFB;border:1.5px solid transparent;transition:all .25s;text-decoration:none;text-align:center;"
                       onmouseover="this.style.background='#F0FDF4';this.style.borderColor='#BBF7D0'"
                       onmouseout="this.style.background='#F9FAFB';this.style.borderColor='transparent'">
                        <div style="width:34px;height:34px;border-radius:10px;background:#DCFCE7;display:flex;align-items:center;justify-content:center;"><i class="fas fa-trophy" style="color:#16A34A;font-size:.85rem;"></i></div>
                        <span style="font-size:.74rem;font-weight:600;color:#374151;">Achievements</span>
                        <span style="font-size:.68rem;color:#9CA3AF;">3 logged</span>
                    </a>
                </div>
            </div>

        </div><!-- /overview -->


        <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ PAYSLIPS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
        <div x-show="activeTab==='payslips'" x-cloak style="display:flex;flex-direction:column;gap:1rem;">
            <?php foreach($payslips as $ps): ?>
            <div class="card anim-card" style="padding:1.25rem;display:flex;flex-wrap:wrap;align-items:center;gap:1rem;">
                <div style="width:42px;height:42px;border-radius:14px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-file-pdf" style="color:#EF4444;font-size:1rem;"></i>
                </div>
                <div style="flex:1;min-width:160px;">
                    <div class="font-display font-bold text-gray-900"><?= $ps['period'] ?></div>
                    <div style="font-size:.72rem;color:#9CA3AF;margin-top:.2rem;">
                        <?= formatDate($ps['date']) ?> &nbsp;Â·&nbsp; Gross: <?= formatCurrency($ps['gross']) ?> &nbsp;Â·&nbsp; PAYE: -<?= formatCurrency($ps['paye']) ?>
                    </div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <div class="font-display font-bold" style="font-size:1.2rem;color:#1A237E;"><?= formatCurrency($ps['net']) ?></div>
                    <div style="font-size:.7rem;color:#9CA3AF;">Net Pay</div>
                </div>
                <span class="badge bg-green-100 text-green-700">Paid</span>
                <div style="display:flex;gap:.5rem;flex-shrink:0;">
                    <button @click="selectedPayslip=<?= htmlspecialchars(json_encode($ps),ENT_QUOTES) ?>;payslipModal=true" class="btn-ghost">
                        <i class="fas fa-eye"></i> View
                    </button>
                    <button class="btn-ghost" style="color:#EF4444;border-color:#FECACA;">
                        <i class="fas fa-download"></i> PDF
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>


        <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ LEAVE â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
        <div x-show="activeTab==='leave'" x-cloak style="display:flex;flex-direction:column;gap:1.25rem;">
            <!-- Balances -->
            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:.875rem;" class="lg:grid-cols-4">
                <?php foreach($leaveBalances as $lb):
                    $remaining = $lb['total'] - $lb['used'];
                    $pct = round(($remaining / $lb['total']) * 100);
                ?>
                <div class="card p-4 anim-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;">
                        <div style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:<?= $lb['bg'] ?>;">
                            <i class="fas fa-calendar" style="color:<?= $lb['color'] ?>;font-size:.82rem;"></i>
                        </div>
                        <span class="font-display font-bold text-gray-900" style="font-size:1.5rem;"><?= $remaining ?></span>
                    </div>
                    <div style="font-weight:600;font-size:.84rem;color:#374151;"><?= $lb['type'] ?></div>
                    <div style="font-size:.7rem;color:#9CA3AF;margin-top:.15rem;"><?= $lb['used'] ?> used of <?= $lb['total'] ?></div>
                    <div class="prog-bar" style="margin-top:.75rem;">
                        <div class="prog-fill" style="background:<?= $lb['color'] ?>;width:<?= $pct ?>%;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- Leave history -->
            <div class="card overflow-hidden anim-card">
                <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #F3F4F6;">
                    <div>
                        <h3 class="font-display font-bold text-gray-900">Leave Requests</h3>
                        <p style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;">Your leave history</p>
                    </div>
                    <button @click="leaveModal=true" class="btn-primary" style="font-size:.8rem;padding:.5rem 1rem;">
                        <i class="fas fa-plus"></i> New
                    </button>
                </div>
                <?php foreach($recentLeave as $li): $ip = $li['status']==='pending'; ?>
                <div x-data="{expanded:false}"
                     style="border-bottom:1px solid #F9FAFB;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.875rem;padding:.875rem 1.25rem;transition:background .15s;cursor:pointer;"
                         @click="expanded=!expanded"
                         onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.5rem;">
                                <span style="font-weight:600;font-size:.875rem;color:#1F2937;"><?= e($li['type']) ?></span>
                                <?php if(!empty($li['relief_officer'])): ?>
                                <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.68rem;font-weight:600;padding:.18rem .6rem;border-radius:100px;background:#E8EAF6;color:#3949AB;">
                                    <i class="fas fa-user-shield" style="font-size:.55rem;"></i><?= e($li['relief_officer']) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size:.72rem;color:#9CA3AF;margin-top:.2rem;">
                                <?= formatDate($li['start']) ?> â€“ <?= formatDate($li['end']) ?>
                                &nbsp;Â·&nbsp; <?= $li['days'] ?> day<?= $li['days']!=1?'s':'' ?>
                                &nbsp;Â·&nbsp; Applied <?= formatDate($li['applied']) ?>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:.625rem;flex-shrink:0;">
                            <span class="badge <?= $ip?'bg-yellow-100 text-yellow-700':'bg-green-100 text-green-700' ?>"><?= ucfirst($li['status']) ?></span>
                            <?php if($ip): ?>
                            <button onclick="event.stopPropagation()" class="btn-ghost" style="color:#EF4444;border-color:#FECACA;font-size:.78rem;">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <?php endif; ?>
                            <div style="width:24px;height:24px;border-radius:7px;background:#F3F4F6;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .2s;">
                                <i class="fas" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'" style="font-size:.65rem;color:#9CA3AF;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Expandable handover note -->
                    <div x-show="expanded" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         style="padding:0 1.25rem .875rem;">
                        <?php if(!empty($li['handover_note'])): ?>
                        <div style="background:#FAFAFA;border:1px solid #F0F0F0;border-radius:12px;padding:.875rem 1rem;">
                            <div style="font-size:.65rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#9CA3AF;margin-bottom:.5rem;">
                                <i class="fas fa-clipboard-list" style="margin-right:.35rem;color:#C5CAE9;"></i>Handover Note
                            </div>
                            <p style="font-size:.82rem;color:#374151;line-height:1.6;"><?= e($li['handover_note']) ?></p>
                        </div>
                        <?php else: ?>
                        <div style="background:#FAFAFA;border:1px dashed #E5E7EB;border-radius:12px;padding:.875rem 1rem;text-align:center;">
                            <p style="font-size:.78rem;color:#9CA3AF;"><i class="fas fa-clipboard" style="margin-right:.375rem;"></i>No handover note added.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>


        <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ ATTENDANCE â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
        <div x-show="activeTab==='attendance'" x-cloak>
            <div class="card overflow-hidden anim-card">
                <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #F3F4F6;">
                    <div>
                        <h3 class="font-display font-bold text-gray-900">My Attendance</h3>
                        <p style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;">This week</p>
                    </div>
                    <span class="badge bg-green-100 text-green-700">96% Rate</span>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;min-width:480px;">
                        <thead>
                            <tr>
                                <?php foreach(['Date','Check In','Check Out','Duration','Status'] as $h): ?>
                                <th style="font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#9CA3AF;padding:.75rem 1rem;text-align:left;border-bottom:1px solid #F3F4F6;white-space:nowrap;"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($attendance as $a):
                                $ss = $statusStyle[$a['status']] ?? ['bg'=>'bg-gray-100','text'=>'text-gray-600']; ?>
                            <tr style="border-bottom:1px solid #F9FAFB;">
                                <td style="padding:.8rem 1rem;font-size:.84rem;font-weight:600;color:#374151;"><?= $a['date'] ?></td>
                                <td style="padding:.8rem 1rem;font-size:.84rem;font-family:monospace;color:#374151;"><?= $a['in'] ?></td>
                                <td style="padding:.8rem 1rem;font-size:.84rem;font-family:monospace;color:#374151;"><?= $a['out'] ?></td>
                                <td style="padding:.8rem 1rem;font-size:.84rem;color:#6B7280;"><?= $a['hrs'] ?></td>
                                <td style="padding:.8rem 1rem;">
                                    <span class="badge <?= $ss['bg'].' '.$ss['text'] ?>"><?= ucfirst($a['status']) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ GOALS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
        <div x-show="activeTab==='goals'" x-cloak style="display:flex;flex-direction:column;gap:1rem;">
            <?php foreach($goals as $g):
                $done = $g['progress'] >= 100;
                $fc   = $done ? '#43A047' : ($g['progress'] >= 50 ? '#3949AB' : '#FFA726');
            ?>
            <div class="card p-5 anim-card">
                <div style="display:flex;flex-wrap:wrap;align-items:flex-start;gap:.75rem;margin-bottom:.875rem;">
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;color:#1F2937;line-height:1.4;"><?= e($g['title']) ?></div>
                        <div style="font-size:.72rem;color:#9CA3AF;margin-top:.2rem;">Due: <?= formatDate($g['due']) ?></div>
                    </div>
                    <span class="badge <?= $g['priority']==='high'?'bg-red-100 text-red-700':'bg-yellow-100 text-yellow-700' ?>"><?= ucfirst($g['priority']) ?></span>
                    <span class="badge <?= $done?'bg-green-100 text-green-700':'bg-blue-100 text-blue-700' ?>"><?= $done?'Done':'In Progress' ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <div class="prog-bar" style="flex:1;">
                        <div class="prog-fill" style="background:<?= $fc ?>;width:<?= $g['progress'] ?>%;"></div>
                    </div>
                    <span style="font-size:.84rem;font-weight:700;color:#374151;flex-shrink:0;"><?= $g['progress'] ?>%</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>


        <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ PROFILE â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
        <div x-show="activeTab==='profile'" x-cloak style="display:flex;flex-direction:column;gap:1rem;">
            <!-- Header -->
            <div class="card overflow-hidden anim-card">
                <div style="height:88px;background:linear-gradient(135deg,#1A237E,#3949AB);position:relative;">
                    <div style="position:absolute;inset:0;opacity:.1;background:radial-gradient(circle at 80% 50%,#FFA726,transparent);"></div>
                </div>
                <div style="padding:0 1.25rem 1.25rem;position:relative;">
                    <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>"
                         style="width:60px;height:60px;border-radius:18px;object-fit:cover;border:3px solid #fff;margin-top:-30px;margin-bottom:.75rem;box-shadow:0 4px 14px rgba(0,0,0,.1);">
                    <div class="font-display font-bold text-gray-900" style="font-size:1.2rem;"><?= e($user['full_name']) ?></div>
                    <div style="font-size:.82rem;color:#6B7280;"><?= e($user['job_title']) ?> Â· <?= e($user['department']) ?></div>
                    <div style="font-family:monospace;font-size:.72rem;color:#9CA3AF;margin-top:.15rem;"><?= e($user['employee_no']) ?></div>
                </div>
            </div>
            <!-- Details grid -->
            <div style="display:grid;grid-template-columns:1fr;gap:1rem;" class="md:grid-cols-2">
                <div class="card p-5 anim-card">
                    <h4 style="font-weight:600;color:#374151;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;"><i class="fas fa-user" style="color:#9CA3AF;font-size:.82rem;"></i> Personal Details</h4>
                    <?php foreach([
                        ['Email',     $user['email']],
                        ['Phone',     $user['phone']],
                        ['Dept',      $user['department']],
                        ['Job Title', $user['job_title']],
                        ['Manager',   $user['manager']],
                        ['Location',  $user['location']],
                        ['Joined',    formatDate($user['hire_date'])],
                    ] as [$l,$v]): ?>
                    <div style="display:flex;flex-direction:column;gap:.15rem;padding:.55rem 0;border-bottom:1px solid #F9FAFB;">
                        <span style="font-size:.65rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#9CA3AF;"><?= $l ?></span>
                        <span style="font-size:.84rem;color:#1F2937;font-weight:500;word-break:break-all;"><?= e($v) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="card p-5 anim-card">
                    <h4 style="font-weight:600;color:#374151;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;"><i class="fas fa-lock" style="color:#9CA3AF;font-size:.82rem;"></i> Account Security</h4>
                    <div style="display:flex;flex-direction:column;gap:.75rem;">
                        <div style="padding:1rem;border-radius:12px;background:#F9FAFB;border:1px solid #F3F4F6;">
                            <div style="font-size:.84rem;font-weight:600;color:#374151;">Password</div>
                            <div style="font-size:.72rem;color:#9CA3AF;margin-top:.15rem;">Last changed: Never</div>
                            <button class="btn-ghost" style="margin-top:.75rem;font-size:.76rem;"><i class="fas fa-key" style="margin-right:.3rem;"></i> Change Password</button>
                        </div>
                        <div style="padding:1rem;border-radius:12px;background:#F9FAFB;border:1px solid #F3F4F6;">
                            <div style="font-size:.84rem;font-weight:600;color:#374151;">Two-Factor Auth</div>
                            <div style="font-size:.72rem;color:#9CA3AF;margin-top:.15rem;">Not enabled</div>
                            <button class="btn-ghost" style="margin-top:.75rem;font-size:.76rem;"><i class="fas fa-shield-alt" style="margin-right:.3rem;"></i> Enable 2FA</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ NOTIFICATIONS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
        <div x-show="activeTab==='notifications'" x-cloak>
            <div class="card overflow-hidden anim-card">
                <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #F3F4F6;">
                    <h3 class="font-display font-bold text-gray-900">Notifications</h3>
                    <button class="btn-ghost" style="font-size:.76rem;">Mark all read</button>
                </div>
                <?php foreach($notifications as $n): ?>
                <div style="display:flex;align-items:flex-start;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid #F9FAFB;transition:background .15s;<?= $n['unread']?'background:rgba(59,130,246,.03);':'' ?>"
                     onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='<?= $n['unread']?'rgba(59,130,246,.03)':'' ?>'">
                    <div style="width:36px;height:36px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:<?= $n['bg'] ?>;">
                        <i class="fas fa-<?= $n['icon'] ?>" style="color:<?= $n['color'] ?>;font-size:.82rem;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <p style="font-size:.84rem;color:#1F2937;<?= $n['unread']?'font-weight:600;':'' ?>;line-height:1.45;"><?= e($n['text']) ?></p>
                        <p style="font-size:.7rem;color:#9CA3AF;margin-top:.25rem;"><?= $n['time'] ?></p>
                    </div>
                    <?php if($n['unread']): ?>
                    <div style="width:8px;height:8px;border-radius:50%;background:#3B82F6;flex-shrink:0;margin-top:.35rem;"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        </div><!-- /flex col -->
    </div><!-- /page-pad -->
</div><!-- /main-content -->


<!-- â•â•â•â• LEAVE MODAL â•â•â•â• -->
<div class="modal-overlay" x-show="leaveModal" @click.self="leaveModal=false"
     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         @click.stop style="max-height:92vh;overflow-y:auto;border-radius:20px;">

        <!-- Modal header -->
        <div style="padding:1.25rem 1.5rem 1rem;border-bottom:1px solid #F3F4F6;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;background:#fff;z-index:1;border-radius:20px 20px 0 0;">
            <div>
                <h3 class="font-display font-bold text-gray-900" style="font-size:1.15rem;">Request Leave</h3>
                <p style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;">Complete all required fields before submitting</p>
            </div>
            <button @click="leaveModal=false" style="width:30px;height:30px;border-radius:9px;background:#F3F4F6;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#6B7280;font-size:.82rem;flex-shrink:0;transition:background .2s;"
                    onmouseover="this.style.background='#E5E7EB'" onmouseout="this.style.background='#F3F4F6'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div style="padding:1.25rem 1.5rem;display:flex;flex-direction:column;gap:1.1rem;">

            <!-- â”€â”€ Section 1: Leave details â”€â”€ -->
            <div style="font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#9CA3AF;padding-bottom:.4rem;border-bottom:1px solid #F3F4F6;">
                <i class="fas fa-calendar-alt" style="margin-right:.4rem;color:#C5CAE9;"></i>Leave Details
            </div>

            <div>
                <label class="form-label">Leave Type <span style="color:#EF4444;">*</span></label>
                <select class="form-input">
                    <option value="">â€” Select type â€”</option>
                    <option value="annual">Annual Leave (17 days remaining)</option>
                    <option value="sick">Sick Leave (10 days remaining)</option>
                    <option value="compassionate">Compassionate Leave (3 days remaining)</option>
                    <option value="study">Study Leave (5 days remaining)</option>
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                <div>
                    <label class="form-label">Start Date <span style="color:#EF4444;">*</span></label>
                    <input type="date" class="form-input" min="<?= $today ?>">
                </div>
                <div>
                    <label class="form-label">End Date <span style="color:#EF4444;">*</span></label>
                    <input type="date" class="form-input" min="<?= $today ?>">
                </div>
            </div>

            <div>
                <label class="form-label">Reason <span style="color:#9CA3AF;font-weight:400;">(optional)</span></label>
                <textarea class="form-input" rows="2" style="resize:none;" placeholder="Brief reason for leave request..."></textarea>
            </div>

            <!-- â”€â”€ Section 2: Coverage â”€â”€ -->
            <div style="font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#9CA3AF;padding-bottom:.4rem;border-bottom:1px solid #F3F4F6;margin-top:.25rem;">
                <i class="fas fa-user-friends" style="margin-right:.4rem;color:#C5CAE9;"></i>Coverage & Handover
            </div>

            <!-- Relief officer dropdown -->
            <div>
                <label class="form-label">
                    Relief Officer <span style="color:#EF4444;">*</span>
                    <span style="font-weight:400;color:#9CA3AF;font-size:.72rem;margin-left:.35rem;">â€” who will cover your duties</span>
                </label>
                <div style="position:relative;">
                    <select class="form-input" style="padding-left:2.5rem;">
                        <option value="">â€” Select a team member â€”</option>
                        <?php foreach($reliefOfficers as $ro): ?>
                        <option value="<?= e($ro['id']) ?>">
                            <?= e($ro['name']) ?> â€” <?= e($ro['role']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <i class="fas fa-user-shield" style="position:absolute;left:.875rem;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:.78rem;pointer-events:none;"></i>
                </div>
                <p style="font-size:.7rem;color:#9CA3AF;margin-top:.35rem;">
                    <i class="fas fa-info-circle" style="margin-right:.25rem;"></i>
                    The selected officer will be notified and their manager informed.
                </p>
            </div>

            <!-- Handover note -->
            <div>
                <label class="form-label">
                    Handover Note <span style="color:#EF4444;">*</span>
                    <span style="font-weight:400;color:#9CA3AF;font-size:.72rem;margin-left:.35rem;">â€” tasks & responsibilities to pass on</span>
                </label>
                <textarea class="form-input" rows="4" style="resize:vertical;min-height:90px;"
                          placeholder="e.g. Please cover the Monday IEP review session for Room 4B. Student files are in the shared folder under /Special-Ed/IEP-Q2. Contact Amaka if any urgent issues arise during my absence."></textarea>
                <p style="font-size:.7rem;color:#9CA3AF;margin-top:.35rem;">
                    <i class="fas fa-paperclip" style="margin-right:.25rem;"></i>
                    This note will be shared with your relief officer and manager.
                </p>
            </div>

            <!-- Info banner -->
            <div style="padding:.875rem 1rem;border-radius:12px;background:#EFF6FF;border:1px solid #BFDBFE;display:flex;gap:.75rem;align-items:flex-start;">
                <i class="fas fa-info-circle" style="color:#2563EB;font-size:.9rem;margin-top:.1rem;flex-shrink:0;"></i>
                <div style="font-size:.78rem;color:#1D4ED8;line-height:1.55;">
                    Your request will be sent to <strong><?= e($user['manager']) ?></strong> for approval.
                    Your relief officer <strong><?= e($user['department']) ?></strong> team will be notified once approved.
                </div>
            </div>

        </div>

        <!-- Footer buttons -->
        <div style="padding:.875rem 1.5rem 1.25rem;display:grid;grid-template-columns:1fr 1fr;gap:.75rem;border-top:1px solid #F3F4F6;position:sticky;bottom:0;background:#fff;border-radius:0 0 20px 20px;">
            <button @click="leaveModal=false"
                    style="padding:.7rem;border-radius:12px;border:1px solid #E5E7EB;background:#fff;color:#6B7280;font-size:.84rem;font-weight:500;cursor:pointer;transition:background .2s;"
                    onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='#fff'">
                Cancel
            </button>
            <button @click="leaveModal=false"
                    style="padding:.7rem;border-radius:12px;border:none;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.84rem;font-weight:600;cursor:pointer;transition:all .2s;"
                    onmouseover="this.style.opacity='.9'" onmouseout="this.style.opacity='1'">
                <i class="fas fa-paper-plane" style="margin-right:.375rem;"></i>Submit Request
            </button>
        </div>

    </div>
</div>

<!-- â•â•â•â• PAYSLIP MODAL â•â•â•â• -->
<div class="modal-overlay" x-show="payslipModal" @click.self="payslipModal=false"
     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full overflow-hidden"
         style="max-width:480px;max-height:90vh;overflow-y:auto;"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
         @click.stop>
        <!-- Header -->
        <div style="background:linear-gradient(135deg,#1A237E,#3949AB);padding:1.5rem;position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;right:0;width:110px;height:110px;border-radius:50%;background:radial-gradient(#FFA726,transparent);opacity:.12;transform:translate(30%,-30%);pointer-events:none;"></div>
            <div style="display:flex;align-items:flex-start;justify-content:space-between;position:relative;z-index:1;">
                <div>
                    <div style="font-size:.6rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,167,38,.85);">Pay Slip</div>
                    <div class="font-display" style="color:#fff;font-weight:700;font-size:1.05rem;margin-top:.2rem;">Candlelight Foundation</div>
                    <div style="font-size:.72rem;color:rgba(255,255,255,.6);">For Children With Special Needs</div>
                </div>
                <button @click="payslipModal=false" style="width:30px;height:30px;border-radius:9px;background:rgba(255,255,255,.14);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.7);font-size:.8rem;"><i class="fas fa-times"></i></button>
            </div>
            <div style="display:flex;align-items:center;gap:.875rem;margin-top:1rem;position:relative;z-index:1;">
                <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>" style="width:42px;height:42px;border-radius:12px;object-fit:cover;border:2px solid rgba(255,255,255,.2);">
                <div>
                    <div style="font-weight:700;color:#fff;font-size:.9rem;"><?= e($user['full_name']) ?></div>
                    <div style="font-size:.7rem;color:rgba(255,255,255,.6);"><?= e($user['job_title']) ?> Â· <?= e($user['employee_no']) ?></div>
                </div>
                <div style="margin-left:auto;text-align:right;">
                    <div style="font-size:.65rem;color:rgba(255,255,255,.5);">Period</div>
                    <div style="font-weight:700;color:#fff;font-size:.84rem;" x-text="selectedPayslip?.period"></div>
                </div>
            </div>
        </div>
        <!-- Body -->
        <div style="padding:1.25rem 1.5rem;">
            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#9CA3AF;margin-bottom:.625rem;">Earnings</div>
            <?php foreach([
                ['Basic Salary','selectedPayslip?.gross ? Number(selectedPayslip.gross*0.84).toLocaleString(\'en-NG\',{minimumFractionDigits:2}) : \'â€”\'', false],
                ['Housing + Transport + Medical','selectedPayslip?.gross ? Number(selectedPayslip.gross*0.16).toLocaleString(\'en-NG\',{minimumFractionDigits:2}) : \'â€”\'', false],
            ] as [$label,$expr,$red]): ?>
            <div style="display:flex;justify-content:space-between;padding:.45rem 0;border-bottom:1px solid #F9FAFB;font-size:.84rem;">
                <span style="color:#6B7280;"><?= $label ?></span>
                <span style="font-weight:600;" x-text="'â‚¦' + (<?= $expr ?>)"></span>
            </div>
            <?php endforeach; ?>
            <div style="display:flex;justify-content:space-between;padding:.55rem 0;border-bottom:2px solid #E8EAF6;font-size:.84rem;margin-top:.15rem;">
                <span style="font-weight:700;color:#1F2937;">Gross Pay</span>
                <span style="font-weight:700;" x-text="'â‚¦' + (selectedPayslip?.gross ? Number(selectedPayslip.gross).toLocaleString('en-NG',{minimumFractionDigits:2}) : 'â€”')"></span>
            </div>
            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#9CA3AF;margin:.875rem 0 .625rem;">Deductions</div>
            <div style="display:flex;justify-content:space-between;padding:.45rem 0;border-bottom:1px solid #F9FAFB;font-size:.84rem;">
                <span style="color:#6B7280;">PAYE Tax</span>
                <span style="font-weight:600;color:#EF4444;" x-text="'â€“ â‚¦' + (selectedPayslip?.paye ? Number(selectedPayslip.paye).toLocaleString('en-NG',{minimumFractionDigits:2}) : 'â€”')"></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:.55rem 0;border-bottom:2px solid #E8EAF6;font-size:.84rem;margin-top:.15rem;">
                <span style="font-weight:700;color:#1F2937;">Total Deductions</span>
                <span style="font-weight:700;color:#EF4444;" x-text="'â€“ â‚¦' + (selectedPayslip?.paye ? Number(selectedPayslip.paye + selectedPayslip.pension).toLocaleString('en-NG',{minimumFractionDigits:2}) : 'â€”')"></span>
            </div>
            <!-- Net pay -->
            <div style="background:#EFF6FF;border-radius:14px;padding:1rem 1.25rem;margin-top:1rem;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#1D4ED8;">Net Pay</div>
                    <div style="font-size:.7rem;color:#9CA3AF;margin-top:.15rem;">Credited to account</div>
                </div>
                <div class="font-display font-bold" style="font-size:1.6rem;color:#1A237E;" x-text="'â‚¦' + (selectedPayslip?.net ? Number(selectedPayslip.net).toLocaleString('en-NG',{minimumFractionDigits:2}) : 'â€”')"></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1.1rem;">
                <button @click="payslipModal=false" class="btn-ghost" style="justify-content:center;">Close</button>
                <button class="btn-primary" style="justify-content:center;"><i class="fas fa-download"></i> Download PDF</button>
            </div>
        </div>
    </div>
</div>

<script>
// â”€â”€ Live clock â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
(function(){
    const el = document.getElementById('liveClock');
    if (!el) return;
    function tick(){
        const n = new Date();
        el.textContent = String(n.getHours()).padStart(2,'0')+':'+String(n.getMinutes()).padStart(2,'0');
    }
    tick(); setInterval(tick, 1000);
})();

// â”€â”€ GSAP entrance â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
(function(){
    function run(){
        gsap.to('.anim-card',{
            opacity:1, y:0,
            stagger:.07, duration:.45,
            ease:'power2.out', delay:.05,
            clearProps:'will-change'
        });
    }
    if (document.readyState === 'loading'){
        document.addEventListener('DOMContentLoaded', ()=>requestAnimationFrame(()=>requestAnimationFrame(run)));
    } else {
        requestAnimationFrame(()=>requestAnimationFrame(run));
    }
})();

// â”€â”€ Grid responsiveness for overview welcome banner â”€â”€â”€â”€â”€â”€
// Apply the lg:col-span-2 via a media query since we can't use Tailwind inside Alpine
(function(){
    function applyGrid(){
        const banner = document.querySelector('[style*="grid-template-columns:1fr"][class*="lg:grid-cols-3"]');
        if(!banner) return;
        const isLg = window.matchMedia('(min-width:1024px)').matches;
        banner.style.gridTemplateColumns = isLg ? '1fr 1fr 1fr' : '1fr';
        // Target the welcome banner directly (first child of the grid)
        const welcome = banner ? banner.querySelector('[data-welcome]') : null;
        if(welcome) welcome.style.gridColumn = isLg ? 'span 2' : 'span 1';
    }
    applyGrid();
    window.addEventListener('resize', applyGrid);
})();
</script>
</body>
</html>
