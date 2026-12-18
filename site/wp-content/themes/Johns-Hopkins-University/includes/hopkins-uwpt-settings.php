<?php
/**
 * Hopkins Admin Hub Settings
 *
 * Theme-administration hub registered by the Johns Hopkins Universal parent
 * theme, so every child theme inherits it automatically.
 *
 * Children can disable or extend it:
 *   add_filter( 'jhu_enable_uwpt_settings', '__return_false' );  // disable
 *   add_filter( 'jhu_uwpt_settings_pages', 'my_pages' );          // add/remove page links
 *   add_filter( 'jhu_uwpt_setup_callbacks', 'my_setup' );         // replace setup run by the button
 */

if ( ! apply_filters( 'jhu_enable_uwpt_settings', true ) ) {
	return;
}

/* ========== MENU AND SUBMENUS ========== */
if ( ! function_exists( 'jhu_uwpt_settings_admin_menu' ) ) {
	function jhu_uwpt_settings_admin_menu() {
		add_menu_page(
			'Hopkins Admin Hub Settings',
			'Hopkins Admin Hub Settings',
			'manage_options',
			'jhu-uwpt-settings',
			'jhu_uwpt_settings_render',
			'dashicons-admin-generic',
			3
		);

		$pages = apply_filters( 'jhu_uwpt_settings_pages', array(
			'site-profile'        => 'Site Profile',
			'display-settings'    => 'Display Settings',
			'post-tiles-settings' => 'Post Tiles Settings',
		) );

		foreach ( $pages as $page_path => $label ) {
			$page = get_page_by_path( $page_path, '', 'page' );
			if ( $page && isset( $page->ID ) ) {
				add_submenu_page(
					'jhu-uwpt-settings',
					$label,
					$label,
					'manage_options',
					'post.php?post=' . $page->ID . '&action=edit',
					'__return_false'
				);
			}
		}
	}
	add_action( 'admin_menu', 'jhu_uwpt_settings_admin_menu' );
}

/* ========== RE-RUN THEME SETUP ========== */
if ( ! function_exists( 'jhu_uwpt_settings_handle_rerun' ) ) {
	function jhu_uwpt_settings_handle_rerun() {
		if ( ! isset( $_GET['jhu_uwpt_rerun_setup'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		check_admin_referer( 'jhu_uwpt_rerun_setup' );

		// Pages only, idempotent. Option resets (permalinks, tagline, category/tag bases,
		// comment defaults) run once on activation and are deliberately NOT re-applied here.
		// jhu_uwpt_ensure_default_pages() is defined in the parent theme (Johns-Hopkins-Universal).
		if ( is_callable( 'jhu_uwpt_ensure_default_pages' ) ) {
			call_user_func( 'jhu_uwpt_ensure_default_pages' );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=jhu-uwpt-settings&jhu_uwpt_setup_rerun=1' ) );
		exit;
	}
	add_action( 'admin_init', 'jhu_uwpt_settings_handle_rerun' );
}

/* ========== SUCCESS NOTICE AFTER RE-RUN ========== */
if ( ! function_exists( 'jhu_uwpt_settings_admin_notices' ) ) {
	function jhu_uwpt_settings_admin_notices() {
		if ( isset( $_GET['jhu_uwpt_setup_rerun'] ) && isset( $_GET['page'] ) && 'jhu-uwpt-settings' === $_GET['page'] ) {
			echo '<div class="notice notice-success is-dismissible"><p>Theme setup has been re-run. Missing pages were recreated.</p></div>';
		}
	}
	add_action( 'admin_notices', 'jhu_uwpt_settings_admin_notices' );
}

/* ========== RELOCATE ADMIN NOTICES INTO THE HUB MAIN COLUMN ========== */
if ( ! function_exists( 'jhu_uwpt_hub_capture_notices_start' ) ) {
	function jhu_uwpt_hub_capture_notices_start() {
		if ( jhu_uwpt_is_hub_page() ) {
			ob_start();
		}
	}
	add_action( 'admin_notices', 'jhu_uwpt_hub_capture_notices_start', 1 );
}

if ( ! function_exists( 'jhu_uwpt_hub_capture_notices_end' ) ) {
	function jhu_uwpt_hub_capture_notices_end() {
		if ( jhu_uwpt_is_hub_page() ) {
			$GLOBALS['jhu_uwpt_hub_notices'] = (string) ob_get_clean();
		}
	}
	add_action( 'all_admin_notices', 'jhu_uwpt_hub_capture_notices_end', PHP_INT_MAX );
}

if ( ! function_exists( 'jhu_uwpt_hub_notices_html' ) ) {
	function jhu_uwpt_hub_notices_html() {
		return isset( $GLOBALS['jhu_uwpt_hub_notices'] ) ? $GLOBALS['jhu_uwpt_hub_notices'] : '';
	}
}

/* ========== GLOBAL ADMIN SKIN HOOKS ========== */
if ( ! function_exists( 'jhu_uwpt_is_hub_page' ) ) {
	function jhu_uwpt_is_hub_page() {
		if ( ! isset( $_GET['page'] ) ) {
			return false;
		}
		$page = sanitize_text_field( wp_unslash( $_GET['page'] ) );
		return in_array( $page, array( 'jhu-uwpt-settings', 'jhu-uwpt-themes', 'jhu-uwpt-sites', 'jhu-uwpt-users', 'jhu-uwpt-site-profile', 'jhu-uwpt-display-settings', 'jhu-uwpt-post-tiles' ), true );
	}
}

if ( ! function_exists( 'jhu_uwpt_admin_theme_head' ) ) {
	function jhu_uwpt_admin_theme_head() {
		// Set theme before any CSS paints, mirroring the Adminator template.
		echo '<script>!function(){try{var t=localStorage.getItem("dash26-theme"),e=window.matchMedia("(prefers-color-scheme: dark)").matches;document.documentElement.setAttribute("data-theme",t||(e?"dark":"light"))}catch(t){document.documentElement.setAttribute("data-theme","light")}}()</script>';
	}
	add_action( 'admin_head', 'jhu_uwpt_admin_theme_head', 1 );
}

if ( ! function_exists( 'jhu_uwpt_admin_body_class' ) ) {
	function jhu_uwpt_admin_body_class( $classes ) {
		$classes .= ' adminator-theme';
		if ( jhu_uwpt_is_hub_page() ) {
			$classes .= ' adminator-hub';
		}
		if ( jhu_uwpt_shell_active() ) {
			$classes .= ' adminator-shell';
		}
		return $classes;
	}
	add_filter( 'admin_body_class', 'jhu_uwpt_admin_body_class' );
}

if ( ! function_exists( 'jhu_uwpt_login_body_class' ) ) {
	function jhu_uwpt_login_body_class( $classes ) {
		if ( 'wp-login.php' === $GLOBALS['pagenow'] ) {
			$classes[] = 'adminator-theme';
		}
		return $classes;
	}
	add_filter( 'body_class', 'jhu_uwpt_login_body_class' );
}

if ( ! function_exists( 'jhu_uwpt_uwpt_asset_paths' ) ) {
	function jhu_uwpt_uwpt_asset_paths() {
		$dir = get_template_directory() . '/includes/uwpt-admin';
		$uri = get_template_directory_uri() . '/includes/uwpt-admin';
		return array(
			'dir' => $dir,
			'uri' => $uri,
		);
	}
}

if ( ! function_exists( 'jhu_uwpt_admin_assets' ) ) {
	function jhu_uwpt_admin_assets( $hook ) {
		$paths = jhu_uwpt_uwpt_asset_paths();
		$gver = file_exists( $paths['dir'] . '/admin-global.css' ) ? filemtime( $paths['dir'] . '/admin-global.css' ) : '1';
		$gjs  = file_exists( $paths['dir'] . '/admin-global.js' ) ? filemtime( $paths['dir'] . '/admin-global.js' ) : '1';
		$jsver = file_exists( $paths['dir'] . '/hub.js' ) ? filemtime( $paths['dir'] . '/hub.js' ) : '1';

		wp_enqueue_style( 'jhu-uwpt-admin-global', $paths['uri'] . '/admin-global.css', array(), $gver );
		wp_enqueue_script( 'jhu-uwpt-admin-global', $paths['uri'] . '/admin-global.js', array(), $gjs, true );

		if ( jhu_uwpt_shell_active() ) {
			$sver = file_exists( $paths['dir'] . '/shell.css' ) ? filemtime( $paths['dir'] . '/shell.css' ) : '1';
			wp_enqueue_style( 'jhu-uwpt-shell', $paths['uri'] . '/shell.css', array( 'jhu-uwpt-admin-global' ), $sver );
		}

		wp_enqueue_script( 'jhu-uwpt-hub', $paths['uri'] . '/hub.js', array(), $jsver, true );

		if ( ! jhu_uwpt_is_hub_page() ) {
			return;
		}
		$css_ver = file_exists( $paths['dir'] . '/style.css' ) ? filemtime( $paths['dir'] . '/style.css' ) : '1';

		wp_enqueue_style( 'jhu-uwpt-admin', $paths['uri'] . '/style.css', array( 'jhu-uwpt-admin-global' ), $css_ver );

		wp_localize_script( 'jhu-uwpt-hub', 'JHU_UWPT', array() );
	}
	add_action( 'admin_enqueue_scripts', 'jhu_uwpt_admin_assets' );
}

if ( ! function_exists( 'jhu_uwpt_admin_bar_toggle' ) ) {
	function jhu_uwpt_admin_bar_toggle( $wp_admin_bar ) {
		if ( ! is_admin() ) {
			return;
		}
		$sun  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="15" height="15"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>';
		$moon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="15" height="15"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>';
		$wp_admin_bar->add_node( array(
			'id'     => 'jhu-uwpt-theme-toggle',
			'parent' => 'top-secondary',
			'title'  => $moon,
			'href'   => '#',
			'meta'   => array(
				'title' => 'Toggle theme (light / dark)',
				'class' => 'jhu-uwpt-theme-toggle',
			),
		) );
	}
	add_action( 'admin_bar_menu', 'jhu_uwpt_admin_bar_toggle', 999 );
}

if ( ! function_exists( 'jhu_uwpt_login_head' ) ) {
	function jhu_uwpt_login_head() {
		echo '<script>!function(){try{var t=localStorage.getItem("dash26-theme"),e=window.matchMedia("(prefers-color-scheme: dark)").matches;document.documentElement.setAttribute("data-theme",t||(e?"dark":"light"))}catch(t){document.documentElement.setAttribute("data-theme","light")}}()</script>';
	}
	add_action( 'login_head', 'jhu_uwpt_login_head', 1 );
}

if ( ! function_exists( 'jhu_uwpt_login_assets' ) ) {
	function jhu_uwpt_login_assets() {
		$paths = jhu_uwpt_uwpt_asset_paths();
		$gver = file_exists( $paths['dir'] . '/admin-global.css' ) ? filemtime( $paths['dir'] . '/admin-global.css' ) : '1';
		$gjs  = file_exists( $paths['dir'] . '/admin-global.js' ) ? filemtime( $paths['dir'] . '/admin-global.js' ) : '1';
		wp_enqueue_style( 'jhu-uwpt-admin-global', $paths['uri'] . '/admin-global.css', array(), $gver );
		wp_enqueue_script( 'jhu-uwpt-admin-global', $paths['uri'] . '/admin-global.js', array(), $gjs, true );
	}
	add_action( 'login_enqueue_scripts', 'jhu_uwpt_login_assets' );
}

/* ========== GLOBAL ADMIN SHELL ========== */

if ( ! function_exists( 'jhu_uwpt_shell_active' ) ) {
	function jhu_uwpt_shell_active() {
		if ( jhu_uwpt_is_hub_page() ) {
			return false;
		}
		if ( is_network_admin() ) {
			return false;
		}
		if ( isset( $GLOBALS['pagenow'] ) && 'customize.php' === $GLOBALS['pagenow'] ) {
			return false;
		}
		return true;
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_href' ) ) {
	function jhu_uwpt_shell_href( $file, $url = '' ) {
		if ( ! empty( $url ) ) {
			return $url;
		}
		if ( false !== strpos( (string) $file, 'http' ) ) {
			return $file;
		}
		if ( false === strpos( (string) $file, '.php' ) ) {
			return admin_url( 'admin.php?page=' . $file );
		}
		return admin_url( $file );
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_icon' ) ) {
	function jhu_uwpt_shell_icon( $slug ) {
		$map = array(
			'index.php'             => 'dashboard',
			'edit.php'              => 'file',
			'edit.php?post_type=page' => 'page',
			'upload.php'            => 'image',
			'link-manager.php'      => 'edit',
			'edit-comments.php'     => 'chat',
			'themes.php'            => 'palette',
			'plugins.php'           => 'plug',
			'users.php'             => 'user',
			'options-general.php'   => 'gear',
			'options-writing.php'   => 'edit',
			'options-reading.php'   => 'eye',
			'options-discussion.php'=> 'chat',
			'options-media.php'     => 'image',
			'options-permalink.php' => 'edit',
			'options-privacy.php'   => 'alert',
			'tools.php'             => 'gear',
			'import.php'            => 'arrow',
			'export.php'            => 'arrow',
			'update-core.php'       => 'arrow',
			'profile.php'           => 'user',
			'nav-menus.php'         => 'layers',
			'widgets.php'           => 'palette',
			'customize.php'         => 'palette',
			'revision.php'          => 'alert',
		);
		if ( isset( $map[ $slug ] ) ) {
			return $map[ $slug ];
		}
		$clean = preg_replace( '/[?&=].*$/', '', (string) $slug );
		if ( isset( $map[ $clean ] ) ) {
			return $map[ $clean ];
		}
		return 'page';
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_nav_items' ) ) {
	function jhu_uwpt_shell_nav_items() {
		global $menu, $submenu, $parent_file, $submenu_file;

		$current_top = isset( $parent_file ) ? $parent_file : '';
		$current_sub = isset( $submenu_file ) ? $submenu_file : '';
		if ( '' === $current_sub ) {
			$current_sub = isset( $GLOBALS['pagenow'] ) ? $GLOBALS['pagenow'] : '';
		}
		if ( '' === $current_sub ) {
			$current_sub = $current_top;
		}
		$current_edit = 0;
		if ( isset( $GLOBALS['pagenow'] ) && 'post.php' === $GLOBALS['pagenow'] && isset( $_GET['post'] ) ) {
			$current_edit = (int) $_GET['post'];
		}

		$updates      = function_exists( 'wp_get_update_data' ) ? wp_get_update_data() : array( 'counts' => array() );
		$plugin_count = isset( $updates['counts']['plugins'] ) ? (int) $updates['counts']['plugins'] : 0;
		$total_count  = isset( $updates['counts']['total'] ) ? (int) $updates['counts']['total'] : 0;

		$strip_count = function ( $t ) {
			return preg_replace( '/\s*\d[\d\.,\s]*$/', '', $t );
		};

		$section_of = array(
			'index.php'                  => 'WordPress',
			'edit.php'                   => 'WordPress',
			'edit.php?post_type=page'    => 'WordPress',
			'edit.php?post_type=product' => 'WordPress',
			'upload.php'                 => 'WordPress',
			'link-manager.php'           => 'WordPress',
			'edit-comments.php'          => 'WordPress',
			'themes.php'                 => 'Manage',
			'nav-menus.php'              => 'Manage',
			'widgets.php'                => 'Manage',
			'plugins.php'                => 'Manage',
			'users.php'                  => 'Manage',
			'tools.php'                  => 'Manage',
			'import.php'                 => 'Manage',
			'export.php'                 => 'Manage',
			'options-general.php'        => 'Manage',
			'options-writing.php'        => 'Manage',
			'options-reading.php'        => 'Manage',
			'options-discussion.php'     => 'Manage',
			'options-media.php'          => 'Manage',
			'options-permalink.php'      => 'Manage',
			'options-privacy.php'        => 'Manage',
			'profile.php'                => 'Manage',
			'edit.php?post_type=post-tiles-1'  => 'Hopkins Admin Hub',
			'edit.php?post_type=post-tiles-2'  => 'Hopkins Admin Hub',
			'edit.php?post_type=post-tiles-3'  => 'Hopkins Admin Hub',
			'edit.php?post_type=post-tiles-4'  => 'Hopkins Admin Hub',
			'edit.php?post_type=team'          => 'Hopkins Admin Hub',
			'edit.php?post_type=event-calendar'=> 'Hopkins Admin Hub',
		);
		$order    = array( 'Hopkins Admin Hub', 'WordPress', 'Manage' );
		$sections = array();
		foreach ( $order as $label ) {
			$sections[ $label ] = array( 'label' => $label, 'items' => array() );
		}

		foreach ( (array) $menu as $item ) {
			$title = isset( $item[0] ) ? trim( wp_strip_all_tags( $item[0] ) ) : '';
			if ( '' === $title ) {
				continue;
			}
			$file = isset( $item[2] ) ? $item[2] : '';
			if ( '' === $file || 0 === strpos( (string) $file, 'separator' ) ) {
				continue;
			}
			if ( 'plugins.php' === $file ) {
				$title = $strip_count( $title );
			}
			if ( isset( $item[1] ) && ! current_user_can( $item[1] ) ) {
				continue;
			}

			// Hub menu: Hub Overview group whose children are the hub's settings pages.
			if ( 'jhu-uwpt-settings' === $file ) {
				$hub_children = array();
				$is_open      = false;
				if ( isset( $submenu[ $file ] ) && is_array( $submenu[ $file ] ) ) {
					foreach ( $submenu[ $file ] as $child ) {
						$ctitle = isset( $child[0] ) ? trim( wp_strip_all_tags( $child[0] ) ) : '';
						$cfile  = isset( $child[2] ) ? $child[2] : '';
						if ( '' === $ctitle || '' === $cfile || 'jhu-uwpt-settings' === $cfile ) {
							continue;
						}
						if ( isset( $child[1] ) && ! current_user_can( $child[1] ) ) {
							continue;
						}
						$cactive = ( $current_sub === $cfile );
						if ( ! $cactive && $current_sub === $current_top ) {
							$cactive = ( $current_top === $cfile );
						}
						if ( ! $cactive && preg_match( '/[?&]post=(\d+)/', (string) $cfile, $m ) && (int) $m[1] === $current_edit ) {
							$cactive = true;
						}
						if ( $cactive ) {
							$is_open = true;
						}
						$hub_children[] = array(
							'title'  => $ctitle,
							'href'   => jhu_uwpt_shell_href( $cfile ),
							'active' => $cactive,
							'badge'  => '',
						);
					}
				}
				$sections['Hopkins Admin Hub']['items'][] = array(
					'title'    => __( 'Hub Overview', 'johns-hopkins-universal' ),
					'icon'     => 'dashboard',
					'href'     => admin_url( 'admin.php?page=jhu-uwpt-settings' ),
					'children' => $hub_children,
					'active'   => ( $current_top === $file || $current_sub === $file ),
					'open'     => $is_open,
					'badge'    => '',
				);
				continue;
			}

			$children = array();
			$is_open  = false;
			if ( isset( $submenu[ $file ] ) && is_array( $submenu[ $file ] ) ) {
				foreach ( $submenu[ $file ] as $child ) {
					$ctitle = isset( $child[0] ) ? trim( wp_strip_all_tags( $child[0] ) ) : '';
					if ( '' === $ctitle ) {
						continue;
					}
					$cfile = isset( $child[2] ) ? $child[2] : '';
					if ( '' === $cfile ) {
						continue;
					}
					if ( 'update-core.php' === $cfile ) {
						$ctitle = $strip_count( $ctitle );
					}
					if ( isset( $child[1] ) && ! current_user_can( $child[1] ) ) {
						continue;
					}
					$cactive = ( $current_sub === $cfile );
					if ( ! $cactive && $current_sub === $current_top ) {
						$cactive = ( $current_top === $cfile );
					}
					$children[] = array(
						'title'  => $ctitle,
						'href'   => jhu_uwpt_shell_href( $cfile ),
						'active' => $cactive,
						'badge'  => ( 'update-core.php' === $cfile ) ? (string) $total_count : '',
					);
					if ( $cactive ) {
						$is_open = true;
					}
				}
			}

			$is_active = ( $current_top === $file || $current_sub === $file );

			$href = ! empty( $children ) ? $children[0]['href'] : jhu_uwpt_shell_href( $file );

			$label = isset( $section_of[ $file ] ) ? $section_of[ $file ] : ( 0 === strpos( (string) $file, 'edit.php?post_type=' ) ? 'WordPress' : 'Manage' );
			if ( ! isset( $sections[ $label ] ) ) {
				$sections[ $label ] = array( 'label' => $label, 'items' => array() );
			}

			$sections[ $label ]['items'][] = array(
				'title'    => $title,
				'icon'     => jhu_uwpt_shell_icon( $file ),
				'href'     => $href,
				'children' => $children,
				'active'   => $is_active,
				'open'     => $is_open,
				'badge'    => ( 'plugins.php' === $file ) ? (string) $plugin_count : '',
			);
		}

		$sections = array_values( array_filter( $sections, function ( $s ) {
			return ! empty( $s['items'] );
		} ) );

		return $sections;
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_palette_items' ) ) {
	function jhu_uwpt_shell_palette_items() {
		global $menu, $submenu;

		$items = array();

		foreach ( (array) $menu as $item ) {
			$title = isset( $item[0] ) ? trim( wp_strip_all_tags( $item[0] ) ) : '';
			$file  = isset( $item[2] ) ? $item[2] : '';
			if ( '' === $title || 0 === strpos( (string) $file, 'separator' ) ) {
				continue;
			}
			$items[] = array(
				'label'   => $title,
				'section' => 'Menu',
				'href'    => jhu_uwpt_shell_href( $file ),
			);
			if ( isset( $submenu[ $file ] ) && is_array( $submenu[ $file ] ) ) {
				foreach ( $submenu[ $file ] as $child ) {
					$ctitle = isset( $child[0] ) ? trim( wp_strip_all_tags( $child[0] ) ) : '';
					if ( '' === $ctitle ) {
						continue;
					}
					$cfile = isset( $child[2] ) ? $child[2] : '';
					if ( '' === $cfile ) {
						continue;
					}
					$items[] = array(
						'label'   => $title . ' → ' . $ctitle,
						'section' => $title,
						'href'    => jhu_uwpt_shell_href( $cfile ),
					);
				}
			}
		}

		return $items;
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_crumbs' ) ) {
	function jhu_uwpt_shell_crumbs() {
		$crumbs = array(
			array(
				'text' => __( 'Admin', 'johns-hopkins-universal' ),
				'href' => null,
			),
		);

		if ( function_exists( 'get_current_screen' ) ) {
			$screen = get_current_screen();
			if ( $screen && method_exists( $screen, 'is_block_editor' ) && $screen->is_block_editor() ) {
				$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$post    = $post_id ? get_post( $post_id ) : null;
				$type    = ( $post && $post->post_type ) ? $post->post_type : 'post';
				$pto     = get_post_type_object( $type );
				$label   = ( $pto && $pto->labels && ! empty( $pto->labels->name ) ) ? $pto->labels->name : ucfirst( $type );
				$list_url = ( 'post' === $type ) ? admin_url( 'edit.php' ) : admin_url( 'edit.php?post_type=' . $type );

				$crumbs[] = array( 'text' => $label, 'href' => $list_url );
				$crumbs[] = array(
					'text' => $post ? get_the_title( $post ) : get_admin_page_title(),
					'href' => null,
				);
				return $crumbs;
			}
		}

		$crumbs[] = array(
			'text' => get_admin_page_title(),
			'href' => null,
		);

		return $crumbs;
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_sidebar' ) ) {
	function jhu_uwpt_shell_sidebar() {
		$nav      = jhu_uwpt_shell_nav_items();
		$user     = wp_get_current_user();
		$display  = $user->display_name ? $user->display_name : $user->user_login;
		$role     = $user->roles ? $user->roles[0] : 'administrator';
		$initials = jhu_uwpt_user_initials();
		ob_start();
		?>
		<aside class="d-sidebar" data-shell-sidebar>
			<div class="brand">
					<img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/JHU_logo_white.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
			</div>

			<?php foreach ( $nav as $section ) : ?>
				<nav class="nav-section">
					<div class="nav-label"><?php echo esc_html( $section['label'] ); ?></div>
					<?php foreach ( $section['items'] as $item ) : ?>
						<?php if ( ! empty( $item['children'] ) ) : ?>
							<div class="nav-item-group<?php echo $item['open'] ? ' is-expanded' : ''; ?>" data-nav-group<?php echo $item['open'] ? ' data-nav-expanded="1"' : ''; ?>>
								<a class="nav-link<?php echo $item['active'] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $item['href'] ); ?>" data-nav-toggle>
									<svg viewBox="0 0 24 24"><?php echo jhu_uwpt_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
									<span><?php echo esc_html( $item['title'] ); ?></span>
									<?php if ( '' !== (string) $item['badge'] ) : ?><span class="nav-badge"><?php echo esc_html( $item['badge'] ); ?></span><?php endif; ?>
									<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m9 18 6-6-6-6"/></svg>
								</a>
								<div class="nav-submenu">
									<?php foreach ( $item['children'] as $child ) : ?>
										<a<?php echo $child['active'] ? ' class="is-active"' : ''; ?> href="<?php echo esc_url( $child['href'] ); ?>"><?php echo esc_html( $child['title'] ); ?><?php if ( '' !== (string) $child['badge'] ) : ?><span class="nav-badge"><?php echo esc_html( $child['badge'] ); ?></span><?php endif; ?></a>
									<?php endforeach; ?>
								</div>
							</div>
						<?php else : ?>
							<a class="nav-link<?php echo $item['active'] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $item['href'] ); ?>">
								<svg viewBox="0 0 24 24"><?php echo jhu_uwpt_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
								<span><?php echo esc_html( $item['title'] ); ?></span>
								<?php if ( '' !== (string) $item['badge'] ) : ?><span class="nav-badge"><?php echo esc_html( $item['badge'] ); ?></span><?php endif; ?>
							</a>
						<?php endif; ?>
					<?php endforeach; ?>
				</nav>
			<?php endforeach; ?>

			<div class="sidebar-footer">
				<div class="workspace">
					<div class="workspace-avatar"><?php echo esc_html( $initials ); ?></div>
					<div class="workspace-text">
						<div class="workspace-name"><?php echo esc_html( $display ); ?></div>
						<div class="workspace-role"><?php echo esc_html( $role ); ?></div>
					</div>
					<svg class="workspace-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m7 9 5-5 5 5"/><path d="m7 15 5 5 5-5"/></svg>
				</div>
			</div>
		</aside>
		<?php
		return ob_get_clean();
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_topbar' ) ) {
	function jhu_uwpt_shell_topbar() {
		$crumbs = jhu_uwpt_shell_crumbs();
		$hold   = get_comments( array( 'status' => 'hold', 'count' => true ) );
		$recent = get_comments( array( 'number' => 3, 'status' => 'hold' ) );
		if ( empty( $recent ) ) {
			$recent = get_comments( array( 'number' => 3, 'status' => 'approve' ) );
		}
		$user     = wp_get_current_user();
		$display  = $user->display_name ? $user->display_name : $user->user_login;
		$initials = jhu_uwpt_user_initials();
		ob_start();
		?>
		<header class="d-topbar">
			<div class="crumbs">
				<button class="hamburger" data-drawer-open aria-label="Open navigation">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				</button>
				<?php $c = count( $crumbs ); foreach ( $crumbs as $i => $crumb ) : $last = ( $i === $c - 1 ); ?>
					<?php if ( $i > 0 ) : ?><svg class="sep" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg><?php endif; ?>
					<?php if ( $last ) : ?><span class="current"><?php echo esc_html( $crumb['text'] ); ?></span>
					<?php elseif ( $crumb['href'] ) : ?><a href="<?php echo esc_url( $crumb['href'] ); ?>"><?php echo esc_html( $crumb['text'] ); ?></a>
					<?php else : ?><span><?php echo esc_html( $crumb['text'] ); ?></span><?php endif; ?>
				<?php endforeach; ?>
			</div>
			<div class="topbar-actions">
				<button class="cmd" data-palette-open>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
					<span>Search...</span>
					<kbd class="kbd">Ctrl K</kbd>
				</button>

				<div class="dd-wrap">
					<button class="icon-btn" data-dropdown aria-label="Notifications">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'bell' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
						<?php if ( $hold ) : ?><span class="count danger"><?php echo esc_html( $hold > 9 ? '9+' : $hold ); ?></span><?php endif; ?>
					</button>
					<div class="dd-menu" role="menu">
						<div class="dd-head"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'bell' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg> Notifications</div>
						<div class="dd-list">
							<?php if ( empty( $recent ) ) : ?>
								<div class="dd-item"><div class="dd-body"><div class="dd-text">No notifications yet.</div></div></div>
							<?php else : ?>
								<?php foreach ( $recent as $c ) : $cpost = get_post( $c->comment_post_ID ); ?>
									<a class="dd-item" href="<?php echo esc_url( admin_url( 'comment.php?action=editcomment&c=' . $c->comment_ID ) ); ?>">
										<div class="dd-avatar a<?php echo esc_attr( ( (int) $c->comment_ID % 3 ) + 1 ); ?>"><?php echo esc_html( jhu_uwpt_user_initials() ); ?></div>
										<div class="dd-body">
											<div class="dd-text"><strong><?php echo esc_html( $c->comment_author ); ?></strong> commented on <em><?php echo esc_html( $cpost ? $cpost->post_title : '' ); ?></em></div>
											<div class="dd-time"><?php echo esc_html( jhu_uwpt_relative_time( $c->comment_date_gmt ) ); ?></div>
										</div>
									</a>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
						<a class="dd-footer" href="<?php echo esc_url( admin_url( 'edit-comments.php' ) ); ?>">View all comments <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
					</div>
				</div>

				<button class="icon-btn" id="themeToggle" aria-label="Toggle theme"></button>

				<div class="dd-wrap">
					<div class="avatar" data-dropdown tabindex="0" role="button" aria-label="Account menu"><?php echo esc_html( $initials ); ?></div>
					<div class="dd-menu dd-profile" role="menu">
						<div class="dd-profile-head">
							<div class="dd-profile-name"><?php echo esc_html( $display ); ?></div>
							<div class="dd-profile-email"><?php echo esc_html( $user->user_email ); ?></div>
						</div>
						<a class="dd-menu-item" href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
							My Profile
						</a>
						<a class="dd-menu-item" href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'gear' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
							Settings
						</a>
						<div class="dd-divider"></div>
						<a class="dd-menu-item danger" href="<?php echo esc_url( wp_logout_url( admin_url() ) ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'logout' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
							Logout
						</a>
					</div>
				</div>
			</div>
		</header>
		<?php
		return ob_get_clean();
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_palette' ) ) {
	function jhu_uwpt_shell_palette() {
		$items = jhu_uwpt_shell_palette_items();
		ob_start();
		?>
		<div class="palette-backdrop" aria-hidden="true">
			<div class="palette-modal" role="dialog" aria-modal="true" aria-label="Command palette">
				<div class="palette-input-row">
					<svg viewBox="0 0 24 24" class="palette-icon" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="m21 21-4.3-4.3" fill="none" stroke="currentColor" stroke-width="2"/></svg>
					<input class="palette-input" type="text" placeholder="Search pages, actions..." autocomplete="off" spellcheck="false">
					<kbd class="palette-esc">esc</kbd>
				</div>
				<div class="palette-results" role="listbox">
					<?php foreach ( $items as $p ) : ?>
						<div class="palette-result" data-href="<?php echo esc_url( $p['href'] ); ?>" data-search="<?php echo esc_attr( strtolower( $p['label'] . ' ' . $p['section'] ) ); ?>" role="option" aria-selected="false">
							<span class="palette-result-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'page' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span>
							<span class="palette-result-label"><?php echo esc_html( $p['label'] ); ?></span>
							<span class="palette-result-section"><?php echo esc_html( $p['section'] ); ?></span>
						</div>
					<?php endforeach; ?>
					<div class="palette-empty">No results</div>
				</div>
				<div class="palette-foot">
					<span><kbd>↑</kbd><kbd>↓</kbd> navigate</span>
					<span><kbd>↵</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
}

if ( ! function_exists( 'jhu_uwpt_shell_open' ) ) {
	function jhu_uwpt_shell_open() {
		if ( ! jhu_uwpt_shell_active() ) {
			return;
		}
		echo '<div class="shell" data-shell-build="7k">';
		echo jhu_uwpt_shell_sidebar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<aside class="nav-panel" data-nav-panel aria-hidden="true"></aside>';
		echo '<div class="main">';
		echo jhu_uwpt_shell_topbar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	add_action( 'in_admin_header', 'jhu_uwpt_shell_open' );
}

if ( ! function_exists( 'jhu_uwpt_shell_close' ) ) {
	function jhu_uwpt_shell_close() {
		if ( ! jhu_uwpt_shell_active() ) {
			return;
		}
		echo '</div>'; // .main
		echo '</div>'; // .shell
	}
	add_action( 'in_admin_footer', 'jhu_uwpt_shell_close' );
}

if ( ! function_exists( 'jhu_uwpt_shell_overlays' ) ) {
	function jhu_uwpt_shell_overlays() {
		if ( ! jhu_uwpt_shell_active() ) {
			return;
		}
		echo jhu_uwpt_shell_palette(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<div class="drawer-backdrop" data-drawer-backdrop aria-hidden="true"></div>';
	}
	add_action( 'admin_footer', 'jhu_uwpt_shell_overlays' );
}

/* ========== HELPERS ========== */
if ( ! function_exists( 'jhu_uwpt_user_initials' ) ) {
	function jhu_uwpt_user_initials( $user = null ) {
		if ( ! $user ) {
			$user = wp_get_current_user();
		}
		$first = $user->user_firstname ? mb_substr( $user->user_firstname, 0, 1 ) : '';
		$last  = $user->user_lastname ? mb_substr( $user->user_lastname, 0, 1 ) : '';
		if ( $first && $last ) {
			return strtoupper( $first . $last );
		}
		$name  = $user->display_name ? $user->display_name : 'Admin';
		$init  = '';
		$parts = preg_split( '/\s+/', trim( $name ) );
		foreach ( array_slice( $parts, 0, 2 ) as $part ) {
			$init .= mb_substr( $part, 0, 1 );
		}
		return strtoupper( $init ? $init : 'A' );
	}
}

if ( ! function_exists( 'jhu_uwpt_icon' ) ) {
	function jhu_uwpt_icon( $name ) {
		$icons = array(
			'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>',
			'file'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h8M8 9h2"/>',
			'page'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>',
			'image'     => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
			'layers'    => '<path d="m12 2 10 6-10 6L2 8z"/><path d="m2 16 10 6 10-6"/>',
			'chat'      => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
			'gear'      => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
			'user'      => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
			'palette'   => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="5"/>',
			'plug'      => '<path d="M9 2v4M15 2v4M9 6h6v3a3 3 0 0 1-3 3v0a3 3 0 0 1-3-3z"/><path d="M12 12v10"/>',
			'search'    => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
			'plus'      => '<path d="M12 5v14M5 12h14"/>',
			'bell'      => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
			'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
			'edit'      => '<path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/>',
			'eye'       => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
			'alert'     => '<path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>',
			'check'     => '<path d="M20 6 9 17l-5-5"/>',
			'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
		);
		if ( isset( $icons[ $name ] ) ) {
			return $icons[ $name ];
		}
		return $icons['file'];
	}
}

if ( ! function_exists( 'jhu_uwpt_settings_pages_list' ) ) {
	function jhu_uwpt_settings_pages_list() {
		return apply_filters( 'jhu_uwpt_settings_pages', array(
			'site-profile'        => 'Site Profile',
			'display-settings'    => 'Display Settings',
			'post-tiles-settings' => 'Post Tiles Settings',
		) );
	}
}

if ( ! function_exists( 'jhu_uwpt_palette_items' ) ) {
	function jhu_uwpt_palette_items() {
		$items = array(
			array( 'label' => 'Hub Overview', 'section' => 'Hopkins Admin Hub', 'href' => admin_url( 'admin.php?page=jhu-uwpt-settings' ) ),
		);
		foreach ( jhu_uwpt_settings_pages_list() as $path => $label ) {
			$page = get_page_by_path( $path, '', 'page' );
			if ( $page && isset( $page->ID ) ) {
				$items[] = array( 'label' => $label, 'section' => 'Settings Pages', 'href' => get_edit_post_link( $page->ID, 'url' ) );
			}
		}
		$items = array_merge( $items, array(
			array( 'label' => 'Posts', 'section' => 'WordPress', 'href' => admin_url( 'edit.php' ) ),
			array( 'label' => 'Media Library', 'section' => 'WordPress', 'href' => admin_url( 'upload.php' ) ),
			array( 'label' => 'Pages', 'section' => 'WordPress', 'href' => admin_url( 'edit.php?post_type=page' ) ),
			array( 'label' => 'Comments', 'section' => 'WordPress', 'href' => admin_url( 'edit-comments.php' ) ),
			array( 'label' => 'Appearance', 'section' => 'Manage', 'href' => admin_url( 'themes.php' ) ),
			array( 'label' => 'Plugins', 'section' => 'Manage', 'href' => admin_url( 'plugins.php' ) ),
			array( 'label' => 'Users', 'section' => 'Manage', 'href' => admin_url( 'users.php' ) ),
			array( 'label' => 'General Settings', 'section' => 'Manage', 'href' => admin_url( 'options-general.php' ) ),
		) );
		return $items;
	}
}

if ( ! function_exists( 'jhu_uwpt_relative_time' ) ) {
	function jhu_uwpt_relative_time( $date_str ) {
		$ts = strtotime( $date_str );
		if ( ! $ts ) {
			return '';
		}
		$diff = human_time_diff( $ts, current_time( 'timestamp' ) );
		return $ts > current_time( 'timestamp' ) ? $diff . ' from now' : $diff . ' ago';
	}
}

/* ========== RENDER ========== */
if ( ! function_exists( 'jhu_uwpt_settings_render' ) ) {
	function jhu_uwpt_settings_render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$user         = wp_get_current_user();
		$display_name = $user->display_name ? $user->display_name : __( 'Administrator', 'johns-hopkins-universal' );
		$initials     = jhu_uwpt_user_initials( $user );

		$parent_theme = wp_get_theme( get_template() );
		$active_theme = wp_get_theme();
		$is_child     = ( get_stylesheet() !== get_template() );

		$pages      = jhu_uwpt_settings_pages_list();
		$palette    = jhu_uwpt_palette_items();
		$rerun_url  = wp_nonce_url( admin_url( 'admin.php?page=jhu-uwpt-settings&jhu_uwpt_rerun_setup=1' ), 'jhu_uwpt_rerun_setup' );

		$hold_comments   = (int) get_comments( array( 'status' => 'hold', 'count' => true ) );
		$recent_comments = get_comments( array( 'number' => 3, 'status' => 'hold' ) );
		if ( empty( $recent_comments ) ) {
			$recent_comments = get_comments( array( 'number' => 3, 'status' => 'approve' ) );
		}

		$status = array(
			'Gravity Forms active'           => class_exists( 'GFCommon' ),
			'Advanced Custom Fields active'  => function_exists( 'get_field' ),
			'GF license key set'             => ( defined( 'GF_LICENSE_KEY' ) && GF_LICENSE_KEY ),
			'GF reCAPTCHA keys set'          => ( defined( 'GF_RECAPTCHA_PUBLIC_KEY' ) && defined( 'GF_RECAPTCHA_PRIVATE_KEY' ) && GF_RECAPTCHA_PUBLIC_KEY && GF_RECAPTCHA_PRIVATE_KEY ),
			'Child admin-style override'     => file_exists( get_stylesheet_directory() . '/assets/css/admin-style.css' ),
			'Child editor-style override'    => file_exists( get_stylesheet_directory() . '/assets/css/editor-style.css' ),
		);
		?>
		<div class="shell" data-shell-build="7k">

			<?php echo jhu_uwpt_shell_sidebar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<aside class="nav-panel" data-nav-panel aria-hidden="true"></aside>

			<div class="main">
				<header class="d-topbar">
					<div class="crumbs">
						<button class="hamburger" data-drawer-open aria-label="Open navigation">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
						</button>
						<span>Workspace</span>
						<svg class="sep" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
						<span class="current">Hopkins Admin Hub</span>
					</div>
					<div class="topbar-actions">
						<button class="cmd" data-palette-open>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
							<span>Search...</span>
							<kbd class="kbd">Ctrl K</kbd>
						</button>

						<div class="dd-wrap">
							<button class="icon-btn" data-dropdown aria-label="Notifications">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'bell' ); ?></svg>
								<?php if ( $hold_comments ) : ?><span class="count danger"><?php echo esc_html( $hold_comments > 9 ? '9+' : $hold_comments ); ?></span><?php endif; ?>
							</button>
							<div class="dd-menu" role="menu">
								<div class="dd-head"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'bell' ); ?></svg> Notifications</div>
								<div class="dd-list">
									<?php if ( empty( $recent_comments ) ) : ?>
										<div class="dd-item"><div class="dd-body"><div class="dd-text">No notifications yet.</div></div></div>
									<?php else : ?>
										<?php foreach ( $recent_comments as $c ) : $cpost = get_post( $c->comment_post_ID ); ?>
											<a class="dd-item" href="<?php echo esc_url( admin_url( 'comment.php?action=editcomment&c=' . $c->comment_ID ) ); ?>">
												<div class="dd-avatar a<?php echo esc_attr( ( (int) $c->comment_ID % 3 ) + 1 ); ?>"><?php echo esc_html( jhu_uwpt_user_initials() ); ?></div>
												<div class="dd-body">
													<div class="dd-text"><strong><?php echo esc_html( $c->comment_author ); ?></strong> commented on <em><?php echo esc_html( $cpost ? $cpost->post_title : '' ); ?></em></div>
													<div class="dd-time"><?php echo esc_html( jhu_uwpt_relative_time( $c->comment_date_gmt ) ); ?></div>
												</div>
											</a>
										<?php endforeach; ?>
									<?php endif; ?>
								</div>
								<a class="dd-footer" href="<?php echo esc_url( admin_url( 'edit-comments.php' ) ); ?>">View all comments <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
							</div>
						</div>

						<button class="icon-btn" id="themeToggle" aria-label="Toggle theme"></button>

						<div class="dd-wrap">
							<div class="avatar" data-dropdown tabindex="0" role="button" aria-label="Account menu"><?php echo esc_html( $initials ); ?></div>
							<div class="dd-menu dd-profile" role="menu">
								<div class="dd-profile-head">
									<div class="dd-profile-name"><?php echo esc_html( $display_name ); ?></div>
									<div class="dd-profile-email"><?php echo esc_html( $user->user_email ); ?></div>
								</div>
								<a class="dd-menu-item" href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'user' ); ?></svg>
									My Profile
								</a>
								<a class="dd-menu-item" href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'gear' ); ?></svg>
									Settings
								</a>
								<div class="dd-divider"></div>
								<a class="dd-menu-item danger" href="<?php echo esc_url( wp_logout_url( admin_url() ) ); ?>">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'logout' ); ?></svg>
									Logout
								</a>
							</div>
						</div>
					</div>
				</header>

				<?php echo jhu_uwpt_hub_notices_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

				<main class="content">
					<section class="hero">
						<div class="hero-text">
							<span class="eyebrow" data-hub-date></span>
							<h1 class="hero-title">Hub Overview</h1>
							<p class="hero-sub">Manage the <?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> theme settings pages, check your environment, and run theme setup.</p>
						</div>
					</section>

					<div class="grid">

						<?php foreach ( $pages as $path => $label ) : $page = get_page_by_path( $path, '', 'page' ); $pill_cls = array( 'publish' => 'publish', 'draft' => 'draft', 'pending' => 'pending', 'private' => 'private', 'future' => 'future', 'trash' => 'trash' ); ?>
							<section class="card" style="grid-column:span 4">
								<div class="card-head">
									<div class="card-title-wrap">
										<span class="eyebrow">Settings page</span>
										<h2 class="card-title"><?php echo esc_html( $label ); ?></h2>
									</div>
									<?php if ( $page && isset( $page->ID ) ) : ?>
										<span class="hub-pill <?php echo esc_attr( isset( $pill_cls[ $page->post_status ] ) ? $pill_cls[ $page->post_status ] : 'draft' ); ?>"><?php echo esc_html( $page->post_status ); ?></span>
									<?php else : ?>
										<span class="hub-pill trash">missing</span>
									<?php endif; ?>
								</div>
								<?php if ( $page && isset( $page->ID ) ) : ?>
									<div class="hub-page-row">
										<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'page' ); ?></svg></div>
										<div class="hub-page-body">
											<div class="hub-page-title">Template</div>
											<div class="hub-page-meta"><?php echo esc_html( get_page_template_slug( $page->ID ) ? get_page_template_slug( $page->ID ) : 'page.php' ); ?></div>
										</div>
									</div>
									<div class="hub-page-row">
										<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'file' ); ?></svg></div>
										<div class="hub-page-body">
											<div class="hub-page-title">Last modified</div>
											<div class="hub-page-meta"><?php echo esc_html( jhu_uwpt_relative_time( $page->post_modified_gmt ) ); ?></div>
										</div>
									</div>
									<div class="hub-page-row">
										<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'layers' ); ?></svg></div>
										<div class="hub-page-body">
											<div class="hub-page-title">Page ID</div>
											<div class="hub-page-meta">#<?php echo esc_html( $page->ID ); ?></div>
										</div>
									</div>
									<div style="display:flex;gap:8px;margin-top:auto;padding-top:14px">
										<a class="btn btn--primary" href="<?php echo esc_url( get_edit_post_link( $page->ID, 'url' ) ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?php echo jhu_uwpt_icon( 'edit' ); ?></svg> Open settings</a>
										<a class="btn btn--ghost" href="<?php echo esc_url( get_permalink( $page->ID ) ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?php echo jhu_uwpt_icon( 'eye' ); ?></svg> View page</a>
									</div>
								<?php else : ?>
									<div class="hub-page-meta" style="margin:2px;line-height:1.6">Missing — run theme setup to create this page.</div>
									<div style="display:flex;gap:8px;margin-top:auto;padding-top:14px">
										<a class="btn btn--primary" href="<?php echo esc_url( $rerun_url ); ?>" onclick="return confirm('Re-run theme setup? Existing pages are kept, missing ones are recreated.');">Run theme setup</a>
									</div>
								<?php endif; ?>
							</section>
						<?php endforeach; ?>

						<section class="col-6 card">
							<div class="card-head">
								<div class="card-title-wrap">
									<span class="eyebrow">Environment</span>
									<h2 class="card-title">Status checks</h2>
								</div>
								<span class="card-action">WP <?php echo esc_html( get_bloginfo( 'version' ) ); ?></span>
							</div>
							<div class="hub-status-list">
								<?php foreach ( $status as $label => $ok ) : ?>
									<div class="hub-status-item">
										<span class="hub-status-icon <?php echo $ok ? 'ok' : 'warn'; ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><?php echo $ok ? jhu_uwpt_icon( 'check' ) : '<path d="M18 6 6 18M6 6l12 12"/>'; ?></svg></span>
										<span class="hub-status-label"><?php echo esc_html( $label ); ?></span>
										<span class="hub-pill <?php echo $ok ? 'publish' : 'trash'; ?>"><?php echo $ok ? 'Ok' : 'Attention'; ?></span>
									</div>
								<?php endforeach; ?>
								<div class="hub-status-item">
									<span class="hub-status-icon ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><?php echo jhu_uwpt_icon( 'check' ); ?></svg></span>
									<span class="hub-status-label">Theme active</span>
									<span class="hub-pill publish">v<?php echo esc_html( $active_theme->get( 'Version' ) ); ?></span>
								</div>
							</div>
						</section>

						<section class="col-6 card">
							<div class="card-head">
								<div class="card-title-wrap">
									<span class="eyebrow">Maintenance</span>
									<h2 class="card-title">Theme setup</h2>
								</div>
								<span class="card-action"><?php echo $is_child ? 'Child theme' : 'Standalone theme'; ?></span>
							</div>
							<div class="hub-page-row">
								<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'layers' ); ?></svg></div>
								<div class="hub-page-body">
									<div class="hub-page-title"><?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> <span style="color:var(--t-light)">v<?php echo esc_html( $parent_theme->get( 'Version' ) ); ?></span></div>
									<div class="hub-page-meta">Parent theme · provides this hub and the theme setup</div>
								</div>
							</div>
							<?php if ( $is_child ) : ?>
								<div class="hub-page-row">
									<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'user' ); ?></svg></div>
									<div class="hub-page-body">
										<div class="hub-page-title"><?php echo esc_html( $active_theme->get( 'Name' ) ); ?> <span style="color:var(--t-light)">v<?php echo esc_html( $active_theme->get( 'Version' ) ); ?></span></div>
										<div class="hub-page-meta">Active child theme</div>
									</div>
								</div>
							<?php endif; ?>
							<p class="hub-page-meta" style="margin:6px 2px 14px;line-height:1.6">Creates or repairs the default pages (Home, Contact, Site Profile, Display Settings, Post Tiles Settings, Event Calendar) if missing and restores them if deleted; existing pages are left as they are. Does not reset permalink or other site options. Safe to run more than once.</p>
							<div>
								<a class="btn btn--ghost" href="<?php echo esc_url( $rerun_url ); ?>" onclick="return confirm('Re-run theme setup? Existing pages are kept, missing ones are recreated.');">Re-run theme setup</a>
							</div>
						</section>

					</div>
				</main>

				<footer class="d-footer">
					<div>Hopkins Admin Hub · Site Hub · Powered by the <?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> parent theme</div>
					<div class="d-footer-meta">
						<span>v<?php echo esc_html( $active_theme->get( 'Version' ) ); ?></span>
						<span>WP <?php echo esc_html( get_bloginfo( 'version' ) ); ?></span>
					</div>
				</footer>
			</div>
		</div>

		<div class="palette-backdrop" aria-hidden="true">
			<div class="palette-modal" role="dialog" aria-modal="true" aria-label="Command palette">
				<div class="palette-input-row">
					<svg viewBox="0 0 24 24" class="palette-icon" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="m21 21-4.3-4.3" fill="none" stroke="currentColor" stroke-width="2"/></svg>
					<input class="palette-input" type="text" placeholder="Search pages, actions..." autocomplete="off" spellcheck="false">
					<kbd class="palette-esc">esc</kbd>
				</div>
				<div class="palette-results" role="listbox">
					<?php foreach ( $palette as $p ) : ?>
						<div class="palette-result" data-href="<?php echo esc_url( $p['href'] ); ?>" data-search="<?php echo esc_attr( strtolower( $p['label'] . ' ' . $p['section'] ) ); ?>" role="option" aria-selected="false">
							<span class="palette-result-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'file' ); ?></svg></span>
							<span class="palette-result-label"><?php echo esc_html( $p['label'] ); ?></span>
							<span class="palette-result-section"><?php echo esc_html( $p['section'] ); ?></span>
						</div>
					<?php endforeach; ?>
					<div class="palette-empty">No results</div>
				</div>
				<div class="palette-foot">
					<span><kbd>↑</kbd><kbd>↓</kbd> navigate</span>
					<span><kbd>↵</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
	}
}
