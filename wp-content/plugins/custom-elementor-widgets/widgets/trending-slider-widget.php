<?php
/**
 * Widget: Trending Slider
 * Displays WooCommerce products in a Swiper slider with opacity effect
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Trending_Slider_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'trending_slider_widget';
    }

    public function get_title() {
        return esc_html__( 'Trending Products Slider', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-slider-push';
    }

    public function get_categories() {
        return [ 'general', 'woocommerce-elements' ];
    }

    public function get_script_depends() {
        return [ 'swiper-js' ];
    }

    public function get_style_depends() {
        return [ 'swiper-css' ];
    }

    protected function register_controls() {
        // ========== QUERY SECTION ==========
        $this->start_controls_section(
            'query_section',
            [
                'label' => esc_html__( 'Product Query', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'product_source',
            [
                'label'   => esc_html__( 'Product Source', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'trending',
                'options' => [
                    'trending'      => esc_html__( 'Trending (most viewed)', 'custom-elementor-widgets' ),
                    'latest'        => esc_html__( 'Latest Added', 'custom-elementor-widgets' ),
                    'featured'      => esc_html__( 'Featured Products', 'custom-elementor-widgets' ),
                    'on_sale'       => esc_html__( 'Products on Sale', 'custom-elementor-widgets' ),
                    'best_selling'  => esc_html__( 'Best Selling', 'custom-elementor-widgets' ),
                    'top_rated'     => esc_html__( 'Top Rated', 'custom-elementor-widgets' ),
                    'manual_select' => esc_html__( 'Manual Select (by IDs)', 'custom-elementor-widgets' ),
                ],
            ]
        );

        $this->add_control(
            'product_ids',
            [
                'label'       => esc_html__( 'Manual Product IDs', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'e.g., 123, 456, 789',
                'description' => esc_html__( 'Enter product IDs separated by commas. Only works with "Manual Select" source.', 'custom-elementor-widgets' ),
                'label_block' => true,
                'condition'   => [ 'product_source' => 'manual_select' ],
            ]
        );

        $this->add_control(
            'total_products',
            [
                'label'       => esc_html__( 'Total Products to Query', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 10,
                'min'         => 1,
                'max'         => 50,
                'description' => esc_html__( 'How many products to fetch from database', 'custom-elementor-widgets' ),
            ]
        );

        $this->add_control(
            'display_products',
            [
                'label'       => esc_html__( 'Products to Display', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 10,
                'min'         => 1,
                'max'         => 50,
                'description' => esc_html__( 'How many products to show in slider (can be less than queried)', 'custom-elementor-widgets' ),
            ]
        );

        $this->add_control(
            'categories',
            [
                'label'       => esc_html__( 'Filter by Categories', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => $this->get_product_categories(),
                'description' => esc_html__( 'Select specific categories. Leave empty to show all.', 'custom-elementor-widgets' ),
                'condition'   => [ 'product_source!' => 'manual_select' ],
            ]
        );

        $this->end_controls_section();

        // ========== SLIDER SETTINGS ==========
        $this->start_controls_section(
            'slider_settings',
            [
                'label' => esc_html__( 'Slider Settings', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slides_per_view',
            [
                'label'   => esc_html__( 'Slides Per View', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'min'     => 1,
                'max'     => 8,
            ]
        );

        $this->add_control(
            'space_between',
            [
                'label'   => esc_html__( 'Space Between Slides (px)', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 12,
                'min'     => 0,
                'max'     => 50,
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label'        => esc_html__( 'Autoplay', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'no',
                'label_on'     => esc_html__( 'Yes', 'custom-elementor-widgets' ),
                'label_off'    => esc_html__( 'No', 'custom-elementor-widgets' ),
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label'     => esc_html__( 'Autoplay Delay (ms)', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 3000,
                'condition' => [ 'autoplay' => 'yes' ],
            ]
        );

        $this->add_control(
            'loop',
            [
                'label'        => esc_html__( 'Loop', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'no',
                'label_on'     => esc_html__( 'Yes', 'custom-elementor-widgets' ),
                'label_off'    => esc_html__( 'No', 'custom-elementor-widgets' ),
                'return_value' => 'yes',
            ]
        );

        $this->end_controls_section();
    }

    private function get_product_categories() {
        $categories = get_terms( [ 
            'taxonomy'   => 'product_cat', 
            'hide_empty' => true 
        ] );
        $options = [];
        if ( ! is_wp_error( $categories ) ) {
            foreach ( $categories as $category ) {
                $options[ $category->slug ] = $category->name . ' (' . $category->count . ')';
            }
        }
        return $options;
    }

    private function get_product_rarity( $product_id, $category_slugs ) {
        $rarity_map = [
            'knives'     => 'immortal',
            'gloves'     => 'legendary',
            'sniper'     => 'exceedingly',
            'rifles'     => 'rare',
            'pistols'    => 'uncommon',
            'common'     => 'common',
        ];
        
        foreach ( $category_slugs as $slug ) {
            foreach ( $rarity_map as $key => $rarity ) {
                if ( strpos( $slug, $key ) !== false ) {
                    return $rarity;
                }
            }
        }
        
        $rarity_attr = get_post_meta( $product_id, '_product_rarity', true );
        if ( $rarity_attr && in_array( $rarity_attr, [ 'rare', 'ancient', 'legendary', 'common', 'uncommon', 'exceedingly', 'immortal' ] ) ) {
            return $rarity_attr;
        }
        
        return 'common';
    }

    private function get_products( $settings ) {
        // Ручной выбор товаров по ID
        if ( $settings['product_source'] === 'manual_select' && ! empty( $settings['product_ids'] ) ) {
            $ids = array_map( 'intval', explode( ',', $settings['product_ids'] ) );
            $ids = array_slice( $ids, 0, $settings['display_products'] );
            
            $args = [
                'post_type'      => 'product',
                'post_status'    => 'publish',
                'posts_per_page' => count( $ids ),
                'post__in'       => $ids,
                'orderby'        => 'post__in',
            ];
            
            $products_query = new \WP_Query( $args );
            $products = [];
            
            if ( $products_query->have_posts() ) {
                while ( $products_query->have_posts() ) {
                    $products_query->the_post();
                    $product_id = get_the_ID();
                    $product = wc_get_product( $product_id );
                    
                    $categories = wp_get_post_terms( $product_id, 'product_cat', [ 'fields' => 'slugs' ] );
                    $rarity = $this->get_product_rarity( $product_id, $categories );
                    
                    $image_url = get_the_post_thumbnail_url( $product_id, 'full' );
                    if ( ! $image_url ) {
                        $image_url = get_stylesheet_directory_uri() . '/img/weapon.png';
                    }
                    
                    $products[] = [
                        'id'            => $product_id,
                        'name'          => $product->get_name(),
                        'permalink'     => get_permalink( $product_id ),
                        'regular_price' => $product->get_regular_price(),
                        'sale_price'    => $product->get_sale_price(),
                        'current_price' => $product->get_price(),
                        'is_on_sale'    => $product->is_on_sale(),
                        'image_url'     => $image_url,
                        'rarity'        => $rarity,
                    ];
                }
            }
            
            wp_reset_postdata();
            return $products;
        }
        
        // Автоматический выбор товаров
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => $settings['total_products'],
            'post_status'    => 'publish',
        ];
        
        switch ( $settings['product_source'] ) {
            case 'trending':
                $args['orderby'] = 'meta_value_num';
                $args['meta_key'] = 'total_sales';
                $args['order'] = 'DESC';
                break;
            case 'latest':
                $args['orderby'] = 'date';
                $args['order'] = 'DESC';
                break;
            case 'featured':
                $args['meta_key'] = '_featured';
                $args['meta_value'] = 'yes';
                break;
            case 'on_sale':
                $args['meta_query'] = [
                    [
                        'key'     => '_sale_price',
                        'value'   => 0,
                        'compare' => '>',
                        'type'    => 'NUMERIC',
                    ],
                ];
                break;
            case 'best_selling':
                $args['orderby'] = 'meta_value_num';
                $args['meta_key'] = 'total_sales';
                $args['order'] = 'DESC';
                break;
            case 'top_rated':
                $args['orderby'] = 'meta_value_num';
                $args['meta_key'] = '_wc_average_rating';
                $args['order'] = 'DESC';
                break;
        }
        
        if ( ! empty( $settings['categories'] ) ) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $settings['categories'],
                ],
            ];
        }
        
        $products_query = new \WP_Query( $args );
        $products = [];
        $display_count = intval( $settings['display_products'] );
        $counter = 0;
        
        if ( $products_query->have_posts() ) {
            while ( $products_query->have_posts() && $counter < $display_count ) {
                $products_query->the_post();
                $product_id = get_the_ID();
                $product = wc_get_product( $product_id );
                
                $categories = wp_get_post_terms( $product_id, 'product_cat', [ 'fields' => 'slugs' ] );
                $rarity = $this->get_product_rarity( $product_id, $categories );
                
                $image_url = get_the_post_thumbnail_url( $product_id, 'full' );
                if ( ! $image_url ) {
                    $image_url = get_stylesheet_directory_uri() . '/img/weapon.png';
                }
                
                $products[] = [
                    'id'            => $product_id,
                    'name'          => $product->get_name(),
                    'permalink'     => get_permalink( $product_id ),
                    'regular_price' => $product->get_regular_price(),
                    'sale_price'    => $product->get_sale_price(),
                    'current_price' => $product->get_price(),
                    'is_on_sale'    => $product->is_on_sale(),
                    'image_url'     => $image_url,
                    'rarity'        => $rarity,
                ];
                $counter++;
            }
        }
        
        wp_reset_postdata();
        return $products;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $products = $this->get_products( $settings );
        
        if ( empty( $products ) ) {
            echo '<p>' . esc_html__( 'No products found', 'custom-elementor-widgets' ) . '</p>';
            return;
        }
        
        $slider_id = 'trending-slider-' . $this->get_id();
        $basket_url = get_stylesheet_directory_uri() . '/img/basket.svg';
        
        $swiper_config = [
            'slidesPerView'  => intval( $settings['slides_per_view'] ),
            'slidesPerGroup' => 1,
            'spaceBetween'   => intval( $settings['space_between'] ),
            'loop'           => $settings['loop'] === 'yes',
            'grabCursor'     => true,
            'freeMode'       => true,
            'freeModeSticky' => false,
            'centeredSlides' => false,
        ];
        
        if ( $settings['autoplay'] === 'yes' ) {
            $swiper_config['autoplay'] = [ 'delay' => intval( $settings['autoplay_delay'] ) ];
        }
        
        $swiper_config['breakpoints'] = [
            '320'  => [ 'slidesPerView' => 1 ],
            '640'  => [ 'slidesPerView' => 2 ],
            '768'  => [ 'slidesPerView' => 3 ],
            '1024' => [ 'slidesPerView' => intval( $settings['slides_per_view'] ) ],
        ];
        ?>
        
        <div class="trending__slider" aria-label="Trending skins">
            <div class="swiper trending-swiper" id="<?php echo esc_attr( $slider_id ); ?>">
                <div class="swiper-wrapper">
                    <?php foreach ( $products as $product ) : ?>
                        <div class="swiper-slide">
                            <article class="product-card card-bg--<?php echo esc_attr( $product['rarity'] ); ?>" 
                                     data-product-id="<?php echo esc_attr( $product['id'] ); ?>">
                                
                                <button class="product-card__wish" aria-label="Add to wishlist" data-product-id="<?php echo esc_attr( $product['id'] ); ?>" onclick="event.stopPropagation()">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" />
                                    </svg>
                                </button>
                                
                                <?php if ( $product['is_on_sale'] ) : ?>
                                    <span class="product-card__sale">Sale</span>
                                <?php endif; ?>
                                
                                <button class="product-card__basket" type="button" aria-label="Add to cart" 
                                        data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
                                        onclick="event.stopPropagation(); cewAddToCart(this, <?php echo (int)$product['id']; ?>)">
                                    <img src="<?php echo esc_url( $basket_url ); ?>" alt="" width="20" height="20" aria-hidden="true">
                                </button>
                                
                                <!-- ОБЕРТКА С ССЫЛКОЙ НА ТОВАР -->
                                <a href="<?php echo esc_url( $product['permalink'] ); ?>" class="product-card__link">
                                    <div class="product-card__img-wrap">
                                        <img class="product-card__img" src="<?php echo esc_url( $product['image_url'] ); ?>" 
                                             alt="<?php echo esc_attr( $product['name'] ); ?>" loading="lazy">
                                    </div>
                                    <div class="product-card__body">
                                        <p class="product-card__name"><?php echo esc_html( $product['name'] ); ?></p>
                                        <div class="product-card__prices">
                                            <?php if ( $product['is_on_sale'] && $product['regular_price'] ) : ?>
                                                <span class="product-card__old">$<?php echo esc_html( number_format( $product['regular_price'], 0 ) ); ?></span>
                                                <span class="product-card__new">$<?php echo esc_html( number_format( $product['sale_price'], 0 ) ); ?></span>
                                            <?php else : ?>
                                                <span class="product-card__new">$<?php echo esc_html( number_format( $product['current_price'], 0 ) ); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <style>
            .trending-swiper { overflow: visible !important; }
            .trending-swiper .swiper-wrapper { transition-timing-function: cubic-bezier(0.2, 0.9, 0.4, 1); }
            .trending-swiper .swiper-slide { transition: opacity 0.3s ease, transform 0.3s ease; opacity: 0.45; transform: scale(0.92); }
            .trending-swiper .swiper-slide-active { opacity: 1; transform: scale(1); }
            .trending__slider { overflow: visible; }
            .product-card__link { text-decoration: none; display: block; }
        </style>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined') {
                new Swiper('#<?php echo esc_js( $slider_id ); ?>', <?php echo json_encode( $swiper_config ); ?>);
            }
        });
        </script>
        
        <?php
    }

    protected function content_template() {
        ?>
        <div class="trending__slider">
            <div class="swiper trending-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <article class="product-card card-bg--rare">
                            <div class="product-card__img-wrap">
                                <img class="product-card__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/weapon.png" alt="Product">
                            </div>
                            <div class="product-card__body">
                                <p class="product-card__name">Sample Product</p>
                                <div class="product-card__prices">
                                    <span class="product-card__new">$89</span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}