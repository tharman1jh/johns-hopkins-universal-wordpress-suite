<?php
/**
 * Post Tiles 2 archive template.
 *
 * Template Name: List Section Two Archive Page Template
 * @package Johns Hopkins University
 */
get_header();
if ( function_exists( "jhu_uwpt_render_post_tiles_archive" ) ) {
	jhu_uwpt_render_post_tiles_archive( 2 );
}
get_footer();
