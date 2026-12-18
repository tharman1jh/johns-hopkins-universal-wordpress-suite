<?php
/**
 * The template for displaying aarchive pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 ** Template Name: Default Archive Page Template
 * @package Johns Hopkins University
 */
get_header();
?>
<main role="main" id="main" tabindex="-1">
	<div class="secondary-jumbotron">
		<div class="container-fluid">
		
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1>Category: <?php single_cat_title(); ?></h1>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="breadcrumb">
			<?php get_breadcrumb(); ?>
		</div>
	</div>
	<section class="container pt-2">
		<div class="narrow-width posts">
		<?php 
		// Check if there are any posts to display
		if ( have_posts() ) : ?>
		 <?php
 $author_id = $post->post_author;
			$post_id = $post->ID;
			
// The Loop
while ( have_posts() ) : the_post(); ?>
			<div class="blog-post">
				<div class="row">
					<?php if( get_the_post_thumbnail($post->ID) ): ?>
				<div class="col post-thumbnail"><a href="<?php echo get_permalink($post->ID)?>"><?php echo get_the_post_thumbnail($post->ID) ?></a></div>
					<?php else: ?>
					<?php endif; ?>
						<div class="col post-content">
<h2><a class="permalink" href="<?php echo get_permalink($post->ID)?>"><?php the_title(); ?></a></h2>
							<div class="post-meta">
								<span>
									<a href="<?php echo get_author_posts_url($author_id)?>"><?php echo get_the_author_meta( 'first_name', $author_id )?> <?php echo get_the_author_meta( 'last_name', $author_id )?></a>
								</span> / <span><?php echo get_the_date('F j, Y', $post_id)?></span> / 
								<div class="categories-list">
									<?php echo get_the_category_list($separator = '', $parents = '', $post_id = false) ?>
								</div>
								<a class="more" href="#"> more</a>
								<div class="share-wrapper clickSlide">
								<button class="share-dropdown" aria-expanded="false" aria-controls="share-options-<?php echo $post->ID; ?>" type="button">Share:</button>
								<div class="sharing-options" id="share-options-<?php echo $post->ID; ?>">
									
									<h4>Share Blog Post</h4>
									<?php 
									$homeURL = home_url();
									$permalinkURL = get_permalink();
									 ?>
									
									<ul>
										<li class="share-link"><button class="copy-link" type="button" data-url="<?php echo $permalinkURL ?>">Copy Link</button>
										</li>
										<li class="share-email"><a href="mailto:?subject=Check out this post from <?php echo get_bloginfo( 'name' ) ?>&amp;body=Hi, I found this great article and wanted to share it with you! Article from <?php echo get_bloginfo( 'name' ) ?>: <?php echo get_permalink($post->ID) ?>" title="Share by Email">
										  Email
										</a></li>
										<li class="share-facebook">
											<button type="button" class="facebook" data-sharer="facebook" 
												data-url="<?php echo $permalinkURL ?>">Facebook</button>
										</li>
										<li class="share-twitter"><button type="button" class="twitter" data-sharer="twitter" 
												data-url="<?php echo $permalinkURL ?>">Twitter</button>
										</li>
										<li class="share-linkedin"><button type="button" class="linkedin" data-sharer="linkedin" 
												data-url="<?php echo $permalinkURL ?>">LinkedIn</button></li>
									</ul>
								</div>
							</div>
		</div>
<div class="blog-excerpt"><?php the_excerpt(); ?></div><a class="read-more-link-custom" href="<?php echo $permalinkURL ?>">Read more</a>
				</div>
			</div>
	</div>
		<?php endwhile; 
		else: ?>
		<p>Sorry, no posts matched your criteria.</p>
		<?php endif; ?>
	</div>
	</section>
<script>
				$(function () {
				$.fn.reverse = [].reverse;
				var target = '.post-categories li:nth-child(n+4)',
					invert = ':not(' + target + ')',
					wrap = '<div class="overflow hidden-overflow"><div class="group-wrapper">',
					breakpoints = $('.post-categories > *'+invert);
				breakpoints.each(function(){
					$(this).nextUntil(invert).wrapAll( wrap ); // get the matching elements efter this breakpoint and wrap them
				});

				breakpoints.first().prevUntil(invert).reverse().wrapAll( wrap ); // wrap the elements before the first breakpoint
					
					$('.post-categories').each(function(index, obj){
						//you can use this to access the current item
						if ($(this).closest('div').find('.overflow').length) {
							$(this).closest('div').next('.more').css('display', 'inline-block');
						}
					});
			});
			$('.more').on('click', function(evt) {
				evt.preventDefault();
				if($(this).closest('div').find('.overflow').hasClass('hidden-overflow')){
					evt.preventDefault();
				$(this).closest('div').find('.overflow').removeClass('hidden-overflow');
				}else{
					evt.preventDefault();
					$(this).closest('div').find('.overflow').addClass('hidden-overflow');
				}
})
				
			</script>
</main>
<?php
get_footer();