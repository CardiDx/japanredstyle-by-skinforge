<?php
/**
 * Plugin Name: Custom Elementor Widgets
 * Description: Кастомные виджеты Elementor — SkinForge/Artfolio тема
 * Version: 2.1.0
 * Text Domain: custom-elementor-widgets
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ── Полифилл ───────────────────────────────────────────────────────────── */
function cew_polyfill() { ?>
<script>
if(!window.crypto)window.crypto={};
if(!window.crypto.randomUUID){window.crypto.randomUUID=function(){return([1e7]+-1e3+-4e3+-8e3+-1e11).replace(/[018]/g,function(c){return(c^window.crypto.getRandomValues(new Uint8Array(1))[0]&15>>c/4).toString(16)});};}
</script>
<?php }
add_action('wp_head',   'cew_polyfill', 0);
add_action('admin_head','cew_polyfill', 0);

/* ── Init ───────────────────────────────────────────────────────────────── */
function cew_init() {
    if (!did_action('elementor/loaded')) {
        add_action('admin_notices', function(){ echo '<div class="error"><p><strong>Custom Elementor Widgets</strong> требует активный Elementor.</p></div>'; });
        return;
    }
    add_action('elementor/widgets/register', 'cew_register');
    add_action('elementor/elements/categories_registered', function($m){
        $m->add_category('skinforge', ['title'=>'SkinForge Widgets','icon'=>'fa fa-gamepad']);
    });
}
add_action('plugins_loaded', 'cew_init');

/* ── Регистрация ────────────────────────────────────────────────────────── */
function cew_register($wm) {
    $dir = plugin_dir_path(__FILE__) . 'widgets/';

    $widgets = [
        // ── Страница Shop (4 отдельных виджета) ──
        'shop-category-tabs-widget.php' => 'Shop_Category_Tabs_Widget',
        'shop-toolbar-widget.php'       => 'Shop_Toolbar_Widget',
        'shop-filter-panel-widget.php'  => 'Shop_Filter_Panel_Widget',
        'shop-grid-widget.php'          => 'Shop_Grid_Widget',

        // ── Страница Discounts ──
        'discounts-page-widget.php'     => 'Discounts_Page_Widget',
        
        /* ── Страница DISCOUNTS (4 виджета) ── */
        'disc-featured-deal-widget.php' => 'Disc_Featured_Deal_Widget',
        'disc-controls-widget.php'      => 'Disc_Controls_Widget',
        'disc-grid-widget.php'          => 'Disc_Grid_Widget',
        'disc-flash-deals-widget.php'   => 'Disc_Flash_Deals_Widget',

        // ── Страница Blog ──
        'blog-page-widget.php'          => 'Blog_Page_Widget',

        'hero.php'          => 'Hero_Widget',

        // ── Уже существующие ──
        'shop-grid-cards-widget.php'    => 'Shop_Grid_Cards_Widget',
        'hero-product-card-widget.php'  => 'Hero_Product_Card_Widget',
        'trending-slider-widget.php'    => 'Trending_Slider_Widget',
        'popular-products-widget.php'   => 'Popular_Products_Widget',
        'trust-section-widget.php'      => 'Trust_Section_Widget',
        'blog-grid-widget.php'          => 'Blog_Grid_Widget',
        'subscribe-widget.php'          => 'Subscribe_Widget',
        'reviews-widget.php'            => 'Reviews_Widget',

        // ── Product ──
        'product-breadcrumb-widget.php'   => 'Product_Breadcrumb_Widget',
        'product-visual-widget.php'       => 'Product_Visual_Widget',
        'product-purchase-widget.php'     => 'Product_Purchase_Widget',
        'product-details-widget.php'      => 'Product_Details_Widget',
        'related-products-widget.php'     => 'Related_Products_Widget',
        'product-sticky-bar-widget.php'   => 'Product_Sticky_Bar_Widget',
        
        'shop-categories-grid-widget.php' => 'Shop_Categories_Grid_Widget',
    ];

    foreach ($widgets as $file => $class) {
        $path = $dir . $file;
        if (file_exists($path) && filesize($path) > 0) {
            require_once $path;
            if (class_exists($class)) $wm->register(new $class());
        }
    }
}

/* ── AJAX: Add to Cart ──────────────────────────────────────────────────── */
add_action('wp_ajax_woocommerce_ajax_add_to_cart',        'cew_add_to_cart');
add_action('wp_ajax_nopriv_woocommerce_ajax_add_to_cart', 'cew_add_to_cart');
function cew_add_to_cart() {
    $pid = intval($_POST['product_id'] ?? 0);
    $qty = intval($_POST['quantity']   ?? 1);
    if (!$pid) wp_send_json_error('No ID');
    $ok = WC()->cart->add_to_cart($pid, $qty);
    if ($ok) { WC()->cart->calculate_totals(); wp_send_json_success(['count'=>WC()->cart->get_cart_contents_count()]); }
    wp_send_json_error('Cannot add');
}

/* ── Global JS (ajaxurl) ────────────────────────────────────────────────
 * NOTE: cewAddToCart is intentionally NOT defined here. The theme
 * (woodmart-child: add_global_shop_scripts) provides the canonical
 * window.cewAddToCart that adds to cart AND opens the cart popup. Defining
 * a hoisted `function cewAddToCart(){}` here would bind window.cewAddToCart
 * first and shadow the theme's version (its `|| function` guard would skip),
 * breaking the add-to-cart popup. */

add_action('wp_head', function(){
    echo '<script>var ajaxurl="'.admin_url('admin-ajax.php').'";</script>';
});
