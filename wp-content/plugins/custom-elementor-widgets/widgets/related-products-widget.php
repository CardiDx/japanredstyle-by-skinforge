<?php
/**
 * Widget: Related Products - Dynamic from WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Related_Products_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'related_products_widget'; }
    public function get_title() { return 'Product: Related Products'; }
    public function get_icon() { return 'eicon-products'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('related_section', [
            'label' => 'Related Products',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('title', [
            'label' => 'Section Title',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'You might also like',
        ]);

        $this->add_control('posts_per_page', [
            'label' => 'Number of products',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 4,
            'min' => 1,
            'max' => 12,
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        
        $product_id = get_the_ID();
        
        // Отладка для администратора
        $debug = [];
        
        // Проверяем, что это страница товара
        if (!$product_id || get_post_type($product_id) !== 'product') {
            if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
                echo '<div style="background:#ff000020;padding:20px;border:1px solid red;">Debug: Not a product page. Product ID: ' . $product_id . ', Post Type: ' . get_post_type($product_id) . '</div>';
            }
            return;
        }
        
        $debug['product_id'] = $product_id;
        
        // Получаем категории текущего товара
        $categories = get_the_terms($product_id, 'product_cat');
        $category_ids = [];
        
        if ($categories && !is_wp_error($categories) && !empty($categories)) {
            foreach ($categories as $category) {
                $category_ids[] = $category->term_id;
                $debug['categories'][] = $category->name . ' (ID: ' . $category->term_id . ')';
            }
        } else {
            $debug['categories'] = 'No categories found for this product';
        }
        
        // Если нет категорий, пробуем показать популярные товары
        if (empty($category_ids)) {
            $args = [
                'post_type' => 'product',
                'post_status' => 'publish',
                'posts_per_page' => $s['posts_per_page'],
                'post__not_in' => [$product_id],
                'meta_key' => 'total_sales',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
            ];
            $debug['query_type'] = 'Popular products (no categories)';
        } else {
            // Запрос товаров из тех же категорий
            $args = [
                'post_type' => 'product',
                'post_status' => 'publish',
                'posts_per_page' => $s['posts_per_page'],
                'post__not_in' => [$product_id],
                'tax_query' => [
                    [
                        'taxonomy' => 'product_cat',
                        'field' => 'term_id',
                        'terms' => $category_ids,
                        'operator' => 'IN',
                    ],
                ],
                'meta_key' => 'total_sales',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
            ];
            $debug['query_type'] = 'Products from same categories';
        }
        
        $query = new WP_Query($args);
        $debug['found_posts'] = $query->found_posts;
        
        // Показываем отладку только в режиме редактирования Elementor
        if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
            echo '<div style="background:#f0f0f0;padding:15px;margin-bottom:20px;border:1px solid #ccc;font-family:monospace;font-size:12px;">';
            echo '<strong>🔍 Related Products Debug:</strong><br>';
            echo '<pre>' . print_r($debug, true) . '</pre>';
            echo '<strong>Query Args:</strong><br>';
            echo '<pre>' . print_r($args, true) . '</pre>';
            echo '</div>';
        }
        
        if (!$query->have_posts()) {
            return;
        }
        ?>
        <section class="prod-related" aria-label="You might also like">
            <div class="container">
                <h2 class="prod-related__title"><?php echo esc_html($s['title']); ?></h2>
                <div class="prod-related__grid">
                    <?php while ($query->have_posts()) : $query->the_post();
                        $related_id = get_the_ID();
                        $related = wc_get_product($related_id);
                        if (!$related) continue;
                        
                        $rarity = 'common';
                        $rarity_terms = get_the_terms($related_id, 'pa_rarity');
                        if ($rarity_terms && !is_wp_error($rarity_terms) && !empty($rarity_terms)) {
                            $rarity = $rarity_terms[0]->slug;
                        }
                        
                        $image_url = wp_get_attachment_image_url($related->get_image_id(), 'woocommerce_single');
                        $regular_price = $related->get_regular_price();
                        $sale_price = $related->get_sale_price();
                        $current_price = $related->get_price();
                        $has_sale = $related->is_on_sale() && $sale_price > 0;
                        $discount = 0;
                        
                        if ($has_sale && $regular_price > 0) {
                            $discount = round(100 - ($sale_price / $regular_price * 100));
                        }
                        ?>
                        <article class="product-card card-bg--<?php echo esc_attr($rarity); ?>">
                            <button class="product-card__wish" aria-label="Add to wishlist" data-product-id="<?php echo $related_id; ?>">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                            </button>
                            <?php if ($has_sale) : ?>
                            <span class="product-card__sale">-<?php echo $discount; ?>%</span>
                            <?php endif; ?>
                            <button class="product-card__basket" type="button" aria-label="Add to cart" data-product-id="<?php echo $related_id; ?>">
                                <img src="<?php echo get_template_directory_uri(); ?>/wp-content/uploads/2026/04/img/basket.svg" alt="" width="20" height="20">
                            </button>
                            <a href="<?php echo get_permalink($related_id); ?>" class="product-card__link">
                                <div class="product-card__img-wrap">
                                    <?php if ($image_url) : ?>
                                    <img class="product-card__img" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($related->get_name()); ?>" loading="lazy">
                                    <?php endif; ?>
                                </div>
                                <div class="product-card__body">
                                    <p class="product-card__name"><?php echo esc_html($related->get_name()); ?></p>
                                    <div class="product-card__prices">
                                        <?php if ($has_sale) : ?>
                                        <span class="product-card__old"><?php echo wc_price($regular_price); ?></span>
                                        <span class="product-card__new"><?php echo wc_price($sale_price); ?></span>
                                        <?php else : ?>
                                        <span class="product-card__new"><?php echo wc_price($current_price); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        </article>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
        
        <style>
        .product-card__link {
            display: block;
            text-decoration: none;
            color: inherit;
            height: 100%;
        }
        .prod-related__grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        @media (max-width: 1024px) {
            .prod-related__grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 640px) {
            .prod-related__grid {
                grid-template-columns: 1fr;
            }
        }
        </style>
        <?php
    }
}