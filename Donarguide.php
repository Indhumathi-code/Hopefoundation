<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Donor Guide — Hope Foundation</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,700;0,900;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--orange:#F97316;--orange-deep:#EA580C;--orange-light:#FFF7ED;--dark:#0F0A06;--mid:#5C4A35;--muted:#A0896E;--cream:#FDFAF6;--white:#FFFFFF;--border:rgba(249,115,22,0.12);--shadow:0 8px 40px rgba(15,10,6,0.10)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Outfit',sans-serif;background:var(--cream);color:var(--dark)}
nav{position:fixed;top:0;left:0;right:0;z-index:999;padding:0 60px;height:72px;display:flex;align-items:center;justify-content:space-between;background:rgba(253,250,246,0.92);backdrop-filter:blur(20px);border-bottom:1px solid var(--border)}
.nav-logo{font-family:'Fraunces',serif;font-size:22px;font-weight:700;color:var(--dark);text-decoration:none;display:flex;align-items:center;gap:10px}
.nav-logo span{color:var(--orange)}
.logo-heart{width:32px;height:32px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.nav-back{background:var(--orange);color:#fff;padding:10px 24px;border-radius:50px;text-decoration:none;font-size:14px;font-weight:600;transition:all 0.2s}
.nav-back:hover{background:var(--orange-deep);transform:translateY(-1px)}
.hero{padding-top:72px;background:linear-gradient(135deg,#0F0A06,#2D1A08);position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.07) 1px,transparent 1px);background-size:28px 28px}
.hero-glow{position:absolute;top:-100px;right:-100px;width:500px;height:500px;background:radial-gradient(circle,rgba(249,115,22,0.18) 0%,transparent 65%);animation:gp 4s ease-in-out infinite}
@keyframes gp{0%,100%{opacity:0.6;transform:scale(1)}50%{opacity:1;transform:scale(1.08)}}
.hero-inner{max-width:800px;margin:0 auto;padding:80px 40px;text-align:center;position:relative;z-index:1}
.hero-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(249,115,22,0.12);border:1px solid rgba(249,115,22,0.3);color:var(--orange);font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;padding:6px 16px;border-radius:50px;margin-bottom:24px}
.hero h1{font-family:'Fraunces',serif;font-size:clamp(36px,5vw,64px);font-weight:900;color:#fff;letter-spacing:-2px;margin-bottom:16px;line-height:1.05}
.hero h1 span{color:var(--orange);font-style:italic}
.hero p{font-size:17px;color:rgba(255,255,255,0.55);line-height:1.75;font-weight:300}
.main{max-width:1100px;margin:0 auto;padding:80px 40px}
.guide-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-bottom:64px}
.guide-card{background:var(--white);border-radius:20px;padding:32px 24px;border:1px solid var(--border);transition:all 0.3s;position:relative;overflow:hidden}
.guide-card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--orange-light),transparent);opacity:0;transition:opacity 0.3s}
.guide-card:hover{transform:translateY(-8px);box-shadow:var(--shadow);border-color:rgba(249,115,22,0.25)}
.guide-card:hover::before{opacity:1}
.g-icon{font-size:36px;margin-bottom:16px;position:relative;z-index:1}
.g-title{font-family:'Fraunces',serif;font-size:20px;font-weight:700;color:var(--dark);margin-bottom:10px;position:relative;z-index:1}
.g-desc{font-size:13px;color:var(--muted);line-height:1.75;position:relative;z-index:1}
.impact-section{background:linear-gradient(135deg,#0F0A06,#2D1A08);border-radius:24px;padding:52px;margin-bottom:48px;position:relative;overflow:hidden}
.impact-section::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.07) 1px,transparent 1px);background-size:24px 24px}
.impact-section h2{font-family:'Fraunces',serif;font-size:32px;font-weight:900;color:#fff;margin-bottom:8px;position:relative;z-index:1}
.impact-section h2 span{color:var(--orange);font-style:italic}
.impact-section p{font-size:15px;color:rgba(255,255,255,0.5);margin-bottom:36px;position:relative;z-index:1}
.impact-row{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;position:relative;z-index:1}
.imp-item{background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:20px;text-align:center}
.imp-amount{font-family:'Fraunces',serif;font-size:22px;font-weight:700;color:var(--orange);margin-bottom:4px}
.imp-label{font-size:12px;color:rgba(255,255,255,0.5)}
.section-title{font-family:'Fraunces',serif;font-size:32px;font-weight:700;color:var(--dark);margin-bottom:8px}
.section-title span{color:var(--orange)}
.timeline{display:flex;flex-direction:column;gap:0;margin-top:32px}
.t-item{display:flex;gap:24px;padding-bottom:32px;position:relative}
.t-item:not(:last-child)::before{content:'';position:absolute;left:21px;top:44px;bottom:0;width:2px;background:var(--border)}
.t-dot{width:44px;height:44px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;box-shadow:0 0 0 6px var(--orange-light)}
.t-body{padding-top:8px}
.t-title{font-size:15px;font-weight:700;color:var(--dark);margin-bottom:5px}
.t-desc{font-size:13px;color:var(--muted);line-height:1.65}
@media(max-width:900px){nav{padding:0 20px}.main{padding:60px 20px}.guide-grid{grid-template-columns:1fr 1fr}.impact-row{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.guide-grid{grid-template-columns:1fr}.impact-row{grid-template-columns:1fr 1fr}}
</style>
</head>
<body>
<nav>
  <a href="index.php" class="nav-logo"><div class="logo-heart">💛</div>Hope <span>Foundation</span></a>
  <a href="index.php" class="nav-back">← Back to Home</a>
</nav>

<div class="hero">
  <div class="hero-glow"></div>
  <div class="hero-inner">
    <div class="hero-tag">💛 For Donors</div>
    <h1>Your Complete <span>Donor Guide</span></h1>
    <p>Everything you need to know to make the most of your generosity.</p>
  </div>
</div>

<div class="main">
  <div class="guide-grid">
    <div class="guide-card"><div class="g-icon">💳</div><div class="g-title">How to Donate</div><div class="g-desc">Donate online via UPI, credit/debit card or net banking. Every transaction is 100% safe and encrypted.</div></div>
    <div class="guide-card"><div class="g-icon">📋</div><div class="g-title">Tax Benefits</div><div class="g-desc">All donations qualify for 50% deduction under Section 80G. You will receive your receipt automatically by email.</div></div>
    <div class="guide-card"><div class="g-icon">🔄</div><div class="g-title">Monthly Giving</div><div class="g-desc">Set up a recurring donation and create lasting impact. Monthly donors get exclusive impact reports every quarter.</div></div>
    <div class="guide-card"><div class="g-icon">🎂</div><div class="g-title">Birthday Fundraiser</div><div class="g-desc">Turn your special day into a campaign for change. Start a birthday fundraiser and invite friends to donate in your name.</div></div>
    <div class="guide-card"><div class="g-icon">🏢</div><div class="g-title">Corporate CSR</div><div class="g-desc">Partner with us for your company's CSR activities. We handle end-to-end reporting and impact documentation.</div></div>
    <div class="guide-card"><div class="g-icon">🌟</div><div class="g-title">Sponsor a Child</div><div class="g-desc">₹500/month sponsors one child's complete education needs — books, uniforms and school fees for a full year.</div></div>
  </div>

  <div class="impact-section">
    <h2>What your <span>donation</span> does</h2>
    <p>See exactly how every rupee you give creates real, tangible impact.</p>
    <div class="impact-row">
      <div class="imp-item"><div class="imp-amount">₹100</div><div class="imp-label">Buys school supplies for 1 child</div></div>
      <div class="imp-item"><div class="imp-amount">₹500</div><div class="imp-label">Funds 1 month of education</div></div>
      <div class="imp-item"><div class="imp-amount">₹1,000</div><div class="imp-label">1 family health camp visit</div></div>
      <div class="imp-item"><div class="imp-amount">₹1,500</div><div class="imp-label">Feeds a family for 1 week</div></div>
    </div>
  </div>

  <h2 class="section-title">After you donate — <span>what happens next?</span></h2>
  <div class="timeline">
    <div class="t-item"><div class="t-dot">💳</div><div class="t-body"><div class="t-title">Payment Confirmed</div><div class="t-desc">Your payment is securely processed and confirmed immediately.</div></div></div>
    <div class="t-item"><div class="t-dot">📧</div><div class="t-body"><div class="t-title">Receipt Sent</div><div class="t-desc">An 80G tax receipt is emailed to you within 24 hours.</div></div></div>
    <div class="t-item"><div class="t-dot">💛</div><div class="t-body"><div class="t-title">Funds Allocated</div><div class="t-desc">Your donation is allocated to the campaign you chose within 48 hours.</div></div></div>
    <div class="t-item"><div class="t-dot">📊</div><div class="t-body"><div class="t-title">Impact Report</div><div class="t-desc">You receive a quarterly impact report showing exactly how your donation was used.</div></div></div>
  </div>
</div>
</body>
</html>