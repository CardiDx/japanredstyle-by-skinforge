<?php
/**
 * Widget: Shop Page — SkinForge v9
 *
 * Outputs the full shop page content:
 *   1. Shop Hero (heading, stats)
 *   2. Category tabs (dynamic from WooCommerce categories)
 *   3. Toolbar (search, filter toggle, count, sort)
 *   4. Quick filter chips (Trending, Best Deals, Under $100, Rare & Above)
 *   5. Layout: sidebar filter panel + product grid
 *   6. Sales banners (inline in grid)
 *   7. Load More button
 *   8. Mobile filter bottom sheet
 *
 * CSS/JS already loaded by artfolio theme (shop.css, shop.js, etc.)
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shop_Page_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'shop_page_widget'; }
    public function get_title()      { return esc_html__( 'Shop Page', 'custom-elementor-widgets' ); }
    public function get_icon()       { return 'eicon-products'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {

        /* ── HERO ── */
        $this->start_controls_section('hero_sec', ['label' => 'Hero', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('hero_heading_line1', ['label' => 'Heading Line 1', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'CS2 Skins']);
        $this->add_control('hero_heading_line2', ['label' => 'Heading Line 2 (accent)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop']);
        $this->add_control('hero_sub',   ['label' => 'Subtitle', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Over 2,400 skins in stock. Instant delivery via Steam — no waiting, no hassle.']);
        $this->add_control('stat1_num',  ['label' => 'Stat 1 Number', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '2.4K+']);
        $this->add_control('stat1_label',['label' => 'Stat 1 Label',  'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Skins in stock']);
        $this->add_control('stat2_num',  ['label' => 'Stat 2 Number', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '0.001']);
        $this->add_control('stat2_label',['label' => 'Stat 2 Label',  'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Lowest float']);
        $this->add_control('stat3_num',  ['label' => 'Stat 3 Number', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Instant']);
        $this->add_control('stat3_label',['label' => 'Stat 3 Label',  'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Delivery']);
        $this->end_controls_section();

        /* ── CATEGORY TABS ── */
        $this->start_controls_section('tabs_sec', ['label' => 'Category Tabs', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('tabs_source', ['label' => 'Tabs Source', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'auto', 'options' => ['auto' => 'Auto (from WooCommerce)', 'manual' => 'Manual']]);
        $repeater = new \Elementor\Repeater();
        $repeater->add_control('tab_label', ['label' => 'Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Knives']);
        $repeater->add_control('tab_slug',  ['label' => 'Category Slug', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'knives']);
        $this->add_control('manual_tabs', ['label' => 'Manual Tabs', 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(),
            'default' => [
                ['tab_label'=>'All',      'tab_slug'=>'all'],
                ['tab_label'=>'Knives',   'tab_slug'=>'knives'],
                ['tab_label'=>'Gloves',   'tab_slug'=>'gloves'],
                ['tab_label'=>'Rifles',   'tab_slug'=>'rifles'],
                ['tab_label'=>'Snipers',  'tab_slug'=>'snipers'],
                ['tab_label'=>'Pistols',  'tab_slug'=>'pistols'],
                ['tab_label'=>'SMGs',     'tab_slug'=>'smg'],
            ],
            'title_field' => '{{{ tab_label }}}',
            'condition' => ['tabs_source' => 'manual']
        ]);
        $this->end_controls_section();

        /* ── PRODUCTS QUERY ── */
        $this->start_controls_section('query_sec', ['label' => 'Products Query', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('products_per_load', ['label' => 'Products per Load', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 16, 'min' => 4, 'max' => 100]);
        $this->add_control('default_orderby', ['label' => 'Default Sort', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'popular',
            'options' => ['popular'=>'Most Popular','price-asc'=>'Price: Low→High','price-desc'=>'Price: High→Low','new'=>'Newest','discount'=>'Biggest Discount']]);
        $this->end_controls_section();

        /* ── SALES BANNERS ── */
        $this->start_controls_section('banners_sec', ['label' => 'Sales Banners', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('show_banners', ['label' => 'Show Sales Banners', 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes']);
        $this->add_control('banner1_badge', ['label' => 'Banner 1 Badge', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'FLASH SALE']);
        $this->add_control('banner1_title', ['label' => 'Banner 1 Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Weekend deals — up to 30% off rifles']);
        $this->add_control('banner1_sub',   ['label' => 'Banner 1 Sub',   'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Limited stock. Ends Sunday at midnight.']);
        $this->add_control('banner1_btn',   ['label' => 'Banner 1 Button', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop Deals']);
        $this->add_control('banner1_deco',  ['label' => 'Banner 1 Deco',  'type' => \Elementor\Controls_Manager::TEXT, 'default' => '30%']);
        $this->add_control('banner2_badge', ['label' => 'Banner 2 Badge', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'TRADE UP']);
        $this->add_control('banner2_title', ['label' => 'Banner 2 Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Turn 10 commons into a rare — instantly']);
        $this->add_control('banner2_sub',   ['label' => 'Banner 2 Sub',   'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Use our Trade Up contract to upgrade your collection.']);
        $this->add_control('banner2_btn',   ['label' => 'Banner 2 Button', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Learn More']);
        $this->add_control('banner2_deco',  ['label' => 'Banner 2 Deco',  'type' => \Elementor\Controls_Manager::TEXT, 'default' => '10→1']);
        $this->end_controls_section();
    }

    protected function render() {
        $s          = $this->get_settings_for_display();
        $per_load   = max(4, (int)($s['products_per_load'] ?? 16));
        $orderby    = $s['default_orderby'] ?? 'popular';
        $show_ban   = 'yes' === ($s['show_banners'] ?? 'yes');

        /* ── Build WP_Query ── */
        $args = $this->build_query('all', 1, $per_load, $orderby);
        $query = new \WP_Query($args);
        $has_more = $query->found_posts > $per_load;

        /* ── Category tabs ── */
        if ( 'auto' === ($s['tabs_source'] ?? 'auto') ) {
            $tab_terms = get_terms(['taxonomy'=>'product_cat','hide_empty'=>true,'parent'=>0]);
            $tabs = [['tab_label'=>'All','tab_slug'=>'all']];
            if (!is_wp_error($tab_terms)) {
                foreach ($tab_terms as $t) $tabs[] = ['tab_label'=>$t->name,'tab_slug'=>$t->slug];
            }
        } else {
            $tabs = $s['manual_tabs'] ?? [];
        }

        /* ── Filter sidebar data ── */
        $filter_cats     = get_terms(['taxonomy'=>'product_cat','hide_empty'=>true,'parent'=>0]);
        $filter_rarities = get_terms(['taxonomy'=>'pa_rarity','hide_empty'=>true]);
        $filter_exteriors= get_terms(['taxonomy'=>'pa_exterior','hide_empty'=>true]);
        global $wpdb;
        $min_price = (float)$wpdb->get_var("SELECT MIN(meta_value+0) FROM {$wpdb->postmeta} WHERE meta_key='_price' AND meta_value>0");
        $max_price = (float)$wpdb->get_var("SELECT MAX(meta_value+0) FROM {$wpdb->postmeta} WHERE meta_key='_price' AND meta_value>0");
        if (!$max_price) $max_price = 2000;

        $widget_id = $this->get_id();
        $nonce = wp_create_nonce('load_more_products_nonce');
        ?>

        <!-- ============================================================
             SHOP HERO
             ============================================================ -->
        <section class="shop-hero" aria-label="Shop">
            <div class="container shop-hero__inner">
                <div>
                    <h1 class="shop-hero__heading">
                        <?php echo esc_html($s['hero_heading_line1'] ?: 'CS2 Skins'); ?><br>
                        <span><?php echo esc_html($s['hero_heading_line2'] ?: 'Shop'); ?></span>
                    </h1>
                    <p class="shop-hero__sub"><?php echo esc_html($s['hero_sub'] ?: ''); ?></p>
                </div>
                <div class="shop-hero__stats" aria-label="Shop stats">
                    <div class="shop-hero__stat">
                        <span class="shop-hero__stat-num"><?php echo esc_html($s['stat1_num']); ?></span>
                        <span class="shop-hero__stat-label"><?php echo esc_html($s['stat1_label']); ?></span>
                    </div>
                    <div class="shop-hero__stat">
                        <span class="shop-hero__stat-num"><?php echo esc_html($s['stat2_num']); ?></span>
                        <span class="shop-hero__stat-label"><?php echo esc_html($s['stat2_label']); ?></span>
                    </div>
                    <div class="shop-hero__stat">
                        <span class="shop-hero__stat-num"><?php echo esc_html($s['stat3_num']); ?></span>
                        <span class="shop-hero__stat-label"><?php echo esc_html($s['stat3_label']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Category tabs -->
            <div class="shop-hero__tabs">
                <div class="container">
                    <div class="shop-cat-tabs" role="tablist" aria-label="Skin categories">
                        <?php foreach ($tabs as $i => $tab) : ?>
                        <button class="shop-cat-tab<?php echo $i===0 ? ' shop-cat-tab--active' : ''; ?>"
                                data-cat="<?php echo esc_attr($tab['tab_slug']); ?>"
                                role="tab" aria-selected="<?php echo $i===0 ? 'true':'false'; ?>">
                            <?php echo esc_html($tab['tab_label']); ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>


        <!-- ============================================================
             SHOP SECTION
             ============================================================ -->
        <section class="shop-section">
            <div class="container">

                <!-- Toolbar -->
                <div class="shop-toolbar">
                    <div class="shop-search">
                        <input class="shop-search__input" type="text" id="shopSearchInput-<?php echo esc_attr($widget_id); ?>"
                               placeholder="Search skins, weapons…" aria-label="Search skins" autocomplete="off">
                        <svg class="shop-search__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        <div class="shop-search__suggestions" id="shopSuggestions" role="listbox" aria-label="Search suggestions"></div>
                    </div>

                    <button class="shop-filter-toggle" id="shopFilterToggle-<?php echo esc_attr($widget_id); ?>"
                            type="button" aria-label="Open filters" aria-expanded="false" aria-controls="filterSheet-<?php echo esc_attr($widget_id); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="20" y2="12"/><line x1="12" y1="18" x2="20" y2="18"/>
                        </svg>
                        Filters
                        <span class="shop-filter-toggle__badge" aria-hidden="true">0</span>
                    </button>

                    <span class="shop-toolbar__count" id="shopCount-<?php echo esc_attr($widget_id); ?>"><?php echo esc_html($query->found_posts); ?> items</span>

                    <div class="shop-sort">
                        <label class="shop-sort__label" for="shopSort-<?php echo esc_attr($widget_id); ?>">Sort:</label>
                        <select class="shop-sort__select" id="shopSort-<?php echo esc_attr($widget_id); ?>" aria-label="Sort products">
                            <option value="popular"    <?php selected($orderby,'popular'); ?>>Most Popular</option>
                            <option value="price-asc"  <?php selected($orderby,'price-asc'); ?>>Price: Low to High</option>
                            <option value="price-desc" <?php selected($orderby,'price-desc'); ?>>Price: High to Low</option>
                            <option value="new"        <?php selected($orderby,'new'); ?>>Newest First</option>
                            <option value="discount"   <?php selected($orderby,'discount'); ?>>Biggest Discount</option>
                        </select>
                    </div>
                </div><!-- /.shop-toolbar -->

                <!-- Quick filter chips -->
                <div class="shop-quick-filters" role="group" aria-label="Quick filters">
                    <button class="shop-chip" type="button" data-quick="trending">
                        <span class="shop-chip__dot" style="background:#f59e0b"></span>Trending
                    </button>
                    <button class="shop-chip" type="button" data-quick="sale">
                        <span class="shop-chip__dot" style="background:#f15d09"></span>Best Deals
                    </button>
                    <button class="shop-chip" type="button" data-quick="under100">
                        <span class="shop-chip__dot" style="background:#5E98D9"></span>Under $100
                    </button>
                    <button class="shop-chip" type="button" data-quick="rare">
                        <span class="shop-chip__dot" style="background:#8847FF"></span>Rare &amp; Above
                    </button>
                </div>

                <!-- Layout -->
                <div class="shop-layout">

                    <!-- ── FILTER PANEL ── -->
                    <aside class="shop-filter" id="shopFilterPanel-<?php echo esc_attr($widget_id); ?>" aria-label="Filter products">

                        <?php if (!empty($filter_cats) && !is_wp_error($filter_cats)) : ?>
                        <div class="filter-section">
                            <div class="filter-section__title" tabindex="0" role="button" aria-expanded="true">
                                Category
                                <svg class="filter-section__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                            </div>
                            <div class="filter-section__body filter-list">
                                <?php foreach ($filter_cats as $cat) : ?>
                                <label class="filter-check">
                                    <input type="checkbox" value="<?php echo esc_attr($cat->slug); ?>" data-rarity="false">
                                    <span class="filter-check__box"></span>
                                    <span class="filter-check__label"><?php echo esc_html($cat->name); ?></span>
                                    <span class="filter-check__count"><?php echo esc_html($cat->count); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Price Range -->
                        <div class="filter-section">
                            <div class="filter-section__title" tabindex="0" role="button" aria-expanded="true">
                                Price Range
                                <svg class="filter-section__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                            </div>
                            <div class="filter-section__body price-range">
                                <div class="price-range__track-wrap">
                                    <div class="price-range__track"><div class="price-range__fill" style="left:0%;width:100%"></div></div>
                                    <input class="price-range__input" type="range" id="priceMin-<?php echo esc_attr($widget_id); ?>" min="0" max="<?php echo esc_attr($max_price); ?>" value="0" step="5" aria-label="Minimum price">
                                    <input class="price-range__input" type="range" id="priceMax-<?php echo esc_attr($widget_id); ?>" min="0" max="<?php echo esc_attr($max_price); ?>" value="<?php echo esc_attr($max_price); ?>" step="5" aria-label="Maximum price">
                                </div>
                                <div class="price-range__values">
                                    <span class="price-range__val" id="priceValMin-<?php echo esc_attr($widget_id); ?>">$0</span>
                                    <span class="price-range__sep">—</span>
                                    <span class="price-range__val" id="priceValMax-<?php echo esc_attr($widget_id); ?>">$<?php echo number_format($max_price); ?></span>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($filter_rarities) && !is_wp_error($filter_rarities)) : ?>
                        <?php
                        $rarity_colors = [
                            'immortal'=>'#E4AE39','ancient'=>'#EB4B4B','exceedingly'=>'#D32CE6',
                            'legendary'=>'#8847FF','rare'=>'#4B69FF','uncommon'=>'#5E98D9','common'=>'#B0C3D9'
                        ]; ?>
                        <div class="filter-section">
                            <div class="filter-section__title" tabindex="0" role="button" aria-expanded="true">
                                Rarity
                                <svg class="filter-section__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                            </div>
                            <div class="filter-section__body filter-list">
                                <?php foreach ($filter_rarities as $r) : $color = $rarity_colors[$r->slug] ?? '#888'; ?>
                                <label class="filter-check" data-rarity>
                                    <input type="checkbox" value="<?php echo esc_attr($r->slug); ?>">
                                    <span class="filter-check__box"></span>
                                    <span class="filter-check__dot" style="background:<?php echo esc_attr($color); ?>"></span>
                                    <span class="filter-check__label"><?php echo esc_html($r->name); ?></span>
                                    <span class="filter-check__count"><?php echo esc_html($r->count); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($filter_exteriors) && !is_wp_error($filter_exteriors)) : ?>
                        <div class="filter-section">
                            <div class="filter-section__title" tabindex="0" role="button" aria-expanded="true">
                                Exterior
                                <svg class="filter-section__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                            </div>
                            <div class="filter-section__body filter-list">
                                <?php foreach ($filter_exteriors as $ext) : ?>
                                <label class="filter-check" data-exterior>
                                    <input type="checkbox" value="<?php echo esc_attr($ext->name); ?>">
                                    <span class="filter-check__box"></span>
                                    <span class="filter-check__label"><?php echo esc_html($ext->name); ?></span>
                                    <span class="filter-check__count"><?php echo esc_html($ext->count); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <button class="filter-reset" type="button" aria-label="Reset all filters">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                            Reset Filters
                        </button>
                    </aside><!-- /.shop-filter -->

                    <!-- ── PRODUCTS GRID ── -->
                    <div class="shop-grid-wrap">
                        <div class="shop-grid" id="shopGrid-<?php echo esc_attr($widget_id); ?>">
                            <?php
                            $card_index = 0;
                            while ($query->have_posts()) {
                                $query->the_post();
                                global $product;
                                cew_render_product_card($product);
                                $card_index++;

                                /* ── Sales banner after card 4 ── */
                                if ($show_ban && $card_index === 4) : ?>
                                <div class="shop-sales-banner" aria-label="Flash sale">
                                    <div class="shop-sales-banner__content">
                                        <span class="shop-sales-banner__badge"><?php echo esc_html($s['banner1_badge']); ?></span>
                                        <div class="shop-sales-banner__text">
                                            <p class="shop-sales-banner__title"><?php echo esc_html($s['banner1_title']); ?></p>
                                            <p class="shop-sales-banner__sub"><?php echo esc_html($s['banner1_sub']); ?></p>
                                        </div>
                                    </div>
                                    <button class="shop-sales-banner__cta" type="button"><?php echo esc_html($s['banner1_btn']); ?></button>
                                    <span class="shop-sales-banner__deco" aria-hidden="true"><?php echo esc_html($s['banner1_deco']); ?></span>
                                </div>
                                <?php endif;

                                /* ── Sales banner after card 12 ── */
                                if ($show_ban && $card_index === 12) : ?>
                                <div class="shop-sales-banner" aria-label="Trade up promo">
                                    <div class="shop-sales-banner__content">
                                        <span class="shop-sales-banner__badge"><?php echo esc_html($s['banner2_badge']); ?></span>
                                        <div class="shop-sales-banner__text">
                                            <p class="shop-sales-banner__title"><?php echo esc_html($s['banner2_title']); ?></p>
                                            <p class="shop-sales-banner__sub"><?php echo esc_html($s['banner2_sub']); ?></p>
                                        </div>
                                    </div>
                                    <button class="shop-sales-banner__cta" type="button"><?php echo esc_html($s['banner2_btn']); ?></button>
                                    <span class="shop-sales-banner__deco" aria-hidden="true"><?php echo esc_html($s['banner2_deco']); ?></span>
                                </div>
                                <?php endif;
                            }
                            wp_reset_postdata();
                            ?>

                            <!-- Empty state -->
                            <div class="shop-empty" id="shopEmpty-<?php echo esc_attr($widget_id); ?>" aria-live="polite">
                                <div class="shop-empty__icon">&#128269;</div>
                                <p class="shop-empty__title">No skins found</p>
                                <p class="shop-empty__sub">Try adjusting your filters or search term.</p>
                                <button class="shop-empty__reset" type="button">Reset Filters</button>
                            </div>
                        </div><!-- /#shopGrid -->

                        <!-- Load more -->
                        <?php if ($has_more) : ?>
                        <div class="shop-load-more">
                            <button class="btn btn--light" id="loadMoreShopBtn-<?php echo esc_attr($widget_id); ?>"
                                    type="button"
                                    data-page="2"
                                    data-per-page="<?php echo esc_attr($per_load); ?>"
                                    data-nonce="<?php echo esc_attr($nonce); ?>"
                                    data-grid="#shopGrid-<?php echo esc_attr($widget_id); ?>">
                                <span class="btn__text">Load More</span>
                                <svg class="btn__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 5v14M5 12h14" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        <?php endif; ?>
                    </div><!-- /.shop-grid-wrap -->
                </div><!-- /.shop-layout -->
            </div><!-- /.container -->
        </section>


        <!-- ============================================================
             MOBILE FILTER BOTTOM SHEET
             ============================================================ -->
        <div class="filter-sheet" id="filterSheet-<?php echo esc_attr($widget_id); ?>" aria-modal="true" aria-label="Filters" role="dialog">
            <div class="filter-sheet__backdrop"></div>
            <div class="filter-sheet__panel">
                <div class="filter-sheet__handle"><div class="filter-sheet__handle-bar"></div></div>
                <div class="filter-sheet__header">
                    <span class="filter-sheet__title">Filters</span>
                    <button class="filter-sheet__close" type="button" aria-label="Close filters">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <!-- Price range (mobile) -->
                <div class="filter-section">
                    <div class="filter-section__title">Price Range</div>
                    <div class="filter-section__body price-range">
                        <div class="price-range__track-wrap">
                            <div class="price-range__track"><div class="price-range__fill" style="left:0%;width:100%"></div></div>
                            <input class="price-range__input" type="range" min="0" max="<?php echo esc_attr($max_price); ?>" value="0" step="5" aria-label="Minimum price (mobile)">
                            <input class="price-range__input" type="range" min="0" max="<?php echo esc_attr($max_price); ?>" value="<?php echo esc_attr($max_price); ?>" step="5" aria-label="Maximum price (mobile)">
                        </div>
                        <div class="price-range__values">
                            <span class="price-range__val">$0</span>
                            <span class="price-range__sep">—</span>
                            <span class="price-range__val">$<?php echo number_format($max_price); ?></span>
                        </div>
                    </div>
                </div>

                <?php if (!empty($filter_rarities) && !is_wp_error($filter_rarities)) : ?>
                <div class="filter-section">
                    <div class="filter-section__title">Rarity</div>
                    <div class="filter-section__body filter-list">
                        <?php foreach ($filter_rarities as $r) : $color = $rarity_colors[$r->slug] ?? '#888'; ?>
                        <label class="filter-check" data-rarity>
                            <input type="checkbox" value="<?php echo esc_attr($r->slug); ?>">
                            <span class="filter-check__box"></span>
                            <span class="filter-check__dot" style="background:<?php echo esc_attr($color); ?>"></span>
                            <span class="filter-check__label"><?php echo esc_html($r->name); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($filter_exteriors) && !is_wp_error($filter_exteriors)) : ?>
                <div class="filter-section">
                    <div class="filter-section__title">Exterior</div>
                    <div class="filter-section__body filter-list">
                        <?php foreach ($filter_exteriors as $ext) : ?>
                        <label class="filter-check" data-exterior>
                            <input type="checkbox" value="<?php echo esc_attr($ext->name); ?>">
                            <span class="filter-check__box"></span>
                            <span class="filter-check__label"><?php echo esc_html($ext->name); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="filter-sheet__footer">
                    <button class="filter-sheet__apply" type="button">Show Results</button>
                    <button class="filter-sheet__reset-btn" type="button">Reset</button>
                </div>
            </div><!-- /.filter-sheet__panel -->
        </div><!-- /.filter-sheet -->


        <!-- ============================================================
             LOAD MORE JS
             ============================================================ -->
        <script>
        (function(){
            var btn = document.getElementById('loadMoreShopBtn-<?php echo esc_js($widget_id); ?>');
            if (!btn) return;
            btn.addEventListener('click', function() {
                var self = this;
                var page     = parseInt(self.dataset.page || 2);
                var perPage  = parseInt(self.dataset.perPage || 16);
                var nonce    = self.dataset.nonce || '';
                var gridSel  = self.dataset.grid || '#shopGrid';
                var grid     = document.querySelector(gridSel);
                var sort     = document.getElementById('shopSort-<?php echo esc_js($widget_id); ?>');
                var sortVal  = sort ? sort.value : 'popular';
                var tabBtn   = document.querySelector('.shop-cat-tab--active');
                var tab      = tabBtn ? tabBtn.dataset.cat : 'all';

                self.querySelector('.btn__text').textContent = 'Loading…';
                self.disabled = true;

                var fd = new FormData();
                fd.append('action','load_more_products');
                fd.append('nonce', nonce);
                fd.append('page',  page);
                fd.append('per_page', perPage);
                fd.append('tab',    tab);
                fd.append('orderby',sortVal);

                fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', {method:'POST', body:fd})
                    .then(function(r){return r.json();})
                    .then(function(d){
                        if (d.success) {
                            grid.insertAdjacentHTML('beforeend', d.data.html);
                            self.dataset.page = page + 1;
                            if (!d.data.has_more) self.closest('.shop-load-more').style.display='none';
                        }
                        self.querySelector('.btn__text').textContent = 'Load More';
                        self.disabled = false;
                    });
            });
        })();
        </script>
        <?php
    }

    private function build_query( $tab, $page, $per_page, $orderby ) {
        $args = ['post_type'=>'product','posts_per_page'=>$per_page,'post_status'=>'publish','paged'=>$page];
        if ($tab && $tab !== 'all') {
            $args['tax_query'] = [['taxonomy'=>'product_cat','field'=>'slug','terms'=>$tab]];
        }
        switch ($orderby) {
            case 'price-asc':  $args['orderby']='meta_value_num';$args['meta_key']='_price';$args['order']='ASC'; break;
            case 'price-desc': $args['orderby']='meta_value_num';$args['meta_key']='_price';$args['order']='DESC'; break;
            case 'discount':   $args['post__in']=wc_get_product_ids_on_sale()?:[0];$args['orderby']='meta_value_num';$args['meta_key']='_sale_price';$args['order']='ASC'; break;
            case 'new':        $args['orderby']='date';$args['order']='DESC'; break;
            default:           $args['orderby']='meta_value_num';$args['meta_key']='total_sales';$args['order']='DESC';
        }
        return $args;
    }
}
