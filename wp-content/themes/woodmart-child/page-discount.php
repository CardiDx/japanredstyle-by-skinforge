<?php
/**
 * Discount Page — Cyberskins redesign
 * Sections: 1. Hero  2. Deal of the Day  3. Controls + All Deals  4. Flash Deals (horizontal strip)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

/* ── HELPERS ──────────────────────────────────────────────── */

/* Rarity class — same map as front-page, guarded against re-declaration */
if ( ! function_exists( 'cs_rarity_class' ) ) {
    function cs_rarity_class( $slug ) {
        $map = [
            'knives'        => 'pc-gold',
            'knife'         => 'pc-gold',
            'gloves'        => 'pc-gold',
            'glove'         => 'pc-gold',
            'sniper-rifles' => 'pc-classified',
            'sniper'        => 'pc-classified',
            'rifles'        => 'pc-restricted',
            'pistols'       => 'pc-mil-spec',
            'pistol'        => 'pc-mil-spec',
            'smgs'          => 'pc-mil-spec',
            'smg'           => 'pc-mil-spec',
            'machineguns'   => 'pc-mil-spec',
            'machinegun'    => 'pc-mil-spec',
        ];
        return $map[ $slug ] ?? '';
    }
}

/* prod-card — same component as front-page, extended with old/new prices + discount badge */
if ( ! function_exists( 'dsc_card' ) ) {
    function dsc_card( $product, $discount, $extra_cls = '' ) {
        $id       = $product->get_id();
        $name     = $product->get_name();
        $url      = get_permalink( $id );
        $reg      = (float) $product->get_regular_price();
        $sal      = (float) $product->get_sale_price();
        $currency = get_woocommerce_currency_symbol();
        $iid      = $product->get_image_id();
        $img_url  = $iid
            ? wp_get_attachment_image_url( $iid, 'medium' )
            : wc_placeholder_img_src( 'medium' );

        $terms    = wp_get_post_terms( $id, 'product_cat', [ 'number' => 1 ] );
        $cat_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
        $cat_slug = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '';
        $rarity   = cs_rarity_class( $cat_slug );

        ob_start();
        ?>
        <div class="prod-card <?php echo esc_attr( trim( "$rarity $extra_cls" ) ); ?>"
             data-product-id="<?php echo (int) $id; ?>"
             data-discount="<?php echo (int) $discount; ?>"
             data-price="<?php echo esc_attr( $sal ); ?>">

            <span class="dsc-pct" aria-label="-<?php echo (int) $discount; ?>% off">
                -<?php echo (int) $discount; ?>%
            </span>

            <div class="prod-img">
                <div class="prod-img-bg"></div>
                <div class="prod-hex-glow"></div>
                <div class="prod-hex"></div>
                <?php if ( $img_url ) : ?>
                    <img class="prod-weapon-icon"
                         src="<?php echo esc_url( $img_url ); ?>"
                         alt="<?php echo esc_attr( $name ); ?>"
                         loading="lazy">
                <?php endif; ?>
                <div class="prod-logo-mark" aria-hidden="true">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><polygon points="4,0 8,4 4,8 0,4"/></svg>
                </div>
                <button class="prod-fav" type="button"
                        aria-label="<?php esc_attr_e( 'Add to wishlist', 'woocommerce' ); ?>"
                        data-product-id="<?php echo (int) $id; ?>">
                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none">
                        <path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <div class="prod-body">
                <div class="prod-skin-name"><?php echo esc_html( $name ); ?></div>
                <?php if ( $cat_name ) : ?>
                    <div class="prod-weapon-type"><?php echo esc_html( $cat_name ); ?></div>
                <?php endif; ?>
                <div class="prod-price-row">
                    <div class="prod-prices">
                        <span class="prod-old"><?php echo esc_html( $currency . number_format( $reg, 2 ) ); ?></span>
                        <span class="prod-price"><?php echo esc_html( $currency . number_format( $sal, 2 ) ); ?></span>
                    </div>
                    <a href="<?php echo esc_url( $url ); ?>" class="btn-prod-buy" data-product-id="<?php echo (int) $id; ?>">Buy</a>
                </div>
            </div>

        </div>
        <?php
        return ob_get_clean();
    }
}

/* ── SALE DATA ─────────────────────────────────────────────── */
$sale_ids = function_exists( 'wc_get_product_ids_on_sale' ) ? wc_get_product_ids_on_sale() : [];
$has_sale  = ! empty( $sale_ids );

/* ── SORT + PAGINATION ─────────────────────────────────────── */
$sort = sanitize_key( $_GET['disc_sort'] ?? 'discount' );
$pg   = max( 1, (int) ( $_GET['disc_page'] ?? 1 ) );
$pp   = 16;

if ( ! in_array( $sort, [ 'discount', 'price-asc', 'price-desc', 'popular' ], true ) ) {
    $sort = 'discount';
}

$sort_args = [ 'orderby' => 'date', 'order' => 'DESC' ];
switch ( $sort ) {
    case 'price-asc':  $sort_args = [ 'orderby' => 'meta_value_num', 'meta_key' => '_price',       'order' => 'ASC' ];  break;
    case 'price-desc': $sort_args = [ 'orderby' => 'meta_value_num', 'meta_key' => '_price',       'order' => 'DESC' ]; break;
    case 'popular':    $sort_args = [ 'orderby' => 'meta_value_num', 'meta_key' => 'total_sales',  'order' => 'DESC' ]; break;
}

$php_sort = ( $sort === 'discount' );

$q = new WP_Query( array_merge( [
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => $php_sort ? -1 : $pp,
    'paged'          => $php_sort ? 1 : $pg,
    'post__in'       => $has_sale ? $sale_ids : [ 0 ],
], $sort_args ) );

$all_deals = [];
while ( $q->have_posts() ) {
    $q->the_post();
    $p   = wc_get_product( get_the_ID() );
    if ( ! $p || ! $p->is_on_sale() ) continue;
    $reg = (float) $p->get_regular_price();
    $sal = (float) $p->get_sale_price();
    if ( $reg <= 0 ) continue;
    $all_deals[] = [
        'product'  => $p,
        'discount' => (int) round( 100 - $sal / $reg * 100 ),
        'sale'     => $sal,
        'regular'  => $reg,
    ];
}
wp_reset_postdata();

$total = 0;
if ( $php_sort ) {
    usort( $all_deals, fn( $a, $b ) => $b['discount'] - $a['discount'] );
    $total     = count( $all_deals );
    $all_deals = array_slice( $all_deals, ( $pg - 1 ) * $pp, $pp );
} else {
    $total = (int) $q->found_posts;
}
$pages = (int) ceil( $total / $pp );

/* ── FEATURED (highest discount) ──────────────────────────── */
$feat = null; $feat_pct = 0; $feat_reg = 0; $feat_sal = 0;
if ( $has_sale ) {
    $fq = new WP_Query( [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 60,
        'post__in'       => $sale_ids,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ] );
    while ( $fq->have_posts() ) {
        $fq->the_post();
        $p = wc_get_product( get_the_ID() );
        if ( ! $p || ! $p->is_on_sale() ) continue;
        $r = (float) $p->get_regular_price();
        $s = (float) $p->get_sale_price();
        if ( $r <= 0 ) continue;
        $pct = (int) round( 100 - $s / $r * 100 );
        if ( $pct > $feat_pct ) { $feat_pct = $pct; $feat = $p; $feat_reg = $r; $feat_sal = $s; }
    }
    wp_reset_postdata();
}

/* ── FLASH (6 random, excl. featured) ─────────────────────── */
$flash = [];
if ( $has_sale ) {
    $fids = array_values( array_diff( $sale_ids, $feat ? [ $feat->get_id() ] : [] ) );
    if ( $fids ) {
        $flash_q = new WP_Query( [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 6,
            'post__in'       => $fids,
            'orderby'        => 'rand',
        ] );
        while ( $flash_q->have_posts() ) {
            $flash_q->the_post();
            $p = wc_get_product( get_the_ID() );
            if ( ! $p || ! $p->is_on_sale() ) continue;
            $r = (float) $p->get_regular_price();
            $s = (float) $p->get_sale_price();
            if ( $r <= 0 ) continue;
            $flash[] = [
                'product'  => $p,
                'discount' => (int) round( 100 - $s / $r * 100 ),
                'regular'  => $r,
                'sale'     => $s,
            ];
        }
        wp_reset_postdata();
    }
}

$base_url = remove_query_arg( 'disc_page' );
$pag_base = add_query_arg( 'disc_page', '%#%', $base_url );
?>

<?php /* ═══════════════════════════════════════════════
   1. HERO — compact, no label, title + desc only
═══════════════════════════════════════════════════ */ ?>
<section class="dsc-hero" aria-labelledby="dscHeroTitle">
    <div class="container">
        <div class="dsc-hero__inner">
            <h1 class="dsc-hero__title" id="dscHeroTitle">
                Sale:<br><em>CS2 Deals</em>
            </h1>
            <p class="dsc-hero__desc">
                Discounted CS2 skins — no marketplace overhead, no hidden fees.
                Real prices reduced today.
            </p>
            <?php if ( $has_sale && $total > 0 ) : ?>
                <div class="dsc-hero__stat">
                    <span class="dsc-hero__stat-num"><?php echo esc_html( $total ); ?></span>
                    <span class="dsc-hero__stat-lbl">active deals</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>


<?php if ( $feat ) : ?>
<?php /* ═══════════════════════════════════════════════
   2. DEAL OF THE DAY — asymmetric split promo block
       LEFT: product image with glow
       RIGHT: price, discount %, CTA
═══════════════════════════════════════════════════ */ ?>
<section class="dsc-promo" aria-labelledby="dscPromoTitle">
    <div class="container">
        <div class="dsc-promo__wrap">

            <?php /* LEFT — image stage */ ?>
            <div class="dsc-promo__stage">
                <?php
                $feat_img = ( $fimg = $feat->get_image_id() )
                    ? wp_get_attachment_image_url( $fimg, 'large' )
                    : wc_placeholder_img_src( 'large' );
                if ( $feat_img ) : ?>
                    <img class="dsc-promo__img"
                         src="<?php echo esc_url( $feat_img ); ?>"
                         alt="<?php echo esc_attr( $feat->get_name() ); ?>"
                         loading="eager">
                <?php endif; ?>
            </div>

            <?php /* RIGHT — data panel */ ?>
            <div class="dsc-promo__data">
                <span class="dsc-promo__wm" aria-hidden="true">-<?php echo esc_html( $feat_pct ); ?>%</span>

                <div class="dsc-promo__eyebrow">
                    <span class="dsc-promo__eyebrow-dot" aria-hidden="true"></span>
                    Deal of the Day
                </div>

                <h2 class="dsc-promo__name" id="dscPromoTitle">
                    <?php echo esc_html( $feat->get_name() ); ?>
                </h2>

                <?php
                $feat_cats = wp_get_post_terms( $feat->get_id(), 'product_cat', [ 'fields' => 'names' ] );
                if ( ! is_wp_error( $feat_cats ) && ! empty( $feat_cats ) ) : ?>
                    <span class="dsc-promo__cat"><?php echo esc_html( $feat_cats[0] ); ?></span>
                <?php endif; ?>

                <div class="dsc-promo__prices">
                    <span class="dsc-promo__new"><?php echo wc_price( $feat_sal ); ?></span>
                    <span class="dsc-promo__badge">-<?php echo esc_html( $feat_pct ); ?>%</span>
                </div>
                <span class="dsc-promo__old"><?php echo wc_price( $feat_reg ); ?></span>

                <div class="dsc-promo__actions">
                    <a href="<?php echo esc_url( get_permalink( $feat->get_id() ) ); ?>"
                       class="btn-cs dsc-promo__buy">
                        Buy now
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <button class="btn-cs-ghost dsc-promo__wish" type="button"
                            data-product-id="<?php echo esc_attr( $feat->get_id() ); ?>"
                            aria-label="<?php esc_attr_e( 'Add to wishlist', 'woocommerce' ); ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                        </svg>
                        Wishlist
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>
<?php endif; ?>


<?php /* ═══════════════════════════════════════════════
   3. CONTROLS BAR — sticky sort + filter chips
═══════════════════════════════════════════════════ */ ?>
<div class="dsc-bar" id="dscBar">
    <div class="container">
        <div class="dsc-bar__inner">
            <span class="dsc-bar__count" id="dscCount" aria-live="polite">
                <?php echo esc_html( $total . ' deal' . ( $total !== 1 ? 's' : '' ) ); ?>
            </span>

            <div class="dsc-filters" role="group" aria-label="Filter by discount">
                <button class="dsc-chip dsc-chip--on" data-filter="all"       type="button">All</button>
                <button class="dsc-chip"               data-filter="10"        type="button">≈ -10%</button>
                <button class="dsc-chip"               data-filter="20"        type="button">≈ -20%</button>
                <button class="dsc-chip"               data-filter="30"        type="button">-30%+</button>
                <button class="dsc-chip"               data-filter="under100"  type="button">Under $100</button>
            </div>

            <div class="dsc-sort">
                <label class="dsc-sort__label" for="dscSort">Sort:</label>
                <select class="dsc-sort__select" id="dscSort"
                        onchange="dscNavigate(this.value)">
                    <option value="discount"   <?php selected( $sort, 'discount' );   ?>>Biggest discount</option>
                    <option value="price-asc"  <?php selected( $sort, 'price-asc' );  ?>>Price: Low → High</option>
                    <option value="price-desc" <?php selected( $sort, 'price-desc' ); ?>>Price: High → Low</option>
                    <option value="popular"    <?php selected( $sort, 'popular' );    ?>>Most popular</option>
                </select>
            </div>
        </div>
    </div>
</div>


<?php /* ═══════════════════════════════════════════════
   4. ALL DEALS — product-card grid (front-page style)
═══════════════════════════════════════════════════ */ ?>
<section class="dsc-vault" aria-labelledby="dscVaultTitle">
    <div class="container">
        <header class="dsc-vault__hd">
            <h2 class="dsc-vault__title" id="dscVaultTitle">All Deals</h2>
            <div class="dsc-vault__line" aria-hidden="true"></div>
        </header>

        <?php if ( ! empty( $all_deals ) ) : ?>
            <div class="dsc-vault__grid" id="dscGrid">
                <?php foreach ( $all_deals as $item ) :
                    echo dsc_card( $item['product'], $item['discount'] );
                endforeach; ?>
            </div>

            <?php if ( $pages > 1 ) : ?>
                <nav class="dsc-pager" aria-label="Deals pages">
                    <?php echo paginate_links( [
                        'base'      => $pag_base,
                        'format'    => '',
                        'current'   => $pg,
                        'total'     => $pages,
                        'type'      => 'list',
                        'prev_text' => '←',
                        'next_text' => '→',
                    ] ); ?>
                </nav>
            <?php endif; ?>

        <?php else : ?>
            <div class="dsc-empty" role="status">
                <p class="dsc-empty__title">No deals right now</p>
                <p class="dsc-empty__sub">Check back soon — new discounts are added daily.</p>
            </div>
        <?php endif; ?>
    </div>
</section>


<?php if ( ! empty( $flash ) ) : ?>
<?php /* ═══════════════════════════════════════════════
   5. FLASH DEALS — horizontal scroll strip, "Ending soon"
═══════════════════════════════════════════════════ */ ?>
<section class="dsc-urgent" aria-labelledby="dscUrgentTitle">
    <div class="container">

        <div class="dsc-urgent__head">
            <div class="dsc-urgent__badge">
                <span class="dsc-urgent__dot" aria-hidden="true"></span>
                <h2 class="dsc-urgent__title" id="dscUrgentTitle">Ending Soon</h2>
            </div>
            <span class="dsc-urgent__sub">Limited availability — grab before they're gone</span>
            <div class="dsc-strip-nav">
                <button class="dsc-strip-btn" id="dscStripPrev" type="button" aria-label="Scroll left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
                <button class="dsc-strip-btn" id="dscStripNext" type="button" aria-label="Scroll right">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>
        </div>

        <div class="dsc-strip-wrap">
            <div class="dsc-strip" id="dscStrip" role="list">
                <?php foreach ( $flash as $fi ) : ?>
                    <div class="dsc-strip__item" role="listitem">
                        <?php echo dsc_card( $fi['product'], $fi['discount'] ); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
<?php endif; ?>


<script>
function dscNavigate(sort) {
    var u = new URL(window.location.href);
    u.searchParams.set('disc_sort', sort);
    u.searchParams.delete('disc_page');
    window.location.href = u.toString();
}
</script>

<?php get_footer(); ?>
