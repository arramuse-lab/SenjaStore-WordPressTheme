/**
 * Senja Store — vanilla JavaScript.
 * Mobile menu (with focus trap), search dropdown, interactive Product SKU
 * variant switching & 1-click Copy SKU, hero keyboard pause, and product sliders.
 * No jQuery, no third-party libraries.
 */
(function () {
	'use strict';

	var reducedMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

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

		var card = widget.closest('.senja-product-card, li.product, .senja-pdp-shell') || widget;
		if (card) {
			var priceEl = card.querySelector('[data-senja-active-price], .price');
			if (priceEl && price) {
				priceEl.textContent = price;
			}
			card.querySelectorAll('[data-senja-product-link], a.woocommerce-LoopProduct-link').forEach(function (linkEl) {
				if (url) {
					linkEl.setAttribute('href', url);
				}
			});
		}

		document.querySelectorAll('[data-senja-spec-sku]').forEach(function (specSkuEl) {
			if (sku) {
				specSkuEl.textContent = sku;
			}
		});

		// Sync active SKU to matching slide photo in Shopee-style slideshow when available.
		if (sku) {
			var scopeGallery = (card && card.querySelector('[data-senja-slideshow]')) || document.querySelector('.single-product [data-senja-slideshow]');
			if (scopeGallery) {
				var targetSlide = scopeGallery.querySelector('[data-senja-slide][data-slide-sku="' + sku.replace(/"/g, '\\"') + '"]');
				if (targetSlide) {
					var slideIdx = parseInt(targetSlide.getAttribute('data-senja-slide'), 10);
					if (!isNaN(slideIdx)) {
						setSlideshowIndex(scopeGallery, slideIdx, false);
					}
				}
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

	// Shopee-style photo slideshow, swipe navigation, lightbox zoom, and accessible tabs.
	var slideStatusTpl = i18n.slideStatus || 'Showing photo %1$d of %2$d';
	var closeLightboxLabel = i18n.closeLightbox || 'Close photo preview';
	var prevPhotoLabel = i18n.prevPhoto || 'Previous photo';
	var nextPhotoLabel = i18n.nextPhoto || 'Next photo';
	var lightboxEl = null;
	var lightboxGallery = null;
	var lightboxTrigger = null;

	function getSlideshowState(gallery) {
		var slides = Array.prototype.slice.call(gallery.querySelectorAll('[data-senja-slide]'));
		var thumbs = Array.prototype.slice.call(gallery.querySelectorAll('[data-senja-slide-thumb]'));
		var activeIdx = 0;
		slides.forEach(function (s, i) {
			if (s.classList.contains('is-active')) {
				activeIdx = i;
			}
		});
		return { slides: slides, thumbs: thumbs, activeIdx: activeIdx };
	}

	function setSlideshowIndex(gallery, nextIdx, announce) {
		var st = getSlideshowState(gallery);
		if (!st.slides.length) {
			return;
		}
		var total = st.slides.length;
		var target = ((nextIdx % total) + total) % total;

		st.slides.forEach(function (slide, i) {
			var on = i === target;
			slide.classList.toggle('is-active', on);
			if (on) {
				slide.removeAttribute('hidden');
			} else {
				slide.setAttribute('hidden', '');
			}
		});

		st.thumbs.forEach(function (thumb, i) {
			var on = i === target;
			thumb.classList.toggle('is-active', on);
			thumb.setAttribute('aria-selected', on ? 'true' : 'false');
			if (on && typeof thumb.scrollIntoView === 'function') {
				thumb.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'nearest', inline: 'center' });
			}
		});

		var counter = gallery.querySelector('[data-senja-slide-counter]');
		if (counter) {
			counter.textContent = (target + 1) + ' / ' + total;
		}

		if (announce) {
			var status = gallery.querySelector('[data-senja-slide-status]');
			if (status) {
				status.textContent = slideStatusTpl.replace('%1$d', String(target + 1)).replace('%2$d', String(total));
			}
		}

		if (lightboxEl && lightboxEl.classList.contains('is-open') && lightboxGallery === gallery) {
			syncLightboxContent();
		}
	}

	function ensureLightbox() {
		if (lightboxEl) {
			return lightboxEl;
		}
		lightboxEl = document.createElement('div');
		lightboxEl.className = 'senja-lightbox';
		lightboxEl.setAttribute('role', 'dialog');
		lightboxEl.setAttribute('aria-modal', 'true');
		lightboxEl.setAttribute('aria-label', closeLightboxLabel);
		lightboxEl.setAttribute('hidden', '');
		lightboxEl.innerHTML =
			'<div class="senja-lightbox-backdrop" data-senja-lb-close></div>' +
			'<div class="senja-lightbox-dialog">' +
				'<div class="senja-lightbox-bar">' +
					'<span class="senja-lightbox-counter" data-senja-lb-counter></span>' +
					'<button type="button" class="senja-lightbox-close" data-senja-lb-close aria-label="' + closeLightboxLabel.replace(/"/g, '&quot;') + '">&times;</button>' +
				'</div>' +
				'<div class="senja-lightbox-stage">' +
					'<button type="button" class="senja-pdp-nav senja-pdp-nav--prev" data-senja-lb-prev aria-label="' + prevPhotoLabel.replace(/"/g, '&quot;') + '"><span aria-hidden="true">&lsaquo;</span></button>' +
					'<img class="senja-lightbox-img" data-senja-lb-img src="" alt="">' +
					'<button type="button" class="senja-pdp-nav senja-pdp-nav--next" data-senja-lb-next aria-label="' + nextPhotoLabel.replace(/"/g, '&quot;') + '"><span aria-hidden="true">&rsaquo;</span></button>' +
				'</div>' +
				'<p class="senja-lightbox-caption" data-senja-lb-caption></p>' +
			'</div>';
		document.body.appendChild(lightboxEl);
		return lightboxEl;
	}

	function syncLightboxContent() {
		if (!lightboxEl || !lightboxGallery) {
			return;
		}
		var st = getSlideshowState(lightboxGallery);
		var slide = st.slides[st.activeIdx];
		if (!slide) {
			return;
		}
		var img = slide.querySelector('img');
		var cap = slide.querySelector('figcaption');
		var lbImg = lightboxEl.querySelector('[data-senja-lb-img]');
		var lbCounter = lightboxEl.querySelector('[data-senja-lb-counter]');
		var lbCaption = lightboxEl.querySelector('[data-senja-lb-caption]');
		var lbPrev = lightboxEl.querySelector('[data-senja-lb-prev]');
		var lbNext = lightboxEl.querySelector('[data-senja-lb-next]');

		if (lbImg && img) {
			lbImg.src = img.currentSrc || img.src;
			lbImg.alt = img.alt || '';
		}
		if (lbCounter) {
			lbCounter.textContent = (st.activeIdx + 1) + ' / ' + st.slides.length;
		}
		if (lbCaption) {
			lbCaption.textContent = cap ? cap.textContent : (img ? img.alt : '');
		}
		var single = st.slides.length <= 1;
		if (lbPrev) {
			lbPrev.hidden = single;
		}
		if (lbNext) {
			lbNext.hidden = single;
		}
	}

	function openLightbox(gallery, trigger) {
		ensureLightbox();
		lightboxGallery = gallery;
		lightboxTrigger = trigger || null;
		syncLightboxContent();
		lightboxEl.removeAttribute('hidden');
		lightboxEl.classList.add('is-open');
		var closeBtn = lightboxEl.querySelector('.senja-lightbox-close');
		if (closeBtn) {
			closeBtn.focus();
		}
	}

	function closeLightbox() {
		if (!lightboxEl || !lightboxEl.classList.contains('is-open')) {
			return;
		}
		lightboxEl.classList.remove('is-open');
		lightboxEl.setAttribute('hidden', '');
		if (lightboxTrigger && typeof lightboxTrigger.focus === 'function') {
			lightboxTrigger.focus();
		}
		lightboxTrigger = null;
	}

	function activateTab(tabWrap, tabKey, focusTab) {
		var tabs = Array.prototype.slice.call(tabWrap.querySelectorAll('[data-senja-tab]'));
		var panels = Array.prototype.slice.call(tabWrap.querySelectorAll('[data-senja-tab-panel]'));
		if (!tabs.length || !panels.length) {
			return;
		}
		tabs.forEach(function (t) {
			var on = t.getAttribute('data-senja-tab') === tabKey;
			t.classList.toggle('is-active', on);
			t.setAttribute('aria-selected', on ? 'true' : 'false');
			t.setAttribute('tabindex', on ? '0' : '-1');
			if (on && focusTab) {
				t.focus();
			}
		});
		panels.forEach(function (p) {
			var on = p.getAttribute('data-senja-tab-panel') === tabKey;
			if (on) {
				p.removeAttribute('hidden');
			} else {
				p.setAttribute('hidden', '');
			}
		});
	}

	function initTabs(root) {
		(root || document).querySelectorAll('[data-senja-tabs]').forEach(function (tabWrap) {
			if (tabWrap.getAttribute('data-senja-tabs-ready') === '1') {
				return;
			}
			tabWrap.setAttribute('data-senja-tabs-ready', '1');
			var hash = (window.location.hash || '').toLowerCase();
			var initial = 'desc';
			if (hash && (hash.indexOf('comment') !== -1 || hash.indexOf('respond') !== -1 || hash.indexOf('review') !== -1)) {
				if (tabWrap.querySelector('[data-senja-tab="reviews"]')) {
					initial = 'reviews';
				}
			} else {
				var activeBtn = tabWrap.querySelector('[data-senja-tab][aria-selected="true"]') || tabWrap.querySelector('[data-senja-tab]');
				if (activeBtn) {
					initial = activeBtn.getAttribute('data-senja-tab') || 'desc';
				}
			}
			activateTab(tabWrap, initial, false);
		});
	}

	// Touch swipe support for Shopee-style photo slideshows.
	var swipeStartX = 0;
	var swipeStartY = 0;
	var swipeGallery = null;
	document.addEventListener('touchstart', function (event) {
		var track = event.target.closest('[data-senja-slide-track]');
		if (!track || !event.touches || event.touches.length !== 1) {
			swipeGallery = null;
			return;
		}
		swipeGallery = track.closest('[data-senja-slideshow]');
		swipeStartX = event.touches[0].clientX;
		swipeStartY = event.touches[0].clientY;
	}, { passive: true });
	document.addEventListener('touchend', function (event) {
		if (!swipeGallery || !event.changedTouches || !event.changedTouches.length) {
			return;
		}
		var dx = event.changedTouches[0].clientX - swipeStartX;
		var dy = event.changedTouches[0].clientY - swipeStartY;
		if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
			var st = getSlideshowState(swipeGallery);
			setSlideshowIndex(swipeGallery, st.activeIdx + (dx < 0 ? 1 : -1), true);
		}
		swipeGallery = null;
	}, { passive: true });

	document.addEventListener('keydown', function (event) {
		if (lightboxEl && lightboxEl.classList.contains('is-open')) {
			if (event.key === 'Escape') {
				event.preventDefault();
				closeLightbox();
			} else if (event.key === 'ArrowLeft' && lightboxGallery) {
				event.preventDefault();
				setSlideshowIndex(lightboxGallery, getSlideshowState(lightboxGallery).activeIdx - 1, true);
			} else if (event.key === 'ArrowRight' && lightboxGallery) {
				event.preventDefault();
				setSlideshowIndex(lightboxGallery, getSlideshowState(lightboxGallery).activeIdx + 1, true);
			}
			return;
		}

		var tabBtn = event.target.closest('[data-senja-tab]');
		if (tabBtn && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
			var tabWrap = tabBtn.closest('[data-senja-tabs]');
			if (tabWrap) {
				var tabs = Array.prototype.slice.call(tabWrap.querySelectorAll('[data-senja-tab]'));
				var idx = tabs.indexOf(tabBtn);
				if (idx !== -1) {
					event.preventDefault();
					var nextTab = tabs[(idx + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];
					activateTab(tabWrap, nextTab.getAttribute('data-senja-tab'), true);
				}
			}
			return;
		}

		var focusedGallery = event.target.closest('[data-senja-slideshow]');
		if (focusedGallery && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
			event.preventDefault();
			var st = getSlideshowState(focusedGallery);
			setSlideshowIndex(focusedGallery, st.activeIdx + (event.key === 'ArrowRight' ? 1 : -1), true);
		}
	});

	document.addEventListener('click', function (event) {
		if (event.target.closest('[data-senja-lb-close]')) {
			event.preventDefault();
			closeLightbox();
			return;
		}
		if (event.target.closest('[data-senja-lb-prev]') && lightboxGallery) {
			event.preventDefault();
			setSlideshowIndex(lightboxGallery, getSlideshowState(lightboxGallery).activeIdx - 1, true);
			return;
		}
		if (event.target.closest('[data-senja-lb-next]') && lightboxGallery) {
			event.preventDefault();
			setSlideshowIndex(lightboxGallery, getSlideshowState(lightboxGallery).activeIdx + 1, true);
			return;
		}

		var prevBtn = event.target.closest('[data-senja-slide-prev]');
		if (prevBtn) {
			event.preventDefault();
			var gPrev = prevBtn.closest('[data-senja-slideshow]');
			if (gPrev) {
				setSlideshowIndex(gPrev, getSlideshowState(gPrev).activeIdx - 1, true);
			}
			return;
		}

		var nextBtn = event.target.closest('[data-senja-slide-next]');
		if (nextBtn) {
			event.preventDefault();
			var gNext = nextBtn.closest('[data-senja-slideshow]');
			if (gNext) {
				setSlideshowIndex(gNext, getSlideshowState(gNext).activeIdx + 1, true);
			}
			return;
		}

		var thumbBtn = event.target.closest('[data-senja-slide-thumb]');
		if (thumbBtn) {
			event.preventDefault();
			var gThumb = thumbBtn.closest('[data-senja-slideshow]');
			var idx = parseInt(thumbBtn.getAttribute('data-senja-slide-thumb'), 10);
			if (gThumb && !isNaN(idx)) {
				setSlideshowIndex(gThumb, idx, true);
			}
			return;
		}

		var zoomBtn = event.target.closest('[data-senja-zoom-btn]');
		if (zoomBtn) {
			event.preventDefault();
			var gZoom = zoomBtn.closest('[data-senja-slideshow]');
			if (gZoom) {
				openLightbox(gZoom, zoomBtn);
			}
			return;
		}

		var activeSlideImg = event.target.closest('[data-senja-slide].is-active img');
		if (activeSlideImg) {
			var gImg = activeSlideImg.closest('[data-senja-slideshow]');
			if (gImg) {
				openLightbox(gImg, activeSlideImg);
			}
			return;
		}

		var tabTrigger = event.target.closest('[data-senja-tab]');
		if (tabTrigger) {
			event.preventDefault();
			var wrap = tabTrigger.closest('[data-senja-tabs]');
			if (wrap) {
				activateTab(wrap, tabTrigger.getAttribute('data-senja-tab'), false);
			}
			return;
		}

		var chip = event.target.closest('[data-senja-sku-chip]');
		if (chip) {
			event.preventDefault();
			event.stopPropagation();
			var widget = chip.closest('[data-senja-sku-widget]');
			if (widget) {
				applySkuSelection(widget, chip, true);
			}
			return;
		}

		var copyBtn = event.target.closest('[data-senja-copy-sku], [data-senja-copy-url]');
		if (copyBtn) {
			event.preventDefault();
			event.stopPropagation();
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

	// Expose progressive-enhancement tab initializer for dynamic demo views.
	window.senjaStoreInitTabs = initTabs;
	initTabs(document);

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
				document.querySelectorAll('[data-senja-spec-sku]').forEach(function (specEl) {
					specEl.textContent = liveSku;
				});
				var wcGallery = document.querySelector('.single-product [data-senja-slideshow]');
				if (wcGallery) {
					var matchedSlide = wcGallery.querySelector('[data-senja-slide][data-slide-sku="' + liveSku.replace(/"/g, '\\"') + '"]');
					if (matchedSlide) {
						var idx = parseInt(matchedSlide.getAttribute('data-senja-slide'), 10);
						if (!isNaN(idx)) {
							setSlideshowIndex(wcGallery, idx, false);
						}
					}
				}
			});
			obs.observe(metaSku, { childList: true, characterData: true, subtree: true });
		}
	}

	// Product slider scroll buttons (grid scrolls horizontally on small screens).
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

	// Dynamic New Collection Hero Slideshow (autoplay, pause/play, swipe, keyboard & reduced motion).
	var heroStatusTpl = i18n.heroStatus || 'Slide %1$d of %2$d: %3$s';
	var heroPauseLabel = i18n.heroPause || 'Pause';
	var heroPlayLabel = i18n.heroPlay || 'Play';

	function initHeroSliders(root) {
		(root || document).querySelectorAll('[data-senja-hero-slider]').forEach(function (slider) {
			if (slider.getAttribute('data-senja-hero-ready') === '1') {
				return;
			}
			var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-senja-hero-slide]'));
			var dots = Array.prototype.slice.call(slider.querySelectorAll('[data-senja-hero-to]'));
			if (slides.length < 2) {
				return;
			}
			slider.setAttribute('data-senja-hero-ready', '1');

			var activeIdx = 0;
			slides.forEach(function (s, i) {
				if (s.classList.contains('is-active')) {
					activeIdx = i;
				}
			});

			var intervalMs = parseInt(slider.getAttribute('data-autoplay'), 10);
			if (isNaN(intervalMs) || intervalMs < 0) {
				intervalMs = 5000;
			}
			var manualPaused = reducedMotion || intervalMs === 0;
			var hoverPaused = false;
			var timerId = null;

			var prevBtn = slider.querySelector('[data-senja-hero-prev]');
			var nextBtn = slider.querySelector('[data-senja-hero-next]');
			var pauseBtn = slider.querySelector('[data-senja-hero-pause]');
			var statusEl = slider.querySelector('[data-senja-hero-status]');

			function syncPauseUi() {
				slider.classList.toggle('is-paused', manualPaused || hoverPaused);
				if (pauseBtn) {
					pauseBtn.setAttribute('aria-pressed', manualPaused ? 'true' : 'false');
					pauseBtn.textContent = manualPaused ? heroPlayLabel : heroPauseLabel;
				}
			}

			function stopTimer() {
				if (timerId) {
					window.clearInterval(timerId);
					timerId = null;
				}
			}

			function startTimer() {
				stopTimer();
				if (intervalMs <= 0 || manualPaused || hoverPaused || document.hidden) {
					return;
				}
				timerId = window.setInterval(function () {
					goTo(activeIdx + 1, false);
				}, intervalMs);
			}

			function goTo(nextIdx, announce) {
				var total = slides.length;
				var target = ((nextIdx % total) + total) % total;
				activeIdx = target;

				slides.forEach(function (slide, i) {
					var on = i === target;
					slide.classList.toggle('is-active', on);
					if (on) {
						slide.removeAttribute('hidden');
					} else {
						slide.setAttribute('hidden', '');
					}
				});

				dots.forEach(function (dot, i) {
					var on = i === target;
					dot.classList.toggle('is-active', on);
					dot.setAttribute('aria-selected', on ? 'true' : 'false');
				});

				if (announce && statusEl) {
					var title = slides[target].getAttribute('data-slide-title') || '';
					statusEl.textContent = heroStatusTpl
						.replace('%1$d', String(target + 1))
						.replace('%2$d', String(total))
						.replace('%3$s', title);
				}

				if (announce) {
					startTimer();
				}
			}

			if (prevBtn) {
				prevBtn.addEventListener('click', function () {
					goTo(activeIdx - 1, true);
				});
			}
			if (nextBtn) {
				nextBtn.addEventListener('click', function () {
					goTo(activeIdx + 1, true);
				});
			}
			if (pauseBtn) {
				pauseBtn.addEventListener('click', function () {
					manualPaused = !manualPaused;
					syncPauseUi();
					if (manualPaused) {
						stopTimer();
					} else {
						startTimer();
					}
				});
			}
			dots.forEach(function (dot) {
				dot.addEventListener('click', function () {
					var idx = parseInt(dot.getAttribute('data-senja-hero-to'), 10);
					if (!isNaN(idx)) {
						goTo(idx, true);
					}
				});
			});

			slider.addEventListener('keydown', function (event) {
				if (event.key === 'ArrowLeft') {
					event.preventDefault();
					goTo(activeIdx - 1, true);
				} else if (event.key === 'ArrowRight') {
					event.preventDefault();
					goTo(activeIdx + 1, true);
				}
			});

			var heroTouchX = 0;
			var heroTouchY = 0;
			slider.addEventListener('touchstart', function (event) {
				if (event.touches && event.touches.length === 1) {
					heroTouchX = event.touches[0].clientX;
					heroTouchY = event.touches[0].clientY;
				}
			}, { passive: true });
			slider.addEventListener('touchend', function (event) {
				if (!event.changedTouches || !event.changedTouches.length) {
					return;
				}
				var dx = event.changedTouches[0].clientX - heroTouchX;
				var dy = event.changedTouches[0].clientY - heroTouchY;
				if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
					goTo(activeIdx + (dx < 0 ? 1 : -1), true);
				}
			}, { passive: true });

			slider.addEventListener('mouseenter', function () {
				hoverPaused = true;
				syncPauseUi();
				stopTimer();
			}, { passive: true });
			slider.addEventListener('mouseleave', function () {
				hoverPaused = false;
				syncPauseUi();
				startTimer();
			}, { passive: true });
			slider.addEventListener('focusin', function () {
				hoverPaused = true;
				syncPauseUi();
				stopTimer();
			}, { passive: true });
			slider.addEventListener('focusout', function () {
				hoverPaused = false;
				syncPauseUi();
				startTimer();
			}, { passive: true });

			document.addEventListener('visibilitychange', function () {
				if (document.hidden) {
					stopTimer();
				} else {
					startTimer();
				}
			});

			syncPauseUi();
			startTimer();
		});
	}

	window.senjaStoreInitHeroSliders = initHeroSliders;
	initHeroSliders(document);
})();
