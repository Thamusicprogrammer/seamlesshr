<?php
// ============================================================
//  employee/company-organogram.php — Premium Enterprise Organogram
//  Candlelight Foundation HR Platform
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); }
function avatarUrl(?string $p, string $n = ''): string { return 'https://ui-avatars.com/api/?name='.urlencode($n ?: 'User').'&background=1A237E&color=FFA726&bold=true&size=128'; }
function fmDate(string $d, string $f = 'M Y'): string { try { return (new DateTime($d))->format($f); } catch (Exception $ex) { return '—'; } }

$user = [
    'full_name'   => $_SESSION['full_name']  ?? 'Staff Member',
    'role_name'   => $_SESSION['role_name']  ?? 'Employee',
    'avatar'      => $_SESSION['avatar']     ?? null,
    'job_title'   => 'Teaching Assistant',
    'department'  => 'Special Education',
    'employee_no' => 'CLSN-2025-0006',
];

$selectedDept = $_GET['dept'] ?? 'special-education';

$departments = [
    'special-education' => [
        'name'    => 'Special Education',
        'code'    => 'SPECED',
        'color'   => '#E65100',
        'accent'  => '#FFA726',
        'light'   => '#FFF3E0',
        'icon'    => 'graduation-cap',
        'mission' => 'Delivering personalised education and development plans for every child at CLSN.',
        'nodes'   => [
            ['id'=>1,'pid'=>null,'level'=>0,'name'=>'Amaka Okonkwo','role'=>'Head of Special Education','badge'=>'Dept Head',  'you'=>false,'hire'=>'2023-01-15','email'=>'a.okonkwo@candlelightspecialneeds.org','phone'=>'+234 801 234 5678','location'=>'Main Campus'],
            ['id'=>2,'pid'=>1,  'level'=>1,'name'=>'Fatima Kabiru', 'role'=>'Teaching Assistant',       'badge'=>'Classroom', 'you'=>true, 'hire'=>'2024-04-14','email'=>'f.kabiru@candlelightspecialneeds.org',  'phone'=>'+234 802 345 6789','location'=>'Room 4B'],
            ['id'=>3,'pid'=>1,  'level'=>1,'name'=>'Ngozi Adeleke', 'role'=>'Classroom Assistant',      'badge'=>'Classroom', 'you'=>false,'hire'=>'2024-04-01','email'=>'n.adeleke@candlelightspecialneeds.org', 'phone'=>'+234 803 456 7890','location'=>'Room 4B'],
            ['id'=>4,'pid'=>1,  'level'=>1,'name'=>'James Taiwo',   'role'=>'Special Needs Educator',   'badge'=>'Classroom', 'you'=>false,'hire'=>'2021-05-20','email'=>'j.taiwo@candlelightspecialneeds.org',   'phone'=>'+234 804 567 8901','location'=>'Room 3A'],
            ['id'=>5,'pid'=>1,  'level'=>1,'name'=>'Tunde Bello',   'role'=>'Therapy Liaison Officer',  'badge'=>'Liaison',   'you'=>false,'hire'=>'2023-08-10','email'=>'t.bello@candlelightspecialneeds.org',   'phone'=>'+234 805 678 9012','location'=>'Therapy Wing'],
            ['id'=>6,'pid'=>1,  'level'=>1,'name'=>'Yemi Adeyemi',  'role'=>'Programme Coordinator',    'badge'=>'Liaison',   'you'=>false,'hire'=>'2022-03-01','email'=>'y.adeyemi@candlelightspecialneeds.org', 'phone'=>'+234 806 789 0123','location'=>'Admin Block'],
        ],
    ],
    'administration' => [
        'name'=>'Administration','code'=>'ADMIN','color'=>'#1565C0','accent'=>'#42A5F5','light'=>'#E3F2FD','icon'=>'briefcase',
        'mission'=>'Coordinating office operations and administrative support across CLSN.',
        'nodes'=>[
            ['id'=>1,'pid'=>null,'level'=>0,'name'=>'Chioma Ibe',  'role'=>'Senior Office Manager', 'badge'=>'Dept Head',  'you'=>false,'hire'=>'2020-06-01','email'=>'c.ibe@candlelightspecialneeds.org',    'phone'=>'+234 807 890 1234','location'=>'Admin Block'],
            ['id'=>2,'pid'=>1,  'level'=>1,'name'=>'Emeka Obi',   'role'=>'Administrative Officer','badge'=>'Operations','you'=>false,'hire'=>'2022-01-10','email'=>'e.obi@candlelightspecialneeds.org',    'phone'=>'+234 808 901 2345','location'=>'Admin Block'],
            ['id'=>3,'pid'=>1,  'level'=>1,'name'=>'Kemi Alabi',  'role'=>'Receptionist',          'badge'=>'Operations','you'=>false,'hire'=>'2023-03-15','email'=>'k.alabi@candlelightspecialneeds.org',  'phone'=>'+234 809 012 3456','location'=>'Reception'],
            ['id'=>4,'pid'=>1,  'level'=>1,'name'=>'Bola Adedayo','role'=>'Procurement Officer',   'badge'=>'Operations','you'=>false,'hire'=>'2021-09-01','email'=>'b.adedayo@candlelightspecialneeds.org','phone'=>'+234 810 123 4567','location'=>'Admin Block'],
        ],
    ],
    'finance' => [
        'name'=>'Finance','code'=>'FIN','color'=>'#1B5E20','accent'=>'#66BB6A','light'=>'#E8F5E9','icon'=>'coins',
        'mission'=>'Ensuring financial sustainability through accurate payroll and compliance reporting.',
        'nodes'=>[
            ['id'=>1,'pid'=>null,'level'=>0,'name'=>'David Adeleke','role'=>'Finance Manager',  'badge'=>'Dept Head','you'=>false,'hire'=>'2019-11-01','email'=>'d.adeleke@candlelightspecialneeds.org','phone'=>'+234 811 234 5678','location'=>'Finance Office'],
            ['id'=>2,'pid'=>1,  'level'=>1,'name'=>'Sola Ojo',     'role'=>'Accountant',       'badge'=>'Finance',  'you'=>false,'hire'=>'2021-02-01','email'=>'s.ojo@candlelightspecialneeds.org',    'phone'=>'+234 812 345 6789','location'=>'Finance Office'],
            ['id'=>3,'pid'=>1,  'level'=>1,'name'=>'Miriam Dike',  'role'=>'Payroll Officer',  'badge'=>'Finance',  'you'=>false,'hire'=>'2022-07-01','email'=>'m.dike@candlelightspecialneeds.org',   'phone'=>'+234 813 456 7890','location'=>'Finance Office'],
            ['id'=>4,'pid'=>1,  'level'=>1,'name'=>'Chidi Nwosu',  'role'=>'Finance Assistant','badge'=>'Finance',  'you'=>false,'hire'=>'2023-10-01','email'=>'c.nwosu@candlelightspecialneeds.org',  'phone'=>'+234 814 567 8901','location'=>'Finance Office'],
        ],
    ],
    'therapy' => [
        'name'=>'Therapy Services','code'=>'THER','color'=>'#880E4F','accent'=>'#F48FB1','light'=>'#FCE4EC','icon'=>'hands-helping',
        'mission'=>"Providing speech, occupational and physiotherapy to support children's development.",
        'nodes'=>[
            ['id'=>1,'pid'=>null,'level'=>0,'name'=>'Bayo Nwosu',  'role'=>'Head of Therapy',          'badge'=>'Dept Head','you'=>false,'hire'=>'2020-03-01','email'=>'b.nwosu@candlelightspecialneeds.org',  'phone'=>'+234 815 678 9012','location'=>'Therapy Wing'],
            ['id'=>2,'pid'=>1,  'level'=>1,'name'=>'Ada Okonkwo', 'role'=>'Lead Speech Therapist',    'badge'=>'Speech',   'you'=>false,'hire'=>'2021-01-01','email'=>'ada.o@candlelightspecialneeds.org',    'phone'=>'+234 816 789 0123','location'=>'Therapy Wing'],
            ['id'=>3,'pid'=>1,  'level'=>1,'name'=>'Dami Owolabi','role'=>'Occupational Therapist',   'badge'=>'OT',       'you'=>false,'hire'=>'2020-09-01','email'=>'d.owolabi@candlelightspecialneeds.org','phone'=>'+234 817 890 1234','location'=>'Therapy Wing'],
            ['id'=>4,'pid'=>2,  'level'=>2,'name'=>'Uche Eze',    'role'=>'Speech Therapy Assistant', 'badge'=>'Speech',   'you'=>false,'hire'=>'2022-05-01','email'=>'u.eze@candlelightspecialneeds.org',    'phone'=>'+234 817 890 1234','location'=>'Therapy Wing'],
            ['id'=>5,'pid'=>3,  'level'=>2,'name'=>'Tosin Leke',  'role'=>'OT Assistant',             'badge'=>'OT',       'you'=>false,'hire'=>'2023-04-01','email'=>'t.leke@candlelightspecialneeds.org',   'phone'=>'+234 819 012 3456','location'=>'Therapy Wing'],
        ],
    ],
    'hr' => [
        'name'=>'Human Resources','code'=>'HR','color'=>'#4A148C','accent'=>'#CE93D8','light'=>'#F3E5F5','icon'=>'user-friends',
        'mission'=>'Attracting, developing and retaining talent while ensuring a fair, compliant workplace.',
        'nodes'=>[
            ['id'=>1,'pid'=>null,'level'=>0,'name'=>'Ifeoma Okeke','role'=>'HR Manager',            'badge'=>'Dept Head','you'=>false,'hire'=>'2019-06-01','email'=>'i.okeke@candlelightspecialneeds.org','phone'=>'+234 820 123 4567','location'=>'Admin Block'],
            ['id'=>2,'pid'=>1,  'level'=>1,'name'=>'Ngozi Eze',   'role'=>'HR Officer',             'badge'=>'HR',      'you'=>false,'hire'=>'2021-08-01','email'=>'n.eze@candlelightspecialneeds.org',  'phone'=>'+234 821 234 5678','location'=>'HR Office'],
            ['id'=>3,'pid'=>1,  'level'=>1,'name'=>'Femi Adisa',  'role'=>'Recruitment Coordinator','badge'=>'HR',      'you'=>false,'hire'=>'2022-11-01','email'=>'f.adisa@candlelightspecialneeds.org','phone'=>'+234 822 345 6789','location'=>'HR Office'],
        ],
    ],
];

$dept        = $departments[$selectedDept] ?? $departments['special-education'];
$nodes       = $dept['nodes'];
$totalMembers= count($nodes);
$levels      = count(array_unique(array_column($nodes, 'level')));
$leadNode    = array_values(array_filter($nodes, fn($n) => $n['pid'] === null))[0] ?? $nodes[0];
$youNode     = array_values(array_filter($nodes, fn($n) => $n['you'])) [0] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Organogram — <?= e($dept['name']) ?> — CLSN HR</title>

<!-- Fonts: Syne (enterprise headers) + Outfit (clean body) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@panzoom/panzoom@4.5.1/dist/panzoom.min.js"></script>

<style>
/* ═══ TOKENS ═══════════════════════════════════════════════ */
:root {
  --dc:      <?= $dept['color'] ?>;
  --da:      <?= $dept['accent'] ?>;
  --dl:      <?= $dept['light'] ?>;
  --navy:    #07112E;
  --navy2:   #1A237E;
  --gold:    #FFA726;
  --surface: #ECEEF7;
  --white:   #FFFFFF;
  --border:  rgba(0,0,0,.07);
  --expo:    cubic-bezier(0.16, 1, 0.3, 1);
  --silk:    cubic-bezier(0.25, 0.46, 0.45, 0.94);
  --ff:      'Syne', sans-serif;
  --fb:      'Outfit', sans-serif;
  --fm:      'DM Mono', monospace;
  --sidebar: 240px;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { font-family: var(--fb); background: var(--surface); color: #1F2937; overflow-x: hidden; }
::-webkit-scrollbar { width: 4px; height: 4px; }
::-webkit-scrollbar-thumb { background: #C5CAE9; border-radius: 2px; }

/* ═══ SIDEBAR ══════════════════════════════════════════════ */
.sidebar {
  width: var(--sidebar); min-height: 100vh;
  background: var(--navy);
  position: fixed; top: 0; left: 0;
  display: flex; flex-direction: column;
  z-index: 50;
  box-shadow: 6px 0 40px rgba(7,17,46,.22);
  transition: transform .35s var(--expo);
}
.main-content { margin-left: var(--sidebar); min-height: 100vh; }

.nav-section-label {
  font-family: var(--fm); font-size: 9px; font-weight: 500;
  letter-spacing: .18em; text-transform: uppercase;
  color: rgba(255,255,255,.25); padding: .875rem 1.25rem .3rem;
}
.nav-item {
  display: flex; align-items: center; gap: .75rem;
  padding: .6rem 1.25rem; color: rgba(255,255,255,.5);
  font-size: .82rem; font-weight: 500; text-decoration: none;
  border-left: 2px solid transparent; transition: all .2s;
}
.nav-item:hover { color: #fff; background: rgba(255,255,255,.05); border-left-color: rgba(255,167,38,.5); }
.nav-item.active { color: var(--gold); background: rgba(255,167,38,.08); border-left-color: var(--gold); font-weight: 600; }
.nav-icon { width: 16px; text-align: center; font-size: .82rem; flex-shrink: 0; }
.nav-sub { padding-left: 2.5rem !important; font-size: .76rem !important; color: rgba(255,255,255,.4) !important; }
.nav-sub.active { color: var(--gold) !important; }

/* ═══ TOPBAR ════════════════════════════════════════════════ */
.topbar {
  height: 56px; background: var(--white);
  border-bottom: 1px solid var(--border);
  padding: 0 1.5rem;
  display: flex; align-items: center; justify-content: space-between;
  position: sticky; top: 0; z-index: 40;
  box-shadow: 0 1px 12px rgba(0,0,0,.05);
}
.crumb { display: flex; align-items: center; gap: .4rem; font-size: .8rem; }
.crumb a { color: #9CA3AF; text-decoration: none; transition: color .2s; }
.crumb a:hover { color: var(--navy2); }
.crumb .sep { color: #D1D5DB; font-size: .6rem; }
.crumb .cur { color: #111827; font-weight: 600; font-family: var(--ff); }

/* ═══ DEPT PILLS ════════════════════════════════════════════ */
.dp {
  display: inline-flex; align-items: center; gap: .45rem;
  padding: .4rem 1rem; border-radius: 100px;
  font-size: .74rem; font-weight: 600; font-family: var(--ff);
  border: 1.5px solid var(--border); cursor: pointer;
  text-decoration: none; color: #6B7280; background: var(--white);
  transition: all .22s var(--expo); white-space: nowrap;
  letter-spacing: .01em;
}
.dp:hover { border-color: var(--navy2); color: var(--navy2); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(26,35,126,.1); }
.dp.on { color: #fff !important; border-color: transparent !important; }
.dp i { font-size: .6rem; opacity: .75; }

/* ═══ STAT CHIPS ════════════════════════════════════════════ */
.sc {
  display: flex; align-items: center; gap: .5rem;
  padding: .35rem .875rem .35rem .5rem;
  background: var(--white); border-radius: 100px;
  border: 1px solid var(--border);
  box-shadow: 0 1px 4px rgba(0,0,0,.04);
  opacity: 0; transform: translateY(8px); will-change: opacity, transform;
}
.sc-icon { width: 26px; height: 26px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: .65rem; flex-shrink: 0; }
.sc-num { font-family: var(--ff); font-weight: 700; font-size: .9rem; color: #111; }
.sc-lbl { font-size: .65rem; color: #9CA3AF; font-weight: 500; }

/* ═══ DEPT BANNER ═══════════════════════════════════════════ */
.dept-banner {
  border-radius: 20px; padding: 1.5rem 1.75rem;
  position: relative; overflow: hidden;
  opacity: 0; transform: translateY(14px); will-change: opacity, transform;
}
.dept-banner::before {
  content: '';
  position: absolute; inset: 0;
  background-image: radial-gradient(circle, rgba(255,255,255,.1) 1px, transparent 1px);
  background-size: 22px 22px;
}
.dept-banner::after {
  content: '';
  position: absolute; top: -60px; right: -60px;
  width: 200px; height: 200px; border-radius: 50%;
  background: rgba(255,255,255,.08); pointer-events: none;
}

/* ═══ CHART VIEWPORT ════════════════════════════════════════ */
.chart-vp {
  width: 100%; height: 560px;
  border-radius: 20px; overflow: hidden;
  position: relative; cursor: grab;
  background:
    radial-gradient(ellipse 55% 55% at 15% 20%, rgba(26,35,126,.055) 0%, transparent 65%),
    radial-gradient(ellipse 45% 45% at 85% 80%, rgba(255,167,38,.04) 0%, transparent 65%),
    #F2F4FB;
  border: 1px solid rgba(26,35,126,.08);
  box-shadow: inset 0 2px 12px rgba(0,0,0,.03);
  opacity: 0; transform: translateY(14px); will-change: opacity, transform;
}
.chart-vp:active { cursor: grabbing; }

/* Fine dot grid */
.chart-vp::before {
  content: ''; position: absolute; inset: 0; z-index: 1; pointer-events: none;
  background-image: radial-gradient(circle, rgba(26,35,126,.08) 1px, transparent 1px);
  background-size: 30px 30px;
}

/* Vignette edges */
.chart-vp::after {
  content: ''; position: absolute; inset: 0; z-index: 2; pointer-events: none;
  background:
    linear-gradient(to right,  rgba(242,244,251,.9) 0px, transparent 56px),
    linear-gradient(to left,   rgba(242,244,251,.9) 0px, transparent 56px),
    linear-gradient(to bottom, rgba(242,244,251,.8) 0px, transparent 48px),
    linear-gradient(to top,    rgba(242,244,251,.8) 0px, transparent 48px);
}

#orgCanvas { display: inline-block; padding: 60px 90px 90px; position: relative; z-index: 3; }

/* ═══ NODE CARDS ════════════════════════════════════════════ */
.onode {
  position: absolute;
  width: 210px;
  background: var(--white);
  border-radius: 18px;
  border: 1.5px solid rgba(0,0,0,.08);
  padding: 1rem 1.1rem;
  cursor: pointer;
  box-shadow: 0 2px 16px rgba(0,0,0,.06), 0 1px 4px rgba(0,0,0,.04);
  transition: border-color .25s, box-shadow .3s var(--expo), transform .3s var(--expo);
  user-select: none;
  opacity: 0; transform: translateY(18px) scale(.97);
  will-change: opacity, transform;
  /* Left accent bar */
  overflow: hidden;
}
.onode::before {
  content: '';
  position: absolute; left: 0; top: 0; bottom: 0; width: 0;
  background: var(--dc);
  transition: width .3s var(--expo);
}
.onode:hover::before { width: 3px; }
.onode:hover {
  transform: translateY(-6px) scale(1.025) !important;
  box-shadow: 0 20px 56px rgba(0,0,0,.13), 0 4px 16px rgba(0,0,0,.07);
  border-color: var(--dc);
  z-index: 20;
}
.onode.is-lead {
  width: 240px;
  border-color: var(--dc);
  background: linear-gradient(148deg, #fff 55%, var(--dl));
  box-shadow: 0 6px 32px rgba(0,0,0,.1), 0 0 0 4px var(--dl);
}
.onode.is-lead::before { width: 3px; }
.onode.is-you {
  border-color: #2E7D32;
  background: linear-gradient(148deg, #fff 65%, #E8F5E9);
}
.onode.is-you::before { background: #2E7D32; width: 3px; }
.onode.is-selected {
  border-color: var(--navy2) !important;
  box-shadow: 0 0 0 4px rgba(57,73,171,.1), 0 20px 56px rgba(0,0,0,.14) !important;
}

.node-av {
  width: 42px; height: 42px; border-radius: 12px;
  object-fit: cover; flex-shrink: 0;
  border: 2px solid rgba(0,0,0,.08);
  transition: transform .25s;
}
.onode:hover .node-av { transform: scale(1.05); }
.onode.is-lead .node-av { width: 48px; height: 48px; border-radius: 14px; }

.node-name { font-family: var(--ff); font-weight: 700; font-size: .84rem; color: #0D0D0D; line-height: 1.2; }
.onode.is-lead .node-name { font-size: .925rem; }
.node-role { font-family: var(--fb); font-size: .7rem; color: #64748B; line-height: 1.4; margin-top: .15rem; }
.node-chip {
  display: inline-flex; align-items: center; gap: .28rem;
  font-family: var(--ff); font-size: .58rem; font-weight: 700;
  letter-spacing: .08em; text-transform: uppercase;
  padding: .22rem .6rem; border-radius: 100px; margin-top: .4rem;
}
.chip-lead { background: var(--dl); color: var(--dc); }
.chip-you  { background: #E8F5E9; color: #1B5E20; }
.chip-mem  { background: #F1F3FA; color: #4B5563; }

/* Status pulse dot */
.sdot {
  position: absolute; top: 10px; right: 10px;
  width: 8px; height: 8px; border-radius: 50%;
  border: 2px solid #fff;
  box-shadow: 0 0 0 2px rgba(0,0,0,.06);
}
.s-on  { background: #43A047; box-shadow: 0 0 0 2px rgba(67,160,71,.2); }
.s-off { background: #9CA3AF; }

/* Hover action row */
.node-acts {
  margin-top: .75rem; padding-top: .625rem;
  border-top: 1px solid rgba(0,0,0,.06);
  display: flex; gap: .4rem;
  opacity: 0; transform: translateY(4px);
  transition: opacity .2s, transform .25s var(--expo);
  pointer-events: none;
}
.onode:hover .node-acts { opacity: 1; transform: translateY(0); pointer-events: all; }
.nact {
  flex: 1; display: flex; align-items: center; justify-content: center; gap: .35rem;
  padding: .35rem; background: #F5F6FA; border-radius: 9px;
  font-family: var(--ff); font-size: .67rem; font-weight: 600;
  color: #374151; text-decoration: none; border: none; cursor: pointer;
  transition: all .2s;
}
.nact:hover { background: var(--dl); color: var(--dc); }

/* ═══ ZOOM CONTROLS ═════════════════════════════════════════ */
.ztool {
  width: 36px; height: 36px; border-radius: 10px;
  background: rgba(255,255,255,.96); border: 1px solid rgba(0,0,0,.09);
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; font-size: .85rem; color: #374151;
  box-shadow: 0 2px 8px rgba(0,0,0,.07);
  backdrop-filter: blur(8px);
  transition: all .2s;
}
.ztool:hover { background: var(--navy2); color: var(--gold); border-color: var(--navy2); transform: scale(1.06); }

/* ═══ MINI LEGEND ════════════════════════════════════════════ */
.mini-leg {
  position: absolute; bottom: 1rem; right: 1rem; z-index: 15;
  background: rgba(255,255,255,.92); backdrop-filter: blur(12px);
  border-radius: 14px; padding: .75rem 1rem;
  border: 1px solid rgba(0,0,0,.07);
  box-shadow: 0 4px 16px rgba(0,0,0,.08);
  display: flex; flex-direction: column; gap: .4rem;
}
.leg-row { display: flex; align-items: center; gap: .5rem; font-size: .72rem; font-weight: 500; color: #6B7280; font-family: var(--fb); }
.leg-dot { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }

/* ═══ DETAIL DRAWER (slide-in from right within chart) ══════ */
.detail-drawer {
  position: absolute; top: 12px; right: 12px; bottom: 12px;
  width: 260px; z-index: 30;
  background: var(--white);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(0,0,0,.18);
  border: 1px solid rgba(0,0,0,.07);
  display: flex; flex-direction: column;
  overflow: hidden;
  transform: translateX(290px) scale(.96);
  opacity: 0;
  transition: transform .4s var(--expo), opacity .3s;
  pointer-events: none;
}
.detail-drawer.open {
  transform: translateX(0) scale(1);
  opacity: 1;
  pointer-events: all;
}
.dd-head {
  padding: 1.1rem 1.1rem .875rem;
  flex-shrink: 0; position: relative; overflow: hidden;
}
.dd-head::after {
  content: '';
  position: absolute; top: -30px; right: -30px;
  width: 110px; height: 110px; border-radius: 50%;
  background: rgba(255,255,255,.1); pointer-events: none;
}
.dd-body { flex: 1; overflow-y: auto; padding: .75rem 1.1rem; }
.dd-row { padding: .45rem 0; border-bottom: 1px solid #F8F8FA; }
.dd-row:last-child { border-bottom: none; }
.dd-lbl {
  font-family: var(--ff); font-size: .6rem; font-weight: 700;
  letter-spacing: .1em; text-transform: uppercase; color: #B0BEC5;
  margin-bottom: .1rem;
}
.dd-val { font-size: .82rem; color: #1F2937; font-weight: 500; line-height: 1.4; }

/* ═══ DIRECTORY TABLE ═══════════════════════════════════════ */
.dir-card {
  background: var(--white); border-radius: 20px;
  border: 1px solid var(--border);
  box-shadow: 0 2px 12px rgba(0,0,0,.05);
  overflow: hidden;
  opacity: 0; transform: translateY(14px); will-change: opacity, transform;
}
.dir-row {
  display: flex; align-items: center; gap: 1rem;
  padding: .75rem 1.25rem;
  border-bottom: 1px solid #F5F6FB;
  transition: background .15s;
}
.dir-row:last-child { border-bottom: none; }
.dir-row:hover { background: #F8F9FF; }
.dir-row.you-row { background: rgba(67,160,71,.04); }
.connector-line {
  width: 14px; height: 14px;
  border-left: 2px solid #DDE0F0;
  border-bottom: 2px solid #DDE0F0;
  border-radius: 0 0 0 6px;
  flex-shrink: 0;
  margin-right: -.25rem;
  margin-top: -14px;
  align-self: flex-end;
}

/* ═══ RESPONSIVE ════════════════════════════════════════════ */
@media (max-width: 1024px) {
  .sidebar { transform: translateX(-240px); }
  .sidebar.open { transform: translateX(0); }
  .main-content { margin-left: 0; }
}
@media (max-width: 768px) {
  .chart-vp { height: 440px; }
  .detail-drawer { width: 220px; }
  .sc-lbl { display: none; }
}
@media (max-width: 480px) {
  .detail-drawer { display: none; }
}
</style>
</head>

<body x-data="{
  sidebarOpen: false,
  node: null,
  panel: false,
  pick(n) { this.node = n; this.panel = true; },
  close() { this.panel = false; setTimeout(() => this.node = null, 400); }
}" @keydown.escape.window="close()">

<!-- Mobile overlay -->
<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- ══════════ SIDEBAR ══════════ -->
<aside class="sidebar" :class="{'open': sidebarOpen}">
  <div style="padding:1.25rem 1.25rem .875rem;border-bottom:1px solid rgba(255,255,255,.07);">
    <div style="display:flex;align-items:center;gap:.75rem;">
      <div style="width:36px;height:36px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#FFA726,#FB8C00);flex-shrink:0;">
        <i class="fas fa-users-cog" style="color:#fff;font-size:.82rem;"></i>
      </div>
      <div>
        <div style="font-family:var(--ff);color:#fff;font-weight:700;font-size:.9rem;letter-spacing:.01em;">CLSN HR</div>
        <div style="font-family:var(--fm);font-size:.58rem;color:rgba(255,255,255,.3);letter-spacing:.12em;text-transform:uppercase;">Employee Portal</div>
      </div>
    </div>
  </div>
  <div style="padding:.875rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.07);">
    <div style="display:flex;align-items:center;gap:.75rem;">
      <img src="<?= e(avatarUrl($user['avatar'], $user['full_name'])) ?>"
           style="width:38px;height:38px;border-radius:12px;object-fit:cover;border:2px solid rgba(255,167,38,.4);flex-shrink:0;">
      <div style="min-width:0;">
        <div style="color:#fff;font-size:.82rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($user['full_name']) ?></div>
        <div style="font-size:.65rem;color:rgba(255,255,255,.4);"><?= e($user['job_title']) ?></div>
        <div style="font-family:var(--fm);font-size:.6rem;color:rgba(255,167,38,.6);"><?= e($user['employee_no']) ?></div>
      </div>
    </div>
  </div>
  <nav style="flex:1;padding:.625rem 0;overflow-y:auto;">
    <div class="nav-section-label">My Portal</div>
    <a href="index.php"               class="nav-item"><i class="fas fa-th-large nav-icon"></i> Overview</a>
    <a href="index.php?tab=payslips"  class="nav-item"><i class="fas fa-file-invoice nav-icon"></i> Payslips</a>
    <a href="index.php?tab=leave"     class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
    <a href="index.php?tab=attendance"class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
    <div class="nav-section-label">Performance</div>
    <a href="performance.php"             class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
    <a href="performance-objectives.php"  class="nav-item nav-sub"><i class="fas fa-bullseye nav-icon" style="font-size:.68rem;"></i> Objectives</a>
    <a href="performance-appraisal.php"   class="nav-item nav-sub"><i class="fas fa-clipboard-check nav-icon" style="font-size:.68rem;"></i> Self-Appraisal</a>
    <a href="performance-reviews.php"     class="nav-item nav-sub"><i class="fas fa-star nav-icon" style="font-size:.68rem;"></i> Reviews</a>
    <a href="performance-evaluations.php" class="nav-item nav-sub"><i class="fas fa-comments nav-icon" style="font-size:.68rem;"></i> Evaluations</a>
    <a href="performance-achievements.php"class="nav-item nav-sub"><i class="fas fa-trophy nav-icon" style="font-size:.68rem;"></i> Achievements</a>
    <a href="performance-pip.php"         class="nav-item nav-sub"><i class="fas fa-road nav-icon" style="font-size:.68rem;"></i> Improvement Plan</a>
    <div class="nav-section-label">Company</div>
    <a href="company-documents.php"  class="nav-item"><i class="fas fa-folder-open nav-icon"></i> Documents</a>
    <a href="company-organogram.php" class="nav-item active nav-sub"><i class="fas fa-sitemap nav-icon" style="font-size:.68rem;"></i> Organogram</a>
    <div class="nav-section-label">Account</div>
    <a href="index.php?tab=profile"      class="nav-item"><i class="fas fa-user nav-icon"></i> My Profile</a>
    <a href="index.php?tab=notifications"class="nav-item"><i class="fas fa-bell nav-icon"></i> Notifications</a>
  </nav>
  <div style="padding:.875rem 1.25rem;border-top:1px solid rgba(255,255,255,.07);">
    <a href="../auth/logout.php" class="nav-item" style="border:none;padding-left:0;color:rgba(255,255,255,.35);">
      <i class="fas fa-right-from-bracket nav-icon"></i> Sign Out
    </a>
  </div>
</aside>

<!-- ══════════ MAIN ══════════ -->
<div class="main-content">

  <!-- Topbar -->
  <header class="topbar">
    <div style="display:flex;align-items:center;gap:.875rem;">
      <button @click="sidebarOpen=!sidebarOpen"
              style="background:none;border:none;cursor:pointer;color:#9CA3AF;font-size:1.1rem;padding:.25rem;"
              class="lg:hidden">
        <i class="fas fa-bars"></i>
      </button>
      <nav class="crumb">
        <a href="index.php">Portal</a>
        <span class="sep"><i class="fas fa-chevron-right"></i></span>
        <a href="company-documents.php">Company</a>
        <span class="sep"><i class="fas fa-chevron-right"></i></span>
        <span class="cur">Organogram</span>
      </nav>
    </div>
    <div style="display:flex;align-items:center;gap:1rem;">
      <!-- Stat chips -->
      <div style="display:flex;gap:.5rem;" id="statChips">
        <?php
        $chips = [
          [$totalMembers, 'Members', 'users',        $dept['color'], $dept['light']],
          [$levels,       'Levels',  'layer-group',  '#1A237E',      '#E8EAF6'     ],
        ];
        foreach($chips as [$num,$lbl,$icon,$col,$bg]): ?>
        <div class="sc">
          <div class="sc-icon" style="background:<?= $bg ?>;"><i class="fas fa-<?= $icon ?>" style="color:<?= $col ?>;"></i></div>
          <div class="sc-num"><?= $num ?></div>
          <div class="sc-lbl"><?= $lbl ?></div>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="font-family:var(--fm);font-size:.65rem;color:#9CA3AF;display:none;" class="sm:block">
        Drag · Scroll to zoom
      </div>
    </div>
  </header>

  <div style="padding:1.25rem 1.25rem 2rem;display:flex;flex-direction:column;gap:1rem;">

    <!-- ── Dept banner ── -->
    <div class="dept-banner" id="deptBanner"
         style="background:linear-gradient(135deg,<?= $dept['color'] ?>f0,<?= $dept['color'] ?>99);">
      <div style="position:relative;z-index:1;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1.25rem;">
        <div style="display:flex;align-items:center;gap:1rem;">
          <div style="width:52px;height:52px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:rgba(255,255,255,.18);backdrop-filter:blur(10px);">
            <i class="fas fa-<?= $dept['icon'] ?>" style="color:#fff;font-size:1.3rem;"></i>
          </div>
          <div>
            <div style="font-family:var(--fm);font-size:.62rem;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,.6);margin-bottom:.25rem;"><?= e($dept['code']) ?> · ORGANOGRAM</div>
            <h1 style="font-family:var(--ff);color:#fff;font-weight:800;font-size:1.5rem;line-height:1;letter-spacing:-.01em;"><?= e($dept['name']) ?></h1>
            <p style="font-size:.78rem;color:rgba(255,255,255,.65);margin-top:.35rem;max-width:420px;line-height:1.6;"><?= e($dept['mission']) ?></p>
          </div>
        </div>
        <div style="display:flex;gap:2rem;flex-shrink:0;">
          <div style="text-align:center;">
            <div style="font-family:var(--ff);font-weight:800;font-size:2.25rem;color:#fff;line-height:1;"><?= $totalMembers ?></div>
            <div style="font-size:.68rem;color:rgba(255,255,255,.5);margin-top:.2rem;font-weight:500;letter-spacing:.05em;text-transform:uppercase;">Staff</div>
          </div>
          <div style="text-align:center;">
            <div style="font-family:var(--ff);font-weight:800;font-size:2.25rem;color:#fff;line-height:1;"><?= $levels ?></div>
            <div style="font-size:.68rem;color:rgba(255,255,255,.5);margin-top:.2rem;font-weight:500;letter-spacing:.05em;text-transform:uppercase;">Levels</div>
          </div>
          <?php if($youNode): ?>
          <div style="text-align:center;">
            <div style="width:42px;height:42px;border-radius:12px;background:rgba(255,255,255,.18);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center;margin:0 auto .2rem;">
              <i class="fas fa-check-circle" style="color:#fff;font-size:1rem;"></i>
            </div>
            <div style="font-size:.62rem;color:rgba(255,255,255,.6);font-weight:600;white-space:nowrap;">You're here</div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- ── Dept switcher row ── -->
    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.5rem;" id="deptRow">
      <span style="font-family:var(--fm);font-size:.68rem;color:#9CA3AF;letter-spacing:.1em;text-transform:uppercase;flex-shrink:0;">DEPT</span>
      <?php foreach($departments as $slug => $dd): ?>
      <a href="?dept=<?= $slug ?>" class="dp <?= $slug === $selectedDept ? 'on' : '' ?>"
         style="<?= $slug === $selectedDept ? 'background:linear-gradient(135deg,'.$dd['color'].','.$dd['color'].'bb);' : '' ?>">
        <i class="fas fa-<?= $dd['icon'] ?>"></i>
        <?= e($dd['name']) ?>
        <span style="font-family:var(--fm);font-size:.6rem;opacity:.5;">(<?= count($dd['nodes']) ?>)</span>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- ── Chart viewport ── -->
    <div class="chart-vp" id="vp">

      <!-- Panzoom target -->
      <div id="orgCanvas">
        <svg id="cSvg" style="position:absolute;top:0;left:0;width:100%;height:100%;overflow:visible;pointer-events:none;"></svg>
      </div>

      <!-- Zoom controls -->
      <div style="position:absolute;bottom:1rem;left:1rem;z-index:15;display:flex;gap:.35rem;">
        <button class="ztool" id="zIn"  title="Zoom in" ><i class="fas fa-plus"></i></button>
        <button class="ztool" id="zOut" title="Zoom out"><i class="fas fa-minus"></i></button>
        <button class="ztool" id="zFit" title="Fit"     ><i class="fas fa-compress-arrows-alt"></i></button>
      </div>

      <!-- Mini legend -->
      <div class="mini-leg">
        <div class="leg-row"><div class="leg-dot" style="background:<?= $dept['color'] ?>;"></div>Dept Head</div>
        <div class="leg-row"><div class="leg-dot" style="background:#2E7D32;"></div>You</div>
        <div class="leg-row"><div class="leg-dot" style="background:#DDE0EE;border:1px solid #C5CAE9;"></div>Staff</div>
      </div>

      <!-- Detail drawer -->
      <div class="detail-drawer" :class="{'open': panel}" @click.stop id="detailDrawer">
        <template x-if="node">
          <div style="display:contents;">
            <!-- Head -->
            <div class="dd-head" style="background:linear-gradient(148deg,<?= $dept['color'] ?>,<?= $dept['color'] ?>99);">
              <div style="display:flex;align-items:flex-start;justify-content:space-between;position:relative;z-index:1;">
                <div style="display:flex;align-items:center;gap:.75rem;min-width:0;">
                  <img :src="`https://ui-avatars.com/api/?name=${encodeURIComponent(node.name)}&background=1A237E&color=FFA726&bold=true&size=128`"
                       style="width:46px;height:46px;border-radius:13px;border:2px solid rgba(255,255,255,.3);flex-shrink:0;object-fit:cover;">
                  <div style="min-width:0;">
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:.875rem;color:#fff;line-height:1.2;" x-text="node.name"></div>
                    <div style="font-size:.7rem;color:rgba(255,255,255,.65);margin-top:.15rem;line-height:1.35;" x-text="node.role"></div>
                    <div x-show="node.you"
                         style="display:inline-flex;align-items:center;gap:.3rem;font-size:.58rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:.2rem .55rem;border-radius:100px;background:#E8F5E9;color:#1B5E20;margin-top:.3rem;font-family:'Syne',sans-serif;">
                      <i class="fas fa-check-circle" style="font-size:.5rem;"></i>You
                    </div>
                  </div>
                </div>
                <button @click="close()"
                        style="width:28px;height:28px;border-radius:9px;background:rgba(255,255,255,.15);border:none;cursor:pointer;color:rgba(255,255,255,.7);font-size:.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .2s;"
                        onmouseover="this.style.background='rgba(255,255,255,.25)'"
                        onmouseout="this.style.background='rgba(255,255,255,.15)'">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>

            <!-- Body -->
            <div class="dd-body">
              <!-- Quick actions -->
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;margin-bottom:.875rem;">
                <a :href="`mailto:${node.email}`"
                   style="display:flex;align-items:center;justify-content:center;gap:.4rem;padding:.55rem;background:<?= $dept['light'] ?>;border-radius:10px;font-size:.72rem;font-weight:600;font-family:'Syne',sans-serif;text-decoration:none;transition:all .2s;"
                   :style="`color:<?= $dept['color'] ?>;`"
                   onmouseover="this.style.background='<?= $dept['color'] ?>';this.style.color='#fff'"
                   onmouseout="this.style.background='<?= $dept['light'] ?>';this.style.color='<?= $dept['color'] ?>'">
                  <i class="fas fa-envelope" style="font-size:.65rem;"></i>Email
                </a>
                <a :href="`tel:${node.phone}`"
                   style="display:flex;align-items:center;justify-content:center;gap:.4rem;padding:.55rem;background:#E8F5E9;color:#1B5E20;border-radius:10px;font-size:.72rem;font-weight:600;font-family:'Syne',sans-serif;text-decoration:none;transition:all .2s;"
                   onmouseover="this.style.background='#1B5E20';this.style.color='#fff'"
                   onmouseout="this.style.background='#E8F5E9';this.style.color='#1B5E20'">
                  <i class="fas fa-phone" style="font-size:.65rem;"></i>Call
                </a>
              </div>

              <?php foreach([
                ['id-badge',      'Role',     'role'],
                ['users',         'Team',     'badge'],
                ['map-marker-alt','Location', 'location'],
                ['calendar-alt',  'Joined',   'hire'],
                ['envelope',      'Email',    'email'],
                ['phone',         'Phone',    'phone'],
              ] as [$icon, $label, $key]): ?>
              <div class="dd-row">
                <div class="dd-lbl"><i class="fas fa-<?= $icon ?>" style="margin-right:.3rem;color:#CFD8DC;font-size:.58rem;"></i><?= $label ?></div>
                <div class="dd-val" x-text="node.<?= $key ?> || '—'"></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </template>
      </div>

    </div><!-- /chart-vp -->

    <!-- ── Full directory ── -->
    <div class="dir-card" id="dirCard">
      <div style="padding:1rem 1.25rem .875rem;border-bottom:1px solid #F0F1FA;display:flex;align-items:center;justify-content:space-between;">
        <div>
          <h3 style="font-family:var(--ff);font-weight:700;font-size:1rem;color:#111827;">Team Directory</h3>
          <p style="font-size:.72rem;color:#9CA3AF;margin-top:.15rem;"><?= $totalMembers ?> members · <?= e($dept['name']) ?></p>
        </div>
        <div style="display:flex;align-items:center;gap:.5rem;font-family:var(--fm);font-size:.62rem;color:#9CA3AF;letter-spacing:.08em;text-transform:uppercase;">
          <i class="fas fa-sort-amount-down" style="font-size:.65rem;"></i>By hierarchy
        </div>
      </div>

      <?php foreach($nodes as $n):
        $isLead = $n['pid'] === null;
        $padRem = $n['level'] * 1.5;
      ?>
      <div class="dir-row <?= $n['you'] ? 'you-row' : '' ?>"
           style="padding-left:calc(1.25rem + <?= $padRem ?>rem);">

        <?php if($n['level'] > 0): ?>
        <div class="connector-line"></div>
        <?php endif; ?>

        <img src="<?= e(avatarUrl(null, $n['name'])) ?>"
             style="width:36px;height:36px;border-radius:10px;object-fit:cover;flex-shrink:0;border:2px solid <?= $isLead ? $dept['color'].'44' : ($n['you'] ? 'rgba(46,125,50,.4)' : '#E8EAF6') ?>;">

        <div style="flex:1;min-width:0;">
          <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
            <span style="font-family:var(--ff);font-weight:700;font-size:.83rem;color:#111827;"><?= e($n['name']) ?></span>
            <?php if($isLead): ?>
            <span style="font-family:var(--fm);font-size:.58rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;padding:.18rem .55rem;border-radius:100px;background:<?= $dept['light'] ?>;color:<?= $dept['color'] ?>;"><i class="fas fa-crown" style="font-size:.5rem;margin-right:.25rem;"></i>Head</span>
            <?php endif; ?>
            <?php if($n['you']): ?>
            <span style="font-family:var(--fm);font-size:.58rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;padding:.18rem .55rem;border-radius:100px;background:#E8F5E9;color:#1B5E20;"><i class="fas fa-check-circle" style="font-size:.5rem;margin-right:.25rem;"></i>You</span>
            <?php endif; ?>
            <span style="font-family:var(--fm);font-size:.58rem;color:#9CA3AF;padding:.1rem .45rem;background:#F3F4F6;border-radius:100px;"><?= e($n['badge']) ?></span>
          </div>
          <div style="font-size:.7rem;color:#64748B;margin-top:.1rem;"><?= e($n['role']) ?></div>
        </div>

        <div style="font-family:var(--fm);font-size:.65rem;color:#9CA3AF;display:none;flex-shrink:0;" class="md:block">
          <?= fmDate($n['hire']) ?>
        </div>

        <a href="mailto:<?= e($n['email']) ?>"
           style="display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:#F3F4F6;color:#9CA3AF;text-decoration:none;font-size:.72rem;flex-shrink:0;transition:all .2s;"
           onmouseover="this.style.background='<?= $dept['light'] ?>';this.style.color='<?= $dept['color'] ?>'"
           onmouseout="this.style.background='#F3F4F6';this.style.color='#9CA3AF'">
          <i class="fas fa-envelope"></i>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

  </div><!-- /padding wrapper -->
</div><!-- /main-content -->

<script>
'use strict';

// ── Data ─────────────────────────────────────────────────────
const NODES = <?= json_encode(array_map(function(array $n): array {
    $n['phone']    = $n['phone']    ?? '';
    $n['location'] = $n['location'] ?? '';
    $n['hire']     = fmDate($n['hire']);
    return $n;
}, $nodes)) ?>;

const DC = '<?= addslashes($dept['color']) ?>';
const DL = '<?= addslashes($dept['light']) ?>';
const DA = '<?= addslashes($dept['accent']) ?>';

// ── Layout constants ──────────────────────────────────────────
const NW = 210;  // node width
const LW = 240;  // lead node width
const NH = 108;  // estimated node height
const LH = 124;
const HG = 48;   // horizontal gap between siblings
const VG = 80;   // vertical gap between levels

// ── Tree helpers ──────────────────────────────────────────────
function buildTree(ns) {
  const map = {};
  ns.forEach(n => { map[n.id] = { ...n, _ch: [] }; });
  let root = null;
  ns.forEach(n => {
    if (n.pid === null) { root = map[n.id]; }
    else if (map[n.pid]) { map[n.pid]._ch.push(map[n.id]); }
  });
  return root;
}

function calcLayout(node, depth) {
  node._d = depth;
  const w = node.pid === null ? LW : NW;
  if (!node._ch.length) {
    node._sw = w + HG;
    return;
  }
  let cx = 0;
  node._ch.forEach(c => { calcLayout(c, depth + 1); c._ox = cx; cx += c._sw; });
  node._sw = Math.max(w + HG, cx);
  const fc = node._ch[0], lc = node._ch[node._ch.length - 1];
  const fcx = fc._ox + (fc.pid === null ? LW : NW) / 2;
  const lcx = lc._ox + (lc.pid === null ? LW : NW) / 2 + (lc._sw - (lc.pid === null ? LW : NW) - HG);
  node._cx = (fcx + lcx) / 2;
}

function assignX(node, startX) {
  const w = node.pid === null ? LW : NW;
  if (!node._ch.length) {
    node._x = startX;
    return startX + node._sw;
  }
  let cx = startX;
  node._ch.forEach(c => { cx = assignX(c, cx); });
  const fc = node._ch[0], lc = node._ch[node._ch.length - 1];
  node._x = (fc._x + (fc.pid === null ? LW : NW) / 2 + lc._x + (lc.pid === null ? LW : NW) / 2) / 2 - w / 2;
  return startX + node._sw;
}

function flatten(n, acc = []) { acc.push(n); n._ch.forEach(c => flatten(c, acc)); return acc; }

// ── Render chart ──────────────────────────────────────────────
function render() {
  const canvas = document.getElementById('orgCanvas');
  const svg    = document.getElementById('cSvg');

  // Clear
  canvas.querySelectorAll('.onode').forEach(el => el.remove());
  while (svg.firstChild) svg.removeChild(svg.firstChild);

  const root = buildTree(NODES);
  if (!root) return;
  calcLayout(root, 0);
  assignX(root, 0);

  const flat = flatten(root);
  let maxX = 0, maxD = 0;
  flat.forEach(n => { maxX = Math.max(maxX, n._x + (n.pid === null ? LW : NW)); maxD = Math.max(maxD, n._d); });

  const PAD_X = 90, PAD_Y = 64, PAD_B = 100;
  const cW = maxX + PAD_X * 2;
  const cH = (maxD + 1) * (NH + VG) + PAD_Y + PAD_B;

  canvas.style.width  = cW + 'px';
  canvas.style.height = cH + 'px';
  svg.setAttribute('width',  cW);
  svg.setAttribute('height', cH);

  // ── SVG defs ─────────────────────────────────────
  const defs = document.createElementNS('http://www.w3.org/2000/svg', 'defs');

  // Gradient for lead connectors
  const grad = document.createElementNS('http://www.w3.org/2000/svg', 'linearGradient');
  grad.setAttribute('id', 'lg'); grad.setAttribute('x1', '0%'); grad.setAttribute('y1', '0%');
  grad.setAttribute('x2', '0%'); grad.setAttribute('y2', '100%');
  [['0%', DC, '.7'], ['100%', '#7986CB', '.35']].forEach(([off, col, op]) => {
    const s = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
    s.setAttribute('offset', off); s.setAttribute('stop-color', col); s.setAttribute('stop-opacity', op);
    grad.appendChild(s);
  });

  // Arrowhead for secondary connectors
  const marker = document.createElementNS('http://www.w3.org/2000/svg', 'marker');
  marker.setAttribute('id', 'arr'); marker.setAttribute('markerWidth', '7'); marker.setAttribute('markerHeight', '7');
  marker.setAttribute('refX', '3.5'); marker.setAttribute('refY', '3.5'); marker.setAttribute('orient', 'auto');
  const poly = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
  poly.setAttribute('points', '0 1, 5 3.5, 0 6'); poly.setAttribute('fill', '#B0BEC5');
  marker.appendChild(poly);

  // Drop shadow filter
  const filter = document.createElementNS('http://www.w3.org/2000/svg', 'filter');
  filter.setAttribute('id', 'dshadow'); filter.setAttribute('x', '-20%'); filter.setAttribute('y', '-20%');
  filter.setAttribute('width', '140%'); filter.setAttribute('height', '140%');
  const feDropShadow = document.createElementNS('http://www.w3.org/2000/svg', 'feDropShadow');
  feDropShadow.setAttribute('dx', '0'); feDropShadow.setAttribute('dy', '2');
  feDropShadow.setAttribute('stdDeviation', '3'); feDropShadow.setAttribute('flood-color', 'rgba(0,0,0,.1)');
  filter.appendChild(feDropShadow);

  defs.appendChild(grad); defs.appendChild(marker); defs.appendChild(filter);
  svg.appendChild(defs);

  // ── Draw connectors ───────────────────────────────
  flat.forEach(node => {
    if (!node._ch.length) return;
    const isL   = node.pid === null;
    const pw    = isL ? LW : NW;
    const ph    = isL ? LH : NH;
    const py    = node._d * (NH + VG) + PAD_Y;
    const pcx   = node._x + PAD_X + pw / 2;
    const pby   = py + ph;

    node._ch.forEach(child => {
      const cw  = child.pid === null ? LW : NW;
      const cy  = child._d * (NH + VG) + PAD_Y;
      const ccx = child._x + PAD_X + cw / 2;
      const midY = pby + (cy - pby) * 0.5;

      const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      path.setAttribute('d', `M${pcx} ${pby} C${pcx} ${midY},${ccx} ${midY},${ccx} ${cy - 3}`);
      path.setAttribute('stroke', isL ? 'url(#lg)' : '#C5CAE9');
      path.setAttribute('stroke-width', isL ? '2' : '1.5');
      path.setAttribute('fill', 'none');
      path.setAttribute('stroke-linecap', 'round');
      if (!isL) {
        path.setAttribute('stroke-dasharray', '5 4');
        path.setAttribute('marker-end', 'url(#arr)');
      }
      path.setAttribute('opacity', isL ? '1' : '.65');
      svg.appendChild(path);

      // Animate draw
      try {
        const len = path.getTotalLength();
        gsap.fromTo(path,
          { strokeDasharray: len, strokeDashoffset: len },
          { strokeDashoffset: 0, duration: .75, delay: .2, ease: 'power2.out',
            onComplete() { if (!isL) path.setAttribute('stroke-dasharray','5 4'); else path.removeAttribute('stroke-dasharray'); }
          }
        );
      } catch(e) { /* noop */ }

      // Terminal dot
      const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      dot.setAttribute('cx', ccx); dot.setAttribute('cy', cy);
      dot.setAttribute('r', isL ? '5' : '3.5');
      dot.setAttribute('fill', isL ? DC : '#B0BEC5');
      dot.setAttribute('opacity', '.55');
      svg.appendChild(dot);
    });

    // Origin dot on lead
    if (isL) {
      const odot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      odot.setAttribute('cx', pcx); odot.setAttribute('cy', pby);
      odot.setAttribute('r', '5'); odot.setAttribute('fill', DC);
      odot.setAttribute('filter', 'url(#dshadow)');
      svg.appendChild(odot);
    }
  });

  // ── Render node DOM elements ──────────────────────
  flat.forEach(node => {
    const isL = node.pid === null;
    const isY = node.you;
    const w   = isL ? LW : NW;
    const y   = node._d * (NH + VG) + PAD_Y;
    const x   = node._x + PAD_X;

    const el  = document.createElement('div');
    el.className = 'onode' + (isL ? ' is-lead' : '') + (isY ? ' is-you' : '');
    el.style.cssText = `left:${x}px;top:${y}px;width:${w}px;`;

    const av = `https://ui-avatars.com/api/?name=${encodeURIComponent(node.name)}&background=${isL?'07112E':'1A237E'}&color=FFA726&bold=true&size=128`;
    const borderC = isL ? DC : (isY ? '#2E7D32' : 'rgba(0,0,0,.08)');
    const badgeBg = isL ? DL : (isY ? '#E8F5E9' : '#F1F3FA');
    const badgeC  = isL ? DC : (isY ? '#1B5E20' : '#4B5563');
    const badgeIcon = isL ? '<i class="fas fa-crown" style="font-size:.46rem;margin-right:.25rem;"></i>' : '';

    el.innerHTML = `
      <div class="sdot s-on"></div>
      <div style="display:flex;align-items:flex-start;gap:.75rem;">
        <img src="${av}" class="node-av" style="border-color:${borderC}88;" draggable="false">
        <div style="min-width:0;flex:1;">
          <div class="node-name">${node.name}</div>
          <div class="node-role">${node.role}</div>
          <div style="display:flex;gap:.25rem;flex-wrap:wrap;margin-top:.35rem;">
            <span class="node-chip ${isL?'chip-lead':isY?'chip-you':'chip-mem'}">${badgeIcon}${node.badge}</span>
          </div>
        </div>
      </div>
      <div class="node-acts">
        <a href="mailto:${node.email}" onclick="event.stopPropagation()" class="nact">
          <i class="fas fa-envelope" style="font-size:.58rem;"></i>Email
        </a>
        <button onclick="event.stopPropagation()" class="nact" style="border:none;">
          <i class="fas fa-phone" style="font-size:.58rem;"></i>Call
        </button>
      </div>`;

    el.addEventListener('click', e => {
      e.stopPropagation();
      canvas.querySelectorAll('.onode').forEach(n => n.classList.remove('is-selected'));
      el.classList.add('is-selected');
      const alpineRoot = document.querySelector('[x-data]');
      if (alpineRoot && window.Alpine) {
        Alpine.$data(alpineRoot).pick(node);
      }
    });

    canvas.appendChild(el);
  });

  // Close panel on background click
  document.getElementById('vp').addEventListener('click', () => {
    canvas.querySelectorAll('.onode').forEach(n => n.classList.remove('is-selected'));
    const alpineRoot = document.querySelector('[x-data]');
    if (alpineRoot && window.Alpine) Alpine.$data(alpineRoot).close();
  });

  // Stagger-in nodes
  requestAnimationFrame(() => requestAnimationFrame(() => {
    gsap.to(canvas.querySelectorAll('.onode'), {
      opacity: 1, y: 0, scale: 1, duration: .55,
      stagger: { each: .06, from: 'start' },
      ease: 'back.out(1.4)', delay: .15,
      clearProps: 'will-change',
    });
  }));
}

// ── Panzoom + zoom buttons ────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  render();

  const canvas = document.getElementById('orgCanvas');
  const vp     = document.getElementById('vp');

  const pz = Panzoom(canvas, {
    maxScale: 2.8,
    minScale: 0.25,
    step: 0.15,
    contain: 'outside',
    excludeClass: 'onode',
    cursor: 'default',
  });

  vp.addEventListener('wheel',       pz.zoomWithWheel, { passive: false });
  vp.addEventListener('touchstart',  pz.handleTouchStart, { passive: true });
  vp.addEventListener('touchmove',   pz.handleTouchMove,  { passive: false });
  vp.addEventListener('touchend',    pz.handleTouchEnd,   { passive: true });
  canvas.addEventListener('pointerdown', e => { if (e.target.closest('.onode')) e.stopPropagation(); });

  document.getElementById('zIn' ).onclick = () => pz.zoomIn();
  document.getElementById('zOut').onclick = () => pz.zoomOut();
  document.getElementById('zFit').onclick = () => { pz.reset({ animate: true }); };

  // ── GSAP entrance ─────────────────────────────────
  gsap.to('#deptBanner', { opacity:1, y:0, duration:.6, ease:'power3.out', delay:.1, clearProps:'will-change' });
  gsap.to('#deptRow .dp', { opacity:1, y:0, stagger:.05, duration:.4, ease:'power2.out', delay:.25 });
  gsap.to('.chart-vp',   { opacity:1, y:0, duration:.5, ease:'power2.out', delay:.3,  clearProps:'will-change' });
  gsap.to('.dir-card',   { opacity:1, y:0, duration:.5, ease:'power2.out', delay:.45, clearProps:'will-change' });
  gsap.to('.sc',         { opacity:1, y:0, stagger:.06, duration:.4, ease:'back.out(1.3)', delay:.15, clearProps:'will-change' });
});
</script>
</body>
</html>