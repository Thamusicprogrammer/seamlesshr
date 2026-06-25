<?php
// ============================================================
//  employee/_perf_shared.php â€” Shared helpers for performance pages
//  Candlelight Foundation HR Platform
// ============================================================
if (!function_exists('perfSidebar')) {

function perfUser(): array {
    return [
        'full_name'   => $_SESSION['full_name']  ?? 'Staff Member',
        'role_name'   => $_SESSION['role_name']  ?? 'Employee',
        'avatar'      => $_SESSION['avatar']     ?? null,
        'email'       => $_SESSION['email']      ?? '',
        'job_title'   => 'Teaching Assistant',
        'department'  => 'Special Education',
        'employee_no' => 'CLSN-2025-0006',
        'manager'     => 'Amaka Okonkwo',
    ];
}

// Helper â€” also needed by pages that don't define it themselves
if (!function_exists('avatarUrl')) {
    function avatarUrl(?string $p, string $n = ''): string {
        return 'https://ui-avatars.com/api/?name=' . urlencode($n ?: 'User') . '&background=1A237E&color=FFA726&bold=true&size=128';
    }
}
if (!function_exists('formatDate')) {
    function formatDate(string $d, string $f = 'd M Y'): string {
        if (empty($d)) return 'â€”';
        try { return (new DateTime($d))->format($f); } catch (Exception $ex) { return 'â€”'; }
    }
}

// â”€â”€ Sidebar â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function perfSidebar(string $active, array $user): string {

    $perfLinks = [
        ['href' => 'performance.php',              'icon' => 'chart-line',      'label' => 'Overview',           'key' => 'overview'],
        ['href' => 'performance-objectives.php',   'icon' => 'bullseye',        'label' => 'Objectives',         'key' => 'objectives'],
        ['href' => 'performance-appraisal.php',    'icon' => 'clipboard-check', 'label' => 'Self-Appraisal',     'key' => 'appraisal'],
        ['href' => 'performance-reviews.php',      'icon' => 'star',            'label' => 'Performance Reviews','key' => 'reviews'],
        ['href' => 'performance-evaluations.php',  'icon' => 'comments',        'label' => 'Other Evaluations',  'key' => 'evaluations'],
        ['href' => 'performance-achievements.php', 'icon' => 'trophy',          'label' => 'Achievements',       'key' => 'achievements'],
        ['href' => 'performance-pip.php',          'icon' => 'road',            'label' => 'Improvement Plan',   'key' => 'pip'],
    ];

    $av = htmlspecialchars(avatarUrl($user['avatar'], $user['full_name']), ENT_QUOTES);
    $fn = htmlspecialchars($user['full_name'],   ENT_QUOTES);
    $jt = htmlspecialchars($user['job_title'],   ENT_QUOTES);
    $en = htmlspecialchars($user['employee_no'], ENT_QUOTES);

    // Build performance nav links
    $nav = '';
    foreach ($perfLinks as $l) {
        $isActive = $l['key'] === $active;
        $cls      = $isActive ? 'nav-item active' : 'nav-item';
        $sub      = $l['key'] !== 'overview' ? ' nav-sub' : '';
        $nav     .= "<a href=\"{$l['href']}\" class=\"{$cls}{$sub}\">"
                 .  "<i class=\"fas fa-{$l['icon']} nav-icon\"></i> {$l['label']}</a>\n";
    }

    // Pre-evaluate perfActive flag so we know if any perf page is active (for toggle state)
    $perfAny   = in_array($active, ['overview','objectives','appraisal','reviews','evaluations','achievements','pip'], true);
    $pOpen     = $perfAny  ? 'true'  : 'true';   // default open on perf pages
    $cOpen     = 'false';                          // company closed by default on perf pages
    $pActive   = $perfAny  ? ' is-active' : '';

    return <<<HTML
<aside class="sidebar" id="sidebar" x-data="{perfOpen:{$pOpen},companyOpen:{$cOpen}}">

    <!-- Brand -->
    <div style="padding:1.25rem 1.25rem .875rem;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <div style="width:59px;height:50px;border-radius:12px;);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <img src="../assets/logo.svg"
                    alt="Logo"
                    style="width:50px;height:50px;object-fit:contain;">
            </div>
            <div>
                <div style="font-family:'Playfair Display',serif;color:#fff;font-weight:700;font-size:.9rem;">CLSN HR</div>
                <div style="font-size:9px;color:rgba(255,255,255,.35);">Employee Portal</div>
            </div>
        </div>
    </div>

    <!-- Mobile close bar -->
    <div class="lg:hidden" style="padding:.4rem 1rem;background:rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:.65rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.3);">Menu</span>
        <button onclick="document.getElementById('sidebar').classList.remove('open')"
                style="display:flex;align-items:center;gap:.3rem;padding:.3rem .7rem;border-radius:7px;background:rgba(255,255,255,.08);border:none;cursor:pointer;color:rgba(255,255,255,.6);font-size:.74rem;font-weight:500;transition:background .2s;"
                onmouseover="this.style.background='rgba(255,255,255,.14)'"
                onmouseout="this.style.background='rgba(255,255,255,.08)'">
            <i class="fas fa-times" style="font-size:.72rem;"></i> Close
        </button>
    </div>

    <!-- Mini profile -->
    <div style="padding:.875rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <img src="{$av}" style="width:38px;height:38px;border-radius:12px;object-fit:cover;flex-shrink:0;border:2px solid rgba(255,167,38,.4);">
            <div style="min-width:0;">
                <div style="color:#fff;font-size:.84rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{$fn}</div>
                <div style="font-size:.65rem;color:rgba(255,255,255,.4);">{$jt}</div>
                <div style="font-size:.62rem;color:rgba(255,167,38,.6);">{$en}</div>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav style="flex:1;padding:.625rem 0;overflow-y:auto;overflow-x:hidden;">

        <!-- My Portal -->
        <div class="nav-section-label">My Portal</div>
        <a href="index.php"                class="nav-item"><i class="fas fa-th-large nav-icon"></i> Overview</a>
        <a href="index.php?tab=payslips"   class="nav-item"><i class="fas fa-file-invoice nav-icon"></i> Payslips</a>
        <a href="index.php?tab=leave"      class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <a href="index.php?tab=attendance" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>

        <!-- Performance (collapsible, open by default on perf pages) -->
        <div class="nav-section-label">Performance</div>
        <div :class="perfOpen ? 'nav-dropdown open' : 'nav-dropdown'">
            <a href="performance.php"
               class="nav-item nav-dropdown-toggle{$pActive}"
               :class="perfOpen ? 'is-active' : ''"
               @click.prevent="perfOpen = !perfOpen">
                <i class="fas fa-chart-line nav-icon"></i>
                <span>Performance</span>
                <i class="fas fa-chevron-down nav-chevron" :class="perfOpen ? 'rotated' : ''"></i>
            </a>
            <div class="nav-submenu" :class="perfOpen ? 'open' : ''">
                {$nav}
            </div>
        </div>

        <!-- Company (collapsible) -->
        <div class="nav-section-label">Company</div>
        <div :class="companyOpen ? 'nav-dropdown open' : 'nav-dropdown'">
            <button type="button"
                    class="nav-item nav-dropdown-toggle"
                    :class="companyOpen ? 'is-active' : ''"
                    @click="companyOpen = !companyOpen">
                <i class="fas fa-building nav-icon"></i>
                <span>Company</span>
                <i class="fas fa-chevron-down nav-chevron" :class="companyOpen ? 'rotated' : ''"></i>
            </button>
            <div class="nav-submenu" :class="companyOpen ? 'open' : ''">
                <a href="company-documents.php"  class="nav-item nav-sub"><i class="fas fa-folder-open nav-icon" style="font-size:.7rem;"></i> Documents</a>
                <a href="company-organogram.php" class="nav-item nav-sub"><i class="fas fa-sitemap nav-icon" style="font-size:.7rem;"></i> Organogram</a>
            </div>
        </div>

        <!-- Account -->
        <div class="nav-section-label">Account</div>
        <a href="index.php?tab=profile"       class="nav-item"><i class="fas fa-user nav-icon"></i> My Profile</a>
        <a href="index.php?tab=notifications" class="nav-item"><i class="fas fa-bell nav-icon"></i> Notifications</a>

    </nav>

    <!-- Sign out -->
    <div style="padding:.875rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);flex-shrink:0;">
        <div style="font-size:.62rem;color:rgba(255,255,255,.28);margin-bottom:.625rem;letter-spacing:.02em;">
            built by <span style="color:rgba(255,167,38,.7);font-weight:600;">SDesignsAgency</span>
        </div>
        <a href="../auth/logout.php"
           style="display:flex;align-items:center;gap:.625rem;color:rgba(255,255,255,.38);font-size:.84rem;font-weight:500;text-decoration:none;transition:color .2s;"
           onmouseover="this.style.color='rgba(255,255,255,.75)'"
           onmouseout="this.style.color='rgba(255,255,255,.38)'">
            <i class="fas fa-right-from-bracket" style="width:18px;text-align:center;"></i> Sign Out
        </a>
    </div>

</aside>
HTML;
}

// â”€â”€ Page <head> â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function perfHead(string $title): string {
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{$title} â€” Candlelight HR</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#F0F2F8;color:#1F2937;overflow-x:hidden;}

/* â”€â”€ Sidebar â”€â”€ */
.sidebar{
  width:240px;min-height:100vh;background:#1A237E;
  position:fixed;top:0;left:0;
  display:flex;flex-direction:column;
  z-index:50;box-shadow:4px 0 24px rgba(26,35,126,.15);
  transition:transform .3s cubic-bezier(.4,0,.2,1);
}
.main-content{margin-left:240px;min-height:100vh;}
.nav-section-label{font-size:9px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.28);padding:.875rem 1.25rem .3rem;}
.nav-item{display:flex;align-items:center;gap:.75rem;padding:.6rem 1.25rem;color:rgba(255,255,255,.52);font-size:.84rem;font-weight:500;text-decoration:none;border-left:2px solid transparent;transition:all .2s;background:none;border-top:none;border-right:none;border-bottom:none;width:100%;text-align:left;cursor:pointer;}
.nav-item:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(255,167,38,.5);}
.nav-item.active{color:#FFA726;background:rgba(255,167,38,.1);border-left-color:#FFA726;}
.nav-item.is-active{color:#FFA726;background:rgba(255,167,38,.08);border-left-color:#FFA726;}
.nav-icon{width:18px;text-align:center;font-size:.875rem;flex-shrink:0;}
.nav-sub{padding-left:2.75rem!important;font-size:.77rem!important;position:relative;}
.nav-sub::before{content:'';position:absolute;left:1.4rem;top:50%;width:8px;height:1px;background:rgba(255,255,255,.16);}

/* â”€â”€ Dropdown â”€â”€ */
.nav-dropdown{overflow:hidden;}
.nav-chevron{margin-left:auto;font-size:.65rem;transition:transform .28s ease;opacity:.6;flex-shrink:0;}
.nav-chevron.rotated{transform:rotate(180deg);}
.nav-submenu{max-height:0;overflow:hidden;opacity:0;transition:max-height .35s ease,opacity .25s ease;}
.nav-submenu.open{max-height:500px;opacity:1;}

/* â”€â”€ Topbar â”€â”€ */
.topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 1.25rem;height:56px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}

/* â”€â”€ Cards / UI â”€â”€ */
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);}
.anim{opacity:0;transform:translateY(16px);will-change:opacity,transform;}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.2rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.85rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.btn-ghost{display:inline-flex;align-items:center;gap:.5rem;padding:.45rem .875rem;background:transparent;color:#6B7280;font-size:.8rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-ghost:hover{background:#F3F4F6;}
.form-label{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.35rem;}
.form-input{width:100%;border:1.5px solid #E5E7EB;border-radius:10px;padding:.625rem .875rem;font-size:.875rem;font-family:'DM Sans',sans-serif;outline:none;transition:all .2s;color:#1F2937;background:#fff;}
.form-input:focus{border-color:#3949AB;box-shadow:0 0 0 3px rgba(57,73,171,.08);}
.prog-wrap{height:6px;background:#E8EAF6;border-radius:100px;overflow:hidden;}
.prog-fill{height:100%;border-radius:100px;width:0;transition:width 1.2s cubic-bezier(.4,0,.2,1);}
.star-i{font-size:.8rem;color:#E5E7EB;}
.star-i.lit{color:#FFA726;}
.rating-bar{width:120px;height:5px;background:#E8EAF6;border-radius:100px;overflow:hidden;flex-shrink:0;}
.rating-bar-fill{height:100%;background:linear-gradient(to right,#1A237E,#3949AB);border-radius:100px;}
.badge{display:inline-flex;align-items:center;gap:.375rem;padding:.3rem .75rem;border-radius:100px;font-size:.72rem;font-weight:600;white-space:nowrap;}

/* â”€â”€ Responsive â”€â”€ */
@media(max-width:1024px){
  .sidebar{transform:translateX(-240px);}
  .sidebar.open{transform:translateX(0);}
  .main-content{margin-left:0;}
}
@media(max-width:639px){
  .topbar{padding:0 .875rem;}
  .card{border-radius:16px;}
}
::-webkit-scrollbar{width:4px;}
::-webkit-scrollbar-thumb{background:#C5CAE9;border-radius:2px;}
</style>
HTML;
}

// â”€â”€ Topbar â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function perfTopbar(string $page, string $sub = ''): string {
    // Pre-evaluate date before building the heredoc
    $date = date('d M Y');
    $sep  = $sub !== ''
        ? "<i class='fas fa-chevron-right' style='font-size:.55rem;color:#D1D5DB;margin:0 .35rem;'></i><span style='color:#111827;font-weight:600;'>" . htmlspecialchars($sub, ENT_QUOTES) . "</span>"
        : '';
    return <<<HTML
<header class="topbar">
    <div style="display:flex;align-items:center;gap:.75rem;">
        <!-- Hamburger â€” mobile only -->
        <button
            onclick="document.getElementById('sidebar').classList.toggle('open')"
            style="display:flex;flex-direction:column;justify-content:center;gap:5px;width:38px;height:38px;background:transparent;border:none;cursor:pointer;padding:.5rem;border-radius:10px;transition:background .2s;flex-shrink:0;"
            onmouseover="this.style.background='#F3F4F6'"
            onmouseout="this.style.background='transparent'"
            aria-label="Toggle navigation"
            class="lg:hidden">
            <span style="display:block;height:2px;width:18px;background:#374151;border-radius:2px;"></span>
            <span style="display:block;height:2px;width:13px;background:#374151;border-radius:2px;"></span>
            <span style="display:block;height:2px;width:18px;background:#374151;border-radius:2px;"></span>
        </button>
        <!-- Breadcrumb -->
        <div style="display:flex;align-items:center;font-size:.8rem;color:#9CA3AF;">
            <a href="index.php"        style="color:#9CA3AF;text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#1A237E'" onmouseout="this.style.color='#9CA3AF'">Portal</a>
            <i class="fas fa-chevron-right" style="font-size:.55rem;color:#D1D5DB;margin:0 .35rem;"></i>
            <a href="performance.php"  style="color:#9CA3AF;text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#1A237E'" onmouseout="this.style.color='#9CA3AF'">Performance</a>
            {$sep}
        </div>
    </div>
    <span style="font-size:.7rem;color:#9CA3AF;">{$date}</span>
</header>
HTML;
}

// â”€â”€ Flash message â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function perfFlash(): string {
    if (empty($_SESSION['perf_flash'])) return '';
    $msg = htmlspecialchars((string)$_SESSION['perf_flash'], ENT_QUOTES);
    unset($_SESSION['perf_flash']);
    return <<<HTML
<div style="padding:1rem 1.25rem;border-radius:16px;background:#F0FDF4;border:1px solid #BBF7D0;color:#166534;display:flex;align-items:center;gap:.75rem;" id="flash">
    <i class="fas fa-check-circle" style="color:#16A34A;font-size:1rem;flex-shrink:0;"></i>
    <span style="font-weight:600;font-size:.875rem;">{$msg}</span>
</div>
HTML;
}

// â”€â”€ GSAP entrance + close script â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function perfGsap(): string {
    return <<<HTML
<script>
(function(){
    function run(){
        gsap.to('.anim',{
            opacity:1, y:0,
            stagger:.07, duration:.45,
            ease:'power2.out', delay:.05,
            clearProps:'will-change'
        });

        // Animate progress bars
        document.querySelectorAll('.prog-fill').forEach(el => {
            const w = el.dataset.w || el.style.width;
            el.style.width = '0';
            setTimeout(() => { el.style.width = w; }, 400);
        });

        // Animate rating bars
        document.querySelectorAll('.rating-bar-fill').forEach(el => {
            const w = el.style.width;
            el.style.width = '0';
            setTimeout(() => { el.style.width = w; }, 500);
        });

        // Flash auto-dismiss
        const f = document.getElementById('flash');

        if (f) {
            gsap.from(f, {
                opacity:0,
                y:-14,
                duration:.4,
                ease:'back.out'
            });

            gsap.delayedCall(5, () =>
                gsap.to(f, {
                    opacity:0,
                    y:-8,
                    duration:.3,
                    onComplete: () => f.remove()
                })
            );
        }
    }

    document.readyState === 'loading'
        ? document.addEventListener(
            'DOMContentLoaded',
            () => requestAnimationFrame(() => requestAnimationFrame(run))
        )
        : requestAnimationFrame(() => requestAnimationFrame(run));

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e){
        const sb = document.getElementById('sidebar');

        if (!sb) return;

        if (sb.classList.contains('open') && !sb.contains(e.target)) {
            const btn = e.target.closest('[aria-label="Toggle navigation"]');

            if (!btn) {
                sb.classList.remove('open');
            }
        }
    });
})();
</script>
</body>
</html>
HTML;
}

}
