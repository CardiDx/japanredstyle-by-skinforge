<?php
/**
 * Template Name: Elementor Product Template
 */
get_header();
echo \Elementor\Plugin::$instance->frontend->get_builder_content(369);
get_footer();
?>