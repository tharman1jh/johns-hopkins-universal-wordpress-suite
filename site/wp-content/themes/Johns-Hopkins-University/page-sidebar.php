<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 Template Name: Two Column Page With Sidebar
 * @package Johns Hopkins University
 */
get_header();
?>
	<div class="secondary-jumbotron" role="banner" aria-label="Page Banner">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1 role="heading" aria-label="Page Heading">
						<?php if ( has_excerpt() ) {
							the_excerpt;
							} else { 
							the_title();
					} ?>
					</h1>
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
		<div class="row">
			<div class="col-8">
				<?php 
		// Check if there are any posts to display
		if ( have_posts() ) : ?>
		 <?php
		// The Loop
		while ( have_posts() ) : the_post();  ?>
		<p><?php the_post_thumbnail(); ?></p>
		<?php the_content(); ?>
		<?php endwhile; 
		else: ?>
		<p>Sorry, no posts matched your criteria.</p>
		<?php endif; ?>
			</div>
			<div class="col-4">
				<?php get_sidebar(); ?>
			</div>
		</div>
	</section>
	</main>
<?php
get_footer();
