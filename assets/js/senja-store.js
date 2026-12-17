/**
 * Senja Store — vanilla JavaScript.
 * Mobile menu, hero keyboard support and product-slider scroll buttons.
 * No jQuery, no third-party libraries.
 */
(function () {
	'use strict';

	// Mobile menu and search dropdown toggles (mutually exclusive) with keyboard focus trap.
	var header = document.getElementById('masthead');
	var toggle = document.querySelector('.senja-menu-toggle');
	var nav = document.querySelector('.main-navigation');
	var searchToggle = document.querySelector('.senja-search-toggle');
	var searchWrap = document.getElementById('senja-header-search') || document.querySelector('.senja-header-search');
	var focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

	function isVisible(el) {
		return !!(el && (el.offsetWidth || el.offsetHeight || el.getClientRects().length));
	}

	function getFocusable(container) {
		if (!container) {
			return [];
		}
		return Array.prototype.slice.call(container.querySelectorAll(focusableSelector)).filter(isVisible);
	}

	function trapCycle(event, closeBtn, container) {
		var items = getFocusable(container);
		if (!items.length) {
			event.preventDefault();
			closeBtn.focus();
			return;
		}
		var firstItem = items[0];
		var lastItem = items[items.length - 1];
		var active = document.activeElement;

		if (event.shiftKey) {
			if (active === firstItem) {
				event.preventDefault();
				closeBtn.focus();
			} else if (active === closeBtn || !container.contains(active)) {
				event.preventDefault();
				lastItem.focus();
			}
		} else {
			if (active === lastItem) {
				event.preventDefault();
				closeBtn.focus();
			} else if (active === closeBtn || !container.contains(active)) {
				event.preventDefault();
				firstItem.focus();
			}
		}
	}

	function closeMenu() {
		if (toggle && nav && nav.classList.contains('toggled')) {
			nav.classList.remove('toggled');
			toggle.setAttribute('aria-expanded', 'false');
		}
	}

	function closeSearch() {
		if (searchToggle && searchWrap && searchWrap.classList.contains('is-open')) {
			searchWrap.classList.remove('is-open');
			searchToggle.setAttribute('aria-expanded', 'false');
		}
	}

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var willOpen = toggle.getAttribute('aria-expanded') !== 'true';
			closeSearch();
			toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
			nav.classList.toggle('toggled', willOpen);
		});

		// Desktop keyboard submenu support (.is-focused on ancestor menu items).
		nav.addEventListener('focusin', function (event) {
			var item = event.target.closest('li');
			while (item && nav.contains(item)) {
				item.classList.add('is-focused');
				item = item.parentElement ? item.parentElement.closest('li') : null;
			}
		});
		nav.addEventListener('focusout', function (event) {
			var next = event.relatedTarget;
			Array.prototype.slice.call(nav.querySelectorAll('li.is-focused')).forEach(function (li) {
				if (!next || !li.contains(next)) {
					li.classList.remove('is-focused');
				}
			});
		});
	}

	if (searchToggle && searchWrap) {
		searchToggle.addEventListener('click', function () {
			var willOpen = searchToggle.getAttribute('aria-expanded') !== 'true';
			closeMenu();
			searchToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
			searchWrap.classList.toggle('is-open', willOpen);
			if (willOpen) {
				var input = searchWrap.querySelector('input[type="search"]');
				if (input) {
					input.focus();
				}
			}
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Tab' || event.keyCode === 9) {
			if (toggle && nav && nav.classList.contains('toggled') && isVisible(toggle)) {
				trapCycle(event, toggle, nav);
				return;
			}
			if (searchToggle && searchWrap && searchWrap.classList.contains('is-open') && isVisible(searchToggle)) {
				trapCycle(event, searchToggle, searchWrap);
				return;
			}
		}

		if (event.key !== 'Escape') {
			return;
		}
		if (searchWrap && searchWrap.classList.contains('is-open')) {
			closeSearch();
			if (searchToggle) {
				searchToggle.focus();
			}
		}
		if (nav && nav.classList.contains('toggled')) {
			closeMenu();
			if (toggle) {
				toggle.focus();
			}
		}
	});

	// Close open mobile menu or search automatically if focus moves outside via non-Tab navigation.
	document.addEventListener('focusin', function (event) {
		var target = event.target;
		if (toggle && nav && nav.classList.contains('toggled') && isVisible(toggle)) {
			if (target !== toggle && !toggle.contains(target) && !nav.contains(target)) {
				closeMenu();
			}
		}
		if (searchToggle && searchWrap && searchWrap.classList.contains('is-open') && isVisible(searchToggle)) {
			if (target !== searchToggle && !searchToggle.contains(target) && !searchWrap.contains(target)) {
				closeSearch();
			}
		}
	});

	window.addEventListener('resize', function () {
		if (toggle && !isVisible(toggle)) {
			closeMenu();
		}
		if (searchToggle && !isVisible(searchToggle)) {
			closeSearch();
		}
	});

	document.addEventListener('click', function (event) {
		if (header && !header.contains(event.target)) {
			closeSearch();
			closeMenu();
		}
	});

	// Product slider scroll buttons (grid scrolls horizontally on small screens).
	var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	document.querySelectorAll('.senja-slider-wrap').forEach(function (wrap) {
		var grid = wrap.querySelector('.senja-product-grid, ul.products');
		var prev = wrap.querySelector('.senja-slider-btn--prev');
		var next = wrap.querySelector('.senja-slider-btn--next');
		if (!grid) {
			return;
		}
		function scrollByAmount(amount) {
			grid.scrollBy({ left: amount, behavior: reducedMotion ? 'auto' : 'smooth' });
		}
		if (prev) {
			prev.addEventListener('click', function () { scrollByAmount(-320); });
		}
		if (next) {
			next.addEventListener('click', function () { scrollByAmount(320); });
		}
		// Keyboard arrows move the slider when it has focus.
		grid.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowRight') {
				scrollByAmount(320);
			} else if (event.key === 'ArrowLeft') {
				scrollByAmount(-320);
			}
		});
	});

	// Pause any hero animation on hover or focus (reduced motion friendly).
	var hero = document.querySelector('.senja-hero');
	if (hero) {
		var pause = function () { hero.classList.add('is-paused'); };
		var resume = function () { hero.classList.remove('is-paused'); };
		hero.addEventListener('mouseenter', pause, { passive: true });
		hero.addEventListener('mouseleave', resume, { passive: true });
		hero.addEventListener('focusin', pause, { passive: true });
		hero.addEventListener('focusout', resume, { passive: true });
	}
})();
