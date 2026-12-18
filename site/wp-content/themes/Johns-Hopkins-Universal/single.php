<?php
/**
 * The template for displaying all single posts
 *
 * @package Johns Hopkins University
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
		<?php if(have_posts()) : while(have_posts()) : the_post();?>
			<h1><?php the_title(); ?></h1>
			<?php the_content();?>
		<?php endwhile; endif;?>
		</div>
	</section>
</main>
<?php
get_footer();
