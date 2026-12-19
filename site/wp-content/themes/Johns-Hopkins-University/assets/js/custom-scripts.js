// JavaScript Document
// Custom JH UNIVERSITY scripts for sites
/* =========== TAG SITE (env-agnostic) ==========*/
(function () {
	var isTag = window.location.host.indexOf('tag.') !== -1;
	if (!isTag) return;
	function pathIs(path) {
		var current = window.location.pathname.replace(/\/+$/, '') || '/';
		var want = String(path || '').replace(/\/+$/, '') || '/';
		return current === want;
	}
	if (pathIs('/about')) {
		jQuery(document).ready(function ($) {
			$('.custom-info-box-container').find('.feature-icon').css('width', '126px');
			$('.custom-info-box-container').find('.feature-icon').css('height', '120px');
			// Use site-relative/media URLs configured in content when possible; legacy icon swap removed (hardcoded prod URLs).
		});
	}
	jQuery(document).ready(function ($) {
		if ($('#locationInfo').length && !$('#locationInfo').data('jhu-tag-links')) {
			$('#locationInfo').data('jhu-tag-links', true);
			$('#locationInfo').append('<div class="row"><div class="col-4"><ul class="list-unstyled"><li><a href="/annual-reports" class="font-weight-bold"><strong>Annual Reports</strong></a></li></ul></div><div class="col-4"><ul class="list-unstyled"><li><a href="https://jobs.jhu.edu/search/?createNewAlert=false&q=%22technology+acceleration+group%22&optionsFacetsDD_facility=&optionsFacetsDD_dept=&optionsFacetsDD_shifttype=&optionsFacetsDD_customfield1=&optionsFacetsDD_state=" class="font-weight-bold" target="_blank" rel="noopener noreferrer"><strong>TAG Careers</strong></a></li></ul></div></div>');
		}
	});
	if (pathIs('/contact')) {
		jQuery(document).ready(function ($) {
			$('.row h4').css('display', 'none');
		});
	}
})();

/* =========== HR SITE (env-agnostic) ==========*/
if (window.location.host.indexOf('hr.') !== -1) {
	jQuery(document).ready(function ($) {
		if ($('#locationInfo').length && !$('#locationInfo').data('jhu-hr-footer')) {
			$('#locationInfo').data('jhu-hr-footer', true);
			$('#locationInfo').append('<div class="row"><div class="col"><ul id="footerCol1" class="list-unstyled"></ul></div><div class="col"><ul id="footerCol2" class="list-unstyled"></ul></div></div>');
			$('#footerCol1').append('<ul class="list-unstyled"><li><strong>Explore:</strong></li></ul><ul class="list-unstyled"><li><a href="/working-here" class="font-weight-bold">Working Here</a></li></ul><ul class="list-unstyled"><li><a href="/benefits-worklife" class="font-weight-bold">Benefits & Worklife</a></li></ul><ul class="list-unstyled"><li><a href="/career-navigation" class="font-weight-bold">Career Navigation</a></li></ul><ul class="list-unstyled"><li><a href="/hr-team-contacts" class="font-weight-bold">HR Team & Contacts</a></li></ul>');
			$('#footerCol2').append('<ul class="list-unstyled"><li><strong>Quick Links:</strong></li></ul><ul class="list-unstyled"><li><a href="https://www.jhu.edu" target="_blank" rel="noopener noreferrer" class="font-weight-bold">Johns Hopkins University</a></li></ul><ul class="list-unstyled"><li><a href="/benefits-worklife/resources/important-legal-notices/" class="font-weight-bold">Important Regulatory Notices</a></li></ul><ul class="list-unstyled"><li><a href="https://it.johnshopkins.edu/policies-privacystatement" target="_blank" rel="noopener noreferrer" class="font-weight-bold">Privacy Statement</a></li></ul>');
		}
	});
}

/* =========== MAKERSPACE (env-agnostic) ==========*/
$(document).ready(function () {
	function pathIs(path){var c=window.location.pathname.replace(/\/+$/, '')||'/';var w=String(path||'').replace(/\/+$/, '')||'/';return c===w;}
	if (window.location.host.indexOf('makerspace.') !== -1 && pathIs('/events')) {
		var loadIframe = document.getElementById('iframe');
		if (loadIframe && !loadIframe.dataset.jhuLoaded) {
			loadIframe.dataset.jhuLoaded = '1';
			var customIframe = document.createElement('iframe');
			customIframe.src = 'https://jhu.campusgroups.com/events?group_ids=66567';
			customIframe.width = '1140';
			customIframe.height = '1024';
			customIframe.style.border = 'none';
			customIframe.style.background = 'white';
			customIframe.title = 'Makerspace Events';
			loadIframe.appendChild(customIframe);
		}
	}
});
/* =========== PAVACENTER (env-agnostic) ==========*/
$(document).ready(function () {
	function pathIs(path){var c=window.location.pathname.replace(/\/+$/, '')||'/';var w=String(path||'').replace(/\/+$/, '')||'/';return c===w;}
	if (window.location.host.indexOf('pavacenter.') !== -1 && pathIs('/programming/funding-opportunities')) {
		var loadIframe = document.getElementById('iframe');
		if (loadIframe && !loadIframe.dataset.jhuLoaded) {
			loadIframe.dataset.jhuLoaded = '1';
			var customIframe = document.createElement('iframe');
			customIframe.src = 'https://airtable.com/embed/appIaZU0myonDpz7R/shrRtksc1hBDRcGoh?backgroundColor=transparent&viewControls=on';
			customIframe.width = '1140';
			customIframe.height = '533';
			customIframe.style.border = 'none';
			customIframe.style.background = 'white';
			customIframe.title = 'Funding Opportunities';
			loadIframe.appendChild(customIframe);
		}
	}

	if (window.location.host.indexOf('pavacenter.') !== -1) {
		var loadHTML1 = document.querySelector('.footer-logo');
		var loadHTML2 = document.querySelector('#locationInfo');
		if (loadHTML1 && !loadHTML1.dataset.jhuPavaLink) {
			loadHTML1.dataset.jhuPavaLink = '1';
			var customHTML1 = document.createElement('p');
			customHTML1.innerHTML = "<br><a href='https://www.givecampus.com/schools/JohnsHopkins/videos/pavalaperecenter' target='_blank' rel='noopener noreferrer'>Support the Pava Center</a>";
			loadHTML1.appendChild(customHTML1);
		}
		if (loadHTML2 && !loadHTML2.dataset.jhuPavaLink) {
			loadHTML2.dataset.jhuPavaLink = '1';
			var customHTML2 = document.createElement('p');
			customHTML2.innerHTML = "<br><a href='https://ventures.jhu.edu/' target='_blank' rel='noopener noreferrer'>Johns Hopkins Technology Ventures</a>";
			loadHTML2.appendChild(customHTML2);
		}
	}
});
/* =========== REGISTRAR (env-agnostic) ==========*/
if (window.location.host.indexOf('registrar.') !== -1) {
	// Legacy display workaround kept scoped to registrar only.
	$('body').css('display', 'contents');
}
(function(){
	function pathIs(path){var c=window.location.pathname.replace(/\/+$/, '')||'/';var w=String(path||'').replace(/\/+$/, '')||'/';return c===w;}
	var isRegistrar = window.location.host.indexOf('registrar.') !== -1;
	if (!isRegistrar) return;
	var ocelotPaths = ['/', '/contact', '/ferpa-compliance', '/ferpa-compliance/what-is-ferpa', '/ferpa-compliance/ferpa-requests', '/ferpa-compliance/ferpa-requests/amend-education-records', '/ferpa-compliance/ferpa-requests/inspect-and-review-education-records', '/ferpa-compliance/ferpa-requests/student-information-release-authorization', '/academic-records/diplomas', '/academic-records/diplomas/credential-validation', '/academic-records/diplomas/diploma-faq', '/academic-records/diplomas/replacement-diplomas', '/academic-records/incomplete-grades', '/academic-records/incomplete-grades/incomplete-grade-contract-instructions', '/academic-records/personal-information', '/academic-records/transcripts', '/academic-records/transcripts/transcript-faq', '/policies/interdivisional-registration', '/academic-calendar', '/academic-calendar/divisional-academic-calendars'];
	if (ocelotPaths.some(function(p){return pathIs(p);}) && !window.__jhuOcelotLoaded) {
		window.__jhuOcelotLoaded = true;
		$('head').append('<script type="text/javascript" src="https://ai.ocelotbot.com/embed/standard/6deec065-b6dd-4eea-9491-171f325c818a"><\/script>');
	}
})();
if (window.location.host.indexOf('registrar.') !== -1 && (window.location.pathname.replace(/\/+$/, '') || '/') === '/academic-calendar/calendar-archives') {
	jQuery(document).ready(function ($) {
		$('.tablepress').addClass('calendar-wrap academic-calendar');
		$('.academic-calendar td:nth-child(2)').nextAll().hide();
		$('.academic-calendar th:nth-child(2)').nextAll().hide();
	});
}
if (window.location.host.indexOf('registrar.') !== -1 && (window.location.pathname.replace(/\/+$/, '') || '/') === '/academic-calendar') {
	jQuery(document).ready(function ($) {
		var tableId = (typeof academicCalendarSettings !== 'undefined' && academicCalendarSettings.tableId) ? academicCalendarSettings.tableId : 'tablepress-44';
		$('.tablepress th.column-3').append('<select class="form-control w-auto w-md-100 text-nowrap"><option selected disabled>Select a School</option><option value="column-4">Advanced International Studies</option><option value="column-5">Arts &amp; Sciences</option><option value="column-6">Business</option><option value="column-7">Education</option><option value="column-8">Engineering**</option><option value="column-9">Medicine: MD Programs</option><option value="column-10">Medicine: Graduate &amp; PhD**</option><option value="column-11">Nursing</option><option value="column-12">Peabody</option><option value="column-13">Public Health</option></select>');
		// Registrar calendar CSS should be enqueued by PHP when available; avoid hardcoded prod URLs.
		$('.tablepress').addClass('calendar-wrap academic-calendar');
		$('table').nextAll('table').hide();
		var defaultTable = $('#yearSelect').val();
		$(defaultTable).show();
		var $dropdown = $(`<ul id='schoolTabs' class='calendar-wrap nav nav-pills nav-fill'><li class='nav-item'><a class='nav-link' aria-current='page' data-value='column-4' data-title='Advanced Academic Programs' href='#${tableId}'>Advanced Academic Programs</a></li><li class='nav-item'><a class='nav-link' aria-current='page' data-value='column-5' data-title='School of Advanced International Studies' href='#${tableId}'>School of Advanced International Studies</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-6' data-title='Krieger School of Arts and Sciences'>Krieger School of Arts and Sciences</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-7' data-title='Carey Business School'>Carey Business School</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-8' data-title='School of Education'>School of Education</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-9' data-title='Whiting School of Engineering'>Whiting School of Engineering</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-10' data-title='Engineering for Professionals'>Engineering for Professionals</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-11' data-title='School of Medicine: MD Programs'>School of Medicine: MD Programs</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-12' data-title='School of Medicine: Graduate &amp; PhD Programs'>School of Medicine: Graduate &amp; PhD Programs</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-13' data-title='School of Nursing'>School of Nursing</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-14' data-title='Peabody Institute'>Peabody Institute</a></li><li class='nav-item'><a class='nav-link' href='#${tableId}' data-value='column-15' data-title='Bloomberg School of Public Health'>Bloomberg School of Public Health</a></li></ul><div class='school-select container-fluid'><div class='school-dropdown-select'><select id='schoolSelect' class='form-control w-auto w-md-100 text-nowrap'><option selected disabled>Select a School</option><option data-title='Advanced Academic Programs' value='column-4'>Advanced Academic Programs</option><option data-title='School of Advanced International Studies' value='column-5'>School of Advanced International Studies</option><option data-title='Krieger School of Arts and Sciences' value='column-6'>Krieger School of Arts and Sciences</option><option data-title='Carey Business School' value='column-7'>Carey Business School</option><option data-title='School of Education' value='column-8'>School of Education</option><option data-title='Whiting School of Engineering' value='column-9'>Whiting School of Engineering</option><option value='column-10'>Engineering For Professionals</option><option data-title='School of Medicine: MD Programs' value='column-11'>School of Medicine: MD Programs</option><option  data-title='School of Medicine: Graduate &amp; PhD Programs' value='column-12'>School of Medicine: Graduate &amp; PhD Programs</option><option data-title='School of Nursing' value='column-13'>School of Nursing</option><option data-title='Peabody Institute' value='column-14'>Peabody Institute</option><option data-title='Bloomberg School of Public Health' value='column-15'>Bloomberg School of Public Health</option></select></div></div><div class='year-select container-fluid'><h3>2026 - 2027</h3><div style='visibility: hidden; height: 0px;' class='dropdown-select'><select id='yearSelect' class='form-control w-auto w-md-100 text-nowrap'><option value='#tablepress-24'>2027-2028</option></select></div></div><div class='future-dates'><a href='#2027_2028'>2027-2028</a> | <a href='#2028_2029'>2028-2029</a></div>`);
		//<a href='#2026_2027'>2026-2027</a> | 
		$('.year-select, .future-dates').remove();
		$('#cal-tabs').html($dropdown);
		$('.academic-calendar td:nth-child(2)').nextAll().hide();
		$('.academic-calendar th:nth-child(2)').nextAll().hide();
		$('#' + tableId + ' td:nth-child(2)').nextAll().show();
		$('#' + tableId + ' th:nth-child(2)').nextAll().show();
		$('th:nth-child(3)').append('Select from above for program-specific dates');

		$('#schoolSelect').on('click', function () {
			$('#cal-tabs .dropdown-select::after').css('content', '\f077');
		});

		$('table.academic-calendar').not('#' + tableId).each(function () {
			var tblId = this.id;
			if (tblId && tblId !== '2026_2027') {
				$(this).prepend('<a class="back-to-top" href="javascript:void(0)">Back To Top</a>');
				$('.future-dates a[href="#' + tblId + '"]').on('click', function () {
					$('#' + tblId + ' h2').click();
				});
			}
		});
		$('.nav-link').click(function () {
			var tablink = $(this).attr('data-value');
			var tabtitle = $(this).attr('data-title');
			var select2 = $('select#schoolSelect'); // Returns obj
			var selectVal = select2.val();
			var tableSelect = $('select#yearSelect'); // Returns obj
			var tableselectVal = tableSelect.val();
			var id = $(tableselectVal).prop("id"); // Returns table ID via str
			var tab = $('ul.form-control'); // Returns obj
			var selectParentClass = tablink; // Return class name of parent of select; therefore the column number. Str
			var tableselectVal = tableSelect.val();
			if ($('.active')) {
				$('.active').removeClass('active');
			};
			$(this).addClass('active');
			function reset() {
				$('td:nth-child(2)').nextAll().hide();
			}
			var linkVal = tablink;
			reset();
			$("#" + id + " tbody td." + selectParentClass).hide();
			$("#" + id + " tbody td." + linkVal).show();
			$('th:nth-child(3)').html(tabtitle);

			$('#schoolSelect').val(tablink).change();
		});
		// If tablepress has class "academic-calendar"
		if ($("table[id*='tablepress-']").hasClass('academic-calendar')) {
			// For each tablepress
			$("table[id*='tablepress-']").each(function () {


				var table = this; // Returns HTML
				var id = this.id; // Returns table ID via str
				var select = $("#" + id + " select.form-control"); // Returns obj
				var option = $("#" + id + " select.form-control option"); // Returns obj
				var selectParentClass = select.parent().prop("className"); // Return class name of parent of select; therefore the column number. Str

				function reset() {
					$("#" + id + " ." + selectParentClass).nextAll().hide();
				}
				reset();
				var id2 = tableId; // Returns table ID via str
				var select2 = $('select#schoolSelect'); // Returns obj
				var option2 = $('select#schoolSelect option'); // Returns obj
				var selectParentClass2 = select.parent().prop("className"); // Return class name of parent of select; therefore the column number. Str
				select2.on("change", function (event) {
					var selectVal = select2.val();
					var selectTitle = event.target.options[event.target.selectedIndex].dataset.title;
					reset();
					$("#" + id2 + " tbody td." + selectParentClass2).hide();
					$("#" + id2 + " tbody td." + selectVal).show();
					$('th:nth-child(3)').html(selectTitle);
					$('#cal-tabs').find('a').removeClass('active');
					$('#cal-tabs').find('a[data-value="' + selectVal + '"').addClass('active');
				});
			});
		}
		$('a.back-to-top').on('click', function (event) {
			event.preventDefault();
			$([document.documentElement, document.body]).animate({
				scrollTop: $("#cal-tabs").offset().top
			}, 600);
		});
	});

}

/* =========== OIE ==========*/
$(document).ready(function () {
	function pathIs(path){var c=window.location.pathname.replace(/\/+$/, '')||'/';var w=String(path||'').replace(/\/+$/, '')||'/';return c===w;}
	if (window.location.host.indexOf('oie.') !== -1 && pathIs('/policies-and-laws/sexual-misconduct-policy-and-procedures-smpp')) {
		const customAnchor1 = document.querySelector('[href="#Sexual-Misconduct"]');
		const customAnchor2 = document.querySelector('[href="#Retaliation"]');
		const customAnchor3 = document.querySelector('[href="#Formal-Complaint-Definition"]');
		const customAnchor4 = document.querySelector('[href="#Confidential-Resources"]');
		const customAnchor5 = document.querySelector('[href="#Responsible-Employee"]');
		const customAnchor6 = document.querySelector('[href="#Sexual-Assault-Definition"]');
		const customAnchor7 = document.querySelector('[href="#Preponderance-of-the-Evidence-Definition"]');
		const customAnchor8 = document.querySelector('[href="#Relationship-Violence-Definition"]');
		const customAnchor9 = document.querySelector('[href="#Sex-Based-Stalking-Definition"]');
		const customAnchor10 = document.querySelector('[href="#Non-Title-IX-Sexual-Harassment"]');
		const customAnchor11 = document.querySelector('[href="#Appendix-G-Section-F"]');
		const customAnchor12 = document.querySelector('[href="#Appendix-G-Section-H"]');
		const customAnchor13 = document.querySelector('[href="#Appendix-G-Section-I"]');

		$(customAnchor1).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Sexual-Misconduct').offset().top }, 1000);
		});
		$(customAnchor2).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Retaliation').offset().top }, 1000);
		});
		$(customAnchor3).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Formal-Complaint-Definition').offset().top }, 1000);
		});
		$(customAnchor4).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Confidential-Resources').offset().top }, 1000);
		});
		$(customAnchor5).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Responsible-Employee').offset().top }, 1000);
		});
		$(customAnchor6).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Sexual-Assault-Definition').offset().top }, 1000);
		});
		$(customAnchor7).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Preponderance-of-the-Evidence-Definition').offset().top }, 1000);
		});
		$(customAnchor8).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Relationship-Violence-Definition').offset().top }, 1000);
		});
		$(customAnchor9).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Sex-Based-Stalking-Definition').offset().top }, 1000);
		});
		$(customAnchor10).on('click', function () {
			$('#Section-III .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Non-Title-IX-Sexual-Harassment').offset().top }, 1000);
		});
		$(customAnchor11).on('click', function () {
			$('#Section-G .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Appendix-G-Section-F').offset().top }, 1000);
		});
		$(customAnchor12).on('click', function () {
			$('#Section-G .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Appendix-G-Section-H').offset().top }, 1000);
		});
		$(customAnchor13).on('click', function () {
			$('#Section-G .c-accordion__title').click();
			function scrollTo(hash) {
				location.hash = "#" + hash;
			}
			$("html, body").animate({ scrollTop: $('#Appendix-G-Section-I').offset().top }, 1000);
		});
	}
});
