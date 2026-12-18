<?php
/**
 * The template for displaying all single team posts
 *
 * @package Johns Hopkins University
 * Template Post Type: post, team
 */
get_header();
?>
	<nav class="container" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>
<main role="main" id="main" tabindex="-1">
	<section id="mainContent" class="container">
		<div class="narrow-width">
		<div class="row bio-lg">
			<div class=" col-lg-4 bio-img">
				<?php if( get_field('member_image') ): ?>
				<img src="<?php the_field('member_image'); ?>" alt="<?php the_title(); ?>" />
				<?php else :?>
				<img src="<?php bloginfo('template_url'); ?>/assets/img/JHU_avatar.png" alt="<?php the_title(); ?>" />
				<?php endif; ?>
			</div>
			<div class="col-lg-7 bio-body">
				<h3 class="bio-title">
					<span><?php the_title(); ?></span>
					<span class="job-title"><?php the_field('job_title'); ?></span>
				</h3>
				
				<p><?php the_content(); ?></p>
			</div>
		</div>
		</div>
	</section>
</main>
<?php
get_footer();