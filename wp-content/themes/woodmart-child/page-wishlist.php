<?php
/**
 * Wishlist Page — Cyberskins redesign
 *
 * Compact hero (About Us style) + front-page-style product-card grid.
 * The grid is filled client-side by store.js (renderWishlistPage) from the
 * sf_wishlist localStorage — the SAME source the favorite buttons write to.
 * Remove + add-to-cart reuse the site-wide handlers, so no logic changes:
 *   .prod-fav[data-product-id]    → window.toggleWishlist (remove by wcId)
 *   .btn-prod-buy[data-product-id] → cewAddToCart (add + open cart popup)
 *
 * This template overrides the Elementor layout for the /wishlist/ page via
 * cs_wishlist_page_template() (template_include, priority 25). Markup stays in
 * the child theme; the wishlist plugin / Woodmart wishlist are not touched.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$shop_url = get_permalink( wc_get_page_id( 'shop' ) );
if ( ! $shop_url ) {
    $shop_url = home_url( '/shop/' );
}
?>

<main class="wishlist-page">

    <!-- Compact hero (About Us style): title + description only -->
    <section class="wishlist-hero" aria-label="Wishlist">
        <div class="container wishlist-hero__inner">
            <h1 class="wishlist-hero__heading">Your <em>Wishlist</em></h1>
            <p class="wishlist-hero__text">Save your favorite CS2 skins and return to them when you are ready to buy.</p>
        </div>
    </section>

    <div class="container">
        <div class="wishlist-page__container">
            <div class="wishlist-page__bar">
                <span class="wishlist-page__count"></span>
            </div>

            <!-- Product cards are injected here by store.js (renderWishlistPage) -->

            <div class="wishlist-empty" style="display:none;">
                <div class="wishlist-empty__visual" aria-hidden="true">
                    <svg class="wishlist-empty__icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </div>
                <h2 class="wishlist-empty__title">Your wishlist is empty</h2>
                <p class="wishlist-empty__text">Browse CS2 skins and save your favorite items here.</p>
                <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-cs wishlist-empty__btn">Browse skins</a>
            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>
