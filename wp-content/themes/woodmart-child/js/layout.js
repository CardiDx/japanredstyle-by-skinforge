/**
 * layout.js — Header & Footer JS enhancements
 * Loaded globally on all pages.
 * Covers: search overlay (command palette / full-screen), active nav by URL.
 */

'use strict';

/* ── SEARCH OVERLAY — command palette (desktop) / full-screen (mobile) ──
   Opens from the header search button (and the mobile menu search trigger).
   Live product results via the existing sf_product_search AJAX endpoint;
   Enter / Submit / "View all" fall back to the native WooCommerce product
   search redirect (?s=…&post_type=product) so search always works. */
(function initSearchOverlay() {
    const overlay = document.getElementById('searchOverlay');
    if (!overlay) return;

    const form     = document.getElementById('searchOverlayForm');
    const input    = document.getElementById('searchOverlayInput');
    const results  = document.getElementById('searchOverlayResults');
    const status    = document.getElementById('searchOverlayStatus');
    const foot      = document.getElementById('searchOverlayFoot');
    const viewAll   = document.getElementById('searchOverlayViewAll');
    const triggers  = [
        document.getElementById('headerSearchBtn'),
        document.getElementById('mobileSearchTrigger')
    ].filter(Boolean);
    const closers   = overlay.querySelectorAll('[data-search-close]');

    const cfg = window.sfSearch || {};
    const MIN_CHARS = 2;
    const DEBOUNCE  = 280;

    let lastFocus = null;
    let timer = null;
    let reqId = 0;

    function fullSearchUrl(q) {
        return window.location.origin + '/?s=' + encodeURIComponent(q) + '&post_type=product';
    }

    function setStatus(html) { if (status) status.innerHTML = html; }

    function open() {
        if (!overlay.hidden) return;
        lastFocus = document.activeElement;
        overlay.hidden = false;
        // force reflow so the transition runs
        void overlay.offsetWidth;
        overlay.classList.add('is-open');
        document.body.classList.add('search-ov-lock');
        triggers.forEach(t => t.setAttribute('aria-expanded', 'true'));

        // close the mobile nav if it happens to be open (it sets its own
        // inline body overflow lock — clear it so our class lock is authoritative)
        const mobileNav = document.getElementById('mobileNav');
        if (mobileNav) {
            mobileNav.classList.remove('header__mobile-nav--open');
            mobileNav.setAttribute('aria-hidden', 'true');
        }
        const burger = document.getElementById('burgerBtn');
        if (burger) {
            burger.classList.remove('header__burger--open');
            burger.setAttribute('aria-expanded', 'false');
        }
        document.body.style.overflow = '';

        setTimeout(() => input && input.focus(), 60);
    }

    function close() {
        if (overlay.hidden) return;
        overlay.classList.remove('is-open');
        document.body.classList.remove('search-ov-lock');
        triggers.forEach(t => t.setAttribute('aria-expanded', 'false'));
        const done = () => {
            overlay.hidden = true;
            overlay.removeEventListener('transitionend', done);
        };
        overlay.addEventListener('transitionend', done);
        // safety fallback if transitionend doesn't fire
        setTimeout(() => { if (overlay.classList.contains('is-open') === false) overlay.hidden = true; }, 320);

        if (input) input.value = '';
        if (results) results.innerHTML = '';
        if (foot) foot.hidden = true;
        setStatus('<span class="search-ov__hint">Type at least ' + MIN_CHARS + ' characters to search the skin catalog.</span>');

        if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
    }

    function renderResults(q, data) {
        const html  = (data && data.html) || '';
        const total = (data && typeof data.total !== 'undefined') ? data.total : 0;

        if (!html) {
            results.innerHTML = '';
            foot.hidden = true;
            setStatus('<span class="search-ov__empty"><strong>No skins found</strong> for “' + escapeHtml(q) +
                      '”. Try a different name or <a href="' + escapeAttr(cfg.shopUrl || '/shop/') + '">browse the shop</a>.</span>');
            return;
        }
        results.innerHTML = html;
        setStatus('<span class="search-ov__count">' + total + ' result' + (total === 1 ? '' : 's') +
                  ' for “' + escapeHtml(q) + '”</span>');
        if (viewAll) viewAll.href = fullSearchUrl(q);
        foot.hidden = false;
    }

    function runSearch(q) {
        if (!cfg.ajaxUrl) { // no AJAX config → rely on native submit only
            setStatus('<span class="search-ov__hint">Press Enter to search.</span>');
            return;
        }
        const myReq = ++reqId;
        results.classList.add('is-loading');
        setStatus('<span class="search-ov__loading"><span class="search-ov__spinner"></span>Searching…</span>');

        const body = new URLSearchParams({
            action: 'sf_product_search',
            nonce: cfg.nonce || '',
            query: q,
            sort: 'popular',
            page: '1',
            per_page: '8'
        });

        fetch(cfg.ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString(),
            credentials: 'same-origin'
        })
        .then(r => r.json())
        .then(res => {
            if (myReq !== reqId) return; // a newer request superseded this one
            results.classList.remove('is-loading');
            if (res && res.success) {
                renderResults(q, res.data);
            } else {
                setStatus('<span class="search-ov__empty">Search is unavailable right now. Press Enter for full results.</span>');
            }
        })
        .catch(() => {
            if (myReq !== reqId) return;
            results.classList.remove('is-loading');
            setStatus('<span class="search-ov__empty">Search is unavailable right now. Press Enter for full results.</span>');
        });
    }

    function onInput() {
        const q = input.value.trim();
        if (timer) clearTimeout(timer);
        if (q.length < MIN_CHARS) {
            reqId++; // cancel any in-flight render
            results.innerHTML = '';
            results.classList.remove('is-loading');
            foot.hidden = true;
            setStatus('<span class="search-ov__hint">Type at least ' + MIN_CHARS + ' characters to search the skin catalog.</span>');
            return;
        }
        timer = setTimeout(() => runSearch(q), DEBOUNCE);
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, c => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));
    }
    function escapeAttr(s) { return escapeHtml(s); }

    // ── wire up ──
    triggers.forEach(t => t.addEventListener('click', e => { e.preventDefault(); open(); }));
    closers.forEach(c => c.addEventListener('click', e => { e.preventDefault(); close(); }));

    if (input) input.addEventListener('input', onInput);

    // Submit / Enter → native WooCommerce product search (empty → shop)
    if (form) {
        form.addEventListener('submit', e => {
            const q = input.value.trim();
            if (!q) {
                e.preventDefault();
                window.location.href = cfg.shopUrl || '/shop/';
            }
            // else: let the form submit natively (?s=…&post_type=product)
        });
    }

    if (viewAll) {
        viewAll.addEventListener('click', e => {
            const q = input.value.trim();
            if (!q) { e.preventDefault(); window.location.href = cfg.shopUrl || '/shop/'; }
            // else native link nav to fullSearchUrl
        });
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !overlay.hidden) { e.preventDefault(); close(); }
    });
})();


/* ── ACTIVE NAV LINK — detect by current page URL ── */
(function initActiveNavByUrl() {
    var navLinks = document.querySelectorAll('.header__nav-link');
    if (!navLinks.length) return;

    var currentPath = window.location.pathname;

    navLinks.forEach(function(link) {
        var href = link.getAttribute('href') || '';
        var linkPath;
        try {
            linkPath = new URL(href, window.location.origin).pathname;
        } catch(e) {
            return;
        }

        var isActive = false;

        // Exact match (e.g., home '/')
        if (linkPath === currentPath) {
            isActive = true;
        }

        // Prefix match for non-root paths (e.g., /shop/ matches /shop/product-name/)
        if (!isActive && linkPath !== '/' && currentPath.startsWith(linkPath)) {
            isActive = true;
        }

        if (isActive) {
            link.classList.add('header__nav-link--active');
        }
    });
})();
