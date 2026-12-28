(function () {
	'use strict';

	var ASSET_PREFIX = (document.documentElement && document.documentElement.getAttribute('data-asset-prefix')) || '';

	var PRODUCTS = [
		{
			id: 'candle', sku: 'SNJ-001', name: 'Amber & Sandalwood Soy Candle', category: 'Home & Living',
			price: 19, oldPrice: 28, badge: 'SALE -32%', badgeType: 'sale', rating: '4.9', sold: 431, imgBase: 'demo-images/candle',
			desc: 'Hand-poured natural soy wax in heavy amber glass with a solid teak lid. Warm notes of sandalwood, soft vanilla, and cedarwood.',
			specs: { Dimensions: '8.5 cm × 9.5 cm', Materials: '100% soy wax, amber glass jar, teak lid', Weight: '240 g (~45 hr burn time)', Care: 'Trim cotton wick to 5 mm before each light' }
		},
		{
			id: 'lamp', sku: 'SNJ-002', name: 'Handwoven Natural Rattan Table Lamp', category: 'Home & Living',
			price: 54, oldPrice: 74, badge: 'SALE -27%', badgeType: 'sale', rating: '4.9', sold: 312, imgBase: 'demo-images/lamp',
			desc: 'Artisan table lamp woven from sustainably harvested natural rattan, casting a soft amber pattern across your room.',
			specs: { Dimensions: '24 cm × 36 cm', Materials: 'Natural rattan, matte powder-coated steel base', Weight: '1.1 kg (1.8 m cord, E27 socket)', Care: 'Dust gently with a soft dry brush' }
		},
		{
			id: 'headphones', sku: 'SNJ-003', name: 'Wireless Noise-Cancelling Headphones', category: 'Electronics',
			price: 129, oldPrice: 179, badge: 'SALE -28%', badgeType: 'sale', rating: '4.9', sold: 528, imgBase: 'demo-images/headphones',
			desc: 'Over-ear wireless headphones with Active Noise Cancellation, breathable woven ear cushions, and 40-hour battery life.',
			specs: { Dimensions: '19 cm × 16 cm × 8 cm', Materials: 'Anodized aluminum, acoustic woven fabric', Weight: '265 g (USB-C fast charge)', Care: 'Store inside the travel case after use' }
		},
		{
			id: 'serum', sku: 'SNJ-004', name: 'Botanical Glow Facial Serum', category: 'Beauty',
			price: 34, oldPrice: 45, badge: 'SALE -24%', badgeType: 'sale', rating: '4.8', sold: 366, imgBase: 'demo-images/serum',
			desc: 'Lightweight plant-derived squalane and chamomile serum in a frosted dropper bottle for calm, hydrated skin.',
			specs: { Volume: '30 ml / 1.0 fl oz', Ingredients: 'Plant squalane, chamomile extract, 4% niacinamide', Packaging: 'Frosted recyclable glass dropper bottle', Storage: 'Keep cool and away from direct sunlight' }
		},
		{
			id: 'vase', sku: 'SNJ-005', name: 'Sculptural Matte Ceramic Vase', category: 'Decor',
			price: 38, oldPrice: null, badge: 'NEW', badgeType: 'new', rating: '4.7', sold: 240, imgBase: 'demo-images/vase',
			desc: 'Organically textured stoneware vase finished in warm off-white matte glaze. Ideal for dried botanicals or solo display.',
			specs: { Dimensions: '16 cm × 24 cm', Materials: 'High-fired stoneware ceramic', Weight: '920 g', Care: 'Rinse with warm water and mild soap' }
		},
		{
			id: 'tote', sku: 'SNJ-006', name: 'Espresso Full-Grain Leather Tote Bag', category: 'Fashion',
			price: 96, oldPrice: null, badge: 'FAVORITE', badgeType: 'new', rating: '4.8', sold: 186, imgBase: 'demo-images/tote',
			desc: 'Structured daily work tote in rich espresso full-grain leather with a padded 14-inch laptop sleeve and matte brass hardware.',
			specs: { Dimensions: '38 cm × 29 cm × 12 cm', Materials: 'Full-grain cowhide leather, cotton twill lining', Weight: '780 g (fits up to 14-inch laptop)', Care: 'Wipe with dry cloth; condition every 3 months' }
		},
		{
			id: 'shirt', sku: 'SNJ-007', name: 'Organic Long-Sleeve Linen Shirt', category: 'Fashion',
			price: 58, oldPrice: null, badge: null, badgeType: null, rating: '4.7', sold: 158, imgBase: 'demo-images/shirt',
			desc: 'Breathable 100% organic linen shirt cut in an easy relaxed silhouette for warm mornings through breezy evenings.',
			specs: { Fit: 'Sizes S, M, L, XL (relaxed fit)', Materials: '100% organic 185 gsm linen, shell buttons', Weight: '310 g', Care: 'Cold gentle wash, line dry in shade' }
		},
		{
			id: 'dinnerware', sku: 'SNJ-008', name: 'Speckled Stoneware Dinnerware Set', category: 'Kitchen',
			price: 89, oldPrice: null, badge: 'NEW', badgeType: 'new', rating: '4.9', sold: 97, imgBase: 'demo-images/dinnerware',
			desc: 'Twelve-piece speckled stoneware plate and bowl set with a warm satin glaze. Safe for both dishwasher and microwave.',
			specs: { Includes: '12 pcs (4 dinner plates, 4 salad plates, 4 bowls)', Materials: 'Lead-free speckled stoneware', Weight: '4.8 kg / set', Care: 'Dishwasher and microwave safe' }
		}
	];

	var ARTICLES = {
		'calm-space': {
			title: 'Designing a Calm Evening Space with Warm Light',
			meta: 'Nov 28, 2026 • by Senja Editorial Team',
			body: '<p>Late-afternoon light brings a stillness that harsh overhead bulbs rarely match. Layering a 2700K rattan table lamp, an amber glass soy candle, and tactile linen softens a room while keeping surfaces uncluttered.</p><p>Start with a single anchor — a reading corner or bedside table — and limit the palette to three honest materials: natural wood, matte ceramic, and woven fibers.</p>'
		},
		'rattan-craft': {
			title: 'Inside Our Artisan Rattan Lamp Workshop',
			meta: 'Nov 21, 2026 • by Komara',
			body: '<p>Every rattan shade in the Senja Store collection is hand-woven from sustainably harvested cane that has been air-dried in small batches. The lattice spacing is tuned so warm light filters evenly onto surrounding walls.</p><p>With full WooCommerce and block pattern support in Senja Store v1.3.0, makers can pair editorial stories directly with product specifications and clear pricing.</p>'
		},
		'leather-care': {
			title: 'How to Care for Full-Grain Leather Goods',
			meta: 'Nov 14, 2026 • by Senja Editorial Team',
			body: '<p>Full-grain leather improves with age as natural oils build a rich patina. Brush off surface dust with a dry cotton cloth after use, avoid prolonged direct heat, and apply a light leather balm every three to four months.</p><p>When storing between seasons, tuck acid-free tissue inside and rest the bag in a breathable cotton dust bag so the gussets hold their shape.</p>'
		}
	};

	var RADIUS_PRESETS = {
		sharp: { label: 'Sharp (0px)', sm: '0px', base: '0px', lg: '0px', btn: '0px', input: '0px' },
		subtle: { label: 'Subtle (8px)', sm: '6px', base: '8px', lg: '12px', btn: '8px', input: '8px' },
		balanced: { label: 'Balanced (14px)', sm: '10px', base: '14px', lg: '18px', btn: '12px', input: '12px' },
		soft: { label: 'Soft (20px)', sm: '14px', base: '20px', lg: '28px', btn: '999px', input: '14px' },
		pill: { label: 'Pill (28px)', sm: '18px', base: '28px', lg: '36px', btn: '999px', input: '999px' }
	};

	var GLASS_PRESETS = {
		senja: { tint: '255,255,255', g1: '15,118,110', g2: '245,158,11', b: ['#eef6f3', '#f8faf9', '#fdf6e8'] },
		ocean: { tint: '240,249,255', g1: '2,132,199', g2: '6,182,212', b: ['#e0f2fe', '#f8fafc', '#ecfeff'] },
		rose: { tint: '255,245,247', g1: '225,29,72', g2: '251,146,60', b: ['#ffe4e6', '#fffbfb', '#ffedd5'] },
		lavender: { tint: '248,247,255', g1: '124,58,237', g2: '99,102,241', b: ['#ede9fe', '#faf9ff', '#e0e7ff'] },
		emerald: { tint: '240,253,244', g1: '5,150,105', g2: '20,184,166', b: ['#d1fae5', '#f7fdf9', '#ccfbf1'] }
	};

	var state = {
		category: 'all',
		query: '',
		sort: 'featured',
		glassEnabled: true,
		glassPreset: 'senja',
		cart: [{ id: 'candle', qty: 1 }, { id: 'lamp', qty: 1 }]
	};

	var root = document.documentElement.style;
	var gridEl = document.getElementById('demo-product-grid');
	var countEl = document.getElementById('demo-catalog-count');
	var sortEl = document.getElementById('demo-sort');
	var searchForm = document.getElementById('demo-search-form');
	var searchInput = document.getElementById('demo-search-input');
	var cartBadge = document.getElementById('demo-cart-count');
	var backdrop = document.getElementById('demo-backdrop');
	var drawer = document.getElementById('demo-cart-drawer');
	var cartBody = document.getElementById('demo-cart-body');
	var cartTotal = document.getElementById('demo-cart-total');
	var modal = document.getElementById('demo-modal');
	var modalTitle = document.getElementById('demo-modal-title');
	var modalBody = document.getElementById('demo-modal-body');
	var toastEl = document.getElementById('demo-toast');
	var customColorInput = document.getElementById('demo-custom-primary');
	var radiusSelect = document.getElementById('demo-radius-select');
	var glassToggleBtn = document.getElementById('demo-glass-toggle');
	var toastTimer = null;

	function formatPrice(val) {
		return '$' + Number(val).toFixed(2);
	}

	function hexToRgb(hex) {
		var h = String(hex || '#0F766E').replace('#', '');
		if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
		return parseInt(h.slice(0, 2), 16) + ', ' + parseInt(h.slice(2, 4), 16) + ', ' + parseInt(h.slice(4, 6), 16);
	}

	function darkenHex(hex, factor) {
		var h = String(hex || '#0F766E').replace('#', '');
		if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
		var r = Math.max(0, Math.min(255, Math.round(parseInt(h.slice(0, 2), 16) * factor)));
		var g = Math.max(0, Math.min(255, Math.round(parseInt(h.slice(2, 4), 16) * factor)));
		var b = Math.max(0, Math.min(255, Math.round(parseInt(h.slice(4, 6), 16) * factor)));
		return '#' + [r, g, b].map(function (n) { return ('0' + n.toString(16)).slice(-2); }).join('');
	}

	function applyThemeColors(primary, accent, bg) {
		root.setProperty('--senja-primary', primary);
		root.setProperty('--senja-primary-rgb', hexToRgb(primary));
		root.setProperty('--senja-primary-dark', darkenHex(primary, 0.82));
		root.setProperty('--senja-footer-bg', darkenHex(primary, 0.52));
		if (accent) {
			root.setProperty('--senja-accent', accent);
			root.setProperty('--senja-accent-2', darkenHex(accent, 0.88));
			root.setProperty('--senja-accent-rgb', hexToRgb(accent));
		}
		if (bg) {
			root.setProperty('--senja-bg', bg);
		}
	}

	function applyGlassPreset(key) {
		state.glassPreset = key;
		if (!state.glassEnabled) {
			setGlassEnabled(true);
		}
		var preset = GLASS_PRESETS[key];
		if (!preset) return;
		root.setProperty('--senja-glass-bg', 'rgba(' + preset.tint + ',0.62)');
		root.setProperty('--senja-glass-bg-strong', 'rgba(' + preset.tint + ',0.74)');
		root.setProperty('--senja-glass-bg-soft', 'rgba(' + preset.tint + ',0.48)');
		root.setProperty('--senja-glass-border', 'rgba(255,255,255,0.7)');
		root.setProperty('--senja-glass-border-soft', 'rgba(255,255,255,0.5)');
		root.setProperty('--senja-glass-blur', 'blur(14px) saturate(150%)');
		root.setProperty('--senja-glass-shadow', '0 8px 32px rgba(' + preset.g1 + ',0.12),inset 0 1px 0 rgba(255,255,255,0.75)');
		root.setProperty('--senja-glass-shadow-lg', '0 20px 48px rgba(' + preset.g1 + ',0.16),inset 0 1px 0 rgba(255,255,255,0.8),inset 0 -1px 0 rgba(255,255,255,0.25)');
		root.setProperty('--senja-mesh-1', 'rgba(' + preset.g1 + ',0.38)');
		root.setProperty('--senja-mesh-1-soft', 'rgba(' + preset.g1 + ',0.24)');
		root.setProperty('--senja-mesh-2', 'rgba(' + preset.g2 + ',0.34)');
		root.setProperty('--senja-mesh-2-soft', 'rgba(' + preset.g2 + ',0.22)');
		root.setProperty('--senja-mesh-base-start', preset.b[0]);
		root.setProperty('--senja-mesh-base-mid', preset.b[1]);
		root.setProperty('--senja-mesh-base-end', preset.b[2]);
	}

	function setGlassEnabled(enabled) {
		state.glassEnabled = enabled;
		document.body.classList.toggle('senja-solid-surface', !enabled);
		if (glassToggleBtn) {
			glassToggleBtn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
			glassToggleBtn.classList.toggle('is-on', enabled);
			glassToggleBtn.textContent = enabled ? 'Glass: On' : 'Glass: Solid';
		}
		if (!enabled) {
			root.setProperty('--senja-glass-bg', '#ffffff');
			root.setProperty('--senja-glass-bg-strong', '#ffffff');
			root.setProperty('--senja-glass-bg-soft', '#ffffff');
			root.setProperty('--senja-glass-border', '#e5e7eb');
			root.setProperty('--senja-glass-border-soft', '#e5e7eb');
			root.setProperty('--senja-glass-blur', 'none');
			root.setProperty('--senja-glass-shadow', '0 1px 3px rgba(15,23,42,0.06),0 1px 2px rgba(15,23,42,0.04)');
			root.setProperty('--senja-glass-shadow-lg', '0 10px 30px rgba(15,23,42,0.08),0 1px 2px rgba(15,23,42,0.04)');
		} else {
			applyGlassPreset(state.glassPreset);
		}
	}

	function applyRadiusPreset(key) {
		var preset = RADIUS_PRESETS[key];
		if (!preset) return;
		root.setProperty('--senja-radius-sm', preset.sm);
		root.setProperty('--senja-radius', preset.base);
		root.setProperty('--senja-radius-lg', preset.lg);
		root.setProperty('--senja-radius-btn', preset.btn);
		root.setProperty('--senja-radius-input', preset.input);
		document.body.className = document.body.className.replace(/\bsenja-radius-[a-z]+\b/g, '').trim() + ' senja-radius-' + key;
	}

	function showToast(msg) {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.classList.add('is-visible');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { toastEl.classList.remove('is-visible'); }, 2400);
	}

	function getFilteredProducts() {
		var list = PRODUCTS.filter(function (p) {
			var matchCat = state.category === 'all' || (state.category === 'sale' ? !!p.oldPrice : p.category === state.category);
			var q = state.query.trim().toLowerCase();
			var matchQuery = !q || p.name.toLowerCase().indexOf(q) !== -1 || p.category.toLowerCase().indexOf(q) !== -1;
			return matchCat && matchQuery;
		});
		if (state.sort === 'price-asc') list.sort(function (a, b) { return a.price - b.price; });
		else if (state.sort === 'price-desc') list.sort(function (a, b) { return b.price - a.price; });
		else if (state.sort === 'popular') list.sort(function (a, b) { return b.sold - a.sold; });
		return list;
	}

	function pictureHtml(p) {
		return '<picture>' +
			'<source type="image/webp" srcset="' + ASSET_PREFIX + p.imgBase + '-480.webp 480w, ' + ASSET_PREFIX + p.imgBase + '.webp 800w" sizes="(max-width: 520px) 100vw, (max-width: 1024px) 50vw, 320px">' +
			'<img src="' + ASSET_PREFIX + p.imgBase + '.jpg" alt="' + p.name + '" width="800" height="597" loading="lazy" decoding="async">' +
		'</picture>';
	}

	function renderProducts() {
		if (!gridEl) return;
		var items = getFilteredProducts();
		if (countEl) countEl.textContent = items.length + (items.length === 1 ? ' product shown' : ' products shown');
		if (!items.length) {
			gridEl.innerHTML = '<div class="demo-empty-state"><h3>No matching products</h3><p>Try another keyword or reset to All Products.</p><button type="button" class="senja-btn" id="demo-reset-filter">Reset Filter</button></div>';
			var resetBtn = document.getElementById('demo-reset-filter');
			if (resetBtn) {
				resetBtn.addEventListener('click', function () {
					state.category = 'all';
					state.query = '';
					if (searchInput) searchInput.value = '';
					updateCategoryPills();
					renderProducts();
				});
			}
			return;
		}
		gridEl.innerHTML = items.map(function (p) {
			var badgeHtml = p.badge ? '<span class="demo-product-badge' + (p.badgeType === 'new' ? ' demo-product-badge--new' : '') + '">' + p.badge + '</span>' : '';
			var oldHtml = p.oldPrice ? '<del>' + formatPrice(p.oldPrice) + '</del>' : '';
			return '<article class="senja-product-card demo-product-card">' +
				'<div class="demo-product-media" data-qv="' + p.id + '">' + badgeHtml + pictureHtml(p) + '</div>' +
				'<span class="demo-product-cat">' + p.category + '</span>' +
				'<h3 data-qv="' + p.id + '">' + p.name + '</h3>' +
				'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.sold + ' sold</div>' +
				'<span class="price">' + formatPrice(p.price) + oldHtml + '</span>' +
				'<div class="demo-product-actions">' +
					'<button type="button" class="senja-btn" data-add="' + p.id + '">+ Add to Cart<span class="screen-reader-text"> ' + p.name + '</span></button>' +
					'<button type="button" class="senja-btn senja-btn--outline demo-qv-btn" data-qv="' + p.id + '">Specs<span class="screen-reader-text"> for ' + p.name + '</span></button>' +
				'</div>' +
			'</article>';
		}).join('');
	}

	function updateCategoryPills() {
		document.querySelectorAll('.senja-category-pills a[data-cat]').forEach(function (link) {
			if (link.getAttribute('data-cat') === state.category) link.setAttribute('aria-current', 'page');
			else link.removeAttribute('aria-current');
		});
	}

	function findProduct(id) {
		for (var i = 0; i < PRODUCTS.length; i++) if (PRODUCTS[i].id === id) return PRODUCTS[i];
		return null;
	}

	function addToCart(id) {
		var p = findProduct(id);
		if (!p) return;
		var existing = null;
		for (var i = 0; i < state.cart.length; i++) if (state.cart[i].id === id) { existing = state.cart[i]; break; }
		if (existing) existing.qty += 1;
		else state.cart.push({ id: id, qty: 1 });
		renderCart();
		showToast('Added "' + p.name + '" to cart');
	}

	function updateQty(id, delta) {
		for (var i = 0; i < state.cart.length; i++) {
			if (state.cart[i].id === id) {
				state.cart[i].qty += delta;
				if (state.cart[i].qty <= 0) state.cart.splice(i, 1);
				break;
			}
		}
		renderCart();
	}

	function renderCart() {
		var totalItems = 0, subtotal = 0;
		state.cart.forEach(function (entry) {
			var p = findProduct(entry.id);
			if (p) { totalItems += entry.qty; subtotal += p.price * entry.qty; }
		});
		if (cartBadge) cartBadge.textContent = String(totalItems);
		if (cartTotal) cartTotal.textContent = formatPrice(subtotal);
		if (!cartBody) return;
		if (!state.cart.length) {
			cartBody.innerHTML = '<p style="text-align:center;color:var(--senja-muted);padding:2rem 0;">Your cart is empty. Add an item from the catalog to preview AJAX cart updates.</p>';
			return;
		}
		cartBody.innerHTML = state.cart.map(function (entry) {
			var p = findProduct(entry.id);
			if (!p) return '';
			return '<div class="demo-cart-item">' +
				'<img src="' + ASSET_PREFIX + p.imgBase + '-480.webp" alt="' + p.name + '" width="68" height="51" loading="lazy" decoding="async">' +
				'<div class="demo-cart-info">' +
					'<h3>' + p.name + '</h3>' +
					'<p>' + formatPrice(p.price * entry.qty) + '</p>' +
					'<div class="demo-qty">' +
						'<button type="button" data-qty-minus="' + p.id + '" aria-label="Decrease quantity of ' + p.name + '">&minus;</button>' +
						'<span>' + entry.qty + '</span>' +
						'<button type="button" data-qty-plus="' + p.id + '" aria-label="Increase quantity of ' + p.name + '">+</button>' +
					'</div>' +
				'</div>' +
			'</div>';
		}).join('');
	}

	function openBackdrop() { if (backdrop) backdrop.classList.add('is-open'); }
	function closeAllOverlays() {
		if (backdrop) backdrop.classList.remove('is-open');
		if (drawer) drawer.classList.remove('is-open');
		if (modal) modal.classList.remove('is-open');
	}
	function openCart() { closeAllOverlays(); openBackdrop(); if (drawer) drawer.classList.add('is-open'); }

	function openQuickView(id) {
		var p = findProduct(id);
		if (!p || !modal) return;
		closeAllOverlays();
		openBackdrop();
		modalTitle.textContent = p.name;
		var specRows = Object.keys(p.specs || {}).map(function (k) {
			return '<tr><th>' + k + '</th><td>' + p.specs[k] + '</td></tr>';
		}).join('');
		modalBody.innerHTML = '<div class="demo-qv-grid">' +
			'<img src="' + ASSET_PREFIX + p.imgBase + '.webp" alt="' + p.name + '" width="800" height="597">' +
			'<div>' +
				'<p class="demo-product-cat">' + p.category + ' &middot; SKU ' + p.sku + ' &middot; In Stock</p>' +
				'<p style="font-size:1.35rem;font-weight:700;font-variant-numeric:tabular-nums;color:var(--senja-primary-dark);margin-bottom:0.5rem;">' + formatPrice(p.price) + (p.oldPrice ? ' <del style="color:var(--senja-muted);font-size:0.95rem;font-weight:400;">' + formatPrice(p.oldPrice) + '</del>' : '') + '</p>' +
				'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.sold + ' sold</div>' +
				'<p>' + p.desc + '</p>' +
				'<table class="demo-spec-table"><tbody>' + specRows + '</tbody></table>' +
				'<div style="display:flex;gap:0.6rem;flex-wrap:wrap;margin-top:1.1rem;"><button type="button" class="senja-btn senja-btn--amber" data-modal-add="' + p.id + '">+ Add to Cart</button></div>' +
			'</div></div>';
		modal.classList.add('is-open');
	}

	function openArticle(key) {
		var art = ARTICLES[key];
		if (!art || !modal) return;
		closeAllOverlays();
		openBackdrop();
		modalTitle.textContent = art.title;
		modalBody.innerHTML = '<p class="entry-meta">' + art.meta + '</p>' + art.body;
		modal.classList.add('is-open');
	}

	document.addEventListener('click', function (e) {
		var addBtn = e.target.closest('[data-add]');
		if (addBtn) { addToCart(addBtn.getAttribute('data-add')); return; }
		var modalAdd = e.target.closest('[data-modal-add]');
		if (modalAdd) { addToCart(modalAdd.getAttribute('data-modal-add')); closeAllOverlays(); openCart(); return; }
		var qvBtn = e.target.closest('[data-qv]');
		if (qvBtn) { openQuickView(qvBtn.getAttribute('data-qv')); return; }
		var minusBtn = e.target.closest('[data-qty-minus]');
		if (minusBtn) { updateQty(minusBtn.getAttribute('data-qty-minus'), -1); return; }
		var plusBtn = e.target.closest('[data-qty-plus]');
		if (plusBtn) { updateQty(plusBtn.getAttribute('data-qty-plus'), 1); return; }
		var artBtn = e.target.closest('[data-article]');
		if (artBtn) { e.preventDefault(); openArticle(artBtn.getAttribute('data-article')); return; }
		var catLink = e.target.closest('[data-cat]');
		if (catLink) {
			e.preventDefault();
			state.category = catLink.getAttribute('data-cat');
			updateCategoryPills();
			renderProducts();
			var target = document.getElementById('senja-featured-products');
			if (target && !catLink.closest('.senja-category-pills')) target.scrollIntoView({ behavior: 'smooth' });
			return;
		}
		var swatch = e.target.closest('.demo-swatch');
		if (swatch) {
			var prim = swatch.getAttribute('data-primary');
			var acc = swatch.getAttribute('data-accent');
			var bg = swatch.getAttribute('data-bg');
			applyThemeColors(prim, acc, bg);
			if (customColorInput) customColorInput.value = prim;
			document.querySelectorAll('.demo-swatch').forEach(function (s) { s.classList.remove('is-active'); });
			swatch.classList.add('is-active');
			showToast('Palette switched to ' + swatch.getAttribute('aria-label'));
			return;
		}
		var glassSwatch = e.target.closest('.demo-glass-swatch');
		if (glassSwatch) {
			var presetKey = glassSwatch.getAttribute('data-glass');
			applyGlassPreset(presetKey);
			document.querySelectorAll('.demo-glass-swatch').forEach(function (s) { s.classList.remove('is-active'); });
			glassSwatch.classList.add('is-active');
			showToast(glassSwatch.getAttribute('aria-label') + ' active');
			return;
		}
		var navAnchor = e.target.closest('#primary-menu a');
		if (navAnchor) {
			var mainNav = document.getElementById('site-navigation');
			var menuBtn = document.querySelector('.senja-menu-toggle');
			if (mainNav && mainNav.classList.contains('toggled')) {
				mainNav.classList.remove('toggled');
				if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
			}
		}
	});

	if (customColorInput) {
		customColorInput.addEventListener('input', function () {
			applyThemeColors(customColorInput.value, null, null);
			document.querySelectorAll('.demo-swatch').forEach(function (s) { s.classList.remove('is-active'); });
		});
	}

	if (radiusSelect) {
		radiusSelect.addEventListener('change', function () {
			var key = radiusSelect.value;
			applyRadiusPreset(key);
			if (RADIUS_PRESETS[key]) showToast('Corner radius set to ' + RADIUS_PRESETS[key].label);
		});
	}

	if (glassToggleBtn) {
		glassToggleBtn.addEventListener('click', function () {
			setGlassEnabled(!state.glassEnabled);
			showToast(state.glassEnabled ? 'Liquid Glass enabled' : 'Solid Editorial mode active (Peak CWV)');
		});
	}

	if (searchForm && searchInput) {
		searchForm.addEventListener('submit', function (e) {
			e.preventDefault();
			state.query = searchInput.value;
			renderProducts();
			var searchWrap = document.getElementById('senja-header-search');
			var searchBtn = document.querySelector('.senja-search-toggle');
			if (searchWrap && searchWrap.classList.contains('is-open')) {
				searchWrap.classList.remove('is-open');
				if (searchBtn) searchBtn.setAttribute('aria-expanded', 'false');
			}
			var target = document.getElementById('senja-featured-products');
			if (target) target.scrollIntoView({ behavior: 'smooth' });
		});
		searchInput.addEventListener('input', function () { state.query = searchInput.value; renderProducts(); }, { passive: true });
	}
	if (sortEl) sortEl.addEventListener('change', function () { state.sort = sortEl.value; renderProducts(); }, { passive: true });

	var openCartBtn = document.getElementById('demo-open-cart');
	if (openCartBtn) openCartBtn.addEventListener('click', openCart);

	var openAccountBtn = document.getElementById('demo-open-account');
	if (openAccountBtn) {
		openAccountBtn.addEventListener('click', function () {
			closeAllOverlays(); openBackdrop();
			modalTitle.textContent = 'Account & WordPress Admin';
			modalBody.innerHTML = '<p>You are viewing the live static preview of <strong>Senja Store v1.3.0</strong> built with the theme\'s actual stylesheet and scripts.</p><p>Want to test <strong>WP Admin, the Customizer Color Picker, Rounded Corner Picker, Liquid Glass toggle, SEO block patterns, and full WooCommerce</strong> right in your browser?</p><div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1rem;"><a class="senja-btn senja-btn--amber" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint-woo.json" target="_blank" rel="noopener">Open WordPress + WooCommerce Live</a><a class="senja-btn senja-btn--outline" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint.json" target="_blank" rel="noopener">Open WordPress Playground (Fast)</a></div>';
			modal.classList.add('is-open');
		});
	}

	document.querySelectorAll('[data-close-overlay]').forEach(function (btn) { btn.addEventListener('click', closeAllOverlays); });
	if (backdrop) backdrop.addEventListener('click', closeAllOverlays);
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAllOverlays(); }, { passive: true });

	var checkoutBtn = document.getElementById('demo-checkout-btn');
	if (checkoutBtn) {
		checkoutBtn.addEventListener('click', function () {
			if (!state.cart.length) { showToast('Add a product to the cart first.'); return; }
			state.cart = []; renderCart(); closeAllOverlays();
			showToast('Demo checkout complete! (Theme preview mode)');
		});
	}

	var newsletterForm = document.getElementById('demo-newsletter-form');
	if (newsletterForm) {
		newsletterForm.addEventListener('submit', function (e) {
			e.preventDefault(); newsletterForm.reset();
			showToast('Thanks! Email added to the Senja Store demo list.');
		});
	}

	var endAt = Date.now() + ((4 * 24 * 3600 + 8 * 3600 + 44 * 60 + 44) * 1000);
	function tickTimer() {
		var diff = Math.max(0, Math.floor((endAt - Date.now()) / 1000));
		var ids = { 't-days': Math.floor(diff / 86400), 't-hours': Math.floor((diff % 86400) / 3600), 't-mins': Math.floor((diff % 3600) / 60), 't-secs': diff % 60 };
		Object.keys(ids).forEach(function (k) {
			var el = document.getElementById(k);
			if (el) el.textContent = String(ids[k]).padStart(2, '0');
		});
	}
	tickTimer();
	setInterval(tickTimer, 1000);

	if (typeof navigator !== 'undefined' && navigator.modelContext && typeof navigator.modelContext.registerTool === 'function') {
		try {
			navigator.modelContext.registerTool({
				name: 'get_store_catalog',
				description: 'Return the structured list of Senja Store English demo products with USD prices, specs, categories, ratings, and SKUs.',
				inputSchema: { type: 'object', properties: { category: { type: 'string', description: 'Optional category filter' } }, additionalProperties: false },
				execute: function (args) {
					var cat = args && args.category ? String(args.category).toLowerCase() : '';
					var out = PRODUCTS.filter(function (p) { return !cat || p.category.toLowerCase() === cat; });
					return JSON.stringify(out);
				}
			});
		} catch (e) {}
	}

	renderProducts();
	renderCart();
})();
