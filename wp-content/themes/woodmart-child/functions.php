<?php
add_filter('jpeg_quality', function($quality) {
    return 90; // По умолчанию 82
});

// ============================================================
// 1. БАЗОВЫЕ НАСТРОЙКИ ТЕМЫ И ПЕРЕХВАТ АССЕТОВ
// ============================================================

// Перенаправление запросов к woodmart на правильные пути
add_filter('theme_file_uri', 'fix_woodmart_assets_path', 10, 3);
add_filter('stylesheet_directory_uri', 'fix_woodmart_assets_path', 10, 3);
add_filter('template_directory_uri', 'fix_woodmart_assets_path', 10, 3);

function fix_woodmart_assets_path($uri, $file = '', $theme = '') {
    if (strpos($uri, '/themes/woodmart/') !== false) {
        $filename = basename($uri);
        $theme_path = str_replace(home_url(), ABSPATH, $uri);
        if (!file_exists($theme_path)) {
            $uploads_dir = wp_upload_dir();
            $new_path = $uploads_dir['baseurl'] . '/2026/04/' . $filename;
            if (file_exists($uploads_dir['basedir'] . '/2026/04/' . $filename)) {
                return $new_path;
            }
        }
    }
    return $uri;
}

// Перехватываем 404 и перенаправляем на правильные пути
add_action('init', 'catch_woodmart_404_assets');
function catch_woodmart_404_assets() {
    if (is_admin()) return;
    
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    
    if (strpos($request_uri, '/wp-content/themes/woodmart/') !== false) {
        $filename = basename($request_uri);
        $uploads_dir = wp_upload_dir();
        $upload_path = $uploads_dir['basedir'] . '/2026/04/' . $filename;
        
        if (file_exists($upload_path)) {
            $redirect_url = $uploads_dir['baseurl'] . '/2026/04/' . $filename;
            wp_redirect($redirect_url, 301);
            exit;
        }
    }
}

// Фикс для CSS файлов
add_action('wp_loaded', 'fix_woodmart_css_paths');
function fix_woodmart_css_paths() {
    if (is_admin()) return;
    
    ob_start(function($buffer) {
        $buffer = str_replace('url(../weapon-card--', 'url(/wp-content/uploads/2026/04/weapon-card--', $buffer);
        $buffer = str_replace('url(../img/', 'url(/wp-content/uploads/2026/04/', $buffer);
        $buffer = str_replace('/wp-content/themes/woodmart/img/', '/wp-content/uploads/2026/04/', $buffer);
        $buffer = str_replace('/wp-content/themes/woodmart/weapon-card--', '/wp-content/uploads/2026/04/weapon-card--', $buffer);
        return $buffer;
    });
}

// Регистрируем правильные пути для скриптов и стилей
add_action('wp_enqueue_scripts', 'fix_woodmart_scripts_paths', 100);
function fix_woodmart_scripts_paths() {
    if (!file_exists(get_template_directory() . '/js/main.js')) {
        wp_dequeue_script('woodmart-main');
        wp_dequeue_script('woodmart-shop');
        wp_dequeue_script('woodmart-product');
    }
}

// Копируем недостающие файлы из uploads в нужные места (однократно)
add_action('init', 'copy_missing_woodmart_assets');
function copy_missing_woodmart_assets() {
    if (get_option('woodmart_assets_copied')) return;
    
    $uploads_dir = wp_upload_dir();
    $woodmart_img_dir = get_template_directory() . '/img/';
    $woodmart_css_dir = get_template_directory() . '/css/parts/';
    
    if (!file_exists($woodmart_img_dir)) wp_mkdir_p($woodmart_img_dir);
    if (!file_exists($woodmart_css_dir)) wp_mkdir_p($woodmart_css_dir);
    
    $files_to_copy = [
        'logotype.svg' => $uploads_dir['basedir'] . '/2026/04/logotype.svg',
        'basket.svg' => $uploads_dir['basedir'] . '/2026/04/basket.svg',
        'cover-blog.png' => $uploads_dir['basedir'] . '/2026/04/cover-blog.png',
        'weapon-card--immortal.png' => $uploads_dir['basedir'] . '/2026/04/weapon-card--immortal.png',
        'weapon-card--legendary.png' => $uploads_dir['basedir'] . '/2026/04/weapon-card--legendary.png',
        'weapon-card--exceedingly.png' => $uploads_dir['basedir'] . '/2026/04/weapon-card--exceedingly.png',
        'weapon-card--rare.png' => $uploads_dir['basedir'] . '/2026/04/weapon-card--rare.png',
    ];
    
    foreach ($files_to_copy as $dest_name => $source_path) {
        if (file_exists($source_path)) {
            copy($source_path, $woodmart_img_dir . $dest_name);
        }
    }
    
    update_option('woodmart_assets_copied', true);
}

// Переопределяем приоритет загрузки стилей
add_action('wp_enqueue_scripts', 'woodmart_child_override_styles', 999);
function woodmart_child_override_styles() {
    wp_enqueue_style('woodmart-parent', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('woodmart-child', get_stylesheet_directory_uri() . '/style.css', array('woodmart-parent'), '1.0.0');
    
    if (file_exists(get_stylesheet_directory() . '/assets/css/custom.css')) {
        wp_enqueue_style('woodmart-custom', get_stylesheet_directory_uri() . '/assets/css/custom.css', array('woodmart-child'), '1.0.0');
    }
}

// Включение сессий для вишлиста
if (!session_id() && !headers_sent()) {
    session_start();
}

// ============================================================
// 2. ПОДКЛЮЧЕНИЕ СТИЛЕЙ И СКРИПТОВ
// ============================================================

function artfolio_assets() {
    $child_uri = get_stylesheet_directory_uri();
    
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');

    // Cyberskins шрифты — глобально (нужны в header/footer на всех страницах)
    wp_enqueue_style(
        'cyberskins-fonts',
        'https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Barlow+Condensed:ital,wght@0,400;0,600;0,700;0,800;1,700&family=Manrope:wght@400;500;600&display=swap',
        array(),
        null
    );

    $css_files = ['reset', 'style', 'live-fx', 'ticker', 'shop', 'product', 'popups', 'about', 'faq', 'blog', 'article', 'discount', 'pages', 'search', 'wishlist', 'cart', 'custom', 'layout', 'contact', 'login'];
    $css_ver = '1.1.' . date('ymd');
    foreach ($css_files as $css_file) {
        wp_enqueue_style('artfolio-' . $css_file, $child_uri . '/css/' . $css_file . '.css', array(), $css_ver);
    }
    
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true);
    
    $js_files = ['main', 'live-fx', 'ticker', 'store', 'popups', 'shop', 'product', 'blog', 'discount', 'layout'];
    foreach ($js_files as $js_file) {
        wp_enqueue_script('artfolio-' . $js_file . '-js', $child_uri . '/js/' . $js_file . '.js', array('jquery'), '1.0.0', true);
    }
    
    wp_localize_script('artfolio-shop-js', 'sfAjax', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'shopNonce' => wp_create_nonce('sf_shop_filter'),
        'searchNonce' => wp_create_nonce('sf_search_nonce'),
        'wcNonce' => wp_create_nonce('wc_store_api'),
    ]);
    // ДОБАВЬТЕ ЭТУ ЛОКАЛИЗАЦИЮ ДЛЯ ПОИСКА
    wp_localize_script('artfolio-main-js', 'sfSearch', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('sf_search_nonce'),
        'shopUrl' => function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'),
    ]);
    wp_localize_script('artfolio-store-js', 'sfStore', [
        'ajaxUrl'      => admin_url('admin-ajax.php'),
        'wishNonce'    => wp_create_nonce('woodmart_wishlist_nonce'),
        'removeNonce'  => wp_create_nonce('sf_remove_cart_item'),
        'themeUrl'     => get_stylesheet_directory_uri(),
    ]);
}
add_action('wp_enqueue_scripts', 'artfolio_assets', 999);

// ============================================================
// 2b. ГЛАВНАЯ СТРАНИЦА — cyberskins стили и скрипты
// ============================================================

add_action('wp_enqueue_scripts', 'artfolio_home_assets', 999);
function artfolio_home_assets() {
    if ( ! is_front_page() ) return;

    $child_uri = get_stylesheet_directory_uri();

    // Шрифты cyberskins — уже загружены глобально через artfolio_assets (cyberskins-fonts)
    // Повторный enqueue с тем же handle безопасен — WordPress не дублирует
    wp_enqueue_style( 'cyberskins-fonts' );

    // CSS главной страницы (после reset и базового style)
    wp_enqueue_style(
        'cs-home',
        $child_uri . '/css/home.css',
        [ 'artfolio-reset', 'artfolio-style' ],
        '1.1.0'
    );

    // JS главной страницы (в footer, без зависимостей от jQuery)
    wp_enqueue_script(
        'cs-home-js',
        $child_uri . '/js/home.js',
        [],
        '1.1.0',
        true
    );
}

// ============================================================
// 3. РЕГИСТРАЦИЯ МЕНЮ
// ============================================================

function artfolio_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'artfolio'),
        'footer' => __('Footer Menu', 'artfolio'),
        'footer_left' => __('Footer Menu Left', 'artfolio'),
        'footer_right' => __('Footer Menu Right', 'artfolio'),
    ));
}
add_action('after_setup_theme', 'artfolio_menus');

add_action('wp_footer', function() { ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof initSkinTicker === 'function') initSkinTicker();
});
</script>
<?php });

// ============================================================
// 4. ШАБЛОН ELEMENTOR ДЛЯ ТОВАРОВ
// ============================================================

// Discount page — override Elementor with our PHP template (priority 25 > Elementor's 11)
add_filter('template_include', 'cs_discount_page_template', 25);
function cs_discount_page_template($template) {
    if (is_page('discount')) {
        $custom = get_stylesheet_directory() . '/page-discount.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}

// Contact page — override Elementor with our PHP template
add_filter('template_include', 'cs_contact_page_template', 25);
function cs_contact_page_template($template) {
    if (is_page('contact-us')) {
        $custom = get_stylesheet_directory() . '/page-contact-us.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}

// Wishlist page — override Elementor with our PHP template (priority 25 > Elementor's 11).
// The page (slug "wishlist") had the wishlist markup baked into Elementor data;
// this renders our compact-hero + prod-card layout instead. The functional core
// (sf_wishlist localStorage + store.js renderWishlistPage) is unchanged.
add_filter('template_include', 'cs_wishlist_page_template', 25);
function cs_wishlist_page_template($template) {
    if (is_page('wishlist')) {
        $custom = get_stylesheet_directory() . '/page-wishlist.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}

// Blog archive — override Elementor with our home.php (is_home() = Posts Page)
add_filter('template_include', 'cs_blog_archive_template', 25);
function cs_blog_archive_template($template) {
    if (is_home()) {
        $custom = get_stylesheet_directory() . '/home.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}

// ============================================================
// CART HERO — injected before WooCommerce cart content
// ============================================================
add_action('woocommerce_before_cart', 'cs_cart_hero', 5);
function cs_cart_hero() {
    // Compact hero (About Us style): title + description only.
    // No eyebrow label, no min-height, centered.
    ?>
    <section class="cart-hero" aria-label="Cart">
        <div class="container cart-hero__inner">
            <h1 class="cart-hero__heading">Your <em>Cart</em></h1>
            <p class="cart-hero__text">Review your CS2 skins, update quantities and apply coupons before heading to a secure checkout.</p>
        </div>
    </section>
    <?php
}


// ============================================================
// FAST CART REMOVE — instant × on the cart page
// ============================================================
// WooCommerce's native remove handler GETs the ENTIRE cart page HTML (a full
// themed render) and blocks the form with a spinner until it returns — slow on
// this heavy theme. We take over in the CAPTURE phase (so WC's bubble handler
// never runs), remove the row instantly, and refresh only the totals via the
// lightweight sf_remove_cart_item AJAX. Qty / coupon / Update cart stay native.
add_action('wp_footer', 'cs_fast_cart_remove');
function cs_fast_cart_remove() {
    if (!function_exists('is_cart') || !is_cart()) return;
    ?>
    <script>
    (function() {
        var AJAX  = '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';
        var NONCE = '<?php echo wp_create_nonce("sf_remove_cart_item"); ?>';

        function keyFromHref(href) {
            if (!href) return '';
            try {
                return new URL(href, window.location.origin).searchParams.get('remove_item') || '';
            } catch (e) {
                var m = /[?&]remove_item=([^&]+)/.exec(href);
                return m ? decodeURIComponent(m[1]) : '';
            }
        }

        document.addEventListener('click', function(e) {
            var a = e.target.closest('a.remove');
            if (!a || !a.closest('.woocommerce-cart-form')) return;
            var key = keyFromHref(a.getAttribute('href'));
            if (!key) return; // can't parse → let WooCommerce handle it natively

            e.preventDefault();
            e.stopImmediatePropagation(); // stop WC's slow native remove handler

            var row = a.closest('.cs-cart-item, .woocommerce-cart-form__cart-item');

            // Optimistic: the row disappears immediately.
            if (row) {
                row.style.transition = 'opacity .15s ease, transform .15s ease';
                row.style.opacity = '0';
                row.style.transform = 'translateX(8px)';
                setTimeout(function() { if (row.parentNode) row.remove(); }, 150);
            }

            var body = new FormData();
            body.append('action', 'sf_remove_cart_item');
            body.append('cart_item_key', key);
            body.append('nonce', NONCE);

            fetch(AJAX, { method: 'POST', body: body, credentials: 'same-origin' })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    if (!res || !res.success) { window.location.reload(); return; }
                    // Last item gone → reload so the empty-cart template shows.
                    if (res.data.is_empty) { window.location.reload(); return; }
                    // Refresh just the totals block.
                    if (res.data.totals_html) {
                        var totals = document.querySelector('.cart_totals');
                        if (totals) {
                            var tmp = document.createElement('div');
                            tmp.innerHTML = res.data.totals_html;
                            var fresh = tmp.querySelector('.cart_totals') || tmp.firstElementChild;
                            if (fresh) totals.replaceWith(fresh);
                        }
                    }
                    if (typeof window.csSetBadge === 'function') window.csSetBadge(res.data.count || 0);
                })
                .catch(function() { window.location.reload(); });
        }, true); // capture phase
    })();
    </script>
    <?php
}

// ============================================================
// WISHLIST HERO — injected before Woodmart wishlist content
// ============================================================
add_action('woodmart_before_wishlist_loop', 'cs_wishlist_hero', 5);
add_action('woocommerce_before_wishlist_table', 'cs_wishlist_hero', 5);
function cs_wishlist_hero() {
    static $cs_wl_hero_done = false;
    if ($cs_wl_hero_done) return;
    $cs_wl_hero_done = true;
    ?>
    <section class="wishlist-hero" aria-label="Wishlist">
        <div class="container wishlist-hero__inner">
            <h1 class="wishlist-hero__heading">Your <em>Wishlist</em></h1>
            <p class="wishlist-hero__text">Save your favorite CS2 skins and return to them when you are ready to buy.</p>
        </div>
    </section>
    <?php
}


add_action('template_include', 'use_elementor_template_for_products', 999);

function use_elementor_template_for_products($template) {
    if (is_singular('product')) {
        $custom_template = get_stylesheet_directory() . '/woocommerce/single-product.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template;
}

// ============================================================
// SHORTCODES: cs_float_bar, cs_spec
// Usage:
//   [cs_float_bar value="0.234"]
//   [cs_spec label="Exterior" value="Field-Tested"]
// Set via product Custom Fields: _cs_float and _cs_specs
// ============================================================
add_shortcode('cs_float_bar', 'cs_render_float_bar');
function cs_render_float_bar($atts) {
    $a = shortcode_atts(['value' => ''], $atts, 'cs_float_bar');
    $v = (float) $a['value'];
    if ($v <= 0 || $v > 1) return '';

    // CS2 wear zones: FN 0–0.07, MW 0.07–0.15, FT 0.15–0.38, WW 0.38–0.45, BS 0.45–1
    if ($v < 0.07)        { $zone = 'fn'; $label = 'Factory New'; }
    elseif ($v < 0.15)    { $zone = 'mw'; $label = 'Minimal Wear'; }
    elseif ($v < 0.38)    { $zone = 'ft'; $label = 'Field-Tested'; }
    elseif ($v < 0.45)    { $zone = 'ww'; $label = 'Well-Worn'; }
    else                  { $zone = 'bs'; $label = 'Battle-Scarred'; }

    $pct = min(100, round($v * 100, 1));

    ob_start(); ?>
<div class="cs-float cs-float--<?php echo esc_attr($zone); ?>">
    <div class="cs-float__top">
        <span class="cs-float__label"><?php echo esc_html($label); ?></span>
        <span class="cs-float__value"><?php echo esc_html(number_format($v, 4)); ?></span>
    </div>
    <div class="cs-float__track" role="progressbar" aria-valuenow="<?php echo esc_attr($pct); ?>" aria-valuemin="0" aria-valuemax="100">
        <div class="cs-float__zones">
            <span class="cs-float__zone cs-float__zone--fn"></span>
            <span class="cs-float__zone cs-float__zone--mw"></span>
            <span class="cs-float__zone cs-float__zone--ft"></span>
            <span class="cs-float__zone cs-float__zone--ww"></span>
            <span class="cs-float__zone cs-float__zone--bs"></span>
        </div>
        <span class="cs-float__pointer" style="left:<?php echo esc_attr($pct); ?>%"></span>
    </div>
</div>
<?php
    return ob_get_clean();
}

add_shortcode('cs_spec', 'cs_render_spec');
function cs_render_spec($atts) {
    $a = shortcode_atts(['label' => '', 'value' => ''], $atts, 'cs_spec');
    if (empty($a['label']) && empty($a['value'])) return '';
    ob_start(); ?>
<div class="cs-spec-row">
    <span class="cs-spec-row__label"><?php echo esc_html($a['label']); ?></span>
    <span class="cs-spec-row__value"><?php echo esc_html($a['value']); ?></span>
</div>
<?php
    return ob_get_clean();
}

// ============================================================
// 5. ШОРТКОД ДЛЯ HERO КАРТОЧКИ
// ============================================================

add_shortcode('hero_product_card', 'hero_product_card_shortcode');

function hero_product_card_shortcode($atts) {
    $atts = shortcode_atts(['product_id' => 0, 'button_text' => 'Buy Now'], $atts);
    $product_id = intval($atts['product_id']);
    $button_text = esc_html($atts['button_text']);
    
    if (!$product_id || !class_exists('WooCommerce')) return '<div class="hero__card-placeholder">Product not found</div>';
    $product = wc_get_product($product_id);
    if (!$product) return '<div class="hero__card-placeholder">Product not found</div>';
    
    $product_name = $product->get_name();
    $product_price = $product->get_price();
    $product_img = wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_single');
    $product_url = get_permalink($product_id);
    
    ob_start(); ?>
    <div class="hero__card">
        <div class="hero__card-bg"><svg class="hero__card-border" viewBox="0 0 252 178"><path d="M251 1V119H98V177H1V1H251Z" stroke="white" stroke-opacity="0.07" stroke-width="1.5"/></svg></div>
        <?php if ($product_img) : ?><img class="hero__card-weapon" src="<?php echo esc_url($product_img); ?>" alt="<?php echo esc_attr($product_name); ?>"><?php endif; ?>
        <div class="hero__card-info">
            <h3 class="hero__card-name"><?php echo esc_html($product_name); ?></h3>
            <p class="hero__card-delivery">Delivery time: instantly</p>
            <p class="hero__card-price">from<br>$<?php echo esc_html($product_price); ?></p>
        </div>
        <a href="<?php echo esc_url($product_url); ?>" class="btn btn--green hero__card-cta">
            <span class="btn__text"><?php echo $button_text; ?></span>
            <svg class="btn__arrow" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="1.5"/></svg>
        </a>
    </div>
    <?php return ob_get_clean();
}

// ============================================================
// 6. WOOCOMMERCE НАСТРОЙКИ
// ============================================================

// Удаляем пункт "Адреса" из меню личного кабинета
add_filter('woocommerce_account_menu_items', function($menu_links) {
    unset($menu_links['edit-address']);
    return $menu_links;
}, 999);

// ============================================================
// 7. CSS ДЛЯ HERO КАРТОЧКИ
// ============================================================

add_action('wp_head', function() { ?>
<style>
.hero__card{position:absolute;right:0;top:50%;transform:translateY(-45%);z-index:3;width:252px;height:178px;filter:drop-shadow(-8px 8px 17px rgba(0,0,0,0.28))}
.hero__card-bg{position:absolute;inset:0;background-color:rgba(255,255,255,0.05);backdrop-filter:blur(17.5px);clip-path:polygon(0 0,100% 0,100% 67.4%,39.3% 67.4%,39.3% 100%,0 100%)}
.hero__card-weapon{position:absolute;right:-60px;top:50%;transform:translateY(-60%);width:220px;height:auto;filter:drop-shadow(0 8px 32px rgba(200,80,80,0.5));animation:floatKnife 4s ease-in-out infinite}
@keyframes floatKnife{0%,100%{transform:translateY(-60%) rotate(-8deg)}50%{transform:translateY(-65%) rotate(-5deg)}}
.hero__card-info{position:absolute;left:24px;top:24px}
.hero__card-name{font-family:'Bebas Neue',sans-serif;font-size:30px;line-height:1;color:#fff;margin-bottom:8px}
.hero__card-price{font-family:'Bebas Neue',sans-serif;font-size:20px;color:#bef970}
.hero__card-cta{position:absolute;left:107px;right:0;bottom:0;height:50px;clip-path:polygon(0 0,calc(100% - 14px) 0,100% 14px,100% 100%,0 100%);background:#99ee2d;color:#111;display:flex;align-items:center;justify-content:center;text-decoration:none}
@media (max-width:768px){.hero__card{width:200px;height:148px;right:16px;top:16px;transform:none}.hero__card-weapon{width:160px;right:-40px}.hero__card-cta{left:76px;height:40px;font-size:13px}}
</style>
<?php });

// ============================================================
// 8. CONTACT FORM 7 НАСТРОЙКИ
// ============================================================

add_action('wpcf7_before_send_mail', function($contact_form) {
    $submission = WPCF7_Submission::get_instance();
    if ($submission) {
        $posted_data = $submission->get_posted_data();
        $email = sanitize_email($posted_data['cp-email'] ?? '');
        if ($email) {
            $mail = $contact_form->prop('mail');
            $mail['reply-to'] = $email;
            $contact_form->set_properties(array('mail' => $mail));
        }
    }
}, 10, 1);

// ============================================================
// 9. SINGLE POST WIDGET
// ============================================================

add_shortcode('sf_article_content', 'sf_render_article_content');

function sf_render_article_content($atts) {
    if (!is_singular('post') && !in_the_loop()) return '';
 
    $post_id = get_the_ID();
    if (!$post_id) return '';
 
    $title    = get_the_title($post_id);
    $content  = apply_filters('the_content', get_the_content(null, false, $post_id));
    $excerpt  = get_the_excerpt($post_id);
    $date     = get_the_date('F j, Y', $post_id);
    $img      = get_the_post_thumbnail_url($post_id, 'large') ?: '';
    $cats     = wp_get_post_categories($post_id, ['fields' => 'all']);
    $cat_name = !empty($cats) ? $cats[0]->name : '';
    $cat_slug = !empty($cats) ? $cats[0]->slug : '';
    $cat_url  = !empty($cats) ? get_category_link($cats[0]->term_id) : '#';
    $words    = str_word_count(strip_tags(get_the_content(null, false, $post_id)));
    $read     = max(1, round($words / 200)) . ' min read';
    $blog_url = get_post_type_archive_link('post') ?: home_url('/blog/');
 
    ob_start();
    ?>
    <section class="article-hero" aria-label="Article header">
      <div class="container">
        <div class="article-hero__inner">
          <nav class="article-hero__breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span class="article-hero__breadcrumb-sep" aria-hidden="true">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
            </span>
            <a href="<?php echo esc_url($blog_url); ?>">Blog</a>
            <span class="article-hero__breadcrumb-sep" aria-hidden="true">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
            </span>
            <span><?php echo esc_html($cat_name ?: $title); ?></span>
          </nav>
          <?php if ($cat_name) : ?>
          <div class="article-hero__cat">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7v8l9-12h-7z"/></svg>
            <a href="<?php echo esc_url($cat_url); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html($cat_name); ?></a>
          </div>
          <?php endif; ?>
          <h1 class="article-hero__h1"><?php echo esc_html($title); ?></h1>
          <?php if ($excerpt) : ?>
          <p class="article-hero__intro"><?php echo esc_html($excerpt); ?></p>
          <?php endif; ?>
          <div class="article-hero__meta">
            <span><?php echo esc_html($date); ?></span>
            <span class="article-hero__meta-sep" aria-hidden="true"></span>
            <span><?php echo esc_html($read); ?></span>
            <?php if ($cat_name) : ?>
            <span class="article-hero__meta-sep" aria-hidden="true"></span>
            <span><?php echo esc_html($cat_name); ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
    <?php if ($img) : ?>
    <div class="article-cover">
      <div class="container">
        <img class="article-cover__img" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($title); ?>" loading="eager">
      </div>
    </div>
    <?php endif; ?>
    <div class="article-layout container">
      <article class="article-body entry-content">
        <?php echo $content; ?>
      </article>
      <aside class="article-sidebar" aria-label="Article sidebar">
        <nav class="article-toc" aria-label="Table of contents" id="sfTocNav">
          <div class="article-toc__label">In this article</div>
          <ul class="article-toc__list" id="sfTocList"></ul>
        </nav>
        <div class="article-promo">
          <div class="article-promo__title">Ready to buy?</div>
          <p class="article-promo__text">Browse CS2 skins — instant delivery via Steam.</p>
          <a href="<?php echo esc_url(home_url('/shop/')); ?>" class="btn btn--green" style="display:flex;align-items:center;justify-content:center;gap:8px;width:100%;height:44px;background:#99ee2d;color:#111;font-weight:700;font-size:13px;letter-spacing:.06em;text-transform:uppercase;text-decoration:none;clip-path:polygon(0 0,calc(100% - 9px) 0,100% 9px,100% 100%,0 100%);">
            Shop Now
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </aside>
    </div>
    <?php
    $related = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => [$post_id],
        'cat'            => !empty($cats) ? $cats[0]->term_id : 0,
        'orderby'        => 'rand',
    ]);
    if ($related->have_posts()) :
    ?>
    <section class="article-related" aria-labelledby="sfRelatedTitle">
      <div class="container">
        <div class="article-related__eyebrow">You may also like</div>
        <h2 class="article-related__title" id="sfRelatedTitle">More Articles</h2>
        <div class="article-related__grid">
          <?php while ($related->have_posts()) : $related->the_post();
            $r_id    = get_the_ID();
            $r_url   = get_permalink();
            $r_title = get_the_title();
            $r_img   = get_the_post_thumbnail_url($r_id, 'medium_large') ?: '';
            $r_exc   = get_the_excerpt();
            $r_date  = get_the_date('M Y');
            $r_cats  = wp_get_post_categories($r_id, ['fields' => 'names']);
            $r_cat   = !empty($r_cats) ? $r_cats[0] : '';
          ?>
          <a href="<?php echo esc_url($r_url); ?>" class="blog-card" aria-label="<?php echo esc_attr($r_title); ?>">
            <div class="blog-card__img-wrap">
              <?php if ($r_img) : ?>
              <img class="blog-card__img" src="<?php echo esc_url($r_img); ?>" alt="<?php echo esc_attr($r_title); ?>" loading="lazy">
              <?php endif; ?>
              <?php if ($r_cat) : ?>
              <span class="blog-card__cat-badge"><?php echo esc_html($r_cat); ?></span>
              <?php endif; ?>
            </div>
            <div class="blog-card__body">
              <h3 class="blog-card__title"><?php echo esc_html($r_title); ?></h3>
              <?php if ($r_exc) : ?>
              <p class="blog-card__text"><?php echo esc_html(wp_trim_words($r_exc, 16, '...')); ?></p>
              <?php endif; ?>
              <div class="blog-card__footer">
                <span class="blog-card__date"><?php echo esc_html($r_date); ?></span>
                <span class="blog-card__cta" aria-hidden="true">
                  Read
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
              </div>
            </div>
          </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
    <?php
    return ob_get_clean();
}

// Регистрируем CSS для страниц статей
add_action('wp_enqueue_scripts', function() {
    if (is_singular('post')) {
        wp_enqueue_style('artfolio-article', get_stylesheet_directory_uri() . '/css/article.css', ['artfolio-main-style'], '1.0.0');
    }
}, 1001);

// FAQ page JS (accordion + tabs)
add_action('wp_enqueue_scripts', function() {
    if ( ! is_page_template('page-faq.php') ) return;
    wp_enqueue_script(
        'artfolio-faq-js',
        get_stylesheet_directory_uri() . '/js/faq.js',
        [],
        '1.0.0',
        true
    );
}, 1001);

// ============================================================
// 10. AJAX ОБРАБОТЧИКИ (ВСЕ В ОДНОМ МЕСТЕ!)
// ============================================================

// AJAX добавление в корзину с поддержкой кастомной цены
add_action('wp_ajax_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');
add_action('wp_ajax_nopriv_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');

function woocommerce_ajax_add_to_cart() {
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $custom_price = floatval($_POST['custom_price'] ?? 0);
    $custom_condition = sanitize_text_field($_POST['custom_condition'] ?? '');
    
    if (!$product_id) {
        wp_send_json_error('No product ID');
        return;
    }
    
    // Если передана кастомная цена
    if ($custom_price > 0) {
        // Сохраняем кастомную цену в сессию для этого товара
        $cart_item_data = array(
            'custom_price' => $custom_price,
            'custom_condition' => $custom_condition,
            '_custom_price_set' => true
        );
        
        $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity, 0, array(), $cart_item_data);
        
        if ($cart_item_key) {
            // Обновляем цену в корзине
            foreach (WC()->cart->get_cart() as $item_key => $item) {
                if ($item_key === $cart_item_key) {
                    $item['data']->set_price($custom_price);
                    break;
                }
            }
            // Пересчитываем корзину
            WC()->cart->calculate_totals();
            
            // Возвращаем обновленные данные
            wp_send_json_success([
                'count' => WC()->cart->get_cart_contents_count(),
                'total' => WC()->cart->get_total(false)
            ]);
        } else {
            wp_send_json_error('Cannot add to cart');
        }
    } else {
        // Обычное добавление
        if (WC()->cart->add_to_cart($product_id, $quantity)) {
            WC()->cart->calculate_totals();
            wp_send_json_success([
                'count' => WC()->cart->get_cart_contents_count(),
                'total' => WC()->cart->get_total(false)
            ]);
        } else {
            wp_send_json_error('Cannot add to cart');
        }
    }
}

// Фильтр для сохранения кастомной цены в корзине
add_filter('woocommerce_add_cart_item_data', 'add_custom_price_to_cart_item_data', 10, 2);
function add_custom_price_to_cart_item_data($cart_item_data, $product_id) {
    if (isset($_POST['custom_price']) && $_POST['custom_price'] > 0) {
        $cart_item_data['custom_price'] = floatval($_POST['custom_price']);
        $cart_item_data['custom_condition'] = sanitize_text_field($_POST['custom_condition'] ?? '');
        $cart_item_data['_custom_price_set'] = true;
    }
    return $cart_item_data;
}

// Установка кастомной цены для товара в корзине
add_action('woocommerce_before_calculate_totals', 'set_custom_price_in_cart', 10, 1);
function set_custom_price_in_cart($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;
    
    foreach ($cart->get_cart() as $cart_item) {
        if (!empty($cart_item['custom_price']) && !empty($cart_item['_custom_price_set'])) {
            $cart_item['data']->set_price(floatval($cart_item['custom_price']));
        }
    }
}

// Получение содержимого корзины
add_action('wp_ajax_get_cart_contents', 'get_cart_contents_ajax');
add_action('wp_ajax_nopriv_get_cart_contents', 'get_cart_contents_ajax');

function get_cart_contents_ajax() {
    if (!check_ajax_referer('cart_contents_nonce', 'nonce', false)) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    
    if (!WC()->cart) {
        wp_send_json_success([
            'items' => [],
            'total' => 0,
            'count' => 0,
        ]);
        return;
    }

    // NB: no calculate_totals() here — the popup computes the total client-side
    // from unit price * qty, so we skip the expensive recalculation for speed.
    $cart_items   = [];
    $manual_total = 0;

    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $product       = $cart_item['data'];
        $item_price    = (float) $product->get_price();
        $item_quantity = $cart_item['quantity'];

        $cart_items[] = [
            'cart_item_key' => $cart_item_key,
            'id'            => $product->get_id(),
            'name'          => $product->get_name(),
            'price'         => $item_price,
            'quantity'      => $item_quantity,
            'image'         => wp_get_attachment_image_url($product->get_image_id(), 'thumbnail'),
            'url'           => get_permalink($product->get_id()),
        ];

        $manual_total += $item_price * $item_quantity;
    }

    wp_send_json_success([
        'items' => $cart_items,
        'total' => $manual_total,
        'count' => WC()->cart->get_cart_contents_count(),
    ]);
}

// Remove single item from WooCommerce cart
add_action('wp_ajax_sf_remove_cart_item', 'sf_remove_cart_item_ajax');
add_action('wp_ajax_nopriv_sf_remove_cart_item', 'sf_remove_cart_item_ajax');

function sf_remove_cart_item_ajax() {
    if (!check_ajax_referer('sf_remove_cart_item', 'nonce', false)) {
        wp_send_json_error('Invalid nonce'); return;
    }
    $key = sanitize_text_field($_POST['cart_item_key'] ?? '');
    if (!$key || !WC()->cart) {
        wp_send_json_error('Item not found'); return;
    }

    WC()->cart->remove_cart_item($key);
    WC()->cart->calculate_totals();

    // Render just the cart-totals block so the cart page can refresh totals
    // without a full-page reload (the slow part of WooCommerce's native remove).
    $totals_html = '';
    if (function_exists('woocommerce_cart_totals')) {
        ob_start();
        woocommerce_cart_totals();
        $totals_html = ob_get_clean();
    }

    wp_send_json_success([
        'count'       => WC()->cart->get_cart_contents_count(),
        'is_empty'    => WC()->cart->is_empty(),
        'totals_html' => $totals_html,
    ]);
}

// Update single item quantity in the WooCommerce cart (used by the add-to-cart popup)
add_action('wp_ajax_sf_update_cart_qty', 'sf_update_cart_qty_ajax');
add_action('wp_ajax_nopriv_sf_update_cart_qty', 'sf_update_cart_qty_ajax');

function sf_update_cart_qty_ajax() {
    if (!check_ajax_referer('sf_update_cart_qty', 'nonce', false)) {
        wp_send_json_error('Invalid nonce'); return;
    }
    $key = sanitize_text_field($_POST['cart_item_key'] ?? '');
    $qty = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;

    if (!$key || !WC()->cart) {
        wp_send_json_error('Item not found'); return;
    }

    if ($qty < 1) {
        WC()->cart->remove_cart_item($key);
    } else {
        WC()->cart->set_quantity($key, $qty, true);
    }
    WC()->cart->calculate_totals();

    wp_send_json_success(['count' => WC()->cart->get_cart_contents_count()]);
}

// Получение мини-корзины
add_action('wp_ajax_get_mini_cart', 'get_mini_cart_ajax');
add_action('wp_ajax_nopriv_get_mini_cart', 'get_mini_cart_ajax');

function get_mini_cart_ajax() {
    if (!check_ajax_referer('mini_cart_nonce', 'nonce', false)) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    
    ob_start();
    woocommerce_mini_cart();
    $html = ob_get_clean();
    
    wp_send_json_success(['html' => $html]);
}

// Получение количества в корзине
add_action('wp_ajax_get_cart_count', 'get_cart_count_ajax');
add_action('wp_ajax_nopriv_get_cart_count', 'get_cart_count_ajax');

function get_cart_count_ajax() {
    if (!check_ajax_referer('cart_count_nonce', 'nonce', false)) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    
    $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    wp_send_json_success(['count' => $cart_count]);
}

// Обновление фрагментов корзины
add_filter('woocommerce_add_to_cart_fragments', 'refresh_cart_fragments');
function refresh_cart_fragments($fragments) {
    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    // Match the server-rendered badge: show the number, hide when empty.
    $fragments['.header__cart-badge'] = sprintf(
        '<span class="header__cart-badge"%s>%s</span>',
        $count > 0 ? '' : ' style="display:none"',
        $count > 0 ? esc_html( $count ) : ''
    );

    ob_start();
    woocommerce_mini_cart();
    $fragments['div.widget_shopping_cart_content'] = ob_get_clean();

    return $fragments;
}

// Получение количества в вишлисте
add_action('wp_ajax_get_wishlist_count', 'get_wishlist_count_ajax');
add_action('wp_ajax_nopriv_get_wishlist_count', 'get_wishlist_count_ajax');

function get_wishlist_count_ajax() {
    if (!check_ajax_referer('wishlist_count_nonce', 'nonce', false)) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    
    $wishlist_count = 0;
    if (function_exists('YITH_WCWL')) {
        $wishlist_count = YITH_WCWL()->count_products();
    } elseif (is_user_logged_in()) {
        $wishlist = get_user_meta(get_current_user_id(), '_wishlist_products', true);
        $wishlist_count = is_array($wishlist) ? count($wishlist) : 0;
    }
    
    wp_send_json_success(['count' => $wishlist_count]);
}

// ============================================================
// 11. ОБЩИЕ JS ФУНКЦИИ ДЛЯ КНОПОК WISHLIST И CART (в footer)
// ============================================================

add_action('wp_footer', 'add_global_shop_scripts');
function add_global_shop_scripts() {
    ?>
    <script>
    // Глобальные функции для работы с корзиной и вишлистом
    
    window.cewAddToCart = window.cewAddToCart || function(btn, productId, quantity = 1) {
        if (!productId) return;
        if (btn._isProcessing) return;
        btn._isProcessing = true;
        
        var formData = new FormData();
        formData.append('action', 'woocommerce_ajax_add_to_cart');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        
        var originalHtml = btn.innerHTML;
        btn.innerHTML = '<span style="opacity:0.7">…</span>';
        btn.disabled = true;

        // INSTANT: open the popup now. Cached items paint immediately (zero
        // network wait); we skip the pre-add reconcile here because the
        // post-add loadCartContents() below already brings the exact state.
        openCustomCart(true);

        // Optimistic badge bump (reconciled by loadCartContents on response).
        if (typeof csSetBadge === 'function') {
            var _b = document.querySelector('.header__cart-badge');
            var _cur = _b ? (parseInt(_b.textContent, 10) || 0) : 0;
            csSetBadge(_cur + (parseInt(quantity, 10) || 1));
        }

        fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', {
            method: 'POST',
            body: formData
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            btn._isProcessing = false;

            if (data.success) {
                showNotification('Added to cart', 'cart');
                updateMiniCart();
                loadCartContents(); // reflect the newly added item + exact count
            } else {
                showNotification('Error adding to cart', 'error');
            }
        })
        .catch(function() {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            btn._isProcessing = false;
            showNotification('Connection error', 'error');
        });
    };
    
    // Open the popup. Paints last-known items from cache INSTANTLY (no network
    // wait), then reconciles with the server in the background. Pass
    // skipReconcile=true when the caller fetches fresh contents itself (e.g.
    // right after add-to-cart) to avoid a redundant request + count flicker.
    function openCustomCart(skipReconcile) {
        var popup = document.getElementById('customCartPopup');
        if (!popup) return;
        popup.classList.add('is-open');
        popup.style.display = 'flex';
        var painted = renderCartFromCache();
        if (!painted) {
            var c = document.getElementById('customCartItems');
            if (c && !c.querySelector('.custom-cart-item')) {
                c.innerHTML = '<div class="custom-cart-empty">Loading…</div>';
            }
        }
        if (!skipReconcile) loadCartContents();
    }
    
    function closeCustomCart() {
        var popup = document.getElementById('customCartPopup');
        if (popup) {
            popup.classList.remove('is-open');
            setTimeout(function() { popup.style.display = 'none'; }, 300);
        }
    }
    
    // Build a single cart-item row (shared by cache + server render).
    function csBuildCartItem(item) {
        var itemPrice = parseFloat(item.price); if (isNaN(itemPrice)) itemPrice = 0;
        var key  = item.cart_item_key || '';
        var url  = item.url || '#';
        var name = item.name || '';
        var img  = item.image || '';
        var div = document.createElement('div');
        div.className = 'custom-cart-item';
        div.setAttribute('data-key', key);
        div.setAttribute('data-price', itemPrice);
        div.innerHTML =
            '<a class="custom-cart-item__imglink" href="' + url + '">' +
                '<img class="custom-cart-item__img" src="' + img + '" alt="' + name + '">' +
            '</a>' +
            '<div class="custom-cart-item__info">' +
                '<a class="custom-cart-item__name" href="' + url + '">' + name + '</a>' +
                '<div class="custom-cart-item__price">$' + itemPrice.toFixed(2) + '</div>' +
                '<div class="custom-cart-qty" data-key="' + key + '">' +
                    '<button type="button" class="custom-cart-qty__btn" data-act="dec" data-key="' + key + '" aria-label="Decrease quantity">&minus;</button>' +
                    '<input type="text" class="custom-cart-qty__input" inputmode="numeric" value="' + item.quantity + '" data-key="' + key + '" aria-label="Quantity">' +
                    '<button type="button" class="custom-cart-qty__btn" data-act="inc" data-key="' + key + '" aria-label="Increase quantity">+</button>' +
                '</div>' +
            '</div>' +
            '<button class="custom-cart-item__remove" aria-label="Remove item" data-key="' + key + '">' +
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>' +
            '</button>';
        return div;
    }

    // Render the full cart list + total from a payload {items:[...], count:n}.
    // setBadge=false when painting from cache, so we don't fight the optimistic
    // badge count that add-to-cart sets before the server responds.
    function csRenderCart(payload, setBadge) {
        var itemsContainer = document.getElementById('customCartItems');
        var totalSpan = document.getElementById('customCartTotal');
        if (!itemsContainer) return;
        var items = (payload && payload.items) || [];
        var calculatedTotal = 0;
        itemsContainer.innerHTML = '';
        if (!items.length) {
            itemsContainer.innerHTML = '<div class="custom-cart-empty">Your basket is empty</div>';
        } else {
            items.forEach(function(item) {
                var itemPrice = parseFloat(item.price); if (isNaN(itemPrice)) itemPrice = 0;
                calculatedTotal += itemPrice * item.quantity;
                itemsContainer.appendChild(csBuildCartItem(item));
            });
            // ── Remove item ──
            itemsContainer.querySelectorAll('.custom-cart-item__remove').forEach(function(btn) {
                btn.addEventListener('click', function() { if (btn.dataset.key) csCartRemove(btn.dataset.key); });
            });
            // ── Quantity controls (+/- buttons) ──
            itemsContainer.querySelectorAll('.custom-cart-qty__btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var key = btn.dataset.key;
                    var input = itemsContainer.querySelector('.custom-cart-qty__input[data-key="' + key + '"]');
                    if (!input) return;
                    var cur = parseInt(input.value, 10) || 1;
                    csCartSetQty(key, btn.dataset.act === 'inc' ? cur + 1 : cur - 1);
                });
            });
            // ── Quantity controls (typing a value) ──
            itemsContainer.querySelectorAll('.custom-cart-qty__input').forEach(function(input) {
                input.addEventListener('change', function() {
                    var val = parseInt(input.value, 10); if (isNaN(val)) val = 1;
                    csCartSetQty(input.dataset.key, val);
                });
            });
        }
        if (totalSpan) totalSpan.textContent = '$' + calculatedTotal.toFixed(2);
        if (setBadge && typeof csSetBadge === 'function' && payload && typeof payload.count !== 'undefined') {
            csSetBadge(payload.count);
        }
    }

    // Paint the cart from the sessionStorage cache. Returns true if it painted.
    function renderCartFromCache() {
        try {
            var raw = sessionStorage.getItem('cs_cart_cache');
            if (!raw) return false;
            csRenderCart(JSON.parse(raw), false);
            return true;
        } catch (e) { return false; }
    }

    function loadCartContents() {
        fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=get_cart_contents&nonce=<?php echo wp_create_nonce("cart_contents_nonce"); ?>'
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                csRenderCart(data.data, true);
                // Cache for the next instant open.
                try { sessionStorage.setItem('cs_cart_cache', JSON.stringify(data.data)); } catch (e) {}
            }
        })
        .catch(function(err) { console.error('Load cart error:', err); });
    }

    // ── Cart badge helpers (instant, no AJAX) ──
    window.csSetBadge = function(n) {
        n = parseInt(n, 10) || 0;
        document.querySelectorAll('.header__cart-badge').forEach(function(b) {
            b.textContent = n > 0 ? n : '';
            b.style.display = n > 0 ? 'inline-flex' : 'none';
        });
    };
    // Sum of quantities currently displayed in the popup
    function csCartDomQtyTotal() {
        var t = 0;
        document.querySelectorAll('#customCartItems .custom-cart-qty__input').forEach(function(i) {
            t += (parseInt(i.value, 10) || 0);
        });
        return t;
    }
    // Recompute popup total from data-price * qty (no server call)
    function csCartDomRecalcTotal() {
        var total = 0;
        document.querySelectorAll('#customCartItems .custom-cart-item').forEach(function(it) {
            var price = parseFloat(it.getAttribute('data-price')) || 0;
            var qtyEl = it.querySelector('.custom-cart-qty__input');
            var q = qtyEl ? (parseInt(qtyEl.value, 10) || 0) : 0;
            total += price * q;
        });
        var span = document.getElementById('customCartTotal');
        if (span) span.textContent = '$' + total.toFixed(2);
    }

    // ── Cart popup: set item quantity — optimistic UI + single debounced AJAX ──
    var _csQtyTimers = {};
    function csCartSetQty(key, qty) {
        if (!key) return;
        if (qty < 1) { csCartRemove(key); return; }

        // 1) Instant UI update (no waiting on the server)
        var input = document.querySelector('#customCartItems .custom-cart-qty__input[data-key="' + key + '"]');
        if (input) input.value = qty;
        csCartDomRecalcTotal();
        csSetBadge(csCartDomQtyTotal());

        // 2) Debounced server sync (collapses rapid +/- clicks into one request)
        if (_csQtyTimers[key]) clearTimeout(_csQtyTimers[key]);
        _csQtyTimers[key] = setTimeout(function() {
            var body = new FormData();
            body.append('action', 'sf_update_cart_qty');
            body.append('cart_item_key', key);
            body.append('quantity', qty);
            body.append('nonce', '<?php echo wp_create_nonce("sf_update_cart_qty"); ?>');
            fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', { method: 'POST', body: body })
                .then(function(r) { return r.json(); })
                .then(function(res) { if (res.success && res.data && typeof res.data.count !== 'undefined') csSetBadge(res.data.count); })
                .catch(function(err) { console.error('Update qty error:', err); });
        }, 300);
    }

    // ── Cart popup: remove item — optimistic UI + single AJAX ──
    function csCartRemove(key) {
        if (!key) return;

        // 1) Instant UI: drop the row, show empty state if last one
        var node = document.querySelector('#customCartItems .custom-cart-item[data-key="' + key + '"]');
        if (node && node.parentNode) node.parentNode.removeChild(node);
        var container = document.getElementById('customCartItems');
        if (container && !container.querySelector('.custom-cart-item')) {
            container.innerHTML = '<div class="custom-cart-empty">Your cart is empty</div>';
        }
        csCartDomRecalcTotal();
        csSetBadge(csCartDomQtyTotal());

        // 2) Server sync
        var body = new FormData();
        body.append('action', 'sf_remove_cart_item');
        body.append('cart_item_key', key);
        body.append('nonce', (window.sfStore && sfStore.removeNonce) || '<?php echo wp_create_nonce("sf_remove_cart_item"); ?>');
        fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', { method: 'POST', body: body })
            .then(function(r) { return r.json(); })
            .then(function(res) { if (res.success && res.data && typeof res.data.count !== 'undefined') csSetBadge(res.data.count); })
            .catch(function(err) { console.error('Remove item error:', err); });
    }

    // Mini-cart widget refresh — no-op (and no AJAX) when the widget isn't on the page
    function updateMiniCart() {
        var miniCart = document.querySelector('.widget_shopping_cart_content');
        if (!miniCart) return;
        fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=get_mini_cart&nonce=<?php echo wp_create_nonce("mini_cart_nonce"); ?>'
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success && miniCart) miniCart.innerHTML = data.data.html;
        });
    }
    
    function updateCartCount() {
        fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=get_cart_count&nonce=<?php echo wp_create_nonce("cart_count_nonce"); ?>'
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                document.querySelectorAll('.header__cart-badge').forEach(function(badge) {
                    if (data.data.count > 0) {
                        badge.textContent = data.data.count;
                        badge.style.display = 'inline-flex';
                    } else {
                        badge.textContent = '0';
                        badge.style.display = 'none';
                    }
                });
            }
        });
    }
    
    // Вишлист
    var WISHLIST_STORAGE_KEY = 'wishlist_' + window.location.hostname;
    
    window.getWishlist = function() {
        var wishlist = localStorage.getItem(WISHLIST_STORAGE_KEY);
        return wishlist ? JSON.parse(wishlist) : [];
    };
    
    window.saveWishlist = function(wishlist) {
        localStorage.setItem(WISHLIST_STORAGE_KEY, JSON.stringify(wishlist));
        updateWishlistCount();
        updateAllWishlistButtons();
        if (isUserLoggedIn()) saveWishlistToServer(wishlist);
    };
    
    // В функции add_global_shop_scripts() замените toggleWishlist на:

// Canonical wishlist toggle. Single source of truth: the 'sf_wishlist'
// localStorage array (also read by store.js + the wishlist page). Works with
// every card type (.product-card, .prod-card, .hd-card) and the single-product
// buttons. Deduped by WooCommerce product id (wcId), so the same product can't
// be double-counted regardless of which button toggled it.
window.toggleWishlist = function(btn, productId) {
    var wcId = parseInt(productId, 10);
    if (!wcId) return;

    var WISH_KEY = 'sf_wishlist';
    function sfLoad() { try { return JSON.parse(localStorage.getItem(WISH_KEY)) || []; } catch(e) { return []; } }
    function sfSave(arr) { localStorage.setItem(WISH_KEY, JSON.stringify(arr)); }

    // Clean price out of a .prod-price / .product-card__new element. WooCommerce
    // get_price_html() for sale items includes ".screen-reader-text" nodes
    // ("Original price was:" / "Current price is:") and a struck-through <del>
    // amount — we only want the visible current price.
    function cleanPrice(el) {
        if (!el) return '$0';
        var ins = el.querySelector('ins .woocommerce-Price-amount, ins');
        if (ins) return ins.textContent.replace(/\s+/g, ' ').trim();
        var amt = el.querySelector('.woocommerce-Price-amount');
        if (amt) return amt.textContent.replace(/\s+/g, ' ').trim();
        var c = el.cloneNode(true);
        c.querySelectorAll('.screen-reader-text').forEach(function(s) { s.remove(); });
        return c.textContent
            .replace(/Original price was:.*?Current price is:\s*/i, '')
            .replace(/(Original price was:|Current price is:)/gi, '')
            .replace(/\s+/g, ' ').trim();
    }

    var items = sfLoad();
    var idx = items.findIndex(function(i) { return i.wcId === wcId; });
    var isActive = idx !== -1; // currently in the wishlist → this click removes it

    if (isActive) {
        items.splice(idx, 1);
    } else {
        // Extract display data from whichever card wraps the button.
        var card = btn ? btn.closest('.product-card, .prod-card, .hd-card') : null;
        var name = 'Unknown Skin', priceStr = '$0', img = '', oldPrice = null, rarity = 'common';
        if (card) {
            var nameEl  = card.querySelector('.product-card__name, .prod-skin-name, .hd-skin-name');
            var priceEl = card.querySelector('.product-card__new, .prod-price, .hd-price');
            var oldEl   = card.querySelector('.product-card__old, .prod-price del, del');
            var imgEl   = card.querySelector('.product-card__img, .prod-weapon-icon, img');
            if (nameEl)  name = nameEl.textContent.trim();
            if (priceEl) priceStr = cleanPrice(priceEl);
            if (oldEl)   oldPrice = oldEl.textContent.replace(/\s+/g, ' ').trim();
            if (imgEl)   img = imgEl.src;
            var rClass = Array.from(card.classList).find(function(c) { return c.indexOf('card-bg--') === 0; });
            if (rClass) rarity = rClass.replace('card-bg--', '');
        }
        var slugId = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        items.push({
            id:       slugId,
            wcId:     wcId,
            name:     name,
            price:    priceStr,
            priceNum: parseFloat(priceStr.replace(/[^0-9.]/g, '')) || 0,
            oldPrice: oldPrice,
            img:      img,
            imgAlt:   name,
            rarity:   rarity
        });
    }
    sfSave(items);

    // Reflect on the clicked button.
    if (btn) btn.classList.toggle('active', !isActive);

    // Instant badge update; store.js reconciles on the event below.
    var n = items.length;
    document.querySelectorAll('.header__wish-badge, .header__wishlist-count, .wishlist-count, .wishlist-counter').forEach(function(el) {
        el.textContent = n > 0 ? n : '';
        el.style.display = n > 0 ? 'inline-flex' : 'none';
    });
    document.dispatchEvent(new CustomEvent('sf:wishlist:changed'));

    // Persist to the server (best-effort).
    var formData = new FormData();
    formData.append('action', 'woodmart_wishlist_action');
    formData.append('product_id', wcId);
    formData.append('action_type', isActive ? 'remove' : 'add');
    formData.append('nonce', '<?php echo wp_create_nonce("woodmart_wishlist_nonce"); ?>');
    fetch('<?php echo admin_url("admin-ajax.php"); ?>', { method: 'POST', body: formData }).catch(function(){});
};

// Обновление счетчика через WoodMart AJAX
window.updateWishlistCount = function() {
    fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=woodmart_get_wishlist_count&nonce=<?php echo wp_create_nonce("woodmart_wishlist_nonce"); ?>'
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            var count = data.data.count || 0;
            document.querySelectorAll('.header__wish-badge, .header__wishlist-count').forEach(function(badge) {
                if (count > 0) {
                    badge.textContent = count;
                    badge.style.display = 'inline-flex';
                } else {
                    badge.textContent = '0';
                    badge.style.display = 'none';
                }
            });
        }
    });
};

    <?php
    // ============================================================
    // AJAX ОБРАБОТЧИК ДЛЯ ВИШЛИСТА WOODMART
    // ============================================================

    add_action('wp_ajax_woodmart_wishlist_action', 'woodmart_wishlist_action_ajax');
    add_action('wp_ajax_nopriv_woodmart_wishlist_action', 'woodmart_wishlist_action_ajax');

    if (!function_exists('woodmart_wishlist_action_ajax')) :
    function woodmart_wishlist_action_ajax() {
        if (!check_ajax_referer('woodmart_wishlist_nonce', 'nonce', false)) {
            wp_send_json_error('Invalid nonce');
            return;
        }
        $product_id = intval($_POST['product_id'] ?? 0);
        $action = sanitize_text_field($_POST['action_type'] ?? '');
        if (!$product_id) { wp_send_json_error('No product ID'); return; }
        $wishlist = array();
        if (is_user_logged_in()) {
            $wishlist = get_user_meta(get_current_user_id(), '_woodmart_wishlist', true);
            if (!is_array($wishlist)) $wishlist = array();
        } else {
            if (!session_id()) session_start();
            $wishlist = isset($_SESSION['woodmart_wishlist']) ? $_SESSION['woodmart_wishlist'] : array();
        }
        if ($action === 'add') {
            if (!in_array($product_id, $wishlist)) $wishlist[] = $product_id;
        } elseif ($action === 'remove') {
            $key = array_search($product_id, $wishlist);
            if ($key !== false) { unset($wishlist[$key]); $wishlist = array_values($wishlist); }
        }
        if (is_user_logged_in()) {
            update_user_meta(get_current_user_id(), '_woodmart_wishlist', $wishlist);
        } else {
            $_SESSION['woodmart_wishlist'] = $wishlist;
        }
        wp_send_json_success(['count' => count($wishlist), 'wishlist' => $wishlist]);
    }
    endif;

    add_action('wp_ajax_woodmart_get_wishlist_count', 'woodmart_get_wishlist_count_ajax');
    add_action('wp_ajax_nopriv_woodmart_get_wishlist_count', 'woodmart_get_wishlist_count_ajax');

    if (!function_exists('woodmart_get_wishlist_count_ajax')) :
    function woodmart_get_wishlist_count_ajax() {
        if (!check_ajax_referer('woodmart_wishlist_nonce', 'nonce', false)) {
            wp_send_json_error('Invalid nonce'); return;
        }
        $count = 0;
        if (is_user_logged_in()) {
            $wishlist = get_user_meta(get_current_user_id(), '_woodmart_wishlist', true);
            $count = is_array($wishlist) ? count($wishlist) : 0;
        } else {
            if (!session_id()) session_start();
            $wishlist = isset($_SESSION['woodmart_wishlist']) ? $_SESSION['woodmart_wishlist'] : array();
            $count = count($wishlist);
        }
        wp_send_json_success(['count' => $count]);
    }
    endif;
    ?>

    window.isInWishlist = function(productId) {
        return getWishlist().includes(productId.toString());
    };
    
    window.updateWishlistButton = function(btn) {
        var productId = btn.dataset.productId;
        if (productId) {
            if (isInWishlist(productId)) btn.classList.add('active');
            else btn.classList.remove('active');
        }
    };
    
    window.updateAllWishlistButtons = function() {
        ['.product-card__wish', '.flash-card__wish', '.featured-deal__wish'].forEach(function(selector) {
            document.querySelectorAll(selector).forEach(function(btn) {
                if (btn.tagName === 'BUTTON') updateWishlistButton(btn);
            });
        });
    };
    
    window.updateWishlistCount = function() {
        var count = getWishlist().length;
        document.querySelectorAll('.wishlist-count, .header__wishlist-count, .wishlist-counter, .header__wish-badge').forEach(function(counter) {
            if (count > 0) {
                counter.textContent = count;
                counter.style.display = 'inline-flex';
            } else {
                counter.textContent = '0';
                counter.style.display = 'none';
            }
        });
    };
    
    window.isUserLoggedIn = function() {
        return document.body.classList.contains('logged-in') || document.querySelector('.woocommerce-MyAccount-navigation') !== null;
    };
    
    window.saveWishlistToServer = function(wishlist) {
        var formData = new FormData();
        formData.append('action', 'save_wishlist');
        formData.append('wishlist', JSON.stringify(wishlist));
        formData.append('nonce', '<?php echo wp_create_nonce("wishlist_nonce"); ?>');
        fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', { method: 'POST', body: formData }).catch(function() {});
    };
    
    window.loadWishlistFromServer = function() {
        if (!isUserLoggedIn()) return;
        var formData = new FormData();
        formData.append('action', 'get_wishlist');
        formData.append('nonce', '<?php echo wp_create_nonce("wishlist_nonce"); ?>');
        fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', { method: 'POST', body: formData })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success && data.data.wishlist) {
                    localStorage.setItem(WISHLIST_STORAGE_KEY, JSON.stringify(data.data.wishlist));
                    updateAllWishlistButtons();
                    updateWishlistCount();
                }
            });
    };
    
    window.showNotification = function(message, type) {
        document.querySelectorAll('.global-notification').forEach(function(el) { el.remove(); });
        var notification = document.createElement('div');
        notification.className = 'global-notification';
        notification.innerHTML = '<span>' + message + '</span>';
        notification.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;padding:12px 24px;border-radius:8px;background:#1a1a1a;color:#fff;font-family:Manrope,sans-serif;font-size:14px;box-shadow:0 4px 12px rgba(0,0,0,0.3);animation:slideIn 0.3s ease;';
        notification.style.borderLeft = '4px solid #F5222D';
        document.body.appendChild(notification);
        setTimeout(function() {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            notification.style.transition = 'all 0.3s ease';
            setTimeout(function() { notification.remove(); }, 300);
        }, 3000);
    };
    
    function wishlistClickHandler(e) {
        e.stopPropagation();
        e.preventDefault();
        var productId = this.dataset.productId;
        if (productId) toggleWishlist(this, productId);
    }
    
    function cartClickHandler(e) {
        e.stopPropagation();
        e.preventDefault();
        var productId = this.dataset.productId;
        if (productId) cewAddToCart(this, productId);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Wishlist buttons handled exclusively by store.js (sf_wishlist localStorage).
        // Cart badge is server-rendered in header.php (instant + accurate) — no
        // load-time AJAX needed, which removes the old 0→N flash.

        ['.product-card__basket', '.flash-card__cart'].forEach(function(selector) {
    document.querySelectorAll(selector).forEach(function(btn) {
        if (btn.tagName === 'BUTTON') {
            // Удаляем старый обработчик, если есть
            btn.removeEventListener('click', cartClickHandler);
            // Добавляем новый обработчик
            btn.addEventListener('click', cartClickHandler);
        }
    });
});
// Делаем функции глобальными для вызова из onclick и консоли
window.openCustomCart = openCustomCart;
window.closeCustomCart = closeCustomCart;
window.toggleCustomCart = function() {
    var popup = document.getElementById('customCartPopup');
    if (popup) {
        if (popup.classList.contains('is-open')) {
            closeCustomCart();
        } else {
            openCustomCart();
        }
    }
};
        
        var buyBtn = document.getElementById('productBuyBtn');
        if (buyBtn) {
            buyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                var productId = this.dataset.productId;
                if (productId) cewAddToCart(this, productId);
            });
        }
        
        var closeBtn = document.querySelector('.custom-cart-popup__close');
        var overlay = document.querySelector('.custom-cart-popup__overlay');
        var continueBtn = document.querySelector('.custom-cart-popup__continue');
        if (closeBtn) closeBtn.addEventListener('click', closeCustomCart);
        if (overlay) overlay.addEventListener('click', closeCustomCart);
        if (continueBtn) continueBtn.addEventListener('click', closeCustomCart);
        // Close on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                var p = document.getElementById('customCartPopup');
                if (p && p.classList.contains('is-open')) closeCustomCart();
            }
        });
        
        new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1) {
                        // NOTE: '.product-card__wish' is intentionally NOT here —
                        // store.js owns it via a delegated document handler.
                        // Binding it again would double-toggle AJAX-loaded cards.
                        ['.flash-card__wish', '.featured-deal__wish'].forEach(function(selector) {
                            node.querySelectorAll(selector).forEach(function(btn) {
                                if (btn.tagName === 'BUTTON') {
                                    btn.removeEventListener('click', wishlistClickHandler);
                                    btn.addEventListener('click', wishlistClickHandler);
                                    updateWishlistButton(btn);
                                }
                            });
                        });
                        ['.product-card__basket', '.flash-card__cart'].forEach(function(selector) {
                            node.querySelectorAll(selector).forEach(function(btn) {
                                if (btn.tagName === 'BUTTON' && !btn.hasAttribute('onclick')) {
                                    btn.removeEventListener('click', cartClickHandler);
                                    btn.addEventListener('click', cartClickHandler);
                                }
                            });
                        });
                    }
                });
            });
        }).observe(document.body, { childList: true, subtree: true });
    });
    </script>
    
    <style>
    
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    .product-card__wish, .flash-card__wish {
        position: absolute; top: 10px; right: 10px; z-index: 5; width: 32px; height: 32px; border-radius: 50%; border: none;
        background: rgba(255,255,255,.14); color: rgba(255,255,255,.6); display: flex; align-items: center; justify-content: center; cursor: pointer;
        transition: transform .2s ease, background .2s ease;
    }
    .product-card__wish svg, .flash-card__wish svg { width: 18px; height: 18px; }
    .product-card__wish:hover, .flash-card__wish:hover { background: rgba(255,255,255,0.95); transform: scale(1.05); }
    .product-card__wish:hover svg, .flash-card__wish:hover svg { fill: #c0392b; stroke: #c0392b; transform: scale(1.1); }
    .product-card__wish.active, .flash-card__wish.active { background: rgba(255,255,255,0.95); }
    .product-card__wish.active svg, .flash-card__wish.active svg { fill: #c0392b; stroke: #c0392b; }
    .product-card__basket, .flash-card__cart { transition: transform .2s ease; cursor: pointer; }
    .product-card__basket:disabled, .flash-card__cart:disabled { opacity: 0.5; cursor: not-allowed; }
    .product-card__basket:hover, .flash-card__cart:hover { transform: scale(1.05); }
    .header__cart-badge, .header__wish-badge, .header__wishlist-count {
        position: absolute; top: -5px; right: -5px; width: 17px; height: 17px; border-radius: 0; background: #F5222D; color: #fff; font-size: 10px;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .header__cart-badge:empty, .header__wish-badge:empty, .header__wishlist-count:empty { display: none; }
    .header__icon-btn { position: relative; }
    /* ── ADD-TO-CART POPUP — centered modal, front-page style ── */
    @keyframes ccPopIn { from { transform: translateY(14px) scale(.97); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
    .custom-cart-popup { position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center; padding: 20px; }
    .custom-cart-popup.is-open { display: flex; }
    .custom-cart-popup__overlay { position: absolute; inset: 0; background: rgba(4,6,10,0.78); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); }
    .custom-cart-popup__panel {
        position: relative; width: 100%; max-width: 460px; max-height: 88vh; display: flex; flex-direction: column;
        background: var(--cs-bg-card, #0D1018);
        border: 1px solid var(--cs-bdr, rgba(255,255,255,0.08));
        box-shadow: 0 30px 80px rgba(0,0,0,0.65), 0 0 60px rgba(245,34,45,0.10);
        clip-path: polygon(14px 0, 100% 0, 100% calc(100% - 14px), calc(100% - 14px) 100%, 0 100%, 0 14px);
        overflow: hidden;
        animation: ccPopIn .14s cubic-bezier(.16,1,.3,1);
    }
    /* red top accent stripe */
    .custom-cart-popup__panel::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, var(--cs-red, #F5222D), rgba(245,34,45,0)); z-index: 3; }
    /* red corner glow */
    .custom-cart-popup__panel::after { content: ''; position: absolute; top: -40%; right: -30%; width: 320px; height: 320px; background: radial-gradient(circle, rgba(245,34,45,0.16), transparent 70%); pointer-events: none; z-index: 0; }
    /* subtle noise / scanlines */
    .custom-cart-popup__noise { position: absolute; inset: 0; z-index: 0; pointer-events: none; opacity: .5; background-image: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(255,255,255,0.012) 2px, rgba(255,255,255,0.012) 4px); }
    .custom-cart-popup__header, .custom-cart-popup__items, .custom-cart-popup__footer { position: relative; z-index: 1; }

    .custom-cart-popup__header { padding: 20px 22px; border-bottom: 1px solid var(--cs-bdr, rgba(255,255,255,0.08)); display: flex; justify-content: space-between; align-items: center; }
    .custom-cart-popup__header h3 { font-family: 'Barlow Condensed', sans-serif; font-size: 24px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: var(--cs-txt, #F0F2F8); margin: 0; }
    .custom-cart-popup__header h3 span { color: var(--cs-red, #F5222D); text-shadow: 0 0 18px rgba(245,34,45,0.5); }
    .custom-cart-popup__close { background: none; border: none; color: var(--cs-txt3, #8B8F9A); font-size: 26px; line-height: 1; cursor: pointer; transition: color .2s, transform .2s; }
    .custom-cart-popup__close:hover { color: var(--cs-red, #F5222D); transform: rotate(90deg); }

    .custom-cart-popup__items { flex: 1; overflow-y: auto; padding: 14px 22px; }
    .custom-cart-empty { text-align: center; color: var(--cs-txt2, #8B8F9A); padding: 40px 20px; font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: .04em; }

    .custom-cart-item { display: flex; gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--cs-bdr, rgba(255,255,255,0.06)); align-items: center; }
    .custom-cart-item:last-child { border-bottom: none; }
    .custom-cart-item__imglink { flex-shrink: 0; width: 64px; height: 64px; display: block; background: var(--cs-bg-0, #080A0E); border: 1px solid var(--cs-bdr, rgba(255,255,255,0.08)); overflow: hidden; transition: border-color .2s; }
    .custom-cart-item__imglink:hover { border-color: rgba(245,34,45,0.4); }
    .custom-cart-item__img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .3s; }
    .custom-cart-item__imglink:hover .custom-cart-item__img { transform: scale(1.07); }
    .custom-cart-item__info { flex: 1; min-width: 0; }
    .custom-cart-item__name { display: block; font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: 16px; letter-spacing: .02em; text-transform: uppercase; color: var(--cs-txt, #F0F2F8); text-decoration: none; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; transition: color .2s; }
    .custom-cart-item__name:hover { color: var(--cs-red, #F5222D); }
    .custom-cart-item__price { font-family: 'Barlow Condensed', sans-serif; font-size: 16px; font-weight: 700; color: var(--cs-red, #F5222D); margin-bottom: 8px; }

    /* quantity control */
    .custom-cart-qty { display: inline-flex; align-items: center; border: 1px solid var(--cs-bdr2, rgba(255,255,255,0.13)); background: rgba(255,255,255,0.03); }
    .custom-cart-qty__btn { width: 28px; height: 30px; background: none; border: none; color: var(--cs-txt2, #8B8F9A); font-size: 16px; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: color .2s, background .2s; }
    .custom-cart-qty__btn:hover { color: var(--cs-red, #F5222D); background: rgba(245,34,45,0.08); }
    .custom-cart-qty__input { width: 38px; height: 30px; background: none; border: none; border-left: 1px solid var(--cs-bdr2, rgba(255,255,255,0.13)); border-right: 1px solid var(--cs-bdr2, rgba(255,255,255,0.13)); color: var(--cs-txt, #F0F2F8); font-family: 'Barlow Condensed', sans-serif; font-size: 15px; font-weight: 700; text-align: center; outline: none; -moz-appearance: textfield; appearance: textfield; }
    .custom-cart-qty__input::-webkit-inner-spin-button, .custom-cart-qty__input::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }

    .custom-cart-item__remove { flex-shrink: 0; background: rgba(255,255,255,0.04); border: 1px solid var(--cs-bdr, rgba(255,255,255,0.07)); color: var(--cs-txt3, #8B8F9A); cursor: pointer; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; align-self: center; transition: color .2s, background .2s, border-color .2s; }
    .custom-cart-item__remove:hover { color: var(--cs-red, #F5222D); background: rgba(245,34,45,0.12); border-color: rgba(245,34,45,0.4); }

    .custom-cart-popup__footer { padding: 18px 22px 22px; border-top: 1px solid var(--cs-bdr, rgba(255,255,255,0.08)); }
    .custom-cart-popup__total { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 16px; }
    .custom-cart-popup__total-label { font-family: 'Barlow Condensed', sans-serif; font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--cs-txt2, #8B8F9A); }
    .custom-cart-popup__total #customCartTotal { font-family: 'Barlow Condensed', sans-serif; font-size: 26px; font-weight: 800; color: var(--cs-txt, #F0F2F8); }
    .custom-cart-popup__actions { display: flex; gap: 10px; }
    .custom-cart-popup__continue, .custom-cart-popup__gocart { flex: 1; height: 48px; display: inline-flex; align-items: center; justify-content: center; font-family: 'Barlow Condensed', sans-serif; font-size: 14px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; text-decoration: none; border-radius: 0; transition: all .25s ease; }
    .custom-cart-popup__continue { background: transparent; border: 1px solid var(--cs-bdr2, rgba(255,255,255,0.16)); color: var(--cs-txt2, #8B8F9A); }
    .custom-cart-popup__continue:hover { border-color: rgba(255,255,255,0.32); color: var(--cs-txt, #F0F2F8); background: rgba(255,255,255,0.04); }
    .custom-cart-popup__gocart { border: none; color: #fff; background: linear-gradient(135deg, var(--cs-red, #F5222D), var(--cs-orange, #FF6B00)); clip-path: polygon(9px 0, 100% 0, calc(100% - 9px) 100%, 0 100%); position: relative; overflow: hidden; }
    .custom-cart-popup__gocart::after { content: ''; position: absolute; top: 0; left: -80%; width: 50%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent); transform: skewX(-20deg); transition: left .5s ease; }
    .custom-cart-popup__gocart:hover::after { left: 130%; }
    .custom-cart-popup__gocart:hover { box-shadow: 0 8px 30px rgba(245,34,45,0.45); transform: translateY(-1px); color: #fff; }

    @media (max-width: 520px) {
        .custom-cart-popup { padding: 0; align-items: flex-end; }
        .custom-cart-popup__panel { max-width: 100%; max-height: 90vh; clip-path: none; }
        .custom-cart-popup__panel::before { height: 3px; }
        .custom-cart-popup__actions { flex-direction: column; }
        .custom-cart-popup__continue, .custom-cart-popup__gocart { width: 100%; height: 50px; clip-path: none; }
    }
    </style>
    
    <div id="customCartPopup" class="custom-cart-popup" style="display:none;" role="dialog" aria-modal="true" aria-label="Added to cart">
        <div class="custom-cart-popup__overlay"></div>
        <div class="custom-cart-popup__panel">
            <div class="custom-cart-popup__noise" aria-hidden="true"></div>
            <div class="custom-cart-popup__header">
                <h3><span>Added</span> to cart</h3>
                <button class="custom-cart-popup__close" aria-label="Close">&times;</button>
            </div>
            <div class="custom-cart-popup__items" id="customCartItems"></div>
            <div class="custom-cart-popup__footer">
                <div class="custom-cart-popup__total">
                    <span class="custom-cart-popup__total-label">Total</span>
                    <span id="customCartTotal">$0</span>
                </div>
                <div class="custom-cart-popup__actions">
                    <button type="button" class="custom-cart-popup__continue">Continue shopping</button>
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="custom-cart-popup__gocart">Go to cart</a>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// ============================================================
// КНОПКА "BUY" В КАРТОЧКЕ → ДОБАВЛЕНИЕ В КОРЗИНУ + POPUP
// (вместо перехода на страницу товара)
// ============================================================
add_action('wp_footer', 'cs_buy_button_add_to_cart');
function cs_buy_button_add_to_cart() {
    ?>
    <script>
    // Delegated handler: ".btn-prod-buy" with a product id adds to cart and
    // opens the cart popup instead of navigating to the product page.
    // Buttons without data-product-id (decorative cards) keep their link.
    document.addEventListener('click', function(e) {
        var buy = e.target.closest('.btn-prod-buy');
        if (!buy) return;
        var pid = buy.getAttribute('data-product-id');
        if (!pid) return; // no product → allow normal navigation
        e.preventDefault();
        if (buy._isProcessing) return;
        if (typeof window.cewAddToCart === 'function') {
            window.cewAddToCart(buy, pid);
        } else if (buy.href) {
            // Fallback: follow the link if the cart script isn't available
            window.location.href = buy.href;
        }
    });
    </script>
    <?php
}

// ============================================================
// КНОПКИ "ИЗБРАННОЕ" (.prod-fav / .hd-fav / single-product) → ВИШЛИСТ
// Один делегированный обработчик для всех кнопок избранного. Маршрутизирует
// в window.toggleWishlist (единый источник — sf_wishlist), поэтому счётчик
// в шапке всегда консистентен и не конфликтует со счётчиком корзины.
// ============================================================
add_action('wp_footer', 'cs_wishlist_buttons');
function cs_wishlist_buttons() {
    ?>
    <script>
    (function() {
        // Card favorite buttons. (.pp-visual__wish / .pp-actions__wish on the
        // single-product page are owned by product.js; .product-card__wish by
        // store.js — all write the same sf_wishlist, so counts stay unified.)
        var SELECTOR = '.prod-fav, .hd-fav';

        document.addEventListener('click', function(e) {
            var btn = e.target.closest(SELECTOR);
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();
            var pid = btn.getAttribute('data-product-id');
            if (!pid) return; // decorative card without a real product → no-op
            if (typeof window.toggleWishlist === 'function') {
                window.toggleWishlist(btn, pid);
            }
        });

        // Mark already-wishlisted buttons as active (on load + after any change),
        // and fill the heart SVG to match.
        function syncFavButtons() {
            var ids;
            try { ids = (JSON.parse(localStorage.getItem('sf_wishlist')) || []).map(function(i) { return i.wcId; }); }
            catch (e) { ids = []; }
            document.querySelectorAll(SELECTOR).forEach(function(btn) {
                var pid = parseInt(btn.getAttribute('data-product-id'), 10);
                if (!pid) return;
                var on = ids.indexOf(pid) !== -1;
                btn.classList.toggle('active', on);
                var path = btn.querySelector('path');
                if (path) path.setAttribute('fill', on ? 'currentColor' : 'none');
            });
        }
        document.addEventListener('DOMContentLoaded', syncFavButtons);
        document.addEventListener('sf:wishlist:changed', syncFavButtons);
    })();
    </script>
    <?php
}

// ============================================================
// ПРИНУДИТЕЛЬНОЕ ОТКРЫТИЕ КОРЗИНЫ ПРИ ДОБАВЛЕНИИ ТОВАРА
// ============================================================

add_action('wp_footer', 'force_cart_popup_on_add_to_cart');
function force_cart_popup_on_add_to_cart() {
    ?>
    <script>
    // Функция для принудительного открытия корзины
    window.forceOpenCart = function() {
        // Use the canonical popup opener (defined in add_global_shop_scripts).
        if (typeof window.openCustomCart === 'function') {
            window.openCustomCart();
            return;
        }
        // Minimal fallback: just reveal the existing popup (never recreate it).
        var popup = document.getElementById('customCartPopup');
        if (!popup) return;
        popup.style.display = 'flex';
        setTimeout(function() { popup.classList.add('is-open'); }, 10);
        if (typeof window.loadCartContents === 'function') {
            window.loadCartContents();
        }
    };
    
    
    
    // NOTE: no delayed re-open here. Every add-to-cart path (cewAddToCart and the
    // .prod-cta handler) already opens the popup immediately on AJAX success, so
    // the old 1-second setTimeout(forceOpenCart) only added lag + a phantom re-open.
    </script>
    <?php
}

// ============================================================
// AJAX ОБРАБОТЧИКИ ДЛЯ ВИШЛИСТА
// ============================================================

add_action('wp_ajax_save_wishlist', 'save_wishlist_ajax');
add_action('wp_ajax_get_wishlist', 'get_wishlist_ajax');

function save_wishlist_ajax() {
    if (!check_ajax_referer('wishlist_nonce', 'nonce', false)) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    if (!is_user_logged_in()) {
        wp_send_json_error('User not logged in');
        return;
    }
    $wishlist = json_decode(stripslashes($_POST['wishlist']), true);
    if (!is_array($wishlist)) $wishlist = [];
    update_user_meta(get_current_user_id(), '_wishlist_products', $wishlist);
    wp_send_json_success(['message' => 'Wishlist saved']);
}

function get_wishlist_ajax() {
    if (!check_ajax_referer('wishlist_nonce', 'nonce', false)) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    $wishlist = [];
    if (is_user_logged_in()) {
        $wishlist = get_user_meta(get_current_user_id(), '_wishlist_products', true);
        if (!is_array($wishlist)) $wishlist = [];
    }
    wp_send_json_success(['wishlist' => $wishlist]);
}


add_action('wp_footer', function() {
    ?>
    <style>
    .basket-popup,
    .basket-popup__panel,
    #basketPopup {
        display: none !important;
    }
    </style>
    <script>
    // Также удаляем элемент из DOM, если он есть
    document.addEventListener('DOMContentLoaded', function() {
        var oldPopup = document.querySelector('.basket-popup, #basketPopup');
        if (oldPopup) {
            oldPopup.remove();
        }
    });
    </script>
    <?php
}, 9999);

// ============================================================
// AJAX ОБРАБОТЧИК ДЛЯ DISCOUNT GRID (df_disc_filter)
// ============================================================

add_action('wp_ajax_df_disc_filter', 'df_disc_filter_handler');
add_action('wp_ajax_nopriv_df_disc_filter', 'df_disc_filter_handler');

function df_disc_filter_handler() {
    // Проверка nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'df_disc_filter')) {
        wp_send_json_error(['error' => 'Invalid nonce']);
        return;
    }
    
    $page = max(1, intval($_POST['page'] ?? 1));
    $per_page = max(4, intval($_POST['per_page'] ?? 16));
    $sort = sanitize_key($_POST['sort'] ?? 'discount');
    $filter = sanitize_text_field($_POST['filter'] ?? 'all');
    $min_disc = max(0, intval($_POST['min_disc'] ?? 0));
    
    // Получаем ID товаров со скидкой
    $sale_ids = wc_get_product_ids_on_sale();
    
    if (empty($sale_ids)) {
        wp_send_json_success([
            'html' => '',
            'total_found' => 0,
            'has_more' => false
        ]);
        return;
    }
    
    // Запрос для получения всех товаров со скидкой
    $args = [
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'post__in' => $sale_ids,
    ];
    
    $query = new WP_Query($args);
    $all_products = [];
    
    while ($query->have_posts()) {
        $query->the_post();
        $product = wc_get_product(get_the_ID());
        if (!$product || !$product->is_on_sale()) continue;
        
        $regular_price = (float)$product->get_regular_price();
        $sale_price = (float)$product->get_sale_price();
        
        if ($regular_price <= 0) continue;
        
        // Расчет скидки
        $discount = round(100 - ($sale_price / $regular_price * 100));
        
        // Фильтр по минимальной скидке
        if ($discount < $min_disc) continue;
        
        // Дополнительные фильтры
        if ($filter === '10' && $discount != 10) continue;
        if ($filter === '20' && $discount != 20) continue;
        if ($filter === '30' && $discount < 30) continue;
        if ($filter === 'under100' && $sale_price >= 100) continue;
        
        // Определение редкости
        $rarity = 'common';
        $categories = wp_get_post_terms($product->get_id(), 'product_cat', ['fields' => 'slugs']);
        $rarity_map = [
            'knives' => 'immortal', 'gloves' => 'legendary', 'sniper' => 'exceedingly',
            'rifles' => 'rare', 'pistols' => 'uncommon'
        ];
        foreach ($categories as $slug) {
            foreach ($rarity_map as $key => $r) {
                if (strpos($slug, $key) !== false) { $rarity = $r; break 2; }
            }
        }
        
        $all_products[] = [
            'product' => $product,
            'discount' => $discount,
            'sale_price' => $sale_price,
            'regular_price' => $regular_price,
            'total_sales' => (int)get_post_meta($product->get_id(), 'total_sales', true),
            'rarity' => $rarity,
        ];
    }
    wp_reset_postdata();
    
    // Сортировка
    switch ($sort) {
        case 'price-asc':
            usort($all_products, function($a, $b) {
                return $a['sale_price'] <=> $b['sale_price'];
            });
            break;
        case 'price-desc':
            usort($all_products, function($a, $b) {
                return $b['sale_price'] <=> $a['sale_price'];
            });
            break;
        case 'popular':
            usort($all_products, function($a, $b) {
                return $b['total_sales'] <=> $a['total_sales'];
            });
            break;
        default: // discount
            usort($all_products, function($a, $b) {
                return $b['discount'] <=> $a['discount'];
            });
    }
    
    $total_all = count($all_products);
    $offset = ($page - 1) * $per_page;
    $page_products = array_slice($all_products, $offset, $per_page);
    $has_more = $total_all > ($offset + $per_page);
    
    // Генерация HTML
    $html = '';
    $basket_url = get_stylesheet_directory_uri() . '/img/basket.svg';
    
    foreach ($page_products as $item) {
        $product = $item['product'];
        $product_id = $product->get_id();
        $product_name = $product->get_name();
        $product_url = get_permalink($product_id);
        $regular_price = $item['regular_price'];
        $sale_price = $item['sale_price'];
        $discount = $item['discount'];
        $rarity = $item['rarity'];
        
        $image_id = $product->get_image_id();
        $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail') : wc_placeholder_img_src('woocommerce_thumbnail');
        
        ob_start();
        ?>
        <article class="product-card card-bg--<?php echo esc_attr($rarity); ?>" data-product-id="<?php echo esc_attr($product_id); ?>">
            
            <!-- Badges в одну строку: Sale и Boost рядом -->
            <div class="product-card__badges">
                <span class="product-card__sale">-<?php echo esc_html($discount); ?>%</span>
                <?php if ($discount >= 25) : ?>
                    <span class="boost-tag boost-tag--fire">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M3.3335 11.6667C3.3335 10.2083 3.68072 8.90972 4.37516 7.77083C5.06961 6.63194 5.8335 5.67361 6.66683 4.89583C7.50016 4.11806 8.26405 3.52417 8.9585 3.11417L10.0002 2.5V5.25C10.0002 5.76389 10.1738 6.17 10.521 6.46833C10.8682 6.76667 11.2571 6.91611 11.6877 6.91667C11.9238 6.91667 12.1496 6.86806 12.3652 6.77083C12.5807 6.67361 12.7785 6.51389 12.9585 6.29167L13.3335 5.83333C14.3335 6.41667 15.1391 7.22556 15.7502 8.26C16.3613 9.29445 16.6668 10.43 16.6668 11.6667C16.6668 12.8889 16.3682 14.0036 15.771 15.0108C15.1738 16.0181 14.3891 16.8128 13.4168 17.395C13.6529 17.0617 13.8371 16.6972 13.9693 16.3017C14.1016 15.9061 14.1674 15.4861 14.1668 15.0417C14.1668 14.4861 14.0627 13.9617 13.8543 13.4683C13.646 12.975 13.3474 12.5342 12.9585 12.1458L10.0002 9.25L7.06266 12.1458C6.65989 12.5486 6.35433 12.9931 6.146 13.4792C5.93766 13.9653 5.8335 14.4861 5.8335 15.0417C5.8335 15.4861 5.89961 15.9064 6.03183 16.3025C6.16405 16.6986 6.34794 17.0631 6.5835 17.3958C5.61127 16.8125 4.82655 16.0172 4.22933 15.01C3.63211 14.0028 3.3335 12.8883 3.3335 11.6667ZM10.0002 11.5833L11.771 13.3125C12.0071 13.5486 12.1877 13.8125 12.3127 14.1042C12.4377 14.3958 12.5002 14.7083 12.5002 15.0417C12.5002 15.7222 12.2571 16.3022 11.771 16.7817C11.2849 17.2611 10.6946 17.5006 10.0002 17.5C9.30572 17.4994 8.71544 17.26 8.22933 16.7817C7.74322 16.3033 7.50016 15.7233 7.50016 15.0417C7.50016 14.7222 7.56266 14.4133 7.68766 14.115C7.81266 13.8167 7.99322 13.5492 8.22933 13.3125L10.0002 11.5833Z" fill="#F7630C"/>
</svg>

                        Biggest drop
                    </span>
                <?php endif; ?>
            </div>
            
            <button class="product-card__wish" aria-label="Add to wishlist" data-product-id="<?php echo esc_attr($product_id); ?>">
                <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                </svg>
            </button>
            
            <button class="product-card__basket" type="button" aria-label="Add to cart" 
                    data-product-id="<?php echo esc_attr($product_id); ?>"
                    onclick="event.stopPropagation(); cewAddToCart(this, <?php echo (int)$product_id; ?>)">
                <img src="<?php echo esc_url($basket_url); ?>" alt="" width="20" height="20">
            </button>
            
            <a href="<?php echo esc_url($product_url); ?>" class="product-card__link">
                <div class="product-card__img-wrap">
                    <img class="product-card__img" src="<?php echo esc_url($image_url); ?>" 
                         alt="<?php echo esc_attr($product_name); ?>" loading="lazy">
                </div>
                <div class="product-card__body">
                    <p class="product-card__name"><?php echo esc_html($product_name); ?></p>
                    <div class="product-card__prices">
                        <span class="product-card__old"><?php echo wc_price($regular_price); ?></span>
                        <span class="product-card__new"><?php echo wc_price($sale_price); ?></span>
                    </div>
                </div>
            </a>
        </article>
        <?php
        $html .= ob_get_clean();
    }
    
    wp_send_json_success([
        'html' => $html,
        'total_found' => $total_all,
        'has_more' => $has_more,
    ]);
}

// ============================================================
// AJAX ОБРАБОТЧИК ДЛЯ ПОИСКА ТОВАРОВ (sf_product_search) - ТОЛЬКО ОДИН!
// ============================================================

add_action('wp_ajax_sf_product_search', 'sf_product_search_handler');
add_action('wp_ajax_nopriv_sf_product_search', 'sf_product_search_handler');

function sf_product_search_handler() {
    // Проверка nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sf_search_nonce')) {
        wp_send_json_error(['error' => 'Invalid nonce']);
        return;
    }
    
    $query = sanitize_text_field($_POST['query'] ?? '');
    $sort = sanitize_key($_POST['sort'] ?? 'popular');
    $page = max(1, intval($_POST['page'] ?? 1));
    $per_page = max(4, min(48, intval($_POST['per_page'] ?? 16)));
    
    $args = [
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $per_page,
        'paged' => $page,
    ];
    
    if (!empty($query)) {
        $args['s'] = $query;
    }
    
    // Сортировка
    switch ($sort) {
        case 'price-asc':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_price';
            $args['order'] = 'ASC';
            break;
        case 'price-desc':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_price';
            $args['order'] = 'DESC';
            break;
        case 'name-asc':
            $args['orderby'] = 'title';
            $args['order'] = 'ASC';
            break;
        case 'newest':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        default: // popular
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = 'total_sales';
            $args['order'] = 'DESC';
    }
    
    $products_query = new WP_Query($args);
    
    // Карточка товара для поиска — в стиле сайта (prod-card, как в shop / на главной)
    function render_search_product_card($product) {
        if (!$product) return '';

        $product_id = $product->get_id();
        $title      = $product->get_name();
        $permalink  = get_permalink($product_id);
        $image_id   = $product->get_image_id();
        $image_url  = $image_id
            ? wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail')
            : wc_placeholder_img_src('woocommerce_thumbnail');

        $regular_price = (float) $product->get_regular_price();
        $sale_price    = (float) $product->get_sale_price();
        $on_sale       = $product->is_on_sale() && $sale_price > 0 && $regular_price > $sale_price;

        // Категория (тип оружия)
        $terms    = wp_get_post_terms($product_id, 'product_cat', ['number' => 1]);
        $cat_name = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';

        // Rarity-класс — общий хелпер темы (pc-*), как в shop/front page
        $rarity_class = function_exists('cs_get_rarity_class') ? cs_get_rarity_class($product) : '';

        ob_start();
        ?>
        <article class="prod-card <?php echo esc_attr($rarity_class); ?>">
            <a href="<?php echo esc_url($permalink); ?>" class="prod-img" aria-label="<?php echo esc_attr($title); ?>">
                <div class="prod-img-bg"></div>
                <div class="prod-hex-glow"></div>
                <div class="prod-hex"></div>
                <img class="prod-weapon-icon" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy" decoding="async">
                <?php if ($on_sale) : ?>
                    <span class="prod-sale-badge">SALE</span>
                <?php endif; ?>
                <button class="prod-fav" type="button" aria-label="Add to wishlist" data-product-id="<?php echo (int) $product_id; ?>" onclick="event.preventDefault()">
                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none" aria-hidden="true">
                        <path d="M7 11.5C7 11.5 1 7.5 1 4C1 2.343 2.343 1 4 1C5.2 1 6.2 1.72 7 2.6C7.8 1.72 8.8 1 10 1C11.657 1 13 2.343 13 4C13 7.5 7 11.5 7 11.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                    </svg>
                </button>
            </a>
            <div class="prod-body">
                <div class="prod-skin-name"><?php echo esc_html($title); ?></div>
                <?php if ($cat_name) : ?>
                    <div class="prod-weapon-type"><?php echo esc_html($cat_name); ?></div>
                <?php endif; ?>
                <div class="prod-price-row">
                    <span class="prod-price"><?php echo wp_kses_post($product->get_price_html()); ?></span>
                    <a href="<?php echo esc_url($permalink); ?>" class="btn-prod-buy" data-product-id="<?php echo (int) $product_id; ?>">Buy</a>
                </div>
            </div>
        </article>
        <?php
        return ob_get_clean();
    }
    
    $html = '';
    if ($products_query->have_posts()) {
        while ($products_query->have_posts()) {
            $products_query->the_post();
            $product = wc_get_product(get_the_ID());
            if ($product) {
                $html .= render_search_product_card($product);
            }
        }
    }
    wp_reset_postdata();
    
    // Возвращаем HTML напрямую (как ожидает ваш JavaScript)
    wp_send_json_success([
        'html' => $html,
        'total' => $products_query->found_posts,
        'has_more' => $products_query->found_posts > $page * $per_page,
    ]);
}


// Добавление класса редкости к карточке товара
function add_rarity_class_to_product_card($classes, $product) {
    // Получаем значение атрибута rarity (pa_rarity)
    $rarity = $product->get_attribute('pa_rarity');
    
    if ($rarity) {
        $rarity = strtolower(trim($rarity));
        
        // Маппинг значений в классы
        switch($rarity) {
            case 'rare':
                $classes[] = 'card-bg--rare';
                break;
            case 'ancient':
                $classes[] = 'card-bg--ancient';
                break;
            case 'legendary':
                $classes[] = 'card-bg--legendary';
                break;
            case 'common':
                $classes[] = 'card-bg--common';
                break;
            case 'uncommon':
                $classes[] = 'card-bg--uncommon';
                break;
            case 'exceedingly rare':
            case 'exceedingly':
                $classes[] = 'card-bg--exceedingly';
                break;
            case 'immortal':
                $classes[] = 'card-bg--immortal';
                break;
        }
    }
    
    return $classes;
}
add_filter('woocommerce_product_get_classes', 'add_rarity_class_to_product_card', 10, 2);

// Альтернативный способ: добавить класс к ссылке через JavaScript
function add_rarity_script() {
    if (is_shop() || is_product_category() || is_product_tag()) {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            function addRarityClass() {
                $('.product-card__link').each(function() {
                    var $link = $(this);
                    var productId = $link.closest('.product').data('product-id') || 
                                   $link.closest('.product').attr('data-product-id');
                    
                    if (productId) {
                        $.ajax({
                            url: wc_add_to_cart_params.ajax_url,
                            type: 'POST',
                            data: {
                                action: 'get_product_rarity',
                                product_id: productId
                            },
                            async: false,
                            success: function(rarity) {
                                if (rarity) {
                                    rarity = rarity.toLowerCase().trim();
                                    var classMap = {
                                        'rare': 'card-bg--rare',
                                        'ancient': 'card-bg--ancient',
                                        'legendary': 'card-bg--legendary',
                                        'common': 'card-bg--common',
                                        'uncommon': 'card-bg--uncommon',
                                        'exceedingly rare': 'card-bg--exceedingly',
                                        'exceedingly': 'card-bg--exceedingly',
                                        'immortal': 'card-bg--immortal'
                                    };
                                    
                                    $link.removeClass(Object.values(classMap).join(' '));
                                    if (classMap[rarity]) {
                                        $link.addClass(classMap[rarity]);
                                    }
                                }
                            }
                        });
                    }
                });
            }
            
            addRarityClass();
            $(document).ajaxComplete(addRarityClass);
        });
        </script>
        <?php
    }
}
add_action('wp_footer', 'add_rarity_script');

// AJAX обработчик для получения редкости
function ajax_get_product_rarity() {
    $product_id = intval($_POST['product_id']);
    $product = wc_get_product($product_id);
    
    if ($product) {
        $rarity = $product->get_attribute('pa_rarity');
        echo $rarity;
    }
    wp_die();
}
add_action('wp_ajax_get_product_rarity', 'ajax_get_product_rarity');
add_action('wp_ajax_nopriv_get_product_rarity', 'ajax_get_product_rarity');


// ============================================================
// AJAX ОБРАБОТЧИК ДЛЯ LOAD MORE В WIDGETE POPULAR PRODUCTS
// ============================================================

add_action('wp_ajax_load_more_products', 'load_more_products_handler');
add_action('wp_ajax_nopriv_load_more_products', 'load_more_products_handler');

function load_more_products_handler() {
    // Проверка nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'load_more_products_nonce')) {
        wp_send_json_error(['error' => 'Invalid nonce', 'received_nonce' => $_POST['nonce'] ?? 'none']);
        return;
    }
    
    $page = max(1, intval($_POST['page'] ?? 1));
    $per_page = max(1, intval($_POST['per_page'] ?? 8));
    $tab = sanitize_key($_POST['tab'] ?? 'knives');
    $orderby = sanitize_key($_POST['orderby'] ?? 'popularity');
    
    // Валидация категории
    $valid_tabs = ['knives', 'gloves', 'sniper', 'rifles'];
    if (!in_array($tab, $valid_tabs)) {
        wp_send_json_error(['error' => 'Invalid category']);
        return;
    }
    
    // Настройка сортировки
    $args = [
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $per_page,
        'paged' => $page,
        'tax_query' => [
            [
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $tab,
            ],
        ],
    ];
    
    switch ($orderby) {
        case 'popularity':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = 'total_sales';
            $args['order'] = 'DESC';
            break;
        case 'date':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        case 'price':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_price';
            $args['order'] = 'ASC';
            break;
        case 'rating':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_wc_average_rating';
            $args['order'] = 'DESC';
            break;
        case 'rand':
            $args['orderby'] = 'rand';
            break;
        default:
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = 'total_sales';
            $args['order'] = 'DESC';
    }
    
    $query = new WP_Query($args);
    
    if (!$query->have_posts()) {
        wp_send_json_success(['html' => '', 'has_more' => false]);
        return;
    }
    
    $basket_url = get_stylesheet_directory_uri() . '/img/basket.svg';
    $html = '';
    
    // Функция для получения редкости товара
    function get_product_rarity_for_loadmore($product_id, $category_slugs) {
        $rarity_map = [
            'knives' => 'immortal',
            'gloves' => 'legendary',
            'sniper' => 'exceedingly',
            'rifles' => 'rare',
            'pistols' => 'uncommon',
        ];
        
        foreach ($category_slugs as $slug) {
            foreach ($rarity_map as $key => $rarity) {
                if (strpos($slug, $key) !== false) {
                    return $rarity;
                }
            }
        }
        
        $rarity_attr = get_post_meta($product_id, '_product_rarity', true);
        if ($rarity_attr && in_array($rarity_attr, ['rare', 'ancient', 'legendary', 'common', 'uncommon', 'exceedingly', 'immortal'])) {
            return $rarity_attr;
        }
        
        return 'common';
    }
    
    while ($query->have_posts()) {
        $query->the_post();
        $product_id = get_the_ID();
        $product = wc_get_product($product_id);
        
        if (!$product) continue;
        
        $categories = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'slugs']);
        $rarity = get_product_rarity_for_loadmore($product_id, $categories);
        
        $image_url = get_the_post_thumbnail_url($product_id, 'full');
        if (!$image_url) {
            $image_url = get_stylesheet_directory_uri() . '/img/weapon.png';
        }
        
        // Генерируем HTML карточки
        ob_start();
        ?>
        <article class="product-card card-bg--<?php echo esc_attr($rarity); ?> reveal" 
                 data-product-id="<?php echo esc_attr($product_id); ?>"
                 style="transition-delay: 0s">
            
            <?php if ($product->is_on_sale()) : ?>
                <span class="product-card__sale">Sale</span>
            <?php endif; ?>
            
            <button class="product-card__wish" aria-label="Add to wishlist" data-product-id="<?php echo esc_attr($product_id); ?>" onclick="event.stopPropagation()">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" />
                </svg>
            </button>
            
            <button class="product-card__basket" type="button" aria-label="Add to cart" 
                    data-product-id="<?php echo esc_attr($product_id); ?>"
                    onclick="event.stopPropagation(); cewAddToCart(this, <?php echo (int)$product_id; ?>)">
                <img src="<?php echo esc_url($basket_url); ?>" alt="" width="20" height="20" aria-hidden="true">
            </button>
            
            <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="product-card__link">
                <div class="product-card__img-wrap">
                    <img class="product-card__img" src="<?php echo esc_url($image_url); ?>" 
                         alt="<?php echo esc_attr($product->get_name()); ?>" loading="lazy">
                </div>
                <div class="product-card__body">
                    <p class="product-card__name"><?php echo esc_html($product->get_name()); ?></p>
                    <div class="product-card__prices">
                        <?php if ($product->is_on_sale() && $product->get_regular_price()) : ?>
                            <span class="product-card__old">$<?php echo esc_html(number_format($product->get_regular_price(), 0)); ?></span>
                            <span class="product-card__new">$<?php echo esc_html(number_format($product->get_sale_price(), 0)); ?></span>
                        <?php else : ?>
                            <span class="product-card__new">$<?php echo esc_html(number_format($product->get_price(), 0)); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        </article>
        <?php
        $html .= ob_get_clean();
    }
    
    wp_reset_postdata();
    
    wp_send_json_success([
        'html' => $html,
        'has_more' => $query->max_num_pages > $page,
    ]);
}

// ============================================================
// AJAX ОБРАБОТЧИК ДЛЯ LOAD MORE В WIDGETE BLOG GRID
// ============================================================

add_action('wp_ajax_load_more_posts', 'load_more_posts_handler');
add_action('wp_ajax_nopriv_load_more_posts', 'load_more_posts_handler');

function load_more_posts_handler() {
    // Проверка nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'load_more_posts_nonce')) {
        wp_send_json_error(['error' => 'Invalid nonce']);
        return;
    }
    
    $page = max(1, intval($_POST['page'] ?? 1));
    $per_page = max(1, intval($_POST['per_page'] ?? 6));
    $category = sanitize_text_field($_POST['category'] ?? 'all');
    
    $args = [
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => $per_page,
        'paged' => $page,
        'orderby' => 'date',
        'order' => 'DESC',
    ];
    
    // Фильтр по категории
    if ($category !== 'all') {
        $args['category_name'] = $category;
    }
    
    $query = new WP_Query($args);
    
    if (!$query->have_posts()) {
        wp_send_json_success(['html' => '', 'has_more' => false, 'posts_count' => 0]);
        return;
    }
    
    $html = '';
    $posts_count = 0;
    
    while ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();
        $post_cats = get_the_category($post_id);
        $cat_slugs = [];
        
        foreach ($post_cats as $cat) {
            $cat_slugs[] = $cat->slug;
        }
        
        $image_url = get_the_post_thumbnail_url($post_id, 'full');
        if (!$image_url) {
            $image_url = get_template_directory_uri() . '/img/cover-blog.png';
        }
        
        ob_start();
        ?>
        <a href="<?php echo esc_url(get_permalink()); ?>" class="blog-card" data-cat="<?php echo esc_attr(implode(' ', $cat_slugs)); ?>">
            <div class="blog-card__image-wrap">
                <img class="blog-card__image" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
            </div>
            <div class="blog-card__body">
                <h3 class="blog-card__title"><?php echo esc_html(get_the_title()); ?></h3>
                <p class="blog-card__text"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20, '...')); ?></p>
            </div>
        </a>
        <?php
        $html .= ob_get_clean();
        $posts_count++;
    }
    
    wp_reset_postdata();
    
    wp_send_json_success([
        'html' => $html,
        'has_more' => $query->max_num_pages > $page,
        'posts_count' => $posts_count,
    ]);
}

// ============================================================
// JS ДЛЯ БУРГЕР-МЕНЮ
// ============================================================

add_action('wp_footer', 'add_burger_menu_script');
function add_burger_menu_script() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var burgerBtn = document.getElementById('burgerBtn');
        var mobileNav = document.getElementById('mobileNav');
        
        if (burgerBtn && mobileNav) {
            burgerBtn.addEventListener('click', function() {
                var isExpanded = this.getAttribute('aria-expanded') === 'true';
                
                // Переключаем состояние
                this.setAttribute('aria-expanded', !isExpanded);
                mobileNav.setAttribute('aria-hidden', isExpanded);
                
                // Переключаем класс для анимации бургера
                this.classList.toggle('header__burger--open');
                
                // Переключаем класс для отображения меню
                mobileNav.classList.toggle('header__mobile-nav--open');
            });
        }
    });
    </script>
    <?php
}
add_action('wp_footer', 'fix_mobile_search');
function fix_mobile_search() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var searchInput = document.getElementById('mobileSearchInput');
        var searchBtn = document.getElementById('mobileSearchBtn');
        
        if (searchInput && searchBtn) {
            function doSearch() {
                var query = searchInput.value.trim();
                if (query) {
                    window.location.href = 'http://testvalya.online/search/?s=' + encodeURIComponent(query);
                }
            }
            
            searchBtn.addEventListener('click', doSearch);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') doSearch();
            });
        }
    });
    </script>
    <?php
}
// ============================================================
// ИСПРАВЛЕНИЕ КНОПКИ КОРЗИНЫ
// ============================================================

add_action('wp_footer', 'fix_cart_button_script', 20);
function fix_cart_button_script() {
    ?>
    <script>
    // Убеждаемся, что функция openCustomCart определена и доступна
    document.addEventListener('DOMContentLoaded', function() {
        // Проверяем, определена ли функция
        if (typeof window.toggleCustomCart !== 'function') {
            // Если нет, определяем её заново
            window.toggleCustomCart = function() {
                console.log('toggleCustomCart called from fix');
                var popup = document.getElementById('customCartPopup');
                if (popup) {
                    if (popup.classList.contains('is-open')) {
                        popup.classList.remove('is-open');
                        setTimeout(function() { 
                            popup.style.display = 'none'; 
                        }, 300);
                    } else {
                        popup.style.display = 'flex';
                        setTimeout(function() {
                            popup.classList.add('is-open');
                        }, 10);
                        // Загружаем содержимое корзины
                        if (typeof loadCartContents === 'function') {
                            loadCartContents();
                        }
                    }
                } else {
                    console.log('Popup not found');
                }
            };
        }
        
        // NB: header cart icon is a link to /cart — do not bind it to the popup.
    });
    </script>
    <?php
}
// ============================================================
// ИСПРАВЛЕНИЕ КОРЗИНЫ (ПОЛНОСТЬЮ)
// ============================================================

add_action('wp_footer', 'fix_cart_completely', 999);
function fix_cart_completely() {
    ?>
    <script>
    // Переопределяем все функции корзины
    (function() {
        // Функция загрузки содержимого корзины (authoritative renderer)
        window.loadCartContents = function() {
            var itemsContainer = document.getElementById('customCartItems');
            var totalSpan = document.getElementById('customCartTotal');
            if (!itemsContainer) return;

            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=get_cart_contents&nonce=<?php echo wp_create_nonce("cart_contents_nonce"); ?>'
            })
            .then(function(response) {
                if (!response.ok) throw new Error('Network error');
                return response.json();
            })
            .then(function(data) {
                if (data.success) {
                    var calculatedTotal = 0;
                    itemsContainer.innerHTML = '';

                    if (data.data.items.length === 0) {
                        itemsContainer.innerHTML = '<div class="custom-cart-empty">Your cart is empty</div>';
                    } else {
                        data.data.items.forEach(function(item) {
                            var itemPrice = parseFloat(item.price) || 0;
                            calculatedTotal += itemPrice * item.quantity;

                            var key  = item.cart_item_key || '';
                            var url  = item.url || '#';
                            var name = item.name || '';
                            var img  = item.image || '';

                            var div = document.createElement('div');
                            div.className = 'custom-cart-item';
                            div.setAttribute('data-key', key);
                            div.setAttribute('data-price', itemPrice);
                            div.innerHTML =
                                '<a class="custom-cart-item__imglink" href="' + url + '">' +
                                    '<img class="custom-cart-item__img" src="' + img + '" alt="' + name + '">' +
                                '</a>' +
                                '<div class="custom-cart-item__info">' +
                                    '<a class="custom-cart-item__name" href="' + url + '">' + name + '</a>' +
                                    '<div class="custom-cart-item__price">$' + itemPrice.toFixed(2) + '</div>' +
                                    '<div class="custom-cart-qty" data-key="' + key + '">' +
                                        '<button type="button" class="custom-cart-qty__btn" data-act="dec" data-key="' + key + '" aria-label="Decrease quantity">&minus;</button>' +
                                        '<input type="text" class="custom-cart-qty__input" inputmode="numeric" value="' + item.quantity + '" data-key="' + key + '" aria-label="Quantity">' +
                                        '<button type="button" class="custom-cart-qty__btn" data-act="inc" data-key="' + key + '" aria-label="Increase quantity">+</button>' +
                                    '</div>' +
                                '</div>' +
                                '<button class="custom-cart-item__remove" aria-label="Remove item" data-key="' + key + '">' +
                                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>' +
                                '</button>';
                            itemsContainer.appendChild(div);
                        });

                        // Remove (uses global helper from add_global_shop_scripts)
                        itemsContainer.querySelectorAll('.custom-cart-item__remove').forEach(function(btn) {
                            btn.addEventListener('click', function() {
                                if (typeof csCartRemove === 'function') csCartRemove(btn.dataset.key);
                            });
                        });

                        // Quantity +/- buttons
                        itemsContainer.querySelectorAll('.custom-cart-qty__btn').forEach(function(btn) {
                            btn.addEventListener('click', function() {
                                var key = btn.dataset.key;
                                var input = itemsContainer.querySelector('.custom-cart-qty__input[data-key="' + key + '"]');
                                if (!input) return;
                                var cur = parseInt(input.value, 10) || 1;
                                var next = btn.dataset.act === 'inc' ? cur + 1 : cur - 1;
                                if (typeof csCartSetQty === 'function') csCartSetQty(key, next);
                            });
                        });

                        // Quantity typed value
                        itemsContainer.querySelectorAll('.custom-cart-qty__input').forEach(function(input) {
                            input.addEventListener('change', function() {
                                var val = parseInt(input.value, 10);
                                if (isNaN(val)) val = 1;
                                if (typeof csCartSetQty === 'function') csCartSetQty(input.dataset.key, val);
                            });
                        });
                    }

                    if (totalSpan) {
                        totalSpan.textContent = '$' + calculatedTotal.toFixed(2);
                    }
                    // Keep the header badge exactly in sync with the cart
                    if (typeof csSetBadge === 'function' && data.data && typeof data.data.count !== 'undefined') {
                        csSetBadge(data.data.count);
                    }
                }
            })
            .catch(function(err) {
                console.error('Load cart error:', err);
                if (itemsContainer) itemsContainer.innerHTML = '<div class="custom-cart-empty">Error loading cart</div>';
            });
        };
        
        // Функция открытия корзины
        window.openCustomCart = function() {
            console.log('openCustomCart called');
            var popup = document.getElementById('customCartPopup');
            if (popup) {
                popup.style.display = 'flex';
                setTimeout(function() {
                    popup.classList.add('is-open');
                }, 10);
                window.loadCartContents();
            } else {
                console.log('Popup not found');
            }
        };
        
        // Функция закрытия корзины
        window.closeCustomCart = function() {
            console.log('closeCustomCart called');
            var popup = document.getElementById('customCartPopup');
            if (popup) {
                popup.classList.remove('is-open');
                setTimeout(function() { 
                    popup.style.display = 'none'; 
                }, 300);
            }
        };
        
        // Функция переключения корзины
        window.toggleCustomCart = function() {
            var popup = document.getElementById('customCartPopup');
            if (popup) {
                if (popup.classList.contains('is-open')) {
                    window.closeCustomCart();
                } else {
                    window.openCustomCart();
                }
            }
        };
        
        // Назначаем обработчики после загрузки DOM
        document.addEventListener('DOMContentLoaded', function() {
            // NB: the header cart icon is a link to the /cart page — we intentionally
            // do NOT bind it to open this popup. The popup is only for add-to-cart.

            // Кнопка закрытия
            var closeBtn = document.querySelector('.custom-cart-popup__close');
            if (closeBtn) {
                closeBtn.removeAttribute('onclick');
                closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.closeCustomCart();
                });
            }

            // Оверлей (клик по фону)
            var overlay = document.querySelector('.custom-cart-popup__overlay');
            if (overlay) {
                overlay.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.closeCustomCart();
                });
            }

            // "Continue shopping" — закрывает popup ("Go to cart" — обычная ссылка на /cart)
            var continueBtn = document.querySelector('.custom-cart-popup__continue');
            if (continueBtn) {
                continueBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.closeCustomCart();
                });
            }
        });
    })();
    </script>
    <?php
}

/**
 * Custom Checkout Override — woodmart-child/functions.php
 */

/* ─────────────────────────────────────────────
   1. Подключаем кастомный CSS только на checkout
   ───────────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', 'custom_checkout_enqueue', 9999 );
function custom_checkout_enqueue() {
    if ( ! is_checkout() ) return;

    wp_enqueue_style(
        'custom-checkout',
        get_stylesheet_directory_uri() . '/css/checkout.css',
        [],
        filemtime( get_stylesheet_directory() . '/css/checkout.css' )
    );

    /* Убиваем стили WooCommerce и WoodMart на этой странице */
    $kill = [
        'woocommerce-general',
        'woocommerce-layout',
        'woocommerce-smallscreen',
        'woocommerce-inline',
        'woodmart-woocommerce',
        'woodmart-style',
        'woodmart-frontend',
    ];
    foreach ( $kill as $handle ) {
        wp_dequeue_style( $handle );
        wp_deregister_style( $handle );
    }
}


/* ─────────────────────────────────────────────
   2. Перехватываем шаблон form-checkout.php
      (работает поверх WoodMart)
   ───────────────────────────────────────────── */
add_filter( 'wc_get_template', 'custom_checkout_template_override', 9999, 5 );
function custom_checkout_template_override( $located, $template_name, $args, $template_path, $default_path ) {
    if ( 'checkout/form-checkout.php' === $template_name ) {
        $custom = get_stylesheet_directory() . '/woocommerce/checkout/form-checkout.php';
        if ( file_exists( $custom ) ) {
            return $custom;
        }
    }
    return $located;
}

add_filter( 'woocommerce_locate_template', 'custom_checkout_locate_template', 9999, 3 );
function custom_checkout_locate_template( $template, $template_name, $template_path ) {
    if ( 'checkout/form-checkout.php' === $template_name ) {
        $custom = get_stylesheet_directory() . '/woocommerce/checkout/form-checkout.php';
        if ( file_exists( $custom ) ) {
            return $custom;
        }
    }
    return $template;
}


/* ─────────────────────────────────────────────
   3. Перехватываем шорткод [woocommerce_checkout]
      — последний рубеж, если WoodMart рендерит
        страницу своим путём
   ───────────────────────────────────────────── */
add_action( 'init', 'custom_override_checkout_shortcode', 9999 );
function custom_override_checkout_shortcode() {
    remove_shortcode( 'woocommerce_checkout' );
    add_shortcode( 'woocommerce_checkout', 'custom_checkout_shortcode_output' );
}

function custom_checkout_shortcode_output( $atts ) {
    // Подключаем WC-объект checkout
    $checkout = WC()->checkout();

    ob_start();
    // Принудительно грузим наш файл
    $template = get_stylesheet_directory() . '/woocommerce/checkout/form-checkout.php';
    if ( file_exists( $template ) ) {
        include $template;
    } else {
        // Фоллбэк на стандарт, если файл вдруг удалён
        wc_get_template( 'checkout/form-checkout.php', [ 'checkout' => $checkout ] );
    }
    return ob_get_clean();
}


/* ─────────────────────────────────────────────
   4. Отключаем WoodMart-специфичные фильтры,
      которые могут подменять шаблоны checkout
   ───────────────────────────────────────────── */
add_action( 'wp', 'custom_disable_woodmart_checkout_hooks', 9999 );
function custom_disable_woodmart_checkout_hooks() {
    if ( ! is_checkout() ) return;

    // WoodMart вешает свои хуки с приоритетом ~10-100
    // Снимаем всё, что может перехватывать checkout-шаблон
    $filters = [
        'wc_get_template',
        'woocommerce_locate_template',
        'wc_get_template_part',
    ];

    global $wp_filter;
    foreach ( $filters as $tag ) {
        if ( empty( $wp_filter[ $tag ] ) ) continue;
        foreach ( $wp_filter[ $tag ]->callbacks as $priority => $callbacks ) {
            foreach ( $callbacks as $cb ) {
                $fn = $cb['function'];
                // Снимаем только woodmart-коллбэки (не трогаем WooCommerce и наши)
                if ( is_array( $fn ) && is_object( $fn[0] ) ) {
                    $class = get_class( $fn[0] );
                    if ( stripos( $class, 'woodmart' ) !== false ) {
                        remove_filter( $tag, $fn, $priority );
                    }
                } elseif ( is_string( $fn ) && stripos( $fn, 'woodmart' ) !== false ) {
                    remove_filter( $tag, $fn, $priority );
                }
            }
        }
    }
}


/* ─────────────────────────────────────────────
   5. Body-class для точечных CSS-правил
   ───────────────────────────────────────────── */
add_filter( 'body_class', function( $classes ) {
    if ( is_checkout() ) {
        $classes[] = 'custom-checkout-active';
    }
    return $classes;
} );

add_filter( 'locale', function( $locale ) {
    return 'en_US';
} );

// ============================================================
// ИСПРАВЛЕНИЕ КНОПКИ PROD-CTA (BUY NOW) - БЕЗ ДУБЛИРОВАНИЯ
// ============================================================

add_action('wp_footer', 'fix_prod_cta_button', 9999);
function fix_prod_cta_button() {
    ?>
    <script>
    // Удаляем все существующие обработчики и добавляем один
    (function() {
        // Функция добавления в корзину
        function addToCartHandler(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var btn = this;
            var productId = btn.dataset.productId;
            
            // Проверяем, не обрабатывается ли уже
            if (btn._processing) return;
            btn._processing = true;
            
            console.log('Add to cart, productId:', productId);
            
            if (!productId) {
                console.error('No product ID');
                btn._processing = false;
                return;
            }
            
            // Отправляем AJAX запрос
            var formData = new FormData();
            formData.append('action', 'woocommerce_ajax_add_to_cart');
            formData.append('product_id', productId);
            formData.append('quantity', 1);
            
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                btn._processing = false;
                if (data.success) {
                    // Instant optimistic badge bump; openCustomCart() reconciles
                    // the exact count from the server when contents load.
                    if (typeof csSetBadge === 'function') {
                        var _b = document.querySelector('.header__cart-badge');
                        var _cur = _b ? (parseInt(_b.textContent, 10) || 0) : 0;
                        csSetBadge(_cur + 1);
                    }
                    if (typeof openCustomCart === 'function') openCustomCart();
                } else {
                    console.error('Error:', data);
                }
            })
            .catch(function(err) {
                btn._processing = false;
                console.error('Fetch error:', err);
            });
        }
        
        // Ждём загрузки DOM
        document.addEventListener('DOMContentLoaded', function() {
            // Находим все кнопки prod-cta и productBuyBtn
            var btns = document.querySelectorAll('.prod-cta, #productBuyBtn');
            
            btns.forEach(function(btn) {
                // Удаляем старый обработчик, если есть (через removeEventListener нельзя удалить анонимную функцию)
                // Поэтому клонируем и заменяем кнопку
                var newBtn = btn.cloneNode(true);
                btn.parentNode.replaceChild(newBtn, btn);
                
                // Добавляем новый обработчик
                newBtn.addEventListener('click', addToCartHandler);
            });
        });
    })();
    </script>
    <?php
}
// ============================================================
// ИСПРАВЛЕНИЕ ВИШЛИСТА (РАБОЧАЯ ВЕРСИЯ)
// ============================================================
// DISABLED: this used a SEPARATE localStorage key ('simple_wishlist_<host>')
// and overwrote .header__wish-badge on every page load — clobbering the real
// sf_wishlist count and breaking the wishlist counter. Wishlist is now handled
// by the single sf_wishlist source (window.toggleWishlist + cs_wishlist_buttons
// + store.js). Left here (unregistered) for reference.
// add_action('wp_footer', 'fix_wishlist_button', 9999);
function fix_wishlist_button() {
    ?>
    <script>
    (function() {
        // Ключ для хранения в localStorage
        var WISHLIST_KEY = 'simple_wishlist_' + window.location.hostname;
        
        // Получить вишлист
        function getWishlist() {
            var wishlist = localStorage.getItem(WISHLIST_KEY);
            return wishlist ? JSON.parse(wishlist) : [];
        }
        
        // Сохранить вишлист
        function saveWishlist(wishlist) {
            localStorage.setItem(WISHLIST_KEY, JSON.stringify(wishlist));
            updateWishlistCount();
            updateWishlistButtons();
        }
        
        // Обновить счетчик в шапке
        function updateWishlistCount() {
            var count = getWishlist().length;
            var badges = document.querySelectorAll('.header__wish-badge, .header__wishlist-count, .wishlist-count, .header__wish-badge');
            badges.forEach(function(el) {
                if (el) {
                    if (count > 0) {
                        el.textContent = count;
                        el.style.display = 'inline-flex';
                    } else {
                        el.textContent = '0';
                        el.style.display = 'none';
                    }
                }
            });
            // Обновляем текст на странице вишлиста, если она открыта
            var wishlistCountSpan = document.querySelector('.wishlist-count');
            if (wishlistCountSpan) wishlistCountSpan.textContent = count;
        }
        
        // Обновить состояние всех кнопок вишлиста
        function updateWishlistButtons() {
            var wishlist = getWishlist();
            var btns = document.querySelectorAll('.prod-wish, .product-card__wish, #productWishText');
            btns.forEach(function(btn) {
                var productId = btn.dataset.productId;
                if (productId && wishlist.includes(productId.toString())) {
                    btn.classList.add('active');
                    var span = btn.querySelector('#wishText, .wish-text');
                    if (span) span.textContent = 'Remove from Wishlist';
                } else {
                    btn.classList.remove('active');
                    var span = btn.querySelector('#wishText, .wish-text');
                    if (span) span.textContent = 'Add to Wishlist';
                }
            });
        }
        
        // Добавить/удалить из вишлиста — делегируем в window.toggleWishlist
        // чтобы синхронизация шла через sf_wishlist (store.js)
        function toggleWishlist(btn, productId) {
            if (typeof window.toggleWishlist === 'function') {
                window.toggleWishlist(btn, productId);
            }
        }
        
        // Уведомление
        function showNotification(message, type) {
            var notification = document.createElement('div');
            notification.innerHTML = '<span>' + message + '</span>';
            notification.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;padding:12px 24px;border-radius:8px;background:#1a1a1a;color:#fff;font-family:Manrope,sans-serif;font-size:14px;box-shadow:0 4px 12px rgba(0,0,0,0.3);z-index:100000;';
            notification.style.borderLeft = '4px solid #F5222D';
            document.body.appendChild(notification);
            setTimeout(function() {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                notification.style.transition = 'all 0.3s ease';
                setTimeout(function() { notification.remove(); }, 2500);
            }, 2500);
        }
        
        // Обработчик клика
        function wishlistClickHandler(e) {
            e.preventDefault();
            e.stopPropagation();
            var productId = this.dataset.productId;
            if (productId) {
                toggleWishlist(this, productId);
            }
        }
        
        // Инициализация
        document.addEventListener('DOMContentLoaded', function() {
            updateWishlistCount();
            updateWishlistButtons();
            
            // Навешиваем обработчики на все кнопки вишлиста
            var selectors = ['.prod-wish', '.product-card__wish', '#productWishText'];
            selectors.forEach(function(selector) {
                var btns = document.querySelectorAll(selector);
                btns.forEach(function(btn) {
                    // Клонируем чтобы убрать старые обработчики
                    var newBtn = btn.cloneNode(true);
                    btn.parentNode.replaceChild(newBtn, btn);
                    newBtn.addEventListener('click', wishlistClickHandler);
                });
            });
        });
    })();
    </script>
    <?php
}

// ============================================================
// WISHLIST PAGE SHORTCODE [sf_wishlist]
// Add this shortcode to the Elementor wishlist page via Shortcode widget
// ============================================================
add_shortcode('sf_wishlist', function() {
    $shop_url = get_permalink( wc_get_page_id('shop') );
    if ( ! $shop_url ) $shop_url = home_url( '/shop/' );
    ob_start();
    ?>
    <div class="wishlist-page">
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

                <!-- Grid is injected here by store.js (renderWishlistPage) -->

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
    </div>
    <?php
    return ob_get_clean();
});


// ============================================================
// AJAX ОБРАБОТЧИК ДЛЯ SHOP GRID WIDGET (sf_shop_filter)
// ============================================================

add_action('wp_ajax_sf_shop_filter', 'sf_shop_filter_handler');
add_action('wp_ajax_nopriv_sf_shop_filter', 'sf_shop_filter_handler');

function sf_shop_filter_handler() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'sf_shop_filter')) {
        wp_send_json_error(['error' => 'Invalid nonce']);
        return;
    }

    $page            = max(1, intval($_POST['page'] ?? 1));
    $per_page        = max(4, min(100, intval($_POST['per_page'] ?? 16)));
    $sort            = sanitize_key($_POST['sort'] ?? 'popular');
    $search          = sanitize_text_field($_POST['search'] ?? '');
    $active_category = sanitize_text_field($_POST['active_category'] ?? 'all');
    $price_min       = floatval($_POST['price_min'] ?? 0);
    $price_max       = floatval($_POST['price_max'] ?? 999999);

    // !! wp_unslash перед json_decode — sanitize_text_field ломает кавычки в JSON
    $categories = json_decode(wp_unslash($_POST['categories_json'] ?? '[]'), true) ?: [];
    $rarities   = json_decode(wp_unslash($_POST['rarities_json']   ?? '[]'), true) ?: [];
    $exteriors  = json_decode(wp_unslash($_POST['exteriors_json']  ?? '[]'), true) ?: [];
    $quick      = json_decode(wp_unslash($_POST['quickFilters']    ?? '{}'), true) ?: [];

    $basket_url = get_stylesheet_directory_uri() . '/img/basket.svg';
    $rarity_map = [
        'knives'  => 'immortal',
        'gloves'  => 'legendary',
        'sniper'  => 'exceedingly',
        'rifles'  => 'rare',
        'pistols' => 'uncommon',
    ];

    // ── Tax Query ──────────────────────────────────────────────
    $tax_query  = ['relation' => 'AND'];
    $meta_query = ['relation' => 'AND'];

    if ($active_category && $active_category !== 'all') {
        $tax_query[] = ['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => [$active_category]];
    }
    if (!empty($categories)) {
        $tax_query[] = ['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $categories, 'operator' => 'IN'];
    }
    if (!empty($rarities)) {
        $tax_query[] = ['taxonomy' => 'pa_rarity', 'field' => 'slug', 'terms' => $rarities, 'operator' => 'IN'];
    }
    if (!empty($exteriors)) {
        $tax_query[] = ['taxonomy' => 'pa_exterior', 'field' => 'slug', 'terms' => $exteriors, 'operator' => 'IN'];
    }

    // Rare & Above
    if (!empty($quick['rare'])) {
        $tax_query[] = [
            'taxonomy' => 'pa_rarity',
            'field'    => 'slug',
            'terms'    => ['rare', 'legendary', 'ancient', 'exceedingly-rare', 'exceedingly_rare', 'immortal'],
            'operator' => 'IN',
        ];
    }

    // Under $100
    if (!empty($quick['under100'])) {
        $meta_query[] = ['key' => '_price', 'value' => 100, 'compare' => '<', 'type' => 'NUMERIC'];
    }

    // Price range
    if ($price_min > 0 || $price_max < 999999) {
        $meta_query[] = ['key' => '_price', 'value' => [$price_min, $price_max], 'compare' => 'BETWEEN', 'type' => 'NUMERIC'];
    }

    // ── Best Deals: PHP-сортировка по % скидки ─────────────────
    $need_php_sort = (!empty($quick['sale']) || $sort === 'discount');

    // ── Базовые аргументы ──────────────────────────────────────
    $args = [
        'post_type'   => 'product',
        'post_status' => 'publish',
        'tax_query'   => $tax_query,
        'meta_query'  => $meta_query,
    ];

    if (!empty($search)) {
        $args['s'] = $search;
    }

    if (!empty($quick['sale'])) {
        $sale_ids = wc_get_product_ids_on_sale();
        if (empty($sale_ids)) {
            wp_send_json_success(['html' => '', 'total_found' => 0, 'has_more' => false]);
            return;
        }
        $args['post__in'] = $sale_ids;
    }

    if ($need_php_sort) {
        $args['posts_per_page'] = -1;
        $args['orderby']        = 'date';
        $args['order']          = 'DESC';
    } else {
        // ── Trending: total_sales DESC, но включаем товары БЕЗ этого meta ──
        if (!empty($quick['trending'])) {
            $args['posts_per_page'] = $per_page;
            $args['paged']          = $page;
            // Включаем товары независимо от наличия meta total_sales
            $meta_query[] = [
                'relation' => 'OR',
                ['key' => 'total_sales', 'compare' => 'EXISTS'],
                ['key' => 'total_sales', 'compare' => 'NOT EXISTS'],
            ];
            $args['meta_query'] = $meta_query;
            $args['orderby']    = ['meta_value_num' => 'DESC', 'date' => 'DESC'];
            $args['meta_key']   = 'total_sales';
            $args['order']      = 'DESC';
        } else {
            $orderby  = 'meta_value_num';
            $meta_key = 'total_sales';
            $order    = 'DESC';

            switch ($sort) {
                case 'price-asc':  $meta_key = '_price'; $order = 'ASC';  break;
                case 'price-desc': $meta_key = '_price'; $order = 'DESC'; break;
                case 'new':        $orderby = 'date'; $meta_key = '';     break;
                default:           $meta_key = 'total_sales'; $order = 'DESC';
            }

            $args['posts_per_page'] = $per_page;
            $args['paged']          = $page;
            $args['orderby']        = $orderby;
            $args['order']          = $order;
            if (!empty($meta_key)) {
                $args['meta_key'] = $meta_key;
            }
        }
    }

    $query       = new WP_Query($args);
    $html        = '';
    $total_found = 0;
    $has_more    = false;

    if ($need_php_sort) {
        $all = [];
        while ($query->have_posts()) {
            $query->the_post();
            $product = wc_get_product(get_the_ID());
            if (!$product) continue;
            $regular = (float) $product->get_regular_price();
            $sale    = (float) $product->get_sale_price();
            $has_dis = $sale && $regular && $regular > $sale;
            $pct     = ($has_dis && $regular > 0) ? round(100 - ($sale / $regular * 100)) : 0;
            $all[]   = ['product' => $product, 'pct' => $pct];
        }
        wp_reset_postdata();

        usort($all, fn($a, $b) => $b['pct'] <=> $a['pct']);

        $total_found = count($all);
        $offset      = ($page - 1) * $per_page;
        $has_more    = $total_found > ($offset + $per_page);
        foreach (array_slice($all, $offset, $per_page) as $item) {
            $html .= sf_shop_render_card($item['product'], $rarity_map, $basket_url);
        }
    } else {
        $total_found = $query->found_posts;
        $has_more    = $query->max_num_pages > $page;
        while ($query->have_posts()) {
            $query->the_post();
            $product = wc_get_product(get_the_ID());
            if ($product) $html .= sf_shop_render_card($product, $rarity_map, $basket_url);
        }
        wp_reset_postdata();
    }

    wp_send_json_success([
        'html'        => $html,
        'total_found' => $total_found,
        'has_more'    => $has_more,
    ]);
}

// Вспомогательная функция рендера карточки
function sf_shop_render_card($product, $rarity_map, $basket_url) {
    $product_id    = $product->get_id();
    $title         = $product->get_name();
    $permalink     = get_permalink($product_id);
    $image_id      = $product->get_image_id();
    $image_url     = $image_id
        ? wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail')
        : wc_placeholder_img_src('woocommerce_thumbnail');

    $regular_price = (float) $product->get_regular_price();
    $sale_price    = (float) $product->get_sale_price();
    $current_price = $sale_price ?: $regular_price;
    $has_discount  = $sale_price && $regular_price && $regular_price > $sale_price;
    $discount_pct  = ($has_discount && $regular_price > 0)
        ? round(100 - ($sale_price / $regular_price * 100))
        : 0;

    $rarity    = 'common';
    $cat_slugs = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'slugs']);
    foreach ($cat_slugs as $slug) {
        foreach ($rarity_map as $key => $r) {
            if (strpos($slug, $key) !== false) { $rarity = $r; break 2; }
        }
    }

    ob_start(); ?>
    <article class="product-card card-bg--<?php echo esc_attr($rarity); ?>" data-product-id="<?php echo esc_attr($product_id); ?>">

        <button class="product-card__wish" aria-label="Add to wishlist" data-product-id="<?php echo esc_attr($product_id); ?>">
            <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
            </svg>
        </button>

        <?php if ($has_discount) : ?>
            <span class="product-card__sale">-<?php echo esc_html($discount_pct); ?>%</span>
        <?php endif; ?>

        <button class="product-card__basket" type="button" aria-label="Add to cart"
                data-product-id="<?php echo esc_attr($product_id); ?>"
                onclick="event.stopPropagation(); cewAddToCart(this, <?php echo (int)$product_id; ?>)">
            <img src="<?php echo esc_url($basket_url); ?>" alt="" width="20" height="20">
        </button>

        <a href="<?php echo esc_url($permalink); ?>" class="product-card__link">
            <div class="product-card__img-wrap">
                <img class="product-card__img" src="<?php echo esc_url($image_url); ?>"
                     alt="<?php echo esc_attr($title); ?>" loading="lazy">
            </div>
            <div class="product-card__body">
                <p class="product-card__name"><?php echo esc_html($title); ?></p>
                <div class="product-card__prices">
                    <?php if ($has_discount) : ?>
                        <span class="product-card__old"><?php echo wc_price($regular_price); ?></span>
                        <span class="product-card__new"><?php echo wc_price($sale_price); ?></span>
                    <?php else : ?>
                        <span class="product-card__new"><?php echo wc_price($current_price); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    </article>
    <?php
    return ob_get_clean();
}


// ============================================================
// SHOP PAGE — Rarity helper + WooCommerce query filters
// ============================================================

/**
 * Returns a CSS rarity class for a product.
 * Priority: product tag > pa_rarity attribute > category mapping.
 * Maps to 7-type rarity system (pc-ancient, pc-uncommon, pc-legendary,
 * pc-immortal, pc-rare, pc-common, pc-exceedingly).
 */
if ( ! function_exists( 'cs_get_rarity_class' ) ) {
    function cs_get_rarity_class( WC_Product $product ) {
        $id = $product->get_id();

        $slug_map = [
            'ancient'          => 'pc-ancient',
            'uncommon'         => 'pc-uncommon',
            'legendary'        => 'pc-legendary',
            'immortal'         => 'pc-immortal',
            'rare'             => 'pc-rare',
            'common'           => 'pc-common',
            'exceedingly'      => 'pc-exceedingly',
            'exceedingly-rare' => 'pc-exceedingly',
        ];

        // 1. Product tags
        $tags = wp_get_post_terms( $id, 'product_tag', [ 'fields' => 'slugs' ] );
        if ( ! is_wp_error( $tags ) ) {
            foreach ( $tags as $tag ) {
                if ( isset( $slug_map[ $tag ] ) ) return $slug_map[ $tag ];
            }
        }

        // 2. pa_rarity attribute taxonomy
        if ( taxonomy_exists( 'pa_rarity' ) ) {
            $attr = wp_get_post_terms( $id, 'pa_rarity', [ 'fields' => 'slugs' ] );
            if ( ! is_wp_error( $attr ) ) {
                foreach ( $attr as $s ) {
                    if ( isset( $slug_map[ $s ] ) ) return $slug_map[ $s ];
                }
            }
        }

        // 3. Category-based fallback
        $terms = wp_get_post_terms( $id, 'product_cat', [ 'number' => 1 ] );
        if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
            $cat_map = [
                'knives'        => 'pc-ancient',
                'knife'         => 'pc-ancient',
                'gloves'        => 'pc-legendary',
                'glove'         => 'pc-legendary',
                'sniper-rifles' => 'pc-rare',
                'sniper'        => 'pc-rare',
                'rifles'        => 'pc-uncommon',
                'rifle'         => 'pc-uncommon',
                'pistols'       => 'pc-common',
                'pistol'        => 'pc-common',
                'smgs'          => 'pc-common',
                'smg'           => 'pc-common',
                'machineguns'   => 'pc-common',
                'machinegun'    => 'pc-common',
                'heavy'         => 'pc-exceedingly',
            ];
            return $cat_map[ $terms[0]->slug ] ?? 'pc-common';
        }

        return '';
    }
}

/**
 * Product page — "You may also like" section data.
 *
 * Returns up to $limit published, catalog-visible, purchasable WC_Product objects
 * for the related-products block on the single product page.
 *
 * Source priority (no hardcoded IDs — everything pulled live from WooCommerce):
 *   1. Products sharing a category with the current product.
 *   2. Top-up from the general catalogue if fewer than $limit were found.
 *
 * Products without a featured image are skipped while better candidates exist,
 * and only used as a last resort to reach the requested count.
 * The current product is always excluded.
 *
 * @param WC_Product $product Current product.
 * @param int        $limit   How many products to return (default 6).
 * @return WC_Product[]
 */
if ( ! function_exists( 'cs_pp_related_products' ) ) {
    function cs_pp_related_products( $product, $limit = 6 ) {
        if ( ! $product instanceof WC_Product || ! function_exists( 'wc_get_products' ) ) {
            return [];
        }

        $limit   = max( 1, (int) $limit );
        $found   = [];
        $exclude = [ $product->get_id() ];

        // Collect valid products from a wc_get_products() query into $found.
        $collect = function ( array $args, $require_image = true )
            use ( &$found, &$exclude, $limit ) {

            if ( count( $found ) >= $limit ) {
                return;
            }

            $defaults = [
                'status'     => 'publish',
                'limit'      => $limit * 4,
                'exclude'    => $exclude,
                'orderby'    => 'date',
                'order'      => 'DESC',
                'visibility' => 'catalog',
                'return'     => 'objects',
            ];

            $products = wc_get_products( wp_parse_args( $args, $defaults ) );

            foreach ( $products as $p ) {
                if ( count( $found ) >= $limit ) {
                    break;
                }
                if ( in_array( $p->get_id(), $exclude, true ) ) {
                    continue;
                }
                if ( ! $p->is_visible() || ! $p->is_purchasable() ) {
                    continue;
                }
                if ( $require_image && ! $p->get_image_id() ) {
                    continue; // prefer products with imagery; topped up later if needed
                }

                $found[]   = $p;
                $exclude[] = $p->get_id();
            }
        };

        // 1. Same category as the current product.
        $cat_slugs = wp_get_post_terms(
            $product->get_id(),
            'product_cat',
            [ 'fields' => 'slugs' ]
        );
        if ( ! is_wp_error( $cat_slugs ) && ! empty( $cat_slugs ) ) {
            $collect( [ 'category' => $cat_slugs ], true );
        }

        // 2. Top up from the whole catalogue (with images).
        $collect( [], true );

        // 3. Last resort — allow products without a featured image.
        if ( count( $found ) < $limit ) {
            $collect( [], false );
        }

        return array_slice( $found, 0, $limit );
    }
}

/**
 * Apply price and exterior filters to WooCommerce product query
 * from GET params: min_price, max_price, filter_exterior
 */
add_action( 'woocommerce_product_query', 'cs_shop_apply_query_filters' );
function cs_shop_apply_query_filters( WP_Query $q ) {
    // Price range
    $min = ( isset( $_GET['min_price'] ) && $_GET['min_price'] !== '' ) ? absint( $_GET['min_price'] ) : null;
    $max = ( isset( $_GET['max_price'] ) && $_GET['max_price'] !== '' ) ? absint( $_GET['max_price'] ) : null;

    if ( $min !== null || $max !== null ) {
        $meta_query = (array) $q->get( 'meta_query' );
        if ( $min !== null ) {
            $meta_query[] = [ 'key' => '_price', 'value' => $min, 'compare' => '>=', 'type' => 'NUMERIC' ];
        }
        if ( $max !== null ) {
            $meta_query[] = [ 'key' => '_price', 'value' => $max, 'compare' => '<=', 'type' => 'NUMERIC' ];
        }
        $q->set( 'meta_query', $meta_query );
    }

    // Exterior attribute filter
    if ( ! empty( $_GET['filter_exterior'] ) && taxonomy_exists( 'pa_exterior' ) ) {
        $tax_query = (array) $q->get( 'tax_query' );
        $tax_query[] = [
            'taxonomy' => 'pa_exterior',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_GET['filter_exterior'] ),
            'operator' => 'IN',
        ];
        $q->set( 'tax_query', $tax_query );
    }
}

// ============================================================
// SHOP ARCHIVE — force archive-product.php past all overrides
//
// Load order on template_include filter:
//   10 — WooCommerce: sets archive-product.php (correct)
//   11 — Elementor page-templates: sees is_singular()=true on shop page,
//         overrides back to elementor_header_footer.php  ← bypassed here
//   20 — Woodmart: checks has_custom_layout('shop_archive');
//         woodmart_layout_id filter makes it return false → passes through
//   25 — OUR FILTER: forces archive-product.php after Elementor override
//
// Two complementary mechanisms:
//  1. woodmart_layout_id → prevents Woodmart from calling display_template()
//  2. template_include @25 → overrides Elementor's priority-11 interference
// ============================================================

// Mechanism 1: block Woodmart layout (no-op if wd_layouts_conditions is empty,
// safety measure in case layouts are configured later)
add_filter( 'woodmart_layout_id', function ( $id ) {
    if ( ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
        return $id;
    }
    if ( ! file_exists( get_stylesheet_directory() . '/woocommerce/archive-product.php' ) ) {
        return $id;
    }
    return false;
} );

// Mechanism 2: override after Elementor (priority 11) re-sets elementor template
add_filter( 'template_include', function ( $template ) {
    if ( ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
        return $template;
    }
    $custom_tpl = get_stylesheet_directory() . '/woocommerce/archive-product.php';
    if ( file_exists( $custom_tpl ) ) {
        return $custom_tpl;
    }
    return $template;
}, 25 );
?>