/**
 * Cyberskins — shop.js
 * Handles: filterbar chips, price dropdown, search, sort, mobile sheet
 */

'use strict';


/* ── PRICE RANGE (desktop panel) ── */
(function initPriceRange() {
  const fill   = document.getElementById('priceRangeFill');
  const inpMin = document.getElementById('priceMin');
  const inpMax = document.getElementById('priceMax');
  const valMin = document.getElementById('priceValMin');
  const valMax = document.getElementById('priceValMax');
  if (!inpMin || !inpMax) return;

  const MIN = 0, MAX = 2000;

  function updateTrack() {
    const lo = parseInt(inpMin.value, 10);
    const hi = parseInt(inpMax.value, 10);
    const pLo = (lo - MIN) / (MAX - MIN) * 100;
    const pHi = (hi - MIN) / (MAX - MIN) * 100;
    if (fill) { fill.style.left = pLo + '%'; fill.style.width = (pHi - pLo) + '%'; }
    if (valMin) valMin.textContent = '$' + lo.toLocaleString();
    if (valMax) valMax.textContent = '$' + hi.toLocaleString();
    // Update price button label
    const lbl = document.getElementById('sfbPriceLabel');
    const btn = document.getElementById('sfbPriceBtn');
    if (lbl) lbl.textContent = (lo === 0 && hi === 2000) ? 'Any' : `$${lo}–$${hi}`;
    if (btn) btn.classList.toggle('has-value', !(lo === 0 && hi === 2000));
  }

  inpMin.addEventListener('input', () => {
    if (parseInt(inpMin.value) > parseInt(inpMax.value) - 20) inpMin.value = parseInt(inpMax.value) - 20;
    updateTrack();
    filterProducts();
  });

  inpMax.addEventListener('input', () => {
    if (parseInt(inpMax.value) < parseInt(inpMin.value) + 20) inpMax.value = parseInt(inpMin.value) + 20;
    updateTrack();
    filterProducts();
  });

  updateTrack();
})();


/* ── PRICE RANGE (mobile sheet) ── */
(function initMobilePriceRange() {
  const fill   = document.getElementById('priceRangeFillMob');
  const inpMin = document.getElementById('priceMinMob');
  const inpMax = document.getElementById('priceMaxMob');
  const valMin = document.getElementById('priceValMinMob');
  const valMax = document.getElementById('priceValMaxMob');
  if (!inpMin || !inpMax) return;

  const MIN = 0, MAX = 2000;

  function updateTrack() {
    const lo = parseInt(inpMin.value, 10);
    const hi = parseInt(inpMax.value, 10);
    const pLo = (lo - MIN) / (MAX - MIN) * 100;
    const pHi = (hi - MIN) / (MAX - MIN) * 100;
    if (fill) { fill.style.left = pLo + '%'; fill.style.width = (pHi - pLo) + '%'; }
    if (valMin) valMin.textContent = '$' + lo.toLocaleString();
    if (valMax) valMax.textContent = '$' + hi.toLocaleString();
  }

  inpMin.addEventListener('input', () => {
    if (parseInt(inpMin.value) > parseInt(inpMax.value) - 20) inpMin.value = parseInt(inpMax.value) - 20;
    updateTrack();
    filterProducts();
  });

  inpMax.addEventListener('input', () => {
    if (parseInt(inpMax.value) < parseInt(inpMin.value) + 20) inpMax.value = parseInt(inpMin.value) + 20;
    updateTrack();
    filterProducts();
  });

  updateTrack();
})();


/* ── FILTERBAR CHIPS (rarity + exterior) ── */
(function initChips() {
  // Rarity
  document.querySelectorAll('.sfb-chip[data-rarity]').forEach(chip => {
    chip.addEventListener('click', () => {
      chip.classList.toggle('is-active');
      filterProducts();
    });
  });

  // Exterior
  document.querySelectorAll('.sfb-chip[data-exterior]').forEach(chip => {
    chip.addEventListener('click', () => {
      chip.classList.toggle('is-active');
      filterProducts();
    });
  });
})();


/* ── PRICE DROPDOWN TOGGLE ── */
(function initPriceDropdown() {
  const btn   = document.getElementById('sfbPriceBtn');
  const panel = document.getElementById('sfbPricePanel');
  if (!btn || !panel) return;

  btn.addEventListener('click', e => {
    e.stopPropagation();
    const open = panel.classList.toggle('is-open');
    btn.classList.toggle('is-open', open);
  });

  document.addEventListener('click', e => {
    if (!btn.contains(e.target) && !panel.contains(e.target)) {
      panel.classList.remove('is-open');
      btn.classList.remove('is-open');
    }
  });
})();


/* ── MOBILE FILTER SHEET CHECKBOXES ── */
(function initFilterChecks() {
  document.querySelectorAll('.filter-check input[type="checkbox"]').forEach(cb => {
    cb.addEventListener('change', filterProducts);
  });
})();


/* ── WC SORT (custom select, if present) ── */
(function initSort() {
  const sel = document.getElementById('shopSort');
  if (sel) sel.addEventListener('change', filterProducts);
})();


/* ══════════════════════════════════════════════
   MAIN FILTER FUNCTION
   Reads: desktop chips, mobile sheet checkboxes, price, search
   ══════════════════════════════════════════════ */
function filterProducts() {
  const grid = document.getElementById('shopGrid');
  if (!grid) return;

  const cards   = [...grid.querySelectorAll('.prod-card[data-price]')];
  const empty   = document.getElementById('shopEmpty');
  const countEl = document.getElementById('shopCount');

  // Active rarity: desktop chips OR mobile checkboxes
  const activeRarities = [
    ...[...document.querySelectorAll('.sfb-chip.is-active[data-rarity]')].map(c => c.dataset.rarity),
    ...[...document.querySelectorAll('.filter-check[data-rarity] input:checked')].map(i => i.value),
  ];

  // Active exterior: desktop chips OR mobile checkboxes
  const activeExts = [
    ...[...document.querySelectorAll('.sfb-chip.is-active[data-exterior]')].map(c => c.dataset.exterior),
    ...[...document.querySelectorAll('.filter-check[data-exterior] input:checked')].map(i => i.value),
  ];

  const priceMin  = parseInt(document.getElementById('priceMin')?.value || 0, 10);
  const priceMax  = parseInt(document.getElementById('priceMax')?.value || 2000, 10);
  const searchVal = (document.getElementById('shopSearchInput')?.value || '').trim().toLowerCase();
  const sortVal   = document.getElementById('shopSort')?.value || '';

  let visibleCount = 0;

  cards.forEach(card => {
    const rarity   = card.dataset.rarity   || '';
    const exterior = card.dataset.exterior || '';
    const price    = parseFloat(card.dataset.price) || 0;
    const name     = (card.dataset.name || '').toLowerCase();

    let show = true;

    if (activeRarities.length && !activeRarities.includes(rarity)) show = false;
    if (activeExts.length    && !activeExts.includes(exterior))     show = false;
    if (price < priceMin || price > priceMax)                       show = false;
    if (searchVal && !name.includes(searchVal))                     show = false;

    card.style.display = show ? '' : 'none';
    if (show) visibleCount++;
  });

  if (countEl) countEl.textContent = visibleCount + ' items';
  if (empty)   empty.classList.toggle('is-visible', visibleCount === 0);

  // Sort visible cards
  if (sortVal) {
    const visible = cards.filter(c => c.style.display !== 'none');
    visible.sort((a, b) => {
      const pa = parseFloat(a.dataset.price)  || 0;
      const pb = parseFloat(b.dataset.price)  || 0;
      const da = parseInt(a.dataset.discount) || 0;
      const db = parseInt(b.dataset.discount) || 0;
      const na = parseInt(a.dataset.isnew)    || 0;
      const nb = parseInt(b.dataset.isnew)    || 0;
      switch (sortVal) {
        case 'price-asc':  return pa - pb;
        case 'price-desc': return pb - pa;
        case 'discount':   return db - da;
        case 'new':        return nb - na;
        default:           return 0;
      }
    });
    visible.forEach(c => grid.appendChild(c));
  }
}


/* ── RESET FILTERS ── */
function resetFilters() {
  // Desktop chips
  document.querySelectorAll('.sfb-chip.is-active').forEach(c => c.classList.remove('is-active'));

  // Mobile sheet checkboxes
  document.querySelectorAll('.filter-check input[type="checkbox"]').forEach(cb => cb.checked = false);

  // Price
  const pMin = document.getElementById('priceMin');
  const pMax = document.getElementById('priceMax');
  if (pMin) pMin.value = pMin.min;
  if (pMax) pMax.value = pMax.max;

  // Update price track + label
  const fill = document.getElementById('priceRangeFill');
  const vMin = document.getElementById('priceValMin');
  const vMax = document.getElementById('priceValMax');
  const lbl  = document.getElementById('sfbPriceLabel');
  const btn  = document.getElementById('sfbPriceBtn');
  if (fill) { fill.style.left = '0%'; fill.style.width = '100%'; }
  if (vMin) vMin.textContent = '$0';
  if (vMax) vMax.textContent = '$2,000';
  if (lbl)  lbl.textContent  = 'Any';
  if (btn)  btn.classList.remove('has-value');

  // Search
  const si = document.getElementById('shopSearchInput');
  if (si) si.value = '';

  filterProducts();
}

// Link-based resets: navigate to clear URL (server-side reset)
// Button-based resets: JS-only reset
document.querySelectorAll('.shop-empty__reset').forEach(btn => {
  btn.addEventListener('click', e => { e.preventDefault(); resetFilters(); });
});


/* ── SEARCH WITH SUGGESTIONS ── */
(function initSearch() {
  const input       = document.getElementById('shopSearchInput');
  const suggestions = document.getElementById('shopSuggestions');
  if (!input) return;

  const SKINS = [
    { name: 'AK-47 | Redline',         price: '$89',    rarity: 'rare' },
    { name: 'AK-47 | Gold Arabesque',   price: '$799',   rarity: 'immortal' },
    { name: 'AK-47 | Fire Serpent',     price: '$899',   rarity: 'ancient' },
    { name: 'M4A4 | Howl',             price: '$1,249', rarity: 'ancient' },
    { name: 'M4A1-S | Hot Rod',         price: '$199',   rarity: 'rare' },
    { name: 'M4A1-S | Atomic Alloy',    price: '$189',   rarity: 'legendary' },
    { name: 'AWP | Dragon Lore',        price: '$3,499', rarity: 'immortal' },
    { name: 'Glock-18 | Fade',          price: '$289',   rarity: 'legendary' },
    { name: 'Glock-18 | Graffiti',      price: '$29',    rarity: 'common' },
    { name: 'Desert Eagle | Blaze',     price: '$399',   rarity: 'exceedingly' },
    { name: 'Karambit | Fade',          price: '$1,899', rarity: 'immortal' },
    { name: 'USP-S | Kill Confirmed',   price: '$149',   rarity: 'uncommon' },
    { name: 'P90 | Asiimov',            price: '$79',    rarity: 'uncommon' },
  ];

  const RARITY_COLORS = {
    rare: '#4B69FF', ancient: '#EB4B4B', legendary: '#8847FF',
    common: '#B0C3D9', uncommon: '#5E98D9', exceedingly: '#D32CE6', immortal: '#E4AE39',
  };

  function buildSuggestions(val) {
    if (!suggestions) return;
    const matches = SKINS.filter(s => s.name.toLowerCase().includes(val)).slice(0, 5);
    suggestions.innerHTML = matches.map(s => `
      <button class="shop-search__suggestion" type="button" data-name="${s.name}">
        <span class="shop-search__suggestion-dot" style="background:${RARITY_COLORS[s.rarity] || '#fff'}"></span>
        <span class="shop-search__suggestion-name">${s.name}</span>
        <span class="shop-search__suggestion-price">${s.price}</span>
      </button>
    `).join('');
    suggestions.querySelectorAll('.shop-search__suggestion').forEach(btn => {
      btn.addEventListener('mousedown', e => {
        e.preventDefault();
        input.value = btn.dataset.name;
        suggestions.classList.remove('is-open');
        filterProducts();
      });
    });
    suggestions.classList.toggle('is-open', matches.length > 0);
  }

  input.addEventListener('input', () => {
    const val = input.value.trim().toLowerCase();
    if (val.length < 2) { suggestions?.classList.remove('is-open'); filterProducts(); return; }
    buildSuggestions(val);
    filterProducts();
  });

  input.addEventListener('blur',  () => setTimeout(() => suggestions?.classList.remove('is-open'), 150));
  input.addEventListener('focus', () => { if (input.value.trim().length >= 2) buildSuggestions(input.value.trim().toLowerCase()); });
  input.addEventListener('keydown', e => {
    if (e.key === 'Escape') { suggestions?.classList.remove('is-open'); input.blur(); }
    if (e.key === 'Enter')  { suggestions?.classList.remove('is-open'); filterProducts(); }
  });
})();


/* ── MOBILE FILTER SHEET ── */
(function initFilterSheet() {
  const sheet    = document.getElementById('filterSheet');
  const toggle   = document.getElementById('shopFilterToggle');
  const backdrop = sheet?.querySelector('.filter-sheet__backdrop');
  const closeBtn = sheet?.querySelector('.filter-sheet__close');
  if (!sheet || !toggle) return;

  function openSheet()  { sheet.classList.add('is-open');    document.body.style.overflow = 'hidden'; }
  function closeSheet() { sheet.classList.remove('is-open'); document.body.style.overflow = ''; }

  toggle.addEventListener('click', openSheet);
  backdrop?.addEventListener('click', closeSheet);
  closeBtn?.addEventListener('click', closeSheet);

  // Auto-close sheet when a filter checkbox changes
  sheet.querySelectorAll('.filter-check input[type="checkbox"]').forEach(cb => {
    cb.addEventListener('change', closeSheet);
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && sheet.classList.contains('is-open')) closeSheet();
  });
})();


/* ── FILTER SECTION COLLAPSE (mobile sheet) ── */
(function initFilterCollapse() {
  document.querySelectorAll('.filter-section__title').forEach(title => {
    title.addEventListener('click', () => title.closest('.filter-section')?.classList.toggle('is-collapsed'));
  });
})();


/* ── WISHLIST TOGGLE ──
   Handled by the single delegated handler in functions.php
   (cs_wishlist_buttons → window.toggleWishlist, source of truth: sf_wishlist).
   The old visual-only listener here called e.stopPropagation(), which blocked
   that delegated handler and stopped the counter from updating. Removed on
   purpose; do not re-add a local .prod-fav handler. */


/* ── HEADER SCROLL ── */
(function initHeaderScroll() {
  const header = document.getElementById('header');
  if (!header) return;
  const onScroll = () => header.classList.toggle('header--scrolled', window.scrollY > 40);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();


/* ── MOBILE MENU ── */
(function initMobileMenu() {
  const burger    = document.getElementById('burgerBtn');
  const mobileNav = document.getElementById('mobileNav');
  if (!burger || !mobileNav) return;

  function closeMenu() {
    burger.classList.remove('header__burger--open');
    burger.setAttribute('aria-expanded', 'false');
    mobileNav.classList.remove('header__mobile-nav--open');
    mobileNav.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  burger.addEventListener('click', () => {
    const isOpen = mobileNav.classList.contains('header__mobile-nav--open');
    if (isOpen) {
      closeMenu();
    } else {
      burger.classList.add('header__burger--open');
      burger.setAttribute('aria-expanded', 'true');
      mobileNav.classList.add('header__mobile-nav--open');
      mobileNav.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
  });

  mobileNav.querySelectorAll('[data-nav]').forEach(link => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && mobileNav.classList.contains('header__mobile-nav--open')) { closeMenu(); burger.focus(); }
  });
})();


/* HEADER SEARCH — handled by the search overlay in layout.js (initSearchOverlay). */


/* ── SCROLL REVEAL ── */
(function initScrollReveal() {
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); } });
  }, { threshold: 0.1 });
  els.forEach(el => io.observe(el));
})();
