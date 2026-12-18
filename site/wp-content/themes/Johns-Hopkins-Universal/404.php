<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Johns Hopkins University
 */

get_header();
?>
<nav class="container" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>
<main role="main" id="main" tabindex="-1">
<section class="container pt-2 text-center" id="error-404-wrapper">
	<h1><?php esc_html_e( 'Page Not Found', 'jhu' ); ?></h1>
	<p class="w-50 m-auto"><?php esc_html_e( 'Sorry, the requested page could not be found. Try retyping the URL or return to the home page.', 'jhu' ); ?></p>
	<p class="my-5"><a class="btn btn-primary" href="/">Back to Home</a></p>
</section>
</main>
<?php
get_footer();
