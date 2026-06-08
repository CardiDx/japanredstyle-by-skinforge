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
    const rClass  = [...card.classList].find(c => c.startsWith('card-bg--'));

    const name     = nameEl ? nameEl.textContent.trim() : 'Unknown Skin';
    const priceStr = newEl  ? newEl.textContent.trim()
                            : (oldEl ? oldEl.textContent.trim() : '$0');
    const priceNum = parseFloat(priceStr.replace(/[^0-9.]/g, '')) || 0;

    return {
      id:       makeId(name),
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
      return added;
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
    const n = Cart.count();
    document.querySelectorAll('.header__cart-badge').forEach(el => {
      el.textContent = n > 0 ? n : '';
    });
  }

  function updateWishBadge() {
    const n = Wishlist.getAll().length;
    document.querySelectorAll('.header__wish-badge').forEach(el => {
      el.textContent = n > 0 ? n : '';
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
    const container = document.querySelector('.wishlist-page__container');
    if (!container) return;

    const items   = Wishlist.getAll();
    const countEl = container.querySelector('.wishlist-page__count');
    const emptyEl = container.querySelector('.wishlist-empty');

    if (countEl) {
      countEl.textContent = items.length + ' item' + (items.length !== 1 ? 's' : '');
    }

    /* Remove old grid */
    let grid = container.querySelector('.wishlist-grid');
    if (grid) grid.remove();

    if (items.length === 0) {
      if (emptyEl) emptyEl.style.display = '';
      return;
    }

    if (emptyEl) emptyEl.style.display = 'none';

    grid = document.createElement('div');
    grid.className = 'wishlist-grid';

    grid.innerHTML = items.map(item => `
      <article class="product-card card-bg--${item.rarity}" data-sf-id="${item.id}">
        <button class="product-card__wish product-card__wish--filled"
                data-wish-remove="${item.id}"
                aria-label="Remove from wishlist">
          <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06
                     a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78
                     1.06-1.06a5.5 5.5 0 000-7.78z"/>
          </svg>
        </button>
        ${item.oldPrice ? `<span class="product-card__sale">-${Math.round((1 - item.priceNum / parseFloat(item.oldPrice.replace(/[^0-9.]/g, ''))) * 100)}%</span>` : ''}
        <button class="product-card__basket" type="button"
                data-cart-from-wish="${item.id}"
                aria-label="Add to cart">
          <img src="basket.svg" alt="" width="20" height="20" aria-hidden="true">
        </button>
        <div class="product-card__img-wrap">
          <img class="product-card__img" src="${item.img}" alt="${item.imgAlt}" loading="lazy">
        </div>
        <div class="product-card__body">
          <p class="product-card__name">${item.name}</p>
          <div class="product-card__prices">
            ${item.oldPrice ? `<span class="product-card__old">${item.oldPrice}</span>` : ''}
            <span class="product-card__new">${item.price}</span>
          </div>
        </div>
        <div class="product-card__hover-panel">
          <div class="product-card__micro">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            In your wishlist
          </div>
          <button class="product-card__buy-btn" type="button"
                  data-cart-from-wish="${item.id}">Buy Now — ${item.price}</button>
        </div>
      </article>
    `).join('');

    container.appendChild(grid);

    /* Remove from wishlist */
    grid.querySelectorAll('[data-wish-remove]').forEach(btn => {
      btn.addEventListener('click', e => {
        e.stopPropagation();
        Wishlist.remove(btn.dataset.wishRemove);
        syncWishButtons();
      });
    });

    /* Add to cart from wishlist grid */
    grid.querySelectorAll('[data-cart-from-wish]').forEach(btn => {
      btn.addEventListener('click', e => {
        e.stopPropagation();
        const item = Wishlist.getAll().find(i => i.id === btn.dataset.cartFromWish);
        if (item) {
          Cart.add(item);
          flashBtn(btn);
        }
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
