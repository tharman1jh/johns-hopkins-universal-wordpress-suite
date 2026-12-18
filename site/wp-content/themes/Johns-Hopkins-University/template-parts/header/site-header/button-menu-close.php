<?php
/**
 * The template for displaying close menu button in site header
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Johns Hopkins University
 */

?>

<div class="close-menu-button__container">
	<button class="close-menu-button" aria-label="<?php esc_attr_e( 'Close menu', 'errigal' ); ?>">
		<!-- ?php errigal_render_icon_svg( 'times' ); ?-->
	</button><!-- .close-menu-button -->
</div><!-- .close-menu-button__container -->
