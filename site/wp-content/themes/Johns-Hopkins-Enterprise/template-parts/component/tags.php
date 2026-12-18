<?php
/**
 * Template part for displaying post tags
 *
 * @package errigal
 * @since 1.0.0
 */

if ( has_tag() ) {
	?>
	<ul class="post-tags">
		<?php echo wp_kses_post( get_the_tag_list( '<li>', '</li><li>', '</li>' ) ); ?>
	</ul>
	<?php
}
