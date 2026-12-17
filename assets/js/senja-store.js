/**
 * Senja Store — vanilla JavaScript.
 * Mobile menu, hero keyboard support and product-slider scroll buttons.
 * No jQuery, no third-party libraries.
 */
(function () {
	'use strict';

	// Mobile menu and search dropdown toggles (mutually exclusive).
	var header = document.getElementById('masthead');
	var toggle = document.querySelector('.senja-menu-toggle');
	var nav = document.querySelector('.main-navigation');
	var searchToggle = document.querySelector('.senja-search-toggle');
	var searchWrap = document.getElementById('senja-header-search') || document.querySelector('.senja-header-search');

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
