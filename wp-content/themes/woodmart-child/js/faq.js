(function () {
    'use strict';

    // ── Category filter tabs ──────────────────────────────────
    var tabs   = document.querySelectorAll('.faq-tab');
    var groups = document.querySelectorAll('.faq-group');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = this.dataset.faqTab;

            tabs.forEach(function (t) {
                t.classList.remove('is-active');
                t.setAttribute('aria-selected', 'false');
            });
            this.classList.add('is-active');
            this.setAttribute('aria-selected', 'true');

            groups.forEach(function (g) {
                var show = (target === 'all' || g.dataset.faqGroup === target);
                g.style.display = show ? '' : 'none';
                /* re-trigger visibility animation for shown groups */
                if (show) {
                    g.classList.remove('is-visible');
                    requestAnimationFrame(function () {
                        g.classList.add('is-visible');
                    });
                }
            });
        });
    });

    // ── Accordion ─────────────────────────────────────────────
    document.querySelectorAll('.faq-item__q').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item   = this.closest('.faq-item');
            var isOpen = item.classList.contains('is-open');
            var group  = item.closest('.faq-group');

            /* close all in same group */
            if (group) {
                group.querySelectorAll('.faq-item').forEach(function (i) {
                    if (i === item) return;
                    i.classList.remove('is-open');
                    var q = i.querySelector('.faq-item__q');
                    var a = i.querySelector('.faq-item__a');
                    if (q) q.setAttribute('aria-expanded', 'false');
                    if (a) a.style.maxHeight = '0';
                });
            }

            /* toggle clicked */
            var panel = item.querySelector('.faq-item__a');
            if (isOpen) {
                item.classList.remove('is-open');
                this.setAttribute('aria-expanded', 'false');
                if (panel) panel.style.maxHeight = '0';
            } else {
                item.classList.add('is-open');
                this.setAttribute('aria-expanded', 'true');
                /* set maxHeight to exact scrollHeight for smooth animation */
                if (panel) panel.style.maxHeight = panel.scrollHeight + 'px';
            }
        });
    });

    // ── Scroll-in animation for groups ────────────────────────
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        groups.forEach(function (g) { observer.observe(g); });
    } else {
        /* fallback — show all immediately */
        groups.forEach(function (g) { g.classList.add('is-visible'); });
    }

    // ── CTA scroll-in ─────────────────────────────────────────
    var ctaEl = document.querySelector('.faq-cta');
    if (ctaEl && 'IntersectionObserver' in window) {
        var ctaObserver = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) {
                ctaEl.classList.add('is-visible');
                ctaObserver.disconnect();
            }
        }, { threshold: 0.2 });
        ctaObserver.observe(ctaEl);
    } else if (ctaEl) {
        ctaEl.classList.add('is-visible');
    }

})();
