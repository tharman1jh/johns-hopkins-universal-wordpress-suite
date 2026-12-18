<?php
/**
 * The template for displaying search forms
 *
 * @package Johns Hopkins University
 * @args: input_id: the id of the search input field (to ensure it is unique on a page that may contain this form more than once) 
 */
global $wp_query;

$bootstrap_version = 'bootstrap5';
?>
<form id="searchform" class="search" method="get" action="/" role="search">
	<div class="input-group">
		<label for="<?php echo $args['input_id']; ?>" class="sr-only"><?php echo esc_attr_x( 'Search', 'label', 'jhu' ); ?></label>
		<input type="search" class="field search-field form-control" id="<?php echo $args['input_id']; ?>" name="s" value="<?php the_search_query(); ?>" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'jhu' ); ?>">
		<?php if ( 'bootstrap5' === $bootstrap_version ) : ?>
			<input type="submit" class="submit search-submit btn btn-primary" name="submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'understrap' ); ?>">
		<?php else : ?>
			<span class="input-group-append">
				<input type="submit" class="submit btn btn-primary" name="submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'understrap' ); ?>">
			</span>
		<?php endif; ?>
	</div>
</form>
