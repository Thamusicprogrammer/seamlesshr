<?php
// ============================================================
//  payroll/index.php — Payroll Dashboard
//  Candlelight Foundation Payroll System
// ============================================================
require_once '_shared.php';
payrollGuard();
$u = plUser();

$currentMonth  = date('F Y');
$currentPeriod = date('Y-m');

// ── Demo data ──────────────────────────────────────────────────────────────
$payrollStats = [
    'total_this_month' => 18420000,
    'total_last_month' => 17980000,
    'employees_paid'   => 47,
    'employees_total'  => 50,
    'paye_deducted'    => 2763000,
    'pension_remitted' => 1473600,
    'ytd_total'        => 73800000,
    'pending_cycles'   => 1,
];

$change = round((($payrollStats['total_this_month'] - $payrollStats['total_last_month']) / $payrollStats['total_last_month']) * 100, 1);

$statCards = [
    [
        'label' => 'Total Payroll',
        'value' => plCurrency($payrollStats['total_this_month']),
        'icon'  => 'money-bill-wave',
        'bg'    => '#E8EAF6',
        'color' => '#1A237E',
        'sub'   => ($change > 0 ? '+' : '').$change.'% vs last month',
    ],
    [
        'label' => 'Staff Paid',
        'value' => $payrollStats['employees_paid'].' / '.$payrollStats['employees_total'],
        'icon'  => 'users',
        'bg'    => '#FFF8EE',
        'color' => '#FB8C00',
        'sub'   => 'Last payroll run',
    ],
    [
        'label' => 'PAYE Deducted',
        'value' => plCurrency($payrollStats['paye_deducted']),
        'icon'  => 'chart-bar',
        'bg'    => '#FFF3E0',
        'color' => '#E65100',
        'sub'   => '15% effective rate',
    ],
    [
        'label' => 'YTD Total',
        'value' => plCurrency($payrollStats['ytd_total']),
        'icon'  => 'calendar-check',
        'bg'    => '#F3E5F5',
        'color' => '#8E24AA',
        'sub'   => date('Y').' to date',
    ],
];

$recentPayroll = [
    ['period'=>'May 2025',      'staff'=>50,'gross'=>18900000,'paye'=>2835000,'pension'=>1512000,'net'=>14553000,'status'=>'completed','date'=>'2025-05-25'],
    ['period'=>'April 2025',    'staff'=>50,'gross'=>18420000,'paye'=>2763000,'pension'=>1473600,'net'=>14183400,'status'=>'completed','date'=>'2025-04-25'],
    ['period'=>'March 2025',    'staff'=>49,'gross'=>17980000,'paye'=>2697000,'pension'=>1438400,'net'=>13844600,'status'=>'completed','date'=>'2025-03-25'],
    ['period'=>'February 2025', 'staff'=>49,'gross'=>17980000,'paye'=>2697000,'pension'=>1438400,'net'=>13844600,'status'=>'completed','date'=>'2025-02-25'],
];

$pendingTasks = [
    ['icon'=>'play-circle',  'color'=>'#182738','bg'=>'#E8EAF6','text'=>'June 2025 payroll not yet run',          'action'=>'Run Now',  'href'=>'run-payroll.php'],
    ['icon'=>'file-invoice', 'color'=>'#FB8C00','bg'=>'#FFF8EE','text'=>'3 payslips pending staff acknowledgement','action'=>'View',     'href'=>'payslips.php'],
    ['icon'=>'chart-bar',    'color'=>'#E65100','bg'=>'#FFF3E0','text'=>'Q1 PAYE return due 21 July 2025',         'action'=>'Generate', 'href'=>'paye-reports.php'],
];

$topEarners = [
    ['name'=>'David Adeleke', 'role'=>'Finance Manager',          'dept'=>'Finance',  'gross'=>850000,'net'=>680000],
    ['name'=>'Bayo Nwosu',    'role'=>'Head of Therapy',          'dept'=>'Therapy',  'gross'=>820000,'net'=>655200],
    ['name'=>'Amaka Okonkwo', 'role'=>'Head of Special Education','dept'=>'Sp. Ed',   'gross'=>800000,'net'=>638400],
    ['name'=>'Ifeoma Okeke',  'role'=>'HR Manager',               'dept'=>'HR',       'gross'=>790000,'net'=>630800],
    ['name'=>'Chioma Ibe',    'role'=>'Senior Office Manager',    'dept'=>'Admin',    'gross'=>750000,'net'=>597000],
];

$deptBreakdown = [
    ['name'=>'Special Education','staff'=>12,'gross'=>3840000,'color'=>'#FB8C00','bg'=>'#FFF8EE'],
    ['name'=>'Therapy Services', 'staff'=>8, 'gross'=>3120000,'color'=>'#8E24AA','bg'=>'#F3E5F5'],
    ['name'=>'Administration',   'staff'=>6, 'gross'=>2280000,'color'=>'#182738','bg'=>'#E8EAF6'],
    ['name'=>'Finance',          'staff'=>5, 'gross'=>2250000,'color'=>'#1565C0','bg'=>'#E3F2FD'],
    ['name'=>'Human Resources',  'staff'=>4, 'gross'=>1680000,'color'=>'#E65100','bg'=>'#FFF3E0'],
];
$totalDeptGross = array_sum(array_column($deptBreakdown, 'gross'));

$quickActions = [
    ['icon'=>'play-circle',  'label'=>'Run Payroll',       'sub'=>'Process June 2025',       'href'=>'run-payroll.php',  'color'=>'#182738','bg'=>'#E8EAF6'],
    ['icon'=>'file-invoice', 'label'=>'Generate Payslips', 'sub'=>'Bulk PDF export',          'href'=>'payslips.php',     'color'=>'#FB8C00','bg'=>'#FFF8EE'],
    ['icon'=>'chart-bar',    'label'=>'PAYE Report',       'sub'=>'Q2 2025 tax summary',     'href'=>'paye-reports.php', 'color'=>'#E65100','bg'=>'#FFF3E0'],
    ['icon'=>'piggy-bank',   'label'=>'Pension Report',    'sub'=>'May remittance schedule',  'href'=>'pension.php',      'color'=>'#8E24AA','bg'=>'#F3E5F5'],
];

// Chart data (Jan–May gross & net)
$chartLabels = ['Jan','Feb','Mar','Apr','May'];
$chartGross  = [16200000, 17100000, 17980000, 18420000, 18900000];
$chartNet    = [12960000, 13680000, 13844600, 14183400, 14553000];

echo plHead('Dashboard');
?>
<body>

<?= plSidebar('dashboard') ?>

<div class="main-content">
<?= plTopbar('Dashboard') ?>

<div class="page-content" style="padding:1.375rem 1.5rem 3rem;display:flex;flex-direction:column;gap:1.375rem;">

    <!-- ════════════════════════════════════════════════════════
         HERO BANNER — current payroll cycle
    ═══════════════════════════════════════════════════════════ -->
    <div class="payroll-banner anim" id="payrollBanner">
        <!-- Decorative circles -->
        <div style="position:absolute;top:-50px;right:-50px;width:200px;height:200px;border-radius:50%;background:radial-gradient(#FFA726,transparent);opacity:.12;pointer-events:none;"></div>
        <div style="position:absolute;bottom:-40px;left:38%;width:160px;height:160px;border-radius:50%;background:radial-gradient(#FFA726,transparent);opacity:.09;pointer-events:none;"></div>

        <div style="position:relative;z-index:1;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1.25rem;">
            <div>
                <div style="font-family:'DM Mono',monospace;font-size:.6rem;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,167,38,.8);margin-bottom:.4rem;">Current Payroll Period</div>
                <h1 style="font-family:'Playfair Display',serif;font-weight:800;font-size:1.875rem;color:#fff;letter-spacing:-.01em;line-height:1.1;"><?= htmlspecialchars($currentMonth, ENT_QUOTES) ?></h1>
                <p style="font-size:.82rem;color:rgba(255,255,255,.55);margin-top:.4rem;">
                    Payroll not yet run &nbsp;·&nbsp; Pay date:
                    <strong style="color:rgba(255,255,255,.85);">25 Jun 2025</strong>
                </p>
            </div>
            <div style="display:flex;align-items:center;gap:1.5rem;flex-shrink:0;">
                <div style="text-align:right;">
                    <div style="font-size:.68rem;color:rgba(255,255,255,.45);font-family:'DM Mono',monospace;letter-spacing:.08em;text-transform:uppercase;">YTD Paid</div>
                    <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#fff;"><?= plCurrency($payrollStats['ytd_total']) ?></div>
                </div>
                <div style="display:flex;gap:.625rem;">
                    <a href="run-payroll.php" class="btn-gold"><i class="fas fa-play-circle"></i> Run June</a>
                    <a href="payslips.php" style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.125rem;background:rgba(255,255,255,.1);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:1px solid rgba(255,255,255,.2);text-decoration:none;transition:all .2s;" onmouseover="this.style.background='rgba(255,255,255,.18)'" onmouseout="this.style.background='rgba(255,255,255,.1)'">
                        <i class="fas fa-file-invoice"></i> Payslips
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════
         STAT CARDS
    ═══════════════════════════════════════════════════════════ -->
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;" class="xl-4-col">
        <?php foreach ($statCards as $s): ?>
        <div class="stat-card">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:.875rem;">
                <div style="width:44px;height:44px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:<?= $s['bg'] ?>;">
                    <i class="fas fa-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;font-size:.95rem;"></i>
                </div>
            </div>
            <div style="font-family:'Playfair Display',serif;font-size:1.375rem;font-weight:700;color:#111827;line-height:1.15;"><?= $s['value'] ?></div>
            <div style="font-size:.75rem;color:#6B7280;font-weight:600;margin-top:.25rem;"><?= $s['label'] ?></div>
            <div style="font-size:.72rem;color:#9CA3AF;margin-top:.25rem;"><?= $s['sub'] ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ════════════════════════════════════════════════════════
         CHART (3) + RECENT PAYSLIPS (2)
    ═══════════════════════════════════════════════════════════ -->
    <div style="display:grid;grid-template-columns:1fr;gap:1.125rem;" class="lg-5-col">

        <!-- Trend chart -->
        <div class="card anim" style="padding:1.375rem;" class="chart-col">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.125rem;flex-wrap:wrap;gap:.5rem;">
                <div>
                    <h3 style="font-family:'Playfair Display',serif;font-weight:700;font-size:1rem;color:#111827;">Payroll Trend</h3>
                    <p style="font-size:.72rem;color:#9CA3AF;margin-top:.15rem;">Monthly gross vs net — Jan to May 2025</p>
                </div>
                <div style="display:flex;gap:1rem;font-size:.72rem;font-weight:600;">
                    <span style="display:flex;align-items:center;gap:.4rem;"><span style="width:10px;height:10px;border-radius:3px;background:#182738;display:inline-block;"></span>Gross</span>
                    <span style="display:flex;align-items:center;gap:.4rem;"><span style="width:10px;height:10px;border-radius:3px;background:#FFA726;display:inline-block;"></span>Net</span>
                </div>
            </div>
            <canvas id="payrollChart" height="110"></canvas>
        </div>

        <!-- Action required -->
        <div class="card anim overflow-hidden" style="display:flex;flex-direction:column;" class="action-col">
            <div style="padding:1rem 1.25rem;border-bottom:1px solid #F3F4F6;">
                <h3 style="font-family:'Playfair Display',serif;font-weight:700;font-size:.95rem;color:#111827;">Action Required</h3>
                <p style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;"><?= count($pendingTasks) ?> items need attention</p>
            </div>
            <?php foreach ($pendingTasks as $pt): ?>
            <div style="display:flex;align-items:center;gap:.875rem;padding:.875rem 1.25rem;border-bottom:1px solid #F9FAFB;">
                <div style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:<?= $pt['bg'] ?>;">
                    <i class="fas fa-<?= $pt['icon'] ?>" style="color:<?= $pt['color'] ?>;font-size:.82rem;"></i>
                </div>
                <p style="flex:1;min-width:0;font-size:.8rem;color:#374151;font-weight:500;line-height:1.45;"><?= htmlspecialchars($pt['text'], ENT_QUOTES) ?></p>
                <a href="<?= $pt['href'] ?>"
                   style="font-size:.72rem;font-weight:600;padding:.3rem .75rem;border-radius:8px;background:<?= $pt['bg'] ?>;color:<?= $pt['color'] ?>;text-decoration:none;white-space:nowrap;flex-shrink:0;transition:opacity .2s;"
                   onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'">
                    <?= $pt['action'] ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- ════════════════════════════════════════════════════════
         PAYROLL HISTORY TABLE
    ═══════════════════════════════════════════════════════════ -->
    <div class="card anim overflow-hidden">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.375rem;border-bottom:1px solid #F3F4F6;flex-wrap:wrap;gap:.5rem;">
            <div>
                <h3 style="font-family:'Playfair Display',serif;font-weight:700;font-size:.95rem;color:#111827;">Payroll History</h3>
                <p style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;">Recent pay periods</p>
            </div>
            <button onclick="alert('Export will download as Excel once DB is connected.')" class="btn-ghost" style="font-size:.76rem;">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:680px;">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Staff</th>
                        <th>Gross Pay</th>
                        <th>PAYE</th>
                        <th>Pension</th>
                        <th>Net Pay</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPayroll as $pr): ?>
                    <tr>
                        <td style="font-weight:600;color:#111827;"><?= htmlspecialchars($pr['period'], ENT_QUOTES) ?></td>
                        <td style="font-family:'DM Mono',monospace;font-size:.82rem;"><?= $pr['staff'] ?></td>
                        <td style="font-family:'DM Mono',monospace;font-size:.82rem;font-weight:600;"><?= plCurrency($pr['gross']) ?></td>
                        <td style="font-family:'DM Mono',monospace;font-size:.82rem;color:#E65100;">−<?= plCurrency($pr['paye']) ?></td>
                        <td style="font-family:'DM Mono',monospace;font-size:.82rem;color:#8E24AA;">−<?= plCurrency($pr['pension']) ?></td>
                        <td style="font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#182738;"><?= plCurrency($pr['net']) ?></td>
                        <td>
                            <span class="badge" style="background:#DCFCE7;color:#16A34A;">
                                <i class="fas fa-check-circle" style="font-size:.65rem;"></i> Completed
                            </span>
                        </td>
                        <td>
                            <a href="payslips.php?period=<?= urlencode($pr['period']) ?>" class="btn-ghost" style="font-size:.72rem;padding:.3rem .7rem;">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════
         TOP EARNERS (3) + DEPARTMENT BREAKDOWN (2)
    ═══════════════════════════════════════════════════════════ -->
    <div style="display:grid;grid-template-columns:1fr;gap:1.125rem;" class="lg-5-col-b">

        <!-- Top earners -->
        <div class="card anim overflow-hidden" class="earners-col">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.375rem;border-bottom:1px solid #F3F4F6;flex-wrap:wrap;gap:.5rem;">
                <div>
                    <h3 style="font-family:'Playfair Display',serif;font-weight:700;font-size:.95rem;color:#111827;">Top Pay Grades</h3>
                    <p style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;">Highest earners this period</p>
                </div>
                <a href="salary-records.php" class="btn-ghost" style="font-size:.76rem;">Full records</a>
            </div>
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                <table class="data-table" style="min-width:520px;">
                    <thead>
                        <tr><th>Staff</th><th>Role</th><th>Gross</th><th>Net Pay</th><th>Grade</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topEarners as $e):
                            $pct = round(($e['gross'] / $topEarners[0]['gross']) * 100);
                        ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:.625rem;">
                                    <img src="<?= plAvatar($e['name']) ?>" style="width:30px;height:30px;border-radius:8px;object-fit:cover;flex-shrink:0;">
                                    <div>
                                        <div style="font-weight:600;font-size:.84rem;color:#111827;"><?= htmlspecialchars($e['name'], ENT_QUOTES) ?></div>
                                        <div style="font-size:.68rem;color:#9CA3AF;"><?= htmlspecialchars($e['dept'], ENT_QUOTES) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:.78rem;color:#6B7280;"><?= htmlspecialchars($e['role'], ENT_QUOTES) ?></td>
                            <td style="font-family:'DM Mono',monospace;font-size:.82rem;font-weight:600;"><?= plCurrency($e['gross']) ?></td>
                            <td style="font-family:'DM Mono',monospace;font-size:.82rem;font-weight:700;color:#182738;"><?= plCurrency($e['net']) ?></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <div class="prog-bar" style="width:60px;">
                                        <div class="prog-fill" data-w="<?= $pct ?>%" style="width:<?= $pct ?>%;background:linear-gradient(to right,#182738,#2c5282);"></div>
                                    </div>
                                    <span style="font-family:'DM Mono',monospace;font-size:.7rem;color:#6B7280;"><?= $pct ?>%</span>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Department breakdown -->
        <div class="card anim overflow-hidden" class="dept-col">
            <div style="padding:1rem 1.375rem;border-bottom:1px solid #F3F4F6;">
                <h3 style="font-family:'Playfair Display',serif;font-weight:700;font-size:.95rem;color:#111827;">By Department</h3>
                <p style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;">Payroll cost breakdown</p>
            </div>
            <div style="padding:1.125rem 1.375rem;display:flex;flex-direction:column;gap:1rem;">
                <?php foreach ($deptBreakdown as $db):
                    $dpct = round(($db['gross'] / $totalDeptGross) * 100);
                ?>
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.4rem;">
                        <div style="display:flex;align-items:center;gap:.5rem;">
                            <div style="width:8px;height:8px;border-radius:50%;background:<?= $db['color'] ?>;flex-shrink:0;"></div>
                            <span style="font-size:.8rem;font-weight:600;color:#374151;"><?= htmlspecialchars($db['name'], ENT_QUOTES) ?></span>
                        </div>
                        <div style="text-align:right;">
                            <span style="font-family:'DM Mono',monospace;font-size:.76rem;font-weight:600;color:#111827;"><?= plCurrency($db['gross']) ?></span>
                            <span style="font-size:.68rem;color:#9CA3AF;margin-left:.375rem;"><?= $db['staff'] ?> staff</span>
                        </div>
                    </div>
                    <div style="height:5px;background:#F3F4F6;border-radius:100px;overflow:hidden;">
                        <div class="prog-fill" data-w="<?= $dpct ?>%" style="background:<?= $db['color'] ?>;width:<?= $dpct ?>%;height:100%;border-radius:100px;transition:width 1.2s cubic-bezier(.4,0,.2,1);"></div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div style="padding-top:.875rem;border-top:1px solid #F3F4F6;display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.8rem;font-weight:700;color:#374151;">Total Payroll</span>
                    <span style="font-family:'DM Mono',monospace;font-size:.9rem;font-weight:800;color:#182738;"><?= plCurrency($totalDeptGross) ?></span>
                </div>
            </div>
        </div>

    </div>

    <!-- ════════════════════════════════════════════════════════
         QUICK ACTIONS
    ═══════════════════════════════════════════════════════════ -->
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:.875rem;" class="md-4-col">
        <?php foreach ($quickActions as $qa): ?>
        <a href="<?= $qa['href'] ?>"
           style="display:flex;align-items:center;gap:.875rem;padding:1rem 1.25rem;background:#fff;border-radius:18px;border:1px solid var(--border);text-decoration:none;box-shadow:0 2px 8px rgba(0,0,0,.04);transition:all .25s;"
           onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 28px rgba(0,0,0,.1)'"
           onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(0,0,0,.04)'">
            <div style="width:44px;height:44px;border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:<?= $qa['bg'] ?>;">
                <i class="fas fa-<?= $qa['icon'] ?>" style="color:<?= $qa['color'] ?>;font-size:.95rem;"></i>
            </div>
            <div style="min-width:0;">
                <div style="font-family:'Playfair Display',serif;font-weight:700;font-size:.875rem;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= $qa['label'] ?></div>
                <div style="font-size:.72rem;color:#9CA3AF;margin-top:.1rem;"><?= $qa['sub'] ?></div>
            </div>
            <i class="fas fa-arrow-right" style="margin-left:auto;color:#D1D5DB;font-size:.75rem;flex-shrink:0;"></i>
        </a>
        <?php endforeach; ?>
    </div>

</div><!-- /page-content -->
</div><!-- /main-content -->

<!-- ════════════════════════════════════════════════════════
     RESPONSIVE GRID HELPERS
     Using JS to swap classes at runtime because Tailwind CDN
     scans the DOM after render so we can set these directly.
═══════════════════════════════════════════════════════════ -->
<style>
/* 4-col stat grid on xl screens */
@media(min-width:1280px){
    .xl-4-col{grid-template-columns:repeat(4,1fr)!important;}
}
/* Chart + actions side-by-side on lg (3+2 col feel) */
@media(min-width:1024px){
    .lg-5-col{grid-template-columns:3fr 2fr!important;}
    .lg-5-col-b{grid-template-columns:3fr 2fr!important;}
}
/* Quick actions 4-col on md */
@media(min-width:768px){
    .md-4-col{grid-template-columns:repeat(4,1fr)!important;}
}
/* Stat cards stay 2-col on small, single-col only below 480px */
@media(max-width:479px){
    .xl-4-col{grid-template-columns:1fr!important;}
    .md-4-col{grid-template-columns:1fr!important;}
}
/* Ensure table scroll hint on mobile */
.card [style*="overflow-x:auto"]::after{
    content:'';
    display:block;
}
</style>

<!-- ════════════════════════════════════════════════════════
     CHART.JS INITIALISATION
═══════════════════════════════════════════════════════════ -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('payrollChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [
                {
                    label: 'Gross',
                    data: <?= json_encode($chartGross) ?>,
                    borderColor: '#182738',
                    backgroundColor: 'rgba(24,39,56,.07)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: .4,
                    pointBackgroundColor: '#182738',
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Net',
                    data: <?= json_encode($chartNet) ?>,
                    borderColor: '#FFA726',
                    backgroundColor: 'rgba(255,167,38,.07)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: .4,
                    pointBackgroundColor: '#FFA726',
                    pointRadius: 4,
                    pointHoverRadius: 6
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