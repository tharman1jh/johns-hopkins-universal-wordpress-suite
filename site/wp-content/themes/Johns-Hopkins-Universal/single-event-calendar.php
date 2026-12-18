<?php 
/* Template Name: Change Control Calendar Page Template */ 
/*
Template Post Type: post, it-services
*/
?>
<?php get_header();?>
<main role="main" id="main" tabindex="-1">
<div class="section-header">
	<nav class="container hr" aria-label="Breadcrumb">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</nav>
</div>
<div class="section-header">
	<div class="container hr">
		<h1><?php the_title();?></h1>
	</div>
</div>
<section class="careers wh-bg">
	<div class="container-fluid">
			<section class="calendar-section">
				<div id="myCalendar"></div>
			</section>
		</div>
	</div>
</section>
</main>
<?php get_footer('events');?>