<?php
/**
 * Template Name: SkinForge - About Page
 */

get_header();
?>

<main>

  <!-- ============================================================
       HERO — centered, no label, no right image column
       ============================================================ -->
  <section class="about-hero" aria-label="About SkinForge">
    <div class="container about-hero__inner">

      <h1 class="about-hero__heading">
        The CS2 Skin Store<br>
        <em>Built Around You</em>
      </h1>

      <p class="about-hero__text">
        SkinForge was built for players who expect more — a clean catalog,
        honest prices, and instant delivery. No friction, no confusion.
      </p>

      <div class="about-hero__cta">
        <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'shop-2' ) ) ); ?>" class="btn-cs">
          Shop Skins
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>

    </div>
  </section>

  <!-- ============================================================
       WHY US — horizontal trust strip
       ============================================================ -->
  <section class="about-why" aria-label="Why choose us">
    <div class="container">
      <div class="about-why__strip">

        <div class="about-why__item">
          <div class="about-why__circle" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
              <path d="M13 2L4 14h7v8l9-12h-7z"/>
            </svg>
          </div>
          <div class="about-why__item-content">
            <span class="about-why__item-label">Instant</span>
            <span class="about-why__item-sub">Delivery</span>
          </div>
        </div>

        <span class="about-why__sep" aria-hidden="true"></span>

        <div class="about-why__item">
          <div class="about-why__circle" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="1" x2="12" y2="23"/>
              <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
            </svg>
          </div>
          <div class="about-why__item-content">
            <span class="about-why__item-label">Fair</span>
            <span class="about-why__item-sub">Pricing</span>
          </div>
        </div>

        <span class="about-why__sep" aria-hidden="true"></span>

        <div class="about-why__item">
          <div class="about-why__circle" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
          </div>
          <div class="about-why__item-content">
            <span class="about-why__item-label">Verified</span>
            <span class="about-why__item-sub">Skins</span>
          </div>
        </div>

        <span class="about-why__sep" aria-hidden="true"></span>

        <div class="about-why__item">
          <div class="about-why__circle" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 00-3-3.87"/>
              <path d="M16 3.13a4 4 0 010 7.75"/>
            </svg>
          </div>
          <div class="about-why__item-content">
            <span class="about-why__item-label">Dedicated</span>
            <span class="about-why__item-sub">Support</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ============================================================
       COMMUNITY / CTA — no eyebrow label
       ============================================================ -->
  <section class="about-community" aria-labelledby="communityTitle">
    <div class="container">
      <div class="about-community__inner">

        <h2 class="about-community__title" id="communityTitle">
          Part of Something<br><em>Bigger</em>
        </h2>

        <p class="about-community__text">
          We're building more than a shop. SkinForge is a space for players who take
          their loadout seriously — where every skin is verified and every transaction
          is straightforward.
        </p>

        <p class="about-community__sub">
          Browse hot discounts, community picks and fresh drops — all in one place.
        </p>

        <div class="about-community__cta">
          <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'shop-2' ) ) ); ?>" class="btn-cs">
            Browse Skins
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </a>
          <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'discount' ) ) ); ?>" class="btn-cs-ghost">
            See Discounts
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </a>
        </div>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
