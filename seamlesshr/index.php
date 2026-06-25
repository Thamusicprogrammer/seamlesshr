<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SeamlessHR — Candlelight Foundation</title>
<meta name="description" content="The people operations platform built for Candlelight Foundation for Children with Special Needs.">

<!-- ── Fonts ── -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600&family=Outfit:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<!-- ── Splide ── -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

<!-- ── GSAP ── -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/CustomEase.min.js"></script>

<!-- ── Icons ── -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ══════════════════════════════════════════════════════
   TOKENS
══════════════════════════════════════════════════════ */
:root {
  --navy:        #07112E;
  --navy-2:      #0F1E50;
  --navy-3:      #1A237E;
  --navy-4:      #283593;
  --gold:        #C8952A;
  --gold-bright: #FFA726;
  --gold-pale:   #F5D78E;
  --gold-glow:   rgba(200,149,42,.18);
  --white:       #FFFFFF;
  --cream:       #FAF6EF;
  --dim:         rgba(255,255,255,.52);
  --dimmer:      rgba(255,255,255,.28);
  --border:      rgba(255,255,255,.08);
  --border-gold: rgba(200,149,42,.3);

  --ff-display:  'Cormorant Garamond', Georgia, serif;
  --ff-body:     'Outfit', sans-serif;
  --ff-mono:     'DM Mono', monospace;

  --ease-silk: cubic-bezier(0.25, 0.46, 0.45, 0.94);
  --ease-expo: cubic-bezier(0.16, 1, 0.3, 1);
}

/* ── Reset ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; font-size: 16px; }
body { font-family: var(--ff-body); background: var(--navy); color: var(--white); overflow-x: hidden; }
a { text-decoration: none; color: inherit; }
img { display: block; max-width: 100%; }

/* ── Custom scrollbar ── */
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: var(--navy); }
::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 2px; }

/* ── Custom cursor ── */
body { cursor: none; }
.cur-dot, .cur-ring {
  position: fixed; pointer-events: none; z-index: 9999; border-radius: 50%;
  transform: translate(-50%,-50%);
}
.cur-dot  { width:7px; height:7px; background:var(--gold-bright); transition:transform .1s; }
.cur-ring {
  width:38px; height:38px;
  border:1.5px solid rgba(200,149,42,.6);
  transition: width .3s var(--ease-expo), height .3s var(--ease-expo), border-color .3s;
}
.cur-ring.hover { width:60px; height:60px; border-color:var(--gold-bright); }

@media(max-width:768px) {
  body { cursor: auto; }
  .cur-dot, .cur-ring { display:none; }
}

/* ══════════════════════════════════════════════════════
   NAVBAR
══════════════════════════════════════════════════════ */
.nav {
  position: fixed; top:0; left:0; right:0; z-index:200;
  padding: 1.5rem 5vw;
  display: flex; align-items:center; justify-content:space-between;
  transition: padding .5s var(--ease-silk), background .5s;
}
.nav.stuck {
  background: rgba(7,17,46,.88);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  padding: .875rem 5vw;
  border-bottom: 1px solid var(--border);
}
.nav-wordmark {
  font-family: var(--ff-display);
  font-size: 1.35rem;
  font-weight: 600;
  letter-spacing: .02em;
  color: var(--white);
  line-height: 1;
}
.nav-wordmark span { color: var(--gold-bright); }
.nav-wordmark small {
  display:block;
  font-family: var(--ff-body);
  font-size: .6rem;
  font-weight: 500;
  letter-spacing: .18em;
  text-transform: uppercase;
  color: var(--dimmer);
  margin-top:.15rem;
}
.nav-links {
  display:flex; gap:2.5rem; list-style:none;
}
.nav-links a {
  font-size: .82rem;
  font-weight: 500;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--dim);
  transition: color .25s;
  position:relative;
}
.nav-links a::after {
  content:'';
  position:absolute; bottom:-2px; left:0; right:0;
  height:1px; background:var(--gold);
  transform:scaleX(0); transform-origin:right;
  transition:transform .3s var(--ease-silk);
}
.nav-links a:hover { color:var(--white); }
.nav-links a:hover::after { transform:scaleX(1); transform-origin:left; }
.nav-cta-wrap { display:flex; align-items:center; gap:1rem; }
.nav-cta {
  display:inline-flex; align-items:center; gap:.5rem;
  padding:.55rem 1.5rem;
  border:1px solid var(--border-gold);
  border-radius:2px;
  font-size:.78rem;
  font-weight:600;
  letter-spacing:.1em;
  text-transform:uppercase;
  color:var(--gold-pale);
  background:rgba(200,149,42,.06);
  transition:all .3s;
}
.nav-cta:hover {
  background:var(--gold);
  border-color:var(--gold);
  color:#07112E;
}
@media(max-width:1024px) { .nav-links { display:none; } }

/* ══════════════════════════════════════════════════════
   HERO — SPLIDE FULL-BLEED SLIDER
══════════════════════════════════════════════════════ */
.hero { position:relative; height:100vh; min-height:640px; overflow:hidden; }

/* Splide reset for full-bleed */
.hero .splide, .hero .splide__track, .hero .splide__list { height:100%; }
.hero .splide__slide {
  position:relative;
  height:100%;
  overflow:hidden;
}

/* Each slide's background image */
.slide-bg {
  position:absolute; inset:0;
  background-size:cover;
  background-position:center;
  transform:scale(1.08);
  transition:transform 8s var(--ease-silk);
  will-change:transform;
}
.splide__slide.is-active .slide-bg {
  transform:scale(1);
}

/* Slide overlays — each slide has a unique grade */
.slide-overlay {
  position:absolute; inset:0;
  z-index:2;
}
.slide-1 .slide-overlay {
  background:
    linear-gradient(to right, rgba(7,17,46,.92) 0%, rgba(7,17,46,.6) 55%, rgba(7,17,46,.2) 100%),
    linear-gradient(to top,   rgba(7,17,46,.7)  0%, transparent 50%);
}
.slide-2 .slide-overlay {
  background:
    linear-gradient(135deg, rgba(7,17,46,.88) 0%, rgba(15,30,80,.55) 50%, rgba(7,17,46,.3) 100%),
    linear-gradient(to top, rgba(7,17,46,.8)   0%, transparent 45%);
}
.slide-3 .slide-overlay {
  background:
    linear-gradient(to bottom, rgba(7,17,46,.4) 0%, rgba(7,17,46,.85) 100%),
    linear-gradient(to right,  rgba(7,17,46,.7) 0%, transparent 60%);
}
.slide-4 .slide-overlay {
  background:
    radial-gradient(ellipse at 30% 50%, rgba(7,17,46,.95) 0%, rgba(7,17,46,.6) 60%, transparent 100%),
    linear-gradient(to top, rgba(7,17,46,.9) 0%, transparent 50%);
}

/* Slide content */
.slide-content {
  position:absolute; inset:0; z-index:3;
  display:flex; flex-direction:column; justify-content:center;
  padding: 0 5vw;
  max-width: 900px;
}

.slide-kicker {
  display:inline-flex; align-items:center; gap:.75rem;
  font-family:var(--ff-mono);
  font-size:.7rem;
  letter-spacing:.2em;
  text-transform:uppercase;
  color:var(--gold);
  margin-bottom:1.5rem;
  opacity:0; transform:translateY(24px);
  transition:opacity .7s var(--ease-expo) .2s, transform .7s var(--ease-expo) .2s;
}
.slide-kicker-line {
  width:32px; height:1px; background:var(--gold);
}
.splide__slide.is-active .slide-kicker {
  opacity:1; transform:translateY(0);
}

.slide-headline {
  font-family:var(--ff-display);
  font-size: clamp(3rem, 6.5vw, 6.5rem);
  font-weight:300;
  line-height:1.02;
  letter-spacing:-.01em;
  color:var(--white);
  margin-bottom:1.5rem;
  opacity:0; transform:translateY(36px);
  transition:opacity .8s var(--ease-expo) .35s, transform .8s var(--ease-expo) .35s;
}
.slide-headline em {
  font-style:italic;
  color:var(--gold-pale);
}
.splide__slide.is-active .slide-headline {
  opacity:1; transform:translateY(0);
}

.slide-sub {
  font-size:clamp(.9rem,1.4vw,1.1rem);
  font-weight:300;
  color:rgba(255,255,255,.65);
  line-height:1.75;
  max-width:520px;
  margin-bottom:2.5rem;
  opacity:0; transform:translateY(24px);
  transition:opacity .7s var(--ease-expo) .5s, transform .7s var(--ease-expo) .5s;
}
.splide__slide.is-active .slide-sub {
  opacity:1; transform:translateY(0);
}

.slide-actions {
  display:flex; gap:1rem; flex-wrap:wrap; align-items:center;
  opacity:0; transform:translateY(20px);
  transition:opacity .6s var(--ease-expo) .65s, transform .6s var(--ease-expo) .65s;
}
.splide__slide.is-active .slide-actions {
  opacity:1; transform:translateY(0);
}

/* CTA Buttons */
.btn-hero {
  display:inline-flex; align-items:center; gap:.625rem;
  padding:.875rem 2.25rem;
  font-family:var(--ff-body);
  font-size:.85rem;
  font-weight:600;
  letter-spacing:.06em;
  text-transform:uppercase;
  border-radius:2px;
  transition:all .3s var(--ease-silk);
  position:relative; overflow:hidden;
}
.btn-hero::after {
  content:'';
  position:absolute; inset:0;
  background:rgba(255,255,255,.12);
  transform:translateX(-105%);
  transition:transform .4s var(--ease-expo);
}
.btn-hero:hover::after { transform:translateX(0); }
.btn-hero-gold {
  background:var(--gold);
  color:#07112E;
  border:1px solid var(--gold);
  box-shadow:0 0 40px rgba(200,149,42,.35);
}
.btn-hero-gold:hover { box-shadow:0 0 60px rgba(200,149,42,.55); transform:translateY(-2px); }
.btn-hero-ghost {
  background:transparent;
  color:var(--white);
  border:1px solid rgba(255,255,255,.3);
}
.btn-hero-ghost:hover { border-color:rgba(255,255,255,.7); }

/* ── Splide custom pagination ── */
.hero .splide__pagination {
  bottom: 2.5rem;
  left: 5vw;
  right:auto;
  transform:none;
  justify-content:flex-start;
  gap:.5rem;
}
.hero .splide__pagination__page {
  background: rgba(255,255,255,.3);
  border-radius:2px;
  width:24px; height:2px;
  margin:0 !important;
  opacity:1;
  transition:width .4s var(--ease-expo), background .3s;
}
.hero .splide__pagination__page.is-active {
  background:var(--gold);
  width:48px;
}

/* ── Splide arrows ── */
.hero .splide__arrow {
  background: rgba(255,255,255,.06);
  backdrop-filter:blur(8px);
  border:1px solid rgba(255,255,255,.12);
  border-radius:2px;
  width:48px; height:48px;
  transition:all .3s;
}
.hero .splide__arrow:hover { background:var(--gold); border-color:var(--gold); }
.hero .splide__arrow svg { fill:var(--white); }
.hero .splide__arrow--prev { left:5vw; }
.hero .splide__arrow--next { right:5vw; }

/* ── Slide counter ── */
.slide-counter {
  position:absolute;
  bottom:2.5rem; right:5vw;
  z-index:10;
  font-family:var(--ff-mono);
  font-size:.72rem;
  color:var(--dim);
  letter-spacing:.1em;
}
.slide-counter .current { color:var(--gold); font-size:1rem; }

/* ── Scroll indicator ── */
.scroll-cue {
  position:absolute;
  bottom:2.5rem;
  left:50%;
  transform:translateX(-50%);
  z-index:10;
  display:flex; flex-direction:column; align-items:center; gap:.5rem;
  animation:scrollCueFade 3s ease-in-out 2s infinite;
}
@keyframes scrollCueFade {
  0%,100% { opacity:.4; transform:translateX(-50%) translateY(0); }
  50%      { opacity:.8; transform:translateX(-50%) translateY(6px); }
}
.scroll-cue span {
  font-family:var(--ff-mono);
  font-size:.6rem; letter-spacing:.2em; text-transform:uppercase; color:var(--dimmer);
}
.scroll-cue-mouse {
  width:22px; height:34px;
  border:1.5px solid rgba(255,255,255,.2);
  border-radius:11px;
  display:flex; justify-content:center; padding-top:6px;
}
.scroll-cue-wheel {
  width:3px; height:6px;
  background:var(--gold);
  border-radius:2px;
  animation:wheelScroll 1.8s ease-in-out infinite;
}
@keyframes wheelScroll {
  0%   { transform:translateY(0); opacity:1; }
  100% { transform:translateY(10px); opacity:0; }
}

/* ── Diagonal cut bottom of hero ── */
.hero-cut {
  position:absolute; bottom:-1px; left:0; right:0; z-index:10;
  height:80px; overflow:hidden;
}
.hero-cut svg { position:absolute; bottom:0; left:0; width:100%; }

/* ══════════════════════════════════════════════════════
   STATS BAR
══════════════════════════════════════════════════════ */
.stats-bar {
  background:var(--cream);
  padding:0;
  position:relative; z-index:5;
  border-bottom:1px solid rgba(0,0,0,.06);
}
.stats-bar-inner {
  max-width:1200px; margin:0 auto;
  display:grid; grid-template-columns:repeat(4,1fr);
}
.stats-bar-item {
  padding:2.5rem 2rem;
  border-right:1px solid rgba(0,0,0,.07);
  text-align:center;
}
.stats-bar-item:last-child { border-right:none; }
.stats-bar-num {
  font-family:var(--ff-display);
  font-size:3rem;
  font-weight:600;
  color:var(--navy-3);
  line-height:1;
  display:block;
}
.stats-bar-label {
  font-size:.72rem;
  font-weight:600;
  letter-spacing:.12em;
  text-transform:uppercase;
  color:#666;
  display:block;
  margin-top:.4rem;
}

/* ══════════════════════════════════════════════════════
   SECTION UTILITY
══════════════════════════════════════════════════════ */
.section { padding:7rem 5vw; position:relative; }
.section-eyebrow {
  font-family:var(--ff-mono);
  font-size:.68rem;
  letter-spacing:.22em;
  text-transform:uppercase;
  color:var(--gold);
  display:flex; align-items:center; gap:.75rem;
  margin-bottom:1rem;
}
.section-eyebrow::before {
  content:''; width:28px; height:1px; background:var(--gold);
}
.section-h {
  font-family:var(--ff-display);
  font-size:clamp(2.2rem,4vw,3.75rem);
  font-weight:300;
  line-height:1.1;
  letter-spacing:-.01em;
  color:var(--white);
  margin-bottom:1.25rem;
}
.section-h em { font-style:italic; color:var(--gold-pale); }
.section-p {
  font-size:1rem; font-weight:300; color:var(--dim);
  line-height:1.8; max-width:520px;
}

/* ══════════════════════════════════════════════════════
   MAGAZINE FEATURES SECTION
══════════════════════════════════════════════════════ */
.features-section {
  background:var(--navy);
  overflow:hidden;
}
.features-layout {
  max-width:1200px; margin:0 auto;
  display:grid; grid-template-columns:1fr 1fr; gap:1px;
  background:var(--border);
  border:1px solid var(--border);
}
.feature-cell {
  background:var(--navy);
  padding:3rem;
  position:relative;
  overflow:hidden;
  transition:background .4s;
}
.feature-cell::before {
  content:'';
  position:absolute; top:0; left:0; right:0; height:2px;
  background:linear-gradient(to right, transparent, var(--gold), transparent);
  transform:scaleX(0); transform-origin:center;
  transition:transform .5s var(--ease-expo);
}
.feature-cell:hover { background:rgba(200,149,42,.03); }
.feature-cell:hover::before { transform:scaleX(1); }
.feature-cell.featured {
  grid-column: span 2;
  display:grid; grid-template-columns:1fr 1fr; gap:3rem; align-items:center;
  background:linear-gradient(135deg, rgba(26,35,126,.3) 0%, rgba(7,17,46,.9) 100%);
  border-bottom:1px solid var(--border);
}
.feature-num {
  font-family:var(--ff-display);
  font-size:5rem;
  font-weight:300;
  color:rgba(200,149,42,.15);
  line-height:1;
  margin-bottom:1.5rem;
  transition:color .4s;
}
.feature-cell:hover .feature-num { color:rgba(200,149,42,.3); }
.feature-icon-box {
  width:48px; height:48px; border-radius:4px;
  background:rgba(200,149,42,.1);
  border:1px solid rgba(200,149,42,.2);
  display:flex; align-items:center; justify-content:center;
  font-size:1.1rem; color:var(--gold);
  margin-bottom:1.5rem;
  transition:all .3s;
}
.feature-cell:hover .feature-icon-box {
  background:var(--gold);
  color:var(--navy);
  border-color:var(--gold);
}
.feature-h {
  font-family:var(--ff-display);
  font-size:1.5rem; font-weight:500;
  color:var(--white); margin-bottom:.75rem; line-height:1.2;
}
.feature-p {
  font-size:.875rem; color:var(--dim); line-height:1.75;
}
.feature-tag {
  display:inline-flex; align-items:center; gap:.4rem;
  margin-top:1.25rem;
  font-family:var(--ff-mono);
  font-size:.62rem; letter-spacing:.14em; text-transform:uppercase;
  color:var(--gold);
}
.feature-tag::before { content:''; width:16px; height:1px; background:var(--gold); }

/* ══════════════════════════════════════════════════════
   PLATFORM PREVIEW
══════════════════════════════════════════════════════ */
.platform-section {
  background:var(--cream);
  color:var(--navy);
}
.platform-section .section-eyebrow { color:var(--gold); }
.platform-section .section-h { color:var(--navy); }
.platform-section .section-p { color:#555; }

.platform-split {
  max-width:1200px; margin:4rem auto 0;
  display:grid; grid-template-columns:1fr 1.6fr; gap:5rem; align-items:center;
}

/* Role pills */
.role-tabs {
  display:flex; flex-direction:column; gap:.75rem; margin-top:2rem;
}
.role-tab {
  display:flex; align-items:center; gap:1rem;
  padding:1.25rem 1.5rem;
  border:1px solid rgba(0,0,0,.08);
  border-radius:4px;
  cursor:pointer;
  transition:all .3s var(--ease-silk);
  position:relative; overflow:hidden;
  background:white;
}
.role-tab::before {
  content:'';
  position:absolute; left:0; top:0; bottom:0; width:3px;
  background:var(--gold);
  transform:scaleY(0); transform-origin:center;
  transition:transform .3s var(--ease-expo);
}
.role-tab.active, .role-tab:hover {
  border-color:rgba(200,149,42,.3);
  box-shadow:0 8px 32px rgba(0,0,0,.06);
}
.role-tab.active::before, .role-tab:hover::before { transform:scaleY(1); }
.role-tab-icon {
  width:40px; height:40px; border-radius:8px;
  display:flex; align-items:center; justify-content:center;
  font-size:1rem; flex-shrink:0;
  transition:all .3s;
}
.role-tab.active .role-tab-icon { background:var(--gold) !important; color:white !important; }
.role-tab-body { flex:1; }
.role-tab-name {
  font-weight:700; font-size:.9rem; color:var(--navy);
  margin-bottom:.2rem;
}
.role-tab-desc { font-size:.78rem; color:#777; line-height:1.5; }
.role-tab-arrow { color:var(--gold); font-size:.8rem; opacity:0; transition:opacity .2s; }
.role-tab:hover .role-tab-arrow, .role-tab.active .role-tab-arrow { opacity:1; }

/* Dashboard frame */
.dash-frame-wrap {
  position:relative;
}
.dash-frame-wrap::before {
  content:'';
  position:absolute; inset:-20px;
  background:radial-gradient(ellipse at 50% 50%, rgba(200,149,42,.08) 0%, transparent 70%);
  pointer-events:none;
}
.dash-frame {
  border-radius:12px;
  overflow:hidden;
  border:1px solid rgba(0,0,0,.1);
  box-shadow:
    0 4px 24px rgba(0,0,0,.08),
    0 40px 80px rgba(0,0,0,.12);
  position:relative;
  transform:perspective(1200px) rotateY(-4deg) rotateX(2deg);
  transition:transform .6s var(--ease-expo);
}
.dash-frame:hover {
  transform:perspective(1200px) rotateY(0deg) rotateX(0deg);
}

/* Browser bar */
.d-bar {
  background:#111827;
  padding:.625rem 1rem;
  display:flex; align-items:center; gap:.75rem;
}
.d-dots { display:flex; gap:.35rem; }
.d-dots span { width:9px; height:9px; border-radius:50%; }
.d-dots span:nth-child(1){background:#FF5F57;}
.d-dots span:nth-child(2){background:#FFBD2E;}
.d-dots span:nth-child(3){background:#28C840;}
.d-url {
  flex:1; background:rgba(255,255,255,.07); border-radius:4px;
  padding:.28rem .875rem;
  font-family:var(--ff-mono); font-size:.68rem; color:rgba(255,255,255,.35);
  display:flex; align-items:center; gap:.375rem;
}
.d-url i { color:#28C840; font-size:.6rem; }

/* Dashboard mockup body */
.d-body {
  background:#F0F2F8;
  display:grid; grid-template-columns:200px 1fr;
  min-height:460px;
}
.d-sidebar {
  background:#1A237E;
  padding:.875rem 0;
}
.d-s-head {
  padding:.75rem 1rem 1rem;
  border-bottom:1px solid rgba(255,255,255,.06);
  display:flex; align-items:center; gap:.5rem;
  margin-bottom:.5rem;
}
.d-s-icon {
  width:26px; height:26px; border-radius:6px;
  background:linear-gradient(135deg,#FFA726,#FB8C00);
  display:flex; align-items:center; justify-content:center;
  font-size:.55rem; color:white;
}
.d-s-title {
  font-family:var(--ff-display);
  font-size:.68rem; font-weight:600; color:white; line-height:1.1;
}
.d-nav-sec { font-size:6px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.25); padding:.5rem 1rem .2rem; }
.d-nav-item {
  display:flex; align-items:center; gap:.4rem;
  padding:.35rem 1rem; font-size:.64rem; color:rgba(255,255,255,.45);
  border-left:2px solid transparent; transition:all .2s;
}
.d-nav-item.on { color:#FFA726; background:rgba(255,167,38,.1); border-left-color:#FFA726; }
.d-nav-item i { font-size:.58rem; width:10px; text-align:center; }

.d-main { padding:1rem; }
.d-topbar {
  background:white; border-radius:8px; padding:.625rem .875rem;
  display:flex; align-items:center; justify-content:space-between;
  margin-bottom:.875rem; box-shadow:0 1px 4px rgba(0,0,0,.05);
}
.d-title { font-family:var(--ff-display); font-size:.8rem; font-weight:700; color:#111; }
.d-date { font-size:.58rem; color:#9CA3AF; }
.d-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:.5rem; margin-bottom:.875rem; }
.d-card {
  background:white; border-radius:8px; padding:.625rem;
  box-shadow:0 1px 4px rgba(0,0,0,.05);
}
.d-card-ic {
  width:22px; height:22px; border-radius:5px;
  display:flex; align-items:center; justify-content:center;
  font-size:.55rem; margin-bottom:.375rem;
}
.d-card-v { font-family:var(--ff-display); font-size:1rem; font-weight:700; color:#111; }
.d-card-l { font-size:.55rem; color:#9CA3AF; font-weight:500; }
.d-charts { display:grid; grid-template-columns:1.2fr 1fr; gap:.5rem; }
.d-chart { background:white; border-radius:8px; padding:.75rem; box-shadow:0 1px 4px rgba(0,0,0,.05); }
.d-chart-t { font-size:.62rem; font-weight:700; color:#374151; margin-bottom:.625rem; }
.d-bars { display:flex; align-items:flex-end; gap:.2rem; height:54px; }
.d-bar {
  flex:1; border-radius:3px 3px 0 0;
  background:linear-gradient(to top,#1A237E,#3949AB);
  opacity:.75;
  transition:opacity .2s;
}
.d-bar:hover { opacity:1; }
.d-bar.g { background:linear-gradient(to top,#FFA726,#FFD54F); }
.d-list-row {
  display:flex; align-items:center; gap:.4rem;
  padding:.3rem 0; border-bottom:1px solid #F9FAFB; font-size:.6rem;
}
.d-list-row:last-child { border-bottom:none; }
.d-av {
  width:18px; height:18px; border-radius:4px;
  background:linear-gradient(135deg,#1A237E,#3949AB);
  display:flex; align-items:center; justify-content:center;
  font-size:.45rem; color:#FFA726; font-weight:700; flex-shrink:0;
}
.d-badge {
  font-size:.5rem; font-weight:700; padding:1px 5px; border-radius:100px;
  margin-left:auto; flex-shrink:0;
}
.d-badge.y { background:#FFF8EE; color:#FB8C00; }
.d-badge.g { background:#E8F5E9; color:#43A047; }

/* ══════════════════════════════════════════════════════
   MARQUEE / TICKER
══════════════════════════════════════════════════════ */
.ticker {
  overflow:hidden; white-space:nowrap;
  padding:1.25rem 0;
  background:var(--gold);
  position:relative; z-index:5;
}
.ticker-track {
  display:inline-flex; gap:0;
  animation:tickerMove 28s linear infinite;
}
.ticker-item {
  display:inline-flex; align-items:center;
  font-family:var(--ff-body);
  font-size:.72rem; font-weight:700;
  letter-spacing:.12em; text-transform:uppercase;
  color:var(--navy);
  padding:0 2.5rem;
  border-right:1px solid rgba(7,17,46,.15);
}
.ticker-item i { margin-right:.625rem; font-size:.65rem; }
@keyframes tickerMove {
  0% { transform:translateX(0); }
  100% { transform:translateX(-50%); }
}

/* ══════════════════════════════════════════════════════
   ROLES SECTION — EDITORIAL GRID
══════════════════════════════════════════════════════ */
.roles-section { background:var(--navy-2); }
.roles-grid {
  max-width:1200px; margin:3rem auto 0;
  display:grid; grid-template-columns:repeat(3,1fr);
  gap:1px; background:var(--border);
  border:1px solid var(--border);
}
.role-block {
  padding:3rem 2.5rem;
  background:var(--navy-2);
  position:relative; overflow:hidden;
  transition:background .4s;
}
.role-block::after {
  content:'';
  position:absolute; bottom:0; left:0; right:0; height:1px;
  background:linear-gradient(to right, transparent, var(--gold), transparent);
  opacity:0; transition:opacity .4s;
}
.role-block:hover { background:rgba(255,255,255,.02); }
.role-block:hover::after { opacity:1; }
.role-big-num {
  font-family:var(--ff-display);
  font-size:6rem; font-weight:300;
  color:rgba(200,149,42,.07);
  line-height:1; margin-bottom:1.5rem;
  transition:color .4s;
}
.role-block:hover .role-big-num { color:rgba(200,149,42,.14); }
.role-icon-ring {
  width:52px; height:52px;
  border-radius:50%;
  border:1px solid var(--border-gold);
  display:flex; align-items:center; justify-content:center;
  font-size:1.1rem; color:var(--gold);
  margin-bottom:1.5rem;
  transition:all .3s;
}
.role-block:hover .role-icon-ring {
  background:var(--gold);
  color:var(--navy);
  border-color:var(--gold);
  box-shadow:0 0 30px rgba(200,149,42,.3);
}
.role-name {
  font-family:var(--ff-display);
  font-size:1.6rem; font-weight:500;
  color:var(--white); margin-bottom:.75rem; line-height:1.1;
}
.role-desc { font-size:.875rem; color:var(--dim); line-height:1.75; margin-bottom:2rem; }
.role-list { list-style:none; margin-bottom:2rem; }
.role-list li {
  font-size:.8rem; color:var(--dimmer);
  display:flex; align-items:center; gap:.625rem;
  padding:.35rem 0; border-bottom:1px solid rgba(255,255,255,.04);
}
.role-list li:last-child { border-bottom:none; }
.role-list li::before {
  content:''; width:5px; height:1px; background:var(--gold); flex-shrink:0;
}
.role-login-link {
  display:inline-flex; align-items:center; gap:.625rem;
  font-family:var(--ff-mono);
  font-size:.68rem; letter-spacing:.14em; text-transform:uppercase;
  color:var(--gold);
  padding-bottom:2px;
  border-bottom:1px solid var(--border-gold);
  transition:all .3s;
}
.role-login-link:hover { color:var(--gold-pale); border-color:var(--gold-pale); gap:.875rem; }

/* ══════════════════════════════════════════════════════
   CTA SECTION
══════════════════════════════════════════════════════ */
.cta-section {
  position:relative; overflow:hidden;
  background:var(--navy);
  padding:9rem 5vw;
  text-align:center;
}
.cta-section::before {
  content:'';
  position:absolute; top:0; left:0; right:0;
  height:1px;
  background:linear-gradient(to right,transparent,var(--border-gold),transparent);
}
.cta-bg-text {
  position:absolute;
  top:50%; left:50%; transform:translate(-50%,-50%);
  font-family:var(--ff-display);
  font-size:clamp(8rem,20vw,22rem);
  font-weight:700;
  color:rgba(255,255,255,.015);
  white-space:nowrap;
  pointer-events:none;
  user-select:none;
  letter-spacing:-.04em;
}
.cta-h {
  font-family:var(--ff-display);
  font-size:clamp(2.5rem,5.5vw,5rem);
  font-weight:300; letter-spacing:-.02em; line-height:1.05;
  color:var(--white); margin-bottom:1.25rem;
  position:relative; z-index:1;
}
.cta-h em { font-style:italic; color:var(--gold-pale); }
.cta-p {
  font-size:1rem; font-weight:300; color:var(--dim);
  max-width:480px; margin:0 auto 3rem; line-height:1.8;
  position:relative; z-index:1;
}
.cta-actions {
  display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;
  position:relative; z-index:1;
}

/* ══════════════════════════════════════════════════════
   FOOTER
══════════════════════════════════════════════════════ */
.footer {
  background:var(--navy);
  border-top:1px solid var(--border);
  padding:5rem 5vw 3rem;
}
.footer-inner {
  max-width:1200px; margin:0 auto;
  display:grid; grid-template-columns:2.5fr 1fr 1fr 1fr; gap:4rem;
  padding-bottom:4rem; border-bottom:1px solid var(--border);
}
.footer-brand-name {
  font-family:var(--ff-display);
  font-size:1.5rem; font-weight:500; color:var(--white);
  margin-bottom:.5rem;
}
.footer-brand-sub {
  font-family:var(--ff-mono);
  font-size:.62rem; letter-spacing:.16em; text-transform:uppercase;
  color:var(--gold); margin-bottom:1.25rem;
}
.footer-tagline {
  font-size:.85rem; color:var(--dimmer); line-height:1.75;
  max-width:290px; margin-bottom:2rem;
}
.footer-social { display:flex; gap:.625rem; }
.footer-social a {
  width:34px; height:34px;
  border:1px solid var(--border);
  border-radius:2px;
  display:flex; align-items:center; justify-content:center;
  color:var(--dimmer); font-size:.78rem;
  transition:all .25s;
}
.footer-social a:hover { border-color:var(--border-gold); color:var(--gold); background:rgba(200,149,42,.05); }
.footer-col-head {
  font-family:var(--ff-mono);
  font-size:.64rem; letter-spacing:.2em; text-transform:uppercase;
  color:var(--dimmer); margin-bottom:1.25rem;
}
.footer-links { list-style:none; }
.footer-links li { margin-bottom:.625rem; }
.footer-links a {
  font-size:.83rem; color:rgba(255,255,255,.45);
  transition:color .2s;
}
.footer-links a:hover { color:var(--gold-pale); }
.footer-bottom {
  max-width:1200px; margin:0 auto;
  padding-top:2.5rem;
  display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;
}
.footer-copy { font-size:.75rem; color:var(--dimmer); }
.footer-credit {
  font-family:var(--ff-mono);
  font-size:.62rem; letter-spacing:.1em; text-transform:uppercase;
  color:rgba(255,255,255,.18);
}

/* ══════════════════════════════════════════════════════
   REVEAL HELPERS
══════════════════════════════════════════════════════ */
.r-up    { opacity:0; transform:translateY(50px); }
.r-left  { opacity:0; transform:translateX(-40px); }
.r-right { opacity:0; transform:translateX(40px); }
.r-scale { opacity:0; transform:scale(.95); }
.r-fade  { opacity:0; }

/* ══════════════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════════════ */
@media(max-width:1024px){
  .features-layout { grid-template-columns:1fr; }
  .feature-cell.featured { grid-column:span 1; grid-template-columns:1fr; }
  .platform-split { grid-template-columns:1fr; }
  .roles-grid { grid-template-columns:1fr; }
  .footer-inner { grid-template-columns:1fr 1fr; }
}
@media(max-width:768px){
  .section { padding:5rem 5vw; }
  .stats-bar-inner { grid-template-columns:repeat(2,1fr); }
  .stats-bar-item:nth-child(2) { border-right:none; }
  .d-body { grid-template-columns:1fr; }
  .d-sidebar { display:none; }
  .d-grid { grid-template-columns:repeat(2,1fr); }
  .footer-inner { grid-template-columns:1fr; }
  .hero .splide__arrow { display:none; }
}
</style>
</head>
<body>

<!-- Custom cursor -->
<div class="cur-dot" id="curDot"></div>
<div class="cur-ring" id="curRing"></div>

<!-- ══════════════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════════════ -->
<nav class="nav" id="nav">
  <div class="nav-wordmark flex items-center gap-3">
      
      <div class="w-45 h-45 rounded-2xl flex items-center justify-center"
          style="box-shadow: 0 8px 12px rgba(255,167,38,0.35);">
          <img src="assets/logo.svg"
              alt="Logo"
              style="width:45px;height:45px;object-fit:contain;">
      </div>

      <div>
        
          <small style="display:block;">Candlelight Foundation</small>
      </div>

  </div>

  <ul class="nav-links">
    <li><a href="#features">Features</a></li>
    <li><a href="#platform">Platform</a></li>
    <li><a href="#portals">Portals</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>

  <div class="nav-cta-wrap">
    <a href="login.php" class="nav-cta">
      <i class="fas fa-arrow-right-to-bracket"></i>
      Sign In
    </a>
  </div>
</nav>


<!-- ══════════════════════════════════════════════════════
     HERO — SPLIDE SLIDER
══════════════════════════════════════════════════════ -->
<section class="hero">
  <div id="heroSplide" class="splide" aria-label="CLSN HR Platform">
    <div class="splide__track">
      <ul class="splide__list">

        <!-- SLIDE 1 — Modern team at work -->
        <li class="splide__slide slide-1">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=1800&q=85&fit=crop');"></div>
          <div class="slide-overlay"></div>
          <div class="slide-content">
            <div class="slide-kicker">
              <span class="slide-kicker-line"></span>
              People Operations Platform
            </div>
            <h1 class="slide-headline">
              Where great<br>
              teams are <em>managed</em><br>
              with purpose.
            </h1>
            <p class="slide-sub">A unified HR platform built exclusively for the Candlelight Foundation — from payroll runs to performance reviews, every workflow in one place.</p>
            <div class="slide-actions">
              <a href="login.php" class="btn-hero btn-hero-gold">
                <i class="fas fa-arrow-right-to-bracket"></i> Access Dashboard
              </a>
              <a href="#features" class="btn-hero btn-hero-ghost">
                <i class="fas fa-compass"></i> Explore Platform
              </a>
            </div>
          </div>
        </li>

        <!-- SLIDE 2 — HR professional -->
        <li class="splide__slide slide-2">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=1800&q=85&fit=crop');"></div>
          <div class="slide-overlay"></div>
          <div class="slide-content">
            <div class="slide-kicker">
              <span class="slide-kicker-line"></span>
              PAYE-Compliant Payroll
            </div>
            <h1 class="slide-headline">
              Payroll that<br>
              just <em>works</em> —<br>
              every month.
            </h1>
            <p class="slide-sub">Nigeria Finance Act tax engine built in. One-click payroll runs, automatic PAYE deductions, pension calculations, and instant payslip delivery.</p>
            <div class="slide-actions">
              <a href="login.php" class="btn-hero btn-hero-gold">
                <i class="fas fa-money-bill-wave"></i> Run Payroll
              </a>
              <a href="#features" class="btn-hero btn-hero-ghost">
                <i class="fas fa-info-circle"></i> Learn More
              </a>
            </div>
          </div>
        </li>

        <!-- SLIDE 3 — Team collaboration -->
        <li class="splide__slide slide-3">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1800&q=85&fit=crop');"></div>
          <div class="slide-overlay"></div>
          <div class="slide-content">
            <div class="slide-kicker">
              <span class="slide-kicker-line"></span>
              Performance & Growth
            </div>
            <h1 class="slide-headline">
              Track goals.<br>
              Recognise<br>
              <em>excellence.</em>
            </h1>
            <p class="slide-sub">Goal-setting, KPI progress bars, star-rated review cycles and 360° feedback — built to help every team member grow within the Foundation.</p>
            <div class="slide-actions">
              <a href="login.php" class="btn-hero btn-hero-gold">
                <i class="fas fa-chart-line"></i> View Performance
              </a>
              <a href="#portals" class="btn-hero btn-hero-ghost">
                <i class="fas fa-users"></i> See All Portals
              </a>
            </div>
          </div>
        </li>

        <!-- SLIDE 4 — Office environment -->
        <li class="splide__slide slide-4">
          <div class="slide-bg" style="background-image:url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1800&q=85&fit=crop');"></div>
          <div class="slide-overlay"></div>
          <div class="slide-content">
            <div class="slide-kicker">
              <span class="slide-kicker-line"></span>
              Leave & Attendance
            </div>
            <h1 class="slide-headline">
              Every absence<br>
              <em>accounted for.</em><br>
              Every day.
            </h1>
            <p class="slide-sub">Real-time attendance tracking, leave balance management, approval workflows, and a live calendar — keeping your team operations running smoothly.</p>
            <div class="slide-actions">
              <a href="login.php" class="btn-hero btn-hero-gold">
                <i class="fas fa-clock"></i> Check Attendance
              </a>
              <a href="login.php" class="btn-hero btn-hero-ghost">
                <i class="fas fa-calendar-alt"></i> Leave Calendar
              </a>
            </div>
          </div>
        </li>

      </ul>
    </div>

    <!-- Slide counter -->
    <div class="slide-counter" id="slideCounter">
      <span class="current">01</span> / 04
    </div>
  </div>

  <!-- Scroll cue -->
  <div class="scroll-cue">
    <div class="scroll-cue-mouse">
      <div class="scroll-cue-wheel"></div>
    </div>
    <span>Scroll</span>
  </div>

  <!-- Diagonal cut -->
  <div class="hero-cut">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <polygon points="0,80 1440,0 1440,80" fill="#FAF6EF"/>
    </svg>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════════════ -->
<div class="stats-bar">
  <div class="stats-bar-inner">
    <?php
    $stats = [
      ['num'=>'500+','label'=>'Staff Members'],
      ['num'=>'7',   'label'=>'Departments'],
      ['num'=>'99%', 'label'=>'Platform Uptime'],
      ['num'=>'4',   'label'=>'Access Roles'],
    ];
    foreach($stats as $s): ?>
    <div class="stats-bar-item r-up">
      <span class="stats-bar-num"><?= $s['num'] ?></span>
      <span class="stats-bar-label"><?= $s['label'] ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</div>


<!-- ══════════════════════════════════════════════════════
     FEATURES — EDITORIAL GRID
══════════════════════════════════════════════════════ -->
<section class="section features-section" id="features">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="section-eyebrow r-up">Core Modules</div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:2rem;margin-bottom:3rem;">
      <h2 class="section-h r-up" style="margin-bottom:0;">
        Every HR function,<br><em>beautifully unified.</em>
      </h2>
      <p class="section-p r-up" style="max-width:380px;">From first day to last payslip — payroll, attendance, leave, performance and recruitment in one cohesive platform.</p>
    </div>
  </div>

  <div class="features-layout">

    <!-- Featured wide cell -->
    <div class="feature-cell featured r-scale">
      <div>
        <div class="feature-num">01</div>
        <div class="feature-icon-box">
          <i class="fas fa-money-bill-wave"></i>
        </div>
        <h3 class="feature-h">Automated Payroll Engine</h3>
        <p class="feature-p">The full Nigeria PAYE calculation framework — Consolidated Relief Allowance, progressive tax brackets per the Finance Act, 8% employee pension — computed automatically every cycle. One click to process payroll for your entire team. Instant payslip generation with download and email delivery.</p>
        <div class="feature-tag">PAYE · Pension · Payslips</div>
      </div>
      <div>
        <!-- Mini payroll visual -->
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:12px;padding:1.5rem;">
          <div style="font-family:var(--ff-mono);font-size:.62rem;color:var(--gold);letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">May 2025 Payroll</div>
          <?php $rows=[['Amaka Okonkwo','₦418,000','₦342,560'],['Bayo Nwosu','₦498,000','₦408,360'],['David Adeleke','₦452,000','₦370,640']]; foreach($rows as $r): ?>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid rgba(255,255,255,.05);font-size:.75rem;">
            <span style="color:var(--dim);"><?= $r[0] ?></span>
            <span style="color:rgba(255,255,255,.35);font-family:var(--ff-mono);"><?= $r[1] ?></span>
            <span style="color:#A5D6A7;font-family:var(--ff-mono);font-weight:600;"><?= $r[2] ?></span>
          </div>
          <?php endforeach; ?>
          <div style="margin-top:1rem;padding:1rem;background:rgba(200,149,42,.08);border-radius:8px;display:flex;justify-content:space-between;align-items:center;">
            <span style="font-size:.72rem;color:var(--dim);">Total Net Pay</span>
            <span style="font-family:var(--ff-display);font-size:1.35rem;font-weight:600;color:var(--gold);">₦1,121,560</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Regular cells -->
    <?php
    $fcells = [
      ['02','fas fa-clock','Attendance & Time','Real-time clock-in/out, late arrival alerts, overtime tracking, and weekly attendance charts. Managers see their team\'s status at a glance.','Real-Time'],
      ['03','fas fa-calendar-minus','Leave Management','Employees request leave from their portal. Managers approve or reject. HR sees full calendars, balance reports and leave type analytics.','Workflow'],
      ['04','fas fa-chart-line','Performance Reviews','Goal-setting, KPI progress bars, star-rated review cycles. Annual, mid-year and probation reviews with configurable rating scales.','360° Reviews'],
      ['05','fas fa-user-plus','Recruitment Pipeline','Post jobs, manage candidates through a visual Kanban board — Applied → Screening → Interview → Offer → Hired. Convert to employee in one click.','Kanban Board'],
      ['06','fas fa-file-alt','Reports & Analytics','Export payroll summaries, PAYE remittance, headcount, attrition, attendance and leave usage — CSV or PDF — with 9 pre-built report types.','9 Report Types'],
    ];
    foreach($fcells as $c): ?>
    <div class="feature-cell r-up">
      <div class="feature-num"><?= $c[0] ?></div>
      <div class="feature-icon-box"><i class="<?= $c[1] ?>"></i></div>
      <h3 class="feature-h"><?= $c[2] ?></h3>
      <p class="feature-p"><?= $c[3] ?></p>
      <div class="feature-tag"><?= $c[4] ?></div>
    </div>
    <?php endforeach; ?>

  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     TICKER
══════════════════════════════════════════════════════ -->
<div class="ticker">
  <div class="ticker-track" id="tickerTrack">
    <?php
    $items = ['Payroll Processing','Leave Management','Attendance Tracking','Performance Reviews','Recruitment Pipeline','HRIS Self-Service','PAYE Compliant','Role-Based Access','Real-Time Reports','Secure & Encrypted'];
    $double = array_merge($items,$items);
    foreach($double as $item): ?>
    <span class="ticker-item"><i class="fas fa-diamond"></i><?= $item ?></span>
    <?php endforeach; ?>
  </div>
</div>


<!-- ══════════════════════════════════════════════════════
     PLATFORM PREVIEW
══════════════════════════════════════════════════════ -->
<section class="section platform-section" id="platform">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="section-eyebrow r-up" style="color:var(--gold);">Live Platform</div>
    <div class="platform-split">
      <div>
        <h2 class="section-h r-left">
          The right view<br>
          for every<br><em>person.</em>
        </h2>
        <p class="section-p r-left" style="color:#555;">Three distinct portals. One login. Admins see everything. Managers see their team. Employees see themselves.</p>

        <div class="role-tabs r-left">
          <?php
          $roles = [
            ['icon'=>'fas fa-shield-alt','bg'=>'#E8EAF6','color'=>'#3949AB','name'=>'Admin / HR Manager','desc'=>'Full control — payroll, all employees, reports, settings.'],
            ['icon'=>'fas fa-users','bg'=>'#FCE4EC','color'=>'#E91E63','name'=>'Team Manager','desc'=>'Team attendance, leave approvals, performance reviews.'],
            ['icon'=>'fas fa-user','bg'=>'#E0F7FA','color'=>'#00897B','name'=>'Employee','desc'=>'Payslips, leave requests, attendance, goals.'],
          ];
          foreach($roles as $i=>$r): ?>
          <div class="role-tab <?= $i===0?'active':'' ?>">
            <div class="role-tab-icon" style="background:<?= $r['bg'] ?>;color:<?= $r['color'] ?>;">
              <i class="<?= $r['icon'] ?>"></i>
            </div>
            <div class="role-tab-body">
              <div class="role-tab-name"><?= $r['name'] ?></div>
              <div class="role-tab-desc"><?= $r['desc'] ?></div>
            </div>
            <i class="fas fa-arrow-right role-tab-arrow"></i>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Dashboard mockup -->
      <div class="dash-frame-wrap r-right">
        <div class="dash-frame">
          <div class="d-bar">
            <div class="d-dots"><span></span><span></span><span></span></div>
            <div class="d-url"><i class="fas fa-lock"></i>candlelightspecialneeds.org/seamlesshr/admin</div>
          </div>
          <div class="d-body">
            <div class="d-sidebar">
              <div class="d-s-head">
                <div class="d-s-icon"><i class="fas fa-users-cog"></i></div>
                <div><div class="d-s-title">CLSN HR</div><div style="font-size:6px;color:rgba(255,167,38,.5);">Platform v1.0</div></div>
              </div>
              <div class="d-nav-sec">Main</div>
              <div class="d-nav-item on"><i class="fas fa-th-large"></i> Dashboard</div>
              <div class="d-nav-sec">People</div>
              <div class="d-nav-item"><i class="fas fa-users"></i> Employees</div>
              <div class="d-nav-item"><i class="fas fa-sitemap"></i> Departments</div>
              <div class="d-nav-sec">Time</div>
              <div class="d-nav-item"><i class="fas fa-clock"></i> Attendance</div>
              <div class="d-nav-item"><i class="fas fa-calendar-minus"></i> Leave</div>
              <div class="d-nav-sec">Finance</div>
              <div class="d-nav-item"><i class="fas fa-money-bill-wave"></i> Payroll</div>
              <div class="d-nav-sec">More</div>
              <div class="d-nav-item"><i class="fas fa-chart-line"></i> Performance</div>
            </div>
            <div class="d-main">
              <div class="d-topbar">
                <div><div class="d-title">Admin Dashboard</div><div class="d-date"><?= date('D, d M Y') ?></div></div>
                <div style="width:26px;height:26px;border-radius:7px;background:linear-gradient(135deg,#FFA726,#FB8C00);display:flex;align-items:center;justify-content:center;font-size:.5rem;font-weight:700;color:#1A0E00;">SN</div>
              </div>
              <div class="d-grid">
                <?php $dc=[['#E8EAF6','#3949AB','users','512','Employees'],['#E8F5E9','#43A047','user-check','498','Active'],['#FFF8EE','#FB8C00','calendar','8','On Leave'],['#FEE2E2','#DC2626','exclamation','3','Pending']]; foreach($dc as $d): ?>
                <div class="d-card"><div class="d-card-ic" style="background:<?= $d[0] ?>;color:<?= $d[1] ?>;"><i class="fas fa-<?= $d[2] ?>"></i></div><div class="d-card-v"><?= $d[3] ?></div><div class="d-card-l"><?= $d[4] ?></div></div>
                <?php endforeach; ?>
              </div>
              <div class="d-charts">
                <div class="d-chart">
                  <div class="d-chart-t">Payroll Trend (₦M)</div>
                  <div class="d-bars">
                    <?php $bars=[58,65,62,70,68,74,82]; foreach($bars as $i=>$h): ?>
                    <div class="d-bar <?= $i===6?'g':'' ?>" style="height:<?= $h ?>%;"></div>
                    <?php endforeach; ?>
                  </div>
                  <div style="display:flex;justify-content:space-between;margin-top:.35rem;"><?php foreach(['J','F','M','A','M','J','J'] as $m): ?><span style="font-size:.48rem;color:#9CA3AF;"><?= $m ?></span><?php endforeach; ?></div>
                </div>
                <div class="d-chart">
                  <div class="d-chart-t">Leave Requests</div>
                  <?php $leaves=[['AO','Amaka Okonkwo','y'],['FK','Fatima Kabiru','y'],['BN','Bayo Nwosu','g'],['DA','David Adeleke','g']]; foreach($leaves as $l): ?>
                  <div class="d-list-row"><div class="d-av"><?= $l[0] ?></div><span style="color:#374151;font-weight:600;flex:1;"><?= $l[1] ?></span><span class="d-badge <?= $l[2] ?>"><?= $l[2]==='y'?'Pending':'Approved' ?></span></div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     ROLE PORTALS
══════════════════════════════════════════════════════ -->
<section class="section roles-section" id="portals">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="section-eyebrow r-up">Role-Based Access</div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:2rem;">
      <h2 class="section-h r-up" style="margin-bottom:0;">
        Three portals.<br><em>One mission.</em>
      </h2>
      <p class="section-p r-up" style="max-width:400px;color:var(--dim);">Everyone sees exactly what they need and nothing more — role-based access that respects privacy and clarity.</p>
    </div>
  </div>

  <div class="roles-grid">

    <div class="role-block r-left">
      <div class="role-big-num">01</div>
      <div class="role-icon-ring"><i class="fas fa-shield-alt"></i></div>
      <div class="role-name">Admin &<br>HR Manager</div>
      <p class="role-desc">Full platform authority — run payroll, manage every employee across all departments, configure the system and generate every report type.</p>
      <ul class="role-list">
        <li>Run and approve payroll cycles</li>
        <li>Manage all 512 employees</li>
        <li>Full attendance & leave control</li>
        <li>System settings & user management</li>
        <li>All 9 HR report exports</li>
      </ul>
      <a href="login.php" class="role-login-link">
        <i class="fas fa-arrow-right"></i> Admin Sign In
      </a>
    </div>

    <div class="role-block r-up">
      <div class="role-big-num">02</div>
      <div class="role-icon-ring"><i class="fas fa-users"></i></div>
      <div class="role-name">Team<br>Manager</div>
      <p class="role-desc">Your team, your view — approve or reject leave requests, monitor daily attendance, track team goals and performance scores.</p>
      <ul class="role-list">
        <li>Team attendance dashboard</li>
        <li>Approve / reject with reasons</li>
        <li>Team goals & KPI tracking</li>
        <li>Performance star ratings</li>
        <li>Admin panel access when needed</li>
      </ul>
      <a href="login.php" class="role-login-link">
        <i class="fas fa-arrow-right"></i> Manager Sign In
      </a>
    </div>

    <div class="role-block r-right">
      <div class="role-big-num">03</div>
      <div class="role-icon-ring"><i class="fas fa-user"></i></div>
      <div class="role-name">HRIS<br>Self-Service</div>
      <p class="role-desc">Your personal HR portal — view payslips, request leave, check your attendance record, track your goals and manage your profile.</p>
      <ul class="role-list">
        <li>View & download payslips</li>
        <li>Request and track leave</li>
        <li>Clock in / clock out</li>
        <li>Attendance history</li>
        <li>My goals & performance</li>
      </ul>
      <a href="login.php" class="role-login-link">
        <i class="fas fa-arrow-right"></i> HRIS Sign In
      </a>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     CTA SECTION
══════════════════════════════════════════════════════ -->
<section class="cta-section" id="contact">
  <div class="cta-bg-text">SeamlessHR</div>
  <div class="section-eyebrow r-up" style="justify-content:center;">
    Built for a Mission
  </div>
  <h2 class="cta-h r-up">
    Your people<br>deserve<br><em>better tools.</em>
  </h2>
  <p class="cta-p r-up">Sign in to your CLSN HR dashboard and experience people operations designed with the same care and purpose that Candlelight Foundation gives to every child it serves.</p>
  <div class="cta-actions r-up">
    <a href="login.php" class="btn-hero btn-hero-gold">
      <i class="fas fa-arrow-right-to-bracket"></i> Sign In to Dashboard
    </a>
    <a href="mailto:hr@candlelightspecialneeds.org" class="btn-hero btn-hero-ghost">
      <i class="fas fa-envelope"></i> Contact HR Team
    </a>
  </div>
  <div style="display:flex;flex-wrap:wrap;gap:2.5rem;justify-content:center;margin-top:3.5rem;" class="r-up">
    <?php foreach([['fas fa-shield-alt','256-bit SSL'],['fas fa-lock','CSRF Protected'],['fas fa-user-shield','Role-Based Access'],['fas fa-server','99% Uptime']] as [$ico,$lbl]): ?>
    <div style="display:flex;align-items:center;gap:.5rem;font-size:.75rem;color:var(--dimmer);font-weight:500;letter-spacing:.04em;">
      <i class="<?= $ico ?>" style="color:rgba(200,149,42,.5);font-size:.7rem;"></i><?= $lbl ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════════ -->
<footer class="footer">
  <div class="footer-inner">
    <div>
      <div class="footer-brand-name">SeamlessHR</div>
      <div class="footer-brand-sub">Candlelight Foundation · Platform v1.0</div>
      <p class="footer-tagline">Empowering the people who care for children with special needs. Built with purpose, precision and deep respect for the Foundation's mission.</p>
      <div class="footer-social">
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="mailto:hr@candlelightspecialneeds.org"><i class="fas fa-envelope"></i></a>
        <a href="https://candlelightspecialneeds.org" target="_blank"><i class="fas fa-globe"></i></a>
      </div>
    </div>
    <div>
      <div class="footer-col-head">Platform</div>
      <ul class="footer-links">
        <li><a href="login.php">Sign In</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#portals">Portals</a></li>
        <li><a href="#platform">Dashboard</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-head">Modules</div>
      <ul class="footer-links">
        <li><a href="login.php">Payroll</a></li>
        <li><a href="login.php">Attendance</a></li>
        <li><a href="login.php">Leave</a></li>
        <li><a href="login.php">Performance</a></li>
        <li><a href="login.php">Recruitment</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-head">Organisation</div>
      <ul class="footer-links">
        <li><a href="https://candlelightspecialneeds.org" target="_blank">CLSN Website</a></li>
        <li><a href="mailto:hr@candlelightspecialneeds.org">HR Contact</a></li>
        <li><a href="admin/index.php">Admin Portal</a></li>
        <li><a href="manager/index.php">Manager Portal</a></li>
        <li><a href="employee/index.php">HRIS Portal</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p class="footer-copy">© <?= date('Y') ?> Candlelight Foundation for Children with Special Needs. All rights reserved.</p>
    <span class="footer-credit">SeamlessHR Platform · Built By SdesignsAgency</span>
  </div>
</footer>


<!-- ══════════════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════════════ -->
<script>
// ── Custom cursor ─────────────────────────────────────────────
const dot  = document.getElementById('curDot');
const ring = document.getElementById('curRing');
let mx=0, my=0, rx=0, ry=0;
document.addEventListener('mousemove', e => { mx=e.clientX; my=e.clientY; });
(function curAnim() {
  dot.style.left  = mx+'px'; dot.style.top  = my+'px';
  rx += (mx-rx)*.1; ry += (my-ry)*.1;
  ring.style.left = rx+'px'; ring.style.top = ry+'px';
  requestAnimationFrame(curAnim);
})();
document.querySelectorAll('a,button,.feature-cell,.role-block,.role-tab').forEach(el => {
  el.addEventListener('mouseenter', () => ring.classList.add('hover'));
  el.addEventListener('mouseleave', () => ring.classList.remove('hover'));
});

// ── Navbar scroll ─────────────────────────────────────────────
const nav = document.getElementById('nav');
window.addEventListener('scroll', () => nav.classList.toggle('stuck', scrollY > 80));

// ── Splide hero ───────────────────────────────────────────────
const splide = new Splide('#heroSplide', {
  type:        'fade',
  speed:       1000,
  interval:    6000,
  autoplay:    true,
  pauseOnHover:false,
  rewind:      true,
  arrows:      true,
  pagination:  true,
  lazyLoad:    'nearby',
  easing:      'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
});

const counter = document.getElementById('slideCounter');
const pads = ['01','02','03','04'];
splide.on('moved', idx => {
  counter.innerHTML = `<span class="current">${pads[idx]}</span> / 04`;
});
splide.mount();

// Role tab click → open login
document.querySelectorAll('.role-tab').forEach(tab => {
  tab.addEventListener('click', () => window.location.href = 'login.php');
});

// ── GSAP + ScrollTrigger ──────────────────────────────────────
gsap.registerPlugin(ScrollTrigger, CustomEase);
CustomEase.create('silk', 'M0,0 C0.25,0.46 0.45,0.94 1,1');

// Stats bar counter
document.querySelectorAll('.stats-bar-num').forEach(el => {
  const text = el.textContent;
  const num  = parseInt(text);
  const sfx  = text.replace(/[0-9]/g,'');
  ScrollTrigger.create({
    trigger: el,
    start: 'top 90%',
    once: true,
    onEnter: () => {
      gsap.fromTo({v:0},{v:num},{
        v:num, duration:2, ease:'power2.out',
        onUpdate() { el.textContent = Math.round(this.targets()[0].v)+sfx; }
      });
    }
  });
});

// Generic reveal
function reveal(sel, vars, trigger) {
  document.querySelectorAll(sel).forEach((el, i) => {
    gsap.to(el, {
      ...vars,
      duration: .85,
      ease: 'power3.out',
      delay: i * .08,
      scrollTrigger: { trigger: el, start:'top 88%', once:true }
    });
  });
}

reveal('.r-up',    { opacity:1, y:0 },    '.r-up');
reveal('.r-left',  { opacity:1, x:0 },    '.r-left');
reveal('.r-right', { opacity:1, x:0 },    '.r-right');
reveal('.r-scale', { opacity:1, scale:1 }, '.r-scale');
reveal('.r-fade',  { opacity:1 },          '.r-fade');

// Set initial states
gsap.set('.r-up',    { opacity:0, y:50 });
gsap.set('.r-left',  { opacity:0, x:-40 });
gsap.set('.r-right', { opacity:0, x:40 });
gsap.set('.r-scale', { opacity:0, scale:.94 });
gsap.set('.r-fade',  { opacity:0 });

// Feature cell hover depth
document.querySelectorAll('.feature-cell').forEach(cell => {
  cell.addEventListener('mouseenter', () => gsap.to(cell, { y:-4, duration:.3, ease:'power2.out' }));
  cell.addEventListener('mouseleave', () => gsap.to(cell, { y:0,  duration:.4, ease:'power2.out' }));
});

// Parallax on stats bar
gsap.to('.hero-cut svg', {
  yPercent: -30,
  scrollTrigger: { trigger:'.hero', start:'bottom bottom', end:'bottom top', scrub:1 }
});

// Ticker duplicate check
const track = document.getElementById('tickerTrack');
if (track) {
  // Ensure seamless loop by cloning if needed
  const w = track.scrollWidth / 2;
  track.style.setProperty('--ticker-w', w+'px');
}

// Navbar entrance animation
gsap.from('nav', { y:-80, opacity:0, duration:.8, ease:'power3.out', delay:.1 });
</script>

</body>
</html>