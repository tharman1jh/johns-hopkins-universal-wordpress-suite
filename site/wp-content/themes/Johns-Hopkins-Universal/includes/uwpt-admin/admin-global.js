/* Hopkins UWPT global admin theme toggle (admin bar + login page). */
(function () {
	'use strict';

	var SUN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>';
	var MOON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>';

	function getTheme() { return document.documentElement.getAttribute('data-theme') || 'light'; }
	function apply(theme) {
		document.documentElement.setAttribute('data-theme', theme);
		try { localStorage.setItem('dash26-theme', theme); } catch (e) { /* noop */ }
		render();
	}
	function render() {
		var theme = getTheme();
		var icon = theme === 'dark' ? MOON : SUN;
		var bar = document.querySelector('#wp-admin-bar-jhu-uwpt-theme-toggle .ab-item');
		if (bar) { bar.innerHTML = icon; }
		var login = document.querySelector('.jhu-login-toggle');
		if (login) { login.innerHTML = icon; }
	}
	function bind() {
		var bar = document.querySelector('#wp-admin-bar-jhu-uwpt-theme-toggle .ab-item');
		if (bar) {
			bar.addEventListener('click', function (e) {
				e.preventDefault();
				apply(getTheme() === 'dark' ? 'light' : 'dark');
			});
		}
		var login = document.querySelector('.jhu-login-toggle');
		if (login) {
			login.addEventListener('click', function () { apply(getTheme() === 'dark' ? 'light' : 'dark'); });
		}
	}
	function initLogin() {
		var body = document.body;
		if (!body || !body.classList.contains('login')) { return; }
		var loginBox = document.getElementById('login');
		if (!loginBox || loginBox.querySelector('.jhu-login-toggle')) { return; }
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'jhu-login-toggle';
		btn.setAttribute('aria-label', 'Toggle theme');
		btn.innerHTML = getTheme() === 'dark' ? MOON : SUN;
		loginBox.appendChild(btn);
		btn.addEventListener('click', function () { apply(getTheme() === 'dark' ? 'light' : 'dark'); });
	}
	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}
	ready(function () { render(); bind(); initLogin(); });
})();
