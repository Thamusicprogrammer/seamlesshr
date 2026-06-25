<?php
// ============================================================
//  admin/leave/index.php — Leave Management
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager','manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatDate')) { function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }

// Handle approve/reject
$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $lid    = (int)($_POST['leave_id'] ?? 0);
    if ($action === 'approve' && $lid) $flash = "Leave request #{$lid} approved successfully.";
    if ($action === 'reject'  && $lid) $flash = "Leave request #{$lid} has been rejected.";
}

$filterStatus = $_GET['status'] ?? '';
$filterType   = $_GET['type']   ?? '';

$leaveRequests = [
    ['id'=>1,'employee_name'=>'Amaka Okonkwo','department'=>'Special Education','avatar'=>null,'leave_type'=>'Annual Leave','type_color'=>'#1A237E','start_date'=>'2025-04-28','end_date'=>'2025-05-02','days'=>5,'reason'=>'Family vacation','status'=>'pending','applied_date'=>'2025-04-20','approver'=>null],
    ['id'=>2,'employee_name'=>'Bayo Nwosu','department'=>'Therapy Services','avatar'=>null,'leave_type'=>'Sick Leave','type_color'=>'#EF4444','start_date'=>'2025-04-23','end_date'=>'2025-04-24','days'=>2,'reason'=>'Medical appointment and recovery','status'=>'approved','applied_date'=>'2025-04-22','approver'=>'Admin User'],
    ['id'=>3,'employee_name'=>'Chioma Ibe','department'=>'Administration','avatar'=>null,'leave_type'=>'Annual Leave','type_color'=>'#1A237E','start_date'=>'2025-05-05','end_date'=>'2025-05-09','days'=>5,'reason'=>'Personal travel','status'=>'pending','applied_date'=>'2025-04-21','approver'=>null],
    ['id'=>4,'employee_name'=>'David Adeleke','department'=>'Finance','avatar'=>null,'leave_type'=>'Study Leave','type_color'=>'#9C27B0','start_date'=>'2025-04-15','end_date'=>'2025-04-19','days'=>5,'reason'=>'Professional certification exam','status'=>'approved','applied_date'=>'2025-04-10','approver'=>'Admin User'],
    ['id'=>5,'employee_name'=>'Emeka Osei','department'=>'Therapy Services','avatar'=>null,'leave_type'=>'Annual Leave','type_color'=>'#1A237E','start_date'=>'2025-04-22','end_date'=>'2025-05-02','days'=>9,'reason'=>'Extended family leave','status'=>'approved','applied_date'=>'2025-04-15','approver'=>'Admin User'],
    ['id'=>6,'employee_name'=>'Fatima Kabiru','department'=>'Special Education','avatar'=>null,'leave_type'=>'Compassionate Leave','type_color'=>'#FF5722','start_date'=>'2025-04-25','end_date'=>'2025-04-27','days'=>3,'reason'=>'Bereavement — loss of family member','status'=>'pending','applied_date'=>'2025-04-24','approver'=>null],
    ['id'=>7,'employee_name'=>'Grace Nnamdi','department'=>'Community Outreach','avatar'=>null,'leave_type'=>'Annual Leave','type_color'=>'#1A237E','start_date'=>'2025-03-10','end_date'=>'2025-03-14','days'=>5,'reason'=>'Personal','status'=>'rejected','applied_date'=>'2025-03-05','approver'=>'Admin User'],
];

if ($filterStatus) $leaveRequests = array_filter($leaveRequests, fn($r) => $r['status'] === $filterStatus);
if ($filterType)   $leaveRequests = array_filter($leaveRequests, fn($r) => $r['leave_type'] === $filterType);

$pending  = count(array_filter($leaveRequests, fn($r) => $r['status'] === 'pending'));
$approved = count(array_filter($leaveRequests, fn($r) => $r['status'] === 'approved'));
$rejected = count(array_filter($leaveRequests, fn($r) => $r['status'] === 'rejected'));

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];

$leaveTypes = ['Annual Leave','Sick Leave','Maternity Leave','Paternity Leave','Study Leave','Compassionate Leave','Unpaid Leave'];

$statusConfig = [
    'pending'  => ['bg'=>'bg-yellow-100','text'=>'text-yellow-800','icon'=>'hourglass-half'],
    'approved' => ['bg'=>'bg-green-100', 'text'=>'text-green-800', 'icon'=>'check-circle'],
    'rejected' => ['bg'=>'bg-red-100',   'text'=>'text-red-700',   'icon'=>'times-circle'],
    'cancelled'=> ['bg'=>'bg-gray-100',  'text'=>'text-gray-600',  'icon'=>'ban'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Leave Management — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
.nav-badge{margin-left:auto;font-size:10px;font-weight:700;padding:2px 7px;border-radius:100px;background:#FFA726;color:#1A237E;}
.topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.btn-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#F3F4F6;color:#374151;font-size:.875rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-secondary:hover{background:#E5E7EB;}
.leave-card{background:#fff;border-radius:16px;border:1px solid #F3F4F6;padding:1.25rem;transition:all .25s;opacity:0;transform:translateY(12px);}
.leave-card:hover{box-shadow:0 8px 24px rgba(0,0,0,.08);border-color:#E8EAF6;transform:translateY(0) !important;}
.tab-btn{padding:.5rem 1rem;font-size:.875rem;font-weight:500;border-radius:10px;border:none;cursor:pointer;transition:all .2s;color:#6B7280;background:transparent;}
.tab-btn.active{background:#E8EAF6;color:#1A237E;font-weight:600;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false, activeTab:'all'}">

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
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="index.php" class="nav-item active"><i class="fas fa-calendar-minus nav-icon"></i> Leave <span class="nav-badge"><?= $pending ?></span></a>
        <div class="nav-section-label">Finance</div>
        <a href="../../payroll/login.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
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
                <h1 class="font-display font-bold text-gray-900 text-lg">Leave Management</h1>
                <p class="text-xs text-gray-400"><?= $pending ?> pending approval</p>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="types.php" class="btn-secondary"><i class="fas fa-list"></i> Leave Types</a>
            <button onclick="document.getElementById('newLeaveModal').classList.remove('hidden')" class="btn-primary">
                <i class="fas fa-plus"></i> New Request
            </button>
        </div>
    </header>

    <div class="p-6 space-y-5">

        <?php if($flash): ?>
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 flex items-center gap-3" id="flashMsg">
            <i class="fas fa-check-circle text-green-600"></i>
            <span class="font-medium text-sm"><?= e($flash) ?></span>
        </div>
        <?php endif; ?>

        <!-- Summary cards -->
        <div class="grid grid-cols-3 gap-4" id="summaryCards">
            <?php
            $cards = [
                ['label'=>'Pending','value'=>$pending,  'icon'=>'hourglass-half','bg'=>'#FFF8EE','color'=>'#FB8C00','border'=>'border-yellow-200'],
                ['label'=>'Approved','value'=>$approved,'icon'=>'check-circle',  'bg'=>'#E8F5E9','color'=>'#43A047','border'=>'border-green-200'],
                ['label'=>'Rejected','value'=>$rejected,'icon'=>'times-circle',  'bg'=>'#FEE2E2','color'=>'#DC2626','border'=>'border-red-200'],
            ];
            foreach($cards as $c): ?>
            <div class="card p-4 flex items-center gap-4 border-l-4 <?= $c['border'] ?>">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:<?= $c['bg'] ?>;">
                    <i class="fas fa-<?= $c['icon'] ?> text-xl" style="color:<?= $c['color'] ?>;"></i>
                </div>
                <div>
                    <div class="font-display text-2xl font-bold text-gray-900"><?= $c['value'] ?></div>
                    <div class="text-xs text-gray-500 font-medium"><?= $c['label'] ?> Requests</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Filters + tabs -->
        <div class="card p-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex gap-1">
                    <button @click="activeTab='all'" :class="activeTab==='all'?'active':''" class="tab-btn">All</button>
                    <button @click="activeTab='pending'" :class="activeTab==='pending'?'active':''" class="tab-btn">
                        Pending <?php if($pending): ?><span class="ml-1 text-xs bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded-full font-bold"><?= $pending ?></span><?php endif; ?>
                    </button>
                    <button @click="activeTab='approved'" :class="activeTab==='approved'?'active':''" class="tab-btn">Approved</button>
                    <button @click="activeTab='rejected'" :class="activeTab==='rejected'?'active':''" class="tab-btn">Rejected</button>
                </div>
                <select class="ml-auto border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none bg-gray-50" onchange="window.location='?type='+this.value">
                    <option value="">All Leave Types</option>
                    <?php foreach($leaveTypes as $lt): ?>
                    <option value="<?= e($lt) ?>" <?= $filterType===$lt?'selected':'' ?>><?= e($lt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Leave cards -->
        <div class="space-y-3" id="leaveList">
            <?php foreach($leaveRequests as $lr):
                $sc = $statusConfig[$lr['status']] ?? $statusConfig['pending'];
                $showCard = true;
            ?>
            <div class="leave-card" x-show="activeTab==='all' || activeTab==='<?= $lr['status'] ?>'"
                 data-status="<?= $lr['status'] ?>">
                <div class="flex flex-wrap items-start gap-4">

                    <!-- Employee info -->
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <img src="<?= e(avatarUrl($lr['avatar'],$lr['employee_name'])) ?>" class="w-10 h-10 rounded-xl object-cover">
                        <div>
                            <div class="font-semibold text-gray-900 text-sm"><?= e($lr['employee_name']) ?></div>
                            <div class="text-xs text-gray-400"><?= e($lr['department']) ?></div>
                        </div>
                    </div>

                    <!-- Leave details -->
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full text-white" style="background:<?= $lr['type_color'] ?>;">
                                <?= e($lr['leave_type']) ?>
                            </span>
                            <span class="text-xs text-gray-400"><?= $lr['days'] ?> day<?= $lr['days']!=1?'s':'' ?></span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                            <span><i class="fas fa-calendar-day mr-1 text-navy/50"></i><?= formatDate($lr['start_date']) ?> — <?= formatDate($lr['end_date']) ?></span>
                            <span><i class="fas fa-clock mr-1 text-navy/50"></i>Applied <?= formatDate($lr['applied_date']) ?></span>
                            <?php if($lr['reason']): ?>
                            <span class="truncate max-w-xs"><i class="fas fa-comment-alt mr-1 text-navy/50"></i><?= e($lr['reason']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Status + actions -->
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold <?= $sc['bg'].' '.$sc['text'] ?>">
                            <i class="fas fa-<?= $sc['icon'] ?> text-xs"></i>
                            <?= ucfirst($lr['status']) ?>
                        </span>

                        <?php if($lr['status'] === 'pending'): ?>
                        <div class="flex gap-1">
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action"    value="approve">
                                <input type="hidden" name="leave_id"  value="<?= $lr['id'] ?>">
                                <button type="submit"
                                        onclick="return confirm('Approve leave for <?= e($lr['employee_name']) ?>?')"
                                        class="w-8 h-8 rounded-xl bg-green-50 text-green-600 hover:bg-green-100 transition-colors flex items-center justify-center border-none cursor-pointer text-xs"
                                        title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action"   value="reject">
                                <input type="hidden" name="leave_id" value="<?= $lr['id'] ?>">
                                <button type="submit"
                                        onclick="return confirm('Reject leave for <?= e($lr['employee_name']) ?>?')"
                                        class="w-8 h-8 rounded-xl bg-red-50 text-red-500 hover:bg-red-100 transition-colors flex items-center justify-center border-none cursor-pointer text-xs"
                                        title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>

                        <?php if($lr['approver']): ?>
                        <span class="text-xs text-gray-400">by <?= e($lr['approver']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($leaveRequests)): ?>
            <div class="text-center py-16 text-gray-400">
                <i class="fas fa-calendar-check text-4xl mb-3 opacity-30"></i>
                <p class="font-medium">No leave requests found</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Leave calendar summary -->
        <div class="card p-5">
            <h3 class="font-display font-bold text-gray-900 mb-4">Leave Calendar — <?= date('F Y') ?></h3>
            <div class="grid grid-cols-7 gap-1 text-center mb-2">
                <?php foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day): ?>
                <div class="text-xs font-semibold text-gray-400 py-1"><?= $day ?></div>
                <?php endforeach; ?>
            </div>
            <div class="grid grid-cols-7 gap-1">
                <?php
                $firstDay = date('N', strtotime(date('Y-m-01')));
                $daysInMonth = date('t');
                for($i=1; $i<$firstDay; $i++) echo '<div></div>';
                for($d=1; $d<=$daysInMonth; $d++):
                    $isToday = $d == date('j');
                    $dateStr = date('Y-m-').str_pad($d,2,'0',STR_PAD_LEFT);
                    $hasLeave = in_array($dateStr, ['2025-04-22','2025-04-23','2025-04-24','2025-04-25','2025-04-28','2025-04-29','2025-04-30']);
                ?>
                <div class="aspect-square flex items-center justify-center rounded-xl text-xs font-medium transition-all cursor-pointer hover:bg-gray-50
                    <?= $isToday  ? 'bg-navy text-white font-bold' : '' ?>
                    <?= $hasLeave && !$isToday ? 'bg-orange-100 text-orange-700' : '' ?>
                    <?= !$isToday && !$hasLeave ? 'text-gray-600' : '' ?>">
                    <?= $d ?>
                </div>
                <?php endfor; ?>
            </div>
            <div class="flex items-center gap-4 mt-4 text-xs text-gray-500">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-navy inline-block"></span>Today</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-orange-100 border border-orange-200 inline-block"></span>Employees on leave</span>
            </div>
        </div>

    </div>
</div>

<!-- New Leave Request Modal -->
<div id="newLeaveModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-display font-bold text-gray-900 text-xl">New Leave Request</h3>
            <button onclick="document.getElementById('newLeaveModal').classList.add('hidden')" class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 border-none cursor-pointer"><i class="fas fa-times text-sm"></i></button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="create">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Employee <span class="text-red-500">*</span></label>
                <select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy" required>
                    <option value="">Select employee...</option>
                    <?php foreach($leaveRequests as $lr): ?>
                    <option><?= e($lr['employee_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Leave Type <span class="text-red-500">*</span></label>
                <select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy" required>
                    <option value="">Select type...</option>
                    <?php foreach($leaveTypes as $lt): ?>
                    <option><?= e($lt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Start Date <span class="text-red-500">*</span></label>
                    <input type="date" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">End Date <span class="text-red-500">*</span></label>
                    <input type="date" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy" required>
                </div>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Reason</label>
                <textarea class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy resize-none" rows="3" placeholder="Optional reason for leave..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('newLeaveModal').classList.add('hidden')"
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 text-sm font-medium hover:bg-gray-50 cursor-pointer">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold cursor-pointer border-none"
                        style="background:linear-gradient(135deg,#FFA726,#FB8C00)"><i class="fas fa-paper-plane mr-2"></i>Submit Request</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    gsap.from('#summaryCards .card', { opacity:0, y:16, stagger:.1, duration:.4, ease:'power2.out', delay:.1 });
    gsap.to('.leave-card', { opacity:1, y:0, stagger:.06, duration:.4, ease:'power2.out', delay:.3 });
    const flash = document.getElementById('flashMsg');
    if (flash) gsap.delayedCall(4, () => gsap.to(flash, { opacity:0, y:-8, duration:.3, onComplete:()=>flash.remove() }));
});
</script>
</body>
</html>