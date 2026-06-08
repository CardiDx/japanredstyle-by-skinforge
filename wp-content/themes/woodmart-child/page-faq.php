<?php
/**
 * Template Name: FAQ Page
 */

get_header();
?>

<main>

  <!-- ============================================================
       HERO — centered, no label, no right image, no min-height
       ============================================================ -->
  <section class="faq-hero" aria-label="FAQ">
    <div class="container faq-hero__inner">

      <h1 class="faq-hero__heading">
        Frequently Asked<br><em>Questions</em>
      </h1>

      <p class="faq-hero__sub">
        Everything you need to know about buying CS2 skins on SkinForge.
      </p>

    </div>
  </section>

  <!-- ============================================================
       CATEGORY TABS
       ============================================================ -->
  <div class="faq-tabs-wrap">
    <div class="container">
      <div class="faq-tabs" role="tablist" aria-label="FAQ categories">
        <button class="faq-tab is-active" data-faq-tab="all"      role="tab" aria-selected="true"  type="button">All</button>
        <button class="faq-tab"           data-faq-tab="buying"   role="tab" aria-selected="false" type="button">Buying</button>
        <button class="faq-tab"           data-faq-tab="delivery" role="tab" aria-selected="false" type="button">Delivery</button>
        <button class="faq-tab"           data-faq-tab="payments" role="tab" aria-selected="false" type="button">Payments &amp; Safety</button>
      </div>
    </div>
  </div>

  <!-- ============================================================
       FAQ ACCORDION BODY
       ============================================================ -->
  <section class="faq-body" aria-label="FAQ accordion">
    <div class="container">
      <div class="faq-groups">

        <?php if ( function_exists( 'have_rows' ) && have_rows( 'faq_groups' ) ) : ?>

          <?php while ( have_rows( 'faq_groups' ) ) : the_row();
            $group_title = get_sub_field( 'group_title' );
            $group_slug  = sanitize_title( $group_title );
          ?>

          <div class="faq-group" data-faq-group="<?php echo esc_attr( $group_slug ); ?>">

            <?php if ( $group_title ) : ?>
              <div class="faq-group__label"><?php echo esc_html( $group_title ); ?></div>
            <?php endif; ?>

            <div class="faq-list">
              <?php if ( have_rows( 'faq_items' ) ) : ?>
                <?php while ( have_rows( 'faq_items' ) ) : the_row();
                  $question = get_sub_field( 'question' );
                  $answer   = get_sub_field( 'answer' );
                ?>
                <div class="faq-item">
                  <button class="faq-item__q" aria-expanded="false" type="button">
                    <?php echo esc_html( $question ); ?>
                    <span class="faq-item__icon" aria-hidden="true"></span>
                  </button>
                  <div class="faq-item__a" role="region">
                    <div class="faq-item__a-inner">
                      <?php echo wp_kses_post( $answer ); ?>
                    </div>
                  </div>
                </div>
                <?php endwhile; ?>
              <?php endif; ?>
            </div>

          </div>

          <?php endwhile; ?>

        <?php else : ?>

          <!-- ── Group: Buying ── -->
          <div class="faq-group" data-faq-group="buying">
            <div class="faq-group__label">Buying</div>
            <div class="faq-list">

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  How do I purchase skins on SkinForge?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    Browse the catalog, pick the skin you want, and proceed to checkout. Once your payment is confirmed the skin lands in your Steam inventory — usually within minutes.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  Do I need a Steam account to buy?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    Yes. Skins are delivered directly to your Steam inventory, so a valid Steam account is required. Login is handled through official Steam authentication — we never see your password.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  Can I sell my skins on SkinForge?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    SkinForge is a store, not a marketplace. We only sell skins — no user listings, no peer-to-peer trades. Check back for future features.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  Are the prices competitive?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    We monitor market rates continuously and aim to keep our prices fair and transparent. Check the <a href="<?php echo esc_url( home_url( '/discount/' ) ); ?>">Discounts</a> section for rotating deals and bundles.
                  </div>
                </div>
              </div>

            </div>
          </div>

          <!-- ── Group: Delivery ── -->
          <div class="faq-group" data-faq-group="delivery">
            <div class="faq-group__label">Delivery</div>
            <div class="faq-list">

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  How fast is delivery?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    Most skins are delivered instantly after payment. In rare cases it may take up to 15 minutes depending on Steam's trade system status.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  What if my skin hasn't arrived?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    Check your Steam trade offers first. If nothing arrives within 30 minutes, reach out via the <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a> page and we'll resolve it right away.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  Do I need to provide a Steam trade URL?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    Yes — your Steam trade URL is required so we can send the skin directly to you. You can find it in Steam under <em>Inventory → Trade Offers → Who can send me Trade Offers?</em>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <!-- ── Group: Payments & Safety ── -->
          <div class="faq-group" data-faq-group="payments">
            <div class="faq-group__label">Payments &amp; Safety</div>
            <div class="faq-list">

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  What payment methods do you accept?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    We accept all major credit and debit cards — Visa, Mastercard and American Express. All payments are processed securely through our payment provider.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  Is it safe to buy here?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    Absolutely. All transactions use SSL encryption and trusted payment gateways. We never ask for your Steam password — only official Steam Login authentication is used.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  What if I have an issue with my order?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    Reach out via the <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a> page or email <a href="mailto:support@skinforge.gg">support@skinforge.gg</a>. We aim to resolve all issues within 24 hours.
                  </div>
                </div>
              </div>

              <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" type="button">
                  Do you offer refunds?
                  <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__a" role="region">
                  <div class="faq-item__a-inner">
                    All purchases are final once the skin has been delivered to your Steam inventory. If a delivery fails or there is an error on our end, we will issue a full refund or re-send the skin at no cost. See our <a href="<?php echo esc_url( home_url( '/return-policy/' ) ); ?>">Return Policy</a> for details.
                  </div>
                </div>
              </div>

            </div>
          </div>

        <?php endif; ?>

        <!-- ── Still have questions? CTA ── -->
        <div class="faq-cta">
          <div class="faq-cta__content">
            <div class="faq-cta__title">Still Have Questions?</div>
            <p class="faq-cta__sub">Our support team responds within 24 hours.</p>
          </div>
          <div class="faq-cta__action">
            <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="btn-cs">
              Contact Support
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>

      </div><!-- /faq-groups -->
    </div>
  </section>

</main>

<?php get_footer(); ?>
