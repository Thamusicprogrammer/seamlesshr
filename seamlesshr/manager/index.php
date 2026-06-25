<?php
// ============================================================
//  manager/index.php — Manager Portal
//  Candlelight Foundation HR Platform
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id']))           { header('Location: ../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e'))              { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl'))      { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatDate'))     { function formatDate($d,$f='d M Y'){ if(empty($d))return'—'; try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';} } }
if (!function_exists('formatCurrency')) { function formatCurrency($a,$s=true){ return ($s?'₦':'').number_format((float)$a,2); } }

$user = [
    'full_name'  => $_SESSION['full_name']  ?? 'Team Manager',
    'role_name'  => $_SESSION['role_name']  ?? 'Manager',
    'avatar'     => $_SESSION['avatar']     ?? null,
    'email'      => $_SESSION['email']      ?? 'manager@candlelightspecialneeds.org',
    'department' => 'Special Education',
    'employee_no'=> 'CLSN-2024-0003',
];

$today    = date('Y-m-d');
$greeting = date('H') < 12 ? 'Good morning' : (date('H') < 17 ? 'Good afternoon' : 'Good evening');

// ── Demo data ─────────────────────────────────────────────────────────────────
$teamMembers = [
    ['id'=>1,'name'=>'Amaka Okonkwo', 'job'=>'Lead Teacher',         'avatar'=>null,'status'=>'active', 'attendance'=>'present','check_in'=>'08:02','perf_rating'=>4.5,'hire_date'=>'2023-01-15'],
    ['id'=>2,'name'=>'Fatima Kabiru', 'job'=>'Teaching Assistant',   'avatar'=>null,'status'=>'active', 'attendance'=>'present','check_in'=>'08:00','perf_rating'=>4.2,'hire_date'=>'2024-04-14'],
    ['id'=>3,'name'=>'James Taiwo',   'job'=>'Special Needs Educator','avatar'=>null,'status'=>'inactive','attendance'=>'absent', 'check_in'=>'',     'perf_rating'=>3.1,'hire_date'=>'2021-05-20'],
    ['id'=>4,'name'=>'Ngozi Adeleke', 'job'=>'Classroom Assistant',  'avatar'=>null,'status'=>'active', 'attendance'=>'late',   'check_in'=>'09:15','perf_rating'=>3.8,'hire_date'=>'2024-04-01'],
    ['id'=>5,'name'=>'Tunde Bello',   'job'=>'Special Needs Educator','avatar'=>null,'status'=>'active', 'attendance'=>'on-leave','check_in'=>'',    'perf_rating'=>4.0,'hire_date'=>'2023-08-10'],
];

$teamLeaves = [
    ['id'=>1,'name'=>'Amaka Okonkwo','type'=>'Annual Leave',    'start'=>'2025-04-28','end'=>'2025-05-02','days'=>5,'status'=>'pending', 'reason'=>'Family vacation','avatar'=>null],
    ['id'=>2,'name'=>'Fatima Kabiru','type'=>'Compassionate',   'start'=>'2025-04-25','end'=>'2025-04-27','days'=>3,'status'=>'pending', 'reason'=>'Bereavement','avatar'=>null],
    ['id'=>3,'name'=>'Bayo Nwosu',   'type'=>'Sick Leave',      'start'=>'2025-04-23','end'=>'2025-04-24','days'=>2,'status'=>'approved','reason'=>'Medical','avatar'=>null],
    ['id'=>4,'name'=>'Tunde Bello',  'type'=>'Annual Leave',    'start'=>'2025-04-22','end'=>'2025-04-30','days'=>7,'status'=>'approved','reason'=>'Personal','avatar'=>null],
];

$teamGoals = [
    ['employee'=>'Amaka Okonkwo', 'title'=>'Complete Q2 IEP frameworks',      'progress'=>65, 'due'=>'2025-06-30','priority'=>'high'],
    ['employee'=>'Fatima Kabiru', 'title'=>'Attend special education workshop','progress'=>100,'due'=>'2025-04-15','priority'=>'medium'],
    ['employee'=>'James Taiwo',   'title'=>'Submit monthly student reports',   'progress'=>20, 'due'=>'2025-05-15','priority'=>'high'],
    ['employee'=>'Ngozi Adeleke', 'title'=>'Classroom resource inventory',     'progress'=>50, 'due'=>'2025-05-31','priority'=>'low'],
];

$recentActivity = [
    ['icon'=>'user-check','color'=>'#43A047','bg'=>'#E8F5E9','text'=>'Fatima Kabiru clocked in','time'=>'08:00 today'],
    ['icon'=>'calendar-minus','color'=>'#3949AB','bg'=>'#E8EAF6','text'=>'New leave request from Amaka Okonkwo','time'=>'Yesterday, 4:32pm'],
    ['icon'=>'star','color'=>'#FB8C00','bg'=>'#FFF8EE','text'=>'Performance review due for James Taiwo','time'=>'2 days ago'],
    ['icon'=>'user-times','color'=>'#DC2626','bg'=>'#FEE2E2','text'=>'James Taiwo marked absent','time'=>'Today'],
];

$present   = count(array_filter($teamMembers, fn($t) => $t['attendance']==='present'));
$late      = count(array_filter($teamMembers, fn($t) => $t['attendance']==='late'));
$absent    = count(array_filter($teamMembers, fn($t) => $t['attendance']==='absent'));
$onLeave   = count(array_filter($teamMembers, fn($t) => $t['attendance']==='on-leave'));
$pending   = count(array_filter($teamLeaves,  fn($l) => $l['status']==='pending'));

$statusMap = [
    'present'  => ['bg'=>'bg-green-100', 'text'=>'text-green-700', 'dot'=>'bg-green-500'],
    'late'     => ['bg'=>'bg-yellow-100','text'=>'text-yellow-700','dot'=>'bg-yellow-500'],
    'absent'   => ['bg'=>'bg-red-100',   'text'=>'text-red-700',   'dot'=>'bg-red-500'],
    'on-leave' => ['bg'=>'bg-blue-100',  'text'=>'text-blue-700',  'dot'=>'bg-blue-500'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manager Portal — <?= e(APP_NAME) ?></title>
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
*, *::before, *::after { box-sizing: border-box; }
body { font-family:'DM Sans',sans-serif; background:#F0F2F8; color:#1F2937; overflow-x:hidden; }

/* ── Sidebar ── */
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
.nav-section-label { font-size:9px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.3); padding:.875rem 1.25rem .35rem; }
.nav-item { display:flex; align-items:center; gap:.75rem; padding:.6rem 1.25rem; color:rgba(255,255,255,.55); font-size:.85rem; font-weight:500; text-decoration:none; border-left:3px solid transparent; transition:all .2s; cursor:pointer; background:none; border-top:none; border-right:none; border-bottom:none; width:100%; text-align:left; }
.nav-item:hover { color:#fff; background:rgba(255,255,255,.06); border-left-color:rgba(255,167,38,.5); }
.nav-item.active { color:#FFA726; background:rgba(255,167,38,.1); border-left-color:#FFA726; }
.nav-icon { width:18px; text-align:center; font-size:.875rem; flex-shrink:0; }
.nav-badge { margin-left:auto; font-size:10px; font-weight:700; padding:2px 6px; border-radius:100px; background:#FFA726; color:#1A237E; }

/* ── Topbar ── */
.topbar { background:#fff; border-bottom:1px solid #E5E7EB; padding:0 1.5rem; height:60px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:40; box-shadow:0 1px 8px rgba(0,0,0,.06); }

/* ── Cards ── */
.card { background:#fff; border-radius:20px; border:1px solid rgba(0,0,0,.04); box-shadow:0 2px 12px rgba(0,0,0,.05); }

/* Pre-hidden for GSAP */
.anim-card { opacity:0; transform:translateY(16px); will-change:opacity,transform; }

/* ── Buttons ── */
.btn-primary { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.2rem; background:linear-gradient(135deg,#FFA726,#FB8C00); color:#fff; font-size:.85rem; font-weight:600; border-radius:12px; border:none; cursor:pointer; transition:all .2s; text-decoration:none; white-space:nowrap; }
.btn-primary:hover { transform:translateY(-1px); box-shadow:0 8px 24px rgba(255,167,38,.35); }
.btn-ghost { display:inline-flex; align-items:center; gap:.5rem; padding:.45rem .875rem; background:transparent; color:#6B7280; font-size:.8rem; font-weight:500; border-radius:10px; border:1px solid #E5E7EB; cursor:pointer; transition:all .2s; text-decoration:none; }
.btn-ghost:hover { background:#F3F4F6; }
.btn-approve { width:30px; height:30px; border-radius:10px; background:#E8F5E9; color:#43A047; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:.75rem; transition:all .2s; }
.btn-approve:hover { background:#C8E6C9; transform:scale(1.05); }
.btn-reject  { width:30px; height:30px; border-radius:10px; background:#FEE2E2; color:#DC2626; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:.75rem; transition:all .2s; }
.btn-reject:hover  { background:#FECACA; transform:scale(1.05); }

/* ── Progress ── */
.prog-bar { height:5px; border-radius:100px; background:#E8EAF6; overflow:hidden; }
.prog-fill { height:100%; border-radius:100px; transition:width 1.2s cubic-bezier(.4,0,.2,1); }

/* ── Star rating ── */
.star { color:#FFA726; font-size:.75rem; }
.star.empty { color:#E5E7EB; }

/* Modal */
.modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:100; display:flex; align-items:center; justify-content:center; padding:1rem; }
.form-input { width:100%; border:1.5px solid #E5E7EB; border-radius:10px; padding:.6rem .875rem; font-size:.875rem; font-family:'DM Sans',sans-serif; outline:none; transition:all .2s; }
.form-input:focus { border-color:#3949AB; box-shadow:0 0 0 3px rgba(57,73,171,.08); }
.form-label { display:block; font-size:.78rem; font-weight:600; color:#374151; margin-bottom:.35rem; }

::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-thumb { background:#D1D5DB; border-radius:3px; }

@media(max-width:1024px) {
    .sidebar { transform:translateX(-240px); }
    .sidebar.open { transform:translateX(0); }
    .main-content { margin-left:0; }
}
</style>
</head>

<body x-data="{
    sidebarOpen: false,
    activeTab: 'overview',
    rejectModal: false,
    rejectName: '',
    rejectId: 0,
    setTab(t) { this.activeTab = t; }
}">

<!-- Mobile overlay -->
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden"
     x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- ══════════════════════════════════════════
     SIDEBAR
══════════════════════════════════════════ -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <!-- Brand -->
    <div style="padding:1.25rem 1.25rem .875rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:linear-gradient(135deg,#FFA726,#FB8C00);">
                <i class="fas fa-users-cog text-white text-sm"></i>
            </div>
            <div>
                <div class="font-display text-white font-bold text-sm leading-tight">CLSN HR</div>
                <div style="font-size:9px;color:rgba(255,255,255,.35);">Manager Portal</div>
            </div>
        </div>
    </div>

    <!-- Manager mini profile -->
    <div style="padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>"
                 class="w-10 h-10 rounded-2xl object-cover flex-shrink-0"
                 style="border:2px solid rgba(255,167,38,.4);">
            <div class="min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['department']) ?></div>
                <div style="font-size:10px;color:rgba(255,167,38,.6);"><?= e($user['role_name']) ?></div>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav style="flex:1;padding:.75rem 0;overflow-y:auto;">
        <div class="nav-section-label">My Team</div>
        <button @click="setTab('overview');sidebarOpen=false" :class="activeTab==='overview'?'active':''" class="nav-item">
            <i class="fas fa-th-large nav-icon"></i> Overview
        </button>
        <button @click="setTab('team');sidebarOpen=false" :class="activeTab==='team'?'active':''" class="nav-item">
            <i class="fas fa-users nav-icon"></i> My Team
        </button>
        <button @click="setTab('attendance');sidebarOpen=false" :class="activeTab==='attendance'?'active':''" class="nav-item">
            <i class="fas fa-clock nav-icon"></i> Attendance
        </button>
        <button @click="setTab('leave');sidebarOpen=false" :class="activeTab==='leave'?'active':''" class="nav-item">
            <i class="fas fa-calendar-minus nav-icon"></i> Leave Requests
            <?php if($pending > 0): ?>
            <span class="nav-badge"><?= $pending ?></span>
            <?php endif; ?>
        </button>
        <button @click="setTab('goals');sidebarOpen=false" :class="activeTab==='goals'?'active':''" class="nav-item">
            <i class="fas fa-bullseye nav-icon"></i> Team Goals
        </button>
        <button @click="setTab('performance');sidebarOpen=false" :class="activeTab==='performance'?'active':''" class="nav-item">
            <i class="fas fa-chart-line nav-icon"></i> Performance
        </button>
        <div class="nav-section-label">Admin</div>
        <a href="#" class="nav-item">
            <i class="fas fa-shield-alt nav-icon"></i> Admin Panel
        </a>
    </nav>

    <!-- Logout -->
    <div style="padding:.875rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);">
        <a href="../auth/logout.php"
           class="flex items-center gap-2.5 text-white/40 hover:text-white/80 transition-colors text-sm font-medium">
            <i class="fas fa-right-from-bracket text-sm"></i> Sign Out
        </a>
    </div>
</aside>


<!-- ══════════════════════════════════════════
     MAIN CONTENT
══════════════════════════════════════════ -->
<div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen=!sidebarOpen"
                    class="text-gray-500 hover:text-navy transition-colors lg:hidden">
                <i class="fas fa-bars text-lg"></i>
            </button>
            <div>
                <h1 class="font-display font-bold text-gray-900 text-base leading-tight"
                    x-text="{overview:'Overview',team:'My Team',attendance:'Attendance',leave:'Leave Requests',goals:'Team Goals',performance:'Performance'}[activeTab]">
                </h1>
                <p class="text-xs text-gray-400"><?= date('l, d F Y') ?> · <?= e($user['department']) ?></p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <?php if($pending > 0): ?>
            <button @click="setTab('leave')"
                    class="relative flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all"
                    style="background:#FFF8EE;color:#FB8C00;border:1px solid #FFE0B2;">
                <i class="fas fa-hourglass-half"></i>
                <?= $pending ?> pending approval<?= $pending!=1?'s':'' ?>
            </button>
            <?php endif; ?>
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>"
                 class="w-8 h-8 rounded-xl object-cover cursor-pointer">
        </div>
    </header>

    <div class="p-5 space-y-5" id="pageContent">

        <!-- ─────────────────── OVERVIEW ─────────────────── -->
        <div x-show="activeTab==='overview'" class="space-y-5">

            <!-- Welcome banner -->
            <div class="rounded-2xl p-5 relative overflow-hidden anim-card"
                 style="background:linear-gradient(135deg,#1A237E,#3949AB);">
                <div class="absolute top-0 right-0 w-48 h-48 rounded-full opacity-10"
                     style="background:radial-gradient(#FFA726,transparent);transform:translate(30%,-30%)"></div>
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-white/50 text-sm"><?= $greeting ?>, </p>
                        <h2 class="font-display text-white font-bold" style="font-size:1.4rem;"><?= e($user['full_name']) ?> 👋</h2>
                        <p class="text-white/60 text-xs mt-1">Managing <?= count($teamMembers) ?> team members · <?= e($user['department']) ?></p>
                        <?php if($pending): ?>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold"
                                  style="background:rgba(255,167,38,.2);color:#FFD54F;border:1px solid rgba(255,167,38,.3);">
                                <i class="fas fa-hourglass-half"></i>
                                <?= $pending ?> leave request<?= $pending!=1?'s':'' ?> awaiting your approval
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex gap-2">
                        <button @click="setTab('leave')" class="btn-primary" style="font-size:.8rem;padding:.5rem 1rem;">
                            <i class="fas fa-calendar-check"></i> Review Leaves
                        </button>
                        <button @click="setTab('team')" class="btn-ghost" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.2);font-size:.8rem;">
                            <i class="fas fa-users"></i> My Team
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stat cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php
                $cards = [
                    ['label'=>'Present Today','value'=>$present, 'icon'=>'user-check', 'bg'=>'#E8F5E9','color'=>'#43A047'],
                    ['label'=>'Late',         'value'=>$late,    'icon'=>'user-clock', 'bg'=>'#FFF8EE','color'=>'#FB8C00'],
                    ['label'=>'Absent',       'value'=>$absent,  'icon'=>'user-times', 'bg'=>'#FEE2E2','color'=>'#DC2626'],
                    ['label'=>'Leave Pending','value'=>$pending, 'icon'=>'hourglass-half','bg'=>'#E8EAF6','color'=>'#3949AB'],
                ];
                foreach($cards as $c): ?>
                <div class="card p-4 flex items-center gap-3 anim-card">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:<?= $c['bg'] ?>;">
                        <i class="fas fa-<?= $c['icon'] ?>" style="color:<?= $c['color'] ?>;"></i>
                    </div>
                    <div>
                        <div class="font-display font-bold text-2xl text-gray-900 leading-tight"><?= $c['value'] ?></div>
                        <div class="text-xs text-gray-500"><?= $c['label'] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Attendance snapshot + pending leaves side by side -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Today's attendance -->
                <div class="card p-5 anim-card">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-display font-bold text-gray-900">Today's Attendance</h3>
                        <button @click="setTab('attendance')" class="text-xs font-semibold text-navy hover:underline">Full view</button>
                    </div>
                    <div class="space-y-2">
                        <?php foreach($teamMembers as $tm):
                            $sm = $statusMap[$tm['attendance']] ?? $statusMap['absent']; ?>
                        <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                            <img src="<?= e(avatarUrl($tm['avatar'],$tm['name'])) ?>"
                                 class="w-8 h-8 rounded-xl object-cover flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-gray-800 text-sm truncate"><?= e($tm['name']) ?></div>
                                <?php if($tm['check_in']): ?>
                                <div class="text-xs text-gray-400">In: <span class="font-mono"><?= $tm['check_in'] ?></span></div>
                                <?php endif; ?>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?= $sm['bg'].' '.$sm['text'] ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?= $sm['dot'] ?>"></span>
                                <?= ucfirst($tm['attendance']) ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Pending leave requests -->
                <div class="card p-5 anim-card">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-display font-bold text-gray-900">Leave Requests</h3>
                        <button @click="setTab('leave')" class="text-xs font-semibold text-navy hover:underline">View all</button>
                    </div>
                    <div class="space-y-3">
                        <?php foreach($teamLeaves as $lr):
                            $ip = $lr['status'] === 'pending'; ?>
                        <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                            <img src="<?= e(avatarUrl($lr['avatar'],$lr['name'])) ?>"
                                 class="w-8 h-8 rounded-xl object-cover flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-gray-800 text-sm truncate"><?= e($lr['name']) ?></div>
                                <div class="text-xs text-gray-400"><?= e($lr['type']) ?> · <?= $lr['days'] ?> days</div>
                            </div>
                            <?php if($ip): ?>
                            <div class="flex gap-1 flex-shrink-0">
                                <button class="btn-approve" title="Approve"
                                        onclick="handleLeave(<?= $lr['id'] ?>,'approve','<?= e($lr['name']) ?>')">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn-reject" title="Reject"
                                        @click="rejectModal=true;rejectName='<?= e($lr['name']) ?>';rejectId=<?= $lr['id'] ?>">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <?php else: ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Approved</span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Recent activity -->
            <div class="card p-5 anim-card">
                <h3 class="font-display font-bold text-gray-900 mb-4">Recent Activity</h3>
                <div class="space-y-3">
                    <?php foreach($recentActivity as $act): ?>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="background:<?= $act['bg'] ?>;">
                            <i class="fas fa-<?= $act['icon'] ?>" style="color:<?= $act['color'] ?>;font-size:.8rem;"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800"><?= e($act['text']) ?></p>
                            <p class="text-xs text-gray-400 mt-0.5"><?= $act['time'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div><!-- /overview -->


        <!-- ─────────────────── MY TEAM ─────────────────── -->
        <div x-show="activeTab==='team'" x-cloak>
            <div class="card overflow-hidden anim-card">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-gray-900">My Team</h3>
                        <p class="text-xs text-gray-400 mt-0.5"><?= count($teamMembers) ?> members · <?= e($user['department']) ?></p>
                    </div>
                </div>
                <div class="divide-y divide-gray-50">
                    <?php foreach($teamMembers as $tm):
                        $sm = $statusMap[$tm['attendance']] ?? $statusMap['absent']; ?>
                    <div class="flex flex-wrap items-center gap-4 px-5 py-4 hover:bg-gray-50 transition-colors">
                        <img src="<?= e(avatarUrl($tm['avatar'],$tm['name'])) ?>"
                             class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-gray-900"><?= e($tm['name']) ?></div>
                            <div class="text-xs text-gray-400"><?= e($tm['job']) ?> · Joined <?= formatDate($tm['hire_date']) ?></div>
                        </div>
                        <!-- Star rating -->
                        <div class="flex items-center gap-0.5 flex-shrink-0">
                            <?php for($i=1;$i<=5;$i++): ?>
                            <i class="fas fa-star <?= $i<=round($tm['perf_rating'])?'star':'star empty' ?>"></i>
                            <?php endfor; ?>
                            <span class="text-xs font-bold text-gray-600 ml-1"><?= $tm['perf_rating'] ?></span>
                        </div>
                        <!-- Today's status -->
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?= $sm['bg'].' '.$sm['text'] ?> flex-shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full <?= $sm['dot'] ?>"></span>
                            <?= ucfirst($tm['attendance']) ?>
                        </span>
                        <!-- Employment status -->
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0 <?= $tm['status']==='active'?'bg-green-100 text-green-700':'bg-gray-100 text-gray-500' ?>">
                            <?= ucfirst($tm['status']) ?>
                        </span>
                        <a href="../admin/employees/view.php?id=<?= $tm['id'] ?>"
                           class="btn-ghost text-xs flex-shrink-0">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div><!-- /team -->


        <!-- ─────────────────── ATTENDANCE ─────────────────── -->
        <div x-show="activeTab==='attendance'" x-cloak>
            <div class="card overflow-hidden anim-card">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-gray-900">Team Attendance</h3>
                        <p class="text-xs text-gray-400 mt-0.5"><?= date('l, d F Y') ?></p>
                    </div>
                    <div class="flex gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-green-100 text-green-700">
                            <?= $present ?> present
                        </span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-yellow-100 text-yellow-700">
                            <?= $late ?> late
                        </span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-red-100 text-red-700">
                            <?= $absent ?> absent
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr>
                                <?php foreach(['Employee','Check In','Check Out','Duration','Today\'s Status'] as $h): ?>
                                <th style="font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#9CA3AF;padding:.75rem 1.25rem;text-align:left;border-bottom:1px solid #F3F4F6;white-space:nowrap;"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $checkouts  = ['17:05','17:00','—','17:02','—'];
                            $durations  = ['9h 03m','8h 15m','—','9h 02m','—'];
                            foreach($teamMembers as $idx => $tm):
                                $sm = $statusMap[$tm['attendance']] ?? $statusMap['absent'];
                            ?>
                            <tr style="border-bottom:1px solid #F9FAFB;">
                                <td style="padding:.875rem 1.25rem;">
                                    <div class="flex items-center gap-3">
                                        <img src="<?= e(avatarUrl($tm['avatar'],$tm['name'])) ?>"
                                             style="width:32px;height:32px;border-radius:10px;object-fit:cover;flex-shrink:0;">
                                        <div>
                                            <div style="font-weight:600;font-size:.875rem;color:#111827;"><?= e($tm['name']) ?></div>
                                            <div style="font-size:.7rem;color:#9CA3AF;"><?= e($tm['job']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding:.875rem 1.25rem;font-family:monospace;font-size:.875rem;color:#374151;"><?= $tm['check_in'] ?: '—' ?></td>
                                <td style="padding:.875rem 1.25rem;font-family:monospace;font-size:.875rem;color:#374151;"><?= $checkouts[$idx] ?></td>
                                <td style="padding:.875rem 1.25rem;font-size:.875rem;color:#6B7280;"><?= $durations[$idx] ?></td>
                                <td style="padding:.875rem 1.25rem;">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?= $sm['bg'].' '.$sm['text'] ?>">
                                        <span style="width:6px;height:6px;border-radius:50%;" class="<?= $sm['dot'] ?>"></span>
                                        <?= ucfirst($tm['attendance']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- /attendance -->


        <!-- ─────────────────── LEAVE REQUESTS ─────────────────── -->
        <div x-show="activeTab==='leave'" x-cloak class="space-y-3">
            <?php
            $grouped = ['pending'=>[],'approved'=>[],'rejected'=>[]];
            foreach($teamLeaves as $lr) $grouped[$lr['status']][] = $lr;
            $order = ['pending','approved','rejected'];
            foreach($order as $status):
                if(empty($grouped[$status])) continue;
                $ip = $status === 'pending';
            ?>
            <!-- Group header -->
            <div class="flex items-center gap-2 mt-4 first:mt-0">
                <span class="text-xs font-bold uppercase tracking-wider <?= $ip?'text-yellow-600':'text-gray-400' ?>">
                    <?= ucfirst($status) ?> (<?= count($grouped[$status]) ?>)
                </span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <?php foreach($grouped[$status] as $lr): ?>
            <div class="card p-5 anim-card <?= $ip?'border-l-4':'' ?>" style="<?= $ip?'border-left-color:#FFA726;':'' ?>">
                <div class="flex flex-wrap items-start gap-4">
                    <img src="<?= e(avatarUrl($lr['avatar'],$lr['name'])) ?>"
                         class="w-11 h-11 rounded-2xl object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-display font-bold text-gray-900"><?= e($lr['name']) ?></div>
                        <div class="flex flex-wrap items-center gap-2 mt-1">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold text-white"
                                  style="background:#1A237E;"><?= e($lr['type']) ?></span>
                            <span class="text-xs text-gray-500">
                                <?= formatDate($lr['start']) ?> – <?= formatDate($lr['end']) ?>
                                &nbsp;·&nbsp; <?= $lr['days'] ?> day<?= $lr['days']!=1?'s':'' ?>
                            </span>
                        </div>
                        <?php if($lr['reason']): ?>
                        <p class="text-xs text-gray-400 mt-1.5 italic">"<?= e($lr['reason']) ?>"</p>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <?php if($ip): ?>
                        <button class="btn-approve" title="Approve"
                                onclick="handleLeave(<?= $lr['id'] ?>,'approve','<?= e($lr['name']) ?>')">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="btn-reject" title="Reject with reason"
                                @click="rejectModal=true;rejectName='<?= e($lr['name']) ?>';rejectId=<?= $lr['id'] ?>">
                            <i class="fas fa-times"></i>
                        </button>
                        <?php else: ?>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold bg-green-100 text-green-700">
                            <i class="fas fa-check-circle mr-1.5"></i> Approved
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endforeach; ?>
        </div><!-- /leave -->


        <!-- ─────────────────── TEAM GOALS ─────────────────── -->
        <div x-show="activeTab==='goals'" x-cloak class="space-y-3">
            <?php foreach($teamGoals as $g):
                $done = $g['progress'] >= 100;
                $fillColor = $done ? '#43A047' : ($g['progress'] >= 50 ? '#3949AB' : '#FFA726');
                $pc = ['high'=>'bg-red-100 text-red-700','medium'=>'bg-yellow-100 text-yellow-700','low'=>'bg-green-100 text-green-700'];
            ?>
            <div class="card p-5 anim-card">
                <div class="flex flex-wrap items-start gap-3 mb-3">
                    <img src="<?= e(avatarUrl(null,$g['employee'])) ?>"
                         class="w-9 h-9 rounded-xl object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900"><?= e($g['title']) ?></div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            <?= e($g['employee']) ?> · Due <?= formatDate($g['due']) ?>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold <?= $pc[$g['priority']] ?>">
                        <?= ucfirst($g['priority']) ?>
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?= $done?'bg-green-100 text-green-700':'bg-blue-100 text-blue-700' ?>">
                        <?= $done ? 'Completed' : 'In Progress' ?>
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="prog-bar flex-1">
                        <div class="prog-fill" style="background:<?= $fillColor ?>;width:<?= $g['progress'] ?>%;"></div>
                    </div>
                    <span class="text-sm font-bold text-gray-700 flex-shrink-0"><?= $g['progress'] ?>%</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div><!-- /goals -->


        <!-- ─────────────────── PERFORMANCE ─────────────────── -->
        <div x-show="activeTab==='performance'" x-cloak>
            <div class="card overflow-hidden anim-card">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-display font-bold text-gray-900">Team Performance Ratings</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Annual review cycle 2024–2025</p>
                </div>
                <div class="divide-y divide-gray-50">
                    <?php foreach($teamMembers as $tm):
                        $rating = $tm['perf_rating'];
                        $pct = ($rating / 5) * 100;
                        $ratingColor = $rating >= 4 ? '#43A047' : ($rating >= 3 ? '#FB8C00' : '#DC2626');
                    ?>
                    <div class="px-5 py-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-4 mb-2">
                            <img src="<?= e(avatarUrl($tm['avatar'],$tm['name'])) ?>"
                                 class="w-9 h-9 rounded-xl object-cover flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-gray-900"><?= e($tm['name']) ?></div>
                                <div class="text-xs text-gray-400"><?= e($tm['job']) ?></div>
                            </div>
                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <?php for($i=1;$i<=5;$i++): ?>
                                <i class="fas fa-star <?= $i<=round($rating)?'star':'star empty' ?>"></i>
                                <?php endfor; ?>
                                <span class="font-bold text-sm ml-1" style="color:<?= $ratingColor ?>;"><?= $rating ?>/5</span>
                            </div>
                        </div>
                        <div class="prog-bar">
                            <div class="prog-fill" style="background:<?= $ratingColor ?>;width:<?= $pct ?>%;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div><!-- /performance -->

    </div><!-- /pageContent -->
</div><!-- /main-content -->


<!-- ══════════════════════════════════════════
     REJECT MODAL
══════════════════════════════════════════ -->
<div class="modal-overlay" x-show="rejectModal" @click.self="rejectModal=false"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         @click.stop>
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-display font-bold text-gray-900 text-xl">Reject Leave Request</h3>
            <button @click="rejectModal=false"
                    class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 border-none cursor-pointer">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 mb-4 flex items-center gap-3">
            <i class="fas fa-exclamation-triangle text-red-500 flex-shrink-0"></i>
            <p class="text-sm text-red-700">You are about to reject the leave request from <strong x-text="rejectName"></strong>.</p>
        </div>
        <div>
            <label class="form-label">Reason for rejection <span class="text-red-500">*</span></label>
            <textarea class="form-input resize-none" rows="3"
                      placeholder="Provide a reason so the employee understands the decision..."></textarea>
        </div>
        <div class="flex gap-3 mt-5">
            <button @click="rejectModal=false"
                    class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 text-sm font-medium cursor-pointer hover:bg-gray-50 transition-colors">
                Cancel
            </button>
            <button @click="rejectModal=false; alert('Leave request rejected.')"
                    class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold cursor-pointer border-none"
                    style="background:linear-gradient(135deg,#EF4444,#DC2626);">
                <i class="fas fa-times mr-1.5"></i> Confirm Rejection
            </button>
        </div>
    </div>
</div>


<script>
// ── GSAP — cards pre-hidden, animate TO final state ───────────────────────────
(function () {
    function run() {
        gsap.to('.anim-card', {
            opacity: 1,
            y: 0,
            stagger: 0.07,
            duration: 0.45,
            ease: 'power2.out',
            delay: 0.05,
            clearProps: 'will-change'
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            requestAnimationFrame(function () { requestAnimationFrame(run); });
        });
    } else {
        requestAnimationFrame(function () { requestAnimationFrame(run); });
    }
})();

// ── Leave approve / reject handler ───────────────────────────────────────────
function handleLeave(id, action, name) {
    const msg = action === 'approve'
        ? 'Approve leave request for ' + name + '?'
        : 'Reject leave request for ' + name + '?';
    if (confirm(msg)) {
        alert(name + '\'s leave has been ' + action + 'd. (Will update DB once connected)');
    }
}
</script>

</body>
</html>