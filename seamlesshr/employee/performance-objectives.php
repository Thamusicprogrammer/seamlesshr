<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
require_once '_perf_shared.php';
if (!function_exists('e'))         { function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_HTML5,'UTF-8');} }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n=''){return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128';} }
if (!function_exists('formatDate')){ function formatDate($d,$f='d M Y'){if(empty($d))return'—';try{return(new DateTime($d))->format($f);}catch(Exception $e){return'—';}} }

$user = perfUser();

if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['obj_title'])) {
    $_SESSION['perf_flash'] = 'Objective saved successfully.';
    header('Location: performance-objectives.php?q='.$_POST['q_key']); exit;
}

$aq = $_GET['q'] ?? 'q2';

$quarters = [
    'q1'=>['label'=>'Q1 2025','range'=>'Jan – Mar','status'=>'completed','score'=>82],
    'q2'=>['label'=>'Q2 2025','range'=>'Apr – Jun','status'=>'active',   'score'=>null],
    'q3'=>['label'=>'Q3 2025','range'=>'Jul – Sep','status'=>'upcoming', 'score'=>null],
    'q4'=>['label'=>'Q4 2025','range'=>'Oct – Dec','status'=>'upcoming', 'score'=>null],
];

$allObj = [
    'q1'=>[
        ['title'=>'Develop updated IEP frameworks for 10 students','weight'=>30,'progress'=>100,'status'=>'achieved','rating'=>4,'kpis'=>['10 IEP docs completed','Reviewed by lead teacher','On time'],'due'=>'2025-03-31','notes'=>'All 10 completed and approved ahead of deadline.'],
        ['title'=>'Attend CPD workshop on Special Needs Education','weight'=>20,'progress'=>100,'status'=>'achieved','rating'=>5,'kpis'=>['Attend 2-day workshop','Submit reflection report','Obtain certificate'],'due'=>'2025-03-15','notes'=>'Completed with distinction. Certificate uploaded.'],
        ['title'=>'Improve student engagement rate to 80%','weight'=>30,'progress'=>85,'status'=>'partially','rating'=>3,'kpis'=>['Baseline: 65%','Target: 80%','Achieved: 75%'],'due'=>'2025-03-31','notes'=>'Good progress but target not fully met. Carried to Q2.'],
        ['title'=>'Submit all monthly student progress reports on schedule','weight'=>20,'progress'=>100,'status'=>'achieved','rating'=>4,'kpis'=>['3 reports submitted','Zero late','All signed off'],'due'=>'2025-03-31','notes'=>'All reports submitted on time.'],
    ],
    'q2'=>[
        ['title'=>'Improve student engagement rate to 85%','weight'=>30,'progress'=>45,'status'=>'in-progress','rating'=>null,'kpis'=>['Q1 carry-over: 75%','New target: 85%','Current: ~78%'],'due'=>'2025-06-30','notes'=>''],
        ['title'=>'Co-develop two new sensory activity programmes','weight'=>25,'progress'=>60,'status'=>'in-progress','rating'=>null,'kpis'=>['Programme 1 draft done','Programme 2 in progress','Both to pilot by June'],'due'=>'2025-06-30','notes'=>''],
        ['title'=>'Complete online safeguarding refresher','weight'=>20,'progress'=>100,'status'=>'achieved','rating'=>5,'kpis'=>['Enrol by Apr 30','Complete modules','Pass 70%+'],'due'=>'2025-04-30','notes'=>'Completed with 94% pass score.'],
        ['title'=>'Mentor newly onboarded teaching assistant','weight'=>25,'progress'=>30,'status'=>'in-progress','rating'=>null,'kpis'=>['Weekly 1:1 check-ins','Structured induction guide','Sign-off at 8 weeks'],'due'=>'2025-06-30','notes'=>''],
    ],
    'q3'=>[],
    'q4'=>[],
];

$statusColors = [
    'achieved'    =>['bg'=>'bg-green-100','text'=>'text-green-700','dot'=>'bg-green-500','bar'=>'#43A047'],
    'in-progress' =>['bg'=>'bg-blue-100', 'text'=>'text-blue-700', 'dot'=>'bg-blue-500', 'bar'=>'#3949AB'],
    'partially'   =>['bg'=>'bg-yellow-100','text'=>'text-yellow-700','dot'=>'bg-yellow-500','bar'=>'#FFA726'],
    'not-started' =>['bg'=>'bg-gray-100', 'text'=>'text-gray-600', 'dot'=>'bg-gray-400', 'bar'=>'#9CA3AF'],
];

echo perfHead('Objectives');
?>
<style>
.q-tab{display:flex;flex-direction:column;align-items:center;padding:.875rem 1.25rem;border-radius:14px;border:1.5px solid #E5E7EB;cursor:pointer;transition:all .25s;background:#fff;flex:1;text-align:center;}
.q-tab.active{border-color:#1A237E;background:#E8EAF6;}
.q-tab.completed{border-color:#43A047;}
.q-tab.upcoming{opacity:.45;cursor:default;pointer-events:none;}
.obj-card{border-radius:16px;padding:1.5rem;background:#fff;border:1px solid #F3F4F6;border-left:4px solid #E5E7EB;transition:all .2s;}
.obj-card:hover{box-shadow:0 4px 20px rgba(0,0,0,.07);}
.obj-card.achieved{border-left-color:#43A047;}
.obj-card.in-progress{border-left-color:#3949AB;}
.obj-card.partially{border-left-color:#FFA726;}
</style>
<body x-data="{showForm:false,expand:null}">
<?= perfSidebar('objectives',$user) ?>
<div class="main-content">
<?= perfTopbar('Performance','Objectives') ?>
<div class="p-5 space-y-5">
<?= perfFlash() ?>

<!-- Quarter tabs -->
<div class="flex gap-3 flex-wrap">
    <?php foreach($quarters as $qk=>$q):
        $cls = ($qk===$aq?'active ':''). $q['status'];
    ?>
    <a href="?q=<?= $qk ?>" class="q-tab <?= $cls ?> anim">
        <span class="font-display font-bold text-sm <?= $qk===$aq?'text-navy':'text-gray-600' ?>"><?= $q['label'] ?></span>
        <span class="text-xs text-gray-400"><?= $q['range'] ?></span>
        <?php if($q['score']): ?>
        <span class="mt-1 text-xs font-bold text-green-600"><?= $q['score'] ?>% achieved</span>
        <?php elseif($q['status']==='active'): ?>
        <span class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-blue-600"><span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>Active</span>
        <?php else: ?><span class="mt-1 text-xs text-gray-400">Not started</span><?php endif; ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- Header + add button -->
<div class="flex items-center justify-between flex-wrap gap-3">
    <div>
        <h2 class="font-display font-bold text-gray-900 text-xl"><?= $quarters[$aq]['label'] ?> Objectives</h2>
        <p class="text-xs text-gray-400"><?= count($allObj[$aq]) ?> objective<?= count($allObj[$aq])!=1?'s':'' ?> · <?= $quarters[$aq]['range'] ?></p>
    </div>
    <?php if($quarters[$aq]['status']!=='upcoming'): ?>
    <button @click="showForm=!showForm" class="btn-primary text-sm">
        <i class="fas fa-plus"></i><span x-text="showForm?'Cancel':'Add Objective'"></span>
    </button>
    <?php endif; ?>
</div>

<!-- Add objective form -->
<div x-show="showForm" x-cloak class="anim card p-5 border-l-4 border-navy">
    <h4 class="font-semibold text-gray-900 mb-4">New Objective — <?= $quarters[$aq]['label'] ?></h4>
    <form method="POST" class="space-y-4">
        <input type="hidden" name="q_key" value="<?= e($aq) ?>">
        <div><label class="form-label">Objective Title *</label><input type="text" name="obj_title" class="form-input" placeholder="e.g. Improve student engagement to 85%" required></div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="form-label">Weight (%) *</label><input type="number" name="weight" class="form-input" placeholder="25" min="1" max="100">
                <p class="text-xs text-gray-400 mt-1">All weights must total 100%</p></div>
            <div><label class="form-label">Due Date</label><input type="date" name="due" class="form-input"></div>
        </div>
        <div><label class="form-label">KPIs (one per line)</label><textarea name="kpis" class="form-input" rows="3" placeholder="e.g. Engagement ≥ 85%&#10;Monthly data documented"></textarea></div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save</button>
            <button type="button" @click="showForm=false" class="btn-ghost">Cancel</button>
        </div>
    </form>
</div>

<?php if(empty($allObj[$aq])): ?>
<div class="card p-12 text-center text-gray-400 anim">
    <i class="fas fa-bullseye text-5xl mb-3 opacity-20"></i>
    <p class="font-medium">No objectives set for <?= $quarters[$aq]['label'] ?> yet</p>
    <p class="text-sm mt-1">Click "Add Objective" above to get started</p>
</div>
<?php else:
    $totalW=array_sum(array_column($allObj[$aq],'weight'));
    $ws=0; foreach($allObj[$aq] as $o) $ws+=($o['progress']/100)*$o['weight'];
    $op=$totalW>0?round($ws/$totalW*100):0;
    $ach=count(array_filter($allObj[$aq],fn($o)=>$o['status']==='achieved'));
    $inp=count(array_filter($allObj[$aq],fn($o)=>$o['status']==='in-progress'));
?>
<!-- Progress overview -->
<div class="card p-4 anim flex flex-wrap items-center gap-5">
    <div class="flex-1">
        <div class="flex items-center justify-between mb-1.5">
            <span class="text-xs font-semibold text-gray-600">Overall Weighted Progress</span>
            <span class="font-display font-bold text-lg text-navy"><?= $op ?>%</span>
        </div>
        <div class="prog-wrap"><div class="prog-fill" data-w="<?= $op ?>%" style="background:linear-gradient(to right,#1A237E,#3949AB);width:<?= $op ?>%;"></div></div>
    </div>
    <div class="flex gap-5 text-center flex-shrink-0">
        <div><div class="font-bold text-green-600 text-xl"><?= $ach ?></div><div class="text-xs text-gray-400">Achieved</div></div>
        <div><div class="font-bold text-blue-600 text-xl"><?= $inp ?></div><div class="text-xs text-gray-400">In Progress</div></div>
        <div><div class="font-bold text-gray-600 text-xl"><?= count($allObj[$aq]) ?></div><div class="text-xs text-gray-400">Total</div></div>
    </div>
</div>

<!-- Objective cards -->
<?php foreach($allObj[$aq] as $i=>$obj):
    $sc=$statusColors[$obj['status']]??$statusColors['not-started'];
?>
<div class="obj-card <?= $obj['status'] ?> anim" x-data="{exp:false}">
    <div class="flex flex-wrap items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center flex-shrink-0">
            <div class="text-center"><div class="font-display font-bold text-navy text-sm leading-none"><?= $obj['weight'] ?></div><div style="font-size:.52rem;color:#9CA3AF;font-weight:600;">%&nbsp;wt</div></div>
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-start gap-2 mb-2">
                <h4 class="font-semibold text-gray-900 flex-1 leading-snug"><?= e($obj['title']) ?></h4>
                <span class="badge <?= $sc['bg'].' '.$sc['text'] ?> flex-shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full <?= $sc['dot'] ?>"></span>
                    <?= ucfirst(str_replace('-',' ',$obj['status'])) ?>
                </span>
            </div>
            <div class="flex items-center gap-3 mb-2">
                <div class="prog-wrap flex-1"><div class="prog-fill" data-w="<?= $obj['progress'] ?>%" style="background:<?= $sc['bar'] ?>;width:<?= $obj['progress'] ?>%;"></div></div>
                <span class="font-bold text-sm flex-shrink-0" style="color:<?= $sc['bar'] ?>;"><?= $obj['progress'] ?>%</span>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <?php foreach($obj['kpis'] as $k): ?>
                <span class="inline-flex items-center gap-1 text-xs text-gray-500 bg-gray-50 px-2 py-0.5 rounded-lg"><i class="fas fa-check" style="color:<?= $sc['bar'] ?>;font-size:.5rem;"></i><?= e($k) ?></span>
                <?php endforeach; ?>
            </div>
            <div class="flex flex-wrap items-center gap-4 mt-2 text-xs text-gray-400">
                <span><i class="fas fa-calendar-day mr-1"></i>Due <?= formatDate($obj['due']) ?></span>
                <?php if($obj['rating']): ?>
                <div class="flex items-center gap-0.5"><?php for($s=1;$s<=5;$s++): ?><i class="fas fa-star star-i <?= $s<=$obj['rating']?'lit':'' ?>"></i><?php endfor; ?></div>
                <?php endif; ?>
            </div>
        </div>
        <button @click="exp=!exp" class="btn-ghost text-xs flex-shrink-0"><i :class="exp?'fas fa-chevron-up':'fas fa-chevron-down'"></i></button>
    </div>
    <div x-show="exp" x-cloak class="mt-4 pt-4 border-t border-gray-100 space-y-3">
        <?php if($obj['notes']): ?>
        <div class="p-3 rounded-xl bg-gray-50 text-xs text-gray-600 leading-relaxed"><span class="font-semibold text-gray-700">Manager notes: </span><?= e($obj['notes']) ?></div>
        <?php endif; ?>
        <?php if($obj['status']==='in-progress'): ?>
        <div class="flex items-center gap-3">
            <label class="text-xs font-semibold text-gray-600 flex-shrink-0">Update my progress:</label>
            <input type="range" min="0" max="100" value="<?= $obj['progress'] ?>" class="flex-1" style="accent-color:#1A237E;" oninput="this.nextElementSibling.textContent=this.value+'%'">
            <span class="text-xs font-bold text-navy w-9 text-right"><?= $obj['progress'] ?>%</span>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div></div>
<?= perfGsap() ?>
