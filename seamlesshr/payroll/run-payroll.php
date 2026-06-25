<?php
// ============================================================
//  payroll/run-payroll.php — Run / Review Payroll
//  Candlelight Foundation Payroll System
// ============================================================
require_once '_shared.php';
payrollGuard();
$u = plUser();

// ── Handle confirmation POST ──────────────────────────────────
$processed = false;
$flashMsg  = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['confirm_run'])) {
    $flashMsg  = 'Payroll for <strong>' . htmlspecialchars($_POST['period_label'] ?? '', ENT_QUOTES) . '</strong> has been processed. Payslips are now available.';
    $processed = true;
}

// ── Period data ────────────────────────────────────────────────
$selectedPeriod = $_GET['period'] ?? '2025-06';
$periods = [
    '2025-06' => ['label'=>'June 2025',     'short'=>'Jun 2025','pay_date'=>'2025-06-25','status'=>'pending'],
    '2025-05' => ['label'=>'May 2025',      'short'=>'May 2025','pay_date'=>'2025-05-25','status'=>'completed'],
    '2025-04' => ['label'=>'April 2025',    'short'=>'Apr 2025','pay_date'=>'2025-04-25','status'=>'completed'],
    '2025-03' => ['label'=>'March 2025',    'short'=>'Mar 2025','pay_date'=>'2025-03-25','status'=>'completed'],
];
$period = $periods[$selectedPeriod] ?? $periods['2025-06'];
$isPending = $period['status'] === 'pending';

// ── Staff payroll data ─────────────────────────────────────────
$staff = [
    ['id'=>1, 'name'=>'David Adeleke',  'role'=>'Finance Manager',          'dept'=>'Finance',         'grade'=>'GL14','basic'=>680000,'housing'=>102000,'transport'=>51000,'medical'=>17000,'gross'=>850000,'paye'=>170000,'pension'=>68000,'net'=>612000,'bank'=>'GTBank','acct'=>'··· 4521'],
    ['id'=>2, 'name'=>'Bayo Nwosu',     'role'=>'Head of Therapy',          'dept'=>'Therapy Services','grade'=>'GL14','basic'=>656000,'housing'=>98400, 'transport'=>49200,'medical'=>16400,'gross'=>820000,'paye'=>164000,'pension'=>65600,'net'=>590400,'bank'=>'Access','acct'=>'··· 7823'],
    ['id'=>3, 'name'=>'Amaka Okonkwo',  'role'=>'Head of Special Education','dept'=>'Special Ed',      'grade'=>'GL13','basic'=>640000,'housing'=>96000, 'transport'=>48000,'medical'=>16000,'gross'=>800000,'paye'=>160000,'pension'=>64000,'net'=>576000,'bank'=>'Zenith','acct'=>'··· 3341'],
    ['id'=>4, 'name'=>'Ifeoma Okeke',   'role'=>'HR Manager',               'dept'=>'Human Resources', 'grade'=>'GL13','basic'=>632000,'housing'=>94800, 'transport'=>47400,'medical'=>15800,'gross'=>790000,'paye'=>158000,'pension'=>63200,'net'=>568800,'bank'=>'UBA',   'acct'=>'··· 9901'],
    ['id'=>5, 'name'=>'Chioma Ibe',     'role'=>'Senior Office Manager',    'dept'=>'Administration',  'grade'=>'GL12','basic'=>600000,'housing'=>90000, 'transport'=>45000,'medical'=>15000,'gross'=>750000,'paye'=>150000,'pension'=>60000,'net'=>540000,'bank'=>'First',  'acct'=>'··· 2234'],
    ['id'=>6, 'name'=>'Sola Ojo',       'role'=>'Accountant',               'dept'=>'Finance',         'grade'=>'GL10','basic'=>440000,'housing'=>66000, 'transport'=>33000,'medical'=>11000,'gross'=>550000,'paye'=>110000,'pension'=>44000,'net'=>396000,'bank'=>'GTBank','acct'=>'··· 8812'],
    ['id'=>7, 'name'=>'Miriam Dike',    'role'=>'Payroll Officer',          'dept'=>'Finance',         'grade'=>'GL09','basic'=>384000,'housing'=>57600, 'transport'=>28800,'medical'=>9600, 'gross'=>480000,'paye'=>96000, 'pension'=>38400,'net'=>345600,'bank'=>'Zenith','acct'=>'··· 5567'],
    ['id'=>8, 'name'=>'Fatima Kabiru',  'role'=>'Teaching Assistant',       'dept'=>'Special Ed',      'grade'=>'GL07','basic'=>272000,'housing'=>40800, 'transport'=>20400,'medical'=>6800, 'gross'=>340000,'paye'=>68000, 'pension'=>27200,'net'=>244800,'bank'=>'Access','acct'=>'··· 4490'],
    ['id'=>9, 'name'=>'Ngozi Adeleke',  'role'=>'Classroom Assistant',      'dept'=>'Special Ed',      'grade'=>'GL06','basic'=>248000,'housing'=>37200, 'transport'=>18600,'medical'=>6200, 'gross'=>310000,'paye'=>62000, 'pension'=>24800,'net'=>223200,'bank'=>'UBA',   'acct'=>'··· 3312'],
    ['id'=>10,'name'=>'Tunde Bello',    'role'=>'Therapy Liaison Officer',  'dept'=>'Therapy Services','grade'=>'GL08','basic'=>312000,'housing'=>46800, 'transport'=>23400,'medical'=>7800, 'gross'=>390000,'paye'=>78000, 'pension'=>31200,'net'=>280800,'bank'=>'First',  'acct'=>'··· 7743'],
];

$totalBasic   = array_sum(array_column($staff,'basic'));
$totalHousing = array_sum(array_column($staff,'housing'));
$totalTranspt = array_sum(array_column($staff,'transport'));
$totalMedical = array_sum(array_column($staff,'medical'));
$totalGross   = array_sum(array_column($staff,'gross'));
$totalPaye    = array_sum(array_column($staff,'paye'));
$totalPension = array_sum(array_column($staff,'pension'));
$totalNet     = array_sum(array_column($staff,'net'));
$staffCount   = count($staff);

// Net pay ratio for the mini spark bar
$netRatio = round(($totalNet / $totalGross) * 100, 1);

echo plHead('Run Payroll');
?>
<body x-data="{ confirmModal: false, mobileMenu: false }">

<?= plSidebar('run-payroll') ?>

<div class="main-content">
<?= plTopbar('Run Payroll', $period['label']) ?>

<!-- ═══════════════════════════════════════════════════════════
     PAGE WRAPPER
═══════════════════════════════════════════════════════════ -->
<div class="rp-page">

    <!-- ── LEFT RAIL: Period selector ──────────────────────── -->
    <aside class="rp-rail">

        <!-- Current period hero -->
        <div class="rp-period-hero">
            <div class="rp-period-glow"></div>
            <div style="position:relative;z-index:1;">
                <div class="rp-eyebrow">Pay Period</div>
                <div class="rp-period-title"><?= htmlspecialchars($period['label'], ENT_QUOTES) ?></div>
                <div class="rp-period-sub">
                    <i class="fas fa-calendar-alt" style="opacity:.6;margin-right:.3rem;"></i>
                    Pay date: <strong style="color:rgba(255,255,255,.9);"><?= plDate($period['pay_date']) ?></strong>
                </div>
                <div style="margin-top:1rem;">
                    <?php if ($isPending): ?>
                    <span class="rp-badge-pending"><span class="rp-dot" style="background:#FFA726;"></span>Pending</span>
                    <?php else: ?>
                    <span class="rp-badge-done"><span class="rp-dot" style="background:#6EE7B7;"></span>Completed</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Period list -->
        <div class="rp-period-list">
            <div class="rp-list-label">All Periods</div>
            <?php foreach ($periods as $pk => $pv): $active = ($pk === $selectedPeriod); ?>
            <a href="?period=<?= $pk ?>" class="rp-period-link <?= $active ? 'rp-period-link--active' : '' ?>">
                <span class="rp-period-link-label"><?= htmlspecialchars($pv['short'], ENT_QUOTES) ?></span>
                <?php if ($pv['status'] === 'completed'): ?>
                    <i class="fas fa-check-circle rp-period-done-icon"></i>
                <?php else: ?>
                    <i class="fas fa-clock rp-period-pending-icon"></i>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Rail totals -->
        <div class="rp-rail-totals">
            <?php foreach ([
                ['Staff',   $staffCount,                  'users',          '#FFA726'],
                ['Gross',   plCurrency($totalGross),      'money-bill-wave','rgba(255,255,255,.65)'],
                ['Net',     plCurrency($totalNet),        'check-circle',   '#6EE7B7'],
            ] as [$lbl,$val,$ico,$col]): ?>
            <div class="rp-rail-total-row">
                <i class="fas fa-<?= $ico ?>" style="color:<?= $col ?>;width:14px;text-align:center;font-size:.8rem;flex-shrink:0;"></i>
                <span class="rp-rail-total-label"><?= $lbl ?></span>
                <span class="rp-rail-total-val"><?= $val ?></span>
            </div>
            <?php endforeach; ?>
        </div>

    </aside>

    <!-- ── RIGHT CONTENT ────────────────────────────────────── -->
    <div class="rp-content">

        <?php if ($flashMsg): ?>
        <!-- Flash message -->
        <div class="rp-flash anim" id="rpFlash">
            <i class="fas fa-check-circle rp-flash-icon"></i>
            <span><?= $flashMsg ?></span>
            <button onclick="this.closest('#rpFlash').remove()" class="rp-flash-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php endif; ?>

        <!-- Summary stat strip -->
        <div class="rp-stat-strip">
            <?php
            $stats = [
                ['Total Gross',    plCurrency($totalGross),   'money-bill-wave','#182738','#E8EAF6', null],
                ['Total PAYE',     plCurrency($totalPaye),    'chart-bar',      '#E65100','#FFF3E0', round(($totalPaye/$totalGross)*100,1).'% of gross'],
                ['Total Pension',  plCurrency($totalPension), 'piggy-bank',     '#8E24AA','#F3E5F5', '8% of basic'],
                ['Total Net Pay',  plCurrency($totalNet),     'check-circle',   '#1A6B3A','#E8F5EE', $netRatio.'% take-home'],
            ];
            foreach ($stats as [$lbl,$val,$ico,$col,$bg,$hint]): ?>
            <div class="rp-stat-card anim">
                <div class="rp-stat-icon-wrap" style="background:<?= $bg ?>;">
                    <i class="fas fa-<?= $ico ?>" style="color:<?= $col ?>;font-size:.9rem;"></i>
                </div>
                <div class="rp-stat-val"><?= $val ?></div>
                <div class="rp-stat-lbl"><?= $lbl ?></div>
                <?php if ($hint): ?>
                <div class="rp-stat-hint"><?= $hint ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Table card -->
        <div class="rp-table-card anim">

            <!-- Table header bar -->
            <div class="rp-table-topbar">
                <div>
                    <h2 class="rp-table-title">Staff Payroll Preview</h2>
                    <p class="rp-table-sub">
                        <?= $staffCount ?> staff &nbsp;·&nbsp;
                        <?= htmlspecialchars($period['label'], ENT_QUOTES) ?>
                        <?php if (!$isPending): ?>
                        &nbsp;·&nbsp;<span style="color:#16A34A;font-weight:600;"><i class="fas fa-check-circle"></i> Processed</span>
                        <?php endif; ?>
                    </p>
                </div>
                <div style="display:flex;gap:.625rem;align-items:center;flex-shrink:0;">
                    <button onclick="window.print()" class="btn-ghost">
                        <i class="fas fa-print"></i><span class="hide-sm">Print</span>
                    </button>
                    <?php if ($isPending): ?>
                    <button @click="confirmModal=true" class="btn-gold">
                        <i class="fas fa-play-circle"></i><span class="hide-xs">Process Payroll</span><span class="show-xs">Run</span>
                    </button>
                    <?php else: ?>
                    <a href="payslips.php?period=<?= urlencode($selectedPeriod) ?>" class="btn-primary">
                        <i class="fas fa-file-invoice"></i><span class="hide-xs">View Payslips</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Column group headers -->
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;" class="rp-scroll-wrap">
                <div class="rp-scroll-hint-bar" aria-hidden="true">
                    <div style="display:flex;align-items:center;gap:.375rem;font-size:.68rem;color:#9CA3AF;padding:.375rem 1.25rem;">
                        <i class="fas fa-arrows-left-right" style="font-size:.65rem;"></i> Scroll to see all columns
                    </div>
                </div>
                <table class="rp-table">
                    <!-- Column groups for semantic grouping -->
                    <colgroup>
                        <col style="width:32px;"><!-- checkbox -->
                        <col style="min-width:200px;"><!-- staff -->
                        <col style="width:68px;"><!-- grade -->
                        <!-- earnings group -->
                        <col style="width:110px;">
                        <col style="width:110px;">
                        <col style="width:110px;">
                        <col style="width:110px;">
                        <col style="width:120px;"><!-- gross -->
                        <!-- deductions group -->
                        <col style="width:110px;">
                        <col style="width:110px;">
                        <!-- net -->
                        <col style="width:120px;">
                        <col style="min-width:140px;"><!-- bank -->
                    </colgroup>
                    <thead>
                        <!-- Super-header row: groups -->
                        <tr class="rp-th-group">
                            <th colspan="3"></th>
                            <th colspan="5" class="rp-th-group-cell" style="background:#F0F4FF;color:#182738;">
                                <i class="fas fa-plus-circle" style="font-size:.6rem;margin-right:.3rem;"></i>Earnings
                            </th>
                            <th colspan="2" class="rp-th-group-cell" style="background:#FFF3F0;color:#C62828;">
                                <i class="fas fa-minus-circle" style="font-size:.6rem;margin-right:.3rem;"></i>Deductions
                            </th>
                            <th colspan="2"></th>
                        </tr>
                        <!-- Column headers -->
                        <tr class="rp-th-row">
                            <th class="rp-th rp-th-check">
                                <input type="checkbox" id="checkAll" checked onchange="toggleAll(this)" style="accent-color:#182738;cursor:pointer;">
                            </th>
                            <th class="rp-th">Staff Member</th>
                            <th class="rp-th">Grade</th>
                            <th class="rp-th rp-th-num">Basic</th>
                            <th class="rp-th rp-th-num">Housing</th>
                            <th class="rp-th rp-th-num">Transport</th>
                            <th class="rp-th rp-th-num">Medical</th>
                            <th class="rp-th rp-th-num rp-th-gross">Gross</th>
                            <th class="rp-th rp-th-num rp-th-ded">PAYE</th>
                            <th class="rp-th rp-th-num rp-th-ded">Pension</th>
                            <th class="rp-th rp-th-num rp-th-net">Net Pay</th>
                            <th class="rp-th">Bank</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staff as $i => $s):
                            $allowances = $s['housing'] + $s['transport'] + $s['medical'];
                            $rowClass   = ($i % 2 === 0) ? 'rp-tr' : 'rp-tr rp-tr-alt';
                        ?>
                        <tr class="<?= $rowClass ?>">
                            <td class="rp-td rp-td-check">
                                <input type="checkbox" class="rp-row-check" checked style="accent-color:#182738;cursor:pointer;">
                            </td>
                            <td class="rp-td">
                                <div style="display:flex;align-items:center;gap:.625rem;">
                                    <img src="<?= plAvatar($s['name']) ?>" style="width:32px;height:32px;border-radius:9px;object-fit:cover;flex-shrink:0;border:1.5px solid rgba(24,39,56,.1);">
                                    <div>
                                        <div style="font-weight:600;font-size:.84rem;color:#111827;white-space:nowrap;"><?= htmlspecialchars($s['name'], ENT_QUOTES) ?></div>
                                        <div style="font-size:.67rem;color:#9CA3AF;margin-top:.1rem;"><?= htmlspecialchars($s['dept'], ENT_QUOTES) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="rp-td">
                                <span class="rp-grade-badge"><?= htmlspecialchars($s['grade'], ENT_QUOTES) ?></span>
                            </td>
                            <td class="rp-td rp-mono rp-td-num"><?= plCurrency($s['basic']) ?></td>
                            <td class="rp-td rp-mono rp-td-num rp-td-allowance"><?= plCurrency($s['housing']) ?></td>
                            <td class="rp-td rp-mono rp-td-num rp-td-allowance"><?= plCurrency($s['transport']) ?></td>
                            <td class="rp-td rp-mono rp-td-num rp-td-allowance"><?= plCurrency($s['medical']) ?></td>
                            <td class="rp-td rp-mono rp-td-num rp-td-gross-val"><?= plCurrency($s['gross']) ?></td>
                            <td class="rp-td rp-mono rp-td-num rp-td-ded-val">−<?= plCurrency($s['paye']) ?></td>
                            <td class="rp-td rp-mono rp-td-num rp-td-ded-val">−<?= plCurrency($s['pension']) ?></td>
                            <td class="rp-td rp-mono rp-td-num rp-td-net-val"><?= plCurrency($s['net']) ?></td>
                            <td class="rp-td">
                                <div style="display:flex;flex-direction:column;line-height:1.3;">
                                    <span style="font-size:.76rem;font-weight:600;color:#374151;"><?= htmlspecialchars($s['bank'], ENT_QUOTES) ?></span>
                                    <span style="font-family:'DM Mono',monospace;font-size:.67rem;color:#9CA3AF;"><?= htmlspecialchars($s['acct'], ENT_QUOTES) ?></span>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="rp-tfoot-row">
                            <td colspan="3" class="rp-tfoot-label">
                                <i class="fas fa-sigma" style="font-size:.7rem;margin-right:.4rem;opacity:.6;"></i>
                                Totals &mdash; <?= $staffCount ?> staff
                            </td>
                            <td class="rp-tfoot-num"><?= plCurrency($totalBasic) ?></td>
                            <td class="rp-tfoot-num rp-td-allowance"><?= plCurrency($totalHousing) ?></td>
                            <td class="rp-tfoot-num rp-td-allowance"><?= plCurrency($totalTranspt) ?></td>
                            <td class="rp-tfoot-num rp-td-allowance"><?= plCurrency($totalMedical) ?></td>
                            <td class="rp-tfoot-num rp-tfoot-gross"><?= plCurrency($totalGross) ?></td>
                            <td class="rp-tfoot-num rp-tfoot-ded">−<?= plCurrency($totalPaye) ?></td>
                            <td class="rp-tfoot-num rp-tfoot-ded">−<?= plCurrency($totalPension) ?></td>
                            <td class="rp-tfoot-num rp-tfoot-net"><?= plCurrency($totalNet) ?></td>
                            <td></td>
                        </tr>
                        <!-- Net take-home bar -->
                        <tr>
                            <td colspan="12" style="padding:.5rem 1.375rem .875rem;">
                                <div style="display:flex;align-items:center;gap:.875rem;">
                                    <span style="font-size:.7rem;color:#9CA3AF;white-space:nowrap;">Take-home ratio</span>
                                    <div style="flex:1;height:5px;background:#E8EAF6;border-radius:100px;overflow:hidden;">
                                        <div class="prog-fill" data-w="<?= $netRatio ?>%" style="width:<?= $netRatio ?>%;background:linear-gradient(to right,#182738,#2c5282);"></div>
                                    </div>
                                    <span style="font-family:'DM Mono',monospace;font-size:.72rem;color:#374151;font-weight:600;"><?= $netRatio ?>%</span>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div><!-- /rp-table-card -->

    </div><!-- /rp-content -->
</div><!-- /rp-page -->

<!-- ═══════════════════════════════════════════════════════════
     CONFIRM MODAL
═══════════════════════════════════════════════════════════ -->
<div x-show="confirmModal"
     x-cloak
     style="position:fixed;inset:0;z-index:200;display:flex;align-items:flex-end;justify-content:center;padding:0;"
     class="rp-modal-wrap"
     @click.self="confirmModal=false"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">

    <div style="background:rgba(0,0,0,.55);position:absolute;inset:0;backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px);"></div>

    <div class="rp-modal"
         @click.stop
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 translateY(40px)"
         x-transition:enter-end="opacity-100 translateY(0)"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 translateY(20px)">

        <!-- Modal header -->
        <div class="rp-modal-header">
            <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.05);pointer-events:none;"></div>
            <div style="position:absolute;bottom:-20px;left:20%;width:80px;height:80px;border-radius:50%;background:rgba(255,167,38,.08);pointer-events:none;"></div>
            <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:.75rem;">
                <div>
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
                        <div style="width:42px;height:42px;border-radius:12px;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-play-circle" style="color:#FFA726;font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <h3 style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.1rem;color:#fff;">Confirm Payroll Run</h3>
                            <p style="font-size:.75rem;color:rgba(255,255,255,.55);margin-top:.1rem;">
                                <?= htmlspecialchars($period['label'], ENT_QUOTES) ?> &nbsp;·&nbsp; Pay date <?= plDate($period['pay_date']) ?>
                            </p>
                        </div>
                    </div>
                </div>
                <button @click="confirmModal=false"
                        style="width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.1);border:none;color:rgba(255,255,255,.6);cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .15s;"
                        onmouseover="this.style.background='rgba(255,255,255,.2)'" onmouseout="this.style.background='rgba(255,255,255,.1)'">
                    <i class="fas fa-times" style="font-size:.75rem;"></i>
                </button>
            </div>
        </div>

        <!-- Modal body -->
        <div class="rp-modal-body">

            <!-- Summary checklist -->
            <div class="rp-modal-summary">
                <?php foreach ([
                    ['Staff to pay',    $staffCount . ' members',     'users',          '#182738','#E8EAF6'],
                    ['Total gross',     plCurrency($totalGross),       'money-bill-wave','#1A6B3A','#E8F5EE'],
                    ['Total PAYE',      plCurrency($totalPaye),        'chart-bar',      '#E65100','#FFF3E0'],
                    ['Total pension',   plCurrency($totalPension),     'piggy-bank',     '#8E24AA','#F3E5F5'],
                    ['Total net pay',   plCurrency($totalNet),         'check-circle',   '#1A6B3A','#DCFCE7'],
                ] as [$l, $v, $ico, $col, $bg]): ?>
                <div class="rp-modal-row">
                    <div style="display:flex;align-items:center;gap:.5rem;">
                        <div style="width:24px;height:24px;border-radius:7px;background:<?= $bg ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-<?= $ico ?>" style="color:<?= $col ?>;font-size:.62rem;"></i>
                        </div>
                        <span class="rp-modal-row-label"><?= $l ?></span>
                    </div>
                    <span class="rp-modal-row-val"><?= $v ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Warning notice -->
            <div class="rp-modal-warning">
                <i class="fas fa-exclamation-triangle" style="color:#D97706;flex-shrink:0;margin-top:.1rem;"></i>
                <p>This action cannot be undone. Payslips will be generated and all staff notified via email.</p>
            </div>

            <!-- Action buttons -->
            <form method="POST">
                <input type="hidden" name="confirm_run" value="1">
                <input type="hidden" name="period_label" value="<?= htmlspecialchars($period['label'], ENT_QUOTES) ?>">
                <div class="rp-modal-actions">
                    <button type="button" @click="confirmModal=false" class="rp-modal-cancel">
                        Cancel
                    </button>
                    <button type="submit" class="btn-gold" style="flex:1;justify-content:center;padding:.8rem;">
                        <i class="fas fa-play-circle"></i> Run <?= htmlspecialchars($period['short'] ?? $period['label'], ENT_QUOTES) ?> Payroll
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     PAGE-SPECIFIC STYLES
═══════════════════════════════════════════════════════════ -->
<style>
/* ── Layout ──────────────────────────────────────────────── */
.rp-page {
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 1.375rem;
    padding: 1.375rem 1.5rem 3rem;
    min-height: calc(100vh - 64px);
    align-items: start;
}

/* ── Left rail ───────────────────────────────────────────── */
.rp-rail {
    position: sticky;
    top: calc(64px + 1.375rem);
    display: flex;
    flex-direction: column;
    gap: .75rem;
}
.rp-period-hero {
    background: linear-gradient(145deg, var(--navy) 0%, var(--navy-light) 100%);
    border-radius: 18px;
    padding: 1.25rem;
    position: relative;
    overflow: hidden;
}
.rp-period-glow {
    position: absolute; top: -30px; right: -30px;
    width: 110px; height: 110px; border-radius: 50%;
    background: radial-gradient(#FFA726, transparent);
    opacity: .12; pointer-events: none;
}
.rp-eyebrow {
    font-family: 'DM Mono', monospace;
    font-size: .6rem; font-weight: 500;
    letter-spacing: .18em; text-transform: uppercase;
    color: rgba(255,167,38,.8); margin-bottom: .4rem;
}
.rp-period-title {
    font-family: 'Playfair Display', serif;
    font-weight: 800; font-size: 1.25rem;
    color: #fff; line-height: 1.1;
}
.rp-period-sub {
    font-size: .75rem;
    color: rgba(255,255,255,.5);
    margin-top: .35rem;
}
.rp-badge-pending, .rp-badge-done {
    display: inline-flex; align-items: center; gap: .35rem;
    font-family: 'DM Mono', monospace;
    font-size: .62rem; font-weight: 700;
    letter-spacing: .09em; text-transform: uppercase;
    padding: .25rem .7rem; border-radius: 100px;
}
.rp-badge-pending { background: rgba(255,167,38,.18); color: #FFA726; }
.rp-badge-done    { background: rgba(110,231,183,.15); color: #6EE7B7; }
.rp-dot { width: 5px; height: 5px; border-radius: 50%; display: inline-block; }

.rp-period-list {
    background: #fff;
    border-radius: 16px;
    border: 1px solid var(--border);
    box-shadow: 0 2px 10px rgba(0,0,0,.04);
    overflow: hidden;
    padding: .5rem 0;
}
.rp-list-label {
    font-size: .65rem; font-weight: 700;
    letter-spacing: .12em; text-transform: uppercase;
    color: #9CA3AF; padding: .4rem .875rem .2rem;
}
.rp-period-link {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: .5rem .875rem;
    font-size: .8rem; color: #6B7280;
    text-decoration: none;
    transition: background .15s;
    border-left: 2px solid transparent;
}
.rp-period-link:hover { background: #F8F9FF; color: #111827; }
.rp-period-link--active {
    background: #EEF0FF; color: var(--navy);
    font-weight: 600;
    border-left-color: var(--navy);
}
.rp-period-link-label { flex: 1; }
.rp-period-done-icon    { color: #16A34A; font-size: .7rem; }
.rp-period-pending-icon { color: #FFA726; font-size: .7rem; }

.rp-rail-totals {
    background: #fff;
    border-radius: 14px;
    border: 1px solid var(--border);
    padding: .75rem .875rem;
    display: flex; flex-direction: column; gap: .5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.rp-rail-total-row {
    display: flex; align-items: center; gap: .5rem;
}
.rp-rail-total-label {
    flex: 1;
    font-size: .75rem; color: #9CA3AF;
}
.rp-rail-total-val {
    font-family: 'DM Mono', monospace;
    font-size: .76rem; font-weight: 600; color: #374151;
}

/* ── Right content ───────────────────────────────────────── */
.rp-content {
    display: flex; flex-direction: column; gap: 1.125rem;
    min-width: 0;
}

/* Flash */
.rp-flash {
    display: flex; align-items: center; gap: .75rem;
    padding: .875rem 1.125rem;
    background: #F0FDF4; border: 1px solid #86EFAC;
    border-radius: 14px; font-size: .875rem;
    color: #166534; font-weight: 500;
}
.rp-flash-icon { color: #16A34A; font-size: 1rem; flex-shrink: 0; }
.rp-flash-close {
    margin-left: auto; background: transparent; border: none;
    color: #16A34A; cursor: pointer; font-size: .8rem;
    padding: .2rem .4rem; border-radius: 6px;
    transition: background .15s; flex-shrink: 0;
}
.rp-flash-close:hover { background: #dcfce7; }

/* Stat strip */
.rp-stat-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: .875rem;
}
.rp-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 1.125rem;
    border: 1px solid var(--border);
    box-shadow: 0 2px 10px rgba(0,0,0,.05);
}
.rp-stat-icon-wrap {
    width: 40px; height: 40px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: .75rem;
}
.rp-stat-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem; font-weight: 700;
    color: #111827; line-height: 1.15;
}
.rp-stat-lbl {
    font-size: .72rem; color: #6B7280;
    font-weight: 600; margin-top: .2rem;
}
.rp-stat-hint {
    font-size: .68rem; color: #9CA3AF; margin-top: .2rem;
}

/* Table card */
.rp-table-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid var(--border);
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    overflow: hidden;
}
.rp-table-topbar {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 1rem 1.375rem;
    border-bottom: 1px solid #F3F4F6;
    gap: .75rem; flex-wrap: wrap;
}
.rp-table-title {
    font-family: 'Playfair Display', serif;
    font-weight: 700; font-size: 1rem; color: #111827;
}
.rp-table-sub { font-size: .72rem; color: #9CA3AF; margin-top: .15rem; }

/* Scroll hint — only show on narrow screens */
.rp-scroll-hint-bar { display: none; }

/* Table itself */
.rp-table {
    width: 100%; border-collapse: collapse;
    min-width: 900px;
}
.rp-th-group { }
.rp-th-group-cell {
    text-align: center;
    font-size: .68rem; font-weight: 700;
    letter-spacing: .07em; text-transform: uppercase;
    padding: .4rem .5rem;
    border-bottom: 1px solid #F3F4F6;
}
.rp-th-row { }
.rp-th {
    font-size: .68rem; font-weight: 700;
    letter-spacing: .07em; text-transform: uppercase;
    color: #9CA3AF; padding: .625rem 1rem;
    text-align: left; border-bottom: 2px solid #F3F4F6;
    white-space: nowrap; background: #FAFBFF;
}
.rp-th-check { padding-left: 1.375rem; }
.rp-th-num   { text-align: right; }
.rp-th-gross { color: #182738 !important; background: #EEF0FF !important; }
.rp-th-ded   { color: #C62828 !important; background: #FFF3F0 !important; }
.rp-th-net   { color: #1A5C30 !important; background: #EDFAF3 !important; }

.rp-tr  { transition: background .15s; }
.rp-tr:hover td { background: #F8F9FF !important; }
.rp-tr-alt td { background: #FAFBFE; }
.rp-tr-alt:hover td { background: #F0F2FF !important; }

.rp-td { padding: .8rem 1rem; font-size: .875rem; color: #374151; border-bottom: 1px solid #F9FAFB; }
.rp-td-check { padding-left: 1.375rem; }
.rp-td-num   { text-align: right; }
.rp-td-allowance { color: #6B7280 !important; }
.rp-td-gross-val { font-weight: 700 !important; color: #182738 !important; background: rgba(24,39,56,.025); }
.rp-td-ded-val   { color: #C62828 !important; background: rgba(198,40,40,.02); }
.rp-td-net-val   { font-weight: 800 !important; color: #1A5C30 !important; font-size: .9rem !important; background: rgba(26,92,48,.03); }

.rp-mono { font-family: 'DM Mono', monospace; font-size: .8rem !important; }

.rp-grade-badge {
    font-family: 'DM Mono', monospace;
    font-size: .72rem; font-weight: 600;
    padding: .2rem .6rem;
    background: var(--navy-xlight);
    color: var(--navy);
    border-radius: 6px;
    border: 1px solid rgba(24,39,56,.08);
    white-space: nowrap;
}

.rp-tfoot-row td { border-top: 2px solid #E8EAF6 !important; border-bottom: none; background: #F5F6FF !important; }
.rp-tfoot-label { padding: .875rem 1rem .875rem 1.375rem; font-weight: 700; font-size: .82rem; color: #374151; }
.rp-tfoot-num { text-align: right; padding: .875rem 1rem; font-family: 'DM Mono', monospace; font-size: .82rem; font-weight: 700; color: #374151; }
.rp-tfoot-gross { color: #182738 !important; background: #EEF0FF !important; }
.rp-tfoot-ded   { color: #C62828 !important; background: #FFF3F0 !important; }
.rp-tfoot-net   { color: #1A5C30 !important; font-size: .9rem !important; background: #EDFAF3 !important; }

/* ── Modal ───────────────────────────────────────────────── */
.rp-modal-wrap { }
.rp-modal {
    position: relative; z-index: 1;
    background: #fff;
    border-radius: 24px 24px 0 0;
    width: 100%; max-width: 460px;
    overflow: hidden;
    box-shadow: 0 -8px 40px rgba(0,0,0,.2);
}
.rp-modal-header {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
}
.rp-modal-body { padding: 1.375rem 1.5rem; }
.rp-modal-summary {
    border: 1px solid #F3F4F6;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 1rem;
}
.rp-modal-row {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: .625rem .875rem;
    border-bottom: 1px solid #F9FAFB;
    gap: .5rem;
}
.rp-modal-row:last-child { border-bottom: none; }
.rp-modal-row-label { font-size: .82rem; color: #6B7280; }
.rp-modal-row-val {
    font-family: 'DM Mono', monospace;
    font-size: .82rem; font-weight: 700; color: #111827;
    white-space: nowrap;
}
.rp-modal-warning {
    display: flex; gap: .625rem;
    padding: .75rem 1rem;
    background: #FFFBEB; border: 1px solid #FDE68A;
    border-radius: 12px; margin-bottom: 1.125rem;
    font-size: .78rem; color: #92400E; line-height: 1.5;
}
.rp-modal-actions {
    display: grid; grid-template-columns: auto 1fr;
    gap: .75rem;
}
.rp-modal-cancel {
    padding: .8rem 1.25rem;
    border-radius: 12px;
    border: 1.5px solid #E5E7EB;
    background: #fff; color: #6B7280;
    font-size: .875rem; font-weight: 500;
    cursor: pointer; transition: all .2s;
    white-space: nowrap;
}
.rp-modal-cancel:hover { background: #F3F4F6; border-color: #D1D5DB; }

/* ── Responsive ─────────────────────────────────────────── */
@media (max-width: 1199px) {
    .rp-stat-strip { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 1023px) {
    .rp-page { grid-template-columns: 1fr; }
    .rp-rail { position: static; flex-direction: row; flex-wrap: wrap; gap: .75rem; }
    .rp-period-hero { flex: 1; min-width: 200px; }
    .rp-period-list { flex: 1; min-width: 200px; }
    .rp-rail-totals { flex: 1; min-width: 180px; flex-direction: row; flex-wrap: wrap; }
    .rp-rail-total-row { min-width: 100px; }
}
@media (max-width: 767px) {
    .rp-page { padding: .875rem .875rem 2.5rem; gap: 1rem; }
    .rp-stat-strip { grid-template-columns: repeat(2, 1fr); gap: .625rem; }
    .rp-scroll-hint-bar { display: block; }
    .rp-scroll-wrap { position: relative; }
    .rp-modal { border-radius: 20px 20px 0 0; max-width: 100%; }
    .rp-modal-actions { grid-template-columns: 1fr; }
    .rp-modal-cancel { order: 2; }
    .hide-sm { display: none !important; }
}
@media (max-width: 479px) {
    .rp-stat-strip { grid-template-columns: 1fr 1fr; }
    .rp-rail { flex-direction: column; }
    .hide-xs { display: none !important; }
    .show-xs { display: inline !important; }
}
.show-xs { display: none; }

/* ── On desktop, center the modal vertically ────────────── */
@media (min-width: 768px) {
    .rp-modal-wrap {
        align-items: center !important;
        padding: 1.5rem !important;
    }
    .rp-modal {
        border-radius: 24px !important;
        box-shadow: 0 24px 60px rgba(0,0,0,.25) !important;
    }
}

/* ── Print styles ───────────────────────────────────────── */
@media print {
    .sidebar, .topbar, .rp-rail, .rp-table-topbar .btn-ghost,
    .rp-table-topbar .btn-gold, .rp-table-topbar .btn-primary { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .rp-page { grid-template-columns: 1fr !important; padding: 0 !important; }
    .rp-table-card { box-shadow: none !important; border: none !important; }
    .rp-table { min-width: unset !important; font-size: .75rem !important; }
}
</style>

<script>
function toggleAll(master) {
    document.querySelectorAll('.rp-row-check').forEach(function(cb) {
        cb.checked = master.checked;
    });
}
</script>

<?= plGsap() ?>