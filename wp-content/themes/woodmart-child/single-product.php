<?php
/**
 * single.php — шаблон одиночной статьи (single post)
 * woodmart-child/single.php
 *
 * WordPress автоматически использует этот файл для всех post-типа "post".
 * Ссылки из blog-виджетов (get_permalink()) ведут именно на этот шаблон.
 */

get_header();
?>

<div class="article-page-wrap">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <?php echo do_shortcode('[sf_article_content]'); ?>

    <?php endwhile; endif; ?>

</div>

<?php
get_footer();
?>