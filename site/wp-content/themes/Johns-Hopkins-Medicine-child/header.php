<?php
/**
 * The template for displaying the header
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Johns-Hopkins-Universal
 */
$displaySettingsPage = jhu_uwpt_get_page_id_by_slug( 'display-settings' );
$postTilesSettingsPage = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="preconnect" href="https://use.typekit.net" crossorigin>
	<link rel="stylesheet" href="https://use.typekit.net/rzm6lyu.css?font-display=swap" media="print" onload="this.media='all'; this.onload=null;">
	<noscript><link rel="stylesheet" href="https://use.typekit.net/rzm6lyu.css?font-display=swap"></noscript>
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
					<h2 class="logo-heading"><a class="logo-wrap" href="https://www.hopkinsmedicine.org/">
					<span class="logo">
						<img alt="Johns Hopkins Medicine Logo" src="<?php bloginfo('stylesheet_directory'); ?>/assets/img/JHM_logo.svg" />
					</span>
						</a></h2>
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
<a class="btn btn-primary cta-button nav-cta" <?php if( get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank" rel="noopener noreferrer"<?php else: ?><?php endif ?> href="<?php echo esc_url( (string) get_field('call_to_action_button_url', $displaySettingsPage) ); ?>"><?php echo esc_html( (string) get_field('call_to_action_button_text', $displaySettingsPage) ); ?></a>
<?php endif; ?>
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
			<?php get_template_part( 'template-parts/header/site-header' ); ?>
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
			</div>
		</div>
	</nav>
	</div>
	<div id="myOverlay" class="overlay" role="dialog" aria-modal="true" aria-label="Search">
	  <div class="overlay-content">
		<div class="inner-wrap">
		  <button type="button" class="closebtn" onclick="closeSearch()" aria-label="Close search">&times;</button>
		  <?php get_search_form(array('input_id' => 'header-search-input')); ?>
		</div>
	  </div>
	</div>
