<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 
 * @package RAISE child
 */
get_header();
$postTilesSettingsPage = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
$homePage = jhu_uwpt_get_page_id_by_slug( 'home' );
$displaySettingsPage = jhu_uwpt_get_page_id_by_slug( 'display-settings' );
?>
<div class="jumbotron <?php if (get_field('homepage_banner_size', $displaySettingsPage)): ?><?php echo esc_attr( (string) get_field('homepage_banner_size', $displaySettingsPage) ); else: ?><?php endif; ?>"
	role="banner" aria-label="Site Banner">
	<div class="container-fluid">
		<!--?php if( get_field('homepage_banner_image') == 1 ): ?-->
		<?php if (get_field('banner_image', $displaySettingsPage)): ?>
			<img src="<?php echo esc_url( (string) get_field('banner_image', $displaySettingsPage) ); ?>" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay"></div>
		<?php else: ?>
			<img src="<?php echo esc_url( get_theme_root_uri() . '/Johns-Hopkins-Medicine-child/assets/img/Banner_02.png' ); ?>"
				alt="<?php the_title(); ?> Site Banner" />
		<?php endif; ?>
		<div class="jumbotron-overlay-wrap">
			<div class="inner-wrap">
				<div class="video-wrapper">
					<video playsinline autoplay muted loop>
						<source src="<?php bloginfo('stylesheet_directory'); ?>/assets/video/hr_jobs_site_loop.mp4"
							type="video/mp4">
						Your browser does not support the video tag.
					</video>
					<h1 role="heading" aria-label="Site Title">
						<!--?php if( get_field('banner_text', $displaySettingsPage) ): ?-->
						<span class="green-bg" data-jsscroll data-jsscroll-slide-left data-jsscroll-delay="0"
							data-jsscroll-threshold="1.25">Discover Your Path</span>
						<span class="blue-bg" data-jsscroll data-jsscroll-slide-right data-jsscroll-delay="0"
							data-jsscroll-threshold="1.25">at Johns Hopkins</span>
						<span class="decor" data-jsscroll data-jsscroll-slide-top data-jsscroll-delay="0"
							data-jsscroll-threshold="1.25"></span>
						<!--?php else :?-->

						<!--?php endif; ?-->

					</h1>
				</div>

				<?php if (get_field('call_to_action_location', $displaySettingsPage) == 'banner' && get_field('homepage_banner_size', $displaySettingsPage) == 'large'): ?>
					<div class="cta-wrap">
						<?php if (get_field('call_to_action_pre-text', $displaySettingsPage)): ?>
							<p class="cta-text"><?php echo esc_html( (string) get_field('call_to_action_pre-text', $displaySettingsPage) ); ?></p>
						<?php else: ?>
						<?php endif ?>
						<a class="btn btn-primary cta-button" <?php if (get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank" <?php else: ?><?php endif ?>
							href="<?php echo esc_url( (string) get_field('call_to_action_button_url', $displaySettingsPage) ); ?>"><?php echo esc_html( (string) get_field('call_to_action_button_text', $displaySettingsPage) ); ?></a>
					</div>
				<?php else: ?>
				<?php endif ?>
			</div>
		</div>

		<!--?php else :?-->

		<!--?php endif; ?-->
	</div>
</div>
<div class="jobs-search-bar">
	<div class="search-btn-wrap">
		<a href="https://hiring.jhu.edu/careers" target="_blank"><span class="search-icon"></span><span
				class="btn-text">Search All Staff Jobs</span><span class="search-arrow-icon"></span></a>
	</div>
	<div class="secondary-btn-wrap">
		<a href="https://facultyjobs.jhu.edu/" target="_blank">Search Faculty Jobs</a>
		<a href="https://studentjob.jh.edu/sessmile.cfm" target="_blank">Search Student Jobs</a>
	</div>
</div>
<main role="main" id="main" tabindex="-1">
	<section>
		<?php
		// Check if there are any posts to display
		if (have_posts()): ?>
			<?php
			// The Loop
			while (have_posts()):
				the_post(); ?>
				<p><?php the_post_thumbnail(); ?></p>
				<?php the_content(); ?>
			<?php endwhile;
		else: ?>
			<p>Sorry, no posts matched your criteria.</p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
