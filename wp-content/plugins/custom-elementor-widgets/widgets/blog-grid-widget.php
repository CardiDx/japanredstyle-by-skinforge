<?php
/**
 * Widget: Blog Grid with Dynamic Category Filters with AJAX Load More
 * Displays blog posts in a grid with dynamic category filters
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Blog_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'blog_grid_widget';
    }

    public function get_title() {
        return esc_html__( 'Blog Grid', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section( 'content_section', [
            'label' => esc_html__( 'Content', 'custom-elementor-widgets' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'title', [
            'label'       => esc_html__( 'Section Title', 'custom-elementor-widgets' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'Blog',
        ] );

        $this->add_control( 'posts_per_page', [
            'label'   => esc_html__( 'Posts Per Page', 'custom-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
            'min'     => 1,
            'max'     => 50,
        ] );

        $this->end_controls_section();

        // Filters Section
        $this->start_controls_section( 'filters_section', [
            'label' => esc_html__( 'Category Filters', 'custom-elementor-widgets' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'enable_filters', [
            'label'        => esc_html__( 'Enable Category Filters', 'custom-elementor-widgets' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
        ] );

        $this->add_control( 'selected_categories', [
            'label'       => esc_html__( 'Select Categories to Show', 'custom-elementor-widgets' ),
            'type'        => \Elementor\Controls_Manager::SELECT2,
            'multiple'    => true,
            'options'     => $this->get_category_options(),
            'description' => esc_html__( 'Leave empty to show all categories', 'custom-elementor-widgets' ),
            'condition'   => [ 'enable_filters' => 'yes' ],
        ] );

        $this->end_controls_section();

        // Load More Section
        $this->start_controls_section( 'loadmore_section', [
            'label' => esc_html__( 'Load More', 'custom-elementor-widgets' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'enable_loadmore', [
            'label'        => esc_html__( 'Enable Load More', 'custom-elementor-widgets' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
        ] );

        $this->add_control( 'loadmore_text', [
            'label'       => esc_html__( 'Load More Button Text', 'custom-elementor-widgets' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'Load More',
            'condition'   => [ 'enable_loadmore' => 'yes' ],
        ] );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section( 'style_section', [
            'label' => esc_html__( 'Style', 'custom-elementor-widgets' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => esc_html__( 'Title Color', 'custom-elementor-widgets' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .blog__title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .blog__title',
        ] );

        $this->add_control( 'card_title_color', [
            'label'     => esc_html__( 'Card Title Color', 'custom-elementor-widgets' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .blog-card__title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'card_text_color', [
            'label'     => esc_html__( 'Card Text Color', 'custom-elementor-widgets' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(255, 255, 255, 0.6)',
            'selectors' => [ '{{WRAPPER}} .blog-card__text' => 'color: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'columns', [
            'label'          => esc_html__( 'Columns', 'custom-elementor-widgets' ),
            'type'           => \Elementor\Controls_Manager::SELECT,
            'default'        => '4',
            'tablet_default' => '2',
            'mobile_default' => '1',
            'options'        => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
            'selectors'      => [ '{{WRAPPER}} .blog__grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);' ],
        ] );

        $this->end_controls_section();
    }

    private function get_category_options() {
        $categories = get_categories( [ 'hide_empty' => false ] );
        $options = [];
        foreach ( $categories as $category ) {
            $options[ $category->term_id ] = $category->name . ' (' . $category->count . ')';
        }
        return $options;
    }

    private function get_filter_categories() {
        $settings = $this->get_settings_for_display();
        if ( $settings['enable_filters'] !== 'yes' ) {
            return [];
        }
        
        $args = [ 'hide_empty' => true ];
        if ( ! empty( $settings['selected_categories'] ) ) {
            $args['include'] = $settings['selected_categories'];
        }
        
        return get_categories( $args );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $title = $settings['title'] ?? 'Blog';
        $posts_per_page = intval( $settings['posts_per_page'] );
        $enable_loadmore = $settings['enable_loadmore'] === 'yes';
        $loadmore_text = $settings['loadmore_text'] ?? 'Load More';
        
        $filter_categories = $this->get_filter_categories();
        $has_filters = ! empty( $filter_categories );
        
        // Get initial posts
        $initial_query = new \WP_Query( [
            'post_type'      => 'post',
            'posts_per_page' => $posts_per_page,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );
        
        $initial_posts = [];
        if ( $initial_query->have_posts() ) {
            while ( $initial_query->have_posts() ) {
                $initial_query->the_post();
                $post_id = get_the_ID();
                $post_cats = get_the_category( $post_id );
                $cat_slugs = [];
                
                foreach ( $post_cats as $cat ) {
                    $cat_slugs[] = $cat->slug;
                }
                
                $image_url = get_the_post_thumbnail_url( $post_id, 'full' );
                if ( ! $image_url ) {
                    $image_url = get_template_directory_uri() . '/img/cover-blog.png';
                }
                
                $initial_posts[] = [
                    'id'         => $post_id,
                    'title'      => get_the_title(),
                    'excerpt'    => get_the_excerpt(),
                    'permalink'  => get_permalink(),
                    'image_url'  => $image_url,
                    'cat_slugs'  => $cat_slugs,
                ];
            }
        }
        wp_reset_postdata();
        
        // Get total posts count for load more
        $total_posts = wp_count_posts()->publish;
        $has_more = $total_posts > $posts_per_page;
        
        $widget_id = 'blog-grid-' . $this->get_id();
        $ajax_nonce = wp_create_nonce( 'load_more_posts_nonce' );
        ?>
        
        <section class="blog" id="<?php echo esc_attr( $widget_id ); ?>-section">
            <div class="blog__header container">
                <h2 class="blog__title"><?php echo esc_html( $title ); ?></h2>
                <?php if ( $has_filters ) : ?>
                    <div class="blog__filters">
                        <button class="blog__filter blog__filter--active" data-cat="all">
                            All
                        </button>
                        <?php foreach ( $filter_categories as $category ) : ?>
                            <button class="blog__filter" data-cat="<?php echo esc_attr( $category->slug ); ?>">
                                <?php echo esc_html( $category->name ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="blog__grid container" id="<?php echo esc_attr( $widget_id ); ?>">
                <?php foreach ( $initial_posts as $post ) : ?>
                    <a href="<?php echo esc_url( $post['permalink'] ); ?>" class="blog-card" data-cat="<?php echo esc_attr( implode( ' ', $post['cat_slugs'] ) ); ?>">
                        <div class="blog-card__image-wrap">
                            <img class="blog-card__image" src="<?php echo esc_url( $post['image_url'] ); ?>" alt="<?php echo esc_attr( $post['title'] ); ?>" loading="lazy">
                        </div>
                        <div class="blog-card__body">
                            <h3 class="blog-card__title"><?php echo esc_html( $post['title'] ); ?></h3>
                            <p class="blog-card__text"><?php echo esc_html( wp_trim_words( $post['excerpt'], 20, '...' ) ); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ( $enable_loadmore && $has_more ) : ?>
                <div class="blog__more container">
                    <button class="btn btn--light load-more-posts" 
                            type="button" 
                            data-current-page="1" 
                            data-per-page="<?php echo esc_attr( $posts_per_page ); ?>"
                            data-current-cat="all">
                        <span class="btn__text"><?php echo esc_html( $loadmore_text ); ?></span>
                        <svg class="btn__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            <?php endif; ?>
        </section>

        <style>
            .blog__grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 24px;
                margin-bottom: 32px;
            }
            .blog__grid .blog-card {
                transition: opacity 0.2s ease, transform 0.2s ease;
            }
            .blog__grid .blog-card.hide {
                display: none;
            }
            .blog__grid--loading {
                opacity: 0.5;
                pointer-events: none;
            }
            .blog-card {
                display: flex;
                flex-direction: column;
                background-color: rgba(255, 255, 255, 0.03);
                border-bottom: 4px solid #99ee2d;
                transition: transform .3s ease, background-color .2s ease;
                text-decoration: none;
                overflow: hidden;
            }
            .blog-card:hover {
                transform: translateY(-4px);
                background-color: rgba(255, 255, 255, 0.08);
            }
            .blog-card__image-wrap {
                aspect-ratio: 16/9;
                overflow: hidden;
            }
            .blog-card__image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .3s ease;
            }
            .blog-card:hover .blog-card__image {
                transform: scale(1.05);
            }
            .blog-card__body {
                padding: 20px;
            }
            .blog-card__title {
                font-family: 'Bebas Neue', 'Impact', 'Arial Narrow', sans-serif;
                font-size: 20px;
                line-height: 1.2;
                color: #ffffff;
                margin-bottom: 8px;
            }
            .blog-card__text {
                font-family: 'Outfit', system-ui, -apple-system, sans-serif;
                font-weight: 300;
                font-size: 14px;
                line-height: 1.5;
                color: rgba(255, 255, 255, 0.6);
                margin: 0;
            }
            .blog__more {
                display: flex;
                justify-content: center;
                margin-top: 40px;
            }
            .load-more-posts {
                cursor: pointer;
            }
            .load-more-posts:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }
            .blog__no-posts {
                text-align: center;
                color: rgba(255, 255, 255, 0.6);
                padding: 40px;
                grid-column: 1 / -1;
            }
            @media (max-width: 1024px) {
                .blog__grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
            @media (max-width: 640px) {
                .blog__grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>

        <script>
        (function() {
            var grid = document.getElementById('<?php echo esc_js( $widget_id ); ?>');
            var filters = document.querySelectorAll('#<?php echo esc_js( $widget_id ); ?>-section .blog__filter, .blog__filters .blog__filter');
            
            if (filters.length === 0) {
                filters = document.querySelectorAll('.blog__filter');
            }
            
            if (!grid) return;
            
            var currentCategory = 'all';
            var currentPage = 1;
            var perPage = <?php echo intval($posts_per_page); ?>;
            var totalLoaded = <?php echo count($initial_posts); ?>;
            var isLoading = false;
            
            function filterPosts(categorySlug) {
                currentCategory = categorySlug;
                currentPage = 1;
                totalLoaded = 0;
                
                // Hide all cards first
                var cards = grid.querySelectorAll('.blog-card');
                cards.forEach(function(card) {
                    card.remove();
                });
                
                // Load posts for this category
                loadMorePosts(true);
            }
            
            function loadMorePosts(reset = false) {
                if (isLoading) return;
                isLoading = true;
                
                var loadBtn = document.querySelector('#<?php echo esc_js( $widget_id ); ?>-section .load-more-posts');
                if (loadBtn) {
                    loadBtn.disabled = true;
                    var btnText = loadBtn.querySelector('.btn__text');
                    if (btnText) btnText.textContent = 'Loading...';
                }
                
                var pageToLoad = reset ? 1 : currentPage + 1;
                
                var formData = new URLSearchParams();
                formData.append('action', 'load_more_posts');
                formData.append('page', pageToLoad);
                formData.append('per_page', perPage);
                formData.append('category', currentCategory);
                formData.append('nonce', '<?php echo esc_js($ajax_nonce); ?>');
                
                fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData.toString()
                })
                .then(function(response) { 
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json(); 
                })
                .then(function(data) {
                    if (data.success && data.data.html) {
                        if (reset) {
                            grid.innerHTML = data.data.html;
                            totalLoaded = data.data.posts_count;
                            currentPage = 1;
                        } else {
                            grid.insertAdjacentHTML('beforeend', data.data.html);
                            totalLoaded += data.data.posts_count;
                            currentPage = pageToLoad;
                        }
                        
                        // Update load more button
                        if (loadBtn) {
                            if (!data.data.has_more) {
                                loadBtn.style.display = 'none';
                            } else {
                                loadBtn.style.display = 'inline-flex';
                                var btnText = loadBtn.querySelector('.btn__text');
                                if (btnText) btnText.textContent = '<?php echo esc_js($loadmore_text); ?>';
                            }
                        }
                    } else {
                        console.error('Load more error:', data);
                        if (loadBtn && loadBtn.style.display !== 'none') {
                            var btnText = loadBtn.querySelector('.btn__text');
                            if (btnText) btnText.textContent = '<?php echo esc_js($loadmore_text); ?>';
                        }
                    }
                    isLoading = false;
                    if (loadBtn) loadBtn.disabled = false;
                })
                .catch(function(error) {
                    console.error('Fetch error:', error);
                    isLoading = false;
                    if (loadBtn) {
                        loadBtn.disabled = false;
                        var btnText = loadBtn.querySelector('.btn__text');
                        if (btnText) btnText.textContent = '<?php echo esc_js($loadmore_text); ?>';
                    }
                });
            }
            
            // Initialize filter buttons
            filters.forEach(function(filter) {
                filter.addEventListener('click', function(e) {
                    e.preventDefault();
                    var cat = this.getAttribute('data-cat');
                    
                    filters.forEach(function(f) {
                        f.classList.remove('blog__filter--active');
                    });
                    this.classList.add('blog__filter--active');
                    
                    filterPosts(cat);
                });
            });
            
            // Load more button handler
            var loadBtn = document.querySelector('#<?php echo esc_js( $widget_id ); ?>-section .load-more-posts');
            if (loadBtn) {
                loadBtn.addEventListener('click', function() {
                    loadMorePosts(false);
                });
            }
        })();
        </script>
        
        <?php
    }
}