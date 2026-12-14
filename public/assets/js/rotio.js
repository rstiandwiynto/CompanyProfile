(() => {
  'use strict';

  document.documentElement.classList.add('js-ready');

  const DEFAULT_MENU_ITEMS = [
    {
      id: 'coffee-bun',
      name: "Roti'O Signature Coffee Bun",
      category: 'signature',
      categoryLabel: 'Signature Coffee Bun',
      price: 14000,
      badge: 'Best Seller',
      badgeHot: true,
      art: 'bun',
      image: null,
      desc: 'Roti ikonik berbentuk bulat dengan topping krim kopi renyah dan isian mentega gurih hangat yang meleleh.',
      aroma: 'Kopi panggang kuat & mentega manis',
      texture: 'Renyah di luar, lembut berongga di dalam',
      pairing: "Kopi'O Regal / Americano Panas"
    },
    {
      id: 'crombo-o',
      name: "Crombo'O Choco Hazelnut",
      category: 'pastry',
      categoryLabel: 'Pastry & Croissant',
      price: 25000,
      badge: 'Favorit Baru',
      badgeHot: true,
      art: 'crombo',
      image: "/assets/images/CROMBO'O.png",
      desc: 'Lapisan croissant bulat renyah dengan isian krim cokelat hazelnut melimpah dan taburan kacang panggang.',
      aroma: 'Mentega Perancis & cokelat panggang',
      texture: 'Flaky berlapis renyah, lumer di tengah',
      pairing: 'Butterscotch Latte'
    },
    {
      id: 'chocolate-pastry',
      name: 'Chocolate Pastry',
      category: 'pastry',
      categoryLabel: 'Pastry & Croissant',
      price: 19000,
      badge: 'Favorit Cokelat',
      badgeHot: false,
      art: 'pastry',
      image: '/assets/images/CHOCOLATE PASTRY.png',
      desc: 'Pastry berlapis renyah panggang keemasan dengan isian cokelat manis lembut di dalamnya.',
      aroma: 'Mentega panggang & cokelat manis',
      texture: 'Renyah berlapis & lembut di tengah',
      pairing: 'Iced Butterscotch Latte'
    },
    {
      id: 'butter-croissant',
      name: 'Golden Butter Croissant',
      category: 'pastry',
      categoryLabel: 'Pastry & Croissant',
      price: 18000,
      badge: 'Selalu Hangat',
      badgeHot: false,
      art: 'croissant',
      image: null,
      desc: 'Croissant klasik panggang keemasan dengan lipatan pastry tipis yang ringan dan harum mentega.',
      aroma: 'Butter panggang klasik',
      texture: 'Garing bersisik & empuk',
      pairing: 'Ice Cappuccino'
    },
    {
      id: 'beef-pastry',
      name: 'Savory Beef Pastry',
      category: 'pastry',
      categoryLabel: 'Pastry & Croissant',
      price: 19000,
      badge: 'Gurih',
      badgeHot: false,
      art: 'pastry',
      image: null,
      desc: 'Puff pastry hangat berisi daging sapi asap berbumbu gurih — pilihan pas untuk pengganjal perut cepat.',
      aroma: 'Rempah gurih & pastry panggang',
      texture: 'Renyah berlapis dengan isian juicy',
      pairing: 'Iced Lychee Tea'
    },
    {
      id: 'martabak-croissant',
      name: 'Martabak Croissant',
      category: 'pastry',
      categoryLabel: 'Pastry & Croissant',
      price: 24000,
      badge: 'Kreasi Lokal',
      badgeHot: true,
      art: 'croissant',
      image: '/assets/images/MARTABAK CROISSANT.png',
      desc: 'Perpaduan unik croissant renyah dengan isian cokelat, keju parut, dan kacang karamel khas martabak Indonesia.',
      aroma: 'Keju gurih & cokelat manis',
      texture: 'Renyah manis-gurih seimbang',
      pairing: "Kopi'O Americano"
    },
    {
      id: 'kopio-regal',
      name: "Kopi'O Regal Signature",
      category: 'beverage',
      categoryLabel: "Kopi'O & Minuman",
      price: 24000,
      badge: 'Terlaris',
      badgeHot: true,
      art: 'coffee',
      image: null,
      desc: 'Es kopi susu creamy khas Roti’O dipadu sirup karamel lembut dan remahan biskuit Regal renyah.',
      aroma: 'Espresso segar & karamel susu',
      texture: 'Creamy sejuk dengan topping renyah',
      pairing: "Roti'O Signature Coffee Bun"
    },
    {
      id: 'butterscotch-latte',
      name: 'Iced Butterscotch Latte',
      category: 'beverage',
      categoryLabel: "Kopi'O & Minuman",
      price: 24000,
      badge: 'Creamy',
      badgeHot: false,
      art: 'coffee',
      image: '/assets/images/BUTTERSCOTCH LATTE.png',
      desc: 'Paduan espresso arabika-robusta pilihan, susu segar, dan manis legit saus butterscotch.',
      aroma: 'Kopi karamel & mentega manis',
      texture: 'Halus menyegarkan',
      pairing: 'Golden Butter Croissant'
    },
    {
      id: 'lychee-tea',
      name: 'Ice Lychee Tea',
      category: 'beverage',
      categoryLabel: "Kopi'O & Minuman",
      price: 20000,
      badge: 'Segar',
      badgeHot: false,
      art: 'tea',
      image: '/assets/images/ICE LYCHEE TEA.png',
      desc: 'Seduhan teh melati dingin dengan kesegaran buah leci manis untuk melepas dahaga di perjalanan.',
      aroma: 'Teh floral & leci tropis',
      texture: 'Ringan & menyegarkan',
      pairing: 'Savory Beef Pastry'
    },
    {
      id: 'chocolate-brown-sugar',
      name: 'Chocolate Brown Sugar',
      category: 'beverage',
      categoryLabel: "Kopi'O & Minuman",
      price: 23000,
      badge: 'Non-Coffee',
      badgeHot: false,
      art: 'coffee',
      image: '/assets/images/CHCOCOLATE BROWN SUGAR.png',
      desc: 'Cokelat pekat premium dengan swirl gula aren Nusantara dan susu creamy — favorit segala usia.',
      aroma: 'Kakao pekat & gula aren',
      texture: 'Kental lembut',
      pairing: "Roti'O Signature Coffee Bun"
    },
    {
      id: 'ice-cream-mix',
      name: "Roti'O Ice Cream Mix Vanilla Chocolate",
      category: 'dessert',
      categoryLabel: 'Ice Cream & Dessert',
      price: 15000,
      badge: 'Favorit',
      badgeHot: true,
      art: 'icecream',
      image: '/assets/images/ROTIO ICE CREAM MIX VANILLA CHOCOLATE.png',
      desc: 'Perpaduan es krim lembut dua rasa favorit, vanila creamy dan cokelat klasik yang menyegarkan.',
      aroma: 'Vanila & cokelat susu',
      texture: 'Lembut lumer di mulut',
      pairing: "Crombo'O Choco Hazelnut"
    },
    {
      id: 'sundae-boba',
      name: 'Rainbow Boba Sundae',
      category: 'dessert',
      categoryLabel: 'Ice Cream & Dessert',
      price: 18000,
      badge: 'Manis Dingin',
      badgeHot: true,
      art: 'icecream',
      image: '/assets/images/RAINBOW BOBA SUNDAE.png',
      desc: 'Soft ice cream vanilla-cokelat lembut dengan taburan boba kenyal warna-warni yang menyegarkan.',
      aroma: 'Vanila susu & cokelat',
      texture: 'Lembut dingin & kenyal',
      pairing: 'Golden Butter Croissant'
    },
    {
      id: 'ice-cream-cone',
      name: 'Ice Cream Cone',
      category: 'dessert',
      categoryLabel: 'Ice Cream & Dessert',
      price: 10000,
      badge: 'Renyah',
      badgeHot: false,
      art: 'icecream',
      image: '/assets/images/ICE CREAM CONE.png',
      desc: 'Es krim lembut vanila-cokelat dalam balutan cone renyah yang praktis dinikmati kapan saja.',
      aroma: 'Vanila manis & wafer panggang',
      texture: 'Creamy dingin & cone renyah',
      pairing: "Roti'O Signature Coffee Bun"
    }
  ];

  const MENU_ITEMS =
    Array.isArray(window.ROTIO_MENU_ITEMS) && window.ROTIO_MENU_ITEMS.length > 0
      ? window.ROTIO_MENU_ITEMS
      : DEFAULT_MENU_ITEMS;

  const OUTLETS = [
    {
      id: 'st-gambir',
      name: 'Stasiun Gambir — Pintu Selatan',
      city: 'Jakarta Pusat',
      type: 'Stasiun',
      address: 'Area Keberangkatan Selatan Stasiun Gambir, Jl. Medan Merdeka Timur',
      hours: '05.30 – 22.00 WIB',
      lat: -6.1767,
      lng: 106.8306
    },
    {
      id: 'soetta-t3',
      name: 'Bandara Soekarno-Hatta Terminal 3',
      city: 'Tangerang',
      type: 'Bandara',
      address: 'Area Keberangkatan Domestik Gate 3, Terminal 3 Ultimate',
      hours: '04.30 – 23.00 WIB',
      lat: -6.1186,
      lng: 106.6634
    },
    {
      id: 'st-kota',
      name: 'Stasiun Kota (Gerai Pertama 2012)',
      city: 'Jakarta Barat',
      type: 'Stasiun',
      address: 'Hall Utama Stasiun Jakarta Kota, Pinangsia, Taman Sari',
      hours: '06.00 – 21.30 WIB',
      lat: -6.1376,
      lng: 106.8146
    },
    {
      id: 'grand-indo',
      name: 'Grand Indonesia Mall — Lower Ground',
      city: 'Jakarta Pusat',
      type: 'Mal',
      address: 'West Mall Lantai LG, Jl. M.H. Thamrin No.1',
      hours: '10.00 – 22.00 WIB',
      lat: -6.1951,
      lng: 106.8209
    },
    {
      id: 'rscm',
      name: 'RSUPN Dr. Cipto Mangunkusumo',
      city: 'Jakarta Pusat',
      type: 'Rumah Sakit',
      address: 'Area Lobby Utama RSCM Kencana, Jl. Diponegoro No.71',
      hours: '07.00 – 21.00 WIB',
      lat: -6.1972,
      lng: 106.8473
    },
    {
      id: 'st-bandung',
      name: 'Stasiun Bandung — Hall Utara',
      city: 'Bandung',
      type: 'Stasiun',
      address: 'Jl. Kebon Kawung No.43, Pasir Kaliki, Cicendo',
      hours: '05.30 – 22.00 WIB',
      lat: -6.9126,
      lng: 107.6024
    },
    {
      id: 'st-semarang',
      name: 'Stasiun Semarang Tawang',
      city: 'Semarang',
      type: 'Stasiun',
      address: 'Jl. Taman Tawang No.1, Tanjung Mas, Semarang Utara',
      hours: '05.30 – 22.00 WIB',
      lat: -6.9647,
      lng: 110.4278
    },
    {
      id: 'st-tugu',
      name: 'Stasiun Tugu Yogyakarta',
      city: 'Yogyakarta',
      type: 'Stasiun',
      address: 'Jl. Margo Utomo No.1, Sosromenduran, Gedong Tengen',
      hours: '05.30 – 22.00 WIB',
      lat: -7.7892,
      lng: 110.3635
    },
    {
      id: 'tunjungan-plaza',
      name: 'Tunjungan Plaza 3 Surabaya',
      city: 'Surabaya',
      type: 'Mal',
      address: 'Lantai LG Jl. Jenderal Basuki Rachmat No.8-12',
      hours: '10.00 – 22.00 WIB',
      lat: -7.2624,
      lng: 112.7392
    },
    {
      id: 'bandara-ngurah-rai',
      name: 'Bandara Internasional I Gusti Ngurah Rai',
      city: 'Badung / Bali',
      type: 'Bandara',
      address: 'Area Keberangkatan Domestik, Tuban, Kuta, Bali',
      hours: '05.00 – 23.00 WITA',
      lat: -8.7467,
      lng: 115.1668
    },
    {
      id: 'banda-aceh',
      name: 'Suzuya Mall Banda Aceh',
      city: 'Banda Aceh',
      type: 'Mal',
      address: 'Jl. Teuku Umar, Seutui, Kec. Baiturrahman, Banda Aceh',
      hours: '10.00 – 22.00 WIB',
      lat: 5.5432,
      lng: 95.3175
    },
    {
      id: 'kualanamu',
      name: 'Bandara Internasional Kualanamu',
      city: 'Medan / Deli Serdang',
      type: 'Bandara',
      address: 'Lantai 2 Area Check-in Domestik Bandara Kualanamu',
      hours: '05.00 – 22.30 WIB',
      lat: 3.6422,
      lng: 98.8853
    },
    {
      id: 'pekanbaru',
      name: 'SKA Mall Pekanbaru',
      city: 'Pekanbaru',
      type: 'Mal',
      address: 'Jl. Soekarno-Hatta, Delima, Kec. Tampan, Pekanbaru',
      hours: '10.00 – 22.00 WIB',
      lat: 0.4987,
      lng: 101.4184
    },
    {
      id: 'padang',
      name: 'Bandara Internasional Minangkabau',
      city: 'Padang',
      type: 'Bandara',
      address: 'Terminal Penumpang Bandara Minangkabau, Padang Pariaman',
      hours: '05.30 – 22.00 WIB',
      lat: -0.7868,
      lng: 100.2806
    },
    {
      id: 'palembang',
      name: 'Palembang Icon Mall',
      city: 'Palembang',
      type: 'Mal',
      address: 'Jl. POM IX, Lorok Pakjo, Ilir Barat I, Palembang',
      hours: '10.00 – 22.00 WIB',
      lat: -2.9765,
      lng: 104.7429
    },
    {
      id: 'pontianak',
      name: 'Ayani Mega Mall Pontianak',
      city: 'Pontianak',
      type: 'Mal',
      address: 'Jl. Jenderal Ahmad Yani No.4, Pontianak Selatan',
      hours: '10.00 – 22.00 WIB',
      lat: -0.0518,
      lng: 109.3461
    },
    {
      id: 'banjarmasin',
      name: 'Duta Mall Banjarmasin',
      city: 'Banjarmasin',
      type: 'Mal',
      address: 'Jl. Ahmad Yani KM 2, Sungai Baru, Banjarmasin Tengah',
      hours: '10.00 – 22.00 WITA',
      lat: -3.3237,
      lng: 114.6025
    },
    {
      id: 'balikpapan',
      name: 'Bandara Sultan Aji Muhammad Sulaiman Sepinggan',
      city: 'Balikpapan',
      type: 'Bandara',
      address: 'Area Keberangkatan Bandara Sepinggan, Balikpapan Selatan',
      hours: '05.00 – 22.30 WITA',
      lat: -1.2683,
      lng: 116.8945
    },
    {
      id: 'makassar',
      name: 'Bandara Internasional Sultan Hasanuddin',
      city: 'Makassar',
      type: 'Bandara',
      address: 'Terminal Keberangkatan Bandara Sultan Hasanuddin, Maros',
      hours: '05.00 – 23.00 WITA',
      lat: -5.0616,
      lng: 119.5540
    },
    {
      id: 'manado',
      name: 'Manado Town Square',
      city: 'Manado',
      type: 'Mal',
      address: 'Jl. Piere Tendean Boulevard, Sario, Manado',
      hours: '10.00 – 22.00 WITA',
      lat: 1.4748,
      lng: 124.8328
    },
    {
      id: 'kendari',
      name: 'The Park Kendari',
      city: 'Kendari',
      type: 'Mal',
      address: 'Jl. Brigjen M. Yoenoes, Bende, Kec. Kadia, Kendari',
      hours: '10.00 – 22.00 WITA',
      lat: -3.9912,
      lng: 122.5149
    },
    {
      id: 'kupang',
      name: 'Lippo Plaza Kupang',
      city: 'Kupang',
      type: 'Mal',
      address: 'Jl. Veteran No.1, Fatululi, Kec. Oebobo, Kupang',
      hours: '10.00 – 22.00 WITA',
      lat: -10.1632,
      lng: 123.6012
    },
    {
      id: 'ambon',
      name: 'Ambon City Center',
      city: 'Ambon',
      type: 'Mal',
      address: 'Jl. Wolter Monginsidi, Passo, Baguala, Ambon',
      hours: '10.00 – 22.00 WIT',
      lat: -3.6352,
      lng: 128.2358
    },
    {
      id: 'jayapura',
      name: 'Mall Jayapura',
      city: 'Jayapura',
      type: 'Mal',
      address: 'Jl. Sam Ratulangi APO, Bhayangkara, Jayapura Utara',
      hours: '10.00 – 22.00 WIT',
      lat: -2.5337,
      lng: 140.7082
    }
  ];

  const state = {
    category: 'all',
    search: ''
  };

  const menuGrid = document.getElementById('menuGrid');
  const menuEmptyState = document.getElementById('menuEmptyState');
  const menuSearchInput = document.getElementById('menuSearchInput');
  const categoryTabs = document.querySelectorAll('.tab-btn[data-category]');
  const resetMenuFilterBtn = document.getElementById('resetMenuFilterBtn');

  const outletGrid = document.getElementById('outletGrid');
  const outletSearchInput = document.getElementById('outletSearchInput');
  const outletTypeSelect = document.getElementById('outletTypeSelect');
  const outletMapEl = document.getElementById('outletMap');
  const resetMapBtn = document.getElementById('resetMapBtn');

  let outletMap = null;
  let outletMarkerLayer = null;
  const outletMarkerById = new Map();

  const productModal = document.getElementById('productModal');
  const modalBody = document.getElementById('modalBody');
  const closeModalBtn = document.getElementById('closeModalBtn');

  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileNav = document.getElementById('mobileNav');
  const siteHeader = document.getElementById('siteHeader');
  const backToTopBtn = document.getElementById('backToTopBtn');
  const heroVisualBox = document.getElementById('heroVisualBox');

  function formatIDR(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
  }

  function getIllustrationSVG(type) {
    switch (type) {
      case 'bun':
        return `
          <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="80" cy="112" rx="60" ry="14" fill="#3A1F14" fill-opacity="0.14"/>
            <path d="M26 88C26 52 50 30 80 30C110 30 134 52 134 88C134 103 116 112 80 112C44 112 26 103 26 88Z" fill="#9E511E" stroke="#3A1F14" stroke-width="2.5"/>
            <path d="M38 74C42 46 60 36 80 36C100 36 118 48 122 72C102 64 90 70 80 68C68 65 54 66 38 74Z" fill="#DF8F44"/>
            <path d="M52 56C66 44 94 44 108 56" stroke="#FCE0AA" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M62 24C58 14 68 10 64 2M82 22C78 12 88 8 84 0M100 24C96 14 106 10 102 2" stroke="#8C4A1F" stroke-width="2.2" stroke-linecap="round" opacity="0.55"/>
          </svg>`;
      case 'crombo':
        return `
          <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="80" cy="114" rx="54" ry="12" fill="#3A1F14" fill-opacity="0.15"/>
            <circle cx="80" cy="70" r="42" fill="#D5873B" stroke="#3A1F14" stroke-width="2.5"/>
            <circle cx="80" cy="70" r="30" stroke="#9C4E1B" stroke-width="2" stroke-dasharray="6 4"/>
            <path d="M44 54C56 36 104 36 116 54C110 72 96 66 80 72C64 78 52 70 44 54Z" fill="#4A2413"/>
          </svg>`;
      case 'croissant':
        return `
          <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="80" cy="112" rx="58" ry="12" fill="#3A1F14" fill-opacity="0.14"/>
            <path d="M24 92C26 60 54 38 80 38C106 38 134 60 136 92C122 102 108 92 98 86C88 80 72 80 62 86C52 92 38 102 24 92Z" fill="#DFA04B" stroke="#3A1F14" stroke-width="2.5"/>
            <path d="M58 43L52 88M80 38V82M102 43L108 88" stroke="#8C4A1F" stroke-width="2.2" stroke-linecap="round"/>
          </svg>`;
      case 'pastry':
        return `
          <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="80" cy="112" rx="58" ry="12" fill="#3A1F14" fill-opacity="0.14"/>
            <rect x="30" y="46" width="100" height="58" rx="14" fill="#E39D46" stroke="#3A1F14" stroke-width="2.5"/>
            <path d="M44 46L62 104M72 46L90 104M100 46L118 104" stroke="#9A4E1A" stroke-width="2.5" stroke-linecap="round"/>
          </svg>`;
      case 'coffee':
        return `
          <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="80" cy="122" rx="36" ry="8" fill="#3A1F14" fill-opacity="0.14"/>
            <path d="M52 38H108L100 116C99.5 119 97 121 94 121H66C63 121 60.5 119 60 116L52 38Z" fill="#FFFDF8" stroke="#3A1F14" stroke-width="2.5"/>
            <path d="M56 58H104L99 114H61L56 58Z" fill="#B87A4B"/>
            <path d="M58 84C68 78 92 92 101 82L99 114H61L58 84Z" fill="#5A2B16"/>
            <path d="M88 12L80 54" stroke="#FFB800" stroke-width="5" stroke-linecap="round"/>
          </svg>`;
      case 'tea':
        return `
          <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="80" cy="122" rx="36" ry="8" fill="#3A1F14" fill-opacity="0.14"/>
            <path d="M52 38H108L100 116C99.5 119 97 121 94 121H66C63 121 60.5 119 60 116L52 38Z" fill="#FFFDF8" stroke="#3A1F14" stroke-width="2.5"/>
            <path d="M55 52H105L99 115H61L55 52Z" fill="#E39A48" opacity="0.88"/>
            <path d="M88 12L80 56" stroke="#3A1F14" stroke-width="4.5" stroke-linecap="round"/>
          </svg>`;
      default:
        return `
          <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="80" cy="122" rx="34" ry="8" fill="#3A1F14" fill-opacity="0.14"/>
            <path d="M54 74H106L98 118H62L54 74Z" fill="#FFB800" stroke="#3A1F14" stroke-width="2.5"/>
            <path d="M56 74C56 54 68 44 80 44C92 44 104 54 104 74" fill="#FFF6DE" stroke="#3A1F14" stroke-width="2.5"/>
          </svg>`;
    }
  }

  function renderMedia(item) {
    if (item.image) {
      return `<img src="${item.image}" alt="${item.name}" loading="lazy" />`;
    }
    return getIllustrationSVG(item.art);
  }

  function renderMenu() {
    if (!menuGrid) return;

    const query = state.search.trim().toLowerCase();
    const filtered = MENU_ITEMS.filter((item) => {
      const matchesCat = state.category === 'all' || item.category === state.category;
      const matchesQuery =
        !query ||
        item.name.toLowerCase().includes(query) ||
        item.desc.toLowerCase().includes(query) ||
        item.categoryLabel.toLowerCase().includes(query);
      return matchesCat && matchesQuery;
    });

    if (filtered.length === 0) {
      menuGrid.innerHTML = '';
      if (menuEmptyState) menuEmptyState.hidden = false;
      return;
    }

    if (menuEmptyState) menuEmptyState.hidden = true;
    menuGrid.innerHTML = filtered
      .map(
        (item, index) => `
      <article class="menu-card animate-in" style="animation-delay: ${Math.min(index * 45, 280)}ms;">
        <div class="menu-card-media">
          <span class="menu-badge ${item.badgeHot ? 'badge-hot' : ''}">${item.badge}</span>
          ${renderMedia(item)}
        </div>
        <div class="menu-card-body">
          <span class="menu-category-label">${item.categoryLabel}</span>
          <h3 class="menu-card-title">${item.name}</h3>
          <p class="menu-card-desc">${item.desc}</p>
          <div class="menu-card-footer">
            <strong class="menu-price">${formatIDR(item.price)}</strong>
            <div class="menu-card-actions">
              <button type="button" class="btn btn-primary btn-sm" data-detail-id="${item.id}">Detail Produk</button>
            </div>
          </div>
        </div>
      </article>`
      )
      .join('');
  }

  function initOutletMap() {
    if (!outletMapEl || typeof window.L === 'undefined') return;

    outletMap = window.L.map(outletMapEl, {
      center: [-2.2, 117.5],
      zoom: 5,
      scrollWheelZoom: false
    });

    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(outletMap);

    outletMarkerLayer = window.L.layerGroup().addTo(outletMap);
  }

  function createRotioMapIcon() {
    const logoUrl = window.ROTIO_LOGO_URL || '/assets/images/logo.png';
    return window.L.divIcon({
      className: '',
      html: `<div class="rotio-map-pin"><img src="${logoUrl}" alt="Roti'O" /></div>`,
      iconSize: [34, 34],
      iconAnchor: [17, 17],
      popupAnchor: [0, -18]
    });
  }

  function renderOutletMapMarkers(outlets) {
    if (!outletMap || !outletMarkerLayer) return;

    outletMarkerLayer.clearLayers();
    outletMarkerById.clear();

    const pinIcon = createRotioMapIcon();

    outlets.forEach((o) => {
      const marker = window.L.marker([o.lat, o.lng], { icon: pinIcon });
      marker.bindPopup(`
        <div style="min-width:190px;">
          <strong style="display:block;font-size:0.95rem;color:#3a1f14;margin-bottom:4px;">${o.name}</strong>
          <span style="display:inline-block;background:#fff5d6;color:#3a1f14;font-weight:700;font-size:0.72rem;padding:2px 8px;border-radius:999px;margin-bottom:6px;">${o.type} • ${o.city}</span>
          <p style="margin:0 0 6px;font-size:0.8rem;color:#6f5243;">${o.address}</p>
          <small style="font-weight:700;color:#1b7f4b;">🕒 ${o.hours}</small>
        </div>
      `);
      marker.addTo(outletMarkerLayer);
      outletMarkerById.set(o.id, marker);
    });
  }

  function renderOutlets() {
    if (!outletGrid || !outletSearchInput || !outletTypeSelect) return;

    const query = outletSearchInput.value.trim().toLowerCase();
    const typeFilter = outletTypeSelect.value;

    const filtered = OUTLETS.filter((o) => {
      const matchesType = typeFilter === 'all' || o.type === typeFilter;
      const matchesSearch =
        !query ||
        o.name.toLowerCase().includes(query) ||
        o.city.toLowerCase().includes(query) ||
        o.address.toLowerCase().includes(query);
      return matchesType && matchesSearch;
    });

    renderOutletMapMarkers(filtered);

    if (filtered.length === 0) {
      outletGrid.innerHTML = `<div class="empty-state" style="grid-column: 1/-1"><p>Tidak ada gerai yang cocok di daftar contoh. Coba kata kunci kota lain seperti <strong>Jakarta</strong>, <strong>Bandung</strong>, atau <strong>Surabaya</strong>.</p></div>`;
      return;
    }

    outletGrid.innerHTML = filtered
      .map(
        (o, index) => `
      <article class="outlet-card animate-in" style="animation-delay: ${Math.min(index * 30, 240)}ms;">
        <div class="outlet-top">
          <span class="outlet-type">${o.type}</span>
          <span class="outlet-status">● Buka • Oven Aktif</span>
        </div>
        <h3>${o.name}</h3>
        <p>${o.address} — <strong>${o.city}</strong></p>
        <div class="outlet-footer">
          <span>🕒 ${o.hours}</span>
          <button type="button" class="btn btn-ghost btn-sm" data-focus-outlet="${o.id}">Lihat di Peta</button>
        </div>
      </article>`
      )
      .join('');
  }

  function openModal(itemId) {
    if (!productModal || !modalBody) return;
    const item = MENU_ITEMS.find((m) => m.id === itemId);
    if (!item) return;

    modalBody.innerHTML = `
      <div class="modal-art">${renderMedia(item)}</div>
      <span class="menu-category-label">${item.categoryLabel}</span>
      <h3 id="modalTitle" class="section-title" style="font-size:1.55rem;margin-bottom:0.5rem;">${item.name}</h3>
      <p style="color:var(--text-muted);margin-top:0;">${item.desc}</p>
      <div class="sensory-pills">
        <span>Aroma: ${item.aroma}</span>
        <span>Tekstur: ${item.texture}</span>
        <span>Pas dengan: ${item.pairing}</span>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding-top:1rem;border-top:1px solid var(--border-warm);">
        <strong style="font-size:1.3rem;color:var(--coffee-900);">${formatIDR(item.price)}</strong>
        <a href="#gerai" class="btn btn-primary" id="modalOutletsBtn">Lihat Lokasi Gerai</a>
      </div>
    `;
    productModal.classList.add('is-open');
    productModal.setAttribute('aria-hidden', 'false');
  }

  function openGalleryModal(src, title, desc) {
    if (!productModal || !modalBody) return;
    modalBody.innerHTML = `
      <div style="text-align:center;">
        <img src="${src}" alt="${title}" style="max-height:360px;width:100%;object-fit:contain;border-radius:14px;background:var(--cream-100);padding:0.5rem;margin-bottom:1rem;" />
        <h3 id="modalTitle" class="section-title" style="font-size:1.35rem;margin-bottom:0.4rem;">${title}</h3>
        <p style="color:var(--text-muted);margin:0;">${desc || ''}</p>
      </div>
    `;
    productModal.classList.add('is-open');
    productModal.setAttribute('aria-hidden', 'false');
  }

  function closeModal() {
    if (!productModal) return;
    productModal.classList.remove('is-open');
    productModal.setAttribute('aria-hidden', 'true');
  }

  function initShowcaseSlider() {
    const slider = document.getElementById('showcaseSlider');
    const track = document.getElementById('showcaseTrack');
    const prevBtn = document.getElementById('showcasePrevBtn');
    const nextBtn = document.getElementById('showcaseNextBtn');
    const dots = document.querySelectorAll('#showcaseDots .showcase-dot');
    if (!slider || !track) return;

    const slides = track.querySelectorAll('.showcase-slide');
    const total = slides.length;
    if (total === 0) return;

    let currentIndex = 0;
    let autoTimer = null;

    function pauseAllVideos() {
      track.querySelectorAll('video').forEach((v) => {
        if (!v.paused) v.pause();
      });
    }

    function goToSlide(index) {
      pauseAllVideos();
      currentIndex = ((index % total) + total) % total;
      track.style.transform = `translateX(-${currentIndex * 100}%)`;
      dots.forEach((dot, idx) => dot.classList.toggle('active', idx === currentIndex));
    }

    function startAutoPlay() {
      stopAutoPlay();
      if (total <= 1) return;
      autoTimer = setInterval(() => {
        const activeVideo = slides[currentIndex]?.querySelector('video');
        if (activeVideo && !activeVideo.paused) return;
        goToSlide(currentIndex + 1);
      }, 6000);
    }

    function stopAutoPlay() {
      if (autoTimer) {
        clearInterval(autoTimer);
        autoTimer = null;
      }
    }

    if (prevBtn) prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));

    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        goToSlide(Number(dot.dataset.slideTo));
      });
    });

    slider.addEventListener('mouseenter', stopAutoPlay);
    slider.addEventListener('mouseleave', startAutoPlay);

    startAutoPlay();
  }

  function initScrollReveal() {
    const selectors = [
      '.hero-content',
      '.hero-visual',
      '.section-header-row',
      '.section-header-center',
      '.yellow-bag-showcase',
      '.pillar-card',
      '.news-card',
      '.gallery-card',
      '.showcase-slider',
      '.profile-card',
      '.inquiry-box'
    ];

    const targets = document.querySelectorAll(selectors.join(','));
    if (!targets.length) return;

    targets.forEach((el, idx) => {
      el.setAttribute('data-reveal', '');
      const delay = (idx % 4) * 70;
      el.style.setProperty('--reveal-delay', `${delay}ms`);
    });

    if (!('IntersectionObserver' in window)) {
      targets.forEach((el) => el.classList.add('is-revealed'));
      return;
    }

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
    );

    targets.forEach((el) => observer.observe(el));
  }

  function initCountUpStats() {
    const stats = document.querySelectorAll('.hero-stats .stat-item strong');
    if (!stats.length) return;

    stats.forEach((el) => {
      const raw = el.textContent.trim();
      const match = raw.match(/^([\d.,]+)(.*)$/);
      if (!match) return;

      const numericStr = match[1];
      const suffix = match[2] || '';
      const hasDotThousand = numericStr.includes('.');
      const target = parseInt(numericStr.replace(/\D/g, ''), 10);
      if (!Number.isFinite(target) || target <= 0) return;

      const duration = 900;
      const startTime = performance.now();

      function tick(now) {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.max(1, Math.round(target * eased));
        el.textContent = (hasDotThousand ? current.toLocaleString('id-ID') : String(current)) + suffix;
        if (progress < 1) {
          requestAnimationFrame(tick);
        } else {
          el.textContent = raw;
        }
      }

      requestAnimationFrame(tick);
    });
  }

  function initHeroParallax() {
    if (!heroVisualBox || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    heroVisualBox.addEventListener('mousemove', (e) => {
      const rect = heroVisualBox.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      heroVisualBox.style.transform = `perspective(900px) rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 5).toFixed(2)}deg)`;
    });

    heroVisualBox.addEventListener('mouseleave', () => {
      heroVisualBox.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg)';
    });
  }

  categoryTabs.forEach((btn) => {
    btn.addEventListener('click', () => {
      categoryTabs.forEach((b) => {
        b.classList.remove('active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-selected', 'true');
      state.category = btn.dataset.category;
      renderMenu();
    });
  });

  if (menuSearchInput) {
    menuSearchInput.addEventListener('input', (e) => {
      state.search = e.target.value;
      renderMenu();
    });
  }

  if (resetMenuFilterBtn) {
    resetMenuFilterBtn.addEventListener('click', () => {
      state.search = '';
      state.category = 'all';
      if (menuSearchInput) menuSearchInput.value = '';
      categoryTabs.forEach((b, idx) => {
        b.classList.toggle('active', idx === 0);
        b.setAttribute('aria-selected', idx === 0 ? 'true' : 'false');
      });
      renderMenu();
    });
  }

  if (outletSearchInput) outletSearchInput.addEventListener('input', renderOutlets);
  if (outletTypeSelect) outletTypeSelect.addEventListener('change', renderOutlets);

  if (resetMapBtn) {
    resetMapBtn.addEventListener('click', () => {
      if (outletMap) {
        outletMap.flyTo([-2.2, 117.5], 5, { duration: 0.8 });
        outletMap.closePopup();
      }
    });
  }

  document.addEventListener('click', (e) => {
    const focusOutletBtn = e.target.closest('[data-focus-outlet]');
    if (focusOutletBtn && outletMap) {
      const outletId = focusOutletBtn.dataset.focusOutlet;
      const outlet = OUTLETS.find((o) => o.id === outletId);
      const marker = outletMarkerById.get(outletId);
      if (outlet && outletMapEl) {
        outletMapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        outletMap.flyTo([outlet.lat, outlet.lng], 13, { duration: 0.9 });
        if (marker) {
          setTimeout(() => marker.openPopup(), 450);
        }
      }
      return;
    }

    const detailBtn = e.target.closest('[data-detail-id]');
    if (detailBtn) {
      openModal(detailBtn.dataset.detailId);
      return;
    }

    const outletsBtn = e.target.closest('#modalOutletsBtn');
    if (outletsBtn) {
      closeModal();
      return;
    }

    const galleryTrigger = e.target.closest('[data-gallery-preview]');
    if (galleryTrigger) {
      openGalleryModal(
        galleryTrigger.dataset.galleryPreview,
        galleryTrigger.dataset.galleryTitle || '',
        galleryTrigger.dataset.galleryDesc || ''
      );
    }
  });

  if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
  if (productModal) {
    productModal.addEventListener('click', (e) => {
      if (e.target === productModal) closeModal();
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeModal();
    }
  });

  if (mobileMenuBtn && mobileNav) {
    mobileMenuBtn.addEventListener('click', () => {
      const isHidden = mobileNav.hidden;
      mobileNav.hidden = !isHidden;
      mobileMenuBtn.setAttribute('aria-expanded', String(isHidden));
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        mobileNav.hidden = true;
        mobileMenuBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  window.addEventListener('scroll', () => {
    if (siteHeader) {
      siteHeader.classList.toggle('scrolled', window.scrollY > 12);
    }
    if (backToTopBtn) {
      backToTopBtn.classList.toggle('is-visible', window.scrollY > 360);
    }
  });

  renderMenu();
  initShowcaseSlider();
  initOutletMap();
  renderOutlets();
  initScrollReveal();
  initCountUpStats();
  initHeroParallax();
})();
