<?php
/**
 * Widget: Shop Category Tabs — SkinForge v9
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shop_Category_Tabs_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'shop_category_tabs_widget'; }
    public function get_title()      { return 'Shop: Category Tabs'; }
    public function get_icon()       { return 'eicon-tabs'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => 'Category Tabs',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'show_all_tab', [
            'label'        => 'Show "All" tab',
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ]);
        
        $this->add_control( 'all_tab_label', [
            'label'     => '"All" tab label',
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => 'All',
            'condition' => [ 'show_all_tab' => 'yes' ],
        ]);

        $this->add_control( 'only_top_level', [
            'label'        => 'Only top-level categories',
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ]);

        $this->add_control( 'exclude_cats', [
            'label'       => 'Exclude categories (slugs, comma-separated)',
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'uncategorized, auto-draft, woo-default',
            'placeholder' => 'uncategorized, promo, featured',
        ]);

        $this->add_control( 'max_tabs', [
            'label'   => 'Max tabs (0 = all)',
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'min'     => 0,
            'max'     => 20,
        ]);

        $this->add_control( 'grid_widget_id', [
            'label'       => 'Grid container ID',
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'sfShopGrid',
            'description' => 'ID виджета Shop Grid (должен совпадать)',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s          = $this->get_settings_for_display();
        $show_all   = 'yes' === $s['show_all_tab'];
        $top_only   = 'yes' === $s['only_top_level'];
        $max        = (int) $s['max_tabs'];
        $grid_id    = esc_js( $s['grid_widget_id'] ?: 'sfShopGrid' );

        $default_exclude = [ 'uncategorized', 'auto-draft', 'woo-default', 'featured' ];
        $user_exclude = array_filter( array_map( 'trim', explode( ',', $s['exclude_cats'] ?? '' ) ) );
        $exclude_slugs = array_merge( $default_exclude, $user_exclude );
        $exclude_slugs = array_unique( $exclude_slugs );

        $term_args = [
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ];
        if ( $top_only ) $term_args['parent'] = 0;

        $terms = get_terms( $term_args );

        if ( is_wp_error( $terms ) || empty( $terms ) ) {
            echo '<div class="shop-hero__tabs"><div class="container"><p>No categories found.</p></div></div>';
            return;
        }

        $tabs = [];
        foreach ( $terms as $term ) {
            if ( in_array( $term->slug, $exclude_slugs, true ) ) continue;
            if ( $term->count === 0 ) continue;
            $tabs[] = $term;
            if ( $max > 0 && count( $tabs ) >= $max ) break;
        }
        
        if ( empty( $tabs ) && ! $show_all ) return;
        ?>
        

        <div class="shop-hero__tabs" id="sfCatTabs-<?php echo esc_attr( $this->get_id() ); ?>">
            <div class="container">
                <div class="shop-cat-tabs" role="tablist" aria-label="Skin categories">
                    <?php if ( $show_all ) : ?>
                    <button class="shop-cat-tab shop-cat-tab--active"
                            data-cat="all"
                            role="tab"
                            aria-selected="true">
                        <?php echo esc_html( $s['all_tab_label'] ?: 'All' ); ?>
                    </button>
                    <?php endif; ?>

                    <?php foreach ( $tabs as $term ) : ?>
                    <button class="shop-cat-tab"
                            data-cat="<?php echo esc_attr( $term->slug ); ?>"
                            data-term-id="<?php echo esc_attr( $term->term_id ); ?>"
                            role="tab"
                            aria-selected="false">
                        <?php echo esc_html( $term->name ); ?>
                        <span class="shop-cat-tab__count"><?php echo (int) $term->count; ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <script>
        (function () {
            var tabsWrap = document.getElementById('sfCatTabs-<?php echo esc_js( $this->get_id() ); ?>');
            if (!tabsWrap) return;

            // Ждем загрузки грида
            var gridCheckInterval = setInterval(function() {
                var grid = document.getElementById('<?php echo $grid_id; ?>');
                if (grid) {
                    clearInterval(gridCheckInterval);
                    
                    // Загружаем первую категорию (All или первую)
                    setTimeout(function() {
                        var activeTab = tabsWrap.querySelector('.shop-cat-tab--active');
                        if (activeTab) {
                            var cat = activeTab.dataset.cat;
                            window.SFShop = window.SFShop || {};
                            window.SFShop.activeCategory = cat || 'all';
                            window.SFShop.page = 1;
                            
                            document.dispatchEvent(new CustomEvent('sf:filter', {
                                detail: { 
                                    source: 'category', 
                                    gridId: '<?php echo $grid_id; ?>',
                                    category: cat || 'all'
                                }
                            }));
                        }
                    }, 100);
                }
            }, 50);

            tabsWrap.querySelectorAll('.shop-cat-tab').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    tabsWrap.querySelectorAll('.shop-cat-tab').forEach(function (b) {
                        b.classList.remove('shop-cat-tab--active');
                        b.setAttribute('aria-selected', 'false');
                    });
                    this.classList.add('shop-cat-tab--active');
                    this.setAttribute('aria-selected', 'true');

                    window.SFShop = window.SFShop || {};
                    window.SFShop.activeCategory = this.dataset.cat;
                    window.SFShop.page = 1;

                    document.dispatchEvent(new CustomEvent('sf:filter', {
                        detail: { 
                            source: 'category', 
                            gridId: '<?php echo $grid_id; ?>',
                            category: this.dataset.cat
                        }
                    }));
                });
            });
        })();
        </script>
        <?php
    }
}