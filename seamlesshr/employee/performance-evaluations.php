<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
require_once '_perf_shared.php';
if (!function_exists('e'))         { function e(mixed $v): string {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_HTML5,'UTF-8');} }
if (!function_exists('avatarUrl')) { function avatarUrl(?string $p, string $n=''): string {return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';} }
if (!function_exists('formatDate')){ function formatDate(?string $d, string $f='d M Y'): string {if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }
$user = perfUser();
$evals=[
    ['type'=>'360Â° Peer Feedback','from'=>'Amaka Okonkwo','role'=>'Lead Teacher','date'=>'2025-01-18',
     'ratings'=>['Collaboration'=>5,'Communication'=>4,'Reliability'=>5,'Problem-Solving'=>4,'Attitude'=>5],
     'comment'=>'Fatima is a pleasure to work with. Always willing to help and brings positive energy to the classroom.'],
    ['type'=>'360Â° Peer Feedback','from'=>'Hassan Musa','role'=>'IT Support Officer','date'=>'2025-01-19',
     'ratings'=>['Collaboration'=>4,'Communication'=>4,'Reliability'=>4,'Problem-Solving'=>3,'Attitude'=>5],
     'comment'=>'Very collaborative. Follows through on commitments consistently.'],
    ['type'=>'Competency Assessment','from'=>'HR Manager','role'=>'HR Manager','date'=>'2025-02-10',
     'ratings'=>['Core Competencies'=>4,'Role-Specific Skills'=>4,'Leadership Potential'=>3,'Values Alignment'=>5,'Growth Mindset'=>4],
     'comment'=>'Strong performer with clear alignment to CLSN values. Leadership potential to develop further.'],
];
echo perfHead('Evaluations');
?>
<body>
<?= perfSidebar('evaluations',$user) ?>
<div class="main-content">
<?= perfTopbar('Performance','Other Evaluations') ?>
<div class="p-5 space-y-4">
<?= perfFlash() ?>
<div>
    <h2 class="font-display font-bold text-gray-900 text-2xl">360Â° Evaluations & Assessments</h2>
    <p class="text-sm text-gray-400 mt-0.5">Feedback from peers, your manager, and competency assessments</p>
</div>
<?php foreach($evals as $ev): ?>
<div class="card p-5 anim" x-data="{exp:false}">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl(null,$ev['from'])) ?>" class="w-10 h-10 rounded-2xl object-cover flex-shrink-0">
            <div>
                <div class="font-semibold text-gray-900"><?= e($ev['from']) ?></div>
                <div class="text-xs text-gray-400"><?= e($ev['role']) ?> Â· <?= formatDate($ev['date']) ?></div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="badge bg-purple-100 text-purple-700"><?= e($ev['type']) ?></span>
            <button @click="exp=!exp" class="btn-ghost text-xs"><i :class="exp?'fas fa-chevron-up':'fas fa-chevron-down'"></i></button>
        </div>
    </div>
    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-x-8">
        <?php foreach($ev['ratings'] as $c=>$r): ?>
        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
            <span class="text-xs text-gray-600"><?= e($c) ?></span>
            <div class="flex items-center gap-2 flex-shrink-0">
                <div class="rating-bar"><div class="rating-bar-fill" style="width:<?= ($r/5)*100 ?>%;"></div></div>
                <div class="flex gap-0.5"><?php for($i=1;$i<=5;$i++): ?><i class="fas fa-star star-i <?= $i<=$r?'lit':'' ?>" style="font-size:.6rem;"></i><?php endfor; ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div x-show="exp" x-cloak class="mt-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
        <p class="text-sm text-gray-600 leading-relaxed italic">"<?= e($ev['comment']) ?>"</p>
    </div>
</div>
<?php endforeach; ?>
</div></div>
<?= perfGsap() ?>
