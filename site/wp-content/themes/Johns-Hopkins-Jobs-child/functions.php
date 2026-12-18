<?php
/**
 * Johns Hopkins Universal functions and definitions
 *
 * @package Johns Hopkins Jobs child
 */
$homepage = get_page_by_title( 'Home' );

	if ( $homepage )
	{
		update_option( 'page_on_front', $homepage->ID );
		update_option( 'show_on_front', 'page' );
	}

add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );

function enqueue_parent_styles() {
   wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );
	wp_enqueue_style('style', get_stylesheet_directory_uri().'/style.css');
}

function customize_post_admin_menu_labels() {
 global $menu;
 global $submenu;
 $menu[5][0] = 'Home Blog';
 $submenu['edit.php'][5][0] = 'Home Blog';
 $submenu['edit.php'][10][0] = 'Add Home Blog Post';
 echo '';
 }
 add_action( 'admin_menu', 'customize_post_admin_menu_labels' );
function new_excerpt_more( $more ) {
    return ' ...<a class="read-more-link" href="'. get_permalink( get_the_ID() ) . '">' . __('Read More', 'your-text-domain') . '</a>';
}
add_filter( 'excerpt_more', 'new_excerpt_more' );

function my_excerpt_length($length){
	return 42;
};

add_filter('excerpt_length', 'my_excerpt_length');

/* ========== SPECIFIED BLOCKS ALLOWED IN EDITOR FOR ALL PAGES AND HOMEPAGE ==========*/
// replace parent function
	function wpcc_allowed_block_types_child( ) {
	if ( ! is_admin() || ! isset( $_GET['post'] ) || get_option( 'page_on_front' ) !== $_GET['post'] ) {
		return array(
		'core/heading',
		'core/paragraph',
		'core/image',
		'core/file',
		'core/list',
		'core/list-item',
		'core/embed',
		'customblock/custom-button',
		'customblock/custom-short-separator',
		'customblock/custom-full-separator',
		'customblock/custom-headline-title',
		'customblock/custom-subtitle',
		'customblock/custom-feature-box',
		'customblock/custom-info-box',
		'pb/accordion-item',
		'gravityforms/form',
		'tablepress/table',

		// Formatting
		'core/html', // Custom HTML

		// Layout Elements
		'core/button',
		'core/buttons', // New in 5.4 (https://wp.me/p2AvED-kKc)
		'core/columns', // Columns, previously 'core/text-columns'
		'core/media-text', // Media and Text
		'core/separator',
		'core/spacer',
	);
	}
	return $allowed_block_types;
}


function my_theme_setup () {
	remove_action( 'allowed_block_types', 'wpcc_allowed_block_types' );
	add_action( 'allowed_block_types', 'wpcc_allowed_block_types_child' );
}
add_action( 'after_setup_theme', 'my_theme_setup' );

?>