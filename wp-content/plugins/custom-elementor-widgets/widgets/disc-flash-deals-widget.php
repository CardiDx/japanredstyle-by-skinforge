<?php
/**
 * Widget: Discount — Flash Deals
 *
 * Секция Flash Deals с:
 *   - заголовком + субтайтлом
 *   - живым таймером обратного отсчёта (JS)
 *   - сеткой flash-card (из WooCommerce on-sale товаров)
 * CSS-классы: flash-deals / flash-card / * из discount.css
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Disc_Flash_Deals_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'disc_flash_deals_widget'; }
    public function get_title()      { return 'Discount: Flash Deals'; }
    public function get_icon()       { return 'eicon-time-line'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {

        /* ── CONTENT ── */
        $this->start_controls_section('content_sec', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);

        $this->add_control('section_title',    ['label'=>'Section Title',    'type'=>\Elementor\Controls_Manager::TEXT, 'default'=>'Flash Deals']);
        $this->add_control('section_subtitle', ['label'=>'Section Subtitle', 'type'=>\Elementor\Controls_Manager::TEXT, 'default'=>'Ending soon']);
        $this->add_control('timer_label',      ['label'=>'Timer Label',      'type'=>\Elementor\Controls_Manager::TEXT, 'default'=>'Refreshes in:']);

        $this->add_control('timer_duration', [
            'label'       => 'Timer Duration (minutes)',
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 47,
            'min'         => 1,
            'max'         => 1440,
            'description' => 'Таймер сбрасывается при перезагрузке страницы',
        ]);

        $this->add_control('cards_count', [
            'label'   => 'Number of Flash Cards',
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 4,
            'min'     => 1,
            'max'     => 8,
        ]);

        $this->add_control('buy_btn_text', ['label'=>'Buy Button Text','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Buy Now']);

        $this->add_control('product_selection', [
            'label'   => 'Product Selection',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'auto_top',
            'options' => [
                'auto_top'  => 'Auto: Biggest Discounts',
                'auto_rand' => 'Auto: Random On-Sale',
            ],
        ]);

        $this->end_controls_section();

        /* ── STYLE ── */
        $this->start_controls_section('style_sec', ['label'=>'Style','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);

        $this->add_control('section_bg', [
            'label'     => 'Section Background',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .flash-deals' => 'background: {{VALUE}};' ],
        ]);
        $this->add_control('title_color', [
            'label'     => 'Title Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .flash-deals__title' => 'color: {{VALUE}};' ],
        ]);
        $this->add_control('timer_color', [
            'label'     => 'Timer Number Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .flash-deals__timer-num' => 'color: {{VALUE}};' ],
        ]);
        $this->add_control('card_border_color', [
            'label'     => 'Card Border Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .flash-card' => 'border-color: {{VALUE}};' ],
        ]);
        $this->add_control('card_pct_color', [
            'label'     => 'Card % Badge Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .flash-card__pct' => 'color: {{VALUE}};' ],
        ]);
        $this->add_control('buy_btn_color', [
            'label'     => 'Buy Button Background',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .flash-card__buy'       => 'background: {{VALUE}};',
                '{{WRAPPER}} .flash-card__buy:hover' => 'background: {{VALUE}}cc;',
            ],
        ]);

        $this->add_responsive_control('card_columns', [
            'label'          => 'Columns',
            'type'           => \Elementor\Controls_Manager::SELECT,
            'default'        => '4',
            'tablet_default' => '2',
            'mobile_default' => '2',
            'options'        => ['1'=>'1','2'=>'2','3'=>'3','4'=>'4'],
            'selectors'      => [ '{{WRAPPER}} .flash-deals__grid' => 'grid-template-columns: repeat({{VALUE}},1fr);' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s          = $this->get_settings_for_display();
        $count      = max(1, min(8, (int)($s['cards_count'] ?? 4)));
        $duration   = max(1, (int)($s['timer_duration'] ?? 47));
        $selection  = $s['product_selection'] ?? 'auto_top';
        $buy_text   = esc_html($s['buy_btn_text'] ?? 'Buy Now');
        $widget_id  = esc_attr($this->get_id());

        /* ── Получить товары ── */
        $sale_ids = wc_get_product_ids_on_sale();
        if ( empty($sale_ids) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div style="padding:40px;text-align:center;color:#888;background:#111;border:1px dashed #333;">Flash Deals: нет скидочных товаров.</div>';
            }
            return;
        }

        $args = [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $count * 3,
            'post__in'       => $sale_ids,
        ];

        if ($selection === 'auto_rand') {
            $args['orderby'] = 'rand';
        } else {
            $args['orderby']  = 'meta_value_num';
            $args['meta_key'] = '_sale_price';
            $args['order']    = 'ASC';
        }

        $q = new \WP_Query($args);

        /* Строим cards с реальными % скидки */
        $cards = [];
        while ($q->have_posts() && count($cards) < $count) {
            $q->the_post();
            $p   = wc_get_product(get_the_ID());
            if (!$p||!$p->is_on_sale()) continue;
            $reg  = (float)$p->get_regular_price();
            $sale = (float)$p->get_sale_price();
            if ($reg <= 0) continue;
            $disc = round(100-($sale/$reg*100));
            $id   = $p->get_id();
            $cards[] = [
                'id'   => $id,
                'name' => $p->get_name(),
                'url'  => get_permalink($id),
                'img'  => get_the_post_thumbnail_url($id,'woocommerce_single') ?: '',
                'reg'  => $reg,
                'sale' => $sale,
                'disc' => $disc,
            ];
        }
        wp_reset_postdata();

        if (empty($cards)) {
            if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
                echo '<div style="padding:40px;text-align:center;color:#888;">Flash Deals: товары не найдены.</div>';
            }
            return;
        }

        $basket = get_template_directory_uri() . '/wp-content/uploads/2026/04/img/basket.svg';
        ?>

        <section class="flash-deals" id="flashDeals-<?php echo $widget_id; ?>" aria-label="Flash deals">
            <div class="container">

                <!-- Header -->
                <div class="flash-deals__header">
                    <div class="flash-deals__title-group">
                        <h2 class="flash-deals__title"><?php echo esc_html($s['section_title']); ?></h2>
                        <span class="flash-deals__subtitle"><?php echo esc_html($s['section_subtitle']); ?></span>
                    </div>

                    <!-- Countdown -->
                    <div class="flash-deals__countdown" aria-label="Time remaining">
                        <span class="flash-deals__countdown-label"><?php echo esc_html($s['timer_label']); ?></span>
                        <div class="flash-deals__timer-display"
                             id="flashTimer-<?php echo $widget_id; ?>"
                             aria-live="polite">
                            <div class="flash-deals__timer-unit">
                                <span class="flash-deals__timer-num" id="dfFlashH-<?php echo $widget_id; ?>">00</span>
                                <span class="flash-deals__timer-label">HRS</span>
                            </div>
                            <span class="flash-deals__timer-sep" aria-hidden="true">:</span>
                            <div class="flash-deals__timer-unit">
                                <span class="flash-deals__timer-num" id="dfFlashM-<?php echo $widget_id; ?>">00</span>
                                <span class="flash-deals__timer-label">MIN</span>
                            </div>
                            <span class="flash-deals__timer-sep" aria-hidden="true">:</span>
                            <div class="flash-deals__timer-unit">
                                <span class="flash-deals__timer-num" id="dfFlashS-<?php echo $widget_id; ?>">00</span>
                                <span class="flash-deals__timer-label">SEC</span>
                            </div>
                        </div>
                    </div>
                </div><!-- /.flash-deals__header -->

                <!-- Cards grid -->
                <div class="flash-deals__grid" id="flashGrid-<?php echo $widget_id; ?>">

                    <?php foreach ($cards as $card) : ?>
                    <article class="flash-card"
                             aria-label="<?php echo esc_attr($card['name']); ?> flash deal"
                             onclick="window.location='<?php echo esc_js($card['url']); ?>'">

                        <div class="flash-card__timer-badge">
                            <span class="flash-card__timer-badge-dot" aria-hidden="true"></span>
                            LIVE
                        </div>

                        <span class="flash-card__pct">-<?php echo esc_html($card['disc']); ?>%</span>

                        <div class="flash-card__img-wrap">
                            <?php if ($card['img']) : ?>
                            <img class="flash-card__img"
                                 src="<?php echo esc_url($card['img']); ?>"
                                 alt="<?php echo esc_attr($card['name']); ?>"
                                 loading="lazy">
                            <?php endif; ?>
                        </div>

                        <div class="flash-card__body">
                            <p class="flash-card__name"><?php echo esc_html($card['name']); ?></p>
                            <div class="flash-card__pricing">
                                <span class="flash-card__old"><?php echo wp_kses_post(wc_price($card['reg'])); ?></span>
                                <span class="flash-card__new"><?php echo wp_kses_post(wc_price($card['sale'])); ?></span>
                            </div>
                            <button class="flash-card__buy" type="button"
                                    onclick="event.stopPropagation();cewAddToCart(this,<?php echo (int)$card['id']; ?>)">
                                <?php echo $buy_text; ?>
                            </button>
                        </div>
                    </article>
                    <?php endforeach; ?>

                </div><!-- /.flash-deals__grid -->
            </div><!-- /.container -->
        </section>

        <!-- Countdown JS (точная копия логики из discount.js) -->
        <script>
        (function () {
            'use strict';
            var wid = '<?php echo esc_js($this->get_id()); ?>';
            var DURATION = <?php echo (int)$duration; ?> * 60; /* минуты → секунды */
            var remaining = DURATION;

            var hEl = document.getElementById('dfFlashH-' + wid);
            var mEl = document.getElementById('dfFlashM-' + wid);
            var sEl = document.getElementById('dfFlashS-' + wid);

            function pad(n) { return String(n).padStart(2,'0'); }

            function tick() {
                if (remaining <= 0) {
                    remaining = DURATION;
                    flashRefresh();
                    return;
                }
                var h = Math.floor(remaining / 3600);
                var m = Math.floor((remaining % 3600) / 60);
                var s = remaining % 60;
                if (hEl) hEl.textContent = pad(h);
                if (mEl) mEl.textContent = pad(m);
                if (sEl) sEl.textContent = pad(s);
                remaining--;
            }

            function flashRefresh() {
                var grid = document.getElementById('flashGrid-' + wid);
                if (!grid) return;
                grid.style.opacity = '0';
                setTimeout(function(){ grid.style.opacity = '1'; }, 500);
            }

            tick();
            setInterval(tick, 1000);
        })();
        </script>
        <?php
    }
}
