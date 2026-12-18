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
		document.addEventListener('keydown', function(evt) {
			if (document.getElementById('myOverlay').style.display === 'block') return;
			evt = evt || window.event;
			if (evt.keyCode == 27) {
				var subMenuToggle = document.activeElement.parentNode.parentNode.parentNode;
				$('.sub-menu').removeClass('show');
				$(subMenuToggle).find('.sub-menu-toggle').focus();
			}
		});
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
