<?php
/**
 * The template for displaying aarchive pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 ** Template Name: Team Archive Page Template
 * @package Johns Hopkins Enterprise
 */
get_header();
?>
	<div class="secondary-jumbotron" role="banner" aria-label="Page Banner">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1 role="heading" aria-label="Page Heading">Meet The Team</h1>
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
		<div class="row">
		<?php
			$siteProfilePage = get_page_by_path( 'site-profile', '', 'page' );
			
			if(get_field('team_member_sorting', $siteProfilePage) == 1){
				$team_query_args = array(
				'post_type' => 'team',
				'posts_per_page' => -1,
				'orderby' => 'menu_order',
				'page-attributes' => 'true',
				'order' => 'ASC'
			);
				$team_query = new WP_Query( $team_query_args);
					}
			else{
				$team_query_args = array(
				'post_type' => 'team',
				'posts_per_page' => -1,
				'orderby' => 'title',
				'order' => 'DESC'
			);
				$team_query = new WP_Query( $team_query_args);
				// sort function
			function wpd_last_name_sort( $a, $b ) {
				$a_last = end(explode(' ', $a->post_title));
				$b_last = end(explode(' ', $b->post_title));
				return strcasecmp( $a_last, $b_last );
			}
			// sort posts
			usort( $team_query->posts, 'wpd_last_name_sort' );
				
				
			}
			
			// set post object to first post in sorted list
			$team_query->post = $team_query->posts[0];
			if ( $team_query->have_posts() ) : ?>
			
			<!-- begin loop -->
			<?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
			<div class="col-lg-3">
				<div class="bio">
					<div class="bio-img">
						<?php if( get_field('member_image') ): ?>
						<img src="<?php the_field('member_image'); ?>" alt="<?php the_title(); ?>" />
						<?php else :?>
						<img src="<?php bloginfo('template_url'); ?>/assets/img/JHU_avatar.png" alt="<?php the_title(); ?>" />
						<?php endif; ?>
					</div>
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
