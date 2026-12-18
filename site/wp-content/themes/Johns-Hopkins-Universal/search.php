<?php
/**
 * The template for displaying search results pages
 *
 *
 * Template Name: Search Results Template
 * @package Johns Hopkins University
 */
get_header();
global $wp_query;
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1>Search Results</h1>
				</div>
			</div>
		</div>
	</div>
<nav class="container" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>
	
	<section id="mainContent" class="container py-3">
		<div class="search-wrap">
		<form id="searchform" class="search" method="get" action="/" role="search">
			<label for="search-page-field" class="sr-only">Search</label>
			<input type="text" id="search-page-field" class="search-field" name="s" placeholder="Search" value="">
			<button type="submit" class="search-submit"><span>Search</span></button>
		</form>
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
		<article class="topic">
			<div class="article-text">
				<div class="article-img">
							<?php if( get_field('story_image') ): ?>
    						<img src="<?php the_field('story_image'); ?>" alt="<?php the_title();?> Featured Image" />
						<?php else :?>
							<?php endif; ?>
						</div>
				<p class="article-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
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
