<?php
/**
 * The template for displaying all single posts
 *
 * @package Johns Hopkins Enterprise
 */
get_header();
?>
	<div class="container">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</div>
<main role="main" id="main" tabindex="-1">
	<section id="mainContent" class="container">
		<div class="row bio-lg">
			<div class=" col-lg-4 bio-img"></div>
			<div class="col-lg-8 bio-body">
				<h3 class="bio-title">
					<span><?php the_title(); ?></span>
				</h3>
				<p>This is a single template</p>
				<p><?php the_content(); ?></p>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
