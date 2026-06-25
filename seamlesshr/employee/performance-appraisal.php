<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
require_once '_perf_shared.php';
if (!function_exists('e'))         { function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_HTML5,'UTF-8');} }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n=''){return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';} }
$user = perfUser();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $_SESSION['perf_flash'] = 'Self-appraisal submitted. Your manager will be notified.';
    header('Location: performance-appraisal.php'); exit;
}
echo perfHead('Self-Appraisal');
$criteria=[
    ['key'=>'job_knowledge',  'label'=>'Job Knowledge & Skills',      'desc'=>'How well do you know and apply the skills required for your role?'],
    ['key'=>'quality',        'label'=>'Quality of Work',             'desc'=>'Accuracy, thoroughness and quality of your output.'],
    ['key'=>'initiative',     'label'=>'Initiative & Problem Solving','desc'=>'Do you take initiative and find solutions proactively?'],
    ['key'=>'teamwork',       'label'=>'Collaboration & Teamwork',    'desc'=>'How effectively do you work with and support your colleagues?'],
    ['key'=>'communication',  'label'=>'Communication',               'desc'=>'Clarity and effectiveness of your communication.'],
    ['key'=>'attendance',     'label'=>'Attendance & Punctuality',    'desc'=>'Your reliability, attendance record and punctuality.'],
];
?>
<style>
.r-opt{padding:.45rem .875rem;border-radius:8px;border:1.5px solid #E5E7EB;font-size:.8rem;font-weight:600;cursor:pointer;transition:all .2s;color:#6B7280;user-select:none;display:inline-block;}
.r-opt:hover{border-color:#9FA8DA;color:#1A237E;}
.r-opt.sel{border-color:#1A237E;background:#E8EAF6;color:#1A237E;}
.r-opt.sel.s5{border-color:#43A047;background:#E8F5E9;color:#43A047;}
.r-opt.sel.s3{border-color:#FFA726;background:#FFF8EE;color:#FB8C00;}
.r-opt.sel.s2,.r-opt.sel.s1{border-color:#EF4444;background:#FEE2E2;color:#DC2626;}
</style>
<body>
<?= perfSidebar('appraisal',$user) ?>
<div class="main-content">
<?= perfTopbar('Performance','Self-Appraisal') ?>
<div class="p-5 space-y-5">
<?= perfFlash() ?>
<div class="card p-6 anim">
    <div class="flex items-start justify-between flex-wrap gap-4 mb-6">
        <div>
            <h2 class="font-display font-bold text-gray-900 text-2xl">Self-Appraisal — Q2 2025</h2>
            <p class="text-sm text-gray-500 mt-1">Rate your performance honestly. Your manager will review and respond. <strong>Due: 30 June 2025</strong></p>
        </div>
        <span class="badge bg-yellow-100 text-yellow-700"><i class="fas fa-hourglass-half"></i> Pending Submission</span>
    </div>
    <form method="POST" class="space-y-6" x-data="{ratings:{}}">
        <!-- Rating criteria -->
        <div>
            <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2"><i class="fas fa-star text-yellow-400 text-sm"></i> Performance Ratings</h3>
            <p class="text-xs text-gray-400 mb-4">1 = Poor &nbsp;·&nbsp; 2 = Below Expectations &nbsp;·&nbsp; 3 = Meets &nbsp;·&nbsp; 4 = Exceeds &nbsp;·&nbsp; 5 = Exceptional</p>
            <?php foreach($criteria as $c): ?>
            <div class="p-4 rounded-xl border border-gray-100 hover:border-gray-200 transition-colors mb-3" x-data="{r:0}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex-1">
                        <div class="font-semibold text-gray-800 text-sm"><?= $c['label'] ?></div>
                        <div class="text-xs text-gray-400 mt-0.5"><?= $c['desc'] ?></div>
                    </div>
                    <div class="flex gap-1.5 flex-shrink-0">
                        <?php for($n=1;$n<=5;$n++): ?>
                        <div @click="r=<?= $n ?>"
                             :class="r==<?= $n ?> ? 'sel s<?= $n ?>' : ''"
                             class="r-opt"><?= $n ?></div>
                        <?php endfor; ?>
                        <input type="hidden" name="<?= $c['key'] ?>" :value="r">
                    </div>
                </div>
                <div class="mt-2 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500" :style="`width:${r*20}%;background:${r>=4?'#43A047':r>=3?'#1A237E':r>=2?'#FFA726':'#EF4444'}`"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Written sections -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php $areas=[['achievements_text','Key Achievements This Quarter','What are you most proud of? List your main accomplishments...'],['challenges','Challenges Faced','What obstacles did you face and how did you handle them?'],['development','Areas for Development','Where do you want to improve? What skills to develop?'],['support_needed','Support Needed','What resources or training would help you perform better?']];
            foreach($areas as [$name,$label,$ph]): ?>
            <div>
                <label class="form-label"><?= $label ?></label>
                <textarea name="<?= $name ?>" class="form-input" rows="4" placeholder="<?= $ph ?>"></textarea>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Overall rating -->
        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200" x-data="{overall:0}">
            <label class="form-label">Overall Self-Rating</label>
            <div class="flex flex-wrap gap-2 mt-2">
                <?php $ol=['','Poor','Below Expectations','Meets Expectations','Exceeds Expectations','Exceptional'];
                for($n=1;$n<=5;$n++): ?>
                <div @click="overall=<?= $n ?>"
                     :class="overall==<?= $n ?> ? 'sel s<?= $n ?>' : ''"
                     class="r-opt flex flex-col items-center gap-0.5 px-4">
                    <span class="text-base font-bold"><?= $n ?></span>
                    <span class="text-xs leading-none"><?= $ol[$n] ?></span>
                </div>
                <?php endfor; ?>
                <input type="hidden" name="overall_rating" :value="overall">
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary"><i class="fas fa-paper-plane"></i> Submit Appraisal</button>
            <button type="button" class="btn-ghost"><i class="fas fa-save"></i> Save Draft</button>
        </div>
    </form>
</div>
</div></div>
<?= perfGsap() ?>
