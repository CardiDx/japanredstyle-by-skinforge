<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="header" id="header">
    
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__logo" aria-label="<?php bloginfo( 'name' ); ?> — home">
        <img class="header__logo-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/logotype.png" alt="<?php bloginfo( 'name' ); ?>" height="32">
    </a>

    <nav class="header__nav" aria-label="Main navigation">
        <?php
        // Получаем элементы меню вручную, чтобы добавить нужные классы
        $menu_items = wp_get_nav_menu_items( 'primary' );
        if ( $menu_items ) : ?>
            <ul class="header__nav-list">
                <?php foreach ( $menu_items as $item ) : ?>
                    <li class="header__nav-item">
                        <a href="<?php echo esc_url( $item->url ); ?>" class="header__nav-link">
                            <?php echo esc_html( $item->title ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <!-- Fallback ссылки если меню не задано -->
            <ul class="header__nav-list">
                <li class="header__nav-item"><a href="<?php echo esc_url( home_url('/shop/') ); ?>" class="header__nav-link">Shop</a></li>
                <li class="header__nav-item"><a href="<?php echo esc_url( home_url('/discount/') ); ?>" class="header__nav-link">Discounts</a></li>
                <li class="header__nav-item"><a href="<?php echo esc_url( home_url('/about-us/') ); ?>" class="header__nav-link">About Us</a></li>
                <li class="header__nav-item"><a href="<?php echo esc_url( home_url('/faqs/') ); ?>" class="header__nav-link">FAQs</a></li>
                <li class="header__nav-item"><a href="<?php echo esc_url( home_url('/blog/') ); ?>" class="header__nav-link">Blog</a></li>
                <li class="header__nav-item"><a href="<?php echo esc_url( home_url('/contact-us/') ); ?>" class="header__nav-link">Contact Us</a></li>
            </ul>
        <?php endif; ?>
    </nav>

    <!-- Right side: icons + steam login -->
    <div class="header__right">
        <div class="header__icons">

<!-- ПОИСК — открывает search overlay (см. #searchOverlay) -->
            <button class="header__icon-btn header__icon-btn--search" id="headerSearchBtn" type="button" aria-label="Search skins" aria-haspopup="dialog" aria-controls="searchOverlay">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
            </button>

            <!-- Favourites (Wishlist) -->
            <a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="header__icon-btn header__icon-btn--wishlist" aria-label="Wishlist">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"></path>
    </svg>
    <span class="header__wish-badge"></span>
</a>

            <!-- Cart — links to the cart page -->
            <a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" class="header__icon-btn header__icon-btn--cart" aria-label="Cart">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"></path>
                </svg>
                <?php $cs_cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0; ?>
                <span class="header__cart-badge" style="<?php echo $cs_cart_count > 0 ? '' : 'display:none'; ?>"><?php echo $cs_cart_count > 0 ? esc_html( $cs_cart_count ) : ''; ?></span>
            </a>

            <!-- Profile -->
            <?php if ( is_user_logged_in() ) : ?>
                <button class="header__icon-btn header__icon-btn--profile" type="button" aria-label="Profile" onclick="window.location.href='<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>'">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </button>
            <?php else : ?>
                <button class="header__icon-btn header__icon-btn--profile" type="button" aria-label="Profile" onclick="window.location.href='<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>'">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </button>
            <?php endif; ?>

        </div><!-- /.header__icons -->

        <!-- Steam Login Button -->
        <?php if ( is_user_logged_in() ) : 
            $current_user = wp_get_current_user(); ?>
            <button class="header__login" type="button" aria-label="My Account" onclick="window.location.href='<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>'">
                <div class="header__login-avatar" aria-hidden="true">
                    <?php echo get_avatar( $current_user->ID, 24, '', '', array('class' => 'header__user-avatar') ); ?>
                </div>
                <span class="header__login-text"><?php echo esc_html( $current_user->display_name ); ?></span>
            </button>
        <?php else : ?>
            <button class="header__login" type="button" aria-label="Login via Steam" onclick="window.location.href='<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>'">
                <div class="header__login-avatar" aria-hidden="true">
                    <svg class="header__steam-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="16" height="16" aria-hidden="true">
                        <path d="M11.979 0C5.678 0 .511 4.86.022 11.037l6.432 2.658c.545-.371 1.203-.59 1.912-.59.063 0 .125.004.188.006l2.861-4.142V8.91c0-2.495 2.028-4.524 4.524-4.524 2.494 0 4.524 2.031 4.524 4.527s-2.03 4.525-4.524 4.525h-.105l-4.076 2.911c0 .052.004.105.004.159 0 1.875-1.515 3.396-3.39 3.396-1.635 0-3.016-1.173-3.331-2.727L.436 15.27C1.862 20.307 6.486 24 11.979 24c6.627 0 11.999-5.373 11.999-12S18.606 0 11.979 0zm-3.485 18.679l-1.808-.75a2.528 2.528 0 002.525 2.236 2.533 2.533 0 002.533-2.535 2.532 2.532 0 00-2.533-2.533c-.161 0-.315.019-.463.05l1.878.778a1.863 1.863 0 011.031 2.426 1.865 1.865 0 01-2.163.328zm5.916-4.953a3.014 3.014 0 01-3.012-3.012 3.014 3.014 0 013.012-3.013 3.016 3.016 0 010 6.025zm0-5.455a2.443 2.443 0 100 4.887 2.443 2.443 0 000-4.887z"></path>
                    </svg>
                </div>
                <span class="header__login-text">Login via Steam</span>
            </button>
        <?php endif; ?>

    </div><!-- /.header__right -->

    <button class="header__burger" id="burgerBtn" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobileNav">
        <span class="header__burger-bar"></span>
        <span class="header__burger-bar"></span>
        <span class="header__burger-bar"></span>
    </button>

</header>

<nav class="header__mobile-nav" id="mobileNav" aria-label="Mobile navigation" aria-hidden="true">
    <div class="header__mobile-utils">
        <button type="button" class="header__mobile-search-trigger" id="mobileSearchTrigger" aria-label="Search CS2 skins" aria-haspopup="dialog" aria-controls="searchOverlay">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="8"></circle>
        <path d="m21 21-4.35-4.35"></path>
    </svg>
    <span class="header__mobile-search-trigger-text">Search CS2 skins…</span>
</button>
        <a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="header__icon-btn header__icon-btn--wishlist" aria-label="Wishlist">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"></path>
    </svg>
    <span class="header__wish-badge"></span>
</a>
    </div>

            <?php
            // Получаем элементы меню
            $menu_items = wp_get_nav_menu_items( 'primary' );
            if ( $menu_items ) {
                foreach ( $menu_items as $item ) {
                    echo '<a href="' . esc_url( $item->url ) . '" class="header__mobile-nav-link">' . esc_html( $item->title ) . '</a>';
                }
            } else {
                // Fallback ссылки если меню не задано
                ?>
                <a href="<?php echo esc_url( home_url('/shop/') ); ?>" class="header__mobile-nav-link">Shop</a>
                <a href="<?php echo esc_url( home_url('/discount/') ); ?>" class="header__mobile-nav-link">Discounts</a>
                <a href="<?php echo esc_url( home_url('/about-us/') ); ?>" class="header__mobile-nav-link">About Us</a>
                <a href="<?php echo esc_url( home_url('/faqs/') ); ?>" class="header__mobile-nav-link">FAQs</a>
                <a href="<?php echo esc_url( home_url('/blog/') ); ?>" class="header__mobile-nav-link">Blog</a>
                <a href="<?php echo esc_url( home_url('/contact-us/') ); ?>" class="header__mobile-nav-link">Contact Us</a>
                <?php
            }
            ?>

    <?php if ( is_user_logged_in() ) : ?>
        <a href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" class="btn btn--green header__mobile-login">
            My Account
        </a>
    <?php else : ?>
        <a href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" class="btn btn--green header__mobile-login">
            Login via Steam
        </a>
    <?php endif; ?>
</nav>

<script>
window.sfSearch = {
    ajaxUrl: '<?php echo admin_url("admin-ajax.php"); ?>',
    nonce: '<?php echo wp_create_nonce("sf_search_nonce"); ?>',
    shopUrl: '<?php echo esc_url( function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/') ); ?>'
};
</script>

<!-- ════ SEARCH OVERLAY (command palette / full-screen) ════ -->
<div class="search-ov" id="searchOverlay" role="dialog" aria-modal="true" aria-label="Search CS2 skins" hidden>
    <div class="search-ov__backdrop" data-search-close></div>

    <div class="search-ov__panel" role="document">
        <div class="search-ov__glow" aria-hidden="true"></div>

        <form class="search-ov__bar" role="search" id="searchOverlayForm" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
            <input type="hidden" name="post_type" value="product">
            <span class="search-ov__bar-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </span>
            <input class="search-ov__input" id="searchOverlayInput" type="search" name="s" placeholder="Search CS2 skins..." autocomplete="off" aria-label="Search CS2 skins" aria-controls="searchOverlayResults">
            <button class="search-ov__submit" type="submit" aria-label="Search">
                <span class="search-ov__submit-text">Search</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <button class="search-ov__close" id="searchOverlayClose" type="button" aria-label="Close search" data-search-close>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </form>

        <div class="search-ov__body">
            <div class="search-ov__status" id="searchOverlayStatus">
                <span class="search-ov__hint">Type at least 2 characters to search the skin catalog.</span>
            </div>

            <div class="search-ov__results search-grid" id="searchOverlayResults" aria-live="polite"></div>

            <div class="search-ov__foot" id="searchOverlayFoot" hidden>
                <a href="#" class="search-ov__viewall" id="searchOverlayViewAll">
                    View all results
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="search-ov__kbd" aria-hidden="true">
            <span><kbd>Esc</kbd> to close</span>
            <span><kbd>Enter</kbd> for all results</span>
        </div>
    </div>
</div>

<main>