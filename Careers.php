<?php
// careers.php - Hope Foundation Careers Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Careers — Hope Foundation</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,500;0,700;0,900;1,300;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{
  --orange:#F97316;--orange-deep:#EA580C;--orange-light:#FFF7ED;
  --dark:#0F0A06;--dark2:#1C1409;--mid:#5C4A35;--muted:#A0896E;
  --cream:#FDFAF6;--white:#FFFFFF;--border:rgba(249,115,22,0.12);
  --shadow:0 8px 40px rgba(15,10,6,0.12);--shadow-lg:0 24px 80px rgba(15,10,6,0.2);
  --radius:20px;--ease:cubic-bezier(0.4,0,0.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Outfit',sans-serif;background:var(--cream);color:var(--dark);overflow-x:hidden}
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-thumb{background:var(--orange);border-radius:4px}

/* ── NAVBAR ── */
nav{position:fixed;top:0;left:0;right:0;z-index:999;padding:0 60px;height:72px;display:flex;align-items:center;justify-content:space-between;background:rgba(253,250,246,0.9);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);transition:box-shadow 0.3s}
nav.scrolled{box-shadow:0 4px 30px rgba(15,10,6,0.08)}
.nav-logo{font-family:'Fraunces',serif;font-size:22px;font-weight:700;color:var(--dark);letter-spacing:-0.3px;display:flex;align-items:center;gap:10px;text-decoration:none}
.nav-logo span{color:var(--orange)}
.logo-heart{width:32px;height:32px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.nav-links{display:flex;gap:8px;list-style:none;align-items:center}
.nav-links a{text-decoration:none;color:var(--mid);font-size:14px;font-weight:500;padding:8px 16px;border-radius:50px;transition:all 0.2s}
.nav-links a:hover,.nav-links a.active{background:var(--orange-light);color:var(--orange-deep)}
.nav-cta{background:var(--orange);color:#fff;border:none;padding:10px 24px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;cursor:pointer;transition:all 0.25s;display:flex;align-items:center;gap:7px;text-decoration:none}
.nav-cta:hover{background:var(--orange-deep);transform:translateY(-1px)}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:8px}
.hamburger span{width:22px;height:2px;background:var(--dark);border-radius:2px}

/* ── MEGA DROPDOWN ── */
.has-dropdown{position:relative}
.has-dropdown > a{display:flex;align-items:center;gap:5px;cursor:pointer}
.dropdown-arrow{font-size:10px;transition:transform 0.25s}
.has-dropdown.open .dropdown-arrow{transform:rotate(180deg)}
.mega-dropdown{display:none;position:absolute;top:calc(100% + 14px);left:50%;transform:translateX(-50%);background:#fff;border-radius:18px;box-shadow:0 20px 60px rgba(15,10,6,0.15);padding:28px 32px;width:700px;grid-template-columns:1fr 1fr 1px auto auto;gap:0 24px;z-index:9999;border:1px solid var(--border)}
.has-dropdown.open .mega-dropdown{display:grid}
.mega-col-title{font-size:10px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--muted);margin-bottom:14px;white-space:nowrap}
.mega-col ul{list-style:none;display:flex;flex-direction:column;gap:10px}
.mega-col ul li a{text-decoration:none;color:var(--dark);font-size:13.5px;font-weight:500;transition:color 0.18s;display:flex;align-items:center;gap:7px;padding:4px 0;white-space:nowrap}
.mega-col ul li a:hover{color:var(--orange);background:none}
.mega-badge{background:var(--orange);color:#fff;font-size:8px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:2px 7px;border-radius:50px}
.mega-divider{width:1px;background:var(--border);margin:0}
.mobile-menu{display:none;position:fixed;top:72px;left:0;right:0;background:rgba(253,250,246,0.97);backdrop-filter:blur(20px);padding:24px;flex-direction:column;gap:8px;z-index:998;border-bottom:1px solid var(--border)}
.mobile-menu.open{display:flex}
.mobile-menu a{text-decoration:none;color:var(--mid);font-size:15px;font-weight:500;padding:12px 16px;border-radius:12px}
.mobile-menu a:hover{background:var(--orange-light);color:var(--orange)}

/* ── HERO ── */
.careers-hero{padding-top:72px;background:linear-gradient(135deg,#0F0A06 0%,#2D1A08 60%,#1C1409 100%);position:relative;overflow:hidden;min-height:420px;display:flex;align-items:center}
.careers-hero::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.07) 1px,transparent 1px);background-size:28px 28px}
.careers-hero-glow{position:absolute;top:-10%;right:-5%;width:600px;height:600px;background:radial-gradient(circle,rgba(249,115,22,0.15) 0%,transparent 70%)}
.careers-hero-inner{position:relative;z-index:1;max-width:1200px;margin:0 auto;padding:70px 60px;width:100%}
.hero-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(249,115,22,0.15);border:1px solid rgba(249,115,22,0.3);color:#F97316;font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;padding:7px 18px;border-radius:50px;margin-bottom:20px}
.careers-hero h1{font-family:'Fraunces',serif;font-size:clamp(36px,5vw,64px);font-weight:900;color:#fff;letter-spacing:-2px;line-height:1.05;margin-bottom:16px}
.careers-hero h1 em{font-style:italic;color:var(--orange)}
.careers-hero p{font-size:17px;color:rgba(255,255,255,0.6);max-width:520px;line-height:1.75;margin-bottom:32px}
.hero-stats-row{display:flex;gap:32px;flex-wrap:wrap}
.h-stat{text-align:center}
.h-stat-num{font-family:'Fraunces',serif;font-size:30px;font-weight:900;color:var(--orange);line-height:1}
.h-stat-lbl{font-size:12px;color:rgba(255,255,255,0.45);margin-top:4px}

/* ── SECTION BASE ── */
section{padding:80px 60px}
.container{max-width:1200px;margin:0 auto}
.section-tag{display:inline-block;background:var(--orange-light);color:var(--orange-deep);font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;padding:6px 18px;border-radius:50px;margin-bottom:14px}
.section-title{font-family:'Fraunces',serif;font-size:clamp(28px,3.5vw,44px);font-weight:700;color:var(--dark);letter-spacing:-1px;line-height:1.1;margin-bottom:12px}
.section-title span{color:var(--orange)}
.section-sub{font-size:15px;color:var(--muted);line-height:1.75;max-width:540px}

/* ── WHY JOIN US ── */
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:48px}
.why-card{background:var(--white);border-radius:20px;padding:32px;border:1px solid var(--border);transition:all 0.3s;position:relative;overflow:hidden}
.why-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:var(--orange);transform:scaleX(0);transition:transform 0.3s}
.why-card:hover{transform:translateY(-6px);box-shadow:var(--shadow);border-color:rgba(249,115,22,0.2)}
.why-card:hover::after{transform:scaleX(1)}
.why-icon{font-size:36px;margin-bottom:16px;display:block}
.why-title{font-family:'Fraunces',serif;font-size:18px;font-weight:700;color:var(--dark);margin-bottom:8px}
.why-desc{font-size:14px;color:var(--muted);line-height:1.7}

/* ── JOB LISTINGS ── */
#openings{background:var(--white)}
.jobs-filter{display:flex;gap:10px;margin-bottom:36px;flex-wrap:wrap}
.filter-pill{background:var(--cream);border:1.5px solid var(--border);color:var(--mid);padding:8px 20px;border-radius:50px;font-size:13px;font-weight:600;cursor:pointer;transition:all 0.2s;font-family:'Outfit',sans-serif}
.filter-pill:hover,.filter-pill.active{background:var(--orange);border-color:var(--orange);color:#fff}
.jobs-grid{display:flex;flex-direction:column;gap:16px}
.job-card{background:var(--cream);border:1.5px solid var(--border);border-radius:18px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;gap:24px;transition:all 0.3s;cursor:pointer}
.job-card:hover{background:var(--white);border-color:rgba(249,115,22,0.3);box-shadow:var(--shadow);transform:translateX(6px)}
.job-left{flex:1}
.job-dept{font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--orange-deep);margin-bottom:6px}
.job-title{font-family:'Fraunces',serif;font-size:20px;font-weight:700;color:var(--dark);margin-bottom:8px;letter-spacing:-0.3px}
.job-tags{display:flex;gap:8px;flex-wrap:wrap}
.job-tag{font-size:12px;font-weight:500;color:var(--mid);background:var(--white);border:1px solid var(--border);padding:4px 12px;border-radius:50px}
.job-apply{background:var(--orange);color:#fff;border:none;padding:12px 26px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:13px;font-weight:700;cursor:pointer;transition:all 0.25s;white-space:nowrap}
.job-apply:hover{background:var(--orange-deep);transform:scale(1.04)}
.no-jobs{text-align:center;padding:60px;color:var(--muted);font-size:15px;display:none}

/* ── VALUES ── */
.values-section{background:linear-gradient(135deg,var(--dark),var(--dark2));padding:80px 60px;position:relative;overflow:hidden}
.values-section::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.06) 1px,transparent 1px);background-size:28px 28px}
.values-inner{max-width:1200px;margin:0 auto;position:relative;z-index:1}
.values-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:48px}
.val-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:18px;padding:28px 24px;text-align:center;transition:all 0.3s}
.val-card:hover{background:rgba(249,115,22,0.1);border-color:rgba(249,115,22,0.3);transform:translateY(-4px)}
.val-emoji{font-size:32px;margin-bottom:12px;display:block}
.val-title{font-family:'Fraunces',serif;font-size:16px;font-weight:700;color:#fff;margin-bottom:8px}
.val-desc{font-size:13px;color:rgba(255,255,255,0.5);line-height:1.6}

/* ── APPLY MODAL ── */
.modal{display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.6);align-items:center;justify-content:center;padding:20px}
.modal-content{background:var(--white);padding:40px;border-radius:24px;width:100%;max-width:520px;position:relative;box-shadow:var(--shadow-lg);max-height:90vh;overflow-y:auto}
.close-modal{position:absolute;right:20px;top:14px;font-size:28px;cursor:pointer;color:var(--muted);background:none;border:none;line-height:1}
.close-modal:hover{color:var(--orange-deep)}
.modal-title{font-family:'Fraunces',serif;font-size:24px;font-weight:700;color:var(--dark);margin-bottom:6px}
.modal-sub{font-size:14px;color:var(--muted);margin-bottom:28px}
.form-group{margin-bottom:18px}
.form-group label{display:block;font-size:13px;font-weight:600;color:var(--mid);margin-bottom:7px}
.form-group input,.form-group textarea,.form-group select{width:100%;padding:12px 16px;border:1.5px solid #EEE5DA;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;color:var(--dark);background:var(--cream);outline:none;transition:all 0.2s}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{border-color:var(--orange);background:#fff;box-shadow:0 0 0 4px rgba(249,115,22,0.08)}
.form-group textarea{resize:none;height:90px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.submit-btn{width:100%;background:var(--orange);color:#fff;padding:14px;border:none;border-radius:12px;font-family:'Outfit',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.25s;margin-top:8px}
.submit-btn:hover{background:var(--orange-deep);transform:translateY(-1px);box-shadow:0 10px 28px rgba(249,115,22,0.35)}
#applyJobTitle{font-weight:700;color:var(--orange)}

/* ── FOOTER ── */
footer{background:var(--dark)}
.footer-top{max-width:1200px;margin:0 auto;padding:64px 60px 40px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr;gap:40px}
.footer-brand{}
.footer-brand-logo{font-family:'Fraunces',serif;font-size:24px;font-weight:700;color:#fff;display:flex;align-items:center;gap:10px;margin-bottom:14px}
.footer-brand-logo span{color:var(--orange)}
.footer-logo-heart{width:32px;height:32px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.footer-brand p{font-size:13px;color:rgba(255,255,255,0.4);line-height:1.8;max-width:240px;margin-bottom:20px}
.footer-social{display:flex;gap:10px}
.social-btn{width:36px;height:36px;background:rgba(255,255,255,0.07);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;transition:all 0.2s;text-decoration:none;color:#fff}
.social-btn:hover{background:var(--orange);transform:translateY(-2px)}
.footer-col h4{font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.5);margin-bottom:18px}
.footer-col ul{list-style:none;display:flex;flex-direction:column;gap:11px}
.footer-col ul li a{color:rgba(255,255,255,0.45);text-decoration:none;font-size:13.5px;transition:color 0.2s}
.footer-col ul li a:hover{color:var(--orange)}
.footer-currency{margin-top:16px}
.currency-select{background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);color:rgba(255,255,255,0.6);padding:8px 14px;border-radius:8px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;cursor:pointer}
.footer-disclaimer{max-width:1200px;margin:0 auto;padding:20px 60px;border-top:1px solid rgba(255,255,255,0.06)}
.disclaimer-box{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:18px 22px}
.disclaimer-box strong{font-size:13px;font-weight:700;color:rgba(255,255,255,0.5);display:block;margin-bottom:6px}
.disclaimer-box p{font-size:12px;color:rgba(255,255,255,0.3);line-height:1.7}
.footer-bottom-bar{max-width:1200px;margin:0 auto;padding:20px 60px 32px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border-top:1px solid rgba(255,255,255,0.05)}
.footer-copy{font-size:12px;color:rgba(255,255,255,0.25)}
.footer-bottom-links{display:flex;gap:20px}
.footer-bottom-links a{font-size:12px;color:rgba(255,255,255,0.25);text-decoration:none;transition:color 0.2s}
.footer-bottom-links a:hover{color:var(--orange)}

/* ── LIVE CHAT ── */
.chat-bubble{position:fixed;bottom:28px;left:28px;z-index:800;width:52px;height:52px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px;cursor:pointer;box-shadow:0 6px 24px rgba(249,115,22,0.5);border:none;transition:all 0.25s;animation:chat-pulse 2.5s ease-in-out infinite}
.chat-bubble:hover{background:var(--orange-deep);transform:scale(1.1);animation:none}
@keyframes chat-pulse{0%,100%{box-shadow:0 6px 24px rgba(249,115,22,0.5)}50%{box-shadow:0 6px 32px rgba(249,115,22,0.8)}}
.chat-badge{position:absolute;top:-4px;right:-4px;width:18px;height:18px;background:#EF4444;border-radius:50%;font-size:10px;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center;border:2px solid #fff}
.chat-window{position:fixed;bottom:90px;left:28px;z-index:801;width:340px;background:#fff;border-radius:20px;box-shadow:0 20px 60px rgba(15,10,6,0.2);display:none;flex-direction:column;overflow:hidden;border:1px solid var(--border);animation:chat-open 0.3s var(--ease)}
.chat-window.open{display:flex}
@keyframes chat-open{from{opacity:0;transform:translateY(16px) scale(0.96)}to{opacity:1;transform:translateY(0) scale(1)}}
.chat-header{background:linear-gradient(135deg,var(--dark),var(--dark2));padding:16px 20px;display:flex;align-items:center;justify-content:space-between}
.chat-header-left{display:flex;align-items:center;gap:10px}
.chat-avatar{width:36px;height:36px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.chat-agent-name{font-size:14px;font-weight:600;color:#fff}
.chat-status{font-size:11px;color:rgba(255,255,255,0.5);display:flex;align-items:center;gap:5px}
.chat-status::before{content:'';width:7px;height:7px;background:#22C55E;border-radius:50%;display:inline-block}
.chat-close{background:none;border:none;color:rgba(255,255,255,0.5);font-size:20px;cursor:pointer;line-height:1;padding:0}
.chat-close:hover{color:#fff}
.chat-messages{flex:1;padding:16px;overflow-y:auto;display:flex;flex-direction:column;gap:12px;max-height:320px;min-height:220px;background:var(--cream)}
.msg{display:flex;gap:8px;align-items:flex-end}
.msg.agent{flex-direction:row}
.msg.user{flex-direction:row-reverse}
.msg-avatar{width:28px;height:28px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0}
.msg-bubble{padding:10px 14px;border-radius:14px;font-size:13px;line-height:1.55;max-width:220px}
.msg.agent .msg-bubble{background:#fff;color:var(--dark);border-bottom-left-radius:4px;box-shadow:0 2px 8px rgba(15,10,6,0.06)}
.msg.user .msg-bubble{background:var(--orange);color:#fff;border-bottom-right-radius:4px}
.msg-time{font-size:10px;color:var(--muted);margin-top:3px;text-align:right}
.chat-typing{display:flex;gap:4px;padding:10px 14px;background:#fff;border-radius:14px;width:fit-content;box-shadow:0 2px 8px rgba(15,10,6,0.06)}
.chat-typing span{width:7px;height:7px;background:var(--muted);border-radius:50%;animation:typing 1.2s infinite}
.chat-typing span:nth-child(2){animation-delay:0.2s}
.chat-typing span:nth-child(3){animation-delay:0.4s}
@keyframes typing{0%,60%,100%{transform:translateY(0)}30%{transform:translateY(-5px)}}
.chat-input-area{padding:12px 16px;border-top:1px solid var(--border);display:flex;gap:8px;background:#fff}
.chat-input{flex:1;border:1.5px solid #EEE5DA;border-radius:10px;padding:9px 14px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;resize:none;background:var(--cream);transition:border-color 0.2s}
.chat-input:focus{border-color:var(--orange);background:#fff}
.chat-send{background:var(--orange);border:none;color:#fff;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all 0.2s}
.chat-send:hover{background:var(--orange-deep)}
.chat-quick{padding:8px 16px 12px;background:#fff;display:flex;gap:7px;flex-wrap:wrap;border-top:1px solid #F3EBE0}
.quick-btn{background:var(--orange-light);color:var(--orange-deep);border:1px solid rgba(249,115,22,0.2);padding:5px 12px;border-radius:50px;font-size:11px;font-weight:600;cursor:pointer;transition:all 0.2s;font-family:'Outfit',sans-serif}
.quick-btn:hover{background:var(--orange);color:#fff}
.float-donate{position:fixed;bottom:28px;right:28px;z-index:500;background:var(--orange);color:#fff;border:none;padding:14px 24px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 8px 32px rgba(249,115,22,0.45);transition:all 0.25s;animation:float-anim 3s ease-in-out infinite;text-decoration:none}
.float-donate:hover{background:var(--orange-deep);transform:translateY(-3px) scale(1.04);animation:none}
@keyframes float-anim{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  nav{padding:0 28px}
  .nav-links{display:none}
  .hamburger{display:flex}
  .careers-hero-inner{padding:60px 28px}
  section{padding:60px 28px}
  .why-grid{grid-template-columns:1fr 1fr}
  .values-grid{grid-template-columns:repeat(2,1fr)}
  .footer-top{grid-template-columns:1fr 1fr;padding:48px 28px 32px}
  .footer-disclaimer,.footer-bottom-bar{padding-left:28px;padding-right:28px}
  .values-section{padding:60px 28px}
}
@media(max-width:600px){
  .why-grid,.values-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr}
  .form-row{grid-template-columns:1fr}
  .chat-window{width:calc(100vw - 32px);left:16px}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav id="navbar">
  <a href="index.php" class="nav-logo">
    <div class="logo-heart">💛</div>
    Hope <span>Foundation</span>
  </a>
  <ul class="nav-links">
    <li><a href="index.php#home">Home</a></li>
    <li><a href="index.php#about">About</a></li>
    <li class="has-dropdown" id="campaignsDropdown">
      <a href="index.php#campaigns" onclick="toggleDropdown(event)">
        Campaigns <span class="dropdown-arrow">▾</span>
      </a>
      <div class="mega-dropdown">
        <div class="mega-col">
          <div class="mega-col-title">Monthly Missions</div>
          <ul>
            <li><a href="campaign.php?campaign=no-child-orphaned">No Child Orphaned</a></li>
            <li><a href="campaign.php?campaign=protect-abandoned-elders">Protect Abandoned Elders</a></li>
            <li><a href="campaign.php?campaign=safe-water-for-all">Safe Water for All <span class="mega-badge">NEW</span></a></li>
            <li><a href="campaign.php?campaign=end-period-poverty">End Period Poverty</a></li>
            <li><a href="campaign.php?campaign=stop-animal-cruelty">Stop Animal Cruelty <span class="mega-badge">NEW</span></a></li>
          </ul>
        </div>
        <div class="mega-col">
          <div class="mega-col-title" style="visibility:hidden">_</div>
          <ul>
            <li><a href="campaign.php?campaign=feed-the-hungry">Feed the Hungry</a></li>
            <li><a href="campaign.php?campaign=right-to-clean-air">Right to Clean Air <span class="mega-badge">NEW</span></a></li>
            <li><a href="campaign.php?campaign=manage-indias-waste">Manage India's Waste</a></li>
            <li><a href="campaign.php?campaign=every-girl-in-school">Every Girl in School</a></li>
          </ul>
        </div>
        <div class="mega-divider"></div>
        <div class="mega-col">
          <div class="mega-col-title">By Cause</div>
          <ul>
            <li><a href="campaign.php?cause=children">🧒 Children</a></li>
            <li><a href="campaign.php?cause=health">❤️ Health</a></li>
            <li><a href="campaign.php?cause=animals">🐾 Animals</a></li>
            <li><a href="campaign.php?cause=elderly">🧓 Elderly</a></li>
          </ul>
        </div>
        <div class="mega-col">
          <div class="mega-col-title">By Location</div>
          <ul>
            <li><a href="campaign.php?location=chennai">🏙️ Chennai</a></li>
            <li><a href="campaign.php?location=bangalore">🌆 Bangalore</a></li>
            <li><a href="campaign.php?location=delhi">🏛️ Delhi</a></li>
            <li><a href="campaign.php?location=pan-india">🇮🇳 PAN India</a></li>
          </ul>
        </div>
      </div>
    </li>
    <li><a href="index.php#impact">Impact</a></li>
    <li><a href="index.php#partners">Partners</a></li>
    <li><a href="careers.php" class="active">Careers</a></li>
    <li><a href="index.php#join">Join Us</a></li>
  </ul>
  <a href="index.php#join" class="nav-cta">❤️ Donate Now</a>
  <div class="hamburger" id="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </div>
</nav>
<div class="mobile-menu" id="mobile-menu">
  <a href="index.php#home" onclick="closeMenu()">Home</a>
  <a href="index.php#about" onclick="closeMenu()">About</a>
  <a href="index.php#campaigns" onclick="closeMenu()">Campaigns</a>
  <a href="index.php#impact" onclick="closeMenu()">Impact</a>
  <a href="careers.php" onclick="closeMenu()">Careers</a>
  <a href="index.php#join" onclick="closeMenu()">Join Us</a>
</div>

<!-- HERO -->
<div class="careers-hero">
  <div class="careers-hero-glow"></div>
  <div class="careers-hero-inner">
    <div class="hero-tag">💼 We're Hiring</div>
    <h1>Work that truly<br><em>matters</em></h1>
    <p>Join a passionate team changing lives across India. Every role at Hope Foundation is a chance to create real, lasting impact.</p>
    <div class="hero-stats-row">
      <div class="h-stat"><div class="h-stat-num">40+</div><div class="h-stat-lbl">Team Members</div></div>
      <div class="h-stat"><div class="h-stat-num">9</div><div class="h-stat-lbl">Open Roles</div></div>
      <div class="h-stat"><div class="h-stat-num">4.8★</div><div class="h-stat-lbl">Team Rating</div></div>
      <div class="h-stat"><div class="h-stat-num">100%</div><div class="h-stat-lbl">Mission Driven</div></div>
    </div>
  </div>
</div>

<!-- WHY JOIN US -->
<section style="background:var(--cream)">
  <div class="container">
    <div class="section-tag">Why Hope Foundation</div>
    <h2 class="section-title">More than a job —<br>a <span>calling</span></h2>
    <div class="why-grid">
      <div class="why-card">
        <span class="why-icon">🌍</span>
        <div class="why-title">Real Impact</div>
        <div class="why-desc">Every day you'll see the direct results of your work — children learning, families eating, lives changing. Your contribution is tangible and meaningful.</div>
      </div>
      <div class="why-card">
        <span class="why-icon">📈</span>
        <div class="why-title">Grow With Us</div>
        <div class="why-desc">We invest in our people. Enjoy training programs, skill development workshops, and clear pathways to leadership within a fast-growing NGO.</div>
      </div>
      <div class="why-card">
        <span class="why-icon">🤝</span>
        <div class="why-title">Inclusive Culture</div>
        <div class="why-desc">A welcoming, diverse team that values every voice. We celebrate different perspectives and believe inclusion makes us stronger and more effective.</div>
      </div>
      <div class="why-card">
        <span class="why-icon">⚖️</span>
        <div class="why-title">Work-Life Balance</div>
        <div class="why-desc">Flexible hours, hybrid options, and a team that genuinely respects your personal time. Doing good work doesn't mean burning out.</div>
      </div>
      <div class="why-card">
        <span class="why-icon">💰</span>
        <div class="why-title">Competitive Pay</div>
        <div class="why-desc">Fair, transparent compensation benchmarked to the sector. We believe people doing meaningful work deserve to be paid meaningfully too.</div>
      </div>
      <div class="why-card">
        <span class="why-icon">🏥</span>
        <div class="why-title">Health Benefits</div>
        <div class="why-desc">Medical insurance, mental health support, and wellness programs — because we can't take care of others if we don't first take care of ourselves.</div>
      </div>
    </div>
  </div>
</section>

<!-- JOB OPENINGS -->
<section id="openings" style="background:var(--white)">
  <div class="container">
    <div class="section-tag">Open Positions</div>
    <h2 class="section-title">Find your <span>perfect role</span></h2>
    <p class="section-sub" style="margin-bottom:36px">Browse all current openings. We're always looking for passionate people to join our mission.</p>

    <!-- Filter pills -->
    <div class="jobs-filter">
      <button class="filter-pill active" onclick="filterJobs('all',this)">All Roles</button>
      <button class="filter-pill" onclick="filterJobs('Programs',this)">Programs</button>
      <button class="filter-pill" onclick="filterJobs('Technology',this)">Technology</button>
      <button class="filter-pill" onclick="filterJobs('Communications',this)">Communications</button>
      <button class="filter-pill" onclick="filterJobs('Finance',this)">Finance</button>
      <button class="filter-pill" onclick="filterJobs('Volunteer',this)">Volunteer</button>
    </div>

    <div class="jobs-grid" id="jobsGrid">

      <div class="job-card" data-dept="Programs">
        <div class="job-left">
          <div class="job-dept">Programs</div>
          <div class="job-title">Field Program Coordinator</div>
          <div class="job-tags">
            <span class="job-tag">📍 Chennai</span>
            <span class="job-tag">⏰ Full-time</span>
            <span class="job-tag">💼 2+ yrs exp</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Field Program Coordinator','Programs')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Programs">
        <div class="job-left">
          <div class="job-dept">Programs</div>
          <div class="job-title">Education Program Manager</div>
          <div class="job-tags">
            <span class="job-tag">📍 Chennai / Remote</span>
            <span class="job-tag">⏰ Full-time</span>
            <span class="job-tag">💼 3+ yrs exp</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Education Program Manager','Programs')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Technology">
        <div class="job-left">
          <div class="job-dept">Technology</div>
          <div class="job-title">Full Stack Developer</div>
          <div class="job-tags">
            <span class="job-tag">📍 Remote</span>
            <span class="job-tag">⏰ Full-time</span>
            <span class="job-tag">💼 PHP / React</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Full Stack Developer','Technology')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Technology">
        <div class="job-left">
          <div class="job-dept">Technology</div>
          <div class="job-title">UI / UX Designer</div>
          <div class="job-tags">
            <span class="job-tag">📍 Chennai / Remote</span>
            <span class="job-tag">⏰ Full-time</span>
            <span class="job-tag">💼 Figma expert</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('UI/UX Designer','Technology')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Communications">
        <div class="job-left">
          <div class="job-dept">Communications</div>
          <div class="job-title">Social Media Manager</div>
          <div class="job-tags">
            <span class="job-tag">📍 Chennai</span>
            <span class="job-tag">⏰ Full-time</span>
            <span class="job-tag">💼 1+ yr exp</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Social Media Manager','Communications')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Communications">
        <div class="job-left">
          <div class="job-dept">Communications</div>
          <div class="job-title">Content Writer & Storyteller</div>
          <div class="job-tags">
            <span class="job-tag">📍 Remote</span>
            <span class="job-tag">⏰ Part-time</span>
            <span class="job-tag">💼 Freelance OK</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Content Writer & Storyteller','Communications')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Finance">
        <div class="job-left">
          <div class="job-dept">Finance</div>
          <div class="job-title">Accounts & Compliance Officer</div>
          <div class="job-tags">
            <span class="job-tag">📍 Chennai</span>
            <span class="job-tag">⏰ Full-time</span>
            <span class="job-tag">💼 NGO/Tally exp</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Accounts & Compliance Officer','Finance')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Volunteer">
        <div class="job-left">
          <div class="job-dept">Volunteer</div>
          <div class="job-title">Weekend Teaching Volunteer</div>
          <div class="job-tags">
            <span class="job-tag">📍 Chennai</span>
            <span class="job-tag">⏰ Weekends</span>
            <span class="job-tag">💚 Unpaid / Stipend</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Weekend Teaching Volunteer','Volunteer')">Apply Now →</button>
      </div>

      <div class="job-card" data-dept="Volunteer">
        <div class="job-left">
          <div class="job-dept">Volunteer</div>
          <div class="job-title">Healthcare Camp Volunteer</div>
          <div class="job-tags">
            <span class="job-tag">📍 Chennai & Tamil Nadu</span>
            <span class="job-tag">⏰ Monthly camps</span>
            <span class="job-tag">💚 Medical students welcome</span>
          </div>
        </div>
        <button class="job-apply" onclick="openApply('Healthcare Camp Volunteer','Volunteer')">Apply Now →</button>
      </div>

    </div>
    <p class="no-jobs" id="noJobs">😔 No openings in this category right now. <a href="mailto:careers@hopefoundation.org" style="color:var(--orange)">Send us your resume anyway →</a></p>
  </div>
</section>

<!-- OUR VALUES -->
<div class="values-section">
  <div class="values-inner">
    <div class="section-tag" style="background:rgba(249,115,22,0.2);color:var(--orange)">Our Values</div>
    <h2 class="section-title" style="color:#fff">What drives us <span>every day</span></h2>
    <div class="values-grid">
      <div class="val-card">
        <span class="val-emoji">❤️</span>
        <div class="val-title">Compassion First</div>
        <div class="val-desc">Every decision starts with empathy for the communities we serve.</div>
      </div>
      <div class="val-card">
        <span class="val-emoji">🔍</span>
        <div class="val-title">Transparency</div>
        <div class="val-desc">We are open about how we work, where funds go and what results we achieve.</div>
      </div>
      <div class="val-card">
        <span class="val-emoji">🚀</span>
        <div class="val-title">Innovation</div>
        <div class="val-desc">We constantly explore better ways to create more impact with every rupee.</div>
      </div>
      <div class="val-card">
        <span class="val-emoji">🤝</span>
        <div class="val-title">Collaboration</div>
        <div class="val-desc">We achieve more together — with our team, partners, donors and communities.</div>
      </div>
    </div>
  </div>
</div>

<!-- APPLY MODAL -->
<div id="applyModal" class="modal">
  <div class="modal-content">
    <button class="close-modal" onclick="closeApply()">×</button>
    <div class="modal-title">Apply for <span id="applyJobTitle"></span></div>
    <p class="modal-sub">Fill in your details and we'll get back to you within 3 business days. 💛</p>
    <form id="applyForm" onsubmit="submitApply(event)">
      <div class="form-row">
        <div class="form-group">
          <label>First Name *</label>
          <input type="text" name="first_name" required placeholder="Rahul">
        </div>
        <div class="form-group">
          <label>Last Name</label>
          <input type="text" name="last_name" placeholder="Kumar">
        </div>
      </div>
      <div class="form-group">
        <label>Email Address *</label>
        <input type="email" name="email" required placeholder="rahul@email.com">
      </div>
      <div class="form-group">
        <label>Phone Number *</label>
        <input type="tel" name="phone" required placeholder="+91 9876543210">
      </div>
      <div class="form-group">
        <label>LinkedIn / Portfolio URL</label>
        <input type="url" name="portfolio" placeholder="https://linkedin.com/in/...">
      </div>
      <div class="form-group">
        <label>Why do you want to join Hope Foundation? *</label>
        <textarea name="motivation" required placeholder="Tell us what drives you..."></textarea>
      </div>
      <button type="submit" class="submit-btn" id="applySubmitBtn">Submit Application →</button>
    </form>
    <div id="applyMsg" style="margin-top:14px;text-align:center;font-weight:600;min-height:18px"></div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <div class="footer-brand-logo">
        <div class="footer-logo-heart">💛</div>
        Hope <span>Foundation</span>
      </div>
      <p>Be the reason someone smiles today. Making a kinder, fairer India since 2010 — one life at a time.</p>
      <div class="footer-social">
        <a class="social-btn" href="#" title="Facebook">📘</a>
        <a class="social-btn" href="#" title="Twitter">🐦</a>
        <a class="social-btn" href="#" title="Instagram">📸</a>
        <a class="social-btn" href="#" title="LinkedIn">💼</a>
        <a class="social-btn" href="#" title="YouTube">▶️</a>
      </div>
      <div class="footer-currency" style="margin-top:16px">
        <select class="currency-select">
          <option>INR (₹)</option>
          <option>USD ($)</option>
          <option>EUR (€)</option>
          <option>GBP (£)</option>
        </select>
      </div>
    </div>
    <div class="footer-col">
      <h4>About Us</h4>
      <ul>
        <li><a href="index.php#about">About Hope</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Indian Festival Calendar</a></li>
        <li><a href="careers.php">Careers</a></li>
        <li><a href="index.php#join">Contact Us</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Fundraiser Support</h4>
      <ul>
        <li><a href="#">FAQs</a></li>
        <li><a href="index.php#join">Reach Out</a></li>
        <li><a href="#">80G Tax Exemption</a></li>
        <li><a href="#">Donor Guide</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Start a Fundraiser for</h4>
      <ul>
        <li><a href="#">NGO Partnership</a></li>
        <li><a href="#">Birthday Campaign</a></li>
        <li><a href="#">Corporate CSR</a></li>
        <li><a href="#">Memorial Fund</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Donate to</h4>
      <ul>
        <li><a href="campaign.php?cause=children">Children 🧒</a></li>
        <li><a href="campaign.php?cause=health">Health ❤️</a></li>
        <li><a href="campaign.php?cause=animals">Animals 🐾</a></li>
        <li><a href="campaign.php?cause=elderly">Elderly 🧓</a></li>
        <li><a href="campaign.php">All NGOs →</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-disclaimer">
    <div class="disclaimer-box">
      <strong>Disclaimer</strong>
      <p>Use of beneficiary information including images, videos and testimonials in our campaigns is necessary for creating awareness about charitable causes in order to bring traction and obtain donations for charitable activities. Information is used and processed with valid consent. This statement is issued in compliance with the Consumer Protection Act, 2019, as amended from time to time.</p>
    </div>
  </div>
  <div class="footer-bottom-bar">
    <div class="footer-copy">© 2025 Hope Foundation, Chennai. All rights reserved. | Registered NGO</div>
    <div class="footer-bottom-links">
      <a href="#">Terms</a>
      <a href="#">Privacy Policy</a>
      <a href="#">Refund Policy</a>
    </div>
  </div>
</footer>

<!-- LIVE CHAT WIDGET -->
<button class="chat-bubble" id="chatBubble" onclick="toggleChat()" title="Live Chat">
  💬
  <span class="chat-badge" id="chatBadge">1</span>
</button>

<div class="chat-window" id="chatWindow">
  <div class="chat-header">
    <div class="chat-header-left">
      <div class="chat-avatar">💛</div>
      <div>
        <div class="chat-agent-name">Hope Support</div>
        <div class="chat-status">Online — typically replies in minutes</div>
      </div>
    </div>
    <button class="chat-close" onclick="toggleChat()">×</button>
  </div>
  <div class="chat-messages" id="chatMessages">
    <div class="msg agent">
      <div class="chat-avatar" style="width:28px;height:28px;font-size:12px">💛</div>
      <div>
        <div class="msg-bubble">👋 Hi there! Welcome to Hope Foundation. How can I help you today?</div>
        <div class="msg-time">Just now</div>
      </div>
    </div>
  </div>
  <div class="chat-quick" id="quickReplies">
    <button class="quick-btn" onclick="quickSend('I want to donate')">💛 Donate</button>
    <button class="quick-btn" onclick="quickSend('Tell me about volunteering')">🤝 Volunteer</button>
    <button class="quick-btn" onclick="quickSend('I want to apply for a job')">💼 Careers</button>
    <button class="quick-btn" onclick="quickSend('Partner with us')">🤝 Partner</button>
  </div>
  <div class="chat-input-area">
    <textarea class="chat-input" id="chatInput" rows="1" placeholder="Type a message…" onkeydown="chatEnter(event)"></textarea>
    <button class="chat-send" onclick="sendMessage()">➤</button>
  </div>
</div>

<!-- FLOATING DONATE -->
<a href="index.php#join" class="float-donate">❤️ Donate Now</a>

<script>
// ── NAVBAR
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>30);
});
function toggleMenu(){document.getElementById('mobile-menu').classList.toggle('open')}
function closeMenu(){document.getElementById('mobile-menu').classList.remove('open')}
function toggleDropdown(e){
  e.preventDefault();
  document.getElementById('campaignsDropdown').classList.toggle('open');
}
document.addEventListener('click',function(e){
  const dd=document.getElementById('campaignsDropdown');
  if(dd&&!dd.contains(e.target))dd.classList.remove('open');
});

// ── JOB FILTER
function filterJobs(dept, btn) {
  document.querySelectorAll('.filter-pill').forEach(p=>p.classList.remove('active'));
  btn.classList.add('active');
  let visible = 0;
  document.querySelectorAll('.job-card').forEach(card=>{
    const show = dept==='all' || card.dataset.dept===dept;
    card.style.display = show ? 'flex' : 'none';
    if(show) visible++;
  });
  document.getElementById('noJobs').style.display = visible===0 ? 'block' : 'none';
}

// ── APPLY MODAL
function openApply(title, dept) {
  document.getElementById('applyJobTitle').textContent = title;
  document.getElementById('applyModal').style.display = 'flex';
  document.getElementById('applyMsg').innerHTML = '';
}
function closeApply() {
  document.getElementById('applyModal').style.display = 'none';
}
window.onclick = function(e){
  if(e.target===document.getElementById('applyModal')) closeApply();
};
function submitApply(e) {
  e.preventDefault();
  const btn = document.getElementById('applySubmitBtn');
  btn.disabled = true; btn.textContent = 'Submitting...';
  setTimeout(()=>{
    document.getElementById('applyMsg').style.color='#059669';
    document.getElementById('applyMsg').innerHTML='✅ Application submitted! We\'ll contact you within 3 days. 💛';
    btn.disabled=false; btn.textContent='Submit Application →';
    document.getElementById('applyForm').reset();
  },1200);
}

// ── LIVE CHAT
let chatOpen = false;
const botReplies = {
  'donate':       'Amazing! 💛 You can donate directly at <a href="index.php#campaigns" style="color:var(--orange)">our campaigns page</a>. Every rupee creates real impact!',
  'volunteer':    '🤝 We love volunteers! Please fill out the <a href="index.php#join" style="color:var(--orange)">Join Us form</a> and select "Volunteer my time". We\'ll be in touch!',
  'job':          '💼 Check out all our open roles on this <a href="#openings" style="color:var(--orange)">careers page</a>! Click "Apply Now" on any role that excites you.',
  'partner':      '🤝 Partnerships are the heart of our work! Email us at <a href="mailto:info@hopefoundation.org" style="color:var(--orange)">info@hopefoundation.org</a> or use the <a href="index.php#join" style="color:var(--orange)">contact form</a>.',
  'default':      'Thank you for reaching out! 💛 For specific queries please email us at <a href="mailto:info@hopefoundation.org" style="color:var(--orange)">info@hopefoundation.org</a> or call +91 9876543210.',
};

function toggleChat() {
  chatOpen = !chatOpen;
  document.getElementById('chatWindow').classList.toggle('open', chatOpen);
  if(chatOpen){
    document.getElementById('chatBadge').style.display='none';
    document.getElementById('chatInput').focus();
  }
}

function getReply(msg) {
  msg = msg.toLowerCase();
  if(msg.includes('donat')||msg.includes('pay')||msg.includes('money')||msg.includes('fund')) return botReplies.donate;
  if(msg.includes('volunteer')||msg.includes('help')||msg.includes('time')) return botReplies.volunteer;
  if(msg.includes('job')||msg.includes('career')||msg.includes('apply')||msg.includes('work')||msg.includes('hire')) return botReplies.job;
  if(msg.includes('partner')||msg.includes('ngo')||msg.includes('collaborate')) return botReplies.partner;
  return botReplies.default;
}

function appendMsg(text, type) {
  const msgs = document.getElementById('chatMessages');
  const now = new Date().toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit'});
  const div = document.createElement('div');
  div.className = 'msg ' + type;
  if(type==='agent'){
    div.innerHTML = `<div class="chat-avatar" style="width:28px;height:28px;font-size:12px">💛</div>
      <div><div class="msg-bubble">${text}</div><div class="msg-time">${now}</div></div>`;
  } else {
    div.innerHTML = `<div><div class="msg-bubble">${text}</div><div class="msg-time" style="text-align:right">${now}</div></div>`;
  }
  msgs.appendChild(div);
  msgs.scrollTop = msgs.scrollHeight;
}

function showTyping() {
  const msgs = document.getElementById('chatMessages');
  const t = document.createElement('div');
  t.className='msg agent'; t.id='typingIndicator';
  t.innerHTML=`<div class="chat-avatar" style="width:28px;height:28px;font-size:12px">💛</div>
    <div class="chat-typing"><span></span><span></span><span></span></div>`;
  msgs.appendChild(t);
  msgs.scrollTop=msgs.scrollHeight;
}

function sendMessage() {
  const input = document.getElementById('chatInput');
  const text = input.value.trim();
  if(!text) return;
  appendMsg(text, 'user');
  input.value='';
  document.getElementById('quickReplies').style.display='none';
  showTyping();
  setTimeout(()=>{
    const t = document.getElementById('typingIndicator');
    if(t) t.remove();
    appendMsg(getReply(text), 'agent');
  }, 1000 + Math.random()*600);
}

function quickSend(text) {
  document.getElementById('chatInput').value = text;
  sendMessage();
}

function chatEnter(e) {
  if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();sendMessage();}
}
</script>
</body>
</html>