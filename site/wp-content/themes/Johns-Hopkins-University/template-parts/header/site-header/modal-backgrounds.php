<?php
/**
 * Template part for displaying modal backgrounds in site header
 *
 * @package errigal
 * @since 1.0.0
 */

?>

<div class="site-header__background-container">
	<?php
	if ( ! wp_is_mobile() ) {
		get_template_part( 'template-parts/header/site-header/search-background' );
	}

	get_template_part( 'template-parts/header/site-header/main-navigation-background' );
	?>
</div><!-- .site-header__background-container -->
