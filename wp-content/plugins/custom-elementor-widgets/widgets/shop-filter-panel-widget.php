<?php
/**
 * Widget: Shop Filter Panel — SkinForge v9
 *
 * Боковая панель фильтров: Category / Price Range / Rarity / Exterior.
 * Данные категорий, редкостей и экстерьеров — из WooCommerce.
 * При любом изменении чекбокса/слайдера — мгновенный AJAX-запрос.
 * Также рендерит мобильный bottom sheet (#sfFilterSheet).
 *
 * Размещение: в левой колонке shop-layout (рядом с Grid).
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shop_Filter_Panel_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'shop_filter_panel_widget'; }
    public function get_title()      { return 'Shop: Filter Panel'; }
    public function get_icon()       { return 'eicon-filter'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {

        $this->start_controls_section( 'content_section', [
            'label' => 'Filter Sections',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'show_categories',  [ 'label' => 'Show Category',    'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->add_control( 'show_price',       [ 'label' => 'Show Price Range', 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->add_control( 'show_rarity',      [ 'label' => 'Show Rarity',      'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->add_control( 'show_exterior',    [ 'label' => 'Show Exterior',    'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes' ]);

        $this->add_control( 'exclude_cats', [
            'label'       => 'Exclude categories (slugs, comma)',
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'uncategorized',
        ]);

        $this->add_control( 'grid_id', [
            'label'   => 'Grid ID',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'sfShopGrid',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s          = $this->get_settings_for_display();
        $grid_id    = esc_js( $s['grid_id'] ?: 'sfShopGrid' );
        $widget_id  = $this->get_id();

        $show_cats   = 'yes' === ($s['show_categories'] ?? 'yes');
        $show_price  = 'yes' === ($s['show_price']      ?? 'yes');
        $show_rarity = 'yes' === ($s['show_rarity']     ?? 'yes');
        $show_ext    = 'yes' === ($s['show_exterior']   ?? 'yes');

        $exclude_raw = array_filter( array_map('trim', explode(',', $s['exclude_cats'] ?? '')) );

        /* ── Категории ── */
        $cats = [];
        if ($show_cats) {
            $terms = get_terms(['taxonomy'=>'product_cat','hide_empty'=>true,'parent'=>0]);
            if (!is_wp_error($terms)) {
                foreach ($terms as $t) {
                    if (in_array($t->slug, $exclude_raw, true)) continue;
                    $cats[] = $t;
                }
            }
        }

        /* ── Редкость ── */
        $rarities = [];
        if ($show_rarity) {
            $r_terms = get_terms(['taxonomy'=>'pa_rarity','hide_empty'=>true]);
            if (!is_wp_error($r_terms)) $rarities = $r_terms;
        }
        $rarity_colors = [
            'immortal'    => '#E4AE39',
            'ancient'     => '#EB4B4B',
            'exceedingly' => '#D32CE6',
            'legendary'   => '#8847FF',
            'rare'        => '#4B69FF',
            'uncommon'    => '#5E98D9',
            'common'      => '#B0C3D9',
        ];
        $rarity_order = ['immortal','ancient','exceedingly','legendary','rare','uncommon','common'];

        /* ── Экстерьеры ── */
        $exteriors = [];
        if ($show_ext) {
            $e_terms = get_terms(['taxonomy'=>'pa_exterior','hide_empty'=>true]);
            if (!is_wp_error($e_terms)) $exteriors = $e_terms;
            if (empty($exteriors)) {
                $exteriors = array_map(function($n) {
                    return (object)['slug'=>sanitize_title($n),'name'=>$n,'count'=>0];
                }, ['Factory New','Minimal Wear','Field-Tested','Well-Worn','Battle-Scarred']);
            }
        }

        /* ── Диапазон цен ── */
        $min_price = 0; $max_price = 2000;
        if ($show_price) {
            global $wpdb;
            $min_price = (float)$wpdb->get_var("SELECT MIN(meta_value+0) FROM {$wpdb->postmeta} WHERE meta_key='_price' AND meta_value>0");
            $max_price = (float)$wpdb->get_var("SELECT MAX(meta_value+0) FROM {$wpdb->postmeta} WHERE meta_key='_price' AND meta_value>0");
            if (!$max_price) $max_price = 2000;
        }

        usort($rarities, function($a,$b) use ($rarity_order) {
            $ia = array_search($a->slug, $rarity_order); $ib = array_search($b->slug, $rarity_order);
            if ($ia === false) $ia = 99; if ($ib === false) $ib = 99;
            return $ia - $ib;
        });

        $this->render_panel($widget_id, $cats, $rarities, $rarity_colors, $exteriors, $min_price, $max_price, $show_cats, $show_price, $show_rarity, $show_ext, false);
        $this->render_panel($widget_id, $cats, $rarities, $rarity_colors, $exteriors, $min_price, $max_price, $show_cats, $show_price, $show_rarity, $show_ext, true);

        $this->render_js($widget_id, $grid_id, $min_price, $max_price);
    }

    private function render_panel($widget_id, $cats, $rarities, $rarity_colors, $exteriors, $min_price, $max_price, $show_cats, $show_price, $show_rarity, $show_ext, $is_sheet) {

        $pfx = $is_sheet ? 'sheet' : 'panel';
        ?>

        <?php if ($is_sheet) : ?>
        <div class="filter-sheet" id="sfFilterSheet" aria-modal="true" aria-label="Filters" role="dialog">
            <div class="filter-sheet__backdrop"></div>
            <div class="filter-sheet__panel">
                <div class="filter-sheet__handle"><div class="filter-sheet__handle-bar"></div></div>
                <div class="filter-sheet__header">
                    <span class="filter-sheet__title">Filters</span>
                    <button class="filter-sheet__close" type="button" aria-label="Close filters">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
        <?php else : ?>
        <aside class="shop-filter" id="sfFilterPanel-<?php echo esc_attr($widget_id); ?>" aria-label="Filter products">
        <?php endif; ?>

            <?php if ($show_cats && !empty($cats)) : ?>
            <div class="filter-section" data-section="category">
                <?php $this->section_title('Category'); ?>
                <div class="filter-section__body filter-list">
                    <?php foreach ($cats as $cat) : ?>
                    <label class="filter-check">
                        <input type="checkbox" class="sf-filter-cat" value="<?php echo esc_attr($cat->slug); ?>">
                        <span class="filter-check__box"></span>
                        <span class="filter-check__label"><?php echo esc_html($cat->name); ?></span>
                        <span class="filter-check__count"><?php echo (int)$cat->count; ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($show_price) :
            $pid = $pfx . '-' . $widget_id;
            ?>
            <div class="filter-section" data-section="price">
                <?php $this->section_title('Price Range'); ?>
                <div class="filter-section__body price-range">
                    <div class="price-range__track-wrap">
                        <div class="price-range__track">
                            <div class="price-range__fill" id="sfPriceFill-<?php echo esc_attr($pid); ?>" style="left:0%;width:100%"></div>
                        </div>
                        <input class="price-range__input sf-price-min" type="range" id="sfPriceMin-<?php echo esc_attr($pid); ?>" min="<?php echo (int)$min_price; ?>" max="<?php echo (int)$max_price; ?>" value="<?php echo (int)$min_price; ?>" step="5">
                        <input class="price-range__input sf-price-max" type="range" id="sfPriceMax-<?php echo esc_attr($pid); ?>" min="<?php echo (int)$min_price; ?>" max="<?php echo (int)$max_price; ?>" value="<?php echo (int)$max_price; ?>" step="5">
                    </div>
                    <div class="price-range__values">
                        <div class="price-input-group">
                            <span class="price-currency">$</span>
                            <input type="number" class="price-range__input-text sf-price-input-min" id="sfPriceInputMin-<?php echo esc_attr($pid); ?>" value="<?php echo (int)$min_price; ?>" min="<?php echo (int)$min_price; ?>" max="<?php echo (int)$max_price; ?>" step="5">
                        </div>
                        <span class="price-range__sep">—</span>
                        <div class="price-input-group">
                            <span class="price-currency">$</span>
                            <input type="number" class="price-range__input-text sf-price-input-max" id="sfPriceInputMax-<?php echo esc_attr($pid); ?>" value="<?php echo (int)$max_price; ?>" min="<?php echo (int)$min_price; ?>" max="<?php echo (int)$max_price; ?>" step="5">
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($show_rarity && !empty($rarities)) : ?>
            <div class="filter-section" data-section="rarity">
                <?php $this->section_title('Rarity'); ?>
                <div class="filter-section__body filter-list">
                    <?php foreach ($rarities as $r) :
                        $color = $rarity_colors[$r->slug] ?? '#888888';
                        $label = ucfirst($r->name);
                    ?>
                    <label class="filter-check" data-rarity>
                        <input type="checkbox" class="sf-filter-rarity" value="<?php echo esc_attr($r->slug); ?>">
                        <span class="filter-check__box"></span>
                        <span class="filter-check__dot" style="background:<?php echo esc_attr($color); ?>"></span>
                        <span class="filter-check__label"><?php echo esc_html($label); ?></span>
                        <span class="filter-check__count"><?php echo (int)($r->count ?? 0); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($show_ext && !empty($exteriors)) : ?>
            <div class="filter-section" data-section="exterior">
                <?php $this->section_title('Exterior'); ?>
                <div class="filter-section__body filter-list">
                    <?php foreach ($exteriors as $ext) : ?>
                    <label class="filter-check" data-exterior>
                        <input type="checkbox" class="sf-filter-exterior" value="<?php echo esc_attr(is_object($ext) ? $ext->name : $ext); ?>">
                        <span class="filter-check__box"></span>
                        <span class="filter-check__label"><?php echo esc_html(is_object($ext) ? $ext->name : $ext); ?></span>
                        <?php if (is_object($ext) && isset($ext->count) && $ext->count > 0) : ?>
                        <span class="filter-check__count"><?php echo (int)$ext->count; ?></span>
                        <?php endif; ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($is_sheet) : ?>
            <div class="filter-sheet__footer">
                <button class="filter-sheet__apply sf-apply-filters" type="button">Show Results</button>
                <button class="filter-sheet__reset-btn sf-reset-filters" type="button">Reset</button>
            </div>
            <?php else : ?>
            <button class="filter-reset sf-reset-filters" type="button" aria-label="Reset all filters">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>
                </svg>
                Reset Filters
            </button>
            <?php endif; ?>

        <?php if ($is_sheet) : ?>
            </div>
        </div>
        <?php else : ?>
        </aside>
        <?php endif; ?>
        <?php
    }

    private function section_title($label) { ?>
        <div class="filter-section__title" tabindex="0" role="button" aria-expanded="true">
            <?php echo esc_html($label); ?>
            <svg class="filter-section__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </div>
    <?php }

    private function render_js($widget_id, $grid_id, $min_price, $max_price) { ?>
        <style>
        .price-input-group {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.05);
            border-radius: 8px;
            padding: 4px 8px;
        }
        .price-currency {
            color: #888;
            font-size: 14px;
            margin-right: 4px;
        }
        .price-range__input-text {
            width: 80px;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 14px;
            text-align: left;
            outline: none;
        }
        .price-range__input-text:focus {
            border-color: #FF5A00;
        }
        .price-range__values {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 12px;
        }
        .price-range__sep {
            color: #555;
        }
        </style>
        <script>
        (function () {
            var wid    = '<?php echo esc_js($widget_id); ?>';
            var gridId = '<?php echo $grid_id; ?>';
            var PRICE_MIN_ABS = <?php echo (int)$min_price; ?>;
            var PRICE_MAX_ABS = <?php echo (int)$max_price; ?>;

            window.SFShop = window.SFShop || {};
            window.SFShop.priceMin = PRICE_MIN_ABS;
            window.SFShop.priceMax = PRICE_MAX_ABS;

            // Collapse sections
            document.querySelectorAll('.filter-section__title').forEach(function (title) {
                title.addEventListener('click', function () {
                    var sec  = this.closest('.filter-section');
                    var body = sec.querySelector('.filter-section__body');
                    var open = sec.getAttribute('aria-expanded') !== 'false';
                    sec.setAttribute('aria-expanded', open ? 'false' : 'true');
                    sec.classList.toggle('is-collapsed', open);
                    if (body) body.style.display = open ? 'none' : '';
                    this.setAttribute('aria-expanded', open ? 'false' : 'true');
                });
            });

            // Checkboxes
            document.querySelectorAll('.sf-filter-cat, .sf-filter-rarity, .sf-filter-exterior').forEach(function (cb) {
                cb.addEventListener('change', collectAndFire);
            });

            // Price sync function
            function syncPriceSliders() {
                var allMinSliders = document.querySelectorAll('.sf-price-min');
                var allMaxSliders = document.querySelectorAll('.sf-price-max');
                var allMinInputs = document.querySelectorAll('.sf-price-input-min');
                var allMaxInputs = document.querySelectorAll('.sf-price-input-max');
                
                var curMin = PRICE_MIN_ABS;
                var curMax = PRICE_MAX_ABS;
                
                if (allMinSliders.length) curMin = parseFloat(allMinSliders[0].value);
                if (allMaxSliders.length) curMax = parseFloat(allMaxSliders[0].value);
                if (curMin > curMax) { curMin = curMax; }
                
                allMinSliders.forEach(function(el){
                    el.value = curMin;
                    var pid = el.id.replace('sfPriceMin-', '');
                    var fill = document.getElementById('sfPriceFill-' + pid);
                    if(fill) {
                        var range = PRICE_MAX_ABS - PRICE_MIN_ABS || 1;
                        var lp = ((curMin - PRICE_MIN_ABS) / range * 100).toFixed(1);
                        var wp = ((curMax - curMin) / range * 100).toFixed(1);
                        fill.style.left  = lp + '%';
                        fill.style.width = wp + '%';
                    }
                });
                
                allMaxSliders.forEach(function(el){ el.value = curMax; });
                allMinInputs.forEach(function(el){ el.value = curMin; });
                allMaxInputs.forEach(function(el){ el.value = curMax; });
                
                window.SFShop.priceMin = curMin;
                window.SFShop.priceMax = curMax;
            }
            
            // Sliders
            document.querySelectorAll('.sf-price-min, .sf-price-max').forEach(function (slider) {
                slider.addEventListener('input', function () {
                    syncPriceSliders();
                    clearTimeout(window.priceDebounce);
                    window.priceDebounce = setTimeout(collectAndFire, 250);
                });
            });
            
            // Text inputs
            document.querySelectorAll('.sf-price-input-min').forEach(function(input) {
                input.addEventListener('change', function() {
                    var val = parseFloat(this.value);
                    if (isNaN(val)) val = PRICE_MIN_ABS;
                    val = Math.min(Math.max(val, PRICE_MIN_ABS), PRICE_MAX_ABS);
                    
                    var parentSection = this.closest('.filter-section');
                    var minSlider = parentSection ? parentSection.querySelector('.sf-price-min') : null;
                    if (minSlider) minSlider.value = val;
                    
                    var maxSlider = parentSection ? parentSection.querySelector('.sf-price-max') : null;
                    if (maxSlider && val > parseFloat(maxSlider.value)) {
                        maxSlider.value = val;
                    }
                    
                    syncPriceSliders();
                    clearTimeout(window.priceDebounce);
                    window.priceDebounce = setTimeout(collectAndFire, 250);
                });
            });
            
            document.querySelectorAll('.sf-price-input-max').forEach(function(input) {
                input.addEventListener('change', function() {
                    var val = parseFloat(this.value);
                    if (isNaN(val)) val = PRICE_MAX_ABS;
                    val = Math.min(Math.max(val, PRICE_MIN_ABS), PRICE_MAX_ABS);
                    
                    var parentSection = this.closest('.filter-section');
                    var maxSlider = parentSection ? parentSection.querySelector('.sf-price-max') : null;
                    if (maxSlider) maxSlider.value = val;
                    
                    var minSlider = parentSection ? parentSection.querySelector('.sf-price-min') : null;
                    if (minSlider && val < parseFloat(minSlider.value)) {
                        minSlider.value = val;
                    }
                    
                    syncPriceSliders();
                    clearTimeout(window.priceDebounce);
                    window.priceDebounce = setTimeout(collectAndFire, 250);
                });
            });

            // Reset
            document.querySelectorAll('.sf-reset-filters').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.sf-filter-cat, .sf-filter-rarity, .sf-filter-exterior').forEach(function(cb){ cb.checked = false; });
                    document.querySelectorAll('.sf-price-min').forEach(function(el){ el.value = PRICE_MIN_ABS; });
                    document.querySelectorAll('.sf-price-max').forEach(function(el){ el.value = PRICE_MAX_ABS; });
                    document.querySelectorAll('.sf-price-input-min, .sf-price-input-max').forEach(function(el){ el.value = ''; });
                    syncPriceSliders();
                    
                    window.SFShop = window.SFShop || {};
                    window.SFShop.categories = [];
                    window.SFShop.rarities   = [];
                    window.SFShop.exteriors  = [];
                    window.SFShop.priceMin   = PRICE_MIN_ABS;
                    window.SFShop.priceMax   = PRICE_MAX_ABS;
                    window.SFShop.search     = '';
                    window.SFShop.sort       = 'popular';
                    window.SFShop.activeCategory = 'all';
                    window.SFShop.quickFilters = {};
                    window.SFShop.page       = 1;
                    
                    updateBadge(0);
                    
                    var searchInput = document.querySelector('.shop-search__input');
                    if (searchInput) { searchInput.value = ''; window.SFShop.search = ''; }
                    
                    var sortSelect = document.querySelector('.shop-sort__select');
                    if (sortSelect) { sortSelect.value = 'popular'; }
                    
                    document.querySelectorAll('.shop-chip').forEach(function(chip) { chip.classList.remove('shop-chip--active'); });
                    document.querySelectorAll('.shop-cat-tab').forEach(function(tab) {
                        tab.classList.remove('shop-cat-tab--active');
                        tab.setAttribute('aria-selected', 'false');
                    });
                    var allTab = document.querySelector('.shop-cat-tab[data-cat="all"]');
                    if (allTab) {
                        allTab.classList.add('shop-cat-tab--active');
                        allTab.setAttribute('aria-selected', 'true');
                    }
                    
                    document.dispatchEvent(new CustomEvent('sf:filter', { detail: { source: 'reset', gridId: gridId, reset: true } }));
                    
                    var sheet = document.getElementById('sfFilterSheet');
                    if (sheet) sheet.classList.remove('is-open');
                });
            });

            // Apply (mobile)
            document.querySelectorAll('.sf-apply-filters').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    collectAndFire();
                    var sheet = document.getElementById('sfFilterSheet');
                    if (sheet) sheet.classList.remove('is-open');
                });
            });

            // Backdrop close
            var sheet = document.getElementById('sfFilterSheet');
            if (sheet) {
                var backdrop = sheet.querySelector('.filter-sheet__backdrop');
                var closeBtn = sheet.querySelector('.filter-sheet__close');
                if (backdrop) backdrop.addEventListener('click', function(){ sheet.classList.remove('is-open'); });
                if (closeBtn) closeBtn.addEventListener('click', function(){ sheet.classList.remove('is-open'); });
            }

            function collectAndFire() {
                window.SFShop = window.SFShop || {};
                window.SFShop.categories = [];
                window.SFShop.rarities   = [];
                window.SFShop.exteriors  = [];

                document.querySelectorAll('.sf-filter-cat:checked').forEach(function(cb){ window.SFShop.categories.push(cb.value); });
                document.querySelectorAll('.sf-filter-rarity:checked').forEach(function(cb){ window.SFShop.rarities.push(cb.value); });
                document.querySelectorAll('.sf-filter-exterior:checked').forEach(function(cb){ window.SFShop.exteriors.push(cb.value); });

                window.SFShop.page = 1;

                var total = (window.SFShop.categories.length) + (window.SFShop.rarities.length) + (window.SFShop.exteriors.length) + (window.SFShop.priceMin > PRICE_MIN_ABS || window.SFShop.priceMax < PRICE_MAX_ABS ? 1 : 0);
                updateBadge(total);

                document.dispatchEvent(new CustomEvent('sf:filter', {
                    detail: { 
                        source: 'panel', 
                        gridId: gridId,
                        filters: {
                            categories: window.SFShop.categories,
                            rarities: window.SFShop.rarities,
                            exteriors: window.SFShop.exteriors,
                            priceMin: window.SFShop.priceMin,
                            priceMax: window.SFShop.priceMax
                        }
                    }
                }));
            }

            function updateBadge(n) {
                document.dispatchEvent(new CustomEvent('sf:badge-updated', { detail: { count: n } }));
            }
        })();
        </script>
        <?php
    }
}