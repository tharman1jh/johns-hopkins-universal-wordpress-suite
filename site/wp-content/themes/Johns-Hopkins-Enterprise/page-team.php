<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 ** Template Name: Team Page Template
 * Template Post Type: page, team
 * @package Johns Hopkins Enterprise
 */
get_header();
?>
	<div class="secondary-jumbotron" role="banner" aria-label="Page Banner">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1 role="heading" aria-label="Page Heading"><?php the_archive_title() ?></h1>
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
	
	<p>This is a team template</p>
	<section class="container pt-2">
		<div class="row">
		<?php
			$team_query_args = array(
				'post_type' => 'team',
				'posts_per_page' => -1,
				'orderby' => array( 'menu_order' => 'DESC', 'name' => 'ASC' ),
				'order' => 'DESC'
			);
			// sort function
			function wpd_last_name_sort( $a, $b ) {
				$a_last = end(explode(' ', $a->post_title));
				$b_last = end(explode(' ', $b->post_title));
				return strcasecmp( $a_last, $b_last );
			}

			$team_query = new WP_Query( $team_query_args);
			// sort posts
			usort( $team_query->posts, 'wpd_last_name_sort' );

			// set post object to first post in sorted list
			$team_query->post = $team_query->posts[0];
			if ( $team_query->have_posts() ) : ?>

			<!-- begin loop -->
			<?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
			<div class="col-lg-3">
				<div class="bio">
					<div class="bio-img"><img src="<?php the_field('member_image'); ?>" alt="<?php the_title(); ?>" /></div>
					<h5><?php the_title(); ?></h5>
					<p><?php the_field('job_title'); ?></p>
					<?php if( get_field('has_bio') ): ?>
				<p><a class="bio-link" href="<?php the_permalink() ?>">View Bio</a></p>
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
