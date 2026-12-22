<?php
/**
 * The template for displaying Event Clendar
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Calendar Archive Template
 * @package Johns Hopkins University
 */
get_header();
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">

			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1>
						Event Calendar
					</h1>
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
		<section class="calendar-section"><div id="myCalendar"></div></section>
	</section>
	</main>
<?php
get_footer('events');
