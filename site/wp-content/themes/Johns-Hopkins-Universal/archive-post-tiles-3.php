<?php
/**
 * Post Tiles 3 archive template.
 *
 * Template Name: List Section Three Archive Page Template
 * @package Johns Hopkins University
 */
get_header();
if ( function_exists( "jhu_uwpt_render_post_tiles_archive" ) ) {
	jhu_uwpt_render_post_tiles_archive( 3 );
}
get_footer();
