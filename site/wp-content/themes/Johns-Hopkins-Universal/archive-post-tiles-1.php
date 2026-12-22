<?php
/**
 * Post Tiles 1 archive template.
 *
 * Template Name: List Section One Archive Page Template
 * @package Johns Hopkins University
 */
get_header();
if ( function_exists( "jhu_uwpt_render_post_tiles_archive" ) ) {
	jhu_uwpt_render_post_tiles_archive( 1 );
}
get_footer();
