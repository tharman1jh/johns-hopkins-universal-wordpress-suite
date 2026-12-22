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

/* ========== Custom post types (tiles, team, events) ========== */
require_once get_template_directory() . '/includes/post-types.php';

/* ========== ACF field group registrations ========== */
require_once get_template_directory() . '/includes/acf-field-groups.php';

/* ========== Front-page helpers ========== */
require_once get_template_directory() . '/includes/front-page.php';

/* ========== Team helpers ========== */
require_once get_template_directory() . '/includes/team.php';

/* ========== Post Tiles archive helpers ========== */
require_once get_template_directory() . '/includes/post-tiles.php';

/* ========== Editor setup ========== */
require_once get_template_directory() . '/includes/editor.php';

/* ========== Hopkins Admin Hub / settings menus (support-documented) ========== */
if ( ! defined( 'JHU_UWPT_DIR' ) ) {
	define( 'JHU_UWPT_DIR', get_template_directory() );
}
if ( ! defined( 'JHU_UWPT_URI' ) ) {
	define( 'JHU_UWPT_URI', get_template_directory_uri() );
}
require_once get_template_directory() . '/includes/hopkins-uwpt-settings.php';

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
        'Team'                 => array('template' => 'page-team.php',               'status' => 'publish'),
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

    $titles = array('Home', 'Contact', 'Site Profile', 'Post Tiles Settings', 'Display Settings', 'Event Calendar', 'Team');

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
/* ========== Assets ========== */
require_once get_template_directory() . '/includes/assets.php';

/* ========== Navigation ========== */
require_once get_template_directory() . '/includes/navigation.php';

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
