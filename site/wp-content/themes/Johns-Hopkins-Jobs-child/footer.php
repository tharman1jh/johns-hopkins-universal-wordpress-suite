<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Johns Hopkins University
 */
?>
<footer>
	<div class="container py-5">
		<div class="row">
			<div class="col-lg-3"><a class="footer-logo" href="/"><img src="<?php
			$siteProfilePage = get_page_by_path('site-profile', '', 'page');
			bloginfo('template_url'); ?>/assets/img/JHU_logo_white.svg" width="227px" height="43px"
						alt="Johns Hopkins University Logo" /></a></div>
			<!-- <?php
			if (get_field('footer_location', $siteProfilePage)): ?>
				<div id="footerLocation" class="col-lg">
					<p id="locationInfo">
						<?php echo nl2br(esc_html(text: get_field('footer_location', $siteProfilePage->ID, true))); ?>
					</p>
				</div>
			<?php else: ?>
			<?php endif; ?>
			<?php
			if (get_field('contact_number', $siteProfilePage) || get_field('contact_email', $siteProfilePage)): ?>
				<div id="footerContact" class="footer-contact col-lg">

					<p>
						<?php the_field('contact_number', $siteProfilePage->ID); ?>
					</p>

					<p><a
							href="mailto:<?php the_field('contact_email', $siteProfilePage->ID); ?>"><?php the_field('contact_email', $siteProfilePage->ID); ?></a>
					</p>

				</div>
			<?php else: ?>
			<?php endif; ?> -->

			<div id="footerLinks" class="footer-nav col-lg">

				<a href="<?php echo esc_url( home_url( '/clery-notice-of-availability/' ) ); ?>">Clery Notice</a>
				<a href="<?php echo esc_url( home_url( '/equal-employment-opportunity-eeo-notice/' ) ); ?>">EEO Notice</a>
				<a href="https://sustainability.jhu.edu/engage/" target="_blank" rel="noopener noreferrer">Sustainability</a>
				<a href="<?php echo esc_url( home_url( '/frequently-asked-questions-staff-jobs/' ) ); ?>">FAQs</a>

			</div>

			<?php
			if (get_field('twitter_url', $siteProfilePage) || get_field('facebook_url', $siteProfilePage) || get_field('linked_in_url', $siteProfilePage)): ?>
				<div id="footerSocial" class="col-lg">
					<ul class="social-nav">
						<?php
						if (get_field('twitter_url', $siteProfilePage)): ?>
							<li id="twitterLI"><a id="twitterLink" target="_blank"
									href="<?php the_field('twitter_url', $siteProfilePage->ID); ?>"><img
										src="<?php bloginfo('template_url'); ?>/assets/img/X_logo.svg" width="33px"
										height="33px" alt="Twitter Profile Link" /></a></li>
						<?php else: ?>
						<?php endif; ?>
						<?php
						if (get_field('facebook_url', $siteProfilePage)): ?>
							<li id="facebookLI"><a id="facebookLink" target="_blank"
									href="<?php the_field('facebook_url', $siteProfilePage->ID); ?>"><img
										src="<?php bloginfo('template_url'); ?>/assets/img/Facebook.svg" width="33px"
										height="33px" alt="Facebook Profile Link" /></a></li>
						<?php else: ?>
						<?php endif; ?>
						<?php
						if (get_field('linked_in_url', $siteProfilePage)): ?>
							<li id="linkedinLI"><a id="linkedinLink" target="_blank"
									href="<?php the_field('linked_in_url', $siteProfilePage->ID); ?>"><img
										src="<?php bloginfo('template_url'); ?>/assets/img/Linked_in.svg" width="33px"
										height="33px" alt="LinkedIn Profile Link" /></a></li>
						<?php else: ?>
						<?php endif; ?>
						<?php
						if (get_field('instagram_url', $siteProfilePage)): ?>
							<li id="instagramLI"><a id="instagramLink" target="_blank"
									href="<?php the_field('instagram_url', $siteProfilePage->ID); ?>"><img
										src="<?php bloginfo('template_url'); ?>/assets/img/instagram.svg" width="33px"
										height="33px" alt="Instagram Profile Link" /></a></li>
						<?php else: ?>
						<?php endif; ?>
					</ul>
				</div>
			<?php else: ?>
			<?php endif; ?>


		</div>
		<hr />
		<div class="copyright">Copyright @ <?php echo date("Y"); ?> The Johns Hopkins University. All rights reserved.
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
<div id="myOverlay" class="overlay">
	<span class="closebtn" onclick="closeSearch()" onKeyPress="closeSearch()" tabindex="3" title="Close Overlay"><i
			class="fal fa-times"></i></span>
	<div class="overlay-content">
		<?php get_search_form(); ?>
	</div>
</div>

<?php // custom-scripts.js is enqueued/localized by the parent theme (customJHjs). ?>
<script type="text/javascript" language="javascript">
	// Open the full screen search box
	function openSearch() {
		document.getElementById("myOverlay").style.display = "block";
		$('.search-field').focus();
	}

	// Close the full screen search box
	function closeSearch() {
		document.getElementById("myOverlay").style.display = "none";
		if (location.hash == '#myOverlay') {
			location.hash = '';
		}

	}

	// Handle ESC key (key code 27)
	document.addEventListener('keyup', function (e) {
		if (e.keyCode == 27) {
			closeSearch();
		}
	});

</script>
<?php
// Keep legacy dependencies only when this child theme actually provides them.
// (Avoid hardcoded CDN script loads and duplicate jQuery/Bootstrap.)
$jobs_child_dir = get_stylesheet_directory();
$jobs_child_uri = get_stylesheet_directory_uri();
$jobs_parent_uri = get_template_directory_uri();
$masked_input = $jobs_child_dir . '/assets/js/jquery.maskedinput.min.js';
$client_js     = $jobs_child_dir . '/assets/js/client.js';
if ( file_exists( $masked_input ) ) : ?>
	<script type="text/javascript" src="<?php echo esc_url( $jobs_child_uri . '/assets/js/jquery.maskedinput.min.js' ); ?>"></script>
<?php endif; ?>
<?php if ( file_exists( $client_js ) ) : ?>
	<script type="text/javascript" src="<?php echo esc_url( $jobs_child_uri . '/assets/js/client.js' ); ?>"></script>
<?php endif; ?>
</body>

</html>