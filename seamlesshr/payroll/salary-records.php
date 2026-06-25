<?php
// ============================================================
//  payroll/salary-records.php — Staff Salary Records
//  Candlelight Foundation Payroll System
// ============================================================
require_once '_shared.php';
payrollGuard();
$u = plUser();

// ── URL params ─────────────────────────────────────────────────
$search      = trim($_GET['search'] ?? '');
$filterDept  = $_GET['dept']  ?? 'all';
$filterGrade = $_GET['grade'] ?? 'all';
$viewId      = (int)($_GET['view'] ?? 0);
$activeTab   = $_GET['tab']   ?? 'structure'; // structure | history

// ── Master staff data ──────────────────────────────────────────
$staff = [
    [
        'id'=>1,'name'=>'David Adeleke','role'=>'Finance Manager','dept'=>'Finance','grade'=>'GL14',
        'basic'=>680000,'housing'=>102000,'transport'=>51000,'medical'=>17000,'gross'=>850000,
        'effective'=>'2024-01-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'GTBank','acct'=>'0123456789','tax_id'=>'FIRS-0012345',
        'pension_pin'=>'PEN-GT-00124',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>850000,'change'=>'+6.3%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-01-01','gross'=>800000,'change'=>'+6.7%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2022-07-01','gross'=>750000,'change'=>'+0.0%','reason'=>'Appointment','by'=>'Finance Director'],
        ],
    ],
    [
        'id'=>2,'name'=>'Bayo Nwosu','role'=>'Head of Therapy','dept'=>'Therapy Services','grade'=>'GL14',
        'basic'=>656000,'housing'=>98400,'transport'=>49200,'medical'=>16400,'gross'=>820000,
        'effective'=>'2024-01-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'Access Bank','acct'=>'0234567890','tax_id'=>'FIRS-0023456',
        'pension_pin'=>'PEN-AC-00235',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>820000,'change'=>'+5.1%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-01-01','gross'=>780000,'change'=>'+4.0%','reason'=>'Annual increment','by'=>'HR Manager'],
        ],
    ],
    [
        'id'=>3,'name'=>'Amaka Okonkwo','role'=>'Head of Special Education','dept'=>'Special Ed','grade'=>'GL13',
        'basic'=>640000,'housing'=>96000,'transport'=>48000,'medical'=>16000,'gross'=>800000,
        'effective'=>'2024-01-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'Zenith Bank','acct'=>'0345678901','tax_id'=>'FIRS-0034567',
        'pension_pin'=>'PEN-ZN-00346',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>800000,'change'=>'+5.3%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-01-01','gross'=>760000,'change'=>'+5.6%','reason'=>'Annual increment','by'=>'HR Manager'],
        ],
    ],
    [
        'id'=>4,'name'=>'Ifeoma Okeke','role'=>'HR Manager','dept'=>'Human Resources','grade'=>'GL13',
        'basic'=>632000,'housing'=>94800,'transport'=>47400,'medical'=>15800,'gross'=>790000,
        'effective'=>'2024-01-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'UBA','acct'=>'0456789012','tax_id'=>'FIRS-0045678',
        'pension_pin'=>'PEN-UB-00457',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>790000,'change'=>'+5.3%','reason'=>'Annual increment','by'=>'Finance Director'],
            ['date'=>'2023-01-01','gross'=>750000,'change'=>'+7.1%','reason'=>'Promotion','by'=>'Finance Director'],
        ],
    ],
    [
        'id'=>5,'name'=>'Chioma Ibe','role'=>'Senior Office Manager','dept'=>'Administration','grade'=>'GL12',
        'basic'=>600000,'housing'=>90000,'transport'=>45000,'medical'=>15000,'gross'=>750000,
        'effective'=>'2024-01-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'First Bank','acct'=>'0567890123','tax_id'=>'FIRS-0056789',
        'pension_pin'=>'PEN-FB-00568',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>750000,'change'=>'+4.2%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-01-01','gross'=>720000,'change'=>'+4.3%','reason'=>'Annual increment','by'=>'HR Manager'],
        ],
    ],
    [
        'id'=>6,'name'=>'Sola Ojo','role'=>'Accountant','dept'=>'Finance','grade'=>'GL10',
        'basic'=>440000,'housing'=>66000,'transport'=>33000,'medical'=>11000,'gross'=>550000,
        'effective'=>'2023-07-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'GTBank','acct'=>'0678901234','tax_id'=>'FIRS-0067890',
        'pension_pin'=>'PEN-GT-00679',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>550000,'change'=>'+5.8%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-07-01','gross'=>520000,'change'=>'+0.0%','reason'=>'Appointment','by'=>'Finance Manager'],
        ],
    ],
    [
        'id'=>7,'name'=>'Miriam Dike','role'=>'Payroll Officer','dept'=>'Finance','grade'=>'GL09',
        'basic'=>384000,'housing'=>57600,'transport'=>28800,'medical'=>9600,'gross'=>480000,
        'effective'=>'2023-01-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'Zenith Bank','acct'=>'0789012345','tax_id'=>'FIRS-0078901',
        'pension_pin'=>'PEN-ZN-00790',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>480000,'change'=>'+4.3%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-01-01','gross'=>460000,'change'=>'+0.0%','reason'=>'Appointment','by'=>'Finance Manager'],
        ],
    ],
    [
        'id'=>8,'name'=>'Fatima Kabiru','role'=>'Teaching Assistant','dept'=>'Special Ed','grade'=>'GL07',
        'basic'=>272000,'housing'=>40800,'transport'=>20400,'medical'=>6800,'gross'=>340000,
        'effective'=>'2023-09-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'Access Bank','acct'=>'0890123456','tax_id'=>'FIRS-0089012',
        'pension_pin'=>'PEN-AC-00891',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>340000,'change'=>'+3.0%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-09-01','gross'=>330000,'change'=>'+0.0%','reason'=>'Appointment','by'=>'HR Manager'],
        ],
    ],
    [
        'id'=>9,'name'=>'Ngozi Adeleke','role'=>'Classroom Assistant','dept'=>'Special Ed','grade'=>'GL06',
        'basic'=>248000,'housing'=>37200,'transport'=>18600,'medical'=>6200,'gross'=>310000,
        'effective'=>'2023-03-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'UBA','acct'=>'0901234567','tax_id'=>'FIRS-0090123',
        'pension_pin'=>'PEN-UB-00902',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>310000,'change'=>'+3.3%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-03-01','gross'=>300000,'change'=>'+0.0%','reason'=>'Appointment','by'=>'HR Manager'],
        ],
    ],
    [
        'id'=>10,'name'=>'Tunde Bello','role'=>'Therapy Liaison Officer','dept'=>'Therapy Services','grade'=>'GL08',
        'basic'=>312000,'housing'=>46800,'transport'=>23400,'medical'=>7800,'gross'=>390000,
        'effective'=>'2023-06-01','last_review'=>'2024-01-01','status'=>'active',
        'bank'=>'First Bank','acct'=>'1012345678','tax_id'=>'FIRS-0101234',
        'pension_pin'=>'PEN-FB-01013',
        'history'=>[
            ['date'=>'2024-01-01','gross'=>390000,'change'=>'+4.0%','reason'=>'Annual increment','by'=>'HR Manager'],
            ['date'=>'2023-06-01','gross'=>375000,'change'=>'+0.0%','reason'=>'Appointment','by'=>'HR Manager'],
        ],
    ],
];

// ── Lookup sets ────────────────────────────────────────────────
$allDepts  = array_values(array_unique(array_column($staff, 'dept')));
$allGrades = ['GL14','GL13','GL12','GL11','GL10','GL09','GL08','GL07','GL06'];

// ── Filtering ──────────────────────────────────────────────────
$filtered = array_values(array_filter($staff, function ($s) use ($search, $filterDept, $filterGrade) {
    if ($filterDept  !== 'all' && $s['dept']  !== $filterDept)  return false;
    if ($filterGrade !== 'all' && $s['grade'] !== $filterGrade) return false;
    if ($search && stripos($s['name'].' '.$s['dept'].' '.$s['role'].' '.$s['grade'], $search) === false) return false;
    return true;
}));

// ── Viewed record ──────────────────────────────────────────────
$viewing = null;
if ($viewId) {
    foreach ($staff as $s) {
        if ($s['id'] === $viewId) { $viewing = $s; break; }
    }
}

// ── Aggregate stats ────────────────────────────────────────────
$grossList  = array_column($staff, 'gross');
$avgGross   = array_sum($grossList) / count($grossList);
$maxGross   = max($grossList);
$minGross   = min($grossList);
$totalMonthly = array_sum($grossList);

// Grade distribution
$gradeDist = [];
foreach ($staff as $s) {
    $gradeDist[$s['grade']] = ($gradeDist[$s['grade']] ?? 0) + 1;
}
arsort($gradeDist);

// Dept distribution
$deptDist = [];
foreach ($staff as $s) {
    if (!isset($deptDist[$s['dept']])) $deptDist[$s['dept']] = ['count'=>0,'total'=>0];
    $deptDist[$s['dept']]['count']++;
    $deptDist[$s['dept']]['total'] += $s['gross'];
}

// Grade colour map
$gradeColors = [
    'GL14'=>['#FFA726','#FFF8EE'],'GL13'=>['#182738','#E8EAF6'],
    'GL12'=>['#8E24AA','#F3E5F5'],'GL11'=>['#1565C0','#E3F2FD'],
    'GL10'=>['#1A6B3A','#E8F5EE'],'GL09'=>['#E65100','#FFF3E0'],
    'GL08'=>['#5C6BC0','#EDE7F6'],'GL07'=>['#00838F','#E0F7FA'],
    'GL06'=>['#6D4C41','#EFEBE9'],
];
function gradeColor(string $g, int $i = 0): string {
    global $gradeColors;
    return $gradeColors[$g][$i] ?? ($i === 0 ? '#6B7280' : '#F3F4F6');
}

// Last increment for a staff member
function lastIncrement(array $s): string {
    if (empty($s['history'])) return '—';
    return $s['history'][0]['change'];
}

echo plHead('Salary Records');
?>
<body>

<?= plSidebar('salary-records') ?>

<div class="main-content">
<?= plTopbar('Salary Records') ?>

<div class="sr-page page-content">

    <!-- ══════════════════════════════════════════════════════
         HEADER
    ══════════════════════════════════════════════════════ -->
    <div class="sr-header anim">
        <div>
            <h1 class="sr-title">Salary Records</h1>
            <p class="sr-sub"><?= count($staff) ?> staff &nbsp;·&nbsp; <?= count($allDepts) ?> departments &nbsp;·&nbsp; Active pay structures</p>
        </div>
        <div style="display:flex;gap:.625rem;flex-shrink:0;flex-wrap:wrap;">
            <button class="btn-ghost" onclick="window.print()">
                <i class="fas fa-print"></i><span class="hide-sm"> Print</span>
            </button>
            <button class="btn-ghost" onclick="alert('Export coming once DB is connected.')">
                <i class="fas fa-file-export"></i><span class="hide-sm"> Export</span>
            </button>
            <button class="btn-gold" onclick="alert('Bulk salary review coming soon.')">
                <i class="fas fa-edit"></i><span class="hide-sm"> Bulk Review</span>
            </button>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════
         STAT STRIP
    ══════════════════════════════════════════════════════ -->
    <div class="sr-stat-strip">
        <?php foreach ([
            ['Monthly Cost',  plCurrency($totalMonthly), 'money-bill-wave','#182738','#E8EAF6', 'Total gross payroll'],
            ['Avg Salary',    plCurrency(round($avgGross)), 'chart-bar',   '#8E24AA','#F3E5F5', 'Per staff member'],
            ['Highest Grade', plCurrency($maxGross),     'arrow-up',      '#1A6B3A','#E8F5EE', 'GL14 · Finance Mgr'],
            ['Entry Level',   plCurrency($minGross),     'arrow-down',    '#E65100','#FFF3E0', 'GL06 · Classroom Asst'],
        ] as [$lbl,$val,$ico,$col,$bg,$hint]): ?>
        <div class="stat-card sr-stat-card anim">
            <div class="sr-stat-icon" style="background:<?= $bg ?>;">
                <i class="fas fa-<?= $ico ?>" style="color:<?= $col ?>;font-size:.9rem;"></i>
            </div>
            <div class="sr-stat-val"><?= $val ?></div>
            <div class="sr-stat-lbl"><?= $lbl ?></div>
            <div class="sr-stat-hint"><?= $hint ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ══════════════════════════════════════════════════════
         GRADE DISTRIBUTION + DEPT BREAKDOWN
    ══════════════════════════════════════════════════════ -->
    <div class="sr-dist-row anim">

        <!-- Grade distribution -->
        <div class="card sr-dist-card">
            <div class="sr-dist-head">
                <h3 class="sr-dist-title">Grade Distribution</h3>
                <p class="sr-dist-sub"><?= count($gradeDist) ?> levels across <?= count($staff) ?> staff</p>
            </div>
            <div class="sr-grade-grid">
                <?php foreach ($gradeDist as $grade => $count):
                    $pct = round(($count / count($staff)) * 100);
                    $col = gradeColor($grade, 0);
                    $bg  = gradeColor($grade, 1);
                ?>
                <div class="sr-grade-item">
                    <div class="sr-grade-pill" style="background:<?= $bg ?>;border:1.5px solid <?= $col ?>22;">
                        <span class="sr-grade-label" style="color:<?= $col ?>;"><?= $grade ?></span>
                        <span class="sr-grade-count" style="color:<?= $col ?>;"><?= $count ?></span>
                    </div>
                    <div class="sr-grade-bar-wrap">
                        <div style="height:4px;background:#F3F4F6;border-radius:100px;overflow:hidden;">
                            <div class="prog-fill" data-w="<?= $pct ?>%" style="width:<?= $pct ?>%;background:<?= $col ?>;"></div>
                        </div>
                    </div>
                    <span class="sr-grade-pct"><?= $pct ?>%</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Dept salary breakdown -->
        <div class="card sr-dist-card">
            <div class="sr-dist-head">
                <h3 class="sr-dist-title">By Department</h3>
                <p class="sr-dist-sub">Monthly gross cost</p>
            </div>
            <?php
            $deptColors = ['#FFA726','#182738','#8E24AA','#1565C0','#1A6B3A','#E65100'];
            $dIdx = 0;
            arsort($deptDist);
            foreach ($deptDist as $dept => $info):
                $dpct = round(($info['total'] / $totalMonthly) * 100);
                $dc   = $deptColors[$dIdx % count($deptColors)];
                $dIdx++;
            ?>
            <div class="sr-dept-row">
                <div style="display:flex;align-items:center;gap:.5rem;flex:1;min-width:0;">
                    <div style="width:8px;height:8px;border-radius:50%;background:<?= $dc ?>;flex-shrink:0;"></div>
                    <div style="min-width:0;">
                        <div class="sr-dept-name"><?= htmlspecialchars($dept, ENT_QUOTES) ?></div>
                        <div class="sr-dept-meta"><?= $info['count'] ?> staff</div>
                    </div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <div class="sr-dept-val"><?= plCurrency($info['total']) ?></div>
                    <div class="sr-dept-pct"><?= $dpct ?>%</div>
                </div>
            </div>
            <div style="height:4px;background:#F3F4F6;border-radius:100px;overflow:hidden;margin-bottom:.75rem;">
                <div class="prog-fill" data-w="<?= $dpct ?>%" style="width:<?= $dpct ?>%;background:<?= $dc ?>;height:100%;border-radius:100px;"></div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- ══════════════════════════════════════════════════════
         FILTERS
    ══════════════════════════════════════════════════════ -->
    <div class="sr-filters anim">
        <form method="GET" class="sr-filter-form" id="srForm">
            <!-- Search -->
            <div class="sr-search-wrap">
                <i class="fas fa-search sr-search-icon"></i>
                <input type="text" name="search" id="srSearch"
                       value="<?= htmlspecialchars($search, ENT_QUOTES) ?>"
                       placeholder="Search name, role, grade…"
                       class="sr-search-input" autocomplete="off">
                <?php if ($search): ?>
                <button type="button"
                        onclick="document.getElementById('srSearch').value='';document.getElementById('srForm').submit();"
                        class="sr-search-clear"><i class="fas fa-times"></i></button>
                <?php endif; ?>
            </div>

            <!-- Dept pills -->
            <div class="sr-pills" id="deptPills">
                <?php
                $deptUrl = function(string $d) use ($search, $filterGrade): string {
                    $q = [];
                    if ($search)            $q[] = 'search='.urlencode($search);
                    if ($filterGrade !== 'all') $q[] = 'grade='.urlencode($filterGrade);
                    $q[] = 'dept='.urlencode($d);
                    return '?'.implode('&', $q);
                };
                ?>
                <a href="<?= $deptUrl('all') ?>" class="sr-pill <?= $filterDept === 'all' ? 'sr-pill--active' : '' ?>">All Depts</a>
                <?php foreach ($allDepts as $d): ?>
                <a href="<?= $deptUrl($d) ?>" class="sr-pill <?= $filterDept === $d ? 'sr-pill--active' : '' ?>">
                    <?= htmlspecialchars($d, ENT_QUOTES) ?>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Grade filter -->
            <select name="grade" onchange="document.getElementById('srForm').submit()"
                    class="sr-grade-select">
                <option value="all" <?= $filterGrade === 'all' ? 'selected' : '' ?>>All Grades</option>
                <?php foreach ($allGrades as $g): ?>
                <option value="<?= $g ?>" <?= $filterGrade === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>

            <?php if ($filterDept !== 'all'): ?>
                <input type="hidden" name="dept" value="<?= htmlspecialchars($filterDept, ENT_QUOTES) ?>">
            <?php endif; ?>
        </form>
        <span class="sr-result-count"><?= count($filtered) ?> result<?= count($filtered) !== 1 ? 's' : '' ?></span>
    </div>

    <!-- ══════════════════════════════════════════════════════
         SPLIT PANEL: Table + Detail Drawer
    ══════════════════════════════════════════════════════ -->
    <div class="sr-split <?= $viewing ? 'sr-split--open' : '' ?>">

        <!-- LEFT: Main table -->
        <div class="sr-table-panel anim">
            <div class="card overflow-hidden">
                <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                    <table class="data-table" style="min-width:740px;">
                        <thead>
                            <tr>
                                <th style="padding-left:1.25rem;width:36px;">
                                    <input type="checkbox" style="accent-color:var(--navy);cursor:pointer;"
                                           onchange="document.querySelectorAll('.sr-row-cb').forEach(c=>c.checked=this.checked)">
                                </th>
                                <th>Staff Member</th>
                                <th>Grade</th>
                                <th style="text-align:right;">Basic</th>
                                <th style="text-align:right;">Allowances</th>
                                <th style="text-align:right;">Gross Monthly</th>
                                <th>Effective</th>
                                <th>Last Change</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($filtered)): ?>
                            <tr>
                                <td colspan="9" style="text-align:center;padding:3rem 1rem;color:#9CA3AF;">
                                    <i class="fas fa-search" style="font-size:1.5rem;display:block;margin-bottom:.5rem;opacity:.4;"></i>
                                    No records match your filter.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($filtered as $s):
                                $allowances = $s['housing'] + $s['transport'] + $s['medical'];
                                $isActive   = ($viewing && $viewing['id'] === $s['id']);
                                $incr = lastIncrement($s);
                                $incrPos = str_starts_with($incr, '+') && $incr !== '+0.0%';
                            ?>
                            <tr class="sr-row <?= $isActive ? 'sr-row--active' : '' ?>">
                                <td style="padding-left:1.25rem;">
                                    <input type="checkbox" class="sr-row-cb" style="accent-color:var(--navy);cursor:pointer;">
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:.625rem;">
                                        <img src="<?= plAvatar($s['name']) ?>"
                                             style="width:32px;height:32px;border-radius:9px;object-fit:cover;flex-shrink:0;border:1.5px solid rgba(24,39,56,.08);">
                                        <div>
                                            <div style="font-weight:600;font-size:.84rem;color:#111827;"><?= htmlspecialchars($s['name'], ENT_QUOTES) ?></div>
                                            <div style="font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($s['role'], ENT_QUOTES) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="sr-grade-tag" style="color:<?= gradeColor($s['grade'],0) ?>;background:<?= gradeColor($s['grade'],1) ?>;border-color:<?= gradeColor($s['grade'],0) ?>22;">
                                        <?= htmlspecialchars($s['grade'], ENT_QUOTES) ?>
                                    </span>
                                </td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;color:#374151;"><?= plCurrency($s['basic']) ?></td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;color:#6B7280;"><?= plCurrency($allowances) ?></td>
                                <td style="text-align:right;">
                                    <span style="font-family:'DM Mono',monospace;font-size:.84rem;font-weight:700;color:#182738;"><?= plCurrency($s['gross']) ?></span>
                                </td>
                                <td style="font-size:.76rem;color:#6B7280;"><?= plDate($s['effective'], 'd M Y') ?></td>
                                <td>
                                    <span class="sr-incr-badge <?= $incrPos ? 'sr-incr-pos' : 'sr-incr-neu' ?>">
                                        <i class="fas fa-<?= $incrPos ? 'arrow-trend-up' : 'minus' ?>" style="font-size:.55rem;"></i>
                                        <?= htmlspecialchars($incr, ENT_QUOTES) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?<?= http_build_query(array_filter(['search'=>$search,'dept'=>$filterDept !== 'all' ? $filterDept : null,'grade'=>$filterGrade !== 'all' ? $filterGrade : null,'view'=>$s['id'],'tab'=>'structure'])) ?>"
                                       class="sr-view-btn" title="View salary structure">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <!-- Footer totals -->
                        <?php if (!empty($filtered)): ?>
                        <tfoot>
                            <tr class="sr-tfoot">
                                <td colspan="3" style="padding:.875rem 1rem .875rem 1.25rem;font-weight:700;font-size:.82rem;color:#374151;">
                                    Totals &mdash; <?= count($filtered) ?> staff shown
                                </td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#374151;">
                                    <?= plCurrency(array_sum(array_column($filtered,'basic'))) ?>
                                </td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#6B7280;">
                                    <?= plCurrency(array_sum(array_map(fn($s)=>$s['housing']+$s['transport']+$s['medical'],$filtered))) ?>
                                </td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.875rem;font-weight:800;color:#182738;">
                                    <?= plCurrency(array_sum(array_column($filtered,'gross'))) ?>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIGHT: Detail drawer -->
        <?php if ($viewing): ?>
        <div class="sr-drawer anim" id="srDrawer">

            <!-- Drawer close (mobile) -->
            <a href="salary-records.php?<?= http_build_query(array_filter(['search'=>$search,'dept'=>$filterDept !== 'all' ? $filterDept : null,'grade'=>$filterGrade !== 'all' ? $filterGrade : null])) ?>"
               class="sr-drawer-close" title="Close">
                <i class="fas fa-times"></i>
            </a>

            <!-- Drawer header -->
            <div class="sr-drawer-hero">
                <div class="sr-drawer-glow"></div>
                <div style="position:relative;z-index:1;">
                    <div style="display:flex;align-items:flex-start;gap:.875rem;">
                        <img src="<?= plAvatar($viewing['name']) ?>"
                             style="width:52px;height:52px;border-radius:14px;object-fit:cover;border:2px solid rgba(255,255,255,.22);flex-shrink:0;">
                        <div style="flex:1;min-width:0;">
                            <div class="sr-drawer-name"><?= htmlspecialchars($viewing['name'], ENT_QUOTES) ?></div>
                            <div class="sr-drawer-role"><?= htmlspecialchars($viewing['role'], ENT_QUOTES) ?></div>
                            <div class="sr-drawer-dept">
                                <i class="fas fa-building" style="font-size:.6rem;margin-right:.3rem;opacity:.6;"></i>
                                <?= htmlspecialchars($viewing['dept'], ENT_QUOTES) ?>
                            </div>
                        </div>
                        <span class="sr-grade-hero-tag" style="background:rgba(255,255,255,.12);color:#FFA726;">
                            <?= htmlspecialchars($viewing['grade'], ENT_QUOTES) ?>
                        </span>
                    </div>

                    <!-- Quick figures -->
                    <div class="sr-drawer-quick">
                        <div class="sr-drawer-quick-item">
                            <div class="sr-drawer-quick-label">Gross Monthly</div>
                            <div class="sr-drawer-quick-val"><?= plCurrency($viewing['gross']) ?></div>
                        </div>
                        <div class="sr-drawer-quick-sep"></div>
                        <div class="sr-drawer-quick-item">
                            <div class="sr-drawer-quick-label">Last Change</div>
                            <div class="sr-drawer-quick-val" style="color:#FFA726;"><?= htmlspecialchars(lastIncrement($viewing), ENT_QUOTES) ?></div>
                        </div>
                        <div class="sr-drawer-quick-sep"></div>
                        <div class="sr-drawer-quick-item">
                            <div class="sr-drawer-quick-label">Effective</div>
                            <div class="sr-drawer-quick-val"><?= plDate($viewing['effective'], 'M Y') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="sr-tabs">
                <a href="?<?= http_build_query(array_filter(['search'=>$search,'dept'=>$filterDept !== 'all' ? $filterDept : null,'grade'=>$filterGrade !== 'all' ? $filterGrade : null,'view'=>$viewing['id'],'tab'=>'structure'])) ?>"
                   class="sr-tab <?= $activeTab === 'structure' ? 'sr-tab--active' : '' ?>">
                    <i class="fas fa-layer-group" style="font-size:.75rem;"></i> Structure
                </a>
                <a href="?<?= http_build_query(array_filter(['search'=>$search,'dept'=>$filterDept !== 'all' ? $filterDept : null,'grade'=>$filterGrade !== 'all' ? $filterGrade : null,'view'=>$viewing['id'],'tab'=>'history'])) ?>"
                   class="sr-tab <?= $activeTab === 'history' ? 'sr-tab--active' : '' ?>">
                    <i class="fas fa-clock-rotate-left" style="font-size:.75rem;"></i> History
                </a>
                <a href="?<?= http_build_query(array_filter(['search'=>$search,'dept'=>$filterDept !== 'all' ? $filterDept : null,'grade'=>$filterGrade !== 'all' ? $filterGrade : null,'view'=>$viewing['id'],'tab'=>'details'])) ?>"
                   class="sr-tab <?= $activeTab === 'details' ? 'sr-tab--active' : '' ?>">
                    <i class="fas fa-id-card" style="font-size:.75rem;"></i> Details
                </a>
            </div>

            <!-- ── TAB: STRUCTURE ── -->
            <?php if ($activeTab === 'structure'): ?>
            <div class="sr-drawer-body">

                <!-- Earnings breakdown -->
                <div class="sr-section-head">
                    <span class="sr-section-pill sr-section-pill--earn"><i class="fas fa-plus-circle" style="font-size:.6rem;"></i> Earnings</span>
                </div>
                <div class="sr-structure-grid">
                    <?php foreach ([
                        ['Basic Salary',       $viewing['basic'],     $viewing['gross'], '#182738','#E8EAF6'],
                        ['Housing Allowance',  $viewing['housing'],   $viewing['gross'], '#8E24AA','#F3E5F5'],
                        ['Transport Allowance',$viewing['transport'], $viewing['gross'], '#1565C0','#E3F2FD'],
                        ['Medical Allowance',  $viewing['medical'],   $viewing['gross'], '#1A6B3A','#E8F5EE'],
                    ] as [$lbl, $val, $total, $col, $bg]):
                        $pct = round(($val / $total) * 100, 1);
                    ?>
                    <div class="sr-struct-row">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.3rem;">
                            <span style="font-size:.8rem;color:#374151;font-weight:500;"><?= $lbl ?></span>
                            <div style="display:flex;align-items:center;gap:.5rem;">
                                <span style="font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#111827;"><?= plCurrency($val) ?></span>
                                <span style="font-family:'DM Mono',monospace;font-size:.67rem;color:#9CA3AF;background:<?= $bg ?>;padding:.1rem .4rem;border-radius:5px;"><?= $pct ?>%</span>
                            </div>
                        </div>
                        <div style="height:5px;background:#F3F4F6;border-radius:100px;overflow:hidden;">
                            <div class="prog-fill" data-w="<?= $pct ?>%" style="width:<?= $pct ?>%;background:<?= $col ?>;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- Gross total -->
                    <div class="sr-struct-total">
                        <span>Gross Monthly</span>
                        <span style="font-family:'DM Mono',monospace;font-weight:800;color:#182738;"><?= plCurrency($viewing['gross']) ?></span>
                    </div>
                </div>

                <!-- Deductions preview -->
                <div class="sr-section-head" style="margin-top:1.25rem;">
                    <span class="sr-section-pill sr-section-pill--ded"><i class="fas fa-minus-circle" style="font-size:.6rem;"></i> Est. Deductions</span>
                </div>
                <?php
                $estPaye    = round($viewing['gross'] * 0.20);
                $estPension = round($viewing['basic'] * 0.08);
                $estNet     = $viewing['gross'] - $estPaye - $estPension;
                ?>
                <div class="sr-ded-grid">
                    <?php foreach ([
                        ['PAYE Tax (est.)',       $estPaye,    '#EF4444'],
                        ['Pension (Employee 8%)', $estPension, '#A855F7'],
                    ] as [$l,$v,$c]): ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid #F9FAFB;font-size:.82rem;">
                        <span style="color:#6B7280;"><?= $l ?></span>
                        <span style="font-family:'DM Mono',monospace;font-weight:600;color:<?= $c ?>;">−<?= plCurrency($v) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:.625rem 0;font-size:.875rem;border-top:2px solid #E8EAF6;">
                        <span style="font-weight:700;color:#374151;">Est. Net Pay</span>
                        <span style="font-family:'DM Mono',monospace;font-weight:800;color:#1A6B3A;"><?= plCurrency($estNet) ?></span>
                    </div>
                </div>

                <!-- Edit actions -->
                <div class="sr-drawer-actions">
                    <button class="btn-gold" onclick="alert('Salary edit form coming once DB is connected.')">
                        <i class="fas fa-edit"></i> Edit Structure
                    </button>
                    <button class="btn-ghost" onclick="alert('Review workflow coming soon.')">
                        <i class="fas fa-star"></i> Propose Review
                    </button>
                </div>

            </div>
            <?php endif; ?>

            <!-- ── TAB: HISTORY ── -->
            <?php if ($activeTab === 'history'): ?>
            <div class="sr-drawer-body">
                <p style="font-size:.75rem;color:#9CA3AF;margin-bottom:1rem;">All salary changes for <?= htmlspecialchars($viewing['name'], ENT_QUOTES) ?></p>

                <div class="sr-history-timeline">
                    <?php foreach ($viewing['history'] as $i => $h):
                        $isLatest = ($i === 0);
                        $chgPos   = str_starts_with($h['change'], '+') && $h['change'] !== '+0.0%';
                    ?>
                    <div class="sr-hist-item <?= $isLatest ? 'sr-hist-item--latest' : '' ?>">
                        <div class="sr-hist-dot-wrap">
                            <div class="sr-hist-dot" style="background:<?= $isLatest ? '#FFA726' : '#E8EAF6' ?>;border-color:<?= $isLatest ? '#FFA726' : '#D1D5DB' ?>;"></div>
                            <?php if ($i < count($viewing['history']) - 1): ?>
                            <div class="sr-hist-line"></div>
                            <?php endif; ?>
                        </div>
                        <div class="sr-hist-card <?= $isLatest ? 'sr-hist-card--latest' : '' ?>">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.35rem;gap:.5rem;flex-wrap:wrap;">
                                <span class="sr-hist-date"><?= plDate($h['date'], 'd M Y') ?></span>
                                <span class="sr-incr-badge <?= $chgPos ? 'sr-incr-pos' : 'sr-incr-neu' ?>">
                                    <i class="fas fa-<?= $chgPos ? 'arrow-trend-up' : 'minus' ?>" style="font-size:.5rem;"></i>
                                    <?= htmlspecialchars($h['change'], ENT_QUOTES) ?>
                                </span>
                            </div>
                            <div class="sr-hist-gross"><?= plCurrency($h['gross']) ?> gross</div>
                            <div class="sr-hist-reason"><?= htmlspecialchars($h['reason'], ENT_QUOTES) ?></div>
                            <div class="sr-hist-by">Authorised by <?= htmlspecialchars($h['by'], ENT_QUOTES) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="sr-drawer-actions">
                    <button class="btn-ghost" onclick="alert('Full audit log coming once DB is connected.')">
                        <i class="fas fa-list"></i> Full Audit Log
                    </button>
                </div>
            </div>
            <?php endif; ?>

            <!-- ── TAB: DETAILS ── -->
            <?php if ($activeTab === 'details'): ?>
            <div class="sr-drawer-body">
                <p style="font-size:.75rem;color:#9CA3AF;margin-bottom:1rem;">Employment and compliance details</p>

                <?php
                $detailGroups = [
                    'Employment' => [
                        ['Department',    $viewing['dept']],
                        ['Grade Level',   $viewing['grade']],
                        ['Effective Date',plDate($viewing['effective'])],
                        ['Last Review',   plDate($viewing['last_review'])],
                        ['Status',        ucfirst($viewing['status'])],
                    ],
                    'Banking' => [
                        ['Bank',          $viewing['bank']],
                        ['Account No.',   $viewing['acct']],
                    ],
                    'Compliance' => [
                        ['Tax ID (FIRS)',  $viewing['tax_id']],
                        ['Pension PIN',    $viewing['pension_pin']],
                    ],
                ];
                foreach ($detailGroups as $groupName => $rows): ?>
                <div class="sr-detail-group">
                    <div class="sr-detail-group-head"><?= $groupName ?></div>
                    <?php foreach ($rows as [$l,$v]): ?>
                    <div class="sr-detail-row">
                        <span class="sr-detail-label"><?= $l ?></span>
                        <span class="sr-detail-val"><?= htmlspecialchars($v, ENT_QUOTES) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>

                <div class="sr-drawer-actions">
                    <button class="btn-ghost" onclick="alert('Edit employee details in the HR module.')">
                        <i class="fas fa-user-edit"></i> Edit in HR
                    </button>
                    <a href="payslips.php?search=<?= urlencode($viewing['name']) ?>" class="btn-ghost">
                        <i class="fas fa-file-invoice"></i> View Payslips
                    </a>
                </div>
            </div>
            <?php endif; ?>

        </div><!-- /sr-drawer -->
        <?php endif; ?>

    </div><!-- /sr-split -->

</div><!-- /sr-page -->

<!-- ═══════════════════════════════════════════════════════
     PAGE STYLES
═══════════════════════════════════════════════════════ -->
<style>

/* ── Page ────────────────────────────────────────────────── */
.sr-page {
    padding: 1.375rem 1.5rem 3rem;
    display: flex; flex-direction: column; gap: 1.125rem;
}

/* ── Header ──────────────────────────────────────────────── */
.sr-header {
    display: flex; align-items: center;
    justify-content: space-between;
    flex-wrap: wrap; gap: .875rem;
}
.sr-title {
    font-family: 'Playfair Display', serif;
    font-weight: 800; font-size: 1.5rem; color: #111827;
}
.sr-sub { font-size: .78rem; color: #9CA3AF; margin-top: .2rem; }

/* ── Stat strip ──────────────────────────────────────────── */
.sr-stat-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: .875rem;
}
.sr-stat-card { padding: 1.125rem; }
.sr-stat-icon {
    width: 38px; height: 38px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: .75rem;
}
.sr-stat-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem; font-weight: 700; color: #111827; line-height: 1.15;
}
.sr-stat-lbl { font-size: .72rem; color: #6B7280; font-weight: 600; margin-top: .2rem; }
.sr-stat-hint { font-size: .68rem; color: #9CA3AF; margin-top: .2rem; }

/* ── Distribution row ────────────────────────────────────── */
.sr-dist-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.125rem;
}
.sr-dist-card { padding: 1.25rem; }
.sr-dist-head { margin-bottom: 1rem; }
.sr-dist-title {
    font-family: 'Playfair Display', serif;
    font-weight: 700; font-size: .95rem; color: #111827;
}
.sr-dist-sub { font-size: .72rem; color: #9CA3AF; margin-top: .15rem; }

.sr-grade-grid {
    display: flex; flex-direction: column; gap: .5rem;
}
.sr-grade-item {
    display: grid;
    grid-template-columns: 72px 1fr 36px;
    align-items: center; gap: .5rem;
}
.sr-grade-pill {
    display: flex; align-items: center; justify-content: space-between;
    padding: .25rem .5rem;
    border-radius: 8px; border-width: 1.5px; border-style: solid;
}
.sr-grade-label { font-family: 'DM Mono', monospace; font-size: .72rem; font-weight: 700; }
.sr-grade-count { font-family: 'DM Mono', monospace; font-size: .72rem; font-weight: 600; }
.sr-grade-bar-wrap { flex: 1; }
.sr-grade-pct { font-family: 'DM Mono', monospace; font-size: .67rem; color: #9CA3AF; text-align: right; }

.sr-dept-row {
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: .625rem; margin-bottom: .375rem;
}
.sr-dept-name { font-size: .8rem; font-weight: 600; color: #374151; }
.sr-dept-meta { font-size: .67rem; color: #9CA3AF; margin-top: .1rem; }
.sr-dept-val { font-family: 'DM Mono', monospace; font-size: .78rem; font-weight: 700; color: #111827; }
.sr-dept-pct { font-family: 'DM Mono', monospace; font-size: .67rem; color: #9CA3AF; text-align: right; margin-top: .1rem; }

/* ── Filters ─────────────────────────────────────────────── */
.sr-filters {
    display: flex; align-items: center; gap: .875rem; flex-wrap: wrap;
}
.sr-filter-form {
    flex: 1; min-width: 0;
    display: flex; align-items: center; gap: .75rem; flex-wrap: wrap;
}
.sr-search-wrap { position: relative; flex: 1; min-width: 200px; }
.sr-search-icon {
    position: absolute; left: .875rem; top: 50%;
    transform: translateY(-50%); color: #9CA3AF;
    font-size: .75rem; pointer-events: none;
}
.sr-search-input {
    width: 100%; padding: .6rem .875rem .6rem 2.5rem;
    border: 1.5px solid #E5E7EB; border-radius: 10px;
    font-size: .84rem; font-family: 'DM Sans', sans-serif;
    outline: none; transition: border-color .2s, box-shadow .2s;
    background: #fff; color: #111827;
}
.sr-search-input:focus {
    border-color: var(--navy-light);
    box-shadow: 0 0 0 3px rgba(44,82,130,.1);
}
.sr-search-clear {
    position: absolute; right: .625rem; top: 50%; transform: translateY(-50%);
    background: #E5E7EB; border: none; border-radius: 50%;
    width: 18px; height: 18px; display: flex; align-items: center;
    justify-content: center; cursor: pointer; font-size: .6rem; color: #6B7280;
}
.sr-pills {
    display: flex; gap: .4rem; overflow-x: auto;
    padding-bottom: 2px; flex-shrink: 0;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.sr-pills::-webkit-scrollbar { display: none; }
.sr-pill {
    display: inline-flex; align-items: center;
    padding: .375rem .875rem; border-radius: 100px;
    font-size: .76rem; font-weight: 600; white-space: nowrap;
    text-decoration: none; background: #fff; color: #6B7280;
    border: 1.5px solid #E5E7EB; transition: all .18s;
}
.sr-pill:hover { border-color: var(--navy); color: var(--navy); }
.sr-pill--active { background: var(--navy); color: #fff !important; border-color: var(--navy) !important; }
.sr-grade-select {
    padding: .575rem .875rem;
    border: 1.5px solid #E5E7EB; border-radius: 10px;
    font-size: .82rem; font-family: 'DM Sans', sans-serif;
    outline: none; background: #fff; color: #374151;
    cursor: pointer; flex-shrink: 0;
    transition: border-color .2s;
}
.sr-grade-select:focus { border-color: var(--navy-light); }
.sr-result-count { font-size: .75rem; color: #9CA3AF; white-space: nowrap; flex-shrink: 0; }

/* ── Split layout ────────────────────────────────────────── */
.sr-split {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.125rem;
    align-items: start;
}
.sr-split--open { grid-template-columns: 1fr 360px; }

/* ── Table panel ─────────────────────────────────────────── */
.sr-grade-tag {
    display: inline-flex;
    font-family: 'DM Mono', monospace;
    font-size: .72rem; font-weight: 700;
    padding: .2rem .6rem; border-radius: 7px;
    border-width: 1.5px; border-style: solid; white-space: nowrap;
}
.sr-incr-badge {
    display: inline-flex; align-items: center; gap: .3rem;
    font-family: 'DM Mono', monospace;
    font-size: .7rem; font-weight: 700;
    padding: .2rem .6rem; border-radius: 100px;
    white-space: nowrap;
}
.sr-incr-pos { background: #DCFCE7; color: #16A34A; }
.sr-incr-neu { background: #F3F4F6; color: #6B7280; }
.sr-view-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 8px;
    background: var(--navy-xlight); color: var(--navy);
    text-decoration: none; font-size: .72rem;
    transition: all .15s;
}
.sr-view-btn:hover { background: var(--navy); color: #fff; }
.sr-row { cursor: pointer; }
.sr-row:hover td { background: #F8F9FF !important; }
.sr-row--active td { background: #EEF2FF !important; }
.sr-row--active td:first-child { border-left: 3px solid var(--navy); }
.sr-tfoot td {
    background: #F5F6FF !important;
    border-top: 2px solid #E8EAF6 !important;
    border-bottom: none !important;
}

/* ── Drawer ──────────────────────────────────────────────── */
.sr-drawer {
    position: sticky; top: calc(64px + 1.375rem);
    max-height: calc(100vh - 64px - 2.75rem);
    overflow-y: auto; border-radius: 20px;
    background: #fff;
    border: 1px solid var(--border);
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    display: flex; flex-direction: column;
    scrollbar-width: thin; scrollbar-color: #b0bec5 transparent;
}
.sr-drawer-close { display: none; }

.sr-drawer-hero {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    padding: 1.375rem;
    position: relative; overflow: hidden;
    flex-shrink: 0;
}
.sr-drawer-glow {
    position: absolute; top: -30px; right: -30px;
    width: 110px; height: 110px; border-radius: 50%;
    background: radial-gradient(#FFA726, transparent);
    opacity: .12; pointer-events: none;
}
.sr-drawer-name {
    font-family: 'Playfair Display', serif;
    font-weight: 800; font-size: 1rem; color: #fff;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.sr-drawer-role { font-size: .73rem; color: rgba(255,255,255,.6); margin-top: .1rem; }
.sr-drawer-dept { font-size: .68rem; color: rgba(255,255,255,.4); margin-top: .15rem; }
.sr-grade-hero-tag {
    display: inline-flex; align-items: center;
    font-family: 'DM Mono', monospace;
    font-size: .72rem; font-weight: 700;
    padding: .25rem .75rem; border-radius: 9px;
    white-space: nowrap; flex-shrink: 0; align-self: flex-start;
    margin-top: .25rem;
}
.sr-drawer-quick {
    display: flex; align-items: center; gap: 0;
    margin-top: 1rem;
    background: rgba(255,255,255,.08);
    border-radius: 12px; overflow: hidden;
}
.sr-drawer-quick-item { flex: 1; padding: .625rem .75rem; }
.sr-drawer-quick-sep {
    width: 1px; background: rgba(255,255,255,.12);
    align-self: stretch;
}
.sr-drawer-quick-label {
    font-size: .6rem; font-weight: 700; letter-spacing: .1em;
    text-transform: uppercase; color: rgba(255,255,255,.4); margin-bottom: .2rem;
}
.sr-drawer-quick-val {
    font-family: 'DM Mono', monospace;
    font-size: .8rem; font-weight: 700; color: #fff;
}

/* Tabs */
.sr-tabs {
    display: flex; border-bottom: 1px solid #F3F4F6;
    flex-shrink: 0;
}
.sr-tab {
    flex: 1; display: flex; align-items: center; justify-content: center;
    gap: .35rem; padding: .75rem .5rem;
    font-size: .76rem; font-weight: 600; color: #6B7280;
    text-decoration: none; border-bottom: 2px solid transparent;
    transition: all .18s; text-align: center;
}
.sr-tab:hover { color: var(--navy); background: #F8F9FF; }
.sr-tab--active { color: var(--navy); border-bottom-color: var(--navy); background: #F8F9FF; }

/* Drawer body */
.sr-drawer-body { padding: 1.125rem 1.25rem; flex: 1; }

.sr-section-head { margin-bottom: .625rem; }
.sr-section-pill {
    display: inline-flex; align-items: center; gap: .35rem;
    font-size: .65rem; font-weight: 700;
    letter-spacing: .1em; text-transform: uppercase;
    padding: .3rem .75rem; border-radius: 8px;
}
.sr-section-pill--earn { background: #EEF0FF; color: #182738; }
.sr-section-pill--ded  { background: #FFF3F0; color: #B91C1C; }

.sr-structure-grid { display: flex; flex-direction: column; gap: .75rem; }
.sr-struct-row { }
.sr-struct-total {
    display: flex; justify-content: space-between; align-items: center;
    padding: .625rem 0; border-top: 2px solid #E8EAF6;
    font-size: .875rem; font-weight: 700; color: #374151;
    margin-top: .25rem;
}
.sr-ded-grid { display: flex; flex-direction: column; }

.sr-drawer-actions {
    display: flex; gap: .625rem; flex-wrap: wrap;
    margin-top: 1.25rem; padding-top: 1rem;
    border-top: 1px solid #F3F4F6;
}

/* History timeline */
.sr-history-timeline { display: flex; flex-direction: column; }
.sr-hist-item { display: flex; gap: .75rem; }
.sr-hist-dot-wrap {
    display: flex; flex-direction: column; align-items: center;
    flex-shrink: 0; padding-top: .25rem;
}
.sr-hist-dot {
    width: 12px; height: 12px; border-radius: 50%;
    border-width: 2px; border-style: solid;
    flex-shrink: 0;
}
.sr-hist-line {
    flex: 1; width: 2px; background: #E8EAF6;
    margin: .25rem 0; min-height: 16px;
}
.sr-hist-card {
    flex: 1; padding: .75rem 1rem;
    border-radius: 12px;
    border: 1px solid #F3F4F6;
    margin-bottom: .625rem;
    background: #FAFBFE;
}
.sr-hist-card--latest {
    background: #EEF2FF;
    border-color: rgba(24,39,56,.1);
}
.sr-hist-date {
    font-family: 'DM Mono', monospace;
    font-size: .72rem; font-weight: 600; color: #374151;
}
.sr-hist-gross {
    font-family: 'DM Mono', monospace;
    font-size: .84rem; font-weight: 700; color: #182738;
    margin-top: .25rem;
}
.sr-hist-reason { font-size: .76rem; color: #374151; margin-top: .2rem; }
.sr-hist-by { font-size: .67rem; color: #9CA3AF; margin-top: .15rem; }

/* Details tab */
.sr-detail-group { margin-bottom: 1rem; }
.sr-detail-group-head {
    font-size: .65rem; font-weight: 700;
    letter-spacing: .1em; text-transform: uppercase;
    color: #9CA3AF; margin-bottom: .5rem;
    padding-bottom: .35rem; border-bottom: 1px solid #F3F4F6;
}
.sr-detail-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: .45rem 0; border-bottom: 1px solid #F9FAFB;
    gap: .5rem;
}
.sr-detail-label { font-size: .8rem; color: #6B7280; }
.sr-detail-val {
    font-size: .8rem; font-weight: 600; color: #111827;
    font-family: 'DM Mono', monospace; text-align: right;
}

/* ── Responsive ─────────────────────────────────────────── */
@media (max-width: 1279px) {
    .sr-split--open { grid-template-columns: 1fr 320px; }
}
@media (max-width: 1099px) {
    .sr-stat-strip { grid-template-columns: repeat(2, 1fr); }
    .sr-dist-row   { grid-template-columns: 1fr; }
}
@media (max-width: 1023px) {
    .sr-split--open { grid-template-columns: 1fr; }
    /* Drawer becomes a fixed overlay on tablet/mobile */
    .sr-drawer {
        position: fixed;
        inset: 0; top: 64px;
        z-index: 90;
        border-radius: 0;
        max-height: none;
        overflow-y: auto;
    }
    .sr-drawer-close {
        display: flex; align-items: center; justify-content: center;
        position: fixed; top: 72px; right: 1rem; z-index: 100;
        width: 34px; height: 34px;
        background: var(--navy); color: #fff; border-radius: 50%;
        font-size: .8rem; text-decoration: none;
        box-shadow: 0 4px 12px rgba(0,0,0,.2);
    }
}
@media (max-width: 767px) {
    .sr-page { padding: .875rem .875rem 3rem; gap: 1rem; }
    .sr-stat-strip { grid-template-columns: 1fr 1fr; gap: .625rem; }
    .hide-sm { display: none !important; }
}
@media (max-width: 479px) {
    .sr-stat-strip { grid-template-columns: 1fr 1fr; }
    .sr-filters { flex-direction: column; align-items: stretch; }
    .sr-filter-form { flex-direction: column; }
    .sr-pills { flex-wrap: nowrap; }
}

/* ── Print ───────────────────────────────────────────────── */
@media print {
    .sidebar, .topbar, .sr-header, .sr-stat-strip,
    .sr-dist-row, .sr-filters,
    .sr-view-btn, .sr-drawer-actions,
    .sr-drawer-close, .sr-tabs { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .sr-page { padding: 0 !important; }
    .sr-split { display: block !important; }
    .sr-drawer {
        position: static !important; max-height: none !important;
        box-shadow: none !important; border: none !important;
        overflow: visible !important;
    }
}
</style>

<?= plGsap() ?>