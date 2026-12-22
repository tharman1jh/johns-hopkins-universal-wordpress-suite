<?php
/**
 * Team archive template.
 *
 * Template Name: Team Archive Page Template
 * @package Johns Hopkins University
 */
get_header();

$team_query = function_exists( 'jhu_uwpt_get_team_query' ) ? jhu_uwpt_get_team_query() : new WP_Query(
	array(
		'post_type'      => 'team',
		'posts_per_page' => 200,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1>Meet The team</h1>
				</div>
			</div>
		</div>
	</div>
	<nav class="container" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>
	<section id="mainContent" class="container pt-2">
		<div class="row">
			<?php if ( $team_query->have_posts() ) : ?>
				<?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
					<div class="col-lg-3">
						<div class="bio">
							<div class="bio-img">
								<?php
								$member_image = function_exists( 'get_field' ) ? get_field( 'member_image' ) : '';
								$member_name  = get_the_title();
								?>
								<?php if ( $member_image ) : ?>
									<img src="<?php echo esc_url( $member_image ); ?>" alt="<?php echo esc_attr( $member_name ); ?>" />
								<?php else : ?>
									<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/JHM_avatar.png' ); ?>" alt="<?php echo esc_attr( $member_name ); ?>" />
								<?php endif; ?>
							</div>
							<h2><?php the_title(); ?></h2>
							<p><?php the_field( 'job_title' ); ?></p>
							<?php if ( function_exists( 'get_field' ) && get_field( 'has_bio' ) ) : ?>
								<?php if ( get_field( 'external_link' ) == 1 ) : ?>
									<?php $external_url = get_field( 'external_url' ); ?>
									<p><a class="bio-link ext-link" target="_blank" href="<?php echo esc_url( $external_url ); ?>">View Bio</a></p>
								<?php else : ?>
									<p><a class="bio-link" href="<?php the_permalink(); ?>">View Bio</a></p>
								<?php endif; ?>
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
