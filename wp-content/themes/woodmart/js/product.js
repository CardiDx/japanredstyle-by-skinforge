/**
 * SkinForge — product.js
 * Handles condition selector, float bar, sticky bar,
 * FOMO counter, and cart/wishlist wiring for the product page.
 * Depends on store.js (SFStore, Cart, Wishlist exposed via store.js).
 */
(function () {
  'use strict';

  /* ── Product data ─────────────────────────────────────── */
  const PRODUCT_ID  = 'karambit-fade';
  const PRODUCT_IMG = 'Karambit-fade.png';
  const PRODUCT_NAME = 'Karambit | Fade';
  const RARITY      = 'exceedingly';

  const CONDITIONS = {
    fn: { label: 'Factory New',    priceNew: 559, priceOld: 799,  disc: '-30%', float: 0.0201, floatPct: 2   },
    mw: { label: 'Minimal Wear',   priceNew: 489, priceOld: 699,  disc: '-30%', float: 0.0892, floatPct: 9   },
    ft: { label: 'Field-Tested',   priceNew: 279, priceOld: 399,  disc: '-30%', float: 0.2134, floatPct: 21  },
    ww: { label: 'Well-Worn',      priceNew: 219, priceOld: null, disc: null,   float: 0.3918, floatPct: 39  },
    bs: { label: 'Battle-Scarred', priceNew: 149, priceOld: null, disc: null,   float: 0.6248, floatPct: 62  },
  };

  let activeCond = 'fn';

  /* ── DOM refs ────────────────────────────────────────── */
  const condBtns     = document.querySelectorAll('.prod-cond__btn');
  const priceOldEl   = document.getElementById('priceOld');
  const priceBadgeEl = document.getElementById('priceBadge');
  const priceCurrentEl = document.getElementById('priceCurrent');
  const ctaPriceEl   = document.getElementById('ctaPrice');
  const floatValEl   = document.getElementById('floatVal');
  const floatMarker  = document.getElementById('floatMarker');
  const floatDisplay = document.getElementById('floatDisplay');
  const condDisplay  = document.getElementById('condDisplay');
  const stickyOldEl  = document.getElementById('stickyOld');
  const stickyPriceEl  = document.getElementById('stickyPrice');
  const stickyCtaPriceEl = document.getElementById('stickyCtaPrice');
  const buyBtn       = document.getElementById('productBuyBtn');
  const stickyBuyBtn = document.getElementById('stickyBuyBtn');
  const wishBtnVisual = document.getElementById('productWishBtn');
  const wishBtnText  = document.getElementById('productWishText');
  const wishTextEl   = document.getElementById('wishText');
  const stickyBar    = document.getElementById('prodSticky');
  const fomoCountEl  = document.getElementById('fomoCount');


  /* ============================================================
     CONDITION SELECTOR
     ============================================================ */
  function applyCondition(key) {
    const cond = CONDITIONS[key];
    activeCond = key;

    /* Update prices */
    const newStr = '$' + cond.priceNew;
    const oldStr = cond.priceOld ? '$' + cond.priceOld : '';

    if (priceOldEl)    { priceOldEl.textContent    = oldStr; priceOldEl.style.display = oldStr ? '' : 'none'; }
    if (priceBadgeEl)  { priceBadgeEl.textContent  = cond.disc || ''; priceBadgeEl.style.display = cond.disc ? '' : 'none'; }
    if (priceCurrentEl){ priceCurrentEl.textContent = newStr; }
    if (ctaPriceEl)    { ctaPriceEl.textContent     = newStr; }

    /* Update sticky */
    if (stickyOldEl)     { stickyOldEl.textContent     = oldStr; stickyOldEl.style.display = oldStr ? '' : 'none'; }
    if (stickyPriceEl)   { stickyPriceEl.textContent   = newStr; }
    if (stickyCtaPriceEl){ stickyCtaPriceEl.textContent = newStr; }

    /* Update float bar */
    if (floatValEl)    { floatValEl.textContent    = cond.float.toFixed(4); }
    if (floatMarker)   { floatMarker.style.left    = cond.floatPct + '%'; }
    if (floatDisplay)  { floatDisplay.textContent  = cond.float.toFixed(4); }
    if (condDisplay)   { condDisplay.textContent   = cond.label; }

    /* Active tab */
    condBtns.forEach(btn => {
      btn.classList.toggle('prod-cond__btn--active', btn.dataset.cond === key);
    });

    /* Brief price animation */
    if (priceCurrentEl) {
      priceCurrentEl.classList.add('price-flash');
      setTimeout(() => priceCurrentEl.classList.remove('price-flash'), 350);
    }
  }

  condBtns.forEach(btn => {
    btn.addEventListener('click', () => applyCondition(btn.dataset.cond));
  });


  /* ============================================================
     CART — Buy Now buttons
     ============================================================ */
  function buildProductItem() {
    const cond = CONDITIONS[activeCond];
    return {
      id:       PRODUCT_ID + '-' + activeCond,
      name:     PRODUCT_NAME + ' (' + cond.label + ')',
      price:    '$' + cond.priceNew,
      priceNum: cond.priceNew,
      oldPrice: cond.priceOld ? '$' + cond.priceOld : null,
      img:      PRODUCT_IMG,
      imgAlt:   PRODUCT_NAME,
      rarity:   RARITY,
    };
  }

  function handleBuy(e) {
    if (typeof SFStore === 'undefined') return;

    /* SFStore exposes renderCart; Cart is accessed via the IIFE.
       We recreate the add logic: load, push, save. */
    const item = buildProductItem();
    const CART_KEY = 'sf_cart';

    function load(k) { try { return JSON.parse(localStorage.getItem(k)) || []; } catch { return []; } }

    const items    = load(CART_KEY);
    const existing = items.find(i => i.id === item.id);
    if (existing) { existing.qty = (existing.qty || 1) + 1; }
    else          { items.push({ ...item, qty: 1 }); }
    localStorage.setItem(CART_KEY, JSON.stringify(items));

    /* Update badge */
    const count = items.reduce((s, i) => s + (i.qty || 1), 0);
    document.querySelectorAll('.header__cart-badge').forEach(el => {
      el.textContent = count > 0 ? count : '';
    });

    /* Re-render popup if it's open */
    if (typeof SFStore !== 'undefined') SFStore.renderCart();

    /* Open basket */
    const popup   = document.getElementById('basketPopup');
    const closeBtn = document.getElementById('basketClose');
    if (popup && !popup.classList.contains('is-open')) {
      popup.classList.add('is-open');
      popup.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (closeBtn) setTimeout(() => closeBtn.focus(), 50);
    }

    /* Flash button */
    const btn = e.currentTarget;
    btn.classList.add('prod-cta--added');
    setTimeout(() => btn.classList.remove('prod-cta--added'), 700);
  }

  if (buyBtn)       buyBtn.addEventListener('click', handleBuy);
  if (stickyBuyBtn) stickyBuyBtn.addEventListener('click', handleBuy);


  /* ============================================================
     WISHLIST — heart buttons
     ============================================================ */
  const WISH_KEY = 'sf_wishlist';

  function loadWish() { try { return JSON.parse(localStorage.getItem(WISH_KEY)) || []; } catch { return []; } }
  function saveWish(d) { localStorage.setItem(WISH_KEY, JSON.stringify(d)); }

  function isWishlisted() {
    return loadWish().some(i => i.id === PRODUCT_ID);
  }

  function syncWishUI(wishlisted) {
    [wishBtnVisual, wishBtnText].forEach(btn => {
      if (!btn) return;
      btn.classList.toggle('active', wishlisted);
      btn.setAttribute('aria-pressed', String(wishlisted));
    });
    if (wishTextEl) wishTextEl.textContent = wishlisted ? 'Saved to Wishlist' : 'Add to Wishlist';

    /* Update wish badge count */
    const n = loadWish().length;
    document.querySelectorAll('.header__wish-badge').forEach(el => {
      el.textContent = n > 0 ? n : '';
    });
  }

  function toggleWishlist() {
    const items = loadWish();
    const idx   = items.findIndex(i => i.id === PRODUCT_ID);
    if (idx >= 0) {
      items.splice(idx, 1);
    } else {
      const cond = CONDITIONS[activeCond];
      items.push({
        id:       PRODUCT_ID,
        name:     PRODUCT_NAME,
        price:    '$' + cond.priceNew,
        priceNum: cond.priceNew,
        oldPrice: cond.priceOld ? '$' + cond.priceOld : null,
        img:      PRODUCT_IMG,
        imgAlt:   PRODUCT_NAME,
        rarity:   RARITY,
      });
    }
    saveWish(items);
    syncWishUI(items.some(i => i.id === PRODUCT_ID));

    /* Trigger wishlist page re-render if SFStore is loaded */
    if (typeof SFStore !== 'undefined' && typeof SFStore.renderWishlist === 'function') {
      SFStore.renderWishlist();
    }
  }

  if (wishBtnVisual) wishBtnVisual.addEventListener('click', toggleWishlist);
  if (wishBtnText)   wishBtnText.addEventListener('click', toggleWishlist);


  /* ============================================================
     STICKY BAR — IntersectionObserver on CTA
     ============================================================ */
  (function initStickyBar() {
    if (!buyBtn || !stickyBar) return;

    const observer = new IntersectionObserver(
      entries => {
        const visible = entries[0].isIntersecting;
        stickyBar.classList.toggle('is-visible', !visible);
        stickyBar.setAttribute('aria-hidden', String(visible));
      },
      { threshold: 0.1 }
    );
    observer.observe(buyBtn);
  })();


  /* ============================================================
     FOMO COUNTER — subtle live animation
     ============================================================ */
  (function initFomo() {
    if (!fomoCountEl) return;

    let count = 24;

    /* Randomly drift count every 5–15s */
    function tick() {
      const delta = Math.random() < 0.5 ? 1 : -1;
      count = Math.max(8, Math.min(38, count + delta));
      fomoCountEl.textContent = count;
      setTimeout(tick, 5000 + Math.random() * 10000);
    }

    setTimeout(tick, 7000);
  })();


  /* ============================================================
     INIT
     ============================================================ */
  document.addEventListener('DOMContentLoaded', () => {
    applyCondition('fn');
    syncWishUI(isWishlisted());
  });

})();
