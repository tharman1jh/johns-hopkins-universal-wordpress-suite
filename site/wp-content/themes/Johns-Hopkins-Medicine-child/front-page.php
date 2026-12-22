<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 ** Template Name: Front Page Template
 * @package Johns Hopkins Universal
 */
get_header();
$postTilesSettingsPage = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
$homePage = jhu_uwpt_get_page_id_by_slug( 'home' );
$displaySettingsPage = jhu_uwpt_get_page_id_by_slug( 'display-settings' );
$displaySettingsID = $displaySettingsPage ? $displaySettingsPage->ID : null;
?>
<main role="main" id="main" tabindex="-1">
<div class="jumbotron <?php if( get_field('homepage_banner_size', $displaySettingsPage) ): ?><?php echo esc_attr( (string) get_field('homepage_banner_size', $displaySettingsPage) ); else :?><?php endif; ?>">
		<div class="container-fluid">
			<!--?php if( get_field('homepage_banner_image') == 1 ): ?-->
			<?php
			$banner_image_url = '';
			if ($displaySettingsPage) {
				$banner_image_raw = get_field('banner_image', $displaySettingsPage);
				if (is_string($banner_image_raw) && $banner_image_raw !== '') {
					$banner_image_url = $banner_image_raw;
				}
			}
			if ($banner_image_url): ?>
				<img fetchpriority="high" src="<?php echo esc_url($banner_image_url); ?>" alt="<?php the_title(); ?> Site Banner" />
			<?php else :?>
			<img fetchpriority="high" src="<?php bloginfo('stylesheet_directory'); ?>/assets/img/Banner_02.png" alt="<?php the_title(); ?> Site Banner" />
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
						<p class="cta-text"><?php echo esc_html( (string) get_field('call_to_action_pre-text', $displaySettingsPage) ); ?></p>
						<?php else: ?>
						<?php endif ?>
					   <a class="btn btn-primary cta-button" <?php if( get_field('external_button_url', $displaySettingsPage) == 1): ?>target="_blank" rel="noopener noreferrer"<?php else: ?><?php endif ?> href="<?php echo esc_url( (string) get_field('call_to_action_button_url', $displaySettingsPage) ); ?>"><?php echo esc_html( (string) get_field('call_to_action_button_text', $displaySettingsPage) ); ?></a>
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
			$postTilesSettingsPage = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
			if( get_field('post_tiles_1_title', $postTilesSettingsPage)): ?>
			<h2><?php if( get_field('post_tiles_1_url') != ''):?><a class="tile-heading-link" href="<?php the_field('post_tiles_1_url', $postTilesSettingsPage); ?>">
				<?php the_field('post_tiles_1_title', $postTilesSettingsPage); ?>
			</a><?php else :?>
				<?php the_field('post_tiles_1_title', $postTilesSettingsPage); ?>
				<?php endif; ?></h2>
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
			<?php if( get_field('show_view_all_post_tiles_1_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_1_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_1_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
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
			<?php if( get_field('show_view_all_post_tiles_2_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_2_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_2_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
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
			<?php if( get_field('show_view_all_post_tiles_3_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_3_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_3_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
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
			<?php if( get_field('show_view_all_post_tiles_4_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_4_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_4_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
	</div>
	</section>
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	</div>
	<section class="mb-5">
		<?php if( get_field('display_tiles_blocks', $homePage) == 1 ): ?>
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
		
			
			<!-- ============================================================================================================== --->
			<div class="col-md-12 content">
    <div class = "inner-box content no-right-margin darkviolet">
			
			<div class = "cvf_pag_loading">
				<div class = "cvf_universal_container">
					<div class="cvf-universal-content" aria-live="polite" aria-atomic="false"></div>
				</div>
			</div>
				</div>
			</div>
					
			<!-- ============================================================================================================== --->
					</div>
				<div class="col-lg-4">
				<?php $blog_search_uid = uniqid('blog-search-'); ?>
				<div><form id="blog-searchform" class="blog-search" method="get" action="/">
	<div class="input-group">
		<label for="<?php echo $blog_search_uid; ?>" class="sr-only"><?php echo esc_attr_x( 'Search Blog Posts', 'label', 'jhu' ); ?></label>
		<input type="search" class="field search-field form-control" tabindex="0" id="<?php echo $blog_search_uid; ?>" name="s" value="<?php the_search_query(); ?>" placeholder="<?php echo esc_attr_x( 'Search Blog Posts &hellip;', 'placeholder', 'jhu' ); ?>">
		<button type="submit" name="submit" class="submit search-submit btn btn-primary"><?php echo esc_attr_x( 'Search', 'submit button', 'jhu' ); ?></button>
	</div>
					<input type="hidden" name="post_type" value="post" />
</form></div>
				<div>
					<h2>Categories</h2>
					<div class="blog-categories">
					<?php $categories = get_categories();
foreach($categories as $category) {
   echo '<div class="col-md-4"><a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a></div>';
} ?></div>
					</div>
				</div>
		</div>
		</div>
		<?php endif ?>
		<?php if( get_field('display_tiles_blocks', $homePage) == 0 ): ?>
		<div class="custom-image-box-container block-one container stories">
				<div class="row">
					<div class="col-lg img-container">
						<img class="img-fluid" src="<?php the_field('block_image_one'); ?>" alt="<?php the_field('block_title_one'); ?> Featured Image" />
					</div>
					<div class="col-lg txt-container">
						<h2><?php echo esc_html( (string) get_field('block_title_one') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_one') ); ?></p>
						<?php if( get_field('block_link_1_external', $homePage) == 0):?>
						<a href="<?php the_field('block_link_one'); ?>" class="btn btn-primary" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_one')); ?>">
							<?php if( get_field('block_link_text_one', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_one') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
						<?php if( get_field('block_link_1_external', $homePage) == 1):?>
						<a href="<?php the_field('block_external_link_one'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_one')); ?>">
							<?php if( get_field('block_link_text_one', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_one') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
					</div>
				</div>
			</div>
		<div class="custom-image-box-container block-two container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php echo esc_html( (string) get_field('block_title_two') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_two') ); ?></p>
						<?php if( get_field('block_link_2_external', $homePage) == 0):?>
						<a href="<?php the_field('block_link_two'); ?>" class="btn btn-primary" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_two')); ?>">
							<?php if( get_field('block_link_text_two', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_two') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
						<?php if( get_field('block_link_2_external', $homePage) == 1):?>
						<a href="<?php the_field('block_external_link_two'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_two')); ?>">
							<?php if( get_field('block_link_text_two', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_two') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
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
						<h2><?php echo esc_html( (string) get_field('block_title_three') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_three') ); ?></p>
						<?php if( get_field('block_link_3_external', $homePage) == 0):?>
						<a href="<?php the_field('block_link_three'); ?>" class="btn btn-primary" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_three')); ?>">
							<?php if( get_field('block_link_text_three', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_three') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
						<?php if( get_field('block_link_3_external', $homePage) == 1):?>
						<a href="<?php the_field('block_external_link_three'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_three')); ?>">
							<?php if( get_field('block_link_text_three', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_three') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
					</div>
				</div>
			</div>
		<div class="custom-image-box-container block-four container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php echo esc_html( (string) get_field('block_title_four') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_four') ); ?></p>
						<?php if( get_field('block_link_4_external', $homePage) == 0):?>
						<a href="<?php the_field('block_link_four'); ?>" class="btn btn-primary" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_four')); ?>">
							<?php if( get_field('block_link_text_four', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_four') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
						<?php if( get_field('block_link_4_external', $homePage) == 1):?>
						<a href="<?php the_field('block_external_link_four'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext" aria-label="Learn more about <?php echo esc_attr(get_field('block_title_four')); ?>">
							<?php if( get_field('block_link_text_four', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_four') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif ?>
					</div>
					<div class="col-lg img-container">
						<img class="img-fluid" src="<?php the_field('block_image_four'); ?>" alt="<?php the_field('block_title_four'); ?> Featured Image" />
					</div>
				</div>
			</div>
		<?php endif ?>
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
			$postTilesSettingsPage = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
			if( get_field('post_tiles_1_title', $postTilesSettingsPage)): ?>
			<h2><?php if( get_field('post_tiles_1_url') != ''):?><a class="tile-heading-link" href="<?php the_field('post_tiles_1_url', $postTilesSettingsPage); ?>">
				<?php the_field('post_tiles_1_title', $postTilesSettingsPage); ?>
			</a><?php else :?>
				<?php the_field('post_tiles_1_title', $postTilesSettingsPage); ?>
				<?php endif; ?>
			</h2>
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
			<?php if( get_field('show_view_all_post_tiles_1_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_1_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_1_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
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
			<?php if( get_field('show_view_all_post_tiles_2_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_2_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_2_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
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
			<?php if( get_field('show_view_all_post_tiles_3_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_3_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_3_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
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
			<?php if( get_field('show_view_all_post_tiles_4_on_homepage', $postTilesSettingsPage) == 1): ?>	
		<div class="view-all">
			<a href="<?php the_field('post_tiles_4_url', $postTilesSettingsPage); ?>" class="btn btn-primary" aria-label="View all <?php echo esc_attr(get_field('post_tiles_4_title', $postTilesSettingsPage)); ?>">View All</a>
		</div>
			<?php else: ?>
		<?php endif ?>
	</div>
	</section>
	<?php endif ?>
	<?php else :?>
			
	<?php endif; ?>
	</div>
</main>
<?php
get_footer();
