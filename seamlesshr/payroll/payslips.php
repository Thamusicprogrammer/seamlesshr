<?php
// ============================================================
//  payroll/payslips.php — Payslip Management
//  Candlelight Foundation Payroll System
// ============================================================
require_once '_shared.php';
payrollGuard();
$u = plUser();

$search       = trim($_GET['search'] ?? '');
$filterPeriod = $_GET['period'] ?? 'all';
$viewPayslip  = (int)($_GET['view'] ?? 0);

$periods = ['May 2025', 'April 2025', 'March 2025', 'February 2025', 'January 2025'];

$allPayslips = [
    ['id'=>1,  'staff'=>'David Adeleke',  'role'=>'Finance Manager',          'dept'=>'Finance',         'grade'=>'GL14','period'=>'May 2025',      'gross'=>850000,'paye'=>170000,'pension'=>68000,'net'=>612000,  'date'=>'2025-05-25','status'=>'sent',   'bank'=>'GTBank',   'acct'=>'··· 4521','basic'=>680000,'housing'=>102000,'transport'=>51000,'medical'=>17000],
    ['id'=>2,  'staff'=>'Bayo Nwosu',     'role'=>'Head of Therapy',          'dept'=>'Therapy Services','grade'=>'GL14','period'=>'May 2025',      'gross'=>820000,'paye'=>164000,'pension'=>65600,'net'=>590400,  'date'=>'2025-05-25','status'=>'sent',   'bank'=>'Access',   'acct'=>'··· 7823','basic'=>656000,'housing'=>98400, 'transport'=>49200,'medical'=>16400],
    ['id'=>3,  'staff'=>'Amaka Okonkwo',  'role'=>'Head of Special Education','dept'=>'Special Ed',      'grade'=>'GL13','period'=>'May 2025',      'gross'=>800000,'paye'=>160000,'pension'=>64000,'net'=>576000,  'date'=>'2025-05-25','status'=>'sent',   'bank'=>'Zenith',   'acct'=>'··· 3341','basic'=>640000,'housing'=>96000, 'transport'=>48000,'medical'=>16000],
    ['id'=>4,  'staff'=>'Ifeoma Okeke',   'role'=>'HR Manager',               'dept'=>'Human Resources', 'grade'=>'GL13','period'=>'May 2025',      'gross'=>790000,'paye'=>158000,'pension'=>63200,'net'=>568800,  'date'=>'2025-05-25','status'=>'pending','bank'=>'UBA',      'acct'=>'··· 9901','basic'=>632000,'housing'=>94800, 'transport'=>47400,'medical'=>15800],
    ['id'=>5,  'staff'=>'Chioma Ibe',     'role'=>'Senior Office Manager',    'dept'=>'Administration',  'grade'=>'GL12','period'=>'May 2025',      'gross'=>750000,'paye'=>150000,'pension'=>60000,'net'=>540000,  'date'=>'2025-05-25','status'=>'pending','bank'=>'First',    'acct'=>'··· 2234','basic'=>600000,'housing'=>90000, 'transport'=>45000,'medical'=>15000],
    ['id'=>6,  'staff'=>'Sola Ojo',       'role'=>'Accountant',               'dept'=>'Finance',         'grade'=>'GL10','period'=>'May 2025',      'gross'=>550000,'paye'=>110000,'pension'=>44000,'net'=>396000,  'date'=>'2025-05-25','status'=>'sent',   'bank'=>'GTBank',   'acct'=>'··· 8812','basic'=>440000,'housing'=>66000, 'transport'=>33000,'medical'=>11000],
    ['id'=>7,  'staff'=>'Miriam Dike',    'role'=>'Payroll Officer',          'dept'=>'Finance',         'grade'=>'GL09','period'=>'May 2025',      'gross'=>480000,'paye'=>96000, 'pension'=>38400,'net'=>345600,  'date'=>'2025-05-25','status'=>'sent',   'bank'=>'Zenith',   'acct'=>'··· 5567','basic'=>384000,'housing'=>57600, 'transport'=>28800,'medical'=>9600],
    ['id'=>8,  'staff'=>'Fatima Kabiru',  'role'=>'Teaching Assistant',       'dept'=>'Special Ed',      'grade'=>'GL07','period'=>'May 2025',      'gross'=>340000,'paye'=>68000, 'pension'=>27200,'net'=>244800,  'date'=>'2025-05-25','status'=>'pending','bank'=>'Access',   'acct'=>'··· 4490','basic'=>272000,'housing'=>40800, 'transport'=>20400,'medical'=>6800],
    ['id'=>9,  'staff'=>'Ngozi Adeleke',  'role'=>'Classroom Assistant',      'dept'=>'Special Ed',      'grade'=>'GL06','period'=>'April 2025',    'gross'=>310000,'paye'=>62000, 'pension'=>24800,'net'=>223200,  'date'=>'2025-04-25','status'=>'sent',   'bank'=>'UBA',      'acct'=>'··· 3312','basic'=>248000,'housing'=>37200, 'transport'=>18600,'medical'=>6200],
    ['id'=>10, 'staff'=>'Tunde Bello',    'role'=>'Therapy Liaison Officer',  'dept'=>'Therapy Services','grade'=>'GL08','period'=>'April 2025',    'gross'=>390000,'paye'=>78000, 'pension'=>31200,'net'=>280800,  'date'=>'2025-04-25','status'=>'sent',   'bank'=>'First',    'acct'=>'··· 7743','basic'=>312000,'housing'=>46800, 'transport'=>23400,'medical'=>7800],
    ['id'=>11, 'staff'=>'David Adeleke',  'role'=>'Finance Manager',          'dept'=>'Finance',         'grade'=>'GL14','period'=>'April 2025',    'gross'=>850000,'paye'=>170000,'pension'=>68000,'net'=>612000,  'date'=>'2025-04-25','status'=>'sent',   'bank'=>'GTBank',   'acct'=>'··· 4521','basic'=>680000,'housing'=>102000,'transport'=>51000,'medical'=>17000],
    ['id'=>12, 'staff'=>'Amaka Okonkwo',  'role'=>'Head of Special Education','dept'=>'Special Ed',      'grade'=>'GL13','period'=>'April 2025',    'gross'=>800000,'paye'=>160000,'pension'=>64000,'net'=>576000,  'date'=>'2025-04-25','status'=>'sent',   'bank'=>'Zenith',   'acct'=>'··· 3341','basic'=>640000,'housing'=>96000, 'transport'=>48000,'medical'=>16000],
];

// ── Filtering ─────────────────────────────────────────────────
$filtered = array_values(array_filter($allPayslips, function ($p) use ($search, $filterPeriod) {
    if ($filterPeriod !== 'all' && $p['period'] !== $filterPeriod) return false;
    if ($search && stripos($p['staff'].' '.$p['dept'].' '.$p['role'], $search) === false) return false;
    return true;
}));

// ── Viewed payslip ─────────────────────────────────────────────
$viewing = null;
if ($viewPayslip) {
    foreach ($allPayslips as $p) {
        if ($p['id'] === $viewPayslip) { $viewing = $p; break; }
    }
}

// ── Stats ──────────────────────────────────────────────────────
$sentCount    = count(array_filter($allPayslips, fn($p) => $p['status'] === 'sent'));
$pendingCount = count(array_filter($allPayslips, fn($p) => $p['status'] === 'pending'));
$netTotal     = array_sum(array_column($allPayslips, 'net'));

// ── Reference number helper ────────────────────────────────────
function makeRef(array $p): string {
    return 'CLSN-' . strtoupper(substr(str_replace(' ', '', $p['period']), 0, 3))
         . date('Y', strtotime($p['date'])) . '-' . str_pad($p['id'], 4, '0', STR_PAD_LEFT);
}

echo plHead('Payslips');
?>
<body>

<?= plSidebar('payslips') ?>

<div class="main-content">
<?= plTopbar('Payslips') ?>

<!-- ═══════════════════════════════════════════════════════════
     PAGE WRAPPER
═══════════════════════════════════════════════════════════ -->
<div class="ps-page page-content">

    <!-- ── Page header ─────────────────────────────────────── -->
    <div class="ps-header anim">
        <div>
            <h1 class="ps-page-title">Payslips</h1>
            <p class="ps-page-sub">
                <?= count($allPayslips) ?> total &nbsp;·&nbsp;
                <span style="color:#16A34A;font-weight:600;"><?= $sentCount ?> sent</span>
                &nbsp;·&nbsp;
                <span style="color:#E65100;font-weight:600;"><?= $pendingCount ?> pending</span>
            </p>
        </div>
        <div style="display:flex;gap:.625rem;flex-shrink:0;flex-wrap:wrap;">
            <button class="btn-ghost" onclick="window.print()">
                <i class="fas fa-print"></i><span class="hide-sm"> Print View</span>
            </button>
            <button class="btn-ghost">
                <i class="fas fa-paper-plane"></i><span class="hide-sm"> Send Pending (<?= $pendingCount ?>)</span>
            </button>
            <button class="btn-gold">
                <i class="fas fa-file-export"></i><span class="hide-sm"> Export PDF</span>
            </button>
        </div>
    </div>

    <!-- ── Stat strip ──────────────────────────────────────── -->
    <div class="ps-stat-strip anim">
        <?php foreach ([
            ['Sent',       $sentCount,              'check-circle',   '#1A6B3A','#E8F5EE', null],
            ['Pending',    $pendingCount,            'clock',          '#E65100','#FFF3E0', null],
            ['Total',      count($allPayslips),      'file-invoice',   '#182738','#E8EAF6', null],
            ['Net Disbursed', plCurrency($netTotal), 'money-bill-wave','#8E24AA','#F3E5F5', 'This period'],
        ] as [$lbl, $val, $ico, $col, $bg, $hint]): ?>
        <div class="ps-stat-card stat-card">
            <div class="ps-stat-icon" style="background:<?= $bg ?>;">
                <i class="fas fa-<?= $ico ?>" style="color:<?= $col ?>;font-size:.9rem;"></i>
            </div>
            <div class="ps-stat-val"><?= $val ?></div>
            <div class="ps-stat-lbl"><?= $lbl ?></div>
            <?php if ($hint): ?><div class="ps-stat-hint"><?= $hint ?></div><?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ── Filter bar ──────────────────────────────────────── -->
    <div class="ps-filters anim">
        <form method="GET" class="ps-filter-form" id="filterForm">
            <!-- Search -->
            <div class="ps-search-wrap">
                <i class="fas fa-search ps-search-icon"></i>
                <input type="text" name="search" id="searchInput"
                       value="<?= htmlspecialchars($search, ENT_QUOTES) ?>"
                       placeholder="Search by name, department…"
                       class="ps-search-input"
                       autocomplete="off">
                <?php if ($search): ?>
                <button type="button" onclick="document.getElementById('searchInput').value='';document.getElementById('filterForm').submit();" class="ps-search-clear">
                    <i class="fas fa-times"></i>
                </button>
                <?php endif; ?>
            </div>

            <!-- Period pills -->
            <div class="ps-period-pills">
                <a href="?<?= $search ? 'search='.urlencode($search).'&' : '' ?>period=all"
                   class="ps-pill <?= $filterPeriod === 'all' ? 'ps-pill--active' : '' ?>">All</a>
                <?php foreach ($periods as $p): ?>
                <a href="?<?= $search ? 'search='.urlencode($search).'&' : '' ?>period=<?= urlencode($p) ?>"
                   class="ps-pill <?= $filterPeriod === $p ? 'ps-pill--active' : '' ?>">
                    <?= htmlspecialchars($p, ENT_QUOTES) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </form>

        <span class="ps-result-count"><?= count($filtered) ?> result<?= count($filtered) !== 1 ? 's' : '' ?></span>
    </div>

    <!-- ── Split panel ─────────────────────────────────────── -->
    <div class="ps-split <?= $viewing ? 'ps-split--open' : '' ?>">

        <!-- LEFT: Table list -->
        <div class="ps-list-panel anim">
            <div class="ps-list-card">
                <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                    <table class="data-table" style="min-width:600px;">
                        <thead>
                            <tr>
                                <th style="padding-left:1.25rem;width:36px;">
                                    <input type="checkbox" id="psCheckAll" style="accent-color:var(--navy);cursor:pointer;" onchange="document.querySelectorAll('.ps-row-cb').forEach(c=>c.checked=this.checked)">
                                </th>
                                <th>Staff Member</th>
                                <th>Period</th>
                                <th style="text-align:right;">Gross</th>
                                <th style="text-align:right;">Net Pay</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($filtered)): ?>
                            <tr>
                                <td colspan="7" style="text-align:center;padding:3rem 1rem;color:#9CA3AF;">
                                    <i class="fas fa-search" style="font-size:1.5rem;display:block;margin-bottom:.5rem;opacity:.4;"></i>
                                    No payslips match your filter.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($filtered as $ps):
                                $isActive = ($viewing && $viewing['id'] === $ps['id']);
                            ?>
                            <tr class="ps-row <?= $isActive ? 'ps-row--active' : '' ?>" data-id="<?= $ps['id'] ?>">
                                <td style="padding-left:1.25rem;">
                                    <input type="checkbox" class="ps-row-cb" style="accent-color:var(--navy);cursor:pointer;">
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:.625rem;">
                                        <img src="<?= plAvatar($ps['staff']) ?>" style="width:32px;height:32px;border-radius:9px;object-fit:cover;flex-shrink:0;border:1.5px solid rgba(24,39,56,.08);">
                                        <div>
                                            <div style="font-weight:600;font-size:.84rem;color:#111827;"><?= htmlspecialchars($ps['staff'], ENT_QUOTES) ?></div>
                                            <div style="font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($ps['dept'], ENT_QUOTES) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size:.8rem;font-weight:500;color:#374151;"><?= htmlspecialchars($ps['period'], ENT_QUOTES) ?></span>
                                </td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;color:#374151;"><?= plCurrency($ps['gross']) ?></td>
                                <td style="text-align:right;font-family:'DM Mono',monospace;font-size:.8rem;font-weight:700;color:#182738;"><?= plCurrency($ps['net']) ?></td>
                                <td>
                                    <?php if ($ps['status'] === 'sent'): ?>
                                    <span class="badge" style="background:#DCFCE7;color:#16A34A;">
                                        <i class="fas fa-check" style="font-size:.55rem;"></i> Sent
                                    </span>
                                    <?php else: ?>
                                    <span class="badge" style="background:#FFF3E0;color:#E65100;">
                                        <i class="fas fa-clock" style="font-size:.55rem;"></i> Pending
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display:flex;gap:.35rem;">
                                        <a href="?<?= $filterPeriod !== 'all' ? 'period='.urlencode($filterPeriod).'&' : '' ?><?= $search ? 'search='.urlencode($search).'&' : '' ?>view=<?= $ps['id'] ?>"
                                           class="ps-action-btn ps-action-view" title="View payslip">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="ps-action-btn ps-action-dl" title="Download PDF" onclick="alert('PDF download coming once DB is connected.')">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIGHT: Payslip detail panel -->
        <?php if ($viewing): ?>
        <div class="ps-detail-panel anim" id="psDetail">

            <!-- Close button -->
            <a href="payslips.php?<?= $filterPeriod !== 'all' ? 'period='.urlencode($filterPeriod) : '' ?>"
               class="ps-detail-close" title="Close">
                <i class="fas fa-times"></i>
            </a>

            <!-- ── Printable payslip document ── -->
            <div class="ps-slip" id="slipDoc">

                <!-- Slip header / letterhead -->
                <div class="ps-slip-head">
                    <div class="ps-slip-watermark">PAYSLIP</div>

                    <div class="ps-slip-head-inner">
                        <!-- Org info -->
                        <div>
                            <div class="ps-slip-org-logo">
                                <i class="fas fa-users-cog" style="color:#FFA726;font-size:1rem;"></i>
                            </div>
                            <div class="ps-slip-org-name">Candlelight Foundation</div>
                            <div class="ps-slip-org-sub">For Children With Special Needs</div>
                            <div class="ps-slip-org-detail">
                                <i class="fas fa-map-marker-alt" style="width:12px;"></i> Victoria Island, Lagos, Nigeria
                            </div>
                            <div class="ps-slip-org-detail">
                                <i class="fas fa-envelope" style="width:12px;"></i> payroll@clsn.org.ng
                            </div>
                        </div>
                        <!-- Slip meta -->
                        <div style="text-align:right;">
                            <div class="ps-slip-ref-label">Reference No.</div>
                            <div class="ps-slip-ref"><?= makeRef($viewing) ?></div>
                            <div class="ps-slip-meta-row">
                                <span class="ps-slip-meta-label">Pay Period</span>
                                <span class="ps-slip-meta-val"><?= htmlspecialchars($viewing['period'], ENT_QUOTES) ?></span>
                            </div>
                            <div class="ps-slip-meta-row">
                                <span class="ps-slip-meta-label">Pay Date</span>
                                <span class="ps-slip-meta-val"><?= plDate($viewing['date']) ?></span>
                            </div>
                            <div class="ps-slip-meta-row">
                                <span class="ps-slip-meta-label">Grade Level</span>
                                <span class="ps-slip-meta-val"><?= htmlspecialchars($viewing['grade'], ENT_QUOTES) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="ps-slip-divider"></div>

                    <!-- Employee info strip -->
                    <div class="ps-slip-employee">
                        <img src="<?= plAvatar($viewing['staff']) ?>" class="ps-slip-avatar">
                        <div style="flex:1;min-width:0;">
                            <div class="ps-slip-emp-name"><?= htmlspecialchars($viewing['staff'], ENT_QUOTES) ?></div>
                            <div class="ps-slip-emp-role"><?= htmlspecialchars($viewing['role'], ENT_QUOTES) ?></div>
                            <div class="ps-slip-emp-dept">
                                <i class="fas fa-building" style="font-size:.6rem;margin-right:.3rem;opacity:.6;"></i>
                                <?= htmlspecialchars($viewing['dept'], ENT_QUOTES) ?>
                            </div>
                        </div>
                        <div style="text-align:right;flex-shrink:0;">
                            <div class="ps-slip-meta-label">Bank</div>
                            <div class="ps-slip-meta-val"><?= htmlspecialchars($viewing['bank'], ENT_QUOTES) ?></div>
                            <div class="ps-slip-meta-label" style="margin-top:.2rem;">Account</div>
                            <div style="font-family:'DM Mono',monospace;font-size:.75rem;color:#374151;"><?= htmlspecialchars($viewing['acct'], ENT_QUOTES) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Slip body: Earnings + Deductions side by side -->
                <div class="ps-slip-body">
                    <!-- Earnings -->
                    <div class="ps-slip-section">
                        <div class="ps-slip-section-head ps-slip-section-head--earn">
                            <i class="fas fa-plus-circle" style="font-size:.7rem;margin-right:.35rem;"></i>Earnings
                        </div>
                        <table class="ps-slip-table">
                            <thead><tr>
                                <th>Description</th>
                                <th style="text-align:right;">Amount</th>
                            </tr></thead>
                            <tbody>
                                <?php foreach ([
                                    ['Basic Salary',       $viewing['basic']],
                                    ['Housing Allowance',  $viewing['housing']],
                                    ['Transport Allowance',$viewing['transport']],
                                    ['Medical Allowance',  $viewing['medical']],
                                ] as [$l, $v]): ?>
                                <tr>
                                    <td><?= $l ?></td>
                                    <td style="text-align:right;font-family:'DM Mono',monospace;"><?= plCurrency($v) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="ps-slip-total-row ps-slip-total-earn">
                                    <td>Gross Pay</td>
                                    <td style="text-align:right;font-family:'DM Mono',monospace;"><?= plCurrency($viewing['gross']) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Deductions -->
                    <div class="ps-slip-section">
                        <div class="ps-slip-section-head ps-slip-section-head--ded">
                            <i class="fas fa-minus-circle" style="font-size:.7rem;margin-right:.35rem;"></i>Deductions
                        </div>
                        <table class="ps-slip-table">
                            <thead><tr>
                                <th>Description</th>
                                <th style="text-align:right;">Amount</th>
                            </tr></thead>
                            <tbody>
                                <?php foreach ([
                                    ['PAYE Tax (FIR)',       $viewing['paye'],    '#B91C1C'],
                                    ['Pension (Employee 8%)',$viewing['pension'], '#7E22CE'],
                                ] as [$l, $v, $col]): ?>
                                <tr>
                                    <td><?= $l ?></td>
                                    <td style="text-align:right;font-family:'DM Mono',monospace;color:<?= $col ?>;">−<?= plCurrency($v) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <!-- Spacer rows to align tfoot with left column -->
                                <tr style="visibility:hidden;"><td colspan="2" style="padding:.45rem 0;border:none;">&nbsp;</td></tr>
                                <tr style="visibility:hidden;"><td colspan="2" style="padding:.45rem 0;border:none;">&nbsp;</td></tr>
                            </tbody>
                            <tfoot>
                                <tr class="ps-slip-total-row ps-slip-total-ded">
                                    <td>Total Deductions</td>
                                    <td style="text-align:right;font-family:'DM Mono',monospace;">−<?= plCurrency($viewing['paye'] + $viewing['pension']) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Net pay footer -->
                <div class="ps-slip-net">
                    <div>
                        <div class="ps-slip-net-label">Net Pay</div>
                        <div class="ps-slip-net-sub">Credited to <?= htmlspecialchars($viewing['bank'], ENT_QUOTES) ?> <?= htmlspecialchars($viewing['acct'], ENT_QUOTES) ?></div>
                    </div>
                    <div class="ps-slip-net-amount"><?= plCurrency($viewing['net']) ?></div>
                </div>

                <!-- Breakdown bar -->
                <div class="ps-slip-bar-wrap">
                    <?php
                    $earnPct = round(($viewing['gross'] / $viewing['gross']) * 100);
                    $payePct = round(($viewing['paye'] / $viewing['gross']) * 100, 1);
                    $pensPct = round(($viewing['pension'] / $viewing['gross']) * 100, 1);
                    $netPct  = round(($viewing['net'] / $viewing['gross']) * 100, 1);
                    ?>
                    <div class="ps-slip-bar">
                        <div style="width:<?= $netPct ?>%;background:linear-gradient(to right,#182738,#2c5282);" class="ps-slip-bar-seg" title="Net <?= $netPct ?>%"></div>
                        <div style="width:<?= $payePct ?>%;background:#EF4444;" class="ps-slip-bar-seg" title="PAYE <?= $payePct ?>%"></div>
                        <div style="width:<?= $pensPct ?>%;background:#A855F7;" class="ps-slip-bar-seg" title="Pension <?= $pensPct ?>%"></div>
                    </div>
                    <div class="ps-slip-bar-legend">
                        <span><span class="ps-bar-dot" style="background:#182738;"></span>Net <?= $netPct ?>%</span>
                        <span><span class="ps-bar-dot" style="background:#EF4444;"></span>PAYE <?= $payePct ?>%</span>
                        <span><span class="ps-bar-dot" style="background:#A855F7;"></span>Pension <?= $pensPct ?>%</span>
                    </div>
                </div>

                <!-- Slip footer: status + signature -->
                <div class="ps-slip-footer">
                    <div>
                        <div class="ps-slip-status-wrap">
                            <?php if ($viewing['status'] === 'sent'): ?>
                            <span class="badge" style="background:#DCFCE7;color:#16A34A;">
                                <i class="fas fa-check-circle" style="font-size:.65rem;"></i> Delivered to staff
                            </span>
                            <?php else: ?>
                            <span class="badge" style="background:#FFF3E0;color:#E65100;">
                                <i class="fas fa-clock" style="font-size:.65rem;"></i> Pending delivery
                            </span>
                            <?php endif; ?>
                        </div>
                        <p class="ps-slip-footer-note">
                            This payslip is computer-generated and valid without a physical signature.
                            Reference: <strong><?= makeRef($viewing) ?></strong>
                        </p>
                    </div>
                    <div class="ps-slip-sig">
                        <div class="ps-slip-sig-line"></div>
                        <div class="ps-slip-sig-label">Authorised Signatory</div>
                        <div class="ps-slip-sig-name">CLSN Finance Office</div>
                    </div>
                </div>

            </div><!-- /ps-slip -->

            <!-- Actions below the slip -->
            <div class="ps-detail-actions">
                <button class="btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn-gold" onclick="alert('PDF export coming once DB is connected.')">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>
                <?php if ($viewing['status'] === 'pending'): ?>
                <button class="btn-ghost">
                    <i class="fas fa-paper-plane"></i> Send to Staff
                </button>
                <?php endif; ?>
                <a href="payslips.php?<?= $filterPeriod !== 'all' ? 'period='.urlencode($filterPeriod) : '' ?>"
                   class="btn-ghost ps-close-link">
                    <i class="fas fa-times"></i><span class="hide-sm"> Close</span>
                </a>
            </div>

        </div><!-- /ps-detail-panel -->
        <?php endif; ?>

    </div><!-- /ps-split -->

</div><!-- /ps-page -->

<!-- ═══════════════════════════════════════════════════════════
     PAGE-SPECIFIC STYLES
═══════════════════════════════════════════════════════════ -->
<style>

/* ── Page layout ─────────────────────────────────────────── */
.ps-page {
    padding: 1.375rem 1.5rem 3rem;
    display: flex; flex-direction: column; gap: 1.125rem;
}

/* ── Header ──────────────────────────────────────────────── */
.ps-header {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: .875rem;
}
.ps-page-title {
    font-family: 'Playfair Display', serif;
    font-weight: 800; font-size: 1.5rem; color: #111827;
}
.ps-page-sub {
    font-size: .78rem; color: #9CA3AF; margin-top: .2rem;
}

/* ── Stat strip ──────────────────────────────────────────── */
.ps-stat-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: .875rem;
}
.ps-stat-card { padding: 1.125rem; }
.ps-stat-icon {
    width: 38px; height: 38px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: .75rem;
}
.ps-stat-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.35rem; font-weight: 700;
    color: #111827; line-height: 1.15;
}
.ps-stat-lbl {
    font-size: .72rem; color: #6B7280; font-weight: 600; margin-top: .2rem;
}
.ps-stat-hint { font-size: .68rem; color: #9CA3AF; margin-top: .2rem; }

/* ── Filter bar ──────────────────────────────────────────── */
.ps-filters {
    display: flex; align-items: center; gap: .875rem; flex-wrap: wrap;
}
.ps-filter-form {
    flex: 1; min-width: 0;
    display: flex; align-items: center; gap: .75rem; flex-wrap: wrap;
}
.ps-search-wrap {
    position: relative; flex: 1; min-width: 200px;
}
.ps-search-icon {
    position: absolute; left: .875rem; top: 50%;
    transform: translateY(-50%); color: #9CA3AF;
    font-size: .75rem; pointer-events: none;
}
.ps-search-input {
    width: 100%; padding: .6rem .875rem .6rem 2.5rem;
    border: 1.5px solid #E5E7EB; border-radius: 10px;
    font-size: .84rem; font-family: 'DM Sans', sans-serif;
    outline: none; transition: border-color .2s, box-shadow .2s;
    background: #fff; color: #111827;
}
.ps-search-input:focus {
    border-color: var(--navy-light);
    box-shadow: 0 0 0 3px rgba(44,82,130,.1);
}
.ps-search-clear {
    position: absolute; right: .625rem; top: 50%; transform: translateY(-50%);
    background: #E5E7EB; border: none; border-radius: 50%;
    width: 18px; height: 18px; display: flex; align-items: center;
    justify-content: center; cursor: pointer; font-size: .6rem; color: #6B7280;
}
.ps-period-pills {
    display: flex; gap: .4rem; overflow-x: auto;
    padding-bottom: 2px; flex-shrink: 0;
    -webkit-overflow-scrolling: touch;
}
.ps-pill {
    display: inline-flex; align-items: center;
    padding: .375rem .875rem;
    border-radius: 100px;
    font-size: .76rem; font-weight: 600;
    white-space: nowrap;
    text-decoration: none;
    background: #fff;
    color: #6B7280;
    border: 1.5px solid #E5E7EB;
    transition: all .18s;
}
.ps-pill:hover { border-color: var(--navy); color: var(--navy); }
.ps-pill--active {
    background: var(--navy); color: #fff !important;
    border-color: var(--navy) !important;
}
.ps-result-count {
    font-size: .75rem; color: #9CA3AF; white-space: nowrap; flex-shrink: 0;
}

/* ── Split layout ─────────────────────────────────────────── */
.ps-split {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.125rem;
    align-items: start;
}
.ps-split--open {
    grid-template-columns: 1fr 520px;
}

/* ── List panel ──────────────────────────────────────────── */
.ps-list-card {
    background: #fff; border-radius: 20px;
    border: 1px solid var(--border);
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    overflow: hidden;
}
.ps-row { cursor: pointer; transition: background .15s; }
.ps-row:hover td { background: #F8F9FF !important; }
.ps-row--active td { background: #EEF2FF !important; }
.ps-row--active td:first-child { border-left: 3px solid var(--navy); }

.ps-action-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 8px;
    font-size: .72rem; text-decoration: none;
    border: none; cursor: pointer; transition: all .15s;
}
.ps-action-view { background: var(--navy-xlight); color: var(--navy); }
.ps-action-view:hover { background: var(--navy); color: #fff; }
.ps-action-dl { background: #F3F4F6; color: #374151; }
.ps-action-dl:hover { background: #374151; color: #fff; }

/* ── Detail panel ─────────────────────────────────────────── */
.ps-detail-panel {
    position: relative;
}
.ps-detail-close {
    display: none; /* shown via responsive override */
}
.ps-detail-actions {
    display: flex; gap: .625rem; flex-wrap: wrap;
    margin-top: 1rem;
    padding: 0 1px; /* align with card edge */
}

/* ── Payslip document ─────────────────────────────────────── */
.ps-slip {
    background: #fff;
    border-radius: 20px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 20px rgba(0,0,0,.08);
    overflow: hidden;
}
.ps-slip-head {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    padding: 1.5rem 1.75rem;
    position: relative; overflow: hidden;
}
.ps-slip-watermark {
    position: absolute; right: -20px; top: 50%; transform: translateY(-50%) rotate(-25deg);
    font-family: 'Playfair Display', serif;
    font-size: 4.5rem; font-weight: 800;
    color: rgba(255,255,255,.05);
    pointer-events: none; user-select: none;
    white-space: nowrap;
}
.ps-slip-head-inner {
    position: relative; z-index: 1;
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap;
}
.ps-slip-org-logo {
    width: 38px; height: 38px; border-radius: 11px;
    background: rgba(255,255,255,.12);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: .5rem;
}
.ps-slip-org-name {
    font-family: 'Playfair Display', serif;
    font-weight: 800; font-size: 1rem; color: #fff;
}
.ps-slip-org-sub {
    font-size: .72rem; color: rgba(255,255,255,.5); margin-top: .1rem;
}
.ps-slip-org-detail {
    font-size: .68rem; color: rgba(255,255,255,.4);
    margin-top: .25rem;
}
.ps-slip-ref-label {
    font-family: 'DM Mono', monospace;
    font-size: .57rem; letter-spacing: .14em; text-transform: uppercase;
    color: rgba(255,167,38,.7); margin-bottom: .25rem;
}
.ps-slip-ref {
    font-family: 'DM Mono', monospace;
    font-size: .82rem; font-weight: 600;
    color: #FFA726;
}
.ps-slip-meta-row {
    display: flex; gap: .5rem; justify-content: flex-end;
    margin-top: .25rem;
}
.ps-slip-meta-label {
    font-size: .67rem; color: rgba(255,255,255,.4);
}
.ps-slip-meta-val {
    font-size: .72rem; font-weight: 600; color: rgba(255,255,255,.85);
    font-family: 'DM Mono', monospace;
}
.ps-slip-divider {
    border-top: 1px solid rgba(255,255,255,.1);
    margin: 1rem 0;
}
.ps-slip-employee {
    position: relative; z-index: 1;
    display: flex; align-items: center; gap: .875rem; flex-wrap: wrap;
}
.ps-slip-avatar {
    width: 44px; height: 44px; border-radius: 12px; object-fit: cover;
    border: 2px solid rgba(255,255,255,.22); flex-shrink: 0;
}
.ps-slip-emp-name {
    font-family: 'Playfair Display', serif;
    font-weight: 700; font-size: .95rem; color: #fff;
}
.ps-slip-emp-role {
    font-size: .73rem; color: rgba(255,255,255,.6); margin-top: .1rem;
}
.ps-slip-emp-dept {
    font-size: .68rem; color: rgba(255,255,255,.4); margin-top: .15rem;
}

/* Slip body: side-by-side sections */
.ps-slip-body {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
}
.ps-slip-section {
    padding: 1.25rem 1.5rem;
}
.ps-slip-section:first-child {
    border-right: 1px solid #F3F4F6;
}
.ps-slip-section-head {
    font-size: .65rem; font-weight: 700;
    letter-spacing: .12em; text-transform: uppercase;
    padding: .35rem .75rem;
    border-radius: 8px;
    margin-bottom: .875rem;
    display: inline-flex; align-items: center;
}
.ps-slip-section-head--earn { background: #EEF0FF; color: #182738; }
.ps-slip-section-head--ded  { background: #FFF3F0; color: #B91C1C; }

.ps-slip-table {
    width: 100%; border-collapse: collapse; font-size: .8rem;
}
.ps-slip-table th {
    font-size: .65rem; font-weight: 700;
    letter-spacing: .07em; text-transform: uppercase;
    color: #9CA3AF; padding: .3rem 0;
    border-bottom: 1px solid #F3F4F6; text-align: left;
}
.ps-slip-table td {
    padding: .45rem 0;
    color: #374151;
    border-bottom: 1px solid #F9FAFB;
}
.ps-slip-table tbody tr:last-of-type td { border-bottom: none; }
.ps-slip-total-row td {
    font-weight: 700; font-size: .84rem;
    padding: .6rem 0;
    border-top: 2px solid #E8EAF6 !important; border-bottom: none !important;
}
.ps-slip-total-earn td { color: #182738; }
.ps-slip-total-ded  td { color: #B91C1C; }

/* Net pay strip */
.ps-slip-net {
    margin: 0 1.5rem 1.25rem;
    background: linear-gradient(135deg, #182738 0%, #2c5282 100%);
    border-radius: 14px;
    padding: 1.125rem 1.375rem;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: .5rem;
}
.ps-slip-net-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem; font-weight: 700;
    letter-spacing: .15em; text-transform: uppercase;
    color: rgba(255,167,38,.9);
}
.ps-slip-net-sub {
    font-size: .67rem; color: rgba(255,255,255,.45); margin-top: .2rem;
}
.ps-slip-net-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.75rem; font-weight: 800; color: #fff;
    white-space: nowrap;
}

/* Breakdown bar */
.ps-slip-bar-wrap { padding: 0 1.5rem 1.25rem; }
.ps-slip-bar {
    height: 7px; border-radius: 100px;
    overflow: hidden; display: flex; gap: 2px;
    background: #F3F4F6; margin-bottom: .5rem;
}
.ps-slip-bar-seg {
    height: 100%; border-radius: 100px;
    transition: width 1.2s cubic-bezier(.4,0,.2,1);
}
.ps-slip-bar-legend {
    display: flex; gap: 1rem; font-size: .67rem; color: #6B7280;
}
.ps-bar-dot {
    width: 7px; height: 7px; border-radius: 50%;
    display: inline-block; margin-right: .3rem; vertical-align: middle;
}

/* Slip footer */
.ps-slip-footer {
    display: flex; align-items: flex-end; justify-content: space-between;
    padding: 1rem 1.5rem 1.25rem;
    border-top: 1px solid #F3F4F6;
    gap: 1rem; flex-wrap: wrap;
}
.ps-slip-status-wrap { margin-bottom: .5rem; }
.ps-slip-footer-note {
    font-size: .67rem; color: #9CA3AF; line-height: 1.5; max-width: 300px;
}
.ps-slip-sig { text-align: center; flex-shrink: 0; }
.ps-slip-sig-line {
    width: 100px; border-top: 1.5px solid #D1D5DB; margin: 0 auto .35rem;
}
.ps-slip-sig-label {
    font-size: .62rem; color: #9CA3AF; text-transform: uppercase; letter-spacing: .1em;
}
.ps-slip-sig-name {
    font-size: .72rem; font-weight: 600; color: #374151; margin-top: .15rem;
}

/* ── Responsive ─────────────────────────────────────────── */
@media (max-width: 1279px) {
    .ps-split--open { grid-template-columns: 1fr 460px; }
}
@media (max-width: 1023px) {
    .ps-stat-strip { grid-template-columns: repeat(2, 1fr); }
    .ps-split--open {
        grid-template-columns: 1fr;
    }
    /* Detail panel becomes a fixed overlay on tablet/mobile */
    .ps-detail-panel {
        position: fixed;
        inset: 0; top: 64px;
        z-index: 90;
        background: var(--surface);
        overflow-y: auto;
        padding: 1rem 1rem 4rem;
    }
    .ps-detail-close {
        display: flex; align-items: center; justify-content: center;
        position: fixed; top: 72px; right: 1rem; z-index: 100;
        width: 34px; height: 34px;
        background: var(--navy); color: #fff;
        border-radius: 50%;
        font-size: .8rem; text-decoration: none;
        box-shadow: 0 4px 12px rgba(0,0,0,.2);
    }
    .ps-detail-actions { padding-bottom: 2rem; }
}
@media (max-width: 767px) {
    .ps-page { padding: .875rem .875rem 3rem; gap: 1rem; }
    .ps-stat-strip { grid-template-columns: repeat(2, 1fr); gap: .625rem; }
    .ps-slip-body { grid-template-columns: 1fr; }
    .ps-slip-section:first-child { border-right: none; border-bottom: 1px solid #F3F4F6; padding-bottom: 1rem; }
    .ps-slip-net-amount { font-size: 1.4rem; }
    .hide-sm { display: none !important; }
}
@media (max-width: 479px) {
    .ps-stat-strip { grid-template-columns: 1fr 1fr; }
    .ps-slip-head-inner { flex-direction: column; gap: .75rem; }
    .ps-slip-head-inner > div:last-child { text-align: left; }
    .ps-slip-meta-row { justify-content: flex-start; }
    .ps-slip-footer { flex-direction: column; align-items: flex-start; }
}

/* ── Print ────────────────────────────────────────────────── */
@media print {
    .sidebar, .topbar, .ps-header, .ps-stat-strip,
    .ps-filters, .ps-list-panel, .ps-detail-actions,
    .ps-detail-close, .ps-close-link { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .ps-page { padding: 0 !important; }
    .ps-split { display: block !important; }
    .ps-detail-panel {
        position: static !important; background: transparent !important;
        padding: 0 !important; overflow: visible !important;
    }
    .ps-slip {
        border: none !important; box-shadow: none !important;
        border-radius: 0 !important;
    }
    .ps-slip-head { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .ps-slip-net  { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .ps-slip-section-head { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>

<?= plGsap() ?>