<?php
/**
 * Widget: Blog Page — SkinForge v9
 *
 * Outputs the full blog page content:
 *   1. Blog Hero (eyebrow, title, subtitle)
 *   2. Category Tabs (dynamic from WP post categories or manual)
 *   3. Featured Article (latest featured/sticky post or newest post)
 *   4. Articles Grid (blog-list with blog-card items)
 *
 * CSS/JS: blog.css + blog.js already loaded by artfolio theme.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Blog_Page_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'blog_page_widget'; }
    public function get_title()      { return esc_html__( 'Blog Page', 'custom-elementor-widgets' ); }
    public function get_icon()       { return 'eicon-posts-grid'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {

        /* ── HERO ── */
        $this->start_controls_section('hero', ['label' => 'Blog Hero', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('eyebrow', ['label' => 'Eyebrow Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'SkinForge Blog']);
        $this->add_control('hero_title',   ['label' => 'H1 Title',  'type' => \Elementor\Controls_Manager::TEXT,     'default' => 'CS2 Skins Blog']);
        $this->add_control('hero_sub',     ['label' => 'Subtitle',  'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Guides, trends and the best skins to buy right now.']);
        $this->end_controls_section();

        /* ── CATEGORY TABS ── */
        $this->start_controls_section('cats', ['label' => 'Category Tabs', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('cats_source', ['label' => 'Source', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'auto',
            'options' => ['auto'=>'Auto (from WP categories)','manual'=>'Manual']]);
        $repeater = new \Elementor\Repeater();
        $repeater->add_control('cat_label',['label'=>'Label','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Guides']);
        $repeater->add_control('cat_slug', ['label'=>'Slug', 'type'=>\Elementor\Controls_Manager::TEXT,'default'=>'guides']);
        $this->add_control('manual_cats', ['label' => 'Manual Tabs', 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(),
            'default' => [
                ['cat_label'=>'All',      'cat_slug'=>'all'],
                ['cat_label'=>'Guides',   'cat_slug'=>'guides'],
                ['cat_label'=>'Budget',   'cat_slug'=>'budget'],
                ['cat_label'=>'Knives',   'cat_slug'=>'knives'],
                ['cat_label'=>'Trending', 'cat_slug'=>'trending'],
            ],
            'title_field' => '{{{ cat_label }}}',
            'condition' => ['cats_source'=>'manual']
        ]);
        $this->end_controls_section();

        /* ── FEATURED ARTICLE ── */
        $this->start_controls_section('featured', ['label' => 'Featured Article', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('show_featured',     ['label' => 'Show Featured Article', 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes']);
        $this->add_control('featured_source',   ['label' => 'Source', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'sticky',
            'options' => ['sticky'=>'Sticky/Featured post','latest'=>'Latest post','manual_id'=>'Manual Post ID'],
            'condition' => ['show_featured'=>'yes']]);
        $this->add_control('featured_post_id', ['label' => 'Post ID (manual)', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 0,
            'condition' => ['show_featured'=>'yes','featured_source'=>'manual_id']]);
        $this->end_controls_section();

        /* ── ARTICLES GRID ── */
        $this->start_controls_section('grid', ['label' => 'Articles Grid', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
        $this->add_control('posts_per_page', ['label' => 'Posts Per Page', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 50]);
        $this->add_control('exclude_featured',['label' => 'Exclude Featured Post', 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes']);
        $this->add_control('grid_heading',   ['label' => 'Section Heading', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'ALL ARTICLES']);
        $this->end_controls_section();
    }

    protected function render() {
        $s         = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        /* ── Category tabs ── */
        if ('auto' === ($s['cats_source'] ?? 'auto')) {
            $wp_cats = get_categories(['hide_empty'=>true]);
            $tabs = [['cat_label'=>'All','cat_slug'=>'all']];
            foreach ($wp_cats as $c) $tabs[] = ['cat_label'=>$c->name,'cat_slug'=>$c->slug];
        } else {
            $tabs = $s['manual_cats'] ?? [];
        }

        /* ── Featured post ── */
        $featured_post = null;
        $show_featured = 'yes' === ($s['show_featured'] ?? 'yes');
        if ($show_featured) {
            $fsrc = $s['featured_source'] ?? 'sticky';
            if ($fsrc === 'manual_id' && !empty($s['featured_post_id'])) {
                $featured_post = get_post((int)$s['featured_post_id']);
            } elseif ($fsrc === 'sticky') {
                $sticky_ids = get_option('sticky_posts');
                if (!empty($sticky_ids)) {
                    $featured_post = get_post($sticky_ids[0]);
                }
            }
            if (!$featured_post) {
                $q = new \WP_Query(['post_type'=>'post','posts_per_page'=>1,'post_status'=>'publish','orderby'=>'date','order'=>'DESC']);
                if ($q->have_posts()) { $q->the_post(); $featured_post = get_post(); wp_reset_postdata(); }
            }
        }

        /* ── Articles grid ── */
        $exclude = [];
        if ($featured_post && 'yes' === ($s['exclude_featured'] ?? 'yes')) $exclude[] = $featured_post->ID;
        $grid_query = new \WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => max(1, (int)($s['posts_per_page'] ?? 6)),
            'post_status'    => 'publish',
            'post__not_in'   => $exclude,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);

        $total_articles = $grid_query->found_posts + ($featured_post ? 1 : 0);
        ?>

        <!-- ============================================================
             BLOG HERO
             ============================================================ -->
        <section class="blog-hero" aria-label="Blog">
            <div class="container">
                <div class="blog-hero__eyebrow">
                    <span class="blog-hero__eyebrow-dot" aria-hidden="true"></span>
                    <?php echo esc_html($s['eyebrow'] ?: 'Blog'); ?>
                </div>
                <h1 class="blog-hero__title"><?php echo esc_html($s['hero_title'] ?: 'CS2 Skins Blog'); ?></h1>
                <p class="blog-hero__sub"><?php echo esc_html($s['hero_sub'] ?: ''); ?></p>
            </div>
        </section>


        <!-- ============================================================
             CATEGORY TABS
             ============================================================ -->
        <div class="blog-cats" role="tablist" aria-label="Filter articles by category">
            <div class="container">
                <div class="blog-cats__inner">
                    <?php foreach ($tabs as $i => $tab) : ?>
                    <button class="blog-cats__btn<?php echo $i===0 ? ' is-active' : ''; ?>"
                            data-cat="<?php echo esc_attr($tab['cat_slug']); ?>"
                            role="tab"
                            aria-selected="<?php echo $i===0 ? 'true':'false'; ?>">
                        <?php echo esc_html($tab['cat_label']); ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>


        <!-- ============================================================
             FEATURED ARTICLE
             ============================================================ -->
        <?php if ($show_featured && $featured_post) :
            $f_id      = $featured_post->ID;
            $f_url     = get_permalink($f_id);
            $f_title   = get_the_title($f_id);
            $f_img     = get_the_post_thumbnail_url($f_id,'large') ?: '';
            $f_excerpt = get_the_excerpt($f_id);
            $f_date    = get_the_date('F Y', $f_id);
            $f_cats    = wp_get_post_categories($f_id, ['fields'=>'names']);
            $f_cat     = !empty($f_cats) ? $f_cats[0] : '';
            $f_cat_slug= !empty(wp_get_post_categories($f_id,['fields'=>'slugs'])) ? wp_get_post_categories($f_id,['fields'=>'slugs'])[0] : 'all';
            $f_words   = str_word_count(strip_tags($featured_post->post_content));
            $f_read    = max(1, round($f_words / 200)) . ' min read';
        ?>
        <section class="blog-featured" data-cat="<?php echo esc_attr($f_cat_slug); ?>" aria-label="Featured article">
            <div class="container">
                <a href="<?php echo esc_url($f_url); ?>" class="blog-featured__link" aria-label="Read: <?php echo esc_attr($f_title); ?>">

                    <div class="blog-featured__img-wrap">
                        <span class="blog-featured__badge">Featured</span>
                        <?php if ($f_img) : ?>
                        <img class="blog-featured__img" src="<?php echo esc_url($f_img); ?>"
                             alt="<?php echo esc_attr($f_title); ?>" loading="eager">
                        <?php endif; ?>
                    </div>

                    <div class="blog-featured__content">
                        <?php if ($f_cat) : ?>
                        <div class="blog-featured__cat">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7v8l9-12h-7z"/></svg>
                            <?php echo esc_html($f_cat); ?>
                        </div>
                        <?php endif; ?>

                        <h2 class="blog-featured__title"><?php echo esc_html($f_title); ?></h2>
                        <p class="blog-featured__desc"><?php echo esc_html($f_excerpt); ?></p>

                        <div class="blog-featured__meta">
                            <span><?php echo esc_html($f_date); ?></span>
                            <span class="blog-featured__meta-dot" aria-hidden="true"></span>
                            <span><?php echo esc_html($f_read); ?></span>
                        </div>

                        <div class="blog-featured__cta" aria-hidden="true">
                            Read Article
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
            </div>
        </section>
        <?php endif; ?>


        <!-- ============================================================
             ARTICLES GRID
             ============================================================ -->
        <section class="blog-list" aria-labelledby="allArticlesTitle-<?php echo esc_attr($widget_id); ?>">
            <div class="container">

                <div class="blog-list__header">
                    <h2 class="blog-list__heading" id="allArticlesTitle-<?php echo esc_attr($widget_id); ?>">
                        <?php echo esc_html($s['grid_heading'] ?: 'ALL ARTICLES'); ?>
                    </h2>
                    <span class="blog-list__count" aria-live="polite"><?php echo esc_html($total_articles); ?> articles</span>
                </div>

                <div class="blog-list__grid">
                    <?php
                    while ($grid_query->have_posts()) :
                        $grid_query->the_post();
                        $post_id    = get_the_ID();
                        $post_url   = get_permalink();
                        $post_title = get_the_title();
                        $post_img   = get_the_post_thumbnail_url($post_id,'medium_large') ?: '';
                        $post_exc   = get_the_excerpt();
                        $post_date  = get_the_date('M Y');
                        $post_cats  = wp_get_post_categories($post_id,['fields'=>'names']);
                        $post_cat   = !empty($post_cats) ? $post_cats[0] : '';
                        $post_slug  = !empty(wp_get_post_categories($post_id,['fields'=>'slugs'])) ? wp_get_post_categories($post_id,['fields'=>'slugs'])[0] : 'all';
                    ?>
                    <a href="<?php echo esc_url($post_url); ?>"
                       class="blog-card"
                       data-cat="<?php echo esc_attr($post_slug); ?>"
                       aria-label="<?php echo esc_attr($post_title); ?>">

                        <div class="blog-card__img-wrap">
                            <?php if ($post_img) : ?>
                            <img class="blog-card__img" src="<?php echo esc_url($post_img); ?>"
                                 alt="<?php echo esc_attr($post_title); ?>" loading="lazy">
                            <?php endif; ?>
                            <?php if ($post_cat) : ?>
                            <span class="blog-card__cat-badge"><?php echo esc_html($post_cat); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="blog-card__body">
                            <h3 class="blog-card__title"><?php echo esc_html($post_title); ?></h3>
                            <?php if ($post_exc) : ?>
                            <p class="blog-card__text"><?php echo esc_html($post_exc); ?></p>
                            <?php endif; ?>
                            <div class="blog-card__footer">
                                <span class="blog-card__date"><?php echo esc_html($post_date); ?></span>
                                <span class="blog-card__cta" aria-hidden="true">
                                    Read
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                    <?php endwhile; wp_reset_postdata(); ?>

                    <!-- Empty state -->
                    <p class="blog-list__empty" role="status">No articles in this category yet.</p>
                </div>

            </div>
        </section>

        <?php
    }
}
