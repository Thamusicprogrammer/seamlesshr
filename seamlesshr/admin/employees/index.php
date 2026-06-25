<?php
// ============================================================
//  admin/employees/index.php — Employee List
//  Candlelight Foundation HR Platform
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');

// ── Stub helpers ──────────────────────────────────────────────────────────────
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('isSuperAdmin')) { function isSuperAdmin() { return ($_SESSION['role']??'') === 'super_admin'; } }
if (!function_exists('avatarUrl')) {
    function avatarUrl($p, $n='') {
        return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';
    }
}
if (!function_exists('formatDate')) {
    function formatDate($d, $f='d M Y') {
        if (empty($d)) return '—';
        try { return (new DateTime($d))->format($f); } catch(Exception $e) { return '—'; }
    }
}
if (!function_exists('statusBadge')) {
    function statusBadge($s) {
        $map = ['active'=>'bg-green-100 text-green-800','on-leave'=>'bg-yellow-100 text-yellow-800','terminated'=>'bg-red-100 text-red-800','inactive'=>'bg-gray-100 text-gray-600','suspended'=>'bg-orange-100 text-orange-800'];
        $c = $map[strtolower($s)] ?? 'bg-gray-100 text-gray-600';
        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold '.$c.'">'.ucfirst($s).'</span>';
    }
}

// ── Demo employee data (replace with DB query) ────────────────────────────────
$allEmployees = [
    ['id'=>1,'employee_number'=>'CLSN-2025-0001','first_name'=>'Amaka','last_name'=>'Okonkwo','email'=>'a.okonkwo@candlelightspecialneeds.org','phone'=>'08012345678','department'=>'Special Education','job_title'=>'Lead Teacher','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2023-01-15','avatar'=>null,'salary_type'=>'monthly','base_salary'=>350000],
    ['id'=>2,'employee_number'=>'CLSN-2025-0002','first_name'=>'Bayo','last_name'=>'Nwosu','email'=>'b.nwosu@candlelightspecialneeds.org','phone'=>'08023456789','department'=>'Therapy Services','job_title'=>'Speech Therapist','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2023-03-20','avatar'=>null,'salary_type'=>'monthly','base_salary'=>420000],
    ['id'=>3,'employee_number'=>'CLSN-2025-0003','first_name'=>'Chioma','last_name'=>'Ibe','email'=>'c.ibe@candlelightspecialneeds.org','phone'=>'08034567890','department'=>'Administration','job_title'=>'Office Manager','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2022-07-01','avatar'=>null,'salary_type'=>'monthly','base_salary'=>280000],
    ['id'=>4,'employee_number'=>'CLSN-2025-0004','first_name'=>'David','last_name'=>'Adeleke','email'=>'d.adeleke@candlelightspecialneeds.org','phone'=>'08045678901','department'=>'Finance','job_title'=>'Accountant','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2023-06-10','avatar'=>null,'salary_type'=>'monthly','base_salary'=>380000],
    ['id'=>5,'employee_number'=>'CLSN-2025-0005','first_name'=>'Emeka','last_name'=>'Osei','email'=>'e.osei@candlelightspecialneeds.org','phone'=>'08056789012','department'=>'Therapy Services','job_title'=>'Occupational Therapist','employment_type'=>'full-time','employment_status'=>'on-leave','hire_date'=>'2022-11-14','avatar'=>null,'salary_type'=>'monthly','base_salary'=>390000],
    ['id'=>6,'employee_number'=>'CLSN-2025-0006','first_name'=>'Fatima','last_name'=>'Kabiru','email'=>'f.kabiru@candlelightspecialneeds.org','phone'=>'08067890123','department'=>'Special Education','job_title'=>'Teaching Assistant','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2024-04-14','avatar'=>null,'salary_type'=>'monthly','base_salary'=>220000],
    ['id'=>7,'employee_number'=>'CLSN-2025-0007','first_name'=>'Grace','last_name'=>'Nnamdi','email'=>'g.nnamdi@candlelightspecialneeds.org','phone'=>'08078901234','department'=>'Community Outreach','job_title'=>'Outreach Coordinator','employment_type'=>'contract','employment_status'=>'active','hire_date'=>'2024-01-08','avatar'=>null,'salary_type'=>'monthly','base_salary'=>260000],
    ['id'=>8,'employee_number'=>'CLSN-2025-0008','first_name'=>'Hassan','last_name'=>'Musa','email'=>'h.musa@candlelightspecialneeds.org','phone'=>'08089012345','department'=>'ICT','job_title'=>'IT Support Officer','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2023-09-05','avatar'=>null,'salary_type'=>'monthly','base_salary'=>310000],
    ['id'=>9,'employee_number'=>'CLSN-2025-0009','first_name'=>'Ifeoma','last_name'=>'Okeke','email'=>'i.okeke@candlelightspecialneeds.org','phone'=>'08090123456','department'=>'Human Resources','job_title'=>'HR Assistant','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2024-02-19','avatar'=>null,'salary_type'=>'monthly','base_salary'=>240000],
    ['id'=>10,'employee_number'=>'CLSN-2025-0010','first_name'=>'James','last_name'=>'Taiwo','email'=>'j.taiwo@candlelightspecialneeds.org','phone'=>'08001234567','department'=>'Special Education','job_title'=>'Special Needs Educator','employment_type'=>'full-time','employment_status'=>'inactive','hire_date'=>'2021-05-20','avatar'=>null,'salary_type'=>'monthly','base_salary'=>300000],
];

// ── Filters ───────────────────────────────────────────────────────────────────
$search     = trim($_GET['search'] ?? '');
$filterDept = $_GET['dept'] ?? '';
$filterStatus = $_GET['status'] ?? '';

$employees = array_filter($allEmployees, function($e) use ($search, $filterDept, $filterStatus) {
    $name = strtolower($e['first_name'].' '.$e['last_name']);
    if ($search && !str_contains($name, strtolower($search)) && !str_contains(strtolower($e['employee_number']), strtolower($search)) && !str_contains(strtolower($e['email']), strtolower($search))) return false;
    if ($filterDept && $e['department'] !== $filterDept) return false;
    if ($filterStatus && $e['employment_status'] !== $filterStatus) return false;
    return true;
});

$departments = array_unique(array_column($allEmployees, 'department'));
sort($departments);

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null,'email'=>$_SESSION['email']??''];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employees — <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script>
tailwind.config = {
    theme: { extend: {
        colors: { gold:{ DEFAULT:'#FFA726',dark:'#FB8C00' }, navy:{ DEFAULT:'#1A237E',medium:'#283593',light:'#3949AB',xlight:'#E8EAF6' } },
        fontFamily: { display:['"Playfair Display"','serif'], body:['"DM Sans"','sans-serif'] }
    }}
}
</script>
<style>
*, *::before, *::after { box-sizing: border-box; }
body { font-family:'DM Sans',sans-serif; background:#F0F2F8; color:#1F2937; overflow-x:hidden; }
.sidebar { width:260px; min-height:100vh; background:#1A237E; position:fixed; top:0; left:0; display:flex; flex-direction:column; z-index:50; box-shadow:4px 0 24px rgba(26,35,126,.15); transition:transform .3s cubic-bezier(.4,0,.2,1); }
.main-content { margin-left:260px; min-height:100vh; }
.nav-section-label { font-size:9px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.3); padding:1rem 1.5rem .4rem; }
.nav-item { display:flex; align-items:center; gap:.75rem; padding:.65rem 1.5rem; color:rgba(255,255,255,.55); font-size:.875rem; font-weight:500; text-decoration:none; border-left:3px solid transparent; transition:all .2s; }
.nav-item:hover { color:#fff; background:rgba(255,255,255,.06); border-left-color:rgba(255,167,38,.5); }
.nav-item.active { color:#FFA726; background:rgba(255,167,38,.1); border-left-color:#FFA726; }
.nav-icon { width:18px; text-align:center; font-size:.9rem; flex-shrink:0; }
.nav-badge { margin-left:auto; font-size:10px; font-weight:700; padding:2px 7px; border-radius:100px; background:#FFA726; color:#1A237E; }
.topbar { background:#fff; border-bottom:1px solid #E5E7EB; padding:0 1.5rem; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:40; box-shadow:0 1px 8px rgba(0,0,0,.06); }
.card { background:#fff; border-radius:20px; border:1px solid rgba(0,0,0,.04); box-shadow:0 2px 12px rgba(0,0,0,.05); }
.btn-primary { display:inline-flex; align-items:center; gap:.5rem; padding:.625rem 1.25rem; background:linear-gradient(135deg,#FFA726,#FB8C00); color:#fff; font-size:.875rem; font-weight:600; border-radius:12px; border:none; cursor:pointer; transition:all .2s; box-shadow:0 4px 14px rgba(255,167,38,.25); text-decoration:none; }
.btn-primary:hover { transform:translateY(-1px); box-shadow:0 8px 24px rgba(255,167,38,.35); }
.btn-secondary { display:inline-flex; align-items:center; gap:.5rem; padding:.5rem 1rem; background:#F3F4F6; color:#374151; font-size:.875rem; font-weight:500; border-radius:10px; border:1px solid #E5E7EB; cursor:pointer; transition:all .2s; text-decoration:none; }
.btn-secondary:hover { background:#E5E7EB; }
.search-input { background:#F9FAFB; border:1px solid #E5E7EB; border-radius:12px; padding:.625rem 1rem .625rem 2.5rem; font-size:.875rem; width:280px; outline:none; transition:all .2s; font-family:'DM Sans',sans-serif; }
.search-input:focus { border-color:#3949AB; box-shadow:0 0 0 3px rgba(57,73,171,.1); background:#fff; }
.select-filter { background:#F9FAFB; border:1px solid #E5E7EB; border-radius:10px; padding:.5rem .875rem; font-size:.875rem; outline:none; font-family:'DM Sans',sans-serif; color:#374151; cursor:pointer; }
.select-filter:focus { border-color:#3949AB; }
.data-table { width:100%; border-collapse:collapse; }
.data-table th { font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:#9CA3AF; padding:.75rem 1.25rem; text-align:left; border-bottom:1px solid #F3F4F6; white-space:nowrap; }
.data-table td { padding:.875rem 1.25rem; font-size:.875rem; border-bottom:1px solid #F9FAFB; color:#374151; }
.data-table tr:last-child td { border-bottom:none; }
.data-table tbody tr { transition:background .15s; }
.data-table tbody tr:hover td { background:#F8F9FF; }
.action-btn { width:30px; height:30px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; font-size:.75rem; border:none; cursor:pointer; transition:all .2s; text-decoration:none; }
.notif-dot { position:absolute; top:-2px; right:-2px; width:8px; height:8px; background:#FFA726; border-radius:50%; border:2px solid #fff; }
::-webkit-scrollbar { width:5px; } ::-webkit-scrollbar-thumb { background:#D1D5DB; border-radius:3px; }
@media(max-width:1024px) { .sidebar { transform:translateX(-260px); } .sidebar.open { transform:translateX(0); } .main-content { margin-left:0; } }
</style>
</head>
<body x-data="{ sidebarOpen: false }">

<!-- Overlay -->
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" :class="{ 'open': sidebarOpen }">
    <div style="padding:1.5rem 1.5rem 1rem; border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#FFA726,#FB8C00); box-shadow:0 4px 14px rgba(255,167,38,.35);">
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
        <a href="../dashboard.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Dashboard</a>
        <div class="nav-section-label">People</div>
        <a href="index.php" class="nav-item active"><i class="fas fa-users nav-icon"></i> Employees</a>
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
        <a href="../settings/index.php" class="nav-item"><i class="fas fa-cog nav-icon"></i> Settings</a>
    </nav>
    <div style="padding:1rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>" class="w-9 h-9 rounded-xl object-cover">
            <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['role_name']) ?></div>
            </div>
            <a href="../../auth/logout.php" class="text-white/30 hover:text-white/70 transition-colors text-sm"><i class="fas fa-right-from-bracket"></i></a>
        </div>
    </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen=!sidebarOpen" class="text-gray-500 hover:text-navy transition-colors lg:hidden"><i class="fas fa-bars text-lg"></i></button>
            <div>
                <h1 class="font-display font-bold text-gray-900 text-lg leading-tight">Employees</h1>
                <p class="text-xs text-gray-400">Manage your workforce</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button class="relative w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-navy hover:text-white hover:border-navy transition-all">
                <i class="fas fa-bell text-sm"></i>
            </button>
            <div class="relative" x-data="{open:false}">
                <button @click="open=!open" class="flex items-center gap-2.5 pl-1 pr-3 py-1 rounded-xl hover:bg-gray-50 transition-all border border-transparent hover:border-gray-200">
                    <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>" class="w-8 h-8 rounded-lg object-cover">
                    <span class="text-sm font-semibold text-gray-700 hidden sm:block"><?= e(explode(' ',$user['full_name'])[0]) ?></span>
                    <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                </button>
                <div x-show="open" @click.away="open=false"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50" x-cloak>
                    <a href="../../auth/logout.php" class="flex items-center gap-3 px-4 py-2 text-sm text-red-500 hover:bg-red-50"><i class="fas fa-right-from-bracket w-4 text-center"></i> Sign Out</a>
                </div>
            </div>
        </div>
    </header>

    <div class="p-6 space-y-5">

        <!-- Stats row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" id="statsRow">
            <?php
            $total    = count($allEmployees);
            $active   = count(array_filter($allEmployees, fn($e)=>$e['employment_status']==='active'));
            $onLeave  = count(array_filter($allEmployees, fn($e)=>$e['employment_status']==='on-leave'));
            $inactive = count(array_filter($allEmployees, fn($e)=>$e['employment_status']==='inactive'));
            $stats = [
                ['label'=>'Total Employees','value'=>$total,   'icon'=>'users',      'bg'=>'#E8EAF6','color'=>'#3949AB'],
                ['label'=>'Active',         'value'=>$active,  'icon'=>'user-check', 'bg'=>'#E8F5E9','color'=>'#43A047'],
                ['label'=>'On Leave',       'value'=>$onLeave, 'icon'=>'plane',      'bg'=>'#FFF8EE','color'=>'#FB8C00'],
                ['label'=>'Inactive',       'value'=>$inactive,'icon'=>'user-times', 'bg'=>'#FEE2E2','color'=>'#DC2626'],
            ];
            foreach($stats as $s): ?>
            <div class="card p-4 flex items-center gap-3 opacity-0 translate-y-4" id="stat-card">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0" style="background:<?= $s['bg'] ?>;">
                    <i class="fas fa-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;"></i>
                </div>
                <div>
                    <div class="font-display font-bold text-2xl text-gray-900 leading-tight"><?= $s['value'] ?></div>
                    <div class="text-xs text-gray-500 font-medium"><?= $s['label'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Filters + actions bar -->
        <div class="card p-4" id="filterCard">
            <form method="GET" action="" class="flex flex-wrap items-center gap-3">
                <!-- Search -->
                <div class="relative flex-1 min-w-48">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?= e($search) ?>"
                           placeholder="Search by name, ID or email…"
                           class="search-input w-full">
                </div>
                <!-- Dept filter -->
                <select name="dept" class="select-filter" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    <?php foreach($departments as $d): ?>
                    <option value="<?= e($d) ?>" <?= $filterDept===$d?'selected':'' ?>><?= e($d) ?></option>
                    <?php endforeach; ?>
                </select>
                <!-- Status filter -->
                <select name="status" class="select-filter" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="active"    <?= $filterStatus==='active'   ?'selected':'' ?>>Active</option>
                    <option value="on-leave"  <?= $filterStatus==='on-leave' ?'selected':'' ?>>On Leave</option>
                    <option value="inactive"  <?= $filterStatus==='inactive' ?'selected':'' ?>>Inactive</option>
                    <option value="suspended" <?= $filterStatus==='suspended'?'selected':'' ?>>Suspended</option>
                </select>
                <button type="submit" class="btn-secondary"><i class="fas fa-filter"></i> Filter</button>
                <?php if($search || $filterDept || $filterStatus): ?>
                <a href="index.php" class="btn-secondary text-red-500 hover:bg-red-50"><i class="fas fa-times"></i> Clear</a>
                <?php endif; ?>
                <div class="ml-auto flex gap-2">
                    <!-- Export -->
                    <button type="button" class="btn-secondary" onclick="exportCSV()">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <!-- Add employee -->
                    <a href="add.php" class="btn-primary">
                        <i class="fas fa-plus"></i> Add Employee
                    </a>
                </div>
            </form>
        </div>

        <!-- Employee table -->
        <div class="card overflow-hidden" id="tableCard">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-display font-bold text-gray-900">Employee Directory</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Showing <?= count($employees) ?> of <?= $total ?> employees
                        <?php if($search||$filterDept||$filterStatus): ?> · <span class="text-blue-600">Filtered</span><?php endif; ?>
                    </p>
                </div>
                <div class="flex gap-2">
                    <button onclick="setView('table')" id="btn-table" class="w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all bg-navy/10 text-navy">
                        <i class="fas fa-list"></i>
                    </button>
                    <button onclick="setView('grid')" id="btn-grid" class="w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all text-gray-400 hover:bg-gray-100">
                        <i class="fas fa-grid-2"></i>
                    </button>
                </div>
            </div>

            <!-- Table view -->
            <div id="view-table" class="overflow-x-auto">
                <?php if(empty($employees)): ?>
                <div class="text-center py-16 text-gray-400">
                    <i class="fas fa-users text-4xl mb-3 opacity-30"></i>
                    <p class="font-medium">No employees found</p>
                    <p class="text-sm mt-1">Try adjusting your search or filters</p>
                    <a href="add.php" class="btn-primary mt-4 inline-flex"><i class="fas fa-plus"></i> Add First Employee</a>
                </div>
                <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll" class="rounded" onchange="toggleAll(this)"></th>
                            <th>Employee</th>
                            <th>ID</th>
                            <th>Department</th>
                            <th>Job Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($employees as $emp): ?>
                        <tr>
                            <td><input type="checkbox" class="emp-checkbox rounded" value="<?= $emp['id'] ?>"></td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="<?= e(avatarUrl($emp['avatar'],$emp['first_name'].' '.$emp['last_name'])) ?>"
                                         class="w-9 h-9 rounded-xl object-cover flex-shrink-0">
                                    <div>
                                        <div class="font-semibold text-gray-800 text-sm"><?= e($emp['first_name'].' '.$emp['last_name']) ?></div>
                                        <div class="text-xs text-gray-400"><?= e($emp['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="font-mono text-xs text-gray-500"><?= e($emp['employee_number']) ?></span></td>
                            <td class="text-gray-600"><?= e($emp['department']) ?></td>
                            <td class="text-gray-600"><?= e($emp['job_title']) ?></td>
                            <td>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                    <?= ucfirst($emp['employment_type']) ?>
                                </span>
                            </td>
                            <td><?= statusBadge($emp['employment_status']) ?></td>
                            <td class="text-gray-500 text-xs"><?= formatDate($emp['hire_date']) ?></td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <a href="view.php?id=<?= $emp['id'] ?>" class="action-btn bg-blue-50 text-blue-600 hover:bg-blue-100" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="edit.php?id=<?= $emp['id'] ?>" class="action-btn bg-yellow-50 text-yellow-600 hover:bg-yellow-100" title="Edit"><i class="fas fa-pen"></i></a>
                                    <button onclick="confirmDelete(<?= $emp['id'] ?>, '<?= e($emp['first_name'].' '.$emp['last_name']) ?>')"
                                            class="action-btn bg-red-50 text-red-500 hover:bg-red-100" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

            <!-- Grid view (hidden by default) -->
            <div id="view-grid" class="hidden p-5">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php foreach($employees as $emp): ?>
                    <a href="view.php?id=<?= $emp['id'] ?>" class="block p-4 rounded-2xl border border-gray-100 hover:border-navy/30 hover:shadow-md transition-all text-center group">
                        <img src="<?= e(avatarUrl($emp['avatar'],$emp['first_name'].' '.$emp['last_name'])) ?>"
                             class="w-14 h-14 rounded-2xl object-cover mx-auto mb-3">
                        <div class="font-semibold text-gray-800 text-sm group-hover:text-navy transition-colors"><?= e($emp['first_name'].' '.$emp['last_name']) ?></div>
                        <div class="text-xs text-gray-400 mb-2"><?= e($emp['job_title']) ?></div>
                        <?= statusBadge($emp['employment_status']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Pagination (demo) -->
            <?php if(!empty($employees)): ?>
            <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100">
                <p class="text-xs text-gray-500">Showing <?= count($employees) ?> employees</p>
                <div class="flex gap-1">
                    <button class="px-3 py-1.5 rounded-lg text-xs border border-gray-200 text-gray-400 cursor-not-allowed">‹ Prev</button>
                    <button class="px-3 py-1.5 rounded-lg text-xs border bg-navy text-white">1</button>
                    <button class="px-3 py-1.5 rounded-lg text-xs border border-gray-200 text-gray-400 cursor-not-allowed">Next ›</button>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    gsap.to('#stat-card', { opacity:1, y:0, stagger:.08, duration:.5, ease:'back.out(1.3)', delay:.1 });
    gsap.from('#filterCard', { opacity:0, y:16, duration:.4, ease:'power2.out', delay:.3 });
    gsap.from('#tableCard',  { opacity:0, y:16, duration:.4, ease:'power2.out', delay:.4 });
});

function setView(v) {
    document.getElementById('view-table').classList.toggle('hidden', v==='grid');
    document.getElementById('view-grid').classList.toggle('hidden',  v==='table');
    document.getElementById('btn-table').className = 'w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all ' + (v==='table'?'bg-navy/10 text-navy':'text-gray-400 hover:bg-gray-100');
    document.getElementById('btn-grid').className  = 'w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all ' + (v==='grid' ?'bg-navy/10 text-navy':'text-gray-400 hover:bg-gray-100');
}

function toggleAll(cb) {
    document.querySelectorAll('.emp-checkbox').forEach(c => c.checked = cb.checked);
}

function confirmDelete(id, name) {
    if(confirm('Are you sure you want to remove ' + name + '? This cannot be undone.')) {
        window.location.href = 'delete.php?id=' + id;
    }
}

function exportCSV() {
    const rows = [['Name','Employee ID','Department','Job Title','Status','Hire Date']];
    document.querySelectorAll('.data-table tbody tr').forEach(tr => {
        const cells = tr.querySelectorAll('td');
        if(cells.length < 8) return;
        rows.push([
            cells[1].querySelector('.font-semibold')?.textContent.trim() || '',
            cells[2].textContent.trim(),
            cells[3].textContent.trim(),
            cells[4].textContent.trim(),
            cells[6].textContent.trim(),
            cells[7].textContent.trim(),
        ]);
    });
    const csv = rows.map(r => r.map(c => '"'+c.replace(/"/g,'""')+'"').join(',')).join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = 'employees_' + new Date().toISOString().slice(0,10) + '.csv';
    a.click();
}
</script>
</body>
</html>