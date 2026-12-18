<?php
/**
 * The template for displaying main navigation in site header
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Johns Hopkins University
 */
	get_template_part( 'template-parts/header/site-header/main-navigation-opening' );

	errigal_nav_menu();

	get_template_part( 'template-parts/header/site-header/main-navigation-closing' );
