<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
require_once '_perf_shared.php';
if (!function_exists('e'))         { function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_HTML5,'UTF-8');} }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n=''){return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';} }
if (!function_exists('formatDate')){ function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }
$user = perfUser();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $_SESSION['perf_flash'] = 'Achievement logged to your profile.';
    header('Location: performance-achievements.php'); exit;
}
$achievements=[
    ['title'=>'Safeguarding Excellence Award','type'=>'Award','date'=>'2025-04-15','by'=>'Candlelight Foundation','desc'=>'Recognised for outstanding commitment to safeguarding and creating a safe learning environment.','icon'=>'trophy','color'=>'#FFA726','bg'=>'#FFF8EE'],
    ['title'=>'CPD Workshop — Autism Spectrum Disorders','type'=>'Certificate','date'=>'2025-03-12','by'=>'NASET','desc'=>'Completed 2-day intensive ASD interventions workshop with distinction (94%).','icon'=>'certificate','color'=>'#1E88E5','bg'=>'#E3F2FD'],
    ['title'=>'Zero Absent Days — Q1 2025','type'=>'Commendation','date'=>'2025-03-31','by'=>'HR Department','desc'=>'Recognised for perfect attendance throughout Q1 2025.','icon'=>'star','color'=>'#43A047','bg'=>'#E8F5E9'],
];
$typeBadge=['Award'=>'bg-yellow-100 text-yellow-700','Certificate'=>'bg-blue-100 text-blue-700','Commendation'=>'bg-green-100 text-green-700','Training Completion'=>'bg-purple-100 text-purple-700','Recognition'=>'bg-pink-100 text-pink-700'];
echo perfHead('Achievements');
?>
<body x-data="{showForm:false}">
<?= perfSidebar('achievements',$user) ?>
<div class="main-content">
<?= perfTopbar('Performance','Exceptional Achievements') ?>
<div class="p-5 space-y-4">
<?= perfFlash() ?>
<div class="flex items-center justify-between flex-wrap gap-3">
    <div>
        <h2 class="font-display font-bold text-gray-900 text-2xl">Exceptional Achievements</h2>
        <p class="text-sm text-gray-400">Awards, certificates and commendations on your record</p>
    </div>
    <button @click="showForm=!showForm" class="btn-primary text-sm">
        <i class="fas fa-plus"></i><span x-text="showForm?'Cancel':'Log Achievement'"></span>
    </button>
</div>
<!-- Form -->
<div x-show="showForm" x-cloak class="card p-5 anim" style="border-left:4px solid #FFA726;">
    <h4 class="font-semibold text-gray-900 mb-4">Log New Achievement</h4>
    <form method="POST" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Achievement Title *</label><input type="text" name="title" class="form-input" placeholder="e.g. Employee of the Month" required></div>
            <div><label class="form-label">Type</label>
                <select name="type" class="form-input">
                    <?php foreach(['Award','Certificate','Commendation','Training Completion','Recognition'] as $t): ?>
                    <option><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div><label class="form-label">Awarded By</label><input type="text" name="by" class="form-input" placeholder="e.g. Candlelight Foundation"></div>
            <div><label class="form-label">Date</label><input type="date" name="date" class="form-input" value="<?= date('Y-m-d') ?>"></div>
        </div>
        <div><label class="form-label">Description</label><textarea name="desc" class="form-input" rows="3" placeholder="Briefly describe what was achieved and why it was awarded..."></textarea></div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save</button>
            <button type="button" @click="showForm=false" class="btn-ghost">Cancel</button>
        </div>
    </form>
</div>
<!-- Achievement list -->
<?php foreach($achievements as $ach): $tc=$typeBadge[$ach['type']]??'bg-gray-100 text-gray-600'; ?>
<div class="card p-5 anim flex gap-4 items-start hover:shadow-md transition-all hover:-translate-y-0.5">
    <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:<?= $ach['bg'] ?>;">
        <i class="fas fa-<?= $ach['icon'] ?> text-2xl" style="color:<?= $ach['color'] ?>;"></i>
    </div>
    <div class="flex-1 min-w-0">
        <div class="flex flex-wrap items-start justify-between gap-2 mb-1">
            <h4 class="font-display font-bold text-gray-900 text-base leading-snug"><?= e($ach['title']) ?></h4>
            <span class="badge <?= $tc ?> flex-shrink-0"><?= e($ach['type']) ?></span>
        </div>
        <p class="text-xs text-gray-500 leading-relaxed mb-2"><?= e($ach['desc']) ?></p>
        <div class="flex flex-wrap gap-3 text-xs text-gray-400">
            <span><i class="fas fa-building mr-1"></i><?= e($ach['by']) ?></span>
            <span><i class="fas fa-calendar mr-1"></i><?= formatDate($ach['date']) ?></span>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div></div>
<?= perfGsap() ?>
