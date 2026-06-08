<?php
/**
 * Widget: Product Breadcrumb - Dynamic
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Product_Breadcrumb_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'product_breadcrumb_widget'; }
    public function get_title() { return 'Product: Breadcrumb'; }
    public function get_icon() { return 'eicon-breadcrumb'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('content_section', [
            'label' => 'Breadcrumb Settings',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('shop_page_url', [
            'label' => 'Shop Page URL',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '/shop-2/',
            'description' => 'Ссылка на страницу магазина (например: /shop/ или /shop-2/)',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $product_id = get_the_ID();
        
        // Проверяем, что это страница товара
        if (!$product_id || get_post_type($product_id) !== 'product') {
            echo '<p>Product not found</p>';
            return;
        }
        
        $product = wc_get_product($product_id);
        if (!$product || !is_object($product) || !is_a($product, 'WC_Product')) {
            echo '<p>Product not found</p>';
            return;
        }
        
        $product_name = $product->get_name();
        $product_permalink = get_permalink($product_id);
        
        // Получаем первую категорию товара
        $categories = get_the_terms($product_id, 'product_cat');
        $category_name = '';
        $category_url = '';
        $category_slug = '';
        
        if ($categories && !is_wp_error($categories) && !empty($categories)) {
            // Ищем не пустую категорию
            foreach ($categories as $cat) {
                if ($cat->count > 0) {
                    $category = $cat;
                    break;
                }
            }
            if (!isset($category)) {
                $category = reset($categories);
            }
            $category_name = $category->name;
            $category_slug = $category->slug;
            // Ссылка на категорию через WordPress
            $category_url = get_term_link($category);
            if (is_wp_error($category_url)) {
                $category_url = '';
            }
        }
        
        // Ссылка на магазин
        $shop_url = home_url($settings['shop_page_url']);
        
        // Если нужно с параметром категории для фильтрации на shop-2
        $shop_category_url = $category_slug ? add_query_arg('cat', $category_slug, $shop_url) : $shop_url;
        ?>
        <nav class="prod-breadcrumb" aria-label="Breadcrumb">
            <div class="container">
                <ol class="prod-breadcrumb__list" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="prod-breadcrumb__link" itemprop="item">
                            <span itemprop="name">Home</span>
                        </a>
                        <meta itemprop="position" content="1" />
                    </li>
                    <li aria-hidden="true" class="prod-breadcrumb__sep">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="<?php echo esc_url($shop_url); ?>" class="prod-breadcrumb__link" itemprop="item">
                            <span itemprop="name">Shop</span>
                        </a>
                        <meta itemprop="position" content="2" />
                    </li>
                    
                    <?php if ($category_url && $category_name) : ?>
                    <li aria-hidden="true" class="prod-breadcrumb__sep">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="<?php echo esc_url($category_url); ?>" class="prod-breadcrumb__link" itemprop="item">
                            <span itemprop="name"><?php echo esc_html($category_name); ?></span>
                        </a>
                        <meta itemprop="position" content="3" />
                    </li>
                    <?php endif; ?>
                    
                    <li aria-hidden="true" class="prod-breadcrumb__sep">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                    </li>
                    <li class="prod-breadcrumb__current" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <span itemprop="name"><?php echo esc_html($product_name); ?></span>
                        <meta itemprop="position" content="<?php echo $category_url ? '4' : '3'; ?>" />
                    </li>
                </ol>
            </div>
        </nav>
        
        <?php
    }
}