<?php
/**
 * Widget: Shop Categories Grid with Live Ticker
 * Displays product categories as cards with live ticker of products
 */

if (!defined('ABSPATH')) exit;

class Shop_Categories_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'shop_categories_grid_widget';
    }

    public function get_title() {
        return esc_html__('Shop: Categories Grid + Live Ticker', 'custom-elementor-widgets');
    }

    public function get_icon() {
        return 'eicon-product-categories';
    }

    public function get_categories() {
        return ['skinforge', 'general'];
    }

    protected function register_controls() {
        // ========== CATEGORIES SECTION ==========
        $this->start_controls_section('categories_section', [
            'label' => esc_html__('Categories Settings', 'custom-elementor-widgets'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('title', [
            'label' => esc_html__('Section Title', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Popular Categories',
        ]);

        $this->add_control('shop_page_url', [
            'label' => esc_html__('Shop Page URL', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '/shop/',
            'description' => esc_html__('Base URL for shop page (e.g., /shop/ or /store/)', 'custom-elementor-widgets'),
        ]);

        $this->add_control('show_view_all', [
            'label' => esc_html__('Show "View All" button', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('view_all_link', [
            'label' => esc_html__('View All Link', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::URL,
            'default' => ['url' => '/shop/'],
            'condition' => ['show_view_all' => 'yes'],
        ]);

        $this->add_control('categories_list', [
            'label' => esc_html__('Select Categories to Display', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::SELECT2,
            'multiple' => true,
            'options' => $this->get_categories_list(),
            'description' => esc_html__('Leave empty to show top-level categories', 'custom-elementor-widgets'),
        ]);

        $this->add_control('max_categories', [
            'label' => esc_html__('Max Categories', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 4,
            'min' => 1,
            'max' => 12,
        ]);

        $this->end_controls_section();

        // ========== LIVE TICKER SECTION ==========
        $this->start_controls_section('ticker_section', [
            'label' => esc_html__('Live Ticker Settings', 'custom-elementor-widgets'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('show_ticker', [
            'label' => esc_html__('Show Live Ticker', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('ticker_title', [
            'label' => esc_html__('Ticker Label', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Live',
            'condition' => ['show_ticker' => 'yes'],
        ]);

        $this->add_control('ticker_products_count', [
            'label' => esc_html__('Number of Products in Ticker', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 10,
            'min' => 3,
            'max' => 30,
            'condition' => ['show_ticker' => 'yes'],
        ]);

        $this->add_control('ticker_categories', [
            'label' => esc_html__('Ticker: Filter by Categories', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::SELECT2,
            'multiple' => true,
            'options' => $this->get_categories_list(),
            'description' => esc_html__('Leave empty to show products from all categories', 'custom-elementor-widgets'),
            'condition' => ['show_ticker' => 'yes'],
        ]);

        $this->add_control('ticker_speed', [
            'label' => esc_html__('Ticker Speed (ms per step)', 'custom-elementor-widgets'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 3000,
            'min' => 500,
            'max' => 10000,
            'description' => esc_html__('Time between each step (milliseconds)', 'custom-elementor-widgets'),
            'condition' => ['show_ticker' => 'yes'],
        ]);

        $this->end_controls_section();

        // ========== COLOR SCHEMES SECTION ==========
        $this->start_controls_section('color_schemes', [
            'label' => esc_html__('Card Color Schemes', 'custom-elementor-widgets'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $color_schemes = [
            'yellow' => '#bef970',
            'pale' => '#f5ffe6',
            'dark-green' => '#46810a',
            'light-green' => '#eafec9',
            'red' => '#46810a',
        ];

        foreach ($color_schemes as $name => $default) {
            $this->add_control('color_' . $name, [
                'label' => ucfirst($name) . ' Card Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => $default,
            ]);
        }

        $this->end_controls_section();
    }

    private function get_categories_list() {
        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
        ]);

        $options = [];
        if (!is_wp_error($categories)) {
            foreach ($categories as $cat) {
                $options[$cat->slug] = $cat->name . ' (' . $cat->count . ')';
            }
        }
        return $options;
    }

    private function get_product_rarity($product_id) {
        $rarity_terms = get_the_terms($product_id, 'pa_rarity');
        if (!empty($rarity_terms) && !is_wp_error($rarity_terms)) {
            $slug = $rarity_terms[0]->slug;
            $valid_rarities = ['rare', 'ancient', 'legendary', 'common', 'uncommon', 'exceedingly', 'immortal'];
            if (in_array($slug, $valid_rarities)) {
                return $slug;
            }
        }
        
        $categories = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'slugs']);
        $rarity_map = [
            'knives' => 'immortal',
            'gloves' => 'legendary',
            'sniper' => 'exceedingly',
            'rifles' => 'rare',
        ];
        
        foreach ($categories as $slug) {
            foreach ($rarity_map as $key => $rarity) {
                if (strpos($slug, $key) !== false) {
                    return $rarity;
                }
            }
        }
        
        return 'common';
    }

    private function get_category_data($category_slug) {
        $term = get_term_by('slug', $category_slug, 'product_cat');
        if (!$term || is_wp_error($term)) return null;

        $min_price = $this->get_category_min_price($term->slug);
        
        $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
        $image_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'medium') : '';
        
        $color_schemes = [
            'yellow' => '#bef970', 'pale' => '#f5ffe6', 'dark-green' => '#46810a',
            'light-green' => '#eafec9', 'red' => '#46810a',
        ];
        
        $scheme_names = array_keys($color_schemes);
        $scheme = $scheme_names[absint($term->term_id) % count($scheme_names)];
        $bg_color = $this->get_settings_for_display()['color_' . $scheme] ?? $color_schemes[$scheme];
        
        $rgb = $this->hexToRgb($bg_color);
        $brightness = ($rgb['r'] * 299 + $rgb['g'] * 587 + $rgb['b'] * 114) / 1000;
        $text_color = $brightness > 128 ? '#111' : '#fff';
        
        return [
            'id' => $term->term_id,
            'name' => $term->name,
            'slug' => $term->slug,
            'count' => $term->count,
            'min_price' => $min_price,
            'image_url' => $image_url,
            'bg_color' => $bg_color,
            'text_color' => $text_color,
            'scheme' => $scheme,
        ];
    }

    private function hexToRgb($hex) {
        $hex = str_replace('#', '', $hex);
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }
        return ['r' => $r, 'g' => $g, 'b' => $b];
    }

    private function get_category_min_price($category_slug) {
        $args = [
            'post_type' => 'product',
            'posts_per_page' => 1,
            'post_status' => 'publish',
            'orderby' => 'meta_value_num',
            'order' => 'ASC',
            'meta_key' => '_price',
            'tax_query' => [[
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $category_slug,
            ]],
        ];
        
        $query = new WP_Query($args);
        if ($query->have_posts()) {
            $product = wc_get_product($query->posts[0]->ID);
            return $product ? $product->get_price() : 0;
        }
        return 0;
    }

    private function get_ticker_products($settings) {
        $args = [
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => intval($settings['ticker_products_count'] ?? 10),
            'orderby' => 'rand',
        ];
        
        if (!empty($settings['ticker_categories'])) {
            $args['tax_query'] = [[
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $settings['ticker_categories'],
                'operator' => 'IN',
            ]];
        }
        
        $query = new WP_Query($args);
        $products = [];
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $product = wc_get_product(get_the_ID());
                if ($product) {
                    $products[] = $product;
                }
            }
        }
        wp_reset_postdata();
        
        return $products;
    }

    private function build_category_url($category_slug, $shop_url) {
    // Используем shop-2 вместо shop
    $base_url = rtrim(home_url('/shop-2'), '/');
    return $base_url . '/?cat=' . urlencode($category_slug);
}

    protected function render() {
        $settings = $this->get_settings_for_display();
        $selected_cats = $settings['categories_list'] ?? [];
        $max_cats = intval($settings['max_categories'] ?? 4);
        $shop_base_url = $settings['shop_page_url'] ?? '/shop/';
        $ticker_speed = intval($settings['ticker_speed'] ?? 3000);
        
        if (!empty($selected_cats)) {
            $categories = [];
            foreach ($selected_cats as $cat_slug) {
                $cat_data = $this->get_category_data($cat_slug);
                if ($cat_data) $categories[] = $cat_data;
                if (count($categories) >= $max_cats) break;
            }
        } else {
            $terms = get_terms([
                'taxonomy' => 'product_cat',
                'hide_empty' => true,
                'number' => $max_cats,
                'parent' => 0,
            ]);
            
            $categories = [];
            if (!is_wp_error($terms)) {
                foreach ($terms as $term) {
                    $cat_data = $this->get_category_data($term->slug);
                    if ($cat_data) $categories[] = $cat_data;
                }
            }
        }
        
        if (empty($categories)) {
            echo '<p>No categories found</p>';
            return;
        }
        
        $ticker_products = [];
        if ($settings['show_ticker'] === 'yes') {
            $ticker_products = $this->get_ticker_products($settings);
        }
        
        // Генерируем уникальный ID для трека тикера
        $ticker_id = 'skinTickerTrack-' . $this->get_id();
        ?>
        
        <section class="categories" id="shop" aria-labelledby="categories-title">
            <div class="categories__header container">
                <h2 class="categories__title" id="categories-title"><?php echo esc_html($settings['title']); ?></h2>
                <?php if ($settings['show_view_all'] === 'yes') : ?>
                    <a href="<?php echo esc_url($settings['view_all_link']['url'] ?? '/shop/'); ?>" class="categories__view-all">View All</a>
                <?php endif; ?>
            </div>

            <div class="categories__grid" role="list">
                <?php foreach ($categories as $index => $cat) : 
                    $delay = $index * 0.1;
                    $bg_color = $cat['bg_color'];
                    $text_color = $cat['text_color'];
                    $is_light_text = $text_color === '#fff';
                    $cat_url = $this->build_category_url($cat['slug'], $shop_base_url);
                ?>
                    <a href="<?php echo esc_url($cat_url); ?>" class="category-card-link" target="_self">
                        <article class="category-card category-card--<?php echo esc_attr($cat['scheme']); ?> reveal" 
                                 style="background: <?php echo esc_attr($bg_color); ?>; transition-delay: <?php echo $delay; ?>s;"
                                 role="listitem">
                            <div class="category-card__noise" aria-hidden="true"></div>
                            <!-- Исправленный уголок - черный, без прозрачности -->
                            <svg class="category-card__corner" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M63.6548 64H64V0H0V0.345166L63.6548 64Z" fill="#111111"/>
                            </svg>
                            <h3 class="category-card__name <?php echo $is_light_text ? 'category-card__name--light' : ''; ?>">
                                <?php echo esc_html($cat['name']); ?>
                            </h3>
                            
                            <?php if ($cat['image_url']) : ?>
                                <img class="category-card__character" src="<?php echo esc_url($cat['image_url']); ?>" 
                                     alt="<?php echo esc_attr($cat['name']); ?> skin character artwork" loading="lazy">
                            <?php endif; ?>
                            
                            <div class="category-card__footer">
                                <div class="category-card__info">
                                    <p class="category-card__price <?php echo $is_light_text ? 'category-card__price--light' : ''; ?>">
                                        from $<?php echo number_format($cat['min_price'], 0); ?>
                                    </p>
                                    <p class="category-card__desc <?php echo $is_light_text ? 'category-card__desc--light' : ''; ?>">
                                        <?php echo $cat['count']; ?> skins available
                                    </p>
                                </div>
                                <div class="btn btn--light btn--icon" aria-label="Browse <?php echo esc_attr($cat['name']); ?>">
                                    <svg class="btn__arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M9 18l6-6-6-6" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                            </div>
                        </article>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($settings['show_ticker'] === 'yes' && !empty($ticker_products)) : ?>
            <!-- LIVE DROPS TICKER -->
            <div class="skin-ticker skin-ticker--inline" id="skinTicker" aria-hidden="true" role="presentation">
                <div class="skin-ticker__label">
                    <span class="skin-ticker__dot"></span>
                    <span class="skin-ticker__live"><?php echo esc_html($settings['ticker_title']); ?></span>
                </div>
                <div class="skin-ticker__viewport">
                    <div class="skin-ticker__track" id="<?php echo esc_attr($ticker_id); ?>">
                        <?php foreach ($ticker_products as $product) : 
                            $product_id = $product->get_id();
                            $product_name = $product->get_name();
                            $product_url = get_permalink($product_id);
                            $product_img = get_the_post_thumbnail_url($product_id, 'thumbnail');
                            $rarity = $this->get_product_rarity($product_id);
                            
                            if (!$product_img) {
                                $product_img = wc_placeholder_img_src('thumbnail');
                            }
                        ?>
                        <div class="ticker-card card-bg--<?php echo esc_attr($rarity); ?>">
                            <a href="<?php echo esc_url($product_url); ?>" class="ticker-card__inner">
                                <div class="ticker-card__img-wrap">
                                    <img class="ticker-card__img" src="<?php echo esc_url($product_img); ?>" 
                                         alt="<?php echo esc_attr($product_name); ?>" loading="lazy" draggable="false">
                                </div>
                                <p class="ticker-card__name"><?php echo esc_html($product_name); ?></p>
                            </a>
                        </div>
                        <?php endforeach; ?>
                        
                        <!-- Duplicate for seamless loop -->
                        <?php foreach ($ticker_products as $product) : 
                            $product_id = $product->get_id();
                            $product_name = $product->get_name();
                            $product_url = get_permalink($product_id);
                            $product_img = get_the_post_thumbnail_url($product_id, 'thumbnail');
                            $rarity = $this->get_product_rarity($product_id);
                            
                            if (!$product_img) {
                                $product_img = wc_placeholder_img_src('thumbnail');
                            }
                        ?>
                        <div class="ticker-card card-bg--<?php echo esc_attr($rarity); ?>">
                            <a href="<?php echo esc_url($product_url); ?>" class="ticker-card__inner">
                                <div class="ticker-card__img-wrap">
                                    <img class="ticker-card__img" src="<?php echo esc_url($product_img); ?>" 
                                         alt="<?php echo esc_attr($product_name); ?>" loading="lazy" draggable="false">
                                </div>
                                <p class="ticker-card__name"><?php echo esc_html($product_name); ?></p>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </section>

        <style>
        /* Categories Grid Styles */
        .categories__grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
        }
        .category-card-link {
            text-decoration: none;
            display: block;
        }
        .category-card {
            position: relative;
            height: 424px;
            overflow: hidden;
            box-shadow: -20px 0 20px rgba(0, 0, 0, 0.2);
            transition: box-shadow .35s ease;
            isolation: isolate;
        }
        .category-card:hover {
            z-index: 2;
        }
        .category-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 20%, rgba(255,255,255,0.13) 50%, transparent 80%);
            transform: translateX(-160%);
            pointer-events: none;
            z-index: 20;
        }
        .category-card:hover::before {
            animation: card-shimmer 0.85s ease forwards;
        }
        @keyframes card-shimmer {
            to { transform: translateX(160%); }
        }
        .category-card--yellow { background-color: #bef970; }
        .category-card--pale { background-color: #f5ffe6; }
        .category-card--dark-green { background-color: #46810a; }
        .category-card--light-green { background-color: #eafec9; }
        
        /* Уголок - черный, без прозрачности */
        .category-card__corner {
            position: absolute;
            top: 0;
            right: 0;
            width: 64px;
            height: 64px;
            pointer-events: none;
            z-index: 10;
            display: block;
        }
        .category-card__noise {
            position: absolute;
            inset: 0;
            background-image: url("../wp-content/uploads/2026/04/bb0779c6-7817-40f1-8128-c10c7f7584db-1.png");
            background-size: 440px 440px;
            opacity: 0.2;
            pointer-events: none;
            z-index: 1;
        }
        .category-card__name {
            position: relative;
            z-index: 3;
            padding: 24px 24px 0;
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(40px, 3.7vw, 54px);
            line-height: 1;
            color: #111;
        }
        .category-card__name--light { color: #f5ffe6; }
        .category-card__character {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 100%;
            max-height: 88%;
            object-fit: contain;
            object-position: bottom center;
            z-index: 2;
            transition: transform .4s ease;
            pointer-events: none;
        }
        .category-card:hover .category-card__character {
            transform: scale(1.05) translateY(-10px);
        }
        .category-card__footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 96px;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(7.5px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 3;
        }
        .category-card__info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .category-card__price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 18px;
            line-height: 1;
            color: #fff;
        }
        .category-card__price--light { color: #eafec9; }
        .category-card__desc {
            font-family: 'Outfit', sans-serif;
            font-weight: 400;
            font-size: 14px;
            line-height: 1;
            color: #fff;
            opacity: 0.7;
        }
        .category-card__desc--light { color: #eafec9; }
        .btn--icon {
            height: 40px;
            background: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .btn--icon:hover {
            background: #fff;
            transform: scale(1.05);
        }
        
        .skin-ticker__track {
            display: flex;
            gap: 12px;
            width: max-content;
            transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            will-change: transform;
        }
        /* Rarity backgrounds for ticker cards */
        .card-bg--rare { background: linear-gradient(135deg, #4B69FF, #1a2a6c); }
        .card-bg--ancient { background: linear-gradient(135deg, #EB4B4B, #8b1a1a); }
        .card-bg--legendary { background: linear-gradient(135deg, #8847FF, #3a1a6c); }
        .card-bg--common { background: linear-gradient(135deg, #B0C3D9, #5a6a7c); }
        .card-bg--uncommon { background: linear-gradient(135deg, #5E98D9, #2a4a7c); }
        .card-bg--exceedingly { background: linear-gradient(135deg, #D32CE6, #6a1a7c); }
        .card-bg--immortal { background: linear-gradient(135deg, #E4AE39, #8a6a1a); }
        
        
        
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        @media (max-width: 1024px) {
            .categories__grid { grid-template-columns: repeat(2, 1fr); }
            .category-card { height: 360px; }
        }
        @media (max-width: 640px) {
            .categories__grid { grid-template-columns: 1fr; }
            .category-card { height: 300px; }
            .skin-ticker { flex-wrap: wrap; }
        }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var revealItems = document.querySelectorAll('.category-card.reveal');
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            revealItems.forEach(function(item) { observer.observe(item); });
            
            // ========== ПОШАГОВАЯ ПРОКРУТКА ТИКЕРА ==========
            var tickerTrack = document.getElementById('<?php echo esc_js($ticker_id); ?>');
            if (tickerTrack) {
                var cards = tickerTrack.querySelectorAll('.ticker-card');
                var totalCards = cards.length;
                var originalCount = totalCards / 2;
                var cardWidth = 130;
                var cardGap = 12;
                var stepDistance = cardWidth + cardGap;
                var currentOffset = 0;
                var isMoving = false;
                var tickerInterval = null;
                var hoverTimeout = null;
                
                function shiftLeft() {
                    if (isMoving) return;
                    isMoving = true;
                    
                    currentOffset -= stepDistance;
                    tickerTrack.style.transform = 'translateX(' + currentOffset + 'px)';
                    
                    setTimeout(function() {
                        if (Math.abs(currentOffset) >= stepDistance * originalCount) {
                            for (var i = 0; i < originalCount; i++) {
                                var firstCard = tickerTrack.children[0];
                                tickerTrack.appendChild(firstCard.cloneNode(true));
                                tickerTrack.removeChild(firstCard);
                            }
                            currentOffset += stepDistance * originalCount;
                            tickerTrack.style.transition = 'none';
                            tickerTrack.style.transform = 'translateX(' + currentOffset + 'px)';
                            void tickerTrack.offsetHeight;
                            tickerTrack.style.transition = 'transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                        }
                        isMoving = false;
                    }, 500);
                }
                
                function addFlashToNewCard() {
                    var visibleCards = tickerTrack.querySelectorAll('.ticker-card');
                    if (visibleCards.length > 0) {
                        var newCard = visibleCards[originalCount];
                        if (newCard) {
                            newCard.classList.add('ticker-card--flash');
                            setTimeout(function() {
                                newCard.classList.remove('ticker-card--flash');
                            }, 600);
                        }
                    }
                }
                
                function startAutoScroll() {
                    if (tickerInterval) clearInterval(tickerInterval);
                    tickerInterval = setInterval(function() {
                        if (!isMoving) {
                            shiftLeft();
                            setTimeout(function() {
                                addFlashToNewCard();
                            }, 100);
                        }
                    }, <?php echo intval($ticker_speed); ?>);
                }
                
                function stopAutoScroll() {
                    if (tickerInterval) {
                        clearInterval(tickerInterval);
                        tickerInterval = null;
                    }
                }
                
                tickerTrack.addEventListener('mouseenter', function() {
                    hoverTimeout = setTimeout(function() {
                        stopAutoScroll();
                    }, 100);
                });
                
                tickerTrack.addEventListener('mouseleave', function() {
                    if (hoverTimeout) {
                        clearTimeout(hoverTimeout);
                        hoverTimeout = null;
                    }
                    startAutoScroll();
                });
                
                startAutoScroll();
            }
        });
        </script>
        
        <?php
    }
}