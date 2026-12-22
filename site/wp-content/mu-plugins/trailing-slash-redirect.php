<?php
/**
 * Redirect multisite subsite root requests missing a trailing slash.
 *
 * WordPress subdirectory multisite expects /site-slug/; requests to /site-slug
 * can fall through to an empty response in some local server setups.
 */
add_action( 'init', function () {
	if ( is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	if ( ! isset( $_SERVER['REQUEST_URI'], $_SERVER['HTTP_HOST'] ) ) {
		return;
	}
	$method = strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' );
	if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	$request_uri = $_SERVER['REQUEST_URI'];
	$path        = (string) parse_url( $request_uri, PHP_URL_PATH );
	if ( $path === '' || $path === '/' ) {
		return;
	}
	if ( pathinfo( $path, PATHINFO_EXTENSION ) !== '' ) {
		return;
	}
	if ( substr( $path, -1 ) === '/' ) {
		return;
	}

	if ( ! function_exists( 'get_sites' ) ) {
		return;
	}
	$sites = get_sites( array( 'number' => 200, 'fields' => 'ids' ) );
	foreach ( $sites as $site_id ) {
		$details = get_blog_details( $site_id );
		if ( ! $details ) {
			continue;
		}
		$site_path         = (string) $details->path;
		$site_path_trimmed = untrailingslashit( $site_path );
		if ( $site_path_trimmed !== '' && $site_path_trimmed === $path ) {
			$query  = (string) parse_url( $request_uri, PHP_URL_QUERY );
			$scheme = is_ssl() ? 'https' : 'http';
			$target = $scheme . '://' . $details->domain . $site_path;
			if ( $query !== '' ) {
				$target .= '?' . $query;
			}
			$escaped = esc_url( $target );
			if ( ! headers_sent() ) {
				status_header( 301 );
				nocache_headers();
				header( 'Location: ' . $escaped, true, 301 );
			}
			echo '<!doctype html><html><head><meta charset="utf-8">';
			echo '<meta http-equiv="refresh" content="0;url=' . esc_attr( $escaped ) . '">';
			echo '<link rel="canonical" href="' . esc_attr( $escaped ) . '">';
			echo '<script>location.replace(' . wp_json_encode( $escaped ) . ');</script>';
			echo '</head><body><a href="' . esc_attr( $escaped ) . '">Redirecting...</a></body></html>';
			exit;
		}
	}
}, 0 );
