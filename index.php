<?php
// index.php - Final: Premium Love page with two-way Web Push
$name_husband = 'Sneho';
$name_wife = 'Megh';
$accent = '#FF4DA6';

// PUBLIC VAPID key (from your generator)
$PUBLIC_VAPID = 'BIhbrapnjF8F_QsrYNyqHxX2xqa7HoKO34-396IyNV0wqnQiaOKhj6B48sZ2Un9oUXs8zndd5Hj0lykVmzCegfw';

// Endpoints (server files placed in same folder)
$SAVE_SUB_URL = 'save-subscription.php';
$PUSH_URL = 'push.php';
?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8" />
  <title>Love You <?= htmlspecialchars($name_wife) ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover" />
  <meta name="description" content="A refined, elegant love countdown for <?= htmlspecialchars($name_wife) ?>." />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Inter:wght@300;400;600;800&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{--bg-1:#050b17;--bg-2:#0a1427;--accent:<?= htmlspecialchars($accent) ?>;--accent-soft:#ff91c5;--text:#f8fbff;--muted:rgba(231,238,249,.82);--line:rgba(255,255,255,.1);--radius:28px;--safe-pad:env(safe-area-inset-bottom,16px)}
    *{box-sizing:border-box}
    html{min-height:100%;background:var(--bg-1)}
    body{min-height:100vh;min-height:100svh;margin:0;padding:clamp(18px,4vw,48px);overflow-x:hidden;display:grid;place-items:center;color:var(--text);font-family:"Inter",system-ui,-apple-system,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased;background:radial-gradient(circle at 15% 10%,rgba(28,55,94,.32),transparent 32rem),linear-gradient(145deg,var(--bg-1),var(--bg-2) 58%,#040914)}
    body::before{content:"";position:fixed;inset:0;pointer-events:none;background:linear-gradient(180deg,rgba(255,255,255,.015),transparent 35%)}
    button{font:inherit}
    .card{isolation:isolate;position:relative;width:min(1080px,100%);max-width:100%;min-width:0;overflow:hidden;display:grid;grid-template-columns:minmax(0,1fr) 400px;align-items:center;gap:clamp(28px,4vw,48px);padding:clamp(28px,4vw,44px);border:1px solid rgba(255,255,255,.08);border-radius:24px;background:linear-gradient(145deg,rgba(12,24,44,.82),rgba(5,11,23,.78));box-shadow:0 24px 70px rgba(0,0,0,.38),inset 0 1px 0 rgba(255,255,255,.04);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
    .card::before,.card::after{content:"";position:absolute;z-index:-1;border-radius:50%;filter:blur(8px);pointer-events:none}
    .card::before{width:360px;height:360px;left:-180px;top:-190px;background:radial-gradient(circle,rgba(42,75,120,.2),transparent 68%)}
    .card::after{display:none}
    .canvas-bg{position:absolute;inset:0;width:100%;height:100%;z-index:0;pointer-events:none}
    .hero{position:relative;z-index:1;min-width:0;padding:4px}
    .intro{min-width:0}
    .eyebrow{display:inline-flex;align-items:center;gap:9px;margin-bottom:20px;color:rgba(255,145,197,.9);font-size:10px;font-weight:700;letter-spacing:.18em;text-transform:uppercase}
    .eyebrow::before{content:"";width:34px;height:1px;background:linear-gradient(90deg,var(--accent),transparent)}
    h1{max-width:720px;margin:0;font-family:"Noto Sans Bengali","Inter",sans-serif;font-size:clamp(48px,5.5vw,70px);font-weight:600;line-height:1.2;letter-spacing:-.025em;text-wrap:balance;text-shadow:none}
    .title-sub{max-width:58ch;margin:20px 0 0;color:#e8eef8;font-family:"Noto Sans Bengali","Inter",sans-serif;font-size:clamp(15px,1.4vw,16px);font-weight:400;line-height:2;overflow-wrap:anywhere}
    .title-sub p{margin:0}
    .title-sub p+p{margin-top:12px}
    .love-note{color:var(--text);font-weight:600}
    .cta-row{width:100%;display:grid;grid-template-columns:1fr 1fr;gap:12px;max-width:620px;margin-top:26px}
    .btn{min-height:56px;padding:14px 20px;display:inline-flex;align-items:center;justify-content:center;gap:10px;border:1px solid rgba(255,255,255,.13);border-radius:15px;color:#fff;font-size:14px;font-weight:800;letter-spacing:.01em;cursor:pointer;-webkit-tap-highlight-color:transparent;background:linear-gradient(135deg,#ff55a8,#e9368c);box-shadow:0 10px 24px rgba(232,50,139,.18),inset 0 1px 0 rgba(255,255,255,.22);transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease,background .22s ease}
    .btn:hover{transform:translateY(-2px);box-shadow:0 14px 28px rgba(232,50,139,.24),inset 0 1px 0 rgba(255,255,255,.22)}
    .btn:active{transform:translateY(0) scale(.985)}
    .btn.full{width:100%}
    .btn.ghost{color:#fff;background:rgba(255,255,255,.045);box-shadow:none}
    .btn.ghost:hover{border-color:rgba(255,145,197,.34);background:rgba(255,255,255,.07)}
    .btn:focus-visible,.mini-btn:focus-visible{outline:3px solid rgba(255,145,197,.42);outline-offset:3px}
    .button-icon{font-size:19px;filter:drop-shadow(0 4px 8px rgba(0,0,0,.2))}
    .subline{width:100%;max-width:620px;margin-top:16px;display:flex;align-items:center;flex-wrap:wrap;gap:8px;color:var(--muted);font-size:12px}
    .status{margin-right:auto;padding:9px 12px;border:1px solid rgba(255,255,255,.08);border-radius:999px;background:rgba(0,0,0,.18);color:var(--muted)}
    .status::before{content:"";display:inline-block;width:7px;height:7px;margin-right:7px;border-radius:50%;background:#75e6a8;box-shadow:0 0 12px rgba(117,230,168,.7)}
    .status strong{color:#fff;font-weight:600}
    .mini-btn{padding:9px 11px;border:1px solid rgba(255,255,255,.08);border-radius:10px;background:rgba(255,255,255,.035);color:var(--muted);font-size:11px;cursor:pointer;transition:color .2s ease,border-color .2s ease,background .2s ease}
    .mini-btn:hover{color:#fff;border-color:rgba(255,145,197,.3);background:rgba(255,77,166,.08)}
    .panel{position:relative;z-index:1;min-width:0;padding:clamp(24px,3vw,32px);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;overflow:hidden;border:1px solid rgba(255,255,255,.09);border-radius:20px;background:rgba(255,255,255,.028);box-shadow:inset 0 1px 0 rgba(255,255,255,.045);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px)}
    .panel::before{display:none}
    .count-title{color:var(--accent-soft);font-size:10px;font-weight:800;letter-spacing:.18em;text-align:center;text-transform:uppercase}
    .count-main{width:100%;padding:4px 0 0;text-align:center}
    .big-time{font-size:clamp(17px,2vw,22px);font-weight:600;line-height:1.5;color:#fff}
    .big-numeric{margin-top:8px;font-size:clamp(38px,5vw,52px);font-weight:800;letter-spacing:.055em;line-height:1;color:#ff5caf;font-variant-numeric:tabular-nums;text-shadow:0 0 18px rgba(255,77,166,.28)}
    .sub-muted{margin-top:13px;color:var(--muted);font-size:12px;line-height:1.6}
    .heart-wrap{position:relative;display:grid;place-items:center;width:170px;height:150px;margin:2px 0}
    .heart-wrap::before{content:"";position:absolute;width:118px;height:118px;border:1px solid rgba(255,145,197,.09);border-radius:50%;animation:halo 3.2s ease-in-out infinite}
    .svg-heart{width:150px;height:150px;filter:drop-shadow(0 10px 20px rgba(255,77,166,.2));animation:heartbeat 2.4s ease-in-out infinite}
    .date-card{width:100%;padding:14px 16px;display:flex;align-items:center;justify-content:center;gap:10px;border-top:1px solid rgba(255,255,255,.08);color:var(--muted);font-size:12px;text-align:center}
    .date-card strong{color:#fff;font-weight:600}
    footer{color:rgba(255,238,247,.42);font-size:11px;letter-spacing:.04em;text-align:center}
    .kiss-layer,.spark-layer{position:absolute;inset:0;pointer-events:none;z-index:9998}
    .kiss-emoji{position:fixed;z-index:10005;font-size:28px;opacity:0;pointer-events:none;will-change:transform,opacity,left,top;text-shadow:0 6px 18px rgba(0,0,0,.35);transform:translate(-50%,-50%) scale(.9)}
    .spark{position:fixed;z-index:10004;width:10px;height:10px;border-radius:50%;opacity:0;pointer-events:none;transform:translate(-50%,-50%) scale(.6)}
    .toast{position:fixed;z-index:10010;left:50%;bottom:calc(18px + var(--safe-pad));padding:12px 18px;border:1px solid rgba(255,255,255,.12);border-radius:999px;opacity:0;pointer-events:none;color:#fff;font-size:13px;font-weight:700;background:rgba(22,11,24,.88);box-shadow:0 14px 40px rgba(0,0,0,.34);backdrop-filter:blur(14px);transform:translateX(-50%) translateY(14px)}
    @keyframes heartbeat{0%,100%{transform:scale(1)}12%{transform:scale(1.08)}24%{transform:scale(1)}34%{transform:scale(1.045)}48%{transform:scale(1)}}
    @keyframes halo{0%,100%{transform:scale(.82);opacity:.25}50%{transform:scale(1.15);opacity:.65}}
    @keyframes mobileHeartbeat{0%,36%,100%{transform:scale(1);filter:drop-shadow(0 8px 16px rgba(255,77,166,.18))}8%{transform:scale(1.065);filter:drop-shadow(0 10px 22px rgba(255,77,166,.3))}16%{transform:scale(.99)}23%{transform:scale(1.035);filter:drop-shadow(0 9px 19px rgba(255,77,166,.24))}}
    @keyframes mobileHalo{0%,36%,100%{transform:scale(.88);opacity:.2}10%{transform:scale(1.03);opacity:.42}24%{transform:scale(.96);opacity:.28}}
    @media (max-width:900px){body{display:block;padding:18px}.card{width:min(680px,100%);margin:0 auto;grid-template-columns:1fr;gap:24px;padding:24px}.hero{text-align:center;padding:10px 8px 0}.eyebrow{justify-content:center}.title-sub,.cta-row,.subline{margin-left:auto;margin-right:auto}.panel{width:100%;padding:24px 20px}}
    @media (max-width:560px){body{padding:12px}.card{width:100%;display:flex;flex-direction:column;gap:0;padding:22px 18px 20px;border-radius:22px}.hero{display:contents}.intro{order:1;text-align:center}.eyebrow{display:none}h1{font-size:clamp(36px,10.5vw,44px);line-height:1.28;letter-spacing:-.015em}.title-sub{max-width:33ch;margin-top:12px;color:#eef3fb;font-size:14px;font-weight:400;line-height:1.95}.cta-row{order:2;grid-template-columns:1fr;gap:12px;margin:24px auto 0}.btn{min-height:52px;width:100%;padding:12px 16px}.panel{order:3;margin-top:24px;padding:22px 18px 20px;gap:0;border:1px solid rgba(255,255,255,.12);border-radius:20px;background:linear-gradient(145deg,rgba(255,255,255,.06),rgba(255,255,255,.022));box-shadow:0 18px 42px rgba(0,0,0,.2),inset 0 1px 0 rgba(255,255,255,.1),0 0 0 1px rgba(255,77,166,.025);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}.count-title{font-size:9px;line-height:1.5;letter-spacing:.14em}.count-main{padding:13px 0 0}.big-time{font-size:16px;line-height:1.45}.big-numeric{margin-top:7px;font-size:39px;line-height:1.05;letter-spacing:.045em;text-shadow:0 0 16px rgba(255,77,166,.2)}.sub-muted{margin-top:9px;font-size:11px;line-height:1.55}.heart-wrap{width:126px;height:112px;margin:6px 0 2px}.heart-wrap::before{width:88px;height:88px;animation:mobileHalo 2.8s ease-in-out infinite}.svg-heart{width:112px;height:112px;animation:mobileHeartbeat 2.8s ease-in-out infinite}.date-card{padding:13px 8px 2px;gap:6px;font-size:11px;line-height:1.6}.date-card strong{display:block;margin-left:3px}.subline{order:4;justify-content:center;margin:22px auto 0;gap:8px}.status{width:100%;margin:0;padding:9px 12px;text-align:center}.mini-btn{padding:9px 11px}footer{display:none}}
    @media (prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
  </style>
</head>
<body>
  <main class="card" aria-labelledby="pageTitle">
    <canvas id="particleCanvas" class="canvas-bg" aria-hidden="true"></canvas>

    <section class="hero">
      <div class="intro">
        <div class="eyebrow">A little corner of forever</div>
        <h1 id="pageTitle">ভালোবাসি মেঘ</h1>

        <div class="title-sub">
          <p>মেঘ — প্রতিদিনের ছোট ছোট মুহূর্ত, নীরব সকাল আর গভীর রাতের মাঝেও তোমার কথা ভাবলেই মুখে হাসি চলে আসে।

স্নেহর ভালোবাসা কোনো বড় শব্দে নয়, বরং যত্নে, অনুভবে আর নিঃশব্দ উপস্থিতিতে। এই ছোট্ট জায়গাটা শুধু তোমার জন্য — যেখানে প্রতিটা সেকেন্ড বলে দেয়, তুমি স্নেহের কতটা প্রিয়।</p>
        </div>
      </div>

      <div class="cta-row" role="region" aria-label="Actions">
        <!-- PRIMARY: Kiss Sneho -->
        <button class="btn full" id="btn-kiss-sneho" type="button">💋 Kiss <?= htmlspecialchars($name_husband) ?></button>

        <!-- SECONDARY: Kiss Megh -->
        <button class="btn ghost full" id="btn-kiss-megh" type="button">💋 Kiss <?= htmlspecialchars($name_wife) ?></button>
      </div>

      <div class="subline">
        <span class="status" id="regStatus">Subscriptions: <strong id="subSummary">none</strong></span>
        <button class="mini-btn" id="reg-as-sneho">Register as <?= htmlspecialchars($name_husband) ?></button>
        <button class="mini-btn" id="reg-as-megh">Register as <?= htmlspecialchars($name_wife) ?></button>
      </div>
    </section>

    <aside class="panel" aria-label="Love countdown panel">
      <div class="count-title">Sneho &amp; Megh &bull; Love in every moment</div>

      <div class="count-main" id="countMain">
        <div class="big-time" id="togetherYMD">— years • — months • — days</div>
        <div class="big-numeric" id="togetherClock">00:00:00</div>
        <div class="sub-muted" id="togetherTotal">Total days: — • Total hours: —</div>
      </div>

      <div class="heart-wrap">
        <svg class="svg-heart" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Animated heart">
          <defs>
            <linearGradient id="gA" x1="0" x2="1">
              <stop offset="0" stop-color="<?= htmlspecialchars($accent) ?>" stop-opacity="1"/>
              <stop offset="1" stop-color="#FF9ACD" stop-opacity="0.95"/>
            </linearGradient>
            <filter id="blur" x="-50%" y="-50%" width="200%" height="200%">
              <feGaussianBlur stdDeviation="6" result="b"/>
              <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
          </defs>
          <g transform="translate(100,90)"><ellipse rx="60" ry="40" fill="url(#gA)" opacity="0.12" filter="url(#blur)" /></g>
          <g transform="translate(100,100)" id="heartGroup" style="transform-origin:center;">
            <path d="M0,-34 C22,-64 68,-44 68,-6 C68,28 32,52 0,70 C-32,52 -68,28 -68,-6 C-68,-44 -22,-64 0,-34 Z"
              fill="url(#gA)" stroke="rgba(255,255,255,0.06)" stroke-width="1.6" />
          </g>
        </svg>
      </div>

      <div class="date-card">We met on <strong>24 February 2025</strong></div>
      <footer>Made with 🤍 Sneho • <?= date('Y') ?></footer>
    </aside>

    <div class="kiss-layer" id="kissLayer" aria-hidden="true"></div>
    <div class="spark-layer" id="sparkLayer" aria-hidden="true"></div>
  </main>

  <div class="toast" id="toast">Sent a kiss 💋</div>

<script>
/* ---- Configuration (from PHP) ---- */
const PUBLIC_VAPID = <?= json_encode($PUBLIC_VAPID) ?>;
const SAVE_SUB_URL = <?= json_encode($SAVE_SUB_URL) ?>;
const PUSH_URL = <?= json_encode($PUSH_URL) ?>;
const HUSBAND = <?= json_encode($name_husband) ?>;
const WIFE = <?= json_encode($name_wife) ?>;

/* --- UI nodes --- */
const btnKissSneho = document.getElementById('btn-kiss-sneho');
const btnKissMegh = document.getElementById('btn-kiss-megh');
const regSnehoBtn = document.getElementById('reg-as-sneho');
const regMeghBtn = document.getElementById('reg-as-megh');
const subSummary = document.getElementById('subSummary');
const toast = document.getElementById('toast');
const heartGroup = document.getElementById('heartGroup');

/* ----- Countup logic (keeps previous approach) ----- */
(function(){
  const metISO = '2025-02-24T00:00:00';
  const metDate = new Date(metISO);
  const togetherYMD = document.getElementById('togetherYMD');
  const togetherClock = document.getElementById('togetherClock');
  const togetherTotal = document.getElementById('togetherTotal');

  function computeYMD(start, now) {
    let y = now.getFullYear() - start.getFullYear();
    let m = now.getMonth() - start.getMonth();
    let d = now.getDate() - start.getDate();
    if (d < 0) { const prevMonth = new Date(now.getFullYear(), now.getMonth(), 0); d += prevMonth.getDate(); m -= 1; }
    if (m < 0) { m += 12; y -= 1; }
    return { years: y, months: m, days: d };
  }
  function fmtTwo(n){ return String(n).padStart(2,'0') }
  function totalCounts(ms) {
    const totalSeconds = Math.floor(ms / 1000);
    const totalHours = Math.floor(totalSeconds / 3600);
    const totalDays = Math.floor(totalHours / 24);
    return { totalDays, totalHours, totalSeconds };
  }

  function updateCount(){
    const now = new Date();
    const diff = now - metDate;
    if (diff < 0){ togetherYMD.textContent = 'We will meet soon ✨'; togetherClock.textContent = '00:00:00'; togetherTotal.textContent = ''; return; }
    const ymd = computeYMD(metDate, now);
    togetherYMD.textContent = `${ymd.years} year${ymd.years!==1?'s':''} • ${ymd.months} month${ymd.months!==1?'s':''} • ${ymd.days} day${ymd.days!==1?'s':''}`;
    let ann = new Date(metDate.getTime()); ann.setFullYear(ann.getFullYear() + ymd.years); ann.setMonth(ann.getMonth() + ymd.months); ann.setDate(ann.getDate() + ymd.days);
    if (ann > now) ann = new Date(ann.getTime() - 24*3600*1000);
    let msSinceAnn = now - ann; if (msSinceAnn < 0) msSinceAnn = 0;
    const hh = Math.floor(msSinceAnn / (1000*60*60));
    const mm = Math.floor(msSinceAnn % (1000*60*60) / (1000*60));
    const ss = Math.floor(msSinceAnn % (1000*60) / 1000);
    togetherClock.textContent = `${fmtTwo(hh)}:${fmtTwo(mm)}:${fmtTwo(ss)}`;
    const totals = totalCounts(diff);
    togetherTotal.textContent = `Total days: ${totals.totalDays.toLocaleString()} • Total hours: ${totals.totalHours.toLocaleString()}`;
  }

  updateCount();
  setInterval(updateCount, 1000);
})();

/* ----- Particles (lightweight) ----- */
(function(){
  const canvas = document.getElementById('particleCanvas');
  const ctx = canvas.getContext('2d');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let particles = [];
  let width = 0;
  let height = 0;
  let animationFrame = null;
  function rand(a,b){ return Math.random()*(b-a)+a }
  function init(){
    const rect = document.querySelector('.card').getBoundingClientRect();
    const ratio = Math.min(window.devicePixelRatio || 1, 2);
    width = rect.width;
    height = rect.height;
    canvas.width = Math.round(width * ratio);
    canvas.height = Math.round(height * ratio);
    canvas.style.width = width + 'px';
    canvas.style.height = height + 'px';
    ctx.setTransform(ratio,0,0,ratio,0,0);
    particles = [];
    const count = reduceMotion ? 8 : Math.min(24,Math.max(12,Math.floor(width/72)));
    for(let i=0;i<count;i++){
      particles.push({
        x:rand(0,width),y:rand(0,height),size:rand(2.5,7),
        vx:rand(-0.08,0.08),vy:rand(-0.22,-0.07),
        alpha:rand(0.07,0.22),heart:Math.random()>.42,phase:rand(0,Math.PI*2)
      });
    }
  }
  function drawHeart(x,y,size,alpha){
    ctx.save();
    ctx.translate(x,y);
    ctx.scale(size/18,size/18);
    ctx.beginPath();
    ctx.moveTo(0,5);
    ctx.bezierCurveTo(-10,-1,-8,-9,-3,-9);
    ctx.bezierCurveTo(0,-9,2,-7,3,-5);
    ctx.bezierCurveTo(5,-8,8,-9,11,-7);
    ctx.bezierCurveTo(16,-3,12,3,3,9);
    ctx.closePath();
    ctx.fillStyle='rgba(255,145,197,'+alpha+')';
    ctx.fill();
    ctx.restore();
  }
  function render(){
    ctx.clearRect(0,0,width,height);
    for(const p of particles){
      if(!reduceMotion){p.x+=p.vx+Math.sin(p.phase)*.025;p.y+=p.vy;p.phase+=.012}
      if(p.y < -14){p.y=height+14;p.x=rand(0,width)}
      if(p.x < -14)p.x=width+14;
      if(p.x > width+14)p.x=-14;
      if(p.heart){
        drawHeart(p.x,p.y,p.size,p.alpha);
      }else{
        ctx.beginPath();
        ctx.fillStyle='rgba(255,255,255,'+p.alpha+')';
        ctx.arc(p.x,p.y,p.size*.22,0,Math.PI*2);
        ctx.fill();
      }
    }
    animationFrame=requestAnimationFrame(render);
  }
  window.addEventListener('resize',()=>{clearTimeout(window._pfd);window._pfd=setTimeout(init,120)});
  document.addEventListener('visibilitychange',()=>{
    if(document.hidden){
      cancelAnimationFrame(animationFrame);
    }else{
      cancelAnimationFrame(animationFrame);
      render();
    }
  });
  init();
  render();
})();

/* ----- Push subscription & registration ----- */
async function registerServiceWorker(){
  if (!('serviceWorker' in navigator)) throw new Error('Service workers not supported');
  return await navigator.serviceWorker.register('/service-worker.js');

}
async function askPermission(){ const p = await Notification.requestPermission(); return p === 'granted'; }
async function subscribeUserToPush(){
  const sw = await registerServiceWorker();
  return await sw.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: urlBase64ToUint8Array(PUBLIC_VAPID) });
}
function urlBase64ToUint8Array(base64String) {
  const padding = '='.repeat((4 - base64String.length % 4) % 4);
  const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
  const rawData = window.atob(base64);
  const outputArray = new Uint8Array(rawData.length);
  for (let i = 0; i < rawData.length; ++i) outputArray[i] = rawData.charCodeAt(i);
  return outputArray;
}
async function saveSubscription(role, subscription, secret){
  await fetch(SAVE_SUB_URL, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ role, subscription, secret }) });
}
async function registerRole(role){
  try{
    // prompt for the registration secret (must match server $REGISTRATION_SECRET)
    const userSecret = prompt('Enter the registration secret to register as ' + (role === 'sneho' ? HUSBAND : WIFE) + '.');
    if (!userSecret) { alert('Registration cancelled.'); return; }

    const granted = await askPermission();
    if (!granted) { alert('Please allow notifications to register.'); return; }
    const sub = await subscribeUserToPush();

    // Save subscription with secret (server will validate)
    await fetch(SAVE_SUB_URL, {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ role, subscription: sub, secret: userSecret })
    });

    updateStatus();
    alert('Registered as ' + (role === 'sneho' ? HUSBAND : WIFE));
  }catch(err){
    console.error(err);
    alert('Failed to register for push: ' + (err && err.message ? err.message : err));
  }
}
async function updateStatus(){
  try{
    const r = await fetch('subscription-status.php');
    if (r.ok){
      const j = await r.json();
      const parts = [];
      if (j.sneho) parts.push('Sneho');
      if (j.megh) parts.push('Megh');
      subSummary.textContent = parts.length ? parts.join(', ') : 'none';
      return;
    }
  }catch(e){}
  // fallback: try HEAD on files
  try {
    const check = await fetch('sub_megh.json', {method:'HEAD'});
    const check2 = await fetch('sub_sneho.json', {method:'HEAD'});
    const parts = [];
    if (check.ok) parts.push('Megh');
    if (check2.ok) parts.push('Sneho');
    subSummary.textContent = parts.length ? parts.join(', ') : 'none';
  } catch(e){}
}

/* ----- Kiss animation + toast ----- */
function showToast(){ toast.style.transition = 'none'; toast.style.opacity = '1'; toast.style.transform = 'translateX(-50%) translateY(0)'; setTimeout(()=>{ toast.style.transition = 'opacity .34s ease, transform .34s ease'; toast.style.opacity = '0'; toast.style.transform = 'translateX(-50%) translateY(14px)'; },900); }
function centerOf(el){ const r = el.getBoundingClientRect(); return { x:r.left + r.width/2, y: r.top + r.height/2, w: r.width, h: r.height }; }
function doKissEffectFrom(senderBtn){
  const from = centerOf(senderBtn);
  const to = centerOf(heartGroup);
  for (let i=0;i<6;i++){
    const el = document.createElement('div'); el.className='kiss-emoji'; el.innerHTML='💋';
    const sx = from.x + (Math.random()*from.w - from.w/2)*0.6; const sy = from.y + (Math.random()*from.h - from.h/2)*0.3;
    el.style.left = sx + 'px'; el.style.top = sy + 'px'; el.style.opacity='1'; document.body.appendChild(el);
    (function(node, sx, sy, idx){ setTimeout(()=>{ const dx = to.x - sx + (Math.random()*24-12); const dy = to.y - sy + (Math.random()*12-6); node.style.transition = 'transform 680ms cubic-bezier(.15,.9,.18,1), opacity 420ms linear'; node.style.transform = `translate(${dx}px, ${dy}px) scale(0.6)`; node.style.opacity='0'; setTimeout(()=>node.remove(),820); }, idx*70); })(el, sx, sy, i);
  }
  setTimeout(()=> spawnHeartSparks(centerOf(heartGroup)), 340);
}
function spawnHeartSparks(target){
  for (let i=0;i<10;i++){
    const dot = document.createElement('div'); dot.className='spark';
    dot.style.left = (target.x + (Math.random()*40-20)) + 'px'; dot.style.top = (target.y + (Math.random()*40-20)) + 'px';
    const colors = [getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '<?= htmlspecialchars($accent) ?>','#FFD6E9','#FF9ACD','#FFF2F7'];
    dot.style.background = colors[Math.floor(Math.random()*colors.length)]; dot.style.opacity='0'; dot.style.zIndex=10005; document.body.appendChild(dot);
    setTimeout(()=>{ dot.style.transition='transform 900ms cubic-bezier(.2,.9,.2,1), opacity 900ms'; const tx = (Math.random()*2-1)*90; const ty = - (Math.random()*130+20); const s = 0.8 + Math.random()*0.9; dot.style.transform = `translate(${tx}px, ${ty}px) scale(${s})`; dot.style.opacity='0'; setTimeout(()=>dot.remove(),920); }, i*28);
  }
}

/* ----- Button wiring ----- */
regSnehoBtn.addEventListener('click', ()=> registerRole('sneho'));
regMeghBtn.addEventListener('click', ()=> registerRole('megh'));

btnKissSneho.addEventListener('click', async ()=>{
  showToast();
  doKissEffectFrom(btnKissSneho);
  try { await fetch(PUSH_URL + '?target=sneho', { method:'POST' }); } catch(e){ console.error('Push request error', e); }
});
btnKissMegh.addEventListener('click', async ()=>{
  showToast();
  doKissEffectFrom(btnKissMegh);
  try { await fetch(PUSH_URL + '?target=megh', { method:'POST' }); } catch(e){ console.error('Push request error', e); }
});

/* On load - update subscription status */
updateStatus();
</script>
</body>
</html>
