// JavaScript Document
// Jobs child custom scripts (env-agnostic; no hardcoded test/prod URLs).
jQuery(document).ready(function ($) {
	var env = window.JHU_ENV || {};

	// Search form text
	$('#frmSearch select[name="category"]').find('option:first').text('Job Type');
	$('#frmSearch select[name="employmentType"]').find('option:first').text('Employment Type');
	$('#frmSearch select[name="distance"]').find('option:first').text('Distance');

	// Search for Position Category
	if ($('article').is('.page-id-11')) {
		$('#frmSearch select[name="category"]').on('change', function () {
			var catVal = this.value;
			if (catVal === 'administrative') { $('#frmSearch select[name="category"]').val('5'); }
			if (catVal === 'allied-health') { $('#frmSearch select[name="category"]').val('7'); }
			if (catVal === 'development-alumni-relations') { $('#frmSearch select[name="category"]').val('9'); }
			if (catVal === 'finance') { $('#frmSearch select[name="category"]').val('10'); }
			if (catVal === 'health-care') { $('#frmSearch select[name="category"]').val('15'); }
			if (catVal === 'human-resources') { $('#frmSearch select[name="category"]').val('4'); }
			if (catVal === 'information-technology') { $('#frmSearch select[name="category"]').val('2'); }
			if (catVal === 'legal') { $('#frmSearch select[name="category"]').val('3'); }
			if (catVal === 'research') { $('#frmSearch select[name="category"]').val('8'); }
			if (catVal === 'student-affairs') { $('#frmSearch select[name="category"]').val('6'); }
		});
	}

	// Search for Location
	if ($('article').is('.page-id-17')) {
		$('#frmSearch select[name="location"]').on('change', function () {
			var locVal = this.value;
			if (locVal === 'baltimore') { $('#frmSearch select[name="location"]').val('23123'); }
			if (locVal === 'columbia') { $('#frmSearch select[name="location"]').val('23124'); }
			if (locVal === 'dc') { $('#frmSearch select[name="location"]').val('23125'); }
			if (locVal === 'india') { $('#frmSearch select[name="location"]').val('23128'); }
			if (locVal === 'italy') { $('#frmSearch select[name="location"]').val('23129'); }
			if (locVal === 'montgomery') { $('#frmSearch select[name="location"]').val('23126'); }
			if (locVal === 'nanjing-china') { $('#frmSearch select[name="location"]').val('23127'); }
			if (locVal === 'st-petersburg') { $('#frmSearch select[name="location"]').val('23130'); }
			if (locVal === 'other') { $('#frmSearch select[name="location"]').val('23144'); }
			if (locVal === 'sais-europe') { $('#frmSearch select[name="location"]').val('23129'); }
		});
	}

	$(document).on('click', '.dropdown-menu', function (e) {
		e.stopPropagation();
	});

	// make it as accordion for smaller screens
	if ($(window).width() < 992) {
		$('.dropdown-menu a').click(function (e) {
			e.preventDefault();
			if ($(this).next('.submenu').length) {
				$(this).next('.submenu').toggle();
			}
			$('.dropdown').on('hide.bs.dropdown', function () {
				$(this).find('.submenu').hide();
			});
		});
	}
});
