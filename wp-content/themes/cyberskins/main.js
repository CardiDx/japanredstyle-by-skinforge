document.addEventListener('DOMContentLoaded', () => {

/* ── NAV SCROLL ─────────────────────────────── */
window.addEventListener('scroll', () => {
  const nav = document.getElementById('main-nav');
  if (nav) nav.style.background =
    window.scrollY > 40 ? 'rgba(8,10,14,0.97)' : 'rgba(8,10,14,0.88)';
});

/* ── 3D TILT — CAT CARDS ─────────────────────── */
document.querySelectorAll('.cat-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    if (!r.width || !r.height) return;
    const cx = r.left + r.width / 2, cy = r.top + r.height / 2;
    const dx = (e.clientX - cx) / (r.width / 2);
    const dy = (e.clientY - cy) / (r.height / 2);
    card.style.transform = `translateY(-6px) rotateX(${dy * -8}deg) rotateY(${dx * 8}deg) scale(1.01)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transition = 'transform 0.55s cubic-bezier(0.23,1,0.32,1), border-color 0.3s, box-shadow 0.3s';
    card.style.transform = 'translateY(0) rotateX(0) rotateY(0) scale(1)';
    setTimeout(() => { card.style.transition = ''; }, 600);
  });
});

/* ── 3D TILT — HERO PROD CARDS ──────────────── */
document.querySelectorAll('.hero-prod-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    if (!r.width || !r.height) return;
    const dx = (e.clientX - r.left - r.width / 2) / (r.width / 2);
    const dy = (e.clientY - r.top - r.height / 2) / (r.height / 2);
    card.style.transform = `translateX(8px) rotateX(${dy * -4}deg) rotateY(${dx * 4}deg)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transition = 'transform 0.5s cubic-bezier(0.23,1,0.32,1), box-shadow 0.3s';
    card.style.transform = 'translateX(0) rotateX(0) rotateY(0)';
    setTimeout(() => { card.style.transition = ''; }, 550);
  });
});

/* ── SPARK PARTICLES ─────────────────────────── */
const sk = document.createElement('style');
sk.textContent = `@keyframes sparkFly {
  0%  { opacity:0; transform:translate(0,0) scale(0) }
  15% { opacity:1; transform:translate(calc(var(--tx)*0.3),calc(var(--ty)*0.3)) scale(1) }
  70% { opacity:0.4; transform:translate(var(--tx),var(--ty)) scale(0.5) }
  100%{ opacity:0; transform:translate(calc(var(--tx)*1.4),calc(var(--ty)*1.6)) scale(0) }
}`;
document.head.appendChild(sk);

function createSparks(layer, colors = ['#F5222D', '#FF6B00', '#F5B942', '#fff']) {
  if (!layer) return;
  for (let i = 0; i < 16; i++) {
    const s = document.createElement('div');
    s.className = 'spark';
    const x = 20 + Math.random() * 260;
    const y = 20 + Math.random() * 380;
    const c = colors[Math.floor(Math.random() * colors.length)];
    const delay = Math.random() * 5;
    const dur = 2.5 + Math.random() * 3;
    const tx = (Math.random() - 0.5) * 80;
    const ty = -(30 + Math.random() * 100);
    s.style.cssText = `left:${x}px;top:${y}px;background:${c};box-shadow:0 0 4px ${c};
      animation:sparkFly ${dur}s ${delay}s ease-in-out infinite;--tx:${tx}px;--ty:${ty}px;`;
    layer.appendChild(s);
  }
}
createSparks(document.getElementById('sparks-layer'));

/* ── CLICK BURST ─────────────────────────────── */
function burst(x, y, color = '#F5222D') {
  for (let i = 0; i < 10; i++) {
    const p = document.createElement('div');
    const ang = Math.random() * Math.PI * 2;
    const spd = 40 + Math.random() * 80;
    const size = 2 + Math.random() * 4;
    p.style.cssText = `position:fixed;left:${x}px;top:${y}px;width:${size}px;height:${size}px;
      border-radius:50%;background:${color};z-index:99990;transform:translate(-50%,-50%);`;
    document.body.appendChild(p);
    p.animate([
      { transform: 'translate(-50%,-50%) translate(0,0)', opacity: 1 },
      { transform: `translate(calc(-50% + ${Math.cos(ang) * spd}px), calc(-50% + ${Math.sin(ang) * spd}px))`, opacity: 0 }
    ], { duration: 500 + Math.random() * 300, easing: 'cubic-bezier(0,0.9,0.57,1)', fill: 'forwards' })
      .onfinish = () => p.remove();
  }
}
document.addEventListener('click', e => {
  const el = e.target;
  let col = '#F5222D';
  if (el.closest('.c-gloves'))  col = '#F5B942';
  if (el.closest('.c-sniper'))  col = '#3B82F6';
  if (el.closest('.c-mg'))      col = '#14B8A6';
  if (el.closest('.c-pistols')) col = '#7C3AED';
  burst(e.clientX, e.clientY, col);
});

/* ── COUNTER ANIMATION ───────────────────────── */
function animCounter(el) {
  const target = parseFloat(el.dataset.target);
  const suffix = el.dataset.suffix || '';
  const isFloat = !!el.dataset.float;
  let start = null;
  const dur = 1800;
  function step(ts) {
    if (!start) start = ts;
    const p = Math.min((ts - start) / dur, 1);
    const ease = 1 - Math.pow(1 - p, 4);
    const val = target * ease;
    el.textContent = isFloat ? val.toFixed(1) + suffix : Math.floor(val / 1000) + 'K+';
    if (p < 1) requestAnimationFrame(step);
    else el.textContent = isFloat ? target.toFixed(1) + suffix : Math.floor(target / 1000) + 'K+';
  }
  requestAnimationFrame(step);
}
const statsObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting && e.target.dataset.target) {
      animCounter(e.target);
      statsObs.unobserve(e.target);
    }
  });
}, { threshold: 0.5 });
document.querySelectorAll('[data-target]').forEach(el => statsObs.observe(el));

/* ── CAT CARDS SCROLL REVEAL ─────────────────── */
const revealDelays = [0.08, 0.14, 0.2, 0.26, 0.32, 0.38, 0.44];
const catCards = document.querySelectorAll('.cat-card');
const cardObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      const i = Array.from(catCards).indexOf(e.target);
      e.target.style.animationDelay = (revealDelays[i] || 0) + 's';
      e.target.classList.add('visible');
      cardObs.unobserve(e.target);
    }
  });
}, { threshold: 0.08 });
catCards.forEach(c => cardObs.observe(c));

/* ── PARALLAX HERO ORBS ──────────────────────── */
const heroSection = document.getElementById('hero');
if (heroSection) {
  heroSection.addEventListener('mousemove', e => {
    const px = (e.clientX / window.innerWidth - 0.5) * 2;
    const py = (e.clientY / window.innerHeight - 0.5) * 2;
    document.querySelectorAll('.orb').forEach((o, i) => {
      const f = (i + 1) * 10;
      o.style.transform = `translate(${px * f}px,${py * f}px) scale(${1 + Math.abs(px) * 0.05})`;
    });
  });
}

/* ── HOW IT WORKS — staggered reveal ────────── */
const hiwGrid = document.querySelector('.hiw-grid');
if (hiwGrid) {
  const hiwObs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.hiw-step').forEach((s, i) => {
          setTimeout(() => s.classList.add('visible'), i * 160);
        });
        hiwObs.unobserve(e.target);
      }
    });
  }, { threshold: 0.2 });
  hiwObs.observe(hiwGrid);
}

/* ── FAV TOGGLE ──────────────────────────────── */
document.querySelectorAll('.prod-fav, .hd-fav').forEach(btn => {
  btn.addEventListener('click', e => {
    e.stopPropagation();
    btn.classList.toggle('active');
    const path = btn.querySelector('path');
    if (path) {
      path.setAttribute('fill', btn.classList.contains('active') ? 'currentColor' : 'none');
    }
  });
});

}); // end DOMContentLoaded
