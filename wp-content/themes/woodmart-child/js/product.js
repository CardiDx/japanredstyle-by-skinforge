'use strict';

/* ============================================================
   STICKY BAR — appears when #ppBuyBtn scrolls out of view
   ============================================================ */
(function initStickyBar() {
    const buyBtn    = document.getElementById('ppBuyBtn');
    const stickyBar = document.getElementById('ppSticky');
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
   PRODUCT PAGE WISHLIST
   Manages .pp-visual__wish and .pp-actions__wish:
   — reads/writes sf_wishlist localStorage (same key as store.js)
   — syncs header badge count
   — dispatches sf:wishlist:changed so wishlist page re-renders
   ============================================================ */
(function initPPWishlist() {
    const WISH_KEY = 'sf_wishlist';

    function loadWish() {
        try { return JSON.parse(localStorage.getItem(WISH_KEY)) || []; }
        catch (e) { return []; }
    }

    function saveWish(arr) {
        localStorage.setItem(WISH_KEY, JSON.stringify(arr));
        updateBadge(arr.length);
        document.dispatchEvent(new CustomEvent('sf:wishlist:changed'));
    }

    function updateBadge(n) {
        document.querySelectorAll(
            '.header__wish-badge, .header__wishlist-count, .wishlist-count, .wishlist-counter'
        ).forEach(el => {
            el.textContent = n > 0 ? n : '';
            el.style.display = n > 0 ? 'inline-flex' : 'none';
        });
    }

    function syncButtons() {
        const items = loadWish();
        document.querySelectorAll('.pp-visual__wish, .pp-actions__wish').forEach(btn => {
            const pid = parseInt(btn.dataset.productId, 10);
            if (!pid) return;
            const inList = items.some(i => (i.wcId || 0) === pid);
            btn.classList.toggle('active', inList);

            const txt = btn.querySelector('.pp-wish-text');
            if (txt) txt.textContent = inList ? 'Saved' : 'Wishlist';
        });
    }

    function getPageData() {
        const titleEl = document.querySelector('.pp-panel__title');
        const priceEl = document.querySelector('#ppPriceCurrent');
        const imgEl   = document.querySelector('.pp-visual__img');
        const name    = titleEl ? titleEl.textContent.trim() : '';
        const price   = priceEl ? priceEl.textContent.trim() : '$0';
        return {
            name,
            price,
            priceNum: parseFloat(price.replace(/[^0-9.]/g, '')) || 0,
            img:      imgEl ? imgEl.src : '',
            slug:     name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''),
        };
    }

    function handleClick(e) {
        e.preventDefault();
        e.stopPropagation();

        const pid = parseInt(this.dataset.productId, 10);
        if (!pid) return;

        const wasActive = this.classList.contains('active');
        let items       = loadWish();

        if (wasActive) {
            items = items.filter(i => (i.wcId || 0) !== pid);
        } else {
            const d = getPageData();
            if (!items.some(i => (i.wcId || 0) === pid)) {
                items.push({
                    id:       d.slug || String(pid),
                    wcId:     pid,
                    name:     d.name,
                    price:    d.price,
                    priceNum: d.priceNum,
                    oldPrice: null,
                    img:      d.img,
                    imgAlt:   d.name,
                    rarity:   'common',
                });
            }
        }

        saveWish(items);

        // Flip state on all product-page wish buttons simultaneously
        document.querySelectorAll('.pp-visual__wish, .pp-actions__wish').forEach(btn => {
            btn.classList.toggle('active', !wasActive);
            const txt = btn.querySelector('.pp-wish-text');
            if (txt) txt.textContent = !wasActive ? 'Saved' : 'Wishlist';
        });

        // Server-side sync (woodmart wishlist)
        const ajaxUrl = (window.sfAjax && sfAjax.ajaxUrl) || '/wp-admin/admin-ajax.php';
        const nonce   = (window.sfStore && sfStore.wishNonce) || '';
        const fd = new FormData();
        fd.append('action',      'woodmart_wishlist_action');
        fd.append('product_id',  pid);
        fd.append('action_type', wasActive ? 'remove' : 'add');
        fd.append('nonce',       nonce);
        fetch(ajaxUrl, { method: 'POST', body: fd }).catch(function () {});
    }

    document.addEventListener('DOMContentLoaded', function () {
        syncButtons();

        document.querySelectorAll('.pp-visual__wish, .pp-actions__wish').forEach(btn => {
            btn.addEventListener('click', handleClick);
        });
    });

    // Re-sync if another page part updates wishlist
    document.addEventListener('sf:wishlist:changed', syncButtons);
})();
