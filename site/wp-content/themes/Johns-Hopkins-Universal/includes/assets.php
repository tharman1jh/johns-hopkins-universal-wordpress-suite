<?php
/**
 * Assets: styles, scripts, deferred loading.
 *
 * @package Johns Hopkins Universal
 */

/* ═══════════════════════════════════════════════════════════════════════════
   IV. ASSETS
   Front-end styles, scripts, deferred loading, editor + admin styles
   ═══════════════════════════════════════════════════════════════════════════ */

/* ========== Enqueue front-end stylesheets ========== */
function load_stylesheets()
{
	$bootstrap_path = get_template_directory() . '/vendors/bootstrap/css/bootstrap.min.css';
	$bootstrap_ver  = file_exists( $bootstrap_path ) ? filemtime( $bootstrap_path ) : false;
	wp_register_style('bootstrap', get_template_directory_uri().'/vendors/bootstrap/css/bootstrap.min.css', array(), $bootstrap_ver, 'all');
	wp_enqueue_style('bootstrap');
	
	$style_path = get_stylesheet_directory() . '/style.css';
	$style_ver  = file_exists( $style_path ) ? filemtime( $style_path ) : false;
	wp_register_style('style', get_stylesheet_directory_uri().'/style.css', array(), $style_ver, 'all');
	wp_enqueue_style('style');
	
	if ( is_page_template('page-event-calendar.php') || get_post_type() === 'event-calendar' ) {
		$cal_path = get_template_directory() . '/evo-calendar/css/evo-calendar.css';
		$cal_ver  = file_exists( $cal_path ) ? filemtime( $cal_path ) : false;
		wp_register_style('calendar_style', get_template_directory_uri().'/evo-calendar/css/evo-calendar.css', array(), $cal_ver, 'all');
		wp_enqueue_style('calendar_style');
	}
}
add_action('wp_enqueue_scripts', 'load_stylesheets');

/* ========== Enqueue front-end scripts ========== */
function include_jquery()
{
	wp_deregister_script('bootstrapjs');
	wp_enqueue_script('bootstrapjs', get_template_directory_uri() . '/vendors/bootstrap/js/bootstrap.min.js', array('jquery'), '5.3.2', true);
	
	wp_deregister_script('jquery');
	wp_enqueue_script('jquery', 'https://code.jquery.com/jquery-3.7.1.min.js', array(), '3.7.1', true);
}
add_action('wp_enqueue_scripts', 'include_jquery');

function load_js()
{
	wp_register_script('customjs', get_template_directory_uri().'/assets/js/script.js', array('jquery'), 1, true);
	wp_enqueue_script('customjs');
	wp_register_script('customJHjs', get_stylesheet_directory_uri().'/assets/js/custom-scripts.js', array('jquery'), 1, true);
	$jhu_env = function_exists( 'jhu_get_environment_config' ) ? jhu_get_environment_config() : array(
		'env' => ( defined( 'WP_ENVIRONMENT_TYPE' ) ? WP_ENVIRONMENT_TYPE : 'production' ),
		'baseUrl' => home_url(),
		'siteUrl' => home_url(),
	);
	$jhu_env['host'] = function_exists( 'jhu_get_request_host' ) ? jhu_get_request_host() : ( isset($_SERVER['HTTP_HOST']) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '' );
	$jhu_env['themeUrl'] = get_template_directory_uri();
	$jhu_env['stylesheetUrl'] = get_stylesheet_directory_uri();
	$jhu_env['isRegistrar'] = function_exists( 'jhu_host_matches' ) ? jhu_host_matches( 'registrar' ) : ( strpos( site_url(), 'registrar' ) !== false );
	wp_localize_script( 'customJHjs', 'JHU_ENV', $jhu_env );

	// Registrar academic calendar settings/assets (ported; env-agnostic host match).
	// Table/feature IDs differ by environment (test/prod have separate DBs), so
	// read per-site option first, then allow env/constant override.
	if ( ! empty( $jhu_env['isRegistrar'] ) ) {
		$table_id = get_option( 'academic_calendar_table_id', '' );
		$env_table_id = '';
		if ( defined( 'JHU_ACADEMIC_CALENDAR_TABLE_ID' ) && JHU_ACADEMIC_CALENDAR_TABLE_ID ) {
			$env_table_id = (string) JHU_ACADEMIC_CALENDAR_TABLE_ID;
		} else {
			$env_val = getenv( 'JHU_ACADEMIC_CALENDAR_TABLE_ID' );
			if ( is_string( $env_val ) && $env_val !== '' ) {
				$env_table_id = $env_val;
			}
		}
		if ( $env_table_id !== '' ) {
			$table_id = $env_table_id;
		}
		if ( ! is_string( $table_id ) || $table_id === '' ) {
			$table_id = 'tablepress-44';
		}
		wp_localize_script( 'customJHjs', 'academicCalendarSettings', array( 'tableId' => sanitize_text_field( $table_id ) ) );

		// Load registrar calendar CSS only on registrar calendar pages when present.
		$is_registrar_calendar = is_page( 'academic-calendar' ) || is_page( 'calendar-archives' );
		if ( $is_registrar_calendar ) {
			$registrar_css_rel = '/assets/css/registrar-styles.css';
			$registrar_css_path = get_stylesheet_directory() . $registrar_css_rel;
			$registrar_css_uri  = get_stylesheet_directory_uri() . $registrar_css_rel;
			if ( ! file_exists( $registrar_css_path ) ) {
				$registrar_css_path = get_template_directory() . $registrar_css_rel;
				$registrar_css_uri  = get_template_directory_uri() . $registrar_css_rel;
			}
			if ( file_exists( $registrar_css_path ) ) {
				wp_enqueue_style( 'jhu-registrar-calendar', $registrar_css_uri, array(), filemtime( $registrar_css_path ) );
			}
		}
	}
	wp_enqueue_script('customJHjs');
	wp_register_script('errigal-menu', get_template_directory_uri().'/assets/js/menu.min.js', array('jquery'), 1, true);
	wp_enqueue_script('errigal-menu');
	wp_register_script('errigal-mobile', get_template_directory_uri().'/assets/js/mobile.min.js', array('jquery'), 1, true);
	wp_enqueue_script('errigal-mobile');
	wp_register_script('navigation-js', get_template_directory_uri().'/assets/js/navigation.js', array('jquery'), 1, true);
	wp_enqueue_script('navigation-js');
	wp_register_script('accessible-menu-js', get_template_directory_uri().'/assets/js/accessible-dropdown-menu/accessible-menu.min.js', array('jquery'), 1, true);
	wp_enqueue_script('accessible-menu-js');
	
	if ( is_page_template('page-event-calendar.php') || get_post_type() === 'event-calendar' ) {
		wp_register_script('calendarjs', get_template_directory_uri().'/evo-calendar/js/evo-calendar.js', array('jquery'), 1, true);
		wp_enqueue_script('calendarjs');
	}
}
add_action('wp_enqueue_scripts', 'load_js');

/* ========== Defer non-critical scripts via defer attribute ========== */
add_filter('script_loader_tag', function($tag, $handle) {
	$defer_scripts = array('navigation-js', 'calendarjs');
	if (in_array($handle, $defer_scripts)) {
		return str_replace(' src=', ' defer src=', $tag);
	}
	return $tag;
}, 10, 2);

/**
 * Registers every custom block from the build/blocks directory.
 *
 * Each block.json carries its own editorScript (file:index.js) plus the
 * attribute schema. register_block_type_from_metadata() wires up server-side
 * registration, editor-script enqueuing and asset dependencies automatically.
 */
function custom_blocks(){
	$blocks_directory = get_template_directory() . '/build/blocks';

	if ( ! is_dir( $blocks_directory ) ) {
		return;
	}

	foreach ( glob( $blocks_directory . '/*' ) as $block_directory ) {
		if ( is_dir( $block_directory ) && file_exists( $block_directory . '/block.json' ) ) {
			register_block_type_from_metadata( $block_directory );
		}
	}
}
add_action( 'init', 'custom_blocks' );

/**
 * Legacy editor helper for the "ma-block-files" block.
 *
 * The registered block has no editor save() of its own; this render callback
 * is a graceful fallback that keeps any previously saved inner content
 * rendering on the front end instead of being silently dropped.
 *
 * @param array  $attributes Block attributes.
 * @param string $content    Saved inner content.
 * @return string
 */
function cc_ma_block_files_render( $attributes, $content ) {
	return $content;
}

function cc_gutenberg_register_files() {
    // script file
    wp_register_script(
        'cc-block-script',
        get_template_directory_uri() .'/assets/js/block-script.js', // adjust the path to the JS file
        array( 'wp-blocks', 'wp-edit-post' )
    );
    // register block editor script
    register_block_type( 'cc/ma-block-files', array(
        'editor_script'   => 'cc-block-script',
        'render_callback' => 'cc_ma_block_files_render'
    ) );
}
add_action( 'init', 'cc_gutenberg_register_files' );
function custom_admin_js() {
    wp_enqueue_script(
        'jhu-wp-admin-js',
        get_bloginfo('template_directory') . '/assets/js/wp-admin.js',
        array( 'jquery' ),
        '1.0',
        true
    );
}
add_action('admin_enqueue_scripts', 'custom_admin_js');



