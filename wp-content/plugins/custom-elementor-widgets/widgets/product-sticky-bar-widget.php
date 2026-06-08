<?php
/**
 * Widget: Sticky Buy Bar - Dynamic
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Product_Sticky_Bar_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'product_sticky_bar_widget'; }
    public function get_title() { return 'Product: Sticky Buy Bar'; }
    public function get_icon() { return 'eicon-sticky'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('sticky_section', [
            'label' => 'Sticky Bar Settings',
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
        
        $product_id = get_the_ID();
        if (!$product_id || get_post_type($product_id) !== 'product') {
            return;
        }
        
        $product = wc_get_product($product_id);
        if (!$product) {
            return;
        }
        
        $product_name = $product->get_name();
        $regular_price = $product->get_regular_price();
        $sale_price = $product->get_sale_price();
        $current_price = $product->get_price();
        $has_discount = $product->is_on_sale() && $sale_price > 0;
        
        $image_url = wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_single');
        if (!$image_url && !empty($s['default_image']['url'])) {
            $image_url = $s['default_image']['url'];
        }
        ?>
        <div class="prod-sticky" id="prodSticky">
            <div class="container prod-sticky__inner">
                <div class="prod-sticky__left">
                    <?php if ($image_url) : ?>
                    <img class="prod-sticky__thumb" src="<?php echo esc_url($image_url); ?>" alt="" aria-hidden="true">
                    <?php endif; ?>
                    <div class="prod-sticky__info">
                        <span class="prod-sticky__name"><?php echo esc_html($product_name); ?></span>
                        <div class="prod-sticky__prices">
                            <?php if ($has_discount) : ?>
                            <span class="prod-sticky__old" id="stickyOld"><?php echo wc_price($regular_price); ?></span>
                            <?php endif; ?>
                            <span class="prod-sticky__price" id="stickyPrice"><?php echo wc_price($current_price); ?></span>
                        </div>
                    </div>
                </div>
                <button class="prod-sticky__cta" id="stickyBuyBtn" type="button" data-product-id="<?php echo $product_id; ?>">
                    Buy Now — <span id="stickyCtaPrice"><?php echo wc_price($current_price); ?></span>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <style>
        .prod-sticky {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 300;
            background: rgba(17, 17, 17, .96);
            border-top: 1px solid rgba(255, 255, 255, .08);
            backdrop-filter: blur(12px);
            transform: translateY(100%);
            transition: transform .35s cubic-bezier(.32, 0, .67, 0);
            box-shadow: 0 -8px 40px rgba(0, 0, 0, .5);
        }
        .prod-sticky.is-visible {
            transform: translateY(0);
            transition: transform .35s cubic-bezier(.33, 1, .68, 1);
        }
        .prod-sticky__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 0;
        }
        .prod-sticky__left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }
        .prod-sticky__thumb {
            width: 52px;
            height: 52px;
            object-fit: contain;
            filter: drop-shadow(0 0 12px rgba(211, 44, 230, .3));
            flex-shrink: 0;
        }
        .prod-sticky__name {
            font-weight: 600;
            font-size: 15px;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .prod-sticky__prices {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 3px;
        }
        .prod-sticky__old {
            font-size: 13px;
            color: rgba(255, 255, 255, .3);
            text-decoration: line-through;
        }
        .prod-sticky__price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 20px;
            color: #99ee2d;
            line-height: 1;
        }
        .prod-sticky__cta {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 46px;
            padding: 0 40px 0 28px;
            background: #99ee2d;
            color: #111;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 18px;
            letter-spacing: .04em;
            border: none;
            cursor: pointer;
            clip-path: polygon(0 0, calc(100% - 11px) 0, 100% 11px, 100% 100%, 0 100%);
            filter: drop-shadow(0 0 12px rgba(153, 238, 45, .3));
            transition: filter .2s, transform .15s;
            white-space: nowrap;
        }
        .prod-sticky__cta:hover {
            filter: drop-shadow(0 0 24px rgba(153, 238, 45, .6)) brightness(1.07);
        }
        .prod-sticky__cta:active { transform: scale(.97); }
        </style>

        <script>
        (function() {
            var stickyBar = document.getElementById('prodSticky');
            var buyBtn = document.getElementById('productBuyBtn');
            
            if (!stickyBar || !buyBtn) return;
            
            var observer = new IntersectionObserver(
                function(entries) {
                    var visible = entries[0].isIntersecting;
                    if (visible) {
                        stickyBar.classList.remove('is-visible');
                        stickyBar.setAttribute('aria-hidden', 'true');
                    } else {
                        stickyBar.classList.add('is-visible');
                        stickyBar.setAttribute('aria-hidden', 'false');
                    }
                },
                { threshold: 0.1, rootMargin: '0px 0px 0px 0px' }
            );
            observer.observe(buyBtn);
        })();
        </script>
        <?php
    }
}