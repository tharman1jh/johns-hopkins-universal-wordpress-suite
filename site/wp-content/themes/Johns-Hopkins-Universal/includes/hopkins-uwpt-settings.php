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
 *
 * Table of Contents
 * â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
 *  I.  Core Setup â€” Menu registration, re-run handler, ACF form hooks
 *  II. Hub Settings Pages â€” ACF form rendering inside hub shell
 * III. Hopkins Themes â€” Theme management page (action, notice, render)
 *  IV. Network Sites â€” Multisite site management (action, notice, render)
 *   V. Network Users â€” Multisite user management (action, notice, render)
 *  VI. Admin Skin & Shell â€” Hub shell chrome, navigation, and layout
 * VII. View As Role â€” Super admin role simulation
 *VIII. Helpers â€” Utility functions
 *  IX. Dashboard Overview â€” Hub overview page render
 */

if ( ! apply_filters( 'jhu_enable_uwpt_settings', true ) ) {
	return;
}

/* â•â•â• I. CORE SETUP â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* â”€â”€ Multisite Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_hub_url' ) ) {
	function jhu_uwpt_hub_url( $page = 'jhu-uwpt-settings' ) {
		$base = is_network_admin() ? network_admin_url( 'admin.php' ) : admin_url( 'admin.php' );
		return add_query_arg( 'page', $page, $base );
	}
}

if ( ! function_exists( 'jhu_uwpt_hub_admin_url' ) ) {
	function jhu_uwpt_hub_admin_url( $path = '' ) {
		if ( is_network_admin() ) {
			return network_admin_url( $path );
		}
		return admin_url( $path );
	}
}

/* â”€â”€ Menu and Submenus â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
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

		$hub_settings_slugs = array(
			'site-profile'        => 'jhu-uwpt-site-profile',
			'display-settings'    => 'jhu-uwpt-display-settings',
			'post-tiles-settings' => 'jhu-uwpt-post-tiles',
		);

		foreach ( $pages as $page_path => $label ) {
			$page = get_page_by_path( $page_path, '', 'page' );
			if ( $page && isset( $page->ID ) ) {
				$slug = isset( $hub_settings_slugs[ $page_path ] ) ? $hub_settings_slugs[ $page_path ] : $page_path;
				add_submenu_page(
					'jhu-uwpt-settings',
					$label,
					$label,
					'manage_options',
					$slug,
					'jhu_uwpt_settings_page_render'
				);
			}
		}

		add_submenu_page(
			'jhu-uwpt-settings',
			'Hopkins Themes',
			'Hopkins Themes',
			'manage_options',
			'jhu-uwpt-themes',
			'jhu_uwpt_themes_render'
		);

		if ( is_multisite() && current_user_can( 'manage_network' ) ) {
			add_submenu_page(
				'jhu-uwpt-settings',
				'Network Sites',
				'Network Sites',
				'manage_network',
				'jhu-uwpt-sites',
				'jhu_uwpt_sites_render'
			);

			add_submenu_page(
				'jhu-uwpt-settings',
				'Network Users',
				'Network Users',
				'manage_network_users',
				'jhu-uwpt-users',
				'jhu_uwpt_network_users_render'
			);
		}
	}
	add_action( 'admin_menu', 'jhu_uwpt_settings_admin_menu' );
	add_action( 'network_admin_menu', 'jhu_uwpt_settings_admin_menu' );
}

/* â”€â”€ Re-run Theme Setup â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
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

		wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-settings&jhu_uwpt_setup_rerun=1' ) );
		exit;
	}
	add_action( 'admin_init', 'jhu_uwpt_settings_handle_rerun' );
	add_action( 'network_admin_init', 'jhu_uwpt_settings_handle_rerun' );
}

/* â”€â”€ Success Notice After Re-run â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_settings_admin_notices' ) ) {
	function jhu_uwpt_settings_admin_notices() {
		if ( isset( $_GET['jhu_uwpt_setup_rerun'] ) && isset( $_GET['page'] ) && 'jhu-uwpt-settings' === $_GET['page'] ) {
			echo '<div class="notice notice-success is-dismissible"><p>Theme setup has been re-run. Missing pages were recreated.</p></div>';
		}
	}
	add_action( 'admin_notices', 'jhu_uwpt_settings_admin_notices' );
	add_action( 'network_admin_notices', 'jhu_uwpt_settings_admin_notices' );
}

/* â”€â”€ ACF Form Head for Settings Pages â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_settings_page_acf_head' ) ) {
	function jhu_uwpt_settings_page_acf_head() {
		if ( ! isset( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$hub_pages = array( 'jhu-uwpt-site-profile', 'jhu-uwpt-display-settings', 'jhu-uwpt-post-tiles' );
		if ( in_array( $_GET['page'], $hub_pages, true ) && function_exists( 'acf_form_head' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			acf_form_head();
		}
	}
	add_action( 'admin_init', 'jhu_uwpt_settings_page_acf_head' );
}

/* â•â•â• II. HUB SETTINGS PAGES â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   ACF form rendering inside hub shell for site profile, display,
   and post tiles settings.
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* â”€â”€ Settings Page Render (hub shell + ACF form) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_settings_page_render' ) ) {
	function jhu_uwpt_settings_page_render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$page_slug = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$config = array(
			'jhu-uwpt-site-profile' => array(
				'path'         => 'site-profile',
				'label'        => 'Site Profile',
				'description'  => 'Configure your site identity and contact details. These settings control the footer contact block (address, email, phone, LinkedIn) and team member display sorting across the site.',
				'field_groups' => array( 'group_62502f8e6a76b', 'group_62502f8e6a87c' ),
				'icon'         => 'user',
				'crumb'        => 'Site Profile',
			),
			'jhu-uwpt-display-settings' => array(
				'path'         => 'display-settings',
				'label'        => 'Display Settings',
				'description'  => 'Control how your site looks to visitors. Set the homepage banner size and image, configure the call-to-action button, and show or hide the Contact button in the header.',
				'field_groups' => array( 'group_6595c75969d28', 'group_6595c5229970d' ),
				'icon'         => 'eye',
				'crumb'        => 'Display Settings',
			),
			'jhu-uwpt-post-tiles' => array(
				'path'         => 'post-tiles-settings',
				'label'        => 'Post Tiles Settings',
				'description'  => 'Set up the four post tile groups shown on your homepage. For each group, define a title, summary text, and link to guide visitors to your latest stories and news.',
				'field_groups' => array( 'group_628fc921527b5', 'group_628fc921527b6', 'group_628fc921527b7', 'group_628fc921527b8' ),
				'icon'         => 'layers',
				'crumb'        => 'Post Tiles Settings',
			),
		);

		if ( ! isset( $config[ $page_slug ] ) ) {
			echo '<div class="wrap"><p>Unknown settings page.</p></div>';
			return;
		}

		$cfg         = $config[ $page_slug ];
		$page        = get_page_by_path( $cfg['path'], '', 'page' );
		$user        = wp_get_current_user();
		$display_name = $user->display_name ? $user->display_name : __( 'Administrator', 'johns-hopkins-universal' );
		$initials    = jhu_uwpt_user_initials( $user );
		$parent_theme = wp_get_theme( get_template() );
		$active_theme = wp_get_theme();
		$palette     = jhu_uwpt_palette_items();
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
						<a href="<?php echo esc_url( jhu_uwpt_hub_url() ); ?>">Hopkins Admin Hub</a>
						<svg class="sep" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
						<span class="current"><?php echo esc_html( $cfg['crumb'] ); ?></span>
					</div>
					<div class="topbar-actions">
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
							<span class="eyebrow"><?php echo esc_html( $parent_theme->get( 'Name' ) ); ?></span>
							<h1 class="hero-title"><?php echo esc_html( $cfg['label'] ); ?></h1>
							<p class="hero-sub"><?php echo esc_html( $cfg['description'] ); ?></p>
						</div>
						<div class="hero-actions">
							<a class="btn btn--ghost" href="<?php echo esc_url( jhu_uwpt_hub_url() ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
								Back to Hub
							</a>
						</div>
					</section>

					<?php if ( $page_slug === 'jhu-uwpt-display-settings' ) : ?>
					<div class="hub-guidance-row">
						<div class="hub-guidance-card">
							<div class="hub-guidance-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'eye' ); ?></svg></div>
							<h3 class="hub-guidance-title">Where settings appear</h3>
							<ul class="hub-guidance-list">
								<li><strong>Contact button</strong> â€” top-right of your site header, next to navigation</li>
								<li><strong>Banner image</strong> â€” homepage hero area, behind your headline text</li>
								<li><strong>CTA button</strong> â€” site header or homepage banner, depending on your choice below</li>
							</ul>
						</div>
						<div class="hub-guidance-card">
							<div class="hub-guidance-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'layers' ); ?></svg></div>
							<h3 class="hub-guidance-title">Banner sizes</h3>
							<div class="hub-guidance-sizes">
								<div class="hub-guidance-size">
									<div class="hub-guidance-size-preview large"></div>
									<div class="hub-guidance-size-label">Large</div>
									<div class="hub-guidance-size-dim">1400 Ã— 488px</div>
									<div class="hub-guidance-size-note">Full-width hero, supports CTA in banner</div>
								</div>
								<div class="hub-guidance-size">
									<div class="hub-guidance-size-preview medium"></div>
									<div class="hub-guidance-size-label">Medium</div>
									<div class="hub-guidance-size-dim">1400 Ã— 244px</div>
									<div class="hub-guidance-size-note">Compact banner, CTA header-only</div>
								</div>
							</div>
						</div>
						<div class="hub-guidance-card">
							<div class="hub-guidance-icon hub-guidance-icon--info"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg></div>
							<h3 class="hub-guidance-title">Quick tips</h3>
							<ul class="hub-guidance-list">
								<li>Changes take effect <strong>immediately</strong> on the live site</li>
								<li>Two CTA location fields may appear â€” the options change based on your banner size choice</li>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $page_slug === 'jhu-uwpt-site-profile' ) : ?>
				<div class="hub-guidance-row">
					<div class="hub-guidance-card">
						<div class="hub-guidance-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'eye' ); ?></svg></div>
						<h3 class="hub-guidance-title">Where settings appear</h3>
						<ul class="hub-guidance-list">
							<li><strong>Contact details</strong> â€” shown in the footer contact block and on the Contact page</li>
							<li><strong>Social links</strong> â€” icon links in the footer; only appear if a URL is entered</li>
							<li><strong>Team sorting</strong> â€” controls the order of team members on the Team page</li>
						</ul>
					</div>
					<div class="hub-guidance-card">
						<div class="hub-guidance-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'user' ); ?></svg></div>
						<h3 class="hub-guidance-title">Team sorting</h3>
						<ul class="hub-guidance-list">
							<li><strong>Alphabetical</strong> â€” team members are sorted by last name automatically</li>
							<li><strong>Custom order</strong> â€” go to <strong>Team Members</strong> in the left admin menu and drag posts to reorder them</li>
						</ul>
					</div>
					<div class="hub-guidance-card">
						<div class="hub-guidance-icon hub-guidance-icon--info"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'alert' ); ?></svg></div>
						<h3 class="hub-guidance-title">Quick tips</h3>
						<ul class="hub-guidance-list">
							<li>Changes take effect <strong>immediately</strong> on the live site</li>
							<li>Leave a social field <strong>empty</strong> to hide that icon from the footer</li>
						</ul>
					</div>
				</div>
				<?php endif; ?>

				<?php if ( $page_slug === 'jhu-uwpt-post-tiles' ) : ?>
				<div class="hub-guidance-row">
					<div class="hub-guidance-card">
						<div class="hub-guidance-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'layers' ); ?></svg></div>
						<h3 class="hub-guidance-title">What are post tiles?</h3>
						<ul class="hub-guidance-list">
							<li>Post tiles are <strong>card grids</strong> on your homepage that link to your latest posts</li>
							<li>Each tile group pulls from its own <strong>custom post type</strong> (Post Tiles 1, 2, 3, 4)</li>
							<li>The <strong>"View All" button</strong> links visitors to a full listing page for that group</li>
						</ul>
					</div>
					<div class="hub-guidance-card">
						<div class="hub-guidance-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'edit' ); ?></svg></div>
						<h3 class="hub-guidance-title">How to set up a tile group</h3>
						<ul class="hub-guidance-list">
							<li><strong>1.</strong> Set a title (e.g., "News & Stories") and a URL slug for the listing page</li>
							<li><strong>2.</strong> Go to the matching <strong>Post Tiles</strong> post type in the left admin menu</li>
							<li><strong>3.</strong> Add posts with a title, excerpt, and featured image</li>
						</ul>
					</div>
					<div class="hub-guidance-card">
						<div class="hub-guidance-icon hub-guidance-icon--info"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'alert' ); ?></svg></div>
						<h3 class="hub-guidance-title">Quick tips</h3>
						<ul class="hub-guidance-list">
							<li>You can use <strong>all four</strong> tile groups or hide the ones you don't need</li>
							<li>Use <strong>Custom Order</strong> sorting to control which posts appear first</li>
							<li>The <strong>Summary</strong> field only shows on the full listing page, not the homepage</li>
						</ul>
					</div>
				</div>
				<?php endif; ?>

				<?php if ( $page && function_exists( 'acf_form' ) ) : ?>
						<?php
						$acf_group_map = array();
						foreach ( $cfg['field_groups'] as $fg_id ) {
							$fg_obj = function_exists( 'acf_get_field_group' ) ? acf_get_field_group( $fg_id ) : null;
							$fg_fields = function_exists( 'acf_get_fields' ) ? acf_get_fields( $fg_id ) : array();
							$field_keys = array();
							if ( is_array( $fg_fields ) ) {
								foreach ( $fg_fields as $f ) {
									$field_keys[] = $f['key'];
								}
							}
							$acf_group_map[ $fg_id ] = array(
								'title'  => $fg_obj ? $fg_obj['title'] : $fg_id,
								'fields' => $field_keys,
							);
						}
						?>
						<div class="hub-settings-wrap" data-acf-groups="<?php echo esc_attr( wp_json_encode( $acf_group_map ) ); ?>">
							<?php
							acf_form( array(
								'post_id'          => $page->ID,
								'post_title'       => false,
								'post_content'     => false,
								'field_groups'     => $cfg['field_groups'],
								'submit_value'     => __( 'Save Settings', 'johns-hopkins-universal' ),
								'updated_message'  => __( 'Settings saved!', 'johns-hopkins-universal' ),
							) );
							?>
						</div>
					<?php elseif ( ! $page ) : ?>
						<div class="hub-settings-wrap">
							<div class="card" style="max-width:640px;margin:0 auto">
								<div class="card-head">
									<div class="card-title-wrap">
										<span class="eyebrow">Page missing</span>
										<h2 class="card-title"><?php echo esc_html( $cfg['label'] ); ?> page not found</h2>
									</div>
								</div>
								<p class="hub-page-meta" style="margin:0 0 14px;line-height:1.6">The <?php echo esc_html( strtolower( $cfg['label'] ) ); ?> page has not been created yet. Run theme setup to recreate it.</p>
								<div>
									<a class="btn btn--primary" href="<?php echo esc_url( wp_nonce_url( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-settings&jhu_uwpt_rerun_setup=1' ), 'jhu_uwpt_rerun_setup' ) ); ?>" onclick="return confirm('Re-run theme setup? Existing pages are kept, missing ones are recreated.');">Run theme setup</a>
								</div>
							</div>
						</div>
					<?php endif; ?>

				</main>

				<footer class="d-footer">
					<div>Hopkins Admin Hub Â· <?php echo esc_html( $cfg['label'] ); ?></div>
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
					<span><kbd>â†‘</kbd><kbd>â†“</kbd> navigate</span>
					<span><kbd>â†µ</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
	}
}

/* â•â•â• III. HOPKINS THEMES â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   Theme management â€” activate, customize, or delete installed themes.
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* â”€â”€ Action Handler â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_themes_handle_action' ) ) {
	function jhu_uwpt_themes_handle_action() {
		if ( ! isset( $_GET['page'] ) || 'jhu-uwpt-themes' !== $_GET['page'] ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$action = isset( $_GET['theme_action'] ) ? sanitize_text_field( wp_unslash( $_GET['theme_action'] ) ) : '';
		$stylesheet = isset( $_GET['stylesheet'] ) ? sanitize_text_field( wp_unslash( $_GET['stylesheet'] ) ) : '';

		if ( '' === $action || '' === $stylesheet ) {
			return;
		}

		check_admin_referer( 'jhu_uwpt_theme_' . $action . '_' . $stylesheet );

		if ( 'activate' === $action ) {
			$theme = wp_get_theme( $stylesheet );
			if ( ! $theme->exists() ) {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&error=not_found' ) );
				exit;
			}
			switch_theme( $stylesheet );
			wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&activated=' . $stylesheet ) );
			exit;
		}

		if ( 'delete' === $action ) {
			if ( get_stylesheet() === $stylesheet ) {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&error=active_delete' ) );
				exit;
			}
			$theme = wp_get_theme( $stylesheet );
			if ( ! $theme->exists() ) {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&error=not_found' ) );
				exit;
			}
			// Prevent deleting a parent theme if a child is active.
			$active_parent = get_template();
			if ( $active_parent === $stylesheet ) {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&error=parent_active_child' ) );
				exit;
			}
			// Check if any installed child depends on this theme.
			$all_themes = wp_get_themes();
			foreach ( $all_themes as $child_slug => $child_theme ) {
				$child_template = $child_theme->get_template();
				if ( $child_template === $stylesheet && $child_slug !== $stylesheet ) {
					wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&error=has_children' ) );
					exit;
				}
			}
			$deleted = delete_theme( $stylesheet );
			if ( $deleted ) {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&deleted=' . $stylesheet ) );
			} else {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&error=delete_failed' ) );
			}
			exit;
		}
	}
	add_action( 'admin_init', 'jhu_uwpt_themes_handle_action' );
	add_action( 'network_admin_init', 'jhu_uwpt_themes_handle_action' );
}

/* â”€â”€ Admin Notice â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_themes_admin_notices' ) ) {
	function jhu_uwpt_themes_admin_notices() {
		if ( ! isset( $_GET['page'] ) || 'jhu-uwpt-themes' !== $_GET['page'] ) {
			return;
		}
		if ( isset( $_GET['activated'] ) ) {
			$name = wp_get_theme( sanitize_text_field( wp_unslash( $_GET['activated'] ) ) )->get( 'Name' );
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $name ) . ' has been activated.</p></div>';
		}
		if ( isset( $_GET['deleted'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>Theme has been deleted.</p></div>';
		}
		if ( isset( $_GET['error'] ) ) {
			$errors = array(
				'not_found'          => 'Theme not found.',
				'active_delete'      => 'Cannot delete the active theme.',
				'parent_active_child' => 'Cannot delete a parent theme while a child theme is active.',
				'has_children'       => 'Cannot delete a theme that has child themes installed.',
				'delete_failed'      => 'Theme deletion failed.',
			);
			$err = sanitize_text_field( wp_unslash( $_GET['error'] ) );
			$msg = isset( $errors[ $err ] ) ? $errors[ $err ] : 'An error occurred.';
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
		}
	}
	add_action( 'admin_notices', 'jhu_uwpt_themes_admin_notices' );
	add_action( 'network_admin_notices', 'jhu_uwpt_themes_admin_notices' );
}

/* â•â•â• IV. NETWORK SITES â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   Multisite site management â€” view, create, edit, delete network sites.
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* â”€â”€ Action Handler â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_sites_handle_action' ) ) {
	function jhu_uwpt_sites_handle_action() {
		if ( ! isset( $_GET['page'] ) || 'jhu-uwpt-sites' !== $_GET['page'] ) {
			return;
		}
		if ( ! is_multisite() || ! current_user_can( 'manage_network' ) ) {
			return;
		}

		$action    = isset( $_GET['site_action'] ) ? sanitize_text_field( wp_unslash( $_GET['site_action'] ) ) : '';
		$blog_id   = isset( $_GET['blog_id'] ) ? absint( $_GET['blog_id'] ) : 0;

		if ( '' === $action || 0 === $blog_id ) {
			return;
		}

		check_admin_referer( 'jhu_uwpt_site_' . $action . '_' . $blog_id );

		if ( 'switch-theme' === $action ) {
			$stylesheet = isset( $_GET['stylesheet'] ) ? sanitize_text_field( wp_unslash( $_GET['stylesheet'] ) ) : '';
			if ( '' === $stylesheet ) {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-sites&error=missing_theme' ) );
				exit;
			}
			switch_to_blog( $blog_id );
			$theme = wp_get_theme( $stylesheet );
			$valid = $theme->exists();
			restore_current_blog();
			if ( ! $valid ) {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-sites&error=theme_not_found' ) );
				exit;
			}
			switch_to_blog( $blog_id );
			switch_theme( $stylesheet );
			restore_current_blog();
			wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-sites&activated=' . $blog_id ) );
			exit;
		}

		if ( 'visit' === $action ) {
			$site = get_blog_details( $blog_id );
			if ( $site ) {
				wp_safe_redirect( $site->home );
			} else {
				wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-sites&error=not_found' ) );
			}
			exit;
		}
	}
	add_action( 'admin_init', 'jhu_uwpt_sites_handle_action' );
}

/* â”€â”€ Admin Notice â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_sites_admin_notices' ) ) {
	function jhu_uwpt_sites_admin_notices() {
		if ( ! isset( $_GET['page'] ) || 'jhu-uwpt-sites' !== $_GET['page'] ) {
			return;
		}
		if ( isset( $_GET['activated'] ) ) {
			$blog_id = absint( $_GET['activated'] );
			$site    = get_blog_details( $blog_id );
			$name    = $site ? $site->blogname : 'Site #' . $blog_id;
			echo '<div class="notice notice-success is-dismissible"><p>Theme updated for <strong>' . esc_html( $name ) . '</strong>.</p></div>';
		}
		if ( isset( $_GET['error'] ) ) {
			$errors = array(
				'not_found'       => 'Site not found.',
				'missing_theme'   => 'No theme specified.',
				'theme_not_found' => 'Theme not found.',
			);
			$err = sanitize_text_field( wp_unslash( $_GET['error'] ) );
			$msg = isset( $errors[ $err ] ) ? $errors[ $err ] : 'An error occurred.';
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
		}
	}
	add_action( 'admin_notices', 'jhu_uwpt_sites_admin_notices' );
	add_action( 'network_admin_notices', 'jhu_uwpt_sites_admin_notices' );
}

/* â•â•â• V. NETWORK USERS â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   Multisite user management â€” promote, demote, edit, or delete users.
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* â”€â”€ Action Handler â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_network_users_handle_action' ) ) {
	function jhu_uwpt_network_users_handle_action() {
		if ( ! isset( $_GET['page'] ) || 'jhu-uwpt-users' !== $_GET['page'] ) {
			return;
		}
		if ( ! is_multisite() || ! current_user_can( 'manage_network_users' ) ) {
			return;
		}

		$action  = isset( $_GET['user_action'] ) ? sanitize_text_field( wp_unslash( $_GET['user_action'] ) ) : '';
		$user_id = isset( $_GET['user_id'] ) ? absint( $_GET['user_id'] ) : 0;

		if ( '' === $action || 0 === $user_id ) {
			return;
		}

		check_admin_referer( 'jhu_uwpt_user_' . $action . '_' . $user_id );

		$user = get_userdata( $user_id );
		if ( ! $user ) {
			wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-users&error=user_not_found' ) );
			exit;
		}

		if ( 'promote' === $action ) {
			grant_super_admin( $user_id );
			wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-users&promoted=' . $user_id ) );
			exit;
		}

		if ( 'demote' === $action ) {
			revoke_super_admin( $user_id );
			wp_safe_redirect( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-users&demoted=' . $user_id ) );
			exit;
		}
	}
	add_action( 'admin_init', 'jhu_uwpt_network_users_handle_action' );
	add_action( 'network_admin_init', 'jhu_uwpt_network_users_handle_action' );
}

/* â”€â”€ Admin Notice â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_network_users_admin_notices' ) ) {
	function jhu_uwpt_network_users_admin_notices() {
		if ( ! isset( $_GET['page'] ) || 'jhu-uwpt-users' !== $_GET['page'] ) {
			return;
		}
		if ( isset( $_GET['promoted'] ) ) {
			$uid  = absint( $_GET['promoted'] );
			$user = get_userdata( $uid );
			$name = $user ? $user->display_name : 'User #' . $uid;
			echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html( $name ) . '</strong> has been promoted to Super Admin.</p></div>';
		}
		if ( isset( $_GET['demoted'] ) ) {
			$uid  = absint( $_GET['demoted'] );
			$user = get_userdata( $uid );
			$name = $user ? $user->display_name : 'User #' . $uid;
			echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html( $name ) . '</strong> has been removed from Super Admin.</p></div>';
		}
		if ( isset( $_GET['error'] ) ) {
			$errors = array(
				'user_not_found' => 'User not found.',
			);
			$err = sanitize_text_field( wp_unslash( $_GET['error'] ) );
			$msg = isset( $errors[ $err ] ) ? $errors[ $err ] : 'An error occurred.';
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
		}
	}
	add_action( 'admin_notices', 'jhu_uwpt_network_users_admin_notices' );
	add_action( 'network_admin_notices', 'jhu_uwpt_network_users_admin_notices' );
}

/* â”€â”€ Network Sites: Render â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_sites_render' ) ) {
	function jhu_uwpt_sites_render() {
		if ( ! is_multisite() || ! current_user_can( 'manage_network' ) ) {
			echo '<div class="wrap"><h1>Access denied.</h1><p>You need Super Admin privileges to manage network sites.</p></div>';
			return;
		}

		$user         = wp_get_current_user();
		$display_name = $user->display_name ? $user->display_name : __( 'Administrator', 'johns-hopkins-universal' );
		$initials     = jhu_uwpt_user_initials( $user );

		$parent_theme = wp_get_theme( get_template() );
		$active_theme = wp_get_theme();

		$sites   = get_sites( array( 'number' => 0, 'spam' => 0, 'deleted' => 0, 'archived' => 0 ) );
		$all_themes = wp_get_themes();

		$jhu_themes    = array();
		$template_name = get_template();
		foreach ( $all_themes as $slug => $theme ) {
			$is_parent    = ( $slug === $template_name );
			$is_child     = ( $theme->get_template() === $template_name );
			if ( $is_parent || $is_child ) {
				$jhu_themes[ $slug ] = $theme->get( 'Name' ) . ' (' . $theme->get( 'Version' ) . ')';
			}
		}

		$hold_comments   = (int) get_comments( array( 'status' => 'hold', 'count' => true ) );
		$recent_comments = get_comments( array( 'number' => 3, 'status' => 'hold' ) );
		if ( empty( $recent_comments ) ) {
			$recent_comments = get_comments( array( 'number' => 3, 'status' => 'approve' ) );
		}

		$palette = jhu_uwpt_palette_items();
		?>
		<div class="shell" data-shell-build="7k">
			<?php echo jhu_uwpt_shell_sidebar(); ?>
			<aside class="nav-panel" data-nav-panel aria-hidden="true"></aside>

			<div class="main">
				<header class="d-topbar">
					<div class="crumbs">
						<button class="hamburger" data-drawer-open aria-label="Open navigation">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
						</button>
						<span>Workspace</span>
						<svg class="sep" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
						<span class="current">Network Sites</span>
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

				<?php echo jhu_uwpt_hub_notices_html(); ?>

				<main class="content">
					<section class="hero">
						<div class="hero-text">
							<span class="eyebrow" data-hub-date></span>
							<h1 class="hero-title">Network Sites</h1>
							<p class="hero-sub">Manage all sites in the <?php echo esc_html( get_bloginfo( 'name' ) ); ?> multisite network.</p>
						</div>
					</section>

					<div class="grid jhu-sites-grid">
						<section class="card" style="grid-column:span 12">
							<div class="card-head">
								<div class="card-title-wrap">
									<span class="eyebrow">Network</span>
									<h2 class="card-title"><?php echo esc_html( count( $sites ) ); ?> Sites</h2>
								</div>
							</div>

							<?php if ( empty( $sites ) ) : ?>
								<p style="padding:14px 16px;color:var(--t-muted)">No sites found.</p>
							<?php else : ?>
								<div style="overflow-x:auto">
									<table class="wp-list-table widefat fixed striped" style="border:none">
										<thead>
											<tr>
												<th style="width:60px">ID</th>
												<th>Site</th>
												<th>Domain</th>
												<th>Theme</th>
												<th style="width:200px">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ( $sites as $site ) :
												$blog_id = (int) $site->blog_id;
												$site_url = get_home_url( $blog_id );
												$site_name = $site->blogname ? $site->blogname : $site->domain;
												switch_to_blog( $blog_id );
												$current_theme = wp_get_theme();
												$current_theme_name = $current_theme->get( 'Name' ) . ' (' . $current_theme->get( 'Version' ) . ')';
												$current_stylesheet = get_stylesheet();
												restore_current_blog();
											?>
												<tr>
													<td><strong><?php echo esc_html( $blog_id ); ?></strong></td>
													<td>
														<strong><?php echo esc_html( $site_name ); ?></strong>
														<?php if ( 1 === $blog_id ) : ?><span class="hub-pill publish" style="margin-left:6px">Main</span><?php endif; ?>
													</td>
													<td><a href="<?php echo esc_url( $site_url ); ?>" target="_blank"><?php echo esc_html( $site->domain . $site->path ); ?></a></td>
													<td><?php echo esc_html( $current_theme_name ); ?></td>
													<td>
														<div style="display:flex;gap:6px;flex-wrap:wrap">
															<a class="btn btn--primary" href="<?php echo esc_url( $site_url ); ?>" target="_blank" style="padding:4px 10px;font-size:12px">
																<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
																Visit
															</a>
															<a class="btn btn--ghost" href="<?php echo esc_url( network_admin_url( 'site-info.php?id=' . $blog_id ) ); ?>" target="_blank" style="padding:4px 10px;font-size:12px">
																<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
																Edit
															</a>
															<?php if ( count( $jhu_themes ) > 1 ) : ?>
																<div class="dd-wrap" style="position:relative">
																	<button class="btn btn--ghost" data-dropdown style="padding:4px 10px;font-size:12px">
																		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
																		Switch Theme
																	</button>
																	<div class="dd-menu" role="menu" style="right:0;left:auto;min-width:220px">
																		<?php foreach ( $jhu_themes as $t_slug => $t_label ) : ?>
																			<?php if ( $t_slug !== $current_stylesheet ) : ?>
																				<a class="dd-menu-item" href="<?php echo esc_url( wp_nonce_url( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-sites&site_action=switch-theme&blog_id=' . $blog_id . '&stylesheet=' . $t_slug ), 'jhu_uwpt_site_switch-theme_' . $blog_id ) ); ?>">
																					<?php echo esc_html( $t_label ); ?>
																				</a>
																			<?php endif; ?>
																		<?php endforeach; ?>
																	</div>
																</div>
															<?php endif; ?>
														</div>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
							<?php endif; ?>
						</section>
					</div>
				</main>

				<footer class="d-footer">
					<div>Hopkins Admin Hub Â· Network Sites Â· Powered by the <?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> parent theme</div>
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
					<span><kbd>â†‘</kbd><kbd>â†“</kbd> navigate</span>
					<span><kbd>â†µ</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
	}
}

/* â”€â”€ Network Users: Render â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_network_users_render' ) ) {
	function jhu_uwpt_network_users_render() {
		if ( ! is_multisite() || ! current_user_can( 'manage_network_users' ) ) {
			echo '<div class="wrap"><h1>Access denied.</h1><p>You need Super Admin privileges to manage network users.</p></div>';
			return;
		}

		$user         = wp_get_current_user();
		$display_name = $user->display_name ? $user->display_name : __( 'Administrator', 'johns-hopkins-universal' );
		$initials     = jhu_uwpt_user_initials( $user );

		$parent_theme = wp_get_theme( get_template() );
		$active_theme = wp_get_theme();

		// Get all users, default 100 per page. Simple query for now.
		$paged = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$user_query_args = array(
			'number' => 20,
			'paged'  => $paged,
		);
		if ( '' !== $search ) {
			$user_query_args['search']         = '*' . $search . '*';
			$user_query_args['search_columns'] = array( 'user_login', 'user_email', 'display_name' );
		}

		$wp_user_query = new WP_User_Query( $user_query_args );
		$users         = $wp_user_query->get_results();
		$total_users   = $wp_user_query->get_total();
		$max_pages     = $wp_user_query->get_max_num_pages();

		$super_admins = get_super_admins();

		$hold_comments   = (int) get_comments( array( 'status' => 'hold', 'count' => true ) );
		$recent_comments = get_comments( array( 'number' => 3, 'status' => 'hold' ) );
		if ( empty( $recent_comments ) ) {
			$recent_comments = get_comments( array( 'number' => 3, 'status' => 'approve' ) );
		}

		$palette = jhu_uwpt_palette_items();
		?>
		<div class="shell" data-shell-build="7k">
			<?php echo jhu_uwpt_shell_sidebar(); ?>
			<aside class="nav-panel" data-nav-panel aria-hidden="true"></aside>

			<div class="main">
				<header class="d-topbar">
					<div class="crumbs">
						<button class="hamburger" data-drawer-open aria-label="Open navigation">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
						</button>
						<span>Workspace</span>
						<svg class="sep" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
						<span class="current">Network Users</span>
					</div>
					<div class="topbar-actions">
						<button class="cmd" data-palette-open>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
							<span>Search...</span>
							<kbd class="kbd">Ctrl K</kbd>
						</button>

						<div class="dd-wrap">
							<button class="icon-btn" data-dropdown aria-label="Notifications">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'bell' ); ?>
								</svg>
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

				<?php echo jhu_uwpt_hub_notices_html(); ?>

				<main class="content">
					<section class="hero">
						<div class="hero-text">
							<span class="eyebrow" data-hub-date></span>
							<h1 class="hero-title">Network Users</h1>
							<p class="hero-sub">Manage all users in the <?php echo esc_html( get_bloginfo( 'name' ) ); ?> multisite network.</p>
						</div>
					</section>

					<!-- Guidance cards -->
					<div class="grid" style="margin-bottom:24px">
						<section class="card col-4">
							<div class="card-head">
								<span class="eyebrow">User Management</span>
								<h3 class="card-title">Super Admin Access</h3>
							</div>
							<p style="color:var(--t-muted);font-size:13px;line-height:1.6;margin:0 0 16px">Super Admins have access to the entire network â€” all sites, all settings, and the ability to manage themes and plugins. Grant this role carefully.</p>
						</section>
						<section class="card col-4">
							<div class="card-head">
								<span class="eyebrow">Roles</span>
								<h3 class="card-title">Site-Level Roles</h3>
							</div>
							<p style="color:var(--t-muted);font-size:13px;line-height:1.6;margin:0 0 16px">Each user has roles on individual sites (Editor, Author, Contributor, Subscriber). To change a user's site-level role, click the Edit link for that user.</p>
						</section>
						<section class="card col-4">
							<div class="card-head">
								<span class="eyebrow">Tips</span>
								<h3 class="card-title">Quick Actions</h3>
							</div>
							<p style="color:var(--t-muted);font-size:13px;line-height:1.6;margin:0 0 16px">Use the search bar to find users by name, email, or username. The Super Admin toggle lets you instantly grant or revoke full network access.</p>
						</section>
					</div>

					<div class="grid jhu-users-grid">
						<section class="card" style="grid-column:span 12">
							<div class="card-head">
								<div class="card-title-wrap">
									<span class="eyebrow">Network</span>
									<h2 class="card-title"><?php echo esc_html( $total_users ); ?> Users<?php if ( '' !== $search ) : ?> matching "<?php echo esc_html( $search ); ?>"<?php endif; ?></h2>
								</div>
								<div style="display:flex;gap:8px;align-items:center">
									<form method="get" style="display:flex;gap:6px;align-items:center">
										<input type="hidden" name="page" value="jhu-uwpt-users">
										<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Search users..." style="padding:6px 12px;border:1px solid var(--border);border-radius:8px;font-size:13px;background:var(--bg-input);color:var(--t-base);width:220px">
										<button type="submit" class="btn btn--primary" style="padding:6px 14px;font-size:13px">Search</button>
										<?php if ( '' !== $search ) : ?>
											<a class="btn btn--ghost" href="<?php echo esc_url( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-users' ) ); ?>" style="padding:6px 14px;font-size:13px">Clear</a>
										<?php endif; ?>
									</form>
								</div>
							</div>

							<?php if ( empty( $users ) ) : ?>
								<p style="padding:14px 16px;color:var(--t-muted)">No users found.</p>
							<?php else : ?>
								<div style="overflow-x:auto">
									<table class="wp-list-table widefat fixed striped" style="border:none">
										<thead>
											<tr>
												<th style="width:60px">ID</th>
												<th>User</th>
												<th>Email</th>
												<th>Roles</th>
												<th style="width:80px">Super Admin</th>
												<th style="width:160px">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ( $users as $u ) :
												$uid       = (int) $u->ID;
												$udata     = get_userdata( $uid );
												$is_super  = is_super_admin( $uid );
												$roles     = $udata ? $udata->roles : array();
												$role_list = ! empty( $roles ) ? implode( ', ', array_map( 'ucfirst', $roles ) ) : 'Subscriber';
												$avatar    = get_avatar_url( $uid, array( 'size' => 32 ) );
											?>
												<tr>
													<td><strong><?php echo esc_html( $uid ); ?></strong></td>
													<td>
														<div style="display:flex;align-items:center;gap:10px">
															<img src="<?php echo esc_url( $avatar ); ?>" alt="" style="width:32px;height:32px;border-radius:50%;flex-shrink:0">
															<div>
																<div style="font-weight:600;font-size:13px"><?php echo esc_html( $udata ? $udata->display_name : $u->user_login ); ?></div>
																<div style="color:var(--t-light);font-size:12px">@<?php echo esc_html( $u->user_login ); ?></div>
															</div>
														</div>
													</td>
													<td><a href="mailto:<?php echo esc_attr( $u->user_email ); ?>"><?php echo esc_html( $u->user_email ); ?></a></td>
													<td><span style="font-size:13px;color:var(--t-muted)"><?php echo esc_html( $role_list ); ?></span></td>
													<td>
														<?php if ( $is_super ) : ?>
															<span class="hub-pill publish">Super Admin</span>
														<?php else : ?>
															<span class="hub-pill draft">Regular</span>
														<?php endif; ?>
													</td>
													<td>
														<div style="display:flex;gap:6px;flex-wrap:wrap">
															<?php if ( $is_super ) : ?>
																<a class="btn btn--ghost" href="<?php echo esc_url( wp_nonce_url( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-users&user_action=demote&user_id=' . $uid ), 'jhu_uwpt_user_demote_' . $uid ) ); ?>" style="padding:4px 10px;font-size:12px;color:var(--color-danger,#dc3545)" onclick="return confirm('Remove Super Admin from this user?')">
																	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
																	Revoke
																</a>
															<?php else : ?>
																<a class="btn btn--primary" href="<?php echo esc_url( wp_nonce_url( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-users&user_action=promote&user_id=' . $uid ), 'jhu_uwpt_user_promote_' . $uid ) ); ?>" style="padding:4px 10px;font-size:12px" onclick="return confirm('Grant Super Admin to this user?')">
																	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><polyline points="20 6 9 17 4 12"/></svg>
																	Promote
																</a>
															<?php endif; ?>
														</div>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>

								<?php if ( $max_pages > 1 ) : ?>
									<div style="padding:16px;display:flex;justify-content:center;gap:4px">
										<?php for ( $i = 1; $i <= $max_pages; $i++ ) :
											$page_url = add_query_arg( array(
												'page'   => 'jhu-uwpt-users',
												'paged'  => $i,
												's'      => $search,
											), jhu_uwpt_hub_admin_url( 'admin.php' ) );
										?>
											<a class="btn <?php echo $i === $paged ? 'btn--primary' : 'btn--ghost'; ?>" href="<?php echo esc_url( $page_url ); ?>" style="padding:6px 12px;font-size:13px"><?php echo esc_html( $i ); ?></a>
										<?php endfor; ?>
									</div>
								<?php endif; ?>
							<?php endif; ?>
						</section>
					</div>
				</main>

				<footer class="d-footer">
					<div>Hopkins Admin Hub Â· Network Users Â· Powered by the <?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> parent theme</div>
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
					<span><kbd>â†‘</kbd><kbd>â†“</kbd> navigate</span>
					<span><kbd>â†µ</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
	}
}

/* â”€â”€ Hopkins Themes: Render â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
if ( ! function_exists( 'jhu_uwpt_themes_render' ) ) {
	function jhu_uwpt_themes_render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$user         = wp_get_current_user();
		$display_name = $user->display_name ? $user->display_name : __( 'Administrator', 'johns-hopkins-universal' );
		$initials     = jhu_uwpt_user_initials( $user );
		$parent_theme = wp_get_theme( get_template() );
		$active_theme = wp_get_theme();
		$palette      = jhu_uwpt_palette_items();

		$hold_comments   = (int) get_comments( array( 'status' => 'hold', 'count' => true ) );
		$recent_comments = get_comments( array( 'number' => 3, 'status' => 'hold' ) );
		if ( empty( $recent_comments ) ) {
			$recent_comments = get_comments( array( 'number' => 3, 'status' => 'approve' ) );
		}

		// Gather all installed themes, filter to only JHU themes.
		$all_themes    = wp_get_themes();
		$jhu_themes    = array();
		$template_name = get_template(); // parent theme slug

		foreach ( $all_themes as $slug => $theme ) {
			// Include if it IS the parent, a direct child, or a grandchild of a JHU theme.
			$is_parent    = ( $slug === $template_name );
			$is_child     = ( $theme->get_template() === $template_name );
			$is_jhu_child = false;
			if ( ! $is_parent && ! $is_child ) {
				// Check if grandchild: its parent is itself a child of the Universal theme.
				$parent_slug = $theme->get_template();
				$parent_theme_obj = wp_get_theme( $parent_slug );
				if ( $parent_theme_obj->exists() && $parent_theme_obj->get_template() === $template_name ) {
					$is_jhu_child = true;
				}
			}
			if ( $is_parent || $is_child || $is_jhu_child ) {
				$jhu_themes[ $slug ] = $theme;
			}
		}

		// Sort: active first, then by name.
		uasort( $jhu_themes, function ( $a, $b ) {
			$a_active = ( $a->get_stylesheet() === get_stylesheet() );
			$b_active = ( $b->get_stylesheet() === get_stylesheet() );
			if ( $a_active && ! $b_active ) return -1;
			if ( ! $a_active && $b_active ) return 1;
			return strcasecmp( $a->get( 'Name' ), $b->get( 'Name' ) );
		} );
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
						<a href="<?php echo esc_url( jhu_uwpt_hub_url( 'jhu-uwpt-settings' ) ); ?>" class="current">Hopkins Admin Hub</a>
						<svg class="sep" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
						<span class="current">Hopkins Themes</span>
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
							<h1 class="hero-title">Hopkins Themes</h1>
							<p class="hero-sub">Manage the installed Johns Hopkins themes. Activate, preview, or delete themes specific to the <?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> ecosystem.</p>
						</div>
					</section>

					<div class="grid">
						<?php foreach ( $jhu_themes as $slug => $theme ) :
							$is_active    = ( $slug === get_stylesheet() );
							$is_parent    = ( $slug === get_template() );
							$screenshot   = $theme->get_screenshot();
							$description  = $theme->get( 'Description' );
							$version      = $theme->get( 'Version' );
							$author       = $theme->get( 'Author' );
							$parent_slug  = $theme->get_template();
							$is_child     = ( $parent_slug !== $slug );
							$parent_name  = '';
							if ( $is_child ) {
								$parent_obj = wp_get_theme( $parent_slug );
								$parent_name = $parent_obj->exists() ? $parent_obj->get( 'Name' ) : $parent_slug;
							}

							$activate_url = wp_nonce_url(
								jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&theme_action=activate&stylesheet=' . $slug ),
								'jhu_uwpt_theme_activate_' . $slug
							);
							$delete_url = wp_nonce_url(
								jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-themes&theme_action=delete&stylesheet=' . $slug ),
								'jhu_uwpt_theme_delete_' . $slug
							);
							$customize_url = $is_active ? wp_customize_url( $slug ) : '';
						?>
							<section class="card jhu-theme-card" style="grid-column:span 4">
								<?php if ( $screenshot ) : ?>
									<div class="jhu-theme-screenshot">
										<a href="<?php echo esc_url( $screenshot ); ?>" target="_blank" rel="noopener">
											<img src="<?php echo esc_url( $screenshot ); ?>" alt="<?php echo esc_attr( $theme->get( 'Name' ) ); ?> screenshot" />
										</a>
										<?php if ( $is_active ) : ?>
											<span class="jhu-theme-active-badge">Active</span>
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<div class="card-head">
									<div class="card-title-wrap">
										<span class="eyebrow"><?php echo $is_parent ? 'Parent theme' : ( $is_child ? 'Child theme' : 'Theme' ); ?></span>
										<h2 class="card-title"><?php echo esc_html( $theme->get( 'Name' ) ); ?></h2>
									</div>
									<span class="hub-pill <?php echo $is_active ? 'publish' : 'draft'; ?>"><?php echo $is_active ? 'Active' : 'Inactive'; ?></span>
								</div>
								<div class="hub-page-row">
									<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'layers' ); ?></svg></div>
									<div class="hub-page-body">
										<div class="hub-page-title">Version</div>
										<div class="hub-page-meta">v<?php echo esc_html( $version ); ?></div>
									</div>
								</div>
								<?php if ( $author ) : ?>
									<div class="hub-page-row">
										<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'user' ); ?></svg></div>
										<div class="hub-page-body">
											<div class="hub-page-title">Author</div>
											<div class="hub-page-meta"><?php echo esc_html( $author ); ?></div>
										</div>
									</div>
								<?php endif; ?>
								<?php if ( $is_child && $parent_name ) : ?>
									<div class="hub-page-row">
										<div class="hub-page-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'file' ); ?></svg></div>
										<div class="hub-page-body">
											<div class="hub-page-title">Parent</div>
											<div class="hub-page-meta"><?php echo esc_html( $parent_name ); ?></div>
										</div>
									</div>
								<?php endif; ?>
								<?php if ( $description ) : ?>
									<div class="jhu-theme-desc"><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
								<?php endif; ?>
								<div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:auto;padding-top:14px">
									<?php if ( ! $is_active ) : ?>
										<a class="btn btn--primary" href="<?php echo esc_url( $activate_url ); ?>">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?php echo jhu_uwpt_icon( 'check' ); ?></svg> Activate
										</a>
									<?php endif; ?>
									<?php if ( $is_active && $customize_url ) : ?>
										<a class="btn btn--primary" href="<?php echo esc_url( $customize_url ); ?>">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?php echo jhu_uwpt_icon( 'edit' ); ?></svg> Customize
										</a>
									<?php endif; ?>
									<?php if ( ! $is_active && current_user_can( 'delete_themes' ) ) : ?>
										<a class="btn btn--danger" href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('Are you sure you want to delete <?php echo esc_attr( $theme->get( 'Name' ) ); ?>? This cannot be undone.');">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg> Delete
										</a>
									<?php endif; ?>
								</div>
							</section>
						<?php endforeach; ?>
					</div>
				</main>

				<footer class="d-footer">
					<div>Hopkins Admin Hub Â· Hopkins Themes Â· Powered by the <?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> parent theme</div>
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
					<input class="palette-input" type="text" placeholder="Search themes..." autocomplete="off" spellcheck="false">
					<kbd class="palette-esc">esc</kbd>
				</div>
				<div class="palette-results" role="listbox">
					<?php foreach ( $jhu_themes as $slug => $theme ) : ?>
						<div class="palette-result" data-search="<?php echo esc_attr( strtolower( $theme->get( 'Name' ) . ' ' . $theme->get( 'Description' ) ) ); ?>" role="option" aria-selected="false">
							<span class="palette-result-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><?php echo jhu_uwpt_icon( 'layers' ); ?></svg></span>
							<span class="palette-result-label"><?php echo esc_html( $theme->get( 'Name' ) ); ?></span>
							<span class="palette-result-section"><?php echo ( $slug === get_stylesheet() ) ? 'Active' : 'Installed'; ?></span>
						</div>
					<?php endforeach; ?>
					<div class="palette-empty">No results</div>
				</div>
				<div class="palette-foot">
					<span><kbd>â†‘</kbd><kbd>â†“</kbd> navigate</span>
					<span><kbd>â†µ</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
	}
}

/* â•â•â• VI. ADMIN SKIN & SHELL â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   Hub shell chrome â€” notice relocation, CSS/JS loading, sidebar,
   topbar, breadcrumbs, palette search, and shell open/close.
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* â”€â”€ Relocate Admin Notices â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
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

/* â”€â”€ Global Admin Skin Hooks â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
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
		if ( isset( $_GET['page'] ) ) {
			$page_slug = sanitize_text_field( wp_unslash( $_GET['page'] ) );
			$classes .= ' hub-page-' . sanitize_html_class( $page_slug );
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
		$dir = JHU_UWPT_DIR . '/includes/uwpt-admin';
		$uri = JHU_UWPT_URI . '/includes/uwpt-admin';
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
	add_action( 'network_admin_enqueue_scripts', 'jhu_uwpt_admin_assets' );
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

/* â”€â”€ Global Admin Shell â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */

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
			'jhu-uwpt-themes'                  => 'Hopkins Admin Hub',
			'jhu-uwpt-sites'                   => 'Hopkins Admin Hub',
			'jhu-uwpt-users'                   => 'Hopkins Admin Hub',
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
					'href'     => jhu_uwpt_hub_url( 'jhu-uwpt-settings' ),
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
						'label'   => $title . ' â†’ ' . $ctitle,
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
					<img class="brand-logo" src="<?php echo esc_url( jhu_uwpt_get_brand_logo() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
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
				<span><kbd>â†‘</kbd><kbd>â†“</kbd> navigate</span>
					<span><kbd>â†µ</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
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

/* â•â•â• VIII. HELPERS â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   Utility functions â€” brand logo, user initials, icons, palette
   items, relative time, settings pages list.
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
/* Brand logo mapping per child theme */
if ( ! function_exists( 'jhu_uwpt_get_brand_logo' ) ) {
	function jhu_uwpt_get_brand_logo() {
		$slug  = get_stylesheet();
		$logos = array(
			'Johns-Hopkins-Enterprise'   => 'enterprise_logo_white.svg',
			'Johns-Hopkins-Medicine-child' => 'JHM_logo_white.svg',
		);
		if ( isset( $logos[ $slug ] ) ) {
			$child_uri = get_stylesheet_directory_uri();
			$path      = $child_uri . '/assets/img/' . $logos[ $slug ];
			if ( wp_http_validate_url( $path ) ) {
				return $path;
			}
		}
		return JHU_UWPT_URI . '/assets/img/JHU_logo_white.svg';
	}
}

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
			array( 'label' => 'Hub Overview', 'section' => 'Hopkins Admin Hub', 'href' => jhu_uwpt_hub_url( 'jhu-uwpt-settings' ) ),
		);
		$hub_slug_map = array( 'site-profile' => 'jhu-uwpt-site-profile', 'display-settings' => 'jhu-uwpt-display-settings', 'post-tiles-settings' => 'jhu-uwpt-post-tiles' );
		foreach ( jhu_uwpt_settings_pages_list() as $path => $label ) {
			$page = get_page_by_path( $path, '', 'page' );
			if ( $page && isset( $page->ID ) ) {
				$href = isset( $hub_slug_map[ $path ] ) ? jhu_uwpt_hub_url( $hub_slug_map[ $path ] ) : get_edit_post_link( $page->ID, 'url' );
				$items[] = array( 'label' => $label, 'section' => 'Settings Pages', 'href' => $href );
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

/* â•â•â• IX. DASHBOARD OVERVIEW â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   Hub overview page render â€” cards for setup status, pages, plugins,
   ACF fields, quick actions, and upgrade status.
   â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* â”€â”€ Hub Overview Render â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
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
		$rerun_url  = wp_nonce_url( jhu_uwpt_hub_admin_url( 'admin.php?page=jhu-uwpt-settings&jhu_uwpt_rerun_setup=1' ), 'jhu_uwpt_rerun_setup' );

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

						<?php foreach ( $pages as $path => $label ) : $page = get_page_by_path( $path, '', 'page' ); $pill_cls = array( 'publish' => 'publish', 'draft' => 'draft', 'pending' => 'pending', 'private' => 'private', 'future' => 'future', 'trash' => 'trash' );
							$hub_slug_map = array( 'site-profile' => 'jhu-uwpt-site-profile', 'display-settings' => 'jhu-uwpt-display-settings', 'post-tiles-settings' => 'jhu-uwpt-post-tiles' );
							$settings_url = isset( $hub_slug_map[ $path ] ) ? jhu_uwpt_hub_url( $hub_slug_map[ $path ] ) : get_edit_post_link( $page->ID, 'url' );
						?>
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
										<a class="btn btn--primary" href="<?php echo esc_url( $settings_url ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?php echo jhu_uwpt_icon( 'edit' ); ?></svg> Open settings</a>
										<a class="btn btn--ghost" href="<?php echo esc_url( get_permalink( $page->ID ) ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?php echo jhu_uwpt_icon( 'eye' ); ?></svg> View page</a>
									</div>
								<?php else : ?>
									<div class="hub-page-meta" style="margin:2px;line-height:1.6">Missing â€” run theme setup to create this page.</div>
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
									<div class="hub-page-meta">Parent theme Â· provides this hub and the theme setup</div>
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
					<div>Hopkins Admin Hub Â· Site Hub Â· Powered by the <?php echo esc_html( $parent_theme->get( 'Name' ) ); ?> parent theme</div>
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
					<span><kbd>â†‘</kbd><kbd>â†“</kbd> navigate</span>
					<span><kbd>â†µ</kbd> select</span>
					<span><kbd>esc</kbd> close</span>
				</div>
			</div>
		</div>
		<?php
	}
}
