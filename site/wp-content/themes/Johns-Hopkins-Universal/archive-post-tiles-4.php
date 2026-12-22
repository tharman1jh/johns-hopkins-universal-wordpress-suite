<?php
/**
 * Post Tiles 4 archive template.
 *
 * Template Name: List Section Four Archive Page Template
 * @package Johns Hopkins University
 */
get_header();
if ( function_exists( "jhu_uwpt_render_post_tiles_archive" ) ) {
	jhu_uwpt_render_post_tiles_archive( 4 );
}
get_footer();
