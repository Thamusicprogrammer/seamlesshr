<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatDate')) { function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }
$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];
$jobs = [
    ['id'=>1,'title'=>'Special Needs Educator','dept'=>'Special Education','type'=>'Full-time','openings'=>2,'applied'=>8,'status'=>'published','closing'=>'2025-05-31'],
    ['id'=>2,'title'=>'Physiotherapist','dept'=>'Therapy Services','type'=>'Full-time','openings'=>1,'applied'=>5,'status'=>'published','closing'=>'2025-06-15'],
    ['id'=>3,'title'=>'Community Outreach Officer','dept'=>'Community Outreach','type'=>'Contract','openings'=>1,'applied'=>12,'status'=>'published','closing'=>'2025-05-20'],
    ['id'=>4,'title'=>'Finance Manager','dept'=>'Finance','type'=>'Full-time','openings'=>1,'applied'=>0,'status'=>'draft','closing'=>'2025-07-01'],
];
$candidates = [
    ['id'=>1,'name'=>'Adaeze Nwofor','job'=>'Special Needs Educator','avatar'=>null,'stage'=>'interview','rating'=>4,'applied'=>'2025-04-18'],
    ['id'=>2,'name'=>'Kunle Adesanya','job'=>'Special Needs Educator','avatar'=>null,'stage'=>'screening','rating'=>3,'applied'=>'2025-04-20'],
    ['id'=>3,'name'=>'Blessing Okafor','job'=>'Physiotherapist','avatar'=>null,'stage'=>'applied','rating'=>null,'applied'=>'2025-04-22'],
    ['id'=>4,'name'=>'Mohammed Yusuf','job'=>'Community Outreach Officer','avatar'=>null,'stage'=>'offer','rating'=>5,'applied'=>'2025-04-10'],
    ['id'=>5,'name'=>'Ngozi Eze','job'=>'Special Needs Educator','avatar'=>null,'stage'=>'rejected','rating'=>2,'applied'=>'2025-04-15'],
];
$stageColors=['applied'=>['bg'=>'bg-gray-100','text'=>'text-gray-600'],'screening'=>['bg'=>'bg-blue-100','text'=>'text-blue-700'],'interview'=>['bg'=>'bg-purple-100','text'=>'text-purple-700'],'offer'=>['bg'=>'bg-yellow-100','text'=>'text-yellow-700'],'hired'=>['bg'=>'bg-green-100','text'=>'text-green-700'],'rejected'=>['bg'=>'bg-red-100','text'=>'text-red-700']];
$published=count(array_filter($jobs,fn($j)=>$j['status']==='published'));
$totalApplied=array_sum(array_column($jobs,'applied'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recruitment — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;}body{font-family:'DM Sans',sans-serif;background:#F0F2F8;color:#1F2937;}
.sidebar{width:260px;min-height:100vh;background:#1A237E;position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:50;transition:transform .3s;box-shadow:4px 0 24px rgba(26,35,126,.15);}
.main-content{margin-left:260px;min-height:100vh;}.nav-section-label{font-size:9px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:1rem 1.5rem .4rem;}
.nav-item{display:flex;align-items:center;gap:.75rem;padding:.65rem 1.5rem;color:rgba(255,255,255,.55);font-size:.875rem;font-weight:500;text-decoration:none;border-left:3px solid transparent;transition:all .2s;}
.nav-item:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(255,167,38,.5);}.nav-item.active{color:#FFA726;background:rgba(255,167,38,.1);border-left-color:#FFA726;}
.nav-icon{width:18px;text-align:center;font-size:.9rem;flex-shrink:0;}.nav-badge{margin-left:auto;font-size:10px;font-weight:700;padding:2px 7px;border-radius:100px;background:#FFA726;color:#1A237E;}
.topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.tab-btn{padding:.5rem 1.25rem;font-size:.875rem;font-weight:500;border-radius:10px;border:none;cursor:pointer;transition:all .2s;color:#6B7280;background:transparent;}
.tab-btn.active{background:#E8EAF6;color:#1A237E;font-weight:600;}
.pipeline-col{background:#F8F9FF;border-radius:16px;padding:1rem;min-width:155px;flex:1;}
.pipeline-card{background:#fff;border-radius:12px;padding:.875rem;border:1px solid #F3F4F6;margin-bottom:.75rem;cursor:pointer;transition:all .2s;}
.pipeline-card:hover{box-shadow:0 4px 12px rgba(0,0,0,.08);transform:translateY(-1px);}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false,activeTab:'jobs'}">
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#FFA726,#FB8C00);"><i class="fas fa-users-cog text-white text-lg"></i></div>
            <div><div class="font-display text-white font-bold text-base">CLSN HR</div><div style="font-size:10px;color:rgba(255,255,255,.35);">Platform v1.0</div></div>
        </div>
    </div>
    <nav style="flex:1;padding:1rem 0;overflow-y:auto;">
        <div class="nav-section-label">Main</div><a href="../dashboard.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Dashboard</a>
        <div class="nav-section-label">People</div>
        <a href="../employees/index.php" class="nav-item"><i class="fas fa-users nav-icon"></i> Employees</a>
        <a href="index.php" class="nav-item active"><i class="fas fa-user-plus nav-icon"></i> Recruitment <span class="nav-badge"><?= $published ?></span></a>
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <div class="nav-section-label">Finance</div><a href="../payroll/index.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
        <div class="nav-section-label">Performance</div><a href="../performance/index.php" class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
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
            <div><h1 class="font-display font-bold text-gray-900 text-lg">Recruitment</h1><p class="text-xs text-gray-400"><?= $published ?> open positions · <?= count($candidates) ?> candidates</p></div>
        </div>
        <button onclick="document.getElementById('newJobModal').classList.remove('hidden')" class="btn-primary"><i class="fas fa-plus"></i> Post Job</button>
    </header>
    <div class="p-6 space-y-5">
        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <?php $rs=[['label'=>'Open Positions','value'=>$published,'icon'=>'briefcase','bg'=>'#E8EAF6','color'=>'#3949AB'],['label'=>'Total Applicants','value'=>$totalApplied,'icon'=>'users','bg'=>'#E8F5E9','color'=>'#43A047'],['label'=>'Interviews','value'=>count(array_filter($candidates,fn($c)=>$c['stage']==='interview')),'icon'=>'comments','bg'=>'#F3E5F5','color'=>'#8E24AA'],['label'=>'Offers Made','value'=>count(array_filter($candidates,fn($c)=>$c['stage']==='offer')),'icon'=>'handshake','bg'=>'#FFF8EE','color'=>'#FB8C00']];
            foreach($rs as $s): ?>
            <div class="card p-4 flex items-center gap-3"><div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:<?= $s['bg'] ?>;"><i class="fas fa-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;"></i></div><div><div class="font-display font-bold text-xl text-gray-900"><?= $s['value'] ?></div><div class="text-xs text-gray-500"><?= $s['label'] ?></div></div></div>
            <?php endforeach; ?>
        </div>
        <!-- Tabs -->
        <div class="card p-3 flex gap-1">
            <button @click="activeTab='jobs'" :class="activeTab==='jobs'?'active':''" class="tab-btn"><i class="fas fa-briefcase mr-2"></i>Job Postings</button>
            <button @click="activeTab='pipeline'" :class="activeTab==='pipeline'?'active':''" class="tab-btn"><i class="fas fa-columns mr-2"></i>Pipeline</button>
            <button @click="activeTab='candidates'" :class="activeTab==='candidates'?'active':''" class="tab-btn"><i class="fas fa-users mr-2"></i>All Candidates</button>
        </div>
        <!-- Jobs -->
        <div x-show="activeTab==='jobs'" class="space-y-3">
            <?php foreach($jobs as $j): ?>
            <div class="card p-5 flex flex-wrap items-center gap-4 hover:shadow-md transition-all">
                <div class="flex-1 min-w-0"><div class="flex items-center gap-2 mb-1"><h3 class="font-bold text-gray-900"><?= e($j['title']) ?></h3><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold <?= $j['status']==='published'?'bg-green-100 text-green-700':'bg-gray-100 text-gray-600' ?>"><?= ucfirst($j['status']) ?></span></div>
                <div class="flex flex-wrap gap-3 text-xs text-gray-500"><span><i class="fas fa-sitemap mr-1"></i><?= e($j['dept']) ?></span><span><i class="fas fa-briefcase mr-1"></i><?= e($j['type']) ?></span><span><i class="fas fa-calendar mr-1"></i>Closes <?= formatDate($j['closing']) ?></span></div></div>
                <div class="flex items-center gap-5"><div class="text-center"><div class="font-bold text-gray-900 text-lg"><?= $j['applied'] ?></div><div class="text-xs text-gray-400">Applicants</div></div>
                <div class="text-center"><div class="font-bold text-lg" style="color:#1A237E;"><?= $j['openings'] ?></div><div class="text-xs text-gray-400">Openings</div></div>
                <div class="flex gap-1"><button class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center text-xs border-none cursor-pointer"><i class="fas fa-eye"></i></button><button class="w-8 h-8 rounded-xl bg-yellow-50 text-yellow-600 hover:bg-yellow-100 flex items-center justify-center text-xs border-none cursor-pointer"><i class="fas fa-pen"></i></button></div></div>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Pipeline -->
        <div x-show="activeTab==='pipeline'" x-cloak><div class="flex gap-3 overflow-x-auto pb-3">
            <?php foreach(['applied','screening','interview','offer','hired'] as $stage):
                $stageCands=array_filter($candidates,fn($c)=>$c['stage']===$stage);$sc=$stageColors[$stage]; ?>
            <div class="pipeline-col"><div class="flex items-center justify-between mb-3"><span class="text-xs font-bold uppercase tracking-wider text-gray-500"><?= ucfirst($stage) ?></span><span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold <?= $sc['bg'].' '.$sc['text'] ?>"><?= count($stageCands) ?></span></div>
            <?php foreach($stageCands as $c): ?>
            <div class="pipeline-card"><div class="flex items-center gap-2 mb-1"><img src="<?= e(avatarUrl($c['avatar'],$c['name'])) ?>" class="w-7 h-7 rounded-lg object-cover"><div class="font-semibold text-gray-800 text-xs truncate"><?= e($c['name']) ?></div></div><div class="text-xs text-gray-400 truncate"><?= e($c['job']) ?></div>
            <?php if($c['rating']): ?><div class="flex mt-1.5"><?php for($i=1;$i<=5;$i++): ?><i class="fas fa-star text-xs <?= $i<=$c['rating']?'text-yellow-400':'text-gray-200' ?>"></i><?php endfor; ?></div><?php endif; ?></div>
            <?php endforeach; ?>
            <?php if(!count($stageCands)): ?><div class="text-center py-4 text-xs text-gray-300">Empty</div><?php endif; ?></div>
            <?php endforeach; ?>
        </div></div>
        <!-- All Candidates -->
        <div x-show="activeTab==='candidates'" x-cloak><div class="card overflow-hidden"><div class="divide-y divide-gray-50">
            <?php foreach($candidates as $c):$sc=$stageColors[$c['stage']]; ?>
            <div class="flex items-center gap-4 px-5 py-4 hover:bg-gray-50 transition-colors">
                <img src="<?= e(avatarUrl($c['avatar'],$c['name'])) ?>" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                <div class="flex-1 min-w-0"><div class="font-semibold text-gray-900"><?= e($c['name']) ?></div><div class="text-xs text-gray-400"><?= e($c['job']) ?> · Applied <?= formatDate($c['applied']) ?></div></div>
                <?php if($c['rating']): ?><div class="flex"><?php for($i=1;$i<=5;$i++): ?><i class="fas fa-star text-xs <?= $i<=$c['rating']?'text-yellow-400':'text-gray-200' ?>"></i><?php endfor; ?></div><?php endif; ?>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?= $sc['bg'].' '.$sc['text'] ?>"><?= ucfirst($c['stage']) ?></span>
                <div class="flex gap-1"><button class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center text-xs border-none cursor-pointer"><i class="fas fa-eye"></i></button><button class="w-8 h-8 rounded-xl bg-green-50 text-green-600 hover:bg-green-100 flex items-center justify-center text-xs border-none cursor-pointer" title="Convert"><i class="fas fa-user-plus"></i></button></div>
            </div>
            <?php endforeach; ?></div></div></div>
    </div>
</div>
<!-- New Job Modal -->
<div id="newJobModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6">
        <div class="flex items-center justify-between mb-5"><h3 class="font-display font-bold text-gray-900 text-xl">Post New Job</h3><button onclick="document.getElementById('newJobModal').classList.add('hidden')" class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 border-none cursor-pointer"><i class="fas fa-times text-sm"></i></button></div>
        <div class="space-y-4">
            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Job Title</label><input type="text" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none" placeholder="e.g. Special Needs Educator"></div>
            <div class="grid grid-cols-2 gap-3"><div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Department</label><select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none"><option>Special Education</option><option>Therapy Services</option><option>Finance</option></select></div>
            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Type</label><select class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none"><option>Full-time</option><option>Contract</option></select></div></div>
            <div class="grid grid-cols-2 gap-3"><div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Openings</label><input type="number" min="1" value="1" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none"></div><div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Closing Date</label><input type="date" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none"></div></div>
        </div>
        <div class="flex gap-3 mt-6"><button onclick="document.getElementById('newJobModal').classList.add('hidden')" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 text-sm font-medium cursor-pointer">Cancel</button><button class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold cursor-pointer border-none" style="background:linear-gradient(135deg,#FFA726,#FB8C00)">Post Job</button></div>
    </div>
</div>
<script>document.addEventListener('DOMContentLoaded',()=>{gsap.from('.card',{opacity:0,y:12,stagger:.06,duration:.4,ease:'power2.out',delay:.1});});</script>
</body></html>