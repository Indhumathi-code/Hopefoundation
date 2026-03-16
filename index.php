<?php 
include "Db.php";

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        echo "<script>
                window.addEventListener('load', function() {
                    alert('✅ Thank you! We will contact you soon.');
                });
              </script>";
    } elseif ($_GET['status'] == 'error') {
        echo "<script>
                window.addEventListener('load', function() {
                    alert('❌ Something went wrong. Please try again.');
                });
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Hope Foundation — Be The Reason Someone Smiles</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,500;0,700;0,900;1,300;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root {
  --orange: #F97316;
  --orange-deep: #EA580C;
  --orange-light: #FFF7ED;
  --orange-glow: rgba(249,115,22,0.15);
  --dark: #0F0A06;
  --dark2: #1C1409;
  --dark3: #dfd8d3;
  --mid: #5C4A35;
  --muted: #A0896E;
  --cream: #FDFAF6;
  --white: #FFFFFF;
  --border: rgba(249,115,22,0.12);
  --shadow: 0 8px 40px rgba(15,10,6,0.12);
  --shadow-lg: 0 24px 80px rgba(15,10,6,0.2);
  --radius: 20px;
  --ease: cubic-bezier(0.4,0,0.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Outfit',sans-serif;background:var(--cream);color:var(--dark3);overflow-x:hidden}

::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-track{background:var(--cream)}
::-webkit-scrollbar-thumb{background:var(--orange);border-radius:4px}

/* ─── NAVBAR ─── */
nav{position:fixed;top:0;left:0;right:0;z-index:999;padding:0 60px;height:72px;display:flex;align-items:center;justify-content:space-between;background:rgba(253,250,246,0.85);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);transition:box-shadow 0.3s}
nav.scrolled{box-shadow:0 4px 30px rgba(15,10,6,0.08)}
.nav-logo{font-family:'Fraunces',serif;font-size:22px;font-weight:700;color:var(--dark);letter-spacing:-0.3px;display:flex;align-items:center;gap:10px;text-decoration:none}
.nav-logo span{color:var(--orange)}
.logo-heart{width:32px;height:32px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.nav-links{display:flex;gap:8px;list-style:none;align-items:center}
.nav-links a{text-decoration:none;color:var(--mid);font-size:14px;font-weight:500;padding:8px 16px;border-radius:50px;transition:all 0.2s}
.nav-links a:hover,.nav-links a.active{background:var(--orange-light);color:var(--orange-deep)}
.nav-cta{background:var(--orange);color:#fff;border:none;padding:10px 24px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;cursor:pointer;transition:all 0.25s;display:flex;align-items:center;gap:7px}
.nav-cta:hover{background:var(--orange-deep);transform:translateY(-1px);box-shadow:0 8px 24px rgba(249,115,22,0.35)}
/* LOGIN BUTTON */
.nav-login-btn {
  background: transparent;
  color: var(--dark);
  border: 1.5px solid rgba(249,115,22,0.4);
  padding: 10px 24px;
  border-radius: 50px;
  font-family: 'Outfit', sans-serif;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s;
  display: flex;
  align-items: center;
  gap: 7px;
}
.nav-login-btn:hover {
  background: var(--orange);
  color: #fff;
  border-color: var(--orange);
  transform: translateY(-1px);
  box-shadow: 0 8px 24px rgba(249,115,22,0.3);
}

.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:8px}
.hamburger span{width:22px;height:2px;background:var(--dark);border-radius:2px;transition:all 0.3s}

/* ─── MEGA DROPDOWN ─── */
.has-dropdown{position:relative}
.has-dropdown > a{display:flex;align-items:center;gap:5px;cursor:pointer}
.dropdown-arrow{font-size:10px;transition:transform 0.25s;display:inline-block}
.has-dropdown.open .dropdown-arrow{transform:rotate(180deg)}

.mega-dropdown{
  display:none;
  position:absolute;
  top:calc(100% + 14px);
  left:50%;
  transform:translateX(-50%);
  background:#fff;
  border-radius:18px;
  box-shadow:0 20px 60px rgba(15,10,6,0.15);
  padding:28px 32px;
  width:700px;
  grid-template-columns:1fr 1fr 1px auto auto;
  gap:0 24px;
  z-index:9999;
  border:1px solid var(--border);
  animation:dropIn 0.22s var(--ease);
}
.has-dropdown.open .mega-dropdown{display:grid}

@keyframes dropIn{
  from{opacity:0;transform:translateX(-50%) translateY(-8px)}
  to{opacity:1;transform:translateX(-50%) translateY(0)}
}

.mega-col-title{
  font-size:10px;font-weight:700;letter-spacing:2.5px;
  text-transform:uppercase;color:var(--muted);
  margin-bottom:14px;white-space:nowrap
}
.mega-col ul{list-style:none;display:flex;flex-direction:column;gap:10px}
.mega-col ul li a{
  text-decoration:none;color:var(--dark);font-size:13.5px;
  font-weight:500;transition:color 0.18s;display:flex;align-items:center;gap:7px;
  padding:4px 0;white-space:nowrap
}
.mega-col ul li a:hover{color:var(--orange);background:none}
.mega-badge{
  background:var(--orange);color:#fff;
  font-size:8px;font-weight:800;letter-spacing:1px;
  text-transform:uppercase;padding:2px 7px;border-radius:50px
}
.mega-divider{width:1px;background:var(--border);margin:0}

/* ─── HERO ─── */
#home{padding-top:72px;min-height:100vh;position:relative;display:flex;align-items:center;overflow:hidden}
.hero-bg{position:absolute;inset:0;background:linear-gradient(135deg,#0F0A06 0%,#2D1A08 50%,#1C1409 100%);z-index:0}
.hero-dots{position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.08) 1px,transparent 1px);background-size:32px 32px;z-index:1}
.hero-glow{position:absolute;top:-20%;right:-10%;width:700px;height:700px;background:radial-gradient(circle,rgba(249,115,22,0.18) 0%,transparent 70%);z-index:1;animation:pulse 4s ease-in-out infinite}
.hero-glow2{position:absolute;bottom:-20%;left:-10%;width:500px;height:500px;background:radial-gradient(circle,rgba(249,115,22,0.1) 0%,transparent 70%);z-index:1;animation:pulse 5s ease-in-out infinite reverse}
@keyframes pulse{0%,100%{opacity:0.6;transform:scale(1)}50%{opacity:1;transform:scale(1.08)}}
.hero-content{position:relative;z-index:2;max-width:1200px;margin:0 auto;padding:80px 60px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;width:100%}
.hero-tag{display:inline-flex;align-items:center;gap:8px;background:rgb(2, 2, 2);border:1px solid rgba(249,115,22,0.3);color:#F97316;font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;padding:7px 18px;border-radius:50px;margin-bottom:24px}
.hero-tag::before{content:'';width:6px;height:6px;background:#F97316;border-radius:50%;animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0.3}}
.hero h1{font-family:'Fraunces',serif;font-size:clamp(42px,5.5vw,72px);font-weight:900;color:#fff;line-height:1.05;letter-spacing:-2px;margin-bottom:24px}
.hero h1 em{font-style:italic;color:var(--orange)}
.hero-sub{font-size:17px;color:rgba(255,255,255,0.65);line-height:1.75;font-weight:300;margin-bottom:40px;max-width:440px}
.hero-actions{display:flex;gap:14px;flex-wrap:wrap}
.btn-primary{background:var(--orange);color:#fff;padding:14px 32px;border-radius:50px;font-size:15px;font-weight:600;border:none;cursor:pointer;font-family:'Outfit',sans-serif;transition:all 0.25s;display:flex;align-items:center;gap:8px;text-decoration:none}
.btn-primary:hover{background:var(--orange-deep);transform:translateY(-2px);box-shadow:0 12px 32px rgba(249,115,22,0.4)}
.btn-outline{background:transparent;color:#fff;padding:14px 32px;border-radius:50px;font-size:15px;font-weight:500;border:1.5px solid rgba(255,255,255,0.25);cursor:pointer;font-family:'Outfit',sans-serif;transition:all 0.25s;text-decoration:none;display:flex;align-items:center;gap:8px}
.btn-outline:hover{border-color:var(--orange);color:var(--orange);transform:translateY(-2px)}
.hero-stats{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:0}
.stat-card{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:24px;backdrop-filter:blur(10px);transition:all 0.3s}
.stat-card:hover{background:rgba(249,115,22,0.1);border-color:rgba(249,115,22,0.3);transform:translateY(-4px)}
.stat-num{font-family:'Fraunces',serif;font-size:40px;font-weight:700;color:var(--orange);line-height:1;margin-bottom:6px}
.stat-label{font-size:13px;color:rgba(255,255,255,0.5);font-weight:400;letter-spacing:0.5px}

/* ─── SECTION BASE ─── */
section{padding:100px 60px}
.container{max-width:1200px;margin:0 auto}
.section-tag{display:inline-block;background:var(--orange-light);color:var(--orange-deep);font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;padding:6px 18px;border-radius:50px;margin-bottom:16px}
.section-title{font-family:'Fraunces',serif;font-size:clamp(32px,4vw,52px);font-weight:700;color:var(--dark);letter-spacing:-1px;line-height:1.1;margin-bottom:16px}
.section-title span{color:var(--orange)}
.section-sub{font-size:16px;color:var(--muted);line-height:1.75;font-weight:300;max-width:560px}

/* ─── IMAGE STRIP ─── */
.img-strip{background:var(--dark);overflow:hidden;padding:24px 0}
.strip-track{display:flex;gap:12px;animation:scroll-left 28s linear infinite;width:max-content}
.strip-track:hover{animation-play-state:paused}
.strip-item{width:220px;height:140px;border-radius:12px;overflow:hidden;flex-shrink:0}
.strip-item img{width:100%;height:100%;object-fit:cover;opacity:0.7;transition:opacity 0.3s}
.strip-item:hover img{opacity:1}
@keyframes scroll-left{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}

/* ─── ABOUT ─── */
#about{background:var(--white)}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center}
.about-visual{position:relative}
.about-img-main{width:100%;height:460px;object-fit:cover;border-radius:24px;box-shadow:var(--shadow-lg)}
.about-img-badge{position:absolute;bottom:-24px;right:-24px;background:var(--orange);color:#fff;border-radius:20px;padding:24px 28px;box-shadow:0 16px 40px rgba(249,115,22,0.4)}
.badge-num{font-family:'Fraunces',serif;font-size:38px;font-weight:900;line-height:1}
.badge-txt{font-size:12px;font-weight:600;letter-spacing:1px;text-transform:uppercase;opacity:0.85;margin-top:4px}
.about-features{display:flex;flex-direction:column;gap:20px;margin-top:36px}
.feat-row{display:flex;align-items:flex-start;gap:16px;padding:20px;background:var(--cream);border-radius:14px;border:1px solid var(--border);transition:all 0.25s}
.feat-row:hover{background:var(--orange-light);border-color:rgba(249,115,22,0.25);transform:translateX(6px)}
.feat-icon{width:44px;height:44px;background:var(--orange);color:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.feat-txt h4{font-size:15px;font-weight:600;margin-bottom:4px}
.feat-txt p{font-size:13px;color:var(--muted);line-height:1.6}

/* ─── CAMPAIGNS ─── */
#campaigns{background:var(--cream)}
.campaigns-header{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:52px;flex-wrap:wrap}
.campaigns-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.camp-card{background:var(--white);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);transition:all 0.35s var(--ease);position:relative}
.camp-card:hover{transform:translateY(-12px);box-shadow:var(--shadow-lg)}
.camp-img{width:100%;height:240px;object-fit:cover;transition:transform 0.5s var(--ease)}
.camp-card:hover .camp-img{transform:scale(1.06)}
.camp-body{padding:28px}
.camp-cat{font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--orange-deep);margin-bottom:8px}
.camp-title{font-family:'Fraunces',serif;font-size:22px;font-weight:600;color:var(--dark);margin-bottom:12px;letter-spacing:-0.3px}
.camp-desc{font-size:14px;color:var(--muted);line-height:1.7;margin-bottom:20px}
.progress-wrap{margin-bottom:20px}
.progress-info{display:flex;justify-content:space-between;font-size:12px;font-weight:600;margin-bottom:8px}
.progress-info .raised{color:var(--orange-deep)}
.progress-info .goal{color:var(--muted)}
.progress-bar{height:6px;background:#F1E8DE;border-radius:6px;overflow:hidden}
.progress-fill{height:100%;background:linear-gradient(to right,var(--orange),var(--orange-deep));border-radius:6px;transition:width 1.5s var(--ease)}
.camp-donate{width:100%;background:var(--orange);color:#fff;border:none;padding:13px;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;cursor:pointer;transition:all 0.25s;display:flex;align-items:center;justify-content:center;gap:8px}
.camp-donate:hover{background:var(--orange-deep);transform:scale(1.02)}

/* ─── DONATE SLIDER ─── */
.donate-section{background:linear-gradient(135deg,var(--dark) 0%,var(--dark2) 100%);padding:80px 60px;position:relative;overflow:hidden}
.donate-section::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.06) 1px,transparent 1px);background-size:28px 28px}
.donate-inner{max-width:700px;margin:0 auto;text-align:center;position:relative;z-index:1}
.donate-inner .section-title{color:#fff}
.donate-sub{color:rgba(255,255,255,0.5);margin:0 auto 48px;font-size:16px}
.amount-pills{display:flex;justify-content:center;gap:12px;margin-bottom:32px;flex-wrap:wrap}
.pill{background:rgba(255,255,255,0.06);border:1.5px solid rgba(255,255,255,0.12);color:rgba(255,255,255,0.7);padding:10px 22px;border-radius:50px;font-size:14px;font-weight:600;cursor:pointer;transition:all 0.2s;font-family:'Outfit',sans-serif}
.pill:hover,.pill.active{background:var(--orange);border-color:var(--orange);color:#fff;transform:scale(1.05)}
.slider-wrap{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:36px 40px;margin-bottom:28px}
.slider-display{font-family:'Fraunces',serif;font-size:52px;font-weight:700;color:var(--orange);margin-bottom:24px;letter-spacing:-2px}
.slider-display sup{font-size:28px;vertical-align:top;margin-top:8px;display:inline-block}
input[type=range]{width:100%;-webkit-appearance:none;height:6px;background:rgba(255,255,255,0.1);border-radius:6px;outline:none;cursor:pointer}
input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:24px;height:24px;background:var(--orange);border-radius:50%;cursor:pointer;box-shadow:0 0 0 4px rgba(249,115,22,0.2);transition:box-shadow 0.2s}
input[type=range]::-webkit-slider-thumb:hover{box-shadow:0 0 0 8px rgba(249,115,22,0.25)}
.range-labels{display:flex;justify-content:space-between;color:rgba(255,255,255,0.3);font-size:12px;margin-top:10px}
.donate-btn-big{background:var(--orange);color:#fff;width:100%;border:none;padding:16px;border-radius:14px;font-family:'Outfit',sans-serif;font-size:16px;font-weight:700;cursor:pointer;transition:all 0.3s;display:flex;align-items:center;justify-content:center;gap:10px;letter-spacing:0.3px}
.donate-btn-big:hover{background:var(--orange-deep);transform:translateY(-2px);box-shadow:0 16px 40px rgba(249,115,22,0.4)}

/* ─── IMPACT ─── */
#impact{background:var(--cream)}
.impact-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:60px}
.impact-card{background:var(--white);border-radius:20px;padding:36px 28px;text-align:center;border:1px solid var(--border);transition:all 0.3s;position:relative;overflow:hidden}
.impact-card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--orange-light),transparent);opacity:0;transition:opacity 0.3s}
.impact-card:hover{transform:translateY(-8px);box-shadow:var(--shadow);border-color:rgba(249,115,22,0.25)}
.impact-card:hover::before{opacity:1}
.impact-icon{font-size:36px;margin-bottom:16px;display:block}
.impact-num{font-family:'Fraunces',serif;font-size:52px;font-weight:900;color:var(--orange);line-height:1;letter-spacing:-2px;margin-bottom:8px;position:relative;z-index:1}
.impact-num sup{font-size:24px;vertical-align:top;margin-top:6px;display:inline-block}
.impact-label{font-size:14px;color:var(--mid);font-weight:500;position:relative;z-index:1}

/* ─── PARTNERS ─── */
#partners{background:var(--white)}
.partners-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:52px}
.partner-card{background:var(--cream);border:1.5px solid var(--border);border-radius:16px;padding:24px;display:flex;align-items:center;justify-content:center;height:100px;transition:all 0.25s}
.partner-card:hover{background:var(--orange-light);border-color:rgba(249,115,22,0.3);transform:scale(1.04)}
.partner-card img{max-width:100%;max-height:60px;object-fit:contain;filter:grayscale(1);opacity:0.6;transition:all 0.25s}
.partner-card:hover img{filter:grayscale(0);opacity:1}

/* ─── JOIN / CONTACT ─── */
.join-section{background:var(--cream)}
.join-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start}
.form-card{background:var(--white);border-radius:24px;padding:44px;box-shadow:var(--shadow)}
.form-title{font-family:'Fraunces',serif;font-size:28px;font-weight:700;color:var(--dark);margin-bottom:8px;letter-spacing:-0.5px}
.form-sub{font-size:14px;color:var(--muted);margin-bottom:32px}
.form-group{margin-bottom:18px}
.form-group label{display:block;font-size:13px;font-weight:600;color:var(--mid);margin-bottom:7px;letter-spacing:0.3px}
.form-group input,.form-group textarea,.form-group select{width:100%;padding:13px 16px;border:1.5px solid #EEE5DA;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;color:var(--dark);background:var(--cream);outline:none;transition:all 0.2s}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{border-color:var(--orange);background:#fff;box-shadow:0 0 0 4px rgba(249,115,22,0.08)}
.form-group textarea{resize:none;height:90px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.submit-btn{width:100%;background:var(--orange);color:#fff;padding:14px;border:none;border-radius:12px;font-family:'Outfit',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.25s;margin-top:8px}
.submit-btn:hover{background:var(--orange-deep);transform:translateY(-1px);box-shadow:0 10px 28px rgba(249,115,22,0.35)}
.contact-col{padding-top:8px}
.contact-col .section-title{font-size:36px}
.contact-items{display:flex;flex-direction:column;gap:20px;margin-top:32px}
.contact-item{display:flex;align-items:flex-start;gap:16px;padding:20px;background:var(--white);border-radius:16px;border:1px solid var(--border);transition:all 0.25s}
.contact-item:hover{border-color:rgba(249,115,22,0.25);transform:translateX(4px)}
.contact-icon{width:44px;height:44px;background:var(--orange-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.contact-item h5{font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:4px}
.contact-item p{font-size:15px;color:var(--dark);font-weight:500}

/* ─── FOOTER ─── */
footer{background:var(--dark);color:rgba(255,255,255,0.5);padding:60px;text-align:center}
.footer-logo{font-family:'Fraunces',serif;font-size:28px;font-weight:700;color:#fff;margin-bottom:12px;letter-spacing:-0.5px}
.footer-logo span{color:var(--orange)}
footer p{font-size:14px;margin-bottom:28px}
.footer-links{display:flex;justify-content:center;gap:28px;flex-wrap:wrap;margin-bottom:28px}
.footer-links a{color:rgba(255,255,255,0.4);text-decoration:none;font-size:13px;transition:color 0.2s}
.footer-links a:hover{color:var(--orange)}
.footer-bottom{border-top:1px solid rgba(255,255,255,0.06);padding-top:24px;font-size:12px;color:rgba(255,255,255,0.25)}

/* ─── FLOATING DONATE BTN ─── */
.float-donate{position:fixed;bottom:28px;right:28px;z-index:500;background:var(--orange);color:#fff;border:none;padding:14px 24px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 8px 32px rgba(249,115,22,0.45);transition:all 0.25s;animation:float-anim 3s ease-in-out infinite}
.float-donate:hover{background:var(--orange-deep);transform:translateY(-3px) scale(1.04);animation:none}
@keyframes float-anim{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}

/* ─── TOAST ─── */
.toast{position:fixed;top:90px;right:24px;z-index:9999;background:var(--dark);color:#fff;padding:14px 22px;border-radius:12px;font-size:14px;font-weight:500;box-shadow:var(--shadow-lg);transform:translateX(110%);transition:transform 0.4s var(--ease);display:flex;align-items:center;gap:10px;border-left:4px solid var(--orange)}
.toast.show{transform:translateX(0)}

/* ─── MOBILE NAV ─── */
.mobile-menu{display:none;position:fixed;top:72px;left:0;right:0;background:rgba(253,250,246,0.97);backdrop-filter:blur(20px);padding:24px;flex-direction:column;gap:8px;z-index:998;border-bottom:1px solid var(--border);box-shadow:0 20px 40px rgba(15,10,6,0.1)}
.mobile-menu.open{display:flex}
.mobile-menu a{text-decoration:none;color:var(--mid);font-size:15px;font-weight:500;padding:12px 16px;border-radius:12px;transition:all 0.2s}
.mobile-menu a:hover{background:var(--orange-light);color:var(--orange)}

/* ─── SCROLL ANIMATIONS ─── */
.reveal{opacity:0;transform:translateY(36px);transition:opacity 0.7s var(--ease),transform 0.7s var(--ease)}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal-delay-1{transition-delay:0.1s}
.reveal-delay-2{transition-delay:0.2s}
.reveal-delay-3{transition-delay:0.3s}
.reveal-delay-4{transition-delay:0.4s}

/* ─── DONATE MODAL ─── */
.modal{display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;background-color:rgba(0,0,0,0.65);align-items:center;justify-content:center;padding:20px}
.modal-content{background:var(--white);padding:32px;border-radius:20px;width:100%;max-width:480px;position:relative;box-shadow:var(--shadow-lg);max-height:90vh;overflow-y:auto}
.close-modal{position:absolute;right:24px;top:16px;font-size:32px;font-weight:bold;cursor:pointer;color:var(--mid)}
.close-modal:hover{color:var(--orange-deep)}
.modal h2{font-family:'Fraunces',serif;color:var(--dark);text-align:center;margin-bottom:12px}
.modal p{text-align:center;color:var(--muted);margin-bottom:28px;font-size:15px}
#donateForm .form-group{margin-bottom:20px}
#donateForm label{display:block;margin-bottom:8px;font-weight:500;color:var(--mid);font-size:14px}
#donateForm input,#donateForm select,#donateForm textarea{width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:12px;font-family:'Outfit',sans-serif;font-size:15px;background:var(--cream)}
#donateForm input:focus,#donateForm select:focus,#donateForm textarea:focus{border-color:var(--orange);background:#fff;outline:none;box-shadow:0 0 0 3px rgba(249,115,22,0.12)}
#donateForm textarea{resize:vertical;min-height:80px}
#submitDonateBtn{width:100%;margin-top:12px;padding:14px}
#donateMessage{margin-top:16px;text-align:center;font-weight:500;min-height:20px}

/* ─── RESPONSIVE ─── */
@media(max-width:1024px){
  nav{padding:0 28px}
  .nav-links{display:none}
  .hamburger{display:flex}
  .hero-content{grid-template-columns:1fr;padding:60px 28px;gap:40px}
  .hero-stats{grid-template-columns:repeat(4,1fr)}
  section{padding:70px 28px}
  .about-grid,.join-grid,.campaigns-grid{grid-template-columns:1fr}
  .about-img-badge{right:16px;bottom:-16px}
  .impact-grid{grid-template-columns:repeat(2,1fr)}
  .partners-grid{grid-template-columns:repeat(3,1fr)}
  .donate-section{padding:60px 28px}
  footer{padding:48px 28px}
}
@media(max-width:600px){
  .hero-stats{grid-template-columns:repeat(2,1fr)}
  .impact-grid{grid-template-columns:repeat(2,1fr)}
  .partners-grid{grid-template-columns:repeat(2,1fr)}
  .amount-pills{gap:8px}
  .form-row{grid-template-columns:1fr}
  .campaigns-header{flex-direction:column;gap:16px}
  .modal-content{padding:24px}
}
<style id="footer-styles-to-copy">
/* ─── NEW FOOTER ─── */
.new-footer{background:var(--dark)}
.nf-top{max-width:1200px;margin:0 auto;padding:64px 60px 44px;display:grid;grid-template-columns:1.8fr 1fr 1fr 1fr 1fr;gap:48px}
.nf-brand-logo{font-family:'Fraunces',serif;font-size:24px;font-weight:700;color:#fff;display:flex;align-items:center;gap:10px;margin-bottom:14px;text-decoration:none}
.nf-brand-logo span{color:var(--orange)}
.nf-logo-box{width:34px;height:34px;background:var(--orange);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.nf-brand-desc{font-size:13px;color:rgba(255,255,255,0.38);line-height:1.85;max-width:230px;margin-bottom:22px}
.nf-social{display:flex;gap:9px;margin-bottom:22px}
.nf-social a{width:36px;height:36px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.08);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;text-decoration:none;color:#fff;transition:all 0.22s}
.nf-social a:hover{background:var(--orange);border-color:var(--orange);transform:translateY(-2px)}
.nf-currency select{background:rgba(19, 18, 18, 0.94);border:1px solid rgba(187, 175, 175, 0.1);color:rgba(233, 214, 214, 0.55);padding:8px 14px;border-radius:9px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;cursor:pointer}
.nf-col h4{font-size:10.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:rgba(243, 235, 235, 0.38);margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,0.06)}
.nf-col ul{list-style:none;display:flex;flex-direction:column;gap:11px}
.nf-col ul li a{color:rgba(238, 233, 233, 0.94);text-decoration:none;font-size:13.5px;font-weight:400;transition:color 0.2s;display:flex;align-items:center;gap:6px}
.nf-col ul li a:hover{color:var(--orange)}
.nf-divider{border:none;border-top:1px solid rgba(255,255,255,0.06);margin:0 60px}
.nf-disclaimer{max-width:1200px;margin:0 auto;padding:24px 60px}
.nf-disclaimer-box{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:18px 24px}
.nf-disclaimer-box strong{font-size:12px;font-weight:700;color:rgba(255,255,255,0.38);display:block;margin-bottom:7px;letter-spacing:0.5px;text-transform:uppercase}
.nf-disclaimer-box p{font-size:12px;color:rgba(255,255,255,0.25);line-height:1.75}
.nf-bottom{max-width:1200px;margin:0 auto;padding:18px 60px 36px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border-top:1px solid rgba(255,255,255,0.05)}
.nf-copy{font-size:12px;color:rgba(255,255,255,0.22)}
.nf-bottom-links{display:flex;gap:22px;flex-wrap:wrap}
.nf-bottom-links a{font-size:12px;color:rgba(255,255,255,0.22);text-decoration:none;transition:color 0.2s}
.nf-bottom-links a:hover{color:var(--orange)}
/* ─── LIVE CHAT ─── */
.chat-fab{position:fixed;bottom:28px;left:28px;z-index:800;width:54px;height:54px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px;cursor:pointer;box-shadow:0 6px 28px rgba(249,115,22,0.55);border:none;transition:all 0.25s;animation:cfab 3s ease-in-out infinite}
.chat-fab:hover{background:var(--orange-deep);transform:scale(1.1);animation:none}
@keyframes cfab{0%,100%{box-shadow:0 6px 28px rgba(249,115,22,0.55)}50%{box-shadow:0 6px 36px rgba(249,115,22,0.85)}}
.chat-fab-badge{position:absolute;top:-3px;right:-3px;width:18px;height:18px;background:#EF4444;border-radius:50%;font-size:10px;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center;border:2px solid #fff}
.chat-box{position:fixed;bottom:92px;left:28px;z-index:801;width:340px;background:#fff;border-radius:20px;box-shadow:0 20px 64px rgba(15,10,6,0.22);display:none;flex-direction:column;overflow:hidden;border:1px solid var(--border)}
.chat-box.open{display:flex;animation:cboxin 0.28s var(--ease)}
@keyframes cboxin{from{opacity:0;transform:translateY(14px) scale(0.95)}to{opacity:1;transform:translateY(0) scale(1)}}
.cbox-head{background:linear-gradient(135deg,#0F0A06,#2D1A08);padding:15px 18px;display:flex;align-items:center;justify-content:space-between}
.cbox-head-l{display:flex;align-items:center;gap:10px}
.cbox-av{width:36px;height:36px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.cbox-name{font-size:14px;font-weight:600;color:#fff;line-height:1.2}
.cbox-status{font-size:11px;color:rgba(255,255,255,0.45);display:flex;align-items:center;gap:5px;margin-top:2px}
.cbox-status::before{content:'';width:7px;height:7px;background:#22C55E;border-radius:50%;display:inline-block;animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0.4}}
.cbox-close{background:none;border:none;color:rgba(255,255,255,0.45);font-size:22px;cursor:pointer;line-height:1;transition:color 0.18s}
.cbox-close:hover{color:#fff}
.cbox-msgs{flex:1;padding:15px;overflow-y:auto;display:flex;flex-direction:column;gap:11px;max-height:280px;min-height:180px;background:var(--cream)}
.cm{display:flex;gap:8px;align-items:flex-end}
.cm.bot{flex-direction:row}.cm.me{flex-direction:row-reverse}
.cm-av{width:26px;height:26px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0}
.cm-bub{padding:9px 13px;border-radius:14px;font-size:13px;line-height:1.55;max-width:210px;word-break:break-word}
.cm.bot .cm-bub{background:#fff;color:var(--dark);border-bottom-left-radius:4px;box-shadow:0 2px 8px rgba(15,10,6,0.07)}
.cm.me .cm-bub{background:var(--orange);color:#fff;border-bottom-right-radius:4px}
.cm-time{font-size:10px;color:var(--muted);margin-top:3px}
.cm.me .cm-time{text-align:right}
.ctyping{display:flex;gap:4px;padding:9px 13px;background:#fff;border-radius:14px;box-shadow:0 2px 8px rgba(15,10,6,0.07);width:fit-content}
.ctyping span{width:6px;height:6px;background:var(--muted);border-radius:50%;animation:cty 1.2s infinite}
.ctyping span:nth-child(2){animation-delay:0.2s}.ctyping span:nth-child(3){animation-delay:0.4s}
@keyframes cty{0%,60%,100%{transform:translateY(0)}30%{transform:translateY(-5px)}}
.cbox-quick{padding:8px 14px 11px;background:#fff;display:flex;gap:7px;flex-wrap:wrap;border-top:1px solid #F3EBE0}
.cqb{background:var(--orange-light);color:var(--orange-deep);border:1px solid rgba(249,115,22,0.18);padding:5px 11px;border-radius:50px;font-size:11px;font-weight:600;cursor:pointer;transition:all 0.18s;font-family:'Outfit',sans-serif}
.cqb:hover{background:var(--orange);color:#fff;border-color:var(--orange)}
.cbox-input{padding:11px 14px;border-top:1px solid var(--border);display:flex;gap:8px;background:#fff;align-items:center}
.cbox-txt{flex:1;border:1.5px solid #EEE5DA;border-radius:10px;padding:9px 13px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;background:var(--cream);transition:border-color 0.2s;resize:none;max-height:80px}
.cbox-txt:focus{border-color:var(--orange);background:#fff}
.cbox-send{background:var(--orange);border:none;color:#fff;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all 0.2s}
.cbox-send:hover{background:var(--orange-deep)}
@media(max-width:1024px){
  .nf-top{grid-template-columns:1fr 1fr;padding:48px 28px 36px;gap:32px}
  .nf-divider,.nf-disclaimer,.nf-bottom{margin:0;padding-left:28px;padding-right:28px}
}
@media(max-width:600px){
  .nf-top{grid-template-columns:1fr}
  .chat-box{width:calc(100vw - 32px);left:16px}
}
/* LOGIN MODAL */
.login-modal-overlay {
  display: none;
  position: fixed;
  z-index: 1100;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.7);
  backdrop-filter: blur(6px);
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.login-modal-overlay.open {
  display: flex;
  animation: lmfade 0.25s ease;
}
@keyframes lmfade {
  from { opacity: 0; }
  to   { opacity: 1; }
}
.login-modal-box {
  background: #fff;
  border-radius: 24px;
  padding: 44px 40px;
  width: 100%;
  max-width: 420px;
  position: relative;
  box-shadow: 0 24px 80px rgba(15,10,6,0.22);
  animation: lmslide 0.3s var(--ease);
}
@keyframes lmslide {
  from { opacity: 0; transform: translateY(24px); }
  to   { opacity: 1; transform: translateY(0);    }
}
.lm-close {
  position: absolute;
  right: 20px; top: 16px;
  background: none; border: none;
  font-size: 26px; cursor: pointer;
  color: var(--muted); line-height: 1;
  transition: color 0.2s;
}
.lm-close:hover { color: var(--orange-deep); }
.lm-logo {
  display: flex; align-items: center;
  gap: 10px; margin-bottom: 24px;
}
.lm-logo-box {
  width: 34px; height: 34px;
  background: var(--orange);
  border-radius: 8px;
  display: flex; align-items: center;
  justify-content: center; font-size: 16px;
}
.lm-logo-name {
  font-family: 'Fraunces', serif;
  font-size: 18px; font-weight: 700;
  color: var(--dark);
}
.lm-logo-name span { color: var(--orange); }
.lm-title {
  font-family: 'Fraunces', serif;
  font-size: 26px; font-weight: 700;
  color: var(--dark); margin-bottom: 4px;
}
.lm-sub {
  font-size: 14px; color: var(--muted);
  margin-bottom: 28px;
}
.lm-group { margin-bottom: 16px; }
.lm-group label {
  display: block;
  font-size: 12px; font-weight: 700;
  color: var(--mid); letter-spacing: 0.5px;
  text-transform: uppercase; margin-bottom: 7px;
}
.lm-group input {
  width: 100%;
  padding: 12px 16px;
  border: 1.5px solid #EEE5DA;
  border-radius: 12px;
  font-family: 'Outfit', sans-serif;
  font-size: 14px; color: var(--dark);
  background: var(--cream); outline: none;
  transition: all 0.2s;
}
.lm-group input:focus {
  border-color: var(--orange);
  background: #fff;
  box-shadow: 0 0 0 3px rgba(249,115,22,0.1);
}
.lm-forgot { text-align: right; margin-bottom: 20px; }
.lm-forgot a {
  font-size: 13px; color: var(--orange);
  text-decoration: none; font-weight: 600;
}
.lm-btn {
  width: 100%; background: var(--orange);
  color: #fff; border: none; padding: 14px;
  border-radius: 12px;
  font-family: 'Outfit', sans-serif;
  font-size: 15px; font-weight: 700;
  cursor: pointer; transition: all 0.25s;
}
.lm-btn:hover {
  background: var(--orange-deep);
  transform: translateY(-1px);
  box-shadow: 0 10px 28px rgba(249,115,22,0.35);
}
.lm-divider {
  display: flex; align-items: center;
  gap: 12px; color: var(--muted);
  font-size: 13px; margin: 20px 0;
}
.lm-divider::before,
.lm-divider::after {
  content: ''; flex: 1;
  height: 1px; background: #EEE5DA;
}
.lm-google {
  width: 100%; background: transparent;
  color: var(--dark);
  border: 1.5px solid #EEE5DA;
  padding: 12px; border-radius: 12px;
  font-family: 'Outfit', sans-serif;
  font-size: 14px; font-weight: 600;
  cursor: pointer;
  display: flex; align-items: center;
  justify-content: center; gap: 10px;
  transition: border-color 0.2s;
}
.lm-google:hover { border-color: var(--orange); }
.lm-footer {
  text-align: center;
  margin-top: 20px;
  font-size: 13px; color: var(--muted);
}
.lm-footer a {
  color: var(--orange); font-weight: 600;
  text-decoration: none;
}
</style>
</head>
<body>

<!-- TOAST -->
<div class="toast" id="toast">💛 Thank you! Your donation matters.</div>

<!-- NAVBAR -->
<nav id="navbar">
  <a href="index.php" class="nav-logo">
    <div class="logo-heart">💛</div>
    Hope <span>Foundation</span>
  </a>
  <ul class="nav-links">
    <li><a href="#home" class="active">Home</a></li>
    <li><a href="#about">About</a></li>

    <!-- ─── CAMPAIGNS MEGA DROPDOWN ─── -->
    <li class="has-dropdown" id="campaignsDropdown">
      <a href="#campaigns" onclick="toggleDropdown(event)">
        Campaigns <span class="dropdown-arrow">▾</span>
      </a>
      <div class="mega-dropdown">
        <!-- COL 1: Monthly Missions -->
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
        <!-- COL 2: More Missions -->
        <div class="mega-col">
          <div class="mega-col-title" style="visibility:hidden">_</div>
          <ul>
            <li><a href="campaign.php?campaign=feed-the-hungry">Feed the Hungry</a></li>
            <li><a href="campaign.php?campaign=right-to-clean-air">Right to Clean Air <span class="mega-badge">NEW</span></a></li>
            <li><a href="campaign.php?campaign=manage-indias-waste">Manage India's Waste</a></li>
            <li><a href="campaign.php?campaign=every-girl-in-school">Every Girl in School</a></li>
          </ul>
        </div>
        <!-- DIVIDER -->
        <div class="mega-divider"></div>
        <!-- COL 3: By Cause -->
        <div class="mega-col">
          <div class="mega-col-title">By Cause</div>
          <ul>
            <li><a href="campaign.php?cause=children">🧒 Children</a></li>
            <li><a href="campaign.php?cause=health">❤️ Health</a></li>
            <li><a href="campaign.php?cause=animals">🐾 Animals</a></li>
            <li><a href="campaign.php?cause=elderly">🧓 Elderly</a></li>
            <li><a href="campaign.php?cause=more">••• More</a></li>
          </ul>
        </div>
        <!-- COL 4: By Location -->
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

    <li><a href="#impact">Impact</a></li>
    <li><a href="#partners">Partners</a></li>
    <li><a href="#join">Join Us</a></li>
  </ul>
  <a href="Adminlogin.php" class="nav-cta">👤 Login</a>
  <!-- <button class="nav-login-btn" onclick="openDonateModal()">👤 Login</button> -->
  <div class="hamburger" id="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </div>
</nav>
<div class="mobile-menu" id="mobile-menu">
  <a href="#home" onclick="closeMenu()">Home</a>
  <a href="#about" onclick="closeMenu()">About</a>
  <a href="#campaigns" onclick="closeMenu()">Campaigns</a>
  <a href="#impact" onclick="closeMenu()">Impact</a>
  <a href="#partners" onclick="closeMenu()">Partners</a>
  <a href="#join" onclick="closeMenu()">Join Us</a>
</div>
<div class="login-modal-overlay" id="loginModalOverlay"
     onclick="handleLoginOverlayClick(event)">
  <div class="login-modal-box">
    <button class="lm-close" onclick="closeLoginModal()">×</button>

    <div class="lm-logo">
      <div class="lm-logo-box">💛</div>
      <div class="lm-logo-name">Hope <span>Foundation</span></div>
    </div>

    <h2 class="lm-title">Welcome back</h2>
    <p class="lm-sub">Sign in to your account to continue</p>

    <form id="loginForm" onsubmit="handleLoginSubmit(event)">
      <div class="lm-group">
        <label>Email Address</label>
        <input type="email" id="login_email"
               placeholder="you@example.com" required />
      </div>
      <div class="lm-group">
        <label>Password</label>
        <input type="password" id="login_password"
               placeholder="Enter your password" required />
      </div>
      <div class="lm-forgot"><a href="#">Forgot password?</a></div>
      <button type="submit" class="lm-btn">Login →</button>
    </form>

    <div class="lm-divider">or continue with</div>

    <button class="lm-google">
      <svg width="18" height="18" viewBox="0 0 48 48">
        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
      </svg>
      Continue with Google
    </button>

    <div class="lm-footer">
      Don't have an account? <a href="#">Sign up free</a>
    </div>
  </div>
</div>
<!-- DONATE MODAL -->
<div id="donateModal" class="modal">
  <div class="modal-content">
    <span class="close-modal" onclick="closeDonateModal()">&times;</span>
    <h2>Support Hope Foundation</h2>
    <p>Every contribution brings a smile. Thank you for your kindness! 💛</p>
    <form id="donateForm">
      <div class="form-group">
        <label for="d_name">Full Name *</label>
        <input type="text" id="d_name" name="name" required placeholder="Your name">
      </div>
      <div class="form-group">
        <label for="d_email">Email Address *</label>
        <input type="email" id="d_email" name="email" required placeholder="your@email.com">
      </div>
      <div class="form-group">
        <label for="d_phone">Phone Number *</label>
        <input type="tel" id="d_phone" name="phone" required placeholder="+91 98765 43210">
      </div>
      <div class="form-group">
        <label for="d_type">Donation For *</label>
        <select id="d_type" name="type" required>
          <option value="">-- Select --</option>
          <option value="Education">Education 📚</option>
          <option value="Medical">Medical Help 🏥</option>
          <option value="Food">Food & Nutrition 🍱</option>
          <option value="General">General Support 🌟</option>
        </select>
      </div>
      <div class="form-group">
        <label for="d_amount">Amount (₹) *</label>
        <input type="number" id="d_amount" name="amount" min="10" required placeholder="500">
      </div>
      <div class="form-group">
        <label for="d_message">Message / Note (optional)</label>
        <textarea id="d_message" name="message" rows="3" placeholder="Any special note..."></textarea>
      </div>
      <button type="submit" class="btn-primary" id="submitDonateBtn">Donate Now →</button>
    </form>
    <div id="donateMessage"></div>
  </div>
</div>

<!-- HERO -->
<section id="home">
  <div class="hero-bg"></div>
  <div class="hero-dots"></div>
  <div class="hero-glow"></div>
  <div class="hero-glow2"></div>
  <div class="hero-content">
    <div>
      <div class="hero-tag">🌟 Making Change Since 2010</div>
      <h1>Be the reason<br>someone <em>smiles</em><br>today.</h1>
      <p class="hero-sub">Hope Foundation improves lives through education, medical support and food programs — building a kinder, fairer India together.</p>
      <div class="hero-actions">
        <a href="#campaigns" class="btn-primary">❤️ Donate Now</a>
        <a href="Fundraiserngo.php" class="btn-outline">▶ Our Story</a>
      </div>
    </div>
    <div class="hero-stats">
      <div class="stat-card reveal">
        <div class="stat-num">1,500+</div>
        <div class="stat-label">Children Educated</div>
      </div>
      <div class="stat-card reveal reveal-delay-1">
        <div class="stat-num">800+</div>
        <div class="stat-label">Families Fed</div>
      </div>
      <div class="stat-card reveal reveal-delay-2">
        <div class="stat-num">500+</div>
        <div class="stat-label">Medical Cases</div>
      </div>
      <div class="stat-card reveal reveal-delay-3">
        <div class="stat-num">120+</div>
        <div class="stat-label">Volunteers</div>
      </div>
    </div>
  </div>
</section>

<!-- IMAGE STRIP -->
<div class="img-strip">
  <div class="strip-track" id="strip">
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1531983412531-1f49a365ffed?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1531983412531-1f49a365ffed?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&h=280&fit=crop" alt=""/></div>
    <div class="strip-item"><img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=400&h=280&fit=crop" alt=""/></div>
  </div>
</div>

<!-- ABOUT -->
<section id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-visual reveal">
        <img class="about-img-main" src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&h=600&fit=crop" alt="About Hope Foundation"/>
        <div class="about-img-badge">
          <div class="badge-num">14+</div>
          <div class="badge-txt">Years of Hope</div>
        </div>
      </div>
      <div class="reveal reveal-delay-1">
        <div class="section-tag">About Our NGO</div>
        <h2 class="section-title">Changing lives,<br><span>one smile</span> at a time</h2>
        <p class="section-sub">Hope Foundation has been dedicated to transforming communities in Chennai and across Tamil Nadu since 2010 — through education, healthcare and food security programs.</p>
        <div class="about-features">
          <div class="feat-row">
            <div class="feat-icon">📚</div>
            <div class="feat-txt">
              <h4>Education For All</h4>
              <p>Free schooling, tuition and scholarships for underprivileged children across Chennai.</p>
            </div>
          </div>
          <div class="feat-row">
            <div class="feat-icon">🏥</div>
            <div class="feat-txt">
              <h4>Medical Support</h4>
              <p>Free health camps, medicines and hospital access for families who can't afford care.</p>
            </div>
          </div>
          <div class="feat-row">
            <div class="feat-icon">🍱</div>
            <div class="feat-txt">
              <h4>Food Security</h4>
              <p>Daily meal programs ensuring no child goes to bed hungry in our communities.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CAMPAIGNS -->
<section id="campaigns">
  <div class="container">
    <div class="campaigns-header">
      <div>
        <div class="section-tag">Our Campaigns</div>
        <h2 class="section-title">Where your <span>donation</span> goes</h2>
      <!-- </div>
      <a href="Donarguide.php" class="btn-primary reveal" style="white-space:nowrap">View All →</a>
    </div> -->
    <div class="campaigns-grid">
      <div class="camp-card reveal">
        <div style="overflow:hidden">
          <img class="camp-img" src="https://satyarthi.org.in/wp-content/uploads/2021/09/girl-student_6139ecd847750.jpg" alt="Education"/>
        </div>
        <div class="camp-body">
          <div class="camp-cat">📚 Education</div>
          <div class="camp-title">Education For All</div>
          <div class="camp-desc">Every child deserves a chance to learn. Your ₹500 sponsors a child's study materials for a month.</div>
          <div class="progress-wrap">
            <div class="progress-info"><span class="raised">₹82,000 raised</span><span class="goal">Goal: ₹1,20,000</span></div>
            <div class="progress-bar"><div class="progress-fill" data-w="68" style="width:0%"></div></div>
          </div>
          <button class="camp-donate" onclick="openDonateModalWithAmount('500')">❤️ Donate ₹500</button>
        </div>
      </div>
      <div class="camp-card reveal reveal-delay-1">
        <div style="overflow:hidden">
          <img class="camp-img" src="https://t3.ftcdn.net/jpg/03/09/20/22/360_F_309202280_CgsWoCAdLBe9INBvdwBKUkpaLEP4XNLa.jpg" alt="Medical"/>
        </div>
        <div class="camp-body">
          <div class="camp-cat">🏥 Healthcare</div>
          <div class="camp-title">Medical Support</div>
          <div class="camp-desc">Provide life-changing treatment to a family in need. ₹1000 covers a free health camp visit.</div>
          <div class="progress-wrap">
            <div class="progress-info"><span class="raised">₹1,45,000 raised</span><span class="goal">Goal: ₹2,00,000</span></div>
            <div class="progress-bar"><div class="progress-fill" data-w="72" style="width:0%"></div></div>
          </div>
          <button class="camp-donate" onclick="openDonateModalWithAmount('1000')">❤️ Donate ₹1000</button>
        </div>
      </div>
      <div class="camp-card reveal reveal-delay-2">
        <div style="overflow:hidden">
          <img class="camp-img" src="https://t4.ftcdn.net/jpg/04/98/47/53/360_F_498475327_1fHyorA3Pf0PVeOaIBc5XcjKvliiZCrs.jpg" alt="Food"/>
        </div>
        <div class="camp-body">
          <div class="camp-cat">🍱 Food</div>
          <div class="camp-title">Food Support</div>
          <div class="camp-desc">₹1500 feeds an entire family for a week. Help us eliminate hunger from our communities.</div>
          <div class="progress-wrap">
            <div class="progress-info"><span class="raised">₹63,000 raised</span><span class="goal">Goal: ₹1,50,000</span></div>
            <div class="progress-bar"><div class="progress-fill" data-w="42" style="width:0%"></div></div>
          </div>
          <button class="camp-donate" onclick="openDonateModalWithAmount('1500')">❤️ Donate ₹1500</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- DONATE SLIDER -->
<div class="donate-section" id="donate-slider">
  <div class="donate-inner">
    <div class="section-tag" style="background:rgba(249,115,22,0.2);color:var(--orange)">Support Us</div>
    <h2 class="section-title" style="color:#fff">Support Kids by Raising<br><span>Valuable Donations</span></h2>
    <p class="donate-sub section-sub" style="color:rgba(255,255,255,0.5);margin:16px auto 40px">Choose any amount. Every rupee transforms a life.</p>
    <div class="amount-pills">
      <button class="pill" onclick="setPill(this,500)">₹500</button>
      <button class="pill active" onclick="setPill(this,1000)">₹1,000</button>
      <button class="pill" onclick="setPill(this,2500)">₹2,500</button>
      <button class="pill" onclick="setPill(this,5000)">₹5,000</button>
    </div>
    <div class="slider-wrap">
      <div class="slider-display"><sup>₹</sup><span id="slider-val">1,000</span></div>
      <input type="range" id="donor-slider" min="100" max="10000" step="100" value="1000" oninput="updateSlider(this.value)"/>
      <div class="range-labels"><span>₹100</span><span>₹10,000</span></div>
    </div>
    <button class="donate-btn-big" onclick="openDonateModalWithAmount(getCurrentAmount())">💛 Donate Now</button>
  </div>
</div>

<!-- IMPACT -->
<section id="impact">
  <div class="container" style="text-align:center">
    <div class="section-tag">Our Impact</div>
    <h2 class="section-title">Numbers that <span>speak</span></h2>
    <div class="impact-grid">
      <div class="impact-card reveal">
        <span class="impact-icon">👶</span>
        <div class="impact-num" data-target="1500">0</div>
        <div class="impact-label">Children Educated</div>
      </div>
      <div class="impact-card reveal reveal-delay-1">
        <span class="impact-icon">🏠</span>
        <div class="impact-num" data-target="800">0</div>
        <div class="impact-label">Families Fed</div>
      </div>
      <div class="impact-card reveal reveal-delay-2">
        <span class="impact-icon">💊</span>
        <div class="impact-num" data-target="500">0</div>
        <div class="impact-label">Medical Cases</div>
      </div>
      <div class="impact-card reveal reveal-delay-3">
        <span class="impact-icon">🤝</span>
        <div class="impact-num" data-target="120">0</div>
        <div class="impact-label">Volunteers</div>
      </div>
    </div>
  </div>
</section>

<!-- PARTNERS -->
<section id="partners">
  <div class="container" style="text-align:center">
    <div class="section-tag">Our Partners</div>
    <h2 class="section-title">Trusted <span>NGO Partners</span></h2>
    <p class="section-sub" style="margin:0 auto">Working hand-in-hand with India's most credible organisations to maximise impact.</p>
    <div class="partners-grid" style="margin-top:52px">
      <div class="partner-card reveal"><div style="font-size:13px;font-weight:700;color:var(--mid)">🏛 Mitti Cafe</div></div>
      <div class="partner-card reveal reveal-delay-1"><div style="font-size:13px;font-weight:700;color:var(--mid)">🏠 Christel House</div></div>
      <div class="partner-card reveal reveal-delay-2"><div style="font-size:13px;font-weight:700;color:var(--mid)">🙏 Pure Devotion Foundation</div></div>
      <div class="partner-card reveal reveal-delay-3"><div style="font-size:13px;font-weight:700;color:var(--mid)">🌟 Udayan Care</div></div>
      <div class="partner-card reveal"><div style="font-size:13px;font-weight:700;color:var(--mid)">✊ Vimukti</div></div>
      <div class="partner-card reveal reveal-delay-1"><div style="font-size:13px;font-weight:700;color:var(--mid)">🕌 Ashram Sheows</div></div>
      <div class="partner-card reveal reveal-delay-2"><div style="font-size:13px;font-weight:700;color:var(--mid)">🌿 Sevalaya</div></div>
      <div class="partner-card reveal reveal-delay-3"><div style="font-size:13px;font-weight:700;color:var(--mid)">+ More</div></div>
    </div>
  </div>
</section>

<!-- JOIN + CONTACT -->
<section class="join-section" id="join">
  <div class="container">
    <div class="join-grid">
      <form id="joinForm" class="form-card reveal">
        <h3 class="form-title">Join Our Mission</h3>
        <p class="form-sub">Become a volunteer, donor or partner. Fill in your details below.</p>
        <div class="form-row">
          <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" placeholder="Rahul" required>
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" placeholder="Kumar">
          </div>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="rahul@email.com" required>
        </div>
        <div class="form-group">
          <label>Phone Number</label>
          <input type="tel" name="phone" placeholder="+91 9876543210" required>
        </div>
        <div class="form-group">
          <label>I want to</label>
          <select name="interest" required>
            <option value="">Select Option</option>
            <option value="Volunteer my time">Volunteer my time</option>
            <option value="Make a donation">Make a donation</option>
            <option value="Become a partner NGO">Become a partner NGO</option>
            <option value="Sponsor a child">Sponsor a child</option>
          </select>
        </div>
        <div class="form-group">
          <label>Message (Optional)</label>
          <textarea name="message" placeholder="Tell us a little about yourself..."></textarea>
        </div>
        <button type="submit" class="submit-btn">Submit →</button>
      </form>
      <div class="contact-col reveal reveal-delay-1">
        <div class="section-tag">Contact Us</div>
        <h2 class="section-title">Get in <span>touch</span></h2>
        <p class="section-sub">We'd love to hear from you. Reach out for partnerships, volunteering or any queries.</p>
        <div class="contact-items">
          <div class="contact-item">
            <div class="contact-icon">📧</div>
            <div><h5>Email</h5><p>info@hopefoundation.org</p></div>
          </div>
          <div class="contact-item">
            <div class="contact-icon">📞</div>
            <div><h5>Phone</h5><p>+91 9876543210</p></div>
          </div>
          <div class="contact-item">
            <div class="contact-icon">📍</div>
            <div><h5>Location</h5><p>Madurai, Tamil Nadu, India</p></div>
          </div>
          <div class="contact-item">
            <div class="contact-icon">🕐</div>
            <div><h5>Hours</h5><p>Mon – Sat: 9:00 AM – 6:00 PM</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="new-footer">
  <div class="nf-top">
    <!-- Brand Column -->
    <div>
      <a href="index.php" class="nf-brand-logo">
        <div class="nf-logo-box">💛</div>
        Hope <span>Foundation</span>
      </a>
      <p class="nf-brand-desc">Be the reason someone smiles today. Making a kinder, fairer India since 2010 — one life at a time.</p>
      <div class="nf-social">
        <a href="#" title="Facebook">📘</a>
        <a href="#" title="Twitter / X">🐦</a>
        <a href="#" title="Instagram">📸</a>
        <a href="#" title="LinkedIn">💼</a>
        <a href="#" title="YouTube">▶️</a>
      </div>
      <div class="nf-currency">
        <select>
          <option>INR (₹)</option>
          <option>USD ($)</option>
          <option>EUR (€)</option>
          <option>GBP (£)</option>
        </select>
      </div>
    </div>

    <!-- About Us -->
    <div class="nf-col">
      <h4>About Us</h4>
      <ul>
        <li><a href="#about">About Hope</a></li>
        <li><a href="Blog.php">Blog</a></li>
        <li><a href="Festival.php">Indian Festival Calendar</a></li>
        <li><a href="careers.php">Careers</a></li>
        <li><a href="#join">Contact Us</a></li>
      </ul>
    </div>

    <!-- Fundraiser Support -->
    <div class="nf-col">
      <h4>Fundraiser Support</h4>
      <ul>
        <li><a href="Faqs.php">FAQs</a></li>
        <li><a href="#join">Reach Out</a></li>
        <li><a href="Taxexemption.php">80G Tax Exemption</a></li>
        <li><a href="Donarguide.php">Donor Guide</a></li>
      </ul>
    </div>

    <!-- Start a Fundraiser -->
    <div class="nf-col">
      <h4>Start a Fundraiser for</h4>
      <ul>
        <li><a href="Fundraiserngo.php">NGO</a></li>
        <li><a href="Birthdaycampaign.php">Birthday Campaign</a></li>
        <li><a href="Corporatecsr.php">Corporate CSR</a></li>
        <li><a href="Memorialfund.php">Memorial Fund</a></li>
      </ul>
    </div>

    <!-- Donate to -->
    <div class="nf-col">
      <h4>Donate to</h4>
      <ul>
        <li><a href="campaign.php?cause=children">Social Causes</a></li>
        <li><a href="campaign.php">NGOs</a></li>
        <li><a href="campaign.php?cause=children">🧒 Children</a></li>
        <li><a href="campaign.php?cause=health">❤️ Health</a></li>
        <li><a href="campaign.php?cause=elderly">🧓 Elderly</a></li>
      </ul>
    </div>
  </div>

  <hr class="nf-divider"/>

  <!-- Disclaimer -->
  <div class="nf-disclaimer">
    <div class="nf-disclaimer-box">
      <strong>Disclaimer</strong>
      <p>Use of beneficiary information including images, videos and testimonials in our campaigns is necessary for creating awareness about charitable causes in order to bring traction and obtain donations for charitable activities. Information is used and processed with valid consent. This statement is issued in compliance with the Consumer Protection Act, 2019, as amended from time to time.</p>
    </div>
  </div>

  <!-- Bottom Bar -->
  <div class="nf-bottom">
    <div class="nf-copy">© 2025 Hope Foundation, Chennai. All rights reserved. | Registered NGO</div>
    <div class="nf-bottom-links">
      <a href="#">Terms</a>
      <a href="#">Updated on 8 December, 2025</a>
      <a href="#">Privacy Policy</a>
    </div>
  </div>
</footer>
<!-- FLOATING DONATE -->
<button class="float-donate" onclick="openDonateModal()">❤️ Donate Now</button>

<script>
// ─── NAVBAR SCROLL
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>30);
});

// ─── MOBILE MENU
function toggleMenu(){
  document.getElementById('mobile-menu').classList.toggle('open');
}
function closeMenu(){
  document.getElementById('mobile-menu').classList.remove('open');
}

// ─── MEGA DROPDOWN CLICK TOGGLE ───────────────────────────────────────────
function toggleDropdown(e) {
  e.preventDefault();
  const li = document.getElementById('campaignsDropdown');
  li.classList.toggle('open');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
  const dd = document.getElementById('campaignsDropdown');
  if (dd && !dd.contains(e.target)) {
    dd.classList.remove('open');
  }
});

// Prevent dropdown itself from closing when clicking inside it
document.querySelector('.mega-dropdown').addEventListener('click', function(e) {
  e.stopPropagation();
});

// ─── SCROLL REVEAL
const observer=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      e.target.classList.add('visible');
      e.target.querySelectorAll('.progress-fill').forEach(bar=>{
        bar.style.width=bar.dataset.w+'%';
      });
      e.target.querySelectorAll('.impact-num[data-target]').forEach(el=>{
        animateCounter(el);
      });
    }
  });
},{threshold:0.12});

document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));
document.querySelectorAll('.impact-card').forEach(el=>observer.observe(el));
document.querySelectorAll('.camp-card').forEach(el=>observer.observe(el));

// ─── COUNTER ANIMATION
function animateCounter(el){
  if(el.classList.contains('counted'))return;
  el.classList.add('counted');
  const target=+el.dataset.target;
  let current=0;
  const duration=1800;
  const start=Date.now();
  const tick=()=>{
    const elapsed=Date.now()-start;
    const progress=Math.min(elapsed/duration,1);
    const ease=1-Math.pow(1-progress,3);
    current=Math.round(ease*target);
    el.textContent=current.toLocaleString('en-IN')+(target>=100?'+':'');
    if(progress<1)requestAnimationFrame(tick);
    else el.textContent=target.toLocaleString('en-IN')+'+';
  };
  requestAnimationFrame(tick);
}

// ─── SLIDER
function updateSlider(val){
  document.getElementById('slider-val').textContent=Number(val).toLocaleString('en-IN');
  document.querySelectorAll('.pill').forEach(p=>p.classList.remove('active'));
  const map={500:0,1000:1,2500:2,5000:3};
  if(map[val]!==undefined){
    document.querySelectorAll('.pill')[map[val]].classList.add('active');
  }
}

function setPill(btn,val){
  document.querySelectorAll('.pill').forEach(p=>p.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('donor-slider').value=val;
  updateSlider(val);
}

function triggerDonate(campaign,amount){
  const toast=document.getElementById('toast');
  toast.textContent='💛 '+amount+' donated to '+campaign+' — Thank you!';
  toast.classList.add('show');
  setTimeout(()=>toast.classList.remove('show'),3500);
}

function submitForm(){
  const toast=document.getElementById('toast');
  toast.textContent='✅ Thank you for joining us! We\'ll be in touch.';
  toast.classList.add('show');
  setTimeout(()=>toast.classList.remove('show'),3500);
}

// ─── ACTIVE NAV LINK ON SCROLL
const sections=document.querySelectorAll('section[id],div[id]');
window.addEventListener('scroll',()=>{
  let current='';
  sections.forEach(s=>{
    if(window.scrollY>=s.offsetTop-100)current=s.id;
  });
  document.querySelectorAll('.nav-links a,.mobile-menu a').forEach(a=>{
    a.classList.toggle('active',a.getAttribute('href')==='#'+current);
  });
});

// ─── DONATE MODAL
function getCurrentAmount() {
  let val = document.getElementById('slider-val')?.textContent || '1000';
  return val.replace(/[^0-9]/g, '') || '1000';
}

function openDonateModalWithAmount(amount = '1000') {
  const modal = document.getElementById('donateModal');
  if (!modal) return;
  modal.style.display = 'flex';
  document.getElementById('donateMessage').innerHTML = '';
  const cleanAmount = amount.toString().replace(/[^0-9]/g, '') || '1000';
  const amountInput = document.getElementById('d_amount');
  if (amountInput) amountInput.value = cleanAmount;
  const typeSelect = document.getElementById('d_type');
  if (typeSelect) typeSelect.value = 'General';
}

function openDonateModal() {
  openDonateModalWithAmount('1000');
}

function closeDonateModal() {
  document.getElementById('donateModal').style.display = 'none';
}

window.onclick = function(event) {
  const modal = document.getElementById('donateModal');
  if (event.target == modal) closeDonateModal();
}

// ─── DONATE FORM SUBMIT
document.getElementById('donateForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const btn = document.getElementById('submitDonateBtn');
  const msgDiv = document.getElementById('donateMessage');
  btn.disabled = true;
  btn.innerHTML = 'Processing...';
  msgDiv.innerHTML = '';
  const formData = new FormData(this);
  fetch('Donate.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    btn.disabled = false;
    btn.innerHTML = 'Donate Now →';
    if (data.success) {
      msgDiv.style.color = '#059669';
      msgDiv.innerHTML = data.message;
      const toast = document.getElementById('toast');
      toast.textContent = '💛 Thank you! Donation received.';
      toast.classList.add('show');
      setTimeout(() => { window.location.reload(); }, 2000);
    } else {
      msgDiv.style.color = '#dc2626';
      msgDiv.innerHTML = data.message || 'Something went wrong. Please try again.';
    }
  })
  .catch(error => {
    btn.disabled = false;
    btn.innerHTML = 'Donate Now →';
    msgDiv.style.color = '#dc2626';
    msgDiv.innerHTML = 'Network error. Please check connection.';
    console.error('Error:', error);
  });
});

// ─── JOIN FORM SUBMIT
document.getElementById('joinForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const form = this;
  const formData = new FormData(form);
  fetch('joinrequest.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert("✅ Thank you! We will contact you soon.");
      form.reset();
    } else {
      alert("❌ " + data.message);
    }
  })
  .catch(error => {
    alert("❌ Network error. Please try again.");
    console.error(error);
  });
});
</script>

</body>
</html>