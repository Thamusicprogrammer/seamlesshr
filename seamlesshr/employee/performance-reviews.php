<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
require_once '_perf_shared.php';
if (!function_exists('e'))         { function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_HTML5,'UTF-8');} }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n=''){return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';} }
if (!function_exists('formatDate')){ function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }
$user = perfUser();
$reviews=[
    ['type'=>'Annual Review','period'=>'Jan–Dec 2024','status'=>'completed','rating'=>4.2,'reviewer'=>'Amaka Okonkwo','date'=>'2025-01-20',
     'ratings'=>['Job Knowledge'=>4,'Quality of Work'=>4,'Initiative'=>4,'Teamwork'=>5,'Communication'=>4,'Attendance'=>4],
     'strengths'=>'Demonstrates excellent empathy and patience with students. Consistently submits documentation on time.',
     'development'=>'Seek more opportunities to lead group activities. Improve engagement techniques for non-verbal students.',
     'comments'=>'Strong commitment to the team and students throughout the year. Recommend for progression review in Q2.'],
    ['type'=>'Probation Review','period'=>'Apr–Jun 2024','status'=>'completed','rating'=>3.8,'reviewer'=>'Amaka Okonkwo','date'=>'2024-07-05',
     'ratings'=>['Job Knowledge'=>4,'Quality of Work'=>4,'Initiative'=>3,'Teamwork'=>4,'Communication'=>3,'Attendance'=>4],
     'strengths'=>'Quick learner, good rapport with students, reliable attendance.',
     'development'=>'Communication with parents could be improved. Take more initiative in classroom planning.',
     'comments'=>'Probation passed. Recommend continued employment. Review in 6 months.'],
];
echo perfHead('Performance Reviews');
?>
<body>
<?= perfSidebar('reviews',$user) ?>
<div class="main-content">
<?= perfTopbar('Performance','Performance Reviews') ?>
<div class="p-5 space-y-4">
<?= perfFlash() ?>
<div class="flex items-center justify-between flex-wrap gap-3">
    <div>
        <h2 class="font-display font-bold text-gray-900 text-2xl">Performance Reviews</h2>
        <p class="text-sm text-gray-400"><?= count($reviews) ?> completed reviews</p>
    </div>
</div>
<?php foreach($reviews as $rev): ?>
<div class="anim rounded-2xl overflow-hidden border border-gray-100" x-data="{exp:false}" style="box-shadow:0 2px 12px rgba(0,0,0,.05);">
    <!-- Header -->
    <div class="p-5 relative" style="background:linear-gradient(135deg,#1A237E,#283593);">
        <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-10" style="background:radial-gradient(#FFA726,transparent);transform:translate(30%,-30%)"></div>
        <div class="relative z-10 flex flex-wrap items-start justify-between gap-4">
            <div>
                <div style="font-size:.6rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,167,38,.8);"><?= e($rev['type']) ?></div>
                <h3 class="font-display text-white font-bold text-xl mt-0.5"><?= e($rev['period']) ?></h3>
                <p class="text-white/60 text-xs mt-0.5">Reviewed by <?= e($rev['reviewer']) ?> · <?= formatDate($rev['date']) ?></p>
            </div>
            <div class="text-right">
                <div class="font-display font-bold text-3xl leading-none" style="color:#FFA726;"><?= $rev['rating'] ?></div>
                <div class="text-white/50 text-xs mt-0.5">out of 5.0</div>
                <div class="flex justify-end gap-0.5 mt-1"><?php for($i=1;$i<=5;$i++): ?><i class="fas fa-star star-i <?= $i<=round($rev['rating'])?'lit':'' ?>"></i><?php endfor; ?></div>
            </div>
        </div>
    </div>
    <!-- Body -->
    <div class="p-5 bg-white">
        <h4 class="font-semibold text-gray-800 text-sm mb-3">Rating Breakdown</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8">
            <?php foreach($rev['ratings'] as $c=>$r): ?>
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <span class="text-sm text-gray-600"><?= e($c) ?></span>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="rating-bar"><div class="rating-bar-fill" style="width:<?= ($r/5)*100 ?>%;"></div></div>
                    <span class="font-bold text-navy text-xs w-4"><?= $r ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button @click="exp=!exp" class="btn-ghost text-xs mt-4">
            <i :class="exp?'fas fa-chevron-up':'fas fa-chevron-down'"></i>
            <span x-text="exp?'Hide feedback':'View full feedback'"></span>
        </button>
        <div x-show="exp" x-cloak class="mt-4 space-y-3">
            <div class="p-4 rounded-xl bg-green-50 border border-green-100">
                <div class="text-xs font-bold text-green-700 uppercase tracking-wider mb-1.5"><i class="fas fa-thumbs-up mr-1"></i>Strengths</div>
                <p class="text-sm text-gray-700 leading-relaxed"><?= e($rev['strengths']) ?></p>
            </div>
            <div class="p-4 rounded-xl bg-blue-50 border border-blue-100">
                <div class="text-xs font-bold text-blue-700 uppercase tracking-wider mb-1.5"><i class="fas fa-arrow-up mr-1"></i>Areas for Development</div>
                <p class="text-sm text-gray-700 leading-relaxed"><?= e($rev['development']) ?></p>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <div class="text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5"><i class="fas fa-comment-alt mr-1"></i>Manager Comments</div>
                <p class="text-sm text-gray-700 leading-relaxed italic">"<?= e($rev['comments']) ?>"</p>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<!-- Upcoming -->
<div class="card p-5 anim flex items-center gap-4" style="border-left:4px solid #FFA726;">
    <div class="w-11 h-11 rounded-2xl bg-yellow-50 flex items-center justify-center flex-shrink-0"><i class="fas fa-calendar-alt text-yellow-600"></i></div>
    <div class="flex-1"><p class="font-semibold text-gray-900">Mid-Year Review — Q2 2025</p><p class="text-xs text-gray-400 mt-0.5">Scheduled July 2025 · Reviewer: <?= e($user['manager']) ?></p></div>
    <span class="badge bg-yellow-100 text-yellow-700">Upcoming</span>
</div>
</div></div>
<?= perfGsap() ?>
