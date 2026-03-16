<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Memorial Fund — Hope Foundation</title>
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
.intro-box{background:var(--white);border-radius:24px;padding:44px;border:1px solid var(--border);margin-bottom:48px;text-align:center}
.intro-box p{font-size:16px;color:var(--mid);line-height:1.9;max-width:680px;margin:0 auto}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
.features{display:flex;flex-direction:column;gap:16px;margin-bottom:28px}
.feat{display:flex;align-items:flex-start;gap:16px;background:var(--white);border-radius:16px;padding:20px;border:1px solid var(--border);transition:all 0.25s}
.feat:hover{border-color:rgba(249,115,22,0.25);transform:translateX(6px)}
.feat-icon{width:44px;height:44px;background:var(--orange-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.feat h4{font-size:14px;font-weight:700;margin-bottom:4px}
.feat p{font-size:13px;color:var(--muted);line-height:1.6}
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
@media(max-width:900px){nav{padding:0 20px}.grid{grid-template-columns:1fr}.main{padding:60px 20px}}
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
    <div class="hero-tag">🕯️ In Loving Memory</div>
    <h1>Create a <span>Memorial Fund</span></h1>
    <p>Honour the memory of a loved one by channelling the goodness they lived into a cause that lives on.</p>
  </div>
</div>
<div class="main">
  <div class="intro-box">
    <p>A memorial fund is a beautiful way to celebrate the life of someone special. Instead of flowers, invite friends and family to donate in their name — creating a legacy of hope and kindness that never fades.</p>
  </div>
  <div class="grid">
    <div>
      <h2 class="section-title">What we <span>provide</span></h2>
      <p class="section-sub">We handle everything with care and respect, so you can focus on what matters most.</p>
      <div class="features">
        <div class="feat"><div class="feat-icon">🕯️</div><div><h4>Dedicated Memorial Page</h4><p>A beautiful tribute page with your loved one's photo, story and donation link.</p></div></div>
        <div class="feat"><div class="feat-icon">💌</div><div><h4>Thank You Notes</h4><p>We send personal thank you notes to everyone who donates in their memory.</p></div></div>
        <div class="feat"><div class="feat-icon">📊</div><div><h4>Impact Report</h4><p>A final impact report showing exactly how the memorial fund changed lives.</p></div></div>
        <div class="feat"><div class="feat-icon">🏅</div><div><h4>Certificate of Legacy</h4><p>A framed certificate of legacy presented to the family acknowledging the fund.</p></div></div>
        <div class="feat"><div class="feat-icon">🔒</div><div><h4>No Time Limit</h4><p>Your memorial page stays active as long as you wish — no expiry date.</p></div></div>
      </div>
    </div>
    <div class="form-card">
      <h3 style="font-family:'Fraunces',serif;font-size:24px;font-weight:700;margin-bottom:6px">🕯️ Create a Memorial Fund</h3>
      <p style="font-size:14px;color:var(--muted);margin-bottom:28px">We'll set up the page with love and care within 24 hours.</p>
      <form onsubmit="event.preventDefault();alert('🕯️ Memorial fund request received. We will be in touch with care and respect within 24 hours.')">
        <div class="f-group"><label>Name of Loved One</label><input type="text" placeholder="Their full name" required/></div>
        <div class="f-group"><label>Your Name (Organiser)</label><input type="text" placeholder="Your name" required/></div>
        <div class="f-group"><label>Your Relationship</label><input type="text" placeholder="e.g. Son, Daughter, Friend"/></div>
        <div class="f-group"><label>Your Email</label><input type="email" placeholder="your@email.com" required/></div>
        <div class="f-group"><label>Your Phone</label><input type="tel" placeholder="+91 9876543210"/></div>
        <div class="f-group"><label>Cause to Support</label>
          <select><option>Education</option><option>Healthcare</option><option>Food Support</option><option>General Hope Fund</option></select>
        </div>
        <div class="f-group"><label>Their Story (Optional)</label><textarea placeholder="Share a few words about your loved one..."></textarea></div>
        <button type="submit" class="submit-btn">🕯️ Create Memorial Fund →</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>