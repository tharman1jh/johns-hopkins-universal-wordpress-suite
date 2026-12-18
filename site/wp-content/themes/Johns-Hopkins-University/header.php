<?php
/**
 * The template for displaying the header
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Johns Hopkins University
 */
$displaySettingsPage = get_page_by_path('display-settings', '', 'page');
$postTilesSettingsPage = get_page_by_path('post-tiles-settings', '', 'page');
$siteProfilePage = get_page_by_path('site-profile', '', 'page');
$contactPage = get_page_by_path('contact', '', 'page');
$gtm_id = get_field('google_tag_manager', $siteProfilePage);
$ga4_id = get_field('google_analytics_4_id', $siteProfilePage);
?>
<!doctype html>
<?php if (get_field('primary_secondary_colors', $displaySettingsPage)): ?>
	<html lang="en" class="<?php echo get_field('primary_secondary_colors', $displaySettingsPage) ?>">
<?php else: ?>
	<html lang="en" class="default">
<?php endif ?><head>
	<?php if ($gtm_id): ?>
		<!-- Google Tag Manager -->
		<script>(function (w, d, s, l, i) {
				w[l] = w[l] || []; w[l].push({
					'gtm.start':
						new Date().getTime(), event: 'gtm.js'
				}); var f = d.getElementsByTagName(s)[0],
					j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
						'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
			})(window, document, 'script', 'dataLayer', 'GTM-<?php echo esc_attr($gtm_id); ?>');</script>
		<!-- End Google Tag Manager -->
	<?php elseif ($ga4_id): ?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-<?php echo esc_attr($ga4_id); ?>"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag() { dataLayer.push(arguments); }
			gtag('js', new Date());
			gtag('config', 'G-<?php echo esc_attr($ga4_id); ?>');
		</script>
	<?php endif; ?>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php if( ( is_home() || is_front_page() )): ?>
	<title><?php bloginfo( 'name' ); ?> | Johns Hopkins University</title>
	<?php else: ?>
	<title>
	<?php if ( is_post_type_archive() ): ?>
		<?php the_archive_title(); ?> | <?php bloginfo( 'name' ); ?>
	<?php else: ?>
		<?php the_title(); ?> | <?php bloginfo( 'name' ); ?>
	<?php endif; ?>
	</title>
	<?php endif; ?>
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
		integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
	<link rel="shortcut icon" href="<?php bloginfo('stylesheet_directory'); ?>/favicon.ico" />
		<link rel="stylesheet" type="text/css" href="<?php bloginfo('stylesheet_directory'); ?>/evo-calendar/css/evo-calendar.css"/>
	<style type="text/css">
		/* ============ desktop view ============ */
		@media all and (min-width: 992px) {
			.sub-menu li {
				position: relative;
			}

			.sub-menu .submenu {
				display: none;
				position: absolute;
				left: 100%;
				top: -7px;
			}

			.sub-menu .submenu-left {
				right: 100%;
				left: auto;
			}

			.sub-menu>li:hover {
				background-color: #f1f1f1
			}

			.sub-menu>li:hover>.submenu {
				display: block;
			}

			#wpadminbar {
				top: -32px !important;
			}

			.navbar-nav {}
		}

		/* ============ desktop view .end// ============ */
		/* ============ small devices ============ */
		@media (max-width: 991px) {
			.sub-menu .sub-menu {
				margin-left: 0.7rem;
				margin-right: 0.7rem;
				margin-bottom: .5rem;
			}
		}

		/* ============ small devices .end// ============ */
	</style>


	<script type="text/javascript">
		window.onload = function () {
			setTimeout(function () {
				var tabindex = 0;

				var nextTabIndex = $(this).prev().tabIndex;

				$('a.skip-link').attr('tabindex', 0);
				$('ul.navbar-nav li').attr('tabindex', -1);
				$('a[href=""]').remove();
				$('li.post-tile-menu-item, li.menu-item, li.menu-item button, li.menu-item li.menu-item').each(function () {
					var currentTabIndex = $(this).find('a').attr('tabindex');
					$(this).css('order', currentTabIndex);
					$('li.menu-item button').attr('tabindex', $(this).prev('a').attr('tabindex'))
				});

				let firstTabbedKey = 'false';
				let tabbedKey = 'false';
				let skippedKey = 'false';
				let { nextElementSibling } = this;
				while (nextElementSibling && nextElementSibling.tagName !== 'li a') {
					nextElementSibling = nextElementSibling.nextElementSibling;
				}
				document.onkeydown = function (evt) {
					evt = evt || window.event;
					const elem = document.querySelector('.skip-link');
					if (evt.keyCode == 27) {//27 is the code for escape
						var subMenuToggle = document.activeElement.parentNode.parentNode.parentNode;
						$('.sub-menu').removeClass('show');
						$(subMenuToggle).find('.sub-menu-toggle').focus();
					}
					if (evt.keyCode == 9 && firstTabbedKey == 'false') {
						var skipTab = $('.skip-link');
						skipTab.focus();
						firstTabbedKey = 'true';
						evt.preventDefault();
						return false;
					}
					if (evt.keyCode == 13 && firstTabbedKey == 'true' && skippedKey == 'false' && tabbedKey == 'false') {
						var skipToContent = $('#main h2:first, #main li:first, #main a:first');
						//			var skipToContent = document.getElementsByTagName("a")[0];
						skipToContent.focus();
						skippedKey = 'true';
						evt.preventDefault();
						return false;
					}
					if (evt.keyCode == 13 && firstTabbedKey == 'true' && skippedKey == 'false' && tabbedKey == 'true' && elem === document.activeElement) {
						var skipToContent = $('#main h2:first, #main li:first, #main a:first');
						//			var skipToContent = document.getElementsByTagName("a")[0];
						skipToContent.focus();
						evt.preventDefault();
						return false;

					}
					if (evt.keyCode == 9 && firstTabbedKey == 'true' && skippedKey == 'false' && tabbedKey == 'false') {
						//			let order = document.getElementsByTagName("li")[0].tabIndex;
						//			var menuTab = $('#menu-main-nav li[tabindex="' + order + '"]');
						if($('.alert')){
							if(!$('.alert-btn')){
								var alertTab = $('.close');
								alertTab.focus();
								tabbedKey = 'true';
								evt.preventDefault();
								return false;
							}else{
								var alertTab = $('.alert-btn');
								alertTab.focus();
								tabbedKey = 'true';
								evt.preventDefault();
								return false;
							}
						}
						else{
						   var menuTab = $('.logo-wrap');
						menuTab.focus();
						tabbedKey = 'true';
						evt.preventDefault();
						return false;
						   }
					}
					if (evt.keyCode == 13 && firstTabbedKey == 'true' && skippedKey == 'true' && tabbedKey == 'true') {
						var skipToContent = $('#main h2:first, #main li:first, #main a:first');
						skipToContent.focus();

					}

				}
				document.onkeyup = function (evt) {
					if (evt.keyCode == 27) {
						$(this).closest('.menu-item-has-children').find('.sub-menu-toggle').focus();
					}
				}
			}, 10);
		};
		document.addEventListener("DOMContentLoaded", function () {
			/////// Prevent closing from click inside dropdown
			document.querySelectorAll('.sub-menu').forEach(function (element) {
				element.addEventListener('click', function (e) {
					e.stopPropagation();
				});
			})
			// make it as accordion for smaller screens
			if (window.innerWidth < 992) {
				// close all inner dropdowns when parent is closed
				document.querySelectorAll('.navbar .menu-item-has-children').forEach(function (everydropdown) {
					everydropdown.addEventListener('hidden.bs.dropdown', function () {
						// after dropdown is hidden, then find all submenus
						this.querySelectorAll('.sub-menu').forEach(function (everysubmenu) {
							// hide every submenu as well
							everysubmenu.style.display = 'none';
						});
					})
				});
				document.querySelectorAll('.sub-menu a').forEach(function (element) {
					element.addEventListener('hover', function (e) {


						let nextEl = this.nextElementSibling;
						if (nextEl && nextEl.classList.contains('sub-menu')) {
							// prevent opening link if link needs to open dropdown
							e.preventDefault();
							if (nextEl.style.display == 'block') {
								nextEl.style.display = 'none';
							} else {
								nextEl.style.display = 'block';
							}

						}
					});
				});
			}
		}); 
	</script>
	<?php wp_head(); ?>
</head>
<?php
get_template_part('template-parts/component/skip-to-content');
?>

<body <?php body_class(); ?>>
<?php if ($gtm_id): ?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-<?php echo esc_attr($gtm_id); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>
<?php if( get_field('alert_banner_status', $displaySettingsPage) == 'On' ): ?>
	<div class="alert alert-warning alert-dismissible fade show mb-0 px-5 py-3 border-0 rounded-0" role="alert" tabindex="1">
    <p class="mb-0"><span class="d-inline-block mx-4"><strong><?php the_field('alert_message', $displaySettingsPage->ID); ?></strong></span><a role="button" type="button" href="<?php the_field('alert_button_url', $displaySettingsPage->ID); ?>" target="_blank" class="alert-btn ml-4" tabindex="1"><?php the_field('alert_button_text', $displaySettingsPage->ID); ?></a></p>
    
  <span type="button" role="button" class="close" data-bs-dismiss="alert" aria-label="Close" tabindex="0"><span aria-hidden="true">&times;</span></span>

	</div>
	<?php	else :?>
	
	<?php endif; ?>
	<a href="https://150.jhu.edu" parent="_blank" id="jhu-150th-bar" jhu-150th-bar-style="light">

		<style>
			/* Remove the following @import line if your website is already loading Proxima Nova Medium (500) */
			@import url("https://use.typekit.net/tgg3dge.css");

			:root {
				--jhu-brand-heritage-blue: #002D72;
				--jhu-blue-50: #0077D8;
				--jhu-brand-spirit-blue: #68ACE5;
				--jhu-brand-white: #FFFFFF;
				--jhu-150th-bar-accent: var(--jhu-brand-spirit-blue);
				--jhu-150th-bar-background: var(--jhu-brand-heritage-blue);
				--jhu-150th-bar-color: var(--jhu-brand-white);
				--jhu-150th-bar-secondary: var(--jhu-brand-spirit-blue);
				--jhu-150th-bar-height: 52px;

				@media (1020px <=width) {
					--jhu-150th-bar-height: 68px;
				}
			}

			#jhu-150th-bar {
				align-items: center;
				background: var(--jhu-150th-bar-background);
				box-sizing: border-box;
				color: var(--jhu-150th-bar-color);
				display: grid;
				font-family: "Work Sans", sans-serif;
				font-weight: 500;
				font-size: min(3vw, 12px);
				font-style: normal;
				gap: 0;
				grid-template-areas:
					"logo name"
					"logo tagline";
				grid-template-columns: 60px 1fr;
				height: var(--jhu-150th-bar-height);
				letter-spacing: 0.05em;
				margin: 0;
				padding: 0 1em;
				text-decoration: none;
				text-transform: uppercase;
				width: 100%;

				@media (460px <=width) {
					grid-template-columns: 90px 1fr;
					letter-spacing: 0.1em;
				}

				@media (800px <=width) {
					gap: 0 1em;
					grid-template-areas: "name logo tagline";
					grid-template-columns: 1fr 72px 1fr;
				}

				@media (1020px <=width) {
					font-size: clamp(16px, 1.56vw, 21px);
					grid-template-columns: 1fr 108px 1fr;
				}
			}

			#jhu-150th-bar[jhu-150th-bar-style="light"] {
				--jhu-150th-bar-accent: var(--jhu-brand-spirit-blue);
				--jhu-150th-bar-background: var(--jhu-brand-white);
				--jhu-150th-bar-color: var(--jhu-brand-heritage-blue);
				--jhu-150th-bar-secondary: var(--jhu-blue-50);
			}

			#jhu-150th-bar * {
				box-sizing: inherit;
				font-size: 1em;
				line-height: 1.4;
				margin: 0;
				padding: 0;
				vertical-align: middle;
			}

			#jhu-150th-bar p {
				display: flex;
				flex-direction: row;
				flex-wrap: nowrap;
			}

			#jhu-150th-bar .jhu-150th-bar-sep {
				background-color: var(--jhu-150th-bar-accent);
				color: red;
				display: inline-block;
				height: 1.4em;
				margin: 0 0.5em;
				width: 1px;

				@media (480px <=width) {
					margin: 0 1em;
					width: 2px;
				}
			}

			#jhu-150th-bar #jhu-150th-name {
				grid-area: name;
				justify-self: start;
				text-align: left;

				@media (width < 800px) {
					align-self: end;
				}

				@media (800px <=width) {
					justify-self: end;
					text-align: right;
				}
			}

			#jhu-150th-bar #jhu-150th-name .jhu-150th-bar-sep:last-child {

				@media (width < 800px) {
					order: -1;
				}
			}

			#jhu-150th-bar #jhu-150th-logo {
				aspect-ratio: 144 / 90;
				grid-area: logo;
				height: auto;
				justify-self: center;
				object-fit: contain;
				text-align: center;
				max-height: 100%;
				max-width: 144px;
				width: 100%;
			}

			#jhu-150th-bar #jhu-150th-tagline {
				color: var(--jhu-150th-bar-secondary);
				grid-area: tagline;
				justify-self: start;
				text-align: left;

				@media (width < 800px) {
					align-self: start;
				}
			}
		</style>
		<p id="jhu-150th-name">Johns&nbsp;Hopkins&nbsp;University<span
				class="jhu-150th-bar-sep"></span>Est.&nbsp;1876<span class="jhu-150th-bar-sep"></span></p>
		<svg id="jhu-150th-logo" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 144 90">
			<defs>
				<style>
					.cls-1 {
						fill: none;
					}

					.cls-2 {
						fill: var(--jhu-150th-bar-color);
					}

					.cls-3 {
						fill: var(--jhu-150th-bar-accent);
					}
				</style>
			</defs>
			<path class="cls-2"
				d="M69.75,68.12c-3.33-.14-5.69-.2-8.4-.2-2.85,0-5.35.07-8.4.2-.42-.2-.56-1.32-.14-1.73l1.32-.21c4.24-.7,4.24-1.39,4.24-8.68v-9.79c0-2.08-.14-2.22-3.47-2.22h-19.86c-3.33,0-3.47.14-3.47,2.22v9.79c0,7.29.34,8.26,4.23,8.68l2.02.21c.41.28.28,1.53-.14,1.73-3.75-.14-6.11-.2-8.82-.2-2.99,0-5.35.13-8.06.2-.42-.2-.55-1.32-.14-1.73l1.18-.21c3.89-.7,4.03-1.39,4.03-8.68v-25c0-6.35-.01-8.02-2.85-8.58-.59-.12-1.19-.11-1.77.02-2.9.64-2.89,2.14-2.89,8.7v25.76c0,5.48-.28,10.27-1.6,13.47-2.3,5.56-7.22,10-13.68,10-.83,0-2.98-.07-2.98-1.46,0-1.18,1.04-3.2,2.5-3.2.83,0,1.67.14,2.57.42.97.28,1.94.49,2.92.49,1.46,0,2.29-.83,2.78-1.81,1.6-3.27,1.8-13.68,1.8-17.43v-26.25c0-7.71-.69-8.54-4.79-8.89l-1.73-.14c-.42-.28-.28-1.53.14-1.74,4.03.14,6.39.21,9.3.21,1.54,0,2.95-.02,4.38-.06.78-.02,1.35-.03,2.16-.07.44.01,1.08,0,1.5.02,1.78.06,3.39.11,5.25.11,2.71,0,5.07-.07,8.05-.21.42.21.56,1.46.14,1.74l-1.32.14c-4.03.42-4.16,1.46-4.16,8.75v7.99c0,2.15.14,2.22,3.47,2.22h19.86c3.33,0,3.47-.07,3.47-2.22v-7.99c0-7.29-.14-8.33-4.24-8.75l-1.32-.14c-.42-.28-.28-1.53.14-1.74,3.19.14,5.56.21,8.4.21s5.07-.07,8.2-.21c.42.21.55,1.46.14,1.74l-1.46.14c-4.03.42-4.17,1.46-4.17,8.75v25c0,7.29.14,8.2,4.17,8.68l1.67.21c.42.28.28,1.53-.14,1.73h0Z">
			</path>
			<path class="cls-3"
				d="M126.76,26.84c6.87,0,11.55,6.45,11.55,15.07s-4.69,14.9-11.55,14.9-11.55-6.45-11.55-14.9,4.69-15.07,11.55-15.07M126.76,22.99c-10.05,0-17.16,7.87-17.16,18.92s7.95,18.75,17.16,18.75c10.05,0,17.16-7.87,17.16-18.75s-7.12-18.92-17.16-18.92">
			</path>
			<path class="cls-3"
				d="M81.05,53.13c0,4.28-.09,5.14-3.6,5.57l-1.46.17c-.43.34-.43,1.54.09,1.8,2.4-.09,5.14-.17,7.54-.17,2.65,0,5.31.09,7.88.17.51-.26.51-1.46.09-1.8l-1.46-.17c-3.51-.43-3.6-1.28-3.6-5.57v-19.61c0-2.05,0-4.45.17-6.25,0-.34-.34-.43-.6-.43-2.31.86-5.74,2.23-10.45,3-.43.34-.43,1.28.09,1.63l2.65.26c2.48.26,2.65,1.71,2.65,4.88v16.53h0Z">
			</path>
			<path class="cls-3"
				d="M109.02,55.87c0-6.76-3.94-11.64-9.51-15.5-1.11-.77-2.65-1.8-4.02-2.74-2.4-1.63-2.83-2.57-2.4-4.11.43-1.37.86-2.05,3.34-2.4l10.88-1.54c2.74-.43,4.28-3.6,4.88-5.48.09-.51-.17-1.03-.94-1.11-.94.6-1.54.86-4.71,1.28l-5.99.86c-2.74.43-4.45.68-5.57,1.03-1.11.34-2.65,2.91-3.77,5.57-1.11,2.57-1.88,5.39-1.88,6.85,0,3,3.08,4.71,6.77,7.36,3.68,2.65,6.94,6.51,6.94,11.9,0,9.42-8.91,15.76-13.62,17.21-.68.6-.34,1.97.69,2.4,6.25-1.88,18.92-9.76,18.92-21.58">
			</path>
			<rect class="cls-1" width="144" height="90"></rect>
		</svg>
		<p id="jhu-150th-tagline"><span
				class="jhu-150th-bar-sep"></span>America’s&nbsp;First&nbsp;Research&nbsp;University</p>
	</a>
	<div class="sticky-header">
		<header>
			<div class="brand-bar">
				<div class="container">
					<div class="navbar nav-head">
						<a class="logo-wrap" href="/">
							<div class="brand-wrapper">
								<div class="brand-logo">
									<span class="logo">
										<img alt="Johns Hopkins University Logo"
											src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/JHU_logo_horizontal.white.svg' ); ?>" /></span>

								</div>
								<div class="brand-name"><span class="title"><?php echo get_bloginfo('name'); ?></span>
								</div>
							</div>
					</a>
						<div class="utility-menu">
							<?php
							if (get_field('showhide_search_button', $displaySettingsPage) == 1): ?>
								<a class="nav-search" href="javascript:openSearch()">Search</a>
							<?php else: ?>
							<?php endif ?>
							<?php
							if ($contactPage && get_field('showhide_contact_button', $displaySettingsPage) == 1): ?>
								<a class="btn btn-primary-outline nav-contact" href="/contact">Contact</a>
							<?php else: ?>
							<?php endif ?>
							<?php if (get_field('homepage_banner_size', $displaySettingsPage) != 'medium' && get_field('call_to_action_location', $displaySettingsPage) == 'header' || get_field('homepage_banner_size', $displaySettingsPage) != 'large' && get_field('call_to_action_location_no_banner', $displaySettingsPage) == 'header'): ?>
								<a class="btn btn-primary cta-button nav-cta" <?php if (get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank" <?php else: ?><?php endif ?>
									href="<?php echo get_field('call_to_action_button_url', $displaySettingsPage) ?>"><?php echo get_field('call_to_action_button_text', $displaySettingsPage) ?></a>
							<?php else: ?>
							<?php endif ?>
						</div>
					</div>
				</div>
			</div>
		</header>
		<nav class="navbar navbar-expand-lg main-navigation" role="navigation">
			<div class="container">
				<button class="navbar-toggler ml-auto" type="button" data-bs-toggle="collapse"
					data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
					aria-expanded="false" aria-label="Toggle navigation">
					<i class="fa fa-bars" aria-hidden="true"></i> Menu
				</button>
				<div class="collapse navbar-collapse menu-main-nav-container" role="navigation"
					id="navbarSupportedContent">
					<?php

					get_template_part('template-parts/header/site-header');
					?>
					<ul class="archives-menu navbar-nav ml-auto">
						<?php
						if (get_field('show_in_main_menu_1', $postTilesSettingsPage) || get_field('show_in_main_menu_2', $postTilesSettingsPage) || get_field('show_in_main_menu_3', $postTilesSettingsPage) || get_field('show_in_main_menu_4', $postTilesSettingsPage)): ?>
							<li id="post-tiles-1-menu" class="menu-item menu-item-type-post_type menu-item-object-page">
								<a href="/<?php the_field('post_tiles_1_url', $postTilesSettingsPage) ?>">
									<?php the_field('post_tiles_1_title', $postTilesSettingsPage); ?>
								</a>
							</li>
						<?php else: ?>

						<?php endif; ?>
						<?php
						if (get_field('show_in_main_menu_2', $postTilesSettingsPage)): ?>
							<li id="post-tiles-2-menu" class="menu-item menu-item-type-post_type menu-item-object-page">
								<a href="/<?php the_field('post_tiles_2_url', $postTilesSettingsPage) ?>">
									<?php the_field('post_tiles_2_title', $postTilesSettingsPage); ?>
								</a>
							</li>
						<?php else: ?>

						<?php endif; ?>
						<?php
						if (get_field('show_in_main_menu_3', $postTilesSettingsPage)): ?>
							<li id="post-tiles-3-menu" class="menu-item menu-item-type-post_type menu-item-object-page">
								<a href="/<?php the_field('post_tiles_3_url', $postTilesSettingsPage) ?>">
									<?php the_field('post_tiles_3_title', $postTilesSettingsPage); ?>
								</a>
							</li>
						<?php else: ?>

						<?php endif; ?>
						<?php
						if (get_field('show_in_main_menu_4', $postTilesSettingsPage)): ?>
							<li id="post-tiles-4-menu" class="menu-item menu-item-type-post_type menu-item-object-page">
								<a href="/<?php the_field('post_tiles_4_url', $postTilesSettingsPage) ?>">
									<?php the_field('post_tiles_4_title', $postTilesSettingsPage); ?>
								</a>
							</li>
						<?php else: ?>

						<?php endif; ?>
					</ul>
					<ul class="mobile-navbar-nav">
						<li class="menu-item utility-item">
							<?php
							if (get_field('showhide_search_button', $displaySettingsPage) == 1): ?>
							<li class="menu-item utility-item">
								<?php
								$explode_host = explode(".", $_SERVER['HTTP_HOST']);
								$subdomain = $explode_host[0];
								$pos = strpos($subdomain, "ssc");
								$pos2 = strpos($subdomain, "finance");
								if ($pos !== false || $pos2 !== false) { ?>
									<a href="/search-results">Search</a>
								<?php } else { ?>
									<a href="/?s=">Search</a>
								<?php } ?>
							</li>
						<?php else: ?>
						<?php endif ?>
						<?php
						if ($contactPage && get_field('showhide_contact_button', $displaySettingsPage) == 1): ?>
							<li class="menu-item utility-item">
								<a href="/contact">Contact</a>
							</li>
						<?php else: ?>
						<?php endif ?>
						<?php if (get_field('homepage_banner_size', $displaySettingsPage) != 'medium' && get_field('call_to_action_location', $displaySettingsPage) == 'header' || get_field('homepage_banner_size', $displaySettingsPage) != 'large' && get_field('call_to_action_location_no_banner', $displaySettingsPage) == 'header'): ?>
							<li>
								<a class="btn btn-primary cta-button nav-cta" <?php if (get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank" <?php else: ?><?php endif ?>
									href="<?php echo get_field('call_to_action_button_url', $displaySettingsPage) ?>"><?php echo get_field('call_to_action_button_text', $displaySettingsPage) ?></a>
							</li>
						<?php else: ?>
						<?php endif ?>
				</ul>
				</div>
			</div>
	</div>
	</nav>
	</div>