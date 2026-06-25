<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatCurrency')) { function formatCurrency($a,$s=true){return($s?'₦':'').number_format((float)$a,2);} }
$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports — Candlelight HR</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script>tailwind.config={theme:{extend:{colors:{gold:{DEFAULT:'#FFA726'},navy:{DEFAULT:'#1A237E',light:'#3949AB',xlight:'#E8EAF6'}},fontFamily:{display:['"Playfair Display"','serif']}}}}</script>
<style>
*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#F0F2F8;color:#1F2937;}
.sidebar{width:260px;min-height:100vh;background:#1A237E;position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:50;transition:transform .3s;box-shadow:4px 0 24px rgba(26,35,126,.15);}
.main-content{margin-left:260px;min-height:100vh;}
.nav-section-label{font-size:9px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:1rem 1.5rem .4rem;}
.nav-item{display:flex;align-items:center;gap:.75rem;padding:.65rem 1.5rem;color:rgba(255,255,255,.55);font-size:.875rem;font-weight:500;text-decoration:none;border-left:3px solid transparent;transition:all .2s;}
.nav-item:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(255,167,38,.5);}
.nav-item.active{color:#FFA726;background:rgba(255,167,38,.1);border-left-color:#FFA726;}
.nav-icon{width:18px;text-align:center;font-size:.9rem;flex-shrink:0;}
.topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#F3F4F6;color:#374151;font-size:.875rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false}">
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>
<aside class="sidebar" :class="{ 'open':sidebarOpen }">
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
        <a href="../recruitment/index.php" class="nav-item "><i class="fas fa-user-plus nav-icon"></i> Recruitment</a>
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <div class="nav-section-label">Finance</div>
        <a href="../payroll/index.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
        <div class="nav-section-label">Performance</div>
        <a href="../performance/index.php" class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
        <div class="nav-section-label">System</div>
        <a href="../reports/index.php" class="nav-item active"><i class="fas fa-file-alt nav-icon"></i> Reports</a>
        <a href="../settings/index.php" class="nav-item "><i class="fas fa-cog nav-icon"></i> Settings</a>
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
            <div><h1 class="font-display font-bold text-gray-900 text-lg">Reports</h1><p class="text-xs text-gray-400">Export HR data and analytics</p></div>
        </div>
    </header>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="reportCards">
            <?php
            $reports = [
                ['title'=>'Payroll Summary','desc'=>'Monthly payroll totals, deductions, and net pay by employee','icon'=>'money-bill-wave','color'=>'#1A237E','bg'=>'#E8EAF6'],
                ['title'=>'Employee Headcount','desc'=>'Total staff by department, type, and employment status','icon'=>'users','color'=>'#43A047','bg'=>'#E8F5E9'],
                ['title'=>'Attendance Report','desc'=>'Daily and monthly attendance, late arrivals, absences','icon'=>'clock','color'=>'#FB8C00','bg'=>'#FFF8EE'],
                ['title'=>'Leave Usage','desc'=>'Leave taken vs available balances per employee and type','icon'=>'calendar-minus','color'=>'#8E24AA','bg'=>'#F3E5F5'],
                ['title'=>'PAYE Tax Report','desc'=>'Monthly tax deductions for FIRS remittance','icon'=>'file-invoice','color'=>'#DC2626','bg'=>'#FEE2E2'],
                ['title'=>'Pension Report','desc'=>'Employee and employer pension contributions by month','icon'=>'shield-alt','color'=>'#1E88E5','bg'=>'#E3F2FD'],
                ['title'=>'Attrition Report','desc'=>'Staff turnover, terminations, and retention metrics','icon'=>'user-minus','color'=>'#E91E63','bg'=>'#FCE4EC'],
                ['title'=>'Performance Summary','desc'=>'Review completion rates and average ratings by department','icon'=>'chart-bar','color'=>'#00897B','bg'=>'#E0F7FA'],
                ['title'=>'Recruitment Pipeline','desc'=>'Applications, interview stages, hires, and rejections','icon'=>'user-plus','color'=>'#7B1FA2','bg'=>'#F3E5F5'],
            ];
            foreach($reports as $r): ?>
            <div class="card p-5 cursor-pointer hover:shadow-lg transition-all group" onclick="generateReport('<?= e($r['title']) ?>')">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:<?= $r['bg'] ?>;">
                        <i class="fas fa-<?= $r['icon'] ?> text-xl" style="color:<?= $r['color'] ?>;"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-900 group-hover:text-navy transition-colors"><?= e($r['title']) ?></h3>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed"><?= e($r['desc']) ?></p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="event.stopPropagation();generateReport('<?= e($r['title']) ?>','csv')" class="flex-1 py-2 rounded-xl text-xs font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 cursor-pointer"><i class="fas fa-download mr-1"></i>CSV</button>
                    <button onclick="event.stopPropagation();generateReport('<?= e($r['title']) ?>','pdf')" class="flex-1 py-2 rounded-xl text-xs font-semibold text-white cursor-pointer border-none" style="background:linear-gradient(135deg,#FFA726,#FB8C00)"><i class="fas fa-file-pdf mr-1"></i>PDF</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded',()=>{ gsap.from('#reportCards .card',{opacity:0,y:16,stagger:.06,duration:.4,ease:'power2.out',delay:.1}); });
function generateReport(name,fmt='csv') { alert(name + ' report will export as ' + fmt.toUpperCase() + ' once database is connected.'); }
</script>
</body></html>