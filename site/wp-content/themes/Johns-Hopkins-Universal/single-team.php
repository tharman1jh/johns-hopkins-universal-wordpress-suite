<?php
/**
 * Single team member template.
 *
 * @package Johns Hopkins University
 * Template Post Type: post, team
 */
get_header();

$member_name  = get_the_title();
$member_image = function_exists( 'get_field' ) ? get_field( 'member_image' ) : '';
$job_title    = function_exists( 'get_field' ) ? get_field( 'job_title' ) : '';
?>
<nav class="container" aria-label="Breadcrumb">
	<div class="breadcrumb"><?php get_breadcrumb(); ?></div>
</nav>
<main role="main" id="main" tabindex="-1">
	<section id="mainContent" class="container">
		<div class="narrow-width">
			<div class="row bio-lg">
				<div class="col-lg-4 bio-img">
					<?php if ( $member_image ) : ?>
						<img src="<?php echo esc_url( (string) $member_image ); ?>" alt="<?php echo esc_attr( $member_name ); ?>" />
					<?php else : ?>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/JHU_avatar.png' ); ?>" alt="<?php echo esc_attr( $member_name ); ?>" />
					<?php endif; ?>
				</div>
				<div class="col-lg-7 bio-body">
					<h3 class="bio-title">
						<span><?php echo esc_html( $member_name ); ?></span>
						<span class="job-title"><?php echo esc_html( (string) $job_title ); ?></span>
					</h3>
					<p><?php the_content(); ?></p>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
