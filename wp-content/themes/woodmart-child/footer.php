</main>

<footer class="footer" id="footer-main">

  <div class="footer-top">

    <!-- ── Brand column ── -->
    <div class="footer-col-wrap">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo-link" aria-label="<?php bloginfo( 'name' ); ?> — home">
        <?php
        $custom_logo_id  = get_theme_mod( 'custom_logo' );
        $custom_logo_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
        if ( $custom_logo_url ) : ?>
          <img class="footer-logo-img" src="<?php echo esc_url( $custom_logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="32">
        <?php else : ?>
          <img class="footer-logo-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/logotype.png" alt="<?php bloginfo( 'name' ); ?>" height="32">
        <?php endif; ?>
      </a>

      <p class="footer-desc">
        The fastest way to get CS2 skins. Trusted by thousands of players worldwide. Instant delivery via Steam.
      </p>

      <div class="footer-socials" aria-label="Social media links">
        <a href="#" class="footer-social" aria-label="Instagram">
          <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none" stroke="currentColor" stroke-width="2"/>
            <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
            <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/>
          </svg>
        </a>
        <a href="#" class="footer-social" aria-label="Facebook">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
        </a>
      
      </div>
    </div><!-- /brand col -->

    <!-- ── Shop column ── -->
    <div class="footer-col-wrap">
      <div class="footer-col-title">Shop</div>
      <?php if ( has_nav_menu( 'footer_left' ) ) :
        wp_nav_menu( array(
          'theme_location' => 'footer_left',
          'menu_class'     => 'footer-col-links',
          'container'      => false,
          'fallback_cb'    => false,
          'depth'          => 1,
        ) );
      else : ?>
        <ul class="footer-col-links">
          <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop</a></li>
          <li><a href="<?php echo esc_url( home_url( '/discount/' ) ); ?>">Discounts</a></li>
          <li><a href="<?php echo esc_url( home_url( '/shop/?orderby=popularity' ) ); ?>">Popular Skins</a></li>
          <li><a href="<?php echo esc_url( home_url( '/shop/?orderby=date' ) ); ?>">New Arrivals</a></li>
        </ul>
      <?php endif; ?>
    </div><!-- /shop col -->

    <!-- ── Company column ── -->
    <div class="footer-col-wrap">
      <div class="footer-col-title">Company</div>
      <?php if ( has_nav_menu( 'footer_right' ) ) :
        wp_nav_menu( array(
          'theme_location' => 'footer_right',
          'menu_class'     => 'footer-col-links',
          'container'      => false,
          'fallback_cb'    => false,
          'depth'          => 1,
        ) );
      else : ?>
        <ul class="footer-col-links">
          <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
          <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
          <li><a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">FAQs</a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a></li>
        </ul>
      <?php endif; ?>
    </div><!-- /company col -->

    <!-- ── Legal column ── -->
    <div class="footer-col-wrap">
      <div class="footer-col-title">Legal</div>
      <ul class="footer-col-links">
        <li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
        <li><a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>">Terms &amp; Conditions</a></li>
        <li><a href="<?php echo esc_url( home_url( '/cookies-policy/' ) ); ?>">Cookies Policy</a></li>
        <li><a href="<?php echo esc_url( home_url( '/return-policy/' ) ); ?>">Return Policy</a></li>
      </ul>
    </div><!-- /legal col -->

  </div><!-- /footer-top -->

  <div class="footer-bottom">
    <p class="footer-copy">&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
  </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
