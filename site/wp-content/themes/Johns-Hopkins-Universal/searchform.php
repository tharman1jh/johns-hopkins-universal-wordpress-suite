<?php
/**
 * The template for displaying search forms
 *
 * @package Johns Hopkins University
 */
global $wp_query;
$uid = uniqid('search-');
$bootstrap_version = function_exists('get_theme_mod') ? get_theme_mod('bootstrap_version', 'bootstrap5') : 'bootstrap5';
?>
<?php
if($_SERVER['HTTP_HOST'] == "ticplayground.jh.edu") 
{?>
   <script async src="https://cse.google.com/cse.js?cx=e46c685382555493b">
</script>
<div class="gcse-searchbox-only"></div>
<?php }
else
{?>
<form id="<?php echo $uid; ?>-form" class="search" method="get" action="/" role="search">
	<div class="input-group">
		<label for="<?php echo $uid; ?>" class="sr-only"><?php echo esc_attr_x( 'Search', 'label', 'jhu' ); ?></label>
		<input type="search" class="field search-field form-control" tabindex="1" id="<?php echo $uid; ?>" name="s" value="<?php the_search_query(); ?>" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'jhu' ); ?>">
		<?php if ( 'bootstrap5' === $bootstrap_version ) : ?>
			<input type="submit" class="submit search-submit btn btn-primary" tabindex="2" name="submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'understrap' ); ?>">
		<?php else : ?>
			<span class="input-group-append">
				<input type="submit" class="submit btn btn-primary" name="submit" tabindex="2" value="<?php echo esc_attr_x( 'Search', 'submit button', 'understrap' ); ?>">
			</span>
		<?php endif; ?>
	</div>
</form>
<?php }
