<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Reach Out — Hope Foundation</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,700;0,900;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--orange:#F97316;--orange-deep:#EA580C;--orange-light:#FFF7ED;--dark:#0F0A06;--mid:#5C4A35;--muted:#A0896E;--cream:#FDFAF6;--white:#FFFFFF;--border:rgba(249,115,22,0.12);--shadow:0 8px 40px rgba(15,10,6,0.10);--ease:cubic-bezier(0.4,0,0.2,1)}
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
.contact-cards{display:flex;flex-direction:column;gap:16px}
.c-card{background:var(--white);border-radius:18px;padding:24px;border:1px solid var(--border);display:flex;align-items:flex-start;gap:16px;transition:all 0.25s}
.c-card:hover{border-color:rgba(249,115,22,0.3);transform:translateX(6px)}
.c-icon{width:48px;height:48px;background:var(--orange-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.c-label{font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.c-val{font-size:15px;font-weight:600;color:var(--dark)}
.c-val a{color:var(--dark);text-decoration:none}
.c-val a:hover{color:var(--orange)}
.section-tag{display:inline-block;background:var(--orange-light);color:var(--orange-deep);font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;padding:6px 18px;border-radius:50px;margin-bottom:16px}
.section-title{font-family:'Fraunces',serif;font-size:clamp(28px,3.5vw,42px);font-weight:700;color:var(--dark);letter-spacing:-1px;line-height:1.1;margin-bottom:12px}
.section-title span{color:var(--orange)}
.section-sub{font-size:15px;color:var(--muted);line-height:1.75;margin-bottom:36px}
.form-card{background:var(--white);border-radius:24px;padding:40px;box-shadow:var(--shadow)}
.f-group{margin-bottom:18px}
.f-group label{display:block;font-size:12px;font-weight:700;color:var(--mid);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:7px}
.f-group input,.f-group textarea,.f-group select{width:100%;padding:13px 16px;border:1.5px solid #EEE5DA;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;color:var(--dark);background:var(--cream);outline:none;transition:all 0.2s}
.f-group input:focus,.f-group textarea:focus,.f-group select:focus{border-color:var(--orange);background:#fff;box-shadow:0 0 0 4px rgba(249,115,22,0.08)}
.f-group textarea{resize:none;height:110px}
.submit-btn{width:100%;background:var(--orange);color:#fff;border:none;padding:14px;border-radius:12px;font-family:'Outfit',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.25s}
.submit-btn:hover{background:var(--orange-deep);transform:translateY(-1px);box-shadow:0 10px 28px rgba(249,115,22,0.35)}
.map-wrap{background:var(--white);border-radius:18px;overflow:hidden;border:1px solid var(--border);height:220px;display:flex;align-items:center;justify-content:center;margin-top:16px;font-size:14px;color:var(--muted)}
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
    <div class="hero-tag">📬 Contact Us</div>
    <h1>Reach <span>Out</span> to Us</h1>
    <p>Have a question, idea or just want to say hello? We'd love to hear from you.</p>
  </div>
</div>

<div class="main">
  <div class="grid">
    <div>
      <div class="section-tag">Get In Touch</div>
      <h2 class="section-title">We're here to <span>help</span></h2>
      <p class="section-sub">Reach us anytime — for donations, volunteering, partnerships or general enquiries.</p>
      <div class="contact-cards">
        <div class="c-card"><div class="c-icon">📧</div><div><div class="c-label">Email</div><div class="c-val"><a href="mailto:info@hopefoundation.org">info@hopefoundation.org</a></div></div></div>
        <div class="c-card"><div class="c-icon">📞</div><div><div class="c-label">Phone</div><div class="c-val"><a href="tel:+919876543210">+91 9876543210</a></div></div></div>
        <div class="c-card"><div class="c-icon">📍</div><div><div class="c-label">Address</div><div class="c-val">Chennai, Tamil Nadu, India — 600 001</div></div></div>
        <div class="c-card"><div class="c-icon">🕐</div><div><div class="c-label">Working Hours</div><div class="c-val">Mon – Sat: 9:00 AM – 6:00 PM</div></div></div>
      </div>
      <div class="map-wrap">📍 Chennai, Tamil Nadu — Map coming soon</div>
    </div>
    <div class="form-card">
      <h3 style="font-family:'Fraunces',serif;font-size:24px;font-weight:700;margin-bottom:6px">Send a Message</h3>
      <p style="font-size:14px;color:var(--muted);margin-bottom:28px">We'll get back to you within 24 hours.</p>
      <form id="reachForm" onsubmit="submitForm(event)">
        <div class="f-group"><label>Full Name</label><input type="text" name="name" placeholder="Your name" required/></div>
        <div class="f-group"><label>Email Address</label><input type="email" name="email" placeholder="your@email.com" required/></div>
        <div class="f-group"><label>Phone Number</label><input type="tel" name="phone" placeholder="+91 9876543210"/></div>
        <div class="f-group"><label>Subject</label>
          <select name="subject" required>
            <option value="">-- Select --</option>
            <option>General Enquiry</option>
            <option>Donation Help</option>
            <option>Volunteering</option>
            <option>Partnership</option>
            <option>Media / Press</option>
            <option>Other</option>
          </select>
        </div>
        <div class="f-group"><label>Message</label><textarea name="message" placeholder="How can we help you?" required></textarea></div>
        <button type="submit" class="submit-btn">Send Message →</button>
      </form>
    </div>
  </div>
</div>

<script>
function submitForm(e) {
  e.preventDefault();
  alert('✅ Message sent! We will contact you within 24 hours.');
  e.target.reset();
}
</script>
</body>
</html>