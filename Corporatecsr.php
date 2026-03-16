<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Corporate CSR — Hope Foundation</title>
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
.cards-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-bottom:64px}
.c-card{background:var(--white);border-radius:20px;padding:28px 24px;border:1px solid var(--border);transition:all 0.3s}
.c-card:hover{transform:translateY(-8px);box-shadow:var(--shadow);border-color:rgba(249,115,22,0.25)}
.c-icon{font-size:32px;margin-bottom:14px}
.c-title{font-family:'Fraunces',serif;font-size:18px;font-weight:700;color:var(--dark);margin-bottom:8px}
.c-desc{font-size:13px;color:var(--muted);line-height:1.75}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
.section-title{font-family:'Fraunces',serif;font-size:clamp(28px,3.5vw,40px);font-weight:700;color:var(--dark);letter-spacing:-1px;margin-bottom:12px}
.section-title span{color:var(--orange)}
.section-sub{font-size:15px;color:var(--muted);line-height:1.75;margin-bottom:32px}
.form-card{background:var(--white);border-radius:24px;padding:40px;box-shadow:var(--shadow)}
.f-group{margin-bottom:18px}
.f-group label{display:block;font-size:12px;font-weight:700;color:var(--mid);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:7px}
.f-group input,.f-group textarea,.f-group select{width:100%;padding:13px 16px;border:1.5px solid #EEE5DA;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;color:var(--dark);background:var(--cream);outline:none;transition:all 0.2s}
.f-group input:focus,.f-group textarea:focus,.f-group select:focus{border-color:var(--orange);background:#fff;box-shadow:0 0 0 4px rgba(249,115,22,0.08)}
.f-group textarea{resize:none;height:100px}
.submit-btn{width:100%;background:var(--orange);color:#fff;border:none;padding:14px;border-radius:12px;font-family:'Outfit',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.25s}
.submit-btn:hover{background:var(--orange-deep);transform:translateY(-1px);box-shadow:0 10px 28px rgba(249,115,22,0.35)}
.info-row{display:flex;flex-direction:column;gap:14px}
.info-item{display:flex;align-items:flex-start;gap:14px;background:var(--white);border-radius:14px;padding:18px;border:1px solid var(--border);transition:all 0.25s}
.info-item:hover{border-color:rgba(249,115,22,0.25);transform:translateX(6px)}
.info-icon{width:40px;height:40px;background:var(--orange-light);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.info-item h4{font-size:14px;font-weight:700;margin-bottom:3px}
.info-item p{font-size:13px;color:var(--muted)}
@media(max-width:900px){nav{padding:0 20px}.grid{grid-template-columns:1fr}.cards-grid{grid-template-columns:1fr 1fr}.main{padding:60px 20px}}
@media(max-width:600px){.cards-grid{grid-template-columns:1fr}}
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
    <div class="hero-tag">🏢 Corporate CSR</div>
    <h1>Make CSR <span>Meaningful</span></h1>
    <p>Partner with Hope Foundation to fulfil your company's CSR mandate while creating real, measurable impact across India.</p>
  </div>
</div>
<div class="main">
  <div class="cards-grid">
    <div class="c-card"><div class="c-icon">📊</div><div class="c-title">Full Compliance Reports</div><div class="c-desc">Detailed CSR reports with utilisation certificates, photos and impact metrics for your annual filing.</div></div>
    <div class="c-card"><div class="c-icon">🤝</div><div class="c-title">Employee Volunteering</div><div class="c-desc">Organise team volunteering days at our centres — building team spirit while giving back.</div></div>
    <div class="c-card"><div class="c-icon">🏅</div><div class="c-title">Brand Recognition</div><div class="c-desc">Your company logo featured on our website, events and social media as a proud CSR partner.</div></div>
    <div class="c-card"><div class="c-icon">🎯</div><div class="c-title">Targeted Impact</div><div class="c-desc">Choose your focus — education, healthcare or food security — and we'll direct funds accordingly.</div></div>
    <div class="c-card"><div class="c-icon">📋</div><div class="c-title">80G Tax Exemption</div><div class="c-desc">All corporate donations qualify for 80G deductions under Indian Income Tax Act.</div></div>
    <div class="c-card"><div class="c-icon">📸</div><div class="c-title">Site Visits</div><div class="c-desc">Arrange visits to our field programmes so your team can see the direct impact of your contribution.</div></div>
  </div>
  <div class="grid">
    <div>
      <h2 class="section-title">What we <span>offer</span></h2>
      <p class="section-sub">Flexible CSR partnership options designed for companies of all sizes.</p>
      <div class="info-row">
        <div class="info-item"><div class="info-icon">💰</div><div><h4>Minimum CSR Contribution</h4><p>Starting from ₹1 Lakh — no upper limit.</p></div></div>
        <div class="info-item"><div class="info-icon">📅</div><div><h4>Annual or Project-Based</h4><p>One-time project funding or ongoing annual partnership.</p></div></div>
        <div class="info-item"><div class="info-icon">📄</div><div><h4>Documentation Support</h4><p>We provide all documents required for MCA/ROC CSR filing.</p></div></div>
        <div class="info-item"><div class="info-icon">🌍</div><div><h4>Pan India Reach</h4><p>Projects in Chennai, Bangalore, Delhi and more cities.</p></div></div>
      </div>
    </div>
    <div class="form-card">
      <h3 style="font-family:'Fraunces',serif;font-size:24px;font-weight:700;margin-bottom:6px">🏢 CSR Enquiry</h3>
      <p style="font-size:14px;color:var(--muted);margin-bottom:28px">Our CSR team will respond within 1 business day.</p>
      <form onsubmit="event.preventDefault();alert('✅ CSR enquiry received! Our team will contact you within 24 hours.')">
        <div class="f-group"><label>Company Name</label><input type="text" placeholder="Your company name" required/></div>
        <div class="f-group"><label>Contact Person</label><input type="text" placeholder="Your name" required/></div>
        <div class="f-group"><label>Designation</label><input type="text" placeholder="e.g. CSR Manager"/></div>
        <div class="f-group"><label>Email</label><input type="email" placeholder="csr@company.com" required/></div>
        <div class="f-group"><label>Phone</label><input type="tel" placeholder="+91 9876543210"/></div>
        <div class="f-group"><label>Budget Range</label>
          <select><option>₹1L – ₹5L</option><option>₹5L – ₹25L</option><option>₹25L – ₹1Cr</option><option>Above ₹1Cr</option></select>
        </div>
        <div class="f-group"><label>Message</label><textarea placeholder="Tell us about your CSR goals..."></textarea></div>
        <button type="submit" class="submit-btn">Send CSR Enquiry →</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>