<?php
// ============================================================
//  payroll/_shared.php — Shared helpers for payroll pages
//  Candlelight Foundation Payroll System
// ============================================================
if (!function_exists('payrollGuard')) {

function payrollGuard(): void {
    if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_PAYROLL_SESSION'); session_start(); }
    if (empty($_SESSION['payroll_user_id'])) { header('Location: login.php'); exit; }
}

function plUser(): array {
    return [
        'name'  => $_SESSION['payroll_name']  ?? 'Finance User',
        'role'  => $_SESSION['payroll_role']  ?? 'Payroll Officer',
        'email' => $_SESSION['payroll_email'] ?? '',
    ];
}

function plAvatar(string $n = ''): string {
    // Navy background, gold text — matches the navy/gold brand
    return 'https://ui-avatars.com/api/?name='.urlencode($n ?: 'User').'&background=182738&color=fcb887&bold=true&size=128';
}

function plCurrency(float $a): string {
    return '₦'.number_format($a, 2);
}

function plDate(string $d, string $f = 'd M Y'): string {
    if (empty($d)) return '—';
    try { return (new DateTime($d))->format($f); } catch (Exception $ex) { return '—'; }
}

function plHead(string $title): string {
    $t = htmlspecialchars($title, ENT_QUOTES);
    $h  = '<!DOCTYPE html><html lang="en"><head>' . "\n";
    $h .= '<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">' . "\n";
    $h .= '<title>' . $t . ' — Candlelight Payroll</title>' . "\n";
    // Navy/gold brand fonts: Playfair Display (display) + DM Sans (body) + DM Mono (data)
    $h .= '<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">' . "\n";
    $h .= '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">' . "\n";
    $h .= '<script src="https://cdn.tailwindcss.com"></script>' . "\n";
    $h .= '<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>' . "\n";
    $h .= '<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>' . "\n";
    $h .= '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>' . "\n";
    $h .= '<script>tailwind.config={theme:{extend:{colors:{gold:{DEFAULT:\'#FFA726\',dark:\'#FB8C00\'},navy:{DEFAULT:\'#182738\',medium:\'#1e3a52\',light:\'#2c5282\',xlight:\'#EBF0F7\'}},fontFamily:{display:[\'"Playfair Display"\',\'serif\'],body:[\'"DM Sans"\',\'sans-serif\'],mono:[\'"DM Mono"\',\'monospace\']}}}}</script>' . "\n";
    $h .= '<style>' . "\n";
    // ── CSS custom properties ──────────────────────────────────────
    $h .= ':root{' . "\n";
    $h .= '  --navy:#182738;--navy-mid:#1e3a52;--navy-light:#2c5282;--navy-xlight:#EBF0F7;' . "\n";
    $h .= '  --gold:#FFA726;--gold-dark:#FB8C00;' . "\n";
    $h .= '  --surface:#F0F2F8;--white:#fff;--border:rgba(0,0,0,.06);' . "\n";
    $h .= '  --expo:cubic-bezier(0.16,1,0.3,1);' . "\n";
    $h .= '}' . "\n";

    // ── Base reset ─────────────────────────────────────────────────
    $h .= '*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}' . "\n";
    $h .= 'html{-webkit-text-size-adjust:100%;}' . "\n";
    $h .= 'body{font-family:"DM Sans",sans-serif;background:var(--surface);color:#1F2937;overflow-x:hidden;}' . "\n";

    // ── Sidebar ────────────────────────────────────────────────────
    $h .= '.sidebar{width:252px;min-height:100vh;background:var(--navy);position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:50;box-shadow:4px 0 28px rgba(24,39,56,.25);transition:transform .3s var(--expo);}' . "\n";
    $h .= '.main-content{margin-left:252px;min-height:100vh;}' . "\n";

    // ── Nav ────────────────────────────────────────────────────────
    $h .= '.nav-section-label{font-size:9px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:rgba(255,255,255,.25);padding:.875rem 1.375rem .3rem;font-family:"DM Mono",monospace;}' . "\n";
    $h .= '.nav-item{display:flex;align-items:center;gap:.75rem;padding:.65rem 1.375rem;color:rgba(255,255,255,.5);font-size:.875rem;font-weight:500;text-decoration:none;border-left:3px solid transparent;transition:all .2s;}' . "\n";
    $h .= '.nav-item:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(255,167,38,.5);}' . "\n";
    $h .= '.nav-item.active{color:var(--gold);background:rgba(255,167,38,.1);border-left-color:var(--gold);font-weight:600;}' . "\n";
    $h .= '.nav-icon{width:18px;text-align:center;font-size:.9rem;flex-shrink:0;}' . "\n";

    // ── Topbar ─────────────────────────────────────────────────────
    $h .= '.topbar{background:#fff;border-bottom:1px solid var(--border);padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}' . "\n";

    // ── Card ───────────────────────────────────────────────────────
    $h .= '.card{background:#fff;border-radius:20px;border:1px solid var(--border);box-shadow:0 2px 12px rgba(0,0,0,.05);}' . "\n";

    // ── Stat card with entrance animation ─────────────────────────
    $h .= '.stat-card{background:#fff;border-radius:16px;padding:1.25rem;border:1px solid var(--border);box-shadow:0 2px 12px rgba(0,0,0,.05);opacity:0;transform:translateY(16px);}' . "\n";

    // ── Animate helper ─────────────────────────────────────────────
    $h .= '.anim{opacity:0;transform:translateY(14px);will-change:opacity,transform;}' . "\n";

    // ── Buttons ────────────────────────────────────────────────────
    $h .= '.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,var(--navy-mid),var(--navy));color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}' . "\n";
    $h .= '.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(24,39,56,.3);}' . "\n";
    $h .= '.btn-gold{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,var(--gold),var(--gold-dark));color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}' . "\n";
    $h .= '.btn-gold:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}' . "\n";
    $h .= '.btn-ghost{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem .875rem;background:transparent;color:#6B7280;font-size:.8rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}' . "\n";
    $h .= '.btn-ghost:hover{background:#F3F4F6;}' . "\n";
    $h .= '.btn-success{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#43A047,#2E7D32);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}' . "\n";
    $h .= '.btn-success:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(67,160,71,.35);}' . "\n";

    // ── Form elements ──────────────────────────────────────────────
    $h .= '.form-label{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.35rem;}' . "\n";
    $h .= '.form-input{width:100%;border:1.5px solid #E5E7EB;border-radius:10px;padding:.625rem .875rem;font-size:.875rem;font-family:"DM Sans",sans-serif;outline:none;transition:all .2s;color:#1F2937;background:#fff;}' . "\n";
    $h .= '.form-input:focus{border-color:var(--navy-light);box-shadow:0 0 0 3px rgba(44,82,130,.1);}' . "\n";

    // ── Badge ──────────────────────────────────────────────────────
    $h .= '.badge{display:inline-flex;align-items:center;gap:.3rem;padding:.25rem .7rem;border-radius:100px;font-size:.7rem;font-weight:600;white-space:nowrap;}' . "\n";

    // ── Progress bars ──────────────────────────────────────────────
    $h .= '.prog-bar{height:6px;border-radius:100px;background:#E8EAF6;overflow:hidden;}' . "\n";
    $h .= '.prog-fill{height:100%;border-radius:100px;background:linear-gradient(to right,var(--navy-mid),var(--navy-light));width:0;transition:width 1.2s cubic-bezier(.4,0,.2,1);}' . "\n";

    // ── Data table ─────────────────────────────────────────────────
    $h .= '.data-table{width:100%;border-collapse:collapse;}' . "\n";
    $h .= '.data-table th{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#9CA3AF;padding:.75rem 1rem;text-align:left;border-bottom:1px solid #F3F4F6;white-space:nowrap;}' . "\n";
    $h .= '.data-table td{padding:.875rem 1rem;font-size:.875rem;border-bottom:1px solid #F9FAFB;color:#374151;}' . "\n";
    $h .= '.data-table tbody tr:hover td{background:#F8F9FF;}' . "\n";
    $h .= '.data-table tr:last-child td{border-bottom:none;}' . "\n";

    // ── Payroll hero banner ────────────────────────────────────────
    $h .= '.payroll-banner{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);border-radius:20px;padding:1.75rem;position:relative;overflow:hidden;}' . "\n";

    // ── Scrollbar ──────────────────────────────────────────────────
    $h .= '::-webkit-scrollbar{width:4px}::-webkit-scrollbar-thumb{background:#b0bec5;border-radius:2px}' . "\n";

    // ── Responsive breakpoints ─────────────────────────────────────
    $h .= '@media(max-width:1024px){' . "\n";
    $h .= '  .sidebar{transform:translateX(-252px)}.sidebar.open{transform:translateX(0)}' . "\n";
    $h .= '  .main-content{margin-left:0}' . "\n";
    $h .= '}' . "\n";
    $h .= '@media(max-width:767px){' . "\n";
    $h .= '  .topbar{padding:0 .875rem}' . "\n";
    $h .= '  .page-content{padding:.875rem!important}' . "\n";
    $h .= '}' . "\n";
    $h .= '@media(max-width:480px){' . "\n";
    $h .= '  .payroll-banner{padding:1.25rem}' . "\n";
    $h .= '  .stat-card{padding:1rem}' . "\n";
    $h .= '}' . "\n";

    $h .= '</style>' . "\n";
    $h .= '</head>' . "\n";
    return $h;
}

function plSidebar(string $active): string {
    $u  = plUser();
    $av = plAvatar($u['name']);
    $nm = htmlspecialchars($u['name'], ENT_QUOTES);
    $rl = htmlspecialchars($u['role'], ENT_QUOTES);

    $links = [
        ['dashboard',      'index.php',           'th-large',     'Dashboard'],
        ['run-payroll',    'run-payroll.php',      'play-circle',  'Run Payroll'],
        ['payslips',       'payslips.php',         'file-invoice', 'Payslips'],
        ['salary-records', 'salary-records.php',   'id-card',      'Salary Records'],
        ['paye-reports',   'paye-reports.php',     'chart-bar',    'PAYE Reports'],
        ['pension',        'pension.php',          'piggy-bank',   'Pension'],
    ];

    $nav = '';
    foreach ($links as [$key, $href, $icon, $label]) {
        $cls  = $key === $active ? 'nav-item active' : 'nav-item';
        $nav .= '<a href="'.$href.'" class="'.$cls.'">'
              . '<i class="fas fa-'.$icon.' nav-icon"></i> '.$label.'</a>'."\n";
    }

    return <<<SIDEBAR
<aside class="sidebar" id="plSidebar">

    <!-- Logo -->
    <div style="padding:1.375rem 1.375rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.75rem;">
           <div style="width:59px;height:50px;border-radius:12px;);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <img src="../assets/logo.svg"
                    alt="Logo"
                    style="width:50px;height:50px;object-fit:contain;">
            </div>
            <div>
                <div style="font-family:'Playfair Display',serif;color:#fff;font-weight:700;font-size:.95rem;letter-spacing:-.01em;">PayrollHQ</div>
                <div style="font-family:'DM Mono',monospace;font-size:.57rem;color:rgba(255,255,255,.3);letter-spacing:.12em;text-transform:uppercase;">CLSN · Finance</div>
            </div>
        </div>
    </div>

    <!-- Mobile close strip -->
    <div class="lg:hidden" style="padding:.3rem 1rem;background:rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:.6rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.25);">Menu</span>
        <button onclick="document.getElementById('plSidebar').classList.remove('open')"
                style="display:flex;align-items:center;gap:.3rem;padding:.3rem .7rem;border-radius:7px;background:rgba(255,255,255,.08);border:none;cursor:pointer;color:rgba(255,255,255,.6);font-size:.74rem;">
            <i class="fas fa-times" style="font-size:.72rem;"></i> Close
        </button>
    </div>

    <!-- User strip -->
    <div style="padding:.875rem 1.375rem;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <img src="{$av}" style="width:36px;height:36px;border-radius:10px;object-fit:cover;border:2px solid rgba(255,167,38,.35);flex-shrink:0;">
            <div style="min-width:0;">
                <div style="color:#fff;font-size:.84rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{$nm}</div>
                <div style="font-size:.65rem;color:rgba(255,255,255,.38);">{$rl}</div>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav style="flex:1;padding:.625rem 0;overflow-y:auto;">
        <div class="nav-section-label">Payroll</div>
        {$nav}
        <div class="nav-section-label">System</div>
        <a href="../admin/dashboard.php" class="nav-item" style="color:rgba(255,167,38,.65);">
            <i class="fas fa-arrow-left nav-icon"></i> HR Dashboard
        </a>
    </nav>

    
    <div style="padding:.875rem 1.375rem;border-top:1px solid rgba(255,255,255,.07);flex-shrink:0;">

    <!-- Footer Credit -->
    <div style="margin-bottom:.75rem;font-size:.75rem;color:rgba(255,255,255,.35);text-align:center;">
        Developed by
        <a href="https://sdesignsagency.com"
           target="_blank"
           style="color:rgba(255,255,255,.55);text-decoration:none;"
           onmouseover="this.style.color='rgba(255,255,255,.85)'"
           onmouseout="this.style.color='rgba(255,255,255,.55)'">
            SdesignsAgency
        </a>
    </div>

    <!-- Sign Out -->
    <a href="logout.php"
       style="display:flex;align-items:center;gap:.625rem;color:rgba(255,255,255,.35);font-size:.84rem;text-decoration:none;transition:color .2s;"
       onmouseover="this.style.color='rgba(255,255,255,.75)'"
       onmouseout="this.style.color='rgba(255,255,255,.35)'">
        <i class="fas fa-right-from-bracket" style="width:18px;text-align:center;"></i>
        Sign Out
    </a>

</div>
</aside>
SIDEBAR;
}

function plTopbar(string $title, string $sub = ''): string {
    $date = date('d M Y');
    // Only show breadcrumb separator if there is a sub-page title
    $crumb = $sub
        ? '<i class="fas fa-chevron-right" style="font-size:.5rem;color:#D1D5DB;margin:0 .35rem;"></i>'
          . '<span style="color:#111827;font-weight:600;font-size:.8rem;">'.htmlspecialchars($sub, ENT_QUOTES).'</span>'
        : '';

    return <<<TOPBAR
<header class="topbar">
    <div style="display:flex;align-items:center;gap:.875rem;">
        <!-- Hamburger (mobile) -->
        <button onclick="document.getElementById('plSidebar').classList.toggle('open')"
                style="display:none;flex-direction:column;justify-content:center;gap:5px;width:36px;height:36px;background:transparent;border:none;cursor:pointer;border-radius:9px;padding:.45rem;transition:background .2s;flex-shrink:0;"
                class="mobile-menu-btn"
                onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
            <span style="display:block;height:2px;width:18px;background:#374151;border-radius:2px;"></span>
            <span style="display:block;height:2px;width:13px;background:#374151;border-radius:2px;"></span>
            <span style="display:block;height:2px;width:18px;background:#374151;border-radius:2px;"></span>
        </button>
        <!-- Breadcrumb -->
        <div style="display:flex;align-items:center;gap:.2rem;font-size:.8rem;">
            <a href="index.php" style="color:#9CA3AF;text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#182738'" onmouseout="this.style.color='#9CA3AF'">Payroll</a>
            {$crumb}
        </div>
    </div>

    <div style="display:flex;align-items:center;gap:.75rem;">
        <span style="font-family:'DM Mono',monospace;font-size:.65rem;color:#9CA3AF;white-space:nowrap;">{$date}</span>
        <a href="../admin/index.php"
           style="display:inline-flex;align-items:center;gap:.4rem;padding:.375rem .875rem;border-radius:10px;background:var(--navy-xlight);border:1px solid rgba(24,39,56,.12);color:var(--navy);font-size:.76rem;font-weight:600;text-decoration:none;transition:all .2s;white-space:nowrap;"
           onmouseover="this.style.background='var(--navy)';this.style.color='#fff'" onmouseout="this.style.background='var(--navy-xlight)';this.style.color='var(--navy)'">
            <i class="fas fa-arrow-left" style="font-size:.65rem;"></i><span class="hide-xs">HR Dashboard</span>
        </a>
    </div>
</header>
<style>
@media(max-width:1024px){.mobile-menu-btn{display:flex!important;}}
@media(max-width:480px){.hide-xs{display:none;}}
</style>
TOPBAR;
}

function plGsap(): string {
    $s  = '<script>' . "\n";
    $s .= '(function(){' . "\n";
    $s .= '  function run(){' . "\n";
    // Animate generic .anim elements
    $s .= '    if(typeof gsap!=="undefined"){' . "\n";
    $s .= '      gsap.to(\'.anim\',{opacity:1,y:0,stagger:.07,duration:.45,ease:\'power2.out\',delay:.05,clearProps:\'will-change\'});' . "\n";
    $s .= '      gsap.to(\'.stat-card\',{opacity:1,y:0,stagger:.1,duration:.5,ease:\'back.out(1.3)\',delay:.2});' . "\n";
    $s .= '    }' . "\n";
    // Animate progress bars after a short delay
    $s .= '    document.querySelectorAll(\'.prog-fill\').forEach(function(el){' . "\n";
    $s .= '      var w=el.dataset.w||el.style.width;el.style.width=\'0\';' . "\n";
    $s .= '      setTimeout(function(){el.style.width=w;},400);' . "\n";
    $s .= '    });' . "\n";
    $s .= '  }' . "\n";
    $s .= '  document.readyState===\'loading\'' . "\n";
    $s .= '    ?document.addEventListener(\'DOMContentLoaded\',function(){requestAnimationFrame(function(){requestAnimationFrame(run);});})' . "\n";
    $s .= '    :requestAnimationFrame(function(){requestAnimationFrame(run);});' . "\n";
    // Close sidebar on outside click
    $s .= '  document.addEventListener(\'click\',function(e){' . "\n";
    $s .= '    var sb=document.getElementById(\'plSidebar\');' . "\n";
    $s .= '    if(!sb||!sb.classList.contains(\'open\'))return;' . "\n";
    $s .= '    var btn=document.querySelector(\'.mobile-menu-btn\');' . "\n";
    $s .= '    if(!sb.contains(e.target)&&(!btn||!btn.contains(e.target)))sb.classList.remove(\'open\');' . "\n";
    $s .= '  });' . "\n";
    $s .= '})();' . "\n";
    $s .= '</script>' . "\n";
    $s .= '</body></html>' . "\n";
    return $s;
}

} // end if !function_exists