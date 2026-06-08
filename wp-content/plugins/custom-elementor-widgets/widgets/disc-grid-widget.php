<?php
/**
 * Widget: Discount — Products Grid
 * AJAX-сетка скидочных товаров.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Disc_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'disc_grid_widget'; }
    public function get_title()      { return 'Discount: Products Grid'; }
    public function get_icon()       { return 'eicon-posts-grid'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('query_sec', ['label'=>'Query','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);

        $this->add_control('grid_id', [
            'label'       => 'Grid ID',
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'dfDiscGrid',
            'description' => 'Должен совпадать с Grid ID в виджете Controls',
        ]);
        $this->add_control('per_page', [
            'label'   => 'Products per page',
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 16, 'min' => 4, 'max' => 100,
        ]);
        $this->add_control('min_discount', [
            'label'       => 'Min discount % to show',
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 0, 'min' => 0, 'max' => 99,
        ]);
        $this->add_control('default_sort', [
            'label'   => 'Default sort',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'discount',
            'options' => [
                'discount'   => 'Biggest Discount',
                'popular'    => 'Popular',
                'price-asc'  => 'Price Low→High',
                'price-desc' => 'Price High→Low',
            ],
        ]);
        $this->end_controls_section();

        $this->start_controls_section('content_sec', ['label'=>'Section Header','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('section_title', [
            'label'   => 'Section Title',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'All Deals',
        ]);
        $this->add_control('show_section_header', [
            'label'        => 'Show Section Header',
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ]);
        $this->end_controls_section();

        $this->start_controls_section('style_sec', ['label'=>'Style','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_control('title_color', [
            'label'     => 'Section Title Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .disc-section__title' => 'color: {{VALUE}};' ],
        ]);
        $this->add_responsive_control('columns', [
            'label'          => 'Columns',
            'type'           => \Elementor\Controls_Manager::SELECT,
            'default'        => '4',
            'tablet_default' => '2',
            'mobile_default' => '1',
            'options'        => ['1'=>'1','2'=>'2','3'=>'3','4'=>'4'],
            'selectors'      => [ '{{WRAPPER}} .disc-grid' => 'grid-template-columns: repeat({{VALUE}},1fr);' ],
        ]);
        $this->add_responsive_control('grid_gap', [
            'label'      => 'Grid Gap',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range'      => ['px'=>['min'=>0,'max'=>48]],
            'default'    => ['size'=>16,'unit'=>'px'],
            'selectors'  => [ '{{WRAPPER}} .disc-grid' => 'gap: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s           = $this->get_settings_for_display();
        $grid_id     = sanitize_key( $s['grid_id'] ?: 'dfDiscGrid' );
        $per_page    = max(4, (int)($s['per_page'] ?? 16));
        $def_sort    = $s['default_sort']       ?? 'discount';
        $min_disc    = max(0,(int)($s['min_discount'] ?? 0));
        $show_hdr    = 'yes' === ($s['show_section_header'] ?? 'yes');
        $sec_title   = esc_html( $s['section_title'] ?? 'All Deals' );
        $widget_id   = $this->get_id();
        $nonce       = wp_create_nonce('df_disc_filter');
        $ajax_url    = admin_url('admin-ajax.php');
        ?>

        <section class="disc-section" aria-label="Discounted skins">
            <div class="container">

                <?php if ($show_hdr) : ?>
                <div class="disc-section__header">
                    <h2 class="disc-section__title"><?php echo $sec_title; ?></h2>
                </div>
                <?php endif; ?>

                <div class="disc-grid" id="<?php echo esc_attr($grid_id); ?>" 
                     data-per-page="<?php echo $per_page; ?>"
                     data-min-disc="<?php echo $min_disc; ?>"
                     data-default-sort="<?php echo esc_attr($def_sort); ?>"
                     data-ajax-url="<?php echo esc_url($ajax_url); ?>"
                     data-nonce="<?php echo esc_attr($nonce); ?>">

                    <div class="df-loader" id="dfLoader-<?php echo esc_attr($widget_id); ?>">
                        <span>Loading deals…</span>
                    </div>

                    <div class="df-empty" id="dfEmpty-<?php echo esc_attr($widget_id); ?>" style="display:none">
                        <p>No deals match your filter.</p>
                        <button type="button" class="df-reset-btn">Reset</button>
                    </div>

                </div>

                <div class="df-load-more" id="dfLoadMoreWrap-<?php echo esc_attr($widget_id); ?>" style="display:none">
                    <button class="btn btn--light" id="dfLoadMoreBtn-<?php echo esc_attr($widget_id); ?>" type="button">
                        <span class="btn__text">Load More</span>
                        <svg class="btn__icon" viewBox="0 0 24 24" fill="none">
                            <path d="M12 5v14M5 12h14" stroke="#111" stroke-width="1.5"/>
                        </svg>
                    </button>
                </div>

            </div>
        </section>

        <style>
        /* Только стили для расположения badges в строку */
        .product-card .disc-boosts {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 5;
            display: flex;
            flex-direction: row;
            gap: 8px;
            align-items: center;
        }
        .product-card .product-card__sale {
            position: relative;
            top: auto;
            left: auto;
            display: inline-flex;
        }
        .boost-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
                padding: 5px 10px;

        }
        </style>

        <script>
        (function () {
            'use strict';

            var widgetId   = '<?php echo esc_js($widget_id); ?>';
            var gridEl     = document.getElementById('<?php echo esc_js($grid_id); ?>');
            var loaderEl   = document.getElementById('dfLoader-' + widgetId);
            var emptyEl    = document.getElementById('dfEmpty-' + widgetId);
            var loadWrap   = document.getElementById('dfLoadMoreWrap-' + widgetId);
            var loadBtn    = document.getElementById('dfLoadMoreBtn-' + widgetId);
            
            var perPage    = parseInt(gridEl.dataset.perPage) || 16;
            var minDisc    = parseInt(gridEl.dataset.minDisc) || 0;
            var defSort    = gridEl.dataset.defaultSort || 'discount';
            var ajaxUrl    = gridEl.dataset.ajaxUrl;
            var nonce      = gridEl.dataset.nonce;
            
            var isLoading  = false;
            var currentPage = 1;

            window.DFDisc = window.DFDisc || {};
            window.DFDisc.activeFilter = window.DFDisc.activeFilter || 'all';
            window.DFDisc.sort = window.DFDisc.sort || defSort;

            function loadProducts(append) {
                if (isLoading) return;
                isLoading = true;

                if (!append && loaderEl) loaderEl.style.display = '';
                if (!append && emptyEl) emptyEl.style.display = 'none';
                
                if (loadBtn && loadBtn.querySelector('.btn__text')) {
                    loadBtn.querySelector('.btn__text').textContent = 'Loading…';
                }

                var fd = new FormData();
                fd.append('action', 'df_disc_filter');
                fd.append('nonce', nonce);
                fd.append('page', currentPage);
                fd.append('per_page', perPage);
                fd.append('sort', window.DFDisc.sort || defSort);
                fd.append('filter', window.DFDisc.activeFilter || 'all');
                fd.append('min_disc', minDisc);

                fetch(ajaxUrl, { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        isLoading = false;
                        if (loaderEl) loaderEl.style.display = 'none';
                        if (loadBtn && loadBtn.querySelector('.btn__text')) {
                            loadBtn.querySelector('.btn__text').textContent = 'Load More';
                        }

                        if (!data.success) {
                            console.error('df_disc_filter error:', data);
                            if (emptyEl) {
                                emptyEl.style.display = 'flex';
                                emptyEl.querySelector('p').textContent = 'Error loading deals. Check console.';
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

                        document.dispatchEvent(new CustomEvent('df:count-updated', {
                            detail: { count: resp.total_found, gridId: '<?php echo esc_js($grid_id); ?>' }
                        }));
                    })
                    .catch(function(err) {
                        isLoading = false;
                        if (loaderEl) loaderEl.style.display = 'none';
                        console.error('Fetch error:', err);
                        if (emptyEl) {
                            emptyEl.style.display = 'flex';
                            emptyEl.querySelector('p').textContent = 'Connection error. Please refresh.';
                        }
                    });
            }

            document.addEventListener('df:filter', function(e) {
                if (!e.detail) return;
                var evGridId = (e.detail.gridId || '').toLowerCase();
                var myGridId = '<?php echo esc_js(strtolower($grid_id)); ?>';
                if (evGridId !== myGridId) return;

                console.log('Disc Grid received filter:', e.detail);
                currentPage = 1;
                loadProducts(false);
            });

            if (loadBtn) {
                loadBtn.addEventListener('click', function() {
                    currentPage++;
                    loadProducts(true);
                });
            }

            document.querySelectorAll('.df-reset-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    window.DFDisc.activeFilter = 'all';
                    window.DFDisc.sort = defSort;
                    currentPage = 1;
                    
                    document.querySelectorAll('.disc-chip').forEach(function(c) {
                        if (c.dataset.filter === 'all') {
                            c.classList.add('disc-chip--active');
                            c.setAttribute('aria-selected', 'true');
                        } else {
                            c.classList.remove('disc-chip--active');
                            c.setAttribute('aria-selected', 'false');
                        }
                    });
                    
                    var sortSelect = document.getElementById('dfSort-' + widgetId);
                    if (sortSelect) sortSelect.value = defSort;
                    
                    document.dispatchEvent(new CustomEvent('df:filter', {
                        detail: { source: 'reset', gridId: '<?php echo esc_js($grid_id); ?>', filter: 'all', sort: defSort }
                    }));
                });
            });

            loadProducts(false);
        })();
        </script>

        <?php
    }
}