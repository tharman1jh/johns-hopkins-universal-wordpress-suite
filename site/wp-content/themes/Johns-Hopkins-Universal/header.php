<?php
/**
 * The template for displaying the header
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Johns Hopkins University
 */
$displaySettingsPage = jhu_uwpt_get_page_id_by_slug( 'display-settings' );
$postTilesSettingsPage = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
$siteProfilePage       = jhu_uwpt_get_page_id_by_slug( 'site-profile' );

$gtm_id            = ( $siteProfilePage && function_exists( 'get_field' ) ) ? get_field( 'google_tag_manager', $siteProfilePage->ID ) : '';
$ga4_id            = ( $siteProfilePage && function_exists( 'get_field' ) ) ? get_field( 'google_analytics_4_id', $siteProfilePage->ID ) : '';
$ua_id             = ( $siteProfilePage && function_exists( 'get_field' ) ) ? get_field( 'universal_analytics_id', $siteProfilePage->ID ) : '';
$use_gtm           = ( $siteProfilePage && function_exists( 'get_field' ) ) ? (bool) get_field( 'i_am_using_google_tag_manager', $siteProfilePage->ID ) : false;
$analytics_choice  = ( $siteProfilePage && function_exists( 'get_field' ) ) ? (string) get_field( 'which_are_you_using', $siteProfilePage->ID ) : '';
$jhu_env           = function_exists( 'jhu_get_site_environment' ) ? jhu_get_site_environment() : ( defined( 'WP_ENVIRONMENT_TYPE' ) ? WP_ENVIRONMENT_TYPE : 'production' );

// Default to GTM when a GTM ID exists and the legacy toggle field is unset/unused.
if ( ! $use_gtm && ! empty( $gtm_id ) && empty( $analytics_choice ) ) {
	$use_gtm = true;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<?php if ( $use_gtm && ! empty( $gtm_id ) ) : ?>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-<?php echo esc_js( $gtm_id ); ?>');</script>
	<!-- End Google Tag Manager -->
<?php elseif ( $analytics_choice === 'Google Analytics 4 (G-)' && ! empty( $ga4_id ) ) : ?>
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-<?php echo esc_attr( $ga4_id ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-<?php echo esc_js( $ga4_id ); ?>');
	</script>
<?php elseif ( $analytics_choice === 'Universal Analytics (UA-)' && ! empty( $ua_id ) ) : ?>
	<script>
		(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
		(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
		m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
		})(window,document,'script','https://www.google-analytics.com/analytics.js','ga');
		ga('create', 'UA-<?php echo esc_js( $ua_id ); ?>', 'auto');
		ga('send', 'pageview');
	</script>
<?php elseif ( ! empty( $ga4_id ) && empty( $analytics_choice ) && ! $use_gtm ) : ?>
	<!-- Legacy fallback: GA4 ID configured without selector -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-<?php echo esc_attr( $ga4_id ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-<?php echo esc_js( $ga4_id ); ?>');
	</script>
<?php endif; ?>
<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="preconnect" href="https://use.typekit.net" crossorigin>
	<link rel="stylesheet" href="https://use.typekit.net/btq2ouq.css?font-display=swap" media="print" onload="this.media='all'; this.onload=null;">
	<noscript><link rel="stylesheet" href="https://use.typekit.net/btq2ouq.css?font-display=swap"></noscript>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,400;0,500;0,700;1,400&family=Noto+Serif:ital,wght@0,400;0,700;1,400&display=swap" media="print" onload="this.media='all'; this.onload=null;">
	<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,400;0,500;0,700;1,400&family=Noto+Serif:ital,wght@0,400;0,700;1,400&display=swap"></noscript>
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
	<link rel="shortcut icon" href="<?php bloginfo('stylesheet_directory'); ?>/favicon.ico" />
<?php wp_head();?>
</head>
<body <?php body_class();?>>
<?php wp_body_open(); ?>

	<div class="sticky-header">
	<header>
		<?php get_template_part( 'template-parts/component/skip-to-content' ); ?>
		<div class="container">
			<div class="navbar nav-head">
				<div class="navbar-brand d-flex">
					<a class="logo-wrap" href="https://www.jhu.edu/">
					<span class="logo">
						<img alt="Johns Hopkins University Logo" src="<?php bloginfo('template_url'); ?>/assets/img/JHU_logo_blue.svg" />
					</span>
						</a>
						<a class="site-title-link" href="/">
					<span class="title"><?php echo get_bloginfo( 'name' ); ?></span>
						</a>
				</div>
				<div class="utility-menu">
				<button class="nav-search" onclick="openSearch()">Search</button>
				<?php 
					if( get_page_by_path( 'contact', '', 'page' ) && get_field('showhide_contact_button', $displaySettingsPage) == 1): ?>
					   <a class="btn btn-primary-outline nav-contact" href="/contact">Contact</a>
					<?php else: ?>
					<?php endif ?>
					<?php if( get_field('homepage_banner_size', $displaySettingsPage) != 'medium' && get_field('call_to_action_location', $displaySettingsPage) == 'header' || get_field('homepage_banner_size', $displaySettingsPage) != 'large' && get_field('call_to_action_location_no_banner', $displaySettingsPage) == 'header'): ?>
					   <a class="btn btn-primary cta-button nav-cta" <?php if( get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank"<?php else: ?><?php endif ?> href="<?php echo esc_url( (string) get_field('call_to_action_button_url', $displaySettingsPage) ); ?>"><?php echo esc_html( (string) get_field('call_to_action_button_text', $displaySettingsPage) ); ?></a>
					<?php else: ?>
					<?php endif ?>
				</div>
			</div>
		</div>
	</header>
	<nav class="navbar navbar-expand-lg main-navigation" aria-label="<?php esc_attr_e( 'Main', 'errigal' ); ?>">
		<div class="container">
			<button class="navbar-toggler ml-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false">
				<i class="fa fa-bars" aria-hidden="true"></i> Menu
			</button>
			<div class="collapse navbar-collapse menu-main-nav-container" id="navbarSupportedContent">
			<?php

		get_template_part( 'template-parts/header/site-header' );
		?>			
					<ul class="archives-menu navbar-nav ml-auto">
						<?php 
					if( get_field('show_in_main_menu_1', $postTilesSettingsPage) || get_field('show_in_main_menu_2', $postTilesSettingsPage) || get_field('show_in_main_menu_3', $postTilesSettingsPage) || get_field('show_in_main_menu_4', $postTilesSettingsPage)): ?>
					<li id="post-tiles-1-menu" class="menu-item menu-item-type-post_type menu-item-object-page" >
					<a href="/<?php the_field('post_tiles_1_url', $postTilesSettingsPage)?>">
						<?php echo esc_html( (string) get_field('post_tiles_1_title', $postTilesSettingsPage) ); ?>
					</a>
					</li>
						<?php else :?>
					
					<?php endif; ?>
						<?php 
					if( get_field('show_in_main_menu_2', $postTilesSettingsPage)): ?>
					<li id="post-tiles-2-menu" class="menu-item menu-item-type-post_type menu-item-object-page">
					<a href="/<?php the_field('post_tiles_2_url', $postTilesSettingsPage)?>">
						<?php echo esc_html( (string) get_field('post_tiles_2_title', $postTilesSettingsPage) ); ?>
					</a>
					</li>
						<?php else :?>
					
					<?php endif; ?>
						<?php 
					if( get_field('show_in_main_menu_3', $postTilesSettingsPage)): ?>
					<li id="post-tiles-3-menu" class="menu-item menu-item-type-post_type menu-item-object-page">
					<a href="/<?php the_field('post_tiles_3_url', $postTilesSettingsPage)?>">
						<?php echo esc_html( (string) get_field('post_tiles_3_title', $postTilesSettingsPage) ); ?>
					</a>
					</li>
						<?php else :?>
					
					<?php endif; ?>
						<?php 
					if( get_field('show_in_main_menu_4', $postTilesSettingsPage)): ?>
						<li id="post-tiles-4-menu" class="menu-item menu-item-type-post_type menu-item-object-page">
					<a href="/<?php the_field('post_tiles_4_url', $postTilesSettingsPage)?>">
						<?php echo esc_html( (string) get_field('post_tiles_4_title', $postTilesSettingsPage) ); ?>
					</a>
					</li>
						<?php else :?>
					
					<?php endif; ?>
				</ul>
			<ul class="mobile-navbar-nav">
			<li class="menu-item utility-item">
				
			<li class="menu-item utility-item">
				<?php
				$explode_host = explode(".",$_SERVER['HTTP_HOST']);
				$subdomain = $explode_host[0];
				$pos = strpos($subdomain, "ssc");
				$pos2 = strpos($subdomain, "finance");
				if ($pos !== false || $pos2 !== false)
				{?>
				<a href="/search-results">Search</a>
				<?php }
				else
				{?>
						<a href="/?s=">Search</a>
				<?php }?>
			</li>
				<?php 
					if( get_page_by_path( 'contact', '', 'page' ) && get_field('showhide_contact_button', $displaySettingsPage) == 1): ?>
			<li class="menu-item utility-item">
				<a href="/contact">Contact</a>
			</li>
				<?php else: ?>
					<?php endif ?>
			<?php if( get_field('homepage_banner_size', $displaySettingsPage) != 'medium' && get_field('call_to_action_location', $displaySettingsPage) == 'header' || get_field('homepage_banner_size', $displaySettingsPage) != 'large' && get_field('call_to_action_location_no_banner', $displaySettingsPage) == 'header'): ?>
				<li>
					   <a class="btn btn-primary cta-button nav-cta" <?php if( get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank"<?php else: ?><?php endif ?> href="<?php echo esc_url( (string) get_field('call_to_action_button_url', $displaySettingsPage) ); ?>"><?php echo esc_html( (string) get_field('call_to_action_button_text', $displaySettingsPage) ); ?></a>
			</li>
				<?php else: ?>
					<?php endif ?>
			</ul>
			<!--div class="more">
				<a href="#"><i class="fa fa-ellipsis-v" aria-hidden="true"></i> More</a>
			</div-->	
			</div>
			</div>
		</div>
	</nav>
	</div>
<div id="myOverlay" class="overlay" role="dialog" aria-modal="true" aria-label="Search">
  <div class="overlay-content">
    <div class="inner-wrap">
      <button type="button" class="closebtn" onclick="closeSearch()" aria-label="Close search">&times;</button>
      <?php get_search_form(); ?>
    </div>
  </div>
</div>
