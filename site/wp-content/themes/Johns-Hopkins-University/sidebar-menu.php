<?php
/**
 * The sidebar containing the main widget area
 *
 * @package Johns Hopkins University
 */

// Exit if accessed directly.

?>

<div class="col-md-4 widget-area" id="secondary">

	<?php 
	wp_nav_menu(
		array(
			'theme_location' => 'sidebar-menu',
			'container'      => false,
			'menu_id'        => 'menu-main-nav',
			'menu_class' => 'navbar-nav ',
			'depth' => 2
		)
	);
	?>

</div><!-- #secondary -->
