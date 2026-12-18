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
$explode_host = explode(".",$_SERVER['HTTP_HOST']);
$subdomain = $explode_host[0];
$pos = strpos($subdomain, "ssc");
$pos2 = strpos($subdomain, "finance");
if ($pos !== false || $pos2 !== false)
{?>
<script async src="https://cse.google.com/cse.js?cx=90506f11d530f4c24">
</script>
<div class="gcse-searchbox-only"></div>
<?php }
else
{?>
<form id="searchform" class="search" method="get" action="/">
	<div class="input-group">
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
