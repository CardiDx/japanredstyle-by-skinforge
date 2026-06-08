<?php
/**
 * Front Page Template — cyberskins design
 * Используется как главная страница WordPress/WooCommerce.
 * Не трогает Elementor, checkout, cart, account.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$cs_img   = get_theme_root_uri() . '/cyberskins'; // URL к изображениям cyberskins
$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

// ── Хелпер: CSS-класс редкости по слагу категории ───────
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

// ── Хелпер: карточка продукта (prod-card) ───────────────
function cs_render_prod_card( $product, $img_fallback = '' ) {
    if ( ! $product ) return;
    $id       = $product->get_id();
    $name     = $product->get_name();
    $price    = $product->get_price();
    $currency = get_woocommerce_currency_symbol();
    $link     = get_permalink( $id );
    $img_id   = $product->get_image_id();
    $img_url  = $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : $img_fallback;

    $terms    = wp_get_post_terms( $id, 'product_cat', [ 'number' => 1 ] );
    $cat_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
    $cat_slug = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '';
    $rarity   = cs_rarity_class( $cat_slug );
    ?>
    <div class="prod-card <?php echo esc_attr( $rarity ); ?>">
        <a href="<?php echo esc_url( $link ); ?>" class="prod-img" aria-label="<?php echo esc_attr( $name ); ?>">
            <div class="prod-img-bg"></div>
            <div class="prod-hex-glow"></div>
            <div class="prod-hex"></div>
            <?php if ( $img_url ) : ?>
                <img class="prod-weapon-icon" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $name ); ?>">
            <?php endif; ?>
            <div class="prod-logo-mark">
                <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><polygon points="4,0 8,4 4,8 0,4"/></svg>
            </div>
            <button class="prod-fav" aria-label="Wishlist" data-product-id="<?php echo (int) $id; ?>">
                <svg width="14" height="13" viewBox="0 0 14 13" fill="none">
                    <path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                </svg>
            </button>
        </a>
        <div class="prod-body">
            <div class="prod-skin-name"><?php echo esc_html( $name ); ?></div>
            <?php if ( $cat_name ) : ?>
                <div class="prod-weapon-type"><?php echo esc_html( $cat_name ); ?></div>
            <?php endif; ?>
            <div class="prod-price-row">
                <span class="prod-price">
                    <?php echo $price ? esc_html( $currency . number_format( (float) $price, 2 ) ) : '—'; ?>
                </span>
                <a href="<?php echo esc_url( $link ); ?>" class="btn-prod-buy" data-product-id="<?php echo (int) $id; ?>">Buy</a>
            </div>
        </div>
    </div>
    <?php
}

// ── Хелпер: карточка hot-drop (hd-card) ─────────────────
function cs_render_hd_card( $product, $img_fallback = '' ) {
    if ( ! $product ) return;
    $id       = $product->get_id();
    $name     = $product->get_name();
    $price    = $product->get_price();
    $currency = get_woocommerce_currency_symbol();
    $link     = get_permalink( $id );
    $img_id   = $product->get_image_id();
    $img_url  = $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : $img_fallback;

    $terms    = wp_get_post_terms( $id, 'product_cat', [ 'number' => 1 ] );
    $cat_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
    $cat_slug = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '';
    $rarity   = cs_rarity_class( $cat_slug );
    ?>
    <div class="hd-card <?php echo esc_attr( $rarity ); ?>">
        <a href="<?php echo esc_url( $link ); ?>" class="hd-img-wrap" aria-label="<?php echo esc_attr( $name ); ?>">
            <div class="prod-img-bg"></div>
            <div class="prod-hex-glow"></div>
            <div class="prod-hex"></div>
            <?php if ( $img_url ) : ?>
                <img class="prod-weapon-icon" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $name ); ?>">
            <?php endif; ?>
            <button class="hd-fav" aria-label="Wishlist" data-product-id="<?php echo (int) $id; ?>" onclick="event.preventDefault()">
                <svg width="14" height="13" viewBox="0 0 14 13" fill="none">
                    <path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                </svg>
            </button>
        </a>
        <div class="hd-body">
            <div class="hd-skin-name"><?php echo esc_html( $name ); ?></div>
            <?php if ( $cat_name ) : ?>
                <div class="hd-weapon-type"><?php echo esc_html( $cat_name ); ?></div>
            <?php endif; ?>
            <div class="hd-price-row">
                <span class="hd-price">
                    <?php echo $price ? esc_html( $currency . number_format( (float) $price, 2 ) ) : '—'; ?>
                </span>
                <a href="<?php echo esc_url( $link ); ?>" class="btn-hd-buy">Buy Now</a>
            </div>
        </div>
    </div>
    <?php
}
?>

<!-- ════════════════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════════════ -->
<section class="hero" id="hero">
    <div class="hero-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    <div class="hero-slashes"></div>
    <div class="hero-scan"></div>

    <div class="hero-inner">
        <!-- LEFT -->
        <div class="hero-left">
            <h1 class="hero-title">
                Rare CS2 <span class="outline-line">Skins</span><br>
                <span class="glitch-word red-line" data-text="Without">Without</span> Overpaying
            </h1>

            <p class="hero-sub">
                Buy knives, gloves and rifles with instant delivery.<br>
                No bots. No hidden fees. Just clean deals.
            </p>

            <div class="hero-ctas">
                <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-hero-main">
                    Shop Skins <span style="display:inline-block;transition:transform 0.3s ease">→</span>
                </a>
                <a href="<?php echo esc_url( home_url( '/discounts/' ) ); ?>" class="btn-hero-sec">
                    View Discounts
                </a>
            </div>

            <div class="hero-stats">
                <div class="stat">
                    <div class="stat-val" data-target="24000">0</div>
                    <div class="stat-lbl">Trades done</div>
                </div>
                <div class="stat">
                    <div class="stat-val" data-target="4.9" data-float="1">0</div>
                    <div class="stat-lbl">Rating</div>
                </div>
                <div class="stat">
                    <div class="stat-val">&lt;60s</div>
                    <div class="stat-lbl">Delivery</div>
                </div>
                <div class="stat">
                    <div class="stat-val">0%</div>
                    <div class="stat-lbl">Hidden fees</div>
                </div>
            </div>
        </div>

        <!-- RIGHT — floating product cards (decorative) -->
        <div class="hero-right" id="hero-right">
            <div class="sparks-layer" id="sparks-layer"></div>
            <div class="hero-cards">
                <!-- Card 1 -->
                <div class="prod-card pc-restricted">
                    <div class="prod-img">
                        <div class="prod-img-bg"></div>
                        <div class="prod-hex-glow"></div>
                        <div class="prod-hex"></div>
                        <img class="prod-weapon-icon" src="<?php echo esc_url( $cs_img . '/product-1.png' ); ?>" alt="AK-47 Asiimov">
                        <div class="prod-logo-mark"><svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><polygon points="4,0 8,4 4,8 0,4"/></svg></div>
                        <button class="prod-fav" aria-label="Wishlist"><svg width="14" height="13" viewBox="0 0 14 13" fill="none"><path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg></button>
                    </div>
                    <div class="prod-body">
                        <div class="prod-skin-name">Asiimov</div>
                        <div class="prod-weapon-type">AK-47</div>
                        <div class="prod-price-row">
                            <span class="prod-price">€189.00</span>
                            <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-prod-buy">Buy</a>
                        </div>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="prod-card pc-gold">
                    <div class="prod-img">
                        <div class="prod-img-bg"></div>
                        <div class="prod-hex-glow"></div>
                        <div class="prod-hex"></div>
                        <img class="prod-weapon-icon" src="<?php echo esc_url( $cs_img . '/product-2.png' ); ?>" alt="Karambit Fade">
                        <div class="prod-logo-mark"><svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><polygon points="4,0 8,4 4,8 0,4"/></svg></div>
                        <button class="prod-fav" aria-label="Wishlist"><svg width="14" height="13" viewBox="0 0 14 13" fill="none"><path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg></button>
                    </div>
                    <div class="prod-body">
                        <div class="prod-skin-name">Fade</div>
                        <div class="prod-weapon-type">★ Karambit</div>
                        <div class="prod-price-row">
                            <span class="prod-price">€2,190.00</span>
                            <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-prod-buy">Buy</a>
                        </div>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="prod-card pc-covert">
                    <div class="prod-img">
                        <div class="prod-img-bg"></div>
                        <div class="prod-hex-glow"></div>
                        <div class="prod-hex"></div>
                        <img class="prod-weapon-icon" src="<?php echo esc_url( $cs_img . '/product-3.png' ); ?>" alt="AWP Dragon Lore">
                        <div class="prod-logo-mark"><svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><polygon points="4,0 8,4 4,8 0,4"/></svg></div>
                        <button class="prod-fav" aria-label="Wishlist"><svg width="14" height="13" viewBox="0 0 14 13" fill="none"><path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg></button>
                    </div>
                    <div class="prod-body">
                        <div class="prod-skin-name">Dragon Lore</div>
                        <div class="prod-weapon-type">AWP</div>
                        <div class="prod-price-row">
                            <span class="prod-price">€4,350.00</span>
                            <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-prod-buy">Buy</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-cut"></div>
</section>

<!-- ════════════════════════════════════════════════════════
     CATEGORIES SECTION
════════════════════════════════════════════════════════ -->
<section class="cats-section" id="cats">
    <div class="hp-sec-header">
        <div>
            <h2 class="hp-sec-title">Shop <span>Categories</span></h2>
        </div>
        <a href="<?php echo esc_url( $shop_url ); ?>" class="hp-btn-view-all">
            View all items <span class="hp-va-arrow">→</span>
        </a>
    </div>

    <?php
    // Пробуем получить категории WooCommerce
    $wc_cats     = [];
    $default_cat = (int) get_option( 'default_product_cat' );
    if ( class_exists( 'WooCommerce' ) ) {
        $wc_cats = get_terms( [
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'exclude'    => $default_cat ?: [],
        ] );
        if ( is_wp_error( $wc_cats ) ) $wc_cats = [];
    }

    // Статические данные категорий (дизайн) с поддержкой WooCommerce-ссылок
    $cat_config = [
        'knives'        => [ 'label' => 'Knives',        'sub' => 'Karambit · Butterfly · M9 Bayonet · Huntsman', 'img' => 'kinfe.png',      'acc' => 'acc-red',    'size' => 'cc-tall',   'hot' => 'Most Wanted', 'hot_color' => '#F5222D', 'grid_class' => 'c-knives' ],
        'gloves'        => [ 'label' => 'Gloves',        'sub' => 'Sport Gloves · Specialist · Hand Wraps · Bloodhound', 'img' => 'gloves.png',     'acc' => 'acc-gold',   'size' => 'cc-tall',   'hot' => '',            'hot_color' => '',        'grid_class' => 'c-gloves' ],
        'sniper-rifles' => [ 'label' => 'Sniper Rifles', 'sub' => 'AWP · SSG 08 · SCAR-20 · G3SG1',                   'img' => 'awp.png',       'acc' => 'acc-blue',   'size' => 'cc-medium', 'hot' => '',            'hot_color' => '',        'grid_class' => 'c-sniper' ],
        'rifles'        => [ 'label' => 'Rifles',        'sub' => 'AK-47 · M4A4 · M4A1-S · FAMAS',                    'img' => 'rifles.png',    'acc' => 'acc-orange', 'size' => 'cc-medium', 'hot' => 'Popular',     'hot_color' => '#FF6B00', 'grid_class' => 'c-rifles' ],
        'machineguns'   => [ 'label' => 'Machineguns',   'sub' => 'M249 · Negev',                                      'img' => 'machineguns.png','acc' => 'acc-teal',   'size' => 'cc-small',  'hot' => '',            'hot_color' => '',        'grid_class' => 'c-mg' ],
        'pistols'       => [ 'label' => 'Pistols',       'sub' => 'Desert Eagle · Glock-18 · USP-S',                   'img' => 'pistol.png',    'acc' => 'acc-purple', 'size' => 'cc-small',  'hot' => '',            'hot_color' => '',        'grid_class' => 'c-pistols' ],
        'smgs'          => [ 'label' => 'SMGs',          'sub' => 'MP9 · UMP-45 · MAC-10',                             'img' => 'smg.png',       'acc' => 'acc-red',    'size' => 'cc-small',  'hot' => '',            'hot_color' => '',        'grid_class' => 'c-smgs' ],
    ];

    // Строим карту slug → ссылка из WooCommerce
    $cat_links = [];
    foreach ( $wc_cats as $term ) {
        $cat_links[ $term->slug ] = get_term_link( $term );
    }
    ?>
    <div class="cats-grid">
        <?php foreach ( $cat_config as $slug => $cfg ) :
            $link = isset( $cat_links[ $slug ] ) && ! is_wp_error( $cat_links[ $slug ] )
                ? $cat_links[ $slug ]
                : add_query_arg( [ 'product_cat' => $slug ], $shop_url );
            $name_size_class = ( $cfg['size'] === 'cc-tall' ) ? 'cc-name-lg'
                : ( ( $cfg['size'] === 'cc-medium' ) ? 'cc-name-md' : 'cc-name-sm' );
        ?>
            <a href="<?php echo esc_url( $link ); ?>" class="cat-card <?php echo esc_attr( $cfg['size'] . ' ' . $cfg['grid_class'] ); ?>">
                <img class="cc-img" src="<?php echo esc_url( $cs_img . '/' . $cfg['img'] ); ?>" alt="<?php echo esc_attr( $cfg['label'] ); ?>">
                <div class="cc-overlay"></div>
                <div class="cc-sweep"></div>
                <div class="cc-accent <?php echo esc_attr( $cfg['acc'] ); ?>"></div>
                <div class="cc-corner-glow"></div>
                <div class="cc-diag"></div>
                <?php if ( $cfg['hot'] ) : ?>
                    <div class="cc-hot" style="background:<?php echo esc_attr( $cfg['hot_color'] ); ?>"><?php echo esc_html( $cfg['hot'] ); ?></div>
                <?php endif; ?>
                <div class="cc-content">
                    <div class="cc-name <?php echo esc_attr( $name_size_class ); ?>"><?php echo esc_html( $cfg['label'] ); ?></div>
                    <div class="cc-sub"><?php echo esc_html( $cfg['sub'] ); ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════
     HOT DROPS SECTION
════════════════════════════════════════════════════════ -->
<section class="hotdrops-section" id="hot-drops">
    <div class="hp-sec-header">
        <div>
            <h2 class="hp-sec-title">Hot Drops <span>Today</span></h2>
        </div>
        <a href="<?php echo esc_url( $shop_url ); ?>" class="hp-btn-view-all">
            View all deals <span class="hp-va-arrow">→</span>
        </a>
    </div>

    <div class="hd-grid">
        <?php
        $hd_products = [];
        if ( class_exists( 'WooCommerce' ) ) {
            // Сначала пробуем featured товары
            $hd_products = wc_get_products( [
                'status'   => 'publish',
                'limit'    => 3,
                'featured' => true,
                'orderby'  => 'date',
                'order'    => 'DESC',
            ] );
            // Fallback: просто последние 3 товара
            if ( empty( $hd_products ) ) {
                $hd_products = wc_get_products( [
                    'status'  => 'publish',
                    'limit'   => 3,
                    'orderby' => 'date',
                    'order'   => 'DESC',
                ] );
            }
        }

        if ( ! empty( $hd_products ) ) {
            $fallback_imgs = [ '/product-1.png', '/product-2.png', '/product-3.png' ];
            foreach ( $hd_products as $i => $product ) {
                cs_render_hd_card( $product, $cs_img . $fallback_imgs[ $i % 3 ] );
            }
        } else {
            // Статический fallback когда товаров нет
            $static_hot = [
                [ 'name' => 'Doppler', 'type' => '★ Karambit', 'price' => '€1,349.00', 'img' => '/product-1.png', 'rarity' => 'pc-gold' ],
                [ 'name' => 'Bloodsport', 'type' => 'AK-47',   'price' => '€185.00',   'img' => '/product-2.png', 'rarity' => 'pc-restricted' ],
                [ 'name' => 'Asiimov',   'type' => 'P90',      'price' => '€278.90',   'img' => '/product-3.png', 'rarity' => '' ],
            ];
            foreach ( $static_hot as $item ) : ?>
                <div class="hd-card <?php echo esc_attr( $item['rarity'] ); ?>">
                    <div class="hd-img-wrap">
                        <div class="prod-img-bg"></div>
                        <div class="prod-hex-glow"></div>
                        <div class="prod-hex"></div>
                        <img class="prod-weapon-icon" src="<?php echo esc_url( $cs_img . $item['img'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>">
                        <button class="hd-fav" aria-label="Wishlist"><svg width="14" height="13" viewBox="0 0 14 13" fill="none"><path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg></button>
                    </div>
                    <div class="hd-body">
                        <div class="hd-skin-name"><?php echo esc_html( $item['name'] ); ?></div>
                        <div class="hd-weapon-type"><?php echo esc_html( $item['type'] ); ?></div>
                        <div class="hd-price-row">
                            <span class="hd-price"><?php echo esc_html( $item['price'] ); ?></span>
                            <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-hd-buy">Buy Now</a>
                        </div>
                    </div>
                </div>
            <?php endforeach;
        }
        ?>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════
     POPULAR CATALOG SECTION
════════════════════════════════════════════════════════ -->
<section class="catalog-section" id="catalog">
    <div class="hp-sec-header">
        <div>
            <h2 class="hp-sec-title">Popular <span>Right Now</span></h2>
        </div>
        <a href="<?php echo esc_url( $shop_url ); ?>" class="hp-btn-view-all">
            View all items <span class="hp-va-arrow">→</span>
        </a>
    </div>

    <div class="catalog-layout">
        <div class="prod-grid">
            <?php
            $pop_products = [];
            if ( class_exists( 'WooCommerce' ) ) {
                $pop_products = wc_get_products( [
                    'status'  => 'publish',
                    'limit'   => 8,
                    'orderby' => 'popularity',
                    'order'   => 'DESC',
                ] );
                if ( empty( $pop_products ) ) {
                    $pop_products = wc_get_products( [
                        'status'  => 'publish',
                        'limit'   => 8,
                        'orderby' => 'date',
                        'order'   => 'DESC',
                    ] );
                }
            }

            if ( ! empty( $pop_products ) ) {
                $fallback_imgs = [ '/product-1.png', '/product-2.png', '/product-3.png' ];
                foreach ( $pop_products as $i => $product ) {
                    cs_render_prod_card( $product, $cs_img . $fallback_imgs[ $i % 3 ] );
                }
            } else {
                // Статический fallback
                $static_pop = [
                    [ 'name' => 'Asiimov',    'type' => 'P90',            'price' => '€278.90',   'img' => '/product-3.png', 'rarity' => 'pc-restricted' ],
                    [ 'name' => 'Bloodsport', 'type' => 'AK-47',          'price' => '€185.00',   'img' => '/product-2.png', 'rarity' => '' ],
                    [ 'name' => 'Doppler',    'type' => '★ Karambit',     'price' => '€1,349.00', 'img' => '/product-1.png', 'rarity' => 'pc-gold' ],
                    [ 'name' => 'Asiimov',    'type' => 'AWP',            'price' => '€89.00',    'img' => '/product-3.png', 'rarity' => '' ],
                    [ 'name' => 'Pandora\'s Box','type'=> '★ Sport Gloves','price'=> '€620.00',  'img' => '/product-2.png', 'rarity' => 'pc-gold' ],
                    [ 'name' => 'Hyper Beast','type' => 'M4A1-S',         'price' => '€52.40',    'img' => '/product-1.png', 'rarity' => '' ],
                    [ 'name' => 'Blaze',      'type' => 'Desert Eagle',   'price' => '€147.00',   'img' => '/product-2.png', 'rarity' => 'pc-gold' ],
                    [ 'name' => 'Tiger Tooth','type' => '★ M9 Bayonet',   'price' => '€412.00',   'img' => '/product-1.png', 'rarity' => 'pc-gold' ],
                ];
                foreach ( $static_pop as $item ) : ?>
                    <div class="prod-card <?php echo esc_attr( $item['rarity'] ); ?>">
                        <div class="prod-img">
                            <div class="prod-img-bg"></div>
                            <div class="prod-hex-glow"></div>
                            <div class="prod-hex"></div>
                            <img class="prod-weapon-icon" src="<?php echo esc_url( $cs_img . $item['img'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>">
                            <div class="prod-logo-mark"><svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><polygon points="4,0 8,4 4,8 0,4"/></svg></div>
                            <button class="prod-fav" aria-label="Wishlist"><svg width="14" height="13" viewBox="0 0 14 13" fill="none"><path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg></button>
                        </div>
                        <div class="prod-body">
                            <div class="prod-skin-name"><?php echo esc_html( $item['name'] ); ?></div>
                            <div class="prod-weapon-type"><?php echo esc_html( $item['type'] ); ?></div>
                            <div class="prod-price-row">
                                <span class="prod-price"><?php echo esc_html( $item['price'] ); ?></span>
                                <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-prod-buy">Buy</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            }
            ?>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════
     BLOG / GUIDES SECTION
════════════════════════════════════════════════════════ -->
<section class="blog-section" id="blog">
    <div class="hp-sec-header">
        <div>
            <h2 class="hp-sec-title">Skin Guides & <span>Market Tips</span></h2>
        </div>
        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="hp-btn-view-all">
            All articles <span class="hp-va-arrow">→</span>
        </a>
    </div>
    <p class="hp-sec-sub">Learn how to choose better skins and avoid overpaying.</p>

    <div class="blog-grid">
        <?php
        $posts = get_posts( [
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'numberposts'    => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );

        if ( ! empty( $posts ) ) :
            foreach ( $posts as $post ) :
                $thumb = get_the_post_thumbnail_url( $post->ID, 'medium_large' );
                $cats  = get_the_category( $post->ID );
                $tag   = $cats ? $cats[0]->name : 'Guide';
                $date  = get_the_date( 'd M Y', $post->ID );
                $img   = $thumb ?: ( $cs_img . '/article-image.png' );
                ?>
                <a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>"
                   class="blog-card" aria-label="<?php echo esc_attr( $post->post_title ); ?>">
                    <div class="blog-card__img-wrap">
                        <img class="blog-card__img"
                             src="<?php echo esc_url( $img ); ?>"
                             alt="<?php echo esc_attr( $post->post_title ); ?>"
                             loading="lazy">
                        <span class="blog-card__cat-badge"><?php echo esc_html( $tag ); ?></span>
                    </div>
                    <div class="blog-card__body">
                        <h3 class="blog-card__title"><?php echo esc_html( $post->post_title ); ?></h3>
                        <div class="blog-card__footer">
                            <span class="blog-card__date"><?php echo esc_html( $date ); ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach;
        else :
            // Статический fallback
            $static_posts = [
                [ 'tag' => 'Knives',      'title' => 'Best CS2 Knives to Buy in 2026' ],
                [ 'tag' => 'Condition',   'title' => 'Factory New vs Field-Tested: What to Choose?' ],
                [ 'tag' => 'Price Guide', 'title' => 'P90 Asiimov Price Guide' ],
            ];
            foreach ( $static_posts as $item ) : ?>
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"
                   class="blog-card" aria-label="<?php echo esc_attr( $item['title'] ); ?>">
                    <div class="blog-card__img-wrap">
                        <img class="blog-card__img"
                             src="<?php echo esc_url( $cs_img . '/article-image.png' ); ?>"
                             alt="<?php echo esc_attr( $item['title'] ); ?>"
                             loading="lazy">
                        <span class="blog-card__cat-badge"><?php echo esc_html( $item['tag'] ); ?></span>
                    </div>
                    <div class="blog-card__body">
                        <h3 class="blog-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
                        <div class="blog-card__footer">
                            <span class="blog-card__date">Cyberskins Blog</span>
                        </div>
                    </div>
                </a>
            <?php endforeach;
        endif;
        ?>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════
     HOW IT WORKS
════════════════════════════════════════════════════════ -->
<section class="hiw-section" id="how-it-works">
    <div class="hp-sec-header">
        <div>
            <h2 class="hp-sec-title">How It <span>Works</span></h2>
        </div>
    </div>

    <div class="hiw-line"></div>

    <div class="hiw-grid">
        <div class="hiw-step">
            <div class="hiw-node">
                <div class="hiw-node-pulse"></div>
                <div class="hiw-node-ring"></div>
                <span class="hiw-icon"><svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="7.5" cy="7.5" r="5.5" stroke="currentColor" stroke-width="1.5"/><path d="M13 13L16.5 16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
                <span class="hiw-num">1</span>
            </div>
            <div class="hiw-title">Browse &amp; Filter</div>
            <div class="hiw-desc">Search by weapon, rarity, exterior or price. Find exactly what you want in seconds.</div>
        </div>
        <div class="hiw-step">
            <div class="hiw-node">
                <div class="hiw-node-pulse"></div>
                <div class="hiw-node-ring"></div>
                <span class="hiw-icon"><svg width="18" height="16" viewBox="0 0 18 16" fill="none"><path d="M1 1H3L5.5 11H14L16 5H4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="7" cy="14" r="1.5" fill="currentColor"/><circle cx="12.5" cy="14" r="1.5" fill="currentColor"/></svg></span>
                <span class="hiw-num">2</span>
            </div>
            <div class="hiw-title">Add to Cart</div>
            <div class="hiw-desc">Select your skin, check float value and screenshots, then add it to your cart.</div>
        </div>
        <div class="hiw-step">
            <div class="hiw-node">
                <div class="hiw-node-pulse"></div>
                <div class="hiw-node-ring"></div>
                <span class="hiw-icon"><svg width="20" height="15" viewBox="0 0 20 15" fill="none"><rect x="1" y="1" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M1 5.5H19" stroke="currentColor" stroke-width="1.5"/><path d="M4 9.5H7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
                <span class="hiw-num">3</span>
            </div>
            <div class="hiw-title">Pay Securely</div>
            <div class="hiw-desc">Checkout with card, crypto or balance. All prices in euros, no hidden fees.</div>
        </div>
        <div class="hiw-step">
            <div class="hiw-node">
                <div class="hiw-node-pulse"></div>
                <div class="hiw-node-ring"></div>
                <span class="hiw-icon"><svg width="13" height="20" viewBox="0 0 13 20" fill="none"><path d="M8 1L1 11H7L5 19L13 8H7L8 1Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span>
                <span class="hiw-num">4</span>
            </div>
            <div class="hiw-title">Instant Delivery</div>
            <div class="hiw-desc">Skin lands in your CS2 inventory in under 60 seconds. No bots, no wait.</div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════
     CTA BANNER
════════════════════════════════════════════════════════ -->
<section class="cta-section" id="cta">
    <div class="cta-inner">
        <h2 class="cta-title">Find Your Next CS2<br>Skin in Seconds</h2>
        <p class="cta-sub">Search by weapon, rarity, price or exterior — and buy securely with euro pricing.</p>
        <form class="cta-search" id="ctaSearchForm" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="hidden" name="post_type" value="product">
            <input type="text" name="s" placeholder="Search AK-47, Karambit, P90…" aria-label="Search skins">
            <button type="submit" class="cta-search-btn">Search</button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
