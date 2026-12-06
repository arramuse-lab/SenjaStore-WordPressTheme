(function () {
	'use strict';

	var PRODUCTS = [
		{
			id: 'candle', sku: 'SNJ-CND-200', name: 'Lilin Aromaterapi Amber & Sandalwood', category: 'Home & Living', price: 19, oldPrice: 28, badge: 'SALE -32%', badgeType: 'sale', rating: '4.9', sold: 431, imgBase: 'demo-images/candle',
			desc: 'Lilin kedelai alami dalam gelas amber tebal dengan tutup kayu solid. Aroma hangat sandalwood, vanilla lembut, dan cedar untuk suasana senja di rumah.',
			highlights: ['100% wax kedelai alami tanpa parafin, aman untuk ruangan ber-AC', 'Sumbu katun braided bebas jelaga, durasi bakar 45–70 jam', 'Gelas amber tebal dengan tutup kayu ek solid siap pakai ulang'],
			specs: { Merek: 'Senja Store', Kategori: 'Home & Living', Material: '100% Soy Wax, Gelas Amber, Kayu Ek', 'Durasi Bakar': '45 jam (200g) / 70 jam (400g)', Dimensi: '8 × 8 × 10 cm', Pengiriman: 'Gratis ongkir di atas $50', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/candle.webp', thumb: 'demo-images/candle-480.webp', alt: 'Lilin Aromaterapi Amber 200g tampak depan', caption: 'Varian 200g Amber Jar (SNJ-CND-200)', sku: 'SNJ-CND-200' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Lilin Aromaterapi 400g Grand dalam ruang hangat', caption: 'Varian 400g Grand Double Wick (SNJ-CND-400)', sku: 'SNJ-CND-400' },
				{ url: 'demo-images/lamp.webp', thumb: 'demo-images/lamp-480.webp', alt: 'Paduan cahaya senja lilin dan lampu rotan', caption: 'Styling Sudut Senja Bersama Lampu Rotan', sku: '' },
				{ url: 'demo-images/vase.webp', thumb: 'demo-images/vase-480.webp', alt: 'Detail dekorasi meja travertine bersama keramik', caption: 'Detail Set Meja Tamu & Kemasan Kado', sku: '' }
			],
			variants: [
				{ label: '200g Amber', sku: 'SNJ-CND-200', price: 19, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: '400g Grand', sku: 'SNJ-CND-400', price: 29, stockState: 'low', stockLabel: 'Sisa 4' }
			],
			reviews: [
				{ author: 'Nadia P.', stars: 5, date: '24 Nov 2026', variant: '200g Amber · SNJ-CND-200', text: 'Aroma sandalwood-nya lembut, tidak menyengat sama sekali. Tutup kayu solid-nya rapi dan paket tiba dengan bubble wrap aman.' },
				{ author: 'Raka W.', stars: 5, date: '18 Nov 2026', variant: '400g Grand · SNJ-CND-400', text: 'Double wick bikin lilin meleleh rata sampai pinggir gelas. Sudah repeat order kedua kali.' },
				{ author: 'Dina S.', stars: 4, date: '10 Nov 2026', variant: '200g Amber · SNJ-CND-200', text: 'Wangi hangatnya pas untuk ruang kerja sore hari. Gelas amber terlihat estetik di rak buku.' }
			]
		},
		{
			id: 'lamp', sku: 'SNJ-LMP-NAT', name: 'Lampu Meja Rotan Anyaman Tangan', category: 'Home & Living', price: 54, oldPrice: 74, badge: 'SALE -27%', badgeType: 'sale', rating: '4.9', sold: 312, imgBase: 'demo-images/lamp',
			desc: 'Lampu meja dari rotan alami anyaman pengrajin lokal yang memancarkan cahaya amber hangat ke seluruh ruangan.',
			highlights: ['Anyaman tangan rotan lestari dengan rangka baja powder-coated', 'Memproyeksikan pola bayangan geometris hangat saat dinyalakan', 'Kabel braided linen dengan sakelar inline & soket E27 standar'],
			specs: { Merek: 'Senja Store', Kategori: 'Home & Living', Material: 'Rotan Alami, Baja, Kabel Linen', Soket: 'E27 LED (maks. 12W, rekomendasi 2700K)', Dimensi: '24 × 24 × 34 cm', Berat: '1.3 kg', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/lamp.webp', thumb: 'demo-images/lamp-480.webp', alt: 'Lampu Meja Rotan varian Natural', caption: 'Varian Natural (SNJ-LMP-NAT)', sku: 'SNJ-LMP-NAT' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Lampu Meja Rotan varian Smoked Amber', caption: 'Varian Smoked Amber (SNJ-LMP-AMB)', sku: 'SNJ-LMP-AMB' },
				{ url: 'demo-images/candle.webp', thumb: 'demo-images/candle-480.webp', alt: 'Suasana cahaya 2700K pada malam hari', caption: 'Pencahayaan Hangat 2700K untuk Kamar Tidur', sku: '' },
				{ url: 'demo-images/vase.webp', thumb: 'demo-images/vase-480.webp', alt: 'Detail tekstur anyaman di samping dekorasi keramik', caption: 'Detail Anyaman & Proporsi Meja Nakas', sku: '' }
			],
			variants: [
				{ label: 'Natural', sku: 'SNJ-LMP-NAT', price: 54, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: 'Smoked Amber', sku: 'SNJ-LMP-AMB', price: 62, stockState: 'low', stockLabel: 'Sisa 2' }
			],
			reviews: [
				{ author: 'Bima A.', stars: 5, date: '26 Nov 2026', variant: 'Natural · SNJ-LMP-NAT', text: 'Anyamannya halus tanpa serabut tajam. Dipasangi bohlam warm white 2700K langsung mengubah suasana kamar.' },
				{ author: 'Siti M.', stars: 5, date: '15 Nov 2026', variant: 'Smoked Amber · SNJ-LMP-AMB', text: 'Warna smoked amber sangat elegan dan kabel kainnya terlihat premium.' }
			]
		},
		{
			id: 'headphones', sku: 'SNJ-HDP-OBS', name: 'Headphone Nirkabel Peredam Bising', category: 'Elektronik', price: 129, oldPrice: 179, badge: 'SALE -28%', badgeType: 'sale', rating: '4.9', sold: 528, imgBase: 'demo-images/headphones',
			desc: 'Headphone over-ear dengan Active Noise Cancellation, bantalan telinga empuk berlapis kain hangat, dan daya tahan baterai hingga 40 jam.',
			highlights: ['Hybrid ANC meredam bising kabin & kafe hingga 38 dB', 'Baterai 40 jam + fast charge USB-C (10 menit untuk 5 jam dengar)', 'Multipoint Bluetooth 5.3 + jack audio 3.5 mm disertakan'],
			specs: { Merek: 'Senja Audio', Kategori: 'Elektronik', Konektivitas: 'Bluetooth 5.3 Multipoint & 3.5 mm AUX', Baterai: 'Hingga 40 jam (ANC aktif)', Berat: '248 g', Garansi: '1 tahun garansi resmi', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/headphones.webp', thumb: 'demo-images/headphones-480.webp', alt: 'Headphone Nirkabel warna Obsidian', caption: 'Varian Obsidian (SNJ-HDP-OBS)', sku: 'SNJ-HDP-OBS' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Headphone Nirkabel warna Warm Sand', caption: 'Varian Warm Sand (SNJ-HDP-SND)', sku: 'SNJ-HDP-SND' },
				{ url: 'demo-images/tote.webp', thumb: 'demo-images/tote-480.webp', alt: 'Portabilitas di dalam tas kerja harian', caption: 'Lipat Ringkas untuk Tas Kerja & Travel', sku: '' }
			],
			variants: [
				{ label: 'Obsidian', sku: 'SNJ-HDP-OBS', price: 129, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: 'Warm Sand', sku: 'SNJ-HDP-SND', price: 134, stockState: 'in', stockLabel: 'Stok Tersedia' }
			],
			reviews: [
				{ author: 'Fajar R.', stars: 5, date: '27 Nov 2026', variant: 'Obsidian · SNJ-HDP-OBS', text: 'Dipakai kerja 6 jam non-stop tetap nyaman di telinga, ANC-nya senyap banget.' },
				{ author: 'Clara H.', stars: 5, date: '19 Nov 2026', variant: 'Warm Sand · SNJ-HDP-SND', text: 'Baterai awet sekali, warna Warm Sand jarang ada dan sangat bersih tampilannya.' }
			]
		},
		{
			id: 'serum', sku: 'SNJ-SRM-30M', name: 'Botanical Glow Facial Serum', category: 'Kecantikan', price: 34, oldPrice: 45, badge: 'SALE -24%', badgeType: 'sale', rating: '4.8', sold: 366, imgBase: 'demo-images/serum',
			desc: 'Serum wajah ringan berbahan squalane nabati dan ekstrak kamomil dalam botol kaca buram untuk kulit lembap bercahaya.',
			highlights: ['Squalane tebu 5% + ekstrak bunga kamomil & niacinamide 4%', 'Cepat meresap tanpa rasa lengket, tanpa pewangi sintetis', 'Botol pipet kaca frosted pelindung oksidasi bahan aktif'],
			specs: { Merek: 'Senja Botanicals', Kategori: 'Kecantikan', 'Bahan Utama': 'Plant Squalane, Chamomile, Niacinamide', 'Jenis Kulit': 'Semua jenis kulit termasuk sensitif', 'Isi Bersih': '30 ml / 50 ml', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/serum.webp', thumb: 'demo-images/serum-480.webp', alt: 'Botanical Glow Facial Serum 30 ml', caption: 'Ukuran 30 ml (SNJ-SRM-30M)', sku: 'SNJ-SRM-30M' },
				{ url: 'demo-images/candle.webp', thumb: 'demo-images/candle-480.webp', alt: 'Botanical Glow Facial Serum 50 ml ritual malam', caption: 'Ukuran 50 ml Ritual Malam (SNJ-SRM-50M)', sku: 'SNJ-SRM-50M' },
				{ url: 'demo-images/vase.webp', thumb: 'demo-images/vase-480.webp', alt: 'Tekstur kemasan kaca frosted minimalis', caption: 'Botol Kaca Frosted Anti-UV', sku: '' }
			],
			variants: [
				{ label: '30 ml', sku: 'SNJ-SRM-30M', price: 34, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: '50 ml', sku: 'SNJ-SRM-50M', price: 48, stockState: 'in', stockLabel: 'Stok Tersedia' }
			],
			reviews: [
				{ author: 'Ayu L.', stars: 5, date: '22 Nov 2026', variant: '30 ml · SNJ-SRM-30M', text: 'Ringan di kulit kombinasi, pagi hari wajah terasa lembap kenyal.' },
				{ author: 'Meira K.', stars: 4, date: '12 Nov 2026', variant: '50 ml · SNJ-SRM-50M', text: 'Tidak ada bau menyengat dan cocok dilayer sebelum sunscreen.' }
			]
		},
		{
			id: 'vase', sku: 'SNJ-VSE-SND', name: 'Vas Keramik Matte Sculptural', category: 'Dekorasi', price: 38, oldPrice: null, badge: 'BARU', badgeType: 'new', rating: '4.7', sold: 240, imgBase: 'demo-images/vase',
			desc: 'Vas keramik bertekstur organik dengan finishing off-white matte. Cocok untuk bunga kering pampas atau sebagai aksen meja travertine.',
			highlights: ['Keramik stoneware bakar tinggi, dasar stabil & bagian dalam tahan air', 'Finishing glasir mineral matte bertekstur halus di tangan', 'Cocok untuk bunga segar bertangkai panjang maupun bunga kering'],
			specs: { Merek: 'Senja Store', Kategori: 'Dekorasi', Material: 'High-Fired Stoneware Ceramic', Dimensi: '14 × 14 × 24 cm', Berat: '1.15 kg', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/vase.webp', thumb: 'demo-images/vase-480.webp', alt: 'Vas Keramik Matte warna Sand White', caption: 'Glasir Sand White (SNJ-VSE-SND)', sku: 'SNJ-VSE-SND' },
				{ url: 'demo-images/dinnerware.webp', thumb: 'demo-images/dinnerware-480.webp', alt: 'Vas Keramik Matte warna Deep Teal', caption: 'Glasir Deep Teal (SNJ-VSE-TEL)', sku: 'SNJ-VSE-TEL' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Inspirasi penataan ruang tamu dengan vas keramik', caption: 'Inspirasi Penataan Meja Travertine', sku: '' }
			],
			variants: [
				{ label: 'Sand White', sku: 'SNJ-VSE-SND', price: 38, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: 'Deep Teal', sku: 'SNJ-VSE-TEL', price: 42, stockState: 'low', stockLabel: 'Sisa 3' }
			],
			reviews: [
				{ author: 'Tania D.', stars: 5, date: '25 Nov 2026', variant: 'Sand White · SNJ-VSE-SND', text: 'Tekstur pasir matte-nya terasa mewah, pengiriman pakai pelindung tebal jadi aman.' }
			]
		},
		{
			id: 'tote', sku: 'SNJ-TOT-OAT', name: 'Tote Bag Kulit Espresso Full-Grain', category: 'Fashion', price: 96, oldPrice: null, badge: 'FAVORIT', badgeType: 'new', rating: '4.8', sold: 186, imgBase: 'demo-images/tote',
			desc: 'Tas kerja berbahan kulit full-grain warna cokelat espresso dengan kompartemen laptop 14 inci dan hardware kuningan matte.',
			highlights: ['Kulit sapi full-grain pilihan yang membentuk patina alami', 'Kompartemen laptop 14 inci berlapis busa + kantong ritsleting dalam', 'Jahitan ganda diperkuat & kancing magnet kuningan matte'],
			specs: { Merek: 'Senja Atelier', Kategori: 'Fashion', Material: 'Full-Grain Leather, Brass Hardware', Dimensi: '42 × 36 × 13 cm', Kapasitas: 'Laptop hingga 14 inci', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/tote.webp', thumb: 'demo-images/tote-480.webp', alt: 'Tote Bag Kulit warna Espresso', caption: 'Warna Espresso (SNJ-TOT-OAT)', sku: 'SNJ-TOT-OAT' },
				{ url: 'demo-images/shirt.webp', thumb: 'demo-images/shirt-480.webp', alt: 'Tote Bag warna Olive Moss bersama pakaian linen', caption: 'Warna Olive Moss (SNJ-TOT-MOS)', sku: 'SNJ-TOT-MOS' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Detail tas kerja untuk rutinitas harian', caption: 'Detail Jahitan & Proporsi Harian', sku: '' }
			],
			variants: [
				{ label: 'Espresso', sku: 'SNJ-TOT-OAT', price: 96, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: 'Olive Moss', sku: 'SNJ-TOT-MOS', price: 102, stockState: 'out', stockLabel: 'Habis' }
			],
			reviews: [
				{ author: 'Hendri P.', stars: 5, date: '21 Nov 2026', variant: 'Espresso · SNJ-TOT-OAT', text: 'Kulitnya tebal tapi tetap lentur, MacBook 14 inci + charger + botol minum masuk rapi.' }
			]
		},
		{
			id: 'shirt', sku: 'SNJ-LIN-M', name: 'Kemeja Linen Organik Lengan Panjang', category: 'Fashion', price: 58, oldPrice: null, badge: null, badgeType: null, rating: '4.7', sold: 158, imgBase: 'demo-images/shirt',
			desc: 'Kemeja linen 100% breathable dengan potongan relaxed fit, nyaman dipakai seharian dari cuaca tropis hingga sore hari.',
			highlights: ['100% linen rami Eropa bersertifikat OEKO-TEX yang sejuk', 'Potongan relaxed fit dengan kancing kerang alami', 'Pra-cuci (pre-washed) untuk meminimalkan susut setelah dicuci'],
			specs: { Merek: 'Senja Wardrobe', Kategori: 'Fashion', Material: '100% Organic Flax Linen (175 gsm)', Potongan: 'Relaxed Fit', Perawatan: 'Cuci air dingin, jemur teduh', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/shirt.webp', thumb: 'demo-images/shirt-480.webp', alt: 'Kemeja Linen Organik Size M', caption: 'Potongan Relaxed Fit (SNJ-LIN-M)', sku: 'SNJ-LIN-M' },
				{ url: 'demo-images/tote.webp', thumb: 'demo-images/tote-480.webp', alt: 'Paduan kemeja linen dengan tote bag', caption: 'Inspirasi Padu Padan Harian (SNJ-LIN-S)', sku: 'SNJ-LIN-S' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Detail serat linen breathable', caption: 'Detail Serat Linen Alami (SNJ-LIN-L)', sku: 'SNJ-LIN-L' }
			],
			variants: [
				{ label: 'Size S', sku: 'SNJ-LIN-S', price: 58, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: 'Size M', sku: 'SNJ-LIN-M', price: 58, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: 'Size L', sku: 'SNJ-LIN-L', price: 58, stockState: 'low', stockLabel: 'Sisa 2' }
			],
			reviews: [
				{ author: 'Yoga T.', stars: 5, date: '17 Nov 2026', variant: 'Size M · SNJ-LIN-M', text: 'Adem dipakai siang hari, potongan bahu jatuh rapi tanpa kaku.' }
			]
		},
		{
			id: 'dinnerware', sku: 'SNJ-DNR-04P', name: 'Set Peralatan Makan Keramik Stoneware', category: 'Dapur', price: 89, oldPrice: null, badge: 'BARU', badgeType: 'new', rating: '4.9', sold: 97, imgBase: 'demo-images/dinnerware',
			desc: 'Set piring dan mangkuk stoneware berbintik alami dengan glasir matte hangat. Aman untuk dishwasher dan microwave.',
			highlights: ['Glasir bebas timbal (lead-free) aman untuk makanan panas & dingin', 'Tahan mesin pencuci piring (dishwasher) dan microwave', 'Bintik mineral organik unik pada setiap keping keramik'],
			specs: { Merek: 'Senja Table', Kategori: 'Dapur', Material: 'Speckled Stoneware Ceramic', Isi: '4 Pcs (1 orang) / 8 Pcs (2 orang)', Ketahanan: 'Microwave & Dishwasher Safe', Retur: '30 hari pengembalian gratis' },
			slides: [
				{ url: 'demo-images/dinnerware.webp', thumb: 'demo-images/dinnerware-480.webp', alt: 'Set Peralatan Makan Stoneware 4 Pcs', caption: 'Paket 4 Pcs (SNJ-DNR-04P)', sku: 'SNJ-DNR-04P' },
				{ url: 'demo-images/vase.webp', thumb: 'demo-images/vase-480.webp', alt: 'Set Peralatan Makan Stoneware 8 Pcs', caption: 'Paket 8 Pcs + Dekorasi Meja (SNJ-DNR-08P)', sku: 'SNJ-DNR-08P' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Detail permukaan bintik stoneware', caption: 'Detail Glasir Matte Hangat', sku: '' }
			],
			variants: [
				{ label: '4 Pcs', sku: 'SNJ-DNR-04P', price: 89, stockState: 'in', stockLabel: 'Stok Tersedia' },
				{ label: '8 Pcs', sku: 'SNJ-DNR-08P', price: 164, stockState: 'in', stockLabel: 'Stok Tersedia' }
			],
			reviews: [
				{ author: 'Laras N.', stars: 5, date: '28 Nov 2026', variant: '8 Pcs · SNJ-DNR-08P', text: 'Piringnya kokoh dan foto makanan jadi bagus banget di atas glasir stoneware ini.' }
			]
		}
	];

	var ARTICLES = {
		'calm-space': {
			id: 'calm-space',
			title: 'Menata Ruang Sore yang Tenang dengan Cahaya Hangat',
			category: 'Interior & Gaya Hidup',
			author: 'Tim Editorial Senja',
			date: '28 Nov 2026',
			readTime: '3 menit baca',
			body: '<p>Cahaya menjelang senja memberi ketenangan alami yang sulit digantikan lampu putih terang. Memadukan lampu meja rotan berbohlam 2700K, lilin gelas amber, dan tekstur kain linen membantu ruangan terasa lebih hangat sekaligus rapi.</p><p>Mulailah dari satu sudut utama — meja kopi atau nakas samping tempat tidur — lalu pilih tiga material alami: batu travertine, kayu solid, dan keramik matte agar mata bisa beristirahat setelah seharian menatap layar.</p>',
			slides: [
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Ruang sore bernuansa golden hour', caption: 'Komposisi cahaya hangat & material alami di ruang tamu' },
				{ url: 'demo-images/lamp.webp', thumb: 'demo-images/lamp-480.webp', alt: 'Lampu meja rotan 2700K', caption: 'Lampu rotan berbohlam 2700K untuk sudut baca' },
				{ url: 'demo-images/candle.webp', thumb: 'demo-images/candle-480.webp', alt: 'Lilin gelas amber aromaterapi', caption: 'Lilin kedelai amber sebagai aksen pencahayaan lembut' }
			],
			reviews: [
				{ author: 'Putri A.', stars: 5, date: '29 Nov 2026', variant: 'Pembaca Jurnal', text: 'Tips kombinasi 3 material alaminya langsung saya terapkan di sudut ruang tamu, hasilnya jauh lebih tenang.' }
			]
		},
		'rattan-craft': {
			id: 'rattan-craft',
			title: 'Di Balik Anyaman Lampu Rotan Pengrajin Lokal',
			category: 'Kisah Pengrajin',
			author: 'Komara',
			date: '21 Nov 2026',
			readTime: '4 menit baca',
			body: '<p>Setiap kap lampu rotan di koleksi Senja Store dianyam satu per satu menggunakan rotan lestari yang dikeringkan secara alami. Pola kisi-kisinya dirancang khusus agar memproyeksikan bayangan geometris lembut ke dinding saat lampu dinyalakan.</p><p>Dengan dukungan WooCommerce penuh di tema Senja Store, Anda bisa menampilkan cerita di balik setiap produk sekaligus mempermudah pelanggan mengecek varian SKU dan ulasan dalam satu halaman.</p>',
			slides: [
				{ url: 'demo-images/lamp.webp', thumb: 'demo-images/lamp-480.webp', alt: 'Kap lampu rotan hasil anyaman tangan', caption: 'Detail kisi-kisi rotan yang dianyam secara manual' },
				{ url: 'demo-images/vase.webp', thumb: 'demo-images/vase-480.webp', alt: 'Paduan keramik dan rotan alami', caption: 'Harmoni kerajinan rotan dan keramik stoneware lokal' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Hasil pencahayaan lampu rotan di ruangan', caption: 'Proyeksi cahaya senja di dalam ruang tinggal' }
			],
			reviews: [
				{ author: 'Ardi W.', stars: 5, date: '23 Nov 2026', variant: 'Pembaca Jurnal', text: 'Senang melihat produk lokal diceritakan proses pembuatannya serapi ini.' }
			]
		},
		'leather-care': {
			id: 'leather-care',
			title: 'Cara Merawat Tas Kulit Full-Grain Agar Makin Berkarakter',
			category: 'Panduan Perawatan',
			author: 'Tim Editorial Senja',
			date: '14 Nov 2026',
			readTime: '3 menit baca',
			body: '<p>Kulit full-grain justru terlihat makin indah seiring pemakaian karena membentuk patina alami. Cukup lap debu dengan kain katun kering setelah dipakai, hindari paparan panas langsung terlalu lama, dan oleskan kondisioner kulit ringan setiap 3–4 bulan.</p><p>Simpan tas dalam dust bag katun bernapas dengan isian kertas bebas asam agar bentuknya tetap tegak sempurna bertahun-tahun.</p>',
			slides: [
				{ url: 'demo-images/tote.webp', thumb: 'demo-images/tote-480.webp', alt: 'Tote bag kulit full-grain espresso', caption: 'Tekstur alami kulit full-grain warna espresso' },
				{ url: 'demo-images/shirt.webp', thumb: 'demo-images/shirt-480.webp', alt: 'Paduan tas kulit dan linen', caption: 'Perawatan harian untuk pemakaian kerja' },
				{ url: 'demo-images/hero.webp', thumb: 'demo-images/hero-480.webp', alt: 'Penyimpanan aksesori harian', caption: 'Simpan di tempat sejuk & kering dengan dust bag katun' }
			],
			reviews: [
				{ author: 'Melati R.', stars: 5, date: '16 Nov 2026', variant: 'Pembaca Jurnal', text: 'Panduannya singkat dan jelas, baru tahu kertas koran sebaiknya dihindari untuk isian tas.' }
			]
		}
	};

	var state = {
		category: 'all',
		query: '',
		sort: 'featured',
		selectedSku: {},
		pdpQty: 1,
		reviewStarFilter: 0,
		activeView: { type: 'home', id: null },
		cart: [{ id: 'candle', sku: 'SNJ-CND-200', qty: 1 }, { id: 'lamp', sku: 'SNJ-LMP-NAT', qty: 1 }]
	};

	var homeViewEl = document.getElementById('demo-home-view');
	var singleViewEl = document.getElementById('demo-single-view');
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

	function escHtml(s) {
		return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
	}
	function formatPrice(val) { return '$' + Number(val).toFixed(2); }
	function starsHtml(n) {
		var full = Math.max(1, Math.min(5, Math.round(Number(n) || 5)));
		return '&#9733;'.repeat(full) + '&#9734;'.repeat(5 - full);
	}

	function getActiveVariant(p) {
		var wanted = state.selectedSku[p.id];
		if (p.variants && p.variants.length) {
			if (wanted) {
				for (var i = 0; i < p.variants.length; i++) {
					if (p.variants[i].sku === wanted) return p.variants[i];
				}
			}
			return p.variants[0];
		}
		return { label: 'Default', sku: p.sku, price: p.price, stockState: 'in', stockLabel: 'Stok Tersedia' };
	}

	function getProductShareUrl(p, sku) {
		var base = window.location.origin + window.location.pathname;
		return base + '?product=' + encodeURIComponent(p.id) + '&sku=' + encodeURIComponent(sku);
	}

	function showToast(msg) {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.classList.add('is-visible');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { toastEl.classList.remove('is-visible'); }, 2400);
	}

	function findProduct(id) {
		for (var i = 0; i < PRODUCTS.length; i++) if (PRODUCTS[i].id === id) return PRODUCTS[i];
		return null;
	}

	function findVariantBySku(p, sku) {
		var variants = p.variants || [];
		for (var i = 0; i < variants.length; i++) {
			if (variants[i].sku === sku) return variants[i];
		}
		return getActiveVariant(p);
	}

	function getFilteredProducts() {
		var list = PRODUCTS.filter(function (p) {
			var matchCat = state.category === 'all' || (state.category === 'sale' ? !!p.oldPrice : p.category === state.category);
			var q = state.query.trim().toLowerCase();
			var matchSku = p.sku.toLowerCase().indexOf(q) !== -1 || (p.variants || []).some(function (v) {
				return v.sku.toLowerCase().indexOf(q) !== -1 || v.label.toLowerCase().indexOf(q) !== -1;
			});
			var matchQuery = !q || p.name.toLowerCase().indexOf(q) !== -1 || p.category.toLowerCase().indexOf(q) !== -1 || matchSku;
			return matchCat && matchQuery;
		});
		if (state.sort === 'price-asc') list.sort(function (a, b) { return a.price - b.price; });
		else if (state.sort === 'price-desc') list.sort(function (a, b) { return b.price - a.price; });
		else if (state.sort === 'popular') list.sort(function (a, b) { return b.sold - a.sold; });
		return list;
	}

	function pictureHtml(p) {
		return '<picture>' +
			'<source type="image/webp" srcset="' + p.imgBase + '-480.webp 480w, ' + p.imgBase + '.webp 800w" sizes="(max-width: 520px) 90vw, (max-width: 1024px) 44vw, 22vw">' +
			'<img src="' + p.imgBase + '.jpg" alt="' + escHtml(p.name) + '" width="800" height="600" loading="lazy" decoding="async">' +
		'</picture>';
	}

	function renderSlideshowHtml(slides, label, extraClass) {
		var total = slides.length;
		var slidesHtml = slides.map(function (s, idx) {
			var on = idx === 0;
			var skuAttr = s.sku ? ' data-slide-sku="' + escHtml(s.sku) + '"' : '';
			return '<figure class="senja-pdp-slide' + (on ? ' is-active' : '') + '" data-senja-slide="' + idx + '"' + skuAttr + (on ? '' : ' hidden') + '>' +
				'<img src="' + s.url + '" alt="' + escHtml(s.alt) + '" width="800" height="600" loading="' + (on ? 'eager' : 'lazy') + '" decoding="async"' + (on ? ' fetchpriority="high"' : '') + '>' +
				(s.caption ? '<figcaption class="senja-pdp-caption">' + escHtml(s.caption) + '</figcaption>' : '') +
			'</figure>';
		}).join('');

		var thumbsHtml = total > 1 ? '<div class="senja-pdp-thumbs" role="tablist" aria-label="Thumbnail foto">' +
			slides.map(function (s, idx) {
				var on = idx === 0;
				return '<button type="button" role="tab" class="senja-pdp-thumb' + (on ? ' is-active' : '') + '" data-senja-slide-thumb="' + idx + '" aria-selected="' + (on ? 'true' : 'false') + '" aria-label="Lihat foto ' + (idx + 1) + '">' +
					'<img src="' + (s.thumb || s.url) + '" alt="" width="120" height="90" loading="lazy" decoding="async">' +
				'</button>';
			}).join('') +
		'</div>' : '';

		return '<div class="senja-pdp-gallery ' + (extraClass || '') + '" data-senja-slideshow role="region" aria-roledescription="carousel" aria-label="' + escHtml(label) + '">' +
			'<div class="senja-pdp-stage">' +
				'<div class="senja-pdp-track" data-senja-slide-track>' + slidesHtml + '</div>' +
				(total > 1 ? '<button type="button" class="senja-pdp-nav senja-pdp-nav--prev" data-senja-slide-prev aria-label="Foto sebelumnya"><span aria-hidden="true">&lsaquo;</span></button>' +
				'<button type="button" class="senja-pdp-nav senja-pdp-nav--next" data-senja-slide-next aria-label="Foto berikutnya"><span aria-hidden="true">&rsaquo;</span></button>' : '') +
				'<div class="senja-pdp-stage-meta">' +
					(total > 1 ? '<span class="senja-pdp-counter" data-senja-slide-counter aria-hidden="true">1 / ' + total + '</span>' : '') +
					'<button type="button" class="senja-pdp-zoom" data-senja-zoom-btn aria-label="Perbesar foto">Zoom</button>' +
				'</div>' +
			'</div>' +
			thumbsHtml +
			'<span class="screen-reader-text" aria-live="polite" data-senja-slide-status></span>' +
		'</div>';
	}

	function renderSkuWidgetHtml(p, isSinglePanel) {
		var active = getActiveVariant(p);
		var chipsHtml = '';
		if (p.variants && p.variants.length > 1) {
			chipsHtml = '<div class="senja-sku-chips" role="group" aria-label="Pilih varian SKU ' + escHtml(p.name) + '">' +
				p.variants.map(function (v) {
					var pressed = v.sku === active.sku ? 'true' : 'false';
					return '<button type="button" class="senja-sku-chip" data-senja-sku-chip data-product-id="' + p.id + '" data-sku="' + v.sku + '" data-price="' + formatPrice(v.price) + '" data-stock="' + escHtml(v.stockLabel) + '" data-stock-state="' + v.stockState + '" data-url="' + getProductShareUrl(p, v.sku) + '" aria-pressed="' + pressed + '">' + escHtml(v.label) + '</button>';
				}).join('') +
			'</div>';
		}
		if (isSinglePanel) {
			return '<div class="senja-sku-panel">' +
				'<div class="senja-sku-panel-head">' +
					'<span class="senja-sku-tag"><span class="senja-sku-label">Product SKU:</span> <code class="senja-sku-code" data-senja-active-sku>' + active.sku + '</code></span>' +
					'<span class="senja-stock-pill senja-stock-pill--' + active.stockState + '" data-senja-stock-pill>' + escHtml(active.stockLabel) + '</span>' +
				'</div>' +
				chipsHtml +
				'<div class="senja-sku-panel-actions">' +
					'<button type="button" class="senja-sku-copy" data-senja-copy-sku="' + active.sku + '">Salin SKU</button>' +
					'<button type="button" class="senja-sku-copy senja-sku-copy--ghost" data-senja-copy-url="' + getProductShareUrl(p, active.sku) + '">Salin Link SKU</button>' +
				'</div>' +
				'<span class="screen-reader-text" role="status" aria-live="polite" data-senja-sku-status></span>' +
			'</div>';
		}
		return '<div class="senja-sku-bar">' +
			'<div class="senja-sku-row">' +
				'<span class="senja-sku-tag"><span class="senja-sku-label">SKU:</span> <code class="senja-sku-code" data-senja-active-sku>' + active.sku + '</code></span>' +
				'<button type="button" class="senja-sku-copy" data-senja-copy-sku="' + active.sku + '" aria-label="Salin SKU ' + active.sku + '">Copy</button>' +
				'<span class="senja-stock-pill senja-stock-pill--' + active.stockState + '" data-senja-stock-pill>' + escHtml(active.stockLabel) + '</span>' +
			'</div>' +
			chipsHtml +
			'<span class="screen-reader-text" role="status" aria-live="polite" data-senja-sku-status></span>' +
		'</div>';
	}

	function renderReviewsSectionHtml(targetType, targetId, reviews) {
		var list = reviews || [];
		var total = list.length;
		var avg = total ? (list.reduce(function (sum, r) { return sum + Number(r.stars || 5); }, 0) / total).toFixed(1) : '5.0';
		var counts = { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 };
		list.forEach(function (r) { var k = Math.max(1, Math.min(5, Number(r.stars) || 5)); counts[k] += 1; });

		var barsHtml = [5, 4, 3, 2, 1].map(function (st) {
			var pct = total ? Math.round((counts[st] / total) * 100) : 0;
			return '<div class="demo-bar-row"><span>' + st + ' Bintang</span><div class="demo-bar-track"><div class="demo-bar-fill" style="width:' + pct + '%"></div></div><span>' + counts[st] + '</span></div>';
		}).join('');

		var filtered = state.reviewStarFilter ? list.filter(function (r) { return Number(r.stars) === state.reviewStarFilter; }) : list;

		var filtersHtml = '<div class="demo-review-filters" role="group" aria-label="Filter bintang ulasan">' +
			[0, 5, 4, 3].map(function (s) {
				var label = s === 0 ? 'Semua (' + total + ')' : s + ' Bintang (' + counts[s] + ')';
				return '<button type="button" class="demo-review-filter' + (state.reviewStarFilter === s ? ' is-active' : '') + '" data-review-filter="' + s + '">' + label + '</button>';
			}).join('') +
		'</div>';

		var cardsHtml = filtered.length ? filtered.map(function (r) {
			return '<article class="demo-review-card">' +
				'<div class="demo-review-head">' +
					'<div><span class="demo-review-author">' + escHtml(r.author) + '</span> &middot; <span class="demo-review-meta">' + escHtml(r.date) + ' &middot; ' + escHtml(r.variant) + '</span></div>' +
					'<span class="demo-review-stars" aria-label="' + r.stars + ' dari 5 bintang">' + starsHtml(r.stars) + '</span>' +
				'</div>' +
				'<p style="margin:0;">' + escHtml(r.text) + '</p>' +
			'</article>';
		}).join('') : '<p style="color:var(--senja-muted);">Belum ada ulasan dengan filter bintang ini.</p>';

		return '<div class="demo-review-summary">' +
			'<div class="demo-review-score">' +
				'<strong>' + avg + '</strong>' +
				'<div class="demo-stars" aria-hidden="true">' + starsHtml(Math.round(Number(avg))) + '</div>' +
				'<small>' + total + ' ulasan (Demo)</small>' +
			'</div>' +
			'<div class="demo-review-bars">' + barsHtml + '</div>' +
		'</div>' +
		filtersHtml +
		'<div class="demo-review-list">' + cardsHtml + '</div>' +
		'<form class="demo-review-form" data-demo-review-form data-target-type="' + targetType + '" data-target-id="' + escHtml(targetId) + '">' +
			'<h3 style="margin:0;font-size:1.05rem;">Tulis Review Anda</h3>' +
			'<div><label for="rev-author">Nama</label><input id="rev-author" name="author" type="text" required placeholder="Nama Anda"></div>' +
			'<div><label for="rev-stars">Rating Bintang</label><select id="rev-stars" name="stars"><option value="5">5 Bintang — Sangat Puas</option><option value="4">4 Bintang — Puas</option><option value="3">3 Bintang — Cukup</option><option value="2">2 Bintang — Kurang</option><option value="1">1 Bintang — Kecewa</option></select></div>' +
			'<div><label for="rev-text">Ulasan</label><textarea id="rev-text" name="text" rows="3" required placeholder="Ceritakan pengalaman Anda dengan produk atau artikel ini..."></textarea></div>' +
			'<div><button type="submit" class="senja-btn">Kirim Review</button></div>' +
		'</form>';
	}

	function renderProducts() {
		if (!gridEl) return;
		var items = getFilteredProducts();
		if (countEl) countEl.textContent = items.length + ' produk ditampilkan';
		if (!items.length) {
			gridEl.innerHTML = '<div class="demo-empty-state"><h3>Produk tidak ditemukan</h3><p>Coba kata kunci lain, kode SKU (mis. SNJ-CND-200), atau pilih Semua Produk.</p><button type="button" class="senja-btn" id="demo-reset-filter">Reset Filter</button></div>';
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
			var active = getActiveVariant(p);
			var badgeHtml = p.badge ? '<span class="demo-product-badge' + (p.badgeType === 'new' ? ' demo-product-badge--new' : '') + '">' + p.badge + '</span>' : '';
			var oldHtml = p.oldPrice ? ' <del>' + formatPrice(p.oldPrice) + '</del>' : '';
			var singleUrl = getProductShareUrl(p, active.sku);
			return '<article class="senja-product-card demo-product-card" data-senja-sku-widget>' +
				'<a class="demo-product-media senja-card-media-link" data-senja-product-link data-open-product="' + p.id + '" href="' + singleUrl + '">' + badgeHtml + pictureHtml(p) + '</a>' +
				'<span class="demo-product-cat">' + escHtml(p.category) + '</span>' +
				'<h3><a data-senja-product-link data-open-product="' + p.id + '" href="' + singleUrl + '">' + escHtml(p.name) + '</a></h3>' +
				'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.sold + ' terjual</div>' +
				'<span class="price"><span data-senja-active-price>' + formatPrice(active.price) + '</span>' + oldHtml + '</span>' +
				renderSkuWidgetHtml(p, false) +
				'<div class="demo-product-actions">' +
					'<button type="button" class="senja-btn" data-add="' + p.id + '">+ Keranjang<span class="screen-reader-text"> ' + escHtml(p.name) + '</span></button>' +
					'<a class="senja-btn senja-btn--outline demo-qv-btn" data-senja-product-link data-open-product="' + p.id + '" href="' + singleUrl + '">Detail<span class="screen-reader-text"> ' + escHtml(p.name) + '</span></a>' +
				'</div>' +
			'</article>';
		}).join('');
	}

	function showHomeView(scrollTargetId, pushUrl) {
		state.activeView = { type: 'home', id: null };
		if (singleViewEl) {
			singleViewEl.hidden = true;
			singleViewEl.innerHTML = '';
		}
		if (homeViewEl) homeViewEl.hidden = false;
		if (pushUrl && window.history && window.history.pushState) {
			window.history.pushState({ view: 'home' }, '', window.location.pathname);
		}
		renderProducts();
		if (scrollTargetId) {
			var el = document.getElementById(scrollTargetId);
			if (el) el.scrollIntoView({ behavior: 'smooth' });
		} else {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		}
	}

	function openProductSingle(id, pushUrl, initialTab) {
		var p = findProduct(id);
		if (!p || !singleViewEl || !homeViewEl) return;
		var active = getActiveVariant(p);
		state.activeView = { type: 'product', id: p.id };
		state.pdpQty = 1;
		state.reviewStarFilter = 0;

		var specsRows = '<tr><th scope="row">SKU Aktif</th><td><code class="senja-sku-code" data-senja-spec-sku>' + active.sku + '</code></td></tr>' +
			Object.keys(p.specs).map(function (k) {
				return '<tr><th scope="row">' + escHtml(k) + '</th><td>' + escHtml(p.specs[k]) + '</td></tr>';
			}).join('');

		var relatedHtml = PRODUCTS.filter(function (item) { return item.id !== p.id; }).slice(0, 4).map(function (rel) {
			var rv = getActiveVariant(rel);
			var relUrl = getProductShareUrl(rel, rv.sku);
			return '<article class="senja-product-card demo-product-card">' +
				'<a class="demo-product-media senja-card-media-link" data-open-product="' + rel.id + '" href="' + relUrl + '">' + pictureHtml(rel) + '</a>' +
				'<span class="demo-product-cat">' + escHtml(rel.category) + '</span>' +
				'<h3><a data-open-product="' + rel.id + '" href="' + relUrl + '">' + escHtml(rel.name) + '</a></h3>' +
				'<span class="price">' + formatPrice(rv.price) + '</span>' +
				'<a class="senja-btn senja-btn--outline" data-open-product="' + rel.id + '" href="' + relUrl + '">Lihat Produk</a>' +
			'</article>';
		}).join('');

		var oldHtml = p.oldPrice ? ' <del>' + formatPrice(p.oldPrice) + '</del>' : '';

		singleViewEl.innerHTML =
			'<nav class="senja-breadcrumbs" aria-label="Breadcrumb"><ol>' +
				'<li><a href="#top" data-go-home>Beranda</a></li>' +
				'<li><a href="#senja-featured-products" data-go-home="senja-featured-products">' + escHtml(p.category) + '</a></li>' +
				'<li aria-current="page">' + escHtml(p.name) + '</li>' +
			'</ol></nav>' +
			'<a class="demo-single-back" href="#senja-featured-products" data-go-home="senja-featured-products">&larr; Kembali ke Katalog Produk</a>' +
			'<article class="senja-pdp-shell" data-senja-sku-widget data-senja-single-sku-panel>' +
				'<div class="senja-pdp-top">' +
					'<div class="senja-pdp-media">' + renderSlideshowHtml(p.slides, p.name) + '</div>' +
					'<div class="senja-pdp-summary">' +
						'<p class="senja-pdp-category">' + escHtml(p.category) + '</p>' +
						'<h1 class="senja-pdp-title">' + escHtml(p.name) + '</h1>' +
						'<div class="demo-product-rating"><span>&#9733; ' + p.rating + '</span> &middot; ' + p.reviews.length + ' ulasan &middot; ' + p.sold + ' terjual</div>' +
						'<p class="senja-pdp-price price"><span data-senja-active-price>' + formatPrice(active.price) + '</span>' + oldHtml + '</p>' +
						'<p class="senja-pdp-short-desc">' + escHtml(p.desc) + '</p>' +
						renderSkuWidgetHtml(p, true) +
						'<div class="demo-pdp-qty-row">' +
							'<div class="demo-pdp-stepper" role="group" aria-label="Jumlah pembelian">' +
								'<button type="button" data-pdp-qty="-1" aria-label="Kurangi jumlah">&minus;</button>' +
								'<span id="demo-pdp-qty-val">1</span>' +
								'<button type="button" data-pdp-qty="1" aria-label="Tambah jumlah">+</button>' +
							'</div>' +
							'<button type="button" class="senja-btn senja-btn--amber" data-pdp-add="' + p.id + '">+ Tambah ke Keranjang</button>' +
							'<button type="button" class="senja-btn" data-pdp-buy="' + p.id + '">Beli Sekarang</button>' +
						'</div>' +
					'</div>' +
				'</div>' +
				'<div class="senja-pdp-tabs" data-senja-tabs>' +
					'<div class="senja-pdp-tablist" role="tablist" aria-label="Informasi produk">' +
						'<button type="button" role="tab" aria-selected="' + (initialTab !== 'reviews' ? 'true' : 'false') + '" class="senja-pdp-tab' + (initialTab !== 'reviews' ? ' is-active' : '') + '" data-senja-tab="desc">Deskripsi Produk</button>' +
						'<button type="button" role="tab" aria-selected="false" class="senja-pdp-tab" data-senja-tab="details">Detail &amp; Spesifikasi</button>' +
						'<button type="button" role="tab" aria-selected="' + (initialTab === 'reviews' ? 'true' : 'false') + '" class="senja-pdp-tab' + (initialTab === 'reviews' ? ' is-active' : '') + '" data-senja-tab="reviews">Review (' + p.reviews.length + ')</button>' +
					'</div>' +
					'<section role="tabpanel" class="senja-pdp-panel" data-senja-tab-panel="desc">' +
						'<h2>Deskripsi Produk</h2>' +
						'<p>' + escHtml(p.desc) + '</p>' +
						'<ul class="demo-highlights">' + p.highlights.map(function (h) { return '<li>' + escHtml(h) + '</li>'; }).join('') + '</ul>' +
					'</section>' +
					'<section role="tabpanel" class="senja-pdp-panel" data-senja-tab-panel="details">' +
						'<h2>Detail &amp; Spesifikasi</h2>' +
						'<table class="senja-spec-table"><tbody>' + specsRows + '</tbody></table>' +
					'</section>' +
					'<section role="tabpanel" class="senja-pdp-panel" data-senja-tab-panel="reviews">' +
						'<h2>Review Pembeli</h2>' +
						'<div id="demo-review-container">' + renderReviewsSectionHtml('product', p.id, p.reviews) + '</div>' +
					'</section>' +
				'</div>' +
			'</article>' +
			'<section class="senja-section" aria-label="Produk serupa">' +
				'<div class="senja-section-head"><h2>Produk Lainnya</h2><a href="#senja-featured-products" data-go-home="senja-featured-products">Lihat semua &rarr;</a></div>' +
				'<div class="senja-product-grid">' + relatedHtml + '</div>' +
			'</section>';

		homeViewEl.hidden = true;
		singleViewEl.hidden = false;
		if (typeof window.senjaStoreInitTabs === 'function') {
			window.senjaStoreInitTabs(singleViewEl);
		}
		if (pushUrl && window.history && window.history.pushState) {
			window.history.pushState({ view: 'product', id: p.id, sku: active.sku }, '', getProductShareUrl(p, active.sku));
		}
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function openPostSingle(key, pushUrl, initialTab) {
		var art = ARTICLES[key];
		if (!art || !singleViewEl || !homeViewEl) return;
		state.activeView = { type: 'post', id: key };
		state.reviewStarFilter = 0;

		singleViewEl.innerHTML =
			'<nav class="senja-breadcrumbs" aria-label="Breadcrumb"><ol>' +
				'<li><a href="#top" data-go-home>Beranda</a></li>' +
				'<li><a href="#senja-blog" data-go-home="senja-blog">Jurnal</a></li>' +
				'<li aria-current="page">' + escHtml(art.title) + '</li>' +
			'</ol></nav>' +
			'<a class="demo-single-back" href="#senja-blog" data-go-home="senja-blog">&larr; Kembali ke Jurnal</a>' +
			'<article class="senja-pdp-shell">' +
				'<header class="entry-header" style="margin-bottom:1.2rem;">' +
					'<p class="senja-pdp-category">' + escHtml(art.category) + '</p>' +
					'<h1 class="senja-pdp-title">' + escHtml(art.title) + '</h1>' +
					'<div class="entry-meta">' + escHtml(art.date) + ' &middot; oleh ' + escHtml(art.author) + ' &middot; ' + escHtml(art.readTime) + '</div>' +
				'</header>' +
				renderSlideshowHtml(art.slides, art.title, 'senja-post-gallery') +
				'<div class="senja-pdp-tabs" data-senja-tabs>' +
					'<div class="senja-pdp-tablist" role="tablist" aria-label="Bagian artikel">' +
						'<button type="button" role="tab" aria-selected="' + (initialTab !== 'reviews' ? 'true' : 'false') + '" class="senja-pdp-tab' + (initialTab !== 'reviews' ? ' is-active' : '') + '" data-senja-tab="desc">Deskripsi</button>' +
						'<button type="button" role="tab" aria-selected="false" class="senja-pdp-tab" data-senja-tab="details">Detail</button>' +
						'<button type="button" role="tab" aria-selected="' + (initialTab === 'reviews' ? 'true' : 'false') + '" class="senja-pdp-tab' + (initialTab === 'reviews' ? ' is-active' : '') + '" data-senja-tab="reviews">Review (' + art.reviews.length + ')</button>' +
					'</div>' +
					'<section role="tabpanel" class="senja-pdp-panel entry-content" data-senja-tab-panel="desc">' + art.body + '</section>' +
					'<section role="tabpanel" class="senja-pdp-panel" data-senja-tab-panel="details">' +
						'<h2>Detail Artikel</h2>' +
						'<table class="senja-spec-table"><tbody>' +
							'<tr><th scope="row">Judul</th><td>' + escHtml(art.title) + '</td></tr>' +
							'<tr><th scope="row">Kategori</th><td>' + escHtml(art.category) + '</td></tr>' +
							'<tr><th scope="row">Penulis</th><td>' + escHtml(art.author) + '</td></tr>' +
							'<tr><th scope="row">Tanggal Terbit</th><td>' + escHtml(art.date) + '</td></tr>' +
							'<tr><th scope="row">Galeri Foto</th><td>' + art.slides.length + ' foto</td></tr>' +
							'<tr><th scope="row">Waktu Baca</th><td>' + escHtml(art.readTime) + '</td></tr>' +
						'</tbody></table>' +
					'</section>' +
					'<section role="tabpanel" class="senja-pdp-panel" data-senja-tab-panel="reviews">' +
						'<h2>Review &amp; Komentar Pembaca</h2>' +
						'<div id="demo-review-container">' + renderReviewsSectionHtml('post', key, art.reviews) + '</div>' +
					'</section>' +
				'</div>' +
			'</article>';

		homeViewEl.hidden = true;
		singleViewEl.hidden = false;
		if (typeof window.senjaStoreInitTabs === 'function') {
			window.senjaStoreInitTabs(singleViewEl);
		}
		if (pushUrl && window.history && window.history.pushState) {
			window.history.pushState({ view: 'post', id: key }, '', window.location.pathname + '?post=' + encodeURIComponent(key));
		}
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function updateCategoryPills() {
		document.querySelectorAll('.senja-category-pills a[data-cat]').forEach(function (link) {
			if (link.getAttribute('data-cat') === state.category) link.setAttribute('aria-current', 'page');
			else link.removeAttribute('aria-current');
		});
	}

	function addToCart(id, qtyToAdd) {
		var p = findProduct(id);
		if (!p) return false;
		var v = getActiveVariant(p);
		if (v.stockState === 'out') {
			showToast('SKU ' + v.sku + ' sedang habis. Silakan pilih varian lain.');
			return false;
		}
		var qty = Math.max(1, Number(qtyToAdd) || 1);
		var existing = null;
		for (var i = 0; i < state.cart.length; i++) {
			if (state.cart[i].id === id && state.cart[i].sku === v.sku) { existing = state.cart[i]; break; }
		}
		if (existing) existing.qty += qty;
		else state.cart.push({ id: id, sku: v.sku, qty: qty });
		renderCart();
		showToast('"' + p.name + '" (' + v.sku + ' × ' + qty + ') ditambahkan ke keranjang');
		return true;
	}

	function updateQty(id, sku, delta) {
		for (var i = 0; i < state.cart.length; i++) {
			if (state.cart[i].id === id && state.cart[i].sku === sku) {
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
			if (p) {
				var v = findVariantBySku(p, entry.sku);
				totalItems += entry.qty;
				subtotal += v.price * entry.qty;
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
			var v = findVariantBySku(p, entry.sku);
			return '<div class="demo-cart-item">' +
				'<img src="' + p.imgBase + '-480.webp" alt="' + escHtml(p.name) + '" width="68" height="51" loading="lazy" decoding="async">' +
				'<div class="demo-cart-info">' +
					'<h3>' + escHtml(p.name) + '</h3>' +
					'<p style="font-size:0.78rem;color:var(--senja-muted);margin:0 0 0.2rem;">SKU: <code>' + v.sku + '</code> &middot; ' + escHtml(v.label) + '</p>' +
					'<p>' + formatPrice(v.price * entry.qty) + '</p>' +
					'<div class="demo-qty">' +
						'<button type="button" data-qty-minus="' + p.id + '" data-qty-sku="' + v.sku + '" aria-label="Kurangi jumlah ' + escHtml(p.name) + '">&minus;</button>' +
						'<span>' + entry.qty + '</span>' +
						'<button type="button" data-qty-plus="' + p.id + '" data-qty-sku="' + v.sku + '" aria-label="Tambah jumlah ' + escHtml(p.name) + '">+</button>' +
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

	document.addEventListener('click', function (e) {
		var goHome = e.target.closest('[data-go-home]');
		if (goHome) {
			e.preventDefault();
			showHomeView(goHome.getAttribute('data-go-home') || '', true);
			return;
		}
		var skuChip = e.target.closest('[data-senja-sku-chip]');
		if (skuChip) {
			var pid = skuChip.getAttribute('data-product-id');
			var skuVal = skuChip.getAttribute('data-sku');
			if (pid && skuVal) {
				state.selectedSku[pid] = skuVal;
			}
			return;
		}
		var openProd = e.target.closest('[data-open-product]');
		if (openProd) {
			e.preventDefault();
			openProductSingle(openProd.getAttribute('data-open-product'), true);
			return;
		}
		var pdpQtyBtn = e.target.closest('[data-pdp-qty]');
		if (pdpQtyBtn) {
			state.pdpQty = Math.max(1, state.pdpQty + parseInt(pdpQtyBtn.getAttribute('data-pdp-qty'), 10));
			var qEl = document.getElementById('demo-pdp-qty-val');
			if (qEl) qEl.textContent = String(state.pdpQty);
			return;
		}
		var pdpAdd = e.target.closest('[data-pdp-add]');
		if (pdpAdd) {
			addToCart(pdpAdd.getAttribute('data-pdp-add'), state.pdpQty);
			return;
		}
		var pdpBuy = e.target.closest('[data-pdp-buy]');
		if (pdpBuy) {
			if (addToCart(pdpBuy.getAttribute('data-pdp-buy'), state.pdpQty)) openCart();
			return;
		}
		var revFilter = e.target.closest('[data-review-filter]');
		if (revFilter) {
			state.reviewStarFilter = parseInt(revFilter.getAttribute('data-review-filter'), 10) || 0;
			var revContainer = document.getElementById('demo-review-container');
			if (revContainer) {
				if (state.activeView.type === 'product') {
					var pr = findProduct(state.activeView.id);
					if (pr) revContainer.innerHTML = renderReviewsSectionHtml('product', pr.id, pr.reviews);
				} else if (state.activeView.type === 'post') {
					var ar = ARTICLES[state.activeView.id];
					if (ar) revContainer.innerHTML = renderReviewsSectionHtml('post', ar.id, ar.reviews);
				}
			}
			return;
		}
		var addBtn = e.target.closest('[data-add]');
		if (addBtn) { addToCart(addBtn.getAttribute('data-add'), 1); return; }
		var minusBtn = e.target.closest('[data-qty-minus]');
		if (minusBtn) { updateQty(minusBtn.getAttribute('data-qty-minus'), minusBtn.getAttribute('data-qty-sku'), -1); return; }
		var plusBtn = e.target.closest('[data-qty-plus]');
		if (plusBtn) { updateQty(plusBtn.getAttribute('data-qty-plus'), plusBtn.getAttribute('data-qty-sku'), 1); return; }
		var artBtn = e.target.closest('[data-article]');
		if (artBtn) { e.preventDefault(); openPostSingle(artBtn.getAttribute('data-article'), true); return; }
		var catLink = e.target.closest('[data-cat]');
		if (catLink) {
			e.preventDefault();
			state.category = catLink.getAttribute('data-cat');
			updateCategoryPills();
			if (state.activeView.type !== 'home') {
				showHomeView('senja-featured-products', true);
			} else {
				renderProducts();
				var target = document.getElementById('senja-featured-products');
				if (target && !catLink.closest('.senja-category-pills')) target.scrollIntoView({ behavior: 'smooth' });
			}
			return;
		}
		var swatch = e.target.closest('.demo-swatch');
		if (swatch) {
			var pCol = swatch.getAttribute('data-primary');
			var pDark = swatch.getAttribute('data-dark');
			document.documentElement.style.setProperty('--senja-primary', pCol);
			document.documentElement.style.setProperty('--senja-primary-dark', pDark);
			document.documentElement.style.setProperty('--senja-accent', pCol);
			document.documentElement.style.setProperty('--senja-accent-2', pDark);
			document.querySelectorAll('.demo-swatch').forEach(function (s) { s.classList.remove('is-active'); });
			swatch.classList.add('is-active');
			showToast('Warna tema diubah ke ' + swatch.getAttribute('aria-label'));
			return;
		}
		var glassSwatch = e.target.closest('.demo-glass-swatch');
		if (glassSwatch) {
			var GLASS_PRESETS = {
				senja: { tint: '255,255,255', g1: '109,40,217', g2: '124,58,237', b: ['#ffffff', '#fdfcff', '#faf8ff'] },
				ocean: { tint: '255,255,255', g1: '2,132,199', g2: '14,165,233', b: ['#ffffff', '#fafdff', '#f5faff'] },
				rose: { tint: '255,255,255', g1: '190,24,93', g2: '225,29,72', b: ['#ffffff', '#fffcfd', '#fff7fa'] },
				terracotta: { tint: '255,255,255', g1: '180,83,9', g2: '194,65,12', b: ['#ffffff', '#fffdfb', '#fffaf5'] },
				emerald: { tint: '255,255,255', g1: '15,118,110', g2: '13,148,136', b: ['#ffffff', '#fafefd', '#f5fcfb'] }
			};
			var presetKey = glassSwatch.getAttribute('data-glass');
			var preset = GLASS_PRESETS[presetKey];
			if (preset) {
				var root = document.documentElement.style;
				root.setProperty('--senja-glass-bg', 'rgba(' + preset.tint + ',0.9)');
				root.setProperty('--senja-glass-bg-strong', 'rgba(' + preset.tint + ',0.95)');
				root.setProperty('--senja-glass-bg-soft', 'rgba(' + preset.g1 + ',0.03)');
				root.setProperty('--senja-glass-tint-3', 'rgba(' + preset.g1 + ',0.03)');
				root.setProperty('--senja-glass-pane', 'linear-gradient(180deg, rgba(' + preset.tint + ',0.96) 0%, rgba(' + preset.g1 + ',0.03) 100%)');
				root.setProperty('--senja-glass-border', 'rgba(' + preset.g1 + ',0.14)');
				root.setProperty('--senja-glass-border-soft', 'rgba(' + preset.g1 + ',0.1)');
				root.setProperty('--senja-glass-shadow', 'inset 0 1px 0 rgba(255,255,255,0.95)');
				root.setProperty('--senja-glass-shadow-lg', 'inset 0 1px 0 rgba(255,255,255,0.98)');
				root.setProperty('--senja-mesh-1', 'rgba(' + preset.g1 + ',0.03)');
				root.setProperty('--senja-mesh-1-soft', 'rgba(' + preset.g1 + ',0.03)');
				root.setProperty('--senja-mesh-2', 'rgba(' + preset.g2 + ',0.03)');
				root.setProperty('--senja-mesh-2-soft', 'rgba(' + preset.g2 + ',0.03)');
				root.setProperty('--senja-mesh-base-start', preset.b[0]);
				root.setProperty('--senja-mesh-base-mid', preset.b[1]);
				root.setProperty('--senja-mesh-base-end', preset.b[2]);
				document.querySelectorAll('.demo-glass-swatch').forEach(function (s) { s.classList.remove('is-active'); });
				glassSwatch.classList.add('is-active');
				showToast('Tema ' + glassSwatch.getAttribute('aria-label') + ' aktif');
			}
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

	document.addEventListener('submit', function (e) {
		var revForm = e.target.closest('[data-demo-review-form]');
		if (!revForm) return;
		e.preventDefault();
		var tType = revForm.getAttribute('data-target-type');
		var tId = revForm.getAttribute('data-target-id');
		var author = (revForm.querySelector('[name="author"]').value || '').trim();
		var stars = parseInt(revForm.querySelector('[name="stars"]').value, 10) || 5;
		var text = (revForm.querySelector('[name="text"]').value || '').trim();
		if (!author || !text) return;

		if (tType === 'product') {
			var p = findProduct(tId);
			if (p) {
				var v = getActiveVariant(p);
				p.reviews.unshift({ author: author, stars: stars, date: 'Baru saja', variant: v.label + ' · ' + v.sku, text: text });
				openProductSingle(p.id, false, 'reviews');
				showToast('Terima kasih! Review Anda sudah ditambahkan.');
			}
		} else if (tType === 'post') {
			var art = ARTICLES[tId];
			if (art) {
				art.reviews.unshift({ author: author, stars: stars, date: 'Baru saja', variant: 'Pembaca Jurnal', text: text });
				openPostSingle(tId, false, 'reviews');
				showToast('Terima kasih! Komentar/review Anda sudah ditambahkan.');
			}
		}
	});

	window.addEventListener('popstate', function () {
		routeFromUrl();
	});

	if (searchForm && searchInput) {
		searchForm.addEventListener('submit', function (e) {
			e.preventDefault();
			state.query = searchInput.value;
			if (state.activeView.type !== 'home') {
				showHomeView('senja-featured-products', true);
			} else {
				renderProducts();
				var target = document.getElementById('senja-featured-products');
				if (target) target.scrollIntoView({ behavior: 'smooth' });
			}
			var searchWrap = document.getElementById('senja-header-search');
			var searchBtn = document.querySelector('.senja-search-toggle');
			if (searchWrap && searchWrap.classList.contains('is-open')) {
				searchWrap.classList.remove('is-open');
				if (searchBtn) searchBtn.setAttribute('aria-expanded', 'false');
			}
		});
		searchInput.addEventListener('input', function () {
			state.query = searchInput.value;
			if (state.activeView.type === 'home') renderProducts();
		}, { passive: true });
	}
	if (sortEl) sortEl.addEventListener('change', function () { state.sort = sortEl.value; renderProducts(); }, { passive: true });

	var openCartBtn = document.getElementById('demo-open-cart');
	if (openCartBtn) openCartBtn.addEventListener('click', openCart);

	var openAccountBtn = document.getElementById('demo-open-account');
	if (openAccountBtn) {
		openAccountBtn.addEventListener('click', function () {
			closeAllOverlays(); openBackdrop();
			modalTitle.textContent = 'Akun & WordPress Admin';
			modalBody.innerHTML = '<p>Halaman ini adalah pratinjau cepat tema <strong>Senja Store v1.2.3</strong> menggunakan stylesheet &amp; skrip asli tema (Single Page slideshow foto ala Shopee + Deskripsi/Detail/Review + Interactive Product SKU).</p><p>Ingin mencoba <strong>WP Admin, Customizer Liquid Glass, WooCommerce Interactive SKU, dan Companion for Senja Store v1.2.3</strong> langsung di browser?</p><div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1rem;"><a class="senja-btn senja-btn--amber" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint-woo.json" target="_blank" rel="noopener">Buka WordPress + WooCommerce Live</a><a class="senja-btn senja-btn--outline" href="https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint.json" target="_blank" rel="noopener">Buka WordPress Playground (Cepat)</a></div>';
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
				description: 'Return the structured list of Senja Store demo products with prices, categories, ratings, and variant SKUs.',
				inputSchema: { type: 'object', properties: { category: { type: 'string', description: 'Optional category filter' }, sku: { type: 'string', description: 'Optional SKU code filter' } }, additionalProperties: false },
				execute: function (args) {
					var cat = args && args.category ? String(args.category).toLowerCase() : '';
					var skuQ = args && args.sku ? String(args.sku).toLowerCase() : '';
					var out = PRODUCTS.filter(function (p) {
						var okCat = !cat || p.category.toLowerCase() === cat;
						var okSku = !skuQ || p.sku.toLowerCase().indexOf(skuQ) !== -1 || (p.variants || []).some(function (v) { return v.sku.toLowerCase().indexOf(skuQ) !== -1; });
						return okCat && okSku;
					});
					return JSON.stringify(out);
				}
			});
		} catch (e) {}
	}

	function routeFromUrl() {
		var params = typeof URLSearchParams !== 'undefined' ? new URLSearchParams(window.location.search) : null;
		var prodId = params ? (params.get('product') || '').trim() : '';
		var postId = params ? (params.get('post') || '').trim() : '';
		var initialSku = params ? (params.get('sku') || '').trim().toUpperCase() : '';

		if (initialSku) {
			PRODUCTS.forEach(function (p) {
				(p.variants || []).forEach(function (v) {
					if (v.sku.toUpperCase() === initialSku) {
						state.selectedSku[p.id] = v.sku;
						if (!prodId) prodId = p.id;
					}
				});
			});
		}

		if (prodId && findProduct(prodId)) {
			openProductSingle(prodId, false);
		} else if (postId && ARTICLES[postId]) {
			openPostSingle(postId, false);
		} else {
			showHomeView('', false);
		}
	}

	renderCart();
	routeFromUrl();
})();
