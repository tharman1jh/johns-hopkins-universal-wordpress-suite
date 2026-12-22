<?php
/**
 * Front-page helpers (settings lookups and post tile rendering).
 *
 * @package Johns Hopkins Universal
 */

if ( ! function_exists( 'jhu_uwpt_get_page_id_by_slug' ) ) {
	function jhu_uwpt_get_page_id_by_slug( $slug ) {
		static $cache = array();
		$slug = (string) $slug;
		if ( array_key_exists( $slug, $cache ) ) {
			return $cache[ $slug ];
		}
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		$cache[ $slug ] = ( $page instanceof WP_Post ) ? (int) $page->ID : 0;
		return $cache[ $slug ];
	}
}

if ( ! function_exists( 'jhu_uwpt_post_tiles_query' ) ) {
	function jhu_uwpt_post_tiles_query( $slot, $settings_page_id ) {
		$slot = (string) $slot;
		$sort_by_menu = (int) get_field( 'post_tile_' . $slot . '_sorting', $settings_page_id ) === 1;
		return new WP_Query( array(
			'post_type'              => 'post-tiles-' . $slot,
			'posts_per_page'         => 6,
			'orderby'                => $sort_by_menu ? 'menu_order' : 'date',
			'order'                  => $sort_by_menu ? 'ASC' : 'DESC',
			'no_found_rows'          => true,
			'ignore_sticky_posts'    => true,
			'update_post_term_cache' => false,
		) );
	}
}

if ( ! function_exists( 'jhu_uwpt_render_home_post_tiles' ) ) {
	/**
	 * Render a homepage post tiles section for a slot (1-4).
	 *
	 * @param string $slot             Slot number as string.
	 * @param int    $settings_page_id Post Tiles settings page ID.
	 * @param int    $position         1 = before featured blocks, 0 = after.
	 * @param array  $args             Display args (section_class, article_class, empty_text).
	 */
	function jhu_uwpt_render_home_post_tiles( $slot, $settings_page_id, $position = 1, $args = array() ) {
		$slot = (string) $slot;
		$settings_page_id = (int) $settings_page_id;
		$position = (int) $position;
		$defaults = array(
			'section_class' => 'initiatives',
			'article_class' => 'home-initiative col-lg-3',
			'empty_text'    => __( 'No initiatives to mention.', 'johns-hopkins-universal' ),
		);
		$args = wp_parse_args( $args, $defaults );

		$show = (int) get_field( 'show_post_tiles_' . $slot . '_on_homepage', $settings_page_id ) === 1;
		$slot_position = (int) get_field( 'post_tiles_' . $slot . '_before_after_homepage_featured_blocks', $settings_page_id );
		if ( ! $show || $slot_position !== $position ) {
			return;
		}

		$title = (string) get_field( 'post_tiles_' . $slot . '_title', $settings_page_id );
		$url   = (string) get_field( 'post_tiles_' . $slot . '_url', $settings_page_id );
		$display_title = $title !== '' ? $title : sprintf( /* translators: %s: post tile slot number */ __( 'Post Tiles %s', 'johns-hopkins-universal' ), $slot );
		$display_url   = $url !== '' ? $url : home_url( '/post-tiles-' . $slot . '/' );
		$query = jhu_uwpt_post_tiles_query( $slot, $settings_page_id );
		?>
	<section class="<?php echo esc_attr( $args['section_class'] ); ?> check-<?php echo esc_attr( $slot ); ?>">
		<div class="inner-wrap">
			<h2><a class="tile-heading-link" href="<?php echo esc_url( $display_url ); ?>"><?php echo esc_html( $display_title ); ?></a></h2>
			<hr class="short" />
		<div class="row">
		<?php if ( $query->have_posts() ) : ?>
			<?php while ( $query->have_posts() ) : $query->the_post(); ?>
				<article class="<?php echo esc_attr( $args['article_class'] ); ?>">
					<div class="article-text">
						<p class="article-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></p>
						<p><?php echo esc_html( (string) get_field( 'story_summary' ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
				<article class="col-lg-3 text-center empty">
						<p><?php echo esc_html( $args['empty_text'] ); ?></p>
				</article>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
		</div>
		<div class="view-all">
			<a href="<?php echo esc_url( $display_url ); ?>" class="btn btn-primary-outline"><?php esc_html_e( 'View All', 'johns-hopkins-universal' ); ?></a>
		</div>
	</div>
	</section>
		<?php
	}
}
