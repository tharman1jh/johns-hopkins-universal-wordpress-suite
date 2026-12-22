<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Contact Page Template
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
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php the_excerpt(); ?></p>
				<?php endif; ?>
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
		while ( have_posts() ) : the_post();  ?>
		<p><?php the_post_thumbnail(); ?></p>
		<?php the_content(); ?>
		<?php endwhile; 
		else: ?>
		<p>Sorry, no posts matched your criteria.</p>
		<?php endif; ?>
	</section>
<section class="container pt-2">
	<div class="row">
		<div class="col-lg-4 col-sm-12">
			<h2 class="mt-0"><?php echo get_bloginfo( 'name' ); ?></h2>
			<?php
			$mypost = get_page_by_path( 'site-profile', '', 'page' );
			if( get_field('footer_location', $mypost)): ?>
			<h3>Location</h3>
			<p><?php echo nl2br( esc_html( get_field('footer_location', $mypost->ID, true) ));?></p>
			<?php else :?>
			<?php endif; ?>
			<?php
			if( get_field('contact_number', $mypost)): ?>
			<h3>Phone</h3>
			<p><?php the_field('contact_number', $mypost->ID);?></p>
			<?php else :?>
			<?php endif; ?>
			<?php
			if( get_field('contact_email', $mypost)): ?>
			<h3>Email</h3>
			<p><a href="mailto:<?php the_field('contact_email', $mypost->ID);?>"><?php the_field('contact_email', $mypost->ID);?></a></p>
			<?php else :?>
			<?php endif; ?>
		</div>
		<div class="col-lg-8 col-sm-12 px-lg-5">
			<?php echo do_shortcode( "[gravityform id='1' title='true']" ); ?> 
		</div>
	</div>
</section>
</main>
<?php
get_footer();
