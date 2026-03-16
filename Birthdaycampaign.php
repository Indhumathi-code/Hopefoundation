<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Birthday Campaign — Hope Foundation</title>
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
.grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
.steps{display:flex;flex-direction:column;gap:16px;margin-bottom:32px}
.step{display:flex;gap:16px;align-items:flex-start;background:var(--white);border-radius:16px;padding:20px;border:1px solid var(--border);transition:all 0.25s}
.step:hover{border-color:rgba(249,115,22,0.25);transform:translateX(6px)}
.step-num{width:40px;height:40px;background:var(--orange);border-radius:10px;display:flex;align-items:center;justify-content:center;font-family:'Fraunces',serif;font-size:18px;font-weight:900;color:#fff;flex-shrink:0}
.step h4{font-size:14px;font-weight:700;margin-bottom:4px}
.step p{font-size:13px;color:var(--muted);line-height:1.6}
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
    <div class="hero-tag">🎂 Birthday Fundraiser</div>
    <h1>Make Your Birthday <span>Matter</span></h1>
    <p>Skip the gifts this year. Ask friends and family to donate in your name — and change a child's life.</p>
  </div>
</div>
<div class="main">
  <div class="grid">
    <div>
      <h2 class="section-title">How it <span>works</span></h2>
      <p class="section-sub">Starting a birthday fundraiser takes less than 5 minutes — and creates impact that lasts a lifetime.</p>
      <div class="steps">
        <div class="step"><div class="step-num">1</div><div><h4>Fill the Form</h4><p>Tell us your name, birthday and your fundraising goal amount.</p></div></div>
        <div class="step"><div class="step-num">2</div><div><h4>Get Your Page</h4><p>We create a personalised fundraising page for you within 24 hours.</p></div></div>
        <div class="step"><div class="step-num">3</div><div><h4>Share with Friends</h4><p>Share your page link on WhatsApp, Instagram and Facebook.</p></div></div>
        <div class="step"><div class="step-num">4</div><div><h4>Watch Impact Grow</h4><p>Track donations in real time and see the lives you're changing.</p></div></div>
      </div>
    </div>
    <div class="form-card">
      <h3 style="font-family:'Fraunces',serif;font-size:24px;font-weight:700;margin-bottom:6px">🎂 Start My Birthday Fundraiser</h3>
      <p style="font-size:14px;color:var(--muted);margin-bottom:28px">Your page will be ready within 24 hours.</p>
      <form onsubmit="event.preventDefault();alert('🎉 Birthday fundraiser registered! We will send your page link within 24 hours.')">
        <div class="f-group"><label>Your Name</label><input type="text" placeholder="Your full name" required/></div>
        <div class="f-group"><label>Your Birthday</label><input type="date" required/></div>
        <div class="f-group"><label>Email</label><input type="email" placeholder="your@email.com" required/></div>
        <div class="f-group"><label>Phone</label><input type="tel" placeholder="+91 9876543210"/></div>
        <div class="f-group"><label>Fundraising Goal (₹)</label><input type="number" placeholder="e.g. 10000" min="500"/></div>
        <div class="f-group"><label>Cause</label>
          <select><option>Education</option><option>Healthcare</option><option>Food Support</option><option>General</option></select>
        </div>
        <div class="f-group"><label>Personal Message</label><textarea placeholder="Why are you fundraising? (shown on your page)"></textarea></div>
        <button type="submit" class="submit-btn">🎂 Create My Page →</button>
        
      </form>
     
</script>
    </div>
  </div>
</div>
</body>
</html>