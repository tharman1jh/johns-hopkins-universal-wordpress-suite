<?php
/**
 * The template for displaying server error pages (500 Internal Server Error)
 *
 * WordPress uses this when a fatal PHP error occurs and WP_DEBUG is off.
 * When WP_DEBUG is on, WordPress shows the actual error instead.
 *
 * @package Johns Hopkins University
 */

get_header();
?>
<main role="main" id="main" tabindex="-1">
<section class="container pt-2 text-center" id="error-500-wrapper">
	<h1><?php esc_html_e( 'Something Went Wrong', 'jhu' ); ?></h1>
	<p class="w-50 m-auto"><?php esc_html_e( 'The server encountered an unexpected error. Our team has been notified. Please try again later or contact the site administrator for assistance.', 'jhu' ); ?></p>
	<p class="my-5">
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'jhu' ); ?></a>
	</p>
</section>
</main>
<?php
get_footer();
