<?php
/**
 * The template for displaying all single List 2 posts
 *
 * @package Johns Hopkins University
 * Template Post Type: post
 */
get_header();
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1><?php the_title(); ?></h1>
				</div>
			</div>
		</div>
	</div>
<nav class="container" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>

	<section id="mainContent" class="container pt-2">
		<?php 
		// Check if there are any posts to display
		if ( have_posts() ) : ?>
		 <?php
		// The Loop
		while ( have_posts() ) : the_post(); ?>
			<?php if( get_field('story_image') ): ?>
		
			<div class="story-img-crop">
    			<img src="<?php the_field('story_image'); ?>" alt="<?php the_title();?> Featured Image" />
						<?php endif; ?>
				
			</div>
			<div class="narrow-width">
		<?php	
		the_content();
		?>
			</div>
		<?php endwhile; 
		else: ?>
		<span>Sorry, no posts matched your criteria.</span>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
