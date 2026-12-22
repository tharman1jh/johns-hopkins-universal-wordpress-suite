<?php
/**
 * Editor (Gutenberg) setup.
 *
 * @package Johns Hopkins Universal
 */

/**
 * Load front-end styles in the block editor so block previews match the front end.
 */
function jhu_setup_editor_styles() {
	add_theme_support( 'editor-styles' );
	$styles = array(
		'https://use.typekit.net/btq2ouq.css',
		'https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,400;0,500;0,700;1,400&family=Noto+Serif:ital,wght@0,400;0,700;1,400&display=swap',
		'https://pro.fontawesome.com/releases/v5.10.0/css/all.css',
		// Bootstrap + parent base styles, then active theme styles (child overrides parent when different).
		get_template_directory_uri() . '/vendors/bootstrap/css/bootstrap.min.css',
		get_template_directory_uri() . '/style.css',
	);
	$child_style  = get_stylesheet_directory() . '/style.css';
	$parent_style = get_template_directory() . '/style.css';
	if ( $child_style !== $parent_style && file_exists( $child_style ) ) {
		$styles[] = get_stylesheet_directory_uri() . '/style.css';
	}
	// Editor-only tweaks.
	$styles[] = get_template_directory_uri() . '/assets/css/editor-style.css';
	add_editor_style( $styles );
}
add_action( 'after_setup_theme', 'jhu_setup_editor_styles' );

/**
 * Pass the block editor the per-field capability flags so the client-side
 * filter can hide the "Advanced" panel fields for JS-registered (custom) blocks,
 * which don't have block.json metadata and so bypass block_type_metadata.
 */
function jhu_block_editor_advanced() {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_script(
		'block-editor-advanced',
		get_template_directory_uri() . '/assets/js/block-editor-advanced.js',
		array( 'wp-hooks' ),
		'1.0.0',
		true
	);
	wp_localize_script(
		'block-editor-advanced',
		'jhuBlockEditorAdvanced',
		array(
			'canEditAdditionalCss'    => jhu_can_edit_additional_css(),
			'canEditHtmlAnchor'        => jhu_can_edit_html_anchor(),
			'canEditBlockCustomCss'    => jhu_can_edit_block_custom_css(),
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'jhu_block_editor_advanced' );

/**
 * The "Advanced" panel in the block inspector has three editable options that
 * can be exposed/hidden per role. Each is gated by its own block support, so we
 * resolve each against a dedicated capability:
 *
 *   - "Additional CSS Classes"  -> supports.customClassName  -> jhu_edit_additional_css
 *   - "HTML anchor"             -> supports.anchor           -> jhu_edit_html_anchor
 *   - "Additional CSS" (per-instance custom CSS, WP 7.0) -> supports.customCSS -> jhu_edit_block_custom_css
 *
 * Resolving the impersonated role's capability from the network main site (the
 * same context JH User Management uses to edit roles) keeps the panel aligned
 * with the toggles regardless of which site's role definition is in scope.
 */
function jhu_role_capability( $cap ) {
	if ( class_exists( 'JHMI_Impersonator' ) ) {
		$user = wp_get_current_user();
		if ( $user && ! empty( $user->ID ) && JHMI_Impersonator::instance()->is_active( $user->ID ) ) {
			$slug = JHMI_Impersonator::instance()->get_session_role( $user->ID );
			if ( 'administrator' === $slug ) {
				// Admins can always edit these fields.
				return true;
			}
			$switched = false;
			if ( is_multisite() ) {
				switch_to_blog( get_main_site_id() );
				$switched = true;
			}
			$role = get_role( $slug );
			$can  = ( $role && ! empty( $role->capabilities[ $cap ] ) );
			if ( $switched ) {
				restore_current_blog();
			}
			return $can;
		}
	}
	return current_user_can( 'administrator' ) || current_user_can( $cap );
}

/**
 * Whether the user may edit the "Additional CSS classes" field on blocks.
 */
function jhu_can_edit_additional_css() {
	return jhu_role_capability( 'jhu_edit_additional_css' );
}

/**
 * Whether the user may edit the "HTML anchor" field on blocks.
 */
function jhu_can_edit_html_anchor() {
	return jhu_role_capability( 'jhu_edit_html_anchor' );
}

/**
 * Whether the user may edit the per-block "Additional CSS" (custom CSS) field.
 */
function jhu_can_edit_block_custom_css() {
	return jhu_role_capability( 'jhu_edit_block_custom_css' );
}

/**
 * Server-side belt-and-suspenders: strip the "Advanced" panel block supports
 * (Additional CSS classes / HTML anchor / Additional CSS) from every block with
 * block.json metadata (all core blocks) for users the role shouldn't expose
 * them to, while keeping the generated wp-block-* class.
 */
function jhu_block_metadata_hide_advanced( $metadata ) {
	if ( ! isset( $metadata['supports'] ) || ! is_array( $metadata['supports'] ) ) {
		return $metadata;
	}
	if ( ! jhu_can_edit_additional_css() ) {
		$metadata['supports']['customClassName'] = false;
	}
	if ( ! jhu_can_edit_html_anchor() ) {
		$metadata['supports']['anchor'] = false;
	}
	// WP >= 6.5 exposes block-custom CSS via the `__experimentalCustomCSS`
	// support; WP 7.0 renamed it to `customCSS`. Cover both spellings.
	if ( ! jhu_can_edit_block_custom_css() ) {
		$metadata['supports']['customCSS']                    = false;
		$metadata['supports']['__experimentalCustomCSS']      = false;
	}
	return $metadata;
}
add_filter( 'block_type_metadata', 'jhu_block_metadata_hide_advanced' );


/**
 * Shared block editor data (placeholder assets, etc.).
 */
if ( ! function_exists( 'jhu_block_editor_assets' ) ) {
function jhu_block_editor_assets() {
	$ver = defined( 'JHU_UWPT_VERSION' ) ? JHU_UWPT_VERSION : ( function_exists( 'wp_get_theme' ) ? (string) wp_get_theme()->get( 'Version' ) : false );
	wp_register_script( 'jhu-block-editor-assets', false, array(), $ver, true );
	wp_localize_script( 'jhu-block-editor-assets', 'jhuBlockEditor', array(
		'imagePlaceholder' => get_template_directory_uri() . '/assets/img/block-image-placeholder.png',
	) );
	wp_enqueue_script( 'jhu-block-editor-assets' );
}
}
add_action( 'enqueue_block_editor_assets', 'jhu_block_editor_assets' );
