<?php
/**
 * Widget: Discount — Controls (sticky filter chips + sort + count)
 *
 * Фильтрует ТОЛЬКО виджет Discount Products Grid через событие df:filter.
 * Чипы: All / -10% / -20% / -30% / Under $100
 * Sort: Biggest Discount / Popular / Price Low→High / Price High→Low
 *
 * CSS-классы: disc-controls / disc-chip / disc-sort / disc-controls__count
 * из discount.css artfolio.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Disc_Controls_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'disc_controls_widget'; }
    public function get_title()      { return 'Discount: Controls (Filters + Sort)'; }
    public function get_icon()       { return 'eicon-filter'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {

        /* ── CONTENT ── */
        $this->start_controls_section( 'content_sec', [
            'label' => 'Settings',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'grid_id', [
            'label'       => 'Grid ID',
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'dfDiscGrid',
            'description' => 'Должен совпадать с Grid ID виджета Discount Products Grid',
        ]);

        $this->add_control( 'default_filter', [
            'label'   => 'Default active chip',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'all',
            'options' => [
                'all'      => 'All',
                '10'       => '-10%',
                '20'       => '-20%',
                '30'       => '-30%',
                'under100' => 'Under $100',
            ],
        ]);

        $this->add_control( 'default_sort', [
            'label'   => 'Default sort',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'discount',
            'options' => [
                'discount'   => 'Biggest Discount',
                'popular'    => 'Popular',
                'price-asc'  => 'Price: Low → High',
                'price-desc' => 'Price: High → Low',
            ],
        ]);

        /* Repeater — кастомные чипы */
        $this->add_control( 'use_custom_chips', [
            'label'        => 'Use custom chips',
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => '',
            'return_value' => 'yes',
            'description'  => 'Override default chips with your own labels',
        ]);

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'chip_label',  [ 'label' => 'Label',         'type' => \Elementor\Controls_Manager::TEXT,   'default' => 'All' ]);
        $repeater->add_control( 'chip_filter', [ 'label' => 'Filter value',  'type' => \Elementor\Controls_Manager::TEXT,   'default' => 'all',
            'description' => 'all | 10 | 20 | 30 | under100  (или любое число = минимальный %)' ]);

        $this->add_control( 'custom_chips', [
            'label'       => 'Custom Chips',
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'chip_label' => 'All',       'chip_filter' => 'all' ],
                [ 'chip_label' => '-10%',      'chip_filter' => '10' ],
                [ 'chip_label' => '-20%',      'chip_filter' => '20' ],
                [ 'chip_label' => '-30%',      'chip_filter' => '30' ],
                [ 'chip_label' => 'Under $100','chip_filter' => 'under100' ],
            ],
            'title_field' => '{{{ chip_label }}}',
            'condition'   => [ 'use_custom_chips' => 'yes' ],
        ]);

        $this->end_controls_section();

        /* ── STYLE ── */
        $this->start_controls_section( 'style_sec', [
            'label' => 'Style',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'controls_bg', [
            'label'     => 'Bar Background',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .disc-controls' => 'background: {{VALUE}};' ],
        ]);
        $this->add_control( 'chip_bg', [
            'label'     => 'Chip Background',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .disc-chip' => 'background: {{VALUE}};' ],
        ]);
        $this->add_control( 'chip_color', [
            'label'     => 'Chip Text Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .disc-chip' => 'color: {{VALUE}};' ],
        ]);
        $this->add_control( 'chip_active_bg', [
            'label'     => 'Active Chip Background',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .disc-chip--active' => 'background: {{VALUE}};' ],
        ]);
        $this->add_control( 'chip_active_color', [
            'label'     => 'Active Chip Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .disc-chip--active' => 'color: {{VALUE}};' ],
        ]);
        $this->add_control( 'count_color', [
            'label'     => 'Count Text Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .disc-controls__count' => 'color: {{VALUE}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s              = $this->get_settings_for_display();
        $grid_id        = esc_js( $s['grid_id'] ?: 'dfDiscGrid' );
        $default_filter = $s['default_filter'] ?? 'all';
        $default_sort   = $s['default_sort']   ?? 'discount';
        $use_custom     = 'yes' === ( $s['use_custom_chips'] ?? '' );
        $widget_id      = esc_attr( $this->get_id() );

        /* Список чипов */
        if ( $use_custom && ! empty( $s['custom_chips'] ) ) {
            $chips = $s['custom_chips'];
        } else {
            $chips = [
                [ 'chip_label' => 'All',        'chip_filter' => 'all' ],
                [ 'chip_label' => '-10%',        'chip_filter' => '10' ],
                [ 'chip_label' => '-20%',        'chip_filter' => '20' ],
                [ 'chip_label' => '-30%',        'chip_filter' => '30' ],
                [ 'chip_label' => 'Under $100',  'chip_filter' => 'under100' ],
            ];
        }
        ?>

        <div class="disc-controls" id="dfControls-<?php echo $widget_id; ?>">
            <div class="container disc-controls__inner">

                <!-- Filter chips -->
                <div class="disc-filters" id="dfChips-<?php echo $widget_id; ?>"
                     role="group" aria-label="Filter by discount">
                    <?php foreach ( $chips as $chip ) :
                        $f     = esc_attr( $chip['chip_filter'] );
                        $lbl   = esc_html( $chip['chip_label'] );
                        $active = $f === $default_filter ? ' disc-chip--active' : '';
                    ?>
                    <button class="disc-chip<?php echo $active; ?>"
                            data-filter="<?php echo $f; ?>"
                            type="button">
                        <?php echo $lbl; ?>
                    </button>
                    <?php endforeach; ?>
                </div>

                <!-- Sort -->
                <div class="disc-sort">
                    <span class="disc-sort__label">Sort by:</span>
                    <select class="disc-sort__select"
                            id="dfSort-<?php echo $widget_id; ?>"
                            aria-label="Sort deals">
                        <option value="discount"   <?php selected($default_sort,'discount'); ?>>Biggest Discount</option>
                        <option value="popular"    <?php selected($default_sort,'popular'); ?>>Popular</option>
                        <option value="price-asc"  <?php selected($default_sort,'price-asc'); ?>>Price: Low → High</option>
                        <option value="price-desc" <?php selected($default_sort,'price-desc'); ?>>Price: High → Low</option>
                    </select>
                </div>

                <!-- Count -->
                <span class="disc-controls__count"
                      id="dfCount-<?php echo $widget_id; ?>"
                      aria-live="polite">—</span>

            </div><!-- /.disc-controls__inner -->
        </div><!-- /.disc-controls -->

        <script>
        (function () {
            'use strict';

            var wid      = '<?php echo esc_js( $this->get_id() ); ?>';
            var gridId   = '<?php echo $grid_id; ?>';
            var chipsEl  = document.getElementById('dfChips-' + wid);
            var sortEl   = document.getElementById('dfSort-'  + wid);
            var countEl  = document.getElementById('dfCount-' + wid);

            /* Глобальное состояние фильтров discounts */
            window.DFDisc              = window.DFDisc              || {};
            window.DFDisc.activeFilter = window.DFDisc.activeFilter || '<?php echo esc_js($default_filter); ?>';
            window.DFDisc.sort         = window.DFDisc.sort         || '<?php echo esc_js($default_sort); ?>';
            window.DFDisc.page         = 1;

            /* ── Chips ─────────────────────────────────────────────── */
            if (chipsEl) {
                var allChips = chipsEl.querySelectorAll('.disc-chip[data-filter]');

                allChips.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        allChips.forEach(function (c) {
                            c.classList.remove('disc-chip--active');
                            c.setAttribute('aria-selected', 'false');
                        });
                        this.classList.add('disc-chip--active');
                        this.setAttribute('aria-selected', 'true');

                        window.DFDisc.activeFilter = this.dataset.filter;
                        window.DFDisc.page         = 1;
                        fire('chip');
                    });
                });
            }

            /* ── Sort ──────────────────────────────────────────────── */
            if (sortEl) {
                sortEl.addEventListener('change', function () {
                    window.DFDisc.sort = this.value;
                    window.DFDisc.page = 1;
                    fire('sort');
                });
            }

            /* ── Счётчик (слушаем ответ от Grid) ──────────────────── */
            document.addEventListener('df:count-updated', function (e) {
                if (!e.detail || e.detail.gridId !== gridId || !countEl) return;
                var n = parseInt(e.detail.count, 10) || 0;
                countEl.textContent = n + ' deal' + (n !== 1 ? 's' : '');
            });

            function fire(source) {
                document.dispatchEvent(new CustomEvent('df:filter', {
                    detail: { source: source, gridId: gridId }
                }));
            }

            /* Инициальный счётчик — ждём Grid */
            document.addEventListener('df:count-updated', function init(e) {
                if (e.detail && e.detail.gridId === gridId) {
                    document.removeEventListener('df:count-updated', init);
                }
            });
        })();
        </script>
        <?php
    }
}
