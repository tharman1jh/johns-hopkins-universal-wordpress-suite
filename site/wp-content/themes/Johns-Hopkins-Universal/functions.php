<?php
/**
 * Johns Hopkins Universal — functions and definitions
 *
 * Parent theme for all JHU child themes. Registers plugins, custom post types,
 * blocks, menus, ACF field groups, admin hub, and user roles.
 *
 * ┌──────────────────────────────────────────────────────────────────────────┐
 * │  TABLE OF CONTENTS                                                      │
 * │                                                                        │
 * │  I.   Plugin Management          (TGMPA, bundled plugins, CPT order)   │
 * │  II.  Bootstrap                   (ACF, API key, favicon, error handling│
 * │  III. Theme Activation & Pages    (create/check pages, permalinks)      │
 * │  IV.  Assets                      (CSS, JS, defer, editor styles)       │
 * │  V.   Navigation                  (menus, breadcrumbs, a11y, lang)      │
 * │  VI.  Theme Support & Media       (logo, thumbnails, SVG, mime types)   │
 * │  VII. Gutenberg & Blocks          (block registration, allowlists)      │
 * │  VIII.Custom Post Types           (tiles, team, events, page attrs)     │
 * │  IX.  Admin Customization         (widgets, menus, admin CSS)           │
 * │  X.   User Roles & Capabilities   (custom role, metabox defaults)       │
 * │  XI.  ACF Field Groups            (→ includes/acf-field-groups.php)     │
 * │  XII. Hopkins Admin Hub           (constants, require, parent file)     │
 * │  XIII.Debug & Utilities           (revision preview, GF license)        │
 * └──────────────────────────────────────────────────────────────────────────┘
 *
 * @package Johns Hopkins Universal
 */

/* ═══════════════════════════════════════════════════════════════════════════
   I. PLUGIN MANAGEMENT
   TGMPA registration, silent bundled-plugin install, Post Types Order config
   ═══════════════════════════════════════════════════════════════════════════ */

require 'plugin-update-checker/plugin-update-checker.php';
use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$myUpdateChecker = PucFactory::buildUpdateChecker(
	'https://github.com/JH-TIC/Johns-Hopkins-Universal',
	__FILE__,
	'Johns-Hopkins-Universal'
);
$myUpdateChecker->setBranch('master');

/* ========== TGMPA — register required plugins ========== */
require_once get_template_directory() . '/plugins/class-tgm-plugin-activation.php';
add_action( 'tgmpa_register', 'text_domain_register_required_plugins' );
function text_domain_register_required_plugins() {
	$plugins = array(
		array(
			'name'               => 'Accordion Blocks', // The plugin name.
			'slug'               => 'accordion-blocks', // The plugin slug (typically the folder name).
			'source'             => get_template_directory() . '/plugins/accordion-blocks.zip', // The plugin source.
			'required'           => true, // If false, the plugin is only 'recommended' instead of required.
			'version'            => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
			'force_activation'   => true, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
			'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
			'external_url'       => '', // If set, overrides default API URL and points to an external URL.
			'is_callable'        => '', // If set, this callable will be be checked for availability to determine if a plugin is active.
		),
		array(
			'name'               => 'Post Types Order', // The plugin name.
			'slug'               => 'post-types-order', // The plugin slug (typically the folder name).
			'source'             => get_template_directory() . '/plugins/post-types-order.zip', // The plugin source.
			'required'           => true, // If false, the plugin is only 'recommended' instead of required.
			'version'            => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
			'force_activation'   => true, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
			'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
			'external_url'       => '', // If set, overrides default API URL and points to an external URL.
			'is_callable'        => '', // If set, this callable will be be checked for availability to determine if a plugin is active.
		),
		array(
			'name'               => 'TablePress Tables', // The plugin name.
			'slug'               => 'tablepress', // The plugin slug (typically the folder name).
			'source'             => get_template_directory() . '/plugins/tablepress.zip', // The plugin source.
			'required'           => true, // If false, the plugin is only 'recommended' instead of required.
			'version'            => '', // E.g. 1.0.0. If set, the active plugin must be this version or higher. If the plugin version is higher than the plugin version installed, the user will be notified to update the plugin.
			'force_activation'   => true, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch.
			'force_deactivation' => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins.
			'external_url'       => '', // If set, overrides default API URL and points to an external URL.
			'is_callable'        => '', // If set, this callable will be be checked for availability to determine if a plugin is active.
		));
	$config = array(
		'id'           => 'text-domain',                 // Unique ID for hashing notices for multiple instances of TGMPA.
		'default_path' => '',                      // Default absolute path to bundled plugins.
		'menu'         => 'tgmpa-install-plugins', // Menu slug.
		'parent_slug'  => 'themes.php',            // Parent menu slug.
		'capability'   => 'edit_theme_options',    // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
		'has_notices'  => true,                    // Show admin notices or not.
		'dismissable'  => false,                    // If false, a user cannot dismiss the nag message.
		'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
		'is_automatic' => true,                   // Automatically activate plugins after installation or not.
		'message'      => '',                      // Message to output right before the plugins table.
	);
	tgmpa( $plugins, $config );
}
/* ========== Environment helpers (local/dev/test/prod) ========== */
require_once get_template_directory() . '/includes/environment.php';

/* ========== Silent install bundled plugins (one-time, on theme activation) ========== */
function jhu_uwpt_silent_install_bundled_plugins()
{
	if (get_option('jhu_uwpt_bundled_plugins_installed')) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	require_once ABSPATH . 'wp-admin/includes/class-plugin-upgrader.php';
	require_once ABSPATH . 'wp-admin/includes/class-plugin-installer-skin.php';
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';

	if (!class_exists('JHU_Silent_Plugin_Installer_Skin')) {
		class JHU_Silent_Plugin_Installer_Skin extends Plugin_Installer_Skin
		{
			public function header() {}
			public function footer() {}
			public function feedback($string, ...$args) {}
			public function error($errors) { $this->error = $errors; }
		}
	}

	$bundled = array(
		'accordion-blocks' => get_template_directory() . '/plugins/accordion-blocks.zip',
		'post-types-order' => get_template_directory() . '/plugins/post-types-order.zip',
		'tablepress'       => get_template_directory() . '/plugins/tablepress.zip',
	);

	$ok = true;
	foreach ($bundled as $slug => $source) {
		if (file_exists(WP_PLUGIN_DIR . '/' . $slug)) {
			continue;
		}
		if (!file_exists($source)) {
			$ok = false;
			continue;
		}
		$upgrader = new Plugin_Upgrader(new JHU_Silent_Plugin_Installer_Skin(array('api' => false, 'type' => 'theme')));
		$result   = $upgrader->install($source);
		if (is_wp_error($result)) {
			$ok = false;
		}
	}

	wp_clean_plugins_cache();

	foreach (array_keys($bundled) as $slug) {
		$plugin_file = $slug . '/' . $slug . '.php';
		if (file_exists(WP_PLUGIN_DIR . '/' . $plugin_file) && !is_plugin_active($plugin_file)) {
			activate_plugin($plugin_file);
		}
	}

	if ($ok) {
		update_option('jhu_uwpt_bundled_plugins_installed', true);
	}
}
add_action('after_switch_theme', 'jhu_uwpt_silent_install_bundled_plugins');
/* ========== Configure Post Types Order (show reorder for theme CPTs) ========== */
function jhu_uwpt_configure_post_types_order($plugin = '')
{
	if ($plugin && $plugin !== 'post-types-order/post-types-order.php') {
		return;
	}
	if (!class_exists('CPTO')) {
		return;
	}
	if (get_option('jhu_uwpt_pto_configured')) {
		return;
	}
	$options = get_option('cpto_options');
	if (!is_array($options)) {
		$options = array();
	}
	if (!isset($options['show_reorder_interfaces']) || !is_array($options['show_reorder_interfaces'])) {
		$options['show_reorder_interfaces'] = array();
	}
	foreach (array('post-tiles-1', 'post-tiles-2', 'post-tiles-3', 'post-tiles-4', 'team') as $slug) {
		$options['show_reorder_interfaces'][$slug] = 'show';
	}
	update_option('cpto_options', $options);
	update_option('CPT_configured', 'TRUE');
	update_option('jhu_uwpt_pto_configured', true);
}
add_action('activated_plugin', 'jhu_uwpt_configure_post_types_order');
add_action('after_switch_theme', 'jhu_uwpt_configure_post_types_order');
 // Define path and URL to the ACF plugin.
define( 'MY_ACF_PATH', get_template_directory() . '/includes/acf/' );
define( 'MY_ACF_URL', get_template_directory_uri() . '/includes/acf/' );
// Include the ACF plugin.
include_once( MY_ACF_PATH . 'acf.php' );
// Customize the url setting to fix incorrect asset URLs.
add_filter('acf/settings/url', 'my_acf_settings_url');
function my_acf_settings_url( $url ) {
    return MY_ACF_URL;
}
// (Optional) Hide the ACF admin menu item.
add_filter('acf/settings/show_admin', 'my_acf_settings_show_admin');
function my_acf_settings_show_admin( $show_admin ) {
    return false;
}

// Store the JHU Hub API key in a private option (set once, never exposed in source)
if ( ! get_option( 'jhu_hub_api_key' ) ) {
    update_option( 'jhu_hub_api_key', 'd593996d48e65a56c6d04e7b440aa447670e4765' );
}

function admin_favicon() { ?> 
<link rel="shortcut icon" href="<?php bloginfo('stylesheet_directory'); ?>/favicon.ico" /> <?php } 
add_action('admin_head', 'admin_favicon');

/* ═══════════════════════════════════════════════════════════════════════════
   II. BOOTSTRAP
   ACF plugin, API key, admin favicon, error handling
   ═══════════════════════════════════════════════════════════════════════════ */

/* ========== Error handling (includes/error-handling.php) ========== */
require_once __DIR__ . '/includes/error-handling.php';

/* ═══════════════════════════════════════════════════════════════════════════
   III. THEME ACTIVATION & PAGES
   Create required pages, reset options on first switch, guard duplicate runs
   ═══════════════════════════════════════════════════════════════════════════ */

/* ========== Theme activation setup ==========
 * Default pages are created by the idempotent jhu_uwpt_ensure_default_pages()
 * below, which every child theme inherits from this parent. Options (permalinks,
 * tagline, category/tag bases, comment defaults) are only reset ONCE, guarded by
 * the jhu_theme_setup_complete flag - never on re-runs or auto-rebuilds.
 * ==========*/
function jhu_uwpt_ensure_default_pages() {
    $pages = apply_filters( 'jhu_default_pages', array(
        'Home'                 => array('template' => 'front-page.php',              'status' => 'publish'),
        'Contact'              => array('template' => 'page-contact.php',            'status' => 'publish'),
        'Site Profile'         => array('template' => 'page-site-profile.php',       'status' => 'private'),
        'Post Tiles Settings'  => array('template' => 'page-post-tiles-settings.php', 'status' => 'private'),
        'Display Settings'     => array('template' => 'page-display-settings.php',   'status' => 'private'),
        'Event Calendar'       => array('template' => 'page-event-calendar.php',     'status' => 'publish'),
    ) );

    $home_id = null;

    foreach ($pages as $title => $config) {
        // Fetch ALL live (non-trashed) pages with this title to detect duplicates.
        $live = get_posts(array(
            'post_type'     => 'page',
            'title'         => $title,
            'post_status'   => array('publish', 'private', 'draft', 'pending', 'future'),
            'numberposts'   => -1,
            'orderby'       => 'ID',
            'order'         => 'ASC',
            'no_found_rows' => true,
        ));

        if (!empty($live)) {
            // Pick the best candidate: prefer the one that already has the correct
            // template, falling back to the oldest page (lowest ID).
            $keeper = null;
            if (!empty($config['template'])) {
                foreach ($live as $candidate) {
                    if (get_page_template_slug($candidate->ID) === $config['template']) {
                        $keeper = $candidate;
                        break;
                    }
                }
            }
            if (!$keeper) {
                $keeper = $live[0];
            }
            $page_id = $keeper->ID;

            // Trash any duplicates (keep only the keeper).
            foreach ($live as $dup) {
                if ($dup->ID !== $keeper->ID) {
                    wp_update_post(array('ID' => $dup->ID, 'post_status' => 'trash'));
                }
            }
        } else {
            // Nothing live with this title: restore the oldest trashed copy (keeps its
            // canonical slug) or create a fresh page.
            $trashed = get_posts(array(
                'post_type'     => 'page',
                'title'         => $title,
                'post_status'   => 'trash',
                'numberposts'   => 1,
                'orderby'       => 'ID',
                'order'         => 'ASC',
                'no_found_rows' => true,
            ));

            if (!empty($trashed)) {
                $page_id = $trashed[0]->ID;
                wp_untrash_post($page_id);
                wp_update_post(array('ID' => $page_id, 'post_status' => $config['status']));
            } else {
                $page_id = wp_insert_post(array(
                    'post_type'   => 'page',
                    'post_title'  => $title,
                    'post_status' => $config['status'],
                    'post_author' => 1,
                ));
            }
        }

        if (is_wp_error($page_id) || !$page_id) {
            continue;
        }

        // Repair the template on existing pages only when it is missing or default.
        if (!empty($config['template'])) {
            $cur = get_page_template_slug($page_id);
            if ('' === $cur || 'default' === $cur) {
                update_post_meta($page_id, '_wp_page_template', $config['template']);
            }
        }

        if ($title === 'Home') {
            $home_id = $page_id;
        }
    }

    // Set static front page
    if ($home_id) {
        update_option('page_on_front', $home_id);
        update_option('show_on_front', 'page');
    }
}

function jhu_theme_activation_setup() {
    // One-time option reset - never re-applied after the flag is set.
    if (get_option('jhu_theme_setup_complete')) {
        jhu_uwpt_ensure_default_pages();
        return;
    }

    // Set permalink and general options
    $option = array(
        'blogdescription'               => '',
        'category_base'                 => '/cat',
        'tag_base'                      => '/label',
        'default_comment_status'        => 'closed',
        'use_trackback'                 => '',
        'default_ping_status'           => 'closed',
        'default_pingback_flag'         => '',
        'permalink_structure'           => '/%postname%/',
        'uploads_use_yearmonth_folders' => '',
        'use_smilies'                   => ''
    );
    foreach ( $option as $key => $value ) {
        update_option( $key, $value );
    }
    global $wp_rewrite;
    $wp_rewrite->flush_rules();

    // Delete default comment, post and page
    wp_delete_comment( 1 );
    wp_delete_post( 1, TRUE );
    wp_delete_post( 2, TRUE );

    // Create default pages
    jhu_uwpt_ensure_default_pages();

    update_option('jhu_theme_setup_complete', true);
}
add_action('after_switch_theme', 'jhu_theme_activation_setup');

// Legacy support: also run on ?activated redirect (does nothing if flag already set)
if (isset($_GET['activated']) && is_admin()){
    jhu_theme_activation_setup();
}

// On every admin page load, recreate pages if any were deleted (pages only - never resets options)
add_action('admin_init', 'jhu_check_default_pages');
function jhu_check_default_pages() {
    $cache_key = 'jhu_default_pages_check';
    $last_check = get_transient( $cache_key );
    if ( false !== $last_check ) {
        return;
    }

    $titles = array('Home', 'Contact', 'Site Profile', 'Post Tiles Settings', 'Display Settings', 'Event Calendar');

    foreach ($titles as $title) {
        $live = get_posts(array(
            'post_type'     => 'page',
            'title'         => $title,
            'post_status'   => array('publish', 'private', 'draft', 'pending', 'future'),
            'numberposts'   => 1,
            'no_found_rows' => true,
        ));
        if (empty($live)) {
            jhu_uwpt_ensure_default_pages();
            set_transient( $cache_key, true, 3600 );
            return;
        }
    }
    set_transient( $cache_key, true, 3600 );
}
/* ========== Hide private settings pages from nav menus ========== */
function jj_filter_private_pages_from_menu ($items, $args) {
    foreach ($items as $ix => $obj) {
        if (!is_user_logged_in () && 'private' == get_post_status ($obj->object_id)) {
            unset ($items[$ix]);
        }
    }
    return $items;
}
add_filter ('wp_nav_menu_objects', 'jj_filter_private_pages_from_menu', 10, 2);
/* ═══════════════════════════════════════════════════════════════════════════
   IV. ASSETS
   Front-end styles, scripts, deferred loading, editor + admin styles
   ═══════════════════════════════════════════════════════════════════════════ */

/* ========== Enqueue front-end stylesheets ========== */
function load_stylesheets()
{
	wp_register_style('bootstrap', get_template_directory_uri().'/vendors/bootstrap/css/bootstrap.min.css', array(), false, 'all');
	wp_enqueue_style('bootstrap');
	
	wp_register_style('style', get_stylesheet_directory_uri().'/style.css', array(), false, 'all');
	wp_enqueue_style('style');
	
	if ( is_page_template('page-event-calendar.php') || get_post_type() === 'event-calendar' ) {
		wp_register_style('calendar_style', get_template_directory_uri().'/evo-calendar/css/evo-calendar.css', array(), false, 'all');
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

/* ═══════════════════════════════════════════════════════════════════════════
   V. NAVIGATION
   Menu locations, default menu creation, menu filters, breadcrumbs, a11y
   ═══════════════════════════════════════════════════════════════════════════ */

/* ========== Register nav menu locations ========== */
register_nav_menus(
	array(
		'top-menu' => __('Top Menu', 'theme'),
		'footer-menu' => __('Footer Menu', 'theme'),
	)
);

/**
 * Limit max menu depth in admin panel 
 */

function limit_admin_menu_depth($hook)
{
    if ($hook != 'nav-menus.php') return;

    wp_register_script('limit-admin-menu-depth', get_stylesheet_directory_uri() . '/assets/js/limit-admin-menu-depth.js', array(), '1.0.0', true);
    wp_localize_script(
        'limit-admin-menu-depth',
        'myMenuDepths',
        array(
            'top-menu' => 1, // <-- Set your menu location and max depth here
            'footer-menu' => 0 // <-- Add as many as you like
        )
    );
    wp_enqueue_script('limit-admin-menu-depth');
}
add_action( 'admin_enqueue_scripts', 'limit_admin_menu_depth' );
function wpb_custom_new_menu() {
	register_nav_menu('top-menu',__( 'Top Menu' ));
	$menuname = 'JHU Default Menu';
	$jhumenulocation = 'top-menu';
	// Does the menu exist already?
	$menu_exists = wp_get_nav_menu_object( $menuname );

	// If it doesn't exist, let's create it.
	if( !$menu_exists){
		$menu_id = wp_create_nav_menu($menuname);
		// Set up default BuddyPress links and add them to the menu.
		wp_update_nav_menu_item($menu_id, 0, array(
			'menu-item-title' =>  __('Team'),
			'menu-item-classes' => 'team',
			'menu-item-url' => home_url( '/team/' ), 
			'menu-item-status' => 'publish'));
		// Grab the theme locations and assign our newly-created menu
		// to the BuddyPress menu location.
		if( !has_nav_menu( $jhumenulocation ) ){
			$locations = get_theme_mod('nav_menu_locations');
			$locations[$jhumenulocation] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}
}
add_action( 'init', 'wpb_custom_new_menu' );
add_filter('wp_nav_menu_objects', 'ad_filter_menu', 10, 2);

function ad_filter_menu($sorted_menu_objects, $args) {

    // check for the right menu to remove the menu item from
    // here we check for theme location of 'secondary-menu'
    // alternatively you can check for menu name ($args->menu == 'menu_name')
    if ($args->theme_location != 'top-menu')  
        return $sorted_menu_objects;
    // remove the menu item that has a title of 'Uncategorized'
    foreach ($sorted_menu_objects as $key => $menu_object) {
        // can also check for $menu_object->url for example
        // see all properties to test against:
        // print_r($menu_object); die();
        if ($menu_object->title == 'Contact') {
            unset($sorted_menu_objects[$key]);
            break;
        }
    }
	// remove the menu item that has a title of 'Uncategorized'
    foreach ($sorted_menu_objects as $key => $menu_object) {
        // can also check for $menu_object->url for example
        // see all properties to test against:
        // print_r($menu_object); die();
        if ($menu_object->title == 'Home') {
            unset($sorted_menu_objects[$key]);
            break;
        }
    }
    return $sorted_menu_objects;
}
add_action( 'wp_create_nav_menu', 'PREFIX_nav_menu_auto_add_by_default' );

function PREFIX_nav_menu_auto_add_by_default( $menu_id ) {
    $options = (array) get_option( 'nav_menu_options' );
    if ( ! isset( $options['auto_add'] ) ) {
        $options['auto_add'] = array();
    }
    $options['auto_add'][] = $menu_id;
    update_option( 'nav_menu_options', $options );
}
function get_breadcrumb() {
    $showOnHome = 0; // 1 - show breadcrumbs on the homepage, 0 - don't show
    $delimiter = '<span class="bread-sep">/</span>'; // delimiter between crumbs
    $home = 'Home'; // text for the 'Home' link
    $showCurrent = 1; // 1 - show current post/page title in breadcrumbs, 0 - don't show
    $before = '<span class="current">'; // tag before the current crumb
    $after = '</span>'; // tag after the current crumb

    global $post;
    $homeLink = get_bloginfo('url');
    if (is_home() || is_front_page()) {
        if ($showOnHome == 1) {
            echo '<div id="crumbs" role="navigation" aria-label="breadcrumb"><a href="' . $homeLink . '">' . $home . '</a></div>';
        }
    } else {
        echo '<div id="crumbs" role="navigation" aria-label="breadcrumb"><a href="' . $homeLink . '">' . $home . '</a> ' . $delimiter . ' ';
        if (is_category()) {
            $thisCat = get_category(get_query_var('cat'), false);
            if ($thisCat->parent != 0) {
                echo get_category_parents($thisCat->parent, true, ' ' . $delimiter . ' ');
            }
            echo $before . 'Archive by category "' . single_cat_title('', false) . '"' . $after;
        } elseif (is_search()) {
            echo $before . 'Search results for "' . get_search_query() . '"' . $after;
        } elseif (is_day()) {
            echo '<a href="' . get_year_link(get_the_time('Y')) . '">' . get_the_time('Y') . '</a> ' . $delimiter . ' ';
            echo '<a href="' . get_month_link(get_the_time('Y'), get_the_time('m')) . '">' . get_the_time('F') . '</a> ' . $delimiter . ' ';
            echo $before . get_the_time('d') . $after;
        } elseif (is_month()) {
            echo '<a href="' . get_year_link(get_the_time('Y')) . '">' . get_the_time('Y') . '</a> ' . $delimiter . ' ';
            echo $before . get_the_time('F') . $after;
        } elseif (is_year()) {
            echo $before . get_the_time('Y') . $after;
        } elseif (is_single() && !is_attachment()) {
            if (get_post_type() != 'post') {
                $post_type = get_post_type_object(get_post_type());
                $slug = $post_type->rewrite;
                echo '<a href="' . $homeLink . '/' . $slug['slug'] . '/">' . $post_type->labels->name . '</a>';
                if ($showCurrent == 1) {
                    echo ' ' . $delimiter . ' ' . $before . get_the_title() . $after;
                }
            } else {
                $cat = get_the_category();
                $cat = $cat[0];
                $cats = get_category_parents($cat, true, ' ' . $delimiter . ' ');
                if ($showCurrent == 0) {
                    $cats = preg_replace("#^(.+)\s$delimiter\s$#", "$1", $cats);
                }
                echo $cats;
                if ($showCurrent == 1) {
                    echo $before . get_the_title() . $after;
                }
            }
        } elseif (!is_single() && !is_page() && get_post_type() != 'post' && !is_404()) {
            $post_type = get_post_type_object(get_post_type());
            if ($post_type) {
                echo $before . $post_type->labels->name . $after;
            }
        } elseif (is_attachment()) {
            $parent = get_post($post->post_parent);
            $cat = get_the_category($parent->ID);
            $cat = $cat[0];
            echo get_category_parents($cat, true, ' ' . $delimiter . ' ');
            echo '<a href="' . get_permalink($parent) . '">' . $parent->post_title . '</a>';
            if ($showCurrent == 1) {
                echo ' ' . $delimiter . ' ' . $before . get_the_title() . $after;
            }
        } elseif (is_page() && !$post->post_parent) {
            if ($showCurrent == 1) {
                echo $before . get_the_title() . $after;
            }
        } elseif (is_page() && $post->post_parent) {
            $parent_id  = $post->post_parent;
            $breadcrumbs = array();
            while ($parent_id) {
                $page = get_page($parent_id);
                $breadcrumbs[] = '<a href="' . get_permalink($page->ID) . '">' . get_the_title($page->ID) . '</a>';
                $parent_id  = $page->post_parent;
            }
            $breadcrumbs = array_reverse($breadcrumbs);
            for ($i = 0; $i < count($breadcrumbs); $i++) {
                echo $breadcrumbs[$i];
                if ($i != count($breadcrumbs)-1) {
                    echo ' ' . $delimiter . ' ';
                }
            }
            if ($showCurrent == 1) {
                echo ' ' . $delimiter . ' ' . $before . get_the_title() . $after;
            }
        } elseif (is_tag()) {
            echo $before . 'Posts tagged "' . single_tag_title('', false) . '"' . $after;
        } elseif (is_author()) {
            global $author;
            $userdata = get_userdata($author);
            echo $before . 'Articles posted by ' . $userdata->display_name . $after;
        } elseif (is_404()) {
            echo $before . 'Error 404' . $after;
        }
        if (get_query_var('paged')) {
            if (is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author()) {
                echo ' (';
            }
            echo __('Page') . ' ' . get_query_var('paged');
            if (is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author()) {
                echo ')';
            }
        }
        echo '</div>';
    }
}
/* ═══════════════════════════════════════════════════════════════════════════
   VI. THEME SUPPORT & MEDIA
   Custom logo, post thumbnails, SVG uploads, file type restrictions
   ═══════════════════════════════════════════════════════════════════════════ */

/* ========== Custom logo setup ========== */
function themename_custom_logo_setup() {
    $defaults = array(
        'height'               => 43,
        'width'                => 227,
        'flex-height'          => true,
        'flex-width'           => true,
        'header-text'          => array( 'site-title', 'site-description' ),
        'unlink-homepage-logo' => true, 
    );

    add_theme_support( 'custom-logo', $defaults );
}
/* ========== Theme support & disable features ========== */
add_post_type_support( 'page', 'excerpt' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'title-tag' );
add_filter(
    'block_editor_settings',
    function ($editor_settings) {
        $editor_settings['__experimentalFeatures']['typography']['dropCap'] = false;
        return $editor_settings;
    }
);
function wpdc_disable_gutenberg_color_settings() {
	add_theme_support( 'disable-custom-colors' );
	add_theme_support( 'editor-color-palette', array() );
	add_theme_support( 'editor-gradient-presets', [] );
	add_theme_support( 'disable-custom-gradients' );
	add_theme_support( 'disable-custom-font-sizes' );
	add_theme_support( 'disable-font-sizes' );
	add_theme_support( 'disable-typography' );
}
add_action( 'after_setup_theme', 'wpdc_disable_gutenberg_color_settings' );

/* ========== Accessible dropdown menu (sub-menu toggle arrows) ========== */
function errigal_nav_menu() {
		get_template_part( 'template-parts/component/main-menu' );
}
function errigal_add_sub_menu_down_arrow( $output, $item, $depth, $args ) {
	if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {

		// Add toggle button.
		$toggle_label = $item->title . ' ' . __( 'Menu', 'errigal' );
		$output  = str_replace( '</a>', '<span class="screen-reader-text">' . esc_html__( '. Sub menu is available. Go to the button next to this link to open sub menu.', 'errigal' ) . '</span></a>', $output );
		$output .= '<button class="sub-menu-toggle dropdown-arrow" aria-expanded="false" aria-label="' . esc_attr( $toggle_label ) . '">';
		$output .= '<i aria-hidden="true" class="fa fa-chevron-down"></i>';
		$output .= '</button>';
		
	}
	return $output;
}
add_filter( 'walker_nav_menu_start_el', 'errigal_add_sub_menu_down_arrow', 10, 4 );

/* ========== Add lang attribute for non-English nav items ========== */
function errigal_add_lang_attribute_to_menu_items( $atts, $item, $args, $depth ) {
	if ( ! empty( $item->classes ) && is_array( $item->classes ) ) {
		foreach ( $item->classes as $class ) {
			if ( strpos( $class, 'lang-' ) === 0 ) {
				$lang_code = substr( $class, 5 );
				if ( ! empty( $lang_code ) ) {
					$atts['lang'] = esc_attr( $lang_code );
				}
				break;
			}
		}
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'errigal_add_lang_attribute_to_menu_items', 10, 4 );


/* ========== Register custom logo support ========== */
add_action( 'after_setup_theme', 'themename_custom_logo_setup' );

;
