/* ============================================================
   POPUPS — basket drawer + auth modal (login / sign up)
   Injects HTML, wires open/close, handles form validation.
   No dependencies — loaded after main.js on every page.
   ============================================================ */
(function () {
  'use strict';

  /* ── Steam icon SVG (shared) ─────────────────────────────── */
  const STEAM_SVG = `<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.979 0C5.678 0 .511 4.86.022 11.037l6.432 2.658c.545-.371 1.203-.59 1.912-.59.063 0 .125.004.188.006l2.861-4.142V8.91c0-2.495 2.028-4.524 4.524-4.524 2.494 0 4.524 2.031 4.524 4.527s-2.03 4.525-4.524 4.525h-.105l-4.076 2.911c0 .052.004.105.004.159 0 1.875-1.515 3.396-3.39 3.396-1.635 0-3.016-1.173-3.331-2.727L.436 15.27C1.862 20.307 6.486 24 11.979 24c6.627 0 11.999-5.373 11.999-12S18.606 0 11.979 0zm-3.485 18.679l-1.808-.75a2.528 2.528 0 002.525 2.236 2.533 2.533 0 002.533-2.535 2.532 2.532 0 00-2.533-2.533c-.161 0-.315.019-.463.05l1.878.778a1.863 1.863 0 011.031 2.426 1.865 1.865 0 01-2.163.328zm5.916-4.953a3.014 3.014 0 01-3.012-3.012 3.014 3.014 0 013.012-3.013 3.016 3.016 0 010 6.025zm0-5.455a2.443 2.443 0 100 4.887 2.443 2.443 0 000-4.887z"/></svg>`;

  const CLOSE_SVG = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`;

  const ARROW_SVG = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>`;


  /* ── Inject HTML ─────────────────────────────────────────── */
  document.addEventListener('DOMContentLoaded', () => {

    /* ── BASKET POPUP ─────────────────────────────────────── */
    document.body.insertAdjacentHTML('beforeend', `
      <div class="sf-popup" id="basketPopup"
           role="dialog" aria-modal="true"
           aria-label="Your basket" aria-hidden="true">

        <div class="sf-popup__backdrop"></div>

        <div class="basket-popup__panel">

          <div class="basket-popup__header">
            <h2 class="basket-popup__title">
              Your Basket
              <span class="basket-popup__count" id="basketCount"></span>
            </h2>
            <button class="basket-popup__close" id="basketClose" aria-label="Close basket">
              ${CLOSE_SVG}
            </button>
          </div>

          <div class="basket-popup__body">
            <!-- Future items go here -->
            <div class="basket-popup__items" id="basketItems"></div>

            <!-- Empty state (always shown until items are added) -->
            <div class="basket-popup__empty" id="basketEmpty">
              <div class="basket-popup__empty-icon" aria-hidden="true">
                <svg width="68" height="68" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.1"
                     stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="9" cy="21" r="1"/>
                  <circle cx="20" cy="21" r="1"/>
                  <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                </svg>
              </div>
              <h3 class="basket-popup__empty-title">Your basket is empty</h3>
              <p class="basket-popup__empty-text">
                Looks like you haven't added any skins yet
              </p>
              <a href="shop.html" class="btn btn--green">
                Browse Skins
                ${ARROW_SVG}
              </a>
            </div>
          </div>

          <div class="basket-popup__footer" id="basketFooter">
            <div class="basket-popup__total-row">
              <span class="basket-popup__total-label">Total</span>
              <span class="basket-popup__total-price" id="basketTotal">$0</span>
            </div>
            <a href="shop.html" class="btn btn--green" style="width:100%;justify-content:center;text-decoration:none;">
              Checkout ${ARROW_SVG}
            </a>
          </div>

        </div>
      </div>
    `);


    /* ── AUTH POPUP ───────────────────────────────────────── */
    document.body.insertAdjacentHTML('beforeend', `
      <div class="sf-popup" id="authPopup"
           role="dialog" aria-modal="true"
           aria-label="Login or Sign Up" aria-hidden="true">

        <div class="sf-popup__backdrop"></div>

        <div class="auth-popup__wrap">
          <div class="auth-popup__panel">

            <button class="auth-popup__close" id="authClose" aria-label="Close">
              ${CLOSE_SVG}
            </button>

            <div class="auth-popup__logo">
              <img src="logotype.svg" alt="SkinForge" height="26">
            </div>

            <!-- Tabs -->
            <div class="auth-tabs" role="tablist" aria-label="Authentication">
              <button class="auth-tab is-active"
                      data-auth-tab="login" role="tab"
                      aria-selected="true" aria-controls="authFormLogin">Login</button>
              <button class="auth-tab"
                      data-auth-tab="signup" role="tab"
                      aria-selected="false" aria-controls="authFormSignup">Sign Up</button>
            </div>

            <!-- ── Login form ── -->
            <form class="auth-form is-active" id="authFormLogin" novalidate>

              <div class="auth-field">
                <label class="auth-label" for="loginEmail">Email</label>
                <input class="auth-input" id="loginEmail" name="email"
                       type="email" placeholder="your@email.com" autocomplete="email">
                <span class="auth-error" id="loginEmailErr" role="alert"></span>
              </div>

              <div class="auth-field">
                <label class="auth-label" for="loginPassword">Password</label>
                <input class="auth-input" id="loginPassword" name="password"
                       type="password" placeholder="••••••••" autocomplete="current-password">
                <span class="auth-error" id="loginPasswordErr" role="alert"></span>
              </div>

              <a href="#" class="auth-forgot" tabindex="0">Forgot password?</a>

              <button type="submit" class="auth-submit">Log In</button>

              <div class="auth-divider" aria-hidden="true">or</div>

              <button type="button" class="auth-steam" id="loginSteam">
                ${STEAM_SVG}
                Continue with Steam
              </button>

            </form>

            <!-- ── Sign Up form ── -->
            <form class="auth-form" id="authFormSignup" novalidate>

              <div class="auth-field">
                <label class="auth-label" for="signupEmail">Email</label>
                <input class="auth-input" id="signupEmail" name="email"
                       type="email" placeholder="your@email.com" autocomplete="email">
                <span class="auth-error" id="signupEmailErr" role="alert"></span>
              </div>

              <div class="auth-field">
                <label class="auth-label" for="signupPassword">Password</label>
                <input class="auth-input" id="signupPassword" name="password"
                       type="password" placeholder="••••••••" autocomplete="new-password">
                <span class="auth-error" id="signupPasswordErr" role="alert"></span>
              </div>

              <div class="auth-field">
                <label class="auth-label" for="signupConfirm">Confirm Password</label>
                <input class="auth-input" id="signupConfirm" name="confirm"
                       type="password" placeholder="••••••••" autocomplete="new-password">
                <span class="auth-error" id="signupConfirmErr" role="alert"></span>
              </div>

              <button type="submit" class="auth-submit" style="margin-top:6px;">Create Account</button>

              <div class="auth-divider" aria-hidden="true">or</div>

              <button type="button" class="auth-steam" id="signupSteam">
                ${STEAM_SVG}
                Continue with Steam
              </button>

            </form>

          </div>
        </div>
      </div>
    `);

    /* Wire up all logic once HTML is in the DOM */
    initBasketPopup();
    initAuthPopup();
    initWishlistButton();
  });


  /* ============================================================
     BASKET POPUP
     ============================================================ */
  function initBasketPopup() {
    const popup     = document.getElementById('basketPopup');
    const closeBtn  = document.getElementById('basketClose');
    const backdrop  = popup.querySelector('.sf-popup__backdrop');
    const cartBtns  = document.querySelectorAll('.header__icon-btn--cart');

    function openBasket() {
      popup.classList.add('is-open');
      popup.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      closeBtn.focus();
    }

    function closeBasket() {
      popup.classList.remove('is-open');
      popup.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    cartBtns.forEach(btn => btn.addEventListener('click', openBasket));
    closeBtn.addEventListener('click', closeBasket);
    backdrop.addEventListener('click', closeBasket);
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && popup.classList.contains('is-open')) {
        closeBasket();
      }
    });
  }


  /* ============================================================
     AUTH POPUP
     ============================================================ */
  function initAuthPopup() {
    const popup      = document.getElementById('authPopup');
    const closeBtn   = document.getElementById('authClose');
    const backdrop   = popup.querySelector('.sf-popup__backdrop');
    const loginBtns  = document.querySelectorAll('.header__login');
    const tabs       = popup.querySelectorAll('.auth-tab');
    const forms      = popup.querySelectorAll('.auth-form');
    const EMAIL_RE   = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    /* Open / Close */
    function openAuth(tabName) {
      popup.classList.add('is-open');
      popup.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (tabName) switchTab(tabName);
    }

    function closeAuth() {
      popup.classList.remove('is-open');
      popup.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      clearAllErrors();
      resetSubmitBtns();
    }

    /* Tab switching */
    function switchTab(name) {
      tabs.forEach(t => {
        const active = t.dataset.authTab === name;
        t.classList.toggle('is-active', active);
        t.setAttribute('aria-selected', String(active));
      });
      forms.forEach(f => {
        f.classList.toggle('is-active',
          f.id === (name === 'login' ? 'authFormLogin' : 'authFormSignup'));
      });
    }

    /* Error helpers */
    function showErr(input, errEl, msg) {
      input.classList.add('has-error');
      errEl.textContent = msg;
      errEl.classList.add('is-visible');
    }

    function clearErr(input, errEl) {
      input.classList.remove('has-error');
      errEl.classList.remove('is-visible');
      errEl.textContent = '';
    }

    function clearAllErrors() {
      popup.querySelectorAll('.auth-input').forEach(i => i.classList.remove('has-error'));
      popup.querySelectorAll('.auth-error').forEach(e => {
        e.classList.remove('is-visible');
        e.textContent = '';
      });
    }

    function resetSubmitBtns() {
      const loginBtn  = document.querySelector('#authFormLogin .auth-submit');
      const signupBtn = document.querySelector('#authFormSignup .auth-submit');
      if (loginBtn)  loginBtn.textContent  = 'Log In';
      if (signupBtn) signupBtn.textContent = 'Create Account';
    }

    /* Events */
    loginBtns.forEach(btn => btn.addEventListener('click', () => openAuth('login')));
    closeBtn.addEventListener('click', closeAuth);
    backdrop.addEventListener('click', closeAuth);
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && popup.classList.contains('is-open')) closeAuth();
    });

    tabs.forEach(tab => tab.addEventListener('click', () => {
      clearAllErrors();
      resetSubmitBtns();
      switchTab(tab.dataset.authTab);
    }));

    /* Clear error on typing */
    popup.querySelectorAll('.auth-input').forEach(input => {
      input.addEventListener('input', () => {
        const errEl = document.getElementById(input.id + 'Err');
        if (errEl) clearErr(input, errEl);
      });
    });

    /* ── Login validation ─── */
    document.getElementById('authFormLogin').addEventListener('submit', function (e) {
      e.preventDefault();
      clearAllErrors();
      let ok = true;

      const email    = document.getElementById('loginEmail');
      const password = document.getElementById('loginPassword');
      const emailErr = document.getElementById('loginEmailErr');
      const passErr  = document.getElementById('loginPasswordErr');

      if (!email.value.trim()) {
        showErr(email, emailErr, 'Email is required'); ok = false;
      } else if (!EMAIL_RE.test(email.value.trim())) {
        showErr(email, emailErr, 'Enter a valid email address'); ok = false;
      }

      if (!password.value) {
        showErr(password, passErr, 'Password is required'); ok = false;
      }

      if (ok) {
        const btn = this.querySelector('.auth-submit');
        btn.textContent = 'Logging in…';
        btn.disabled = true;
        /* Replace with real auth call */
        setTimeout(() => { btn.textContent = 'Log In'; btn.disabled = false; }, 2000);
      }
    });

    /* ── Sign Up validation ─── */
    document.getElementById('authFormSignup').addEventListener('submit', function (e) {
      e.preventDefault();
      clearAllErrors();
      let ok = true;

      const email    = document.getElementById('signupEmail');
      const password = document.getElementById('signupPassword');
      const confirm  = document.getElementById('signupConfirm');
      const emailErr = document.getElementById('signupEmailErr');
      const passErr  = document.getElementById('signupPasswordErr');
      const confErr  = document.getElementById('signupConfirmErr');

      if (!email.value.trim()) {
        showErr(email, emailErr, 'Email is required'); ok = false;
      } else if (!EMAIL_RE.test(email.value.trim())) {
        showErr(email, emailErr, 'Enter a valid email address'); ok = false;
      }

      if (!password.value) {
        showErr(password, passErr, 'Password is required'); ok = false;
      } else if (password.value.length < 6) {
        showErr(password, passErr, 'At least 6 characters required'); ok = false;
      }

      if (!confirm.value) {
        showErr(confirm, confErr, 'Please confirm your password'); ok = false;
      } else if (confirm.value !== password.value) {
        showErr(confirm, confErr, "Passwords don't match"); ok = false;
      }

      if (ok) {
        const btn = this.querySelector('.auth-submit');
        btn.textContent = 'Creating account…';
        btn.disabled = true;
        setTimeout(() => { btn.textContent = 'Create Account'; btn.disabled = false; }, 2000);
      }
    });
  }


  /* ============================================================
     WISHLIST — icon click → wishlist page (handled in main.js)
     ============================================================ */
  function initWishlistButton() { /* navigation wired in main.js */ }

})();
