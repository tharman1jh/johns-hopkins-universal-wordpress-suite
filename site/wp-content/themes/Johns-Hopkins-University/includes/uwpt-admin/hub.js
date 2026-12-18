/* Hopkins UWPT hub - Adminator shell behaviors (theme toggle, palette, drawer, dropdowns, calendar, chart, table). */
(function () {
	'use strict';

	var ICONS = {
		sun: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>',
		moon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>',
		search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>',
		arrow: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
		calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
		page: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>',
		settings: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
		dashboard: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>'
	};

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	/* ---- Theme ---- */
	function currentTheme() { return document.documentElement.getAttribute('data-theme') || 'light'; }
	function applyTheme(t) {
		document.documentElement.setAttribute('data-theme', t);
		try { localStorage.setItem('dash26-theme', t); } catch (e) { /* noop */ }
		var btn = document.getElementById('themeToggle');
		if (btn) { btn.innerHTML = t === 'dark' ? ICONS.moon : ICONS.sun; }
	}
	function initTheme() {
		try {
			var saved = localStorage.getItem('dash26-theme');
			if (saved) { document.documentElement.setAttribute('data-theme', saved); }
		} catch (e) { /* noop */ }
		var btn = document.getElementById('themeToggle');
		if (btn) {
			btn.innerHTML = currentTheme() === 'dark' ? ICONS.moon : ICONS.sun;
			btn.addEventListener('click', function () {
				applyTheme(currentTheme() === 'dark' ? 'light' : 'dark');
			});
		}
	}

	/* ---- Dropdowns ---- */
	function closeAllDropdowns() {
		document.querySelectorAll('.dd-wrap.is-open').forEach(function (w) { w.classList.remove('is-open'); });
	}
	function initDropdowns() {
		document.querySelectorAll('[data-dropdown]').forEach(function (trigger) {
			trigger.addEventListener('click', function (e) {
				e.stopPropagation();
				var wrap = trigger.closest('.dd-wrap');
				var wasOpen = wrap && wrap.classList.contains('is-open');
				closeAllDropdowns();
				if (wrap && !wasOpen) { wrap.classList.add('is-open'); }
			});
		});
		document.addEventListener('click', function () { closeAllDropdowns(); });
	}

	/* ---- Drawer ---- */
	function closeDrawer() { document.body.classList.remove('has-drawer-open'); }
	function initDrawer() {
		document.querySelectorAll('[data-drawer-open]').forEach(function (btn) {
			btn.addEventListener('click', function () { document.body.classList.toggle('has-drawer-open'); });
		});
		document.querySelectorAll('.d-sidebar a').forEach(function (a) {
			a.addEventListener('click', function () { closeDrawer(); });
		});
	}

	/* ---- Nav submenus (hover fly-out panel) ---- */
	function initNav() {
		var PANEL_MAX = 1100;
		var HIDE_MS = 220;
		var panel = document.querySelector('[data-nav-panel]');
		var panelGroup = null;
		var hideTimer = null;
		var px = 0;
		var py = 0;
		function canPanel() { return panel && window.innerWidth > PANEL_MAX; }
		function inBBox(g, x, y) {
			var gr = g.getBoundingClientRect();
			var pr = panel.getBoundingClientRect();
			var left = Math.min(gr.left, pr.left) - 12;
			var right = Math.max(gr.right, pr.right) + 12;
			var top = Math.min(gr.top, pr.top) - 12;
			var bottom = Math.max(gr.bottom, pr.bottom) + 12;
			return x >= left && x <= right && y >= top && y <= bottom;
		}
		function open(g) {
			if (!canPanel() || !g.querySelector('.nav-submenu')) { return; }
			if (g.classList.contains('is-expanded')) { return; }
			panel.innerHTML = '<div class="nav-panel-menu">' + g.querySelector('.nav-submenu').innerHTML + '</div>';
			var top = g.getBoundingClientRect().top;
			var menu = panel.querySelector('.nav-panel-menu');
			var ph = menu ? menu.offsetHeight : 0;
			if (top + ph > window.innerHeight - 8) { top = Math.max(8, window.innerHeight - ph - 8); }
			panel.style.setProperty('--sub-top', top + 'px');
			panelGroup = g;
			panel.classList.add('is-open');
			panel.setAttribute('aria-hidden', 'false');
			if (hideTimer) { clearTimeout(hideTimer); hideTimer = null; }
		}
		function close() {
			if (hideTimer) { clearTimeout(hideTimer); hideTimer = null; }
			panel.classList.remove('is-open');
			panel.setAttribute('aria-hidden', 'true');
			panelGroup = null;
		}
		function scheduleClose() {
			if (hideTimer) { clearTimeout(hideTimer); }
			hideTimer = setTimeout(close, HIDE_MS);
		}
		if (panel) {
			panel.addEventListener('mouseenter', function () {
				if (hideTimer) { clearTimeout(hideTimer); hideTimer = null; }
			});
			panel.addEventListener('mouseleave', scheduleClose);
		}
		document.querySelectorAll('.nav-item-group').forEach(function (g) {
			var a = g.querySelector('[data-nav-toggle]');
			if (!a) { return; }
			g.addEventListener('mouseenter', function () { open(g); });
			g.addEventListener('mouseleave', function () {
				if (panelGroup === g) { scheduleClose(); }
			});
			a.addEventListener('click', function (e) {
				var chevron = e.target.closest('.chev');
				var isJs = a.getAttribute('href').indexOf('javascript:') === 0;
				if (isJs) {
					e.preventDefault();
					return;
				}
				if (chevron && g.hasAttribute('data-nav-expanded')) {
					e.preventDefault();
					g.classList.toggle('is-expanded');
				}
			});
		});
		window.addEventListener('mousemove', function (e) {
			px = e.clientX;
			py = e.clientY;
			if (panelGroup && !inBBox(panelGroup, px, py)) { scheduleClose(); }
		}, true);
		window.addEventListener('scroll', function () { if (panelGroup) { close(); } }, true);
		window.addEventListener('resize', function () { if (panelGroup && !canPanel()) { close(); } });
	}

	/* ---- Command palette ---- */
	var paletteIndex = -1;
	function paletteItems() { return Array.prototype.slice.call(document.querySelectorAll('.palette-result')); }
	function paletteFilter(term) {
		var t = (term || '').toLowerCase();
		var items = paletteItems();
		items.forEach(function (it) {
			var txt = (it.getAttribute('data-search') || '').toLowerCase();
			it.style.display = txt.indexOf(t) !== -1 ? '' : 'none';
		});
		document.querySelector('.palette-empty').style.display = items.some(function (it) { return it.style.display !== 'none'; }) ? 'none' : 'block';
		paletteSelect(0);
	}
	function paletteSelect(i) {
		var items = paletteItems().filter(function (it) { return it.style.display !== 'none'; });
		if (!items.length) { return; }
		if (i < 0) { i = 0; } if (i >= items.length) { i = items.length - 1; }
		items.forEach(function (it) { it.classList.remove('is-selected'); });
		items[i].classList.add('is-selected');
		paletteIndex = i;
	}
	function openPalette() {
		document.body.classList.add('has-palette-open');
		var input = document.querySelector('.palette-input');
		if (input) {
			input.value = '';
			paletteFilter('');
			setTimeout(function () { input.focus(); }, 30);
		}
	}
	function closePalette() { document.body.classList.remove('has-palette-open'); }
	function initPalette() {
		document.querySelectorAll('[data-palette-open]').forEach(function (btn) {
			btn.addEventListener('click', openPalette);
		});
		document.addEventListener('keydown', function (e) {
			if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
				e.preventDefault();
				document.body.classList.contains('has-palette-open') ? closePalette() : openPalette();
			}
		});
		var backdrop = document.querySelector('.palette-backdrop');
		if (backdrop) {
			backdrop.addEventListener('mousedown', function (e) {
				if (e.target === backdrop) { closePalette(); }
			});
		}
		var input = document.querySelector('.palette-input');
		if (input) {
			input.addEventListener('input', function () { paletteFilter(input.value); });
			input.addEventListener('keydown', function (e) {
				var items = paletteItems().filter(function (it) { return it.style.display !== 'none'; });
				if (e.key === 'ArrowDown') { e.preventDefault(); paletteSelect(paletteIndex + 1); }
				else if (e.key === 'ArrowUp') { e.preventDefault(); paletteSelect(paletteIndex - 1); }
				else if (e.key === 'Enter') {
					e.preventDefault();
					var sel = document.querySelector('.palette-result.is-selected');
					if (sel) { window.location.href = sel.getAttribute('data-href'); }
				}
				else if (e.key === 'Escape') { e.preventDefault(); closePalette(); }
			});
		}
		document.querySelectorAll('.palette-result').forEach(function (it) {
			it.addEventListener('mousedown', function (e) { e.preventDefault(); window.location.href = it.getAttribute('data-href'); });
			it.addEventListener('mouseenter', function () {
				paletteItems().forEach(function (x) { x.classList.remove('is-selected'); });
				it.classList.add('is-selected');
			});
		});
	}

	/* ---- Calendar ---- */
	function initCalendar() {
		var mount = document.querySelector('[data-hub-calendar]');
		var data = window.JHU_UWPT && window.JHU_UWPT.calendar;
		if (!mount || !data) { return; }
		var year = data.year, month = data.month, events = data.days || {};
		var today = new Date();
		var todayStr = today.getFullYear() + '-' + pad(today.getMonth() + 1) + '-' + pad(today.getDate());

		var first = new Date(year, month - 1, 1);
		var startWeekday = first.getDay();
		var daysInMonth = new Date(year, month, 0).getDate();
		var cells = '';
		for (var i = 0; i < startWeekday; i++) {
			var pDay = new Date(year, month - 1, -startWeekday + i + 1).getDate();
			cells += '<div class="cal-cell is-other"><span class="cal-day-num">' + pDay + '</span></div>';
		}
		for (var d = 1; d <= daysInMonth; d++) {
			var key = year + '-' + pad(month) + '-' + pad(d);
			var ev = events[key];
			var cls = 'cal-cell';
			if (key === todayStr) { cls += ' is-today'; }
			var dayNum = '<span class="cal-day-num">' + d + '</span>';
			var chip = '';
			if (ev) {
				var col = ev.color || 'work';
				chip = '<div class="cal-chip ' + col + '"><span class="cal-chip-title">' + ev.label + '</span></div>';
			}
			cells += '<div class="' + cls + '">' + dayNum + '<div class="cal-chips">' + chip + '</div></div>';
		}
		var trailing = (7 - ((startWeekday + daysInMonth) % 7)) % 7;
		for (var t = 1; t <= trailing; t++) {
			cells += '<div class="cal-cell is-other"><span class="cal-day-num">' + t + '</span></div>';
		}
		mount.innerHTML = cells;
	}
	function pad(n) { return n < 10 ? '0' + n : '' + n; }

	/* ---- Chart ---- */
	function initChart() {
		var mount = document.querySelector('[data-hub-chart]');
		var data = window.JHU_UWPT && window.JHU_UWPT.chart;
		if (!mount || !data || !data.labels || !data.values) { return; }
		var W = 640, H = 240, PL = 34, PR = 16, PT = 16, PB = 30;
		var innerW = W - PL - PR, innerH = H - PT - PB;
		var max = Math.max.apply(null, data.values.concat([1]));
		var step = Math.ceil(max / 4);
		var xs = data.labels.map(function (_, i) { return PL + (innerW * i) / (data.labels.length - 1 || 1); });
		var ys = data.values.map(function (v) { return PT + innerH - (innerH * v) / (max * 1.2); });
		var line = xs.map(function (x, i) { return (i === 0 ? 'M' : 'L') + r2(x) + ' ' + r2(ys[i]); }).join(' ');
		var area = line + ' L' + r2(xs[xs.length - 1]) + ' ' + r2(H - PB) + ' L' + r2(xs[0]) + ' ' + r2(H - PB) + ' Z';
		var grid = '';
		for (var g = 0; g <= 4; g++) {
			var gy = PT + (innerH * g) / 4;
			grid += '<line class="grid-line" x1="' + PL + '" y1="' + r2(gy) + '" x2="' + (W - PR) + '" y2="' + r2(gy) + '"/>';
			grid += '<text class="axis-label" x="' + (PL - 8) + '" y="' + r2(gy + 3) + '" text-anchor="end">' + Math.round((max * 1.2) * (4 - g) / 4) + '</text>';
		}
		var xlabels = data.labels.map(function (l, i) {
			return '<text class="axis-label" x="' + r2(xs[i]) + '" y="' + (H - 8) + '" text-anchor="middle">' + l + '</text>';
		}).join('');
		var peak = 0;
		data.values.forEach(function (v, i) { if (v > data.values[peak]) { peak = i; } });
		var dot = '<circle class="dot-peak" cx="' + r2(xs[peak]) + '" cy="' + r2(ys[peak]) + '" r="4"/>';
		mount.innerHTML =
			'<svg class="chart-svg" viewBox="0 0 ' + W + ' ' + H + '" preserveAspectRatio="none" aria-hidden="true">' +
			'<defs><linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">' +
			'<stop offset="0" stop-color="var(--primary)" stop-opacity="0.28"/>' +
			'<stop offset="1" stop-color="var(--primary)" stop-opacity="0"/></linearGradient></defs>' +
			grid + xlabels + '<path class="area" d="' + area + '"/><path class="line" d="' + line + '"/>' + dot +
			'</svg>';
	}
	function r2(n) { return Math.round(n * 100) / 100; }

	/* ---- Table search + sort ---- */
	function initTable() {
		var table = document.querySelector('[data-hub-table]');
		if (!table) { return; }
		var tbody = table.querySelector('tbody');
		var rows = function () { return Array.prototype.slice.call(tbody.querySelectorAll('tr')); };
		var search = document.querySelector('[data-hub-table-search]');
		if (search) {
			search.addEventListener('input', function () {
				var t = search.value.toLowerCase();
				rows().forEach(function (r) {
					r.style.display = r.textContent.toLowerCase().indexOf(t) !== -1 ? '' : 'none';
				});
			});
		}
		table.querySelectorAll('th[data-sort]').forEach(function (th) {
			th.addEventListener('click', function () {
				var key = th.getAttribute('data-sort');
				var asc = !th.classList.contains('sorted-asc');
				table.querySelectorAll('th[data-sort]').forEach(function (x) { x.classList.remove('sorted-asc', 'sorted-desc'); });
				th.classList.add(asc ? 'sorted-asc' : 'sorted-desc');
				var rs = rows().filter(function (r) { return r.style.display !== 'none'; });
				rs.sort(function (a, b) {
					var av = a.querySelector('td[data-k="' + key + '"]');
					var bv = b.querySelector('td[data-k="' + key + '"]');
					var avs = av ? av.getAttribute('data-sort') || av.textContent.trim() : '';
					var bvs = bv ? bv.getAttribute('data-sort') || bv.textContent.trim() : '';
					var an = parseFloat(avs), bn = parseFloat(bvs);
					var cmp = (!isNaN(an) && !isNaN(bn)) ? an - bn : avs.localeCompare(bvs);
					return asc ? cmp : -cmp;
				});
				rs.forEach(function (r) { tbody.appendChild(r); });
			});
		});
	}

	/* ---- Hero date ---- */
	function initDate() {
		var el = document.querySelector('[data-hub-date]');
		if (!el) { return; }
		try {
			el.textContent = new Date().toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
		} catch (e) { /* noop */ }
	}

	ready(function () {
		initTheme();
		initDropdowns();
		initDrawer();
		initNav();
		initPalette();
		initCalendar();
		initChart();
		initTable();
		initDate();
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeAllDropdowns();
			closePalette();
			closeDrawer();
		}
	});
})();
