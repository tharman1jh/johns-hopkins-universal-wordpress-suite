<?php
/**
 * Post Tiles archive helpers.
 *
 * @package Johns-Hopkins-Universal
 */

if ( ! function_exists( 'jhu_uwpt_render_post_tiles_archive' ) ) {
	/**
	 * Render a Post Tiles archive listing for a slot (1-4).
	 *
	 * @param int $slot Slot number.
	 * @return void
	 */
	function jhu_uwpt_render_post_tiles_archive( $slot ) {
		$slot = (int) $slot;
		if ( $slot < 1 || $slot > 4 ) {
			return;
		}

		$post_type      = 'post-tiles-' . $slot;
		$settings_id    = function_exists( 'jhu_uwpt_get_page_id_by_slug' ) ? jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' ) : 0;
		$title          = ( $settings_id && function_exists( 'get_field' ) ) ? get_field( 'post_tiles_' . $slot . '_title', $settings_id ) : '';
		$summary        = ( $settings_id && function_exists( 'get_field' ) ) ? get_field( 'post_tiles_' . $slot . '_summary', $settings_id ) : '';
		$manual_sort    = ( $settings_id && function_exists( 'get_field' ) ) ? (int) get_field( 'post_tile_' . $slot . '_sorting', $settings_id ) : 0;

		$query_args = array(
			'post_type'      => $post_type,
			'posts_per_page' => 200,
			'orderby'        => ( 1 === $manual_sort ) ? 'menu_order' : 'date',
			'order'          => ( 1 === $manual_sort ) ? 'ASC' : 'DESC',
			'no_found_rows'  => true,
		);
		if ( 1 === $manual_sort ) {
			$query_args['page-attributes'] = 'true'; // preserved legacy arg
		}

		$query = new WP_Query( $query_args );
		?>
		<main role="main" id="main" tabindex="-1">
			<div class="secondary-jumbotron">
				<div class="container-fluid">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/small_banner@2x.png' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?> Site Banner" />
					<div class="jumbotron-overlay">
						<div class="inner-wrap">
							<h1><?php echo esc_html( $title ? (string) $title : 'Post Tiles ' . $slot ); ?></h1>
						</div>
					</div>
				</div>
			</div>
			<nav class="container" aria-label="Breadcrumb">
				<div class="breadcrumb"><?php get_breadcrumb(); ?></div>
			</nav>
			<section id="mainContent" class="container pt-2">
				<div class="narrow-width">
					<p><?php echo wp_kses_post( (string) $summary ); ?></p>
					<div class="hr"></div>
					<?php if ( $query->have_posts() ) : ?>
						<?php while ( $query->have_posts() ) : $query->the_post(); ?>
							<article class="initiative">
								<div class="article-text">
									<div class="article-img">
										<?php $story_image = function_exists( 'get_field' ) ? get_field( 'story_image' ) : ''; ?>
										<?php if ( $story_image ) : ?>
											<a href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( (string) $story_image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?> Featured Image" /></a>
										<?php endif; ?>
									</div>
									<p class="article-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
									<p><?php echo wp_kses_post( (string) ( function_exists( 'get_field' ) ? get_field( 'story_summary' ) : '' ) ); ?></p>
								</div>
							</article>
						<?php endwhile; ?>
					<?php else : ?>
						<article class="col-lg-3 text-center">
							<p>No initiatives to mention.</p>
						</article>
					<?php endif; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			</section>
		</main>
		<?php
	}
}


if ( ! function_exists( 'jhu_uwpt_render_post_tile_single' ) ) {
	/**
	 * Render a single Post Tile post.
	 *
	 * @return void
	 */
	function jhu_uwpt_render_post_tile_single() {
		?>
		<main role="main" id="main" tabindex="-1">
			<div class="secondary-jumbotron">
				<div class="container-fluid">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/small_banner@2x.png' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?> Site Banner" />
					<div class="jumbotron-overlay">
						<div class="inner-wrap">
							<h1><?php the_title(); ?></h1>
						</div>
					</div>
				</div>
			</div>
			<nav class="container" aria-label="Breadcrumb">
				<div class="breadcrumb"><?php get_breadcrumb(); ?></div>
			</nav>

			<section id="mainContent" class="container pt-2">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<?php $story_image = function_exists( 'get_field' ) ? get_field( 'story_image' ) : ''; ?>
						<?php if ( $story_image ) : ?>
							<div class="story-img-crop">
								<img src="<?php echo esc_url( (string) $story_image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?> Featured Image" />
							</div>
						<?php endif; ?>
						<div class="narrow-width"><?php the_content(); ?></div>
					<?php endwhile; ?>
				<?php else : ?>
					<span>Sorry, no posts matched your criteria.</span>
				<?php endif; ?>
			</section>
		</main>
		<?php
	}
}
