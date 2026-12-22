<?php
/**
 * Team page template.
 *
 * Template Name: Team Page Template
 * Template Post Type: page, team
 * @package Johns Hopkins University
 */
get_header();

$team_query = new WP_Query(
	array(
		'post_type'      => 'team',
		'posts_per_page' => 200,
		'orderby'        => array(
			'menu_order' => 'DESC',
			'name'       => 'ASC',
		),
		'order'          => 'DESC',
		'no_found_rows'  => true,
	)
);

if ( $team_query instanceof WP_Query && is_array( $team_query->posts ) && ! empty( $team_query->posts ) ) {
	usort(
		$team_query->posts,
		static function ( $a, $b ) {
			$a_title = isset( $a->post_title ) ? (string) $a->post_title : '';
			$b_title = isset( $b->post_title ) ? (string) $b->post_title : '';
			$a_parts = explode( ' ', trim( $a_title ) );
			$b_parts = explode( ' ', trim( $b_title ) );
			$a_last  = (string) end( $a_parts );
			$b_last  = (string) end( $b_parts );
			return strcasecmp( $a_last, $b_last );
		}
	);
	$team_query->post = $team_query->posts[0];
}
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1><?php the_archive_title(); ?></h1>
				</div>
			</div>
		</div>
	</div>
	<nav class="container" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>

	<p>This is a team template</p>
	<section class="container pt-2">
		<div class="row">
			<?php if ( $team_query->have_posts() ) : ?>
				<?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
					<div class="col-lg-3">
						<div class="bio">
							<div class="bio-img">
								<?php $member_image = function_exists( 'get_field' ) ? get_field( 'member_image' ) : ''; ?>
								<img src="<?php echo esc_url( (string) $member_image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
							</div>
							<h2><?php the_title(); ?></h2>
							<p><?php the_field( 'job_title' ); ?></p>
							<?php if ( function_exists( 'get_field' ) && get_field( 'has_bio' ) ) : ?>
								<p><a class="bio-link" href="<?php the_permalink(); ?>">View Bio</a></p>
							<?php else : ?>
								<p></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endwhile; ?>
			<?php else : ?>
				<article class="col-lg-3 text-center">
					<p>No team members have been added.</p>
				</article>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>
</main>
<?php
get_footer();
