<?php
/**
 * Studio MU-Plugins Loader
 * Loads Studio-specific mu-plugins from a Studio-managed directory.
 *
 * Environment-aware and machine-agnostic:
 * - Defaults WP_ENVIRONMENT_TYPE to 'local' only when not already defined.
 * - Resolves the Studio mu-plugins dir/site ID from environment variables or
 *   a local (non-committed) config file so no machine-specific path is baked in.
 */

// Define database constants if not already defined. It fixes the error
// for imported sites that don't have those defined e.g. WP Cloud and
// include plugins which try to access those directly e.g. Mailpoet.
if ( ! defined( 'DB_NAME' ) ) {
	define( 'DB_NAME', 'database_name_here' );
}
if ( ! defined( 'DB_USER' ) ) {
	define( 'DB_USER', 'username_here' );
}
if ( ! defined( 'DB_PASSWORD' ) ) {
	define( 'DB_PASSWORD', 'password_here' );
}
if ( ! defined( 'DB_HOST' ) ) {
	define( 'DB_HOST', 'localhost' );
}
if ( ! defined( 'DB_CHARSET' ) ) {
	define( 'DB_CHARSET', 'utf8' );
}
if ( ! defined( 'DB_COLLATE' ) ) {
	define( 'DB_COLLATE', '' );
}

// Global environment type (local/dev/test/prod mapping is handled by the theme).
// Only default to local when nothing else has defined it.
if ( ! defined( 'WP_ENVIRONMENT_TYPE' ) ) {
	$env_type = getenv( 'WP_ENVIRONMENT_TYPE' );
	define( 'WP_ENVIRONMENT_TYPE', ( is_string( $env_type ) && $env_type !== '' ) ? $env_type : 'local' );
}

/**
 * Resolve a local Studio config file (optional, machine-specific; keep uncommitted).
 * Supported formats: PHP file returning array, or JSON object.
 */
$studio_local_config = array();
$studio_config_candidates = array();
if ( defined( 'WP_CONTENT_DIR' ) ) {
	$studio_config_candidates[] = WP_CONTENT_DIR . '/mu-plugins/99-studio-loader.local.php';
	$studio_config_candidates[] = WP_CONTENT_DIR . '/mu-plugins/99-studio-loader.local.json';
}
$studio_config_candidates[] = __DIR__ . '/99-studio-loader.local.php';
$studio_config_candidates[] = __DIR__ . '/99-studio-loader.local.json';

foreach ( $studio_config_candidates as $studio_config_path ) {
	if ( ! is_string( $studio_config_path ) || $studio_config_path === '' || ! file_exists( $studio_config_path ) ) {
		continue;
	}
	$ext = strtolower( pathinfo( $studio_config_path, PATHINFO_EXTENSION ) );
	if ( $ext === 'php' ) {
		$loaded = require $studio_config_path;
		if ( is_array( $loaded ) ) {
			$studio_local_config = $loaded;
			break;
		}
	} elseif ( $ext === 'json' ) {
		$decoded = json_decode( (string) file_get_contents( $studio_config_path ), true );
		if ( is_array( $decoded ) ) {
			$studio_local_config = $decoded;
			break;
		}
	}
}

$studio_mu_plugins_dir = '';
if ( defined( 'STUDIO_MU_PLUGINS_DIR' ) && is_string( STUDIO_MU_PLUGINS_DIR ) && STUDIO_MU_PLUGINS_DIR !== '' ) {
	$studio_mu_plugins_dir = STUDIO_MU_PLUGINS_DIR;
} else {
	$env_dir = getenv( 'STUDIO_MU_PLUGINS_DIR' );
	if ( is_string( $env_dir ) && $env_dir !== '' ) {
		$studio_mu_plugins_dir = $env_dir;
	} elseif ( ! empty( $studio_local_config['mu_plugins_dir'] ) && is_string( $studio_local_config['mu_plugins_dir'] ) ) {
		$studio_mu_plugins_dir = $studio_local_config['mu_plugins_dir'];
	} elseif ( ! empty( $studio_local_config['studio_mu_plugins_dir'] ) && is_string( $studio_local_config['studio_mu_plugins_dir'] ) ) {
		$studio_mu_plugins_dir = $studio_local_config['studio_mu_plugins_dir'];
	}
}

$studio_site_id = null;
if ( defined( 'STUDIO_SITE_ID' ) ) {
	$studio_site_id = STUDIO_SITE_ID;
} else {
	$env_site_id = getenv( 'STUDIO_SITE_ID' );
	if ( is_string( $env_site_id ) && $env_site_id !== '' ) {
		$studio_site_id = $env_site_id;
	} elseif ( isset( $studio_local_config['site_id'] ) && is_string( $studio_local_config['site_id'] ) && $studio_local_config['site_id'] !== '' ) {
		$studio_site_id = $studio_local_config['site_id'];
	} elseif ( isset( $studio_local_config['STUDIO_SITE_ID'] ) && is_string( $studio_local_config['STUDIO_SITE_ID'] ) && $studio_local_config['STUDIO_SITE_ID'] !== '' ) {
		$studio_site_id = $studio_local_config['STUDIO_SITE_ID'];
	}
}

if ( ! defined( 'STUDIO_SITE_ID' ) && is_string( $studio_site_id ) && $studio_site_id !== '' ) {
	define( 'STUDIO_SITE_ID', $studio_site_id );
}

// Load Studio mu-plugins only when a valid local directory is configured.
if ( is_string( $studio_mu_plugins_dir ) && $studio_mu_plugins_dir !== '' && is_dir( $studio_mu_plugins_dir ) ) {
	$files = glob( rtrim( $studio_mu_plugins_dir, '/\\' ) . '/*.php' );
	if ( is_array( $files ) && ! empty( $files ) ) {
		sort( $files );
		foreach ( $files as $file ) {
			if ( is_string( $file ) && is_file( $file ) ) {
				require_once $file;
			}
		}
	}
}
