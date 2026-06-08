<?php
/**
 * Single Product page — Cyberskins design
 * woodmart-child/woocommerce/single-product.php
 *
 * Two-column layout: LEFT = image + float shortcode zone
 *                    RIGHT = title, price, CTA, wishlist, specs
 *
 * Shortcode zones — set via WP "Custom Fields" metabox on each product:
 *   _cs_float  → e.g. [cs_float_bar value="0.234"]
 *   _cs_specs  → e.g. [cs_spec label="Exterior" value="Field-Tested"][cs_spec label="Rarity" value="Restricted"]
 *
 * Removed from old Elementor template:
 *   - "About this skins" block
 *   - "Skin spec" block
 *   - "Condition" tabs (FN/MW/FT/WW/BS)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// ── Collect product data before rendering ───────────────────────
while ( have_posts() ) :
    the_post();

    global $product;
    $product = wc_get_product( get_the_ID() );

    if ( ! $product ) {
        get_footer();
        return;
    }

    $pid       = $product->get_id();
    $name      = $product->get_name();
    $cur       = get_woocommerce_currency_symbol();
    $regular   = (float) $product->get_regular_price();
    $sale      = (float) $product->get_sale_price();
    $price     = (float) $product->get_price();
    $on_sale   = $product->is_on_sale() && $sale > 0 && $regular > $sale;
    $disc      = $on_sale ? round( 100 - $sale / $regular * 100 ) : 0;
    $in_stock  = $product->is_in_stock();
    $is_simple = $product->is_type( 'simple' );

    // Product image
    $img_id  = $product->get_image_id();
    $img_url = $img_id
        ? wp_get_attachment_image_url( $img_id, 'woocommerce_single' )
        : wc_placeholder_img_src( 'woocommerce_single' );

    // Category
    $cat_terms = wp_get_post_terms( $pid, 'product_cat', [ 'number' => 1 ] );
    $cat_name  = ( $cat_terms && ! is_wp_error( $cat_terms ) ) ? $cat_terms[0]->name : '';
    $cat_url   = ( $cat_terms && ! is_wp_error( $cat_terms ) ) ? get_term_link( $cat_terms[0] ) : '';

    // Rarity CSS class (uses cs_get_rarity_class from functions.php, shop rarity system)
    $rarity = function_exists( 'cs_get_rarity_class' ) ? cs_get_rarity_class( $product ) : '';

    // Shortcode zones from product meta
    $float_sc = get_post_meta( $pid, '_cs_float', true );
    $specs_sc = get_post_meta( $pid, '_cs_specs', true );

    $shop_url = (string) wc_get_page_permalink( 'shop' );

endwhile;

do_action( 'woocommerce_before_single_product' );
?>

<main class="pp-page" id="ppPage">

    <!-- ── BREADCRUMB ──────────────────────────────────────────── -->
    <nav class="pp-breadcrumb" aria-label="Breadcrumb">
        <div class="container">
            <ol class="pp-breadcrumb__list">
                <li class="pp-breadcrumb__item">
                    <a class="pp-breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                </li>
                <li class="pp-breadcrumb__sep" aria-hidden="true">›</li>
                <li class="pp-breadcrumb__item">
                    <a class="pp-breadcrumb__link" href="<?php echo esc_url( $shop_url ); ?>">Shop</a>
                </li>
                <?php if ( $cat_name && $cat_url && ! is_wp_error( $cat_url ) ) : ?>
                <li class="pp-breadcrumb__sep" aria-hidden="true">›</li>
                <li class="pp-breadcrumb__item">
                    <a class="pp-breadcrumb__link" href="<?php echo esc_url( $cat_url ); ?>"><?php echo esc_html( $cat_name ); ?></a>
                </li>
                <?php endif; ?>
                <li class="pp-breadcrumb__sep" aria-hidden="true">›</li>
                <li class="pp-breadcrumb__item">
                    <span class="pp-breadcrumb__current"><?php echo esc_html( $name ); ?></span>
                </li>
            </ol>
        </div>
    </nav>

    <!-- ── HERO: 2-column layout ───────────────────────────────── -->
    <section class="pp-hero">
        <div class="container">
            <div class="pp-hero__inner">

                <!-- ── LEFT: Visual stage + float shortcode zone ── -->
                <div class="pp-visual">

                    <div class="pp-visual__stage <?php echo esc_attr( $rarity ); ?>">
                        <div class="pp-visual__grid" aria-hidden="true"></div>
                        <div class="pp-visual__glow" aria-hidden="true"></div>

                        <?php if ( $img_url ) : ?>
                        <img class="pp-visual__img"
                             src="<?php echo esc_url( $img_url ); ?>"
                             alt="<?php echo esc_attr( $name ); ?>"
                             loading="eager">
                        <?php endif; ?>

                        <?php if ( $on_sale && $disc > 0 ) : ?>
                        <span class="pp-sale-badge" aria-label="-<?php echo (int) $disc; ?>% discount">
                            -<?php echo (int) $disc; ?>%
                        </span>
                        <?php endif; ?>

                        <button class="pp-visual__wish"
                                type="button"
                                aria-label="Add to wishlist"
                                data-product-id="<?php echo (int) $pid; ?>">
                            <svg width="16" height="15" viewBox="0 0 14 13" fill="none" aria-hidden="true">
                                <path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <!-- SHORTCODE ZONE 1: Float value bar (set _cs_float meta on product) -->
                    <?php if ( ! empty( $float_sc ) ) : ?>
                    <div class="pp-float-zone">
                        <?php echo do_shortcode( wp_kses_post( $float_sc ) ); ?>
                    </div>
                    <?php endif; ?>

                </div><!-- /.pp-visual -->

                <!-- ── RIGHT: Purchase panel ─────────────────────── -->
                <div class="pp-panel">

                    <!-- Category tag + stock status -->
                    <div class="pp-panel__meta">
                        <?php if ( $cat_name ) : ?>
                        <a href="<?php echo esc_url( ! is_wp_error( $cat_url ) ? $cat_url : $shop_url ); ?>"
                           class="pp-panel__cat">
                            <?php echo esc_html( $cat_name ); ?>
                        </a>
                        <?php endif; ?>
                        <?php if ( $in_stock ) : ?>
                        <span class="pp-panel__stock pp-panel__stock--in">
                            <span class="pp-panel__stock-dot" aria-hidden="true"></span>
                            <?php esc_html_e( 'In Stock', 'woocommerce' ); ?>
                        </span>
                        <?php else : ?>
                        <span class="pp-panel__stock pp-panel__stock--out">
                            <?php esc_html_e( 'Out of Stock', 'woocommerce' ); ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- Product title -->
                    <h1 class="pp-panel__title"><?php echo esc_html( $name ); ?></h1>

                    <!-- Price block -->
                    <div class="pp-price-block">
                        <?php if ( $on_sale ) : ?>
                        <div class="pp-price-block__row">
                            <span class="pp-price-block__old"><?php echo esc_html( $cur . number_format( $regular, 2 ) ); ?></span>
                            <span class="pp-price-block__badge">-<?php echo (int) $disc; ?>%</span>
                        </div>
                        <div class="pp-price-block__current" id="ppPriceCurrent">
                            <?php echo esc_html( $cur . number_format( $sale, 2 ) ); ?>
                        </div>
                        <?php else : ?>
                        <div class="pp-price-block__current" id="ppPriceCurrent">
                            <?php echo esc_html( $cur . number_format( $price, 2 ) ); ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- CTA + Wishlist -->
                    <div class="pp-actions">
                        <?php if ( $is_simple && $in_stock ) : ?>
                        <button type="button"
                                class="btn-cs pp-actions__buy"
                                id="ppBuyBtn"
                                data-product-id="<?php echo (int) $pid; ?>"
                                onclick="cewAddToCart(this, <?php echo (int) $pid; ?>)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 01-8 0"/>
                            </svg>
                            Add to Cart
                        </button>
                        <?php else : ?>
                        <div class="pp-wc-cart">
                            <?php woocommerce_template_single_add_to_cart(); ?>
                        </div>
                        <?php endif; ?>

                        <button type="button"
                                class="btn-cs-ghost pp-actions__wish"
                                data-product-id="<?php echo (int) $pid; ?>">
                            <svg width="16" height="15" viewBox="0 0 14 13" fill="none" aria-hidden="true">
                                <path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                            </svg>
                            <span class="pp-wish-text">Wishlist</span>
                        </button>
                    </div>

                    <!-- Trust icons -->
                    <div class="pp-trust">
                        <div class="pp-trust__item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M13 2L4 14h7v8l9-12h-7z"/></svg>
                            <span>Instant Delivery</span>
                        </div>
                        <div class="pp-trust__item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                            <span>Secure Payment</span>
                        </div>
                        <div class="pp-trust__item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>Verified Store</span>
                        </div>
                    </div>

                    <!-- SHORTCODE ZONE 2: Specifications (set _cs_specs meta on product) -->
                    <div class="pp-specs">
                        <h3 class="pp-specs__title">Specifications</h3>
                        <div class="pp-specs__body">
                            <?php if ( ! empty( $specs_sc ) ) : ?>
                                <?php echo do_shortcode( wp_kses_post( $specs_sc ) ); ?>
                            <?php else : ?>
                                <p class="pp-specs__empty">No specifications set for this item.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div><!-- /.pp-panel -->

            </div><!-- /.pp-hero__inner -->
        </div><!-- /.container -->
    </section>

    <!-- ── YOU MAY ALSO LIKE: 6 live WooCommerce products ──────── -->
    <?php
    $pp_related = function_exists( 'cs_pp_related_products' )
        ? cs_pp_related_products( $product, 6 )
        : [];

    if ( ! empty( $pp_related ) ) :
    ?>
    <section class="pp-related" aria-label="You may also like">
        <div class="container">

            <div class="pp-related__head">
                <h2 class="pp-related__title">You May Also <em>Like</em></h2>
                <a class="btn-cs-ghost pp-related__all" href="<?php echo esc_url( $shop_url ); ?>">View All Skins</a>
            </div>

            <div class="pp-related__grid">
                <?php foreach ( $pp_related as $rp ) :
                    $rp_id    = $rp->get_id();
                    $rp_name  = $rp->get_name();
                    $rp_link  = get_permalink( $rp_id );

                    // Image
                    $rp_img_id  = $rp->get_image_id();
                    $rp_img_url = $rp_img_id
                        ? wp_get_attachment_image_url( $rp_img_id, 'woocommerce_thumbnail' )
                        : wc_placeholder_img_src( 'woocommerce_thumbnail' );

                    // Weapon type / category label
                    $rp_cats   = wp_get_post_terms( $rp_id, 'product_cat', [ 'number' => 1 ] );
                    $rp_cat    = ( $rp_cats && ! is_wp_error( $rp_cats ) ) ? $rp_cats[0]->name : '';

                    // Pricing
                    $rp_regular = (float) $rp->get_regular_price();
                    $rp_sale    = (float) $rp->get_sale_price();
                    $rp_on_sale = $rp->is_on_sale() && $rp_sale > 0 && $rp_regular > $rp_sale;
                    $rp_disc    = $rp_on_sale ? round( 100 - $rp_sale / $rp_regular * 100 ) : 0;

                    // Rarity colour class (shared with shop / front page)
                    $rp_rarity = function_exists( 'cs_get_rarity_class' ) ? cs_get_rarity_class( $rp ) : '';
                ?>
                <article class="prod-card <?php echo esc_attr( $rp_rarity ); ?>">
                    <a href="<?php echo esc_url( $rp_link ); ?>" class="prod-img" aria-label="<?php echo esc_attr( $rp_name ); ?>">
                        <div class="prod-img-bg"></div>
                        <div class="prod-hex-glow"></div>
                        <div class="prod-hex"></div>
                        <img class="prod-weapon-icon"
                             src="<?php echo esc_url( $rp_img_url ); ?>"
                             alt="<?php echo esc_attr( $rp_name ); ?>"
                             loading="lazy"
                             decoding="async">
                        <?php if ( $rp_on_sale ) : ?>
                            <span class="prod-sale-badge">SALE</span>
                        <?php endif; ?>
                        <button class="prod-fav" type="button" aria-label="Add to wishlist"
                                data-product-id="<?php echo (int) $rp_id; ?>" onclick="event.preventDefault()">
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none" aria-hidden="true">
                                <path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </a>
                    <div class="prod-body">
                        <div class="prod-skin-name"><?php echo esc_html( $rp_name ); ?></div>
                        <?php if ( $rp_cat ) : ?>
                            <div class="prod-weapon-type"><?php echo esc_html( $rp_cat ); ?></div>
                        <?php endif; ?>
                        <div class="prod-price-row">
                            <span class="prod-price">
                                <?php if ( $rp_on_sale ) : ?>
                                    <span class="prod-price__old"><?php echo esc_html( $cur . number_format( $rp_regular, 2 ) ); ?></span>
                                    <span class="prod-price__new"><?php echo esc_html( $cur . number_format( $rp_sale, 2 ) ); ?></span>
                                <?php else : ?>
                                    <?php echo esc_html( $cur . number_format( (float) $rp->get_price(), 2 ) ); ?>
                                <?php endif; ?>
                            </span>
                            <a href="<?php echo esc_url( $rp_link ); ?>" class="btn-prod-buy" data-product-id="<?php echo (int) $rp_id; ?>">Buy</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

        </div><!-- /.container -->
    </section><!-- /.pp-related -->
    <?php endif; ?>

    <?php do_action( 'woocommerce_after_single_product' ); ?>

</main><!-- /.pp-page -->

<!-- ── STICKY BUY BAR (fixed bottom, visible when #ppBuyBtn scrolls out) ── -->
<?php if ( $in_stock ) : ?>
<div class="pp-sticky" id="ppSticky" aria-hidden="true">
    <div class="container">
        <div class="pp-sticky__inner">
            <div class="pp-sticky__left">
                <?php if ( $img_url ) : ?>
                <img class="pp-sticky__img"
                     src="<?php echo esc_url( $img_url ); ?>"
                     alt=""
                     aria-hidden="true">
                <?php endif; ?>
                <div class="pp-sticky__info">
                    <div class="pp-sticky__name"><?php echo esc_html( $name ); ?></div>
                    <div class="pp-sticky__prices">
                        <?php if ( $on_sale ) : ?>
                        <span class="pp-sticky__old"><?php echo esc_html( $cur . number_format( $regular, 2 ) ); ?></span>
                        <?php endif; ?>
                        <span class="pp-sticky__price"><?php echo esc_html( $cur . number_format( $price, 2 ) ); ?></span>
                    </div>
                </div>
            </div>
            <button type="button"
                    class="btn-cs pp-sticky__cta"
                    data-product-id="<?php echo (int) $pid; ?>"
                    onclick="cewAddToCart(this, <?php echo (int) $pid; ?>)">
                Buy Now
            </button>
        </div>
    </div>
</div>
<?php endif; ?>

<?php get_footer(); ?>
