<?php
// ============================================================
//  payroll/paye-reports.php — PAYE Tax Reports
//  Candlelight Foundation Payroll System
// ============================================================
require_once '_shared.php';
payrollGuard();
$u = plUser();

// ── URL params ─────────────────────────────────────────────────
$selectedQ   = $_GET['q']    ?? 'q2';   // q1 | q2 | q3 | q4
$selectedMon = $_GET['mon']  ?? 'all';  // all | 2025-01 … 2025-12
$viewReturn  = $_GET['return'] ?? '';   // period key to generate return for
$activeTab   = $_GET['tab']  ?? 'summary'; // summary | staff | schedule

// ── Nigerian PAYE tax bands (annual) ───────────────────────────
// Relief: ₦200,000 + 20% of gross annual income (CRA)
function nigerianPAYE(float $grossMonthly): array {
    $annual   = $grossMonthly * 12;
    $cra      = max(200000, $annual * 0.20);          // Consolidated Relief Allowance
    $taxable  = max(0, $annual - $cra);

    $bands = [
        [300000,  0.07],
        [300000,  0.11],
        [500000,  0.15],
        [500000,  0.19],
        [1600000, 0.21],
        [PHP_FLOAT_MAX, 0.24],
    ];

    $tax = 0;
    $rem = $taxable;
    $breakdown = [];
    foreach ($bands as [$limit, $rate]) {
        if ($rem <= 0) break;
        $chunk = min($rem, $limit);
        $t     = $chunk * $rate;
        if ($chunk > 0) $breakdown[] = [
            'band'  => plCurrency($chunk),
            'rate'  => ($rate * 100).'%',
            'tax'   => $t,
        ];
        $tax += $t;
        $rem -= $chunk;
    }

    return [
        'annual_gross'   => $annual,
        'cra'            => $cra,
        'taxable_income' => $taxable,
        'annual_tax'     => $tax,
        'monthly_tax'    => $tax / 12,
        'effective_rate' => $annual > 0 ? round(($tax / $annual) * 100, 1) : 0,
        'bands'          => $breakdown,
    ];
}

// ── Staff data ─────────────────────────────────────────────────
$staffList = [
    ['id'=>1, 'name'=>'David Adeleke', 'role'=>'Finance Manager',          'dept'=>'Finance',         'grade'=>'GL14','gross_monthly'=>850000],
    ['id'=>2, 'name'=>'Bayo Nwosu',    'role'=>'Head of Therapy',          'dept'=>'Therapy Services','grade'=>'GL14','gross_monthly'=>820000],
    ['id'=>3, 'name'=>'Amaka Okonkwo', 'role'=>'Head of Special Education','dept'=>'Special Ed',      'grade'=>'GL13','gross_monthly'=>800000],
    ['id'=>4, 'name'=>'Ifeoma Okeke',  'role'=>'HR Manager',               'dept'=>'Human Resources', 'grade'=>'GL13','gross_monthly'=>790000],
    ['id'=>5, 'name'=>'Chioma Ibe',    'role'=>'Senior Office Manager',    'dept'=>'Administration',  'grade'=>'GL12','gross_monthly'=>750000],
    ['id'=>6, 'name'=>'Sola Ojo',      'role'=>'Accountant',               'dept'=>'Finance',         'grade'=>'GL10','gross_monthly'=>550000],
    ['id'=>7, 'name'=>'Miriam Dike',   'role'=>'Payroll Officer',          'dept'=>'Finance',         'grade'=>'GL09','gross_monthly'=>480000],
    ['id'=>8, 'name'=>'Fatima Kabiru', 'role'=>'Teaching Assistant',       'dept'=>'Special Ed',      'grade'=>'GL07','gross_monthly'=>340000],
    ['id'=>9, 'name'=>'Ngozi Adeleke', 'role'=>'Classroom Assistant',      'dept'=>'Special Ed',      'grade'=>'GL06','gross_monthly'=>310000],
    ['id'=>10,'name'=>'Tunde Bello',   'role'=>'Therapy Liaison Officer',  'dept'=>'Therapy Services','grade'=>'GL08','gross_monthly'=>390000],
];

// Attach PAYE computation to each staff member
foreach ($staffList as &$s) {
    $s['paye'] = nigerianPAYE($s['gross_monthly']);
}
unset($s);

// ── Monthly payroll periods ─────────────────────────────────────
$quarters = [
    'q1' => ['label'=>'Q1 2025','months'=>['2025-01','2025-02','2025-03'],'due'=>'2025-04-21'],
    'q2' => ['label'=>'Q2 2025','months'=>['2025-04','2025-05','2025-06'],'due'=>'2025-07-21'],
    'q3' => ['label'=>'Q3 2025','months'=>['2025-07','2025-08','2025-09'],'due'=>'2025-10-21'],
    'q4' => ['label'=>'Q4 2025','months'=>['2025-10','2025-11','2025-12'],'due'=>'2026-01-21'],
];

$monthlyData = [
    '2025-01'=>['gross'=>16200000,'paye'=>2430000,'staff'=>49,'status'=>'remitted','remit_date'=>'2025-01-21'],
    '2025-02'=>['gross'=>17100000,'paye'=>2565000,'staff'=>49,'status'=>'remitted','remit_date'=>'2025-02-20'],
    '2025-03'=>['gross'=>17980000,'paye'=>2697000,'staff'=>49,'status'=>'remitted','remit_date'=>'2025-03-21'],
    '2025-04'=>['gross'=>18420000,'paye'=>2763000,'staff'=>50,'status'=>'remitted','remit_date'=>'2025-04-22'],
    '2025-05'=>['gross'=>18900000,'paye'=>2835000,'staff'=>50,'status'=>'remitted','remit_date'=>'2025-05-21'],
    '2025-06'=>['gross'=>0,        'paye'=>0,       'staff'=>50,'status'=>'pending', 'remit_date'=>'2025-07-21'],
    '2025-07'=>['gross'=>0,        'paye'=>0,       'staff'=>50,'status'=>'upcoming','remit_date'=>'2025-08-21'],
    '2025-08'=>['gross'=>0,        'paye'=>0,       'staff'=>50,'status'=>'upcoming','remit_date'=>'2025-09-22'],
    '2025-09'=>['gross'=>0,        'paye'=>0,       'staff'=>50,'status'=>'upcoming','remit_date'=>'2025-10-21'],
    '2025-10'=>['gross'=>0,        'paye'=>0,       'staff'=>50,'status'=>'upcoming','remit_date'=>'2025-11-21'],
    '2025-11'=>['gross'=>0,        'paye'=>0,       'staff'=>50,'status'=>'upcoming','remit_date'=>'2025-12-22'],
    '2025-12'=>['gross'=>0,        'paye'=>0,       'staff'=>50,'status'=>'upcoming','remit_date'=>'2026-01-21'],
];

$monthNames = [
    '2025-01'=>'Jan 2025','2025-02'=>'Feb 2025','2025-03'=>'Mar 2025',
    '2025-04'=>'Apr 2025','2025-05'=>'May 2025','2025-06'=>'Jun 2025',
    '2025-07'=>'Jul 2025','2025-08'=>'Aug 2025','2025-09'=>'Sep 2025',
    '2025-10'=>'Oct 2025','2025-11'=>'Nov 2025','2025-12'=>'Dec 2025',
];

// Current quarter data
$qData      = $quarters[$selectedQ] ?? $quarters['q2'];
$qMonths    = $qData['months'];
$qMonthData = array_intersect_key($monthlyData, array_flip($qMonths));

// Period rows for the selected view
$displayMonths = ($selectedMon === 'all') ? $qMonthData : array_intersect_key($monthlyData, [$selectedMon => true]);

// ── Aggregate stats for selected quarter ───────────────────────
$qGrossTotal = array_sum(array_column($qMonthData, 'gross'));
$qPayeTotal  = array_sum(array_column($qMonthData, 'paye'));
$qRemitted   = array_sum(array_map(fn($m) => $m['status'] === 'remitted' ? $m['paye'] : 0, $qMonthData));
$qPending    = $qPayeTotal - $qRemitted;
$ytdPaye     = array_sum(array_map(fn($m) => $m['paye'], array_filter($monthlyData, fn($m) => $m['paye'] > 0)));

$effRate = $qGrossTotal > 0 ? round(($qPayeTotal / $qGrossTotal) * 100, 1) : 0;

// ── Chart.js data (all months with actual PAYE) ─────────────────
$chartLabels = [];
$chartGross  = [];
$chartPaye   = [];
foreach ($monthlyData as $mk => $mv) {
    if ($mv['paye'] > 0) {
        $chartLabels[] = substr($monthNames[$mk], 0, 3);
        $chartGross[]  = $mv['gross'];
        $chartPaye[]   = $mv['paye'];
    }
}

// ── Remittance schedule ─────────────────────────────────────────
$today     = new DateTime('2025-06-24');
$schedule  = [];
foreach ($monthlyData as $mk => $mv) {
    $due    = new DateTime($mv['remit_date']);
    $daysTo = (int)$today->diff($due)->format('%r%a');
    $schedule[$mk] = array_merge($mv, [
        'period'   => $monthNames[$mk],
        'days_to'  => $daysTo,
        'overdue'  => $daysTo < 0 && $mv['status'] !== 'remitted',
        'due_soon' => $daysTo >= 0 && $daysTo <= 14 && $mv['status'] !== 'remitted',
    ]);
}

// ── Return doc data ─────────────────────────────────────────────
$returnPeriod = null;
if ($viewReturn && isset($monthlyData[$viewReturn])) {
    $returnPeriod = [
        'key'     => $viewReturn,
        'label'   => $monthNames[$viewReturn],
        'data'    => $monthlyData[$viewReturn],
        'staff'   => $staffList,
    ];
}

// Status config
$statusCfg = [
    'remitted' => ['bg'=>'#DCFCE7','text'=>'#16A34A','icon'=>'check-circle',   'label'=>'Remitted'],
    'pending'  => ['bg'=>'#FFF3E0','text'=>'#E65100','icon'=>'clock',          'label'=>'Pending'],
    'upcoming' => ['bg'=>'#EEF2FF','text'=>'#4338CA','icon'=>'calendar',       'label'=>'Upcoming'],
];

echo plHead('PAYE Reports');
?>
<body>

<?= plSidebar('paye-reports') ?>

<div class="main-content">
<?= plTopbar('PAYE Reports') ?>

<div class="pr-page page-content">

    <!-- ══════════════════════════════════════════════════════
         HERO BANNER
    ══════════════════════════════════════════════════════ -->
    <div class="pr-banner anim">
        <div class="pr-banner-glow pr-banner-glow-1"></div>
        <div class="pr-banner-glow pr-banner-glow-2"></div>
        <div class="pr-banner-inner">
            <div>
                <div class="pr-banner-eyebrow">
                    <i class="fas fa-landmark" style="margin-right:.4rem;opacity:.7;"></i>
                    Federal Inland Revenue Service · PAYE Compliance
                </div>
                <h1 class="pr-banner-title"><?= htmlspecialchars($qData['label'], ENT_QUOTES) ?> Tax Report</h1>
                <p class="pr-banner-sub">
                    Annual due date &nbsp;·&nbsp;
                    <strong style="color:rgba(255,255,255,.9);">21st of each following month</strong>
                    &nbsp;·&nbsp; FIRS TIN: <strong style="color:rgba(255,255,255,.9);">0012345-0001</strong>
                </p>
            </div>
            <div style="display:flex;align-items:center;gap:1.5rem;flex-shrink:0;flex-wrap:wrap;">
                <div style="text-align:right;">
                    <div class="pr-banner-kpi-label">YTD PAYE Remitted</div>
                    <div class="pr-banner-kpi"><?= plCurrency($ytdPaye) ?></div>
                </div>
                <button class="btn-gold" onclick="alert('FIRS e-filing integration coming soon.')">
                    <i class="fas fa-paper-plane"></i><span class="hide-sm"> File with FIRS</span>
                </button>
            </div>
        </div>

        <!-- Quarter selector pills inside banner -->
        <div class="pr-q-pills">
            <?php foreach ($quarters as $qk => $qv): ?>
            <a href="?q=<?= $qk ?>&tab=<?= $activeTab ?>"
               class="pr-q-pill <?= $selectedQ === $qk ? 'pr-q-pill--active' : '' ?>">
                <?= htmlspecialchars($qv['label'], ENT_QUOTES) ?>
                <?php if (array_sum(array_column(array_intersect_key($monthlyData, array_flip($qv['months'])), 'paye')) > 0): ?>
                <span class="pr-q-pill-dot pr-q-pill-dot--done"></span>
                <?php else: ?>
                <span class="pr-q-pill-dot"></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════
         STAT STRIP
    ══════════════════════════════════════════════════════ -->
    <div class="pr-stat-strip">
        <?php foreach ([
            ['PAYE This Quarter', plCurrency($qPayeTotal),  'chart-bar',      '#182738','#E8EAF6', $qData['label']],
            ['Already Remitted',  plCurrency($qRemitted),   'check-circle',   '#1A6B3A','#E8F5EE', 'Confirmed by FIRS'],
            ['Effective Rate',    $effRate.'%',              'percent',        '#8E24AA','#F3E5F5', 'Avg across staff'],
            ['Staff Liable',      count($staffList),         'users',          '#E65100','#FFF3E0', 'All on payroll'],
        ] as [$lbl,$val,$ico,$col,$bg,$hint]): ?>
        <div class="stat-card pr-stat-card anim">
            <div class="pr-stat-icon" style="background:<?= $bg ?>;">
                <i class="fas fa-<?= $ico ?>" style="color:<?= $col ?>;font-size:.9rem;"></i>
            </div>
            <div class="pr-stat-val"><?= $val ?></div>
            <div class="pr-stat-lbl"><?= $lbl ?></div>
            <div class="pr-stat-hint"><?= $hint ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ══════════════════════════════════════════════════════
         CHART + UPCOMING REMITTANCES
    ══════════════════════════════════════════════════════ -->
    <div class="pr-mid-row anim">

        <!-- Chart -->
        <div class="card pr-chart-card">
            <div class="pr-chart-head">
                <div>
                    <h3 class="pr-section-title">PAYE Trend</h3>
                    <p class="pr-section-sub">Monthly gross vs PAYE deducted — <?= date('Y') ?></p>
                </div>
                <div class="pr-chart-legend">
                    <span><span class="pr-legend-dot" style="background:#182738;"></span>Gross</span>
                    <span><span class="pr-legend-dot" style="background:#FFA726;"></span>PAYE</span>
                </div>
            </div>
            <canvas id="payeChart" height="120"></canvas>
        </div>

        <!-- Upcoming remittances -->
        <div class="card pr-remit-card">
            <div style="padding:1rem 1.25rem;border-bottom:1px solid #F3F4F6;">
                <h3 class="pr-section-title">Remittance Schedule</h3>
                <p class="pr-section-sub">Next 4 due dates</p>
            </div>
            <?php
            $upcoming = array_filter($schedule, fn($m) => $m['status'] !== 'remitted');
            $upcoming = array_slice($upcoming, 0, 4, true);
            foreach ($upcoming as $mk => $mv):
                $sc = $statusCfg[$mv['status']] ?? $statusCfg['upcoming'];
                $urgency = $mv['overdue'] ? 'pr-remit-row--overdue' : ($mv['due_soon'] ? 'pr-remit-row--soon' : '');
            ?>
            <div class="pr-remit-row <?= $urgency ?>">
                <div style="flex:1;min-width:0;">
                    <div class="pr-remit-period"><?= htmlspecialchars($mv['period'], ENT_QUOTES) ?></div>
                    <div class="pr-remit-due">
                        Due <?= plDate($mv['remit_date']) ?>
                        <?php if ($mv['overdue']): ?>
                        <span style="color:#EF4444;font-weight:700;"> · OVERDUE</span>
                        <?php elseif ($mv['due_soon']): ?>
                        <span style="color:#E65100;font-weight:600;"> · <?= $mv['days_to'] ?>d left</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <?php if ($mv['paye'] > 0): ?>
                    <div class="pr-remit-amount"><?= plCurrency($mv['paye']) ?></div>
                    <?php else: ?>
                    <div class="pr-remit-tbd">TBD</div>
                    <?php endif; ?>
                    <span class="badge" style="background:<?= $sc['bg'] ?>;color:<?= $sc['text'] ?>;margin-top:.2rem;">
                        <i class="fas fa-<?= $sc['icon'] ?>" style="font-size:.55rem;"></i> <?= $sc['label'] ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- ══════════════════════════════════════════════════════
         TABS: Summary | Per-Staff | Full Schedule
    ══════════════════════════════════════════════════════ -->
    <div class="pr-tab-bar anim">
        <?php foreach ([
            ['summary',  'table-list',        'Monthly Summary'],
            ['staff',    'users',             'Per-Staff Breakdown'],
            ['schedule', 'calendar-check',    'Full Schedule'],
        ] as [$tk,$ico,$tlbl]): ?>
        <a href="?q=<?= $selectedQ ?>&tab=<?= $tk ?>"
           class="pr-tab <?= $activeTab === $tk ? 'pr-tab--active' : '' ?>">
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
        <div class="pr-table-topbar">
            <div>
                <h3 class="pr-section-title"><?= htmlspecialchars($qData['label'], ENT_QUOTES) ?> — Monthly Breakdown</h3>
                <p class="pr-section-sub">3 pay periods &nbsp;·&nbsp; Due <?= plDate($qData['due']) ?></p>
            </div>
            <div style="display:flex;gap:.5rem;">
                <button class="btn-ghost" onclick="window.print()">
                    <i class="fas fa-print"></i><span class="hide-sm"> Print</span>
                </button>
                <button class="btn-ghost" onclick="alert('Export to Excel coming once DB is connected.')">
                    <i class="fas fa-file-export"></i><span class="hide-sm"> Export</span>
                </button>
            </div>
        </div>
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:700px;">
                <thead>
                    <tr>
                        <th>Pay Period</th>
                        <th>Staff</th>
                        <th style="text-align:right;">Gross Pay</th>
                        <th style="text-align:right;">CRA Relief</th>
                        <th style="text-align:right;">Taxable Income</th>
                        <th style="text-align:right;">PAYE Deducted</th>
                        <th style="text-align:right;">Eff. Rate</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sumGross = $sumPaye = 0;
                    foreach ($qMonthData as $mk => $mv):
                        $sc         = $statusCfg[$mv['status']] ?? $statusCfg['upcoming'];
                        $cra        = $mv['gross'] > 0 ? round($mv['gross'] * 0.20) : 0;
                        $taxable    = max(0, $mv['gross'] - $cra);
                        $rate       = $mv['gross'] > 0 ? round(($mv['paye'] / $mv['gross']) * 100, 1) : 0;
                        $sumGross  += $mv['gross'];
                        $sumPaye   += $mv['paye'];
                    ?>
                    <tr>
                        <td style="font-weight:600;color:#111827;"><?= htmlspecialchars($monthNames[$mk], ENT_QUOTES) ?></td>
                        <td style="font-family:'DM Mono',monospace;font-size:.8rem;"><?= $mv['staff'] ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;"><?= $mv['gross'] > 0 ? plCurrency($mv['gross']) : '—' ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;color:#8E24AA;">−<?= $cra > 0 ? plCurrency($cra) : '—' ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;"><?= $taxable > 0 ? plCurrency($taxable) : '—' ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.84rem;font-weight:700;color:#182738;"><?= $mv['paye'] > 0 ? plCurrency($mv['paye']) : '—' ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.78rem;color:#6B7280;"><?= $rate > 0 ? $rate.'%' : '—' ?></td>
                        <td style="font-size:.78rem;color:#6B7280;"><?= plDate($mv['remit_date']) ?></td>
                        <td>
                            <span class="badge" style="background:<?= $sc['bg'] ?>;color:<?= $sc['text'] ?>;">
                                <i class="fas fa-<?= $sc['icon'] ?>" style="font-size:.55rem;"></i> <?= $sc['label'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($mv['paye'] > 0): ?>
                            <a href="?q=<?= $selectedQ ?>&tab=summary&return=<?= $mk ?>"
                               class="pr-gen-btn" title="Generate FIRS return">
                                <i class="fas fa-file-alt"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="pr-tfoot">
                        <td colspan="2" style="padding:.875rem 1rem;font-weight:700;font-size:.82rem;color:#374151;">
                            <?= htmlspecialchars($qData['label'], ENT_QUOTES) ?> Totals
                        </td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#374151;"><?= plCurrency($sumGross) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#8E24AA;">−<?= plCurrency(round($sumGross * 0.20)) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#374151;"><?= plCurrency(max(0,$sumGross - round($sumGross * 0.20))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.875rem;font-weight:800;color:#182738;"><?= plCurrency($sumPaye) ?></td>
                        <td colspan="4"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════════════
         TAB: PER-STAFF BREAKDOWN
    ══════════════════════════════════════════════════════ -->
    <?php if ($activeTab === 'staff'): ?>
    <div class="card overflow-hidden anim">
        <div class="pr-table-topbar">
            <div>
                <h3 class="pr-section-title">Individual PAYE Computation</h3>
                <p class="pr-section-sub">Based on current salary structures &nbsp;·&nbsp; Nigerian Finance Act rates</p>
            </div>
            <button class="btn-ghost" onclick="window.print()">
                <i class="fas fa-print"></i><span class="hide-sm"> Print</span>
            </button>
        </div>
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:820px;">
                <thead>
                    <tr>
                        <th>Staff</th>
                        <th style="text-align:right;">Gross/Month</th>
                        <th style="text-align:right;">Annual Gross</th>
                        <th style="text-align:right;">CRA Relief</th>
                        <th style="text-align:right;">Taxable/Year</th>
                        <th style="text-align:right;">Annual Tax</th>
                        <th style="text-align:right;">Monthly PAYE</th>
                        <th style="text-align:right;">Eff. Rate</th>
                        <th>Bands</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staffList as $s):
                        $p = $s['paye'];
                    ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:.625rem;">
                                <img src="<?= plAvatar($s['name']) ?>"
                                     style="width:30px;height:30px;border-radius:8px;object-fit:cover;flex-shrink:0;border:1.5px solid rgba(24,39,56,.08);">
                                <div>
                                    <div style="font-weight:600;font-size:.84rem;color:#111827;"><?= htmlspecialchars($s['name'], ENT_QUOTES) ?></div>
                                    <div style="font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($s['dept'], ENT_QUOTES) ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;"><?= plCurrency($s['gross_monthly']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;"><?= plCurrency($p['annual_gross']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;color:#8E24AA;">−<?= plCurrency($p['cra']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;"><?= plCurrency($p['taxable_income']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:600;color:#182738;"><?= plCurrency($p['annual_tax']) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.84rem;font-weight:700;color:#E65100;"><?= plCurrency($p['monthly_tax']) ?></td>
                        <td style="text-align:right;">
                            <span class="badge" style="background:#EEF2FF;color:#4338CA;font-family:'DM Mono',monospace;">
                                <?= $p['effective_rate'] ?>%
                            </span>
                        </td>
                        <td>
                            <!-- Mini band pills -->
                            <div style="display:flex;gap:.2rem;flex-wrap:wrap;">
                                <?php foreach ($p['bands'] as $b): ?>
                                <span style="font-family:'DM Mono',monospace;font-size:.58rem;font-weight:700;padding:.1rem .35rem;border-radius:4px;background:#EEF2FF;color:#4338CA;white-space:nowrap;">
                                    <?= $b['rate'] ?>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="pr-tfoot">
                        <td style="padding:.875rem 1rem;font-weight:700;font-size:.82rem;color:#374151;">Totals — <?= count($staffList) ?> staff</td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;"><?= plCurrency(array_sum(array_column($staffList,'gross_monthly'))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;"><?= plCurrency(array_sum(array_column(array_column($staffList,'paye'),'annual_gross'))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#8E24AA;">−<?= plCurrency(array_sum(array_column(array_column($staffList,'paye'),'cra'))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;"><?= plCurrency(array_sum(array_column(array_column($staffList,'paye'),'taxable_income'))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#182738;"><?= plCurrency(array_sum(array_column(array_column($staffList,'paye'),'annual_tax'))) ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.875rem;font-weight:800;color:#E65100;"><?= plCurrency(array_sum(array_column(array_column($staffList,'paye'),'monthly_tax'))) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Tax band reference -->
    <div class="card pr-band-ref anim">
        <div style="padding:1rem 1.25rem;border-bottom:1px solid #F3F4F6;">
            <h3 class="pr-section-title">Nigerian PAYE Tax Bands</h3>
            <p class="pr-section-sub">Personal Income Tax Act (PITA) — as amended by Finance Act 2021</p>
        </div>
        <div style="padding:1rem 1.25rem;overflow-x:auto;">
            <table class="data-table" style="min-width:480px;">
                <thead><tr>
                    <th>Annual Taxable Income</th>
                    <th style="text-align:right;">Rate</th>
                    <th style="text-align:right;">Max Tax on Band</th>
                    <th>Visual</th>
                </tr></thead>
                <tbody>
                    <?php foreach ([
                        ['First ₦300,000',         300000,  0.07, '#4338CA'],
                        ['Next ₦300,000',          300000,  0.11, '#7C3AED'],
                        ['Next ₦500,000',          500000,  0.15, '#BE185D'],
                        ['Next ₦500,000',          500000,  0.19, '#B91C1C'],
                        ['Next ₦1,600,000',       1600000,  0.21, '#C2410C'],
                        ['Above ₦3,200,000',          null,  0.24, '#92400E'],
                    ] as [$lbl,$amt,$rate,$col]): ?>
                    <tr>
                        <td style="font-size:.82rem;color:#374151;"><?= $lbl ?></td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.84rem;font-weight:700;color:<?= $col ?>;"><?= ($rate*100) ?>%</td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;color:#6B7280;"><?= $amt ? plCurrency($amt*$rate) : 'Variable' ?></td>
                        <td>
                            <div style="height:5px;width:<?= ($rate/.24)*100 ?>px;max-width:120px;background:<?= $col ?>;border-radius:100px;"></div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="pr-tfoot">
                        <td colspan="4" style="padding:.75rem 1rem;font-size:.75rem;color:#9CA3AF;">
                            <i class="fas fa-info-circle" style="margin-right:.35rem;color:#FFA726;"></i>
                            CRA = ₦200,000 + 20% of gross annual income. Pension and NHF contributions are also deductible before computing taxable income.
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════════════
         TAB: FULL SCHEDULE
    ══════════════════════════════════════════════════════ -->
    <?php if ($activeTab === 'schedule'): ?>
    <div class="card overflow-hidden anim">
        <div class="pr-table-topbar">
            <div>
                <h3 class="pr-section-title">Full Remittance Schedule — 2025</h3>
                <p class="pr-section-sub">All 12 pay periods &nbsp;·&nbsp; Due by 21st of following month</p>
            </div>
            <button class="btn-ghost" onclick="window.print()">
                <i class="fas fa-print"></i><span class="hide-sm"> Print</span>
            </button>
        </div>
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:640px;">
                <thead>
                    <tr>
                        <th>Pay Period</th>
                        <th>Quarter</th>
                        <th style="text-align:right;">PAYE Amount</th>
                        <th>Due Date</th>
                        <th>Days</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedule as $mk => $mv):
                        $sc  = $statusCfg[$mv['status']] ?? $statusCfg['upcoming'];
                        // Which quarter?
                        $qLabel = '';
                        foreach ($quarters as $qk => $qv) {
                            if (in_array($mk, $qv['months'])) { $qLabel = $qv['label']; break; }
                        }
                        $urgency = $mv['overdue'] ? 'pr-sched-overdue' : ($mv['due_soon'] ? 'pr-sched-soon' : '');
                    ?>
                    <tr class="<?= $urgency ?>">
                        <td style="font-weight:600;color:#111827;"><?= htmlspecialchars($mv['period'], ENT_QUOTES) ?></td>
                        <td>
                            <span style="font-family:'DM Mono',monospace;font-size:.72rem;color:#6B7280;background:#F3F4F6;padding:.15rem .5rem;border-radius:5px;">
                                <?= $qLabel ?>
                            </span>
                        </td>
                        <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.82rem;font-weight:<?= $mv['paye']>0?'700':'400' ?>;color:<?= $mv['paye']>0?'#182738':'#9CA3AF' ?>;">
                            <?= $mv['paye'] > 0 ? plCurrency($mv['paye']) : 'Pending payroll' ?>
                        </td>
                        <td style="font-size:.8rem;color:#6B7280;"><?= plDate($mv['remit_date']) ?></td>
                        <td>
                            <?php if ($mv['status'] === 'remitted'): ?>
                            <span style="font-family:'DM Mono',monospace;font-size:.72rem;color:#16A34A;">✓ Done</span>
                            <?php elseif ($mv['overdue']): ?>
                            <span style="font-family:'DM Mono',monospace;font-size:.72rem;color:#EF4444;font-weight:700;"><?= abs($mv['days_to']) ?>d late</span>
                            <?php else: ?>
                            <span style="font-family:'DM Mono',monospace;font-size:.72rem;color:#6B7280;"><?= $mv['days_to'] ?>d</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge" style="background:<?= $sc['bg'] ?>;color:<?= $sc['text'] ?>;">
                                <i class="fas fa-<?= $sc['icon'] ?>" style="font-size:.55rem;"></i> <?= $sc['label'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($mv['paye'] > 0): ?>
                            <a href="?q=<?= $selectedQ ?>&tab=schedule&return=<?= $mk ?>"
                               class="pr-gen-btn" title="Generate return">
                                <i class="fas fa-file-alt"></i>
                            </a>
                            <?php else: ?>
                            <span style="font-size:.7rem;color:#D1D5DB;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════════════════
         FIRS RETURN DOCUMENT (slide-in when ?return= set)
    ══════════════════════════════════════════════════════ -->
    <?php if ($returnPeriod): ?>
    <div class="pr-return-wrap anim" id="prReturn">
        <a href="?q=<?= $selectedQ ?>&tab=<?= $activeTab ?>" class="pr-return-close" title="Close">
            <i class="fas fa-times"></i>
        </a>

        <div class="pr-return-doc" id="returnDoc">

            <!-- Return header -->
            <div class="pr-return-head">
                <div class="pr-return-watermark">PAYE RETURN</div>
                <div style="position:relative;z-index:1;">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                        <div>
                            <div class="pr-return-eyebrow">Federal Inland Revenue Service</div>
                            <div class="pr-return-doc-title">Monthly PAYE Remittance Return</div>
                            <div class="pr-return-doc-sub">Pay-As-You-Earn — Schedule E</div>
                        </div>
                        <div style="text-align:right;">
                            <div class="pr-return-ref-label">Reference</div>
                            <div class="pr-return-ref">CLSN-PAYE-<?= strtoupper(str_replace('-','',substr($returnPeriod['key'],2))) ?></div>
                        </div>
                    </div>

                    <div class="pr-return-divider"></div>

                    <div class="pr-return-org-row">
                        <div class="pr-return-org-block">
                            <div class="pr-return-field-label">Employer Name</div>
                            <div class="pr-return-field-val">Candlelight Foundation For Children With Special Needs</div>
                        </div>
                        <div class="pr-return-org-block">
                            <div class="pr-return-field-label">FIRS TIN</div>
                            <div class="pr-return-field-val">0012345-0001</div>
                        </div>
                        <div class="pr-return-org-block">
                            <div class="pr-return-field-label">Pay Period</div>
                            <div class="pr-return-field-val"><?= htmlspecialchars($returnPeriod['label'], ENT_QUOTES) ?></div>
                        </div>
                        <div class="pr-return-org-block">
                            <div class="pr-return-field-label">Due Date</div>
                            <div class="pr-return-field-val"><?= plDate($returnPeriod['data']['remit_date']) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Per-staff return table -->
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                <table class="pr-return-table">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Employee Name</th>
                            <th>Grade</th>
                            <th style="text-align:right;">Gross Annual</th>
                            <th style="text-align:right;">CRA</th>
                            <th style="text-align:right;">Taxable</th>
                            <th style="text-align:right;">Annual Tax</th>
                            <th style="text-align:right;">Monthly PAYE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $retGross = $retCRA = $retTaxable = $retAnnual = $retMonthly = 0;
                        foreach ($returnPeriod['staff'] as $i => $s):
                            $p = $s['paye'];
                            $retGross   += $p['annual_gross'];
                            $retCRA     += $p['cra'];
                            $retTaxable += $p['taxable_income'];
                            $retAnnual  += $p['annual_tax'];
                            $retMonthly += $p['monthly_tax'];
                        ?>
                        <tr>
                            <td class="pr-rt-sn"><?= $i+1 ?></td>
                            <td>
                                <div style="font-weight:600;font-size:.82rem;color:#111827;"><?= htmlspecialchars($s['name'], ENT_QUOTES) ?></div>
                                <div style="font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($s['dept'], ENT_QUOTES) ?></div>
                            </td>
                            <td><span class="pr-rt-grade"><?= htmlspecialchars($s['grade'], ENT_QUOTES) ?></span></td>
                            <td class="pr-rt-num"><?= plCurrency($p['annual_gross']) ?></td>
                            <td class="pr-rt-num" style="color:#8E24AA;">−<?= plCurrency($p['cra']) ?></td>
                            <td class="pr-rt-num"><?= plCurrency($p['taxable_income']) ?></td>
                            <td class="pr-rt-num" style="color:#182738;"><?= plCurrency($p['annual_tax']) ?></td>
                            <td class="pr-rt-num pr-rt-monthly"><?= plCurrency($p['monthly_tax']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="pr-rt-tfoot">
                            <td colspan="3" class="pr-rt-tfoot-label">TOTALS — <?= count($returnPeriod['staff']) ?> employees</td>
                            <td class="pr-rt-num"><?= plCurrency($retGross) ?></td>
                            <td class="pr-rt-num" style="color:#8E24AA;">−<?= plCurrency($retCRA) ?></td>
                            <td class="pr-rt-num"><?= plCurrency($retTaxable) ?></td>
                            <td class="pr-rt-num" style="color:#182738;"><?= plCurrency($retAnnual) ?></td>
                            <td class="pr-rt-num pr-rt-monthly"><?= plCurrency($retMonthly) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Return summary strip -->
            <div class="pr-return-summary">
                <div class="pr-return-sum-item">
                    <div class="pr-return-sum-label">Total Monthly PAYE</div>
                    <div class="pr-return-sum-val"><?= plCurrency($retMonthly) ?></div>
                </div>
                <div class="pr-return-sum-sep"></div>
                <div class="pr-return-sum-item">
                    <div class="pr-return-sum-label">Effective Rate</div>
                    <div class="pr-return-sum-val"><?= round(($retMonthly/array_sum(array_column($staffList,'gross_monthly')))*100,1) ?>%</div>
                </div>
                <div class="pr-return-sum-sep"></div>
                <div class="pr-return-sum-item">
                    <div class="pr-return-sum-label">Remittance Due</div>
                    <div class="pr-return-sum-val"><?= plDate($returnPeriod['data']['remit_date']) ?></div>
                </div>
            </div>

            <!-- Signatures -->
            <div class="pr-return-sigs">
                <div class="pr-return-sig">
                    <div class="pr-return-sig-line"></div>
                    <div class="pr-return-sig-role">Finance Manager</div>
                    <div class="pr-return-sig-name">David Adeleke</div>
                    <div class="pr-return-sig-date">Date: _______________</div>
                </div>
                <div class="pr-return-sig">
                    <div class="pr-return-sig-line"></div>
                    <div class="pr-return-sig-role">HR Manager</div>
                    <div class="pr-return-sig-name">Ifeoma Okeke</div>
                    <div class="pr-return-sig-date">Date: _______________</div>
                </div>
                <div class="pr-return-sig">
                    <div class="pr-return-sig-line"></div>
                    <div class="pr-return-sig-role">Executive Director</div>
                    <div class="pr-return-sig-name">_______________</div>
                    <div class="pr-return-sig-date">Date: _______________</div>
                </div>
            </div>

            <div class="pr-return-footer-note">
                This document was computer-generated by the CLSN PayrollHQ system on <?= date('d M Y') ?>.
                It must be reviewed and signed before submission to FIRS.
                Reference: CLSN-PAYE-<?= strtoupper(str_replace('-','',substr($returnPeriod['key'],2))) ?>
            </div>

        </div><!-- /pr-return-doc -->

        <div class="pr-return-actions">
            <button class="btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Return
            </button>
            <button class="btn-gold" onclick="alert('PDF export coming once DB is connected.')">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
            <button class="btn-ghost" onclick="alert('FIRS e-filing integration coming soon.')">
                <i class="fas fa-paper-plane"></i> File Online
            </button>
            <a href="?q=<?= $selectedQ ?>&tab=<?= $activeTab ?>" class="btn-ghost">
                <i class="fas fa-times"></i><span class="hide-sm"> Close</span>
            </a>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /pr-page -->

<!-- ══════════════════════════════════════════════════════════
     PAGE STYLES
══════════════════════════════════════════════════════════ -->
<style>

/* ── Page ────────────────────────────────────────────────── */
.pr-page {
    padding: 1.375rem 1.5rem 3rem;
    display: flex; flex-direction: column; gap: 1.125rem;
}

/* ── Banner ──────────────────────────────────────────────── */
.pr-banner {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    border-radius: 20px; padding: 1.75rem;
    position: relative; overflow: hidden;
}
.pr-banner-glow {
    position: absolute; border-radius: 50%;
    pointer-events: none; opacity: .1;
}
.pr-banner-glow-1 { top:-50px;right:-50px;width:200px;height:200px;background:radial-gradient(#FFA726,transparent); }
.pr-banner-glow-2 { bottom:-40px;left:30%;width:160px;height:160px;background:radial-gradient(#FFA726,transparent);opacity:.07; }
.pr-banner-inner {
    position: relative; z-index: 1;
    display: flex; flex-wrap: wrap;
    align-items: center; justify-content: space-between;
    gap: 1.25rem; margin-bottom: 1.25rem;
}
.pr-banner-eyebrow {
    font-family: 'DM Mono', monospace;
    font-size: .6rem; font-weight: 500;
    letter-spacing: .2em; text-transform: uppercase;
    color: rgba(255,167,38,.8); margin-bottom: .4rem;
}
.pr-banner-title {
    font-family: 'Playfair Display', serif;
    font-weight: 800; font-size: 1.75rem;
    color: #fff; line-height: 1.1;
}
.pr-banner-sub { font-size: .8rem; color: rgba(255,255,255,.55); margin-top: .35rem; }
.pr-banner-kpi-label {
    font-size: .62rem; color: rgba(255,255,255,.45);
    font-family: 'DM Mono', monospace; letter-spacing: .1em;
    text-transform: uppercase; margin-bottom: .2rem;
}
.pr-banner-kpi {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem; font-weight: 800; color: #fff;
}
.pr-q-pills {
    position: relative; z-index: 1;
    display: flex; gap: .5rem; flex-wrap: wrap;
}
.pr-q-pill {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .375rem 1rem; border-radius: 100px;
    font-size: .78rem; font-weight: 600;
    text-decoration: none;
    background: rgba(255,255,255,.1);
    color: rgba(255,255,255,.65);
    border: 1.5px solid rgba(255,255,255,.15);
    transition: all .18s;
}
.pr-q-pill:hover { background: rgba(255,255,255,.18); color: #fff; }
.pr-q-pill--active { background: #FFA726; color: var(--navy) !important; border-color: #FFA726; font-weight: 700; }
.pr-q-pill-dot { width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,.3); }
.pr-q-pill-dot--done { background: #6EE7B7; }

/* ── Stat strip ──────────────────────────────────────────── */
.pr-stat-strip {
    display: grid; grid-template-columns: repeat(4,1fr); gap: .875rem;
}
.pr-stat-card { padding: 1.125rem; }
.pr-stat-icon { width:38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center;margin-bottom:.75rem; }
.pr-stat-val { font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:#111827;line-height:1.15; }
.pr-stat-lbl { font-size:.72rem;color:#6B7280;font-weight:600;margin-top:.2rem; }
.pr-stat-hint { font-size:.68rem;color:#9CA3AF;margin-top:.2rem; }

/* ── Mid row: chart + remittances ───────────────────────── */
.pr-mid-row {
    display: grid; grid-template-columns: 3fr 2fr; gap: 1.125rem;
}
.pr-chart-card { padding: 1.375rem; }
.pr-chart-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1.125rem; flex-wrap: wrap; gap: .5rem;
}
.pr-chart-legend { display: flex; gap: 1rem; font-size: .72rem; font-weight: 600; }
.pr-legend-dot { width:10px;height:10px;border-radius:3px;display:inline-block;margin-right:.35rem; }
.pr-remit-card { overflow: hidden; }
.pr-remit-row {
    display: flex; align-items: center; gap: .875rem;
    padding: .875rem 1.25rem; border-bottom: 1px solid #F9FAFB;
    transition: background .15s;
}
.pr-remit-row:last-child { border-bottom: none; }
.pr-remit-row:hover { background: #F8F9FF; }
.pr-remit-row--overdue { background: #FFF5F5; }
.pr-remit-row--soon    { background: #FFFBF0; }
.pr-remit-period { font-size:.84rem;font-weight:600;color:#111827; }
.pr-remit-due { font-size:.72rem;color:#9CA3AF;margin-top:.1rem; }
.pr-remit-amount { font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#182738; }
.pr-remit-tbd { font-size:.72rem;color:#9CA3AF;font-style:italic; }

/* ── Tab bar ─────────────────────────────────────────────── */
.pr-tab-bar {
    display: flex; gap: 0;
    background: #fff; border-radius: 14px;
    border: 1px solid var(--border);
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
    overflow: hidden; padding: .25rem;
}
.pr-tab {
    flex: 1; display: flex; align-items: center; justify-content: center;
    gap: .4rem; padding: .625rem .5rem;
    font-size: .8rem; font-weight: 600; color: #6B7280;
    text-decoration: none; border-radius: 10px;
    transition: all .18s; text-align: center; white-space: nowrap;
}
.pr-tab:hover { color: var(--navy); background: #F0F2F8; }
.pr-tab--active { background: var(--navy); color: #fff; }

/* ── Table helpers ───────────────────────────────────────── */
.pr-section-title { font-family:'Playfair Display',serif;font-weight:700;font-size:.95rem;color:#111827; }
.pr-section-sub   { font-size:.72rem;color:#9CA3AF;margin-top:.15rem; }
.pr-table-topbar  { display:flex;align-items:center;justify-content:space-between;padding:1rem 1.375rem;border-bottom:1px solid #F3F4F6;flex-wrap:wrap;gap:.5rem; }
.pr-tfoot td      { background:#F5F6FF!important;border-top:2px solid #E8EAF6!important;border-bottom:none!important; }
.pr-gen-btn {
    display:inline-flex;align-items:center;justify-content:center;
    width:28px;height:28px;border-radius:8px;
    background:var(--navy-xlight);color:var(--navy);
    text-decoration:none;font-size:.72rem;transition:all .15s;
}
.pr-gen-btn:hover { background:var(--navy);color:#fff; }
.pr-sched-overdue td { background:#FFF5F5!important; }
.pr-sched-soon    td { background:#FFFBF0!important; }

/* ── Band reference ──────────────────────────────────────── */
.pr-band-ref { overflow: hidden; }

/* ── FIRS Return document ────────────────────────────────── */
.pr-return-wrap {
    display: flex; flex-direction: column; gap: 1rem;
}
.pr-return-close {
    display: flex; align-items: center; justify-content: center;
    width: 34px; height: 34px;
    background: var(--navy); color: #fff; border-radius: 50%;
    font-size: .8rem; text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,.2);
    align-self: flex-end;
}
.pr-return-doc {
    background: #fff; border-radius: 20px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    overflow: hidden;
}
.pr-return-head {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    padding: 1.75rem;
    position: relative; overflow: hidden;
}
.pr-return-watermark {
    position: absolute; right: -10px; top: 50%;
    transform: translateY(-50%) rotate(-20deg);
    font-family: 'Playfair Display', serif;
    font-size: 4rem; font-weight: 800;
    color: rgba(255,255,255,.06);
    pointer-events: none; user-select: none;
    white-space: nowrap;
}
.pr-return-eyebrow {
    font-family: 'DM Mono', monospace;
    font-size: .58rem; letter-spacing: .2em;
    text-transform: uppercase; color: rgba(255,167,38,.8);
    margin-bottom: .4rem;
}
.pr-return-doc-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem; font-weight: 800; color: #fff;
}
.pr-return-doc-sub { font-size: .75rem; color: rgba(255,255,255,.5); margin-top: .2rem; }
.pr-return-ref-label {
    font-family: 'DM Mono', monospace;
    font-size: .57rem; letter-spacing: .14em;
    text-transform: uppercase; color: rgba(255,167,38,.7); margin-bottom: .25rem;
}
.pr-return-ref { font-family:'DM Mono',monospace;font-size:.82rem;font-weight:600;color:#FFA726; }
.pr-return-divider { border-top:1px solid rgba(255,255,255,.1);margin:1rem 0; }
.pr-return-org-row {
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1rem;
}
.pr-return-field-label {
    font-size: .62rem; font-weight: 700;
    letter-spacing: .1em; text-transform: uppercase;
    color: rgba(255,255,255,.4); margin-bottom: .2rem;
}
.pr-return-field-val { font-size: .8rem; font-weight: 600; color: rgba(255,255,255,.9); }

/* Return table */
.pr-return-table {
    width: 100%; border-collapse: collapse; min-width: 700px;
}
.pr-return-table th {
    font-size: .65rem; font-weight: 700; letter-spacing: .07em;
    text-transform: uppercase; color: #9CA3AF;
    padding: .625rem 1rem; text-align: left;
    border-bottom: 2px solid #F3F4F6; background: #FAFBFF;
    white-space: nowrap;
}
.pr-return-table td {
    padding: .75rem 1rem; font-size: .82rem;
    color: #374151; border-bottom: 1px solid #F9FAFB;
}
.pr-return-table tbody tr:hover td { background: #F8F9FF; }
.pr-return-table tr:last-child td  { border-bottom: none; }
.pr-rt-sn { font-family:'DM Mono',monospace;font-size:.72rem;color:#9CA3AF;text-align:center; }
.pr-rt-grade {
    font-family:'DM Mono',monospace;font-size:.72rem;font-weight:700;
    padding:.18rem .5rem;border-radius:6px;
    background:var(--navy-xlight);color:var(--navy);
}
.pr-rt-num { text-align:right;font-family:'DM Mono',monospace;font-size:.8rem; }
.pr-rt-monthly { font-weight:800;color:#E65100!important; }
.pr-rt-tfoot td { background:#F5F6FF!important;border-top:2px solid #E8EAF6!important; }
.pr-rt-tfoot-label { padding:.875rem 1rem;font-weight:700;font-size:.82rem;color:#374151; }

/* Return summary strip */
.pr-return-summary {
    display: flex; align-items: center;
    margin: 0 1.75rem 1.5rem;
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    border-radius: 14px; overflow: hidden;
}
.pr-return-sum-item { flex:1;padding:.875rem 1.25rem; }
.pr-return-sum-sep  { width:1px;background:rgba(255,255,255,.12);align-self:stretch; }
.pr-return-sum-label {
    font-family:'DM Mono',monospace;font-size:.58rem;
    letter-spacing:.12em;text-transform:uppercase;
    color:rgba(255,255,255,.45);margin-bottom:.2rem;
}
.pr-return-sum-val {
    font-family:'DM Mono',monospace;font-size:.9rem;
    font-weight:800;color:#fff;
}

/* Signature block */
.pr-return-sigs {
    display: grid; grid-template-columns: repeat(3,1fr);
    gap: 2rem; padding: 1.5rem 1.75rem;
    border-top: 1px solid #F3F4F6;
}
.pr-return-sig-line { border-top:1.5px solid #374151;margin-bottom:.5rem;width:100%; }
.pr-return-sig-role { font-size:.65rem;color:#9CA3AF;font-weight:700;letter-spacing:.1em;text-transform:uppercase; }
.pr-return-sig-name { font-size:.82rem;font-weight:600;color:#374151;margin-top:.2rem; }
.pr-return-sig-date { font-size:.72rem;color:#9CA3AF;margin-top:.2rem; }
.pr-return-footer-note {
    padding:.875rem 1.75rem;border-top:1px solid #F3F4F6;
    font-size:.67rem;color:#9CA3AF;line-height:1.6;
}
.pr-return-actions {
    display:flex;gap:.625rem;flex-wrap:wrap;
}

/* ── Responsive ─────────────────────────────────────────── */
@media (max-width:1199px) {
    .pr-stat-strip { grid-template-columns:repeat(2,1fr); }
    .pr-mid-row    { grid-template-columns:1fr; }
}
@media (max-width:767px) {
    .pr-page { padding:.875rem .875rem 3rem;gap:1rem; }
    .pr-stat-strip { gap:.625rem; }
    .pr-banner-title { font-size:1.4rem; }
    .pr-return-org-row { grid-template-columns:repeat(2,1fr); }
    .pr-return-sigs { grid-template-columns:1fr;gap:1.25rem; }
    .hide-sm { display:none!important; }
}
@media (max-width:479px) {
    .pr-stat-strip { grid-template-columns:1fr 1fr; }
    .pr-banner-inner { flex-direction:column;align-items:flex-start; }
    .pr-return-org-row { grid-template-columns:1fr; }
    .hide-xs { display:none!important; }
}

/* ── Print ───────────────────────────────────────────────── */
@media print {
    .sidebar,.topbar,.pr-banner,.pr-stat-strip,.pr-mid-row,
    .pr-tab-bar,.pr-table-topbar .btn-ghost,
    .pr-gen-btn,.pr-return-close,.pr-return-actions { display:none!important; }
    /* If viewing a return, print only the return doc */
    .pr-return-wrap .pr-return-doc { display:block!important; }
    .main-content { margin-left:0!important; }
    .pr-page { padding:0!important; }
    .pr-return-doc { border:none!important;box-shadow:none!important;border-radius:0!important; }
    .pr-return-head,-webkit-print-color-adjust:exact;print-color-adjust:exact; }
    .pr-return-summary { -webkit-print-color-adjust:exact;print-color-adjust:exact; }
    /* If no return open, print the active table only */
    .card { box-shadow:none!important;border:1px solid #E5E7EB!important; }
}
</style>

<!-- ══════════════════════════════════════════════════════════
     CHART.JS
══════════════════════════════════════════════════════════ -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('payeChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [
                {
                    label: 'Gross Pay',
                    data: <?= json_encode($chartGross) ?>,
                    backgroundColor: 'rgba(24,39,56,.12)',
                    borderColor: '#182738',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    order: 2,
                },
                {
                    label: 'PAYE',
                    data: <?= json_encode($chartPaye) ?>,
                    backgroundColor: 'rgba(255,167,38,.85)',
                    borderColor: '#FB8C00',
                    borderWidth: 0,
                    borderRadius: 6,
                    order: 1,
                }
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
                        label: function (ctx) {
                            return ' ₦' + ctx.raw.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'DM Sans', size: 11 }, color: '#9CA3AF' }
                },
                y: {
                    grid: { color: '#F3F4F6' },
                    ticks: {
                        font: { family: 'DM Sans', size: 11 },
                        color: '#9CA3AF',
                        callback: function (v) { return '₦' + Math.round(v / 1000000) + 'M'; }
                    }
                }
            }
        }
    });
});
</script>

<?= plGsap() ?>