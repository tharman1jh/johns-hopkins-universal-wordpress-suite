window.onload = function (){
	setTimeout(function () {
		var tabindex = 0;
		var nextTabIndex = $(this).prev().tabIndex;
		$('a.skip-link').attr('tabindex', 0);
		$('ul.navbar-nav li').attr('tabindex', -1);
		$('a[href=""]').remove();
		$('li.post-tile-menu-item, li.menu-item, li.menu-item button, li.menu-item li.menu-item').each(function() {
			var currentTabIndex = $(this).find('a').attr('tabindex');
			$(this).css('order', currentTabIndex);
			$('li.menu-item button').attr('tabindex', $(this).prev('a').attr('tabindex'))
		});
		var firstTabbedKey = 'false';
		var tabbedKey = 'false';
		var skippedKey = 'false';
		var nextElementSibling = this;
		while (nextElementSibling && nextElementSibling.tagName !== 'li a') {
		  nextElementSibling = nextElementSibling.nextElementSibling;
		}
		document.onkeydown = function(evt) {
			if (document.getElementById('myOverlay').style.display === 'block') return;
			evt = evt || window.event;
			var elem = document.querySelector('.skip-link');
			if (evt.keyCode == 27) {
				var subMenuToggle = document.activeElement.parentNode.parentNode.parentNode;
				$('.sub-menu').removeClass('show');
				$(subMenuToggle).find('.sub-menu-toggle').focus();
			}
			if (evt.keyCode == 9 && firstTabbedKey == 'false'){
				var skipTab = $('.skip-link');
				skipTab.focus();
				firstTabbedKey = 'true';
				evt.preventDefault();
				return false;
			}
			if (evt.keyCode == 13 && firstTabbedKey == 'true' && skippedKey == 'false' && tabbedKey == 'false') {
				var skipToContent = $('#main h2:first, #main li:first, #main a:first');
				skipToContent.focus();
				skippedKey = 'true';
				evt.preventDefault();
				return false;
			}
			if (evt.keyCode == 13 && firstTabbedKey == 'true' && skippedKey == 'false' && tabbedKey == 'true' && elem === document.activeElement) {
				var skipToContent = $('#main h2:first, #main li:first, #main a:first');
				skipToContent.focus();
				evt.preventDefault();
				return false;
			}
			if (evt.keyCode == 9 && firstTabbedKey == 'true' && skippedKey == 'false' && tabbedKey == 'false'){
				var menuTab = $('.logo-wrap');
				menuTab.focus();
				tabbedKey = 'true';
				evt.preventDefault();
				return false;
			}
			if(evt.keyCode == 13 && firstTabbedKey == 'true' && skippedKey == 'true' && tabbedKey == 'true'){
				var skipToContent = $('#main h2:first, #main li:first, #main a:first');
				skipToContent.focus();
			}
		}
		document.onkeyup = function(evt) {
			if (evt.keyCode == 27) {
				$(this).closest('.menu-item-has-children').find('.sub-menu-toggle').focus();
			}
		}
	}, 10);
};
function setupDropdowns() {
	document.querySelectorAll('.sub-menu').forEach(function(element){
		element.addEventListener('click', function (e) {
		  e.stopPropagation();
		});
	})
	if (window.innerWidth < 992) {
		document.querySelectorAll('.navbar .menu-item-has-children').forEach(function(everydropdown){
			everydropdown.addEventListener('hidden.bs.dropdown', function () {
				  this.querySelectorAll('.sub-menu').forEach(function(everysubmenu){
					  everysubmenu.style.display = 'none';
				  });
			})
		});
		document.querySelectorAll('.sub-menu a').forEach(function(element){
			element.addEventListener('click', function (e) {
				var nextEl = this.nextElementSibling;
				if(nextEl && nextEl.classList.contains('sub-menu')) {
					e.preventDefault();
					if(nextEl.style.display == 'block'){
						nextEl.style.display = 'none';
					} else {
						nextEl.style.display = 'block';
					}
				}
			});
		});
	}
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', setupDropdowns);
} else {
	setupDropdowns();
}
