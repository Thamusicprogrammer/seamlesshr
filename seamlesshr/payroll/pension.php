<?php
// ============================================================
//  payroll/pension.php — Pension Remittance (CPS / PenCom)
//  Candlelight Foundation Payroll System
// ============================================================
require_once '_shared.php';
payrollGuard();
$u = plUser();

// ── URL params ─────────────────────────────────────────────────
$selectedMon = $_GET['mon']    ?? '2025-05';
$activeTab   = $_GET['tab']    ?? 'summary';   // summary | staff | pfa | history
$viewAdvice  = $_GET['advice'] ?? '';          // month key → generate remittance advice

// ── Monthly periods ────────────────────────────────────────────
$months = [
    '2025-05' => ['label'=>'May 2025',      'pay_date'=>'2025-05-25','due_date'=>'2025-06-03','status'=>'remitted','remit_date'=>'2025-06-02'],
    '2025-04' => ['label'=>'April 2025',    'pay_date'=>'2025-04-25','due_date'=>'2025-05-05','status'=>'remitted','remit_date'=>'2025-05-03'],
    '2025-03' => ['label'=>'March 2025',    'pay_date'=>'2025-03-25','due_date'=>'2025-04-03','status'=>'remitted','remit_date'=>'2025-04-02'],
    '2025-02' => ['label'=>'February 2025', 'pay_date'=>'2025-02-25','due_date'=>'2025-03-06','status'=>'remitted','remit_date'=>'2025-03-05'],
    '2025-01' => ['label'=>'January 2025',  'pay_date'=>'2025-01-25','due_date'=>'2025-02-04','status'=>'remitted','remit_date'=>'2025-02-03'],
    '2025-06' => ['label'=>'June 2025',     'pay_date'=>'2025-06-25','due_date'=>'2025-07-03','status'=>'pending', 'remit_date'=>null],
];

$mon     = $months[$selectedMon] ?? $months['2025-05'];
$isPast  = ($mon['status'] === 'remitted');

// ── PFA colour map ─────────────────────────────────────────────
$pfaColors = [
    'Stanbic IBTC Pension' => ['#FFA726','#FFF8EE'],
    'ARM Pension'          => ['#182738','#E8EAF6'],
    'Leadway Pension'      => ['#8E24AA','#F3E5F5'],
    'AIICO Pension'        => ['#1565C0','#E3F2FD'],
    'Zenith Pension'       => ['#1A6B3A','#E8F5EE'],
];
function pfaColor(string $pfa, int $i = 0): string {
    global $pfaColors;
    return $pfaColors[$pfa][$i] ?? ($i === 0 ? '#6B7280' : '#F3F4F6');
}

// ── Staff pension data ─────────────────────────────────────────
// Employee: 8% of basic | Employer: 10% of basic | Total: 18%
$staffList = [
    ['id'=>1,  'name'=>'David Adeleke',  'role'=>'Finance Manager',          'dept'=>'Finance',         'grade'=>'GL14','basic'=>680000,'pfa'=>'Stanbic IBTC Pension','pin'=>'PEN-GT-00124','bank'=>'GTBank',  'enrolled'=>'2022-07-01','status'=>'active'],
    ['id'=>2,  'name'=>'Bayo Nwosu',     'role'=>'Head of Therapy',          'dept'=>'Therapy Services','grade'=>'GL14','basic'=>656000,'pfa'=>'ARM Pension',         'pin'=>'PEN-AC-00235','bank'=>'Access',  'enrolled'=>'2022-07-01','status'=>'active'],
    ['id'=>3,  'name'=>'Amaka Okonkwo',  'role'=>'Head of Special Education','dept'=>'Special Ed',      'grade'=>'GL13','basic'=>640000,'pfa'=>'Leadway Pension',     'pin'=>'PEN-ZN-00346','bank'=>'Zenith',  'enrolled'=>'2022-07-01','status'=>'active'],
    ['id'=>4,  'name'=>'Ifeoma Okeke',   'role'=>'HR Manager',               'dept'=>'Human Resources', 'grade'=>'GL13','basic'=>632000,'pfa'=>'ARM Pension',         'pin'=>'PEN-UB-00457','bank'=>'UBA',     'enrolled'=>'2022-07-01','status'=>'active'],
    ['id'=>5,  'name'=>'Chioma Ibe',     'role'=>'Senior Office Manager',    'dept'=>'Administration',  'grade'=>'GL12','basic'=>600000,'pfa'=>'AIICO Pension',       'pin'=>'PEN-FB-00568','bank'=>'First',   'enrolled'=>'2023-01-01','status'=>'active'],
    ['id'=>6,  'name'=>'Sola Ojo',       'role'=>'Accountant',               'dept'=>'Finance',         'grade'=>'GL10','basic'=>440000,'pfa'=>'Stanbic IBTC Pension','pin'=>'PEN-GT-00679','bank'=>'GTBank',  'enrolled'=>'2023-07-01','status'=>'active'],
    ['id'=>7,  'name'=>'Miriam Dike',    'role'=>'Payroll Officer',          'dept'=>'Finance',         'grade'=>'GL09','basic'=>384000,'pfa'=>'Zenith Pension',      'pin'=>'PEN-ZN-00790','bank'=>'Zenith',  'enrolled'=>'2023-01-01','status'=>'active'],
    ['id'=>8,  'name'=>'Fatima Kabiru',  'role'=>'Teaching Assistant',       'dept'=>'Special Ed',      'grade'=>'GL07','basic'=>272000,'pfa'=>'ARM Pension',         'pin'=>'PEN-AC-00891','bank'=>'Access',  'enrolled'=>'2023-09-01','status'=>'active'],
    ['id'=>9,  'name'=>'Ngozi Adeleke',  'role'=>'Classroom Assistant',      'dept'=>'Special Ed',      'grade'=>'GL06','basic'=>248000,'pfa'=>'Leadway Pension',     'pin'=>'PEN-UB-00902','bank'=>'UBA',     'enrolled'=>'2023-03-01','status'=>'active'],
    ['id'=>10, 'name'=>'Tunde Bello',    'role'=>'Therapy Liaison Officer',  'dept'=>'Therapy Services','grade'=>'GL08','basic'=>312000,'pfa'=>'AIICO Pension',       'pin'=>'PEN-FB-01013','bank'=>'First',   'enrolled'=>'2023-06-01','status'=>'active'],
];

// Compute contribution for each staff member
foreach ($staffList as &$s) {
    $s['employee_contrib'] = round($s['basic'] * 0.08);
    $s['employer_contrib'] = round($s['basic'] * 0.10);
    $s['total_contrib']    = $s['employee_contrib'] + $s['employer_contrib'];
}
unset($s);

// ── Aggregate totals ───────────────────────────────────────────
$totalBasic    = array_sum(array_column($staffList, 'basic'));
$totalEmployee = array_sum(array_column($staffList, 'employee_contrib'));
$totalEmployer = array_sum(array_column($staffList, 'employer_contrib'));
$totalContrib  = $totalEmployee + $totalEmployer;
$staffCount    = count($staffList);

// ── Monthly history (for history tab + chart) ──────────────────
$monthlyHistory = [
    '2025-01' => ['employee'=>1369600,'employer'=>1712000,'total'=>3081600,'status'=>'remitted'],
    '2025-02' => ['employee'=>1438400,'employer'=>1798000,'total'=>3236400,'status'=>'remitted'],
    '2025-03' => ['employee'=>1438400,'employer'=>1798000,'total'=>3236400,'status'=>'remitted'],
    '2025-04' => ['employee'=>1473600,'employer'=>1842000,'total'=>3315600,'status'=>'remitted'],
    '2025-05' => ['employee'=>$totalEmployee,'employer'=>$totalEmployer,'total'=>$totalContrib,'status'=>'remitted'],
    '2025-06' => ['employee'=>0,'employer'=>0,'total'=>0,'status'=>'pending'],
];
$ytdTotal = array_sum(array_column(array_filter($monthlyHistory, fn($m) => $m['total'] > 0), 'total'));

// ── PFA breakdown ──────────────────────────────────────────────
$pfaBreakdown = [];
foreach ($staffList as $s) {
    $pfa = $s['pfa'];
    if (!isset($pfaBreakdown[$pfa])) {
        $pfaBreakdown[$pfa] = ['staff'=>0,'employee'=>0,'employer'=>0,'total'=>0,'members'=>[]];
    }
    $pfaBreakdown[$pfa]['staff']++;
    $pfaBreakdown[$pfa]['employee'] += $s['employee_contrib'];
    $pfaBreakdown[$pfa]['employer'] += $s['employer_contrib'];
    $pfaBreakdown[$pfa]['total']    += $s['total_contrib'];
    $pfaBreakdown[$pfa]['members'][] = $s['name'];
}
arsort($pfaBreakdown);

// ── Chart data ─────────────────────────────────────────────────
$chartLabels   = [];
$chartEmployee = [];
$chartEmployer = [];
foreach ($monthlyHistory as $mk => $mv) {
    if ($mv['total'] > 0) {
        $chartLabels[]   = substr($months[$mk]['label'] ?? $mk, 0, 3);
        $chartEmployee[] = $mv['employee'];
        $chartEmployer[] = $mv['employer'];
    }
}

// Doughnut: employee vs employer split (current month)
$donutData   = [$totalEmployee, $totalEmployer];
$donutLabels = ['Employee (8%)', 'Employer (10%)'];

// ── Status config ──────────────────────────────────────────────
$statusCfg = [
    'remitted' => ['bg'=>'#DCFCE7','text'=>'#16A34A','icon'=>'check-circle','label'=>'Remitted'],
    'pending'  => ['bg'=>'#FFF3E0','text'=>'#E65100','icon'=>'clock',       'label'=>'Pending'],
    'overdue'  => ['bg'=>'#FFF5F5','text'=>'#EF4444','icon'=>'exclamation-circle','label'=>'Overdue'],
];

// ── Advice doc ─────────────────────────────────────────────────
$advicePeriod = null;
if ($viewAdvice && isset($months[$viewAdvice])) {
    $advicePeriod = [
        'key'   => $viewAdvice,
        'mon'   => $months[$viewAdvice],
        'label' => $months[$viewAdvice]['label'],
    ];
}

function adviceRef(string $mk): string {
    return 'CLSN-PEN-'.strtoupper(str_replace('-','',$mk));
}

echo plHead('Pension');
?>
<body>

<?= plSidebar('pension') ?>

<div class="main-content">
<?= plTopbar('Pension') ?>

<div class="pn-page page-content">

    <!-- ══════════════════════════════════════════════════════
         BANNER
    ══════════════════════════════════════════════════════ -->
    <div class="pn-banner anim">
        <div class="pn-banner-glow pn-banner-glow-1"></div>
        <div class="pn-banner-glow pn-banner-glow-2"></div>

        <div class="pn-banner-inner">
            <div>
                <div class="pn-banner-eyebrow">
                    <i class="fas fa-shield-halved" style="margin-right:.4rem;opacity:.7;"></i>
                    National Pension Commission · Contributory Pension Scheme
                </div>
                <h1 class="pn-banner-title"><?= htmlspecialchars($mon['label'], ENT_QUOTES) ?> Pension</h1>
                <p class="pn-banner-sub">
                    Due within 7 working days of pay date &nbsp;·&nbsp;
                    <strong style="color:rgba(255,255,255,.9);">By <?= plDate($mon['due_date']) ?></strong>
                    &nbsp;·&nbsp; PenCom Reg: <strong style="color:rgba(255,255,255,.9);">CLSN-PEN-2019-0041</strong>
                </p>
            </div>
            <div style="display:flex;align-items:center;gap:1.25rem;flex-shrink:0;flex-wrap:wrap;">
                <div style="text-align:right;">
                    <div class="pn-banner-kpi-label">YTD Remitted</div>
                    <div class="pn-banner-kpi"><?= plCurrency($ytdTotal) ?></div>
                </div>
                <div style="display:flex;gap:.625rem;">
                    <?php if (!$isPast): ?>
                    <button class="btn-gold" onclick="alert('Remittance processing coming once DB is connected.')">
                        <i class="fas fa-paper-plane"></i><span class="hide-sm"> Remit Now</span>
                    </button>
                    <?php else: ?>
                    <a href="?mon=<?= $selectedMon ?>&advice=<?= $selectedMon ?>&tab=<?= $activeTab ?>" class="btn-gold">
                        <i class="fas fa-file-alt"></i><span class="hide-sm"> View Advice</span>
                    </a>
                    <?php endif; ?>
                    <button class="btn-ghost" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff;"
                            onclick="window.print()">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Month pills -->
        <div class="pn-mon-pills">
            <?php foreach (array_reverse($months, true) as $mk => $mv):
                $sc = $statusCfg[$mv['status']] ?? $statusCfg['pending'];
            ?>
            <a href="?mon=<?= $mk ?>&tab=<?= $activeTab ?>"
               class="pn-mon-pill <?= $selectedMon === $mk ? 'pn-mon-pill--active' : '' ?>">
                <?= htmlspecialchars($mv['label'], ENT_QUOTES) ?>
                <?php if ($mv['status'] === 'remitted'): ?>
                <span class="pn-mon-dot pn-mon-dot--done"></span>
                <?php elseif ($mv['status'] === 'pending'): ?>
                <span class="pn-mon-dot pn-mon-dot--pending"></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════
         STAT STRIP
    ══════════════════════════════════════════════════════ -->
    <div class="pn-stat-strip">
        <?php foreach ([
            ['Employee (8%)',  plCurrency($totalEmployee), 'user',         '#182738','#E8EAF6', '8% of basic per staff'],
            ['Employer (10%)', plCurrency($totalEmployer), 'building',     '#8E24AA','#F3E5F5', '10% of basic — CLSN share'],
            ['Total Remittable',plCurrency($totalContrib), 'piggy-bank',   '#1A6B3A','#E8F5EE', 'Combined 18% of basic'],
            ['Staff Enrolled', $staffCount,                'users-check',  '#E65100','#FFF3E0', 'Active RSA holders'],
        ] as [$lbl,$val,$ico,$col,$bg,$hint]): ?>
        <div class="stat-card pn-stat-card anim">
            <div class="pn-stat-icon" style="background:<?= $bg ?>;">
                <i class="fas fa-<?= $ico ?>" style="color:<?= $col ?>;font-size:.9rem;"></i>
            </div>
            <div class="pn-stat-val"><?= $val ?></div>
            <div class="pn-stat-lbl"><?= $lbl ?></div>
            <div class="pn-stat-hint"><?= $hint ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ══════════════════════════════════════════════════════
         CHARTS ROW — Trend bar + Doughnut
    ══════════════════════════════════════════════════════ -->
    <div class="pn-charts-row anim">

        <!-- Contribution trend -->
        <div class="card pn-chart-card">
            <div class="pn-chart-head">
                <div>
                    <h3 class="pn-section-title">Contribution Trend</h3>
                    <p class="pn-section-sub">Monthly employee vs employer — <?= date('Y') ?></p>
                </div>
                <div class="pn-chart-legend">
                    <span><span class="pn-legend-dot" style="background:#182738;"></span>Employee</span>
                    <span><span class="pn-legend-dot" style="background:#FFA726;"></span>Employer</span>
                </div>
            </div>
            <canvas id="pensionTrendChart" height="120"></canvas>
        </div>

        <!-- Doughnut: split -->
        <div class="card pn-donut-card">
            <div style="padding:1.125rem 1.25rem;border-bottom:1px solid #F3F4F6;">
                <h3 class="pn-section-title">Contribution Split</h3>
                <p class="pn-section-sub"><?= htmlspecialchars($mon['label'], ENT_QUOTES) ?></p>
            </div>
            <div class="pn-donut-wrap">
                <div class="pn-donut-canvas-wrap">
                    <canvas id="pensionDonutChart" width="160" height="160"></canvas>
                    <div class="pn-donut-center">
                        <div class="pn-donut-center-val"><?= plCurrency($totalContrib) ?></div>
                        <div class="pn-donut-center-lbl">Total</div>
                    </div>
                </div>
                <div class="pn-donut-legend">
                    <?php foreach ([
                        ['Employee (8%)', $totalEmployee, '#182738','#E8EAF6'],
                        ['Employer (10%)',$totalEmployer, '#FFA726','#FFF8EE'],
                    ] as [$lbl,$val,$col,$bg]): ?>
                    <div class="pn-donut-legend-row">
                        <div style="display:flex;align-items:center;gap:.5rem;flex:1;min-width:0;">
                            <span class="pn-legend-dot" style="background:<?= $col ?>;flex-shrink:0;"></span>
                            <span style="font-size:.78rem;color:#374151;"><?= $lbl ?></span>
                        </div>
                        <span style="font-family:'DM Mono',monospace;font-size:.78rem;font-weight:700;color:#111827;"><?= plCurrency($val) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <div class="pn-donut-legend-row pn-donut-legend-total">
                        <span style="font-weight:700;font-size:.8rem;color:#374151;">Total (18%)</span>
                        <span style="font-family:'DM Mono',monospace;font-size:.82rem;font-weight:800;color:#182738;"><?= plCurrency($totalContrib) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Remittance status card -->
        <div class="card pn-status-card">
            <div style="padding:1.125rem 1.25rem;border-bottom:1px solid #F3F4F6;">
                <h3 class="pn-section-title">Remittance Status</h3>
                <p class="pn-section-sub">Recent 5 months</p>
            </div>
            <div style="padding:.5rem 0;">
                <?php foreach (array_slice($months, 0, 5, true) as $mk => $mv):
                    $sc = $statusCfg[$mv['status']] ?? $statusCfg['pending'];
                    $hd = $monthlyHistory[$mk] ?? null;
                ?>
                <div class="pn-status-row">
                    <div style="flex:1;min-width:0;">
                        <div class="pn-status-period"><?= htmlspecialchars($mv['label'], ENT_QUOTES) ?></div>
                        <div class="pn-status-date">
                            <?php if ($mv['remit_date']): ?>
                                Remitted <?= plDate($mv['remit_date']) ?>
                            <?php else: ?>
                                Due <?= plDate($mv['due_date']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <?php if ($hd && $hd['total'] > 0): ?>
                        <div class="pn-status-amount"><?= plCurrency($hd['total']) ?></div>
                        <?php else: ?>
                        <div class="pn-status-tbd">TBD</div>
                        <?php endif; ?>
                        <span class="badge" style="background:<?= $sc['bg'] ?>;color:<?= $sc['text'] ?>;margin-top:.2rem;">
                            <i class="fas fa-<?= $sc['icon'] ?>" style="font-size:.55rem;"></i> <?= $sc['label'] ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <!-- ══════════════════════════════════════════════════════
         TAB BAR
    ══════════════════════════════════════════════════════ -->
    <div class="pn-tab-bar anim">
        <?php foreach ([
            ['summary', 'table-list',        'Monthly Summary'],
            ['staff',   'users',             'Per-Staff Schedule'],
            ['pfa',     'building-columns',  'By PFA'],
            ['history', 'clock-rotate-left', 'History'],
        ] as [$tk,$ico,$tlbl]): ?>
        <a href="?mon=<?= $selectedMon ?>&tab=<?= $tk ?>"
           class="pn-tab <?= $activeTab === $tk ? 'pn-tab--active' : '' ?>">
            <i class="fas fa-<?= $ico ?>" style="font-size:.75rem;"></i>
            <span class="hide-xs"><?= $tlbl ?></span>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- ══════════════════════════════════════════════════════
         TAB: MONTHLY SUMMARY
    ══════════════════════════════════════════════════════ -->
    <?php if ($activeTab === 'summary'): ?>
    <div class="card overflow-hidden anim">
        <div class="pn-table-topbar">
            <div>
                <h3 class="pn-section-title"><?= htmlspecialchars($mon['label'], ENT_QUOTES) ?> — Contribution Summary</h3>
                <p class="pn-section-sub">
                    Employee 8% + Employer 10% = 18% of basic salary each
                </p>
            </div>
            <div style="display:flex;gap:.5rem;flex-shrink:0;">
                <?php if ($isPast): ?>
                <a href="?mon=<?= $selectedMon ?>&advice=<?= $selectedMon ?>&tab=summary"
                   class="btn-primary">
                    <i class="fas fa-file-alt"></i><span class="hide-sm"> Remittance Advice</span>
                </a>
                <?php endif; ?>
                <button class="btn-ghost" onclick="alert('Export to Excel coming once DB is connected.')">
                    <i class="fas fa-file-export"></i><span class="hide-sm"> Export</span>
                </button>
            </div>
        </div>

        <!-- Contribution rate explainer -->
        <div class="pn-rate-strip">
            <div class="pn-rate-item">
                <div class="pn-rate-circle" style="border-color:#182738;color:#182738;">8%</div>
                <div>
                    <div class="pn-rate-label">Employee</div>
                    <div class="pn-rate-sub">Deducted from gross</div>
                </div>
            </div>
            <div class="pn-rate-plus"><i class="fas fa-plus" style="color:#9CA3AF;font-size:.75rem;"></i></div>
            <div class="pn-rate-item">
                <div class="pn-rate-circle" style="border-color:#FFA726;color:#FFA726;">10%</div>
                <div>
                    <div class="pn-rate-label">Employer</div>
                    <div class="pn-rate-sub">CLSN contribution</div>
                </div>
            </div>
            <div class="pn-rate-plus"><i class="fas fa-equals" style="color:#9CA3AF;font-size:.75rem;"></i></div>
            <div class="pn-rate-item">
                <div class="pn-rate-circle" style="border-color:#1A6B3A;color:#1A6B3A;">18%</div>
                <div>
                    <div class="pn-rate-label">Total RSA Credit</div>
                    <div class="pn-rate-sub">Per employee per month</div>
                </div>
            </div>
            <div class="pn-rate-sep"></div>
            <div style="text-align:right;">
                <div class="pn-rate-label">This month total</div>
                <div style="font-family:'Playfair Display',serif;font-size:1.25rem;font-weight:800;color:#182738;"><?= plCurrency($totalContrib) ?></div>
            </div>
        </div>

        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:680px;">
                <thead>
                    <!-- Group header -->
                    <tr class="pn-th-group-row">
                        <th colspan="3" style="background:transparent;border-bottom:none;"></th>
                        <th colspan="1" class="pn-th-group" style="background:#EEF0FF;color:#182738;">Basis</th>
                        <th colspan="2" class="pn-th-group" style="background:#E8F5EE;color:#1A6B3A;">Contributions</th>
                        <th colspan="1" class="pn-th-group" style="background:#F5F0FF;color:#8E24AA;">Total</th>
                        <th colspan="1" style="background:transparent;border-bottom:none;"></th>
                    </tr>
                    <tr>
                        <th style="padding-left:1.25rem;width:36px;">
                            <input type="checkbox" style="accent-color:var(--navy);cursor:pointer;"
                                   onchange="document.querySelectorAll('.pn-row-cb').forEach(c=>c.checked=this.checked)">
                        </th>
                        <th>Staff Member</th>
                        <th>PFA</th>
                        <th style="text-align:right;background:#EEF0FF;">Basic Salary</th>
                        <th style="text-align:right;background:#EDF7F0;">Employee (8%)</th>
                        <th style="text-align:right;background:#EDF7F0;">Employer (10%)</th>
                        <th style="text-align:right;background:#F5F0FF;">Total (18%)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staffList as $s): ?>
                    <tr>
                        <td style="padding-left:1.25rem;">
                            <input type="checkbox" class="pn-row-cb" checked style="accent-color:var(--navy);cursor:pointer;">
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:.625rem;">
                                <img src="<?= plAvatar($s['name']) ?>"
                                     style="width:32px;height:32px;border-radius:9px;object-fit:cover;flex-shrink:0;border:1.5px solid rgba(24,39,56,.08);">
                                <div>
                                    <div style="font-weight:600;font-size:.84rem;color:#111827;"><?= htmlspecialchars($s['name'], ENT_QUOTES) ?></div>
                                    <div style="font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($s['dept'], ENT_QUOTES) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:.4rem;">
                                <span style="width:7px;height:7px;border-radius:50%;background:<?= pfaColor($s['pfa'],0) ?>;flex-shrink:0;"></span>
                                <span style="font-size:.76rem;color:#374151;font-weight:500;"><?= htmlspecialchars($s['pfa'], ENT_QUOTES) ?></span>
                            </div>
                            <div style="font-family:'DM Mono',monospace;font-size:.62rem;color:#9CA3AF;margin-top:.1rem;"><?= htmlspecialchars($s['pin'], ENT_QUOTES) ?></div>
                        </td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;background:#FAFBFF;"><?= plCurrency($s['basic']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#182738;background:#F4FBF6;"><?= plCurrency($s['employee_contrib']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#E65100;background:#F4FBF6;"><?= plCurrency($s['employer_contrib']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.84rem;font-weight:800;color:#8E24AA;background:#FAF7FF;"><?= plCurrency($s['total_contrib']) ?></td>
                        <td>
                            <?php if ($isPast): ?>
                            <span class="badge" style="background:#DCFCE7;color:#16A34A;">
                                <i class="fas fa-check-circle" style="font-size:.55rem;"></i> Remitted
                            </span>
                            <?php else: ?>
                            <span class="badge" style="background:#FFF3E0;color:#E65100;">
                                <i class="fas fa-clock" style="font-size:.55rem;"></i> Pending
                            </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="pn-tfoot">
                        <td colspan="3" style="padding:.875rem 1rem .875rem 1.25rem;font-weight:700;font-size:.82rem;color:#374151;">
                            Totals — <?= $staffCount ?> staff
                        </td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;background:#EEF0FF;"><?= plCurrency($totalBasic) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#182738;background:#E8F5EE;"><?= plCurrency($totalEmployee) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#E65100;background:#E8F5EE;"><?= plCurrency($totalEmployer) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.875rem;font-weight:800;color:#8E24AA;background:#F5F0FF;"><?= plCurrency($totalContrib) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════════════
         TAB: PER-STAFF RSA DETAILS
    ══════════════════════════════════════════════════════ -->
    <?php if ($activeTab === 'staff'): ?>
    <div class="card overflow-hidden anim">
        <div class="pn-table-topbar">
            <div>
                <h3 class="pn-section-title">Individual RSA Schedule</h3>
                <p class="pn-section-sub">Retirement Savings Account details &nbsp;·&nbsp; All active staff</p>
            </div>
            <button class="btn-ghost" onclick="window.print()">
                <i class="fas fa-print"></i><span class="hide-sm"> Print</span>
            </button>
        </div>
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:820px;">
                <thead>
                    <tr>
                        <th>Staff Member</th>
                        <th>Grade</th>
                        <th>PFA</th>
                        <th>RSA PIN</th>
                        <th style="text-align:right;">Basic</th>
                        <th style="text-align:right;">Employee 8%</th>
                        <th style="text-align:right;">Employer 10%</th>
                        <th style="text-align:right;">Monthly Total</th>
                        <th>Enrolled</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staffList as $s): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:.625rem;">
                                <img src="<?= plAvatar($s['name']) ?>"
                                     style="width:30px;height:30px;border-radius:8px;object-fit:cover;flex-shrink:0;border:1.5px solid rgba(24,39,56,.08);">
                                <div>
                                    <div style="font-weight:600;font-size:.84rem;color:#111827;"><?= htmlspecialchars($s['name'], ENT_QUOTES) ?></div>
                                    <div style="font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($s['role'], ENT_QUOTES) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-family:'DM Mono',monospace;font-size:.72rem;font-weight:700;padding:.2rem .55rem;border-radius:6px;background:var(--navy-xlight);color:var(--navy);">
                                <?= htmlspecialchars($s['grade'], ENT_QUOTES) ?>
                            </span>
                        </td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.76rem;font-weight:600;padding:.25rem .6rem;border-radius:8px;background:<?= pfaColor($s['pfa'],1) ?>;color:<?= pfaColor($s['pfa'],0) ?>;">
                                <?= htmlspecialchars($s['pfa'], ENT_QUOTES) ?>
                            </span>
                        </td>
                        <td style="font-family:'DM Mono',monospace;font-size:.72rem;color:#6B7280;"><?= htmlspecialchars($s['pin'], ENT_QUOTES) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;"><?= plCurrency($s['basic']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:700;color:#182738;"><?= plCurrency($s['employee_contrib']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:700;color:#E65100;"><?= plCurrency($s['employer_contrib']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.84rem;font-weight:800;color:#8E24AA;"><?= plCurrency($s['total_contrib']) ?></td>
                        <td style="font-size:.75rem;color:#6B7280;"><?= plDate($s['enrolled'], 'M Y') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="pn-tfoot">
                        <td colspan="4" style="padding:.875rem 1rem;font-weight:700;font-size:.82rem;color:#374151;">Totals — <?= $staffCount ?> staff</td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;"><?= plCurrency($totalBasic) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:800;color:#182738;"><?= plCurrency($totalEmployee) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:800;color:#E65100;"><?= plCurrency($totalEmployer) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.875rem;font-weight:800;color:#8E24AA;"><?= plCurrency($totalContrib) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════════════
         TAB: BY PFA
    ══════════════════════════════════════════════════════ -->
    <?php if ($activeTab === 'pfa'): ?>
    <div class="pn-pfa-grid anim">
        <?php foreach ($pfaBreakdown as $pfaName => $pfa):
            $col = pfaColor($pfaName, 0);
            $bg  = pfaColor($pfaName, 1);
            $pct = round(($pfa['total'] / $totalContrib) * 100);
        ?>
        <div class="card pn-pfa-card">
            <!-- Card header -->
            <div class="pn-pfa-head" style="background:linear-gradient(135deg,<?= $col ?>22,<?= $col ?>08);border-bottom:2px solid <?= $col ?>22;">
                <div class="pn-pfa-logo" style="background:<?= $bg ?>;border:2px solid <?= $col ?>33;">
                    <i class="fas fa-building-columns" style="color:<?= $col ?>;font-size:.95rem;"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="pn-pfa-name" style="color:<?= $col ?>;"><?= htmlspecialchars($pfaName, ENT_QUOTES) ?></div>
                    <div class="pn-pfa-staff-count"><?= $pfa['staff'] ?> staff enrolled</div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <div style="font-family:'DM Mono',monospace;font-size:.65rem;color:#9CA3AF;margin-bottom:.1rem;"><?= $pct ?>% of total</div>
                    <span class="badge" style="background:<?= $bg ?>;color:<?= $col ?>;"><?= plCurrency($pfa['total']) ?></span>
                </div>
            </div>

            <!-- Contribution breakdown -->
            <div class="pn-pfa-body">
                <div class="pn-pfa-amounts">
                    <div class="pn-pfa-amount-row">
                        <div style="display:flex;align-items:center;gap:.4rem;">
                            <span class="pn-legend-dot" style="background:#182738;"></span>
                            <span class="pn-pfa-amount-label">Employee (8%)</span>
                        </div>
                        <span class="pn-pfa-amount-val"><?= plCurrency($pfa['employee']) ?></span>
                    </div>
                    <div class="pn-pfa-amount-row">
                        <div style="display:flex;align-items:center;gap:.4rem;">
                            <span class="pn-legend-dot" style="background:#FFA726;"></span>
                            <span class="pn-pfa-amount-label">Employer (10%)</span>
                        </div>
                        <span class="pn-pfa-amount-val"><?= plCurrency($pfa['employer']) ?></span>
                    </div>
                </div>

                <!-- Progress bar -->
                <div style="margin:.875rem 0 .5rem;">
                    <div style="height:6px;background:#F3F4F6;border-radius:100px;overflow:hidden;">
                        <div class="prog-fill" data-w="<?= $pct ?>%"
                             style="width:<?= $pct ?>%;background:<?= $col ?>;"></div>
                    </div>
                </div>

                <!-- Staff member avatars -->
                <div class="pn-pfa-members">
                    <?php foreach (array_slice($pfa['members'], 0, 4) as $memberName): ?>
                    <img src="<?= plAvatar($memberName) ?>"
                         title="<?= htmlspecialchars($memberName, ENT_QUOTES) ?>"
                         style="width:26px;height:26px;border-radius:7px;object-fit:cover;border:2px solid #fff;margin-left:-6px;flex-shrink:0;"
                         class="pn-member-avatar">
                    <?php endforeach; ?>
                    <?php if ($pfa['staff'] > 4): ?>
                    <span class="pn-member-more">+<?= $pfa['staff'] - 4 ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- PFA summary table -->
    <div class="card overflow-hidden anim">
        <div class="pn-table-topbar">
            <div>
                <h3 class="pn-section-title">PFA Remittance Summary</h3>
                <p class="pn-section-sub"><?= htmlspecialchars($mon['label'], ENT_QUOTES) ?> — grouped by administrator</p>
            </div>
            <button class="btn-ghost" onclick="alert('Export by PFA coming once DB is connected.')">
                <i class="fas fa-file-export"></i><span class="hide-sm"> Export</span>
            </button>
        </div>
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:560px;">
                <thead>
                    <tr>
                        <th>PFA Name</th>
                        <th style="text-align:center;">Staff</th>
                        <th style="text-align:right;">Employee (8%)</th>
                        <th style="text-align:right;">Employer (10%)</th>
                        <th style="text-align:right;">Total (18%)</th>
                        <th style="text-align:right;">Share</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pfaBreakdown as $pfaName => $pfa):
                        $col = pfaColor($pfaName, 0);
                        $bg  = pfaColor($pfaName, 1);
                        $pct = round(($pfa['total'] / $totalContrib) * 100, 1);
                    ?>
                    <tr>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:.4rem;font-size:.82rem;font-weight:600;padding:.25rem .7rem;border-radius:8px;background:<?= $bg ?>;color:<?= $col ?>;">
                                <i class="fas fa-building-columns" style="font-size:.65rem;"></i>
                                <?= htmlspecialchars($pfaName, ENT_QUOTES) ?>
                            </span>
                        </td>
                        <td style="text-align:center;font-family:'DM Mono',monospace;font-size:.8rem;"><?= $pfa['staff'] ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#182738;"><?= plCurrency($pfa['employee']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#E65100;"><?= plCurrency($pfa['employer']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.84rem;font-weight:800;color:#8E24AA;"><?= plCurrency($pfa['total']) ?></td>
                        <td style="text-align:right;">
                            <div style="display:flex;align-items:center;gap:.5rem;justify-content:flex-end;">
                                <div style="width:60px;height:5px;background:#F3F4F6;border-radius:100px;overflow:hidden;">
                                    <div class="prog-fill" data-w="<?= $pct ?>%"
                                         style="width:<?= $pct ?>%;background:<?= $col ?>;height:100%;"></div>
                                </div>
                                <span style="font-family:'DM Mono',monospace;font-size:.72rem;color:#6B7280;width:36px;text-align:right;"><?= $pct ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="pn-tfoot">
                        <td style="padding:.875rem 1rem;font-weight:700;font-size:.82rem;color:#374151;">Totals</td>
                        <td style="text-align:center;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;"><?= $staffCount ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:800;color:#182738;"><?= plCurrency($totalEmployee) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:800;color:#E65100;"><?= plCurrency($totalEmployer) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.875rem;font-weight:800;color:#8E24AA;"><?= plCurrency($totalContrib) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════════════
         TAB: HISTORY
    ══════════════════════════════════════════════════════ -->
    <?php if ($activeTab === 'history'): ?>
    <div class="card overflow-hidden anim">
        <div class="pn-table-topbar">
            <div>
                <h3 class="pn-section-title">Remittance History — 2025</h3>
                <p class="pn-section-sub">All pension contributions &nbsp;·&nbsp; YTD total: <?= plCurrency($ytdTotal) ?></p>
            </div>
            <button class="btn-ghost" onclick="window.print()">
                <i class="fas fa-print"></i><span class="hide-sm"> Print</span>
            </button>
        </div>
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:640px;">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th style="text-align:right;">Employee (8%)</th>
                        <th style="text-align:right;">Employer (10%)</th>
                        <th style="text-align:right;">Total Remitted</th>
                        <th>Pay Date</th>
                        <th>Due Date</th>
                        <th>Remit Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($monthlyHistory, true) as $mk => $mh):
                        $mv = $months[$mk] ?? null;
                        $sc = $statusCfg[$mh['status']] ?? $statusCfg['pending'];
                    ?>
                    <tr>
                        <td style="font-weight:600;color:#111827;"><?= htmlspecialchars($months[$mk]['label'] ?? $mk, ENT_QUOTES) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#182738;"><?= $mh['employee'] > 0 ? plCurrency($mh['employee']) : '—' ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#E65100;"><?= $mh['employer'] > 0 ? plCurrency($mh['employer']) : '—' ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.84rem;font-weight:800;color:#8E24AA;"><?= $mh['total'] > 0 ? plCurrency($mh['total']) : '—' ?></td>
                        <td style="font-size:.78rem;color:#6B7280;"><?= $mv ? plDate($mv['pay_date']) : '—' ?></td>
                        <td style="font-size:.78rem;color:#6B7280;"><?= $mv ? plDate($mv['due_date']) : '—' ?></td>
                        <td style="font-size:.78rem;color:#374151;"><?= ($mv && $mv['remit_date']) ? plDate($mv['remit_date']) : '—' ?></td>
                        <td>
                            <span class="badge" style="background:<?= $sc['bg'] ?>;color:<?= $sc['text'] ?>;">
                                <i class="fas fa-<?= $sc['icon'] ?>" style="font-size:.55rem;"></i> <?= $sc['label'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($mh['total'] > 0): ?>
                            <a href="?mon=<?= $mk ?>&tab=history&advice=<?= $mk ?>"
                               class="pn-action-btn" title="View remittance advice">
                                <i class="fas fa-file-alt"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="pn-tfoot">
                        <td style="padding:.875rem 1rem;font-weight:700;font-size:.82rem;color:#374151;">YTD 2025 Total</td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:800;color:#182738;"><?= plCurrency(array_sum(array_column(array_filter($monthlyHistory,fn($m)=>$m['employee']>0),'employee'))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:800;color:#E65100;"><?= plCurrency(array_sum(array_column(array_filter($monthlyHistory,fn($m)=>$m['employer']>0),'employer'))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.875rem;font-weight:800;color:#8E24AA;"><?= plCurrency($ytdTotal) ?></td>
                        <td colspan="5"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════════════
         REMITTANCE ADVICE DOCUMENT
    ══════════════════════════════════════════════════════ -->
    <?php if ($advicePeriod): ?>
    <div class="pn-advice-wrap anim" id="pnAdvice">

        <a href="?mon=<?= $selectedMon ?>&tab=<?= $activeTab ?>"
           class="pn-advice-close" title="Close">
            <i class="fas fa-times"></i>
        </a>

        <div class="pn-advice-doc" id="adviceDoc">

            <!-- Advice header -->
            <div class="pn-advice-head">
                <div class="pn-advice-watermark">PENSION</div>
                <div style="position:relative;z-index:1;">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                        <div>
                            <div class="pn-advice-eyebrow">National Pension Commission (PenCom)</div>
                            <div class="pn-advice-doc-title">Pension Remittance Advice</div>
                            <div class="pn-advice-doc-sub">Contributory Pension Scheme — Monthly Schedule</div>
                        </div>
                        <div style="text-align:right;">
                            <div class="pn-advice-ref-label">Reference</div>
                            <div class="pn-advice-ref"><?= adviceRef($advicePeriod['key']) ?></div>
                        </div>
                    </div>

                    <div class="pn-advice-divider"></div>

                    <div class="pn-advice-org-row">
                        <div>
                            <div class="pn-advice-field-label">Employer</div>
                            <div class="pn-advice-field-val">Candlelight Foundation For Children With Special Needs</div>
                        </div>
                        <div>
                            <div class="pn-advice-field-label">PenCom Reg No.</div>
                            <div class="pn-advice-field-val">CLSN-PEN-2019-0041</div>
                        </div>
                        <div>
                            <div class="pn-advice-field-label">Pay Period</div>
                            <div class="pn-advice-field-val"><?= htmlspecialchars($advicePeriod['label'], ENT_QUOTES) ?></div>
                        </div>
                        <div>
                            <div class="pn-advice-field-label">Remittance Due</div>
                            <div class="pn-advice-field-val"><?= plDate($advicePeriod['mon']['due_date']) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Per-staff advice table -->
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                <table class="pn-advice-table">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Employee Name</th>
                            <th>RSA PIN</th>
                            <th>PFA</th>
                            <th style="text-align:right;">Basic Salary</th>
                            <th style="text-align:right;">Employee (8%)</th>
                            <th style="text-align:right;">Employer (10%)</th>
                            <th style="text-align:right;">Total (18%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $advTotalEmp = $advTotalEr = $advTotal = 0;
                        foreach ($staffList as $i => $s):
                            $advTotalEmp += $s['employee_contrib'];
                            $advTotalEr  += $s['employer_contrib'];
                            $advTotal    += $s['total_contrib'];
                        ?>
                        <tr>
                            <td class="pn-at-sn"><?= $i + 1 ?></td>
                            <td>
                                <div style="font-weight:600;font-size:.82rem;color:#111827;"><?= htmlspecialchars($s['name'], ENT_QUOTES) ?></div>
                                <div style="font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($s['dept'], ENT_QUOTES) ?></div>
                            </td>
                            <td style="font-family:'DM Mono',monospace;font-size:.7rem;color:#6B7280;"><?= htmlspecialchars($s['pin'], ENT_QUOTES) ?></td>
                            <td>
                                <span style="font-size:.73rem;font-weight:600;color:<?= pfaColor($s['pfa'],0) ?>;">
                                    <?= htmlspecialchars($s['pfa'], ENT_QUOTES) ?>
                                </span>
                            </td>
                            <td class="pn-at-num"><?= plCurrency($s['basic']) ?></td>
                            <td class="pn-at-num" style="color:#182738;"><?= plCurrency($s['employee_contrib']) ?></td>
                            <td class="pn-at-num" style="color:#E65100;"><?= plCurrency($s['employer_contrib']) ?></td>
                            <td class="pn-at-num pn-at-total"><?= plCurrency($s['total_contrib']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="pn-at-tfoot">
                            <td colspan="4" class="pn-at-tfoot-label">TOTALS — <?= $staffCount ?> employees</td>
                            <td class="pn-at-num"><?= plCurrency($totalBasic) ?></td>
                            <td class="pn-at-num" style="color:#182738;"><?= plCurrency($advTotalEmp) ?></td>
                            <td class="pn-at-num" style="color:#E65100;"><?= plCurrency($advTotalEr) ?></td>
                            <td class="pn-at-num pn-at-total"><?= plCurrency($advTotal) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Summary strip -->
            <div class="pn-advice-summary">
                <div class="pn-advice-sum-item">
                    <div class="pn-advice-sum-label">Employee Total (8%)</div>
                    <div class="pn-advice-sum-val"><?= plCurrency($advTotalEmp) ?></div>
                </div>
                <div class="pn-advice-sum-sep"></div>
                <div class="pn-advice-sum-item">
                    <div class="pn-advice-sum-label">Employer Total (10%)</div>
                    <div class="pn-advice-sum-val"><?= plCurrency($advTotalEr) ?></div>
                </div>
                <div class="pn-advice-sum-sep"></div>
                <div class="pn-advice-sum-item" style="background:rgba(255,167,38,.12);">
                    <div class="pn-advice-sum-label" style="color:rgba(255,167,38,.9);">Grand Total (18%)</div>
                    <div class="pn-advice-sum-val" style="font-size:1.25rem;"><?= plCurrency($advTotal) ?></div>
                </div>
            </div>

            <!-- Signatures -->
            <div class="pn-advice-sigs">
                <div class="pn-advice-sig">
                    <div class="pn-advice-sig-line"></div>
                    <div class="pn-advice-sig-role">Finance Manager</div>
                    <div class="pn-advice-sig-name">David Adeleke</div>
                    <div class="pn-advice-sig-date">Date: _______________</div>
                </div>
                <div class="pn-advice-sig">
                    <div class="pn-advice-sig-line"></div>
                    <div class="pn-advice-sig-role">HR Manager</div>
                    <div class="pn-advice-sig-name">Ifeoma Okeke</div>
                    <div class="pn-advice-sig-date">Date: _______________</div>
                </div>
                <div class="pn-advice-sig">
                    <div class="pn-advice-sig-line"></div>
                    <div class="pn-advice-sig-role">Executive Director</div>
                    <div class="pn-advice-sig-name">_______________</div>
                    <div class="pn-advice-sig-date">Date: _______________</div>
                </div>
            </div>

            <div class="pn-advice-footer-note">
                This remittance advice was generated by CLSN PayrollHQ on <?= date('d M Y') ?>.
                Contributions must be remitted to individual RSAs at respective PFAs within 7 working days of salary payment.
                Ref: <?= adviceRef($advicePeriod['key']) ?>
            </div>

        </div><!-- /pn-advice-doc -->

        <div class="pn-advice-actions">
            <button class="btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Advice
            </button>
            <button class="btn-gold" onclick="alert('PDF export coming once DB is connected.')">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
            <button class="btn-ghost" onclick="alert('PFA upload portal integration coming soon.')">
                <i class="fas fa-upload"></i><span class="hide-sm"> Upload to PFA</span>
            </button>
            <a href="?mon=<?= $selectedMon ?>&tab=<?= $activeTab ?>" class="btn-ghost">
                <i class="fas fa-times"></i><span class="hide-sm"> Close</span>
            </a>
        </div>

    </div>
    <?php endif; ?>

</div><!-- /pn-page -->

<!-- ══════════════════════════════════════════════════════════
     PAGE STYLES
══════════════════════════════════════════════════════════ -->
<style>

/* ── Page ────────────────────────────────────────────────── */
.pn-page { padding:1.375rem 1.5rem 3rem;display:flex;flex-direction:column;gap:1.125rem; }

/* ── Banner ──────────────────────────────────────────────── */
.pn-banner {
    background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);
    border-radius:20px;padding:1.75rem;position:relative;overflow:hidden;
}
.pn-banner-glow { position:absolute;border-radius:50%;pointer-events:none; }
.pn-banner-glow-1 { top:-50px;right:-50px;width:200px;height:200px;background:radial-gradient(#FFA726,transparent);opacity:.11; }
.pn-banner-glow-2 { bottom:-40px;left:35%;width:150px;height:150px;background:radial-gradient(#FFA726,transparent);opacity:.07; }
.pn-banner-inner {
    position:relative;z-index:1;
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1.25rem;
    margin-bottom:1.25rem;
}
.pn-banner-eyebrow { font-family:'DM Mono',monospace;font-size:.6rem;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,167,38,.8);margin-bottom:.4rem; }
.pn-banner-title { font-family:'Playfair Display',serif;font-weight:800;font-size:1.75rem;color:#fff;line-height:1.1; }
.pn-banner-sub { font-size:.8rem;color:rgba(255,255,255,.55);margin-top:.35rem; }
.pn-banner-kpi-label { font-size:.6rem;color:rgba(255,255,255,.45);font-family:'DM Mono',monospace;letter-spacing:.1em;text-transform:uppercase;margin-bottom:.2rem; }
.pn-banner-kpi { font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:800;color:#fff; }
.pn-mon-pills { position:relative;z-index:1;display:flex;gap:.5rem;flex-wrap:wrap; }
.pn-mon-pill {
    display:inline-flex;align-items:center;gap:.4rem;
    padding:.375rem 1rem;border-radius:100px;
    font-size:.76rem;font-weight:600;text-decoration:none;
    background:rgba(255,255,255,.1);color:rgba(255,255,255,.65);
    border:1.5px solid rgba(255,255,255,.15);transition:all .18s;
}
.pn-mon-pill:hover { background:rgba(255,255,255,.18);color:#fff; }
.pn-mon-pill--active { background:#FFA726;color:var(--navy)!important;border-color:#FFA726;font-weight:700; }
.pn-mon-dot { width:6px;height:6px;border-radius:50%;display:inline-block; }
.pn-mon-dot--done    { background:#6EE7B7; }
.pn-mon-dot--pending { background:#FFA726; }

/* ── Stats ───────────────────────────────────────────────── */
.pn-stat-strip { display:grid;grid-template-columns:repeat(4,1fr);gap:.875rem; }
.pn-stat-card { padding:1.125rem; }
.pn-stat-icon { width:38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center;margin-bottom:.75rem; }
.pn-stat-val { font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:#111827;line-height:1.15; }
.pn-stat-lbl { font-size:.72rem;color:#6B7280;font-weight:600;margin-top:.2rem; }
.pn-stat-hint { font-size:.68rem;color:#9CA3AF;margin-top:.2rem; }

/* ── Charts row ──────────────────────────────────────────── */
.pn-charts-row { display:grid;grid-template-columns:2fr 1.2fr 1fr;gap:1.125rem; }
.pn-chart-card { padding:1.375rem; }
.pn-chart-head { display:flex;align-items:center;justify-content:space-between;margin-bottom:1.125rem;flex-wrap:wrap;gap:.5rem; }
.pn-chart-legend { display:flex;gap:1rem;font-size:.72rem;font-weight:600; }
.pn-legend-dot { width:10px;height:10px;border-radius:3px;display:inline-block;margin-right:.35rem; }

/* Doughnut card */
.pn-donut-card { overflow:hidden; }
.pn-donut-wrap { padding:1.125rem 1.25rem;display:flex;flex-direction:column;gap:1rem; }
.pn-donut-canvas-wrap {
    position:relative;display:flex;align-items:center;justify-content:center;
    width:140px;height:140px;margin:0 auto;
}
.pn-donut-center {
    position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
    text-align:center;pointer-events:none;
}
.pn-donut-center-val { font-family:'Playfair Display',serif;font-size:.7rem;font-weight:800;color:#182738;white-space:nowrap; }
.pn-donut-center-lbl { font-size:.58rem;color:#9CA3AF;margin-top:.1rem; }
.pn-donut-legend { display:flex;flex-direction:column;gap:.5rem; }
.pn-donut-legend-row { display:flex;align-items:center;justify-content:space-between;gap:.5rem;padding:.35rem 0;border-bottom:1px solid #F9FAFB; }
.pn-donut-legend-total { border-top:2px solid #E8EAF6;border-bottom:none;padding-top:.5rem;margin-top:.2rem; }

/* Status card */
.pn-status-card { overflow:hidden; }
.pn-status-row { display:flex;align-items:center;gap:.875rem;padding:.75rem 1.25rem;border-bottom:1px solid #F9FAFB;transition:background .15s; }
.pn-status-row:last-child { border-bottom:none; }
.pn-status-row:hover { background:#F8F9FF; }
.pn-status-period { font-size:.82rem;font-weight:600;color:#111827; }
.pn-status-date   { font-size:.7rem;color:#9CA3AF;margin-top:.1rem; }
.pn-status-amount { font-family:'DM Mono',monospace;font-size:.8rem;font-weight:700;color:#8E24AA; }
.pn-status-tbd    { font-size:.72rem;color:#9CA3AF;font-style:italic; }

/* ── Tabs ────────────────────────────────────────────────── */
.pn-tab-bar {
    display:flex;gap:0;background:#fff;border-radius:14px;
    border:1px solid var(--border);box-shadow:0 2px 8px rgba(0,0,0,.04);
    overflow:hidden;padding:.25rem;
}
.pn-tab {
    flex:1;display:flex;align-items:center;justify-content:center;
    gap:.4rem;padding:.625rem .5rem;font-size:.8rem;font-weight:600;
    color:#6B7280;text-decoration:none;border-radius:10px;
    transition:all .18s;text-align:center;white-space:nowrap;
}
.pn-tab:hover  { color:var(--navy);background:#F0F2F8; }
.pn-tab--active { background:var(--navy);color:#fff; }

/* ── Table helpers ───────────────────────────────────────── */
.pn-section-title { font-family:'Playfair Display',serif;font-weight:700;font-size:.95rem;color:#111827; }
.pn-section-sub   { font-size:.72rem;color:#9CA3AF;margin-top:.15rem; }
.pn-table-topbar  { display:flex;align-items:center;justify-content:space-between;padding:1rem 1.375rem;border-bottom:1px solid #F3F4F6;flex-wrap:wrap;gap:.5rem; }
.pn-tfoot td      { background:#F5F6FF!important;border-top:2px solid #E8EAF6!important;border-bottom:none!important; }
.pn-action-btn {
    display:inline-flex;align-items:center;justify-content:center;
    width:28px;height:28px;border-radius:8px;
    background:var(--navy-xlight);color:var(--navy);
    text-decoration:none;font-size:.72rem;transition:all .15s;
}
.pn-action-btn:hover { background:var(--navy);color:#fff; }

/* Rate strip */
.pn-rate-strip {
    display:flex;align-items:center;gap:1rem;flex-wrap:wrap;
    padding:1rem 1.375rem;border-bottom:1px solid #F3F4F6;
    background:#FAFBFF;
}
.pn-rate-item { display:flex;align-items:center;gap:.75rem; }
.pn-rate-circle {
    width:44px;height:44px;border-radius:50%;
    border-width:2.5px;border-style:solid;
    display:flex;align-items:center;justify-content:center;
    font-family:'Playfair Display',serif;font-weight:800;font-size:.9rem;
    flex-shrink:0;
}
.pn-rate-label { font-size:.78rem;font-weight:700;color:#374151; }
.pn-rate-sub   { font-size:.67rem;color:#9CA3AF;margin-top:.1rem; }
.pn-rate-plus  { font-size:.9rem;flex-shrink:0; }
.pn-rate-sep   { flex:1; }

/* Table group header */
.pn-th-group-row th { padding:.35rem .875rem; }
.pn-th-group {
    text-align:center;font-size:.65rem;font-weight:700;
    letter-spacing:.07em;text-transform:uppercase;
}

/* ── PFA grid ────────────────────────────────────────────── */
.pn-pfa-grid { display:grid;grid-template-columns:repeat(3,1fr);gap:1rem; }
.pn-pfa-card { overflow:hidden; }
.pn-pfa-head { display:flex;align-items:center;gap:.875rem;padding:1.125rem 1.25rem; }
.pn-pfa-logo {
    width:42px;height:42px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
}
.pn-pfa-name { font-family:'Playfair Display',serif;font-weight:700;font-size:.875rem;line-height:1.2; }
.pn-pfa-staff-count { font-size:.68rem;color:#9CA3AF;margin-top:.15rem; }
.pn-pfa-body { padding:1rem 1.25rem 1.125rem; }
.pn-pfa-amounts { display:flex;flex-direction:column;gap:.35rem; }
.pn-pfa-amount-row { display:flex;align-items:center;justify-content:space-between;gap:.5rem; }
.pn-pfa-amount-label { font-size:.76rem;color:#374151; }
.pn-pfa-amount-val { font-family:'DM Mono',monospace;font-size:.78rem;font-weight:700;color:#111827; }
.pn-pfa-members { display:flex;align-items:center;margin-top:.875rem; }
.pn-member-avatar:first-child { margin-left:0; }
.pn-member-more {
    width:26px;height:26px;border-radius:7px;
    background:var(--navy-xlight);color:var(--navy);
    font-size:.6rem;font-weight:700;
    display:flex;align-items:center;justify-content:center;
    border:2px solid #fff;margin-left:-6px;flex-shrink:0;
}

/* ── Remittance advice document ──────────────────────────── */
.pn-advice-wrap { display:flex;flex-direction:column;gap:1rem; }
.pn-advice-close {
    display:flex;align-items:center;justify-content:center;
    width:34px;height:34px;background:var(--navy);color:#fff;
    border-radius:50%;font-size:.8rem;text-decoration:none;
    box-shadow:0 4px 12px rgba(0,0,0,.2);align-self:flex-end;
}
.pn-advice-doc {
    background:#fff;border-radius:20px;
    border:1px solid var(--border);box-shadow:0 4px 24px rgba(0,0,0,.08);overflow:hidden;
}
.pn-advice-head {
    background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);
    padding:1.75rem;position:relative;overflow:hidden;
}
.pn-advice-watermark {
    position:absolute;right:-10px;top:50%;transform:translateY(-50%) rotate(-20deg);
    font-family:'Playfair Display',serif;font-size:3.5rem;font-weight:800;
    color:rgba(255,255,255,.05);pointer-events:none;user-select:none;white-space:nowrap;
}
.pn-advice-eyebrow { font-family:'DM Mono',monospace;font-size:.58rem;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,167,38,.8);margin-bottom:.4rem; }
.pn-advice-doc-title { font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:800;color:#fff; }
.pn-advice-doc-sub { font-size:.75rem;color:rgba(255,255,255,.5);margin-top:.2rem; }
.pn-advice-ref-label { font-family:'DM Mono',monospace;font-size:.57rem;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,167,38,.7);margin-bottom:.25rem; }
.pn-advice-ref { font-family:'DM Mono',monospace;font-size:.82rem;font-weight:600;color:#FFA726; }
.pn-advice-divider { border-top:1px solid rgba(255,255,255,.1);margin:1rem 0; }
.pn-advice-org-row { display:grid;grid-template-columns:repeat(4,1fr);gap:1rem; }
.pn-advice-field-label { font-size:.62rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:.2rem; }
.pn-advice-field-val { font-size:.8rem;font-weight:600;color:rgba(255,255,255,.9); }

/* Advice table */
.pn-advice-table { width:100%;border-collapse:collapse;min-width:700px; }
.pn-advice-table th {
    font-size:.65rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;
    color:#9CA3AF;padding:.625rem 1rem;text-align:left;
    border-bottom:2px solid #F3F4F6;background:#FAFBFF;white-space:nowrap;
}
.pn-advice-table td { padding:.75rem 1rem;font-size:.82rem;color:#374151;border-bottom:1px solid #F9FAFB; }
.pn-advice-table tbody tr:hover td { background:#F8F9FF; }
.pn-at-sn { font-family:'DM Mono',monospace;font-size:.72rem;color:#9CA3AF;text-align:center; }
.pn-at-num { text-align:right;font-family:'DM Mono',monospace;font-size:.8rem; }
.pn-at-total { font-weight:800;color:#8E24AA!important; }
.pn-at-tfoot td { background:#F5F6FF!important;border-top:2px solid #E8EAF6!important; }
.pn-at-tfoot-label { padding:.875rem 1rem;font-weight:700;font-size:.82rem;color:#374151; }

/* Advice summary strip */
.pn-advice-summary {
    display:flex;align-items:stretch;
    margin:0 1.75rem 1.5rem;
    background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);
    border-radius:14px;overflow:hidden;
}
.pn-advice-sum-item { flex:1;padding:.875rem 1.25rem; }
.pn-advice-sum-sep  { width:1px;background:rgba(255,255,255,.12); }
.pn-advice-sum-label { font-family:'DM Mono',monospace;font-size:.57rem;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:.2rem; }
.pn-advice-sum-val { font-family:'DM Mono',monospace;font-size:.9rem;font-weight:800;color:#fff; }

/* Signatures */
.pn-advice-sigs { display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;padding:1.5rem 1.75rem;border-top:1px solid #F3F4F6; }
.pn-advice-sig-line { border-top:1.5px solid #374151;margin-bottom:.5rem;width:100%; }
.pn-advice-sig-role { font-size:.65rem;color:#9CA3AF;font-weight:700;letter-spacing:.1em;text-transform:uppercase; }
.pn-advice-sig-name { font-size:.82rem;font-weight:600;color:#374151;margin-top:.2rem; }
.pn-advice-sig-date { font-size:.72rem;color:#9CA3AF;margin-top:.2rem; }
.pn-advice-footer-note { padding:.875rem 1.75rem;border-top:1px solid #F3F4F6;font-size:.67rem;color:#9CA3AF;line-height:1.6; }
.pn-advice-actions { display:flex;gap:.625rem;flex-wrap:wrap; }

/* ── Responsive ─────────────────────────────────────────── */
@media(max-width:1279px) {
    .pn-charts-row { grid-template-columns:1fr 1fr; }
    .pn-status-card { grid-column:span 2; }
    .pn-pfa-grid { grid-template-columns:repeat(2,1fr); }
}
@media(max-width:1099px) {
    .pn-stat-strip { grid-template-columns:repeat(2,1fr); }
}
@media(max-width:1023px) {
    .pn-charts-row { grid-template-columns:1fr;gap:.875rem; }
    .pn-status-card { grid-column:auto; }
}
@media(max-width:767px) {
    .pn-page { padding:.875rem .875rem 3rem;gap:1rem; }
    .pn-stat-strip { gap:.625rem; }
    .pn-banner-title { font-size:1.4rem; }
    .pn-pfa-grid { grid-template-columns:1fr; }
    .pn-advice-org-row { grid-template-columns:repeat(2,1fr); }
    .pn-advice-sigs { grid-template-columns:1fr;gap:1.25rem; }
    .pn-rate-strip { gap:.75rem; }
    .hide-sm { display:none!important; }
}
@media(max-width:479px) {
    .pn-stat-strip { grid-template-columns:1fr 1fr; }
    .pn-advice-org-row { grid-template-columns:1fr; }
    .pn-banner-inner { flex-direction:column;align-items:flex-start; }
    .hide-xs { display:none!important; }
}

/* ── Print ───────────────────────────────────────────────── */
@media print {
    .sidebar,.topbar,.pn-banner,.pn-stat-strip,.pn-charts-row,
    .pn-tab-bar,.pn-table-topbar .btn-ghost,.pn-action-btn,
    .pn-advice-close,.pn-advice-actions { display:none!important; }
    .main-content { margin-left:0!important; }
    .pn-page { padding:0!important; }
    .pn-advice-doc { border:none!important;box-shadow:none!important;border-radius:0!important; }
    .pn-advice-head { -webkit-print-color-adjust:exact;print-color-adjust:exact; }
    .pn-advice-summary { -webkit-print-color-adjust:exact;print-color-adjust:exact; }
    .card { box-shadow:none!important;border:1px solid #E5E7EB!important; }
}
</style>

<!-- ══════════════════════════════════════════════════════════
     CHART.JS INIT
══════════════════════════════════════════════════════════ -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Stacked bar: contribution trend ──
    var trendCtx = document.getElementById('pensionTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartLabels) ?>,
                datasets: [
                    {
                        label: 'Employee (8%)',
                        data: <?= json_encode($chartEmployee) ?>,
                        backgroundColor: 'rgba(24,39,56,.75)',
                        borderColor: '#182738',
                        borderWidth: 0,
                        borderRadius: 4,
                        stack: 'contributions',
                    },
                    {
                        label: 'Employer (10%)',
                        data: <?= json_encode($chartEmployer) ?>,
                        backgroundColor: 'rgba(255,167,38,.85)',
                        borderColor: '#FB8C00',
                        borderWidth: 0,
                        borderRadius: 4,
                        stack: 'contributions',
                    },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#182738',
                        titleColor: '#FFA726',
                        bodyColor: '#fff',
                        cornerRadius: 10,
                        padding: 10,
                        callbacks: {
                            label: function(ctx) {
                                return ' ' + ctx.dataset.label + ': ₦' + ctx.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: { stacked: true, grid: { display: false }, ticks: { font: { family: 'DM Sans', size: 11 }, color: '#9CA3AF' } },
                    y: { stacked: true, grid: { color: '#F3F4F6' }, ticks: {
                        font: { family: 'DM Sans', size: 11 }, color: '#9CA3AF',
                        callback: function(v) { return '₦' + Math.round(v / 1000000) + 'M'; }
                    }}
                }
            }
        });
    }

    // ── Doughnut: employee vs employer ──
    var donutCtx = document.getElementById('pensionDonutChart');
    if (donutCtx) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($donutLabels) ?>,
                datasets: [{
                    data: <?= json_encode($donutData) ?>,
                    backgroundColor: ['#182738', '#FFA726'],
                    borderColor: ['#fff', '#fff'],
                    borderWidth: 3,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#182738',
                        titleColor: '#FFA726',
                        bodyColor: '#fff',
                        cornerRadius: 10,
                        padding: 10,
                        callbacks: {
                            label: function(ctx) {
                                return ' ₦' + ctx.raw.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

<?= plGsap() ?>