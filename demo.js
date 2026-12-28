(function () {
	'use strict';

	var ASSET_PREFIX = (document.documentElement && document.documentElement.getAttribute('data-asset-prefix')) || '';

	var PRODUCTS = [
		{
			id: 'candle', sku: 'SNJ-001', name: 'Lilin Aromaterapi Amber & Sandalwood', category: 'Home & Living',
			price: 295000, oldPrice: 435000, badge: 'DISKON 32%', badgeType: 'sale', rating: '4.9', sold: 431, imgBase: 'demo-images/candle',
			desc: 'Lilin kedelai alami dalam gelas amber tebal dengan tutup kayu solid. Aroma hangat sandalwood, vanila lembut, dan cedar untuk suasana sore yang tenang.',
			specs: { Dimensi: '8,5 cm × 9,5 cm', Material: '100% soy wax, gelas amber, tutup kayu jati', Berat: '240 g (durasi bakar ±45 jam)', Perawatan: 'Potong sumbu 5 mm sebelum dinyalakan' }
		},
		{
			id: 'lamp', sku: 'SNJ-002', name: 'Lampu Meja Rotan Anyaman Tangan', category: 'Home & Living',
			price: 849000, oldPrice: 1160000, badge: 'DISKON 27%', badgeType: 'sale', rating: '4.9', sold: 312, imgBase: 'demo-images/lamp',
			desc: 'Lampu meja dari rotan alami anyaman pengrajin lokal yang memancarkan cahaya hangat ke seluruh ruangan.',
			specs: { Dimensi: '24 cm × 36 cm', Material: 'Rotan alami lestari, dudukan besi matte', Berat: '1,1 kg (kabel 1,8 m, soket E27)', Perawatan: 'Bersihkan debu dengan kuas kering halus' }
		},
		{
			id: 'headphones', sku: 'SNJ-003', name: 'Headphone Nirkabel Peredam Bising', category: 'Elektronik',
			price: 1990000, oldPrice: 2760000, badge: 'DISKON 28%', badgeType: 'sale', rating: '4.9', sold: 528, imgBase: 'demo-images/headphones',
			desc: 'Headphone over-ear dengan Active Noise Cancellation, bantalan telinga empuk berlapis kain hangat, dan daya tahan baterai hingga 40 jam.',
			specs: { Dimensi: '19 cm × 16 cm × 8 cm', Material: 'Aluminium anodized, kain tenun akustik', Berat: '265 g (USB-C fast charge)', Perawatan: 'Simpan di hard case setelah pemakaian' }
		},
		{
			id: 'serum', sku: 'SNJ-004', name: 'Botanical Glow Facial Serum', category: 'Kecantikan',
			price: 525000, oldPrice: 690000, badge: 'DISKON 24%', badgeType: 'sale', rating: '4.8', sold: 366, imgBase: 'demo-images/serum',
			desc: 'Serum wajah ringan berbahan squalane nabati dan ekstrak kamomil dalam botol kaca buram untuk kulit lembap bercahaya.',
			specs: { Dimensi: 'Isi bersih 30 ml', Material: 'Squalane nabati, ekstrak kamomil, niacinamide 4%', Berat: '95 g (botol pipet kaca buram)', Perawatan: 'Simpan di tempat sejuk jauh dari matahari' }
		},
		{
			id: 'vase', sku: 'SNJ-005', name: 'Vas Keramik Matte Sculptural', category: 'Dekorasi',
			price: 590000, oldPrice: null, badge: 'BARU', badgeType: 'new', rating: '4.7', sold: 240, imgBase: 'demo-images/vase',
			desc: 'Vas keramik bertekstur organik dengan finishing off-white matte. Cocok untuk bunga kering atau sebagai aksen meja ruang tamu.',
			specs: { Dimensi: '16 cm × 24 cm', Material: 'Keramik stoneware bakar suhu tinggi', Berat: '920 g', Perawatan: 'Bilas air hangat dengan sabun lembut' }
		},
		{
			id: 'tote', sku: 'SNJ-006', name: 'Tote Bag Kulit Espresso Full-Grain', category: 'Fashion',
			price: 1490000, oldPrice: null, badge: 'FAVORIT', badgeType: 'new', rating: '4.8', sold: 186, imgBase: 'demo-images/tote',
			desc: 'Tas kerja berbahan kulit full-grain warna cokelat espresso dengan kompartemen laptop 14 inci dan hardware kuningan matte.',
			specs: { Dimensi: '38 cm × 29 cm × 12 cm', Material: 'Kulit sapi full-grain, furing twill katun', Berat: '780 g (muat laptop hingga 14 inci)', Perawatan: 'Lap kain kering & beri kondisioner tiap 3 bulan' }
		},
		{
			id: 'shirt', sku: 'SNJ-007', name: 'Kemeja Linen Organik Lengan Panjang', category: 'Fashion',
			price: 890000, oldPrice: null, badge: null, badgeType: null, rating: '4.7', sold: 158, imgBase: 'demo-images/shirt',
			desc: 'Kemeja linen 100% breathable dengan potongan relaxed fit, nyaman dipakai seharian dari cuaca tropis hingga sore hari.',
			specs: { Dimensi: 'Ukuran S, M, L, XL (relaxed fit)', Material: '100% linen organik 185 gsm, kancing kerang', Berat: '310 g', Perawatan: 'Cuci air dingin, jemur teduh tanpa pengering' }
		},
		{
			id: 'dinnerware', sku: 'SNJ-008', name: 'Set Peralatan Makan Keramik Stoneware', category: 'Dapur',
			price: 1350000, oldPrice: null, badge: 'BARU', badgeType: 'new', rating: '4.9', sold: 97, imgBase: 'demo-images/dinnerware',
			desc: 'Set piring dan mangkuk stoneware berbintik alami dengan glasir matte hangat. Aman untuk dishwasher dan microwave.',
			specs: { Dimensi: '12 pcs (4 piring besar, 4 piring salad, 4 mangkuk)', Material: 'Keramik stoneware bebas timbal', Berat: '4,8 kg / set', Perawatan: 'Aman untuk dishwasher dan microwave' }
		}
	];

	var ARTICLES = {
		'calm-space': {
			title: 'Menata Ruang Sore yang Tenang dengan Cahaya Hangat',
			meta: '28 Nov 2026 • oleh Tim Editorial Senja',
			body: '<p>Cahaya menjelang senja memberi ketenangan alami yang sulit digantikan lampu putih terang. Memadukan lampu meja rotan berbohlam 2700K, lilin gelas amber, dan tekstur kain linen membantu ruangan terasa lebih hangat sekaligus rapi.</p><p>Mulailah dari satu sudut utama — meja kopi atau nakas samping tempat tidur — lalu pilih tiga material alami: batu travertine, kayu solid, dan keramik matte.</p>'
		},
		'rattan-craft': {
			title: 'Di Balik Anyaman Lampu Rotan Pengrajin Lokal',
			meta: '21 Nov 2026 • oleh Komara',
			body: '<p>Setiap kap lampu rotan di koleksi Senja Store dianyam satu per satu menggunakan rotan lestari yang dikeringkan secara alami. Pola kisi-kisinya dirancang khusus agar memproyeksikan bayangan geometris lembut ke dinding saat lampu dinyalakan.</p><p>Dengan dukungan WooCommerce penuh di tema Senja Store, Anda bisa menampilkan cerita di balik setiap produk sekaligus mempermudah pelanggan berbelanja langsung dari artikel.</p>'
		},
		'leather-care': {
			title: 'Cara Merawat Tas Kulit Full-Grain Agar Makin Berkarakter',
			meta: '14 Nov 2026 • oleh Tim Editorial Senja',
			body: '<p>Kulit full-grain justru terlihat makin indah seiring pemakaian karena membentuk patina alami. Cukup lap debu dengan kain katun kering setelah dipakai, hindari paparan panas langsung terlalu lama, dan oleskan kondisioner kulit ringan setiap 3–4 bulan.</p><p>Simpan tas dalam dust bag katun bernapas dengan isian kertas bebas asam agar bentuknya tetap tegak sempurna.</p>'
		}
	};

	var RADIUS_PRESETS = {
		sharp: { label: 'Tajam (0px)', sm: '0px', base: '0px', lg: '0px', btn: '0px', input: '0px' },
		subtle: { label: 'Halus (8px)', sm: '6px', base: '8px', lg: '12px', btn: '8px', input: '8px' },
		balanced: { label: 'Seimbang (14px)', sm: '10px', base: '14px', lg: '18px', btn: '12px', input: '12px' },
		soft: { label: 'Lembut (20px)', sm: '14px', base: '20px', lg: '28px', btn: '999px', input: '14px' },
		pill: { label: 'Pil (28px)', sm: '18px', base: '28px', lg: '36px', btn: '999px', input: '999px' }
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
		glassPreset: 'ocean',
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
		return 'Rp' + Math.round(Number(val)).toLocaleString('id-ID');
	}

	function hexToRgb(hex) {
		var h = String(hex || '#0B79DF').replace('#', '');
		if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
		return parseInt(h.slice(0, 2), 16) + ', ' + parseInt(h.slice(2, 4), 16) + ', ' + parseInt(h.slice(4, 6), 16);
	}

	function darkenHex(hex, factor) {
		var h = String(hex || '#0B79DF').replace('#', '');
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
			glassToggleBtn.textContent = enabled ? 'Glass: Aktif' : 'Glass: Solid';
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
		if (countEl) countEl.textContent = items.length + ' produk ditampilkan';
		if (!items.length) {
			gridEl.innerHTML = '<div class="demo-empty-state"><h3>Produk tidak ditemukan</h3><p>Coba kata kunci lain atau pilih kategori Semua Produk.</p><button type="button" class="senja-btn" id="demo-reset-filter">Reset Filter</button></div>';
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
				'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.sold + ' terjual</div>' +
				'<span class="price">' + formatPrice(p.price) + oldHtml + '</span>' +
				'<div class="demo-product-actions">' +
					'<button type="button" class="senja-btn" data-add="' + p.id + '">+ Keranjang<span class="screen-reader-text"> ' + p.name + '</span></button>' +
					'<button type="button" class="senja-btn senja-btn--outline demo-qv-btn" data-qv="' + p.id + '">Detail<span class="screen-reader-text"> ' + p.name + '</span></button>' +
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
		showToast('"' + p.name + '" ditambahkan ke keranjang');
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
			cartBody.innerHTML = '<p style="text-align:center;color:var(--senja-muted);padding:2rem 0;">Keranjang masih kosong. Tambahkan produk dari katalog untuk mencoba simulasi keranjang AJAX.</p>';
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
						'<button type="button" data-qty-minus="' + p.id + '" aria-label="Kurangi jumlah ' + p.name + '">&minus;</button>' +
						'<span>' + entry.qty + '</span>' +
						'<button type="button" data-qty-plus="' + p.id + '" aria-label="Tambah jumlah ' + p.name + '">+</button>' +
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
				'<p class="demo-product-cat">' + p.category + ' &middot; SKU ' + p.sku + ' &middot; Tersedia</p>' +
				'<p style="font-size:1.35rem;font-weight:700;font-variant-numeric:tabular-nums;color:var(--senja-primary-dark);margin-bottom:0.5rem;">' + formatPrice(p.price) + (p.oldPrice ? ' <del style="color:var(--senja-muted);font-size:0.95rem;font-weight:400;">' + formatPrice(p.oldPrice) + '</del>' : '') + '</p>' +
				'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.sold + ' terjual</div>' +
				'<p>' + p.desc + '</p>' +
				'<table class="demo-spec-table"><tbody>' + specRows + '</tbody></table>' +
				'<div style="display:flex;gap:0.6rem;flex-wrap:wrap;margin-top:1.1rem;"><button type="button" class="senja-btn senja-btn--amber" data-modal-add="' + p.id + '">+ Tambah ke Keranjang</button></div>' +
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
			showToast('Palet warna diubah ke ' + swatch.getAttribute('aria-label'));
			return;
		}
		var glassSwatch = e.target.closest('.demo-glass-swatch');
		if (glassSwatch) {
			var presetKey = glassSwatch.getAttribute('data-glass');
			applyGlassPreset(presetKey);
			document.querySelectorAll('.demo-glass-swatch').forEach(function (s) { s.classList.remove('is-active'); });
			glassSwatch.classList.add('is-active');
			showToast('Mode ' + glassSwatch.getAttribute('aria-label') + ' aktif');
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
			if (RADIUS_PRESETS[key]) showToast('Sudut tema diubah ke ' + RADIUS_PRESETS[key].label);
		});
	}

	if (glassToggleBtn) {
		glassToggleBtn.addEventListener('click', function () {
			setGlassEnabled(!state.glassEnabled);
			showToast(state.glassEnabled ? 'Liquid Glass diaktifkan' : 'Mode Solid Editorial aktif (CWV maksimal)');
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
			modalTitle.textContent = 'Akun & WordPress Admin';
			modalBody.innerHTML = '<p>Halaman ini adalah pratinjau cepat tema <strong>Senja Store v1.3.2</strong> menggunakan stylesheet &amp; skrip asli tema.</p><p>Ingin mencoba <strong>WP Admin, Customizer Color Picker, Rounded Corner Picker, toggle Liquid Glass, pola blok SEO produk, dan WooCommerce sungguhan</strong> langsung di browser?</p><div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1rem;"><a class="senja-btn senja-btn--amber" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint-woo.json" target="_blank" rel="noopener">Buka WordPress + WooCommerce Live</a><a class="senja-btn senja-btn--outline" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint.json" target="_blank" rel="noopener">Buka WordPress Playground (Cepat)</a></div>';
			modal.classList.add('is-open');
		});
	}

	document.querySelectorAll('[data-close-overlay]').forEach(function (btn) { btn.addEventListener('click', closeAllOverlays); });
	if (backdrop) backdrop.addEventListener('click', closeAllOverlays);
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAllOverlays(); }, { passive: true });

	var checkoutBtn = document.getElementById('demo-checkout-btn');
	if (checkoutBtn) {
		checkoutBtn.addEventListener('click', function () {
			if (!state.cart.length) { showToast('Tambahkan produk terlebih dahulu.'); return; }
			state.cart = []; renderCart(); closeAllOverlays();
			showToast('Checkout demo berhasil! (Ini adalah halaman pratinjau tema)');
		});
	}

	var newsletterForm = document.getElementById('demo-newsletter-form');
	if (newsletterForm) {
		newsletterForm.addEventListener('submit', function (e) {
			e.preventDefault(); newsletterForm.reset();
			showToast('Terima kasih! Email terdaftar di demo newsletter Senja Store.');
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
				description: 'Return the structured list of Senja Store demo products with IDR prices, specs, categories, ratings, and SKUs.',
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
