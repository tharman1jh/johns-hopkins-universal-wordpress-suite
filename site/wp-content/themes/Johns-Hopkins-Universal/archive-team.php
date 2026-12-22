<?php
/**
 * The template for displaying aarchive pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Team Archive Page Template
 * @package Johns Hopkins University
 */
get_header();
$getTeamSettings = get_page_by_path( '/site-profile', '', 'page' );
$getTeamStatus = get_field('team_member_sorting', $getTeamSettings);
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
		<div>TESTING TESTING TESTING.</div> 
		<div class="row">
		<?php
			
			if($getTeamStatus == 1){
				$team_query_args = array(
				'post_type' => 'team',
				'posts_per_page' => 200,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$team_query = new WP_Query( $team_query_args);
			}
			else{
				$team_query_args = array(
				'post_type' => 'team',
				'posts_per_page' => 200,
				'order' => 'DESC'
			);
				$team_query = new WP_Query( $team_query_args);
				if ( ! function_exists( 'customCompare' ) ) {
					function customCompare( $a, $b ) {
						$a_last = end( explode( ',', $a->post_title ) );
						$b_last = end( explode( ',', $b->post_title ) );
						return strcasecmp( $a_last, $b_last );
					}
				}
				if ( $team_query instanceof WP_Query && is_array( $team_query->posts ) ) {
					usort( $team_query->posts, 'customCompare' );
				}
				// sort function
//			function wpd_last_name_sort( $a, $b ) {
//				$a_last = end(explode(' ', $a->post_title));
//				$b_last = end(explode(' ', $b->post_title));
//				return strcasecmp( $a_last, $b_last );
//			}
			// sort posts
//			usort( $team_query->posts, 'wpd_last_name_sort' );
				
				
			}
			
			// set post object to first post in sorted list
			if ( isset( $team_query ) && $team_query instanceof WP_Query && ! empty( $team_query->posts ) ) {
				$team_query->post = $team_query->posts[0];
			}
			if ( isset( $team_query ) && $team_query->have_posts() ) : ?>
			
			<!-- begin loop -->
			<?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
			<div class="col-lg-3">
				<div class="bio">
					<div class="bio-img">
						<?php if( get_field('member_image') ): ?>
						<img src="<?php the_field('member_image'); ?>" alt="<?php the_title(); ?>" />
						<?php else :?>
						<img src="<?php bloginfo('stylesheet_directory'); ?>/assets/img/JHM_avatar.png" alt="<?php the_title(); ?>" />
						<?php endif; ?>
					</div>
					<h2><?php the_title(); ?></h2>
					<p><?php the_field('job_title'); ?></p>
					<?php if( get_field('has_bio') ): ?>
					<?php if( get_field('external_link') == 1 ): ?>
					<p><a class="bio-link ext-link" target="_blank" href="<?php the_field('external_url') ?>">View Bio</a></p>
					<?php else :?>
				<p><a class="bio-link" href="<?php the_permalink() ?>">View Bio</a></p>
					<?php endif; ?>
			<?php else :?>
			<p></p>
			<?php endif; ?>
					
				</div>
			</div>
			<?php endwhile; ?>
			<?php else: ?>
				<article class="col-lg-3 text-center">
						<p>No team members have been added.</p>
				</article>
			<?php endif; ?>
			<?php wp_reset_postdata();?>
		</div>
	</section>
</main>
<?php
get_footer();
