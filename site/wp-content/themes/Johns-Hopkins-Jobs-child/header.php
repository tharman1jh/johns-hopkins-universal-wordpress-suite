<?php
/**
 * The template for displaying the header
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Johns Hopkins University
 */
$displaySettingsPage = jhu_uwpt_get_page_id_by_slug( 'display-settings' );
?>
<!doctype html>
<?php if (get_field('primary_secondary_colors', $displaySettingsPage)): ?>
	<html lang="en" class="<?php echo get_field('primary_secondary_colors', $displaySettingsPage) ?>">
<?php else: ?>
	<html lang="en" class="default">
<?php endif ?>

<head>
	<!-- Google Tag Manager -->
	<?php $siteProfilePage = jhu_uwpt_get_page_id_by_slug( 'site-profile' );
	if (get_field('i_am_using_google_tag_manager', $siteProfilePage) == 'true'): ?>
		<script>(function (w, d, s, l, i) {
				w[l] = w[l] || []; w[l].push({
					'gtm.start':
						new Date().getTime(), event: 'gtm.js'
				}); var f = d.getElementsByTagName(s)[0],
					j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
						'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
			})(window, document, 'script', 'dataLayer', 'GTM-<?php echo esc_js( (string) get_field('google_tag_manager', $siteProfilePage->ID) ); ?>');</script>
	<?php endif; ?>
	<!-- End Google Tag Manager -->
	<!-- Google Tag -->
	<?php if (get_field('i_am_using_google_tag_manager', $siteProfilePage) != 'true' && get_field('which_are_you_using', $siteProfilePage) == 'Google Analytics 4 (G-)'): ?>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag() { dataLayer.push(arguments); }
			gtag('js', new Date());

			gtag('config', 'G-<?php echo esc_js( (string) get_field('google_analytics_4_id', $siteProfilePage->ID) ); ?>');
		</script>
	<?php endif; ?>
	<?php if (get_field('i_am_using_google_tag_manager', $siteProfilePage) != 'true' && get_field('which_are_you_using', $siteProfilePage) == 'Universal Analytics (UA-)'): ?>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag() { dataLayer.push(arguments); }
			gtag('js', new Date());

			gtag('config', 'UA-<?php echo esc_js( (string) get_field('universal_analytics_id', $siteProfilePage->ID) ); ?>');
		</script>
	<?php endif; ?>
	<!-- End Google Tag -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php bloginfo('name'); ?> @ JHU | <?php the_title(); ?></title>
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
		integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
	<link rel="shortcut icon" href="<?php bloginfo('stylesheet_directory'); ?>/favicon.ico" />
	<link rel="stylesheet"
		href="<?php bloginfo('stylesheet_directory'); ?>/vendors/js-scroll-animations-main/dist/styles.css" />
	<script
		src="<?php bloginfo('stylesheet_directory'); ?>/vendors/js-scroll-animations-main/dist/js-scroll-animations.js"></script>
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
			/* wpadminbar uses default WordPress positioning */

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
						var menuTab = $('.logo-wrap');
						menuTab.focus();
						tabbedKey = 'true';
						evt.preventDefault();
						return false;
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
							console.log(nextEl);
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

<body <?php body_class(); ?>>
	<?php get_template_part('template-parts/component/skip-to-content'); ?>
	<?php $alertBanner = get_page_by_path( '/display-settings', '', 'page' );
	if( get_field('alert_banner_status', $alertBanner) == 'On' ): ?>
	<div class="alert alert-warning alert-dismissible fade show mb-0 px-5 py-3 border-0 rounded-0 text-center" role="alert" style="background-color: #0568C3; color: #fff !important; font-size: 16px; display: flex; flex-direction: row; justify-content: center; align-content: center;">
    <p class="mb-0 text-center" style="display: inline-flex !important; align-items: center;"><i class="fas fa-exclamation-circle" style="font-size: 24px; line-height: 24px; align-items: center; display: inline-flex !important;"></i><span class="d-inline-block mx-4" style="align-items: center; display: inline-flex !important;"><strong><?php echo esc_html( (string) get_field('alert_message', $alertBanner->ID) ); ?></strong></span><a href="<?php echo esc_url( (string) get_field('alert_button_url', $alertBanner->ID) ); ?>" target="_blank" class="alert-btn ml-4" style="background-color: #002369; border-radius: 4px; color: #fff; border: none; text-decoration: none; line-height: 24px important; padding: 8px 15px; font-weight: bold; align-items: center; display: inline-flex !important;"><?php echo esc_html( (string) get_field('alert_button_text', $alertBanner->ID) ); ?></a></p>
    <span type="button" role="button" class="close" data-bs-dismiss="alert" aria-label="Close" tabindex="0"><span aria-hidden="true">&times;</span></span>
	</div>
	<?php	else :?>
	
	<?php endif; ?>
	<!-- Additionally, paste this code immediately after the opening <body> tag -->
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5K9DL47" height="0" width="0"
			style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-34493483-1"></script>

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
											src="<?php echo esc_url( get_theme_root_uri() . '/Johns-Hopkins-University/assets/img/JHU_logo_horizontal.white.svg' ); ?>" /></span>

								</div>
								<div class="brand-name"><span class="title"><?php echo get_bloginfo('name'); ?></span>
								</div>
							</div>
						</a>
						<!--div class="navbar-brand d-flex">
					
					<a class="logo-wrap" href="/">
					<span class="logo">
						<img alt="Johns Hopkins University Logo" src="<!?php bloginfo('template_url'); ?>/assets/img/JHU_logo_blue.svg" />
					</span>
					<span class="title"><!?php echo get_bloginfo( 'name' ); ?></span>
						</a>
				</div-->
						<div class="utility-menu">
							<!-- <a class="nav-search" href="javascript:openSearch()">Search</a> -->
							<?php
							if (get_page_by_path('contact', '', 'page') && get_field('showhide_contact_button', $displaySettingsPage) == 1): ?>
								<a class="btn btn-primary-outline nav-contact" href="/contact">Contact</a>
							<?php else: ?>
							<?php endif ?>
							<?php if (get_field('homepage_banner_size', $displaySettingsPage) != 'medium' && get_field('call_to_action_location', $displaySettingsPage) == 'header' || get_field('homepage_banner_size', $displaySettingsPage) != 'large' && get_field('call_to_action_location_no_banner', $displaySettingsPage) == 'header'): ?>
								<a class="btn btn-primary cta-button nav-cta" <?php if (get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank" <?php else: ?><?php endif ?>
									href="<?php echo esc_url( (string) get_field('call_to_action_button_url', $displaySettingsPage) ); ?>"><?php echo esc_html( (string) get_field('call_to_action_button_text', $displaySettingsPage) ); ?></a>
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

					<ul class="mobile-navbar-nav">
						<!-- <li class="menu-item utility-item">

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
						</li> -->
						<?php
						if (get_page_by_path('contact', '', 'page') && get_field('showhide_contact_button', $displaySettingsPage) == 1): ?>
							<li class="menu-item utility-item">
								<a href="/contact">Contact</a>
							</li>
						<?php else: ?>
						<?php endif ?>
						<?php if (get_field('homepage_banner_size', $displaySettingsPage) != 'medium' && get_field('call_to_action_location', $displaySettingsPage) == 'header' || get_field('homepage_banner_size', $displaySettingsPage) != 'large' && get_field('call_to_action_location_no_banner', $displaySettingsPage) == 'header'): ?>
							<li>
								<a class="btn btn-primary cta-button nav-cta" <?php if (get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank" <?php else: ?><?php endif ?>
									href="<?php echo esc_url( (string) get_field('call_to_action_button_url', $displaySettingsPage) ); ?>"><?php echo esc_html( (string) get_field('call_to_action_button_text', $displaySettingsPage) ); ?></a>
							</li>
						<?php else: ?>
						<?php endif ?>
					</ul>
					<!--div class="more">
				<a href="javascript:toggleOverflow()"><i class="fa fa-ellipsis-v" aria-hidden="true"></i> More</a>
			</div-->
				</div>
			</div>
	</div>
	</nav>
	</div>