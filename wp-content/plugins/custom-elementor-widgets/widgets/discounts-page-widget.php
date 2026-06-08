<?php
/**
 * Widget: Discounts Page — SkinForge v9
 *
 * Outputs the full discounts page content:
 *   1. Disc Hero (heading, stats)
 *   2. Featured Deal — auto-selects best discount product
 *   3. Disc Controls — sticky filter chips + sort + count
 *   4. Disc Section — product grid (disc-product-cards with boost tags)
 *   5. Flash Deals section — countdown timer + 4 flash cards
 *
 * CSS/JS: discount.css + discount.js already loaded by artfolio theme.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Discounts_Page_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'discounts_page_widget'; }
    public function get_title()      { return esc_html__( 'Discounts Page', 'custom-elementor-widgets' ); }
    public function get_icon()       { return 'eicon-tags'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {

        /* ── HERO ── */
        $this->start_controls_section('hero', ['label' => 'Hero', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('hero_line1',  ['label' => 'H1 Line 1',  'type' => \Elementor\Controls_Manager::TEXT,     'default' => 'Best']);
        $this->add_control('hero_line2',  ['label' => 'H1 Line 2 (italic/accent)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Deals']);
        $this->add_control('hero_line3',  ['label' => 'H1 Line 3',  'type' => \Elementor\Controls_Manager::TEXT,     'default' => 'Right Now']);
        $this->add_control('hero_sub',    ['label' => 'Subtitle',   'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Top-discounted CS2 skins — updated daily. Save up to 30% on knives, rifles & gloves.']);
        $this->add_control('stat1_num',   ['label' => 'Stat 1 Num', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '340+']);
        $this->add_control('stat1_label', ['label' => 'Stat 1 Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Active deals']);
        $this->add_control('stat2_num',   ['label' => 'Stat 2 Num', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '-30%']);
        $this->add_control('stat2_label', ['label' => 'Stat 2 Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Max discount']);
        $this->add_control('stat3_num',   ['label' => 'Stat 3 Num', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '24h']);
        $this->add_control('stat3_label', ['label' => 'Stat 3 Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Daily refresh']);
        $this->end_controls_section();

        /* ── FEATURED DEAL ── */
        $this->start_controls_section('featured', ['label' => 'Featured Deal', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('featured_source', ['label' => 'Product Source', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'auto',
            'options' => ['auto' => 'Auto: Biggest Discount', 'manual' => 'Manual Selection']]);
        $this->add_control('featured_product_id', ['label' => 'Product ID (manual)', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 0,
            'condition' => ['featured_source' => 'manual']]);
        $this->add_control('buy_btn_text', ['label' => 'Buy Button Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Buy Now']);
        $this->end_controls_section();

        /* ── PRODUCTS GRID ── */
        $this->start_controls_section('grid_sec', ['label' => 'Products Grid', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('products_count', ['label' => 'Number of Products', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 16, 'min' => 4]);
        $this->add_control('min_discount',   ['label' => 'Min Discount (%)',    'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 5, 'min' => 0, 'max' => 99]);
        $this->add_control('grid_title',     ['label' => 'Section Title',       'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'All Deals']);
        $this->end_controls_section();

        /* ── FLASH DEALS ── */
        $this->start_controls_section('flash_sec', ['label' => 'Flash Deals', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('show_flash',       ['label' => 'Show Flash Deals Section', 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes']);
        $this->add_control('flash_title',      ['label' => 'Section Title',      'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Flash Deals']);
        $this->add_control('flash_subtitle',   ['label' => 'Section Subtitle',   'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Ending soon']);
        $this->add_control('flash_count',      ['label' => 'Number of Flash Products', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 4, 'min' => 1, 'max' => 8]);
        $this->add_control('flash_min_disc',   ['label' => 'Flash Min Discount (%)', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 20]);
        $this->add_control('flash_timer_h',    ['label' => 'Flash Timer Hours',  'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 2, 'min' => 1]);
        $this->end_controls_section();
    }

    protected function render() {
        $s         = $this->get_settings_for_display();
        $widget_id = $this->get_id();
        $min_disc  = max(0, (int)($s['min_discount'] ?? 5));

        /* ── Featured product ── */
        $featured = $this->get_featured_product($s);

        /* ── Discounted products ── */
        $disc_products = $this->get_discounted_products((int)($s['products_count'] ?? 16), $min_disc);

        /* ── Flash deals ── */
        $flash_products = $this->get_discounted_products((int)($s['flash_count'] ?? 4), (int)($s['flash_min_disc'] ?? 20), 'rand');

        /* ── Flash timer end ── */
        $timer_key = 'disc_flash_end_' . $widget_id;
        $flash_end = get_transient($timer_key);
        if (!$flash_end) {
            $flash_end = time() + max(1, (int)($s['flash_timer_h'] ?? 2)) * 3600;
            set_transient($timer_key, $flash_end, max(1, (int)($s['flash_timer_h'] ?? 2)) * 3600);
        }
        ?>

        <!-- ============================================================
             DISC HERO
             ============================================================ -->
        <section class="disc-hero" aria-label="Discounts">
            <div class="container disc-hero__inner">
                <div>
                    <h1 class="disc-hero__heading">
                        <?php echo esc_html($s['hero_line1'] ?: 'Best'); ?> <em><?php echo esc_html($s['hero_line2'] ?: 'Deals'); ?></em><br>
                        <?php echo esc_html($s['hero_line3'] ?: 'Right Now'); ?>
                    </h1>
                    <p class="disc-hero__sub"><?php echo esc_html($s['hero_sub'] ?: ''); ?></p>
                </div>
                <div class="disc-hero__stats" aria-label="Deal stats">
                    <div class="disc-hero__stat">
                        <span class="disc-hero__stat-num"><?php echo esc_html($s['stat1_num']); ?></span>
                        <span class="disc-hero__stat-label"><?php echo esc_html($s['stat1_label']); ?></span>
                    </div>
                    <div class="disc-hero__stat">
                        <span class="disc-hero__stat-num"><?php echo esc_html($s['stat2_num']); ?></span>
                        <span class="disc-hero__stat-label"><?php echo esc_html($s['stat2_label']); ?></span>
                    </div>
                    <div class="disc-hero__stat">
                        <span class="disc-hero__stat-num"><?php echo esc_html($s['stat3_num']); ?></span>
                        <span class="disc-hero__stat-label"><?php echo esc_html($s['stat3_label']); ?></span>
                    </div>
                </div>
            </div>
        </section>


        <!-- ============================================================
             FEATURED DEAL
             ============================================================ -->
        <?php if ($featured) :
            $fid     = $featured['id'];
            $furl    = $featured['url'];
            $fname   = $featured['name'];
            $fimg    = $featured['img'];
            $freg    = $featured['reg'];
            $fsale   = $featured['sale'];
            $fdisc   = $featured['disc'];
            $fext    = $featured['exterior'];
        ?>
        <section class="featured-deal" id="featured" aria-label="Featured deal">
            <div class="container featured-deal__inner">
                <div class="featured-deal__left">
                    <div class="featured-deal__label">
                        <span class="featured-deal__label-bar" aria-hidden="true"></span>
                        <span class="featured-deal__label-dot" aria-hidden="true"></span>
                        Deal of the Day
                    </div>
                    <h2 class="featured-deal__name"><?php echo esc_html($fname); ?></h2>
                    <?php if ($fext) : ?>
                    <div class="featured-deal__details">
                        <span class="featured-deal__detail-pill"><?php echo esc_html($fext); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="featured-deal__price-block">
                        <div class="featured-deal__price-row">
                            <span class="featured-deal__new"><?php echo wc_price($fsale); ?></span>
                            <?php if ($fdisc > 0) : ?>
                            <span class="featured-deal__pct-badge">-<?php echo esc_html($fdisc); ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($freg > $fsale) : ?>
                        <span class="featured-deal__old"><?php echo wc_price($freg); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="featured-deal__cta">
                        <a href="<?php echo esc_url($furl); ?>" class="btn btn--green featured-deal__buy">
                            <?php echo esc_html($s['buy_btn_text'] ?: 'Buy Now'); ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <button class="featured-deal__wish" type="button"
                                onclick="cewAddToCart(this,<?php echo (int)$fid; ?>)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                            Add to Cart
                        </button>
                    </div>
                </div>
                <div class="featured-deal__right">
                    <div class="featured-deal__img-glow" aria-hidden="true"></div>
                    <?php if ($fimg) : ?>
                    <img class="featured-deal__img" src="<?php echo esc_url($fimg); ?>" alt="<?php echo esc_attr($fname); ?>">
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>


        <!-- ============================================================
             CONTROLS — filters + sort (sticky)
             ============================================================ -->
        <div class="disc-controls" id="discControls">
            <div class="container disc-controls__inner">
                <div class="disc-filters" role="group" aria-label="Filter by discount">
                    <button class="disc-chip disc-chip--active" data-filter="all"      type="button">All</button>
                    <button class="disc-chip"                   data-filter="10"       type="button">-10%</button>
                    <button class="disc-chip"                   data-filter="20"       type="button">-20%</button>
                    <button class="disc-chip"                   data-filter="30"       type="button">-30%</button>
                    <button class="disc-chip"                   data-filter="under100" type="button">Under $100</button>
                </div>
                <div class="disc-sort">
                    <span class="disc-sort__label">Sort by:</span>
                    <select class="disc-sort__select" id="discSort-<?php echo esc_attr($widget_id); ?>" aria-label="Sort deals">
                        <option value="discount" selected>Biggest Discount</option>
                        <option value="popular">Popular</option>
                        <option value="price-asc">Price: Low → High</option>
                        <option value="price-desc">Price: High → Low</option>
                    </select>
                </div>
                <span class="disc-controls__count" id="discCount-<?php echo esc_attr($widget_id); ?>" aria-live="polite">
                    <?php echo esc_html(count($disc_products)); ?> deals
                </span>
            </div>
        </div>


        <!-- ============================================================
             PRODUCTS GRID
             ============================================================ -->
        <section class="disc-section" aria-label="Discounted skins">
            <div class="container">
                <div class="disc-section__header">
                    <h2 class="disc-section__title"><?php echo esc_html($s['grid_title'] ?: 'All Deals'); ?></h2>
                </div>

                <div class="disc-grid" id="discGrid-<?php echo esc_attr($widget_id); ?>">
                    <?php foreach ($disc_products as $p) : $this->render_disc_card($p); endforeach; ?>
                </div>
            </div>
        </section>


        <!-- ============================================================
             FLASH DEALS
             ============================================================ -->
        <?php if ('yes' === ($s['show_flash'] ?? 'yes') && !empty($flash_products)) : ?>
        <section class="flash-deals" id="flashDeals" aria-label="Flash deals">
            <div class="container">
                <div class="flash-deals__header">
                    <div class="flash-deals__title-group">
                        <h2 class="flash-deals__title"><?php echo esc_html($s['flash_title'] ?: 'Flash Deals'); ?></h2>
                        <span class="flash-deals__subtitle"><?php echo esc_html($s['flash_subtitle'] ?: 'Ending soon'); ?></span>
                    </div>
                    <div class="flash-deals__countdown" aria-label="Time remaining">
                        <span class="flash-deals__countdown-label">Refreshes in:</span>
                        <div class="flash-deals__timer-display" id="flashTimer-<?php echo esc_attr($widget_id); ?>" aria-live="polite">
                            <div class="flash-deals__timer-unit">
                                <span class="flash-deals__timer-num" id="flashH-<?php echo esc_attr($widget_id); ?>">00</span>
                                <span class="flash-deals__timer-label">HRS</span>
                            </div>
                            <span class="flash-deals__timer-sep" aria-hidden="true">:</span>
                            <div class="flash-deals__timer-unit">
                                <span class="flash-deals__timer-num" id="flashM-<?php echo esc_attr($widget_id); ?>">00</span>
                                <span class="flash-deals__timer-label">MIN</span>
                            </div>
                            <span class="flash-deals__timer-sep" aria-hidden="true">:</span>
                            <div class="flash-deals__timer-unit">
                                <span class="flash-deals__timer-num" id="flashS-<?php echo esc_attr($widget_id); ?>">00</span>
                                <span class="flash-deals__timer-label">SEC</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flash-deals__grid" id="flashGrid-<?php echo esc_attr($widget_id); ?>">
                    <?php foreach ($flash_products as $fp) : ?>
                    <article class="flash-card" aria-label="<?php echo esc_attr($fp['name']); ?> flash deal"
                             onclick="window.location='<?php echo esc_js($fp['url']); ?>'">
                        <div class="flash-card__timer-badge">
                            <span class="flash-card__timer-badge-dot" aria-hidden="true"></span>LIVE
                        </div>
                        <span class="flash-card__pct">-<?php echo esc_html($fp['disc']); ?>%</span>
                        <div class="flash-card__img-wrap">
                            <?php if ($fp['img']) : ?>
                            <img class="flash-card__img" src="<?php echo esc_url($fp['img']); ?>"
                                 alt="<?php echo esc_attr($fp['name']); ?>" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="flash-card__body">
                            <p class="flash-card__name"><?php echo esc_html($fp['name']); ?></p>
                            <div class="flash-card__pricing">
                                <span class="flash-card__old"><?php echo wc_price($fp['reg']); ?></span>
                                <span class="flash-card__new"><?php echo wc_price($fp['sale']); ?></span>
                            </div>
                            <button class="flash-card__buy" type="button"
                                    onclick="event.stopPropagation();cewAddToCart(this,<?php echo (int)$fp['id']; ?>)">
                                Buy Now
                            </button>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <script>
        (function(){
            var wid = '<?php echo esc_js($widget_id); ?>';
            var end = <?php echo (int)$flash_end; ?>;
            function pad(n){return String(n).padStart(2,'0');}
            function tick(){
                var diff = Math.max(0, end - Math.floor(Date.now()/1000));
                var h=Math.floor(diff/3600), m=Math.floor((diff%3600)/60), sc=diff%60;
                var hEl=document.getElementById('flashH-'+wid),mEl=document.getElementById('flashM-'+wid),sEl=document.getElementById('flashS-'+wid);
                if(hEl)hEl.textContent=pad(h);
                if(mEl)mEl.textContent=pad(m);
                if(sEl)sEl.textContent=pad(sc);
                if(diff>0)setTimeout(tick,1000);
            }
            tick();
        })();
        </script>
        <?php endif; ?>

        <?php
    }

    /* ── Featured product data ─────────────────────────────────────────────── */
    private function get_featured_product( $s ) {
        $source = $s['featured_source'] ?? 'auto';
        $product = null;

        if ( $source === 'manual' && ! empty( $s['featured_product_id'] ) ) {
            $product = wc_get_product( (int) $s['featured_product_id'] );
        }

        if ( ! $product ) {
            $sale_ids = wc_get_product_ids_on_sale();
            if ( empty($sale_ids) ) return null;
            $q = new \WP_Query(['post_type'=>'product','posts_per_page'=>50,'post_status'=>'publish','post__in'=>$sale_ids,'orderby'=>'meta_value_num','meta_key'=>'_sale_price','order'=>'ASC']);
            $best = -1;
            while ($q->have_posts()) {
                $q->the_post();
                $p   = wc_get_product(get_the_ID());
                if (!$p || !$p->is_on_sale()) continue;
                $reg = (float)$p->get_regular_price();
                $sal = (float)$p->get_sale_price();
                if ($reg <= 0) continue;
                $d = round(100 - ($sal/$reg*100));
                if ($d > $best) { $best=$d; $product=$p; }
            }
            wp_reset_postdata();
        }

        if (!$product) return null;
        $id   = $product->get_id();
        $reg  = (float)$product->get_regular_price();
        $sale = (float)$product->get_sale_price();
        return [
            'id'      => $id,
            'url'     => get_permalink($id),
            'name'    => $product->get_name(),
            'img'     => get_the_post_thumbnail_url($id,'woocommerce_single')?:'',
            'reg'     => $reg,
            'sale'    => $sale,
            'disc'    => $reg>0 ? round(100-($sale/$reg*100)) : 0,
            'exterior'=> cew_attr($id,'pa_exterior'),
        ];
    }

    /* ── Discounted products list ──────────────────────────────────────────── */
    private function get_discounted_products( $count, $min_disc=0, $order='discount' ) {
        $sale_ids = wc_get_product_ids_on_sale();
        if (empty($sale_ids)) return [];

        $args = ['post_type'=>'product','posts_per_page'=>$count*3,'post_status'=>'publish','post__in'=>$sale_ids];
        if ($order === 'rand') { $args['orderby']='rand'; }
        else { $args['orderby']='meta_value_num'; $args['meta_key']='_sale_price'; $args['order']='ASC'; }

        $q = new \WP_Query($args);
        $result = [];
        while ($q->have_posts() && count($result) < $count) {
            $q->the_post();
            $p = wc_get_product(get_the_ID());
            if (!$p || !$p->is_on_sale()) continue;
            $reg  = (float)$p->get_regular_price();
            $sale = (float)$p->get_sale_price();
            if ($reg <= 0) continue;
            $disc = round(100 - ($sale/$reg*100));
            if ($disc < $min_disc) continue;
            $id = $p->get_id();
            $result[] = [
                'id'       => $id,
                'url'      => get_permalink($id),
                'name'     => $p->get_name(),
                'img'      => get_the_post_thumbnail_url($id,'woocommerce_single')?:'',
                'reg'      => $reg,
                'sale'     => $sale,
                'disc'     => $disc,
                'rarity'   => cew_attr($id,'pa_rarity')?:'common',
                'exterior' => cew_attr($id,'pa_exterior'),
                'popular'  => (int)get_post_meta($id,'total_sales',true),
                'cat'      => cew_first_cat_slug($id),
            ];
        }
        wp_reset_postdata();
        if ($order === 'discount') {
            usort($result, function($a,$b){ return $b['disc'] - $a['disc']; });
        }
        return $result;
    }

    /* ── Render single discount card ───────────────────────────────────────── */
    private function render_disc_card( $p ) {
        /* Boost tags */
        $boosts = [];
        if ($p['disc'] >= 25) $boosts[] = ['class'=>'boost-tag--fire',  'icon'=>'fire',  'text'=>'Biggest drop'];
        if ($p['popular'] > 50) $boosts[] = ['class'=>'boost-tag--speed','icon'=>'speed', 'text'=>'Selling fast'];
        $views = rand(3, 24);
        $boosts[] = ['class'=>'boost-tag--views','icon'=>'views','text'=>$views.' viewing'];

        $svgs = [
            'fire'  => '<svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C9.5 6.5 7 8.5 7 12a5 5 0 0010 0c0-3.5-2.5-5.5-5-10z"/></svg>',
            'speed' => '<svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 2L4 14h7v8l9-12h-7z"/></svg>',
            'views' => '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
        ];
        ?>
        <article class="product-card card-bg--<?php echo esc_attr($p['rarity']); ?> disc-product-card"
                 data-discount="<?php echo esc_attr($p['disc']); ?>"
                 data-price="<?php echo esc_attr($p['sale']); ?>"
                 data-popular="<?php echo esc_attr($p['popular']); ?>"
                 aria-label="<?php echo esc_attr($p['name']); ?> — <?php echo esc_attr($p['disc']); ?>% off"
                 onclick="window.location='<?php echo esc_js($p['url']); ?>'">

            <div class="disc-boosts">
                <?php foreach (array_slice($boosts, 0, 2) as $b) : ?>
                <span class="boost-tag <?php echo esc_attr($b['class']); ?>">
                    <?php echo $svgs[$b['icon']] ?? ''; ?>
                    <?php echo esc_html($b['text']); ?>
                </span>
                <?php endforeach; ?>
            </div>

            <button class="product-card__wish" aria-label="Add to wishlist" onclick="event.stopPropagation()">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
            </button>

            <span class="product-card__sale">-<?php echo esc_html($p['disc']); ?>%</span>

            <button class="product-card__basket" type="button" aria-label="Add to cart"
                    onclick="event.stopPropagation();cewAddToCart(this,<?php echo (int)$p['id']; ?>)">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/wp-content/uploads/2026/04/img/basket.svg" alt="" width="20" height="20" aria-hidden="true">
            </button>

            <div class="product-card__img-wrap">
                <?php if ($p['img']) : ?>
                <img class="product-card__img" src="<?php echo esc_url($p['img']); ?>"
                     alt="<?php echo esc_attr($p['name']); ?>" loading="lazy">
                <?php endif; ?>
            </div>

            <div class="product-card__body">
                <p class="product-card__name"><?php echo esc_html($p['name']); ?></p>
                <div class="product-card__prices">
                    <span class="product-card__old"><?php echo wc_price($p['reg']); ?></span>
                    <span class="product-card__new"><?php echo wc_price($p['sale']); ?></span>
                </div>
            </div>
        </article>
        <?php
    }
}
