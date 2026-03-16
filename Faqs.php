<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>FAQs — Hope Foundation</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,700;0,900;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--orange:#F97316;--orange-deep:#EA580C;--orange-light:#FFF7ED;--dark:#0F0A06;--dark2:#1C1409;--mid:#5C4A35;--muted:#A0896E;--cream:#FDFAF6;--white:#FFFFFF;--border:rgba(249,115,22,0.12);--shadow:0 8px 40px rgba(15,10,6,0.10);--ease:cubic-bezier(0.4,0,0.2,1)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Outfit',sans-serif;background:var(--cream);color:var(--dark)}
nav{position:fixed;top:0;left:0;right:0;z-index:999;padding:0 60px;height:72px;display:flex;align-items:center;justify-content:space-between;background:rgba(253,250,246,0.92);backdrop-filter:blur(20px);border-bottom:1px solid var(--border)}
.nav-logo{font-family:'Fraunces',serif;font-size:22px;font-weight:700;color:var(--dark);text-decoration:none;display:flex;align-items:center;gap:10px}
.nav-logo span{color:var(--orange)}
.logo-heart{width:32px;height:32px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.nav-back{background:var(--orange);color:#fff;padding:10px 24px;border-radius:50px;text-decoration:none;font-size:14px;font-weight:600;transition:all 0.2s;display:flex;align-items:center;gap:7px}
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
.main{max-width:860px;margin:0 auto;padding:80px 40px}
.faq-group{margin-bottom:48px}
.faq-group-title{font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--orange);margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--orange-light)}
.faq-item{background:var(--white);border-radius:16px;border:1px solid var(--border);margin-bottom:12px;overflow:hidden;transition:border-color 0.2s}
.faq-item.open{border-color:rgba(249,115,22,0.3)}
.faq-q{padding:20px 24px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;font-size:15px;font-weight:600;color:var(--dark);gap:16px}
.faq-icon{width:28px;height:28px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;transition:all 0.3s;color:var(--orange);font-weight:700}
.faq-item.open .faq-icon{background:var(--orange);color:#fff;transform:rotate(45deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height 0.4s var(--ease),padding 0.3s}
.faq-a-inner{padding:0 24px 20px;font-size:14px;color:var(--muted);line-height:1.8;border-top:1px solid var(--border)}
.faq-item.open .faq-a{max-height:300px}
@media(max-width:768px){nav{padding:0 20px}.main{padding:60px 20px}}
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
    <div class="hero-tag">❓ Help Center</div>
    <h1>Frequently Asked <span>Questions</span></h1>
    <p>Everything you need to know about donating, volunteering and partnering with us.</p>
  </div>
</div>

<div class="main">
  <div class="faq-group">
    <div class="faq-group-title">💛 About Donations</div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        How can I donate to Hope Foundation?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">You can donate through our website by clicking the "Donate Now" button. We accept UPI, credit/debit cards and net banking. All transactions are 100% secure.</div>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        Is my donation tax-deductible?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">Yes! All donations to Hope Foundation are eligible for 80G tax exemption under the Income Tax Act. You will receive a receipt via email after your donation.</div>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        Can I make a recurring monthly donation?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">Absolutely! You can set up a monthly giving plan through our donation form. Monthly donors get special impact reports and recognition on our website.</div>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        What is the minimum donation amount?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">There is no minimum — every rupee counts! However, ₹500 sponsors a child's study materials for a month, and ₹1000 covers a free health camp visit for a family.</div>
      </div>
    </div>
  </div>

  <div class="faq-group">
    <div class="faq-group-title">🤝 About Volunteering</div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        How can I volunteer with Hope Foundation?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">Fill out our Join Us form on the homepage, select "Volunteer my time" and we will contact you within 48 hours with available opportunities that match your skills.</div>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        How many hours per week are required?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">We are flexible! You can volunteer as little as 2 hours per week or more depending on your availability. Weekend volunteering options are also available.</div>
      </div>
    </div>
  </div>

  <div class="faq-group">
    <div class="faq-group-title">🌐 About Partnerships</div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        Can my company partner with Hope Foundation?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">Yes! We welcome CSR partnerships, corporate volunteering and co-branded campaigns. Email us at info@hopefoundation.org to discuss partnership opportunities.</div>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        How do I start a fundraiser for Hope Foundation?
        <div class="faq-icon">+</div>
      </div>
      <div class="faq-a">
        <div class="faq-a-inner">You can start a fundraiser for your birthday, anniversary or any occasion. Contact us via the Reach Out page and we will set up a personalised fundraising page for you within 24 hours.</div>
      </div>
    </div>
  </div>
</div>

<script>
function toggleFaq(el) {
  const item = el.parentElement;
  const allItems = document.querySelectorAll('.faq-item');
  allItems.forEach(i => { if(i !== item) i.classList.remove('open'); });
  item.classList.toggle('open');
}
</script>
</body>
</html>