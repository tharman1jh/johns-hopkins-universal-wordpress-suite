// JavaScript Document
// Custom JH UNIVERSAL scripts for sites.
// Environment-aware: reads window.JHU_ENV (localized by functions.php).
// JHU_ENV: { env, isLocal, isDev, isTest, isProd, baseUrl, siteUrl, host, themeUrl, stylesheetUrl, isRegistrar }

(function ($) {
	'use strict';

	function getEnv() {
		return window.JHU_ENV || {};
	}

	function hostMatches(token) {
		var env = getEnv();
		var hay = ((env.host || '') + ' ' + (env.siteUrl || '') + ' ' + window.location.host + ' ' + window.location.href).toLowerCase();
		return token && hay.indexOf(String(token).toLowerCase()) !== -1;
	}

	function pathIs(path) {
		// normalize trailing slashes
		var current = window.location.pathname.replace(/\/+$/, '') || '/';
		var want = String(path || '').replace(/\/+$/, '') || '/';
		return current === want;
	}

	function onReady(fn) {
		$(fn);
	}

	onReady(function () {
		var env = getEnv();

		// ---------------------------------------------------------------------
		// REGISTRAR (all environments)
		// Ported from legacy University theme; hardcoded URLs replaced with
		// env-agnostic host/path checks and localized settings.
		// ---------------------------------------------------------------------
		if (env.isRegistrar || hostMatches('registrar')) {

			// Ocelot chatbot embed (registrar pages; exclude calendar-archives)
			var registrarChatPaths = [
				'/',
				'/contact',
				'/ferpa-compliance',
				'/ferpa-compliance/what-is-ferpa',
				'/ferpa-compliance/ferpa-requests',
				'/ferpa-compliance/ferpa-requests/amend-education-records',
				'/ferpa-compliance/ferpa-requests/inspect-and-review-education-records',
				'/ferpa-compliance/ferpa-requests/student-information-release-authorization',
				'/academic-records/diplomas',
				'/academic-records/diplomas/credential-validation',
				'/academic-records/diplomas/diploma-faq',
				'/academic-records/diplomas/replacement-diplomas',
				'/academic-records/incomplete-grades',
				'/academic-records/incomplete-grades/incomplete-grade-contract-instructions',
				'/academic-records/personal-information',
				'/academic-records/transcripts',
				'/academic-records/transcripts/transcript-faq',
				'/policies/interdivisional-registration',
				'/academic-calendar',
				'/academic-calendar/divisional-academic-calendars'
			];
			var shouldLoadOcelot = registrarChatPaths.some(function (p) { return pathIs(p); });
			if (shouldLoadOcelot && !window.__jhuOcelotLoaded) {
				window.__jhuOcelotLoaded = true;
				$('head').append('<script type="text/javascript" src="https://ai.ocelotbot.com/embed/standard/6deec065-b6dd-4eea-9491-171f325c818a"><\/script>');
			}

			// Registrar academic calendar page (TablePress embed rendered server-side by localized settings; keep legacy CSS hook env-agnostic)
			if (pathIs('/academic-calendar')) {
				// Legacy hook point (kept as a no-op placeholder). If registrar-specific
				// CSS is needed, load it via wp_enqueue_style in PHP gated by registrar.
			}
		}

		// ---------------------------------------------------------------------
		// Site-specific legacy customizations (ported)
		// IMPORTANT: keep these environment-agnostic (host/path matching) and
		// avoid hardcoding test/prod URLs. Only truly site-specific DOM tweaks.
		// ---------------------------------------------------------------------

		// TAG site
		if (hostMatches('tag.')) {
			if (pathIs('/contact')) {
				$('.wp-block-column').removeClass('is-layout-flow');
				$('.entry-content').attr('style', 'padding-left:7.5px !important; padding-right:7.5px !important;');
			}
		}

		// HR site
		if (hostMatches('hr.')) {
			// Quick links block in footer (content-only; no env-specific URLs)
			if ($('#footerCol2').length && !$('#footerCol2').data('jhu-quick-links')) {
				$('#footerCol2').data('jhu-quick-links', true);
				$('#footerCol2').append(
					'<ul class="list-unstyled"><li><strong>Quick Links:</strong></li></ul>' +
					'<ul class="list-unstyled"><li><a href="https://www.jhu.edu" target="_blank" rel="noopener noreferrer" class="font-weight-bold">Johns Hopkins University</a></li></ul>' +
					'<ul class="list-unstyled"><li><a href="/benefits-worklife/resources/important-legal-notices/" class="font-weight-bold">Important Regulatory Notices</a></li></ul>' +
					'<ul class="list-unstyled"><li><a href="https://it.johnshopkins.edu/policies-privacystatement" target="_blank" rel="noopener noreferrer" class="font-weight-bold">Privacy Statement</a></li></ul>'
				);
			}
		}

		// Makerspace site
		if (hostMatches('makerspace.')) {
			if (pathIs('/events')) {
				$('article').hide();
				var customIframe = document.createElement('iframe');
				customIframe.src = 'https://jhu.campusgroups.com/events?group_ids=66567';
				customIframe.title = 'Upcoming Events';
				customIframe.style = 'border: 0';
				customIframe.width = '100%';
				customIframe.height = '1000';
				customIframe.allow = 'encrypted-media';
				var titleElement = document.querySelector('.page-title');
				if (titleElement && titleElement.parentNode) {
					titleElement.parentNode.insertBefore(customIframe, titleElement.nextSibling);
				}
			}
		}

		// Pava Center site
		if (hostMatches('pavacenter.')) {
			if (pathIs('/programming/funding-opportunities')) {
				var customIframePava = document.createElement('iframe');
				customIframePava.src = 'https://airtable.com/embed/appIaZU0myonDpz7R/shrRtksc1hBDRcGoh?backgroundColor=transparent&viewControls=on';
				customIframePava.className = 'airtable-embed';
				customIframePava.frameBorder = '0';
				customIframePava.width = '100%';
				customIframePava.height = '533';
				customIframePava.style = 'background: transparent; border: 1px solid #ccc;';
				var articleElement = document.querySelector('article');
				if (articleElement) { articleElement.appendChild(customIframePava); }
			}
			// Footer support links (only if matching legacy footer structure exists)
			var pavaCol4 = document.querySelector('#footerRow > div:nth-child(4)');
			if (pavaCol4 && !$(pavaCol4).data('jhu-pava-links')) {
				$(pavaCol4).data('jhu-pava-links', true);
				var customHTML1 = document.createElement('div');
				customHTML1.innerHTML = "<br><a href='https://www.givecampus.com/schools/JohnsHopkins/videos/pavalaperecenter' target='_blank' rel='noopener noreferrer'>Support the Pava Center</a>";
				var customHTML2 = document.createElement('div');
				customHTML2.innerHTML = "<br><a href='https://ventures.jhu.edu/' target='_blank' rel='noopener noreferrer'>Johns Hopkins Technology Ventures</a>";
				if (pavaCol4.children[0]) { pavaCol4.children[0].appendChild(customHTML1); }
				if (pavaCol4.children[1]) { pavaCol4.children[1].appendChild(customHTML2); }
			}
		}

		// OIE sexual misconduct policy page: inject SVG styles used by legacy page markup.
		if (hostMatches('oie.') && pathIs('/policies-and-laws/sexual-misconduct-policy-and-procedures-smpp')) {
			var svgStyle = document.createElement('style');
			svgStyle.textContent = '.st0{fill:#FFFFFF;stroke:#002D72;stroke-width:0.88;}.st1{fill:none;stroke:#002D72;stroke-width:0.88;}.st2{fill:#FFFFFF;stroke:#002D72;stroke-width:0.63;}.st3{fill:#68ACE5;stroke:#68ACE5;stroke-width:0.88;}.st4{fill:none;stroke:#FFFFFF;stroke-width:1.33;stroke-miterlimit:10;}.st5{enable-background:new;}.st6{fill:#FFFFFF;}.st7{fill:none;}.st8{fill:#002D72;}.st9{font-family:\'gentona-semibold\';font-weight:600}.st10{font-size:18px;}.st11{font-family:\'gentona-book\';}.st12{font-size:12px;}.st13{fill:#0077D8;}.st14{font-family:\'gentona-medium\';}.st15{fill:none;stroke:#0077D8;stroke-width:0.88;}.st16{fill:#0072CE;}.st17{fill:#FFFFFF;stroke:#002D72;stroke-width:0.5;}.st18{fill:none;stroke:#002D72;stroke-width:0.5;}.st19{letter-spacing:-1;}.st20{fill:#68ACE5;stroke:#68ACE5;stroke-width:0.5;}.st21{fill:none;stroke:#FFFFFF;stroke-miterlimit:10;}';
			document.head.appendChild(svgStyle);
		}

		// ---------------------------------------------------------------------
		// GCE / Sightline legacy blocks (ported from Enterprise theme)
		// Guarded by host + path so they never leak to other sites/envs.
		// ---------------------------------------------------------------------
		if (hostMatches('gce.') && pathIs('/vernon-rice-turkey-program')) {
			var donateHtml = '<form class="my-4" action="https://Simplecheckout.authorize.net/payment/CatalogPayment.aspx" method="post" name="PrePage"><input name="LinkId" type="hidden" value="fd91c6a7-9082-496a-b3f7-72cfeb18ff66"> <input class="btn btn-primary" type="submit" value="Donate!"></form>';
			$('.entry-content').append(donateHtml);
		}

		if (hostMatches('sightline.')) {
			// Workday learning redirect (legacy behavior)
			if (pathIs('/workdaylearning')) {
				window.location.replace('https://livejohnshopkins.sharepoint.com/sites/myWorkdayLearning');
				return;
			}

			// Simple sidebar/active-nav helpers (only when expected elements exist)
			if (pathIs('/sightline-overview') || pathIs('/guiding-principles') || pathIs('/how-sightline-impacts-you') || pathIs('/team') || pathIs('/steering-committee') || pathIs('/faculty-advisors') || pathIs('/news-&-announcements') || pathIs('/contact-us') || pathIs('/register-for-email-updates')) {
				$('.aside-nav').show();
			}
			if (pathIs('/team') || pathIs('/steering-committee') || pathIs('/faculty-advisors')) {
				$('#menu-item-32').addClass('current_page_item');
			}

			if (pathIs('/workday-learning-and-resources')) {
				var resourcesHtml = document.createElement('div');
				resourcesHtml.innerHTML = '<section class="section-content"><div class="container"><div class="workday-learning-wrapper"><div class="row"><div class="col"><div class="workday-learning-title">Workday Learning</div><div class="learning-content"><h5>Workday Demos</h5><p>Preview short videos to get the feel for the Workday experience at Johns Hopkins.</p><h5>Workday Webinars</h5><p>Join live monthly What’s Changing with Workday webinar series to stay ahead of the 2027 transition from SAP to Workday.</p><h5>Self-Paced Learning Modules</h5><p>Explore key features and functionality of Workday through the Introduction to Workday series available 2026.</p><div class="learn-more-button"><a class="btn btn-primary" href="/WorkdayLearning">LEARN MORE</a></div></div></div><div class="col"><img class="img-fluid margin-right-5" src="' + (env.stylesheetUrl || env.themeUrl || '') + '/assets/img/myLearning_illustration.png" alt="Research Community" /></div></div></div><div class="data-governance-content-wrapper"><h4>Workday Technology Resources</h4><div class="row"><div class="col"><a href="https://livejohnshopkins.sharepoint.com/sites/myWorkdayDataGovernance/SitePages/Home(1).aspx" target="_blank" rel="noopener noreferrer" class="data-governance-wrapper"><img class="data-governance-image" src="' + (env.stylesheetUrl || env.themeUrl || '') + '/assets/img/Data_graphic.png" alt="Data Governance" /><div class="data-governance-content"><div class="data-governance-title">myWorkday: Data Governance</div><p>Learn about the Data Governance and Intelligence Program</p></div></div></a></div><div class="col"><a href="https://livejohnshopkins.sharepoint.com/sites/myWorkdayIntegrations" target="_blank" rel="noopener noreferrer" class="data-governance-wrapper"><img class="data-governance-image" src="' + (env.stylesheetUrl || env.themeUrl || '') + '/assets/img/Workday_Learning_illustration.png" alt="Integrations" /><div class="data-governance-content"><div class="data-governance-title">myWorkday: Integrations</div><p>View live tracking with the Workday Integrations tracker</p></div></div></a></div></div></div></section>';
				$('.content-wrapper').append(resourcesHtml);
			}

			if (pathIs('/register-for-email-updates')) {
				var mailchimp = '<div id="mc_embed_shell"><link href="//cdn-images.mailchimp.com/embedcode/classic-061523.css" rel="stylesheet" type="text/css"><style type="text/css">#mc_embed_signup{background:#fff; clear:left; font:14px Helvetica,Arial,sans-serif; width: 600px;}</style><div id="mc_embed_signup"><form action="https://johnshopkins.us19.list-manage.com/subscribe/post?u=e1340e0546448483d9a9b3540&amp;id=71de333845&amp;f_id=00d4c2e1f0" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank" novalidate><div id="mc_embed_signup_scroll"><h2>Subscribe to the email list</h2><div class="indicates-required"><span class="asterisk">*</span> indicates required</div><div class="mc-field-group"><label for="mce-EMAIL">Email Address <span class="asterisk">*</span></label><input type="email" name="EMAIL" class="required email" id="mce-EMAIL" required="" value=""></div><div class="mc-field-group"><label for="mce-FNAME">First Name </label><input type="text" name="FNAME" class=" text" id="mce-FNAME" value=""></div><div class="mc-field-group"><label for="mce-LNAME">Last Name </label><input type="text" name="LNAME" class=" text" id="mce-LNAME" value=""></div><div id="mce-responses" class="clear"><div class="response" id="mce-error-response" style="display: none;"></div><div class="response" id="mce-success-response" style="display: none;"></div></div><div aria-hidden="true" style="position: absolute; left: -5000px;"><input type="text" name="b_e1340e0546448483d9a9b3540_71de333845" tabindex="-1" value=""></div><div class="clear"><input type="submit" name="subscribe" id="mc-embedded-subscribe" class="button" value="Subscribe"></div></div></form></div></div>';
				$('#block-37a79fe4-37f4-44b2-9446-0c71e102f21b').append(mailchimp);
			}

			// Sightline card-flip image/icon path rewrites were hardcoded to testsites in legacy.
			// If those blocks exist, point image URLs at the current theme URL instead.
			if (pathIs('/workday/whats-coming')) {
				var assetBase = (env.stylesheetUrl || env.themeUrl || '').replace(/\/$/, '') + '/assets/img/card-flip/';
				$('[data-jhu-card-icon]').each(function () {
					var icon = $(this).attr('data-jhu-card-icon');
					if (icon) { $(this).attr('src', assetBase + icon); }
				});
			}
		}

	});
})(jQuery);
