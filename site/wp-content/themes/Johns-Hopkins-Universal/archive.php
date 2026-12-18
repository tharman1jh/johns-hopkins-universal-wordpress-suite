<?php
/**
 * The template for displaying archive pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Default Archive Page Template
 * @package Johns Hopkins University
 */
get_header();
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<p>', '</p>' ); ?>
				</div>
			</div>
		</div>
	</div>
<nav class="container" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>
	
	<section class="container pt-2">
		<?php 
		if ( have_posts() ) :
			while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; 
		else: ?>
		<p>Sorry, no posts matched your criteria.</p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
