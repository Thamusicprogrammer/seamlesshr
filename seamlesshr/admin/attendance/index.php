<?php
// ============================================================
//  admin/attendance/index.php — Attendance Management
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager','manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }

$today = date('Y-m-d');
$filterDate = $_GET['date'] ?? $today;
$filterDept = $_GET['dept'] ?? '';

// Demo attendance data
$records = [
    ['id'=>1,'employee_id'=>1,'name'=>'Amaka Okonkwo','department'=>'Special Education','avatar'=>null,'check_in'=>'08:02','check_out'=>'17:15','status'=>'present','duration'=>'9h 13m','overtime'=>'0h'],
    ['id'=>2,'employee_id'=>2,'name'=>'Bayo Nwosu','department'=>'Therapy Services','avatar'=>null,'check_in'=>'08:45','check_out'=>'17:00','status'=>'late','duration'=>'8h 15m','overtime'=>'0h'],
    ['id'=>3,'employee_id'=>3,'name'=>'Chioma Ibe','department'=>'Administration','avatar'=>null,'check_in'=>'','check_out'=>'','status'=>'absent','duration'=>'—','overtime'=>'—'],
    ['id'=>4,'employee_id'=>4,'name'=>'David Adeleke','department'=>'Finance','avatar'=>null,'check_in'=>'07:55','check_out'=>'19:10','status'=>'present','duration'=>'11h 15m','overtime'=>'2h 10m'],
    ['id'=>5,'employee_id'=>5,'name'=>'Emeka Osei','department'=>'Therapy Services','avatar'=>null,'check_in'=>'','check_out'=>'','status'=>'on-leave','duration'=>'—','overtime'=>'—'],
    ['id'=>6,'employee_id'=>6,'name'=>'Fatima Kabiru','department'=>'Special Education','avatar'=>null,'check_in'=>'08:00','check_out'=>'17:02','status'=>'present','duration'=>'9h 02m','overtime'=>'0h'],
    ['id'=>7,'employee_id'=>7,'name'=>'Grace Nnamdi','department'=>'Community Outreach','avatar'=>null,'check_in'=>'09:20','check_out'=>'','status'=>'late','duration'=>'In progress','overtime'=>'—'],
    ['id'=>8,'employee_id'=>8,'name'=>'Hassan Musa','department'=>'ICT','avatar'=>null,'check_in'=>'08:01','check_out'=>'17:00','status'=>'present','duration'=>'8h 59m','overtime'=>'0h'],
    ['id'=>9,'employee_id'=>9,'name'=>'Ifeoma Okeke','department'=>'Human Resources','avatar'=>null,'check_in'=>'08:10','check_out'=>'17:05','status'=>'present','duration'=>'8h 55m','overtime'=>'0h'],
    ['id'=>10,'employee_id'=>10,'name'=>'James Taiwo','department'=>'Special Education','avatar'=>null,'check_in'=>'','check_out'=>'','status'=>'absent','duration'=>'—','overtime'=>'—'],
];

if ($filterDept) {
    $records = array_filter($records, fn($r) => $r['department'] === $filterDept);
}

$departments = ['Administration','Finance','Human Resources','Special Education','Therapy Services','Community Outreach','ICT'];

$summary = [
    'present'  => count(array_filter($records, fn($r) => $r['status'] === 'present')),
    'late'     => count(array_filter($records, fn($r) => $r['status'] === 'late')),
    'absent'   => count(array_filter($records, fn($r) => $r['status'] === 'absent')),
    'on_leave' => count(array_filter($records, fn($r) => $r['status'] === 'on-leave')),
    'total'    => count($records),
];

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];

$statusConfig = [
    'present'  => ['bg'=>'bg-green-100',  'text'=>'text-green-800',  'dot'=>'bg-green-500',  'label'=>'Present'],
    'late'     => ['bg'=>'bg-yellow-100', 'text'=>'text-yellow-800', 'dot'=>'bg-yellow-500', 'label'=>'Late'],
    'absent'   => ['bg'=>'bg-red-100',    'text'=>'text-red-700',    'dot'=>'bg-red-500',    'label'=>'Absent'],
    'on-leave' => ['bg'=>'bg-blue-100',   'text'=>'text-blue-700',   'dot'=>'bg-blue-500',   'label'=>'On Leave'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>tailwind.config={theme:{extend:{colors:{gold:{DEFAULT:'#FFA726',dark:'#FB8C00'},navy:{DEFAULT:'#1A237E',medium:'#283593',light:'#3949AB',xlight:'#E8EAF6'}},fontFamily:{display:['"Playfair Display"','serif'],body:['"DM Sans"','sans-serif']}}}}</script>
<style>
*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#F0F2F8;color:#1F2937;}
.sidebar{width:260px;min-height:100vh;background:#1A237E;position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:50;box-shadow:4px 0 24px rgba(26,35,126,.15);transition:transform .3s;}
.main-content{margin-left:260px;min-height:100vh;}
.nav-section-label{font-size:9px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:1rem 1.5rem .4rem;}
.nav-item{display:flex;align-items:center;gap:.75rem;padding:.65rem 1.5rem;color:rgba(255,255,255,.55);font-size:.875rem;font-weight:500;text-decoration:none;border-left:3px solid transparent;transition:all .2s;}
.nav-item:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(255,167,38,.5);}
.nav-item.active{color:#FFA726;background:rgba(255,167,38,.1);border-left-color:#FFA726;}
.nav-icon{width:18px;text-align:center;font-size:.9rem;flex-shrink:0;}
.topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);}
.stat-card{background:#fff;border-radius:16px;padding:1.25rem;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);opacity:0;transform:translateY(16px);}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.btn-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#F3F4F6;color:#374151;font-size:.875rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-secondary:hover{background:#E5E7EB;}
.data-table{width:100%;border-collapse:collapse;}
.data-table th{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#9CA3AF;padding:.75rem 1rem;text-align:left;border-bottom:1px solid #F3F4F6;white-space:nowrap;}
.data-table td{padding:.875rem 1rem;font-size:.875rem;border-bottom:1px solid #F9FAFB;color:#374151;}
.data-table tbody tr:hover td{background:#F8F9FF;}
.data-table tr:last-child td{border-bottom:none;}
.clock-widget{background:linear-gradient(135deg,#1A237E,#3949AB);border-radius:20px;padding:1.5rem;color:#fff;position:relative;overflow:hidden;}
.time-display{font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:800;color:#fff;line-height:1;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false}">

<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- SIDEBAR -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#FFA726,#FB8C00);"><i class="fas fa-users-cog text-white text-lg"></i></div>
            <div><div class="font-display text-white font-bold text-base">CLSN HR</div><div style="font-size:10px;color:rgba(255,255,255,.35);">Platform v1.0</div></div>
        </div>
    </div>
    <nav style="flex:1;padding:1rem 0;overflow-y:auto;">
        <div class="nav-section-label">Main</div>
        <a href="../dashboard.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Dashboard</a>
        <div class="nav-section-label">People</div>
        <a href="../employees/index.php" class="nav-item"><i class="fas fa-users nav-icon"></i> Employees</a>
        <a href="../departments/index.php" class="nav-item"><i class="fas fa-sitemap nav-icon"></i> Departments</a>
        <a href="../recruitment/index.php" class="nav-item"><i class="fas fa-user-plus nav-icon"></i> Recruitment</a>
        <div class="nav-section-label">Time & Leave</div>
        <a href="index.php" class="nav-item active"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <div class="nav-section-label">Finance</div>
        <a href="../payroll/index.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
        <div class="nav-section-label">Performance</div>
        <a href="../performance/index.php" class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
        <div class="nav-section-label">System</div>
        <a href="../reports/index.php" class="nav-item"><i class="fas fa-file-alt nav-icon"></i> Reports</a>
        <a href="../settings/index.php" class="nav-item"><i class="fas fa-cog nav-icon"></i> Settings</a>
    </nav>
    <div style="padding:1rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>" class="w-9 h-9 rounded-xl object-cover">
            <div class="flex-1 min-w-0"><div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div><div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['role_name']) ?></div></div>
            <a href="../../auth/logout.php" class="text-white/30 hover:text-white/70 text-sm"><i class="fas fa-right-from-bracket"></i></a>
        </div>
    </div>
</aside>

<!-- MAIN -->
<div class="main-content">
    <header class="topbar">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen=!sidebarOpen" class="text-gray-500 lg:hidden"><i class="fas fa-bars text-lg"></i></button>
            <div>
                <h1 class="font-display font-bold text-gray-900 text-lg leading-tight">Attendance</h1>
                <p class="text-xs text-gray-400"><?= date('l, d F Y', strtotime($filterDate)) ?></p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('markModal').classList.remove('hidden')" class="btn-primary">
                <i class="fas fa-plus"></i> Mark Attendance
            </button>
            <button class="btn-secondary" onclick="exportAttendance()"><i class="fas fa-download"></i> Export</button>
        </div>
    </header>

    <div class="p-6 space-y-5">

        <!-- Top row: clock + stats -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">

            <!-- Live clock -->
            <div class="clock-widget lg:col-span-1">
                <div class="absolute top-0 right-0 w-40 h-40 rounded-full opacity-10" style="background:radial-gradient(#FFA726,transparent);transform:translate(30%,-30%)"></div>
                <div class="relative z-10">
                    <div class="text-white/50 text-xs font-semibold uppercase tracking-wider mb-2">Current Time</div>
                    <div class="time-display" id="liveClock">--:--:--</div>
                    <div class="text-white/60 text-sm mt-2"><?= date('D, d M Y') ?></div>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-white/60 text-xs">System Online</span>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <?php
            $statCards = [
                ['label'=>'Present','value'=>$summary['present'],  'icon'=>'user-check',    'bg'=>'#E8F5E9','color'=>'#43A047','pct'=>round($summary['present']/$summary['total']*100).'%'],
                ['label'=>'Late',   'value'=>$summary['late'],     'icon'=>'user-clock',    'bg'=>'#FFF8EE','color'=>'#FB8C00','pct'=>round($summary['late']/$summary['total']*100).'%'],
                ['label'=>'Absent', 'value'=>$summary['absent'],   'icon'=>'user-times',    'bg'=>'#FEE2E2','color'=>'#DC2626','pct'=>round($summary['absent']/$summary['total']*100).'%'],
            ];
            foreach($statCards as $s): ?>
            <div class="stat-card flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:<?= $s['bg'] ?>;">
                        <i class="fas fa-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;"></i>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg" style="background:<?= $s['bg'] ?>;color:<?= $s['color'] ?>;"><?= $s['pct'] ?></span>
                </div>
                <div>
                    <div class="font-display text-3xl font-bold text-gray-900"><?= $s['value'] ?></div>
                    <div class="text-sm text-gray-500 mt-0.5"><?= $s['label'] ?> Today</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Filters -->
        <form method="GET" class="card p-4 flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <i class="fas fa-calendar text-gray-400 text-sm"></i>
                <input type="date" name="date" value="<?= e($filterDate) ?>"
                       class="border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:border-navy bg-gray-50"
                       onchange="this.form.submit()">
            </div>
            <select name="dept" class="border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:border-navy bg-gray-50" onchange="this.form.submit()">
                <option value="">All Departments</option>
                <?php foreach($departments as $d): ?>
                <option value="<?= e($d) ?>" <?= $filterDept===$d?'selected':'' ?>><?= e($d) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="flex gap-1 ml-auto">
                <a href="?date=<?= date('Y-m-d', strtotime($filterDate.' -1 day')) ?><?= $filterDept?'&dept='.urlencode($filterDept):'' ?>" class="btn-secondary px-3"><i class="fas fa-chevron-left"></i></a>
                <a href="?date=<?= $today ?>" class="btn-secondary px-3 <?= $filterDate===$today?'bg-navy text-white border-navy':'' ?>">Today</a>
                <a href="?date=<?= date('Y-m-d', strtotime($filterDate.' +1 day')) ?><?= $filterDept?'&dept='.urlencode($filterDept):'' ?>" class="btn-secondary px-3"><i class="fas fa-chevron-right"></i></a>
            </div>
        </form>

        <!-- Attendance table -->
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-display font-bold text-gray-900">Daily Attendance Record</h3>
                    <p class="text-xs text-gray-400 mt-0.5"><?= count($records) ?> employees · <?= date('d M Y', strtotime($filterDate)) ?></p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <?php foreach($statusConfig as $key=>$cfg): ?>
                    <span class="flex items-center gap-1.5 font-medium" style="color:#6B7280;">
                        <span class="w-2 h-2 rounded-full <?= $cfg['dot'] ?>"></span><?= $cfg['label'] ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Duration</th>
                            <th>Overtime</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($records as $rec):
                            $sc = $statusConfig[$rec['status']] ?? $statusConfig['absent'];
                        ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="<?= e(avatarUrl($rec['avatar'],$rec['name'])) ?>" class="w-8 h-8 rounded-xl object-cover flex-shrink-0">
                                    <span class="font-semibold text-gray-800"><?= e($rec['name']) ?></span>
                                </div>
                            </td>
                            <td class="text-gray-500"><?= e($rec['department']) ?></td>
                            <td>
                                <?php if($rec['check_in']): ?>
                                <span class="font-mono text-sm text-gray-800"><?= e($rec['check_in']) ?></span>
                                <?php else: ?><span class="text-gray-300">—</span><?php endif; ?>
                            </td>
                            <td>
                                <?php if($rec['check_out']): ?>
                                <span class="font-mono text-sm text-gray-800"><?= e($rec['check_out']) ?></span>
                                <?php else: ?><span class="text-gray-300">—</span><?php endif; ?>
                            </td>
                            <td class="text-gray-600 text-sm"><?= e($rec['duration']) ?></td>
                            <td>
                                <?php if($rec['overtime'] !== '—' && $rec['overtime'] !== '0h'): ?>
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-purple-100 text-purple-700"><?= e($rec['overtime']) ?></span>
                                <?php else: ?><span class="text-gray-300 text-sm"><?= e($rec['overtime']) ?></span><?php endif; ?>
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?= $sc['bg'].' '.$sc['text'] ?>">
                                    <span class="w-1.5 h-1.5 rounded-full <?= $sc['dot'] ?>"></span>
                                    <?= $sc['label'] ?>
                                </span>
                            </td>
                            <td>
                                <button onclick="editRecord(<?= $rec['id'] ?>,'<?= e($rec['name']) ?>','<?= e($rec['check_in']) ?>','<?= e($rec['check_out']) ?>','<?= e($rec['status']) ?>')"
                                        class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors flex items-center justify-center text-xs border-none cursor-pointer">
                                    <i class="fas fa-pen"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Weekly chart -->
        <div class="card p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-display font-bold text-gray-900">Weekly Overview</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Last 7 days attendance trend</p>
                </div>
                <div class="flex gap-3 text-xs font-semibold">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-navy inline-block"></span>Present</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-yellow-400 inline-block"></span>Late</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-red-400 inline-block"></span>Absent</span>
                </div>
            </div>
            <canvas id="weeklyChart" height="90"></canvas>
        </div>

    </div>
</div>

<!-- Mark Attendance Modal -->
<div id="markModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-display font-bold text-gray-900 text-lg">Mark Attendance</h3>
            <button onclick="document.getElementById('markModal').classList.add('hidden')" class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 border-none cursor-pointer"><i class="fas fa-times text-sm"></i></button>
        </div>
        <form method="POST" action="mark.php">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Employee</label>
                <select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                    <option value="">Select employee...</option>
                    <?php foreach($records as $r): ?>
                    <option value="<?= $r['employee_id'] ?>"><?= e($r['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Check In</label>
                    <input type="time" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy" value="<?= date('H:i') ?>">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Check Out</label>
                    <input type="time" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                </div>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status</label>
                <select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                    <option value="present">Present</option>
                    <option value="late">Late</option>
                    <option value="absent">Absent</option>
                    <option value="on-leave">On Leave</option>
                    <option value="remote">Remote</option>
                </select>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('markModal').classList.add('hidden')"
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 text-sm font-medium hover:bg-gray-50 cursor-pointer">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold cursor-pointer border-none"
                        style="background:linear-gradient(135deg,#FFA726,#FB8C00)">Save Record</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Record Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-display font-bold text-gray-900 text-lg">Edit Record — <span id="editName" class="text-navy"></span></h3>
            <button onclick="document.getElementById('editModal').classList.add('hidden')" class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 border-none cursor-pointer"><i class="fas fa-times text-sm"></i></button>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Check In</label>
                <input type="time" id="editCheckIn" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Check Out</label>
                <input type="time" id="editCheckOut" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
            </div>
        </div>
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status</label>
            <select id="editStatus" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                <option value="present">Present</option>
                <option value="late">Late</option>
                <option value="absent">Absent</option>
                <option value="on-leave">On Leave</option>
                <option value="remote">Remote</option>
            </select>
        </div>
        <div class="flex gap-3">
            <button onclick="document.getElementById('editModal').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 text-sm font-medium hover:bg-gray-50 cursor-pointer">Cancel</button>
            <button class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold cursor-pointer border-none"
                    style="background:linear-gradient(135deg,#FFA726,#FB8C00)">Update Record</button>
        </div>
    </div>
</div>

<script>
// Live clock
function updateClock() {
    const now = new Date();
    document.getElementById('liveClock').textContent =
        String(now.getHours()).padStart(2,'0') + ':' +
        String(now.getMinutes()).padStart(2,'0') + ':' +
        String(now.getSeconds()).padStart(2,'0');
}
updateClock();
setInterval(updateClock, 1000);

// GSAP entrance
document.addEventListener('DOMContentLoaded', () => {
    gsap.to('.stat-card', { opacity:1, y:0, stagger:.1, duration:.5, ease:'back.out(1.3)', delay:.2 });
    gsap.from('.card', { opacity:0, y:16, stagger:.08, duration:.4, ease:'power2.out', delay:.3 });

    // Weekly chart
    new Chart(document.getElementById('weeklyChart'), {
        type: 'bar',
        data: {
            labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Today'],
            datasets: [
                { label:'Present', data:[7,8,7,9,8,2,<?= $summary['present'] ?>], backgroundColor:'#1A237E', borderRadius:4 },
                { label:'Late',    data:[2,1,2,1,1,0,<?= $summary['late'] ?>],    backgroundColor:'#FFA726', borderRadius:4 },
                { label:'Absent',  data:[1,1,1,0,1,0,<?= $summary['absent'] ?>],  backgroundColor:'#EF4444', borderRadius:4 },
            ]
        },
        options: {
            responsive:true, plugins:{ legend:{display:false},
            tooltip:{ backgroundColor:'#1A237E', titleColor:'#FFA726', bodyColor:'#fff', cornerRadius:8, padding:8 }},
            scales:{
                x:{ grid:{display:false}, ticks:{font:{family:'DM Sans',size:11},color:'#9CA3AF'} },
                y:{ beginAtZero:true, grid:{color:'#F3F4F6'}, ticks:{font:{family:'DM Sans',size:11},color:'#9CA3AF',stepSize:2} }
            }
        }
    });
});

function editRecord(id, name, checkIn, checkOut, status) {
    document.getElementById('editName').textContent = name;
    document.getElementById('editCheckIn').value  = checkIn;
    document.getElementById('editCheckOut').value = checkOut;
    document.getElementById('editStatus').value   = status;
    document.getElementById('editModal').classList.remove('hidden');
}

function exportAttendance() {
    const rows = [['Employee','Department','Check In','Check Out','Duration','Status']];
    document.querySelectorAll('.data-table tbody tr').forEach(tr => {
        const tds = tr.querySelectorAll('td');
        if (tds.length < 7) return;
        rows.push([
            tds[0].querySelector('.font-semibold')?.textContent.trim()||'',
            tds[1].textContent.trim(),
            tds[2].textContent.trim(),
            tds[3].textContent.trim(),
            tds[4].textContent.trim(),
            tds[6].textContent.trim(),
        ]);
    });
    const csv = rows.map(r => r.map(c=>'"'+c.replace(/"/g,'""')+'"').join(',')).join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'attendance_<?= $filterDate ?>.csv';
    a.click();
}
</script>
</body>
</html>