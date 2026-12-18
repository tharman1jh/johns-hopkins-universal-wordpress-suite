<?php
/**
 * The template for displaying Custom Search Results
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 ** Template Name: Google Custom Search Results Template
 * @package Johns Hopkins Enterprise
 */
get_header();
?>
	<div class="secondary-jumbotron" role="banner" aria-label="Page Banner">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1 role="heading" aria-label="Page Heading">
						<?php if ( has_excerpt() ) {
							the_excerpt;
							} else { 
							the_title();
					} ?>
					</h1>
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

<script async src="https://cse.google.com/cse.js?cx=90506f11d530f4c24"></script>
		<div class="results-search-box">
		<?php get_search_form(); ?>
		</div>
<div class="gcse-searchresults-only"></div>
	</section>
</main>
<?php
get_footer();
