<?php
/**
 * The template for displaying all single List 2 posts
 *
 * @package Johns Hopkins Enterprise
 * Template Post Type: post
 */
get_header();
?>
	<div class="secondary-jumbotron" role="banner" aria-label="Page Banner">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1 role="heading" aria-label="Page Heading"><?php the_title(); ?></h1>
				</div>
			</div>
		</div>
	</div>
<div class="container">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</div>
<main role="main" id="main" tabindex="-1">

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
