<?php
/**
 * Widget: Product Purchase Panel - Dynamic
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Product_Purchase_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'product_purchase_widget'; }
    public function get_title() { return 'Product: Purchase Panel'; }
    public function get_icon() { return 'eicon-cart'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('fomo_section', [
            'label' => 'FOMO Settings',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('viewers_count', [
            'label' => 'Viewers Count',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 24,
        ]);

        $this->add_control('stock_left', [
            'label' => 'Stock Left (fallback)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 2,
        ]);

        $this->end_controls_section();
        
        // Новая секция для настроек цены по состояниям
        $this->start_controls_section('price_multipliers', [
            'label' => 'Condition Price Multipliers',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('fn_multiplier', [
            'label' => 'Factory New (FN) Multiplier',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 1.0,
            'step' => 0.05,
            'description' => 'Цена = базовая × множитель (1.0 = 100%)',
        ]);

        $this->add_control('mw_multiplier', [
            'label' => 'Minimal Wear (MW) Multiplier',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.85,
            'step' => 0.05,
        ]);

        $this->add_control('ft_multiplier', [
            'label' => 'Field-Tested (FT) Multiplier',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.70,
            'step' => 0.05,
        ]);

        $this->add_control('ww_multiplier', [
            'label' => 'Well-Worn (WW) Multiplier',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.55,
            'step' => 0.05,
        ]);

        $this->add_control('bs_multiplier', [
            'label' => 'Battle-Scarred (BS) Multiplier',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0.40,
            'step' => 0.05,
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        
        $product_id = get_the_ID();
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
        $regular_price = (float)$product->get_regular_price();
        $sale_price = (float)$product->get_sale_price();
        $base_price = ($sale_price > 0 && $product->is_on_sale()) ? $sale_price : $regular_price;
        $has_discount = $product->is_on_sale() && $sale_price > 0;
        
        // Множители для состояний
        $multipliers = [
            'fn' => (float)($s['fn_multiplier'] ?? 1.0),
            'mw' => (float)($s['mw_multiplier'] ?? 0.85),
            'ft' => (float)($s['ft_multiplier'] ?? 0.70),
            'ww' => (float)($s['ww_multiplier'] ?? 0.55),
            'bs' => (float)($s['bs_multiplier'] ?? 0.40),
        ];
        
        // Базовая цена для FN (самая дорогая)
        $fn_price = $base_price;
        $mw_price = $base_price * $multipliers['mw'];
        $ft_price = $base_price * $multipliers['ft'];
        $ww_price = $base_price * $multipliers['ww'];
        $bs_price = $base_price * $multipliers['bs'];
        
        // Получаем категорию товара
        $categories = get_the_terms($product_id, 'product_cat');
        $product_type = '';
        if ($categories && !is_wp_error($categories) && !empty($categories)) {
            $first_cat = reset($categories);
            $product_type = $first_cat->name;
        }
        
        $stock = $product->get_stock_quantity();
        $stock_display = ($stock !== null && $stock > 0) ? $stock : $s['stock_left'];
        
        // Передаем цены в JS
        $price_data = [
            'fn' => $fn_price,
            'mw' => $mw_price,
            'ft' => $ft_price,
            'ww' => $ww_price,
            'bs' => $bs_price,
            'currency' => get_woocommerce_currency_symbol(),
        ];
        ?>
        <div class="prod-panel" id="productPanel">
            <div class="prod-panel__head">
                <?php if ($product_type) : ?>
                <span class="prod-panel__type"><?php echo esc_html($product_type); ?></span>
                <?php endif; ?>
                <h1 class="prod-panel__name"><?php echo esc_html($product_name); ?></h1>
            </div>

            <div class="prod-cond" role="group" aria-label="Select condition">
                <button class="prod-cond__btn prod-cond__btn--active" data-cond="fn" data-price="<?php echo $fn_price; ?>" type="button">FN</button>
                <button class="prod-cond__btn" data-cond="mw" data-price="<?php echo $mw_price; ?>" type="button">MW</button>
                <button class="prod-cond__btn" data-cond="ft" data-price="<?php echo $ft_price; ?>" type="button">FT</button>
                <button class="prod-cond__btn" data-cond="ww" data-price="<?php echo $ww_price; ?>" type="button">WW</button>
                <button class="prod-cond__btn" data-cond="bs" data-price="<?php echo $bs_price; ?>" type="button">BS</button>
            </div>

            <div class="prod-price" aria-live="polite">
                <div class="prod-price__meta">
                    <?php if ($has_discount) : ?>
                    <span class="prod-price__old" id="priceOld"><?php echo wc_price($regular_price); ?></span>
                    <span class="prod-price__badge" id="priceBadge">-<?php echo round(100 - ($sale_price / $regular_price * 100)); ?>%</span>
                    <?php endif; ?>
                </div>
                <span class="prod-price__current" id="priceCurrent"><?php echo wc_price($fn_price); ?></span>
            </div>

            <div class="prod-fomo" aria-live="polite">
                <span class="prod-fomo__viewers">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C9.5 6.5 7 8.5 7 12a5 5 0 0010 0c0-3.5-2.5-5.5-5-10z"/></svg>
                    <span id="fomoCount"><?php echo (int)$s['viewers_count']; ?></span> people viewing
                </span>
                <span class="prod-fomo__sep" aria-hidden="true">·</span>
                <span class="prod-fomo__stock">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    Only <strong><?php echo (int)$stock_display; ?></strong> left at this price
                </span>
            </div>

            <button class="prod-cta" id="productBuyBtn" type="button" data-product-id="<?php echo $product_id; ?>">
                <span class="prod-cta__label">Buy Now</span>
                <span class="prod-cta__price" id="ctaPrice"><?php echo wc_price($fn_price); ?></span>
                <svg class="prod-cta__arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>

            <button class="prod-wish" id="productWishText" type="button" data-product-id="<?php echo $product_id; ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                <span id="wishText">Add to Wishlist</span>
            </button>

            <div class="prod-trust" aria-label="Purchase guarantees">
                <div class="prod-trust__item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>Instant Delivery</span>
                </div>
                <div class="prod-trust__item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Secure Payment</span>
                </div>
                <div class="prod-trust__item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Steam Verified</span>
                </div>
            </div>
        </div>

        <script>
        (function() {
            var productId = <?php echo json_encode($product_id); ?>;
            var prices = <?php echo json_encode($price_data); ?>;
            var currency = <?php echo json_encode(get_woocommerce_currency_symbol()); ?>;
            
            var condBtns = document.querySelectorAll('.prod-cond__btn');
            var priceCurrent = document.getElementById('priceCurrent');
            var ctaPriceSpan = document.getElementById('ctaPrice');
            var buyBtn = document.getElementById('productBuyBtn');
            
            function formatPrice(price) {
                return currency + parseFloat(price).toFixed(2);
            }
            
            function updatePrice(cond, price) {
                // Обновляем отображаемую цену
                if (priceCurrent) {
                    priceCurrent.textContent = formatPrice(price);
                }
                if (ctaPriceSpan) {
                    ctaPriceSpan.textContent = formatPrice(price);
                }
                // Обновляем data-price на кнопке Buy Now
                if (buyBtn) {
                    buyBtn.dataset.price = price;
                }
            }
            
            // Обработчик клика по кнопкам состояния
            condBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    // Убираем активный класс со всех
                    condBtns.forEach(function(b) {
                        b.classList.remove('prod-cond__btn--active');
                    });
                    // Добавляем активный класс текущей кнопке
                    this.classList.add('prod-cond__btn--active');
                    
                    var cond = this.dataset.cond;
                    var price = prices[cond];
                    if (price) {
                        updatePrice(cond, price);
                    }
                });
            });
        })();
        </script>

        <style>
        .prod-cond__btn {
            transition: all 0.2s ease;
        }
        .prod-cond__btn--active {
            background: #99ee2d;
            color: #111;
        }
        </style>
        <?php
    }
}