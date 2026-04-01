<?php
require_once 'includes/config.php';
// If already logged in redirect to correct page
if (!empty($_SESSION['user_id'])) {
  if ($_SESSION['role'] === 'admin') header('Location: pages/admin-panel.php');
  else header('Location: pages/catalog.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Poornima Digital Library — Login</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800;900&family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════════
   SOLARIS — PREMIUM LIBRARY UI v3
   Concept: Deep cosmic dark + vivid coral/teal/gold
   Fonts: Clash Display · Cabinet Grotesk · JetBrains
══════════════════════════════════════════════════ */
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800;900&family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

:root {
  /* ── Brand colors ── */
  --coral:   #ff6b6b;
  --teal:    #4ecdc4;
  --gold:    #ffd93d;
  --purple:  #a78bfa;
  --blue:    #60a5fa;
  --green:   #34d399;
  --pink:    #f472b6;
  --orange:  #fb923c;

  /* ── Legacy aliases (keeps all feature CSS working) ── */
  --a1: #a78bfa; --a2: #60a5fa; --a3: #4ecdc4; --a4: #34d399;
  --a5: #ffd93d; --a6: #ff6b6b; --a7: #f472b6;
  --neon-cyan:#4ecdc4; --neon-pink:#f472b6; --neon-green:#34d399;
  --neon-purple:#a78bfa; --neon-orange:#fb923c; --neon-yellow:#ffd93d; --neon-blue:#60a5fa;

  /* ── Surfaces ── */
  --bg-deep:  #080b14;
  --bg-dark:  #0c1120;
  --bg-card:  #111827;
  --bg-card2: #0d1424;
  --bg-glass: rgba(17,24,39,0.7);

  /* ── Borders ── */
  --border:       rgba(167,139,250,0.15);
  --border2:      rgba(78,205,196,0.12);
  --border3:      rgba(255,255,255,0.05);
  --border-glow:  rgba(167,139,250,0.35);

  /* ── Text ── */
  --text:     #f1f5f9;
  --text-dim: #64748b;
  --muted:    #1e293b;

  --sidebar-w: 268px;
  --radius-xl: 18px;
  --radius-lg: 12px;
  --radius-md: 8px;
  --radius-sm: 5px;
  --ease: cubic-bezier(0.4,0,0.2,1);
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}

body {
  font-family:'Space Grotesk',sans-serif;
  background:var(--bg-deep);
  color:var(--text);
  overflow-x:hidden;
  min-height:100vh;
}

/* ── COSMIC BACKGROUND ── */
body::before {
  content:'';
  position:fixed;inset:0;z-index:0;pointer-events:none;
  background:
    radial-gradient(ellipse 90% 70% at -5% 0%,   rgba(167,139,250,0.14) 0%,transparent 50%),
    radial-gradient(ellipse 70% 60% at 105% 100%, rgba(78,205,196,0.12)  0%,transparent 50%),
    radial-gradient(ellipse 50% 40% at 100% 0%,   rgba(255,107,107,0.08) 0%,transparent 50%),
    radial-gradient(ellipse 40% 30% at 0%   100%, rgba(255,217,61,0.06)  0%,transparent 50%),
    radial-gradient(ellipse 30% 25% at 50%  50%,  rgba(96,165,250,0.04)  0%,transparent 60%);
}

/* ── DOT GRID ── */
body::after {
  content:'';
  position:fixed;inset:0;z-index:0;pointer-events:none;
  background-image:radial-gradient(rgba(167,139,250,0.12) 1px,transparent 1px);
  background-size:32px 32px;
}

/* ══════════ ANIMATIONS ══════════ */
/* Performance optimized */
@keyframes fadeUp    {from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeIn    {from{opacity:0}to{opacity:1}}
@keyframes scaleIn   {from{opacity:0;transform:scale(0.93) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}
@keyframes spin      {to{transform:rotate(360deg)}}
@keyframes float     {0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes floatSlow {0%,100%{transform:translateY(0) rotate(0deg)}50%{transform:translateY(-14px) rotate(3deg)}}
@keyframes pulse     {0%,100%{opacity:1}50%{opacity:.35}}
@keyframes aurora    {0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
@keyframes shimmer   {0%{background-position:-500px 0}100%{background-position:500px 0}}
@keyframes toastIn   {from{opacity:0;transform:translateX(40px) scale(0.9)}to{opacity:1;transform:translateX(0) scale(1)}}
@keyframes toastOut  {from{opacity:1}to{opacity:0;transform:translateX(40px)}}
@keyframes orb1      {0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(60px,-40px) scale(1.08)}66%{transform:translate(-40px,30px) scale(0.94)}}
@keyframes orb2      {0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(-50px,55px) scale(1.05)}66%{transform:translate(65px,-20px) scale(0.92)}}
@keyframes gridMove  {from{background-position:0 0}to{background-position:32px 32px}}
@keyframes beam      {0%,100%{opacity:0.4;transform:scaleY(1)}50%{opacity:0.7;transform:scaleY(1.01)}}
@keyframes countUp   {from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
@keyframes borderRun {
  0%   {box-shadow:2px 0 0 0 var(--coral) inset}
  25%  {box-shadow:0 2px 0 0 var(--teal) inset}
  50%  {box-shadow:-2px 0 0 0 var(--purple) inset}
  75%  {box-shadow:0 -2px 0 0 var(--gold) inset}
  100% {box-shadow:2px 0 0 0 var(--coral) inset}
}
@keyframes gradientShift {
  0%  {background-position:0% 50%}
  50% {background-position:100% 50%}
  100%{background-position:0% 50%}
}

/* ══════════════════════════════════════════
   LOGIN PAGE
══════════════════════════════════════════ */
#loginOverlay {
  position:fixed;inset:0;z-index:9999;
  display:flex;align-items:stretch;
  background:var(--bg-deep);overflow:hidden;
}

#loginOverlay::before {
  content:'';position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(167,139,250,0.05) 1px,transparent 1px),
    linear-gradient(90deg,rgba(167,139,250,0.05) 1px,transparent 1px);
  background-size:40px 40px;
  animation:gridMove 20s linear infinite;
}

.orb{position:absolute;border-radius:50%;pointer-events:none;will-change:transform}
.orb-1{width:400px;height:400px;background:radial-gradient(circle,rgba(167,139,250,0.32) 0%,transparent 65%);top:-220px;left:-180px;animation:orb1 20s ease-in-out infinite;opacity:0.75}
.orb-2{width:320px;height:320px;background:radial-gradient(circle,rgba(78,205,196,0.26) 0%,transparent 65%);bottom:-180px;right:-120px;animation:orb2 25s ease-in-out infinite;opacity:0.65}
.orb-3{width:240px;height:240px;background:radial-gradient(circle,rgba(255,107,107,0.18) 0%,transparent 65%);top:50%;left:50%;transform:translate(-50%,-50%);animation:floatSlow 13s ease-in-out infinite;opacity:0.55}

.login-wrap {
  position:relative;z-index:2;
  display:flex;width:100%;height:100vh;
  border-radius:0;overflow:hidden;
  border:none;box-shadow:none;
  animation:fadeIn 0.5s ease both;
}

/* ── LEFT PANEL ── */
.login-left {
  width:38%;flex-shrink:0;
  background:linear-gradient(160deg,#060210 0%,#0a0528 45%,#030e18 100%);
  padding:4rem 3rem;
  position:relative;overflow:hidden;min-width:320px;
  display:flex;flex-direction:column;justify-content:center;
  border-right:1px solid rgba(167,139,250,0.15);
}

.login-left::before {
  content:'';position:absolute;top:0;left:0;right:0;height:3px;
  background:linear-gradient(90deg,var(--coral),var(--teal),var(--gold),var(--purple),var(--coral));
  background-size:300% 100%;
  animation:aurora 6s linear infinite;
}

.login-left::after {
  content:'';position:absolute;bottom:-80px;right:-80px;
  width:260px;height:260px;border-radius:50%;
  background:radial-gradient(circle,rgba(167,139,250,0.18),transparent 70%);
  pointer-events:none;
}

.neon-title {
  font-family:'Syne',sans-serif;
  font-size:2.2rem;font-weight:900;line-height:1.15;
  margin-bottom:1.5rem;
  background:linear-gradient(135deg,#fda4af,#a5f3fc,#bbf7d0,#fde68a,#fda4af);
  background-size:300% 300%;
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  animation:gradientShift 6s ease infinite;
}

.login-left .book-emoji {
  font-size:5.5rem;margin-bottom:2rem;display:block;
  animation:float 3s ease-in-out infinite;
  filter:drop-shadow(0 0 24px rgba(167,139,250,0.7)) drop-shadow(0 0 48px rgba(78,205,196,0.4));
}
.login-left p{font-size:15px;color:var(--text-dim);line-height:2;margin-bottom:2.5rem}

.cred-card {
  background:rgba(167,139,250,0.06);
  border:1px solid rgba(167,139,250,0.15);
  border-radius:var(--radius-lg);
  padding:20px 22px;
  position:relative;overflow:hidden;
}
.cred-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:1px;
  background:linear-gradient(90deg,transparent,rgba(167,139,250,0.5),rgba(78,205,196,0.4),transparent);
}
.cred-card b{font-size:9px;letter-spacing:2.5px;text-transform:uppercase;color:#c4b5fd;display:block;margin-bottom:10px}
.cred-row{
  display:flex;justify-content:space-between;padding:7px 0;
  font-size:12px;color:var(--text-dim);
  border-bottom:1px solid rgba(255,255,255,0.04);
  cursor:pointer;transition:all 0.2s var(--ease);
}
.cred-row:last-child{border-bottom:none}
.cred-row:hover{color:var(--text);padding-left:4px}
.cred-row .pill{
  background:rgba(167,139,250,0.14);color:#c4b5fd;
  padding:2px 12px;border-radius:20px;font-size:11px;
  font-family:'JetBrains Mono',monospace;
  border:1px solid rgba(167,139,250,0.22);
  transition:all 0.2s;
}
.cred-row:hover .pill{background:rgba(167,139,250,0.25)}

/* ── RIGHT PANEL ── */
.login-right {
  flex:1;
  background:transparent;
  padding:0;
  display:flex;
  align-items:stretch;
  position:relative;
  overflow:hidden;
}

/* Sign In - full right panel centered */
#loginBox {
  flex:1;
  padding:4rem 6rem;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  overflow-y:auto;
  background:rgba(8,10,22,0.95);
  position:relative;
}
#loginBox > * {
  width:100%;
  max-width:460px;
}

/* Register - overlay on top when active */
#registerBox {
  position:fixed;
  inset:0;
  z-index:500;
  padding:0;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  background:rgba(5,7,15,0.97);
  overflow-y:auto;
}
#registerBox > *:not(h2):not(.sub):not(.form-alert) {
  width:100%;
  max-width:460px;
}
#registerBox h2, #registerBox .sub, #registerBox .form-alert {
  width:100%;
  max-width:460px;
}

#loginBox.hidden { display:none !important; }
#registerBox.hidden { display:none !important; }

.login-right::before{
  content:'';position:absolute;inset:0;pointer-events:none;
  background:radial-gradient(ellipse 70% 50% at 50% 0%,rgba(167,139,250,0.04),transparent 60%);
}

.login-right h2{
  font-family:'Syne',sans-serif;
  font-size:1.6rem;font-weight:900;margin-bottom:10px;letter-spacing:-0.5px;
  background:linear-gradient(135deg,#fff 50%,#c4b5fd);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.login-right .sub{font-size:15px;color:var(--text-dim);margin-bottom:2.5rem}

.inp-wrap{margin-bottom:1.4rem}
.inp-wrap label{
  display:block;font-size:11px;font-weight:700;
  color:var(--teal);margin-bottom:9px;letter-spacing:2px;text-transform:uppercase;
}
.inp-field{position:relative}
.inp-field i{
  position:absolute;left:15px;top:50%;transform:translateY(-50%);
  color:var(--text-dim);font-size:13px;pointer-events:none;transition:all 0.25s;
}
.inp-field input{
  width:100%;padding:17px 17px 17px 48px;
  background:rgba(255,255,255,0.03);
  border:1px solid rgba(255,255,255,0.07);
  border-radius:var(--radius-lg);font-size:15px;font-family:inherit;
  color:white;transition:all 0.25s var(--ease);
}
.inp-field input::placeholder{color:rgba(100,116,139,0.55)}
.inp-field input:focus{
  outline:none;border-color:rgba(167,139,250,0.45);
  background:rgba(167,139,250,0.05);
  box-shadow:0 0 0 3px rgba(167,139,250,0.1),0 0 20px rgba(167,139,250,0.07);
}
.inp-field:focus-within i{color:var(--purple)}

.btn-neon{
  width:100%;padding:18px;margin-top:0.8rem;
  background:linear-gradient(135deg,rgba(167,139,250,0.2),rgba(78,205,196,0.12));
  border:1px solid rgba(167,139,250,0.35);
  border-radius:var(--radius-lg);color:white;
  font-family:'Syne',sans-serif;font-size:14px;font-weight:800;
  cursor:pointer;letter-spacing:3px;text-transform:uppercase;
  transition:all 0.25s var(--ease);position:relative;overflow:hidden;
  box-shadow:0 0 20px rgba(167,139,250,0.12);
}
.btn-neon::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(167,139,250,0.35),rgba(78,205,196,0.2));
  opacity:0;transition:opacity 0.3s;
}
.btn-neon:hover{
  transform:translateY(-2px);
  box-shadow:0 0 30px rgba(167,139,250,0.4),0 0 60px rgba(78,205,196,0.15);
  border-color:rgba(167,139,250,0.6);
}
.btn-neon:hover::before{opacity:1}

.toggle-link{text-align:center;margin-top:1.2rem;font-size:13px;color:var(--text-dim)}
.toggle-link a{color:var(--coral);cursor:pointer;font-weight:600;text-decoration:none;transition:all 0.2s}
.toggle-link a:hover{color:#ffa8a8;text-shadow:0 0 10px rgba(255,107,107,0.5)}
.form-alert{padding:12px 16px;border-radius:var(--radius-lg);font-size:13px;margin-bottom:1rem;display:none;animation:fadeUp 0.3s ease}
.form-alert.err{background:rgba(255,107,107,0.08);color:#fca5a5;border:1px solid rgba(255,107,107,0.2)}
.form-alert.ok {background:rgba(52,211,153,0.08);color:#6ee7b7;border:1px solid rgba(52,211,153,0.2)}

.btn-google{
  width:100%;padding:17px;margin-bottom:1.2rem;
  background:rgba(255,255,255,0.97);
  border:none;border-radius:var(--radius-lg);
  display:flex;align-items:center;justify-content:center;gap:12px;
  font-size:15px;font-weight:700;font-family:'Space Grotesk',sans-serif;
  color:#1a1a2e;cursor:pointer;
  box-shadow:0 4px 24px rgba(0,0,0,0.4);
  transition:all 0.25s var(--ease);
}
.btn-google:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,0.5)}
.btn-google:disabled{opacity:.6;cursor:not-allowed;transform:none}
.login-divider{
  display:flex;align-items:center;gap:12px;
  margin:.8rem 0;color:var(--text-dim);font-size:10px;letter-spacing:3px;
}
.login-divider::before,.login-divider::after{content:'';flex:1;height:1px;background:rgba(255,255,255,0.05)}

/* ══════════════════════════════════════════
   APP LAYOUT
══════════════════════════════════════════ */
.app{display:flex;min-height:100vh;position:relative;z-index:1}

/* ══════════════════════════════════════════
   SIDEBAR
══════════════════════════════════════════ */
aside{
  width:var(--sidebar-w);
  background:linear-gradient(180deg,rgba(5,4,18,0.99) 0%,rgba(3,7,16,0.99) 100%);
  border-right:1px solid rgba(167,139,250,0.1);
  position:fixed;height:100vh;
  display:flex;flex-direction:column;
  z-index:100;
  transition:transform 0.35s var(--ease);
  
}

/* Animated side beam */
aside::after{
  content:'';
  position:absolute;right:0;top:0;bottom:0;width:1px;
  background:linear-gradient(to bottom,
    transparent 0%,
    rgba(255,107,107,0.4) 20%,
    rgba(167,139,250,0.5) 40%,
    rgba(78,205,196,0.4) 60%,
    rgba(255,217,61,0.3) 80%,
    transparent 100%);
  animation:beam 8s ease-in-out infinite;
}

.sidebar-logo{
  padding:1.8rem 1.4rem 1.4rem;
  border-bottom:1px solid rgba(255,255,255,0.04);
  text-align:center;position:relative;
}
.sidebar-logo::after{
  content:'';position:absolute;bottom:0;left:15%;right:15%;height:1px;
  background:linear-gradient(90deg,transparent,rgba(167,139,250,0.4),rgba(78,205,196,0.3),transparent);
}
.sidebar-logo img{
  width:52px;border-radius:12px;margin-bottom:10px;
  box-shadow:0 0 20px rgba(167,139,250,0.5),0 0 40px rgba(78,205,196,0.15);
  border:1px solid rgba(167,139,250,0.25);
}
.logo-brand{
  font-family:'Syne',sans-serif;
  font-size:1rem;font-weight:900;letter-spacing:2px;
  background:linear-gradient(135deg,var(--coral),var(--teal),var(--gold),var(--purple));
  background-size:300% 100%;
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  animation:aurora 7s linear infinite;
}
.logo-sub{font-size:9px;letter-spacing:2px;color:var(--text-dim);text-transform:uppercase;margin-top:3px}

.sidebar-nav{flex:1;padding:1.2rem .9rem;overflow-y:auto}
.sidebar-nav::-webkit-scrollbar{width:0}

.nav-section{
  font-size:9px;font-weight:700;letter-spacing:3px;text-transform:uppercase;
  color:rgba(167,139,250,0.3);padding:0 12px;margin:1.2rem 0 6px;
  display:flex;align-items:center;gap:8px;
}
.nav-section::after{content:'';flex:1;height:1px;background:rgba(167,139,250,0.08)}

.nav-item{
  display:flex;align-items:center;gap:12px;
  padding:11px 14px;border-radius:var(--radius-md);cursor:pointer;
  color:var(--text-dim);font-size:13px;font-weight:500;
  margin-bottom:2px;transition:all 0.2s var(--ease);
  border:1px solid transparent;
}
.nav-item:hover{
  color:white;background:rgba(167,139,250,0.07);
  border-color:rgba(167,139,250,0.1);transform:translateX(4px);
}
.nav-item.active{
  background:linear-gradient(135deg,rgba(167,139,250,0.14),rgba(78,205,196,0.07));
  color:#c4b5fd;font-weight:600;
  border-color:rgba(167,139,250,0.18);
  box-shadow:0 0 20px rgba(167,139,250,0.07);
}
.nav-item.active::before{
  content:'';position:absolute;left:0;top:22%;bottom:22%;
  width:3px;border-radius:0 3px 3px 0;
  background:linear-gradient(to bottom,var(--coral),var(--teal));
  box-shadow:0 0 8px rgba(255,107,107,0.6);
}
.nav-item i{width:18px;text-align:center;font-size:14px;flex-shrink:0}
.nav-badge{
  margin-left:auto;color:white;
  font-size:9px;font-weight:700;padding:2px 7px;border-radius:20px;
  animation:pulse 2s infinite;
}

.sidebar-footer{padding:1rem .9rem;border-top:1px solid rgba(255,255,255,0.04)}
.user-chip{
  display:flex;align-items:center;gap:10px;
  background:rgba(167,139,250,0.05);
  border:1px solid rgba(167,139,250,0.1);
  border-radius:12px;padding:10px 12px;margin-bottom:10px;
  transition:all 0.2s;
}
.user-chip:hover{background:rgba(167,139,250,0.09);border-color:rgba(167,139,250,0.18)}
.user-avatar{
  width:36px;height:36px;border-radius:10px;flex-shrink:0;
  background:linear-gradient(135deg,var(--coral),var(--purple));
  display:flex;align-items:center;justify-content:center;
  font-family:'Syne',sans-serif;font-weight:900;font-size:16px;color:white;
  box-shadow:0 0 16px rgba(255,107,107,0.4);
}
.user-info .uname{font-size:13px;font-weight:600;color:white}
.user-info .urole{font-size:10px;color:#c4b5fd;letter-spacing:1px;text-transform:uppercase}
.btn-logout{
  width:100%;padding:10px;
  background:rgba(255,107,107,0.06);color:#fca5a5;
  border:1px solid rgba(255,107,107,0.15);border-radius:10px;
  font-size:12px;font-weight:600;font-family:'Syne',sans-serif;letter-spacing:1px;
  cursor:pointer;transition:all 0.2s;text-transform:uppercase;
  display:flex;align-items:center;justify-content:center;gap:8px;
}
.btn-logout:hover{background:rgba(255,107,107,0.14);box-shadow:0 0 20px rgba(255,107,107,0.15);color:#fecaca}

.menu-toggle{
  display:none;position:fixed;top:14px;left:14px;z-index:200;
  width:42px;height:42px;
  background:rgba(167,139,250,0.14);
  border:1px solid rgba(167,139,250,0.28);
  border-radius:10px;cursor:pointer;color:#c4b5fd;font-size:16px;
  align-items:center;justify-content:center;
  
}
.sidebar-overlay{display:none;position:fixed;inset:0;z-index:99;background:rgba(0,0,0,0.85);backdrop-filter:blur(8px)}

/* ══════════════════════════════════════════
   MAIN CONTENT
══════════════════════════════════════════ */
main{flex:1;margin-left:var(--sidebar-w);padding:2.5rem 2.8rem 5rem;position:relative;contain:layout style}

/* Animated top rainbow bar */
main::before{
  content:'';
  position:fixed;top:0;left:var(--sidebar-w);right:0;height:2px;
  background:linear-gradient(90deg,var(--coral),var(--gold),var(--teal),var(--purple),var(--pink),var(--coral));
  background-size:400% 100%;
  z-index:50;animation:aurora 8s linear infinite;
}

.page-header{margin-bottom:2.5rem;animation:fadeUp 0.5s ease both}
.page-header h2{
  font-family:'Syne',sans-serif;
  font-size:1.9rem;font-weight:900;color:white;
  margin-bottom:5px;letter-spacing:-0.5px;
  display:flex;align-items:center;gap:10px;
}
.page-header h2 .emoji{filter:drop-shadow(0 0 8px rgba(167,139,250,0.7))}
.page-header p{font-size:13px;color:var(--text-dim)}

/* ── SEARCH ── */
.search-wrap{position:relative;margin-bottom:2rem;animation:fadeUp 0.5s 0.1s ease both}
.search-wrap i{position:absolute;left:18px;top:50%;transform:translateY(-50%);color:#c4b5fd;font-size:15px;pointer-events:none}
.search-bar{
  width:100%;padding:15px 18px 15px 50px;
  background:rgba(167,139,250,0.04);
  border:1px solid rgba(167,139,250,0.14);
  border-radius:var(--radius-lg);font-size:14px;font-family:inherit;
  color:white;transition:all 0.25s var(--ease);
}
.search-bar::placeholder{color:rgba(100,116,139,0.5)}
.search-bar:focus{
  outline:none;border-color:rgba(167,139,250,0.4);
  background:rgba(167,139,250,0.07);
  box-shadow:0 0 0 3px rgba(167,139,250,0.1),0 0 30px rgba(167,139,250,0.07);
}

/* ══════════════════════════════════════════
   BOOK CARDS
══════════════════════════════════════════ */
.book-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:20px}

.book-card{
  background:linear-gradient(145deg,rgba(10,12,28,0.95),rgba(6,8,18,0.98));
  border-radius:var(--radius-xl);overflow:hidden;
  display:flex;flex-direction:column;
  border:1px solid var(--card-color,rgba(167,139,250,0.18));
  transition:all 0.35s var(--ease);
  animation:fadeUp 0.5s ease both;
  position:relative;
}
.book-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:2px;
  background:var(--card-color,var(--purple));
  box-shadow:0 0 12px var(--card-color,rgba(167,139,250,0.5));
}
.book-card::after{
  content:'';position:absolute;inset:0;border-radius:var(--radius-xl);
  background:linear-gradient(135deg,rgba(255,255,255,0.025) 0%,transparent 60%);
  pointer-events:none;
}
.book-card:hover{
  transform:translateY(-10px) scale(1.02);
  border-color:var(--card-color,rgba(167,139,250,0.5));
  box-shadow:0 24px 60px rgba(0,0,0,0.6),0 0 0 1px rgba(255,255,255,0.04),0 0 40px color-mix(in srgb,var(--card-color,var(--purple)) 20%,transparent);
}

.book-img-wrap{position:relative;overflow:hidden;height:220px}
.book-img{width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;background:var(--bg-card)}
.book-card:hover .book-img{transform:scale(1.08)}
.book-overlay{
  position:absolute;inset:0;
  background:linear-gradient(to top,rgba(2,4,10,0.98) 0%,rgba(2,4,10,0.45) 55%,transparent 100%);
  opacity:0;transition:opacity 0.35s;
  display:flex;align-items:flex-end;padding:16px;
}
.book-card:hover .book-overlay{opacity:1}
.overlay-loc{color:white;font-size:12px;display:flex;align-items:center;gap:6px}
.overlay-loc i{color:var(--teal)}

.genre-tag{
  position:absolute;top:12px;left:12px;
  background:rgba(2,4,10,0.88);backdrop-filter:blur(12px);
  border:1px solid var(--card-color,rgba(167,139,250,0.4));
  color:var(--card-color,#c4b5fd);
  font-size:9px;font-weight:700;padding:4px 10px;border-radius:20px;
  letter-spacing:1.5px;text-transform:uppercase;
}

.book-body{padding:16px;flex:1;display:flex;flex-direction:column}
.book-course{font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--card-color,#c4b5fd);margin-bottom:6px}
.book-title{font-family:'Syne',sans-serif;font-size:15px;font-weight:700;color:white;line-height:1.3;margin-bottom:8px}
.book-meta{font-size:11px;color:var(--text-dim);display:flex;align-items:center;gap:5px;margin-bottom:10px}

.stock-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;margin-bottom:14px}
.stock-ok {background:rgba(52,211,153,0.1); color:#34d399;border:1px solid rgba(52,211,153,0.2)}
.stock-low{background:rgba(255,217,61,0.1); color:#ffd93d;border:1px solid rgba(255,217,61,0.2)}
.stock-out{background:rgba(255,107,107,0.1);color:#ff6b6b;border:1px solid rgba(255,107,107,0.2)}

.btn-card{
  margin-top:auto;width:100%;padding:11px;
  background:rgba(255,255,255,0.02);
  border:1px solid var(--card-color,rgba(167,139,250,0.22));
  border-radius:var(--radius-md);
  color:var(--card-color,#c4b5fd);
  font-size:11px;font-weight:700;font-family:'Syne',sans-serif;letter-spacing:1.5px;
  cursor:pointer;text-transform:uppercase;transition:all 0.25s var(--ease);
  display:flex;align-items:center;justify-content:center;gap:7px;
  position:relative;overflow:hidden;
}
.btn-card::before{
  content:'';position:absolute;inset:0;
  background:var(--card-color,rgba(167,139,250,0.28));
  transform:scaleX(0);transform-origin:left;
  transition:transform 0.3s var(--ease);
}
.btn-card:hover::before{transform:scaleX(1)}
.btn-card:hover:not(:disabled){color:white;box-shadow:0 0 18px color-mix(in srgb,var(--card-color,var(--purple)) 35%,transparent)}
.btn-card span,.btn-card i{position:relative;z-index:1}
.btn-card:disabled{opacity:0.3;cursor:not-allowed}
.btn-card-del{border-color:rgba(255,107,107,0.25);color:#ff6b6b}
.btn-card-del::before{background:rgba(255,107,107,0.28)}

/* ══════════════════════════════════════════
   STAT CARDS
══════════════════════════════════════════ */
.stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin-bottom:2.5rem}
.stat-card{
  background:linear-gradient(145deg,rgba(10,12,28,0.92),rgba(6,8,18,0.96));
  border-radius:var(--radius-lg);padding:1.5rem;
  animation:fadeUp 0.5s ease both;
  border:1px solid;position:relative;overflow:hidden;
  transition:all 0.25s var(--ease);
}
.stat-card:hover{transform:translateY(-4px)}
.stat-card.sc{border-color:rgba(78,205,196,0.18);box-shadow:0 0 24px rgba(78,205,196,0.05)}
.stat-card.sg{border-color:rgba(52,211,153,0.18);box-shadow:0 0 24px rgba(52,211,153,0.05)}
.stat-card.sp{border-color:rgba(255,107,107,0.18);box-shadow:0 0 24px rgba(255,107,107,0.05)}
.stat-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:2px;
}
.stat-card.sc::before{background:linear-gradient(90deg,transparent,var(--teal),transparent)}
.stat-card.sg::before{background:linear-gradient(90deg,transparent,var(--green),transparent)}
.stat-card.sp::before{background:linear-gradient(90deg,transparent,var(--coral),transparent)}
.stat-card::after{content:'';position:absolute;right:-20px;bottom:-20px;width:90px;height:90px;border-radius:50%;filter:blur(30px)}
.stat-card.sc::after{background:var(--teal);opacity:0.1}
.stat-card.sg::after{background:var(--green);opacity:0.1}
.stat-card.sp::after{background:var(--coral);opacity:0.1}

.stat-icon-wrap{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px}
.si-c{background:rgba(78,205,196,0.1); color:var(--teal); box-shadow:0 0 12px rgba(78,205,196,0.2)}
.si-g{background:rgba(52,211,153,0.1); color:var(--green);box-shadow:0 0 12px rgba(52,211,153,0.2)}
.si-p{background:rgba(255,107,107,0.1);color:var(--coral);box-shadow:0 0 12px rgba(255,107,107,0.2)}

.stat-val{font-family:'Syne',sans-serif;font-size:2.4rem;font-weight:900;color:white;line-height:1;margin-bottom:4px;animation:countUp 0.5s ease both}
.stat-lbl{font-size:11px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase}

/* ══════════════════════════════════════════
   CARDS
══════════════════════════════════════════ */
.card{
  background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));
  border-radius:var(--radius-xl);padding:2rem;margin-bottom:2rem;
  border:1px solid rgba(167,139,250,0.1);
  box-shadow:0 0 40px rgba(167,139,250,0.03);
  animation:fadeUp 0.5s ease both;position:relative;overflow:hidden;
  
}
.card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:1px;
  background:linear-gradient(90deg,transparent,rgba(255,107,107,0.4),rgba(167,139,250,0.4),rgba(78,205,196,0.3),transparent);
}
.card h3{
  font-family:'Syne',sans-serif;
  font-size:.9rem;font-weight:700;color:#c4b5fd;letter-spacing:1px;
  margin-bottom:1.4rem;display:flex;align-items:center;gap:10px;
}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:1rem}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group label{font-size:9px;font-weight:700;color:var(--teal);letter-spacing:2px;text-transform:uppercase}
.form-group input,.form-group select{
  padding:11px 14px;
  background:rgba(255,255,255,0.03);
  border:1px solid rgba(255,255,255,0.07);
  border-radius:var(--radius-md);color:white;font-family:inherit;font-size:13px;
  transition:all 0.2s;
}
.form-group input:focus,.form-group select:focus{
  outline:none;border-color:rgba(167,139,250,0.35);
  background:rgba(167,139,250,0.05);
  box-shadow:0 0 0 3px rgba(167,139,250,0.08);
}
.form-group select option{background:var(--bg-card)}

/* ── BUTTONS ── */
.btn{
  display:inline-flex;align-items:center;gap:7px;
  padding:10px 20px;border-radius:var(--radius-md);
  font-size:12px;font-weight:700;font-family:'Syne',sans-serif;
  cursor:pointer;transition:all 0.2s var(--ease);
  border:1px solid;letter-spacing:.5px;text-transform:uppercase;
  position:relative;overflow:hidden;
}
.btn-full{width:100%;justify-content:center}
.btn-g{background:rgba(52,211,153,0.08);color:#34d399;border-color:rgba(52,211,153,0.22)}
.btn-g:hover{background:rgba(52,211,153,0.18);box-shadow:0 0 20px rgba(52,211,153,0.2);transform:translateY(-1px)}
.btn-p{background:rgba(255,107,107,0.08);color:#ff6b6b;border-color:rgba(255,107,107,0.22)}
.btn-p:hover{background:rgba(255,107,107,0.18);box-shadow:0 0 20px rgba(255,107,107,0.2);transform:translateY(-1px)}

/* ── TABLE ── */
.table-wrap{animation:fadeUp 0.4s ease both}
.table-responsive{
  overflow-x:auto;border-radius:var(--radius-lg);
  border:1px solid rgba(167,139,250,0.09);
  background:rgba(8,10,22,0.6);
}
table{width:100%;border-collapse:collapse}
thead{background:rgba(167,139,250,0.05)}
th{
  text-align:left;padding:14px 18px;
  font-size:10px;font-weight:700;letter-spacing:2px;
  text-transform:uppercase;color:#c4b5fd;
  border-bottom:1px solid rgba(167,139,250,0.09);white-space:nowrap;
}
td{
  padding:14px 18px;font-size:13px;color:var(--text);
  border-bottom:1px solid rgba(255,255,255,0.03);vertical-align:middle;
}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(167,139,250,0.03)}

/* ── BADGE ── */
.badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700}
.badge::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor}
.badge-pending {background:rgba(255,217,61,0.1); color:var(--gold);  border:1px solid rgba(255,217,61,0.2)}
.badge-approved{background:rgba(52,211,153,0.1); color:var(--green); border:1px solid rgba(52,211,153,0.2)}
.badge-denied  {background:rgba(255,107,107,0.1);color:var(--coral); border:1px solid rgba(255,107,107,0.2)}

/* ── MISC ── */
.form-alert-inline{padding:10px 14px;border-radius:var(--radius-md);font-size:13px;margin-bottom:1rem;display:none;animation:fadeUp 0.3s ease}
.spinner{display:inline-block;width:14px;height:14px;border:2px solid rgba(255,255,255,0.15);border-top-color:white;border-radius:50%;animation:spin 0.7s linear infinite}

.empty-state{text-align:center;padding:4rem 2rem;color:var(--text-dim);animation:fadeIn 0.5s ease}
.empty-icon{font-size:3.5rem;margin-bottom:1rem;display:block}
.empty-state h3{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:var(--text);margin-bottom:.5rem}
.empty-state p{font-size:13px}

.skeleton-card{background:var(--bg-card);border-radius:var(--radius-xl);overflow:hidden;border:1px solid var(--border3)}
.skeleton{background:linear-gradient(90deg,rgba(255,255,255,0.02) 25%,rgba(255,255,255,0.06) 50%,rgba(255,255,255,0.02) 75%);background-size:500px 100%;animation:shimmer 1.8s infinite;border-radius:6px}
.skeleton-img{height:220px;border-radius:0}
.skeleton-line{height:14px;margin:14px}
.skeleton-line.sm{width:60%;height:10px}

#toastContainer{position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:10px}
.toast-item{
  display:flex;align-items:center;gap:12px;
  padding:14px 18px;border-radius:var(--radius-lg);
  font-size:13px;font-weight:500;min-width:280px;max-width:360px;
  
  animation:toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1) both;
  border:1px solid;position:relative;overflow:hidden;
}
.toast-item::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:currentColor}
.toast-ok {background:rgba(52,211,153,0.1); color:#34d399;border-color:rgba(52,211,153,0.2); box-shadow:0 8px 32px rgba(0,0,0,0.5)}
.toast-err{background:rgba(255,107,107,0.1);color:#ff6b6b;border-color:rgba(255,107,107,0.2);box-shadow:0 8px 32px rgba(0,0,0,0.5)}
.toast-item.hiding{animation:toastOut 0.3s ease forwards}

::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:rgba(167,139,250,0.25);border-radius:3px}
::-webkit-scrollbar-thumb:hover{background:rgba(167,139,250,0.45)}
::selection{background:rgba(167,139,250,0.3);color:white}

/* ══════════════════════════════════════════
   AI RECOMMENDATIONS
══════════════════════════════════════════ */
.ai-mood-bar{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.15);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:2rem;animation:fadeUp .4s ease both;position:relative;overflow:hidden}
.ai-mood-bar::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(167,139,250,0.4),rgba(78,205,196,0.3),transparent)}
.mood-label{font-family:'Syne',sans-serif;font-size:.75rem;font-weight:700;color:#c4b5fd;letter-spacing:2px;margin-bottom:1rem;display:flex;align-items:center;gap:8px}
.mood-btns{display:flex;flex-wrap:wrap;gap:10px}
.mood-btn{padding:10px 20px;background:rgba(167,139,250,0.07);border:1px solid rgba(167,139,250,0.2);border-radius:30px;color:#c4b5fd;font-size:13px;font-weight:600;cursor:pointer;transition:all .25s var(--ease)}
.mood-btn:hover,.mood-btn.active{background:rgba(167,139,250,0.18);box-shadow:0 0 16px rgba(167,139,250,0.25);transform:translateY(-2px);border-color:rgba(167,139,250,0.4)}
.ai-rec-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px}
.ai-placeholder{grid-column:1/-1;text-align:center;padding:4rem 2rem;color:var(--text-dim)}
.ai-rec-card{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.18);border-radius:var(--radius-xl);padding:1.5rem;animation:fadeUp .4s ease both;position:relative;overflow:hidden;transition:all .3s var(--ease)}
.ai-rec-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--purple),var(--teal))}
.ai-rec-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px rgba(0,0,0,0.4),0 0 20px rgba(167,139,250,0.1)}
.ai-rec-emoji{font-size:2.5rem;margin-bottom:.8rem;display:block}
.ai-rec-title{font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:white;margin-bottom:4px}
.ai-rec-course{font-size:10px;letter-spacing:2px;color:#c4b5fd;margin-bottom:8px}
.ai-rec-why{font-size:12px;color:var(--text-dim);line-height:1.6;margin-bottom:1rem;font-style:italic}
.ai-match{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;color:var(--green);background:rgba(52,211,153,0.08);border:1px solid rgba(52,211,153,0.2);padding:3px 10px;border-radius:20px}

/* ══════════════════════════════════════════
   READING TIMER
══════════════════════════════════════════ */
.timer-layout{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start}
@media(max-width:768px){.timer-layout{grid-template-columns:1fr}}
.timer-card{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(78,205,196,0.15);border-radius:var(--radius-xl);padding:2rem;text-align:center;animation:fadeUp .4s ease both;position:relative;overflow:hidden}
.timer-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--coral),var(--teal),var(--purple))}
.timer-mode-tabs{display:flex;gap:8px;margin-bottom:1.5rem;justify-content:center;flex-wrap:wrap}
.tmode{padding:8px 16px;background:transparent;border:1px solid rgba(78,205,196,0.18);border-radius:20px;color:var(--text-dim);font-size:12px;font-weight:600;cursor:pointer;transition:all .2s}
.tmode.active,.tmode:hover{background:rgba(78,205,196,0.1);color:var(--teal);border-color:rgba(78,205,196,0.4)}
.timer-book-inp{width:100%;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:var(--radius-md);padding:10px 14px;color:white;font-size:13px;font-family:inherit;margin:8px 0 1.5rem;text-align:center;transition:all .2s}
.timer-book-inp:focus{outline:none;border-color:rgba(78,205,196,0.4)}
.timer-display{font-family:'Syne',sans-serif;font-size:5rem;font-weight:900;color:var(--teal);text-shadow:0 0 30px rgba(78,205,196,0.5);line-height:1;margin-bottom:.5rem;transition:color .3s}
.timer-display.break{color:var(--green);text-shadow:0 0 30px rgba(52,211,153,0.5)}
.timer-phase{font-size:11px;letter-spacing:3px;color:var(--text-dim);margin-bottom:1.2rem}
.timer-progress-wrap{height:4px;background:rgba(255,255,255,0.06);border-radius:2px;margin-bottom:1.5rem;overflow:hidden}
.timer-progress-bar{height:100%;width:0%;background:linear-gradient(90deg,var(--teal),var(--purple));border-radius:2px;transition:width .5s linear}
.timer-controls{display:flex;gap:12px;justify-content:center;margin-bottom:1rem}
.timer-btn{padding:12px 28px;background:transparent;border:1px solid var(--teal);border-radius:var(--radius-md);color:var(--teal);font-family:'Syne',sans-serif;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s}
.timer-btn:hover{background:rgba(78,205,196,0.1);box-shadow:0 0 16px rgba(78,205,196,0.25)}
.timer-btn-reset{border-color:rgba(255,107,107,0.4);color:var(--coral)}
.timer-btn-reset:hover{background:rgba(255,107,107,0.1);box-shadow:0 0 16px rgba(255,107,107,0.25)}
.timer-session-count{font-size:12px;color:var(--text-dim)}
.timer-stats-panel{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(52,211,153,0.12);border-radius:var(--radius-xl);padding:1.8rem;animation:fadeUp .4s .1s ease both;position:relative;overflow:hidden}
.timer-stats-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--green),var(--teal))}
.ts-title{font-family:'Syne',sans-serif;font-size:.7rem;font-weight:700;color:var(--green);letter-spacing:2px;margin-bottom:1rem;display:flex;align-items:center;gap:8px}
.ts-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.05);font-size:13px;color:var(--text-dim)}
.ts-row:last-of-type{border-bottom:none}
.xp-bar-wrap{margin-top:1rem}
.xp-bar-bg{height:8px;background:rgba(255,255,255,0.06);border-radius:4px;overflow:hidden}
.xp-bar-fill{height:100%;background:linear-gradient(90deg,var(--purple),var(--teal));border-radius:4px;transition:width .6s ease;width:0%}

/* ══════════════════════════════════════════
   LEADERBOARD
══════════════════════════════════════════ */
.lb-layout{display:flex;flex-direction:column;gap:2rem}
.lb-podium{display:flex;align-items:flex-end;justify-content:center;gap:0;margin-bottom:1rem}
.podium-item{display:flex;flex-direction:column;align-items:center;flex:1;max-width:160px}
.podium-crown{font-size:1.8rem;margin-bottom:4px}
.podium-avatar{width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,var(--coral),var(--purple));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:20px;font-weight:900;color:white;margin-bottom:8px;box-shadow:0 0 20px rgba(255,107,107,0.3)}
.podium-avatar.gold{background:linear-gradient(135deg,var(--gold),var(--orange));box-shadow:0 0 20px rgba(255,217,61,0.4)}
.podium-name{font-size:13px;font-weight:600;color:white;margin-bottom:4px}
.podium-xp{font-size:11px;color:var(--gold);margin-bottom:8px}
.podium-block{width:100%;border-radius:8px 8px 0 0;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:900;color:rgba(255,255,255,0.3)}
.p1b{height:90px;background:linear-gradient(180deg,rgba(255,217,61,0.18),rgba(255,217,61,0.04));border:1px solid rgba(255,217,61,0.25)}
.p2b{height:65px;background:linear-gradient(180deg,rgba(78,205,196,0.14),rgba(78,205,196,0.03));border:1px solid rgba(78,205,196,0.18)}
.p3b{height:45px;background:linear-gradient(180deg,rgba(167,139,250,0.14),rgba(167,139,250,0.03));border:1px solid rgba(167,139,250,0.18)}
.lb-list{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.1);border-radius:var(--radius-lg);overflow:hidden}
.lb-row{display:grid;grid-template-columns:40px 1fr 80px 80px 100px;align-items:center;padding:12px 18px;border-bottom:1px solid rgba(255,255,255,0.04);font-size:13px;color:var(--text-dim)}
.lb-row:last-child{border-bottom:none}
.lb-header{font-size:10px;letter-spacing:2px;color:#c4b5fd;background:rgba(167,139,250,0.05);font-weight:700}
.lb-you{background:rgba(78,205,196,0.06);border-left:3px solid var(--teal);color:white;font-weight:600}
.lb-badges{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(255,217,61,0.12);border-radius:var(--radius-lg);padding:1.5rem}
.badge-title{font-family:'Syne',sans-serif;font-size:.7rem;font-weight:700;color:var(--gold);letter-spacing:2px;margin-bottom:1rem;display:flex;align-items:center;gap:8px}
.badge-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.badge-item{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:14px 8px;text-align:center;cursor:pointer;transition:all .2s;font-size:1.6rem}
.badge-item div{font-size:10px;color:var(--text-dim);margin-top:6px;letter-spacing:.5px}
.badge-item.locked{opacity:.3;filter:grayscale(1)}
.badge-item.unlocked{border-color:rgba(255,217,61,0.35);background:rgba(255,217,61,0.06);opacity:1;filter:none;box-shadow:0 0 14px rgba(255,217,61,0.1)}
.badge-item.unlocked div{color:var(--gold)}

/* ══════════════════════════════════════════
   SEAT BOOKING
══════════════════════════════════════════ */
.seat-layout{display:grid;grid-template-columns:1fr;gap:1.5rem}
.seat-controls{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.12);border-radius:var(--radius-lg);padding:1.5rem}
.seat-ctrl-row{display:flex;gap:16px;flex-wrap:wrap;margin-bottom:1rem}
.seat-ctrl-group{display:flex;flex-direction:column;gap:6px;flex:1;min-width:140px}
.seat-ctrl-group label{font-size:10px;font-weight:700;color:var(--teal);letter-spacing:2px}
.seat-inp{background:rgba(255,255,255,0.03);border:1px solid rgba(167,139,250,0.18);border-radius:var(--radius-md);padding:10px 14px;color:white;font-size:13px;font-family:inherit;transition:all .2s}
.seat-inp:focus{outline:none;border-color:rgba(167,139,250,0.4)}
.seat-legend{display:flex;gap:20px;flex-wrap:wrap}
.sl-item{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--text-dim)}
.sl-dot{width:14px;height:14px;border-radius:4px;border:1px solid}
.seat-map-wrap{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.08);border-radius:var(--radius-lg);padding:1.5rem}
.seat-map-label{font-size:10px;font-weight:700;letter-spacing:2px;color:var(--text-dim);margin-bottom:1rem}
.seat-grid{display:grid;grid-template-columns:repeat(8,1fr);gap:8px;margin-bottom:.5rem}
.seat{width:100%;aspect-ratio:1;border-radius:8px;border:1px solid;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;transition:all .2s;position:relative}
.seat.available{background:rgba(52,211,153,0.07);border-color:rgba(52,211,153,0.25);color:var(--green)}
.seat.available:hover{background:rgba(52,211,153,0.18);box-shadow:0 0 10px rgba(52,211,153,0.25);transform:scale(1.1)}
.seat.taken{background:rgba(255,107,107,0.06);border-color:rgba(255,107,107,0.18);color:rgba(255,107,107,0.35);cursor:not-allowed}
.seat.selected{background:rgba(167,139,250,0.18);border-color:var(--purple);color:#c4b5fd;box-shadow:0 0 14px rgba(167,139,250,0.3);transform:scale(1.05)}
.seat-confirm-panel{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.12);border-radius:var(--radius-lg);padding:1.5rem}
.scp-title{font-family:'Syne',sans-serif;font-size:.75rem;font-weight:700;color:#c4b5fd;letter-spacing:2px;margin-bottom:1rem}
.my-booking-item{background:rgba(167,139,250,0.05);border:1px solid rgba(167,139,250,0.12);border-radius:10px;padding:12px 14px;margin-bottom:8px;font-size:12px}
.my-booking-item .mb-title{font-weight:700;color:white;margin-bottom:4px}
.my-booking-item .mb-detail{color:var(--text-dim)}
.cancel-booking-btn{background:none;border:1px solid rgba(255,107,107,0.25);color:var(--coral);border-radius:6px;padding:4px 10px;font-size:11px;cursor:pointer;margin-top:6px;transition:all .2s}
.cancel-booking-btn:hover{background:rgba(255,107,107,0.1)}

/* ══════════════════════════════════════════
   QUIZ
══════════════════════════════════════════ */
.quiz-wrap{max-width:700px;margin:0 auto}
.quiz-category-bar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:1.5rem}
.qcat{padding:10px 22px;background:transparent;border:1px solid rgba(255,107,107,0.25);border-radius:30px;color:var(--coral);font-size:13px;font-weight:600;cursor:pointer;transition:all .2s}
.qcat.active,.qcat:hover{background:rgba(255,107,107,0.12);box-shadow:0 0 14px rgba(255,107,107,0.2);transform:translateY(-2px);border-color:rgba(255,107,107,0.5)}
.quiz-card{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(255,107,107,0.12);border-radius:var(--radius-xl);padding:2rem;margin-bottom:1.5rem;animation:fadeUp .4s ease both;position:relative;overflow:hidden}
.quiz-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--coral),var(--gold),var(--purple))}
.quiz-score-row{display:flex;justify-content:space-between;font-size:13px;color:var(--text-dim);margin-bottom:1rem}
.quiz-score-row b{color:white}
.quiz-timer-bar{height:4px;background:rgba(255,255,255,0.06);border-radius:2px;margin-bottom:1.5rem;overflow:hidden}
.quiz-timer-fill{height:100%;background:linear-gradient(90deg,var(--coral),var(--gold));border-radius:2px;transition:width .1s linear;width:100%}
.quiz-q{font-family:'Syne',sans-serif;font-size:1.15rem;font-weight:700;color:white;margin-bottom:1.5rem;line-height:1.5;min-height:60px}
.quiz-opts{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.quiz-opt{padding:14px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:var(--radius-md);color:var(--text);font-size:13px;cursor:pointer;transition:all .2s;text-align:left}
.quiz-opt:hover{background:rgba(255,107,107,0.08);border-color:rgba(255,107,107,0.35);color:var(--coral)}
.quiz-opt.correct{background:rgba(52,211,153,0.1);border-color:rgba(52,211,153,0.4);color:var(--green)}
.quiz-opt.wrong{background:rgba(255,107,107,0.08);border-color:rgba(255,107,107,0.35);color:var(--coral)}
.quiz-result{min-height:32px;font-size:14px;font-weight:600;text-align:center;margin-top:1rem}
.quiz-stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.qs-box{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(255,107,107,0.1);border-radius:var(--radius-lg);padding:1.2rem;text-align:center}
.qs-num{font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:900;color:var(--coral);margin-bottom:4px}
.qs-lbl{font-size:10px;color:var(--text-dim);letter-spacing:1px}

/* ══════════════════════════════════════════
   NOTES
══════════════════════════════════════════ */
.notes-layout{display:grid;grid-template-columns:260px 1fr;gap:20px;height:calc(100vh - 200px);min-height:500px}
@media(max-width:768px){.notes-layout{grid-template-columns:1fr;height:auto}}
.notes-sidebar{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.12);border-radius:var(--radius-lg);padding:1rem;overflow-y:auto}
.note-item{padding:12px;border-radius:var(--radius-md);cursor:pointer;margin-bottom:6px;border:1px solid transparent;transition:all .2s}
.note-item:hover{background:rgba(167,139,250,0.06);border-color:rgba(167,139,250,0.1)}
.note-item.active{background:rgba(167,139,250,0.1);border-color:rgba(167,139,250,0.2)}
.note-item-title{font-size:13px;font-weight:600;color:white;margin-bottom:3px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.note-item-meta{font-size:10px;color:var(--text-dim)}
.notes-editor{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.12);border-radius:var(--radius-lg);display:flex;flex-direction:column;overflow:hidden}
.note-editor-header{padding:1rem 1.2rem;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.note-title-inp{flex:1;min-width:150px;background:transparent;border:none;color:white;font-size:16px;font-weight:700;font-family:inherit;outline:none}
.note-title-inp::placeholder{color:var(--text-dim)}
.note-book-sel{background:rgba(167,139,250,0.05);border:1px solid rgba(167,139,250,0.15);border-radius:8px;padding:6px 10px;color:var(--text-dim);font-size:12px;font-family:inherit}
.note-tools{display:flex;gap:6px}
.note-tools button{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.07);border-radius:6px;color:var(--text-dim);width:32px;height:32px;cursor:pointer;font-size:13px;transition:all .2s}
.note-tools button:hover{color:#c4b5fd;border-color:rgba(167,139,250,0.3)}
.note-textarea{flex:1;background:transparent;border:none;color:var(--text);font-size:14px;font-family:'Space Grotesk',sans-serif;line-height:1.8;padding:1.2rem;resize:none;outline:none;min-height:300px}
.note-textarea::placeholder{color:var(--muted)}
.note-footer{padding:.8rem 1.2rem;border-top:1px solid rgba(255,255,255,0.04);display:flex;justify-content:space-between}

/* ══════════════════════════════════════════
   FOCUS MUSIC
══════════════════════════════════════════ */
.noise-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:16px;margin-bottom:2rem}
.noise-card{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.12);border-radius:var(--radius-lg);padding:1.5rem 1rem;text-align:center;cursor:pointer;transition:all .3s;position:relative;overflow:hidden}
.noise-card:hover{transform:translateY(-4px)}
.noise-card.playing{border-color:var(--nc-color,var(--teal));box-shadow:0 0 20px color-mix(in srgb,var(--nc-color,var(--teal)) 30%,transparent)}
.noise-emoji{font-size:2.4rem;margin-bottom:.6rem;display:block}
.noise-name{font-size:12px;font-weight:700;color:var(--text-dim);letter-spacing:1px;margin-bottom:.8rem}
.noise-vol{width:100%;accent-color:var(--teal)}
.noise-playing-dot{width:8px;height:8px;border-radius:50%;background:var(--nc-color,var(--teal));margin:6px auto 0;animation:pulse 1s infinite;display:none}
.noise-card.playing .noise-playing-dot{display:block}
.noise-mixer{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.1);border-radius:var(--radius-lg);padding:1.5rem}
.nm-title{font-family:'Syne',sans-serif;font-size:.7rem;font-weight:700;color:var(--teal);letter-spacing:2px;margin-bottom:1.2rem;display:flex;align-items:center;gap:8px}
.nm-slider-row{display:flex;align-items:center;gap:12px;margin-bottom:.8rem;font-size:13px;color:var(--text-dim)}
.nm-slider-row span:first-child{width:90px;font-size:12px}
.nm-slider-row input{flex:1;accent-color:var(--teal)}
.nm-footer{display:flex;align-items:center;justify-content:space-between;margin-top:1rem;flex-wrap:wrap;gap:12px}
.noise-viz{flex:1}

/* ══════════════════════════════════════════
   DUE DATE TRACKER
══════════════════════════════════════════ */
.due-layout{display:flex;flex-direction:column;gap:1.5rem}
.due-list{display:flex;flex-direction:column;gap:12px}
.due-item{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border-radius:var(--radius-lg);padding:1.2rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border:1px solid rgba(52,211,153,0.15);border-left:4px solid var(--green);animation:fadeUp .3s ease both}
.due-item.warning{border-color:rgba(255,217,61,0.25);border-left-color:var(--gold)}
.due-item.overdue{border-color:rgba(255,107,107,0.25);border-left-color:var(--coral)}
.due-book-name{font-size:15px;font-weight:700;color:white;margin-bottom:3px}
.due-dates-row{font-size:12px;color:var(--text-dim)}
.due-countdown{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:900;text-align:right}
.due-fine{font-size:11px;color:var(--text-dim);text-align:right;margin-top:2px}
.due-return-btn{background:rgba(52,211,153,0.08);border:1px solid rgba(52,211,153,0.22);color:var(--green);border-radius:8px;padding:6px 14px;font-size:12px;cursor:pointer;font-weight:600;transition:all .2s}
.due-return-btn:hover{background:rgba(52,211,153,0.18)}

/* ══════════════════════════════════════════
   SCAN & FIND
══════════════════════════════════════════ */
.scan-wrap{max-width:700px;margin:0 auto}
.scan-search-box{display:flex;align-items:center;gap:14px;background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.18);border-radius:var(--radius-lg);padding:1rem 1.4rem;margin-bottom:1.5rem;box-shadow:0 0 20px rgba(167,139,250,0.04)}
.scan-inp{flex:1;background:transparent;border:none;color:white;font-size:15px;font-family:inherit;outline:none}
.scan-inp::placeholder{color:var(--text-dim)}
.scan-voice-btn{background:rgba(167,139,250,0.08);border:1px solid rgba(167,139,250,0.2);border-radius:8px;color:#c4b5fd;width:38px;height:38px;cursor:pointer;font-size:15px;transition:all .2s}
.scan-voice-btn:hover{background:rgba(167,139,250,0.16)}
.scan-voice-btn.listening{background:rgba(255,107,107,0.18);border-color:var(--coral);color:var(--coral);animation:pulse .8s infinite}
.scan-result-area{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.1);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;min-height:160px}
.scan-result-card{display:flex;gap:16px;align-items:center}
.src-icon{width:60px;height:60px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;flex-shrink:0;background:rgba(167,139,250,0.08);border:1px solid rgba(167,139,250,0.18)}
.src-title{font-size:17px;font-weight:700;color:white;margin-bottom:4px}
.src-location{font-size:13px;color:var(--teal);margin-bottom:6px;display:flex;align-items:center;gap:6px}
.src-meta{font-size:12px;color:var(--text-dim)}
.smh-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:.8rem}
.smh-zone{background:rgba(255,255,255,0.02);border:1px solid;border-radius:var(--radius-md);padding:1rem;text-align:center}
.smh-zone span{font-size:1.5rem;display:block;margin-bottom:.4rem}
.smh-zone b{font-size:13px;color:white;display:block;margin-bottom:3px}
.smh-zone p{font-size:11px;color:var(--text-dim)}
.smh-title{font-family:'Syne',sans-serif;font-size:.7rem;font-weight:700;color:var(--text-dim);letter-spacing:2px;margin-bottom:.5rem}

/* ══════════════════════════════════════════
   WISHLIST
══════════════════════════════════════════ */
.wishlist-wrap{display:flex;flex-direction:column;gap:1.5rem}
.wish-list{display:flex;flex-direction:column;gap:10px}
.wish-item{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(244,114,182,0.15);border-radius:var(--radius-lg);padding:1.2rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;transition:all .2s;animation:fadeUp .3s ease both}
.wish-item:hover{border-color:rgba(244,114,182,0.3);transform:translateY(-2px)}
.wish-title{font-size:15px;font-weight:700;color:white;margin-bottom:3px}
.wish-author{font-size:12px;color:var(--text-dim)}
.wish-priority{padding:3px 12px;border-radius:20px;font-size:11px;font-weight:700}
.wp-high{background:rgba(255,107,107,0.1);color:var(--coral);border:1px solid rgba(255,107,107,0.25)}
.wp-med{background:rgba(255,217,61,0.1);color:var(--gold);border:1px solid rgba(255,217,61,0.25)}
.wp-low{background:rgba(52,211,153,0.1);color:var(--green);border:1px solid rgba(52,211,153,0.2)}
.wish-remove{background:none;border:1px solid rgba(255,255,255,0.08);border-radius:6px;color:var(--text-dim);padding:5px 10px;cursor:pointer;font-size:12px;transition:all .2s}
.wish-remove:hover{border-color:rgba(255,107,107,0.35);color:var(--coral)}

/* ══════════════════════════════════════════
   STUDY GROUPS
══════════════════════════════════════════ */
.sg-layout{display:flex;flex-direction:column;gap:1.5rem}
.sg-list-header{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.sg-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
.sg-card{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(78,205,196,0.15);border-radius:var(--radius-lg);padding:1.5rem;position:relative;overflow:hidden;animation:fadeUp .3s ease both;transition:all .2s}
.sg-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--teal),var(--purple))}
.sg-card:hover{border-color:rgba(78,205,196,0.3);transform:translateY(-3px)}
.sg-name{font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:white;margin-bottom:4px}
.sg-subject{font-size:12px;color:var(--teal);margin-bottom:10px}
.sg-meta{font-size:12px;color:var(--text-dim);display:flex;gap:14px;flex-wrap:wrap;margin-bottom:12px}
.sg-members{display:flex;gap:-6px;margin-bottom:12px}
.sg-avatar{width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,var(--purple),var(--teal));display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:white;border:2px solid var(--bg-deep)}
.sg-join-btn{width:100%;padding:9px;background:rgba(78,205,196,0.08);border:1px solid rgba(78,205,196,0.22);border-radius:var(--radius-md);color:var(--teal);font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;font-family:'Syne',sans-serif}
.sg-join-btn:hover{background:rgba(78,205,196,0.18);box-shadow:0 0 14px rgba(78,205,196,0.2)}
.sg-join-btn.joined{background:rgba(52,211,153,0.1);border-color:rgba(52,211,153,0.3);color:var(--green)}

/* ══════════════════════════════════════════
   REVIEW WALL
══════════════════════════════════════════ */
.rw-layout{display:flex;flex-direction:column;gap:1.5rem}
.rw-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
.rw-card{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(255,217,61,0.12);border-radius:var(--radius-lg);padding:1.5rem;animation:fadeUp .3s ease both;transition:all .2s;position:relative;overflow:hidden}
.rw-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--gold),var(--coral))}
.rw-card:hover{border-color:rgba(255,217,61,0.25);transform:translateY(-3px)}
.rw-book{font-size:12px;color:var(--gold);font-weight:700;letter-spacing:1px;margin-bottom:6px}
.rw-rating{font-size:1.2rem;margin-bottom:8px}
.rw-text{font-size:13px;color:var(--text);line-height:1.6;margin-bottom:12px;font-style:italic}
.rw-author{font-size:11px;color:var(--text-dim)}
.star-rating{display:flex;gap:4px;margin-bottom:.8rem}
.star{font-size:1.4rem;cursor:pointer;transition:transform .15s;color:rgba(255,255,255,0.15)}
.star.active,.star:hover{color:var(--gold);transform:scale(1.2)}

/* ══════════════════════════════════════════
   MOOD JOURNAL
══════════════════════════════════════════ */
.mj-layout{display:grid;grid-template-columns:1fr 1fr;gap:24px}
@media(max-width:768px){.mj-layout{grid-template-columns:1fr}}
.mj-log-panel{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(167,139,250,0.12);border-radius:var(--radius-xl);padding:1.8rem;position:relative;overflow:hidden}
.mj-log-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--pink),var(--purple),var(--teal))}
.mj-moods{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:1.2rem}
.mj-mood-btn{padding:8px 16px;background:transparent;border:1px solid rgba(255,255,255,0.08);border-radius:20px;color:var(--text-dim);font-size:13px;cursor:pointer;transition:all .2s}
.mj-mood-btn.active,.mj-mood-btn:hover{background:rgba(167,139,250,0.1);border-color:rgba(167,139,250,0.3);color:#c4b5fd}
.mj-inp{width:100%;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:var(--radius-md);padding:10px 14px;color:white;font-size:13px;font-family:inherit;margin-bottom:.8rem;transition:all .2s}
.mj-inp:focus{outline:none;border-color:rgba(167,139,250,0.35)}
.mj-entries-panel{background:linear-gradient(145deg,rgba(10,12,28,0.9),rgba(6,8,18,0.96));border:1px solid rgba(244,114,182,0.1);border-radius:var(--radius-xl);padding:1.8rem;overflow-y:auto;max-height:500px}
.mj-entry{background:rgba(167,139,250,0.05);border:1px solid;border-radius:10px;padding:14px;margin-bottom:10px;animation:fadeUp .3s ease both;border-left:3px solid}
.mj-entry-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.mj-entry-mood{font-size:13px;font-weight:600;color:white}
.mj-entry-date{font-size:11px;color:var(--text-dim)}
.mj-entry-meta{font-size:12px;color:var(--text-dim);margin-bottom:6px}
.mj-entry-note{font-size:13px;color:var(--text);font-style:italic}

@media(max-width:900px){
  :root{--sidebar-w:0px}
  aside{transform:translateX(-272px);width:272px}
  aside.open{transform:translateX(0)}
  main{margin-left:0;padding:2rem 1.2rem 5rem}
  main::before{left:0}
  .menu-toggle{display:flex}
  .sidebar-overlay.visible{display:block}
  .login-left{display:none}
  .login-right{padding:3rem 2rem}
  .book-grid{grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px}
}
@media(max-width:600px){
  .stats-row{grid-template-columns:1fr 1fr}
  .form-grid{grid-template-columns:1fr}
  .book-grid{grid-template-columns:1fr 1fr;gap:10px}
  .book-img-wrap{height:160px}
  #toastContainer{bottom:14px;right:10px;left:10px}
  .toast-item{min-width:auto}
}

/* ══════════════════════════════════════════
   LIGHT MODE
══════════════════════════════════════════ */
body.light-mode {
  --bg-deep:  #f0f4ff;
  --bg-dark:  #e8edf8;
  --bg-card:  #ffffff;
  --bg-card2: #f5f7ff;
  --bg-glass: rgba(255,255,255,0.85);
  --border:       rgba(99,60,237,0.15);
  --border2:      rgba(78,205,196,0.18);
  --border3:      rgba(0,0,0,0.07);
  --border-glow:  rgba(99,60,237,0.3);
  --text:     #1a1a2e;
  --text-dim: #5a6a8a;
  --muted:    #cbd5e1;
  --coral:   #e05252;
  --teal:    #2aada5;
  --gold:    #d4a017;
  --purple:  #7c3aed;
  --blue:    #2563eb;
  --green:   #16a34a;
  --pink:    #db2777;
  --orange:  #ea7015;
}

body.light-mode::before {
  background:
    radial-gradient(ellipse 90% 70% at -5% 0%,   rgba(124,58,237,0.1) 0%,transparent 50%),
    radial-gradient(ellipse 70% 60% at 105% 100%, rgba(78,205,196,0.1) 0%,transparent 50%),
    radial-gradient(ellipse 50% 40% at 100% 0%,   rgba(224,82,82,0.06) 0%,transparent 50%),
    radial-gradient(ellipse 40% 30% at 0%   100%, rgba(212,160,23,0.06) 0%,transparent 50%);
}

body.light-mode::after {
  background-image:radial-gradient(rgba(124,58,237,0.08) 1px,transparent 1px);
  background-size:32px 32px;
}

body.light-mode #loginOverlay { background:#f0f4ff; }

body.light-mode .login-left {
  background:linear-gradient(160deg,#2a0a5e 0%,#1a1060 45%,#0a2a40 100%);
}

body.light-mode .login-right {
  background:rgba(248,250,255,0.98);
}

body.light-mode .login-right h2 {
  background:none;
  -webkit-text-fill-color:#1a1a2e;
  color:#1a1a2e;
}

body.light-mode .inp-field input {
  background:rgba(0,0,0,0.03);
  border-color:rgba(0,0,0,0.12);
  color:#1a1a2e;
}
body.light-mode .inp-field input:focus {
  background:rgba(124,58,237,0.05);
  border-color:rgba(124,58,237,0.4);
}
body.light-mode .inp-field input::placeholder { color:rgba(90,106,138,0.6); }

body.light-mode aside {
  background:linear-gradient(180deg,rgba(250,252,255,0.99) 0%,rgba(245,248,255,0.99) 100%);
  border-right:1px solid rgba(124,58,237,0.12);
  box-shadow:2px 0 20px rgba(0,0,0,0.06);
}

body.light-mode .nav-item { color:#5a6a8a; }
body.light-mode .nav-item:hover { color:#1a1a2e; background:rgba(124,58,237,0.06); }
body.light-mode .nav-item.active { color:#7c3aed; background:rgba(124,58,237,0.1); }
body.light-mode .logo-sub { color:#8a9ab8; }
body.light-mode .user-chip { background:rgba(124,58,237,0.05); border-color:rgba(124,58,237,0.1); }
body.light-mode .uname { color:#1a1a2e !important; }
body.light-mode .nav-section { color:rgba(124,58,237,0.4); }

body.light-mode main { background:transparent; }

body.light-mode .book-card {
  background:linear-gradient(145deg,#ffffff,#f8faff);
  border-color:var(--card-color,rgba(124,58,237,0.15));
  box-shadow:0 4px 20px rgba(0,0,0,0.06);
}
body.light-mode .book-card:hover { box-shadow:0 16px 40px rgba(0,0,0,0.12); }
body.light-mode .book-title { color:#1a1a2e; }
body.light-mode .book-meta { color:#5a6a8a; }

body.light-mode .stat-card {
  background:linear-gradient(145deg,#ffffff,#f5f8ff);
  box-shadow:0 4px 16px rgba(0,0,0,0.06);
}
body.light-mode .stat-val { color:#1a1a2e; }

body.light-mode .card {
  background:linear-gradient(145deg,#ffffff,#f8faff);
  border-color:rgba(124,58,237,0.1);
  box-shadow:0 4px 16px rgba(0,0,0,0.05);
}

body.light-mode table { color:#1a1a2e; }
body.light-mode thead { background:rgba(124,58,237,0.05); }
body.light-mode td { color:#2d3748; border-bottom-color:rgba(0,0,0,0.05); }
body.light-mode tr:hover td { background:rgba(124,58,237,0.03); }
body.light-mode .table-responsive { background:rgba(255,255,255,0.8); border-color:rgba(124,58,237,0.1); }

body.light-mode .search-bar {
  background:rgba(255,255,255,0.9);
  border-color:rgba(124,58,237,0.15);
  color:#1a1a2e;
  box-shadow:0 2px 10px rgba(0,0,0,0.06);
}
body.light-mode .search-bar:focus { background:#fff; border-color:rgba(124,58,237,0.4); }
body.light-mode .search-bar::placeholder { color:#8a9ab8; }

body.light-mode .quiz-card,
body.light-mode .ai-mood-bar,
body.light-mode .ai-rec-card,
body.light-mode .timer-card,
body.light-mode .timer-stats-panel,
body.light-mode .lb-list,
body.light-mode .lb-badges,
body.light-mode .seat-controls,
body.light-mode .seat-map-wrap,
body.light-mode .seat-confirm-panel,
body.light-mode .notes-sidebar,
body.light-mode .notes-editor,
body.light-mode .noise-card,
body.light-mode .noise-mixer,
body.light-mode .due-item,
body.light-mode .scan-result-area,
body.light-mode .scan-search-box,
body.light-mode .wish-item,
body.light-mode .sg-card,
body.light-mode .rw-card,
body.light-mode .qs-box,
body.light-mode .mj-log-panel,
body.light-mode .mj-entries-panel {
  background:linear-gradient(145deg,#ffffff,#f8faff);
  box-shadow:0 4px 16px rgba(0,0,0,0.06);
}

body.light-mode .note-textarea { color:#2d3748; }
body.light-mode .note-title-inp { color:#1a1a2e; }
body.light-mode .quiz-opt { background:rgba(0,0,0,0.03); border-color:rgba(0,0,0,0.08); color:#2d3748; }
body.light-mode .quiz-opt:hover { background:rgba(224,82,82,0.06); }
body.light-mode .quiz-q { color:#1a1a2e; }
body.light-mode .lb-row { color:#5a6a8a; }
body.light-mode .lb-you { color:#1a1a2e; }
body.light-mode .form-group input,
body.light-mode .form-group select,
body.light-mode .seat-inp,
body.light-mode .timer-book-inp,
body.light-mode .mj-inp {
  background:rgba(0,0,0,0.03);
  border-color:rgba(0,0,0,0.1);
  color:#1a1a2e;
}
body.light-mode .btn-logout { background:rgba(224,82,82,0.06); }
body.light-mode .page-header h2 { color:#1a1a2e; }
body.light-mode .stat-lbl { color:#5a6a8a; }
body.light-mode .empty-state h3 { color:#1a1a2e; }
body.light-mode ::-webkit-scrollbar-thumb { background:rgba(124,58,237,0.2); }

/* Theme toggle button */
.theme-toggle {
  width:36px;height:36px;border-radius:10px;
  background:rgba(167,139,250,0.1);
  border:1px solid rgba(167,139,250,0.2);
  color:#c4b5fd;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  font-size:16px;transition:all 0.25s;
  flex-shrink:0;
}
.theme-toggle:hover {
  background:rgba(167,139,250,0.2);
  box-shadow:0 0 12px rgba(167,139,250,0.3);
  transform:rotate(20deg);
}
body.light-mode .theme-toggle {
  background:rgba(124,58,237,0.08);
  border-color:rgba(124,58,237,0.2);
  color:#7c3aed;
}


body.light-mode .neon-title {
  background:none;
  -webkit-text-fill-color:#ffffff;
  color:#ffffff;
}

body.light-mode .login-right h2,
body.light-mode #loginBox h2,
body.light-mode #registerBox h2 {
  background:none !important;
  -webkit-background-clip:unset !important;
  -webkit-text-fill-color:#1a1a2e !important;
  background-clip:unset !important;
  color:#1a1a2e !important;
}

body.light-mode #loginBox .sub,
body.light-mode #registerBox .sub {
  color:#5a6a8a;
}

body.light-mode #loginBox,
body.light-mode #registerBox {
  background:rgba(245,248,255,0.98);
}

body.light-mode .login-divider {
  color:#8a9ab8;
}
body.light-mode .login-divider::before,
body.light-mode .login-divider::after {
  background:rgba(0,0,0,0.1);
}

body.light-mode .toggle-link {
  color:#5a6a8a;
}

body.light-mode .inp-wrap label {
  color:#2aada5;
}

body.light-mode .btn-neon {
  background:linear-gradient(135deg,rgba(124,58,237,0.15),rgba(78,205,196,0.1));
  border-color:rgba(124,58,237,0.4);
  color:#1a1a2e;
}

body.light-mode .cred-card b {
  color:#7c3aed;
}

body.light-mode .cred-row {
  color:#5a6a8a;
}

body.light-mode .cred-row .pill {
  color:#7c3aed;
  background:rgba(124,58,237,0.1);
  border-color:rgba(124,58,237,0.2);
}


/* ══ WISHLIST HEART ON BOOK CARD ══ */
.book-wish-btn {
  position:absolute;top:10px;right:10px;z-index:10;
  width:34px;height:34px;border-radius:50%;
  background:rgba(10,12,28,0.75);
  border:1px solid rgba(255,255,255,0.15);
  color:rgba(255,255,255,0.5);
  font-size:16px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  transition:all 0.25s;
  backdrop-filter:blur(4px);
}
.book-wish-btn:hover {
  background:rgba(255,107,107,0.2);
  border-color:rgba(255,107,107,0.5);
  color:var(--coral);
  transform:scale(1.15);
}
.book-wish-btn.wishlisted {
  background:rgba(255,107,107,0.25);
  border-color:rgba(255,107,107,0.6);
  color:var(--coral);
  box-shadow:0 0 12px rgba(255,107,107,0.4);
}
.book-wish-btn.wishlisted i { font-weight:900; }

</style>
</head>
<body>
<div id="toastContainer"></div>
<div id="loginOverlay">
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
  <!-- Theme toggle on login page -->
  <button id="loginThemeToggle" onclick="toggleLoginTheme()" style="
    position:absolute;top:20px;right:20px;z-index:10;
    width:42px;height:42px;border-radius:12px;
    background:rgba(167,139,250,0.12);
    border:1px solid rgba(167,139,250,0.25);
    color:#c4b5fd;cursor:pointer;font-size:18px;
    display:flex;align-items:center;justify-content:center;
    transition:all 0.25s;
  ">🌙</button>

  <div class="login-wrap">
    <div class="login-left">
      <span class="book-emoji">📚</span>
      <div class="neon-title">POORNIMA<br>DIGITAL<br>LIBRARY</div>
      <p>Access thousands of books. Explore the Poornima University collection with a next-generation library experience.</p>
      <div class="cred-card">
        <b>▸ Demo Access</b>
        <div class="cred-row"><span>admin</span><span class="pill">pu123</span></div>
        <div class="cred-row"><span>student1</span><span class="pill">pu123</span></div>
      </div>
    </div>

    <div class="login-right" id="loginBox">
      <h2>SIGN IN</h2>
      <div class="sub">Access your library account</div>
      <div id="loginAlert" class="form-alert err"></div>
      <button class="btn-google" id="googleBtn" onclick="lib.googleLogin()">
        <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
        Continue with Google
      </button>
      <div class="login-divider"><span>OR</span></div>
      <div class="inp-wrap">
        <label>Username</label>
        <div class="inp-field">
          <input id="username" placeholder="Enter username" autocomplete="username">
          <i class="fas fa-user"></i>
        </div>
      </div>
      <div class="inp-wrap">
        <label>Password</label>
        <div class="inp-field">
          <input type="password" id="password" placeholder="Enter password" autocomplete="current-password">
          <i class="fas fa-lock"></i>
        </div>
      </div>
      <button class="btn-neon" id="loginBtn" onclick="lib.login()">▶ ENTER LIBRARY</button>
      <div class="toggle-link">New user? <a onclick="lib.showRegister()">Create account →</a></div>
    </div>

    <div class="login-right hidden" id="registerBox">
      <h2>REGISTER</h2>
      <div class="sub">Join the digital library</div>
      <div id="regAlert" class="form-alert"></div>
      <div class="inp-wrap">
        <label>Username</label>
        <div class="inp-field"><input id="regUsername" placeholder="Choose a username"><i class="fas fa-user"></i></div>
      </div>
      <div class="inp-wrap">
        <label>Email</label>
        <div class="inp-field"><input id="regEmail" placeholder="Your email"><i class="fas fa-envelope"></i></div>
      </div>
      <div class="inp-wrap">
        <label>Password</label>
        <div class="inp-field"><input type="password" id="regPassword" placeholder="Min 4 characters"><i class="fas fa-lock"></i></div>
      </div>
      <button class="btn-neon" id="regBtn" onclick="lib.register()">▶ CREATE ACCOUNT</button>
      <div class="toggle-link">Have an account? <a onclick="lib.showLogin()">Sign in →</a></div>
    </div>
  </div>
</div>


<script>
const lib = {
  async api(url, data) {
    const opts = { method: data ? 'POST' : 'GET', credentials: 'same-origin' };
    if (data) { const fd = new FormData(); Object.entries(data).forEach(([k,v]) => fd.append(k,v)); opts.body = fd; }
    try { const r = await fetch(url, opts); return r.json(); }
    catch(e) { return { success: false, message: 'Network error' }; }
  },

  showAlert(id, msg, ok=false) {
    const el = document.getElementById(id);
    el.textContent = msg; el.className = 'form-alert '+(ok?'ok':'err'); el.style.display='block';
  },

  showRegister() { document.getElementById('loginBox').classList.add('hidden'); document.getElementById('registerBox').classList.remove('hidden'); },
  showLogin()    { document.getElementById('registerBox').classList.add('hidden'); document.getElementById('loginBox').classList.remove('hidden'); },

  googleLogin() { window._googleLogin && window._googleLogin(); },

  async login() {
    const btn = document.getElementById('loginBtn');
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    if (!username || !password) { this.showAlert('loginAlert','Please enter username and password.'); return; }

    const DEMO = { 'admin':{password:'pu123',role:'admin'}, 'student1':{password:'pu123',role:'student'}, 'student2':{password:'pu123',role:'student'} };
    const demo = DEMO[username.toLowerCase()];
    if (demo) {
      if (demo.password === password) {
        // For demo: call login API to set session then redirect
        btn.innerHTML = '<span class="spinner"></span> LOADING...'; btn.disabled = true;
        const res = await this.api('api/login.php', { username, password });
        btn.innerHTML = '▶ ENTER LIBRARY'; btn.disabled = false;
        if (res.success) {
          window.location.href = res.role === 'admin' ? 'pages/admin-panel.php' : 'pages/catalog.php';
        } else {
          this.showAlert('loginAlert', res.message || 'Login failed.');
        }
        return;
      } else {
        this.showAlert('loginAlert','Wrong password. Use: pu123'); return;
      }
    }

    btn.innerHTML = '<span class="spinner"></span> LOADING...'; btn.disabled = true;
    let res = null;
    try {
      res = await Promise.race([
        this.api('api/login.php', { username, password }),
        new Promise((_,rej) => setTimeout(()=>rej(new Error('timeout')),5000))
      ]);
    } catch(e) { res = null; }
    btn.innerHTML = '▶ ENTER LIBRARY'; btn.disabled = false;
    if (res && res.success) {
      window.location.href = res.role === 'admin' ? 'pages/admin-panel.php' : 'pages/catalog.php';
    } else {
      this.showAlert('loginAlert', (res && res.message) || 'Login failed. Try admin/pu123 or student1/pu123');
    }
  },

  async register() {
    const btn = document.getElementById('regBtn');
    const username = document.getElementById('regUsername').value.trim();
    const email    = document.getElementById('regEmail').value.trim();
    const password = document.getElementById('regPassword').value;
    if (!username||!email||!password) { this.showAlert('regAlert','Please fill all fields.'); return; }
    btn.innerHTML = '<span class="spinner"></span> CREATING...'; btn.disabled = true;
    let res = null;
    try {
      res = await Promise.race([
        this.api('api/register.php', { username, email, password }),
        new Promise((_,rej)=>setTimeout(()=>rej(),5000))
      ]);
    } catch(e) { res = null; }
    btn.innerHTML = '▶ CREATE ACCOUNT'; btn.disabled = false;
    if (res && res.success) {
      this.showAlert('regAlert','✅ Account created! Redirecting...', true);
      setTimeout(()=>this.showLogin(), 2000);
    } else {
      this.showAlert('regAlert', (res&&res.message)||'Registration failed.');
    }
  }
};

document.addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;
  document.getElementById('registerBox').classList.contains('hidden') ? lib.login() : lib.register();
});
</script>

<script type="module">
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
  import { getAuth, GoogleAuthProvider, signInWithPopup, signOut }
    from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

  const firebaseConfig = {
    apiKey: "AIzaSyCqvlY5FLasdBC_0gBSMfPVHqz1eMEYzmw",
    authDomain: "poornima-library.firebaseapp.com",
    projectId: "poornima-library",
    storageBucket: "poornima-library.firebasestorage.app",
    messagingSenderId: "419681775098",
    appId: "1:419681775098:web:bf7444d5282713d104c843"
  };

  const app = initializeApp(firebaseConfig);
  const auth = getAuth(app);
  const provider = new GoogleAuthProvider();

  window._googleLogin = async () => {
    const btn = document.getElementById('googleBtn');
    if(btn){ btn.disabled=true; btn.textContent='Opening Google...'; }
    try {
      const result = await signInWithPopup(auth, provider);
      const user = result.user;
      const fd = new FormData();
      fd.append('action','google'); fd.append('uid',user.uid);
      fd.append('display_name',user.displayName||''); fd.append('email',user.email||'');
      const res = await fetch('api/login.php',{method:'POST',body:fd,credentials:'same-origin'});
      const data = await res.json();
      if(data.success){
        lib.role = data.role;
        const ov = document.getElementById('loginOverlay');
        ov.style.transition='opacity .5s'; ov.style.opacity='0';
        setTimeout(()=>ov.classList.add('hidden'),500);
        document.getElementById('app').classList.remove('hidden');
        const u = data.username;
        document.getElementById('userNameDisplay').textContent = u;
        document.getElementById('userRoleDisplay').textContent = data.role==='admin'?'Administrator':'Student';
        document.getElementById('userAvatar').textContent = u[0].toUpperCase();
        if(data.role==='admin'){document.getElementById('userMenu').classList.add('hidden');document.getElementById('adminMenu').classList.remove('hidden');lib.switchTab('admin-panel');}
        else lib.switchTab('catalog');
      } else {
        lib.showAlert('loginAlert', data.message||'Google login failed.');
        if(btn){btn.disabled=false;btn.innerHTML='<svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg> Continue with Google';}
      }
    } catch(e) {
      if(btn){btn.disabled=false;btn.innerHTML='<svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg> Continue with Google';}
      if(e.code !== 'auth/popup-closed-by-user') lib.showAlert('loginAlert','Google sign-in failed.');
    }
  };
  window._firebaseSignOut = () => signOut(auth).catch(()=>{});
</script>
<script>
function toggleLoginTheme() {
  const body = document.body;
  const btn  = document.getElementById('loginThemeToggle');
  const isLight = body.classList.toggle('light-mode');
  if(btn) btn.textContent = isLight ? '☀️' : '🌙';
  // sync sidebar toggle too
  const sb = document.getElementById('themeToggle');
  const lbl = document.getElementById('themeLabel');
  if(sb) sb.textContent = isLight ? '☀️' : '🌙';
  if(lbl) lbl.textContent = isLight ? 'Light Mode' : 'Dark Mode';
  localStorage.setItem('pdl-theme', isLight ? 'light' : 'dark');
}

// Restore theme on load
(function(){
  const saved = localStorage.getItem('pdl-theme');
  if(saved === 'light'){
    document.body.classList.add('light-mode');
    const btn = document.getElementById('loginThemeToggle');
    if(btn) btn.textContent = '☀️';
  }
})();
</script>
</body>
</html>