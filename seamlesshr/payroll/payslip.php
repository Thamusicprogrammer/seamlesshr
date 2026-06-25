<?php
// ============================================================
//  admin/payroll/payslip.php — View & Generate Payslips
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }
if (!function_exists('formatCurrency')) { function formatCurrency($a,$s=true){return($s?'₦':'').number_format((float)$a,2);} }
if (!function_exists('formatDate')) { function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }

// Calculate PAYE
function calcPAYE($gross) {
    $annual = $gross * 12;
    $cra    = max(200000 + $annual * 0.20, $annual * 0.01);
    $taxable = max(0, $annual - $cra);
    $brackets = [[300000,.07],[300000,.11],[500000,.15],[500000,.19],[1600000,.21],[PHP_INT_MAX,.24]];
    $tax = 0;
    foreach($brackets as [$lim,$rate]) {
        if ($taxable <= 0) break;
        $chunk = min($taxable, $lim);
        $tax += $chunk * $rate;
        $taxable -= $chunk;
    }
    return $tax / 12;
}

$view = $_GET['view'] ?? 'list'; // list | detail
$empId = (int)($_GET['emp'] ?? 0);
$period = $_GET['period'] ?? date('F Y');

$employees = [
    ['id'=>1,'name'=>'Amaka Okonkwo',  'number'=>'CLSN-2025-0001','dept'=>'Special Education', 'job'=>'Lead Teacher',         'avatar'=>null,'basic'=>350000,'bank'=>'Zenith Bank','account'=>'****5678'],
    ['id'=>2,'name'=>'Bayo Nwosu',     'number'=>'CLSN-2025-0002','dept'=>'Therapy Services',  'job'=>'Speech Therapist',     'avatar'=>null,'basic'=>420000,'bank'=>'GTBank',     'account'=>'****2345'],
    ['id'=>3,'name'=>'Chioma Ibe',     'number'=>'CLSN-2025-0003','dept'=>'Administration',    'job'=>'Office Manager',       'avatar'=>null,'basic'=>280000,'bank'=>'Access Bank', 'account'=>'****8901'],
    ['id'=>4,'name'=>'David Adeleke',  'number'=>'CLSN-2025-0004','dept'=>'Finance',           'job'=>'Accountant',           'avatar'=>null,'basic'=>380000,'bank'=>'UBA',         'account'=>'****3456'],
    ['id'=>5,'name'=>'Fatima Kabiru',  'number'=>'CLSN-2025-0005','dept'=>'Special Education', 'job'=>'Teaching Assistant',   'avatar'=>null,'basic'=>220000,'bank'=>'First Bank',  'account'=>'****7890'],
    ['id'=>6,'name'=>'Grace Nnamdi',   'number'=>'CLSN-2025-0006','dept'=>'Community Outreach','job'=>'Outreach Coordinator', 'avatar'=>null,'basic'=>260000,'bank'=>'Zenith Bank', 'account'=>'****1234'],
    ['id'=>7,'name'=>'Hassan Musa',    'number'=>'CLSN-2025-0007','dept'=>'ICT',               'job'=>'IT Support Officer',   'avatar'=>null,'basic'=>310000,'bank'=>'GTBank',     'account'=>'****5678'],
    ['id'=>8,'name'=>'Ifeoma Okeke',   'number'=>'CLSN-2025-0008','dept'=>'Human Resources',   'job'=>'HR Assistant',         'avatar'=>null,'basic'=>240000,'bank'=>'Access Bank', 'account'=>'****9012'],
];

// Build payroll details for each
$payslips = [];
foreach($employees as $emp) {
    $housing   = $emp['basic'] * 0.20;
    $transport = 30000;
    $medical   = 20000;
    $gross     = $emp['basic'] + $housing + $transport + $medical;
    $paye      = calcPAYE($gross);
    $pension   = $gross * 0.08;
    $net       = $gross - $paye - $pension;
    $payslips[] = array_merge($emp, compact('housing','transport','medical','gross','paye','pension','net'));
}

$selectedPayslip = null;
if ($view === 'detail' && $empId) {
    foreach($payslips as $ps) {
        if ($ps['id'] === $empId) { $selectedPayslip = $ps; break; }
    }
}

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];
$periods = ['May 2025','April 2025','March 2025','February 2025','January 2025'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payslips — <?= e(APP_NAME) ?></title>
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
.btn-secondary:hover{background:#E5E7EB;}
/* Payslip document styling */
.payslip-doc{background:#fff;border-radius:16px;border:1px solid #E5E7EB;max-width:680px;margin:0 auto;overflow:hidden;}
.payslip-header{background:linear-gradient(135deg,#1A237E,#3949AB);padding:2rem;color:#fff;position:relative;overflow:hidden;}
.payslip-body{padding:1.5rem 2rem;}
.ps-row{display:flex;justify-content:space-between;align-items:center;padding:.625rem 0;border-bottom:1px solid #F9FAFB;font-size:.875rem;}
.ps-row:last-child{border-bottom:none;}
.ps-label{color:#6B7280;}
.ps-value{font-weight:600;color:#111827;}
.ps-deduct{color:#DC2626;}
.ps-total{background:#F0F7FF;border-radius:12px;padding:1rem 1.25rem;margin-top:1rem;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
@media print{
    .sidebar,.topbar,.no-print{display:none!important;}
    .main-content{margin-left:0!important;}
    .payslip-doc{box-shadow:none;border:1px solid #ddd;}
    body{background:#fff;}
}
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
        <div class="nav-section-label">Finance</div>
        <a href="index.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
        <a href="run.php" class="nav-item"><i class="fas fa-play nav-icon"></i> Run Payroll</a>
        <a href="payslip.php" class="nav-item active"><i class="fas fa-file-invoice nav-icon"></i> Payslips</a>
        <div class="nav-section-label">People</div>
        <a href="../employees/index.php" class="nav-item"><i class="fas fa-users nav-icon"></i> Employees</a>
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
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
            <?php if($view === 'detail' && $selectedPayslip): ?>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="payslip.php" class="hover:text-navy">Payslips</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-semibold"><?= e($selectedPayslip['name']) ?></span>
            </div>
            <?php else: ?>
            <div><h1 class="font-display font-bold text-gray-900 text-lg">Payslips</h1><p class="text-xs text-gray-400"><?= e($period) ?></p></div>
            <?php endif; ?>
        </div>
        <div class="flex gap-2 no-print">
            <?php if($view === 'detail'): ?>
            <button onclick="window.print()" class="btn-secondary"><i class="fas fa-print"></i> Print</button>
            <button onclick="downloadPayslip()" class="btn-primary"><i class="fas fa-download"></i> Download PDF</button>
            <?php else: ?>
            <select onchange="window.location='?period='+this.value" class="border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none bg-gray-50">
                <?php foreach($periods as $p): ?>
                <option value="<?= e($p) ?>" <?= $period===$p?'selected':'' ?>><?= e($p) ?></option>
                <?php endforeach; ?>
            </select>
            <button onclick="sendAllPayslips()" class="btn-primary"><i class="fas fa-paper-plane"></i> Send All</button>
            <?php endif; ?>
        </div>
    </header>

    <div class="p-6">

    <?php if($view === 'detail' && $selectedPayslip):
        $ps = $selectedPayslip; ?>

        <!-- PAYSLIP DOCUMENT -->
        <div class="payslip-doc" id="payslipDoc">

            <!-- Header -->
            <div class="payslip-header">
                <div class="absolute top-0 right-0 w-48 h-48 rounded-full opacity-10" style="background:radial-gradient(#FFA726,transparent);transform:translate(30%,-30%)"></div>
                <div class="relative z-10 flex items-start justify-between">
                    <div>
                        <div style="font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,167,38,.8);">Pay Slip</div>
                        <h2 class="font-display text-2xl font-bold text-white mt-1">Candlelight Foundation</h2>
                        <p class="text-white/60 text-sm mt-0.5">For Children With Special Needs</p>
                    </div>
                    <div class="text-right">
                        <div class="text-white/50 text-xs">Period</div>
                        <div class="font-display font-bold text-white text-lg"><?= e($period) ?></div>
                        <div class="text-white/50 text-xs mt-2">Pay Date</div>
                        <div class="font-semibold text-white text-sm">25 <?= e($period) ?></div>
                    </div>
                </div>
                <!-- Employee info -->
                <div class="relative z-10 mt-5 pt-5 border-t border-white/15 flex items-center gap-4">
                    <img src="<?= e(avatarUrl($ps['avatar'],$ps['name'])) ?>" class="w-12 h-12 rounded-xl object-cover border-2 border-white/20">
                    <div>
                        <div class="font-bold text-white text-lg"><?= e($ps['name']) ?></div>
                        <div class="text-white/60 text-sm"><?= e($ps['job']) ?> · <?= e($ps['dept']) ?></div>
                        <div class="text-white/40 text-xs mt-0.5"><?= e($ps['number']) ?></div>
                    </div>
                    <div class="ml-auto text-right">
                        <div class="text-white/50 text-xs">Bank</div>
                        <div class="font-semibold text-white text-sm"><?= e($ps['bank']) ?></div>
                        <div class="text-white/50 text-xs"><?= e($ps['account']) ?></div>
                    </div>
                </div>
            </div>

            <div class="payslip-body">
                <!-- Earnings -->
                <div class="mb-5">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Earnings</div>
                    <div class="ps-row"><span class="ps-label">Basic Salary</span><span class="ps-value"><?= formatCurrency($ps['basic']) ?></span></div>
                    <div class="ps-row"><span class="ps-label">Housing Allowance (20%)</span><span class="ps-value"><?= formatCurrency($ps['housing']) ?></span></div>
                    <div class="ps-row"><span class="ps-label">Transport Allowance</span><span class="ps-value"><?= formatCurrency($ps['transport']) ?></span></div>
                    <div class="ps-row"><span class="ps-label">Medical Allowance</span><span class="ps-value"><?= formatCurrency($ps['medical']) ?></span></div>
                    <div class="ps-row" style="border-top:2px solid #E8EAF6;margin-top:.5rem;padding-top:.875rem;">
                        <span class="font-bold text-gray-800">Gross Pay</span>
                        <span class="font-bold text-gray-900 text-lg"><?= formatCurrency($ps['gross']) ?></span>
                    </div>
                </div>

                <!-- Deductions -->
                <div class="mb-5">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Deductions</div>
                    <div class="ps-row">
                        <span class="ps-label">PAYE Tax</span>
                        <span class="ps-deduct">- <?= formatCurrency($ps['paye']) ?></span>
                    </div>
                    <div class="ps-row">
                        <span class="ps-label">Pension Contribution (8%)</span>
                        <span class="ps-deduct">- <?= formatCurrency($ps['pension']) ?></span>
                    </div>
                    <div class="ps-row" style="border-top:2px solid #E8EAF6;margin-top:.5rem;padding-top:.875rem;">
                        <span class="font-bold text-gray-800">Total Deductions</span>
                        <span class="font-bold text-red-600"><?= formatCurrency($ps['paye'] + $ps['pension']) ?></span>
                    </div>
                </div>

                <!-- Net pay -->
                <div class="ps-total flex items-center justify-between">
                    <div>
                        <div class="text-sm font-bold text-navy uppercase tracking-wide">Net Pay</div>
                        <div class="text-xs text-gray-400 mt-0.5">Amount credited to bank account</div>
                    </div>
                    <div class="font-display text-3xl font-bold" style="color:#1A237E;"><?= formatCurrency($ps['net']) ?></div>
                </div>

                <!-- Footer -->
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                    <span>Generated by CLSN HR Platform · <?= date('d M Y H:i') ?></span>
                    <span class="flex items-center gap-1.5"><i class="fas fa-shield-alt text-green-500"></i> Verified payroll document</span>
                </div>
            </div>
        </div>

    <?php else: ?>

        <!-- PAYSLIP LIST -->
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-display font-bold text-gray-900">Payslips — <?= e($period) ?></h3>
                    <p class="text-xs text-gray-400 mt-0.5"><?= count($payslips) ?> employees</p>
                </div>
            </div>
            <div class="divide-y divide-gray-50">
                <?php foreach($payslips as $ps): ?>
                <div class="flex items-center gap-4 px-5 py-4 hover:bg-gray-50 transition-colors">
                    <img src="<?= e(avatarUrl($ps['avatar'],$ps['name'])) ?>" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-800"><?= e($ps['name']) ?></div>
                        <div class="text-xs text-gray-400"><?= e($ps['number']) ?> · <?= e($ps['dept']) ?></div>
                    </div>
                    <div class="hidden md:block text-right">
                        <div class="text-xs text-gray-400">Gross</div>
                        <div class="font-semibold text-gray-700"><?= formatCurrency($ps['gross']) ?></div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-gray-400">Net Pay</div>
                        <div class="font-bold text-navy"><?= formatCurrency($ps['net']) ?></div>
                    </div>
                    <div class="flex gap-2">
                        <a href="?view=detail&emp=<?= $ps['id'] ?>&period=<?= urlencode($period) ?>"
                           class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center text-xs transition-colors" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button onclick="downloadSingle(<?= $ps['id'] ?>)"
                                class="w-8 h-8 rounded-xl bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center text-xs transition-colors border-none cursor-pointer" title="Download PDF">
                            <i class="fas fa-file-pdf"></i>
                        </button>
                        <button onclick="sendPayslip(<?= $ps['id'] ?>,'<?= e($ps['name']) ?>')"
                                class="w-8 h-8 rounded-xl bg-green-50 text-green-600 hover:bg-green-100 flex items-center justify-center text-xs transition-colors border-none cursor-pointer" title="Send email">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php endif; ?>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    gsap.from('.card, .payslip-doc', { opacity:0, y:20, duration:.5, ease:'power2.out', delay:.1 });
});
function downloadPayslip() { alert('PDF generation requires dompdf/tcpdf — available once DB and backend are connected.'); }
function downloadSingle(id) { alert('Download payslip for employee #' + id + ' (available once DB connected).'); }
function sendPayslip(id, name) {
    if(confirm('Send payslip to ' + name + ' via email?')) alert('Email queued for ' + name + ' (available once SMTP configured).');
}
function sendAllPayslips() {
    if(confirm('Send payslips to all ' + <?= count($payslips) ?> + ' employees?')) alert('All payslips queued (available once SMTP configured).');
}
</script>
</body>
</html>