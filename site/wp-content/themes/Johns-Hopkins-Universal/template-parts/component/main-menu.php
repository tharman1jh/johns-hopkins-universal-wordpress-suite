<?php
/**
 * The template for displaying main menu
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Johns Hopkins University
 */

wp_nav_menu(
	array(
		'theme_location' => 'top-menu',
		'container'      => false,
		'menu_id'        => 'menu-main-nav',
		'menu_class' => 'navbar-nav ',
		'depth' => 2
	)
);
