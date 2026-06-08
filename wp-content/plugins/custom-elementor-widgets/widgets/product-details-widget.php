<?php
/**
 * Widget: Product Details
 * Fetches data from WooCommerce product attributes and description
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Product_Details_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'product_details_widget'; }
    public function get_title() { return 'Product: Details'; }
    public function get_icon() { return 'eicon-info-circle'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('details_section', [
            'label' => 'Product Details',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('product_id', [
            'label' => 'Product ID',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'description' => 'Enter WooCommerce Product ID. Leave empty to use current product.',
            'default' => '',
        ]);

        $this->add_control('auto_load', [
            'label' => 'Auto-load from product',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'description' => 'Automatically load description and attributes from the product.',
        ]);

        $this->end_controls_section();
    }

    // Получение атрибута товара
    private function get_product_attribute($product, $taxonomy) {
        if (!$product) return '';
        
        $attribute = $product->get_attribute($taxonomy);
        if ($attribute) return $attribute;
        
        // Проверяем через таксономию
        $terms = wp_get_post_terms($product->get_id(), $taxonomy, ['fields' => 'names']);
        if (!empty($terms) && !is_wp_error($terms)) {
            return implode(', ', $terms);
        }
        
        return '';
    }

    // Получение цвета редкости
    private function get_rarity_color($rarity) {
        $rarity_colors = [
            'rare' => '#4B69FF',
            'ancient' => '#EB4B4B',
            'legendary' => '#8847FF',
            'common' => '#B0C3D9',
            'uncommon' => '#5E98D9',
            'exceedingly rare' => '#D32CE6',
            'exceedingly' => '#D32CE6',
            'immortal' => '#E4AE39',
        ];
        
        $rarity_lower = strtolower(trim($rarity));
        return $rarity_colors[$rarity_lower] ?? '#D32CE6';
    }

    // Получение CSS класса для редкости
    private function get_rarity_class($rarity) {
        $rarity_classes = [
            'rare' => 'prod-rarity-pill--rare',
            'ancient' => 'prod-rarity-pill--ancient',
            'legendary' => 'prod-rarity-pill--legendary',
            'common' => 'prod-rarity-pill--common',
            'uncommon' => 'prod-rarity-pill--uncommon',
            'exceedingly rare' => 'prod-rarity-pill--exceedingly',
            'exceedingly' => 'prod-rarity-pill--exceedingly',
            'immortal' => 'prod-rarity-pill--immortal',
        ];
        
        $rarity_lower = strtolower(trim($rarity));
        return $rarity_classes[$rarity_lower] ?? 'prod-rarity-pill--exceedingly';
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $product = null;
        $product_id = intval($settings['product_id']);
        
        // Получаем товар
        if ($product_id > 0) {
            $product = wc_get_product($product_id);
        } elseif (is_singular('product')) {
            $product = wc_get_product(get_the_ID());
        }
        
        $auto_load = $settings['auto_load'] === 'yes';
        
        // Значения по умолчанию (если не загружены из товара)
        $description = '';
        $weapon = '';
        $collection = '';
        $rarity = '';
        $float_range = '';
        $condition = '';
        
        if ($auto_load && $product) {
            // Описание товара
            $description = $product->get_description();
            if (empty($description)) {
                $description = $product->get_short_description();
            }
            
            // Атрибуты товара
            $weapon = $this->get_product_attribute($product, 'pa_weapon');
            $collection = $this->get_product_attribute($product, 'pa_collection');
            $rarity = $this->get_product_attribute($product, 'pa_rarity');
            $float_range = $this->get_product_attribute($product, 'pa_float_range');
            $condition = $this->get_product_attribute($product, 'pa_condition');
            
            // Если атрибутов нет, пробуем другие варианты
            if (empty($weapon)) {
                $weapon = $this->get_product_attribute($product, 'weapon');
            }
            if (empty($collection)) {
                $collection = $this->get_product_attribute($product, 'collection');
            }
            if (empty($rarity)) {
                $rarity = $this->get_product_attribute($product, 'rarity');
                if (empty($rarity)) {
                    // Пытаемся определить редкость из категорий
                    $categories = wp_get_post_terms($product->get_id(), 'product_cat', ['fields' => 'slugs']);
                    $rarity_map = [
                        'knives' => 'Immortal',
                        'gloves' => 'Legendary',
                        'sniper' => 'Exceedingly Rare',
                        'rifles' => 'Rare',
                        'pistols' => 'Uncommon',
                    ];
                    foreach ($categories as $slug) {
                        foreach ($rarity_map as $key => $rarity_value) {
                            if (strpos($slug, $key) !== false) {
                                $rarity = $rarity_value;
                                break 2;
                            }
                        }
                    }
                }
            }
            if (empty($float_range)) {
                $float_range = $this->get_product_attribute($product, 'float_range');
            }
            if (empty($condition)) {
                $condition = $this->get_product_attribute($product, 'condition');
            }
        }
        
        // Если нет данных из товара, используем значения по умолчанию
        if (empty($description)) {
            $description = 'No description available.';
        }
        if (empty($weapon)) {
            $weapon = $product ? $product->get_name() : 'Product Name';
        }
        if (empty($collection)) {
            $collection = 'Standard Collection';
        }
        if (empty($rarity)) {
            $rarity = 'Common';
        }
        if (empty($float_range)) {
            $float_range = '0.00 – 1.00';
        }
        if (empty($condition)) {
            $condition = 'Factory New';
        }
        
        $rarity_color = $this->get_rarity_color($rarity);
        $rarity_class = $this->get_rarity_class($rarity);
        ?>
       
        
        <section class="prod-details" aria-label="Skin details">
            <div class="container">
                <div class="prod-details__grid">
                    <div class="prod-details__col">
                        <h2 class="prod-details__title">About this skin</h2>
                        <div class="prod-details__text"><?php echo wp_kses_post($description); ?></div>
                    </div>
                    <div class="prod-details__col">
                        <h2 class="prod-details__title">Skin specifications</h2>
                        <dl class="prod-details__dl">
                            <div class="prod-details__row">
                                <dt>Weapon</dt>
                                <dd><?php echo esc_html($weapon); ?></dd>
                            </div>
                            <div class="prod-details__row">
                                <dt>Collection</dt>
                                <dd><?php echo esc_html($collection); ?></dd>
                            </div>
                            <div class="prod-details__row">
                                <dt>Rarity</dt>
                                <dd>
                                    <span class="prod-rarity-pill prod-rarity-pill--inline <?php echo esc_attr($rarity_class); ?>" 
                                          style="background: <?php echo esc_attr($rarity_color); ?>20; 
                                                 border-color: <?php echo esc_attr($rarity_color); ?>50; 
                                                 color: <?php echo esc_attr($rarity_color); ?>;">
                                        <?php echo esc_html($rarity); ?>
                                    </span>
                                </dd>
                            </div>
                            <div class="prod-details__row">
                                <dt>Float range</dt>
                                <dd><?php echo esc_html($float_range); ?></dd>
                            </div>
                            <div class="prod-details__row">
                                <dt>Condition</dt>
                                <dd id="condDisplay"><?php echo esc_html($condition); ?></dd>
                            </div>
                            <div class="prod-details__row">
                                <dt>Delivery</dt>
                                <dd>Instant via Steam Trade</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}