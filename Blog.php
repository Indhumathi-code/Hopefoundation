<?php $currentPage = 'blog.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Blog — Hope Foundation</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,500;0,700;0,900;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--orange:#F97316;--orange-deep:#EA580C;--orange-light:#FFF7ED;--dark:#0F0A06;--dark2:#1C1409;--mid:#5C4A35;--muted:#A0896E;--cream:#FDFAF6;--white:#fff;--border:rgba(249,115,22,0.12);--shadow:0 8px 40px rgba(15,10,6,0.10);--shadow-lg:0 24px 80px rgba(15,10,6,0.18);--radius:20px;--ease:cubic-bezier(0.4,0,0.2,1)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Outfit',sans-serif;background:var(--cream);color:var(--dark);overflow-x:hidden}
::-webkit-scrollbar{width:4px}::-webkit-scrollbar-thumb{background:var(--orange);border-radius:4px}
nav{position:fixed;top:0;left:0;right:0;z-index:999;padding:0 60px;height:72px;display:flex;align-items:center;justify-content:space-between;background:rgba(253,250,246,0.9);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);transition:box-shadow 0.3s}
nav.scrolled{box-shadow:0 4px 30px rgba(15,10,6,0.08)}
.nav-logo{font-family:'Fraunces',serif;font-size:22px;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:10px;text-decoration:none}
.nav-logo span{color:var(--orange)}
.logo-heart{width:32px;height:32px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.nav-links{display:flex;gap:8px;list-style:none;align-items:center}
.nav-links a{text-decoration:none;color:var(--mid);font-size:14px;font-weight:500;padding:8px 16px;border-radius:50px;transition:all 0.2s}
.nav-links a:hover,.nav-links a.active{background:var(--orange-light);color:var(--orange-deep)}
.nav-cta{background:var(--orange);color:#fff;border:none;padding:10px 24px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;cursor:pointer;transition:all 0.25s;display:flex;align-items:center;gap:7px}
.nav-cta:hover{background:var(--orange-deep);transform:translateY(-1px)}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:8px}
.hamburger span{width:22px;height:2px;background:var(--dark);border-radius:2px}
.has-dropdown{position:relative}
.has-dropdown>a{display:flex;align-items:center;gap:5px;cursor:pointer}
.dropdown-arrow{font-size:10px;transition:transform 0.25s}
.has-dropdown.open .dropdown-arrow{transform:rotate(180deg)}
.mega-dropdown{display:none;position:absolute;top:calc(100% + 14px);left:50%;transform:translateX(-50%);background:#fff;border-radius:18px;box-shadow:0 20px 60px rgba(15,10,6,0.15);padding:28px 32px;width:700px;grid-template-columns:1fr 1fr 1px auto auto;gap:0 24px;z-index:9999;border:1px solid var(--border)}
.has-dropdown.open .mega-dropdown{display:grid}
.mega-col-title{font-size:10px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--muted);margin-bottom:14px}
.mega-col ul{list-style:none;display:flex;flex-direction:column;gap:10px}
.mega-col ul li a{text-decoration:none;color:var(--dark);font-size:13.5px;font-weight:500;transition:color 0.18s;display:flex;align-items:center;gap:7px;padding:4px 0}
.mega-col ul li a:hover{color:var(--orange);background:none}
.mega-badge{background:var(--orange);color:#fff;font-size:8px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:2px 7px;border-radius:50px}
.mega-divider{width:1px;background:var(--border)}
.mobile-menu{display:none;position:fixed;top:72px;left:0;right:0;background:rgba(253,250,246,0.97);backdrop-filter:blur(20px);padding:24px;flex-direction:column;gap:8px;z-index:998;border-bottom:1px solid var(--border)}
.mobile-menu.open{display:flex}
.mobile-menu a{text-decoration:none;color:var(--mid);font-size:15px;font-weight:500;padding:12px 16px;border-radius:12px}
.mobile-menu a:hover{background:var(--orange-light);color:var(--orange)}
/* Hero */
.page-hero{padding-top:72px;background:linear-gradient(135deg,#0F0A06,#2D1A08);position:relative;overflow:hidden}
.page-hero::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.07) 1px,transparent 1px);background-size:28px 28px}
.page-hero-glow{position:absolute;top:-10%;right:-5%;width:500px;height:500px;background:radial-gradient(circle,rgba(249,115,22,0.14) 0%,transparent 70%)}
.page-hero-inner{position:relative;z-index:1;max-width:1200px;margin:0 auto;padding:70px 60px 60px}
.hero-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(249,115,22,0.15);border:1px solid rgba(249,115,22,0.3);color:#F97316;font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;padding:7px 18px;border-radius:50px;margin-bottom:18px}
.page-hero h1{font-family:'Fraunces',serif;font-size:clamp(36px,5vw,62px);font-weight:900;color:#fff;letter-spacing:-2px;margin-bottom:14px;line-height:1.05}
.page-hero h1 em{font-style:italic;color:var(--orange)}
.page-hero p{font-size:16px;color:rgba(255,255,255,0.55);max-width:500px;line-height:1.75}
/* Blog grid */
.blog-section{max-width:1200px;margin:0 auto;padding:70px 60px}
.section-tag{display:inline-block;background:var(--orange-light);color:var(--orange-deep);font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;padding:6px 18px;border-radius:50px;margin-bottom:14px}
.section-title{font-family:'Fraunces',serif;font-size:clamp(28px,3.5vw,44px);font-weight:700;color:var(--dark);letter-spacing:-1px;margin-bottom:36px}
.section-title span{color:var(--orange)}
.blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.blog-card{background:var(--white);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);transition:all 0.35s var(--ease);text-decoration:none;color:inherit;display:block}
.blog-card:hover{transform:translateY(-10px);box-shadow:var(--shadow-lg)}
.blog-img{width:100%;height:200px;object-fit:cover;transition:transform 0.5s}
.blog-card:hover .blog-img{transform:scale(1.05)}
.blog-body{padding:24px}
.blog-cat{font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--orange-deep);margin-bottom:8px}
.blog-title{font-family:'Fraunces',serif;font-size:20px;font-weight:700;color:var(--dark);margin-bottom:10px;letter-spacing:-0.3px;line-height:1.3}
.blog-excerpt{font-size:13px;color:var(--muted);line-height:1.7;margin-bottom:16px}
.blog-meta{display:flex;align-items:center;justify-content:space-between;font-size:12px;color:var(--muted)}
.blog-author{display:flex;align-items:center;gap:7px}
.blog-av{width:24px;height:24px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;color:#fff;font-weight:700}
.read-more{color:var(--orange-deep);font-weight:700;font-size:12px}
/* Featured */
.featured-card{background:var(--white);border-radius:24px;overflow:hidden;box-shadow:var(--shadow-lg);display:grid;grid-template-columns:1fr 1fr;margin-bottom:48px;text-decoration:none;color:inherit;transition:transform 0.3s}
.featured-card:hover{transform:translateY(-6px)}
.featured-img{width:100%;height:100%;min-height:320px;object-fit:cover}
.featured-body{padding:40px}
.featured-tag{display:inline-block;background:var(--orange);color:#fff;font-size:10px;font-weight:800;letter-spacing:2px;text-transform:uppercase;padding:5px 14px;border-radius:50px;margin-bottom:14px}
.featured-title{font-family:'Fraunces',serif;font-size:28px;font-weight:700;color:var(--dark);margin-bottom:14px;letter-spacing:-0.5px;line-height:1.2}
.featured-excerpt{font-size:14px;color:var(--muted);line-height:1.75;margin-bottom:20px}
.featured-read{color:var(--orange-deep);font-weight:700;font-size:14px;display:flex;align-items:center;gap:6px}
/* Footer */
.new-footer{background:var(--dark)}
.nf-top{max-width:1200px;margin:0 auto;padding:64px 60px 44px;display:grid;grid-template-columns:1.8fr 1fr 1fr 1fr 1fr;gap:48px}
.nf-brand-logo{font-family:'Fraunces',serif;font-size:24px;font-weight:700;color:#fff;display:flex;align-items:center;gap:10px;margin-bottom:14px;text-decoration:none}
.nf-brand-logo span{color:var(--orange)}
.nf-logo-box{width:34px;height:34px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.nf-brand-desc{font-size:13px;color:rgba(255,255,255,0.38);line-height:1.85;max-width:230px;margin-bottom:22px}
.nf-social{display:flex;gap:9px;margin-bottom:22px}
.nf-social a{width:36px;height:36px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.08);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;text-decoration:none;transition:all 0.22s}
.nf-social a:hover{background:var(--orange);transform:translateY(-2px)}
.nf-col h4{font-size:10.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:rgba(255,255,255,0.38);margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,0.06)}
.nf-col ul{list-style:none;display:flex;flex-direction:column;gap:11px}
.nf-col ul li a{color:rgba(226, 207, 207, 0.45);text-decoration:none;font-size:13.5px;transition:color 0.2s}
.nf-col ul li a:hover{color:var(--orange)}
.nf-divider{border:none;border-top:1px solid rgba(255,255,255,0.06);margin:0 60px}
.nf-disclaimer{max-width:1200px;margin:0 auto;padding:24px 60px}
.nf-disclaimer-box{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:18px 24px}
.nf-disclaimer-box strong{font-size:12px;font-weight:700;color:rgba(255,255,255,0.38);display:block;margin-bottom:7px;text-transform:uppercase}
.nf-disclaimer-box p{font-size:12px;color:rgba(255,255,255,0.25);line-height:1.75}
.nf-bottom{max-width:1200px;margin:0 auto;padding:18px 60px 36px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border-top:1px solid rgba(255,255,255,0.05)}
.nf-copy{font-size:12px;color:rgba(255,255,255,0.22)}
.nf-bottom-links{display:flex;gap:22px}
.nf-bottom-links a{font-size:12px;color:rgba(255,255,255,0.22);text-decoration:none;transition:color 0.2s}
.nf-bottom-links a:hover{color:var(--orange)}
.float-donate{position:fixed;bottom:28px;right:28px;z-index:500;background:var(--orange);color:#fff;border:none;padding:14px 24px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 8px 32px rgba(249,115,22,0.45);transition:all 0.25s;animation:float-anim 3s ease-in-out infinite;text-decoration:none}
.float-donate:hover{background:var(--orange-deep);animation:none}
@keyframes float-anim{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
@media(max-width:1024px){nav{padding:0 28px}.nav-links{display:none}.hamburger{display:flex}.page-hero-inner,.blog-section{padding-left:24px;padding-right:24px}.nf-top{grid-template-columns:1fr 1fr;padding:48px 28px 36px}.nf-divider,.nf-disclaimer,.nf-bottom{margin:0;padding-left:28px;padding-right:28px}}
@media(max-width:600px){.blog-grid{grid-template-columns:1fr}.featured-card{grid-template-columns:1fr}.featured-img{height:200px}.nf-top{grid-template-columns:1fr}}
</style>
</head>
<body>

<nav id="navbar">
  <a href="index.php" class="nav-logo"><div class="logo-heart">💛</div>Hope <span>Foundation</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="index.php#about">About</a></li>
    <li class="has-dropdown" id="campaignsDropdown">
      <a href="index.php#campaigns" onclick="toggleDropdown(event)">Campaigns <span class="dropdown-arrow">▾</span></a>
      <div class="mega-dropdown">
        <div class="mega-col"><div class="mega-col-title">Monthly Missions</div><ul>
          <li><a href="campaign.php?campaign=no-child-orphaned">No Child Orphaned</a></li>
          <li><a href="campaign.php?campaign=safe-water-for-all">Safe Water for All <span class="mega-badge">NEW</span></a></li>
          <li><a href="campaign.php?campaign=end-period-poverty">End Period Poverty</a></li>
          <li><a href="campaign.php?campaign=feed-the-hungry">Feed the Hungry</a></li>
          <li><a href="campaign.php?campaign=every-girl-in-school">Every Girl in School</a></li>
        </ul></div>
        <div class="mega-col"><div class="mega-col-title" style="visibility:hidden">_</div><ul>
          <li><a href="campaign.php?campaign=right-to-clean-air">Right to Clean Air <span class="mega-badge">NEW</span></a></li>
          <li><a href="campaign.php?campaign=stop-animal-cruelty">Stop Animal Cruelty <span class="mega-badge">NEW</span></a></li>
          <li><a href="campaign.php?campaign=manage-indias-waste">Manage India's Waste</a></li>
          <li><a href="campaign.php?campaign=protect-abandoned-elders">Protect Abandoned Elders</a></li>
        </ul></div>
        <div class="mega-divider"></div>
        <div class="mega-col"><div class="mega-col-title">By Cause</div><ul>
          <li><a href="campaign.php?cause=children">🧒 Children</a></li>
          <li><a href="campaign.php?cause=health">❤️ Health</a></li>
          <li><a href="campaign.php?cause=animals">🐾 Animals</a></li>
          <li><a href="campaign.php?cause=elderly">🧓 Elderly</a></li>
        </ul></div>
        <div class="mega-col"><div class="mega-col-title">By Location</div><ul>
          <li><a href="campaign.php?location=chennai">🏙️ Chennai</a></li>
          <li><a href="campaign.php?location=bangalore">🌆 Bangalore</a></li>
          <li><a href="campaign.php?location=delhi">🏛️ Delhi</a></li>
          <li><a href="campaign.php?location=pan-india">🇮🇳 PAN India</a></li>
        </ul></div>
      </div>
    </li>
    <li><a href="index.php#impact">Impact</a></li>
    <li><a href="blog.php" class="active">Blog</a></li>
    <li><a href="careers.php">Careers</a></li>
    <li><a href="index.php#join">Join Us</a></li>
  </ul>
  <button class="nav-cta" onclick="window.location='index.php#join'">❤️ Donate Now</button>
  <div class="hamburger" id="hamburger" onclick="toggleMenu()"><span></span><span></span><span></span></div>
</nav>
<div class="mobile-menu" id="mobile-menu">
  <a href="index.php">Home</a><a href="index.php#about">About</a>
  <a href="index.php#campaigns">Campaigns</a><a href="blog.php">Blog</a>
  <a href="careers.php">Careers</a><a href="index.php#join">Join Us</a>
</div>

<!-- Hero -->
<div class="page-hero">
  <div class="page-hero-glow"></div>
  <div class="page-hero-inner">
    <div class="hero-tag">✍️ Stories & Updates</div>
    <h1>Hope Foundation <em>Blog</em></h1>
    <p>Real stories of change, field updates and insights from our work across India.</p>
  </div>
</div>

<!-- Blog Content -->
<div class="blog-section">
  <div class="section-tag">Featured Story</div>

  <!-- Featured Post -->
  <a href="#" class="featured-card">
    <img class="featured-img" src="https://www.globalgiving.org/pfil/1877/ph_1877_99954.jpg" alt="Featured"/>
    <div class="featured-body">
      <span class="featured-tag">📚 Education</span>
      <div class="featured-title">How 500 children got their first school bags this December</div>
      <p class="featured-excerpt">Last month, Hope Foundation volunteers distributed school bags, books and stationery to 500 children across 8 schools in Chennai's most underserved communities. Here's what happened when we arrived.</p>
      <span class="featured-read">Read Full Story →</span>
    </div>
  </a>

  <div class="section-tag">Latest Posts</div>
  <h2 class="section-title">Stories of <span>Impact</span></h2>

  <div class="blog-grid">
    <?php
    $posts = [
      ['cat'=>'Healthcare','img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSagp1r5bS9_SrV7AeJcGG6ftRCAmDmDnTxdA&s','title'=>'Free health camp serves 300 families in Vyasarpadi','excerpt'=>'Our mobile medical unit spent three days in Vyasarpadi, providing free check-ups, medicines and referrals to 300 families who had never seen a doctor.','author'=>'Dr. Meena','date'=>'Feb 15, 2026'],
      ['cat'=>'Food','img'=>'https://akshayachaitanya.org/public/assets/images/akc-donate-bg-11.webp','title'=>'Community kitchen milestone: 10,000 meals served','excerpt'=>'Our Kotturpuram kitchen just crossed 10,000 hot meals served since opening. Meet the volunteers who cook with love every single morning.','author'=>'Priya R','date'=>'Feb 10, 2026'],
      ['cat'=>'Education','img'=>'https://media.istockphoto.com/id/519317054/photo/reach-out-and-touch-their-lives.jpg?s=612x612&w=0&k=20&c=Vdr9OxvZPf7G4I6rEhy5y2C2ijCNT4d0qopSKDgLCMg=','title'=>'Kavya scores 98% — a girl who once had no school','excerpt'=>'Three years ago Kavya, 14, had never been to school. After joining our programme, she just scored 98% in her Class 10 board exams.','author'=>'Suresh K','date'=>'Feb 5, 2026'],
      ['cat'=>'Volunteering','img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTUP0PRY2KIyHBCv5L9yITcgSd_LN0gYnsLHg&s','title'=>'25 IT professionals spent their weekend building classrooms','excerpt'=>'A group of software engineers swapped their laptops for bricks last weekend to build two new classrooms in rural Villupuram.','author'=>'Arun M','date'=>'Jan 28, 2026'],
      ['cat'=>'Animal Welfare','img'=>'https://www.efsa.europa.eu/sites/default/files/styles/social_media_share/public/2021-03/animal-welfare.jpg?h=827069f2&itok=r8v0Xeh8','title'=>'Operation Paws: 200 street dogs vaccinated in one day','excerpt'=>'Our animal welfare team partnered with three veterinary colleges to vaccinate 200 street dogs in a single 8-hour drive across North Chennai.','author'=>'Dr. Raji','date'=>'Jan 20, 2026'],
      ['cat'=>'Water','img'=>'https://cdn.hswstatic.com/gif/water-update.jpg','title'=>'Clean water finally reaches Villupuram village after 5 years','excerpt'=>'A village of 800 people in Villupuram district has clean piped water for the first time in five years, thanks to your donations.','author'=>'Vikram S','date'=>'Jan 14, 2026'],
    ];
    foreach($posts as $p): ?>
    <a href="#" class="blog-card">
      <img class="blog-img" src="<?php echo $p['img']; ?>" alt="<?php echo htmlspecialchars($p['title']); ?>"/>
      <div class="blog-body">
        <div class="blog-cat"><?php echo $p['cat']; ?></div>
        <div class="blog-title"><?php echo htmlspecialchars($p['title']); ?></div>
        <p class="blog-excerpt"><?php echo htmlspecialchars(substr($p['excerpt'],0,110)).'...'; ?></p>
        <div class="blog-meta">
          <div class="blog-author">
            <div class="blog-av"><?php echo strtoupper($p['author'][0]); ?></div>
            <span><?php echo $p['author']; ?></span>
          </div>
          <span class="read-more"><?php echo $p['date']; ?></span>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- FOOTER -->
<footer class="new-footer">
  <div class="nf-top">
    <div>
      <a href="index.php" class="nf-brand-logo"><div class="nf-logo-box">💛</div>Hope <span>Foundation</span></a>
      <p class="nf-brand-desc">Be the reason someone smiles today. Making a kinder, fairer India since 2010.</p>
      <div class="nf-social">
        <a href="#">📘</a><a href="#">🐦</a><a href="#">📸</a><a href="#">💼</a><a href="#">▶️</a>
      </div>
    </div>
    <div class="nf-col"><h4>About Us</h4><ul>
      <li><a href="index.php#about">About Hope</a></li>
      <li><a href="blog.php">Blog</a></li>
      <li><a href="festival.php">Indian Festival Calendar</a></li>
      <li><a href="careers.php">Careers</a></li>
      <li><a href="index.php#join">Contact Us</a></li>
    </ul></div>
    <div class="nf-col"><h4>Fundraiser Support</h4><ul>
      <li><a href="faq.php">FAQs</a></li>
      <li><a href="index.php#join">Reach Out</a></li>
      <li><a href="#">80G Tax Exemption</a></li>
      <li><a href="#">Donor Guide</a></li>
    </ul></div>
    <div class="nf-col"><h4>Start a Fundraiser for</h4><ul>
      <li><a href="#">NGO</a></li>
      <li><a href="#">Birthday Campaign</a></li>
      <li><a href="#">Corporate CSR</a></li>
      <li><a href="#">Memorial Fund</a></li>
    </ul></div>
    <div class="nf-col"><h4>Donate to</h4><ul>
      <li><a href="campaign.php?cause=children">Social Causes</a></li>
      <li><a href="campaign.php">NGOs</a></li>
      <li><a href="campaign.php?cause=children">🧒 Children</a></li>
      <li><a href="campaign.php?cause=health">❤️ Health</a></li>
      <li><a href="campaign.php?cause=elderly">🧓 Elderly</a></li>
    </ul></div>
  </div>
  <hr class="nf-divider"/>
  <div class="nf-disclaimer"><div class="nf-disclaimer-box">
    <strong>Disclaimer</strong>
    <p>Use of beneficiary information in our campaigns is with valid consent, in compliance with the Consumer Protection Act, 2019.</p>
  </div></div>
  <div class="nf-bottom">
    <div class="nf-copy">© 2025 Hope Foundation, Chennai. All rights reserved.</div>
    <div class="nf-bottom-links"><a href="#">Terms</a><a href="#">Privacy Policy</a></div>
  </div>
</footer>

<a href="index.php#join" class="float-donate">❤️ Donate Now</a>

<script>
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>30));
function toggleMenu(){document.getElementById('mobile-menu').classList.toggle('open')}
function toggleDropdown(e){e.preventDefault();document.getElementById('campaignsDropdown').classList.toggle('open')}
document.addEventListener('click',function(e){const d=document.getElementById('campaignsDropdown');if(d&&!d.contains(e.target))d.classList.remove('open')});
</script>
</body></html>