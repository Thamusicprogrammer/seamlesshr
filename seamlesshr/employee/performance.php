<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
require_once '_perf_shared.php';
if (!function_exists('e'))         { function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_HTML5,'UTF-8');} }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n=''){return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';} }
$user = perfUser();
$summary = ['q1_score'=>82,'avg_rating'=>4.2,'reviews'=>2,'achievements'=>3,'pip_active'=>false];
echo perfHead('My Performance');
?>
<body>
<?= perfSidebar('overview',$user) ?>
<div class="main-content">
<?= perfTopbar('Performance') ?>
<div class="p-5 space-y-5">
    <!-- Hero banner -->
    <div class="anim rounded-2xl p-6 relative overflow-hidden" style="background:linear-gradient(135deg,#1A237E,#283593);">
        <div class="absolute top-0 right-0 w-56 h-56 rounded-full opacity-10" style="background:radial-gradient(#FFA726,transparent);transform:translate(30%,-30%)"></div>
        <div class="relative z-10 flex flex-wrap items-center gap-6">
            <div class="relative w-28 h-28 flex-shrink-0">
                <svg width="112" height="112" viewBox="0 0 112 112" style="transform:rotate(-90deg)">
                    <circle cx="56" cy="56" r="46" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="8"/>
                    <circle cx="56" cy="56" r="46" fill="none" stroke="#FFA726" stroke-width="8"
                            stroke-linecap="round" stroke-dasharray="289"
                            stroke-dashoffset="<?= round(289*(1-$summary['q1_score']/100)) ?>"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="font-display font-bold text-white text-xl leading-none" id="scoreNum">0</span>
                    <span style="font-size:.58rem;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.06em;">Q1 Score</span>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <div style="font-size:.62rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,167,38,.8);">Performance Centre · <?= date('Y') ?></div>
                <h2 class="font-display text-white font-bold text-2xl mt-0.5"><?= e($user['full_name']) ?></h2>
                <p class="text-white/60 text-xs mt-0.5"><?= e($user['job_title']) ?> · <?= e($user['department']) ?></p>
                <div class="flex flex-wrap gap-2 mt-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-semibold bg-green-500/20 text-green-300"><span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>Q1 Complete</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-semibold bg-blue-400/20 text-blue-200"><span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>Q2 Active</span>
                </div>
            </div>
            <div class="flex gap-5 flex-shrink-0">
                <?php foreach([['Avg Rating',$summary['avg_rating'].'/5'],['Reviews',$summary['reviews']],['Awards',$summary['achievements']]] as [$l,$v]): ?>
                <div class="text-center"><div class="font-display font-bold text-white text-xl leading-none"><?= $v ?></div><div class="text-white/40 text-xs mt-0.5"><?= $l ?></div></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- Nav cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <?php $navCards=[
            ['performance-objectives.php','bullseye','#3949AB','#E8EAF6','Objectives','Set & track quarterly goals (Q1–Q4)','Q2 Active'],
            ['performance-appraisal.php','clipboard-check','#FB8C00','#FFF8EE','Self-Appraisal','Submit your quarterly self-assessment','Due Jun 30'],
            ['performance-reviews.php','star','#FFA726','#FFF8EE','Performance Reviews','Formal review history and ratings','2 completed'],
            ['performance-evaluations.php','comments','#8E24AA','#F3E5F5','Other Evaluations','360° peer & competency feedback','3 received'],
            ['performance-achievements.php','trophy','#43A047','#E8F5E9','Achievements','Awards, certificates, commendations','3 logged'],
            ['performance-pip.php','road','#9CA3AF','#F3F4F6','Improvement Plan','Structured development targets','None'],
        ];
        foreach($navCards as [$href,$icon,$color,$bg,$title,$desc,$badge]): ?>
        <a href="<?= $href ?>" class="anim card p-5 hover:shadow-lg transition-all hover:-translate-y-1 group">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center" style="background:<?= $bg ?>;"><i class="fas fa-<?= $icon ?> text-xl" style="color:<?= $color ?>;"></i></div>
                <span class="text-xs font-semibold px-2 py-1 rounded-lg" style="background:<?= $bg ?>;color:<?= $color ?>;"><?= $badge ?></span>
            </div>
            <h3 class="font-display font-bold text-gray-900 text-base group-hover:text-navy transition-colors"><?= $title ?></h3>
            <p class="text-xs text-gray-400 mt-1 leading-relaxed"><?= $desc ?></p>
        </a>
        <?php endforeach; ?>
    </div>
</div></div>
<script>(function(){function run(){gsap.to('.anim',{opacity:1,y:0,stagger:.07,duration:.45,ease:'power2.out',delay:.05,clearProps:'will-change'});gsap.to({v:0},{v:<?= $summary['q1_score'] ?>,duration:2,delay:.3,ease:'power2.out',onUpdate:function(){document.getElementById('scoreNum').textContent=Math.round(this.targets()[0].v)+'%';}});}document.readyState==='loading'?document.addEventListener('DOMContentLoaded',()=>requestAnimationFrame(()=>requestAnimationFrame(run))):requestAnimationFrame(()=>requestAnimationFrame(run));})();</script>
</body></html>
