/**
 * discount.js — Discount page interactions
 * - Quick filter chips (client-side DOM filtering)
 * - Featured promo wishlist button
 */
'use strict';

/* ============================================================
   QUICK FILTER CHIPS
   Reads data-discount / data-price from each .product-card
   ============================================================ */
(function initFilters() {
    const chips = document.querySelectorAll('.dsc-chip[data-filter]');
    const grid  = document.getElementById('dscGrid');
    const count = document.getElementById('dscCount');
    if (!grid || !chips.length) return;

    function applyFilter(filter) {
        const cards = grid.querySelectorAll('.prod-card');
        let visible = 0;

        cards.forEach(card => {
            const discount = parseInt(card.dataset.discount || '0', 10);
            const price    = parseFloat(card.dataset.price   || '0');
            let show = false;

            switch (filter) {
                case 'all':      show = true;                            break;
                case '10':       show = discount >= 8  && discount < 16; break;
                case '20':       show = discount >= 16 && discount < 27; break;
                case '30':       show = discount >= 27;                   break;
                case 'under100': show = price < 100;                     break;
                default:         show = true;
            }

            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (count) {
            count.textContent = visible + ' deal' + (visible !== 1 ? 's' : '');
        }
    }

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            chips.forEach(c => c.classList.remove('dsc-chip--on'));
            chip.classList.add('dsc-chip--on');
            applyFilter(chip.dataset.filter);
        });
    });
})();


/* ============================================================
   PROMO WISHLIST — .dsc-promo__wish button
   ============================================================ */
(function initPromoWish() {
    const btn = document.querySelector('.dsc-promo__wish[data-product-id]');
    if (!btn) return;

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        e.preventDefault();
        this.classList.toggle('active');
        const pid = this.dataset.productId;
        if (pid && typeof window.toggleWishlist === 'function') {
            window.toggleWishlist(this, pid);
        }
    });
})();


/* ============================================================
   FLASH STRIP — prev / next arrow navigation
   ============================================================ */
(function initStripScroll() {
    const strip = document.getElementById('dscStrip');
    const prev  = document.getElementById('dscStripPrev');
    const next  = document.getElementById('dscStripNext');
    if (!strip) return;

    const STEP = 320;

    function sync() {
        if (prev) prev.disabled = strip.scrollLeft <= 0;
        if (next) next.disabled = strip.scrollLeft + strip.clientWidth >= strip.scrollWidth - 8;
    }

    if (prev) prev.addEventListener('click', () => strip.scrollBy({ left: -STEP, behavior: 'smooth' }));
    if (next) next.addEventListener('click', () => strip.scrollBy({ left:  STEP, behavior: 'smooth' }));

    strip.addEventListener('scroll', sync, { passive: true });
    sync();
})();
