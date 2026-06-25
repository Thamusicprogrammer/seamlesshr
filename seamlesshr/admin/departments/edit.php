<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$allDepts = [
    1 => ['id'=>1,'name'=>'Administration',    'code'=>'ADMIN', 'head'=>'Chioma Ibe',    'staff'=>12,'status'=>'active','desc'=>'Office management, administrative support and day-to-day operations.'],
    2 => ['id'=>2,'name'=>'Finance',           'code'=>'FIN',   'head'=>'David Adeleke', 'staff'=>8, 'status'=>'active','desc'=>'Budgeting, payroll processing, auditing and financial reporting.'],
    3 => ['id'=>3,'name'=>'Human Resources',   'code'=>'HR',    'head'=>'Ifeoma Okeke',  'staff'=>5, 'status'=>'active','desc'=>'Recruitment, employee welfare, performance management and HR operations.'],
    4 => ['id'=>4,'name'=>'Special Education', 'code'=>'SPECED','head'=>'Amaka Okonkwo', 'staff'=>35,'status'=>'active','desc'=>'IEP delivery, special needs education and therapy coordination.'],
    5 => ['id'=>5,'name'=>'Therapy Services',  'code'=>'THER',  'head'=>'Bayo Nwosu',   'staff'=>28,'status'=>'active','desc'=>'Speech, occupational and physiotherapy services for children.'],
    6 => ['id'=>6,'name'=>'Community Outreach','code'=>'COMM',  'head'=>'Grace Nnamdi',  'staff'=>18,'status'=>'active','desc'=>'Community engagement, awareness and outreach programs.'],
    7 => ['id'=>7,'name'=>'ICT',               'code'=>'ICT',   'head'=>'Hassan Musa',   'staff'=>6, 'status'=>'active','desc'=>'Systems administration, network infrastructure and IT support.'],
];

$dept = $allDepts[$id] ?? null;
if (!$dept) { header('Location: index.php'); exit; }

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $code = strtoupper(trim($_POST['code'] ?? ''));
    if (!empty($name) && !empty($code)) {
        // Merge POST into dept for display
        foreach($_POST as $k => $v) { if(isset($dept[$k])) $dept[$k] = $v; }
        $success = 'Department updated successfully. (DB not connected — changes not saved yet)';
    } else {
        $error = 'Name and code are required.';
    }
}

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];
$employees = ['Amaka Okonkwo','Bayo Nwosu','Chioma Ibe','David Adeleke','Fatima Kabiru','Grace Nnamdi','Hassan Musa','Ifeoma Okeke'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit <?= e($dept['name']) ?> — <?= e(APP_NAME) ?></title>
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
.form-label{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.375rem;}
.form-input{width:100%;border:1.5px solid #E5E7EB;border-radius:10px;padding:.625rem .875rem;font-size:.875rem;font-family:'DM Sans',sans-serif;color:#1F2937;background:#fff;outline:none;transition:all .2s;}
.form-input:focus{border-color:#3949AB;box-shadow:0 0 0 3px rgba(57,73,171,.08);}
.section-title{font-size:1rem;font-weight:700;color:#111827;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid #F3F4F6;display:flex;align-items:center;gap:.5rem;}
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
                <a href="view.php?id=<?= $dept['id'] ?>" class="hover:text-navy transition-colors"><?= e($dept['name']) ?></a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-semibold">Edit</span>
            </div>
        </div>
        <a href="view.php?id=<?= $dept['id'] ?>" class="btn-secondary">
            <i class="fas fa-times"></i> Cancel
        </a>
    </header>

    <div class="p-6 space-y-4">

        <?php if($success): ?>
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 flex items-center gap-3" id="successMsg">
            <i class="fas fa-check-circle text-green-600 text-lg flex-shrink-0"></i>
            <div>
                <p class="font-semibold text-sm"><?= e($success) ?></p>
                <a href="view.php?id=<?= $dept['id'] ?>" class="text-xs text-green-700 underline mt-0.5 inline-block">View department</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if($error): ?>
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 flex items-center gap-3">
            <i class="fas fa-exclamation-triangle text-red-600 text-lg flex-shrink-0"></i>
            <p class="font-semibold text-sm"><?= e($error) ?></p>
        </div>
        <?php endif; ?>

        <form method="POST" action="">

            <!-- Header card -->
            <div class="card p-5 mb-4 flex items-center gap-4" id="headerCard">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0"
                     style="background:#E8EAF6;">
                    <i class="fas fa-sitemap text-2xl" style="color:#3949AB;"></i>
                </div>
                <div class="flex-1">
                    <div class="font-display font-bold text-gray-900 text-xl"><?= e($dept['name']) ?></div>
                    <div class="text-sm text-gray-500 font-mono"><?= e($dept['code']) ?> · <?= $dept['staff'] ?> staff</div>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>

            <!-- Main info -->
            <div class="card p-6 mb-4" id="mainCard">
                <div class="section-title"><i class="fas fa-sitemap text-navy/60"></i> Department Information</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Department Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="form-input" required
                               value="<?= e($dept['name']) ?>" placeholder="e.g. Special Education">
                    </div>
                    <div>
                        <label class="form-label">Department Code <span class="text-red-500">*</span></label>
                        <input type="text" name="code" class="form-input" required
                               value="<?= e($dept['code']) ?>" placeholder="e.g. SPECED"
                               style="text-transform:uppercase;" maxlength="10">
                    </div>
                    <div>
                        <label class="form-label">Department Head</label>
                        <select name="head" class="form-input">
                            <option value="">Select department head...</option>
                            <?php foreach($employees as $emp): ?>
                            <option value="<?= e($emp) ?>" <?= $dept['head']===$emp?'selected':'' ?>><?= e($emp) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-input">
                            <option value="active"   <?= $dept['status']==='active'  ?'selected':'' ?>>Active</option>
                            <option value="inactive" <?= $dept['status']==='inactive'?'selected':'' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Description</label>
                        <textarea name="desc" class="form-input" rows="3"
                                  placeholder="Brief description of this department's role and responsibilities"><?= e($dept['desc']) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Save bar -->
            <div class="card p-4 flex items-center justify-between" id="saveBar">
                <p class="text-sm text-gray-500">Changes will be saved to the database once connected.</p>
                <div class="flex gap-3">
                    <a href="view.php?id=<?= $dept['id'] ?>" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
(function () {
    function run() {
        gsap.to(['#headerCard','#mainCard','#saveBar'], {
            opacity: 1, y: 0,
            stagger: .08, duration: .4, ease: 'power2.out',
            clearProps: 'will-change'
        });
        const msg = document.getElementById('successMsg');
        if (msg) {
            gsap.from(msg, { opacity:0, y:-12, duration:.4, ease:'back.out' });
            gsap.delayedCall(5, () => gsap.to(msg, { opacity:0, y:-8, duration:.3, onComplete:()=>msg.remove() }));
        }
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