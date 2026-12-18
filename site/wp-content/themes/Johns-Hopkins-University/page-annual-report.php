<?php
/**
 * Template Name: Annual Report
 * Description: Displays annual report HTML content within the University theme
 *
 * @package Johns Hopkins University
 */

add_filter('body_class', function ($classes) {
	$classes[] = 'annual-report-template';
	return $classes;
});

$year = get_query_var('report_year', get_field('annual_report_year') ?: '2023');
$base_dir = dirname(get_template_directory());
$report_dir = $base_dir . '/annual-report';
$report_html = $report_dir . '/' . $year . '.html';
$report_assets_url = get_site_url() . '/annual-report/' . $year;

if (!file_exists($report_html)) {
	wp_die('Annual report for ' . esc_html($year) . ' not found.');
}

$report_content = file_get_contents($report_html);

preg_match_all('/<link[^>]+href=["\']([^"\']+)["\'][^>]*\/?>/i', $report_content, $css_matches);
preg_match_all('/<script[^>]+src=["\']([^"\']+)["\'][^>]*><\/script>/i', $report_content, $js_matches);
preg_match('/<body[^>]*>(.*?)<\/body>/is', $report_content, $body_matches);

$body_content = $body_matches[1] ?? '';

$inline_styles = '';
preg_match_all('/<style[^>]*>(.*?)<\/style>/is', $report_content, $style_matches);
foreach ($style_matches[1] as $style) {
	$inline_styles .= $style;
}

$inline_scripts = '';
preg_match_all('/<script(?![^>]+src)[^>]*>(.*?)<\/script>/is', $report_content, $script_matches);
foreach ($script_matches[1] as $script) {
	$inline_scripts .= $script;
}

get_header();
?>

<?php foreach ($css_matches[1] as $css_href): ?>
	<?php
	$css_href = trim($css_href);
	if (strpos($css_href, 'http') === 0): ?>
		<link href="<?php echo esc_url($css_href); ?>" rel="stylesheet">
	<?php else: ?>
		<link href="<?php echo esc_url($report_assets_url . '/' . ltrim($css_href, '/')); ?>" rel="stylesheet">
	<?php endif; ?>
<?php endforeach; ?>

<?php if ($inline_styles): ?>
	<style><?php echo $inline_styles; ?></style>
<?php endif; ?>

<div class="annual-report-wrapper">
	<?php echo $body_content; ?>
</div>

<?php foreach ($js_matches[1] as $js_src): ?>
	<?php
	$js_src = trim($js_src);
	if (strpos($js_src, 'http') === 0): ?>
		<script src="<?php echo esc_url($js_src); ?>"></script>
	<?php else: ?>
		<script src="<?php echo esc_url($report_assets_url . '/' . ltrim($js_src, '/')); ?>"></script>
	<?php endif; ?>
<?php endforeach; ?>

<?php if ($inline_scripts): ?>
	<script><?php echo $inline_scripts; ?></script>
<?php endif; ?>

<?php
get_footer();
