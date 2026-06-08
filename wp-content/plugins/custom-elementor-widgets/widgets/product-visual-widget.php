<?php
/**
 * Widget: Product Visual (Image + Float Bar) - Dynamic
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Product_Visual_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'product_visual_widget'; }
    public function get_title() { return 'Product: Visual Stage'; }
    public function get_icon() { return 'eicon-image-rollover'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('visual_section', [
            'label' => 'Visual Settings',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('default_image', [
            'label' => 'Default Image (fallback)',
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => ['url' => ''],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        
         // ОТЛАДКА - выведет информацию в HTML комментариях
    echo '<!-- DEBUG: Current Post ID = ' . get_the_ID() . ' -->';
    echo '<!-- DEBUG: Current Post Type = ' . get_post_type() . ' -->';
    echo '<!-- DEBUG: Is singular product? ' . (is_singular('product') ? 'yes' : 'no') . ' -->';
        
        // Получаем ID текущего товара
        $product_id = get_the_ID();
        
        // Проверяем, что это товар
        if (!$product_id || get_post_type($product_id) !== 'product') {
            echo '<p>Product not found</p>';
            return;
        }
        
        // Получаем объект товара
        $product = wc_get_product($product_id);
        
        // Проверяем, что объект получен корректно
        if (!$product || !is_object($product) || !is_a($product, 'WC_Product')) {
            echo '<p>Product not found</p>';
            return;
        }
        
        // Получаем изображение товара
        $image_id = $product->get_image_id();
        $image_url = '';
        
        if ($image_id) {
            $image_url = wp_get_attachment_image_url($image_id, 'full');
        }
        
        if (!$image_url && !empty($s['default_image']['url'])) {
            $image_url = $s['default_image']['url'];
        }
        
        // Получаем редкость из атрибутов
        $rarity = 'Common';
        $rarity_color = '#B0C3D9';
        $rarity_terms = get_the_terms($product_id, 'pa_rarity');
        if ($rarity_terms && !is_wp_error($rarity_terms) && !empty($rarity_terms)) {
            $rarity = $rarity_terms[0]->name;
            $rarity_slug = $rarity_terms[0]->slug;
            $rarity_colors = [
                'immortal' => '#E4AE39',
                'ancient' => '#EB4B4B',
                'exceedingly' => '#D32CE6',
                'legendary' => '#8847FF',
                'rare' => '#4B69FF',
                'uncommon' => '#5E98D9',
                'common' => '#B0C3D9',
            ];
            $rarity_color = isset($rarity_colors[$rarity_slug]) ? $rarity_colors[$rarity_slug] : '#B0C3D9';
        }
        
        // Получаем float value
        $float_val = get_post_meta($product_id, '_float_value', true);
        if (!$float_val) {
            $float_val = 0.00;
        }
        $float_val = floatval($float_val);
        $float_pct = min(100, max(0, ($float_val / 0.08) * 100));
        ?>
        <div class="prod-visual">
            <div class="prod-visual__stage" id="productStage">
                <div class="prod-visual__glow prod-visual__glow--1" aria-hidden="true"></div>
                <div class="prod-visual__glow prod-visual__glow--2" aria-hidden="true"></div>
                
                <span class="prod-rarity-pill" style="background: <?php echo esc_attr($rarity_color); ?>20; border-color: <?php echo esc_attr($rarity_color); ?>50; color: <?php echo esc_attr($rarity_color); ?>;">
                    <svg width="8" height="8" viewBox="0 0 8 8" aria-hidden="true"><circle cx="4" cy="4" r="4" fill="currentColor"/></svg>
                    <?php echo esc_html($rarity); ?>
                </span>
                
                <button class="product-card__wish" type="button" aria-label="Add to wishlist" data-product-id="<?php echo $product_id; ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                </button>
                
                <?php if ($image_url) : ?>
                <img class="prod-visual__img" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" draggable="false">
                <?php endif; ?>
                <div class="prod-visual__grid" aria-hidden="true"></div>
            </div>

            <div class="prod-float">
                <div class="prod-float__header">
                    <span class="prod-float__label">Float Value</span>
                    <span class="prod-float__val" id="floatVal"><?php echo number_format($float_val, 4); ?></span>
                </div>
                <div class="prod-float__track">
                    <div class="prod-float__zones" aria-hidden="true">
                        <span class="prod-float__zone prod-float__zone--fn" title="Factory New"></span>
                        <span class="prod-float__zone prod-float__zone--mw" title="Minimal Wear"></span>
                        <span class="prod-float__zone prod-float__zone--ft" title="Field-Tested"></span>
                        <span class="prod-float__zone prod-float__zone--ww" title="Well-Worn"></span>
                        <span class="prod-float__zone prod-float__zone--bs" title="Battle-Scarred"></span>
                    </div>
                    <div class="prod-float__marker" id="floatMarker" style="left: <?php echo $float_pct; ?>%">
                        <div class="prod-float__marker-pin" aria-hidden="true"></div>
                    </div>
                </div>
                <div class="prod-float__legend" aria-hidden="true">
                    <span>FN</span><span>MW</span><span>FT</span><span>WW</span><span>BS</span>
                </div>
            </div>
        </div>
        <?php
    }
}