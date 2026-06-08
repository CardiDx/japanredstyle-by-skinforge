<?php
/**
 * Widget: Popular Products Grid with Tabs
 * Displays WooCommerce products in a grid with category tabs
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Popular_Products_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'popular_products_widget';
    }

    public function get_title() {
        return esc_html__( 'Popular Products Grid', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-products';
    }

    public function get_categories() {
        return [ 'general', 'woocommerce-elements' ];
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
            'products_per_tab',
            [
                'label'   => esc_html__( 'Products Per Tab', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 8,
                'min'     => 1,
                'max'     => 20,
                'description' => esc_html__( 'Number of products to show in each category tab', 'custom-elementor-widgets' ),
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label'   => esc_html__( 'Order By', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'popularity',
                'options' => [
                    'popularity' => esc_html__( 'Popularity (best selling)', 'custom-elementor-widgets' ),
                    'date'       => esc_html__( 'Latest', 'custom-elementor-widgets' ),
                    'price'      => esc_html__( 'Price', 'custom-elementor-widgets' ),
                    'rating'     => esc_html__( 'Rating', 'custom-elementor-widgets' ),
                    'rand'       => esc_html__( 'Random', 'custom-elementor-widgets' ),
                ],
            ]
        );

        $this->add_control(
            'enable_animation',
            [
                'label'        => esc_html__( 'Enable Fade Up Animation', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->end_controls_section();

        // ========== TABS SETTINGS ==========
        $this->start_controls_section(
            'tabs_section',
            [
                'label' => esc_html__( 'Tabs Settings', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'tab_knives',
            [
                'label'        => esc_html__( 'Show Knives Tab', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'tab_gloves',
            [
                'label'        => esc_html__( 'Show Gloves Tab', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'tab_sniper',
            [
                'label'        => esc_html__( 'Show Sniper Rifles Tab', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'tab_rifles',
            [
                'label'        => esc_html__( 'Show Rifles Tab', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->end_controls_section();

        // ========== GRID SETTINGS ==========
        $this->start_controls_section(
            'grid_settings',
            [
                'label' => esc_html__( 'Grid Settings', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'          => esc_html__( 'Columns', 'custom-elementor-widgets' ),
                'type'           => \Elementor\Controls_Manager::SELECT,
                'default'        => '4',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options'        => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
                'selectors' => [
                    '{{WRAPPER}} .products__grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_responsive_control(
            'grid_gap',
            [
                'label'     => esc_html__( 'Grid Gap (px)', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 16,
                'selectors' => [ '{{WRAPPER}} .products__grid' => 'gap: {{VALUE}}px;' ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_product_rarity( $product_id, $category_slugs ) {
        $rarity_map = [
            'knives'  => 'immortal',
            'gloves'  => 'legendary',
            'sniper'  => 'exceedingly',
            'rifles'  => 'rare',
            'pistols' => 'uncommon',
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

    private function get_products_by_category( $category_slug, $limit, $orderby ) {
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => $limit,
            'post_status'    => 'publish',
            'tax_query'      => [
                [
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $category_slug,
                ],
            ],
        ];
        
        switch ( $orderby ) {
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
        }
        
        $products_query = new \WP_Query( $args );
        $products = [];
        
        if ( $products_query->have_posts() ) {
            while ( $products_query->have_posts() ) {
                $products_query->the_post();
                $product_id = get_the_ID();
                $product = wc_get_product( $product_id );
                
                $categories = wp_get_post_terms( $product_id, 'product_cat', [ 'fields' => 'slugs' ] );
                $rarity = $this->get_product_rarity( $product_id, $categories );
                
                // ========== ИСПРАВЛЕНО: используем 'large' размер для лучшего качества ==========
                $image_url = get_the_post_thumbnail_url( $product_id, 'full' );
                if ( ! $image_url ) {
                    // Если нет 'large', пробуем 'full'
                    $image_url = get_the_post_thumbnail_url( $product_id, 'large' );
                }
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

    private function render_product_card( $product, $delay_index ) {
        $delay = $delay_index * 0.05;
        $basket_url = get_stylesheet_directory_uri() . '/img/basket.svg';
        ?>
        <article class="product-card card-bg--<?php echo esc_attr( $product['rarity'] ); ?> reveal" 
                 data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
                 style="transition-delay: <?php echo esc_attr( $delay ); ?>s">
            
            <?php if ( $product['is_on_sale'] ) : ?>
                <span class="product-card__sale">Sale</span>
            <?php endif; ?>
            
            <button class="product-card__wish" aria-label="Add to wishlist" data-product-id="<?php echo esc_attr( $product['id'] ); ?>" onclick="event.stopPropagation()">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" />
                </svg>
            </button>
            
            <button class="product-card__basket" type="button" aria-label="Add to cart" 
                    data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
                    onclick="event.stopPropagation(); cewAddToCart(this, <?php echo (int)$product['id']; ?>)">
                <img src="<?php echo esc_url( $basket_url ); ?>" alt="" width="20" height="20" aria-hidden="true">
            </button>
            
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
        <?php
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $products_per_tab = intval( $settings['products_per_tab'] );
        $orderby = $settings['orderby'];
        
        $tabs = [];
        if ( $settings['tab_knives'] === 'yes' ) $tabs['knives'] = 'Knives';
        if ( $settings['tab_gloves'] === 'yes' ) $tabs['gloves'] = 'Gloves';
        if ( $settings['tab_sniper'] === 'yes' ) $tabs['sniper'] = 'Sniper Rifles';
        if ( $settings['tab_rifles'] === 'yes' ) $tabs['rifles'] = 'Rifles';
        
        if ( empty( $tabs ) ) {
            echo '<p>' . esc_html__( 'Please enable at least one category tab', 'custom-elementor-widgets' ) . '</p>';
            return;
        }
        
        $tab_products = [];
        $first_tab = array_key_first( $tabs );
        
        foreach ( $tabs as $slug => $label ) {
            $tab_products[ $slug ] = $this->get_products_by_category( $slug, $products_per_tab, $orderby );
        }
        
        // Генерируем уникальный ID для nonce
        $ajax_nonce = wp_create_nonce( 'load_more_products_nonce' );
        ?>
        
        <div class="products">
            <div class="products__header">
                <h2 class="products__title">Most popular now</h2>
                <div class="products__tabs" role="tablist" aria-label="Category filters">
                    <?php foreach ( $tabs as $slug => $label ) : ?>
                        <button class="products__tab <?php echo $slug === $first_tab ? 'products__tab--active' : ''; ?>" 
                                role="tab" 
                                aria-selected="<?php echo $slug === $first_tab ? 'true' : 'false'; ?>"
                                data-tab="<?php echo esc_attr( $slug ); ?>">
                            <?php echo esc_html( $label ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ( $tabs as $slug => $label ) : ?>
                <div class="products__grid products__grid--<?php echo esc_attr( $slug ); ?>" 
                     id="productsGrid-<?php echo esc_attr( $slug ); ?>"
                     style="<?php echo $slug !== $first_tab ? 'display: none;' : ''; ?>">
                    <?php 
                    $products = $tab_products[ $slug ];
                    if ( empty( $products ) ) {
                        echo '<p>' . esc_html__( 'No products found in this category', 'custom-elementor-widgets' ) . '</p>';
                    } else {
                        $delay_index = 1;
                        foreach ( $products as $product ) {
                            $this->render_product_card( $product, $delay_index );
                            $delay_index++;
                        }
                    }
                    ?>
                </div>
            <?php endforeach; ?>

            <div class="blog__more">
                <button class="btn btn--light load-more-btn" type="button" data-current-page="1" data-current-tab="<?php echo esc_attr( $first_tab ); ?>">
                    <span class="btn__text">Load More</span>
                    <svg class="btn__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </div>

        <style>
            .products__grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 16px;
                transition: opacity 0.3s ease;
            }
            .products__grid--loading {
                opacity: 0.5;
                pointer-events: none;
            }
            .reveal {
                opacity: 0;
                transform: translateY(32px);
                transition: opacity 0.75s ease, transform 0.75s ease;
            }
            .reveal.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
            .product-card__link {
                text-decoration: none;
                display: block;
            }
            @media (max-width: 1024px) {
                .products__grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
            @media (max-width: 640px) {
                .products__grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll reveal animation
            var revealEls = document.querySelectorAll('.reveal');
            if (revealEls.length) {
                var io = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                revealEls.forEach(function(el) { io.observe(el); });
            }

            // Tab switching
            var tabs = document.querySelectorAll('.products__tab');
            var grids = document.querySelectorAll('[id^="productsGrid-"]');
            
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    var tabName = this.dataset.tab;
                    
                    tabs.forEach(function(t) {
                        t.classList.remove('products__tab--active');
                        t.setAttribute('aria-selected', 'false');
                    });
                    this.classList.add('products__tab--active');
                    this.setAttribute('aria-selected', 'true');
                    
                    grids.forEach(function(grid) {
                        grid.style.display = 'none';
                    });
                    
                    var activeGrid = document.getElementById('productsGrid-' + tabName);
                    if (activeGrid) {
                        activeGrid.style.display = 'grid';
                    }
                    
                    var loadBtn = document.querySelector('.load-more-btn');
                    if (loadBtn) {
                        loadBtn.dataset.currentTab = tabName;
                        loadBtn.dataset.currentPage = '1';
                        loadBtn.style.display = 'inline-flex';
                    }
                });
            });

            // Load more functionality
            var loadBtn = document.querySelector('.load-more-btn');
            if (loadBtn) {
                loadBtn.addEventListener('click', function() {
                    var currentPage = parseInt(this.dataset.currentPage) || 1;
                    var currentTab = this.dataset.currentTab;
                    var nextPage = currentPage + 1;
                    var container = document.getElementById('productsGrid-' + currentTab);
                    var perPage = <?php echo intval($products_per_tab); ?>;
                    var orderby = '<?php echo esc_js($orderby); ?>';
                    var ajaxNonce = '<?php echo esc_js($ajax_nonce); ?>';
                    
                    if (!container) return;
                    
                    container.classList.add('products__grid--loading');
                    var btnText = this.querySelector('.btn__text');
                    var originalText = btnText.textContent;
                    btnText.textContent = 'Loading...';
                    
                    var formData = new URLSearchParams();
                    formData.append('action', 'load_more_products');
                    formData.append('page', nextPage);
                    formData.append('tab', currentTab);
                    formData.append('per_page', perPage);
                    formData.append('orderby', orderby);
                    formData.append('nonce', ajaxNonce);
                    
                    fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: formData.toString()
                    })
                    .then(function(response) { 
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json(); 
                    })
                    .then(function(data) {
                        if (data.success && data.data.html) {
                            container.insertAdjacentHTML('beforeend', data.data.html);
                            loadBtn.dataset.currentPage = nextPage;
                            
                            // Анимация для новых карточек
                            var newItems = container.querySelectorAll('.product-card:not(.reveal-initialized)');
                            newItems.forEach(function(item, idx) {
                                item.classList.add('reveal');
                                item.style.transitionDelay = (idx * 0.05) + 's';
                                setTimeout(function() {
                                    item.classList.add('is-visible');
                                }, 50);
                            });
                            
                            // Обновляем кнопки вишлиста и корзины для новых элементов
                            if (typeof updateAllWishlistButtons === 'function') {
                                updateAllWishlistButtons();
                            }
                            
                            // Скрываем кнопку если больше нет товаров
                            if (!data.data.has_more) {
                                loadBtn.style.display = 'none';
                            }
                        } else {
                            console.error('Load more error:', data);
                            btnText.textContent = originalText;
                        }
                        container.classList.remove('products__grid--loading');
                        btnText.textContent = originalText;
                    })
                    .catch(function(error) {
                        console.error('Fetch error:', error);
                        container.classList.remove('products__grid--loading');
                        btnText.textContent = originalText;
                    });
                });
            }
        });
        </script>

        <?php
    }

    protected function content_template() {
        ?>
        <div class="products">
            <div class="products__header">
                <h2 class="products__title">Most popular now</h2>
                <div class="products__tabs">
                    <button class="products__tab products__tab--active">Knives</button>
                    <button class="products__tab">Gloves</button>
                </div>
            </div>
            <div class="products__grid">
                <div class="product-card card-bg--rare" style="padding: 40px; text-align: center;">
                    <p><?php esc_html_e( 'Products will appear here', 'custom-elementor-widgets' ); ?></p>
                </div>
            </div>
        </div>
        <?php
    }
}