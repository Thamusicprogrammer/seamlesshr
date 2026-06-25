<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatDate')) { function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$allDepts = [
    1 => ['id'=>1,'name'=>'Administration',    'code'=>'ADMIN', 'head'=>'Chioma Ibe',    'staff'=>12,'status'=>'active','color'=>'#1E88E5','bg'=>'#E3F2FD','desc'=>'Office management, administrative support and day-to-day operations of the foundation.'],
    2 => ['id'=>2,'name'=>'Finance',           'code'=>'FIN',   'head'=>'David Adeleke', 'staff'=>8, 'status'=>'active','color'=>'#43A047','bg'=>'#E8F5E9','desc'=>'Budgeting, payroll processing, auditing and financial reporting for the foundation.'],
    3 => ['id'=>3,'name'=>'Human Resources',   'code'=>'HR',    'head'=>'Ifeoma Okeke',  'staff'=>5, 'status'=>'active','color'=>'#8E24AA','bg'=>'#F3E5F5','desc'=>'Recruitment, employee welfare, performance management and HR operations.'],
    4 => ['id'=>4,'name'=>'Special Education', 'code'=>'SPECED','head'=>'Amaka Okonkwo', 'staff'=>35,'status'=>'active','color'=>'#FB8C00','bg'=>'#FFF8EE','desc'=>'IEP delivery, special needs education, classroom management and therapy coordination.'],
    5 => ['id'=>5,'name'=>'Therapy Services',  'code'=>'THER',  'head'=>'Bayo Nwosu',   'staff'=>28,'status'=>'active','color'=>'#E91E63','bg'=>'#FCE4EC','desc'=>'Speech therapy, occupational therapy and physiotherapy services for children.'],
    6 => ['id'=>6,'name'=>'Community Outreach','code'=>'COMM',  'head'=>'Grace Nnamdi',  'staff'=>18,'status'=>'active','color'=>'#00897B','bg'=>'#E0F7FA','desc'=>'Community engagement, awareness campaigns and outreach programs for CLSN.'],
    7 => ['id'=>7,'name'=>'ICT',               'code'=>'ICT',   'head'=>'Hassan Musa',   'staff'=>6, 'status'=>'active','color'=>'#3949AB','bg'=>'#E8EAF6','desc'=>'Systems administration, network infrastructure and IT support across the foundation.'],
];

$dept = $allDepts[$id] ?? null;
if (!$dept) { header('Location: index.php'); exit; }

// Demo staff in this department
$deptStaff = [
    ['name'=>'Amaka Okonkwo', 'job'=>'Lead Teacher',         'type'=>'Full-time','status'=>'active','hire_date'=>'2023-01-15','avatar'=>null],
    ['name'=>'Fatima Kabiru',  'job'=>'Teaching Assistant',   'type'=>'Full-time','status'=>'active','hire_date'=>'2024-04-14','avatar'=>null],
    ['name'=>'James Taiwo',    'job'=>'Special Needs Educator','type'=>'Full-time','status'=>'inactive','hire_date'=>'2021-05-20','avatar'=>null],
    ['name'=>'Ngozi Adeleke',  'job'=>'Classroom Assistant',  'type'=>'Full-time','status'=>'active','hire_date'=>'2024-04-01','avatar'=>null],
];

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($dept['name']) ?> — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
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
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);opacity:0;transform:translateY(16px);will-change:opacity,transform;}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.btn-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#F3F4F6;color:#374151;font-size:.875rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-secondary:hover{background:#E5E7EB;}
.detail-row{display:flex;flex-direction:column;gap:.25rem;padding:.75rem 0;border-bottom:1px solid #F9FAFB;}
.detail-row:last-child{border-bottom:none;}
.detail-label{font-size:.75rem;font-weight:600;color:#9CA3AF;letter-spacing:.04em;text-transform:uppercase;}
.detail-value{font-size:.875rem;color:#1F2937;font-weight:500;}
.dept-banner{border-radius:20px 20px 0 0;padding:2rem;position:relative;overflow:hidden;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false}">
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#FFA726,#FB8C00);"><i class="fas fa-users-cog text-white text-lg"></i></div>
            <div><div class="font-display text-white font-bold text-base">CLSN HR</div><div style="font-size:10px;color:rgba(255,255,255,.35);">Platform v1.0</div></div>
        </div>
    </div>
    <nav style="flex:1;padding:1rem 0;overflow-y:auto;">
        <div class="nav-section-label">Main</div>
        <a href="../index.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Dashboard</a>
        <div class="nav-section-label">People</div>
        <a href="../employees/index.php" class="nav-item"><i class="fas fa-users nav-icon"></i> Employees</a>
        <a href="index.php" class="nav-item active"><i class="fas fa-sitemap nav-icon"></i> Departments</a>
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
            <div class="flex-1 min-w-0"><div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div></div>
            <a href="../../auth/logout.php" class="text-white/30 hover:text-white/70 text-sm"><i class="fas fa-right-from-bracket"></i></a>
        </div>
    </div>
</aside>

<div class="main-content">
    <header class="topbar">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen=!sidebarOpen" class="text-gray-500 lg:hidden"><i class="fas fa-bars text-lg"></i></button>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="index.php" class="hover:text-navy transition-colors">Departments</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-semibold"><?= e($dept['name']) ?></span>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="index.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            <a href="edit.php?id=<?= $dept['id'] ?>" class="btn-primary"><i class="fas fa-pen"></i> Edit Department</a>
        </div>
    </header>

    <div class="p-6 space-y-5">

        <!-- Department header card -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card" id="headerCard">
            <!-- Coloured banner -->
            <div class="dept-banner" style="background:linear-gradient(135deg,<?= $dept['color'] ?>dd,<?= $dept['color'] ?>99);">
                <div class="absolute top-0 right-0 w-48 h-48 rounded-full opacity-20"
                     style="background:radial-gradient(white,transparent);transform:translate(30%,-30%)"></div>
                <div class="relative z-10 flex flex-wrap items-end gap-5">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center flex-shrink-0"
                         style="background:rgba(255,255,255,.2);backdrop-filter:blur(8px);">
                        <i class="fas fa-sitemap text-white text-2xl"></i>
                    </div>
                    <div class="flex-1">
                        <div style="font-size:10px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.7);">
                            <?= e($dept['code']) ?>
                        </div>
                        <h2 class="font-display text-white text-3xl font-bold mt-0.5"><?= e($dept['name']) ?></h2>
                        <p class="text-white/70 text-sm mt-1"><?= e($dept['desc']) ?></p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <div class="text-center px-4 py-2 rounded-xl" style="background:rgba(255,255,255,.15);">
                            <div class="font-display font-bold text-white text-2xl"><?= $dept['staff'] ?></div>
                            <div class="text-white/60 text-xs">Staff</div>
                        </div>
                        <div class="text-center px-4 py-2 rounded-xl" style="background:rgba(255,255,255,.15);">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-sm font-semibold"
                                  style="background:rgba(76,175,80,.2);color:#A5D6A7;">
                                <span class="w-2 h-2 rounded-full bg-green-400"></span> Active
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick stats row -->
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y md:divide-y-0 border-t border-gray-100">
                <?php
                $quickStats = [
                    ['label'=>'Department Head', 'value'=>$dept['head'],   'icon'=>'user-tie'],
                    ['label'=>'Department Code', 'value'=>$dept['code'],   'icon'=>'hashtag'],
                    ['label'=>'Total Staff',     'value'=>$dept['staff'].' employees','icon'=>'users'],
                    ['label'=>'Status',          'value'=>'Active',        'icon'=>'check-circle'],
                ];
                foreach($quickStats as $qs): ?>
                <div class="p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:<?= $dept['bg'] ?>;">
                        <i class="fas fa-<?= $qs['icon'] ?> text-sm" style="color:<?= $dept['color'] ?>;"></i>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400 font-medium"><?= $qs['label'] ?></div>
                        <div class="text-sm font-semibold text-gray-800 mt-0.5"><?= e($qs['value']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Staff list -->
        <div class="card bg-white rounded-2xl overflow-hidden" id="staffCard">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-display font-bold text-gray-900">Department Staff</h3>
                    <p class="text-xs text-gray-400 mt-0.5"><?= count($deptStaff) ?> employees shown (demo data)</p>
                </div>
                <a href="../employees/add.php" class="btn-primary text-sm"><i class="fas fa-user-plus"></i> Add Staff</a>
            </div>
            <div class="divide-y divide-gray-50">
                <?php foreach($deptStaff as $s):
                    $isActive = $s['status'] === 'active'; ?>
                <div class="flex items-center gap-4 px-5 py-4 hover:bg-gray-50 transition-colors">
                    <img src="<?= e(avatarUrl($s['avatar'],$s['name'])) ?>"
                         class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900"><?= e($s['name']) ?></div>
                        <div class="text-xs text-gray-400"><?= e($s['job']) ?> · <?= ucfirst($s['type']) ?></div>
                    </div>
                    <div class="text-xs text-gray-400 hidden md:block">
                        Joined <?= formatDate($s['hire_date']) ?>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                 <?= $isActive ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                        <?= ucfirst($s['status']) ?>
                    </span>
                    <a href="../employees/view.php?id=1"
                       class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100
                              flex items-center justify-center text-xs transition-colors">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Navigation to other departments -->
        <div class="card bg-white rounded-2xl p-5" id="otherDepts">
            <h3 class="font-display font-bold text-gray-900 mb-4">Other Departments</h3>
            <div class="flex flex-wrap gap-2">
                <?php foreach($allDepts as $d):
                    if ($d['id'] === $dept['id']) continue; ?>
                <a href="view.php?id=<?= $d['id'] ?>"
                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-semibold
                          border border-gray-200 text-gray-600 hover:border-navy hover:text-navy transition-colors">
                    <span class="w-2 h-2 rounded-full" style="background:<?= $d['color'] ?>;"></span>
                    <?= e($d['name']) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

<script>
(function () {
    function run() {
        gsap.to('#headerCard', { opacity:1, y:0, duration:.5, ease:'power2.out', delay:.05, clearProps:'will-change' });
        gsap.to('#staffCard',  { opacity:1, y:0, duration:.5, ease:'power2.out', delay:.15, clearProps:'will-change' });
        gsap.to('#otherDepts', { opacity:1, y:0, duration:.5, ease:'power2.out', delay:.25, clearProps:'will-change' });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => requestAnimationFrame(() => requestAnimationFrame(run)));
    } else {
        requestAnimationFrame(() => requestAnimationFrame(run));
    }
})();
</script>
</body>
</html>