/**
 * SkinForge — main.js
 * Handles: header scroll state, mobile menu, blog filters, subscribe form
 * No libraries. Vanilla ES2020+.
 */

'use strict';

/* ============================================================
   HEADER — scroll-based background
   ============================================================ */
(function initHeaderScroll() {
  const header = document.getElementById('header');
  if (!header) return;

  const THRESHOLD = 40;

  function onScroll() {
    if (window.scrollY > THRESHOLD) {
      header.classList.add('header--scrolled');
    } else {
      header.classList.remove('header--scrolled');
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // run once on load in case page is already scrolled
})();


/* ============================================================
   MOBILE MENU — burger toggle
   ============================================================ */
(function initMobileMenu() {
  const burger    = document.getElementById('burgerBtn');
  const mobileNav = document.getElementById('mobileNav');
  if (!burger || !mobileNav) return;

  const navLinks = mobileNav.querySelectorAll('[data-nav]');

  function openMenu() {
    burger.classList.add('header__burger--open');
    burger.setAttribute('aria-expanded', 'true');
    mobileNav.classList.add('header__mobile-nav--open');
    mobileNav.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    burger.classList.remove('header__burger--open');
    burger.setAttribute('aria-expanded', 'false');
    mobileNav.classList.remove('header__mobile-nav--open');
    mobileNav.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  function toggleMenu() {
    const isOpen = mobileNav.classList.contains('header__mobile-nav--open');
    isOpen ? closeMenu() : openMenu();
  }

  burger.addEventListener('click', toggleMenu);

  // Close on nav link click
  navLinks.forEach(link => {
    link.addEventListener('click', closeMenu);
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileNav.classList.contains('header__mobile-nav--open')) {
      closeMenu();
      burger.focus();
    }
  });
})();


/* ============================================================
   BLOG FILTERS — tab switching
   ============================================================ */
(function initBlogFilters() {
  const filters = document.querySelectorAll('.blog__filter');
  if (!filters.length) return;

  filters.forEach(btn => {
    btn.addEventListener('click', () => {
      // Update active state
      filters.forEach(f => {
        f.classList.remove('blog__filter--active');
        f.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('blog__filter--active');
      btn.setAttribute('aria-selected', 'true');

      // In a real implementation, fetch/filter posts by btn.dataset.filter.
      // For now: animate cards as a visual indicator.
      const cards = document.querySelectorAll('.blog-card');
      cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(12px)';
      });
      setTimeout(() => {
        cards.forEach(card => {
          card.style.transition = 'opacity .35s ease, transform .35s ease';
          card.style.opacity = '';
          card.style.transform = '';
        });
      }, 80);
    });
  });
})();


/* ============================================================
   LOAD MORE — blog posts
   ============================================================ */
(function initLoadMore() {
  const btn = document.getElementById('loadMoreBtn');
  if (!btn) return;

  let loading = false;

  btn.addEventListener('click', () => {
    if (loading) return;
    loading = true;

    const originalText = btn.querySelector('.btn__text').textContent;
    btn.querySelector('.btn__text').textContent = 'Loading…';
    btn.disabled = true;

    // Simulated async load (replace with real fetch in production)
    setTimeout(() => {
      btn.querySelector('.btn__text').textContent = originalText;
      btn.disabled = false;
      loading = false;
      // Could append new cards here
    }, 1200);
  });
})();


/* ============================================================
   SUBSCRIBE FORM — validation + submission
   ============================================================ */
(function initSubscribeForm() {
  const form = document.getElementById('subscribeForm');
  const msg  = document.getElementById('subscribeMsg');
  if (!form || !msg) return;

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function showMsg(text, isError) {
    msg.textContent = text;
    msg.style.color = isError ? '#ff6b6b' : '#99ee2d';
    msg.style.fontSize = '14px';
    msg.style.marginTop = '-24px';
    msg.style.fontFamily = 'var(--font-body)';
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const input = form.querySelector('.subscribe__input');
    const email = input.value.trim();

    if (!EMAIL_RE.test(email)) {
      showMsg('Please enter a valid email address.', true);
      input.focus();
      return;
    }

    // Simulated success (replace with real API call in production)
    const submitBtn = form.querySelector('.subscribe__btn');
    const originalText = submitBtn.querySelector('.btn__text').textContent;
    submitBtn.querySelector('.btn__text').textContent = '…';
    submitBtn.disabled = true;

    setTimeout(() => {
      showMsg('You\'re subscribed! Check your inbox soon.', false);
      input.value = '';
      submitBtn.querySelector('.btn__text').textContent = originalText;
      submitBtn.disabled = false;
    }, 900);
  });
})();


/* ============================================================
   TRENDING SWIPER — free-drag slider, bleeds to right edge
   ============================================================ */
(function initTrendingSwiper() {
  if (typeof Swiper === 'undefined') return;
  new Swiper('.trending-swiper', {
    slidesPerView: 'auto',
    spaceBetween: 12,
    grabCursor: true,
    freeMode: true,
    watchSlidesProgress: true, // needed for .swiper-slide-active to update during free drag
  });
})();


/* ============================================================
   SMOOTH SCROLL — polyfill for anchor links (fallback)
   ============================================================ */
(function initSmoothScroll() {
  // CSS scroll-behavior handles modern browsers.
  // This covers the edge case where the header is fixed and
  // we need to offset for its height.
  const HEADER_H = 80;

  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (!target) return;

      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - HEADER_H;

      window.scrollTo({ top, behavior: 'smooth' });
    });
  });
})();


/* ============================================================
   ACTIVE NAV LINK — highlight on scroll
   ============================================================ */
(function initActiveNav() {
  const sections = document.querySelectorAll('section[id], footer[id]');
  const navLinks = document.querySelectorAll('.header__nav-link');
  if (!sections.length || !navLinks.length) return;

  const OFFSET = 120;

  function onScroll() {
    const scrollY = window.scrollY + OFFSET;

    let current = '';
    sections.forEach(section => {
      if (section.offsetTop <= scrollY) {
        current = '#' + section.id;
      }
    });

    navLinks.forEach(link => {
      if (link.getAttribute('href') === current) {
        link.style.color = 'var(--c-green-light)';
        link.style.opacity = '1';
      } else {
        link.style.color = '';
        link.style.opacity = '';
      }
    });
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();


/* ============================================================
   SCROLL REVEAL — IntersectionObserver
   ============================================================ */
(function initScrollReveal() {
  const revealEls = document.querySelectorAll('.reveal');
  if (!revealEls.length) return;

  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  revealEls.forEach(el => io.observe(el));
})();


/* ============================================================
   FAQ — accordion toggle
   ============================================================ */
(function initFaq() {
  const items = document.querySelectorAll('.faq__item');
  if (!items.length) return;

  items.forEach(item => {
    const btn = item.querySelector('.faq__q');
    if (!btn) return;

    btn.addEventListener('click', () => {
      const isOpen = item.classList.contains('faq--open');

      // Close all
      items.forEach(i => {
        i.classList.remove('faq--open');
        i.querySelector('.faq__q').setAttribute('aria-expanded', 'false');
      });

      // Open clicked (unless it was already open)
      if (!isOpen) {
        item.classList.add('faq--open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });
})();


/* ============================================================
   HEADER SEARCH — click redirects to search page
   ============================================================ */
(function initHeaderSearch() {
  const searchBtn   = document.getElementById('headerSearchBtn');
  const searchInput = document.getElementById('headerSearchInput');

  function goSearch() {
    const q = searchInput ? searchInput.value.trim() : '';
    window.location.href = q
      ? 'search.html?q=' + encodeURIComponent(q)
      : 'search.html';
  }

  if (searchBtn) {
    searchBtn.addEventListener('click', goSearch);
  }

  if (searchInput) {
    searchInput.addEventListener('keydown', e => {
      if (e.key === 'Enter') goSearch();
    });
    // Clicking the input field also navigates (unless already on search page)
    searchInput.addEventListener('focus', () => {
      if (!window.location.pathname.endsWith('search.html')) goSearch();
    });
  }

  // Mobile search redirect
  const mobileInput = document.querySelector('.header__mobile-search-input');
  if (mobileInput) {
    mobileInput.addEventListener('focus', () => {
      if (!window.location.pathname.endsWith('search.html')) {
        window.location.href = 'search.html';
      }
    });
    mobileInput.addEventListener('keydown', e => {
      if (e.key === 'Enter') {
        const q = mobileInput.value.trim();
        window.location.href = q
          ? 'search.html?q=' + encodeURIComponent(q)
          : 'search.html';
      }
    });
  }
})();


/* ============================================================
   WISHLIST & CART ICONS — navigate to pages
   ============================================================ */
(function initHeaderIconLinks() {
  // Wishlist icon → wishlist.html
  document.querySelectorAll('.header__icon-btn--wishlist, .header__mobile-wish-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      window.location.href = 'wishlist.html';
    });
  });
})();


/* ============================================================
   SOCIAL LINKS — prevent empty-hash scroll
   ============================================================ */
(function initSocialLinks() {
  document.querySelectorAll('.footer__social-link[href="#"]').forEach(link => {
    link.addEventListener('click', e => e.preventDefault());
  });
})();


/* ============================================================
   CONTACT FORM — validation + submit
   ============================================================ */
(function initContactForm() {
  const form = document.getElementById('contactForm');
  const msg  = document.getElementById('contactMsg');
  if (!form || !msg) return;

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function showMsg(text, isError) {
    msg.textContent = text;
    msg.style.color = isError ? '#ff6b6b' : '#99ee2d';
  }

  form.addEventListener('submit', e => {
    e.preventDefault();
    const name    = form.contactName.value.trim();
    const email   = form.contactEmail.value.trim();
    const message = form.contactMessage.value.trim();

    if (!name) { showMsg('Please enter your name.', true); return; }
    if (!EMAIL_RE.test(email)) { showMsg('Please enter a valid email.', true); return; }
    if (!message) { showMsg('Please write your message.', true); return; }

    const btn = form.querySelector('.contact-form__btn .btn__text');
    const orig = btn.textContent;
    btn.textContent = 'Sending…';
    form.querySelector('.contact-form__btn').disabled = true;

    setTimeout(() => {
      showMsg('Message sent! We\'ll get back to you soon.', false);
      form.reset();
      btn.textContent = orig;
      form.querySelector('.contact-form__btn').disabled = false;
    }, 900);
  });
})();


/* ============================================================
   PRODUCTS — tab switcher + wishlist toggle
   ============================================================ */
(function initProducts() {
  // Tab switching
  const tabs = document.querySelectorAll('.products__tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => {
        t.classList.remove('products__tab--active');
        t.setAttribute('aria-selected', 'false');
      });
      tab.classList.add('products__tab--active');
      tab.setAttribute('aria-selected', 'true');

      // Animate cards out/in
      const cards = document.querySelectorAll('.product-card');
      cards.forEach(c => { c.style.opacity = '0'; c.style.transform = 'translateY(16px)'; });
      setTimeout(() => {
        cards.forEach((c, i) => {
          c.style.transition = `opacity .4s ease ${i * 0.05}s, transform .4s ease ${i * 0.05}s`;
          c.style.opacity = '';
          c.style.transform = '';
        });
      }, 80);
    });
  });

  // Wishlist toggle
  document.querySelectorAll('.product-card__wish').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      btn.classList.toggle('active');
    });
  });
})();