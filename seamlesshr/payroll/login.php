<?php
// ============================================================
//  payroll/login.php — Payroll System Login
//  Candlelight Foundation Payroll System
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_PAYROLL_SESSION'); session_start(); }
if (!empty($_SESSION['payroll_user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    // Demo credentials — replace with DB query + password_verify()
    $users = [
        ['email'=>'payroll@candlelightspecialneeds.org', 'password'=>'Payroll@123',  'name'=>'Miriam Dike',   'role'=>'Payroll Officer'],
        ['email'=>'finance@candlelightspecialneeds.org', 'password'=>'Finance@123',  'name'=>'David Adeleke', 'role'=>'Finance Manager'],
        ['email'=>'sola@candlelightspecialneeds.org',    'password'=>'Sola@123456',  'name'=>'Sola Ojo',      'role'=>'Accountant'],
    ];

    foreach ($users as $usr) {
        if ($usr['email'] === $email && $usr['password'] === $pass) {
            $_SESSION['payroll_user_id'] = md5($usr['email']);
            $_SESSION['payroll_name']    = $usr['name'];
            $_SESSION['payroll_role']    = $usr['role'];
            $_SESSION['payroll_email']   = $usr['email'];
            header('Location: index.php'); exit;
        }
    }
    $error = 'Invalid email or password. Please try again.';
}

$prefillEmail = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — Candlelight PayrollHQ</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<style>
/* ── Reset ───────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { height: 100%; -webkit-text-size-adjust: 100%; }

/* ── CSS vars ────────────────────────────────────────────── */
:root {
    --navy:       #182738;
    --navy-mid:   #1e3a52;
    --navy-light: #2c5282;
    --navy-xlight:#EBF0F7;
    --gold:       #FFA726;
    --gold-dark:  #FB8C00;
    --surface:    #F0F2F8;
    --border:     rgba(0,0,0,.07);
    --expo:       cubic-bezier(0.16,1,0.3,1);
}

/* ── Base ────────────────────────────────────────────────── */
body {
    font-family: 'DM Sans', sans-serif;
    background: var(--surface);
    color: #1F2937;
    min-height: 100vh;
    display: flex;
    align-items: stretch;
}

/* ════════════════════════════════════════════════════════════
   LEFT PANEL
════════════════════════════════════════════════════════════ */
.lp {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 3rem 3.5rem;
    position: relative;
    overflow: hidden;
    background: linear-gradient(145deg, var(--navy) 0%, var(--navy-mid) 55%, var(--navy-light) 100%);
}

/* Dot grid overlay */
.lp::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,.07) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
}

/* Ambient orbs */
.lp-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
}
.lp-orb-1 {
    width: 520px; height: 520px;
    background: rgba(44, 82, 130, .5);
    top: -140px; right: -140px;
}
.lp-orb-2 {
    width: 320px; height: 320px;
    background: rgba(255, 167, 38, .1);
    bottom: -80px; left: -80px;
}
.lp-orb-3 {
    width: 200px; height: 200px;
    background: rgba(255, 167, 38, .06);
    top: 40%; left: 20%;
}

/* Left content */
.lp-content {
    position: relative;
    z-index: 1;
    max-width: 460px;
}

/* Brand */
.lp-brand {
    display: flex;
    align-items: center;
    gap: .875rem;
    margin-bottom: 3.5rem;
}
.lp-brand-icon {
    width: 50px; height: 50px;
    border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 16px rgba(255,167,38,.35);
}
.lp-brand-name {
    font-family: 'Playfair Display', serif;
    font-weight: 800;
    font-size: 1.05rem;
    color: #fff;
    letter-spacing: -.01em;
}
.lp-brand-sub {
    font-family: 'DM Mono', monospace;
    font-size: .57rem;
    color: rgba(255,255,255,.35);
    letter-spacing: .14em;
    text-transform: uppercase;
    margin-top: .15rem;
}

/* Hero */
.lp-eyebrow {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 500;
    letter-spacing: .22em;
    text-transform: uppercase;
    color: rgba(255,167,38,.85);
    margin-bottom: .875rem;
}
.lp-title {
    font-family: 'Playfair Display', serif;
    font-weight: 800;
    font-size: clamp(2rem, 3.5vw, 2.75rem);
    color: #fff;
    line-height: 1.12;
    letter-spacing: -.02em;
}
.lp-title em {
    font-style: normal;
    color: var(--gold);
}
.lp-desc {
    font-size: .9rem;
    color: rgba(255,255,255,.5);
    margin-top: 1rem;
    line-height: 1.75;
    max-width: 380px;
}

/* Feature list */
.lp-features {
    margin-top: 2.5rem;
    display: flex;
    flex-direction: column;
    gap: .7rem;
}
.lp-feat {
    display: flex;
    align-items: center;
    gap: .875rem;
}
.lp-feat-icon {
    width: 34px; height: 34px;
    border-radius: 9px;
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.08);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: background .2s;
}
.lp-feat:hover .lp-feat-icon { background: rgba(255,167,38,.15); }
.lp-feat-text {
    font-size: .82rem;
    color: rgba(255,255,255,.55);
    line-height: 1.45;
}

/* Footer note */
.lp-footer {
    position: absolute;
    bottom: 1.5rem; left: 3.5rem;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: rgba(255,255,255,.2);
    letter-spacing: .08em;
}

/* ════════════════════════════════════════════════════════════
   RIGHT PANEL — Form
════════════════════════════════════════════════════════════ */
.rp {
    width: 460px;
    flex-shrink: 0;
    background: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 3rem 2.75rem;
    overflow-y: auto;
    border-left: 1px solid var(--border);
}

/* Form head */
.rp-logo {
    width: 46px; height: 46px;
    border-radius: 13px;
    background: linear-gradient(135deg, var(--navy-mid), var(--navy));
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 1.375rem;
    box-shadow: 0 4px 16px rgba(24,39,56,.2);
}
.rp-title {
    font-family: 'Playfair Display', serif;
    font-weight: 800;
    font-size: 1.75rem;
    color: #111827;
    letter-spacing: -.02em;
    line-height: 1.1;
}
.rp-sub {
    font-size: .84rem;
    color: #9CA3AF;
    margin-top: .375rem;
}

/* Error */
.rp-error {
    display: flex;
    align-items: center;
    gap: .625rem;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    border-radius: 10px;
    padding: .75rem 1rem;
    font-size: .82rem;
    color: #DC2626;
    margin: 1.25rem 0;
    animation: shakeX .4s ease;
}
@keyframes shakeX {
    0%,100%{transform:translateX(0)}
    25%{transform:translateX(-6px)}
    75%{transform:translateX(6px)}
}

/* Fields */
.rp-form { margin-top: 1.75rem; }
.rp-field { margin-bottom: 1.125rem; }
.rp-label {
    display: block;
    font-size: .78rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: .4rem;
    letter-spacing: .01em;
}
.rp-input-wrap { position: relative; }
.rp-input {
    width: 100%;
    padding: .8rem 1rem .8rem 2.75rem;
    border: 1.5px solid #E5E7EB;
    border-radius: 11px;
    font-size: .875rem;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    color: #111827;
    background: #FAFAFA;
}
.rp-input:focus {
    border-color: var(--navy-light);
    box-shadow: 0 0 0 3px rgba(44,82,130,.1);
    background: #fff;
}
.rp-input::placeholder { color: #C4C9D4; }
.rp-input-icon {
    position: absolute;
    left: .875rem; top: 50%;
    transform: translateY(-50%);
    color: #C4C9D4;
    font-size: .8rem;
    pointer-events: none;
    transition: color .2s;
}
.rp-input:focus + .rp-input-icon { color: var(--navy-light); }
.rp-eye-btn {
    position: absolute;
    right: .75rem; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    color: #C4C9D4; cursor: pointer;
    font-size: .82rem; padding: .25rem;
    border-radius: 6px;
    transition: color .2s, background .15s;
    display: flex; align-items: center; justify-content: center;
    width: 28px; height: 28px;
}
.rp-eye-btn:hover { color: var(--navy); background: var(--navy-xlight); }

/* Submit */
.rp-submit {
    width: 100%;
    padding: .9rem 1.25rem;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, var(--navy-mid), var(--navy));
    color: #fff;
    font-size: .9rem;
    font-weight: 700;
    font-family: 'DM Sans', sans-serif;
    letter-spacing: .01em;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    transition: all .25s;
    margin-top: .25rem;
    box-shadow: 0 4px 16px rgba(24,39,56,.15);
}
.rp-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(24,39,56,.28);
}
.rp-submit:active { transform: translateY(0); }

/* Demo hint box */
.rp-hint {
    margin-top: 1.5rem;
    background: var(--navy-xlight);
    border: 1px solid rgba(24,39,56,.1);
    border-radius: 12px;
    padding: 1rem 1.125rem;
}
.rp-hint-head {
    display: flex;
    align-items: center;
    gap: .4rem;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 500;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--navy-light);
    margin-bottom: .625rem;
}
.rp-hint-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .625rem;
    padding: .5rem .625rem;
    border-radius: 8px;
    cursor: pointer;
    transition: background .15s;
    text-decoration: none;
}
.rp-hint-row + .rp-hint-row { margin-top: .25rem; }
.rp-hint-row:hover { background: rgba(24,39,56,.07); }
.rp-hint-role {
    font-size: .72rem;
    font-weight: 700;
    color: var(--navy);
    letter-spacing: .02em;
}
.rp-hint-email {
    font-family: 'DM Mono', monospace;
    font-size: .67rem;
    color: var(--navy-light);
    margin-top: .1rem;
    word-break: break-all;
}
.rp-hint-fill {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: .3rem;
    font-size: .67rem;
    font-weight: 600;
    color: var(--navy-light);
    opacity: .6;
    white-space: nowrap;
}

/* Back link */
.rp-back {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    font-size: .78rem;
    color: #9CA3AF;
    text-decoration: none;
    margin-top: 1.375rem;
    transition: color .2s;
}
.rp-back:hover { color: var(--navy); }

/* ── Responsive ──────────────────────────────────────────── */
@media (max-width: 960px) {
    body { align-items: flex-start; }
    .lp  { display: none; }
    .rp  {
        width: 100%; min-height: 100vh;
        padding: 2.5rem 1.5rem;
        border-left: none;
        justify-content: center;
        background: var(--surface);
    }
    .rp-logo { background: linear-gradient(135deg, var(--navy-mid), var(--navy)); }
}
@media (max-width: 479px) {
    .rp { padding: 2rem 1.25rem; }
    .rp-title { font-size: 1.5rem; }
}
</style>
</head>
<body>

<!-- ════════════════════════════════════════════════════════
     LEFT PANEL
════════════════════════════════════════════════════════ -->
<div class="lp" id="lp">
    <div class="lp-orb lp-orb-1"></div>
    <div class="lp-orb lp-orb-2"></div>
    <div class="lp-orb lp-orb-3"></div>

    <div class="lp-content">

        <!-- Brand -->
        <div class="lp-brand">
            <div class="lp-brand-icon"
                style="display:flex;align-items:center;justify-content:center;">
                <img src="../assets/logo.svg"
                    alt="Logo"
                    style="width:45px;height:45px;object-fit:contain;">
            </div>
            <div>
                <div class="lp-brand-name">PayrollHQ</div>
                <div class="lp-brand-sub">Candlelight Foundation · CLSN</div>
            </div>
        </div>

        <!-- Hero -->
        <div class="lp-eyebrow">
            <i class="fas fa-shield-halved" style="margin-right:.4rem;"></i>
            Payroll Management System
        </div>
        <h1 class="lp-title">
            Process pay.<br>
            <em>With precision.</em>
        </h1>
        <p class="lp-desc">
            Secure, accurate payroll processing for the Candlelight Foundation team.
            Run payroll, generate payslips, and manage PAYE &amp; pension compliance — all in one place.
        </p>

        <!-- Features -->
        <div class="lp-features">
            <?php foreach ([
                ['money-bill-wave', 'Run payroll in minutes with PAYE auto-calculation'],
                ['file-invoice',    'Generate and distribute PDF payslips instantly'],
                ['chart-bar',       'PAYE &amp; pension reports for regulatory compliance'],
                ['piggy-bank',      'PenCom pension remittance schedule and advice'],
                ['shield-alt',      'Secure access for the finance team only'],
            ] as [$ico, $txt]): ?>
            <div class="lp-feat">
                <div class="lp-feat-icon">
                    <i class="fas fa-<?= $ico ?>" style="color:var(--gold);font-size:.8rem;"></i>
                </div>
                <span class="lp-feat-text"><?= $txt ?></span>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <div class="lp-footer">PayrollHQ &nbsp;·&nbsp; CLSN Finance Module &nbsp;·&nbsp; <?= date('Y') ?> Built By SdesignsAgency</div>
</div>

<!-- ════════════════════════════════════════════════════════
     RIGHT PANEL — Form
════════════════════════════════════════════════════════ -->
<div class="rp" id="rp">

    <!-- Logo mark -->
    <div class="rp-logo">
        <i class="fas fa-coins" style="color:var(--gold);font-size:1rem;"></i>
    </div>

    <h2 class="rp-title">Payroll Access</h2>
    <p class="rp-sub">Sign in with your finance team credentials</p>

    <!-- Error message -->
    <?php if ($error): ?>
    <div class="rp-error" id="rpError">
        <i class="fas fa-exclamation-circle" style="flex-shrink:0;font-size:.95rem;"></i>
        <span><?= htmlspecialchars($error, ENT_QUOTES) ?></span>
    </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" autocomplete="on" class="rp-form" id="loginForm">

        <!-- Email -->
        <div class="rp-field">
            <label class="rp-label" for="email">Email Address</label>
            <div class="rp-input-wrap">
                <input class="rp-input" type="email" id="email" name="email"
                       placeholder="you@candlelightspecialneeds.org"
                       value="<?= $prefillEmail ?>"
                       required autocomplete="email">
                <i class="fas fa-envelope rp-input-icon"></i>
            </div>
        </div>

        <!-- Password -->
        <div class="rp-field">
            <label class="rp-label" for="password">Password</label>
            <div class="rp-input-wrap">
                <input class="rp-input" type="password" id="password" name="password"
                       placeholder="••••••••••"
                       required autocomplete="current-password"
                       style="padding-right:2.75rem;">
                <i class="fas fa-lock rp-input-icon"></i>
                <button type="button" class="rp-eye-btn" id="eyeBtn" aria-label="Toggle password visibility">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="rp-submit">
            <i class="fas fa-arrow-right-to-bracket"></i>
            Sign In to Payroll
        </button>

    </form>

    <!-- Demo credentials -->
    <div class="rp-hint">
        <div class="rp-hint-head">
            <i class="fas fa-key"></i> Demo credentials — click to fill
        </div>
        <?php foreach ([
            ['Payroll Officer', 'payroll@candlelightspecialneeds.org', 'Payroll@123'],
            ['Finance Manager', 'finance@candlelightspecialneeds.org', 'Finance@123'],
            ['Accountant',      'sola@candlelightspecialneeds.org',    'Sola@123456'],
        ] as [$role, $em, $pw]): ?>
        <div class="rp-hint-row"
             role="button"
             tabindex="0"
             onclick="fillCredentials('<?= htmlspecialchars($em, ENT_QUOTES) ?>','<?= htmlspecialchars($pw, ENT_QUOTES) ?>')"
             onkeydown="if(event.key==='Enter'||event.key===' ')fillCredentials('<?= htmlspecialchars($em, ENT_QUOTES) ?>','<?= htmlspecialchars($pw, ENT_QUOTES) ?>')">
            <div>
                <div class="rp-hint-role"><?= htmlspecialchars($role, ENT_QUOTES) ?></div>
                <div class="rp-hint-email"><?= htmlspecialchars($em, ENT_QUOTES) ?></div>
            </div>
            <div class="rp-hint-fill">
                <i class="fas fa-arrow-up-right-from-square" style="font-size:.6rem;"></i> Use
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Back to HR -->
    <a href="../admin/dashboard.php" class="rp-back">
        <i class="fas fa-arrow-left" style="font-size:.75rem;"></i>
        Back to HR Dashboard login
    </a>

</div>

<script>
// ── Password visibility toggle ────────────────────────────
(function () {
    var input   = document.getElementById('password');
    var btn     = document.getElementById('eyeBtn');
    var icon    = document.getElementById('eyeIcon');
    if (!btn) return;
    btn.addEventListener('click', function () {
        var isHidden = input.type === 'password';
        input.type   = isHidden ? 'text' : 'password';
        icon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        input.focus();
    });
})();

// ── Fill credentials from hint ────────────────────────────
function fillCredentials(email, password) {
    var eInput = document.getElementById('email');
    var pInput = document.getElementById('password');
    var pIcon  = document.getElementById('eyeIcon');

    // Reset password field to hidden
    pInput.type    = 'password';
    pIcon.className = 'fas fa-eye';

    // Animate fill
    eInput.value = '';
    pInput.value = '';
    eInput.focus();

    var i = 0;
    var typeEmail = setInterval(function () {
        if (i < email.length) { eInput.value += email[i++]; }
        else {
            clearInterval(typeEmail);
            var j = 0;
            var typePass = setInterval(function () {
                if (j < password.length) { pInput.value += password[j++]; }
                else { clearInterval(typePass); }
            }, 30);
        }
    }, 22);
}

// ── GSAP entrance ─────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    var lp = document.getElementById('lp');
    var rp = document.getElementById('rp');

    if (lp && getComputedStyle(lp).display !== 'none') {
        gsap.from('.lp-brand',    { opacity:0, x:-24, duration:.6, ease:'power3.out', delay:.15 });
        gsap.from('.lp-eyebrow',  { opacity:0, x:-20, duration:.55, ease:'power3.out', delay:.28 });
        gsap.from('.lp-title',    { opacity:0, x:-20, duration:.6,  ease:'power3.out', delay:.36 });
        gsap.from('.lp-desc',     { opacity:0, x:-16, duration:.55, ease:'power2.out', delay:.46 });
        gsap.from('.lp-feat',     { opacity:0, x:-14, stagger:.07, duration:.5, ease:'power2.out', delay:.54 });
    }

    gsap.from('.rp-logo',     { opacity:0, y:16, duration:.5, ease:'power2.out', delay:.1 });
    gsap.from('.rp-title',    { opacity:0, y:14, duration:.5, ease:'power2.out', delay:.18 });
    gsap.from('.rp-sub',      { opacity:0, y:12, duration:.45, ease:'power2.out', delay:.24 });
    gsap.from('.rp-form',     { opacity:0, y:14, duration:.5,  ease:'power2.out', delay:.32 });
    gsap.from('.rp-hint',     { opacity:0, y:12, duration:.45, ease:'power2.out', delay:.44 });
    gsap.from('.rp-back',     { opacity:0, y:10, duration:.4,  ease:'power2.out', delay:.52 });

    // Subtle left-panel glow pulse
    if (lp) {
        gsap.to('.lp-orb-1', { opacity:.55, duration:4, yoyo:true, repeat:-1, ease:'sine.inOut' });
        gsap.to('.lp-orb-2', { opacity:.14, duration:5, yoyo:true, repeat:-1, ease:'sine.inOut', delay:1.5 });
    }
});
</script>
</body>
</html>