<?php
/**
 * Blog Archive Template (home.php)
 * Loads automatically when the Blog page (ID 79) is set as the WordPress Posts Page,
 * or via template_include filter in functions.php (priority 25).
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$paged         = max( 1, (int) get_query_var( 'paged' ) );
$is_first_page = ( $paged === 1 );
$featured_post = null;

/* ── Collect sidebar data before touching the main loop ──── */
$sidebar_q = new WP_Query( [
    'posts_per_page'      => 5,
    'ignore_sticky_posts' => true,
    'no_found_rows'       => false,
] );
$sidebar_posts = [];
while ( $sidebar_q->have_posts() ) {
    $sidebar_q->the_post();
    $sw_id = get_the_ID();
    $sidebar_posts[] = [
        'id'    => $sw_id,
        'url'   => get_permalink(),
        'title' => get_the_title(),
        'date'  => get_the_date( 'M j, Y' ),
        'img'   => get_the_post_thumbnail_url( $sw_id, 'thumbnail' ),
    ];
}
wp_reset_postdata();

/* ── On page 1, first post = featured card ──────────────── */
if ( $is_first_page && have_posts() ) {
    the_post();
    $fp            = get_post();
    $featured_post = [
        'id'      => $fp->ID,
        'url'     => get_permalink( $fp->ID ),
        'title'   => get_the_title( $fp->ID ),
        'img'     => get_the_post_thumbnail_url( $fp->ID, 'large' ),
        'excerpt' => wp_trim_words( get_the_excerpt(), 22, '…' ),
        'date'    => get_the_date( 'M j, Y' ),
        'read'    => max( 1, round( str_word_count( strip_tags( $fp->post_content ) ) / 200 ) ) . ' min',
        'cats'    => get_the_category( $fp->ID ),
    ];
}

$blog_url = home_url( '/blog/' );
?>

<div class="blog-pg-wrap">

    <!-- ═══════════════════════════════════════════════════
         HERO — compact, no label above h1
    ═══════════════════════════════════════════════════════ -->
    <section class="blog-pg-hero" aria-labelledby="blogPgTitle">
        <div class="container">
            <div class="blog-pg-hero__inner">
                <h1 class="blog-pg-hero__heading" id="blogPgTitle">
                    CS2 News<br><em>&amp; Guides</em>
                </h1>
                <p class="blog-pg-hero__desc">
                    Skin market insights, trading tips and CS2 update coverage. Stay ahead of the market.
                </p>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════════
         MAIN LAYOUT — content (2/3) + sidebar (1/3)
    ═══════════════════════════════════════════════════════ -->
    <div class="container">
        <div class="blog-pg-layout">

            <!-- ── LEFT: Main content ── -->
            <main class="blog-pg-main" id="mainContent">

                <?php if ( $featured_post && $is_first_page ) :
                    $f      = $featured_post;
                    $f_cat  = ! empty( $f['cats'] ) ? $f['cats'][0] : null;
                ?>
                <!-- Featured article -->
                <article class="blog-pg-feat" aria-label="Featured post">
                    <a href="<?php echo esc_url( $f['url'] ); ?>" class="blog-pg-feat__link">

                        <div class="blog-pg-feat__img-wrap">
                            <?php if ( $f['img'] ) : ?>
                            <img class="blog-pg-feat__img"
                                 src="<?php echo esc_url( $f['img'] ); ?>"
                                 alt="<?php echo esc_attr( $f['title'] ); ?>"
                                 loading="eager">
                            <?php endif; ?>
                            <div class="blog-pg-feat__overlay" aria-hidden="true"></div>

                            <?php if ( $f_cat ) : ?>
                            <span class="blog-pg-feat__cat-badge"><?php echo esc_html( $f_cat->name ); ?></span>
                            <?php endif; ?>

                            <span class="blog-pg-feat__badge-featured">Featured</span>
                        </div>

                        <div class="blog-pg-feat__body">
                            <?php if ( $f_cat ) : ?>
                            <span class="blog-pg-feat__cat">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M13 2L4 14h7v8l9-12h-7z"/></svg>
                                <?php echo esc_html( $f_cat->name ); ?>
                            </span>
                            <?php endif; ?>

                            <h2 class="blog-pg-feat__title"><?php echo esc_html( $f['title'] ); ?></h2>

                            <?php if ( $f['excerpt'] ) : ?>
                            <p class="blog-pg-feat__desc"><?php echo esc_html( $f['excerpt'] ); ?></p>
                            <?php endif; ?>

                            <div class="blog-pg-feat__meta">
                                <span><?php echo esc_html( $f['date'] ); ?></span>
                                <span class="blog-pg-feat__meta-dot" aria-hidden="true"></span>
                                <span><?php echo esc_html( $f['read'] ); ?> read</span>
                            </div>

                            <span class="blog-pg-feat__cta">
                                Read article
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </span>
                        </div>

                    </a>
                </article>
                <?php endif; ?>

                <!-- Posts grid -->
                <?php if ( have_posts() ) : ?>
                <div class="blog-pg-grid" id="blogPgGrid">
                    <?php while ( have_posts() ) : the_post();
                        $p_id   = get_the_ID();
                        $p_url  = get_permalink();
                        $p_cats = get_the_category();
                        $p_cat  = ! empty( $p_cats ) ? $p_cats[0] : null;
                        $p_img  = get_the_post_thumbnail_url( $p_id, 'medium_large' );
                        $p_exc  = get_the_excerpt();
                        $p_date = get_the_date( 'M j, Y' );
                    ?>
                    <a href="<?php echo esc_url( $p_url ); ?>"
                       class="blog-card"
                       aria-label="<?php echo esc_attr( get_the_title() ); ?>">

                        <div class="blog-card__img-wrap">
                            <?php if ( $p_img ) : ?>
                            <img class="blog-card__img"
                                 src="<?php echo esc_url( $p_img ); ?>"
                                 alt="<?php echo esc_attr( get_the_title() ); ?>"
                                 loading="lazy">
                            <?php endif; ?>
                            <?php if ( $p_cat ) : ?>
                            <span class="blog-card__cat-badge"><?php echo esc_html( $p_cat->name ); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="blog-card__body">
                            <h3 class="blog-card__title"><?php echo esc_html( get_the_title() ); ?></h3>
                            <?php if ( $p_exc ) : ?>
                            <p class="blog-card__text"><?php echo esc_html( wp_trim_words( $p_exc, 18, '…' ) ); ?></p>
                            <?php endif; ?>
                            <div class="blog-card__footer">
                                <span class="blog-card__date"><?php echo esc_html( $p_date ); ?></span>
                                <span class="blog-card__cta" aria-hidden="true">
                                    Read
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </div>

                    </a>
                    <?php endwhile; ?>
                </div>

                <?php else : ?>
                <div class="blog-pg-empty" role="status">
                    <h3>No articles yet</h3>
                    <p>Check back soon — new posts are coming.</p>
                </div>
                <?php endif; ?>

                <!-- Pagination -->
                <?php
                global $wp_query;
                $total_pages = (int) $wp_query->max_num_pages;
                if ( $total_pages > 1 ) :
                    $pag_links = paginate_links( [
                        'total'    => $total_pages,
                        'current'  => $paged,
                        'format'   => '?paged=%#%',
                        'type'     => 'array',
                        'prev_text'=> '&larr;',
                        'next_text'=> '&rarr;',
                    ] );
                ?>
                <nav class="blog-pg-pagination" aria-label="Blog pages">
                    <ul>
                        <?php foreach ( $pag_links as $link ) : ?>
                        <li><?php echo $link; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <?php endif; ?>

            </main><!-- /.blog-pg-main -->

            <!-- ── RIGHT: Sidebar ── -->
            <aside class="blog-pg-sidebar" aria-label="Blog sidebar">
                <div class="blog-pg-sidebar-widget">

                    <div class="blog-pg-sidebar-widget__header">
                        <span class="blog-pg-sidebar-widget__line" aria-hidden="true"></span>
                        <h3 class="blog-pg-sidebar-widget__title">Recent Posts</h3>
                    </div>

                    <?php if ( ! empty( $sidebar_posts ) ) : ?>
                    <ul class="blog-pg-sidebar-list">
                        <?php foreach ( $sidebar_posts as $sw ) : ?>
                        <li class="blog-pg-sidebar-item">
                            <a href="<?php echo esc_url( $sw['url'] ); ?>"
                               class="blog-pg-sidebar-item__link">
                                <?php if ( $sw['img'] ) : ?>
                                <div class="blog-pg-sidebar-item__thumb">
                                    <img src="<?php echo esc_url( $sw['img'] ); ?>"
                                         alt="<?php echo esc_attr( $sw['title'] ); ?>"
                                         loading="lazy">
                                </div>
                                <?php endif; ?>
                                <div class="blog-pg-sidebar-item__text">
                                    <span class="blog-pg-sidebar-item__date"><?php echo esc_html( $sw['date'] ); ?></span>
                                    <span class="blog-pg-sidebar-item__title"><?php echo esc_html( $sw['title'] ); ?></span>
                                </div>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( $blog_url ); ?>"
                       class="blog-pg-sidebar-widget__all">
                        View all posts
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>

                </div>
            </aside><!-- /.blog-pg-sidebar -->

        </div><!-- /.blog-pg-layout -->
    </div><!-- /.container -->

</div><!-- /.blog-pg-wrap -->

<?php get_footer(); ?>
