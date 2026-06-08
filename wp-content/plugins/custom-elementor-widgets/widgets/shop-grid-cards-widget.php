<?php
/**
 * Widget: Shop Grid Cards (SkinForge style)
 * Custom category cards with manual links
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shop_Grid_Cards_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'shop_grid_cards_widget';
    }

    public function get_title() {
        return esc_html__( 'SkinForge Category Cards', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return [ 'general', 'woocommerce-elements' ];
    }

    protected function register_controls() {
        // ========== CARDS REPEATER ==========
        $this->start_controls_section(
            'cards_section',
            [
                'label' => esc_html__( 'Category Cards', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'card_title',
            [
                'label'   => esc_html__( 'Category Name', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Knives',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'card_link',
            [
                'label'   => esc_html__( 'Link URL', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#' ],
                'description' => esc_html__( 'Куда будет вести карточка', 'custom-elementor-widgets' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'card_image',
            [
                'label'   => esc_html__( 'Category Image', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [ 'url' => '' ],
                'description' => esc_html__( 'Изображение для карточки', 'custom-elementor-widgets' ),
            ]
        );

        $repeater->add_control(
            'card_color',
            [
                'label'   => esc_html__( 'Card Color', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'yellow',
                'options' => [
                    'yellow'     => esc_html__( 'Yellow', 'custom-elementor-widgets' ),
                    'pale'       => esc_html__( 'Pale', 'custom-elementor-widgets' ),
                    'dark-green' => esc_html__( 'Dark Green', 'custom-elementor-widgets' ),
                    'light-green'=> esc_html__( 'Light Green', 'custom-elementor-widgets' ),
                ],
            ]
        );

        $repeater->add_control(
            'card_price',
            [
                'label'   => esc_html__( 'Starting Price', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 79,
                'description' => esc_html__( 'Минимальная цена (от $XX)', 'custom-elementor-widgets' ),
            ]
        );

        $repeater->add_control(
            'card_items_count',
            [
                'label'   => esc_html__( 'Items Count', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 120,
                'description' => esc_html__( 'Количество товаров (показывается на карточке)', 'custom-elementor-widgets' ),
            ]
        );

        $this->add_control(
            'cards_list',
            [
                'label'       => esc_html__( 'Category Cards', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'card_title' => 'Knives',
                        'card_price' => 79,
                        'card_items_count' => 211,
                        'card_color' => 'yellow',
                    ],
                    [
                        'card_title' => 'Gloves',
                        'card_price' => 45,
                        'card_items_count' => 96,
                        'card_color' => 'pale',
                    ],
                    [
                        'card_title' => 'Sniper rifles',
                        'card_price' => 120,
                        'card_items_count' => 178,
                        'card_color' => 'dark-green',
                    ],
                    [
                        'card_title' => 'Rifles',
                        'card_price' => 60,
                        'card_items_count' => 612,
                        'card_color' => 'light-green',
                    ],
                ],
                'title_field' => '{{{ card_title }}}',
            ]
        );

        $this->end_controls_section();

        // ========== GRID SETTINGS ==========
        $this->start_controls_section(
            'grid_settings',
            [
                'label' => esc_html__( 'Grid Settings', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'          => esc_html__( 'Columns', 'custom-elementor-widgets' ),
                'type'           => \Elementor\Controls_Manager::SELECT,
                'default'        => '4',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options'        => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
                'selectors' => [
                    '{{WRAPPER}} .categories__grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_control(
            'enable_ticker',
            [
                'label'        => esc_html__( 'Show Live Drops Ticker', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'enable_animation',
            [
                'label'        => esc_html__( 'Enable Fade Up Animation', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->end_controls_section();

        // ========== CARD STYLE ==========
        $this->start_controls_section( 'card_style', [ 
            'label' => esc_html__( 'Card', 'custom-elementor-widgets' ), 
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE 
        ] );
        
        $this->add_responsive_control(
            'card_min_height',
            [
                'label'     => esc_html__( 'Min Height (px)', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [ 'unit' => 'px', 'size' => 424 ],
                'selectors' => [ '{{WRAPPER}} .category-card' => 'min-height: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_category_card_bg_class( $color_variant ) {
        switch ( $color_variant ) {
            case 'yellow': return 'category-card--yellow';
            case 'pale': return 'category-card--pale';
            case 'dark-green': return 'category-card--dark-green';
            case 'light-green': return 'category-card--light-green';
            default: return 'category-card--yellow';
        }
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $enable_animation = 'yes' === $settings['enable_animation'];
        $enable_ticker = 'yes' === $settings['enable_ticker'];
        $cards = $settings['cards_list'];
        
        $shop_page_url = wc_get_page_permalink( 'shop' );
        ?>
        
        <div class="categories" id="shop">
            <div class="categories__header container">
                <h2 class="categories__title">Popular Categories</h2>
                <a href="<?php echo esc_url( $shop_page_url ); ?>" class="categories__view-all">View All</a>
            </div>

            <div class="categories__grid" role="list">
                <?php
                $index = 0;
                foreach ( $cards as $card ) :
                    $color_variant = $card['card_color'];
                    $card_class = $this->get_category_card_bg_class( $color_variant );
                    $name_class = ( $color_variant === 'dark-green' ) ? 'category-card__name--light' : '';
                    $price_class = ( $color_variant === 'dark-green' ) ? 'category-card__price--light' : '';
                    $desc_class = ( $color_variant === 'dark-green' ) ? 'category-card__desc--light' : '';
                    
                    $card_title = ! empty( $card['card_title'] ) ? $card['card_title'] : 'Category';
                    $card_link = ! empty( $card['card_link']['url'] ) ? $card['card_link']['url'] : '#';
                    $card_target = ! empty( $card['card_link']['is_external'] ) ? '_blank' : '_self';
                    $card_image = ! empty( $card['card_image']['url'] ) ? $card['card_image']['url'] : '';
                    
                    $card_price = ! empty( $card['card_price'] ) ? $card['card_price'] : 0;
                    $card_items = ! empty( $card['card_items_count'] ) ? $card['card_items_count'] : 0;
                    
                    $anim_class = $enable_animation ? 'reveal' : '';
                    $index++;
                ?>
                    <a href="<?php echo esc_url( $card_link ); ?>" class="category-card-link" target="<?php echo esc_attr( $card_target ); ?>">
                        <article class="category-card <?php echo esc_attr( $card_class ); ?> <?php echo esc_attr( $anim_class ); ?>" role="listitem">
                            <div class="category-card__noise" aria-hidden="true"></div>
                            <svg class="category-card__corner" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M63.6548 64H64V0H0V0.345166L63.6548 64Z" fill="#111111" />
                            </svg>
                            <h3 class="category-card__name <?php echo esc_attr( $name_class ); ?>"><?php echo esc_html( $card_title ); ?></h3>
                            
                            <?php if ( $card_image ) : ?>
                                <img class="category-card__character" src="<?php echo esc_url( $card_image ); ?>" alt="<?php echo esc_attr( $card_title ); ?> skin character artwork" loading="lazy">
                            <?php endif; ?>
                            
                            <div class="category-card__footer">
                                <div class="category-card__info">
                                    <p class="category-card__price <?php echo esc_attr( $price_class ); ?>">from $<?php echo esc_html( number_format( $card_price, 0 ) ); ?></p>
                                    <p class="category-card__desc <?php echo esc_attr( $desc_class ); ?>"><?php echo esc_html( $card_items ); ?> skins available</p>
                                </div>
                                <div class="btn btn--light btn--icon" aria-label="Browse <?php echo esc_attr( $card_title ); ?>">
                                    <svg class="btn__arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M9 18l6-6-6-6" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                        </article>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ( $enable_ticker ) : ?>
            <!-- LIVE DROPS TICKER -->
            <div class="skin-ticker skin-ticker--inline" id="skinTicker" aria-hidden="true" role="presentation">
                <div class="skin-ticker__label">
                    <span class="skin-ticker__dot"></span>
                    <span class="skin-ticker__live">Live</span>
                </div>
                <div class="skin-ticker__viewport">
                    <div class="skin-ticker__track" id="skinTickerTrack">
                        <!-- Можно добавить динамические товары для тикера -->
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <style>
        .category-card-link {
            text-decoration: none;
            display: block;
            height: 100%;
            transition: transform 0.3s ease;
        }
        .category-card-link:hover {
            transform: translateY(-6px);
        }
        .category-card-link:hover .category-card {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        </style>

        <?php if ( $enable_animation ) : ?>
            <style>
                .reveal {
                    opacity: 0;
                    transform: translateY(32px);
                    transition: opacity 0.75s ease, transform 0.75s ease;
                }
                .reveal.is-visible {
                    opacity: 1;
                    transform: translateY(0);
                }
            </style>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var revealEls = document.querySelectorAll('.reveal');
                    if (revealEls.length) {
                        var io = new IntersectionObserver(function(entries) {
                            entries.forEach(function(entry) {
                                if (entry.isIntersecting) {
                                    entry.target.classList.add('is-visible');
                                    io.unobserve(entry.target);
                                }
                            });
                        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                        revealEls.forEach(function(el) { io.observe(el); });
                    }
                });
            </script>
        <?php endif;
    }

    protected function content_template() {
        ?>
        <div class="categories">
            <div class="categories__header container">
                <h2 class="categories__title">Popular Categories</h2>
                <a href="#" class="categories__view-all">View All</a>
            </div>
            <div class="categories__grid">
                <div class="category-card category-card--yellow" style="padding: 40px; text-align: center; background: #bef970;">
                    <p><?php esc_html_e( 'Add categories in the widget settings', 'custom-elementor-widgets' ); ?></p>
                </div>
            </div>
        </div>
        <?php
    }
}