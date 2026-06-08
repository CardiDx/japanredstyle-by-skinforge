<?php
/**
 * Widget: Shop Products Grid — SkinForge v10
 * Использует ТЕ ЖЕ САМЫЕ карточки, что и Disc_Grid_Widget
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shop_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'shop_grid_widget'; }
    public function get_title()      { return 'Shop: Products Grid'; }
    public function get_icon()       { return 'eicon-posts-grid'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('query_sec', ['label'=>'Query','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);

        $this->add_control('grid_id', [
            'label'       => 'Grid ID',
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'sfShopGrid',
            'description' => 'Должен совпадать с Grid ID в виджете Category Tabs',
        ]);
        $this->add_control('per_page', [
            'label'   => 'Products per page',
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 16, 'min' => 4, 'max' => 100,
        ]);
        $this->add_control('default_sort', [
            'label'   => 'Default sort',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'popular',
            'options' => [
                'popular'    => 'Most Popular',
                'price-asc'  => 'Price Low→High',
                'price-desc' => 'Price High→Low',
                'new'        => 'Newest',
            ],
        ]);
        $this->end_controls_section();

        $this->start_controls_section('style_sec', ['label'=>'Style','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('columns', [
            'label'          => 'Columns',
            'type'           => \Elementor\Controls_Manager::SELECT,
            'default'        => '4',
            'tablet_default' => '2',
            'mobile_default' => '1',
            'options'        => ['1'=>'1','2'=>'2','3'=>'3','4'=>'4'],
            'selectors'      => [ '{{WRAPPER}} .shop-grid' => 'grid-template-columns: repeat({{VALUE}},1fr);' ],
        ]);
        $this->add_responsive_control('grid_gap', [
            'label'      => 'Grid Gap',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range'      => ['px'=>['min'=>0,'max'=>48]],
            'default'    => ['size'=>16,'unit'=>'px'],
            'selectors'  => [ '{{WRAPPER}} .shop-grid' => 'gap: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->end_controls_section();
    }

    /**
     * Рендерит карточку товара — ТОЧНО ТАКУЮ ЖЕ, как в Disc_Grid_Widget
     */
    public static function render_product_card($product) {
        if (!$product) return '';
        
        $product_id = $product->get_id();
        $title = $product->get_name();
        $permalink = get_permalink($product_id);
        $image_id = $product->get_image_id();
        $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail') : wc_placeholder_img_src('woocommerce_thumbnail');
        
        // Цена
        $regular_price = (float)$product->get_regular_price();
        $sale_price = (float)$product->get_sale_price();
        $current_price = $sale_price ? $sale_price : $regular_price;
        $has_discount = $sale_price && $regular_price && $regular_price > $sale_price;
        
        // Скидка в процентах
        $discount_percent = 0;
        if ($has_discount && $regular_price > 0) {
            $discount_percent = round(100 - ($sale_price / $regular_price * 100));
        }
        
        // Редкость (для фона)
        $rarity = 'common';
        $categories = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'slugs']);
        $rarity_map = [
            'knives' => 'immortal', 'gloves' => 'legendary', 'sniper' => 'exceedingly',
            'rifles' => 'rare', 'pistols' => 'uncommon'
        ];
        foreach ($categories as $slug) {
            foreach ($rarity_map as $key => $r) {
                if (strpos($slug, $key) !== false) { $rarity = $r; break 2; }
            }
        }
        
        $basket_url = get_stylesheet_directory_uri() . '/img/basket.svg';
        
        ob_start();
        ?>
        <article class="product-card card-bg--<?php echo esc_attr($rarity); ?>" data-product-id="<?php echo esc_attr($product_id); ?>">
            
            <button class="product-card__wish" aria-label="Add to wishlist" data-product-id="<?php echo esc_attr($product_id); ?>">
                <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                </svg>
            </button>
            
            <?php if ($has_discount) : ?>
                <span class="product-card__sale">-<?php echo esc_html($discount_percent); ?>%</span>
            <?php endif; ?>
            
            <button class="product-card__basket" type="button" aria-label="Add to cart" data-product-id="<?php echo esc_attr($product_id); ?>">
                <img src="<?php echo esc_url($basket_url); ?>" alt="" width="20" height="20">
            </button>
            
            <a href="<?php echo esc_url($permalink); ?>" class="product-card__link">
                <div class="product-card__img-wrap">
                    <img class="product-card__img" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
                </div>
                <div class="product-card__body">
                    <p class="product-card__name"><?php echo esc_html($title); ?></p>
                    <div class="product-card__prices">
                        <?php if ($has_discount) : ?>
                            <span class="product-card__old"><?php echo wc_price($regular_price); ?></span>
                            <span class="product-card__new"><?php echo wc_price($sale_price); ?></span>
                        <?php else : ?>
                            <span class="product-card__new"><?php echo wc_price($current_price); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        </article>
        <?php
        return ob_get_clean();
    }

    protected function render() {
        $s         = $this->get_settings_for_display();
        $grid_id   = sanitize_key( $s['grid_id'] ?: 'sfShopGrid' );
        $per_page  = max(4, (int)($s['per_page'] ?? 16));
        $def_sort  = $s['default_sort'] ?? 'popular';
        $widget_id = $this->get_id();
        $nonce     = wp_create_nonce('sf_shop_filter');
        $ajax_url  = admin_url('admin-ajax.php');
        ?>
        
        <div class="shop-grid-wrap" id="sfGridWrap-<?php echo esc_attr($widget_id); ?>">
            <div class="shop-grid" id="<?php echo esc_attr($grid_id); ?>" 
                 data-per-page="<?php echo $per_page; ?>"
                 data-default-sort="<?php echo esc_attr($def_sort); ?>"
                 data-ajax-url="<?php echo esc_url($ajax_url); ?>"
                 data-nonce="<?php echo esc_attr($nonce); ?>">

                <div class="df-loader" id="sfLoader-<?php echo esc_attr($widget_id); ?>">
                    <span>Loading products…</span>
                </div>

                <div class="df-empty" id="sfEmpty-<?php echo esc_attr($widget_id); ?>" style="display:none">
                    <p>🔍 No products match your filters.</p>
                    <button type="button" class="df-reset-btn sf-reset-filters">Reset Filters</button>
                </div>

            </div>

            <div class="df-load-more" id="sfLoadMoreWrap-<?php echo esc_attr($widget_id); ?>" style="display:none">
                <button class="btn btn--light" id="sfLoadMoreBtn-<?php echo esc_attr($widget_id); ?>" type="button">
                    <span class="btn__text">Load More</span>
                    <svg class="btn__icon" viewBox="0 0 24 24" fill="none">
                        <path d="M12 5v14M5 12h14" stroke="#111" stroke-width="1.5"/>
                    </svg>
                </button>
            </div>
        </div>

        

        <script>
        (function () {
            'use strict';

            var widgetId   = '<?php echo esc_js($widget_id); ?>';
            var gridEl     = document.getElementById('<?php echo esc_js($grid_id); ?>');
            var loaderEl   = document.getElementById('sfLoader-' + widgetId);
            var emptyEl    = document.getElementById('sfEmpty-' + widgetId);
            var loadWrap   = document.getElementById('sfLoadMoreWrap-' + widgetId);
            var loadBtn    = document.getElementById('sfLoadMoreBtn-' + widgetId);
            
            var perPage    = parseInt(gridEl.dataset.perPage) || 16;
            var defSort    = gridEl.dataset.defaultSort || 'popular';
            var ajaxUrl    = gridEl.dataset.ajaxUrl;
            var nonce      = gridEl.dataset.nonce;
            
            var isLoading  = false;
            var currentPage = 1;

            window.SFShop = window.SFShop || {};
            window.SFShop.activeCategory = window.SFShop.activeCategory || 'all';
            window.SFShop.sort = window.SFShop.sort || defSort;
            window.SFShop.quickFilters = window.SFShop.quickFilters || {};

            function loadProducts(append) {
    if (isLoading) return;
    isLoading = true;

    if (!append && loaderEl) loaderEl.style.display = '';
    if (!append && emptyEl) emptyEl.style.display = 'none';
    
    if (loadBtn && loadBtn.querySelector('.btn__text')) {
        loadBtn.querySelector('.btn__text').textContent = 'Loading…';
    }

    var fd = new FormData();
    fd.append('action', 'sf_shop_filter');
    fd.append('nonce', nonce);
    fd.append('page', currentPage);
    fd.append('per_page', perPage);
    fd.append('sort', window.SFShop.sort || defSort);
    fd.append('search', window.SFShop.search || '');
    fd.append('active_category', window.SFShop.activeCategory || 'all');
    fd.append('price_min', window.SFShop.priceMin || 0);
    fd.append('price_max', window.SFShop.priceMax || 999999);
    
    if (window.SFShop.categories && window.SFShop.categories.length) {
        fd.append('categories_json', JSON.stringify(window.SFShop.categories));
    }
    if (window.SFShop.rarities && window.SFShop.rarities.length) {
        fd.append('rarities_json', JSON.stringify(window.SFShop.rarities));
    }
    if (window.SFShop.exteriors && window.SFShop.exteriors.length) {
        fd.append('exteriors_json', JSON.stringify(window.SFShop.exteriors));
    }
    
    // ========== ИСПРАВЛЕНО: отправляем quickFilters как единый JSON ==========
    if (window.SFShop.quickFilters) {
        fd.append('quickFilters', JSON.stringify(window.SFShop.quickFilters));
    }

    fetch(ajaxUrl, { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            isLoading = false;
            if (loaderEl) loaderEl.style.display = 'none';
            if (loadBtn && loadBtn.querySelector('.btn__text')) {
                loadBtn.querySelector('.btn__text').textContent = 'Load More';
            }

            if (!data.success) {
                console.error('sf_shop_filter error:', data);
                if (emptyEl) {
                    emptyEl.style.display = 'flex';
                    var p = emptyEl.querySelector('p');
                    if (p) p.textContent = 'Error loading products. Check console.';
                }
                return;
            }

            var resp = data.data;

            if (append) {
                var tmp = document.createElement('div');
                tmp.innerHTML = resp.html;
                while (tmp.firstChild) {
                    gridEl.insertBefore(tmp.firstChild, emptyEl);
                }
            } else {
                var existingCards = gridEl.querySelectorAll('.product-card');
                existingCards.forEach(function(card) { card.remove(); });
                
                var tmp = document.createElement('div');
                tmp.innerHTML = resp.html;
                while (tmp.firstChild) {
                    gridEl.insertBefore(tmp.firstChild, emptyEl);
                }
            }

            var hasCards = gridEl.querySelectorAll('.product-card').length > 0;
            if (emptyEl) emptyEl.style.display = hasCards ? 'none' : 'flex';
            if (loadWrap) loadWrap.style.display = resp.has_more ? 'block' : 'none';

            document.dispatchEvent(new CustomEvent('sf:count-updated', {
                detail: { count: resp.total_found, gridId: '<?php echo esc_js($grid_id); ?>' }
            }));
        })
        .catch(function(err) {
            isLoading = false;
            if (loaderEl) loaderEl.style.display = 'none';
            console.error('Fetch error:', err);
            if (emptyEl) {
                emptyEl.style.display = 'flex';
                var p = emptyEl.querySelector('p');
                if (p) p.textContent = 'Connection error. Please refresh.';
            }
            if (loadBtn && loadBtn.querySelector('.btn__text')) {
                loadBtn.querySelector('.btn__text').textContent = 'Load More';
            }
        });
}

          // Заменить слушатель sf:filter в <script> виджета:
document.addEventListener('sf:filter', function(e) {
    if (!e.detail) return;
    var evGridId = (e.detail.gridId || '').toLowerCase();
    var myGridId = '<?php echo esc_js(strtolower($grid_id)); ?>';
    if (evGridId !== myGridId) return;

    console.log('Shop Grid received filter:', e.detail);
    currentPage = 1;

    if (e.detail.category !== undefined) window.SFShop.activeCategory = e.detail.category;

    // Читаем из e.detail.filters (стандартный путь)
    var f = e.detail.filters || {};
    if (f.categories !== undefined) window.SFShop.categories = f.categories;
    if (f.rarities !== undefined) window.SFShop.rarities = f.rarities;
    if (f.exteriors !== undefined) window.SFShop.exteriors = f.exteriors;
    if (f.priceMin !== undefined) window.SFShop.priceMin = f.priceMin;
    if (f.priceMax !== undefined) window.SFShop.priceMax = f.priceMax;
    if (f.search !== undefined) window.SFShop.search = f.search;
    if (f.sort !== undefined) window.SFShop.sort = f.sort;
    if (f.quickFilters !== undefined) window.SFShop.quickFilters = f.quickFilters;

    // Также на случай если кто-то шлёт на верхнем уровне (обратная совместимость)
    if (e.detail.search !== undefined && f.search === undefined) window.SFShop.search = e.detail.search;
    if (e.detail.sort !== undefined && f.sort === undefined) window.SFShop.sort = e.detail.sort;
    if (e.detail.quickFilters !== undefined && f.quickFilters === undefined) window.SFShop.quickFilters = e.detail.quickFilters;

    console.log('SFShop state after filter:', JSON.stringify(window.SFShop.quickFilters));
    loadProducts(false);
});

            document.querySelectorAll('.sf-reset-filters').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    window.SFShop.activeCategory = 'all';
                    window.SFShop.sort = defSort;
                    window.SFShop.search = '';
                    window.SFShop.categories = [];
                    window.SFShop.rarities = [];
                    window.SFShop.exteriors = [];
                    window.SFShop.priceMin = 0;
                    window.SFShop.priceMax = 999999;
                    window.SFShop.quickFilters = {};
                    currentPage = 1;
                    
                    document.dispatchEvent(new CustomEvent('sf:filter', {
                        detail: { source: 'reset', gridId: '<?php echo esc_js($grid_id); ?>', filters: {} }
                    }));
                });
            });

            if (loadBtn) {
                loadBtn.addEventListener('click', function() {
                    currentPage++;
                    loadProducts(true);
                });
            }

            loadProducts(false);
        })();
        </script>
        <?php
    }
}