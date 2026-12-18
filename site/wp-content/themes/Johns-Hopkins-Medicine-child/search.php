<?php
/**
 * The template for displaying search results pages
 *
 *
 ** Template Name: Search Results Template
 * @package Johns Hopkins University
 */
get_header();
global $wp_query;
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1>Search Results</h1>
				</div>
			</div>
		</div>
	</div>
<div class="container">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</div>
	
	<section id="mainContent" class="container py-3">
		<div class="search-wrap">
		<?php get_search_form(array('input_id' => 'search-page-input')); ?>
		</div>
		<p class="search-feedback">
			<?php
			
			echo $wp_query->found_posts.' result(s) found.';
			?>
		</p>
	</section>
	<section class="container pt-2">
		<p>Searching for: "<?php echo get_search_query() ?>"</p>
		<?php 
		// Check if there are any posts to display
		if ( have_posts() ) : ?>
		 <?php
		// The Loop
		while ( have_posts() ) : the_post();  ?>
		<article class="search-result">
			<div class="search-body">
				<div class="search-img">
							<?php if( get_field('story_image') ): ?>
    						<img src="<?php the_field('story_image'); ?>" alt="<?php the_title();?> Featured Image" />
						<?php else :?>
							<?php endif; ?>
						</div>
				<p class="search-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
				<div class="clear"></div>
				<p><?php the_excerpt(); ?></p>
			</div>
		</article>
		<?php endwhile; 
		else: ?>
		<p>Sorry, no posts matched your criteria.</p>
		<?php endif; ?>
		
		<!-- The pagination component -->
		<!--?php jhu_pagination(); ?-->
	</section>
</main>
<?php
get_footer();
