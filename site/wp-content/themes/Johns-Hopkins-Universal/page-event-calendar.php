<?php
/**
 * The template for displaying calendar
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Calendar Page Template
 * @package Johns Hopkins University
 */
get_header();
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/small_banner@2x.png" alt="<?php the_title(); ?> Site Banner" />
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php the_excerpt(); ?></p>
				<?php endif; ?>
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
		<!--div class="narrow-width"-->
		<section class="calendar-section"><div id="myCalendar"></div></section>
		<!--/div-->
	</section>
	</main>
<?php get_footer('events'); ?>