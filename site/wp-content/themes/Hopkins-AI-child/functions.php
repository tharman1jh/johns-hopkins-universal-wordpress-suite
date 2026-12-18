<?php
/**
 * Johns Hopkins Universal functions and definitions
 *
 * @package Johns Hopkins Jobs child
 */

add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );

function enqueue_parent_styles() {
   wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );
	wp_enqueue_style('style', get_stylesheet_directory_uri().'/style.css');
}
//function load_js()
//{
//	wp_register_script('customjs', get_stylesheet_directory_uri().'/assets/js/script.js', '', 1, true);
//	wp_enqueue_script('customjs');
//}
//add_action('wp_enqueue_scripts', 'load_js');
/* ========== SPECIFIED BLOCKS ALLOWED IN EDITOR FOR ALL PAGES AND HOMEPAGE ==========*/
// replace parent function
function my_theme_setup () {
	remove_action( 'allowed_block_types', 'wpcc_allowed_block_types' );
	add_action( 'allowed_block_types', '__return_true' );
}
add_action( 'after_setup_theme', 'my_theme_setup' );



?>