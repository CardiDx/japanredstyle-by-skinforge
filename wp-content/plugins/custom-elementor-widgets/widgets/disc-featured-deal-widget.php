<?php
/**
 * Widget: Discount — Featured Deal
 * Секция с одним выделенным товаром.
 * Источник: авто (товар с наибольшей скидкой из WooCommerce)
 *           или ручной (ID товара).
 * CSS-классы: featured-deal / featured-deal__* из discount.css
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Disc_Featured_Deal_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'disc_featured_deal_widget'; }
    public function get_title()      { return 'Discount: Featured Deal'; }
    public function get_icon()       { return 'eicon-price-table'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    // ─── helpers ────────────────────────────────────────────────────────────
    private function get_all_products_list() {
        $q = new \WP_Query([
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 200,
            'orderby'        => 'title',
            'order'          => 'ASC',
        ]);
        $opts = ['' => '— select —'];
        while ( $q->have_posts() ) { $q->the_post(); $opts[ get_the_ID() ] = get_the_title(); }
        wp_reset_postdata();
        return $opts;
    }

    // ─── Controls ────────────────────────────────────────────────────────────
    protected function register_controls() {

        /* ── PRODUCT ── */
        $this->start_controls_section( 'product_sec', [
            'label' => 'Product',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);
        $this->add_control( 'product_source', [
            'label'   => 'Product Source',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'auto',
            'options' => [ 'auto' => 'Auto (Biggest Discount)', 'manual' => 'Manual (by ID)' ],
        ]);
        $this->add_control( 'manual_product_id', [
            'label'       => 'Product ID',
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 0,
            'description' => 'Enter WooCommerce product ID',
            'condition'   => [ 'product_source' => 'manual' ],
        ]);
        $this->end_controls_section();

        /* ── CONTENT ── */
        $this->start_controls_section( 'content_sec', [
            'label' => 'Content',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);
        $this->add_control( 'label_text',    [ 'label' => 'Label text',         'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Deal of the Day' ]);
        $this->add_control( 'buy_btn_text',  [ 'label' => 'Buy button text',    'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Buy Now' ]);
        $this->add_control( 'wish_btn_text', [ 'label' => 'Wishlist button text','type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Add to Wishlist' ]);
        $this->add_control( 'show_detail_pills', [ 'label' => 'Show detail pills (Exterior/Rarity)', 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->end_controls_section();

        /* ── STYLE ── */
        $this->start_controls_section( 'style_sec', [
            'label' => 'Style',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $this->add_control( 'section_bg', [
            'label'     => 'Section Background',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .featured-deal' => 'background: {{VALUE}};' ],
        ]);
        $this->add_control( 'accent_color', [
            'label'     => 'Accent / Glow Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .featured-deal__img-glow' => 'background: radial-gradient(ellipse at center, {{VALUE}}33 0%, transparent 65%);',
                '{{WRAPPER}} .featured-deal__new'      => 'color: {{VALUE}};',
                '{{WRAPPER}} .featured-deal__pct-badge'=> 'color: {{VALUE}}; border-color: {{VALUE}}55; background: {{VALUE}}1a;',
            ],
        ]);
        $this->add_control( 'name_color', [
            'label'     => 'Product Name Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [ '{{WRAPPER}} .featured-deal__name' => 'color: {{VALUE}};' ],
        ]);
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'name_typography',
            'label'    => 'Product Name Typography',
            'selector' => '{{WRAPPER}} .featured-deal__name',
        ]);
        $this->end_controls_section();
    }

    // ─── Render ──────────────────────────────────────────────────────────────
    protected function render() {
        $s          = $this->get_settings_for_display();
        $source     = $s['product_source'] ?? 'auto';
        $label      = esc_html( $s['label_text']    ?? 'Deal of the Day' );
        $buy_text   = esc_html( $s['buy_btn_text']  ?? 'Buy Now' );
        $wish_text  = esc_html( $s['wish_btn_text'] ?? 'Add to Wishlist' );
        $show_pills = 'yes' === ( $s['show_detail_pills'] ?? 'yes' );

        /* ── Найти продукт ── */
        $product = null;

        if ( $source === 'manual' && ! empty( $s['manual_product_id'] ) ) {
            $product = wc_get_product( (int) $s['manual_product_id'] );
        }

        if ( ! $product ) {
            /* Авто: ищем товар с наибольшей скидкой */
            $sale_ids = wc_get_product_ids_on_sale();
            if ( ! empty( $sale_ids ) ) {
                $q = new \WP_Query([
                    'post_type'      => 'product',
                    'post_status'    => 'publish',
                    'posts_per_page' => 50,
                    'post__in'       => $sale_ids,
                    'orderby'        => 'meta_value_num',
                    'meta_key'       => '_sale_price',
                    'order'          => 'ASC',
                ]);
                $best_disc = -1;
                while ( $q->have_posts() ) {
                    $q->the_post();
                    $p   = wc_get_product( get_the_ID() );
                    if ( ! $p || ! $p->is_on_sale() ) continue;
                    $reg = (float) $p->get_regular_price();
                    $sal = (float) $p->get_sale_price();
                    if ( $reg <= 0 ) continue;
                    $d = round( 100 - ( $sal / $reg * 100 ) );
                    if ( $d > $best_disc ) { $best_disc = $d; $product = $p; }
                }
                wp_reset_postdata();
            }
        }

        if ( ! $product ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div style="padding:40px;text-align:center;color:#888;background:#111;border:1px dashed #333;">Featured Deal: нет товаров со скидкой. Добавьте товары WooCommerce или выберите вручную.</div>';
            }
            return;
        }

        /* ── Данные товара ── */
        $id       = $product->get_id();
        $name     = $product->get_name();
        $url      = get_permalink( $id );
        $img      = get_the_post_thumbnail_url( $id, 'woocommerce_single' ) ?: '';
        $reg      = (float) $product->get_regular_price();
        $sale     = (float) $product->get_sale_price();
        $discount = $reg > 0 ? round( 100 - ( $sale / $reg * 100 ) ) : 0;

        /* Exterior + Rarity для pills */
        $exterior = '';
        $rarity   = '';
        if ( $show_pills ) {
            $e_terms = get_the_terms( $id, 'pa_exterior' );
            if ( ! empty($e_terms) && ! is_wp_error($e_terms) ) $exterior = $e_terms[0]->name;
            $r_terms = get_the_terms( $id, 'pa_rarity' );
            if ( ! empty($r_terms) && ! is_wp_error($r_terms) ) $rarity = ucfirst( $r_terms[0]->name );
        }

        $basket_img = get_template_directory_uri() . '/wp-content/uploads/2026/04/img/basket.svg';
        ?>

        <section class="featured-deal" id="featured" aria-label="Featured deal">
            <div class="container featured-deal__inner">

                <!-- LEFT -->
                <div class="featured-deal__left">

                    <div class="featured-deal__label">
                        <span class="featured-deal__label-bar" aria-hidden="true"></span>
                        <span class="featured-deal__label-dot" aria-hidden="true"></span>
                        <?php echo $label; ?>
                    </div>

                    <h2 class="featured-deal__name"><?php echo esc_html($name); ?></h2>

                    <?php if ( $show_pills && ( $exterior || $rarity ) ) : ?>
                    <div class="featured-deal__details">
                        <?php if ($exterior) : ?>
                        <span class="featured-deal__detail-pill"><?php echo esc_html($exterior); ?></span>
                        <?php endif; ?>
                        <?php if ($rarity) : ?>
                        <span class="featured-deal__detail-pill"><?php echo esc_html($rarity); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="featured-deal__price-block">
                        <div class="featured-deal__price-row">
                            <span class="featured-deal__new"><?php echo wc_price($sale); ?></span>
                            <?php if ($discount > 0) : ?>
                            <span class="featured-deal__pct-badge">-<?php echo $discount; ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($reg > $sale) : ?>
                        <span class="featured-deal__old"><?php echo wc_price($reg); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="featured-deal__cta">
                        <a href="<?php echo esc_url($url); ?>" class="btn btn--green featured-deal__buy">
                            <?php echo $buy_text; ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <button class="featured-deal__wish" type="button"
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                            <?php echo $wish_text; ?>
                        </button>
                    </div>

                </div><!-- /.featured-deal__left -->

                <!-- RIGHT (image) -->
                <div class="featured-deal__right">
                    <div class="featured-deal__img-glow" aria-hidden="true"></div>
                    <?php if ($img) : ?>
                    <img class="featured-deal__img"
                         src="<?php echo esc_url($img); ?>"
                         alt="<?php echo esc_attr($name); ?>">
                    <?php endif; ?>
                </div>

            </div><!-- /.featured-deal__inner -->
        </section>
        <?php
    }
}
