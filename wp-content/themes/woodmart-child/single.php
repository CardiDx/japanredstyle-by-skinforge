<?php
/**
 * Single Post Template — Cyberskins design
 * Layout: breadcrumb + title → cover image + content | sidebar (recent in category)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

if ( ! have_posts() ) { get_footer(); return; }
the_post();

$post_id   = get_the_ID();
$title     = get_the_title();
$date      = get_the_date( 'd M Y' );
$thumb_url = get_the_post_thumbnail_url( $post_id, 'full' );
$cats      = get_the_category();
$cat       = ! empty( $cats ) ? $cats[0] : null;
$tags      = get_the_tags();

// Recent posts in same category (including current so we can mark is-active)
$sidebar_args = [
    'posts_per_page' => 6,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'post_status'    => 'publish',
];
if ( $cat ) {
    $sidebar_args['category__in'] = [ $cat->term_id ];
}
$sidebar_posts = get_posts( $sidebar_args );
?>

<div class="art-page">

    <!-- ═══ HERO: breadcrumb + title + meta ═══ -->
    <section class="art-hero">
        <div class="container">

            <nav class="art-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url() ); ?>" class="art-breadcrumb__link">Cyberskins</a>
                <span class="art-breadcrumb__sep">•</span>
                <?php if ( $cat ) : ?>
                    <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="art-breadcrumb__link">
                        <?php echo esc_html( $cat->name ); ?>
                    </a>
                    <span class="art-breadcrumb__sep">•</span>
                <?php endif; ?>
                <span class="art-breadcrumb__current"><?php echo esc_html( wp_trim_words( $title, 9, '…' ) ); ?></span>
            </nav>

            <h1 class="art-h1"><?php echo esc_html( $title ); ?></h1>

            <div class="art-meta">
                <?php if ( $cat ) : ?>
                    <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="art-meta__cat">
                        <?php echo esc_html( $cat->name ); ?>
                    </a>
                    <span class="art-meta__sep"></span>
                <?php endif; ?>
                <span class="art-meta__date"><?php echo esc_html( $date ); ?></span>
            </div>

        </div>
    </section>

    <!-- ═══ BODY: content + sidebar ═══ -->
    <div class="container">
        <div class="art-layout">

            <!-- LEFT: article content -->
            <main class="art-main">

                <?php if ( $thumb_url ) : ?>
                    <div class="art-cover">
                        <img class="art-cover__img"
                             src="<?php echo esc_url( $thumb_url ); ?>"
                             alt="<?php echo esc_attr( $title ); ?>">
                    </div>
                <?php endif; ?>

                <div class="art-content">
                    <?php echo apply_filters( 'the_content', get_the_content() ); ?>
                </div>

                <?php if ( $tags ) : ?>
                    <div class="art-tags">
                        <?php foreach ( $tags as $tag ) : ?>
                            <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="art-tag">
                                <?php echo esc_html( $tag->name ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </main>

            <!-- RIGHT: sidebar -->
            <aside class="art-sidebar" aria-label="Related articles">

                <?php if ( ! empty( $sidebar_posts ) ) : ?>
                    <div class="art-sidebar-widget">
                        <p class="art-sidebar-label">In this section</p>
                        <ul class="art-sidebar-list">
                            <?php foreach ( $sidebar_posts as $sp ) :
                                $active = ( $sp->ID === $post_id ) ? ' is-active' : '';
                            ?>
                                <li class="art-sidebar-item">
                                    <a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>"
                                       class="art-sidebar-link<?php echo esc_attr( $active ); ?>">
                                        <span class="art-sidebar-link__title"><?php echo esc_html( $sp->post_title ); ?></span>
                                        <span class="art-sidebar-link__date"><?php echo esc_html( get_the_date( 'd.m.Y', $sp ) ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

            </aside>

        </div>
    </div>

</div>

<?php wp_reset_postdata(); get_footer(); ?>
