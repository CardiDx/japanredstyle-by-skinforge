/**
 * SkinForge — discount.js
 * Handles: filter chips, sort, card countdowns, flash deals countdown + auto-refresh
 * Vanilla ES2020+. No libraries.
 */

'use strict';

/* ============================================================
   FILTER CHIPS
   ============================================================ */
(function initFilters() {
  const chips = document.querySelectorAll('.disc-chip[data-filter]');
  const grid  = document.getElementById('discGrid');
  const count = document.getElementById('discCount');
  if (!grid) return;

  function applyFilter(filter) {
    const cards = grid.querySelectorAll('.disc-product-card');
    let visible = 0;

    cards.forEach(card => {
      const discount = parseInt(card.dataset.discount, 10);
      const price    = parseFloat(card.dataset.price);
      let show = false;

      switch (filter) {
        case 'all':      show = true;            break;
        case '10':       show = discount === 10; break;
        case '20':       show = discount === 20; break;
        case '30':       show = discount >= 30;  break;
        case 'under100': show = price < 100;     break;
        default:         show = true;
      }

      card.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (count) count.textContent = `${visible} deal${visible !== 1 ? 's' : ''}`;
  }

  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      chips.forEach(c => c.classList.remove('disc-chip--active'));
      chip.classList.add('disc-chip--active');
      applyFilter(chip.dataset.filter);
      const sortEl = document.getElementById('discSort');
      if (sortEl) sortCards(sortEl.value);
    });
  });

  // Init count
  const all = grid.querySelectorAll('.disc-product-card');
  if (count) count.textContent = `${all.length} deals`;
})();


/* ============================================================
   SORT
   ============================================================ */
function sortCards(value) {
  const grid = document.getElementById('discGrid');
  if (!grid) return;

  const cards = [...grid.querySelectorAll('.disc-product-card')];

  cards.sort((a, b) => {
    const dA   = parseInt(a.dataset.discount, 10);
    const dB   = parseInt(b.dataset.discount, 10);
    const pA   = parseFloat(a.dataset.price);
    const pB   = parseFloat(b.dataset.price);
    const popA = parseInt(a.dataset.popular, 10);
    const popB = parseInt(b.dataset.popular, 10);

    switch (value) {
      case 'discount':   return dB - dA;
      case 'popular':    return popB - popA;
      case 'price-asc':  return pA - pB;
      case 'price-desc': return pB - pA;
      default:           return dB - dA;
    }
  });

  cards.forEach(card => grid.appendChild(card));
}

(function initSort() {
  const sortEl = document.getElementById('discSort');
  if (!sortEl) return;
  sortEl.addEventListener('change', () => sortCards(sortEl.value));
  sortCards(sortEl.value);
})();


/* ============================================================
   CARD COUNTDOWNS  — <time data-countdown="seconds">
   ============================================================ */
(function initCardCountdowns() {
  const timers = document.querySelectorAll('time[data-countdown]');

  timers.forEach(el => {
    let secs = parseInt(el.dataset.countdown, 10);

    function fmt(s) {
      const h   = Math.floor(s / 3600);
      const m   = Math.floor((s % 3600) / 60);
      const sec = s % 60;
      return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;
    }

    el.textContent = fmt(secs);

    const iv = setInterval(() => {
      secs--;
      if (secs <= 0) {
        clearInterval(iv);
        el.textContent = 'Expired';
        return;
      }
      el.textContent = fmt(secs);
    }, 1000);
  });
})();


/* ============================================================
   FLASH DEALS COUNTDOWN + AUTO-REFRESH
   ============================================================ */
(function initFlashCountdown() {
  const hEl = document.getElementById('flashH');
  const mEl = document.getElementById('flashM');
  const sEl = document.getElementById('flashS');
  if (!hEl || !mEl || !sEl) return;

  const DURATION = 47 * 60 + 30; // seconds
  let remaining  = DURATION;

  function pad(n) { return String(n).padStart(2, '0'); }

  function tick() {
    if (remaining <= 0) {
      remaining = DURATION;
      flashRefresh();
      return;
    }

    const h = Math.floor(remaining / 3600);
    const m = Math.floor((remaining % 3600) / 60);
    const s = remaining % 60;

    hEl.textContent = pad(h);
    mEl.textContent = pad(m);
    sEl.textContent = pad(s);

    remaining--;
  }

  function flashRefresh() {
    const grid = document.getElementById('flashGrid');
    if (!grid) return;
    grid.style.opacity = '0';
    setTimeout(() => { grid.style.opacity = '1'; }, 500);
  }

  tick();
  setInterval(tick, 1000);
})();
