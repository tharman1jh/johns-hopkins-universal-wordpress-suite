<?php
/**
 * Error handling for the Hopkins UWPT theme.
 *
 * Provides:
 *  - Error logging helper (jhu_uwpt_log_error)
 *  - Custom error handler for warnings/notices when WP_DEBUG is off
 *  - Shutdown handler that catches PHP fatal errors
 *  - Database error handler via the application_log hook
 *  - Front-end JS error boundary (injected via wp_footer)
 *  - AJAX error helpers for frontend fetch calls
 *
 * @package Johns Hopkins University
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ==========================================================================
   1. Error logging helper
   ========================================================================== */

if ( ! function_exists( 'jhu_uwpt_log_error' ) ) {
	/**
	 * Write an error to the WordPress debug log (when WP_DEBUG_LOG is on)
	 * or to a dedicated theme log file.
	 *
	 * @param string $message  Human-readable error message.
	 * @param string $level    Error level (e.g. 'WARNING', 'FATAL', 'DB').
	 */
	function jhu_uwpt_log_error( $message, $level = 'ERROR' ) {
		$timestamp = current_time( 'mysql' );
		$entry     = "[{$timestamp}] [{$level}] {$message}\n";

		// WordPress debug log (requires WP_DEBUG_LOG = true)
		if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			error_log( $entry );
		}

		// Dedicated theme log at wp-content/jhu-uwpt-errors.log
		$log_file = WP_CONTENT_DIR . '/jhu-uwpt-errors.log';
		if ( is_writable( dirname( $log_file ) ) ) {
			// Cap file at 1 MB — rotate on write
			if ( file_exists( $log_file ) && filesize( $log_file ) > 1048576 ) {
				@rename( $log_file, $log_file . '.1' );
			}
			@error_log( $entry, 3, $log_file );
		}
	}
}

/* ==========================================================================
   2. Custom error handler — catch warnings / notices when WP_DEBUG is off
   ========================================================================== */

if ( ! defined( 'JHU_UWPT_ERROR_HANDLER_LOADED' ) ) {
	define( 'JHU_UWPT_ERROR_HANDLER_LOADED', true );

	/**
	 * Custom error handler.
	 *
	 * When WP_DEBUG is on, WordPress's own handler already displays these.
	 * When WP_DEBUG is off, we silently log them so they never leak to visitors.
	 */
	function jhu_uwpt_error_handler( $errno, $errstr, $errfile, $errline ) {
		// Respect the current error reporting level — don't handle what the
		// system is configured to suppress.
		if ( ! ( error_reporting() & $errno ) ) {
			return false;
		}

		$levels = array(
			E_WARNING           => 'WARNING',
			E_NOTICE            => 'NOTICE',
			E_USER_WARNING      => 'USER_WARNING',
			E_USER_NOTICE       => 'USER_NOTICE',
			E_STRICT            => 'STRICT',
			E_DEPRECATED        => 'DEPRECATED',
			E_USER_DEPRECATED   => 'USER_DEPRECATED',
		);

		$level = isset( $levels[ $errno ] ) ? $levels[ $errno ] : "UNKNOWN ({$errno})";
		$file  = str_replace( array( '\\', '/' ), DIRECTORY_SEPARATOR, $errfile );

		jhu_uwpt_log_error( "{$errstr} in {$file}:{$errline}", $level );

		// Return true so PHP's built-in handler doesn't also log it.
		return true;
	}

	set_error_handler( 'jhu_uwpt_error_handler' );
}

/* ==========================================================================
   3. Shutdown handler — catch PHP fatal errors
   ========================================================================== */

if ( ! defined( 'JHU_UWPT_SHUTDOWN_HANDLER_LOADED' ) ) {
	define( 'JHU_UWPT_SHUTDOWN_HANDLER_LOADED', true );

	/**
	 * Registered via register_shutdown_function. Runs at the very end of every
	 * request, even after a fatal error. Checks error_get_last() for fatals
	 * and attempts to serve a branded 500 page if output hasn't started.
	 */
	function jhu_uwpt_shutdown_handler() {
		$last = error_get_last();
		if ( ! $last ) {
			return;
		}

		$fatal_types = array( E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR );
		if ( ! in_array( $last['type'], $fatal_types, true ) ) {
			return;
		}

		// Log the fatal.
		$levels = array(
			E_ERROR         => 'FATAL',
			E_PARSE         => 'PARSE_ERROR',
			E_CORE_ERROR    => 'CORE_ERROR',
			E_COMPILE_ERROR => 'COMPILE_ERROR',
		);
		$level = isset( $levels[ $last['type'] ] ) ? $levels[ $last['type'] ] : 'FATAL';
		jhu_uwpt_log_error(
			"{$last['message']} in {$last['file']}:{$last['line']}",
			$level
		);

		// If no output has been sent yet and we're not in the admin, serve the
		// 500 template so the visitor sees a branded page instead of a blank screen.
		if ( ! headers_sent() && ! is_admin() ) {
			status_header( 500 );
			nocache_headers();

			$template = locate_template( '500.php' );
			if ( $template ) {
				include $template;
			}
		}
	}

	register_shutdown_function( 'jhu_uwpt_shutdown_handler' );
}

/* ==========================================================================
   4. Database error handler
   ========================================================================== */

if ( ! function_exists( 'jhu_uwpt_check_db_errors' ) ) {
	/**
	 * Check for database errors on every page load and log them.
	 * Hooked on 'shutdown' so $wpdb->last_error is fully populated.
	 */
	function jhu_uwpt_check_db_errors() {
		global $wpdb;
		if ( ! empty( $wpdb->last_error ) ) {
			jhu_uwpt_log_error(
				"Database error: {$wpdb->last_error} | Query: " . ( isset( $wpdb->last_query ) ? $wpdb->last_query : '(unknown)' ),
				'DB'
			);

			// On the front end, show a friendly 500 page.
			if ( ! is_admin() && ! wp_doing_ajax() && ! headers_sent() ) {
				status_header( 500 );
				nocache_headers();

				echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">';
				echo '<title>Database Error</title>';
				echo '<style>body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0;background:#f5f5f5;color:#333}.box{text-align:center;max-width:500px;padding:2rem}.box h1{font-size:1.5rem;margin-bottom:1rem}.box p{color:#666;line-height:1.6}.box a{display:inline-block;margin-top:1.5rem;padding:.6rem 1.5rem;background:#002D72;color:#fff;text-decoration:none;border-radius:4px}.box a:hover{background:#004AAD}</style>';
				echo '</head><body><div class="box">';
				echo '<h1>Database Connection Issue</h1>';
				echo '<p>We\'re having trouble connecting to the database. Our team has been notified. Please try again in a few minutes.</p>';
				echo '<p style="font-size:.85rem;color:#999;margin-top:1rem">If this persists, please contact the site administrator.</p>';
				echo '<a href="' . esc_url( home_url( '/' ) ) . '">Back to Home</a>';
				echo '</div></body></html>';
				exit;
			}
		}
	}
	add_action( 'shutdown', 'jhu_uwpt_check_db_errors' );
}

/* ==========================================================================
   5. Front-end JS error boundary
   ========================================================================== */

if ( ! function_exists( 'jhu_uwpt_js_error_boundary' ) ) {
	/**
	 * Inject a small inline script via wp_footer that catches uncaught JS errors
	 * and shows a dismissible notice bar at the top of the page.
	 */
	function jhu_uwpt_js_error_boundary() {
		// Don't inject in the admin — WP admin already handles its own JS errors.
		if ( is_admin() ) {
			return;
		}
		?>
		<script>
		(function(){
			function showNotice(msg){
				if(document.getElementById('jhu-js-error-notice')) return;
				var bar=document.createElement('div');
				bar.id='jhu-js-error-notice';
				bar.setAttribute('role','alert');
				bar.style.cssText='position:fixed;top:0;left:0;right:0;z-index:99999;padding:12px 48px 12px 16px;background:#d32f2f;color:#fff;font-size:14px;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;display:flex;align-items:center;gap:12px;box-shadow:0 2px 8px rgba(0,0,0,.2)';
				bar.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span><strong>Something went wrong.</strong> '+msg+' If this keeps happening, please <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#fff;text-decoration:underline">contact the site administrator</a>.</span>';
				var close=document.createElement('button');
				close.innerHTML='&times;';
				close.setAttribute('aria-label','Dismiss');
				close.style.cssText='position:absolute;right:12px;background:none;border:none;color:#fff;font-size:20px;cursor:pointer;padding:0 4px;line-height:1';
				close.onclick=function(){bar.remove()};
				bar.appendChild(close);
				document.body.appendChild(bar);
			}
			function isBenign(reason){
				var name = reason && reason.name ? String(reason.name) : '';
				var msg = '';
				if (reason && typeof reason === 'object' && reason.message) msg = String(reason.message);
				else if (typeof reason === 'string') msg = reason;
				else if (reason) msg = String(reason);
				// Ignore browser/extension/navigation/view-transition noise.
				if (name === 'AbortError') return true;
				if (/transition was skipped|message channel closed|The user aborted a request|ResizeObserver loop/i.test(msg)) return true;
				return false;
			}
			window.onerror=function(msg,src,line){
				if (isBenign(msg)) return;
				showNotice(String(msg || 'A script error occurred.'));
			};
			window.addEventListener('unhandledrejection',function(e){
				var reason = e && e.reason;
				if (isBenign(reason)) return;
				// Only surface actionable failures; avoid noisy generic banner for unknown async rejections.
				var msg = (reason && reason.message) ? String(reason.message) : '';
				if (/failed to fetch|networkerror|load failed/i.test(msg)) {
					showNotice('A background request failed.');
					return;
				}
				// Suppress unknown/unactionable rejections to prevent false-positive banners.
			});
		})();
		</script>
		<?php
	}
	add_action( 'wp_footer', 'jhu_uwpt_js_error_boundary' );
}

/* ==========================================================================
   6. AJAX error helper for frontend fetch calls
   ========================================================================== */

if ( ! function_exists( 'jhu_uwpt_ajax_error_helper' ) ) {
	/**
	 * Enqueue a small helper script that wraps jQuery's AJAX with a global
	 * error handler. Shows the JS error boundary notice on AJAX failures.
	 *
	 * Only loaded on the front end, not in the admin.
	 */
	function jhu_uwpt_ajax_error_helper() {
		if ( is_admin() ) {
			return;
		}
		?>
		<script>
		(function(){
			if(typeof jQuery==='undefined') return;
			jQuery(document).ajaxError(function(e, xhr){
				if(xhr.status===0) return;
				var bar=document.getElementById('jhu-js-error-notice');
				if(bar) return;
				var notice=document.createElement('div');
				notice.id='jhu-js-error-notice';
				notice.setAttribute('role','alert');
				notice.style.cssText='position:fixed;top:0;left:0;right:0;z-index:99999;padding:12px 48px 12px 16px;background:#d32f2f;color:#fff;font-size:14px;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;display:flex;align-items:center;gap:12px;box-shadow:0 2px 8px rgba(0,0,0,.2)';
				notice.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span><strong>Server issue.</strong> A request to the server failed. Please try again or <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#fff;text-decoration:underline">contact the site administrator</a>.</span>';
				var close=document.createElement('button');
				close.innerHTML='&times;';
				close.setAttribute('aria-label','Dismiss');
				close.style.cssText='position:absolute;right:12px;background:none;border:none;color:#fff;font-size:20px;cursor:pointer;padding:0 4px;line-height:1';
				close.onclick=function(){notice.remove()};
				notice.appendChild(close);
				document.body.appendChild(notice);
			});
		})();
		</script>
		<?php
	}
	add_action( 'wp_footer', 'jhu_uwpt_ajax_error_helper' );
}
