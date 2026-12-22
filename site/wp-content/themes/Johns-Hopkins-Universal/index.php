<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Index Page Template
 * @package Johns Hopkins University
 */
get_header();
?>
<main role="main" id="main" tabindex="-1">
	<div class="jumbotron">
		<div class="container-fluid">
			<?php if( get_field('banner_image') ): ?>
				<img src="<?php the_field('banner_image');?>" alt="<?php the_title(); ?> Site Banner" />
			<?php else :?>
			<img src="<?php bloginfo('template_directory'); ?>/assets/img/banner-home.png" alt="<?php the_title(); ?> Site Banner" />
			<?php endif; ?>
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1>
						<?php if( get_field('banner_text') ): ?>
    						<?php the_field('banner_text'); 
						else :?>
						Value Proposition or organization name
						<?php endif; ?>
						
					</h1>
				</div>
			</div>
		</div>
	</div>
	<section id="mainContent" class="mb-5">
		<?php if(have_posts()) : while(have_posts()) : the_post();?>
			<?php the_content();?>
		<?php endwhile; endif;?>
		<div class="custom-image-box-container block-one container stories">
				<div class="row">
					<div class="col-lg img-container">
						<img class="img-fluid" src="<?php the_field('block_image_one'); ?>" alt="<?php the_field('block_title_one'); ?> Featured Image" />
					</div>
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_one'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_one'); ?></p>
						<a href="<?php the_field('block_link_one'); ?>" class="btn btn-primary">Learn More</a>
					</div>
				</div>
			</div>
		<div class="custom-image-box-container block-two container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_two'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_two'); ?></p>
						<a href="<?php the_field('block_link_two'); ?>" class="btn btn-primary">Learn More</a>
					</div>
					<div class="col-lg img-container">
						<img class="img-fluid" src="<?php the_field('block_image_two'); ?>" alt="<?php the_field('block_title_two'); ?> Featured Image" />
					</div>
				</div>
			</div>
		<div class="custom-image-box-container block-three container stories">
				<div class="row">
					<div class="col-lg img-container">
						<img class="img-fluid" src="<?php the_field('block_image_three'); ?>" alt="<?php the_field('block_title_three'); ?> Featured Image" />
					</div>
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_three'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_three'); ?></p>
						<a href="<?php the_field('block_link_three'); ?>" class="btn btn-primary">Learn More</a>
					</div>
				</div>
			</div>
		<div class="custom-image-box-container block-four container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_four'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_four'); ?></p>
						<a href="<?php the_field('block-link-four'); ?>" class="btn btn-primary">Learn More</a>
					</div>
					<div class="col-lg img-container">
						<img class="img-fluid" src="<?php the_field('block_image_four'); ?>" alt="<?php the_field('block_title_four'); ?> Featured Image" />
					</div>
				</div>
			</div>
	</section>
<div class="lists">
	<section class="initiatives check-1">
		<div class="inner-wrap">
			<?php 
			$postTilesSettingsPage = get_page_by_path( 'post-tiles-settings', '', 'page' );
			if( get_field('post_tiles_1_title', $postTilesSettingsPage)): ?>
			<h2><a class="tile-heading-link" href="<?php the_field('post_tiles_1_url', $postTilesSettingsPage); ?>">
				<?php the_field('post_tiles_1_title', $postTilesSettingsPage); ?>
			</a></h2>
			<?php else :?>
			<h2><a class="tile-heading-link" href="/post-tiles-1">Post Tiles 1</a></h2>
					<?php endif; ?>
			<hr class="short" />
		<div class="row">
		<?php
			$initiatives_query_args = array(
				'post_type' => 'post-tiles-1',
				'posts_per_page' => 6,
			);

			$initiatives_query = new WP_Query( $initiatives_query_args );
			if ( $initiatives_query->have_posts() ) : ?>
			<!-- begin loop -->
			<?php while ( $initiatives_query->have_posts() ) : $initiatives_query->the_post(); ?>
				<article class="home-initiative col-lg-3">
					<div class="article-text">
						<p class="article-title"><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></p>
						<p><?php the_field('story_summary'); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
			<?php else: ?>
				<article class="col-lg-3 text-center empty">
						<p>No initiatives to mention.</p>
				</article>
			<?php endif; ?>
			<?php wp_reset_postdata();?>
		</div>
		<div class="view-all">
			<a href="<?php the_field('post_tiles_1_url', $postTilesSettingsPage); ?>" class="btn btn-primary-outline">View All</a>
		</div>
	</div>
	</section>
	<section class="highlights check-2">
		<div class="inner-wrap">
		<?php if( get_field('post_tiles_2_title', $postTilesSettingsPage)): ?>
			<h2><a class="tile-heading-link" href="<?php the_field('post_tiles_2_url', $postTilesSettingsPage); ?>">
				<?php the_field('post_tiles_2_title', $postTilesSettingsPage); ?>
			</a></h2>
			<?php else :?>
			<h2><a class="tile-heading-link" href="/post-tiles-2">Post Tiles 2</a></h2>
					<?php endif; ?>
			<hr class="short" />
		<div class="row">
			<?php
			$highlights_query_args = array(
				'post_type' => 'post-tiles-2',
				'posts_per_page' => 6,
			);

			$highlights_query = new WP_Query( $highlights_query_args );
			if ( $highlights_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $highlights_query->have_posts() ) : $highlights_query->the_post(); ?>
				<article class="highlight col-lg-3">
					<div class="article-text">
						<p class="article-title"><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></p>
						<p><?php the_field('story_summary'); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
			<?php else: ?>
				<article class="col-lg-3 text-center empty">
						<p>No highlights to mention.</p>
				</article>
			<?php endif; ?>
			
			
			
			<?php wp_reset_postdata();?>
		</div>
		<div class="view-all">
			<a href="<?php the_field('post_tiles_2_url', $postTilesSettingsPage); ?>" class="btn btn-primary-outline">View All</a>
		</div>
	</div>
	</section>
	<section class="initiatives check-3">
		<div class="inner-wrap">
		<?php if( get_field('post_tiles_3_title', $postTilesSettingsPage)): ?>
			<h2><a class="tile-heading-link" href="<?php the_field('post_tiles_3_url', $postTilesSettingsPage); ?>">
				<?php the_field('post_tiles_3_title', $postTilesSettingsPage); ?>
			</a></h2>
			<?php else :?>
			<h2><a class="tile-heading-link" href="/post-tiles-3">Post Tiles 3</a></h2>
					<?php endif; ?>
			<hr class="short" />
		<div class="row">
		<?php
			$initiatives_query_args = array(
				'post_type' => 'post-tiles-3',
				'posts_per_page' => 6,
			);

			$initiatives_query = new WP_Query( $initiatives_query_args );
			if ( $initiatives_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $initiatives_query->have_posts() ) : $initiatives_query->the_post(); ?>
				<article class="home-initiative col-lg-3">
					<div class="article-text">
						<p class="article-title"><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></p>
						<p><?php the_field('story_summary'); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
			<?php else: ?>
				<article class="col-lg-3 text-center empty">
						<p>No initiatives to mention.</p>
				</article>
			<?php endif; ?>
			<?php wp_reset_postdata();?>
		</div>
		<div class="view-all">
			<a href="<?php the_field('post_tiles_3_url', $postTilesSettingsPage); ?>" class="btn btn-primary-outline">View All</a>
		</div>
	</div>
	</section>
	<section class="highlights check-4">
		<div class="inner-wrap">
		<?php if( get_field('post_tiles_4_title', $postTilesSettingsPage)): ?>
			<h2><a class="tile-heading-link" href="<?php the_field('post_tiles_4_url', $postTilesSettingsPage); ?>">
				<?php the_field('post_tiles_4_title', $postTilesSettingsPage); ?>
				</a></h2>
			<?php else :?>
			<h2><a class="tile-heading-link" href="/post-tiles-4">Post Tiles 4</a></h2>
					<?php endif; ?>
			<hr class="short" />
		<div class="row">
			<?php
			$highlights_query_args = array(
				'post_type' => 'post-tiles-4',
				'posts_per_page' => 6,
			);

			$highlights_query = new WP_Query( $highlights_query_args );
			if ( $highlights_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $highlights_query->have_posts() ) : $highlights_query->the_post(); ?>
				<article class="highlight col-lg-3">
					<div class="article-text">
						<p class="article-title"><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></p>
						<p><?php the_field('story_summary'); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
			<?php else: ?>
				<article class="col-lg-3 text-center empty">
						<p>No highlights to mention.</p>
				</article>
			<?php endif; ?>
			
			
			
			<?php wp_reset_postdata();?>
		</div>
		<div class="view-all">
			<a href="<?php the_field('post_tiles_4_url', $postTilesSettingsPage); ?>" class="btn btn-primary-outline">View All</a>
		</div>
	</div>
	</section>
	</div>
</main>
<?php
get_footer();
