/* ============================================================
   BLOG + ARTICLE JS — blog.js
   ============================================================ */
(function () {
  'use strict';

  /* ── Category Filter (blog.html) ─────────────────────────── */
  const catBtns   = document.querySelectorAll('.blog-cats__btn');
  const cards     = document.querySelectorAll('.blog-card[data-cat]');
  const featured  = document.querySelector('.blog-featured[data-cat]');
  const emptyMsg  = document.querySelector('.blog-list__empty');
  const countEl   = document.querySelector('.blog-list__count');

  if (catBtns.length) {
    catBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        catBtns.forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        btn.setAttribute('aria-selected', 'true');
        catBtns.forEach(b => b !== btn && b.setAttribute('aria-selected', 'false'));

        const cat = btn.dataset.cat;

        // Show / hide featured
        if (featured) {
          const show = cat === 'all' || featured.dataset.cat === cat;
          featured.style.display = show ? '' : 'none';
        }

        // Show / hide cards
        let visible = 0;
        cards.forEach(card => {
          const show = cat === 'all' || card.dataset.cat === cat;
          card.style.display = show ? '' : 'none';
          if (show) visible++;
        });

        // Update count label
        if (countEl) countEl.textContent = visible + ' article' + (visible !== 1 ? 's' : '');

        // Empty state
        if (emptyMsg) emptyMsg.classList.toggle('is-visible', visible === 0);
      });
    });
  }


  /* ── Table of Contents — scroll highlight (article.html) ── */
  const tocLinks = Array.from(document.querySelectorAll('.article-toc__link[href^="#"]'));

  if (tocLinks.length) {
    const targets = tocLinks.map(l => document.querySelector(l.getAttribute('href'))).filter(Boolean);

    const highlight = () => {
      const threshold = window.scrollY + window.innerHeight * 0.25 + 80;
      let active = 0;
      targets.forEach((el, i) => {
        if (el.getBoundingClientRect().top + window.scrollY <= threshold) active = i;
      });
      tocLinks.forEach((l, i) => l.classList.toggle('is-active', i === active));
    };

    window.addEventListener('scroll', highlight, { passive: true });
    highlight();
  }

})();
