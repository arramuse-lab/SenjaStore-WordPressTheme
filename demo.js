(function () {
	'use strict';

	var PRODUCTS = [
		{
			id: 'candle',
			name: 'Lilin Aromaterapi Amber & Sandalwood',
			category: 'Home & Living',
			price: 19,
			oldPrice: 28,
			badge: 'SALE -32%',
			badgeType: 'sale',
			rating: '4.9',
			sold: 431,
			img: 'demo-images/candle.jpg',
			desc: 'Lilin kedelai alami dalam gelas amber tebal dengan tutup kayu solid. Aroma hangat sandalwood, vanilla lembut, dan cedar untuk suasana senja di rumah.'
		},
		{
			id: 'lamp',
			name: 'Lampu Meja Rotan Anyaman Tangan',
			category: 'Home & Living',
			price: 54,
			oldPrice: 74,
			badge: 'SALE -27%',
			badgeType: 'sale',
			rating: '4.9',
			sold: 312,
			img: 'demo-images/lamp.jpg',
			desc: 'Lampu meja dari rotan alami anyaman pengrajin lokal yang memancarkan cahaya amber hangat ke seluruh ruangan.'
		},
		{
			id: 'headphones',
			name: 'Headphone Nirkabel Peredam Bising',
			category: 'Elektronik',
			price: 129,
			oldPrice: 179,
			badge: 'SALE -28%',
			badgeType: 'sale',
			rating: '4.9',
			sold: 528,
			img: 'demo-images/headphones.jpg',
			desc: 'Headphone over-ear dengan Active Noise Cancellation, bantalan telinga empuk berlapis kain hangat, dan daya tahan baterai hingga 40 jam.'
		},
		{
			id: 'serum',
			name: 'Botanical Glow Facial Serum',
			category: 'Kecantikan',
			price: 34,
			oldPrice: 45,
			badge: 'SALE -24%',
			badgeType: 'sale',
			rating: '4.8',
			sold: 366,
			img: 'demo-images/serum.jpg',
			desc: 'Serum wajah ringan berbahan squalane nabati dan ekstrak kamomil dalam botol kaca buram untuk kulit lembap bercahaya.'
		},
		{
			id: 'vase',
			name: 'Vas Keramik Matte Sculptural',
			category: 'Dekorasi',
			price: 38,
			oldPrice: null,
			badge: 'BARU',
			badgeType: 'new',
			rating: '4.7',
			sold: 240,
			img: 'demo-images/vase.jpg',
			desc: 'Vas keramik bertekstur organik dengan finishing off-white matte. Cocok untuk bunga kering pampas atau sebagai aksen meja travertine.'
		},
		{
			id: 'tote',
			name: 'Tote Bag Kulit Espresso Full-Grain',
			category: 'Fashion',
			price: 96,
			oldPrice: null,
			badge: 'FAVORIT',
			badgeType: 'new',
			rating: '4.8',
			sold: 186,
			img: 'demo-images/tote.jpg',
			desc: 'Tas kerja berbahan kulit full-grain warna cokelat espresso dengan kompartemen laptop 14 inci dan hardware kuningan matte.'
		},
		{
			id: 'shirt',
			name: 'Kemeja Linen Organik Lengan Panjang',
			category: 'Fashion',
			price: 58,
			oldPrice: null,
			badge: null,
			badgeType: null,
			rating: '4.7',
			sold: 158,
			img: 'demo-images/shirt.jpg',
			desc: 'Kemeja linen 100% breathable dengan potongan relaxed fit, nyaman dipakai seharian dari cuaca tropis hingga sore hari.'
		},
		{
			id: 'dinnerware',
			name: 'Set Peralatan Makan Keramik Stoneware',
			category: 'Dapur',
			price: 89,
			oldPrice: null,
			badge: 'BARU',
			badgeType: 'new',
			rating: '4.9',
			sold: 97,
			img: 'demo-images/dinnerware.jpg',
			desc: 'Set piring dan mangkuk stoneware berbintik alami dengan glasir matte hangat. Aman untuk dishwasher dan microwave.'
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

	var state = {
		category: 'all',
		query: '',
		sort: 'featured',
		cart: [
			{ id: 'candle', qty: 1 },
			{ id: 'lamp', qty: 1 }
		]
	};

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
	var toastTimer = null;

	function formatPrice(val) {
		return '$' + Number(val).toFixed(2);
	}

	function showToast(msg) {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.classList.add('is-visible');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () {
			toastEl.classList.remove('is-visible');
		}, 2400);
	}

	function getFilteredProducts() {
		var list = PRODUCTS.filter(function (p) {
			var matchCat = state.category === 'all' || (state.category === 'sale' ? !!p.oldPrice : p.category === state.category);
			var q = state.query.trim().toLowerCase();
			var matchQuery = !q || p.name.toLowerCase().indexOf(q) !== -1 || p.category.toLowerCase().indexOf(q) !== -1;
			return matchCat && matchQuery;
		});
		if (state.sort === 'price-asc') {
			list.sort(function (a, b) { return a.price - b.price; });
		} else if (state.sort === 'price-desc') {
			list.sort(function (a, b) { return b.price - a.price; });
		} else if (state.sort === 'popular') {
			list.sort(function (a, b) { return b.sold - a.sold; });
		}
		return list;
	}

	function renderProducts() {
		if (!gridEl) return;
		var items = getFilteredProducts();
		if (countEl) {
			countEl.textContent = items.length + ' produk ditampilkan';
		}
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
			var badgeHtml = p.badge
				? '<span class="demo-product-badge' + (p.badgeType === 'new' ? ' demo-product-badge--new' : '') + '">' + p.badge + '</span>'
				: '';
			var oldHtml = p.oldPrice ? '<del>' + formatPrice(p.oldPrice) + '</del>' : '';
			return (
				'<article class="senja-product-card demo-product-card">' +
					'<div class="demo-product-media" data-qv="' + p.id + '">' +
						badgeHtml +
						'<img src="' + p.img + '" alt="' + p.name + '" width="800" height="600" loading="lazy">' +
					'</div>' +
					'<span class="demo-product-cat">' + p.category + '</span>' +
					'<h3 data-qv="' + p.id + '">' + p.name + '</h3>' +
					'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.sold + ' terjual</div>' +
					'<span class="price">' + formatPrice(p.price) + oldHtml + '</span>' +
					'<div class="demo-product-actions">' +
						'<button type="button" class="senja-btn" data-add="' + p.id + '">+ Keranjang</button>' +
						'<button type="button" class="senja-btn senja-btn--outline demo-qv-btn" data-qv="' + p.id + '" aria-label="Detail ' + p.name + '">Detail</button>' +
					'</div>' +
				'</article>'
			);
		}).join('');
	}

	function updateCategoryPills() {
		document.querySelectorAll('.senja-category-pills a[data-cat]').forEach(function (link) {
			if (link.getAttribute('data-cat') === state.category) {
				link.setAttribute('aria-current', 'true');
			} else {
				link.removeAttribute('aria-current');
			}
		});
	}

	function findProduct(id) {
		for (var i = 0; i < PRODUCTS.length; i++) {
			if (PRODUCTS[i].id === id) return PRODUCTS[i];
		}
		return null;
	}

	function addToCart(id) {
		var p = findProduct(id);
		if (!p) return;
		var existing = null;
		for (var i = 0; i < state.cart.length; i++) {
			if (state.cart[i].id === id) {
				existing = state.cart[i];
				break;
			}
		}
		if (existing) {
			existing.qty += 1;
		} else {
			state.cart.push({ id: id, qty: 1 });
		}
		renderCart();
		showToast('"' + p.name + '" ditambahkan ke keranjang');
	}

	function updateQty(id, delta) {
		for (var i = 0; i < state.cart.length; i++) {
			if (state.cart[i].id === id) {
				state.cart[i].qty += delta;
				if (state.cart[i].qty <= 0) {
					state.cart.splice(i, 1);
				}
				break;
			}
		}
		renderCart();
	}

	function renderCart() {
		var totalItems = 0;
		var subtotal = 0;
		state.cart.forEach(function (entry) {
			var p = findProduct(entry.id);
			if (p) {
				totalItems += entry.qty;
				subtotal += p.price * entry.qty;
			}
		});
		if (cartBadge) cartBadge.textContent = String(totalItems);
		if (cartTotal) cartTotal.textContent = formatPrice(subtotal);
		if (!cartBody) return;
		if (!state.cart.length) {
			cartBody.innerHTML = '<p style="text-align:center;color:var(--senja-muted);padding:2rem 0;">Keranjang masih kosong. Tambahkan produk dari katalog untuk mencoba simulasi AJAX cart.</p>';
			return;
		}
		cartBody.innerHTML = state.cart.map(function (entry) {
			var p = findProduct(entry.id);
			if (!p) return '';
			return (
				'<div class="demo-cart-item">' +
					'<img src="' + p.img + '" alt="' + p.name + '">' +
					'<div class="demo-cart-info">' +
						'<h4>' + p.name + '</h4>' +
						'<p>' + formatPrice(p.price * entry.qty) + '</p>' +
						'<div class="demo-qty">' +
							'<button type="button" data-qty-minus="' + p.id + '" aria-label="Kurangi">&minus;</button>' +
							'<span>' + entry.qty + '</span>' +
							'<button type="button" data-qty-plus="' + p.id + '" aria-label="Tambah">+</button>' +
						'</div>' +
					'</div>' +
				'</div>'
			);
		}).join('');
	}

	function openBackdrop() {
		if (backdrop) backdrop.classList.add('is-open');
	}

	function closeAllOverlays() {
		if (backdrop) backdrop.classList.remove('is-open');
		if (drawer) drawer.classList.remove('is-open');
		if (modal) modal.classList.remove('is-open');
	}

	function openCart() {
		closeAllOverlays();
		openBackdrop();
		if (drawer) drawer.classList.add('is-open');
	}

	function openQuickView(id) {
		var p = findProduct(id);
		if (!p || !modal) return;
		closeAllOverlays();
		openBackdrop();
		modalTitle.textContent = p.name;
		modalBody.innerHTML =
			'<div class="demo-qv-grid">' +
				'<img src="' + p.img + '" alt="' + p.name + '">' +
				'<div>' +
					'<p class="demo-product-cat">' + p.category + '</p>' +
					'<p style="font-size:1.35rem;font-weight:700;color:var(--senja-primary-dark);margin-bottom:0.6rem;">' + formatPrice(p.price) + (p.oldPrice ? ' <del style="color:var(--senja-muted);font-size:0.95rem;font-weight:400;">' + formatPrice(p.oldPrice) + '</del>' : '') + '</p>' +
					'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.sold + ' terjual</div>' +
					'<p>' + p.desc + '</p>' +
					'<div style="display:flex;gap:0.6rem;flex-wrap:wrap;margin-top:1rem;">' +
						'<button type="button" class="senja-btn senja-btn--amber" data-modal-add="' + p.id + '">+ Tambah ke Keranjang</button>' +
					'</div>' +
				'</div>' +
			'</div>';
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

	// Event delegation for products, cart, modals
	document.addEventListener('click', function (e) {
		var addBtn = e.target.closest('[data-add]');
		if (addBtn) {
			addToCart(addBtn.getAttribute('data-add'));
			return;
		}
		var modalAdd = e.target.closest('[data-modal-add]');
		if (modalAdd) {
			addToCart(modalAdd.getAttribute('data-modal-add'));
			closeAllOverlays();
			openCart();
			return;
		}
		var qvBtn = e.target.closest('[data-qv]');
		if (qvBtn) {
			openQuickView(qvBtn.getAttribute('data-qv'));
			return;
		}
		var minusBtn = e.target.closest('[data-qty-minus]');
		if (minusBtn) {
			updateQty(minusBtn.getAttribute('data-qty-minus'), -1);
			return;
		}
		var plusBtn = e.target.closest('[data-qty-plus]');
		if (plusBtn) {
			updateQty(plusBtn.getAttribute('data-qty-plus'), 1);
			return;
		}
		var artBtn = e.target.closest('[data-article]');
		if (artBtn) {
			e.preventDefault();
			openArticle(artBtn.getAttribute('data-article'));
			return;
		}
		var catLink = e.target.closest('[data-cat]');
		if (catLink) {
			e.preventDefault();
			state.category = catLink.getAttribute('data-cat');
			updateCategoryPills();
			renderProducts();
			var target = document.getElementById('senja-featured-products');
			if (target && !catLink.closest('.senja-category-pills')) {
				target.scrollIntoView({ behavior: 'smooth' });
			}
			return;
		}
		var swatch = e.target.closest('.demo-swatch');
		if (swatch) {
			var primary = swatch.getAttribute('data-primary');
			var dark = swatch.getAttribute('data-dark');
			document.documentElement.style.setProperty('--senja-primary', primary);
			document.documentElement.style.setProperty('--senja-primary-dark', dark);
			document.querySelectorAll('.demo-swatch').forEach(function (s) { s.classList.remove('is-active'); });
			swatch.classList.add('is-active');
			showToast('Warna tema diubah ke ' + swatch.getAttribute('title'));
		}
	});

	if (searchForm && searchInput) {
		searchForm.addEventListener('submit', function (e) {
			e.preventDefault();
			state.query = searchInput.value;
			renderProducts();
			var target = document.getElementById('senja-featured-products');
			if (target) target.scrollIntoView({ behavior: 'smooth' });
		});
		searchInput.addEventListener('input', function () {
			state.query = searchInput.value;
			renderProducts();
		});
	}

	if (sortEl) {
		sortEl.addEventListener('change', function () {
			state.sort = sortEl.value;
			renderProducts();
		});
	}

	var openCartBtn = document.getElementById('demo-open-cart');
	if (openCartBtn) openCartBtn.addEventListener('click', openCart);

	var openAccountBtn = document.getElementById('demo-open-account');
	if (openAccountBtn) {
		openAccountBtn.addEventListener('click', function () {
			closeAllOverlays();
			openBackdrop();
			modalTitle.textContent = 'Akun & WordPress Admin';
			modalBody.innerHTML =
				'<p>Halaman ini adalah pratinjau cepat tema <strong>Senja Store v1.0.1</strong> menggunakan stylesheet &amp; skrip asli tema.</p>' +
				'<p>Ingin mencoba <strong>WP Admin, Customizer, dan halaman WooCommerce sungguhan</strong> (Shop, Product, Cart, My Account) langsung di browser?</p>' +
				'<div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1rem;">' +
					'<a class="senja-btn senja-btn--amber" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint-woo.json" target="_blank" rel="noopener">Buka WordPress + WooCommerce Live</a>' +
					'<a class="senja-btn senja-btn--outline" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint.json" target="_blank" rel="noopener">Buka WordPress Playground (Cepat)</a>' +
				'</div>';
			modal.classList.add('is-open');
		});
	}

	document.querySelectorAll('[data-close-overlay]').forEach(function (btn) {
		btn.addEventListener('click', closeAllOverlays);
	});
	if (backdrop) backdrop.addEventListener('click', closeAllOverlays);
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') closeAllOverlays();
	});

	var checkoutBtn = document.getElementById('demo-checkout-btn');
	if (checkoutBtn) {
		checkoutBtn.addEventListener('click', function () {
			if (!state.cart.length) {
				showToast('Tambahkan produk terlebih dahulu.');
				return;
			}
			state.cart = [];
			renderCart();
			closeAllOverlays();
			showToast('Checkout demo berhasil! (Ini adalah halaman pratinjau tema)');
		});
	}

	var newsletterForm = document.getElementById('demo-newsletter-form');
	if (newsletterForm) {
		newsletterForm.addEventListener('submit', function (e) {
			e.preventDefault();
			newsletterForm.reset();
			showToast('Terima kasih! Email terdaftar di demo newsletter Senja Store.');
		});
	}

	// Live countdown timer (4 days from session start)
	var endAt = Date.now() + ((4 * 24 * 3600 + 8 * 3600 + 44 * 60 + 44) * 1000);
	function tickTimer() {
		var diff = Math.max(0, Math.floor((endAt - Date.now()) / 1000));
		var d = Math.floor(diff / 86400);
		var h = Math.floor((diff % 86400) / 3600);
		var m = Math.floor((diff % 3600) / 60);
		var s = diff % 60;
		var ids = { 't-days': d, 't-hours': h, 't-mins': m, 't-secs': s };
		Object.keys(ids).forEach(function (k) {
			var el = document.getElementById(k);
			if (el) el.textContent = String(ids[k]).padStart(2, '0');
		});
	}
	tickTimer();
	setInterval(tickTimer, 1000);

	renderProducts();
	renderCart();
})();
