// JavaScript Document
// Custom JH MEDICINE scripts for sites
jQuery(document).ready(function($) {
	$('.initiatives .home-initiative').click(function() {
        var href = $(this).find('a').attr('href');
		window.location = href;
    });
	$('.highlights .highlight').click(function() {
        var href = $(this).find('a').attr('href');
		window.location = href;
    });

	function setShareAria(id, expanded) {
		var btn = document.querySelector('.share-dropdown[aria-controls="share-options-' + id + '"]');
		if (btn) btn.setAttribute('aria-expanded', expanded);
	}

	function getShareOptionsId(btn) {
		return btn.getAttribute('aria-controls');
	}

	$(".sharing-options").hide();

	$(document).on('keydown', function(e) {
		if (e.key === 'Escape') {
			var open = document.querySelector('.share-dropdown[aria-expanded="true"]');
			if (open) {
				var id = getShareOptionsId(open);
				var panel = document.getElementById('share-options-' + id);
				if (panel) {
					$(panel).slideUp('fast');
					$('.share-wrapper').removeClass('dropdown-active');
				}
				open.setAttribute('aria-expanded', 'false');
				open.focus();
			}
		}
	});

	$(document).on('click', '.share-dropdown', function(e) {
		e.stopPropagation();
		var $btn = $(this);
		var id = getShareOptionsId(this);
		var $panel = $('#share-options-' + id);
		var isOpen = $panel.is(':visible');

		$('.sharing-options').slideUp('fast');
		$('.share-wrapper').removeClass('dropdown-active');
		$('.share-dropdown').attr('aria-expanded', 'false');

		if (!isOpen) {
			$panel.slideDown('fast');
			$btn.closest('.share-wrapper').addClass('dropdown-active');
			$btn.attr('aria-expanded', 'true');
			var first = $panel.find('button, a, input, select, textarea').first();
			if (first.length) {
				setTimeout(function() { first.first().focus(); }, 350);
			}
		} else {
			$btn.focus();
		}
	});

	$(document).on('click', function(e) {
		if (!$(e.target).closest('.share-wrapper').length) {
			var open = document.querySelector('.share-dropdown[aria-expanded="true"]');
			if (open) {
				var id = getShareOptionsId(open);
				$('#share-options-' + id).slideUp('fast');
				$('.share-wrapper').removeClass('dropdown-active');
				open.setAttribute('aria-expanded', 'false');
			}
		}
	});

	$(document).on('click', '.copy-link', function(e) {
		var url = this.getAttribute('data-url');
		if (url) {
			navigator.clipboard.writeText(url).then(function() {
				var orig = e.target.textContent;
				e.target.textContent = 'Copied!';
				setTimeout(function() { e.target.textContent = orig; }, 2000);
			});
		}
		e.preventDefault();
	});
});
