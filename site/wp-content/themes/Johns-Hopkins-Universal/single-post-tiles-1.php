<?php
/**
 * Single Post Tiles 1 template.
 *
 * @package Johns Hopkins University
 * Template Post Type: post
 */
get_header();
if ( function_exists( 'jhu_uwpt_render_post_tile_single' ) ) {
	jhu_uwpt_render_post_tile_single();
} else {
	if ( have_posts() ) { while ( have_posts() ) { the_post(); the_content(); } }
}
get_footer();
