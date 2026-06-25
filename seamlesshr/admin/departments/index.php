<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];

$departments = [
    ['id'=>1,'name'=>'Administration',    'code'=>'ADMIN', 'head'=>'Chioma Ibe',    'staff'=>12,'status'=>'active','color'=>'#1E88E5','bg'=>'#E3F2FD','desc'=>'Office management, admin support and operations'],
    ['id'=>2,'name'=>'Finance',           'code'=>'FIN',   'head'=>'David Adeleke', 'staff'=>8, 'status'=>'active','color'=>'#43A047','bg'=>'#E8F5E9','desc'=>'Budgeting, payroll processing and financial reporting'],
    ['id'=>3,'name'=>'Human Resources',   'code'=>'HR',    'head'=>'Ifeoma Okeke',  'staff'=>5, 'status'=>'active','color'=>'#8E24AA','bg'=>'#F3E5F5','desc'=>'Recruitment, employee welfare and HR operations'],
    ['id'=>4,'name'=>'Special Education', 'code'=>'SPECED','head'=>'Amaka Okonkwo', 'staff'=>35,'status'=>'active','color'=>'#FB8C00','bg'=>'#FFF8EE','desc'=>'IEP delivery, special needs education and therapy support'],
    ['id'=>5,'name'=>'Therapy Services',  'code'=>'THER',  'head'=>'Bayo Nwosu',   'staff'=>28,'status'=>'active','color'=>'#E91E63','bg'=>'#FCE4EC','desc'=>'Speech, occupational and physiotherapy services'],
    ['id'=>6,'name'=>'Community Outreach','code'=>'COMM',  'head'=>'Grace Nnamdi',  'staff'=>18,'status'=>'active','color'=>'#00897B','bg'=>'#E0F7FA','desc'=>'Community engagement, awareness and outreach programs'],
    ['id'=>7,'name'=>'ICT',               'code'=>'ICT',   'head'=>'Hassan Musa',   'staff'=>6, 'status'=>'active','color'=>'#3949AB','bg'=>'#E8EAF6','desc'=>'Systems administration, network and tech support'],
];

$totalStaff = array_sum(array_column($departments, 'staff'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Departments — <?= e(APP_NAME) ?></title>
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
        fontFamily: {
            display: ['"Playfair Display"','serif'],
            body:    ['"DM Sans"','sans-serif'],
        }
    }}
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
    box-shadow: 4px 0 24px rgba(26,35,126,.15);
    transition: transform .3s cubic-bezier(.4,0,.2,1);
}
.main-content { margin-left: 260px; min-height: 100vh; }
.nav-section-label { font-size: 9px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: rgba(255,255,255,.3); padding: 1rem 1.5rem .4rem; }
.nav-item { display: flex; align-items: center; gap: .75rem; padding: .65rem 1.5rem; color: rgba(255,255,255,.55); font-size: .875rem; font-weight: 500; text-decoration: none; border-left: 3px solid transparent; transition: all .2s; }
.nav-item:hover { color: #fff; background: rgba(255,255,255,.06); border-left-color: rgba(255,167,38,.5); }
.nav-item.active { color: #FFA726; background: rgba(255,167,38,.1); border-left-color: #FFA726; }
.nav-icon { width: 18px; text-align: center; font-size: .9rem; flex-shrink: 0; }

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
    box-shadow: 0 1px 8px rgba(0,0,0,.06);
}

/* ── Buttons ── */
.btn-primary {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .625rem 1.25rem;
    background: linear-gradient(135deg, #FFA726, #FB8C00);
    color: #fff; font-size: .875rem; font-weight: 600;
    border-radius: 12px; border: none; cursor: pointer;
    transition: all .2s; text-decoration: none;
}
.btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(255,167,38,.35); }

/* ── THE FIX: pre-hide cards in CSS so GSAP always controls visibility ── */
.dept-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(0,0,0,.04);
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    padding: 1.5rem;
    cursor: pointer;
    transition: box-shadow .25s, transform .25s;

    /* Pre-hidden — GSAP will set opacity:1 and translateY:0 */
    opacity: 0;
    transform: translateY(20px);
    /* Prevent any browser paint issues */
    will-change: opacity, transform;
}
.dept-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,.1);
    transform: translateY(-3px) !important;
}

/* ── Summary cards — also pre-hidden ── */
.summary-card {
    background: #fff;
    border-radius: 16px;
    padding: 1.25rem;
    border: 1px solid rgba(0,0,0,.04);
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    opacity: 0;
    transform: translateY(16px);
    will-change: opacity, transform;
}

/* ── Progress bar ── */
.prog-bar { height: 4px; border-radius: 100px; background: #E8EAF6; overflow: hidden; margin-top: .75rem; }
.prog-fill { height: 100%; border-radius: 100px; width: 0; transition: width 1s ease; }

/* ── Scrollbar ── */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 3px; }

/* ── Modal ── */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 100; display: flex; align-items: center; justify-content: center; padding: 1rem; }
.form-input { width: 100%; border: 1.5px solid #E5E7EB; border-radius: 10px; padding: .625rem .875rem; font-size: .875rem; font-family: 'DM Sans', sans-serif; outline: none; transition: all .2s; }
.form-input:focus { border-color: #3949AB; box-shadow: 0 0 0 3px rgba(57,73,171,.08); }
.form-label { display: block; font-size: .8rem; font-weight: 600; color: #374151; margin-bottom: .375rem; }

@media(max-width:1024px) {
    .sidebar { transform: translateX(-260px); }
    .sidebar.open { transform: translateX(0); }
    .main-content { margin-left: 0; }
}
</style>
</head>

<body x-data="{sidebarOpen:false, showModal:false}">

<!-- Mobile overlay -->
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden"
     x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                 style="background:linear-gradient(135deg,#FFA726,#FB8C00);">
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
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>"
                 class="w-9 h-9 rounded-xl object-cover">
            <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['role_name']) ?></div>
            </div>
            <a href="../../auth/logout.php"
               class="text-white/30 hover:text-white/70 transition-colors text-sm">
                <i class="fas fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen=!sidebarOpen"
                    class="text-gray-500 hover:text-navy transition-colors lg:hidden">
                <i class="fas fa-bars text-lg"></i>
            </button>
            <div>
                <h1 class="font-display font-bold text-gray-900 text-lg leading-tight">Departments</h1>
                <p class="text-xs text-gray-400"><?= count($departments) ?> departments · <?= $totalStaff ?> total staff</p>
            </div>
        </div>
        <button @click="showModal=true" class="btn-primary">
            <i class="fas fa-plus"></i> Add Department
        </button>
    </header>

    <div class="p-6 space-y-5">

        <!-- Summary row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" id="summaryRow">
            <?php
            $summaryCards = [
                ['label'=>'Total Departments','value'=>count($departments),'icon'=>'sitemap',    'bg'=>'#E8EAF6','color'=>'#3949AB'],
                ['label'=>'Total Staff',       'value'=>$totalStaff,       'icon'=>'users',      'bg'=>'#E8F5E9','color'=>'#43A047'],
                ['label'=>'Active Depts',      'value'=>count($departments),'icon'=>'check-circle','bg'=>'#FFF8EE','color'=>'#FB8C00'],
                ['label'=>'Avg Team Size',     'value'=>round($totalStaff/count($departments)), 'icon'=>'chart-bar','bg'=>'#F3E5F5','color'=>'#8E24AA'],
            ];
            foreach($summaryCards as $sc): ?>
            <div class="summary-card flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:<?= $sc['bg'] ?>;">
                    <i class="fas fa-<?= $sc['icon'] ?>" style="color:<?= $sc['color'] ?>;"></i>
                </div>
                <div>
                    <div class="font-display font-bold text-2xl text-gray-900 leading-tight"><?= $sc['value'] ?></div>
                    <div class="text-xs text-gray-500 font-medium"><?= $sc['label'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Department cards grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4" id="deptGrid">
            <?php foreach($departments as $i => $dept):
                $pct = round(($dept['staff'] / $totalStaff) * 100);
            ?>
            <div class="dept-card group" data-index="<?= $i ?>">

                <!-- Icon + status -->
                <div class="flex items-start justify-between mb-4">
                    <div class="w-13 h-13 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0"
                         style="background:<?= $dept['bg'] ?>;">
                        <i class="fas fa-sitemap text-xl" style="color:<?= $dept['color'] ?>;"></i>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-green-100 text-green-700">Active</span>
                        <span class="text-xs font-mono text-gray-400"><?= e($dept['code']) ?></span>
                    </div>
                </div>

                <!-- Name + desc -->
                <h3 class="font-display font-bold text-gray-900 text-lg leading-tight mb-1
                           group-hover:text-navy transition-colors">
                    <?= e($dept['name']) ?>
                </h3>
                <p class="text-xs text-gray-400 leading-relaxed mb-4"><?= e($dept['desc']) ?></p>

                <!-- Head + staff -->
                <div class="flex items-center justify-between text-sm mb-1">
                    <div class="flex items-center gap-2">
                        <img src="<?= e(avatarUrl(null,$dept['head'])) ?>"
                             class="w-6 h-6 rounded-lg object-cover flex-shrink-0">
                        <span class="text-gray-600 text-xs truncate"><?= e($dept['head']) ?></span>
                    </div>
                    <span class="font-bold text-xs" style="color:<?= $dept['color'] ?>;">
                        <?= $dept['staff'] ?> staff
                    </span>
                </div>

                <!-- Progress bar -->
                <div class="prog-bar">
                    <div class="prog-fill" style="background:<?= $dept['color'] ?>;"
                         data-width="<?= $pct ?>"></div>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-xs text-gray-300"><?= $pct ?>% of workforce</span>
                </div>

                <!-- Action buttons (visible on hover) -->
                <div class="flex gap-2 mt-4 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="flex-1 py-1.5 rounded-xl text-xs font-semibold border border-gray-200
                                   text-gray-600 hover:bg-gray-50 cursor-pointer transition-colors">
                        <i class="fas fa-eye mr-1"></i> View
                    </button>
                    <button class="flex-1 py-1.5 rounded-xl text-xs font-semibold border border-gray-200
                                   text-gray-600 hover:bg-gray-50 cursor-pointer transition-colors">
                        <i class="fas fa-pen mr-1"></i> Edit
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<!-- Add Department Modal -->
<div class="modal-overlay" x-show="showModal" @click.self="showModal=false"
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
            <h3 class="font-display font-bold text-gray-900 text-xl">Add Department</h3>
            <button @click="showModal=false"
                    class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center
                           justify-center text-gray-500 border-none cursor-pointer transition-colors">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>
        <div class="space-y-4">
            <div>
                <label class="form-label">Department Name <span class="text-red-500">*</span></label>
                <input type="text" class="form-input" placeholder="e.g. Legal Services">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Code <span class="text-red-500">*</span></label>
                    <input type="text" class="form-input" placeholder="e.g. LEGAL" style="text-transform:uppercase;">
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select class="form-input">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="form-label">Department Head</label>
                <input type="text" class="form-input" placeholder="Select or type employee name">
            </div>
            <div>
                <label class="form-label">Description</label>
                <textarea class="form-input" rows="2"
                          placeholder="Brief description of this department's role"></textarea>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button @click="showModal=false"
                    class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600
                           text-sm font-medium hover:bg-gray-50 cursor-pointer transition-colors">
                Cancel
            </button>
            <button @click="showModal=false"
                    class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold
                           cursor-pointer border-none"
                    style="background:linear-gradient(135deg,#FFA726,#FB8C00);">
                <i class="fas fa-plus mr-1.5"></i> Save Department
            </button>
        </div>
    </div>
</div>

<script>
// ── THE RIGHT WAY to do GSAP entrance animations ─────────────────────────────
// Cards are ALREADY opacity:0 in CSS (will-change: opacity, transform)
// GSAP just needs to animate TO the final state — no .from() needed
// This eliminates the flash/race condition completely

(function () {
    // Wait until the DOM + fonts are fully ready
    function runAnimations() {
        // 1. Summary cards — stagger in from top
        gsap.to('#summaryRow .summary-card', {
            opacity: 1,
            y: 0,
            duration: 0.45,
            stagger: 0.08,
            ease: 'power2.out',
            delay: 0.05,
            clearProps: 'will-change'
        });

        // 2. Department cards — stagger in from bottom with spring bounce
        gsap.to('#deptGrid .dept-card', {
            opacity: 1,
            y: 0,
            duration: 0.5,
            stagger: 0.07,
            ease: 'back.out(1.2)',
            delay: 0.2,
            clearProps: 'will-change',
            onComplete: function () {
                // Animate progress bars AFTER cards are visible
                document.querySelectorAll('.prog-fill').forEach(function (bar) {
                    bar.style.width = (bar.dataset.width || 0) + '%';
                });
            }
        });
    }

    // Use requestAnimationFrame to ensure layout is painted before GSAP runs
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            requestAnimationFrame(function () {
                requestAnimationFrame(runAnimations);
            });
        });
    } else {
        // DOM already ready (e.g. script at bottom)
        requestAnimationFrame(function () {
            requestAnimationFrame(runAnimations);
        });
    }
})();
</script>

</body>
</html>