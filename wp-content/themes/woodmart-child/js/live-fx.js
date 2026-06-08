/**
 * SkinForge — live-fx.js  v3
 * Removed: cursor glow (annoying), player levitate (removed per client)
 * Kept: hero orbs, canvas particles (optimised), trust stat counters
 */
'use strict';

/* ── 1. HERO ORBS ───────────────────────────────────────────── */
(function() {
  const heroBg = document.querySelector('.hero__bg');
  if (!heroBg) return;
  [1,2,3].forEach(n => {
    const orb = document.createElement('div');
    orb.className = `hero__orb hero__orb--${n}`;
    orb.setAttribute('aria-hidden','true');
    heroBg.appendChild(orb);
  });
})();

/* ── 2. HERO CANVAS PARTICLES (optimised) ───────────────────── */
(function() {
  const hero = document.querySelector('.hero');
  if (!hero) return;

  const canvas = document.createElement('canvas');
  canvas.className = 'hero__particles-canvas';
  canvas.setAttribute('aria-hidden','true');
  hero.insertBefore(canvas, hero.firstChild);

  const ctx = canvas.getContext('2d');
  let W=0, H=0;

  function resize() {
    W = canvas.width  = hero.offsetWidth;
    H = canvas.height = hero.offsetHeight;
  }
  resize();
  new ResizeObserver(resize).observe(hero);

  /* Fewer particles for performance */
  const COLS = ['#bef970','#4b69ff','#8847ff','#ffffff'];
  const pts  = Array.from({length:40},(_,i)=>({
    x: Math.random(), y: Math.random(),
    r: Math.random()*1.4+0.3,
    vx:(Math.random()-.5)*0.00014,
    vy:(Math.random()-.5)*0.00014,
    a: Math.random()*.45+.08,
    col:COLS[i%COLS.length],
    ph:Math.random()*Math.PI*2,
    sp:Math.random()*.02+.008,
  }));

  /* Shooting stars — throttled to 1 at a time */
  let star=null, lastStar=0;
  const STAR_GAP=4000;

  function spawnStar(now){
    star={x:Math.random()*.7+.05, y:Math.random()*.3,
      vx:(Math.random()>.5?1:-1)*(Math.random()*.003+.002),
      vy:Math.random()*.0013+.0006,
      len:Math.random()*.07+.04,
      born:now, life:Math.random()*600+500};
  }

  let raf, paused=false;

  function draw(now){
    if(paused){ raf=requestAnimationFrame(draw); return; }
    raf=requestAnimationFrame(draw);
    ctx.clearRect(0,0,W,H);

    /* Particles */
    pts.forEach(p=>{
      p.ph+=p.sp;
      ctx.globalAlpha=p.a*(0.45+0.55*Math.sin(p.ph));
      ctx.fillStyle=p.col;
      ctx.beginPath();
      ctx.arc(p.x*W,p.y*H,p.r,0,Math.PI*2);
      ctx.fill();
      p.x+=p.vx; p.y+=p.vy;
      if(p.x<0)p.x=1; if(p.x>1)p.x=0;
      if(p.y<0)p.y=1; if(p.y>1)p.y=0;
    });

    /* Shooting star */
    if(!star && now-lastStar>STAR_GAP){ spawnStar(now); lastStar=now; }
    if(star){
      const prog=(now-star.born)/star.life;
      if(prog>=1){ star=null; }
      else{
        const fade=prog<.2?prog/.2:prog>.75?(1-prog)/.25:1;
        const x1=star.x*W, y1=star.y*H;
        const x2=x1-star.vx*star.len*W*50;
        const y2=y1-star.vy*star.len*H*50;
        const g=ctx.createLinearGradient(x1,y1,x2,y2);
        g.addColorStop(0,`rgba(190,249,112,${fade*.85})`);
        g.addColorStop(1,'rgba(190,249,112,0)');
        ctx.globalAlpha=fade;
        ctx.strokeStyle=g;
        ctx.lineWidth=1.5;
        ctx.beginPath(); ctx.moveTo(x1,y1); ctx.lineTo(x2,y2); ctx.stroke();
        star.x+=star.vx; star.y+=star.vy;
      }
    }
    ctx.globalAlpha=1;
  }

  requestAnimationFrame(draw);
  document.addEventListener('visibilitychange',()=>{
    paused=document.hidden;
    if(!paused) requestAnimationFrame(draw);
  });
})();

/* ── 3. TRUST STAT COUNTERS ─────────────────────────────────── */
(function() {
  const trustContent = document.querySelector('.trust__content');
  if (!trustContent || trustContent.querySelector('.trust__stats-row')) return;

  const stats=[
    {value:48500,suffix:'+',label:'Skins Sold'},
    {value:99,suffix:'%',label:'Satisfied Players'},
    {value:3200,suffix:'+',label:'Active Deals'},
  ];

  const row=document.createElement('div');
  row.className='trust__stats-row';
  row.setAttribute('aria-label','Statistics');

  stats.forEach(s=>{
    const el=document.createElement('div');
    el.className='trust__stat';
    el.innerHTML=`<span class="trust__stat-value" data-target="${s.value}" data-suffix="${s.suffix}">0${s.suffix}</span><span class="trust__stat-label">${s.label}</span>`;
    row.appendChild(el);
  });

  const cta=trustContent.querySelector('.btn');
  cta ? trustContent.insertBefore(row,cta) : trustContent.appendChild(row);

  const DUR=1800;
  function countUp(el){
    const t=+el.dataset.target, sfx=el.dataset.suffix, t0=performance.now();
    (function step(now){
      const p=Math.min((now-t0)/DUR,1), e=1-Math.pow(1-p,3);
      el.textContent=Math.floor(e*t).toLocaleString()+sfx;
      if(p<1) requestAnimationFrame(step);
    })(t0);
  }

  new IntersectionObserver(entries=>{
    if(!entries[0].isIntersecting) return;
    row.querySelectorAll('.trust__stat-value').forEach((el,i)=>setTimeout(()=>countUp(el),i*220));
  },{threshold:.45}).observe(row);
})();