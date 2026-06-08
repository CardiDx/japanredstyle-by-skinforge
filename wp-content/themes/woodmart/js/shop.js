/**
 * SkinForge — shop.js
 * Handles: filters, price range, sorting, search suggestions, mobile sheet
 */

'use strict';

/* ── PRICE RANGE SLIDER ── */
(function initPriceRange() {
  const fill    = document.querySelector('.price-range__fill');
  const inpMin  = document.getElementById('priceMin');
  const inpMax  = document.getElementById('priceMax');
  const valMin  = document.getElementById('priceValMin');
  const valMax  = document.getElementById('priceValMax');
  if (!inpMin || !inpMax) return;

  const MIN = 0, MAX = 2000;

  function updateTrack() {
    const lo = parseInt(inpMin.value, 10);
    const hi = parseInt(inpMax.value, 10);
    const pLo = (lo - MIN) / (MAX - MIN) * 100;
    const pHi = (hi - MIN) / (MAX - MIN) * 100;
    if (fill) {
      fill.style.left  = pLo + '%';
      fill.style.width = (pHi - pLo) + '%';
    }
    if (valMin) valMin.textContent = '$' + lo.toLocaleString();
    if (valMax) valMax.textContent = '$' + hi.toLocaleString();
  }

  inpMin.addEventListener('input', () => {
    if (parseInt(inpMin.value) > parseInt(inpMax.value) - 20) {
      inpMin.value = parseInt(inpMax.value) - 20;
    }
    updateTrack();
    filterProducts();
  });

  inpMax.addEventListener('input', () => {
    if (parseInt(inpMax.value) < parseInt(inpMin.value) + 20) {
      inpMax.value = parseInt(inpMin.value) + 20;
    }
    updateTrack();
    filterProducts();
  });

  updateTrack();
})();


/* ── CATEGORY TABS ── */
(function initCatTabs() {
  const tabs = document.querySelectorAll('.shop-cat-tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('shop-cat-tab--active'));
      tab.classList.add('shop-cat-tab--active');
      filterProducts();
    });
  });
})();


/* ── QUICK FILTER CHIPS ── */
(function initQuickFilters() {
  const chips = document.querySelectorAll('.shop-chip[data-quick]');
  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      const wasActive = chip.classList.contains('shop-chip--active');
      chips.forEach(c => c.classList.remove('shop-chip--active'));
      if (!wasActive) chip.classList.add('shop-chip--active');
      filterProducts();
    });
  });
})();


/* ── FILTER CHECKBOXES ── */
(function initFilterChecks() {
  document.querySelectorAll('.filter-check input[type="checkbox"]').forEach(cb => {
    cb.addEventListener('change', filterProducts);
  });
})();


/* ── SORT ── */
(function initSort() {
  const sel = document.getElementById('shopSort');
  if (sel) sel.addEventListener('change', filterProducts);
})();


/* ── MAIN FILTER FUNCTION ── */
function filterProducts() {
  const grid = document.getElementById('shopGrid');
  if (!grid) return;

  const cards  = [...grid.querySelectorAll('.product-card[data-price]')];
  const empty  = document.getElementById('shopEmpty');
  const countEl = document.getElementById('shopCount');

  const activeCat      = document.querySelector('.shop-cat-tab--active')?.dataset.cat || 'all';
  const activeQuick    = document.querySelector('.shop-chip--active[data-quick]')?.dataset.quick;
  const activeRarities = [...document.querySelectorAll('.filter-check[data-rarity] input:checked')].map(i => i.value);
  const activeExts     = [...document.querySelectorAll('.filter-check[data-exterior] input:checked')].map(i => i.value);
  const priceMin       = parseInt(document.getElementById('priceMin')?.value || 0, 10);
  const priceMax       = parseInt(document.getElementById('priceMax')?.value || 2000, 10);
  const searchVal      = document.getElementById('shopSearchInput')?.value.trim().toLowerCase() || '';
  const sortVal        = document.getElementById('shopSort')?.value || 'popular';

  let visibleCount = 0;

  cards.forEach(card => {
    const rarity    = card.dataset.rarity    || '';
    const cat       = card.dataset.category  || 'all';
    const exterior  = card.dataset.exterior  || '';
    const price     = parseFloat(card.dataset.price) || 0;
    const name      = (card.dataset.name || '').toLowerCase();
    const trending  = card.dataset.trending === 'true';
    const sale      = card.dataset.sale === 'true';

    let show = true;

    if (activeCat !== 'all' && cat !== activeCat)         show = false;
    if (activeRarities.length && !activeRarities.includes(rarity)) show = false;
    if (activeExts.length && !activeExts.includes(exterior))       show = false;
    if (price < priceMin || price > priceMax)             show = false;
    if (searchVal && !name.includes(searchVal))           show = false;

    if (activeQuick) {
      if (activeQuick === 'trending'  && !trending)       show = false;
      if (activeQuick === 'sale'      && !sale)           show = false;
      if (activeQuick === 'under100'  && price >= 100)    show = false;
      if (activeQuick === 'rare'      && !['ancient', 'immortal', 'exceedingly', 'legendary'].includes(rarity)) show = false;
    }

    card.style.display = show ? '' : 'none';
    if (show) visibleCount++;
  });

  if (countEl) countEl.textContent = visibleCount + ' items';
  if (empty)   empty.classList.toggle('is-visible', visibleCount === 0);

  // Sort visible cards
  const visible = cards.filter(c => c.style.display !== 'none');

  visible.sort((a, b) => {
    const pa = parseFloat(a.dataset.price)    || 0;
    const pb = parseFloat(b.dataset.price)    || 0;
    const da = parseInt(a.dataset.discount)   || 0;
    const db = parseInt(b.dataset.discount)   || 0;
    const na = parseInt(a.dataset.isnew)      || 0;
    const nb = parseInt(b.dataset.isnew)      || 0;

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


/* ── RESET FILTERS ── */
function resetFilters() {
  document.querySelectorAll('.filter-check input[type="checkbox"]').forEach(cb => cb.checked = false);

  const pMin = document.getElementById('priceMin');
  const pMax = document.getElementById('priceMax');
  if (pMin) pMin.value = pMin.min;
  if (pMax) pMax.value = pMax.max;

  // Update price display
  const fill = document.querySelector('.price-range__fill');
  const vMin = document.getElementById('priceValMin');
  const vMax = document.getElementById('priceValMax');
  if (fill) { fill.style.left = '0%'; fill.style.width = '100%'; }
  if (vMin) vMin.textContent = '$0';
  if (vMax) vMax.textContent = '$2,000';

  document.querySelectorAll('.shop-cat-tab').forEach((t, i) => {
    t.classList.toggle('shop-cat-tab--active', i === 0);
  });

  document.querySelectorAll('.shop-chip--active').forEach(c => c.classList.remove('shop-chip--active'));

  const sortSel = document.getElementById('shopSort');
  if (sortSel) sortSel.value = 'popular';

  const searchInput = document.getElementById('shopSearchInput');
  if (searchInput) searchInput.value = '';

  filterProducts();
}

document.querySelectorAll('.filter-reset, .shop-empty__reset, .filter-sheet__reset-btn').forEach(btn => {
  btn.addEventListener('click', resetFilters);
});


/* ── SEARCH WITH SUGGESTIONS ── */
(function initSearch() {
  const input       = document.getElementById('shopSearchInput');
  const suggestions = document.getElementById('shopSuggestions');
  if (!input) return;

  const SKINS = [
    { name: 'AK-47 | Redline',         price: '$89',    rarity: 'rare' },
    { name: 'AK-47 | Gold Arabesque',   price: '$799',   rarity: 'immortal' },
    { name: 'AK-47 | Blue Laminate',    price: '$39',    rarity: 'common' },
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
    { name: 'UZI | Scaffold',           price: '$59',    rarity: 'rare' },
  ];

  const RARITY_COLORS = {
    rare:        '#4B69FF',
    ancient:     '#EB4B4B',
    legendary:   '#8847FF',
    common:      '#B0C3D9',
    uncommon:    '#5E98D9',
    exceedingly: '#D32CE6',
    immortal:    '#E4AE39',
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
        e.preventDefault(); // prevent blur firing first
        input.value = btn.dataset.name;
        suggestions.classList.remove('is-open');
        filterProducts();
      });
    });

    suggestions.classList.toggle('is-open', matches.length > 0);
  }

  input.addEventListener('input', () => {
    const val = input.value.trim().toLowerCase();
    if (val.length < 2) {
      suggestions?.classList.remove('is-open');
      filterProducts();
      return;
    }
    buildSuggestions(val);
    filterProducts();
  });

  input.addEventListener('blur',  () => { setTimeout(() => suggestions?.classList.remove('is-open'), 150); });
  input.addEventListener('focus', () => { if (input.value.trim().length >= 2) buildSuggestions(input.value.trim().toLowerCase()); });

  input.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      suggestions?.classList.remove('is-open');
      input.blur();
    }
    if (e.key === 'Enter') {
      suggestions?.classList.remove('is-open');
      filterProducts();
    }
  });
})();


/* ── MOBILE FILTER SHEET ── */
(function initFilterSheet() {
  const sheet    = document.getElementById('filterSheet');
  const toggle   = document.getElementById('shopFilterToggle');
  const backdrop = sheet?.querySelector('.filter-sheet__backdrop');
  const closeBtn = sheet?.querySelector('.filter-sheet__close');
  const applyBtn = sheet?.querySelector('.filter-sheet__apply');
  if (!sheet || !toggle) return;

  function openSheet() {
    sheet.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function closeSheet() {
    sheet.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  toggle.addEventListener('click', openSheet);
  backdrop?.addEventListener('click', closeSheet);
  closeBtn?.addEventListener('click',  closeSheet);
  applyBtn?.addEventListener('click', () => { filterProducts(); closeSheet(); });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && sheet.classList.contains('is-open')) closeSheet();
  });
})();


/* ── FILTER SECTION COLLAPSE ── */
(function initFilterCollapse() {
  document.querySelectorAll('.filter-section__title').forEach(title => {
    title.addEventListener('click', () => {
      title.closest('.filter-section')?.classList.toggle('is-collapsed');
    });
  });
})();


/* ── WISHLIST TOGGLE ── */
(function initWishlist() {
  document.querySelectorAll('.product-card__wish').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      btn.classList.toggle('active');
    });
  });
})();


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
    if (e.key === 'Escape' && mobileNav.classList.contains('header__mobile-nav--open')) {
      closeMenu();
      burger.focus();
    }
  });
})();


/* ── HEADER SEARCH ── */
(function initHeaderSearch() {
  const searchBtn   = document.getElementById('headerSearchBtn');
  const searchWrap  = document.getElementById('headerSearchWrap');
  const searchInput = document.getElementById('headerSearchInput');
  if (!searchBtn || !searchWrap) return;

  searchBtn.addEventListener('click', () => {
    const isOpen = searchWrap.classList.toggle('open');
    if (isOpen) searchInput?.focus();
    else if (searchInput) searchInput.value = '';
  });

  searchInput?.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      searchWrap.classList.remove('open');
      if (searchInput) searchInput.value = '';
      searchBtn.focus();
    }
  });
})();


/* ── SCROLL REVEAL ── */
(function initScrollReveal() {
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
    });
  }, { threshold: 0.1 });
  els.forEach(el => io.observe(el));
})();