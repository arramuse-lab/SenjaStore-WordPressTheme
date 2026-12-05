/**
 * Senja Store — vanilla JavaScript.
 * Mobile menu (with focus trap), search dropdown, interactive Product SKU
 * variant switching & 1-click Copy SKU, hero keyboard pause, and product sliders.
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
			if (willOpen) {
				var firstLink = nav.querySelector('a, button');
				if (firstLink) {
					firstLink.focus();
				}
			}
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
		// Keyboard focus trap inside open mobile navigation drawer.
		if (event.key === 'Tab' && nav && nav.classList.contains('toggled') && toggle) {
			var focusables = Array.prototype.slice.call(nav.querySelectorAll('a[href], button:not([disabled])'));
			if (focusables.length > 0) {
				var firstEl = toggle;
				var lastEl = focusables[focusables.length - 1];
				if (event.shiftKey && document.activeElement === firstEl) {
					event.preventDefault();
					lastEl.focus();
				} else if (!event.shiftKey && document.activeElement === lastEl) {
					event.preventDefault();
					firstEl.focus();
				}
			}
			return;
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

	document.addEventListener('click', function (event) {
		if (header && !header.contains(event.target)) {
			closeSearch();
			closeMenu();
		}
	});

	// Interactive Product SKU: variant chip switching, 1-click Copy SKU & URL sync.
	var i18n = window.senjaStoreI18n || {};
	var copiedLabel = i18n.copied || 'Copied!';
	var linkCopiedLabel = i18n.linkCopied || 'Link copied!';
	var skuActiveTpl = i18n.skuActive || 'Selected SKU %s';
	var skuCopiedTpl = i18n.skuCopied || 'Copied SKU %s to clipboard.';

	function copyTextToClipboard(text, onDone) {
		if (!text) {
			return;
		}
		if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
			navigator.clipboard.writeText(text).then(onDone, function () {
				fallbackCopy(text, onDone);
			});
		} else {
			fallbackCopy(text, onDone);
		}
	}

	function fallbackCopy(text, onDone) {
		var ta = document.createElement('textarea');
		ta.value = text;
		ta.setAttribute('readonly', '');
		ta.style.position = 'fixed';
		ta.style.opacity = '0';
		document.body.appendChild(ta);
		ta.select();
		try {
			document.execCommand('copy');
			onDone();
		} catch (e) {
			// Clipboard API unavailable.
		}
		document.body.removeChild(ta);
	}

	function applySkuSelection(widget, chip, syncWooForm) {
		var sku = chip.getAttribute('data-sku') || '';
		var price = chip.getAttribute('data-price') || '';
		var stock = chip.getAttribute('data-stock') || '';
		var stockState = chip.getAttribute('data-stock-state') || 'in';
		var url = chip.getAttribute('data-url') || '';

		widget.querySelectorAll('[data-senja-sku-chip]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', btn === chip ? 'true' : 'false');
		});

		var codeEl = widget.querySelector('[data-senja-active-sku]');
		if (codeEl && sku) {
			codeEl.textContent = sku;
		}

		var copySkuBtn = widget.querySelector('[data-senja-copy-sku]');
		if (copySkuBtn && sku) {
			copySkuBtn.setAttribute('data-senja-copy-sku', sku);
		}

		var copyUrlBtn = widget.querySelector('[data-senja-copy-url]');
		if (copyUrlBtn && url) {
			copyUrlBtn.setAttribute('data-senja-copy-url', url);
		}

		var stockEl = widget.querySelector('[data-senja-stock-pill]');
		if (stockEl && stock) {
			stockEl.textContent = stock;
			stockEl.className = 'senja-stock-pill senja-stock-pill--' + stockState;
		}

		var card = widget.closest('.senja-product-card, li.product');
		if (card) {
			var priceEl = card.querySelector('[data-senja-active-price], .price');
			if (priceEl && price) {
				priceEl.textContent = price;
			}
			var linkEl = card.querySelector('[data-senja-product-link], a.woocommerce-LoopProduct-link');
			if (linkEl && url) {
				linkEl.setAttribute('href', url);
			}
		}

		var statusEl = widget.querySelector('[data-senja-sku-status]');
		if (statusEl && sku) {
			statusEl.textContent = skuActiveTpl.replace('%s', sku);
		}

		// Sync WooCommerce single variable product dropdowns when chip clicked.
		if (syncWooForm && widget.hasAttribute('data-senja-single-sku-panel')) {
			var attrsRaw = chip.getAttribute('data-attrs');
			var form = document.querySelector('form.variations_form');
			if (attrsRaw && form) {
				try {
					var attrs = JSON.parse(attrsRaw);
					Object.keys(attrs).forEach(function (key) {
						var select = form.querySelector('select[name="' + key + '"]');
						if (select) {
							select.value = attrs[key];
							select.dispatchEvent(new Event('change', { bubbles: true }));
						}
					});
				} catch (e) {
					// Ignore malformed attribute JSON.
				}
			}
		}
	}

	document.addEventListener('click', function (event) {
		var chip = event.target.closest('[data-senja-sku-chip]');
		if (chip) {
			event.preventDefault();
			var widget = chip.closest('[data-senja-sku-widget]');
			if (widget) {
				applySkuSelection(widget, chip, true);
			}
			return;
		}

		var copyBtn = event.target.closest('[data-senja-copy-sku], [data-senja-copy-url]');
		if (copyBtn) {
			event.preventDefault();
			var isUrl = copyBtn.hasAttribute('data-senja-copy-url');
			var value = isUrl ? copyBtn.getAttribute('data-senja-copy-url') : copyBtn.getAttribute('data-senja-copy-sku');
			var origText = copyBtn.getAttribute('data-orig-label') || copyBtn.textContent.trim();
			copyBtn.setAttribute('data-orig-label', origText);
			copyTextToClipboard(value, function () {
				copyBtn.textContent = isUrl ? linkCopiedLabel : copiedLabel;
				copyBtn.classList.add('is-copied');
				var parentWidget = copyBtn.closest('[data-senja-sku-widget]');
				var status = parentWidget ? parentWidget.querySelector('[data-senja-sku-status]') : null;
				if (status) {
					status.textContent = isUrl ? linkCopiedLabel : skuCopiedTpl.replace('%s', value);
				}
				window.setTimeout(function () {
					copyBtn.textContent = origText;
					copyBtn.classList.remove('is-copied');
				}, 1800);
			});
		}
	});

	// Pre-select matching SKU from ?sku=... URL parameter & observe WooCommerce variation updates.
	var singlePanel = document.querySelector('[data-senja-single-sku-panel]');
	if (singlePanel) {
		var params = typeof URLSearchParams !== 'undefined' ? new URLSearchParams(window.location.search) : null;
		var requestedSku = params ? (params.get('sku') || '').trim() : '';
		if (requestedSku) {
			singlePanel.querySelectorAll('[data-senja-sku-chip]').forEach(function (chip) {
				if ((chip.getAttribute('data-sku') || '').toLowerCase() === requestedSku.toLowerCase()) {
					applySkuSelection(singlePanel, chip, true);
				}
			});
		}

		var metaSku = document.querySelector('.product_meta .sku');
		if (metaSku && typeof MutationObserver !== 'undefined') {
			var obs = new MutationObserver(function () {
				var liveSku = (metaSku.textContent || '').trim();
				if (!liveSku || liveSku === 'N/A') {
					return;
				}
				var codeEl = singlePanel.querySelector('[data-senja-active-sku]');
				var copySkuBtn = singlePanel.querySelector('[data-senja-copy-sku]');
				if (codeEl) {
					codeEl.textContent = liveSku;
				}
				if (copySkuBtn) {
					copySkuBtn.setAttribute('data-senja-copy-sku', liveSku);
				}
				singlePanel.querySelectorAll('[data-senja-sku-chip]').forEach(function (chip) {
					var match = (chip.getAttribute('data-sku') || '').toLowerCase() === liveSku.toLowerCase();
					chip.setAttribute('aria-pressed', match ? 'true' : 'false');
				});
			});
			obs.observe(metaSku, { childList: true, characterData: true, subtree: true });
		}
	}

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
