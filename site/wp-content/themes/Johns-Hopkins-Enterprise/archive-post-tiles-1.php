<?php
/**
 * The template for displaying aarchive pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 ** Template Name: List Section One Archive Page Template
 * @package Johns Hopkins Enterprise
 */
get_header();
?>
	<div class="secondary-jumbotron" role="banner" aria-label="Page Banner">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<?php 
			$postTilesSettingsPage = get_page_by_path( 'post-tiles-settings', '', 'page' );
			if( get_field('post_tiles_1_title', $postTilesSettingsPage)): ?>
			<h1 role="heading" aria-label="Page Heading"><?php the_field('post_tiles_1_title', $postTilesSettingsPage); ?></h1>
			<?php else :?>
			<h1 role="heading" aria-label="Page Heading">Post Tiles 1</h1>
					<?php endif; ?>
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
		<div class="narrow-width">
		<p><?php 
			$mypost = get_page_by_path( 'post-tiles-settings', '', 'page' );
			 the_field('post_tiles_1_summary', $mypost->ID);?></p>
		<div class="hr"></div>
		<?php
			if(get_field('post_tile_1_sorting', $postTilesSettingsPage) == 1){
				$list1_query_args = array(
				'post_type' => 'post-tiles-1',
				'posts_per_page' => -1,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list1_query = new WP_Query( $list1_query_args);
					}
			else{
				$list1_query_args = array(
				'post_type' => 'post-tiles-1',
				'posts_per_page' => -1,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list1_query = new WP_Query( $list1_query_args);
			}
			
			if ( $list1_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $list1_query->have_posts() ) : $list1_query->the_post(); ?>
				<article class="initiative">
					<div class="article-text">
						<div class="article-img">
							<?php if( get_field('story_image') ): ?>
    						<a href="<?php the_permalink() ?>"><img src="<?php the_field('story_image'); ?>" alt="<?php the_title();?> Featured Image" /></a>
						<?php else :?>
							<?php endif; ?>
						</div>
						<p class="article-title"><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></p>
						<p><?php the_field('story_summary'); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
			<?php else: ?>
				<article class="col-lg-3 text-center">
						<p>No initiatives to mention.</p>
				</article>
			<?php endif; ?>
			<?php wp_reset_postdata();?>
		</div>
	</section>
</main>
<?php
get_footer();
