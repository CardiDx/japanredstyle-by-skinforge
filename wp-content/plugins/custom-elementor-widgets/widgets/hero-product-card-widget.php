<?php
/**
 * Widget: Hero Product Card
 * Displays a single product card in the hero section
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Hero_Product_Card_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'hero_product_card_widget';
    }

    public function get_title() {
        return esc_html__( 'Hero Product Card', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-product-page';
    }

    public function get_categories() {
        return [ 'general', 'woocommerce-elements' ];
    }

    protected function register_controls() {
        // ========== PRODUCT SELECTION ==========
        $this->start_controls_section(
            'product_section',
            [
                'label' => esc_html__( 'Product Selection', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'product_source',
            [
                'label'   => esc_html__( 'Product Source', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'manual',
                'options' => [
                    'manual'  => esc_html__( 'Manual Selection', 'custom-elementor-widgets' ),
                    'latest'  => esc_html__( 'Latest Added Product', 'custom-elementor-widgets' ),
                    'featured' => esc_html__( 'Featured Product', 'custom-elementor-widgets' ),
                    'on_sale'  => esc_html__( 'Product on Sale', 'custom-elementor-widgets' ),
                ],
            ]
        );

        $this->add_control(
            'product_id',
            [
                'label'       => esc_html__( 'Select Product', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'options'     => $this->get_all_products(),
                'condition'   => [ 'product_source' => 'manual' ],
                'description' => esc_html__( 'Choose a specific product to display', 'custom-elementor-widgets' ),
            ]
        );

        $this->add_control(
            'anchor_target',
            [
                'label'       => esc_html__( 'Button Anchor Target', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '#shop',
                'description' => esc_html__( 'Where the "Buy skins" button should scroll to (e.g., #shop, #products, or a full URL)', 'custom-elementor-widgets' ),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // ========== TEXT CONTROLS (новый раздел) ==========
        $this->start_controls_section(
            'text_controls_section',
            [
                'label' => esc_html__( 'Text Controls', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'price_prefix_text',
            [
                'label'       => esc_html__( 'Price Prefix Text', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'from',
                'description' => esc_html__( 'Text that appears before the price (e.g., "from", "starting at")', 'custom-elementor-widgets' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'custom_price',
            [
                'label'       => esc_html__( 'Custom Price (override product price)', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => '',
                'description' => esc_html__( 'Leave empty to use product price, or enter a custom value', 'custom-elementor-widgets' ),
                'step'        => 1,
            ]
        );

        $this->add_control(
            'delivery_text',
            [
                'label'       => esc_html__( 'Delivery Text', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Delivery time: instantly',
                'description' => esc_html__( 'Text shown below product name', 'custom-elementor-widgets' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => esc_html__( 'Button Text', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Buy skins',
                'description' => esc_html__( 'Text on the button', 'custom-elementor-widgets' ),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // ========== CARD STYLE ==========
        $this->start_controls_section(
            'card_style',
            [
                'label' => esc_html__( 'Card Style', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_width',
            [
                'label'     => esc_html__( 'Card Width (px)', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [ 'unit' => 'px', 'size' => 252 ],
                'range'     => [ 'px' => [ 'min' => 160, 'max' => 400 ] ],
                'selectors' => [ '{{WRAPPER}} .hero__card' => 'width: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_control(
            'card_height',
            [
                'label'     => esc_html__( 'Card Height (px)', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [ 'unit' => 'px', 'size' => 178 ],
                'range'     => [ 'px' => [ 'min' => 120, 'max' => 250 ] ],
                'selectors' => [ '{{WRAPPER}} .hero__card' => 'height: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_control(
            'weapon_image_size',
            [
                'label'     => esc_html__( 'Weapon Image Size (px)', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [ 'unit' => 'px', 'size' => 220 ],
                'range'     => [ 'px' => [ 'min' => 120, 'max' => 320 ] ],
                'selectors' => [ '{{WRAPPER}} .hero__card-weapon' => 'width: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->end_controls_section();

        // ========== TEXT STYLE ==========
        $this->start_controls_section(
            'text_style',
            [
                'label' => esc_html__( 'Text Style', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'product_name_color',
            [
                'label'     => esc_html__( 'Product Name Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [ '{{WRAPPER}} .hero__card-name' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'product_name_typography',
                'selector' => '{{WRAPPER}} .hero__card-name',
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label'     => esc_html__( 'Price Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#bef970',
                'selectors' => [ '{{WRAPPER}} .hero__card-price' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'price_typography',
                'selector' => '{{WRAPPER}} .hero__card-price',
            ]
        );

        $this->add_control(
            'price_prefix_color',
            [
                'label'     => esc_html__( 'Price Prefix Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.6)',
                'selectors' => [ '{{WRAPPER}} .hero__card-price .price-prefix' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'price_prefix_typography',
                'selector' => '{{WRAPPER}} .hero__card-price .price-prefix',
            ]
        );

        $this->add_control(
            'delivery_text_color',
            [
                'label'     => esc_html__( 'Delivery Text Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.6)',
                'selectors' => [ '{{WRAPPER}} .hero__card-delivery' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'delivery_text_typography',
                'selector' => '{{WRAPPER}} .hero__card-delivery',
            ]
        );

        $this->end_controls_section();
    }

    private function get_all_products() {
        $products = get_posts( [
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ] );
        
        $options = [];
        foreach ( $products as $product ) {
            $options[ $product->ID ] = $product->post_title;
        }
        return $options;
    }

    private function get_product_data( $settings ) {
        $product_id = null;
        
        switch ( $settings['product_source'] ) {
            case 'latest':
                $products = get_posts( [
                    'post_type'      => 'product',
                    'posts_per_page' => 1,
                    'post_status'    => 'publish',
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ] );
                $product_id = ! empty( $products ) ? $products[0]->ID : null;
                break;
                
            case 'featured':
                $products = get_posts( [
                    'post_type'      => 'product',
                    'posts_per_page' => 1,
                    'post_status'    => 'publish',
                    'meta_key'       => '_featured',
                    'meta_value'     => 'yes',
                ] );
                $product_id = ! empty( $products ) ? $products[0]->ID : null;
                break;
                
            case 'on_sale':
                $products = get_posts( [
                    'post_type'      => 'product',
                    'posts_per_page' => 1,
                    'post_status'    => 'publish',
                    'meta_query'     => [
                        [
                            'key'     => '_sale_price',
                            'value'   => 0,
                            'compare' => '>',
                            'type'    => 'NUMERIC',
                        ],
                    ],
                ] );
                $product_id = ! empty( $products ) ? $products[0]->ID : null;
                break;
                
            case 'manual':
            default:
                $product_id = ! empty( $settings['product_id'] ) ? intval( $settings['product_id'] ) : null;
                break;
        }
        
        if ( ! $product_id ) {
            return null;
        }
        
        $product = wc_get_product( $product_id );
        if ( ! $product ) {
            return null;
        }
        
        $image_url = get_the_post_thumbnail_url( $product_id, 'full' );
        
        // Используем кастомную цену, если она задана
        $price = $product->get_price();
        if ( ! empty( $settings['custom_price'] ) && $settings['custom_price'] > 0 ) {
            $price = $settings['custom_price'];
        }
        
        return [
            'id'          => $product_id,
            'name'        => $product->get_name(),
            'price'       => $price,
            'regular_price' => $product->get_regular_price(),
            'sale_price'  => $product->get_sale_price(),
            'image_url'   => $image_url ? $image_url : get_template_directory_uri() . '/wp-content/uploads/2026/04/img/weapon.png',
            'is_on_sale'  => $product->is_on_sale() && empty( $settings['custom_price'] ),
            'permalink'   => get_permalink( $product_id ),
        ];
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $product_data = $this->get_product_data( $settings );
        
        if ( ! $product_data ) {
            echo '<p>' . esc_html__( 'No product found', 'custom-elementor-widgets' ) . '</p>';
            return;
        }
        
        $anchor = ! empty( $settings['anchor_target'] ) ? $settings['anchor_target'] : '#shop';
        $price_prefix = ! empty( $settings['price_prefix_text'] ) ? $settings['price_prefix_text'] : 'from';
        $delivery_text = ! empty( $settings['delivery_text'] ) ? $settings['delivery_text'] : 'Delivery time: instantly';
        $button_text = ! empty( $settings['button_text'] ) ? $settings['button_text'] : 'Buy skins';
        
        // Формируем цену
        $price_display = '<span class="price-prefix">' . esc_html( $price_prefix ) . '</span><br><span class="price-value">$' . number_format( $product_data['price'], 0 ) . '</span>';
        
        if ( $product_data['is_on_sale'] && $product_data['regular_price'] ) {
            $price_display = '<span class="price-prefix">' . esc_html( $price_prefix ) . '</span><br><span class="price-value">$' . number_format( $product_data['price'], 0 ) . '</span>';
        }
        ?>
        
        <div class="hero__card">
            <div class="hero__card-bg">
                <svg class="hero__card-border" viewBox="0 0 252 178" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M251 1V119H98V177H1V1H251Z" stroke="white" stroke-opacity="0.07" stroke-width="1.5" />
                </svg>
            </div>

            <img class="hero__card-weapon" src="<?php echo esc_url( $product_data['image_url'] ); ?>" alt="<?php echo esc_attr( $product_data['name'] ); ?>">

            <div class="hero__card-info">
                <h3 class="hero__card-name"><?php echo esc_html( $product_data['name'] ); ?></h3>
                <p class="hero__card-delivery"><?php echo esc_html( $delivery_text ); ?></p>
                <p class="hero__card-price"><?php echo wp_kses_post( $price_display ); ?></p>
            </div>

            <a href="<?php echo esc_url( $anchor ); ?>" class="btn btn--green hero__card-cta">
                <span class="btn__text"><?php echo esc_html( $button_text ); ?></span>
                <svg class="btn__arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>

        <?php
    }

    protected function content_template() {
        ?>
        <div class="hero__card">
            <div class="hero__card-bg">
                <svg class="hero__card-border" viewBox="0 0 252 178" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M251 1V119H98V177H1V1H251Z" stroke="white" stroke-opacity="0.07" stroke-width="1.5" />
                </svg>
            </div>
            <img class="hero__card-weapon" src="<?php echo get_template_directory_uri(); ?>/wp-content/uploads/2026/04/img/weapon.png" alt="Product">
            <div class="hero__card-info">
                <h3 class="hero__card-name">{{{ settings.product_name || 'Product Name' }}}</h3>
                <p class="hero__card-delivery">{{{ settings.delivery_text || 'Delivery time: instantly' }}}</p>
                <p class="hero__card-price">
                    <span class="price-prefix">{{{ settings.price_prefix_text || 'from' }}}</span><br>
                    <span class="price-value">$399</span>
                </p>
            </div>
            <a href="#" class="btn btn--green hero__card-cta">
                <span class="btn__text">{{{ settings.button_text || 'Buy skins' }}}</span>
                <svg class="btn__arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
        <?php
    }
}