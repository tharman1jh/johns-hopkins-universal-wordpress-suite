<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Front Page Template
 * @package Johns Hopkins University
 */
get_header();
$postTilesSettingsPage = get_page_by_path( 'post-tiles-settings', '', 'page' );
$homePage = get_page_by_path( '/home', '', 'page' );
$displaySettingsPage = get_page_by_path( 'display-settings', '', 'page' );
?>
<main role="main" id="main" tabindex="-1">
<div class="jumbotron <?php if( get_field('homepage_banner_size', $displaySettingsPage) ): ?><?php the_field('homepage_banner_size', $displaySettingsPage); else :?><?php endif; ?>">
		<div class="container-fluid">
			<!--?php if( get_field('homepage_banner_image') == 1 ): ?-->
			<?php 
			$banner_image_url = get_field('banner_image', $displaySettingsPage);
			$banner_alt = '';
			if ($banner_image_url) {
				$banner_attachment_id = attachment_url_to_postid($banner_image_url);
				if ($banner_attachment_id) {
					$banner_alt = wp_get_attachment_image_alt($banner_attachment_id);
				}
			}
			if ($banner_image_url): ?>
				<img fetchpriority="high" src="<?php echo esc_url($banner_image_url); ?>" alt="<?php echo esc_attr($banner_alt ?: get_the_title() . ' Site Banner'); ?>" />
			<?php else :?>
			
			<?php endif; ?>
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1>
						<?php if( get_field('banner_text', $displaySettingsPage) ): ?>
    						<?php the_field('banner_text', $displaySettingsPage); 
						else :?>
						Value Proposition or Positioning Statement
						<?php endif; ?>
					</h1>
					<?php if( get_field('call_to_action_location', $displaySettingsPage) == 'banner' && get_field('homepage_banner_size', $displaySettingsPage) == 'large'): ?>
					<div class="cta-wrap">
						<?php if( get_field('call_to_action_pre-text', $displaySettingsPage)): ?>
						<p class="cta-text"><?php echo get_field('call_to_action_pre-text', $displaySettingsPage) ?></p>
						<?php else: ?>
						<?php endif ?>
					   <a class="btn btn-primary cta-button" <?php if( get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank"<?php else: ?><?php endif ?> href="<?php echo get_field('call_to_action_button_url', $displaySettingsPage) ?>"><?php echo get_field('call_to_action_button_text', $displaySettingsPage) ?></a>
						</div>
					<?php else: ?>
					<?php endif ?>
				</div>
			</div>
			<!--?php else :?-->
			
			<!--?php endif; ?-->
		</div>
	</div>
<div class="lists">
	<?php if( get_field('show_post_tiles_1_on_homepage', $postTilesSettingsPage) == 1 ): ?>
		<?php if( get_field('post_tiles_1_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 1 ): ?>
	<section class="initiatives check-1">
		<div class="inner-wrap">
			<?php 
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
			if(get_field('post_tile_1_sorting', $postTilesSettingsPage) == 1){
				$list1_query_args = array(
				'post_type' => 'post-tiles-1',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list1_query = new WP_Query( $list1_query_args);
					}
			else{
				$list1_query_args = array(
				'post_type' => 'post-tiles-1',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list1_query = new WP_Query( $list1_query_args);
			}
			if ( $list1_query->have_posts() ) : ?>
			<!-- begin loop -->
			<?php while ( $list1_query->have_posts() ) : $list1_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	<?php if( get_field('show_post_tiles_2_on_homepage', $postTilesSettingsPage) == 1 ): ?>
	<?php if( get_field('post_tiles_2_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 1 ): ?>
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
			if(get_field('post_tile_2_sorting', $postTilesSettingsPage) == 1){
				$list2_query_args = array(
				'post_type' => 'post-tiles-2',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list2_query = new WP_Query( $list2_query_args);
					}
			else{
				$list2_query_args = array(
				'post_type' => 'post-tiles-2',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list2_query = new WP_Query( $list2_query_args);
			}
			if ( $list2_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $list2_query->have_posts() ) : $list2_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	<?php if( get_field('show_post_tiles_3_on_homepage', $postTilesSettingsPage) == 1 ): ?>
	<?php if( get_field('post_tiles_3_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 1 ): ?>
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
			if(get_field('post_tile_3_sorting', $postTilesSettingsPage) == 1){
				$list3_query_args = array(
				'post_type' => 'post-tiles-3',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list3_query = new WP_Query( $list3_query_args);
					}
			else{
				$list3_query_args = array(
				'post_type' => 'post-tiles-3',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list3_query = new WP_Query( $list3_query_args);
			}
			if ( $list3_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $list3_query->have_posts() ) : $list3_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	<?php if( get_field('show_post_tiles_4_on_homepage', $postTilesSettingsPage) == 1 ): ?>
	<?php if( get_field('post_tiles_4_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 1 ): ?>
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
			if(get_field('post_tile_4_sorting', $postTilesSettingsPage) == 1){
				$list4_query_args = array(
				'post_type' => 'post-tiles-4',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list4_query = new WP_Query( $list4_query_args);
					}
			else{
				$list4_query_args = array(
				'post_type' => 'post-tiles-4',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list4_query = new WP_Query( $list4_query_args);
			}
			if ( $list4_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $list4_query->have_posts() ) : $list4_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	</div>
	<section class="mb-5">
		<?php if(have_posts()) : while(have_posts()) : the_post();?>
			<?php the_content();?>
		<?php endwhile; endif;?>
		<?php if( get_field('block_title_one') ): ?>
		<div class="custom-image-box-container block-one container stories">
				<div class="row">
					<div class="col-lg img-container">
						<?php $img_one = get_field('block_image_one'); if( $img_one ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_one); ?>" alt="<?php the_field('block_title_one'); ?>" />
						<?php endif; ?>
					</div>
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_one'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_one'); ?></p>
						<?php if( get_field('block_link_1_external', $homePage) == 0):?>
						<?php $link_one = get_field('block_link_one'); if( $link_one ): ?>
						<a href="<?php echo esc_url($link_one); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_one', $homePage) != ""):?>
							<?php the_field('block_link_text_one'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_1_external', $homePage) == 1):?>
						<?php $link_one_ext = get_field('block_external_link_one'); if( $link_one_ext ): ?>
						<a href="<?php echo esc_url($link_one_ext); ?>" target="_blank" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_one', $homePage) != ""):?>
							<?php the_field('block_link_text_one'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<?php if( get_field('block_title_two') ): ?>
		<div class="custom-image-box-container block-two container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_two'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_two'); ?></p>
						<?php if( get_field('block_link_2_external', $homePage) == 0):?>
						<?php $link_two = get_field('block_link_two'); if( $link_two ): ?>
						<a href="<?php echo esc_url($link_two); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_two', $homePage) != ""):?>
							<?php the_field('block_link_text_two'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_2_external', $homePage) == 1):?>
						<?php $link_two_ext = get_field('block_external_link_two'); if( $link_two_ext ): ?>
						<a href="<?php echo esc_url($link_two_ext); ?>" target="_blank" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_two', $homePage) != ""):?>
							<?php the_field('block_link_text_two'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
					<div class="col-lg img-container">
						<?php $img_two = get_field('block_image_two'); if( $img_two ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_two); ?>" alt="<?php the_field('block_title_two'); ?>" />
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<?php if( get_field('block_title_three') ): ?>
		<div class="custom-image-box-container block-three container stories">
				<div class="row">
					<div class="col-lg img-container">
						<?php $img_three = get_field('block_image_three'); if( $img_three ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_three); ?>" alt="<?php the_field('block_title_three'); ?>" />
						<?php endif; ?>
					</div>
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_three'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_three'); ?></p>
						<?php if( get_field('block_link_3_external', $homePage) == 0):?>
						<?php $link_three = get_field('block_link_three'); if( $link_three ): ?>
						<a href="<?php echo esc_url($link_three); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_three', $homePage) != ""):?>
							<?php the_field('block_link_text_three'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_3_external', $homePage) == 1):?>
						<?php $link_three_ext = get_field('block_external_link_three'); if( $link_three_ext ): ?>
						<a href="<?php echo esc_url($link_three_ext); ?>" target="_blank" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_three', $homePage) != ""):?>
							<?php the_field('block_link_text_three'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<?php if( get_field('block_title_four') ): ?>
		<div class="custom-image-box-container block-four container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php the_field('block_title_four'); ?></h2>
						<hr class="short"/>
						<p><?php the_field('block_content_four'); ?></p>
						<?php if( get_field('block_link_4_external', $homePage) == 0):?>
						<?php $link_four = get_field('block_link_four'); if( $link_four ): ?>
						<a href="<?php echo esc_url($link_four); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_four', $homePage) != ""):?>
							<?php the_field('block_link_text_four'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_4_external', $homePage) == 1):?>
						<?php $link_four_ext = get_field('block_external_link_four'); if( $link_four_ext ): ?>
						<a href="<?php echo esc_url($link_four_ext); ?>" target="_blank" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_four', $homePage) != ""):?>
							<?php the_field('block_link_text_four'); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
					<div class="col-lg img-container">
						<?php $img_four = get_field('block_image_four'); if( $img_four ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_four); ?>" alt="<?php the_field('block_title_four'); ?>" />
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</section>

	<?php if (get_field('hub_feed', $homePage) == 1): ?>
		<div class="feed-container">
			<?php get_template_part('hub-feed'); ?>
		</div>
	<?php endif; ?>

<div class="lists">
	<?php if( get_field('show_post_tiles_1_on_homepage', $postTilesSettingsPage) == 1 ): ?>
	<?php if( get_field('post_tiles_1_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 0 ): ?>
	<section class="initiatives check-1">
		<div class="inner-wrap">
			<?php 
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
			if(get_field('post_tile_1_sorting', $postTilesSettingsPage) == 1){
				$list1_query_args = array(
				'post_type' => 'post-tiles-1',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list1_query = new WP_Query( $list1_query_args);
					}
			else{
				$list1_query_args = array(
				'post_type' => 'post-tiles-1',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list1_query = new WP_Query( $list1_query_args);
			}
			if ( $list1_query->have_posts() ) : ?>
			<!-- begin loop -->
			<?php while ( $list1_query->have_posts() ) : $list1_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	<?php if( get_field('show_post_tiles_2_on_homepage', $postTilesSettingsPage) == 1 ): ?>
	<?php if( get_field('post_tiles_2_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 0 ): ?>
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
			if(get_field('post_tile_2_sorting', $postTilesSettingsPage) == 1){
				$list2_query_args = array(
				'post_type' => 'post-tiles-2',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list2_query = new WP_Query( $list2_query_args);
					}
			else{
				$list2_query_args = array(
				'post_type' => 'post-tiles-2',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list2_query = new WP_Query( $list2_query_args);
			}
			if ( $list2_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $list2_query->have_posts() ) : $list2_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	<?php if( get_field('show_post_tiles_3_on_homepage', $postTilesSettingsPage) == 1 ): ?>
	<?php if( get_field('post_tiles_3_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 0 ): ?>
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
			if(get_field('post_tile_3_sorting', $postTilesSettingsPage) == 1){
				$list3_query_args = array(
				'post_type' => 'post-tiles-3',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list3_query = new WP_Query( $list3_query_args);
					}
			else{
				$list3_query_args = array(
				'post_type' => 'post-tiles-3',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list3_query = new WP_Query( $list3_query_args);
			}
			if ( $list3_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $list3_query->have_posts() ) : $list3_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	<?php if( get_field('show_post_tiles_4_on_homepage', $postTilesSettingsPage) == 1 ): ?>
	<?php if( get_field('post_tiles_4_before_after_homepage_featured_blocks', $postTilesSettingsPage) == 0 ): ?>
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
			if(get_field('post_tile_4_sorting', $postTilesSettingsPage) == 1){
				$list4_query_args = array(
				'post_type' => 'post-tiles-4',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$list4_query = new WP_Query( $list4_query_args);
					}
			else{
				$list4_query_args = array(
				'post_type' => 'post-tiles-4',
				'posts_per_page' => 6,
				'orderby' => 'date',
				'order' => 'DESC'
			);
				$list4_query = new WP_Query( $list4_query_args);
			}
			if ( $list4_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $list4_query->have_posts() ) : $list4_query->the_post(); ?>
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
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	</div>
</main>
<?php
get_footer();
