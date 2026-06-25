<?php
// ============================================================
//  admin/performance/index.php — Performance Management
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatDate')) { function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];

$reviews = [
    ['id'=>1,'employee'=>'Amaka Okonkwo','dept'=>'Special Education','avatar'=>null,'type'=>'Annual','period'=>'Jan–Dec 2024','status'=>'completed','rating'=>4.5,'reviewer'=>'Admin User','due'=>'2025-01-31'],
    ['id'=>2,'employee'=>'Bayo Nwosu','dept'=>'Therapy Services','avatar'=>null,'type'=>'Mid-Year','period'=>'Jan–Jun 2025','status'=>'in-progress','rating'=>null,'reviewer'=>'Admin User','due'=>'2025-06-30'],
    ['id'=>3,'employee'=>'Chioma Ibe','dept'=>'Administration','avatar'=>null,'type'=>'Annual','period'=>'Jan–Dec 2024','status'=>'completed','rating'=>3.8,'reviewer'=>'Admin User','due'=>'2025-01-31'],
    ['id'=>4,'employee'=>'David Adeleke','dept'=>'Finance','avatar'=>null,'type'=>'Probation','period'=>'Jan–Mar 2025','status'=>'pending','rating'=>null,'reviewer'=>'Admin User','due'=>'2025-04-15'],
    ['id'=>5,'employee'=>'Fatima Kabiru','dept'=>'Special Education','avatar'=>null,'type'=>'Annual','period'=>'Jan–Dec 2024','status'=>'completed','rating'=>4.2,'reviewer'=>'Admin User','due'=>'2025-01-31'],
    ['id'=>6,'employee'=>'Grace Nnamdi','dept'=>'Community Outreach','avatar'=>null,'type'=>'Mid-Year','period'=>'Jan–Jun 2025','status'=>'draft','rating'=>null,'reviewer'=>'Admin User','due'=>'2025-06-30'],
];

$goals = [
    ['id'=>1,'employee'=>'Amaka Okonkwo','title'=>'Develop new IEP frameworks for 10 students','status'=>'completed','progress'=>100,'due'=>'2025-03-31','priority'=>'high'],
    ['id'=>2,'employee'=>'Bayo Nwosu','title'=>'Complete ASHA certification renewal','status'=>'in-progress','progress'=>65,'due'=>'2025-06-30','priority'=>'high'],
    ['id'=>3,'employee'=>'Chioma Ibe','title'=>'Implement paperless filing system','status'=>'in-progress','progress'=>40,'due'=>'2025-05-31','priority'=>'medium'],
    ['id'=>4,'employee'=>'David Adeleke','title'=>'Prepare Q1 financial audit report','status'=>'completed','progress'=>100,'due'=>'2025-04-15','priority'=>'high'],
    ['id'=>5,'employee'=>'Hassan Musa','title'=>'Deploy HR system server upgrade','status'=>'not-started','progress'=>0,'due'=>'2025-07-01','priority'=>'medium'],
];

$stats = [
    'total_reviews'    => count($reviews),
    'completed'        => count(array_filter($reviews, fn($r)=>$r['status']==='completed')),
    'pending'          => count(array_filter($reviews, fn($r)=>$r['status']==='pending')),
    'avg_rating'       => round(array_sum(array_filter(array_column($reviews,'rating'))) / count(array_filter(array_column($reviews,'rating'))), 1),
];

$statusMap = [
    'completed'   => ['bg'=>'bg-green-100', 'text'=>'text-green-800', 'dot'=>'bg-green-500'],
    'in-progress' => ['bg'=>'bg-blue-100',  'text'=>'text-blue-700',  'dot'=>'bg-blue-500'],
    'pending'     => ['bg'=>'bg-yellow-100','text'=>'text-yellow-800','dot'=>'bg-yellow-500'],
    'draft'       => ['bg'=>'bg-gray-100',  'text'=>'text-gray-600',  'dot'=>'bg-gray-400'],
    'not-started' => ['bg'=>'bg-gray-100',  'text'=>'text-gray-600',  'dot'=>'bg-gray-400'],
];
$priorityMap = ['high'=>'bg-red-100 text-red-700','medium'=>'bg-yellow-100 text-yellow-700','low'=>'bg-green-100 text-green-700'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Performance — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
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
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.btn-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#F3F4F6;color:#374151;font-size:.875rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.tab-btn{padding:.5rem 1rem;font-size:.875rem;font-weight:500;border-radius:10px;border:none;cursor:pointer;transition:all .2s;color:#6B7280;background:transparent;}
.tab-btn.active{background:#E8EAF6;color:#1A237E;font-weight:600;}
.star{color:#FFA726;font-size:.875rem;}
.star.empty{color:#E5E7EB;}
.progress-bar{height:6px;border-radius:100px;background:#E8EAF6;overflow:hidden;}
.progress-fill{height:100%;border-radius:100px;transition:width 1s ease;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false, activeTab:'reviews'}">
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
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <div class="nav-section-label">Finance</div>
        <a href="../../payroll/login.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
        <div class="nav-section-label">Performance</div>
        <a href="index.php" class="nav-item active"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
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
            <div><h1 class="font-display font-bold text-gray-900 text-lg">Performance</h1><p class="text-xs text-gray-400">Reviews & goal tracking</p></div>
        </div>
        <button onclick="document.getElementById('newReviewModal').classList.remove('hidden')" class="btn-primary">
            <i class="fas fa-plus"></i> New Review
        </button>
    </header>

    <div class="p-6 space-y-5">

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" id="statsRow">
            <?php
            $sc = [
                ['label'=>'Total Reviews',  'value'=>$stats['total_reviews'],'icon'=>'clipboard-list','bg'=>'#E8EAF6','color'=>'#3949AB'],
                ['label'=>'Completed',       'value'=>$stats['completed'],   'icon'=>'check-circle',  'bg'=>'#E8F5E9','color'=>'#43A047'],
                ['label'=>'Pending',         'value'=>$stats['pending'],     'icon'=>'hourglass-half','bg'=>'#FFF8EE','color'=>'#FB8C00'],
                ['label'=>'Avg Rating',      'value'=>$stats['avg_rating'].'/5','icon'=>'star',        'bg'=>'#FFF8EE','color'=>'#FFA726'],
            ];
            foreach($sc as $s): ?>
            <div class="card p-4 flex items-center gap-3 opacity-0 translate-y-4" id="sc-card">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0" style="background:<?= $s['bg'] ?>;">
                    <i class="fas fa-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;"></i>
                </div>
                <div>
                    <div class="font-display font-bold text-xl text-gray-900"><?= $s['value'] ?></div>
                    <div class="text-xs text-gray-500"><?= $s['label'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Tabs -->
        <div class="card p-3 flex gap-1">
            <button @click="activeTab='reviews'" :class="activeTab==='reviews'?'active':''" class="tab-btn"><i class="fas fa-clipboard-list mr-2"></i>Performance Reviews</button>
            <button @click="activeTab='goals'"   :class="activeTab==='goals'  ?'active':''" class="tab-btn"><i class="fas fa-bullseye mr-2"></i>Goals & KPIs</button>
        </div>

        <!-- Reviews tab -->
        <div x-show="activeTab==='reviews'" class="space-y-3" id="reviewsList">
            <?php foreach($reviews as $r):
                $st = $statusMap[$r['status']] ?? $statusMap['draft']; ?>
            <div class="card p-4 flex flex-wrap items-center gap-4 hover:shadow-md transition-all">
                <img src="<?= e(avatarUrl($r['avatar'],$r['employee'])) ?>" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-gray-900"><?= e($r['employee']) ?></div>
                    <div class="text-xs text-gray-400"><?= e($r['dept']) ?> · <?= e($r['type']) ?> Review · <?= e($r['period']) ?></div>
                </div>
                <div class="text-center hidden md:block">
                    <div class="text-xs text-gray-400">Due</div>
                    <div class="text-sm font-medium text-gray-700"><?= formatDate($r['due']) ?></div>
                </div>
                <?php if($r['rating']): ?>
                <div class="flex items-center gap-0.5">
                    <?php for($i=1;$i<=5;$i++): ?>
                    <i class="fas fa-star <?= $i <= round($r['rating']) ? 'star' : 'star empty' ?>"></i>
                    <?php endfor; ?>
                    <span class="text-sm font-bold text-gray-700 ml-1.5"><?= $r['rating'] ?></span>
                </div>
                <?php else: ?>
                <span class="text-xs text-gray-400">Not rated yet</span>
                <?php endif; ?>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?= $st['bg'].' '.$st['text'] ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $st['dot'] ?>"></span>
                    <?= ucfirst($r['status']) ?>
                </span>
                <div class="flex gap-1">
                    <button class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center text-xs border-none cursor-pointer" title="View"><i class="fas fa-eye"></i></button>
                    <button class="w-8 h-8 rounded-xl bg-yellow-50 text-yellow-600 hover:bg-yellow-100 flex items-center justify-center text-xs border-none cursor-pointer" title="Edit"><i class="fas fa-pen"></i></button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Goals tab -->
        <div x-show="activeTab==='goals'" x-cloak class="space-y-3">
            <?php foreach($goals as $g):
                $st = $statusMap[$g['status']] ?? $statusMap['draft'];
                $pc = $priorityMap[$g['priority']] ?? 'bg-gray-100 text-gray-600';
                $fillColor = $g['progress'] >= 100 ? '#43A047' : ($g['progress'] >= 50 ? '#1A237E' : '#FFA726');
            ?>
            <div class="card p-4">
                <div class="flex flex-wrap items-start gap-3 mb-3">
                    <img src="<?= e(avatarUrl(null,$g['employee'])) ?>" class="w-9 h-9 rounded-xl object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 text-sm"><?= e($g['title']) ?></div>
                        <div class="text-xs text-gray-400 mt-0.5"><?= e($g['employee']) ?> · Due <?= formatDate($g['due']) ?></div>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold <?= $pc ?>"><?= ucfirst($g['priority']) ?> priority</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?= $st['bg'].' '.$st['text'] ?>">
                        <span class="w-1.5 h-1.5 rounded-full <?= $st['dot'] ?>"></span>
                        <?= ucwords(str_replace('-',' ',$g['status'])) ?>
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex-1 progress-bar">
                        <div class="progress-fill" style="width:<?= $g['progress'] ?>%;background:<?= $fillColor ?>;"></div>
                    </div>
                    <span class="text-sm font-bold text-gray-700 flex-shrink-0 w-10 text-right"><?= $g['progress'] ?>%</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<!-- New Review Modal -->
<div id="newReviewModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-display font-bold text-gray-900 text-xl">New Performance Review</h3>
            <button onclick="document.getElementById('newReviewModal').classList.add('hidden')" class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 border-none cursor-pointer"><i class="fas fa-times text-sm"></i></button>
        </div>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Employee</label>
                <select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                    <option>Select employee...</option>
                    <?php foreach($reviews as $r): ?><option><?= e($r['employee']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Review Type</label>
                <select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                    <option>Annual Review</option>
                    <option>Mid-Year Review</option>
                    <option>Probation Review</option>
                    <option>Project Review</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Period Start</label>
                    <input type="date" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Period End</label>
                    <input type="date" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-navy">
                </div>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button onclick="document.getElementById('newReviewModal').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 text-sm font-medium cursor-pointer">Cancel</button>
            <button class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold cursor-pointer border-none"
                    style="background:linear-gradient(135deg,#FFA726,#FB8C00)">Create Review</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    gsap.to('#sc-card', { opacity:1, y:0, stagger:.08, duration:.4, ease:'back.out(1.3)', delay:.1 });
    gsap.from('#reviewsList .card', { opacity:0, y:12, stagger:.06, duration:.4, ease:'power2.out', delay:.3 });
});
</script>
</body>
</html>