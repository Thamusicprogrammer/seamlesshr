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
<title>Settings — Candlelight HR</title>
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
<body x-data="{sidebarOpen:false,activeTab:'general'}">
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>
<style>.tab-btn{padding:.5rem 1rem;font-size:.875rem;font-weight:500;border-radius:10px;border:none;cursor:pointer;transition:all .2s;color:#6B7280;background:transparent;}.tab-btn.active{background:#E8EAF6;color:#1A237E;font-weight:600;}.form-input{width:100%;border:1.5px solid #E5E7EB;border-radius:10px;padding:.625rem .875rem;font-size:.875rem;font-family:"DM Sans",sans-serif;outline:none;transition:all .2s;}.form-input:focus{border-color:#3949AB;box-shadow:0 0 0 3px rgba(57,73,171,.08);}.form-label{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.375rem;}</style>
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
        <a href="../reports/index.php" class="nav-item "><i class="fas fa-file-alt nav-icon"></i> Reports</a>
        <a href="../settings/index.php" class="nav-item active"><i class="fas fa-cog nav-icon"></i> Settings</a>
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
            <div><h1 class="font-display font-bold text-gray-900 text-lg">Settings</h1><p class="text-xs text-gray-400">System configuration</p></div>
        </div>
        <button class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
    </header>
    <div class="p-6 space-y-5">
        <div class="card p-3 flex gap-1 flex-wrap">
            <button @click="activeTab='general'" :class="activeTab==='general'?'active':''" class="tab-btn"><i class="fas fa-cog mr-2"></i>General</button>
            <button @click="activeTab='payroll'" :class="activeTab==='payroll'?'active':''" class="tab-btn"><i class="fas fa-money-bill-wave mr-2"></i>Payroll</button>
            <button @click="activeTab='users'" :class="activeTab==='users'?'active':''" class="tab-btn"><i class="fas fa-users mr-2"></i>Users</button>
            <button @click="activeTab='email'" :class="activeTab==='email'?'active':''" class="tab-btn"><i class="fas fa-envelope mr-2"></i>Email</button>
        </div>
        <!-- General -->
        <div x-show="activeTab==='general'">
            <div class="card p-6">
                <h3 class="font-display font-bold text-gray-900 mb-5">Organisation Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div><label class="form-label">Organisation Name</label><input type="text" class="form-input" value="Candlelight Foundation for Children with Special Needs"></div>
                    <div><label class="form-label">Short Name</label><input type="text" class="form-input" value="Candlelight Foundation"></div>
                    <div><label class="form-label">HR Email</label><input type="email" class="form-input" value="hr@candlelightspecialneeds.org"></div>
                    <div><label class="form-label">Website</label><input type="url" class="form-input" value="https://candlelightspecialneeds.org"></div>
                    <div><label class="form-label">Work Start Time</label><input type="time" class="form-input" value="08:00"></div>
                    <div><label class="form-label">Work End Time</label><input type="time" class="form-input" value="17:00"></div>
                    <div><label class="form-label">Late Grace Period (minutes)</label><input type="number" class="form-input" value="15"></div>
                    <div><label class="form-label">Timezone</label>
                        <select class="form-input"><option selected>Africa/Lagos (WAT +01:00)</option><option>UTC</option></select>
                    </div>
                </div>
            </div>
        </div>
        <!-- Payroll -->
        <div x-show="activeTab==='payroll'" x-cloak>
            <div class="card p-6">
                <h3 class="font-display font-bold text-gray-900 mb-5">Payroll Configuration</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div><label class="form-label">Payroll Day (day of month)</label><input type="number" class="form-input" value="25" min="1" max="31"></div>
                    <div><label class="form-label">Currency</label><select class="form-input"><option selected>NGN — Nigerian Naira (₦)</option><option>USD</option></select></div>
                    <div><label class="form-label">Employee Pension Rate (%)</label><input type="number" class="form-input" value="8" step="0.5"></div>
                    <div><label class="form-label">Employer Pension Rate (%)</label><input type="number" class="form-input" value="10" step="0.5"></div>
                    <div><label class="form-label">Overtime Rate Multiplier</label><input type="number" class="form-input" value="1.5" step="0.1"></div>
                    <div><label class="form-label">Tax Authority</label><input type="text" class="form-input" value="FIRS — Federal Inland Revenue Service"></div>
                </div>
                <div class="mt-5 p-4 rounded-xl bg-blue-50 border border-blue-100 text-sm text-blue-700">
                    <i class="fas fa-info-circle mr-2"></i>PAYE tax brackets are configured per the Finance Act. Contact your system administrator to update brackets when the law changes.
                </div>
            </div>
        </div>
        <!-- Users -->
        <div x-show="activeTab==='users'" x-cloak>
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <h3 class="font-display font-bold text-gray-900">System Users</h3>
                    <button class="btn-primary text-sm"><i class="fas fa-plus"></i> Add User</button>
                </div>
                <?php
                $sysUsers = [
                    ['name'=>'System Administrator','email'=>'admin@candlelightspecialneeds.org','role'=>'Super Admin','status'=>'active','last_login'=>'Today, 09:15'],
                    ['name'=>'HR Manager','email'=>'hr@candlelightspecialneeds.org','role'=>'HR Manager','status'=>'active','last_login'=>'Today, 08:50'],
                    ['name'=>'Team Manager','email'=>'manager@candlelightspecialneeds.org','role'=>'Manager','status'=>'active','last_login'=>'Yesterday'],
                    ['name'=>'Staff Member','email'=>'staff@candlelightspecialneeds.org','role'=>'Employee','status'=>'active','last_login'=>'2 days ago'],
                ];
                foreach($sysUsers as $u): ?>
                <div class="flex items-center gap-4 px-5 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors">
                    <img src="<?= e(avatarUrl(null,$u['name'])) ?>" class="w-9 h-9 rounded-xl object-cover">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 text-sm"><?= e($u['name']) ?></div>
                        <div class="text-xs text-gray-400"><?= e($u['email']) ?></div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700"><?= e($u['role']) ?></span>
                    <span class="text-xs text-gray-400 hidden md:block"><?= e($u['last_login']) ?></span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Active</span>
                    <div class="flex gap-1">
                        <button class="w-7 h-7 rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 flex items-center justify-center text-xs border-none cursor-pointer"><i class="fas fa-pen"></i></button>
                        <button class="w-7 h-7 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center text-xs border-none cursor-pointer"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- Email -->
        <div x-show="activeTab==='email'" x-cloak>
            <div class="card p-6">
                <h3 class="font-display font-bold text-gray-900 mb-5">Email / SMTP Configuration</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div><label class="form-label">SMTP Host</label><input type="text" class="form-input" placeholder="smtp.gmail.com"></div>
                    <div><label class="form-label">SMTP Port</label><input type="number" class="form-input" value="587"></div>
                    <div><label class="form-label">Username / Email</label><input type="email" class="form-input" placeholder="hr@candlelightspecialneeds.org"></div>
                    <div><label class="form-label">Password</label><input type="password" class="form-input" placeholder="App password"></div>
                    <div><label class="form-label">Encryption</label><select class="form-input"><option>TLS</option><option>SSL</option><option>None</option></select></div>
                    <div><label class="form-label">From Name</label><input type="text" class="form-input" value="Candlelight Foundation HR"></div>
                </div>
                <button onclick="alert('Test email sent to hr@candlelightspecialneeds.org (once SMTP is configured)')" class="mt-5 btn-secondary"><i class="fas fa-paper-plane"></i> Send Test Email</button>
            </div>
        </div>
    </div>
</div>
<script>document.addEventListener('DOMContentLoaded',()=>{ gsap.from('.card',{opacity:0,y:12,stagger:.06,duration:.4,ease:'power2.out',delay:.1}); });</script>
</body></html>