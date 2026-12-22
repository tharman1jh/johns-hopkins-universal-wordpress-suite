<?php
/**
 * Custom post types for the Johns Hopkins Universal theme suite.
 *
 * Every JHU theme queries these post types from its front page, index and
 * archive templates (post-tiles-1..4, feature-tiles, team, event-calendar).
 * They were previously expected from setup code that is not present in this
 * checkout, so they are registered here for all child themes of this parent.
 *
 * @package Johns Hopkins Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jhu_uwpt_register_custom_post_types' ) ) {
	/**
	 * Register the theme's custom post types on init.
	 */
	function jhu_uwpt_register_custom_post_types() {
		$types = array(
			'post-tiles-1'   => array( 'Post Tiles 1', 'Post Tile', 'dashicons-grid-view' ),
			'post-tiles-2'   => array( 'Post Tiles 2', 'Post Tile', 'dashicons-grid-view' ),
			'post-tiles-3'   => array( 'Post Tiles 3', 'Post Tile', 'dashicons-grid-view' ),
			'post-tiles-4'   => array( 'Post Tiles 4', 'Post Tile', 'dashicons-grid-view' ),
			'feature-tiles'  => array( 'Feature Tiles', 'Feature Tile', 'dashicons-images-alt2' ),
			'team'           => array( 'Team', 'Team Member', 'dashicons-groups' ),
			'event-calendar' => array( 'Event Calendar', 'Event', 'dashicons-calendar-alt' ),
		);

		foreach ( $types as $slug => $labels ) {
			list( $name, $singular, $icon ) = $labels;

			register_post_type(
				$slug,
				array(
					'labels' => array(
						'name'               => $name,
						'singular_name'      => $singular,
						'menu_name'          => $name,
						'all_items'          => 'All ' . $name,
						'add_new'            => 'Add New',
						'add_new_item'       => 'Add New ' . $singular,
						'edit_item'          => 'Edit ' . $singular,
						'new_item'           => 'New ' . $singular,
						'view_item'          => 'View ' . $singular,
						'search_items'       => 'Search ' . $name,
						'not_found'          => 'No ' . strtolower( $name ) . ' found',
						'not_found_in_trash' => 'No ' . strtolower( $name ) . ' found in Trash',
					),
					'public'              => true,
					'show_ui'             => true,
					'show_in_menu'        => true,
					'menu_position'       => 20,
					'menu_icon'           => $icon,
					'hierarchical'        => false,
					'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'custom-fields', 'revisions' ),
					'has_archive'         => true,
					'rewrite'             => array(
						'slug'       => $slug,
						'with_front' => false,
					),
					'query_var'           => true,
					'publicly_queryable'  => true,
					'exclude_from_search' => false,
				)
			);
		}
	}
}
add_action( 'init', 'jhu_uwpt_register_custom_post_types', 5 );
