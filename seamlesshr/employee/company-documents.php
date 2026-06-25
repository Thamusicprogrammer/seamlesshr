<?php
// ============================================================
//  employee/company-documents.php — Company Documents Library
//  Candlelight Foundation HR Platform
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e'))          { function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_HTML5,'UTF-8');} }
if (!function_exists('avatarUrl'))  { function avatarUrl($p,$n=''){return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';} }
if (!function_exists('formatDate')) { function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }

$user = [
    'full_name'   => $_SESSION['full_name']  ?? 'Staff Member',
    'role_name'   => $_SESSION['role_name']  ?? 'Employee',
    'avatar'      => $_SESSION['avatar']     ?? null,
    'job_title'   => 'Teaching Assistant',
    'department'  => 'Special Education',
    'employee_no' => 'CLSN-2025-0006',
];

$search   = trim($_GET['search'] ?? '');
$category = $_GET['cat'] ?? 'all';

// ── Document library ──────────────────────────────────────────────────────────
$documents = [
    // HR Policies
    ['id'=>1,'title'=>'Employee Handbook 2025',            'category'=>'HR Policy',   'type'=>'pdf', 'size'=>'2.4 MB','updated'=>'2025-01-10','version'=>'v3.2','desc'=>'Complete guide to employment terms, benefits, conduct and procedures at CLSN.','required'=>true,'icon'=>'book','color'=>'#1E88E5','bg'=>'#E3F2FD'],
    ['id'=>2,'title'=>'Code of Conduct & Ethics Policy',   'category'=>'HR Policy',   'type'=>'pdf', 'size'=>'1.1 MB','updated'=>'2025-01-10','version'=>'v2.0','desc'=>'Standards of professional behaviour, ethics and integrity expected of all staff.','required'=>true,'icon'=>'balance-scale','color'=>'#1E88E5','bg'=>'#E3F2FD'],
    ['id'=>3,'title'=>'Leave & Absence Policy',            'category'=>'HR Policy',   'type'=>'pdf', 'size'=>'0.8 MB','updated'=>'2025-02-01','version'=>'v1.4','desc'=>'Full details on leave types, entitlements, application process and approval workflow.','required'=>false,'icon'=>'calendar-minus','color'=>'#1E88E5','bg'=>'#E3F2FD'],
    ['id'=>4,'title'=>'Disciplinary & Grievance Procedure','category'=>'HR Policy',   'type'=>'pdf', 'size'=>'1.3 MB','updated'=>'2024-11-15','version'=>'v2.1','desc'=>'Formal procedures for managing disciplinary matters and employee grievances.','required'=>false,'icon'=>'gavel','color'=>'#1E88E5','bg'=>'#E3F2FD'],
    ['id'=>5,'title'=>'Performance Management Policy',     'category'=>'HR Policy',   'type'=>'pdf', 'size'=>'0.9 MB','updated'=>'2025-01-10','version'=>'v1.3','desc'=>'Policy governing performance reviews, appraisal cycles and improvement plans.','required'=>false,'icon'=>'chart-line','color'=>'#1E88E5','bg'=>'#E3F2FD'],

    // Safeguarding
    ['id'=>6,'title'=>'Child Safeguarding Policy',         'category'=>'Safeguarding','type'=>'pdf', 'size'=>'1.8 MB','updated'=>'2025-01-05','version'=>'v4.0','desc'=>'Mandatory policy covering child protection responsibilities for all CLSN staff.','required'=>true,'icon'=>'shield-alt','color'=>'#E53935','bg'=>'#FFEBEE'],
    ['id'=>7,'title'=>'Safeguarding Reporting Procedure',  'category'=>'Safeguarding','type'=>'pdf', 'size'=>'0.6 MB','updated'=>'2025-01-05','version'=>'v3.1','desc'=>'Step-by-step guide to reporting safeguarding concerns — who to contact and when.','required'=>true,'icon'=>'exclamation-triangle','color'=>'#E53935','bg'=>'#FFEBEE'],
    ['id'=>8,'title'=>'Whistleblowing Policy',             'category'=>'Safeguarding','type'=>'pdf', 'size'=>'0.5 MB','updated'=>'2024-09-01','version'=>'v1.2','desc'=>'Policy and procedure for raising serious concerns about misconduct or wrongdoing.','required'=>false,'icon'=>'bullhorn','color'=>'#E53935','bg'=>'#FFEBEE'],

    // Finance & Payroll
    ['id'=>9,'title'=>'Payroll & Compensation Policy',     'category'=>'Finance',     'type'=>'pdf', 'size'=>'0.7 MB','updated'=>'2025-01-10','version'=>'v2.0','desc'=>'Explains salary structure, pay dates, allowances, deductions and payslip queries.','required'=>false,'icon'=>'money-bill-wave','color'=>'#43A047','bg'=>'#E8F5E9'],
    ['id'=>10,'title'=>'Expense Reimbursement Policy',     'category'=>'Finance',     'type'=>'pdf', 'size'=>'0.4 MB','updated'=>'2024-10-01','version'=>'v1.1','desc'=>'Guidelines for claiming work-related expenses including travel, materials and training.','required'=>false,'icon'=>'receipt','color'=>'#43A047','bg'=>'#E8F5E9'],

    // Operations
    ['id'=>11,'title'=>'Health & Safety Policy',           'category'=>'Operations',  'type'=>'pdf', 'size'=>'1.5 MB','updated'=>'2025-01-10','version'=>'v2.3','desc'=>'Workplace health and safety obligations, risk assessments and emergency procedures.','required'=>true,'icon'=>'hard-hat','color'=>'#FB8C00','bg'=>'#FFF8EE'],
    ['id'=>12,'title'=>'IT & Data Security Policy',        'category'=>'Operations',  'type'=>'pdf', 'size'=>'0.9 MB','updated'=>'2024-12-01','version'=>'v1.5','desc'=>'Rules on use of CLSN IT systems, data protection (NDPR), and password security.','required'=>false,'icon'=>'laptop-code','color'=>'#FB8C00','bg'=>'#FFF8EE'],
    ['id'=>13,'title'=>'Remote Working Policy',            'category'=>'Operations',  'type'=>'pdf', 'size'=>'0.5 MB','updated'=>'2024-08-15','version'=>'v1.0','desc'=>'Conditions and expectations for working remotely where applicable.','required'=>false,'icon'=>'home','color'=>'#FB8C00','bg'=>'#FFF8EE'],

    // Templates
    ['id'=>14,'title'=>'Leave Request Form',               'category'=>'Template',    'type'=>'docx','size'=>'0.1 MB','updated'=>'2025-01-10','version'=>'v1.0','desc'=>'Official form to submit a leave request manually if the portal is unavailable.','required'=>false,'icon'=>'file-word','color'=>'#8E24AA','bg'=>'#F3E5F5'],
    ['id'=>15,'title'=>'Expense Claim Form',               'category'=>'Template',    'type'=>'xlsx','size'=>'0.2 MB','updated'=>'2025-01-10','version'=>'v1.0','desc'=>'Spreadsheet template for submitting an expense reimbursement claim to Finance.','required'=>false,'icon'=>'file-excel','color'=>'#8E24AA','bg'=>'#F3E5F5'],
    ['id'=>16,'title'=>'Incident Report Form',             'category'=>'Template',    'type'=>'docx','size'=>'0.1 MB','updated'=>'2024-11-01','version'=>'v1.0','desc'=>'Form for reporting a workplace incident, near-miss or safeguarding concern.','required'=>false,'icon'=>'file-alt','color'=>'#8E24AA','bg'=>'#F3E5F5'],
];

// Filter
$filtered = array_filter($documents, function($d) use ($search, $category) {
    if ($category !== 'all' && $d['category'] !== $category) return false;
    if ($search && stripos($d['title'].' '.$d['desc'].' '.$d['category'], $search) === false) return false;
    return true;
});

$categories = array_unique(array_column($documents, 'category'));
$required   = array_filter($documents, fn($d) => $d['required']);
$typeIcons  = ['pdf'=>['icon'=>'file-pdf','color'=>'#E53935','bg'=>'#FFEBEE'],'docx'=>['icon'=>'file-word','color'=>'#1565C0','bg'=>'#E3F2FD'],'xlsx'=>['icon'=>'file-excel','color'=>'#2E7D32','bg'=>'#E8F5E9']];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Company Documents — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#F0F2F8;color:#1F2937;overflow-x:hidden;}
.sidebar{width:240px;min-height:100vh;background:#1A237E;position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:50;box-shadow:4px 0 24px rgba(26,35,126,.15);transition:transform .3s;}
.main-content{margin-left:240px;min-height:100vh;}
.nav-section-label{font-size:9px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:.875rem 1.25rem .35rem;}
.nav-item{display:flex;align-items:center;gap:.75rem;padding:.6rem 1.25rem;color:rgba(255,255,255,.55);font-size:.85rem;font-weight:500;text-decoration:none;border-left:3px solid transparent;transition:all .2s;}
.nav-item:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(255,167,38,.5);}
.nav-item.active{color:#FFA726;background:rgba(255,167,38,.1);border-left-color:#FFA726;}
.nav-icon{width:18px;text-align:center;font-size:.875rem;flex-shrink:0;}
.nav-sub{padding-left:2.5rem!important;font-size:.78rem!important;}
.topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 1.5rem;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);}
.anim{opacity:0;transform:translateY(16px);will-change:opacity,transform;}
.btn-ghost{display:inline-flex;align-items:center;gap:.5rem;padding:.45rem .875rem;background:transparent;color:#6B7280;font-size:.8rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-ghost:hover{background:#F3F4F6;}
.filter-input{background:#F9FAFB;border:1px solid #E5E7EB;border-radius:10px;padding:.5rem .875rem;font-size:.875rem;outline:none;font-family:'DM Sans',sans-serif;color:#374151;transition:all .2s;}
.filter-input:focus{border-color:#3949AB;box-shadow:0 0 0 3px rgba(57,73,171,.08);background:#fff;}
.cat-pill{padding:.4rem 1rem;border-radius:100px;font-size:.78rem;font-weight:600;border:1.5px solid #E5E7EB;cursor:pointer;transition:all .2s;white-space:nowrap;background:#fff;color:#6B7280;}
.cat-pill:hover{border-color:#9FA8DA;color:#1A237E;}
.cat-pill.active{background:#1A237E;border-color:#1A237E;color:#FFA726;}
.doc-card{background:#fff;border-radius:16px;border:1px solid #F3F4F6;padding:1.25rem;transition:all .25s;position:relative;overflow:hidden;cursor:pointer;}
.doc-card::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:transparent;transition:background .25s;}
.doc-card:hover{border-color:#E8EAF6;box-shadow:0 6px 24px rgba(0,0,0,.07);transform:translateY(-2px);}
.doc-card:hover::before{background:#1A237E;}
.doc-card.required-doc{border-color:#FEE2E2;}
.doc-card.required-doc::before{background:#E53935;}
.required-badge{display:inline-flex;align-items:center;gap:.3rem;font-size:.62rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:.2rem .6rem;border-radius:100px;background:#FFEBEE;color:#C62828;}
.type-chip{display:inline-flex;align-items:center;gap:.3rem;font-size:.65rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:.2rem .6rem;border-radius:100px;}
::-webkit-scrollbar{width:4px;}
::-webkit-scrollbar-thumb{background:#D1D5DB;border-radius:2px;}
@media(max-width:1024px){.sidebar{transform:translateX(-240px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false}">

<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.25rem 1.25rem .875rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#FFA726,#FB8C00);"><i class="fas fa-users-cog text-white text-sm"></i></div>
            <div><div class="font-display text-white font-bold text-sm">CLSN HR</div><div style="font-size:9px;color:rgba(255,255,255,.35);">Employee Portal</div></div>
        </div>
    </div>
    <div style="padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>" class="w-10 h-10 rounded-2xl object-cover flex-shrink-0" style="border:2px solid rgba(255,167,38,.4);">
            <div class="min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['job_title']) ?></div>
                <div style="font-size:10px;color:rgba(255,167,38,.6);"><?= e($user['employee_no']) ?></div>
            </div>
        </div>
    </div>
    <nav style="flex:1;padding:.75rem 0;overflow-y:auto;">
        <div class="nav-section-label">My Portal</div>
        <a href="index.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Overview</a>
        <a href="index.php?tab=payslips" class="nav-item"><i class="fas fa-file-invoice nav-icon"></i> Payslips</a>
        <a href="index.php?tab=leave" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <a href="index.php?tab=attendance" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <div class="nav-section-label">Performance</div>
        <a href="performance.php" class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
        <a href="performance-objectives.php" class="nav-item nav-sub"><i class="fas fa-bullseye nav-icon" style="font-size:.7rem;"></i> Objectives</a>
        <a href="performance-appraisal.php" class="nav-item nav-sub"><i class="fas fa-clipboard-check nav-icon" style="font-size:.7rem;"></i> Self-Appraisal</a>
        <a href="performance-reviews.php" class="nav-item nav-sub"><i class="fas fa-star nav-icon" style="font-size:.7rem;"></i> Reviews</a>
        <a href="performance-evaluations.php" class="nav-item nav-sub"><i class="fas fa-comments nav-icon" style="font-size:.7rem;"></i> Evaluations</a>
        <a href="performance-achievements.php" class="nav-item nav-sub"><i class="fas fa-trophy nav-icon" style="font-size:.7rem;"></i> Achievements</a>
        <a href="performance-pip.php" class="nav-item nav-sub"><i class="fas fa-road nav-icon" style="font-size:.7rem;"></i> Improvement Plan</a>
        <div class="nav-section-label">Company</div>
        <a href="company-documents.php" class="nav-item active"><i class="fas fa-folder-open nav-icon"></i> Documents</a>
        <a href="company-organogram.php" class="nav-item nav-sub"><i class="fas fa-sitemap nav-icon" style="font-size:.7rem;"></i> Organogram</a>
        <div class="nav-section-label">Account</div>
        <a href="index.php?tab=profile" class="nav-item"><i class="fas fa-user nav-icon"></i> My Profile</a>
        <a href="index.php?tab=notifications" class="nav-item"><i class="fas fa-bell nav-icon"></i> Notifications</a>
    </nav>
    <div style="padding:.875rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);">
        <a href="../auth/logout.php" class="flex items-center gap-2.5 text-white/40 hover:text-white/80 transition-colors text-sm font-medium"><i class="fas fa-right-from-bracket text-sm"></i> Sign Out</a>
    </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main-content">
    <header class="topbar">
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen=!sidebarOpen" class="text-gray-500 hover:text-navy lg:hidden"><i class="fas fa-bars text-lg"></i></button>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="index.php" class="hover:text-navy transition-colors">Portal</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-semibold">Company Documents</span>
            </div>
        </div>
        <span class="text-xs text-gray-400"><?= date('d M Y') ?></span>
    </header>

    <div class="p-5 space-y-5">

        <!-- Header banner -->
        <div class="anim rounded-2xl p-5 relative overflow-hidden" style="background:linear-gradient(135deg,#1A237E,#283593);">
            <div class="absolute top-0 right-0 w-48 h-48 rounded-full opacity-10" style="background:radial-gradient(#FFA726,transparent);transform:translate(30%,-30%)"></div>
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div style="font-size:.62rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,167,38,.8);">Company Resources</div>
                    <h2 class="font-display text-white font-bold text-2xl mt-0.5">Document Library</h2>
                    <p class="text-white/60 text-xs mt-1"><?= count($documents) ?> documents · <?= count($required) ?> require your acknowledgement</p>
                </div>
                <div class="flex gap-4">
                    <?php
                    $byType = array_count_values(array_column($documents,'type'));
                    foreach($byType as $t=>$c):
                        $ti = $typeIcons[$t] ?? ['icon'=>'file','color'=>'#6B7280','bg'=>'#F3F4F6'];
                    ?>
                    <div class="text-center">
                        <div class="font-display font-bold text-white text-xl leading-none"><?= $c ?></div>
                        <div class="text-white/40 text-xs mt-0.5 uppercase"><?= strtoupper($t) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Required reading alert -->
        <?php $unread = array_filter($required, fn($d) => true /* replace with DB check */); ?>
        <?php if(!empty($unread)): ?>
        <div class="anim p-4 rounded-2xl flex items-start gap-3" style="background:#FFF8EE;border:1px solid #FFE0B2;">
            <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                <i class="fas fa-exclamation-circle text-orange-600"></i>
            </div>
            <div>
                <p class="font-semibold text-orange-900 text-sm"><?= count($unread) ?> documents require your acknowledgement</p>
                <p class="text-xs text-orange-700 mt-0.5">Please read and acknowledge the highlighted documents marked <span class="font-bold">REQUIRED</span> below.</p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="anim flex flex-wrap items-center gap-3">
            <!-- Search -->
            <form method="GET" class="relative flex-1 min-w-48">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="<?= e($search) ?>"
                       placeholder="Search documents…"
                       class="filter-input w-full pl-8"
                       onchange="this.form.submit()">
                <?php if($category!=='all'): ?><input type="hidden" name="cat" value="<?= e($category) ?>"><?php endif; ?>
            </form>

            <!-- Category pills -->
            <div class="flex flex-wrap gap-2">
                <a href="?<?= $search?"search=".urlencode($search)."&":'' ?>cat=all"
                   class="cat-pill <?= $category==='all'?'active':'' ?>">All</a>
                <?php foreach($categories as $cat): ?>
                <a href="?<?= $search?"search=".urlencode($search)."&":'' ?>cat=<?= urlencode($cat) ?>"
                   class="cat-pill <?= $category===$cat?'active':'' ?>"><?= e($cat) ?></a>
                <?php endforeach; ?>
            </div>

            <span class="text-xs text-gray-400 ml-auto"><?= count($filtered) ?> result<?= count($filtered)!=1?'s':'' ?></span>
        </div>

        <!-- Document grid -->
        <?php if(empty($filtered)): ?>
        <div class="card p-12 text-center text-gray-400 anim">
            <i class="fas fa-folder-open text-5xl mb-3 opacity-20"></i>
            <p class="font-medium">No documents found</p>
            <p class="text-sm mt-1">Try a different search or category filter</p>
        </div>
        <?php else: ?>

        <?php
        // Group by category for display
        $grouped = [];
        foreach($filtered as $doc) {
            $grouped[$doc['category']][] = $doc;
        }
        ?>

        <?php foreach($grouped as $catName => $docs): ?>
        <div class="anim">
            <!-- Category header -->
            <div class="flex items-center gap-3 mb-3">
                <span class="font-display font-bold text-gray-900"><?= e($catName) ?></span>
                <span class="text-xs font-semibold text-gray-400"><?= count($docs) ?> document<?= count($docs)!=1?'s':'' ?></span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                <?php foreach($docs as $doc):
                    $ti = $typeIcons[$doc['type']] ?? ['icon'=>'file','color'=>'#6B7280','bg'=>'#F3F4F6'];
                ?>
                <div class="doc-card <?= $doc['required']?'required-doc':'' ?>" x-data="{hovered:false}"
                     @mouseenter="hovered=true" @mouseleave="hovered=false">

                    <div class="flex items-start gap-3 mb-3">
                        <!-- Doc type icon -->
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background:<?= $doc['bg'] ?>;">
                            <i class="fas fa-<?= $doc['icon'] ?> text-lg" style="color:<?= $doc['color'] ?>;"></i>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-start gap-1.5 mb-0.5">
                                <?php if($doc['required']): ?>
                                <span class="required-badge"><i class="fas fa-asterisk" style="font-size:.5rem;"></i> Required</span>
                                <?php endif; ?>
                                <!-- File type chip -->
                                <span class="type-chip" style="background:<?= $ti['bg'] ?>;color:<?= $ti['color'] ?>;">
                                    <i class="fas fa-<?= $ti['icon'] ?>" style="font-size:.55rem;"></i>
                                    <?= strtoupper($doc['type']) ?>
                                </span>
                            </div>
                            <h4 class="font-semibold text-gray-900 text-sm leading-snug"><?= e($doc['title']) ?></h4>
                        </div>
                    </div>

                    <p class="text-xs text-gray-400 leading-relaxed mb-3"><?= e($doc['desc']) ?></p>

                    <!-- Meta -->
                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                        <span><i class="fas fa-code-branch mr-1"></i><?= e($doc['version']) ?></span>
                        <span><i class="fas fa-calendar mr-1"></i>Updated <?= formatDate($doc['updated']) ?></span>
                        <span><i class="fas fa-file mr-1"></i><?= $doc['size'] ?></span>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <button class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl text-xs font-semibold transition-all border-none cursor-pointer"
                                style="background:#E8EAF6;color:#1A237E;">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl text-xs font-semibold transition-all border-none cursor-pointer"
                                style="background:#F3F4F6;color:#374151;">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <?php if($doc['required']): ?>
                        <button class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl text-xs font-semibold transition-all border-none cursor-pointer"
                                style="background:#E8F5E9;color:#2E7D32;">
                            <i class="fas fa-check"></i> Acknowledge
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

<script>
(function(){
    function run(){
        gsap.to('.anim',{opacity:1,y:0,stagger:.06,duration:.45,ease:'power2.out',delay:.05,clearProps:'will-change'});
    }
    document.readyState==='loading'
        ?document.addEventListener('DOMContentLoaded',()=>requestAnimationFrame(()=>requestAnimationFrame(run)))
        :requestAnimationFrame(()=>requestAnimationFrame(run));
})();
</script>
</body></html>