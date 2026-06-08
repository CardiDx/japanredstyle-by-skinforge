/**
 * SkinForge — store.js
 * Cart and Wishlist backed by localStorage.
 * Renders items in the basket popup and wishlist page.
 * No dependencies — load after popups.js.
 */
(function () {
  'use strict';

  const CART_KEY = 'sf_cart';
  const WISH_KEY = 'sf_wishlist';

  /* ── LocalStorage helpers ────────────────────────────────── */
  function load(key) {
    try { return JSON.parse(localStorage.getItem(key)) || []; }
    catch { return []; }
  }
  function save(key, data) {
    localStorage.setItem(key, JSON.stringify(data));
  }

  /* ── ID generation ──────────────────────────────────────── */
  function makeId(name) {
    return name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  }

  /* ── Extract product data from a .product-card element ───── */
  function extractProduct(card) {
    const nameEl  = card.querySelector('.product-card__name');
    const newEl   = card.querySelector('.product-card__new');
    const oldEl   = card.querySelector('.product-card__old');
    const imgEl   = card.querySelector('.product-card__img');
    const wishBtn = card.querySelector('.product-card__wish[data-product-id]');
    const rClass  = [...card.classList].find(c => c.startsWith('card-bg--'));

    const name     = nameEl ? nameEl.textContent.trim() : 'Unknown Skin';
    const priceStr = newEl  ? newEl.textContent.trim()
                            : (oldEl ? oldEl.textContent.trim() : '$0');
    const priceNum = parseFloat(priceStr.replace(/[^0-9.]/g, '')) || 0;

    return {
      id:       makeId(name),
      wcId:     wishBtn ? parseInt(wishBtn.dataset.productId, 10) : null,
      name,
      price:    priceStr,
      priceNum,
      oldPrice: (oldEl && newEl) ? oldEl.textContent.trim() : null,
      img:      imgEl ? imgEl.src : '',
      imgAlt:   imgEl ? (imgEl.alt || name) : name,
      rarity:   rClass ? rClass.replace('card-bg--', '') : 'common',
    };
  }

  /* ============================================================
     CART
     ============================================================ */
  const Cart = {
    getAll()  { return load(CART_KEY); },
    count()   { return this.getAll().reduce((s, i) => s + (i.qty || 1), 0); },
    total()   { return this.getAll().reduce((s, i) => s + i.priceNum * (i.qty || 1), 0); },

    add(product) {
      const items    = this.getAll();
      const existing = items.find(i => i.id === product.id);
      if (existing) {
        existing.qty = (existing.qty || 1) + 1;
      } else {
        items.push({ ...product, qty: 1 });
      }
      save(CART_KEY, items);
      this._notify();
    },

    remove(id) {
      save(CART_KEY, this.getAll().filter(i => i.id !== id));
      this._notify();
    },

    setQty(id, qty) {
      if (qty < 1) { this.remove(id); return; }
      const items = this.getAll();
      const item  = items.find(i => i.id === id);
      if (item) { item.qty = qty; save(CART_KEY, items); this._notify(); }
    },

    _notify() {
      updateCartBadge();
      renderCartPopup();
    },
  };

  /* ============================================================
     WISHLIST
     ============================================================ */
  const Wishlist = {
    getAll() { return load(WISH_KEY); },
    has(id)  { return this.getAll().some(i => i.id === id); },

    add(product) {
      if (!this.has(product.id)) {
        const items = this.getAll();
        items.push(product);
        save(WISH_KEY, items);
        this._notify();
      }
    },

    remove(id) {
      save(WISH_KEY, this.getAll().filter(i => i.id !== id));
      this._notify();
    },

    toggle(product) {
      const added = !this.has(product.id);
      added ? this.add(product) : this.remove(product.id);
      this._syncServer(product.wcId, added);
      return added;
    },

    _syncServer(wcId, isAdding) {
      if (!wcId || !window.sfStore) return;
      const body = new FormData();
      body.append('action', 'woodmart_wishlist_action');
      body.append('product_id', wcId);
      body.append('action_type', isAdding ? 'add' : 'remove');
      body.append('nonce', sfStore.wishNonce);
      fetch(sfStore.ajaxUrl, { method: 'POST', body }).catch(() => {});
    },

    _notify() {
      updateWishBadge();
      renderWishlistPage();
    },
  };

  /* ============================================================
     BADGE UPDATES
     ============================================================ */
  function updateCartBadge() {
    // No-op: the header cart badge (.header__cart-badge) reflects the
    // WooCommerce SERVER cart — it is server-rendered in header.php and kept
    // in sync by the theme (csSetBadge / cart fragments). This localStorage
    // Cart is a separate client-side store; writing its (often empty) count
    // here used to wipe the real server count on page load.
  }

  function updateWishBadge() {
    const n = Wishlist.getAll().length;
    document.querySelectorAll(
      '.header__wish-badge, .header__wishlist-count, .wishlist-count, .wishlist-counter'
    ).forEach(el => {
      el.textContent = n > 0 ? n : '';
      el.style.display = n > 0 ? 'inline-flex' : 'none';
    });
  }

  /* Inject wish badge span into every wishlist icon button */
  function injectWishBadges() {
    document.querySelectorAll('.header__icon-btn--wishlist').forEach(btn => {
      if (!btn.querySelector('.header__wish-badge')) {
        const span = document.createElement('span');
        span.className = 'header__wish-badge';
        btn.appendChild(span);
      }
    });
  }

  /* ============================================================
     CART POPUP RENDER
     ============================================================ */
  const TRASH_SVG = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
    stroke-linecap="round" stroke-linejoin="round" width="16" height="16" aria-hidden="true">
    <polyline points="3 6 5 6 21 6"/>
    <path d="M19 6l-1 14H6L5 6"/>
    <path d="M10 11v6M14 11v6"/>
    <path d="M9 6V4h6v2"/>
  </svg>`;

  function renderCartPopup() {
    const itemsEl  = document.getElementById('basketItems');
    const emptyEl  = document.getElementById('basketEmpty');
    const footerEl = document.getElementById('basketFooter');
    const countEl  = document.getElementById('basketCount');
    const totalEl  = document.getElementById('basketTotal');
    if (!itemsEl) return;

    const items = Cart.getAll();
    const count = Cart.count();
    const total = Cart.total();

    if (countEl) countEl.textContent = count > 0 ? count : '';
    if (totalEl) {
      totalEl.textContent = '$' + (Number.isInteger(total) ? total : total.toFixed(2));
    }

    /* Show/hide sections */
    emptyEl.style.display  = items.length ? 'none' : '';
    footerEl.classList.toggle('is-visible', items.length > 0);

    /* Render items */
    itemsEl.innerHTML = items.map(item => `
      <div class="basket-item" data-id="${item.id}">
        <div class="basket-item__img-wrap">
          <img class="basket-item__img" src="${item.img}" alt="${item.imgAlt}" loading="lazy">
        </div>
        <div class="basket-item__info">
          <p class="basket-item__name">${item.name}</p>
          <p class="basket-item__price">${item.price}</p>
        </div>
        <div class="basket-item__side">
          <button class="basket-item__remove" data-id="${item.id}" aria-label="Remove ${item.name}">
            ${TRASH_SVG}
          </button>
          <div class="basket-item__qty">
            <button class="basket-item__qty-btn" data-action="dec" data-id="${item.id}" aria-label="Decrease">−</button>
            <span class="basket-item__qty-num">${item.qty || 1}</span>
            <button class="basket-item__qty-btn" data-action="inc" data-id="${item.id}" aria-label="Increase">+</button>
          </div>
        </div>
      </div>
    `).join('');

    /* Wire quantity buttons */
    itemsEl.querySelectorAll('.basket-item__qty-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const item = Cart.getAll().find(i => i.id === btn.dataset.id);
        if (!item) return;
        Cart.setQty(btn.dataset.id, (item.qty || 1) + (btn.dataset.action === 'inc' ? 1 : -1));
      });
    });

    /* Wire remove buttons */
    itemsEl.querySelectorAll('.basket-item__remove').forEach(btn => {
      btn.addEventListener('click', () => Cart.remove(btn.dataset.id));
    });
  }

  /* ============================================================
     WISHLIST PAGE RENDER
     ============================================================ */
  function renderWishlistPage() {
    let container = document.querySelector('.wishlist-page__container');

    // Auto-inject if we're on the wishlist page but container missing
    if (!container && (window.location.pathname.includes('wishlist') || document.title.toLowerCase().includes('wishlist'))) {
      const main = document.querySelector('main, .elementor, #content, .site-content, body');
      if (main) {
        const wrapper = document.createElement('div');
        wrapper.className = 'wishlist-page wishlist-page--injected';
        wrapper.innerHTML = `
          <section class="wishlist-hero" aria-label="Wishlist">
            <div class="container wishlist-hero__inner">
              <h1 class="wishlist-hero__heading">Your <em>Wishlist</em></h1>
              <p class="wishlist-hero__text">Save your favorite CS2 skins and return to them when you are ready to buy.</p>
            </div>
          </section>
          <div class="container">
            <div class="wishlist-page__container">
              <div class="wishlist-page__bar">
                <span class="wishlist-page__count"></span>
              </div>
              <div class="wishlist-empty">
                <div class="wishlist-empty__visual" aria-hidden="true">
                  <svg class="wishlist-empty__icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <h2 class="wishlist-empty__title">Your wishlist is empty</h2>
                <p class="wishlist-empty__text">Browse CS2 skins and save your favorite items here.</p>
                <a href="/shop/" class="btn-cs wishlist-empty__btn">Browse skins</a>
              </div>
            </div>
          </div>`;
        main.appendChild(wrapper);
        container = wrapper.querySelector('.wishlist-page__container');
      }
    }

    if (!container) return;

    const items   = Wishlist.getAll();
    const countEl = container.querySelector('.wishlist-page__count');
    const emptyEl = container.querySelector('.wishlist-empty');
    const barEl   = container.querySelector('.wishlist-page__bar');

    if (countEl) {
      countEl.textContent = items.length + ' item' + (items.length !== 1 ? 's' : '');
    }

    /* Remove old grid */
    let grid = container.querySelector('.wishlist-grid');
    if (grid) grid.remove();

    if (items.length === 0) {
      if (emptyEl) emptyEl.style.display = '';
      if (barEl)   barEl.style.display = 'none'; /* no count bar on empty state */
      return;
    }

    if (emptyEl) emptyEl.style.display = 'none';
    if (barEl)   barEl.style.display = '';

    grid = document.createElement('div');
    grid.className = 'wishlist-grid';

    /* Tidy a stored price string. Older entries (added from a shop card whose
       price came from WooCommerce get_price_html() for a sale item) saved the
       screen-reader accessibility text, e.g.
       "100,00 Br Original price was: 100,00 Br. 50,00 Br Current price is: 50,00 Br."
       Show just the current price. */
    const tidyPrice = (p) => {
      if (!p) return p;
      const m = String(p).match(/Current price is:\s*([^.]+)/i);
      if (m) return m[1].trim();
      return String(p)
        .replace(/Original price was:.*?Current price is:\s*/i, '')
        .replace(/(Original price was:|Current price is:)/gi, '')
        .replace(/\s+/g, ' ').trim();
    };

    /* Front-page card style (.prod-card). Remove + add-to-cart reuse the
       site-wide delegated handlers, so the markup matches the shop/front page
       and stays in sync with the single sf_wishlist source:
         .prod-fav[data-product-id]    → window.toggleWishlist removes by wcId
                                          and re-fires this render via the
                                          sf:wishlist:changed event.
         .btn-prod-buy[data-product-id] → cewAddToCart (add + open cart popup).
       (A name-slug fallback below covers any legacy item missing a wcId.) */
    grid.innerHTML = items.map(item => `
      <div class="prod-card wl-card ${item.rarity || ''}" data-sf-id="${item.id}">
        <div class="prod-img">
          <div class="prod-img-bg"></div>
          <div class="prod-hex-glow"></div>
          <div class="prod-hex"></div>
          <img class="prod-weapon-icon" src="${item.img}" alt="${item.imgAlt || item.name}" loading="lazy">
          <div class="prod-logo-mark"><svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><polygon points="4,0 8,4 4,8 0,4"/></svg></div>
          <button class="prod-fav active" type="button" data-product-id="${item.wcId || ''}" aria-label="Remove from wishlist">
            <svg width="14" height="13" viewBox="0 0 14 13" fill="currentColor"><path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg>
          </button>
        </div>
        <div class="prod-body">
          <div class="prod-skin-name">${item.name}</div>
          <div class="prod-price-row">
            <span class="prod-price">${tidyPrice(item.price)}</span>
            <a href="#" class="btn-prod-buy" data-product-id="${item.wcId || ''}">Buy</a>
          </div>
        </div>
      </div>
    `).join('');

    container.appendChild(grid);

    /* Safety net: remove for any legacy item that has no wcId (the global
       .prod-fav handler can only remove by product id). Items WITH a wcId are
       left to that handler, so this never double-fires. */
    grid.querySelectorAll('.prod-fav').forEach(btn => {
      if (btn.getAttribute('data-product-id')) return;
      btn.addEventListener('click', e => {
        e.preventDefault();
        e.stopPropagation();
        const card = btn.closest('.wl-card');
        if (card && card.dataset.sfId) Wishlist.remove(card.dataset.sfId);
      });
    });
  }

  /* ============================================================
     CARD BUTTON WIRING (delegated, all pages)
     ============================================================ */
  function initCardButtons() {
    document.addEventListener('click', e => {

      /* ── Add to cart ─── */
      const cartBtn = e.target.closest('.product-card__basket, .product-card__buy-btn');
      if (cartBtn && !cartBtn.dataset.cartFromWish) {
        const card = cartBtn.closest('.product-card');
        if (!card) return;
        Cart.add(extractProduct(card));
        flashBtn(cartBtn);

        /* Open basket drawer */
        const popup = document.getElementById('basketPopup');
        if (popup && !popup.classList.contains('is-open')) {
          popup.classList.add('is-open');
          popup.setAttribute('aria-hidden', 'false');
          document.body.style.overflow = 'hidden';
          const closeBtn = document.getElementById('basketClose');
          if (closeBtn) closeBtn.focus();
        }
        return;
      }

      /* ── Wishlist toggle ─── */
      const wishBtn = e.target.closest('.product-card__wish');
      if (wishBtn && !wishBtn.dataset.wishRemove) {
        e.stopPropagation();
        const card = wishBtn.closest('.product-card');
        if (!card) return;
        const product = extractProduct(card);
        const added   = Wishlist.toggle(product);
        wishBtn.classList.toggle('active', added);
        if (added) {
          wishBtn.classList.add('wish-pop');
          setTimeout(() => wishBtn.classList.remove('wish-pop'), 400);
        }
      }
    });
  }

  /* Sync wish-button active states on page load */
  function syncWishButtons() {
    document.querySelectorAll('.product-card__wish:not([data-wish-remove])').forEach(btn => {
      const card = btn.closest('.product-card');
      if (!card) return;
      const id = makeId(card.querySelector('.product-card__name')?.textContent.trim() || '');
      btn.classList.toggle('active', Wishlist.has(id));
    });
  }

  /* Brief "added" flash on a button */
  function flashBtn(btn) {
    btn.classList.add('sf-added');
    setTimeout(() => btn.classList.remove('sf-added'), 700);
  }

  /* ============================================================
     PUBLIC API (used by popups.js)
     ============================================================ */
  window.SFStore = { renderCart: renderCartPopup };

  /* ============================================================
     INIT
     ============================================================ */
  /* Re-render when toggleWishlist (functions.php) writes to localStorage */
  document.addEventListener('sf:wishlist:changed', () => {
    updateWishBadge();
    syncWishButtons();
    renderWishlistPage();
  });

  document.addEventListener('DOMContentLoaded', () => {
    injectWishBadges();
    updateCartBadge();
    updateWishBadge();
    syncWishButtons();
    renderWishlistPage();
    initCardButtons();

    /* Render cart when basket popup opens */
    const basketPopup = document.getElementById('basketPopup');
    if (basketPopup) {
      new MutationObserver(mutations => {
        mutations.forEach(m => {
          if (m.type === 'attributes' && basketPopup.classList.contains('is-open')) {
            renderCartPopup();
          }
        });
      }).observe(basketPopup, { attributes: true, attributeFilter: ['class'] });
    }
  });

})();