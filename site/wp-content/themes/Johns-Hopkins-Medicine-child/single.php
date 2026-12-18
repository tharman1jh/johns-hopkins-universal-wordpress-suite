<?php
/**
 * The template for displaying all single posts
 *
 * @package Johns Hopkins University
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
		<div class="narrow-width blog-post">
		<div class="row bio-lg">
			<div class="col-lg-12 bio-body">
				<?php 
				$author_id = $post->post_author;
			$post_id = $post->ID;
				if(have_posts()) : while(have_posts()) : the_post();?>
				<h1><?php the_title(); ?></h1>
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
										<li class="share-link"><button class="copy-link" type="button" data-url="<?php echo $permalinkURL ?>">Copy Link</button></li>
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
				<p><?php the_content(); ?></p>
			</div>
<!--			<div class=" col-lg-12 mt-5 text-center"><!?php the_post_thumbnail( 'medium_large' ); ?></div>-->
		<?php endwhile; endif;?>
		</div>
		</div>
	</section>
</main>
<?php
get_footer();
?>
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