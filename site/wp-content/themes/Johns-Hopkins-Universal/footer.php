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
				<div class="col-lg-3"><a class="footer-logo" href="/"><img loading="lazy" src="<?php
					$siteProfilePage = jhu_uwpt_get_page_id_by_slug( 'site-profile' );
					bloginfo('template_url'); ?>/assets/img/JHU_logo_white.svg" width="227px" height="43px" alt="Johns Hopkins University Logo" /></a></div>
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
						<li id="twitterLI"><a id="twitterLink" target="_blank" href="<?php the_field('twitter_url', $siteProfilePage->ID);?>"><img loading="lazy" src="<?php bloginfo('template_url'); ?>/assets/img/Twitter.svg" width="33px" height="33px" alt="Twitter Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
						<?php
					if( get_field('facebook_url', $siteProfilePage)): ?>
						<li id="facebookLI"><a id="facebookLink" target="_blank" href="<?php the_field('facebook_url', $siteProfilePage->ID);?>"><img loading="lazy" src="<?php bloginfo('template_url'); ?>/assets/img/Facebook.svg" width="33px" height="33px" alt="Facebook Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
						<?php
					if( get_field('linked_in_url', $siteProfilePage)): ?>
						<li id="linkedinLI"><a id="linkedinLink" target="_blank" href="<?php the_field('linked_in_url', $siteProfilePage->ID);?>"><img loading="lazy" src="<?php bloginfo('template_url'); ?>/assets/img/Linked_in.svg" width="33px" height="33px" alt="LinkedIn Profile Link" /></a></li>
						<?php else :?>
					<?php endif; ?>
					</ul>
				</div>
				<?php else :?>
				<?php endif; ?>
			</div>
			<hr />
			<div class="copyright">Copyright @ <?php echo date("Y"); ?> The Johns Hopkins University. All rights reserved.</div>
		</div>
		
	</footer>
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

