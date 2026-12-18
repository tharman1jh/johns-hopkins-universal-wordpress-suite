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
				<div class="col-lg-4"><h2><?php $siteProfilePage = get_page_by_path( 'site-profile', '', 'page' ); echo get_bloginfo( 'name' ); ?></h2></div>
				<?php
					if( get_field('footer_location', $siteProfilePage)): ?>
				<div id="footerLocation" class="col-lg">
					<p id="locationInfo"><?php echo nl2br( esc_html( get_field('footer_location', $siteProfilePage->ID, true) ));?>
					</p>
				</div>
				<?php else :?>
				<?php endif; ?>
				<?php
					if( get_field('contact_number', $siteProfilePage) || get_field('contact_email', $siteProfilePage)): ?>
				<div id="footerContact" class="footer-contact col-lg">
					
					<p>
					<?php the_field('contact_number', $siteProfilePage->ID);?>
					</p>
					
					<p><a href="mailto:<?php the_field('contact_email', $siteProfilePage->ID);?>"><?php the_field('contact_email', $siteProfilePage->ID);?></a></p>
					
				</div>
				<?php else :?>
					
				<?php endif; ?>
				<?php
					if( get_field('twitter_url', $siteProfilePage) || get_field('facebook_url', $siteProfilePage) || get_field('linked_in_url', $siteProfilePage)): ?>
				<div id="footerSocial" class="col-lg">
					<ul class="social-nav">
						<?php
					if( get_field('twitter_url', $siteProfilePage)): ?>
						<li id="twitterLI"><a id="twitterLink" target="_blank" rel="noopener noreferrer" href="<?php the_field('twitter_url', $siteProfilePage->ID);?>"><img loading="lazy" src="<?php bloginfo('template_url'); ?>/assets/img/Twitter.svg" width="33px" height="33px" alt="Twitter Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
						<?php
					if( get_field('facebook_url', $siteProfilePage)): ?>
						<li id="facebookLI"><a id="facebookLink" target="_blank" rel="noopener noreferrer" href="<?php the_field('facebook_url', $siteProfilePage->ID);?>"><img loading="lazy" src="<?php bloginfo('template_url'); ?>/assets/img/Facebook.svg" width="33px" height="33px" alt="Facebook Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
						<?php
					if( get_field('linked_in_url', $siteProfilePage)): ?>
						<li id="linkedinLI"><a id="linkedinLink" target="_blank" rel="noopener noreferrer" href="<?php the_field('linked_in_url', $siteProfilePage->ID);?>"><img loading="lazy" src="<?php bloginfo('template_url'); ?>/assets/img/Linked_in.svg" width="33px" height="33px" alt="LinkedIn Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
					</ul>
				</div>
				<?php else :?>
				<?php endif; ?>
			</div>
		</div>
	</footer>
<div class="secondary-footer">
	<div class="footer-inner"><div class="footer-logo">
            <a class="footer-logo" href="http://hopkinsmedicine.org"><img loading="lazy" src="<?php
					$siteProfilePage = get_page_by_path( 'site-profile', '', 'page' );
					bloginfo('stylesheet_directory'); ?>/assets/img/JHM_logo_white.svg" width="227px" height="43px" alt="Johns Hopkins Medicine Logo" /></a>
                <span class="sr-only">Johns Hopkins Medicine logo</span>
        </div>
        <div class="row"><div class="two-column-left col-lg-7">
<div class="int-lang"><span class="int-lang-label">Language Assistance Available:</span>

<ul class="int-lang-list">
  <li class="int-lang-item" lang="es"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Spanish">Español</a></li>
  <li class="int-lang-item"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#English">American Sign Language</a></li>
  <li class="int-lang-item"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#hebrew">עִברִי</a></li>
  <li class="int-lang-item"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#yiddish">אידיש</a></li>
    <li class="int-lang-item" lang="am"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Amharic">አማርኛ</a></li>
    <li class="int-lang-item" lang="zh"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Chinese">繁體中文</a></li>
    <li class="int-lang-item" lang="fr"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#French">Français</a></li>
    <li class="int-lang-item" lang="tl"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Tagalog">Tagalog</a></li>
 <li class="int-lang-item fallback" lang="ru"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Russian">Русский</a></li>
 <li class="int-lang-item" lang="pt"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Portuguese">Português</a></li>
        <li class="int-lang-item" lang="it"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Italian">Italiano</a></li>
        <li class="int-lang-item fallback" lang="vi"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Vietnamese">Tiếng Việt</a></li>
   <li class="int-lang-item" lang="kru"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#KruBassa">Ɓàsɔ́ɔ̀-wùɖù-po-nyɔ̀</a></li>
   <li class="int-lang-item" lang="ig"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Ibo">Igbo asusu</a></li>
  <li class="int-lang-item" lang="yo"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Yoruba">èdè Yorùbá</a></li>
   <li class="int-lang-item" lang="bn"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Bengali">বাংলা</a></li>
   <li class="int-lang-item" lang="ja"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Japanese">日本語</a></li>
    <li class="int-lang-item" lang="ko"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Korean">한국어</a></li>
      <li class="int-lang-item" lang="ht"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Creole">Kreyòl Ayisyen</a></li>
      <li class="int-lang-item" lang="ar"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Arabic">العربية</a></li>
  <li class="int-lang-item" lang="de"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#German">Deutsch</a></li>
  <li class="int-lang-item" lang="pl"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Polish">Polski</a></li>
   <li class="int-lang-item fallback" lang="grk"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Greek">Ελληνικά</a></li>
       <li class="int-lang-item" lang="gu"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Gujarati">ગુજરાતી</a></li>
        <li class="int-lang-item" lang="th"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Thai">ภาษาไทย</a></li>
    <li class="int-lang-item" lang="ur"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Urdu">اُردُو</a></li>
     <li class="int-lang-item" lang="fa"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Persian">فارسی</a></li>
   <li class="int-lang-item fallback" lang="hi"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Hindi">हिंदी</a></li>
     <li class="int-lang-item" lang="pdc"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#PennDutch">Deitsch</a></li>
      <li class="int-lang-item" lang="km"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Cambodian">ខ្មែរ</a></li>
  <li class="int-lang-item"><a class="int-lang-link" href="https://www.hopkinsmedicine.org/patient-care/patients-visitors/language-assistance-services#Burmese">မြန်မာ</a></li>
</ul>
<!-- int-lang-list --></div>
<!-- /.int-languages --></div>
<!-- /.two-column-left --> <div class="two-column-right col-lg-5"><div class="add-info">
<div class="add-info-label">Privacy Information</div>
<!-- /.add-info-label -->


<div class="info-privacy"><a href="https://www.hopkinsmedicine.org/Privacy/patients.html">Notice of Privacy Practices</a> <a href="https://it.johnshopkins.edu/policies/privacystatement" target="_blank" rel="noopener noreferrer">Privacy Statement</a></div>
<!-- /.info-privacy -->

<div class="info-terms"><a href="https://www.hopkinsmedicine.org/Privacy/terms-conditions-of-use.html">Terms &amp; Conditions of Use</a> <a href="https://www.hopkinsmedicine.org/patient_care/patients-visitors/patient-rights-records/non-discrimination-notice.html" target="_blank" rel="noopener noreferrer">Non-Discrimination Notice</a></div>
			
			<div><button onclick="OneTrust.ToggleInfoDisplay();" style="background: none; border: none; cursor: pointer; color: #6da5c5; padding: 0; font: inherit">Manage Cookie Preferences</button></div>
<!-- /.info-terms --></div>
<!-- /.add-info --> </div></div></div>
	
	<div class="container copyright">Copyright © <?php echo date("Y"); ?> The Johns Hopkins University, The Johns Hopkins Hospital, and The Johns Hopkins Health System Corporation. All rights reserved.</div>
</div>
<?php wp_footer(); ?>

<script type="text/javascript" language="javascript">

var lastFocusedElement = null;

function setBackgroundAriaHidden(hidden) {
  var overlay = document.getElementById('myOverlay');
  var children = document.body.children;
  for (var i = 0; i < children.length; i++) {
    var el = children[i];
    if (el !== overlay && el.tagName !== 'SCRIPT' && !el.classList.contains('sticky-header')) {
      if (hidden) {
        el.setAttribute('aria-hidden', 'true');
      } else {
        el.removeAttribute('aria-hidden');
      }
    }
  }
}

function openSearch() {
  lastFocusedElement = document.activeElement;
  document.getElementById("myOverlay").style.display = "block";
  document.querySelector('.search-field').focus();
  setBackgroundAriaHidden(true);
  document.querySelector('.main-navigation').style.visibility = 'hidden';
}

function closeSearch() {
  setBackgroundAriaHidden(false);
  document.querySelector('.main-navigation').style.visibility = 'visible';
  document.getElementById("myOverlay").style.display = "none";
  if (lastFocusedElement) {
    lastFocusedElement.focus();
    lastFocusedElement = null;
  }
}

document.getElementById('myOverlay').addEventListener('click', function(e) {
  if (e.target === this) {
    closeSearch();
  }
});

document.addEventListener('keydown', function(e) {
  var overlay = document.getElementById('myOverlay');
  if (overlay.style.display !== 'block') return;

  if (e.key === 'Escape' || e.keyCode === 27) {
    closeSearch();
    return;
  }

  if (e.key === 'Tab' || e.keyCode === 9) {
    var focusable = document.querySelectorAll(
      '#myOverlay button:not([disabled]), #myOverlay input:not([disabled]), #myOverlay [tabindex]:not([tabindex="-1"]), ' +
      '.sticky-header header a:not([disabled]), .sticky-header header button:not([disabled]), .sticky-header header input:not([disabled]), .sticky-header header [tabindex]:not([tabindex="-1"])'
    );
    if (focusable.length === 0) return;

    var first = focusable[0];
    var last = focusable[focusable.length - 1];

    if (e.shiftKey) {
      if (document.activeElement === first) {
        e.preventDefault();
        last.focus();
      }
    } else {
      if (document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  }
});

</script>
<script type="text/javascript">
			jQuery(function($) {
				// This is required for AJAX to work on our page
				var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';

				function cvf_load_all_posts(page){
					// Start the transition
					$(".cvf_pag_loading").fadeIn().css('background','#ccc');

				// Data to receive from our server
				// the value in 'action' is the key that will be identified by the 'wp_ajax_' hook 
				var data = {
					page: page,
					action: "demo-pagination-load-posts",
					security: '<?php echo wp_create_nonce("cvf_pagination_nonce"); ?>'
				};

					// Send the data
					$.post(ajaxurl, data, function(response) {
						// If successful Append the data into our html container
						//$(".cvf_universal_container").append(response);
						$(".cvf_universal_container").empty().append(response);
						// End the transition
						$(".cvf_pag_loading").css({'background':'none', 'transition':'all 1s ease-out'});
					});
				}

				// Load page 1 as the default
				cvf_load_all_posts(1);

				// Handle the clicks
				$(this).on('click', '.cvf_universal_container .cvf-universal-pagination li.active',  function(){
					var page = $(this).attr('p');
					cvf_load_all_posts(page);
					
				});
				
			}); 
			</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
	setTimeout(function() {
		document.querySelectorAll('.dataTables_scrollBody').forEach(function(body) {
			body.setAttribute('tabindex', '0');
			body.setAttribute('role', 'region');
			var table = body.querySelector('table.tablepress');
			if (table) {
				var labelId = table.getAttribute('aria-labelledby');
				if (labelId) {
					body.setAttribute('aria-labelledby', labelId);
				} else {
					var caption = table.querySelector('caption');
					if (caption && caption.textContent.trim()) {
						body.setAttribute('aria-label', caption.textContent.trim());
					} else {
						var nameEl = document.querySelector('h2.tablepress-table-name');
						if (nameEl && nameEl.textContent.trim()) {
							body.setAttribute('aria-label', nameEl.textContent.trim());
						} else {
							body.setAttribute('aria-label', 'Scrollable table');
						}
					}
				}
			}
		});
		document.querySelectorAll('.dataTables_wrapper').forEach(function(wrapper) {
			if (!wrapper.querySelector('.dataTables_scrollBody')) {
				var style = window.getComputedStyle(wrapper);
				if (style.overflowX === 'auto' || style.overflowX === 'scroll') {
					wrapper.setAttribute('tabindex', '0');
					wrapper.setAttribute('role', 'region');
					var table = wrapper.querySelector('table.tablepress');
					if (table) {
						var labelId = table.getAttribute('aria-labelledby');
						if (labelId) {
							wrapper.setAttribute('aria-labelledby', labelId);
						} else {
							var caption = table.querySelector('caption');
							if (caption && caption.textContent.trim()) {
								wrapper.setAttribute('aria-label', caption.textContent.trim());
							} else {
								wrapper.setAttribute('aria-label', 'Scrollable table');
							}
						}
					}
				}
			}
		});
	}, 100);
});
</script>

</body>
</html>

