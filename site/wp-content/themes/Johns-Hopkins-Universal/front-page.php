<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * Template Name: Front Page Template
 * @package Johns Hopkins University
 */
get_header();
$postTilesSettingsPage = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
$homePage              = jhu_uwpt_get_page_id_by_slug( 'home' );
$displaySettingsPage   = jhu_uwpt_get_page_id_by_slug( 'display-settings' );
?>
<main role="main" id="main" tabindex="-1">
<?php
$banner_size      = (string) get_field( 'homepage_banner_size', $displaySettingsPage );
$banner_image_url = (string) get_field( 'banner_image', $displaySettingsPage );
$banner_alt       = '';
if ( $banner_image_url ) {
	$banner_attachment_id = attachment_url_to_postid( $banner_image_url );
	if ( $banner_attachment_id ) {
		$banner_alt = (string) get_post_meta( $banner_attachment_id, '_wp_attachment_image_alt', true );
	}
}
$banner_text  = (string) get_field( 'banner_text', $displaySettingsPage );
$cta_location = (string) get_field( 'call_to_action_location', $displaySettingsPage );
$cta_pre_text = (string) get_field( 'call_to_action_pre-text', $displaySettingsPage );
$cta_url      = (string) get_field( 'call_to_action_button_url', $displaySettingsPage );
$cta_label    = (string) get_field( 'call_to_action_button_text', $displaySettingsPage );
$cta_external = (int) get_field( 'external_button_url', $displaySettingsPage ) === 1;
?>
<div class="jumbotron <?php echo esc_attr( $banner_size ); ?>">
		<div class="container-fluid">
			<?php if ( $banner_image_url ) : ?>
				<img fetchpriority="high" src="<?php echo esc_url( $banner_image_url ); ?>" alt="<?php echo esc_attr( $banner_alt ?: get_the_title() . ' Site Banner' ); ?>" />
			<?php endif; ?>
			<div class="jumbotron-overlay">
				<div class="inner-wrap">
					<h1><?php echo esc_html( $banner_text !== '' ? $banner_text : __( 'Value Proposition or Positioning Statement', 'johns-hopkins-universal' ) ); ?></h1>
					<?php if ( 'banner' === $cta_location && 'large' === $banner_size && $cta_url && $cta_label ) : ?>
					<div class="cta-wrap">
						<?php if ( '' !== $cta_pre_text ) : ?>
						<p class="cta-text"><?php echo esc_html( $cta_pre_text ); ?></p>
						<?php endif; ?>
					   <a class="btn btn-primary cta-button" href="<?php echo esc_url( $cta_url ); ?>"<?php if ( $cta_external ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $cta_label ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
<div class="lists">
	<?php
	$post_tiles_settings_id = jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
	$slots_before = array(
		'1' => array( 'section_class' => 'initiatives', 'article_class' => 'home-initiative col-lg-3', 'empty_text' => __( 'No initiatives to mention.', 'johns-hopkins-universal' ) ),
		'2' => array( 'section_class' => 'highlights',  'article_class' => 'highlight col-lg-3',       'empty_text' => __( 'No highlights to mention.', 'johns-hopkins-universal' ) ),
		'3' => array( 'section_class' => 'initiatives', 'article_class' => 'home-initiative col-lg-3', 'empty_text' => __( 'No initiatives to mention.', 'johns-hopkins-universal' ) ),
		'4' => array( 'section_class' => 'highlights',  'article_class' => 'highlight col-lg-3',       'empty_text' => __( 'No highlights to mention.', 'johns-hopkins-universal' ) ),
	);
	foreach ( $slots_before as $slot => $slot_args ) {
		jhu_uwpt_render_home_post_tiles( $slot, $post_tiles_settings_id, 1, $slot_args );
	}
	?></div>
	<section class="mb-5">
		<?php if(have_posts()) : while(have_posts()) : the_post();?>
			<?php the_content();?>
		<?php endwhile; endif;?>
		<?php if( get_field('block_title_one') ): ?>
		<div class="custom-image-box-container block-one container stories">
				<div class="row">
					<div class="col-lg img-container">
						<?php $img_one = get_field('block_image_one'); if( $img_one ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_one); ?>" alt="<?php echo esc_attr( (string) get_field('block_title_one') ); ?>" />
						<?php endif; ?>
					</div>
					<div class="col-lg txt-container">
						<h2><?php echo esc_html( (string) get_field('block_title_one') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_one') ); ?></p>
						<?php if( get_field('block_link_1_external', $homePage) == 0):?>
						<?php $link_one = get_field('block_link_one'); if( $link_one ): ?>
						<a href="<?php echo esc_url($link_one); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_one', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_one') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_1_external', $homePage) == 1):?>
						<?php $link_one_ext = get_field('block_external_link_one'); if( $link_one_ext ): ?>
						<a href="<?php echo esc_url($link_one_ext); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_one', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_one') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<?php if( get_field('block_title_two') ): ?>
		<div class="custom-image-box-container block-two container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php echo esc_html( (string) get_field('block_title_two') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_two') ); ?></p>
						<?php if( get_field('block_link_2_external', $homePage) == 0):?>
						<?php $link_two = get_field('block_link_two'); if( $link_two ): ?>
						<a href="<?php echo esc_url($link_two); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_two', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_two') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_2_external', $homePage) == 1):?>
						<?php $link_two_ext = get_field('block_external_link_two'); if( $link_two_ext ): ?>
						<a href="<?php echo esc_url($link_two_ext); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_two', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_two') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
					<div class="col-lg img-container">
						<?php $img_two = get_field('block_image_two'); if( $img_two ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_two); ?>" alt="<?php echo esc_attr( (string) get_field('block_title_two') ); ?>" />
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<?php if( get_field('block_title_three') ): ?>
		<div class="custom-image-box-container block-three container stories">
				<div class="row">
					<div class="col-lg img-container">
						<?php $img_three = get_field('block_image_three'); if( $img_three ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_three); ?>" alt="<?php echo esc_attr( (string) get_field('block_title_three') ); ?>" />
						<?php endif; ?>
					</div>
					<div class="col-lg txt-container">
						<h2><?php echo esc_html( (string) get_field('block_title_three') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_three') ); ?></p>
						<?php if( get_field('block_link_3_external', $homePage) == 0):?>
						<?php $link_three = get_field('block_link_three'); if( $link_three ): ?>
						<a href="<?php echo esc_url($link_three); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_three', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_three') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_3_external', $homePage) == 1):?>
						<?php $link_three_ext = get_field('block_external_link_three'); if( $link_three_ext ): ?>
						<a href="<?php echo esc_url($link_three_ext); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_three', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_three') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<?php if( get_field('block_title_four') ): ?>
		<div class="custom-image-box-container block-four container stories">
				<div class="row">
					<div class="col-lg txt-container">
						<h2><?php echo esc_html( (string) get_field('block_title_four') ); ?></h2>
						<hr class="short"/>
						<p><?php echo wp_kses_post( (string) get_field('block_content_four') ); ?></p>
						<?php if( get_field('block_link_4_external', $homePage) == 0):?>
						<?php $link_four = get_field('block_link_four'); if( $link_four ): ?>
						<a href="<?php echo esc_url($link_four); ?>" class="btn btn-primary">
							<?php if( get_field('block_link_text_four', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_four') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
						<?php if( get_field('block_link_4_external', $homePage) == 1):?>
						<?php $link_four_ext = get_field('block_external_link_four'); if( $link_four_ext ): ?>
						<a href="<?php echo esc_url($link_four_ext); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary ext">
							<?php if( get_field('block_link_text_four', $homePage) != ""):?>
							<?php echo esc_html( (string) get_field('block_link_text_four') ); ?>
							<?php else: ?>
									 Learn More
							<?php endif ?>
						</a>
						<?php endif; ?>
						<?php endif ?>
					</div>
					<div class="col-lg img-container">
						<?php $img_four = get_field('block_image_four'); if( $img_four ): ?>
						<img class="img-fluid" src="<?php echo esc_url($img_four); ?>" alt="<?php echo esc_attr( (string) get_field('block_title_four') ); ?>" />
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</section>

	<?php if (get_field('hub_feed', $homePage) == 1): ?>
		<div class="feed-container">
			<?php get_template_part('hub-feed'); ?>
		</div>
	<?php endif; ?>

<div class="lists">
	<?php
	$post_tiles_settings_id = isset( $post_tiles_settings_id ) ? $post_tiles_settings_id : jhu_uwpt_get_page_id_by_slug( 'post-tiles-settings' );
	$slots_after = array(
		'1' => array( 'section_class' => 'initiatives', 'article_class' => 'home-initiative col-lg-3', 'empty_text' => __( 'No initiatives to mention.', 'johns-hopkins-universal' ) ),
		'2' => array( 'section_class' => 'highlights',  'article_class' => 'highlight col-lg-3',       'empty_text' => __( 'No highlights to mention.', 'johns-hopkins-universal' ) ),
		'3' => array( 'section_class' => 'initiatives', 'article_class' => 'home-initiative col-lg-3', 'empty_text' => __( 'No initiatives to mention.', 'johns-hopkins-universal' ) ),
		'4' => array( 'section_class' => 'highlights',  'article_class' => 'highlight col-lg-3',       'empty_text' => __( 'No highlights to mention.', 'johns-hopkins-universal' ) ),
	);
	foreach ( $slots_after as $slot => $slot_args ) {
		jhu_uwpt_render_home_post_tiles( $slot, $post_tiles_settings_id, 0, $slot_args );
	}
	?>
</div>
</main>
<?php
get_footer();
