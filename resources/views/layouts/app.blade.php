@php
    $isRtl = app()->getLocale() === 'fa';
    $user = auth()->user();
    $isAuthPage = request()->routeIs('login', 'register', 'password.*');
    $isPanelPage = request()->routeIs('customer.*', 'salon.*', 'stylist.*', 'admin.*', 'profile.*', 'bookings.chat.*');
    $isCustomerBrowsePage = $user && $user->role === 'customer' && request()->routeIs('salons.*', 'mobile.hub', 'stylists.*', 'services.index');
    $showPanelNav = $user && ($isPanelPage || $isCustomerBrowsePage);
    $isHomePage = request()->routeIs('home');
    $panelRoute = $user ? route($user->dashboardRouteName()) : route('login');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#1b1115">
<link rel="icon" type="image/svg+xml" href="/images/nobatino-logo.svg">
<title>@yield('title', __('app.brand_name')) | {{ __('app.brand_tagline') }}</title>
<link rel="stylesheet" href="/vendor/fonts.css">
<script src="/vendor/tailwind.min.js"></script>
<style>
:root{
  color-scheme:dark;
  --bg:#1b1115; --s1:#251a1f; --s2:#30232a; --ink:#f3ebe4; --mute:#b6a79f; --faint:#7f716a;
  --line:rgba(226,206,178,.14); --line2:rgba(226,206,178,.3);
  --acc:#cdb089; --acc-d:#a98c63; --on-acc:#1b1115;
  --ok:#86c9a8; --warn:#e2b663; --bad:#e8837f; --glass:rgba(27,17,21,.82);
  --r:8px; --r2:12px; --ease:cubic-bezier(.2,.8,.2,1); --px:clamp(18px,4.2vw,56px);

  /* Compatibility aliases so every existing view inherits the exact palette */
  --v-bg:var(--bg); --v-header:var(--glass); --v-surface:var(--s1); --v-surface-alt:var(--bg);
  --v-surface-band:var(--s2); --v-text:var(--ink); --v-text-secondary:var(--ink);
  --v-muted:var(--mute); --v-subtle:var(--faint); --v-border:var(--line);
  --v-border-strong:var(--line2); --v-acc:var(--acc); --v-acc-soft:rgba(205,176,137,.12);
  --v-on-acc:var(--on-acc); --v-btn-bg:var(--acc); --v-btn-text:var(--on-acc);
  --v-btn-hover:#dcc39f; --v-pill-soft:rgba(205,176,137,.13); --v-ok:var(--ok);
  --v-warn:var(--warn); --v-bad:var(--bad); --v-shadow:rgba(0,0,0,.4); --v-glass:var(--glass);
}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:smooth;scrollbar-width:thin;scrollbar-color:#6e5040 #1b1115}
::-webkit-scrollbar{width:8px;height:8px}
::-webkit-scrollbar-track{background:#1b1115}
::-webkit-scrollbar-thumb{background:linear-gradient(180deg,#5a3b48,#a98c63);border-radius:999px;border:2px solid #1b1115}
::-webkit-scrollbar-thumb:hover{background:#cdb089}
select.inp,select.vand-input,select.sel{appearance:none!important;-webkit-appearance:none!important;-moz-appearance:none!important;background-color:#251a1f;color:#f3ebe4;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23cdb089' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:{{ $isRtl ? '14px' : 'calc(100% - 14px)' }} center;padding-inline-end:40px;cursor:pointer}
select.inp option,select.vand-input option,select.sel option{background-color:#251a1f;color:#f3ebe4;padding:10px}
select.inp option:checked,select.vand-input option:checked,select.sel option:checked{background-color:#3b2431;color:#cdb089}
.fa-warn-msg{font-size:11.5px;color:var(--warn);margin-top:5px;display:none}
.fa-warn-msg.show{display:block}
.panel-tabs{display:flex;flex-wrap:wrap;gap:8px;padding:6px;background:var(--s1);border:1px solid var(--line);border-radius:16px;margin-bottom:22px}
.panel-tabs button{padding:9px 18px;border-radius:12px;font-size:13.5px;color:var(--mute);transition:all .25s var(--ease);display:inline-flex;align-items:center;gap:7px}
.panel-tabs button:hover{color:var(--ink)}
.panel-tabs button.on{background:var(--acc);color:var(--on-acc);font-weight:600}
input[type="file"]::file-selector-button,input[type="file"]::-webkit-file-upload-button{background:var(--acc);color:var(--on-acc);border:0;border-radius:999px;padding:6px 14px;font-weight:600;font-size:12.5px;margin-inline-end:12px;cursor:pointer;transition:background .2s}
input[type="file"]::file-selector-button:hover,input[type="file"]::-webkit-file-upload-button:hover{background:#dcc39f}
.nb-upload{position:relative;display:flex;align-items:center;gap:14px;padding:13px 16px;border-radius:14px;border:1.5px dashed var(--line2);background:rgba(17,10,13,.45);transition:border-color .25s var(--ease),background .25s var(--ease);cursor:pointer;min-height:76px}
.nb-upload:hover,.nb-upload.drag,.nb-upload.has-file{border-color:var(--acc);border-style:solid;background:rgba(205,176,137,.08)}
.nb-upload-thumb{width:50px;height:50px;flex:none;border-radius:12px;background:var(--s2);border:1px solid var(--line2);display:flex;align-items:center;justify-content:center;overflow:hidden;color:var(--acc)}
.nb-upload-thumb.round{border-radius:50%}
.nb-upload-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.nb-upload-btn{flex:none;padding:7px 14px;border-radius:999px;font-size:12.5px;font-weight:600;background:var(--acc);color:var(--on-acc);white-space:nowrap;box-shadow:0 4px 14px rgba(205,176,137,.18)}
.nb-upload input[type="file"]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;z-index:2}
body{margin:0;background:var(--bg);color:var(--ink);font-family:"Vazirmatn","Vazir","IRANSans",-apple-system,Tahoma,system-ui,sans-serif;font-size:15px;line-height:1.85;-webkit-font-smoothing:antialiased;overscroll-behavior-y:none}
body.noscroll{overflow:hidden}
a{color:inherit;text-decoration:none}
button{font:inherit;color:inherit;border:0;background:none;cursor:pointer;padding:0;text-align:inherit}
input,select,textarea{font:inherit;color:inherit}
h1,h2,h3,p{margin:0}
.mute,.v-muted{color:var(--mute)} .faint,.v-subtle{color:var(--faint)} .sm{font-size:12.5px} .b{font-weight:700} .big{font-size:21px;font-weight:600}
.grow{flex:1} .pad{padding:18px} .center{text-align:center}
.ic{flex:none;vertical-align:middle}
.tap{transition:transform .2s var(--ease),background .25s,color .25s,border-color .25s,opacity .25s}
.tap:active{transform:scale(.97)}
.wrap{max-width:1280px;margin:0 auto;padding:0 var(--px)}
.pg{animation:pg .7s var(--ease)}
@keyframes pg{from{opacity:0}to{opacity:1}}

/* Utility bridges */
.v-bg{background:var(--bg)} .v-surface{background:var(--s1)} .v-surface-alt{background:var(--s1)}
.v-surface-band{background:var(--s2)} .v-text,.v-text-secondary{color:var(--ink)}
.v-acc-text{color:var(--acc)} .v-border{border-color:var(--line)} .v-border-strong{border-color:var(--line2)}
.v-pill-soft{background:rgba(205,176,137,.13);color:var(--acc)}
.v-card{background:var(--s1);border:1px solid var(--line);border-radius:var(--r2)}
.v-card-hover:hover{border-color:var(--acc)}
.v-btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:0 22px;border-radius:999px;background:var(--acc);color:var(--on-acc);font-weight:600;font-size:13.5px;transition:transform .2s var(--ease),background .3s}
.v-btn-primary:hover{background:#dcc39f}
.v-btn-outline{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:0 20px;border-radius:999px;background:transparent;color:var(--ink);border:1px solid var(--line2);font-size:13.5px;transition:border-color .25s,color .25s}
.v-btn-outline:hover{border-color:var(--acc);color:var(--acc)}
.vand-input{width:100%;padding:12px 15px;border-radius:var(--r2);border:1px solid var(--line);background:var(--s1);color:var(--ink);outline:none;transition:border-color .25s}
.vand-input:focus{border-color:var(--acc)}
.vand-input::placeholder{color:var(--faint)}
.vand-input option{background:var(--s1);color:var(--ink)}

/* ===== پیش‌بارگذاری (Exact from index.html) ===== */
#pre{position:fixed;inset:0;z-index:200;background:var(--bg);display:grid;place-items:center;transition:transform 1.05s cubic-bezier(.76,0,.24,1)}
#pre.out{transform:translateY(-100%)}
.pre-in{text-align:center;transition:opacity .5s}
#pre.out .pre-in{opacity:0}
.pre-mark{font-size:clamp(34px,6vw,54px);font-weight:200;letter-spacing:0;animation:prem 1.2s var(--ease) both}
.pre-line{width:150px;height:1px;background:var(--line);margin:22px auto 0;overflow:hidden}
.pre-line i{display:block;height:100%;width:100%;background:var(--acc);transform:scaleX(0);transform-origin:{{ $isRtl ? 'right' : 'left' }};animation:prel 1.1s cubic-bezier(.6,0,.2,1) .1s forwards}
@keyframes prem{from{opacity:0;transform:translateY(16px)}}
@keyframes prel{to{transform:scaleX(1)}}

/* ===== نوار بالا (Exact from index.html) ===== */
#top{position:fixed;top:0;left:0;right:0;z-index:60;transition:background .4s,border-color .4s,backdrop-filter .4s}
#top.solid{background:var(--glass);-webkit-backdrop-filter:blur(20px) saturate(1.4);backdrop-filter:blur(20px) saturate(1.4);box-shadow:0 1px 0 var(--line)}
.tb{height:76px;display:flex;align-items:center;gap:34px;padding:0 var(--px);max-width:1400px;margin:0 auto}
.logo{display:flex;align-items:center;gap:10px;font-size:22px;font-weight:500;color:var(--ink);letter-spacing:-.01em}
.logo img,.logo .logo-mark{width:30px;height:30px;border-radius:9px;flex:none;display:block;box-shadow:0 4px 14px rgba(205,176,137,.18)}
.lk{display:flex;gap:30px;margin-inline-start:20px}
.lk a,.lk button{position:relative;padding:6px 0;color:var(--mute);font-size:14.5px;transition:color .3s}
.lk a::after,.lk button::after{content:'';position:absolute;right:0;left:0;bottom:0;height:1px;background:var(--acc);transform:scaleX(0);transform-origin:{{ $isRtl ? 'right' : 'left' }};transition:transform .5s var(--ease)}
.lk a:hover,.lk a.on,.lk button:hover,.lk button.on{color:var(--ink)}
.lk a.on::after,.lk a:hover::after,.lk button.on::after,.lk button:hover::after{transform:scaleX(1)}
.tac{display:flex;align-items:center;gap:18px;margin-inline-start:auto}
.tl{font-size:14.5px;color:var(--ink);padding:6px 2px}
.burger{display:none;width:44px;height:44px;position:relative;flex:none}
.burger i{position:absolute;right:10px;left:10px;height:1px;background:var(--ink);transition:transform .5s var(--ease),top .5s var(--ease)}
.burger i:nth-child(1){top:18px} .burger i:nth-child(2){top:26px}
.burger.x i:nth-child(1){top:22px;transform:rotate(45deg)} .burger.x i:nth-child(2){top:22px;transform:rotate(-45deg)}
.mob-auth{display:none}
.mob-hero-auth{display:none}
@media (max-width:899px){
  .tb{height:64px;gap:10px}
  .lk,.tac{display:none}
  .mob-auth{display:flex;align-items:center;gap:6px;margin-inline-start:auto}
  .mob-auth .btn.s{min-height:34px;padding:0 13px;font-size:12.5px}
  .burger{display:block}
  .mob-hero-auth{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
}
#menu{position:fixed;inset:0;z-index:55;background:var(--bg);padding:96px var(--px) 40px;display:flex;flex-direction:column;opacity:0;pointer-events:none;transition:opacity .5s}
#menu.open{opacity:1;pointer-events:auto}
#menu .ml{font-size:34px;font-weight:200;padding:8px 0;border-bottom:1px solid var(--line);transform:translateY(24px);opacity:0;transition:transform .7s var(--ease),opacity .7s;color:var(--ink)}
#menu.open .ml{transform:none;opacity:1}
#menu .mb{margin-top:auto;display:flex;flex-direction:column;gap:12px}
@media (min-width:900px){#menu{display:none}}

/* ===== دکمه‌ها و فرم (Exact from index.html) ===== */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:0 28px;border-radius:999px;background:var(--acc);color:var(--on-acc);font-weight:600;font-size:14.5px;text-align:center;transition:transform .2s var(--ease),background .3s,opacity .2s,color .3s}
.btn:hover{background:#dcc39f}
.btn:active{transform:scale(.97)}
.btn.block{display:flex;width:100%}
.btn.ghost{background:transparent;color:var(--ink);border:1px solid var(--line2)}
.btn.ghost:hover{border-color:var(--acc);color:var(--acc)}
.btn.alt{background:rgba(205,176,137,.12);color:var(--acc)}
.btn.bad{background:var(--bad);color:#1b1115}
.btn.s{min-height:38px;padding:0 18px;font-size:13.5px}
.btn:disabled{opacity:.35;pointer-events:none}
.lnk{color:var(--acc);border-bottom:1px solid rgba(205,176,137,.4);padding-bottom:1px;font-size:14px;transition:border-color .3s}
.lnk:hover{border-color:var(--acc)}
.inp,.sel{width:100%;padding:13px 16px;border-radius:var(--r2);border:1px solid var(--line);background:var(--s1);outline:none;transition:border-color .25s}
.inp:focus,.sel:focus{border-color:var(--acc)}
.inp::placeholder{color:var(--faint)}
.sel{width:auto;padding:8px 10px;border-radius:10px}
textarea.inp{min-height:84px;resize:none}
select option{background:var(--s1);color:var(--ink)}
label.l{display:block;font-size:13px;color:var(--mute);margin:16px 2px 7px}
.chips{display:flex;flex-wrap:wrap;gap:10px}
.chp{flex:none;padding:8px 20px;border-radius:999px;border:1px solid var(--line2);font-size:13.5px;color:var(--mute);display:inline-flex;align-items:center}
.chp.on,.chp:hover{border-color:var(--acc);color:var(--ink)}
.chp.on{background:var(--acc);border-color:var(--acc);color:var(--on-acc);font-weight:600}
.seg{display:flex;background:var(--s1);border:1px solid var(--line);border-radius:14px;padding:3px;margin:16px 0}
.seg button,.seg a{flex:1;padding:8px 4px;border-radius:11px;font-size:13.5px;text-align:center;color:var(--mute);transition:all .3s}
.seg .on{background:var(--s2);color:var(--ink);font-weight:600}
.tag{display:inline-flex;align-items:center;gap:5px;padding:2px 12px;border-radius:20px;font-size:12px;background:rgba(205,176,137,.13);color:var(--acc);font-weight:600}
.tag.ok{background:rgba(134,201,168,.14);color:var(--ok)} .tag.warn{background:rgba(226,182,99,.14);color:var(--warn)} .tag.bad{background:rgba(232,131,127,.14);color:var(--bad)}
.stars{display:inline-flex;gap:1px;color:var(--acc)}
.meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.ph{position:relative;background-size:cover;background-position:center;overflow:hidden}
.ph .deco{position:absolute;inset:0;display:grid;place-items:center;color:rgba(255,236,210,.22)}
.srch{display:flex;align-items:center;gap:10px;border-bottom:1px solid var(--line2);padding:0 4px;margin-bottom:20px;color:var(--mute)}
.srch input{flex:1;border:0;background:none;outline:none;padding:14px 0;font-size:16px;color:var(--ink)}

/* ===== ردیف‌های قابل کشیدن ===== */
.hs{display:flex;gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch;scrollbar-width:none;margin:0 calc(var(--px)*-1);padding:4px var(--px) 18px;scroll-padding:0 var(--px);cursor:grab;overscroll-behavior-x:contain}
.hs::-webkit-scrollbar{display:none}
.hs>*{flex:none;scroll-snap-align:start}
.hs.drag{scroll-snap-type:none;cursor:grabbing;scroll-behavior:auto}
.hs.drag *{pointer-events:none}

/* ===== هیرو (Exact from index.html + Visible Smooth Moving Gradient) ===== */
.hero{position:relative;min-height:100svh;display:flex;flex-direction:column;justify-content:flex-end;overflow:hidden;background:linear-gradient(125deg,#1b1115 0%,#4f273b 28%,#24161c 52%,#6e4d3a 76%,#1b1115 100%);background-size:320% 320%;animation:heroBgShift 10s ease-in-out infinite}
@keyframes heroBgShift{
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}
.hero::before,.hero::after{content:'';position:absolute;border-radius:50%;pointer-events:none;filter:blur(70px);will-change:transform}
.hero::before{width:62vw;height:62vw;max-width:760px;max-height:760px;top:-15%;right:-10%;background:radial-gradient(circle,rgba(196,102,146,.52) 0%,rgba(120,52,86,.22) 55%,transparent 75%);animation:orbFloatA 8s ease-in-out infinite alternate}
.hero::after{width:58vw;height:58vw;max-width:720px;max-height:720px;bottom:-18%;left:-10%;background:radial-gradient(circle,rgba(205,176,137,.42) 0%,rgba(138,108,82,.2) 55%,transparent 75%);animation:orbFloatB 9s ease-in-out infinite alternate}
@keyframes orbFloatA{
  0%{transform:translate3d(0,0,0) scale(1)}
  50%{transform:translate3d(-24vw,18vh,0) scale(1.18)}
  100%{transform:translate3d(-12vw,32vh,0) scale(0.95)}
}
@keyframes orbFloatB{
  0%{transform:translate3d(0,0,0) scale(1)}
  50%{transform:translate3d(26vw,-22vh,0) scale(1.22)}
  100%{transform:translate3d(14vw,-36vh,0) scale(0.96)}
}
/* Subtle refined front-page editorial typography */
.home-hero-title{font-family:"Cormorant Garamond","Vazirmatn",serif;font-weight:500;letter-spacing:-.015em}
html[lang="fa"] .home-hero-title{font-family:"Vazirmatn",tahoma,sans-serif;font-weight:700;letter-spacing:-.02em}
#heroCv{position:absolute;inset:0;width:100%;height:100%;z-index:1}
.hgrain{position:absolute;inset:0;z-index:2;opacity:.08;mix-blend-mode:overlay;pointer-events:none;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")}
.hvig{position:absolute;inset:0;z-index:2;background:linear-gradient(to top,rgba(27,17,21,.84),rgba(27,17,21,.05) 55%,rgba(27,17,21,.35));pointer-events:none}
.hin{position:relative;z-index:3;padding-bottom:clamp(70px,14vh,150px);padding-top:120px;width:100%}
.ht{font-weight:200;font-size:clamp(40px,7.4vw,112px);line-height:1.2;margin-bottom:26px}
.ln{display:block;overflow:hidden;padding-bottom:.14em}
.ln>span{display:block;transform:translateY(115%);transition:transform 1.3s cubic-bezier(.2,.8,.2,1);transition-delay:var(--d,0s)}
body.loaded .ln>span{transform:none}
.rvl{opacity:0;transform:translateY(14px);transition:opacity 1.1s var(--ease),transform 1.1s var(--ease);transition-delay:var(--d,0s)}
body.loaded .rvl{opacity:1;transform:none}
.hp{max-width:36ch;color:var(--mute);font-size:clamp(15px,1.5vw,18px);margin-bottom:34px}
.hc{display:flex;gap:14px;flex-wrap:wrap}
.scue{position:absolute;bottom:0;left:var(--px);width:1px;height:70px;background:var(--line);overflow:hidden}
.scue i{display:block;width:100%;height:40%;background:var(--acc);animation:scue 2.4s cubic-bezier(.6,0,.3,1) infinite}
@keyframes scue{from{transform:translateY(-100%)}to{transform:translateY(260%)}}

/* ===== بخش‌های صفحه‌ی اصلی (Exact from index.html) ===== */
.sx{padding:clamp(70px,10vw,140px) 0}
.sx+.sx{border-top:1px solid var(--line)}
.sh{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:clamp(26px,4vw,52px);flex-wrap:wrap}
.sh h2,.h1{font-weight:200;font-size:clamp(32px,4.6vw,60px);line-height:1.3}
.lead{color:var(--mute);max-width:44ch;margin-top:10px}
.srows{border-top:1px solid var(--line)}
.srow{display:grid;grid-template-columns:minmax(150px,1.1fr) 2fr auto;gap:22px;align-items:center;width:100%;padding:clamp(18px,2.4vw,30px) 4px;border-bottom:1px solid var(--line);transition:padding .5s var(--ease),background .4s}
.srow .sn{font-size:clamp(20px,2.6vw,32px);font-weight:300;transition:color .3s}
.srow .sd{color:var(--mute);font-size:14px}
.srow .sp{color:var(--acc);font-size:14.5px;white-space:nowrap}
.srow:hover{padding-inline-start:20px;background:linear-gradient(to left,rgba(205,176,137,.07),transparent)}
.srow:hover .sn{color:var(--acc)}
@media (max-width:699px){.srow{grid-template-columns:1fr auto}.srow .sd{grid-column:1/-1;grid-row:2}}
.more{margin-top:26px}

.pc{display:block;text-align:start}
.pcw{width:min(74vw,330px)}
.pcm{position:relative;aspect-ratio:4/5;overflow:hidden;border-radius:var(--r)}
.pcb{position:absolute;inset:0;transition:transform 1.6s var(--ease)}
.pc:hover .pcb{transform:scale(1.05)}
.pcg{position:absolute;inset:0;background:linear-gradient(to top,rgba(24,12,17,.88),rgba(24,12,17,0) 58%)}
.pct{position:absolute;right:20px;left:20px;bottom:20px}
.pn{font-size:22px;font-weight:300;line-height:1.5;color:var(--ink)}
.pl{color:var(--mute);font-size:13px;margin-bottom:6px}
.pf{font-size:12.5px;color:var(--acc);margin-top:6px}
.pcm .tag{position:absolute;top:14px;right:14px;background:rgba(27,17,21,.6);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
.rv .pcm{clip-path:inset(100% 0 0 0);transition:clip-path 1.25s cubic-bezier(.7,0,.2,1)}
.rv.in .pcm{clip-path:inset(0)}
.pgrid{display:grid;gap:clamp(18px,2.4vw,34px);grid-template-columns:1fr}
@media (min-width:640px){.pgrid{grid-template-columns:repeat(2,1fr)}}
@media (min-width:1000px){.pgrid{grid-template-columns:repeat(3,1fr)}}

.bcd{width:210px;display:block;text-align:start}
.bcm{position:relative;aspect-ratio:3/4;border-radius:var(--r);overflow:hidden;margin-bottom:14px;background:radial-gradient(circle at 20% 15%,rgba(255,232,205,.3),transparent 45%),linear-gradient(150deg,var(--g1,#4a2c3a),var(--g2,#9a6a78));background-size:cover;background-position:center;transition:transform 1.2s var(--ease)}
.bcd:hover .bcm{transform:translateY(-4px)}
.bli{position:absolute;inset:0;display:grid;place-items:center;font-size:110px;font-weight:200;color:rgba(255,236,210,.3)}
.bcm .tag{position:absolute;top:12px;right:12px;background:rgba(27,17,21,.6)}
.bgrid{display:grid;gap:clamp(18px,2.4vw,30px);grid-template-columns:repeat(2,1fr)}
@media (min-width:700px){.bgrid{grid-template-columns:repeat(3,1fr)}}
@media (min-width:1000px){.bgrid{grid-template-columns:repeat(4,1fr)}}
.bgrid .bcd{width:auto}

.steps{display:grid;gap:34px;grid-template-columns:1fr}
@media (min-width:800px){.steps{grid-template-columns:repeat(3,1fr);gap:48px}}
.step{border-top:1px solid var(--line2);padding-top:22px}
.step .nm{font-size:60px;font-weight:200;color:var(--acc);line-height:1.2;margin-bottom:8px}
.step h3{font-size:20px;font-weight:600;margin-bottom:6px}
.split{display:grid;gap:clamp(26px,5vw,80px);align-items:center}
@media (min-width:860px){.split{grid-template-columns:1fr 1fr}}
.mfv{position:relative;aspect-ratio:5/4;border-radius:var(--r);background:radial-gradient(circle at 25% 20%,rgba(255,232,205,.28),transparent 45%),linear-gradient(145deg,#4b2d3d,#8a6c52);display:grid;place-items:center;color:rgba(255,236,210,.35)}
.quote{width:min(82vw,430px);border-top:1px solid var(--line2);padding-top:22px}
.quote p{font-size:clamp(18px,2vw,22px);font-weight:300;line-height:1.9;margin-bottom:16px}
.band{text-align:center;padding:clamp(80px,12vw,160px) 0}
.band h2{font-weight:200;font-size:clamp(30px,4.4vw,56px);line-height:1.4;margin-bottom:14px}
.band p{color:var(--mute);margin-bottom:30px}
footer.ft{border-top:1px solid var(--line);padding:clamp(48px,7vw,90px) 0 36px}
.fg{display:grid;gap:34px;grid-template-columns:1fr}
@media (min-width:800px){.fg{grid-template-columns:1.6fr 1fr 1fr}}
.fg h4{margin:0 0 12px;font-weight:600;font-size:14px;color:var(--ink)}
.fg a,.fg button,.fg div.fl{display:block;color:var(--mute);padding:3px 0;font-size:14px;transition:color .25s}
.fg a:hover,.fg button:hover{color:var(--acc)}
.fb{margin-top:44px;padding-top:20px;border-top:1px solid var(--line);color:var(--faint);font-size:12.5px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px}

/* ===== صفحه‌های داخلی ===== */
.pgh{padding:clamp(22px,3vw,42px) 0 clamp(18px,2.5vw,28px)}
.pgs{padding-bottom:90px;min-height:70vh}
.empty{text-align:center;color:var(--mute);padding:44px 10px}
.empty .ic{opacity:.45;margin-bottom:8px}

/* ===== ورود و ثبت‌نام ===== */
.auth{min-height:100svh;display:grid}
@media (min-width:900px){.auth{grid-template-columns:1fr 1fr}}
.auth-vis{display:none;position:relative;background-image:linear-gradient(to top,rgba(27,17,21,.92) 8%,rgba(27,17,21,.35) 55%,rgba(75,45,61,.45) 100%),url('{{ asset('images/real/auth-bg.jpg') }}');background-size:cover;background-position:center;overflow:hidden}
@media (min-width:900px){.auth-vis{display:flex;align-items:flex-end;padding:56px}}
.auth-vis .q{font-size:clamp(28px,3vw,44px);font-weight:200;line-height:1.5;position:relative;z-index:1}
.auth-vis .deco{position:absolute;top:50%;left:50%;transform:translate(-50%,-60%);color:rgba(255,236,210,.14)}
.auth-box{display:flex;flex-direction:column;justify-content:center;padding:110px var(--px) 60px;max-width:520px;width:100%;margin:0 auto}
.auth-box h1{font-weight:200;font-size:46px;line-height:1.3;margin-bottom:8px}
.dm{border:1px dashed var(--line2);border-radius:var(--r2);padding:14px;margin-top:26px}

/* ===== پنل‌ها (#pnav exact from index.html) ===== */
#pnav{display:none;z-index:45;background:var(--glass);-webkit-backdrop-filter:blur(20px);backdrop-filter:blur(20px)}
body[data-page=panel] #pnav{display:flex}
#pnav a,#pnav button{display:flex;align-items:center;color:var(--mute);transition:all .3s var(--ease)}
#pnav a.on,#pnav button.on{color:var(--acc)}
@media (max-width:899px){
  #pnav{position:fixed;left:12px;right:12px;bottom:max(12px,env(safe-area-inset-bottom));height:66px;border-radius:24px;border:1px solid var(--line2);justify-content:space-around;align-items:center}
  #pnav a,#pnav button{flex-direction:column;gap:2px;font-size:10.5px;padding:7px 10px;border-radius:16px;min-width:58px}
  #pnav a.on,#pnav button.on{background:rgba(205,176,137,.13)}
}
@media (min-width:900px){
  #pnav{position:fixed;top:76px;left:0;right:0;justify-content:center;gap:6px;padding:8px;border-bottom:1px solid var(--line)}
  #pnav a,#pnav button{flex-direction:row;gap:9px;padding:8px 20px;font-size:14px;border-radius:999px}
  #pnav a.on,#pnav button.on{background:rgba(205,176,137,.12)}
}
.pwrap{max-width:980px;margin:0 auto;padding:100px var(--px) 130px}
@media (min-width:900px){.pwrap{padding-top:160px}}
.hdr{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 0 16px}
.hdr h1{font-size:clamp(28px,4vw,40px);font-weight:200;line-height:1.4}
.hdr .sub{color:var(--mute);font-size:14px}
.hdr .acts{display:flex;gap:10px}
.ib{width:44px;height:44px;border-radius:50%;border:1px solid var(--line2);display:grid;place-items:center;position:relative;transition:all .25s;flex:none}
.ib:hover{border-color:var(--acc);color:var(--acc)}
.ib:active{transform:scale(.92)}
.dot{position:absolute;top:-3px;left:-3px;min-width:19px;height:19px;border-radius:10px;background:var(--acc);color:var(--on-acc);font-size:10.5px;font-style:normal;display:grid;place-items:center;padding:0 4px;font-weight:700}
.card{background:var(--s1);border:1px solid var(--line);border-radius:var(--r2);max-width:100%;min-width:0}
.row{display:flex;align-items:center;gap:14px;padding:14px 16px;background:var(--s1);border:1px solid var(--line);border-radius:var(--r2);margin-bottom:10px;transition:border-color .25s}
.row.sel-on{border-color:var(--acc)}
.av{width:46px;height:46px;border-radius:50%;display:grid;place-items:center;font-weight:300;color:#fff;flex:none;font-size:18px}
.stat{padding:18px;text-align:start}
.stat b{display:block;font-size:32px;font-weight:200;line-height:1.4}
.statg{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin-bottom:22px}
@media (min-width:700px){.statg{grid-template-columns:repeat(4,1fr)}}
.sec{display:flex;justify-content:space-between;align-items:baseline;margin:26px 0 12px}
.sec h2{font-size:19px;font-weight:600}
.demo{border:1px dashed var(--line2);border-radius:var(--r2);padding:14px;margin-top:22px}
.hr{height:1px;background:var(--line);margin:12px 0}
.kv{display:flex;justify-content:space-between;padding:5px 0}

/* ===== شیت‌ها، چیپ روزها، ساعت‌ها و درگاه پرداخت (Exact from index.html) ===== */
.dchip{width:68px;padding:10px 6px;border-radius:18px;border:1px solid var(--line);text-align:center;font-size:12px;color:var(--mute);transition:all .3s;background:var(--s1)}
.dchip b{display:block;font-size:19px;font-weight:300;color:var(--ink);line-height:1.4}
.dchip.on{background:var(--acc);border-color:var(--acc);color:rgba(27,17,21,.75)}
.dchip.on b{color:var(--on-acc);font-weight:600}
.dchip.off{opacity:.35;pointer-events:none}
.slots{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.slot{padding:12px 0;border-radius:12px;border:1px solid var(--line);font-weight:600;transition:all .25s;text-align:center;background:var(--s1);color:var(--ink)}
.slot:hover{border-color:var(--acc)}
.slot.on{background:var(--acc);color:var(--on-acc);border-color:var(--acc)}
.slot.full{opacity:.35;text-decoration:line-through;pointer-events:none;font-weight:400}

.swrap{position:fixed;inset:0;z-index:90}
.swrap.hidden{display:none}
.scrim{position:absolute;inset:0;background:rgba(12,6,9,.68);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px)}
.sheet{position:absolute;left:0;right:0;bottom:0;max-height:93dvh;background:var(--bg);border:1px solid var(--line);border-bottom:0;border-radius:26px 26px 0 0;display:flex;flex-direction:column;overflow:hidden}
.sheet.tall{height:93dvh}
.grab{width:42px;height:4px;border-radius:4px;background:var(--line2);margin:10px auto 0;flex:none}
.sbody{overflow-y:auto;flex:1;-webkit-overflow-scrolling:touch;overscroll-behavior:contain}
.sfoot{padding:12px 18px max(16px,env(safe-area-inset-bottom));background:var(--glass);border-top:1px solid var(--line);display:flex;gap:10px}
.sfoot .btn{flex:1}
@media (min-width:900px){
  .sheet{left:50%;right:auto;bottom:auto;top:50%;width:580px;max-height:88vh;border-radius:20px;border-bottom:1px solid var(--line);transform:translate(-50%,-50%)}
  .sheet.wide{width:760px}
  .sheet.tall{height:88vh}
}
.shead{display:flex;align-items:center;gap:10px;padding:12px 18px 4px}
.shead h3{font-size:18px;font-weight:600;flex:1}
.hero-s{height:250px;position:relative;background-size:cover;background-position:center;overflow:hidden}
.hero-s .ib{position:absolute;top:14px;right:14px;background:rgba(27,17,21,.55);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);border-color:var(--line2);color:var(--ink)}
.dots{display:flex;gap:6px;justify-content:center;padding:6px 0 12px}
.dots i{width:6px;height:6px;border-radius:5px;background:var(--line2);transition:all .35s}
.dots i.on{width:24px;background:var(--acc)}
.cardm{background:linear-gradient(135deg,#3b2431,#6e5040);border-radius:16px;padding:22px;margin:6px 0 14px;color:var(--ink)}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.ln>span,.rvl{transform:none;opacity:1}.rv .pcm{clip-path:none}}
</style>
</head>
<body data-page="{{ $showPanelNav ? 'panel' : ($isHomePage ? 'home' : 'inner') }}">

@if($isHomePage && ! session('success') && ! session('error'))
<div id="pre"><div class="pre-in"><img src="/images/nobatino-logo.svg" alt="{{ __('app.brand_name') }}" style="width:68px;height:68px;margin:0 auto 14px;display:block;border-radius:18px;box-shadow:0 12px 32px rgba(205,176,137,.22)"><div class="pre-mark">{{ __('app.brand_name') }}</div><div class="pre-line"><i></i></div></div></div>
@endif

@if(! $isAuthPage)
@php
    $isCustomerLoggedIn = $user && $user->role === 'customer';
    $isAdminUser = $user && $user->isAdminOrOwner();
    $panelLabel = $isAdminUser
        ? ($user->isPlatformOwner() ? __('app.nav_owner_panel') : __('app.nav_admin_panel'))
        : ($isRtl ? 'پنل من' : 'My Panel');
@endphp
<!-- Topbar -->
<header id="top" class="{{ $isHomePage ? '' : 'solid' }}">
  <div class="tb">
    <a href="{{ route('home') }}" class="logo" aria-label="{{ __('app.brand_name') }}"><img src="/images/nobatino-logo.svg" alt="{{ __('app.brand_name') }}">{{ __('app.brand_name') }}</a>
    <nav class="lk">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">{{ __('app.nav_home') }}</a>
      <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.index') ? 'on' : '' }}">{{ __('app.nav_services') }}</a>
      @if(! ($showPanelNav && $isCustomerLoggedIn))
        <a href="{{ route('salons.index') }}" class="{{ request()->routeIs('salons.index', 'salons.show') ? 'on' : '' }}">{{ __('app.nav_salons') }}</a>
        <a href="{{ route('mobile.hub') }}" class="{{ request()->routeIs('mobile.hub', 'stylists.show') ? 'on' : '' }}">{{ __('app.nav_stylists') }}</a>
      @endif
    </nav>
    <div class="tac">
      <a href="{{ route('locale.switch', $isRtl ? 'en' : 'fa') }}" class="tl" style="color:var(--mute);font-size:12.5px;">{{ $isRtl ? 'EN' : 'فارسی' }}</a>

      @auth
        @php $unreadNotifCount = auth()->user()->appNotifications()->whereNull('read_at')->count(); @endphp
        <div class="relative">
          <button type="button" id="notif-bell-btn" onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')" class="ib" aria-label="{{ __('app.notifications_title') }}">
            <svg class="ic" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 17V11a6 6 0 1112 0v6l2 2H4z"/><path d="M10 21h4"/></svg>
            <i id="notif-badge" class="dot {{ $unreadNotifCount > 0 ? '' : 'hidden' }}">{{ $unreadNotifCount }}</i>
          </button>
          <div id="notif-dropdown" class="hidden absolute end-0 mt-2 w-80 max-w-[90vw] card pad z-50 space-y-3" style="box-shadow:0 18px 40px rgba(0,0,0,.55)">
            <div class="flex items-center justify-between pb-2" style="border-bottom:1px solid var(--line)">
              <span class="sm b">{{ __('app.notifications_title') }}</span>
              <button type="button" id="notif-mark-read-btn" class="sm lnk">{{ __('app.mark_all_read') }}</button>
            </div>
            <div id="notif-list" class="space-y-2 max-h-64 overflow-y-auto sm">
              <div class="mute">{{ __('app.loading_label') }}</div>
            </div>
          </div>
        </div>

        @if($isAdminUser)
          <a href="{{ route('admin.dashboard') }}" class="btn s tap" style="gap:6px">
            <svg class="ic" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5L16 9.5"/></svg>
            <span>{{ $panelLabel }}</span>
          </a>
        @else
          <a href="{{ $panelRoute }}" class="tl">{{ $panelLabel }}</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
          @csrf
          <button type="submit" class="btn ghost s">{{ __('app.nav_logout') }}</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="tl">{{ __('app.nav_login') }}</a>
        <a href="{{ route('register') }}" class="btn s">{{ __('app.nav_register') }}</a>
      @endauth
    </div>
    <div class="mob-auth">
      @auth
        @if($isAdminUser)
          <a href="{{ $panelRoute }}" class="btn s">{{ $panelLabel }}</a>
        @endif
      @else
        <a href="{{ route('login') }}" class="btn ghost s">{{ __('app.nav_login') }}</a>
        <a href="{{ route('register') }}" class="btn s">{{ __('app.nav_register') }}</a>
      @endauth
    </div>
    <button type="button" class="burger" id="burgerBtn" onclick="toggleMobileMenu()" aria-label="منو"><i></i><i></i></button>
  </div>
</header>

<!-- Mobile Fullscreen Menu (#menu) -->
<div id="menu">
  <a href="{{ route('home') }}" class="ml" style="transition-delay:.08s">{{ __('app.nav_home') }}</a>
  <a href="{{ route('services.index') }}" class="ml" style="transition-delay:.15s">{{ __('app.nav_services') }}</a>
  <a href="{{ route('salons.index') }}" class="ml" style="transition-delay:.22s">{{ __('app.nav_salons') }}</a>
  <a href="{{ route('mobile.hub') }}" class="ml" style="transition-delay:.29s">{{ __('app.nav_stylists') }}</a>
  <a href="{{ route('locale.switch', $isRtl ? 'en' : 'fa') }}" class="ml" style="transition-delay:.36s;font-size:20px;color:var(--acc)">{{ $isRtl ? 'English' : 'فارسی' }}</a>
  <div class="mb">
    @auth
      <a href="{{ $panelRoute }}" class="btn block">{{ $panelLabel }}</a>
      <a href="{{ route('profile.edit') }}" class="btn ghost block">{{ __('app.nav_profile_short') }}</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn ghost block">{{ __('app.nav_logout') }}</button>
      </form>
    @else
      <a href="{{ route('register') }}" class="btn block">{{ __('app.nav_register') }}</a>
      <a href="{{ route('login') }}" class="btn ghost block">{{ __('app.nav_login') }}</a>
    @endauth
  </div>
</div>
@endif

@if($showPanelNav)
<!-- Exact Panel Navigation Bar (#pnav) from index.html (Top sub-bar on Desktop, Floating Bottom Bar on Mobile) -->
<nav id="pnav">
  @if($user->role === 'customer')
    <a href="{{ route('salons.index') }}" class="{{ request()->routeIs('salons.*') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="2.5"/><circle cx="6" cy="18" r="2.5"/><path d="M8 7.5L20 18M8 16.5L20 6"/></svg>
      <span>{{ __('app.nav_salons') }}</span>
    </a>
    <a href="{{ route('customer.bookings.index') }}" class="{{ request()->routeIs('customer.bookings.*') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3.5"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
      <span>{{ __('app.nav_my_bookings') }}</span>
    </a>
    <a href="{{ route('mobile.hub') }}" class="{{ request()->routeIs('mobile.hub', 'stylists.*') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17v-4l2-5.5h12L20 13v4"/><path d="M3.5 17h17"/><circle cx="8" cy="17" r="1.7"/><circle cx="16" cy="17" r="1.7"/><path d="M4 13h16"/></svg>
      <span>{{ __('app.discipline_mobile') }}</span>
    </a>
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
      <span>{{ __('app.nav_profile_short') }}</span>
    </a>
  @elseif($user->role === 'salon_owner')
    <a href="{{ route('salon.dashboard') }}" class="{{ request()->routeIs('salon.dashboard') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 20V11M12 20V4M19 20v-6M3 20h18"/></svg>
      <span>{{ __('app.nav_salon_panel') }}</span>
    </a>
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
      <span>{{ __('app.nav_profile_short') }}</span>
    </a>
  @elseif($user->role === 'mobile_stylist')
    <a href="{{ route('stylist.dashboard') }}" class="{{ request()->routeIs('stylist.dashboard') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 17v-4l2-5.5h12L20 13v4"/><path d="M3.5 17h17"/><circle cx="8" cy="17" r="1.7"/><circle cx="16" cy="17" r="1.7"/><path d="M4 13h16"/></svg>
      <span>{{ __('app.nav_stylist_panel') }}</span>
    </a>
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
      <span>{{ __('app.nav_profile_short') }}</span>
    </a>
  @elseif($user->isAdminOrOwner())
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5L16 9.5"/></svg>
      <span>{{ $user->isPlatformOwner() ? __('app.nav_owner_panel') : __('app.nav_admin_panel') }}</span>
    </a>
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}">
      <svg class="ic" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
      <span>{{ __('app.nav_profile_short') }}</span>
    </a>
  @endif
</nav>
@endif

<main id="main" style="{{ $showPanelNav ? 'padding-top: 132px; padding-bottom: 90px;' : ($isHomePage || $isAuthPage ? '' : 'padding-top: 76px;') }}">
  @if(session('success') || session('error') || (isset($errors) && $errors->any()))
    <div id="flash-toast-wrap" class="wrap" role="status" aria-live="polite" style="{{ $isHomePage ? 'position:fixed;top:86px;left:0;right:0;z-index:58;pointer-events:auto;max-width:780px;' : 'padding-top: ' . ($isAuthPage ? '24px' : '18px') . ';' }}">
      @if(session('success'))
        <div class="row" data-flash-toast data-autohide="4500" style="border-color: var(--ok); box-shadow: 0 14px 36px rgba(0,0,0,.45);">
          <span class="tag ok">✓</span>
          <span class="sm grow">{{ session('success') }}</span>
          <button type="button" onclick="this.closest('[data-flash-toast]').remove()" class="mute sm" style="padding:4px 8px" aria-label="{{ __('app.dismiss_label') }}">✕</button>
        </div>
      @endif
      @if(session('error'))
        <div class="row" data-flash-toast style="border-color: var(--bad); box-shadow: 0 14px 36px rgba(0,0,0,.45);">
          <span class="tag bad">!</span>
          <span class="sm grow">
            {{ session('error') }}
            @if(session('pending_booking_url'))
              <a href="{{ session('pending_booking_url') }}" class="lnk" style="margin-inline-start:8px">{{ __('app.view_pending_booking_link') }}</a>
            @endif
          </span>
          <button type="button" onclick="this.closest('[data-flash-toast]').remove()" class="mute sm" style="padding:4px 8px" aria-label="{{ __('app.dismiss_label') }}">✕</button>
        </div>
      @endif
      @if(isset($errors) && $errors->any())
        <div class="row" data-flash-toast style="border-color: var(--bad); align-items:flex-start; justify-content:space-between; gap:10px; box-shadow: 0 14px 36px rgba(0,0,0,.45);">
          <div style="display:flex;flex-direction:column;gap:6px" class="grow">
            @foreach($errors->all() as $error)
              <div class="sm" style="color:var(--bad);">• {{ $error }}</div>
            @endforeach
            @if(session('pending_booking_url'))
              <div><a href="{{ session('pending_booking_url') }}" class="lnk">{{ __('app.view_pending_booking_link') }}</a></div>
            @endif
          </div>
          <button type="button" onclick="this.closest('[data-flash-toast]').remove()" class="mute sm" style="padding:4px 8px" aria-label="{{ __('app.dismiss_label') }}">✕</button>
        </div>
      @endif
    </div>
  @endif

  <div class="pg">
    @yield('content')
  </div>
</main>

@if(! $isAuthPage)
<footer class="ft" style="{{ $showPanelNav ? 'padding-bottom: 108px;' : '' }}">
  <div class="wrap">
    <div class="fg">
      <div>
        <div class="logo" style="margin-bottom:12px"><img src="/images/nobatino-logo.svg" alt="{{ __('app.brand_name') }}">{{ __('app.brand_name') }}</div>
        <p class="mute" style="max-width:34ch">{{ __('app.footer_manifesto_2') }}</p>
      </div>
      <div>
        <h4>{{ $isRtl ? 'بخش‌های سایت' : 'Explore' }}</h4>
        <a href="{{ route('home') }}">{{ __('app.nav_home') }}</a>
        <a href="{{ route('services.index') }}">{{ __('app.nav_services') }}</a>
        <a href="{{ route('salons.index') }}">{{ __('app.nav_salons') }}</a>
        <a href="{{ route('mobile.hub') }}">{{ __('app.nav_stylists') }}</a>
      </div>
      <div>
        <h4>{{ $isRtl ? 'حساب کاربری و همکاری' : 'Account & Partner' }}</h4>
        @auth
          <a href="{{ $panelRoute }}">{{ $panelLabel }}</a>
          <a href="{{ route('profile.edit') }}">{{ __('app.nav_profile_short') }}</a>
        @else
          <a href="{{ route('login') }}">{{ __('app.nav_login') }}</a>
          <a href="{{ route('register', ['role' => 'salon_owner']) }}">{{ __('app.register_salon_btn') }}</a>
        @endauth
        <div class="fl">{{ $isRtl ? 'سمنان، ایران' : 'Semnan, Iran' }}</div>
      </div>
    </div>
  </div>
</footer>
@endif

<script>
(function () {
  // Mobile menu toggle matching index.html
  window.toggleMobileMenu = function () {
    var m = document.getElementById('menu');
    var b = document.getElementById('burgerBtn');
    if (!m) return;
    var open = m.classList.toggle('open');
    document.body.classList.toggle('noscroll', open);
    if (b) b.classList.toggle('x', open);
  };

  // Solid header on scroll matching index.html
  var topEl = document.getElementById('top');
  var isHome = document.body.dataset.page === 'home';
  if (topEl && isHome) {
    window.addEventListener('scroll', function () {
      topEl.classList.toggle('solid', window.scrollY > 60);
    }, { passive: true });
  }

  // Horizontal mouse-drag for .hs carousels (exact from index.html)
  (function () {
    var el = null, sx = 0, sl = 0, moved = false;
    document.addEventListener('mousedown', function (e) {
      var h = e.target.closest('.hs');
      if (!h) return;
      el = h; sx = e.pageX; sl = h.scrollLeft; moved = false;
    });
    window.addEventListener('mousemove', function (e) {
      if (!el) return;
      var dx = e.pageX - sx;
      if (Math.abs(dx) > 5) { moved = true; el.classList.add('drag'); }
      if (moved) el.scrollLeft = sl - dx;
    });
    window.addEventListener('mouseup', function () {
      if (!el) return;
      var h = el; el = null;
      if (moved) setTimeout(function () { h.classList.remove('drag'); }, 0);
    });
    document.addEventListener('click', function (e) {
      if (moved) { e.stopPropagation(); e.preventDefault(); moved = false; }
    }, true);
  })();

  // Scroll-reveal clip-path animation (.rv -> .in) exact from index.html
  var rvs = document.querySelectorAll('.rv:not(.in)');
  if (rvs.length) {
    if (typeof IntersectionObserver !== 'undefined') {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      rvs.forEach(function (el) { io.observe(el); });
    } else {
      rvs.forEach(function (el) { el.classList.add('in'); });
    }
  }

  // Preloader curtain & hero reveal exact from index.html
  var pre = document.getElementById('pre');
  var reduced = !!(window.matchMedia && matchMedia('(prefers-reduced-motion:reduce)').matches);
  if (!pre || reduced) {
    document.body.classList.add('loaded');
    if (pre) pre.remove();
  } else {
    var fonts = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
    var minWait = new Promise(function (r) { setTimeout(r, 900); });
    var maxWait = new Promise(function (r) { setTimeout(r, 2200); });
    Promise.race([Promise.all([fonts, minWait]), maxWait]).then(function () {
      setTimeout(function () { document.body.classList.add('loaded'); }, 220);
      pre.classList.add('out');
      setTimeout(function () { pre.remove(); }, 1150);
    });
  }

  // Auto-dismiss success flash toasts after ~6 seconds (pause while hovering)
  document.querySelectorAll('[data-flash-toast][data-autohide]').forEach(function (toast) {
    var ms = parseInt(toast.getAttribute('data-autohide'), 10) || 6000;
    var timer = setTimeout(function () {
      toast.style.transition = 'opacity .4s';
      toast.style.opacity = '0';
      setTimeout(function () { toast.remove(); }, 420);
    }, ms);
    toast.addEventListener('mouseenter', function () { clearTimeout(timer); });
    toast.addEventListener('mouseleave', function () {
      timer = setTimeout(function () {
        toast.style.transition = 'opacity .4s';
        toast.style.opacity = '0';
        setTimeout(function () { toast.remove(); }, 420);
      }, 2500);
    });
  });
})();

@auth
(function () {
  var bellBtn = document.getElementById('notif-bell-btn');
  var badgeEl = document.getElementById('notif-badge');
  var listEl = document.getElementById('notif-list');
  var markBtn = document.getElementById('notif-mark-read-btn');
  if (!bellBtn || !listEl) return;

  var pollUrl = @json(route('notifications.poll'));
  var readUrl = @json(route('notifications.read_all'));
  var viewLabel = @json(__('app.view_notification_btn'));
  var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  async function refreshNotifications() {
    try {
      var res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) return;
      var data = await res.json();
      if (data.unread_count > 0) {
        badgeEl.textContent = data.unread_count;
        badgeEl.classList.remove('hidden');
      } else {
        badgeEl.classList.add('hidden');
      }
      if (!data.items || data.items.length === 0) {
        listEl.innerHTML = '<div class="mute">{{ __("app.no_notifications") }}</div>';
        return;
      }
      listEl.innerHTML = '';
      data.items.forEach(function (item) {
        var row = document.createElement('div');
        row.className = 'flex items-start justify-between gap-2';
        row.style.cssText = 'padding:10px 12px;border-radius:10px;border:1px solid var(--line);background:' + (item.unread ? 'var(--s2)' : 'var(--bg)');
        var info = document.createElement('div');
        info.className = 'grow';
        var t = document.createElement('div');
        t.className = 'b';
        t.textContent = item.title;
        info.appendChild(t);
        if (item.body) {
          var b = document.createElement('div');
          b.className = 'mute';
          b.textContent = item.body;
          info.appendChild(b);
        }
        var btn = document.createElement('a');
        btn.href = item.link || '#';
        btn.className = 'tag tap';
        btn.style.cssText = 'flex:none;margin-top:2px';
        btn.textContent = viewLabel;
        row.appendChild(info);
        row.appendChild(btn);
        listEl.appendChild(row);
      });
    } catch (e) {}
  }

  if (markBtn) {
    markBtn.addEventListener('click', async function () {
      await fetch(readUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
      refreshNotifications();
    });
  }
  refreshNotifications();
  setInterval(refreshNotifications, 8000);
})();
@endauth

(function () {
  document.querySelectorAll('[data-nb-upload]').forEach(function (zone) {
    var input = zone.querySelector('input[type="file"]');
    var nameEl = zone.querySelector('[data-nb-filename]');
    var subEl = zone.querySelector('[data-nb-sub]');
    var thumbEl = zone.querySelector('[data-nb-thumb]');
    var btnEl = zone.querySelector('[data-nb-btn]');
    if (!input) return;

    var defaultBtn = btnEl ? btnEl.textContent : '';
    var defaultName = nameEl ? nameEl.textContent : '';
    var defaultSub = subEl ? subEl.textContent : '';
    var defaultThumb = thumbEl ? thumbEl.innerHTML : '';
    var changeLabel = zone.getAttribute('data-change-label') || defaultBtn;

    function resetZone() {
      zone.classList.remove('has-file', 'drag');
      if (nameEl) nameEl.textContent = defaultName;
      if (subEl) subEl.textContent = defaultSub;
      if (btnEl) btnEl.textContent = defaultBtn;
      if (thumbEl) thumbEl.innerHTML = defaultThumb;
    }

    function formatBytes(bytes) {
      if (!bytes) return '';
      if (bytes < 1024) return bytes + ' B';
      if (bytes < 1048576) return Math.round(bytes / 1024) + ' KB';
      return (bytes / 1048576).toFixed(1) + ' MB';
    }

    function applyFile(file) {
      if (!file) { resetZone(); return; }
      zone.classList.add('has-file');
      if (nameEl) nameEl.textContent = file.name;
      if (subEl) subEl.textContent = formatBytes(file.size) + (zone.getAttribute('data-ready-suffix') || '');
      if (btnEl) btnEl.textContent = changeLabel;
      if (thumbEl && file.type && file.type.indexOf('image/') === 0) {
        var url = URL.createObjectURL(file);
        thumbEl.innerHTML = '';
        var img = document.createElement('img');
        img.src = url;
        img.alt = file.name;
        img.onload = function () { URL.revokeObjectURL(url); };
        thumbEl.appendChild(img);
      }
    }

    input.addEventListener('change', function () {
      if (input.files && input.files[0]) applyFile(input.files[0]);
      else resetZone();
    });
    input.addEventListener('nb-reset', resetZone);
    if (input.form) input.form.addEventListener('reset', resetZone);
    ['dragenter', 'dragover'].forEach(function (evt) {
      zone.addEventListener(evt, function () { zone.classList.add('drag'); });
    });
    ['dragleave', 'drop'].forEach(function (evt) {
      zone.addEventListener(evt, function () { zone.classList.remove('drag'); });
    });
  });
})();
</script>
</body>
</html>
