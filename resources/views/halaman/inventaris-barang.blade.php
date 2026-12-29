@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventaris Barang — SaprasROW UNIROW Tuban</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'navy': '#173B70',
        'on-navy': '#FFFFFF',
        'primary': '#2563EB',
        'on-primary': '#FFFFFF',
        'light-blue': '#EFF6FF',
        'on-light-blue': '#173B70',
        'background': '#F8FAFC',
        'on-background': '#334155',
        'surface': '#FFFFFF',
        'on-surface': '#334155',
        'surface-container': '#F1F5F9',
        'on-surface-variant': '#475569',
        'outline': '#CBD5E1',
        'outline-variant': '#E2E8F0',
        'success': '#15803D',
        'on-success': '#FFFFFF',
        'success-container': '#DCFCE7',
        'on-success-container': '#15803D',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#B45309',
        'danger': '#B91C1C',
        'on-danger': '#FFFFFF',
        'danger-container': '#FEE2E2',
        'on-danger-container': '#B91C1C',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '40px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Inter"', 'sans-serif'],
        'headline': ['"Inter"', 'sans-serif'],
        'title': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
        'mono': ['"JetBrains Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '-0.15px', fontWeight: '600' }],
        'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
        'label-sm': ['12px', { lineHeight: '14px', letterSpacing: '0.2px', fontWeight: '500' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
      box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-background text-on-background font-body antialiased">

  <div class="min-h-[1024px] flex flex-col lg:flex-row" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Sidebar Admin Desktop & Tablet -->
    <aside id="admin-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg transition-all duration-surface-enter" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <div class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm min-w-0">
            <div class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">apartment</span>
            </div>
            <div class="sidebar-label flex flex-col min-w-0">
              <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Admin Sarpras</span>
            </div>
          </div>
          <button type="button" onclick="toggleAdminSidebar()" aria-label="Lipat atau bentangkan sidebar" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20 shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu_open</span>
          </button>
        </div>

                <nav aria-label="Navigasi utama Admin Sarpras" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-admin" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Dashboard</span>
          </a>
          <a href="/manajemen-permohonan" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">fact_check</span>
              <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Manajemen Permohonan</span>
            </span>
            <span class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-warning-container text-on-warning-container tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">7</span>
            </span>
          </a>
          <a href="/kalender-reservasi-ruangan" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">calendar_month</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Kalender Reservasi</span>
          </a>
          <a href="/inventaris-barang" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">warehouse</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Inventaris Barang</span>
          </a>
          <a href="/manajemen-qr-code" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">qr_code_2</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">QR &amp; Transaksi</span>
          </a>
          <a href="/dashboard-pengembalian" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">assignment_return</span>
              <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Pengembalian</span>
            </span>
            <span class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-danger-container text-on-danger-container tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">3</span>
            </span>
          </a>
          <a href="/dashboard-pemeliharaan" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">build</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Pemeliharaan</span>
          </a>
          <a href="/dashboard-manajemen-pengguna" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">group</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Manajemen Pengguna</span>
          </a>
          <a href="/jadwal-fasilitas" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">event_available</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Jadwal Fasilitas</span>
          </a>
          <a href="/dashboard-laporan-analitik" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">assessment</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Laporan &amp; Analitik</span>
          </a>
          <a href="/login" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">logout</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Keluar</span>
          </a>
        </nav>
      </div>

      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Admin Sarpras</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan: Topbar + Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar Terpadu -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).showModal()" aria-label="Buka menu navigasi admin" class="md:hidden p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
          </button>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Inventaris Barang</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Inventaris Barang</span>
          </div>
        </div>

        <form data-component-id="searchbar-standard" data-component-type="searchbar" data-component-variant="standard" role="search" class="hidden lg:flex relative items-center w-80" onsubmit="return false;">
          <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3" aria-hidden="true">search</span>
          <input type="search" id="topbar-search" oninput="syncSearch(this.value)" aria-label="Cari kode atau nama barang" placeholder="Cari kode atau nama barang..." class="w-full rounded border border-outline bg-background pl-10 pr-gutter-md py-gutter-xs text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
        </form>

        <div class="flex items-center gap-gutter-sm">
          <button type="button" onclick="showToast(&#39;22 unit barang sedang dalam pemeliharaan berkala.&#39;)" aria-label="Notifikasi admin" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container hover:text-navy">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
          </button>

          <div data-component-id="dropdown-menu-standard" data-component-type="dropdown-menu" data-component-variant="standard" class="relative">
            <button type="button" onclick="var m=document.getElementById(&#39;admin-account-menu&#39;); m.hidden=!m.hidden;" aria-haspopup="true" aria-expanded="false" aria-controls="admin-account-menu" class="inline-flex items-center gap-gutter-xs rounded px-gutter-xs py-gutter-xs hover:bg-surface-container">
              <div class="w-8 h-8 rounded-full bg-navy text-on-navy flex items-center justify-center shrink-0">
                <span data-design-text-token="label-md" class="font-label text-label-md">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
              </div>
              <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md text-on-surface">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
              <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">expand_more</span>
            </button>
            <ul role="menu" id="admin-account-menu" hidden class="absolute right-0 mt-gutter-xs w-48 bg-surface border border-outline-variant rounded-md shadow-lg py-gutter-xs z-30">
              <li role="menuitem" class="px-gutter-md py-gutter-xs hover:bg-surface-container cursor-pointer">
                <a href="/kategori-barang" data-design-text-token="body-md" class="block font-body text-body-md text-on-surface">Kategori Barang</a>
              </li>
              <li role="menuitem" class="px-gutter-md py-gutter-xs hover:bg-surface-container cursor-pointer">
                <a href="/lokasi-penyimpanan" data-design-text-token="body-md" class="block font-body text-body-md text-on-surface">Lokasi Penyimpanan</a>
              </li>
              <li role="separator" class="my-gutter-xs border-t border-outline-variant"></li>
              <li role="menuitem" data-component-variant="destructive" class="px-gutter-md py-gutter-xs hover:bg-danger-container cursor-pointer">
                <a href="/login" data-design-text-token="body-md" class="block font-body text-body-md text-danger">Keluar</a>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Sub-navigasi Data Master & Inventaris -->
          <nav aria-label="Submenu modul inventaris dan data master" class="flex flex-wrap items-center gap-gutter-xs border-b border-outline-variant pb-gutter-sm">
            <a href="/inventaris-barang" aria-current="page" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span>
              <span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span>
            </a>
            <a href="/kategori-barang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline-variant text-on-surface hover:bg-surface-container">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">category</span>
              <span data-design-text-token="label-md" class="font-label text-label-md">Kategori Barang</span>
            </a>
            <a href="/lokasi-penyimpanan" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline-variant text-on-surface hover:bg-surface-container">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
              <span data-design-text-token="label-md" class="font-label text-label-md">Lokasi Penyimpanan</span>
            </a>
          </nav>

          <!-- Header Halaman -->
          <section class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Inventaris Barang</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
                Pusat pengelolaan aset dan perlengkapan kampus UNIROW Tuban beserta status ketersediaan dan kondisi unit.
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
              <button type="button" onclick="toggleFilterPanel()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline text-on-surface hover:bg-surface-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_list</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Filter</span>
              </button>
              <button type="button" onclick="exportInventoryData()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline text-navy hover:bg-light-blue">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Ekspor Data</span>
              </button>
              <a href="/form-tambah-barang" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Tambah Barang</span>
              </a>
            </div>
          </section>

          <!-- 7 Kartu Statistik Ringkasan Inventaris -->
          <section aria-label="Ringkasan statistik inventaris" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-gutter-sm items-stretch">
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jenis Barang</span>
                <span class="material-symbols-outlined text-title-md text-navy" aria-hidden="true">category</span>
              </header>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">42</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Unit</span>
                <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">inventory_2</span>
              </header>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">648</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tersedia</span>
                <span class="material-symbols-outlined text-title-md text-success" aria-hidden="true">check_circle</span>
              </header>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">512</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dipinjam</span>
                <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">local_shipping</span>
              </header>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-primary tabular-nums">94</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Perbaikan</span>
                <span class="material-symbols-outlined text-title-md text-warning" aria-hidden="true">build</span>
              </header>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">22</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Rusak</span>
                <span class="material-symbols-outlined text-title-md text-danger" aria-hidden="true">report_problem</span>
              </header>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">14</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tidak Aktif</span>
                <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">block</span>
              </header>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-on-surface-variant tabular-nums">6</span>
            </article>
          </section>

          <!-- Panel Filter & Pencarian -->
          <section id="filter-panel" class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-gutter-sm items-end">
              <div class="lg:col-span-2 flex flex-col gap-gutter-xs">
                <label for="search-input" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Pencarian</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3" aria-hidden="true">search</span>
                  <input type="search" id="search-input" oninput="applyFilters()" placeholder="Nama atau kode barang..." class="w-full rounded border border-outline bg-background pl-10 pr-gutter-md py-gutter-xs text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                </div>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="filter-kategori" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kategori</label>
                <select id="filter-kategori" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Semua">Semua Kategori</option>
                  <option value="Peralatan Multimedia">Peralatan Multimedia</option>
                  <option value="Peralatan Audio">Peralatan Audio</option>
                  <option value="Peralatan Presentasi">Peralatan Presentasi</option>
                  <option value="Perabot dan Furniture">Perabot dan Furniture</option>
                  <option value="Peralatan Kegiatan">Peralatan Kegiatan</option>
                  <option value="Peralatan Elektronik">Peralatan Elektronik</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="filter-lokasi" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Lokasi</label>
                <select id="filter-lokasi" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Semua">Semua Lokasi</option>
                  <option value="Gudang Utama Sarpras">Gudang Utama Sarpras</option>
                  <option value="Gudang Auditorium">Gudang Auditorium</option>
                  <option value="Lab Komputer Terpadu">Lab Komputer Terpadu</option>
                  <option value="Gudang Kegiatan GKB">Gudang Kegiatan GKB</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="filter-kondisi" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kondisi</label>
                <select id="filter-kondisi" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Semua">Semua Kondisi</option>
                  <option value="Baik">Baik</option>
                  <option value="Perlu Servis">Perlu Servis</option>
                  <option value="Rusak Ringan">Rusak Ringan</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="filter-status" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Status</label>
                <select id="filter-status" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Semua">Semua Status</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Stok Menipis">Stok Menipis</option>
                  <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-xs border-t border-outline-variant">
              <div class="flex items-center gap-gutter-sm">
                <label for="sort-by" data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Urutkan:</label>
                <select id="sort-by" onchange="applyFilters()" class="rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="nama-asc">Nama (A–Z)</option>
                  <option value="stok-desc">Stok Tersedia (Terbanyak)</option>
                  <option value="stok-asc">Stok Tersedia (Tersedikit)</option>
                  <option value="kategori-asc">Kategori (A–Z)</option>
                </select>
              </div>
              <div class="flex items-center gap-gutter-sm">
                <span id="result-count" data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">Menampilkan 6 dari 6 jenis barang</span>
                <button type="button" onclick="resetFilters()" class="px-gutter-sm py-gutter-xs rounded text-primary hover:bg-light-blue">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Reset</span>
                </button>
              </div>
            </div>
          </section>

          <!-- Tabel Inventaris (Desktop) -->
          <section class="hidden lg:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                  <tr>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Barang</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kategori</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Lokasi</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Total</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Tersedia</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Dipinjam</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Perbaikan</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kondisi</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Status</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Aksi</span></th>
                  </tr>
                </thead>
                <tbody id="inventory-tbody" class="divide-y divide-outline-variant"></tbody>
              </table>
            </div>
          </section>

          <!-- Daftar Kartu Inventaris (Mobile & Tablet) -->
          <section id="inventory-cards" class="lg:hidden grid grid-cols-1 md:grid-cols-2 gap-gutter-md"></section>

          <!-- Empty State -->
          <section id="empty-state" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">inventory_2</span>
            <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Barang Tidak Ditemukan</h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant max-w-prose">
              Tidak ada aset inventaris yang sesuai dengan kata kunci atau filter yang dipilih.
            </p>
            <button type="button" onclick="resetFilters()" class="mt-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Tampilkan Semua Barang</span>
            </button>
          </section>

          <!-- Pagination -->
          <nav aria-label="Paginasi tabel inventaris" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm bg-surface border border-outline-variant rounded-md px-gutter-md py-gutter-sm">
            <span id="pagination-info" data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">Halaman 1 dari 7</span>
            <div class="flex items-center gap-gutter-xs">
              <button type="button" onclick="changePage(-1)" class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
                <span data-design-text-token="label-md" class="font-label text-label-md">Sebelumnya</span>
              </button>
              <button type="button" onclick="setPage(1)" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary tabular-nums">
                <span data-design-text-token="label-md" class="font-label text-label-md">1</span>
              </button>
              <button type="button" onclick="setPage(2)" class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container tabular-nums">
                <span data-design-text-token="label-md" class="font-label text-label-md">2</span>
              </button>
              <button type="button" onclick="setPage(3)" class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container tabular-nums">
                <span data-design-text-token="label-md" class="font-label text-label-md">3</span>
              </button>
              <button type="button" onclick="changePage(1)" class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
                <span data-design-text-token="label-md" class="font-label text-label-md">Berikutnya</span>
              </button>
            </div>
          </nav>

        </div>
      </main>
    </div>
  </div>

  <!-- Mobile Admin Drawer -->
  <dialog id="admin-mobile-drawer" class="m-0 p-0 h-full max-h-full w-72 bg-navy text-on-navy backdrop:bg-navy/50">
    <div class="min-h-[1024px] flex flex-col justify-between p-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <div class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <div class="w-9 h-9 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">apartment</span>
            </div>
            <div class="flex flex-col">
              <span data-design-text-token="title-md" class="font-title text-title-md text-on-navy">SaprasROW</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Admin Sarpras</span>
            </div>
          </div>
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
          </button>
        </div>

        <nav aria-label="Navigasi mobile Admin Sarpras" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-admin" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Dashboard</span>
          </a>
          <a href="/manajemen-permohonan" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">fact_check</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Permohonan</span>
          </a>
          <a href="/kalender-reservasi-ruangan" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Kalender Reservasi</span>
          </a>
          <a href="/manajemen-permohonan?status=Sedang+Digunakan" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Peminjaman Aktif</span>
          </a>
          <a href="#pengembalian" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;Modul Pengembalian Admin tersedia pada tahap berikutnya.&#39;); return false;" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment_return</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Pengembalian</span>
          </a>
          <a href="/inventaris-barang" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">warehouse</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span>
          </a>
          <a href="#laporan" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;Modul Laporan Sarpras tersedia pada tahap berikutnya.&#39;); return false;" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">assessment</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Laporan</span>
          </a>
          <a href="#notifikasi" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;22 unit barang sedang dalam pemeliharaan.&#39;); return false;" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Notifikasi</span>
          </a>
          <a href="#pengaturan" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;Modul Pengaturan Sistem tersedia pada tahap berikutnya.&#39;); return false;" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">settings</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Pengaturan</span>
          </a>
        </nav>
      </div>
    </div>
  </dialog>

  <!-- Modal Konfirmasi Nonaktifkan Barang -->
  <dialog id="deactivate-dialog" class="rounded-lg border border-outline-variant bg-surface p-0 shadow-xl w-full max-w-md backdrop:bg-navy/50">
    <div class="p-gutter-lg flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-10 h-10 rounded-full bg-warning-container text-on-warning-container flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">warning</span>
          </div>
          <div class="flex flex-col">
            <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Nonaktifkan Barang</h2>
            <span id="deactivate-code" data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">BRG-MM-001</span>
          </div>
        </div>
        <button type="button" onclick="document.getElementById(&#39;deactivate-dialog&#39;).close()" aria-label="Tutup dialog" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface text-pretty">
        Barang yang memiliki riwayat transaksi tidak dihapus permanen. Status <strong id="deactivate-name">Proyektor</strong> akan diubah menjadi <strong>Tidak Aktif</strong> agar tidak dapat dipinjam lagi.
      </p>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
        <button type="button" onclick="document.getElementById(&#39;deactivate-dialog&#39;).close()" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">Batal</span>
        </button>
        <button type="button" onclick="confirmDeactivate()" class="px-gutter-md py-gutter-xs rounded bg-danger text-on-danger hover:bg-danger/90">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">Nonaktifkan</span>
        </button>
      </div>
    </div>
  </dialog>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script data-stitch-original-script="566ac4b9c8a9d5c0===../../images/proyektor_epson.jpg|||ad281ecad58649e6===../../images/sound_system_mic.jpg|||c01f997f270f11e7===../../images/kamera_tripod.jpg|||05cd074a9c23f198===../../images/tenda_lipat.jpg|||d9497a54c32f4396===../../images/auditorium_unirow.jpg|||a893bf96537e1e62===../../images/ruang_rapat.jpg">
    var inventoryData = [
      {
        kode: 'BRG-MM-001',
        nama: 'Proyektor Epson EB-X500',
        kategori: 'Peralatan Multimedia',
        lokasi: 'Gudang Utama Sarpras',
        total: 12,
        tersedia: 8,
        dipinjam: 2,
        perbaikan: 1,
        kondisi: 'Baik',
        status: 'Aktif',
        gambar: 'https://lh3.googleusercontent.com/aida/ALJJyrDVfJV8TP6RmU2Z_PQMnYuhn3zl0v6yKWdqbPA1tUnMO2d7nESAl1ZF9fU3fLGwRlx4Mf--gyKfLHyPNjN4gXVSK6mz1WLMc8R2whC6Lq6ZCe_Lrsso0Y-RgBVQKNaOuZoptqAQKLFs2m6ENL04-A2YU3MtDsJ2YGySyZFeObzg7MdHcPNTq2kJARySGT-ev0Q3CF6RKGIng9DO8M1KmvDMpctVu0ZEcJT2UuVOjMfC36Sxyqr83Rs_FJ8'
      },
      {
        kode: 'BRG-AU-004',
        nama: 'Sound System & Mikrofon Nirkabel',
        kategori: 'Peralatan Audio',
        lokasi: 'Gudang Auditorium',
        total: 8,
        tersedia: 5,
        dipinjam: 2,
        perbaikan: 1,
        kondisi: 'Baik',
        status: 'Aktif',
        gambar: 'https://lh3.googleusercontent.com/aida/ALJJyrDLTxCJo9SlcC4KqI94q9S-ingUVWjOpq7Q8LCNYfCaeXJ6Hx1eFePIL9IcyWovw3-i0nNXqPnypwsR4fWT4pmWP6qoxoaua6lQ1Hj8HqGnRrFzJIiPXM-15ihvCdZ5mCSetyc0YnZOeGmIi2TexXHWc183CXl0jCekDmmGpNGpKYevpommnbmvkb3b-kYkcUc3Hp9k9-82CYZOmGYglF9SvMNV5BkBHiXxwA_KjB_u4DzhDJZyjo99Hr4'
      },
      {
        kode: 'BRG-MM-009',
        nama: 'Kamera DSLR & Tripod Profesional',
        kategori: 'Peralatan Multimedia',
        lokasi: 'Lab Komputer Terpadu',
        total: 6,
        tersedia: 2,
        dipinjam: 3,
        perbaikan: 1,
        kondisi: 'Perlu Servis',
        status: 'Stok Menipis',
        gambar: 'https://lh3.googleusercontent.com/aida/ALJJyrAFTxN2pE6sDIsSfPU--q1vs6274vTkxV-RQP8MSS3WvC0XuBqHgGTAnhe1TCb_0BwCwb4PYODY__Pl6oD8wRgc4EgzyE-8-TvBGVn4gV7dAI7oSU5oFnfqt8k1gmsJbmb1N3ExH_NvsYhDCpDYKifh54QO31ylduxqcyJw6eARy0_JRD61sqszkiwm8mYMmo0WfSJIOXkt-jPgo7LWteEOKhRMU8I4wcqoWC_dUYNS4N5aYzlaQJJD'
      },
      {
        kode: 'BRG-KG-012',
        nama: 'Tenda Lipat Kegiatan 3x3m',
        kategori: 'Peralatan Kegiatan',
        lokasi: 'Gudang Kegiatan GKB',
        total: 10,
        tersedia: 7,
        dipinjam: 2,
        perbaikan: 1,
        kondisi: 'Baik',
        status: 'Aktif',
        gambar: 'https://lh3.googleusercontent.com/aida/ALJJyrCg006zne9T5_iIkPZ6oUgKonqZp4tt0l90-M5lpMzLENS8RsvZm62U0igtHKuhzbCNdjRVPQu8RV0Y9acvllYwKoUtKZkfVuyGTW_Mc-4KVqejTjOESuQpTEZbo4QvODlN9e0DzQUMToGhtipR4ka1Ruv3QqSEl0AX8VTeNwh4zB8VaNEyvvnjvL9N_jFiAGE_erfLU4EdxYtmjUHjMCEKG8gC3bmnZz3djEKA4Oi5R46BMNU9'
      },
      {
        kode: 'BRG-PR-015',
        nama: 'Kursi Lipat Stainless Aula',
        kategori: 'Perabot dan Furniture',
        lokasi: 'Gudang Auditorium',
        total: 150,
        tersedia: 90,
        dipinjam: 50,
        perbaikan: 10,
        kondisi: 'Baik',
        status: 'Aktif',
        gambar: 'https://lh3.googleusercontent.com/aida/ALJJyrApK50rBSwumIA_cEFASu8guJjkqAI8xwIt5Cks2B_QXJMlU6xsVzbnhbTEddDgI5CgB0r-jwJ0bhUdbf4MpsAVS6STXEd_GwRXHoTyjzMnremhDpaCseDCzVOpdcMtNp2kYZlaVSfx5blGFAwzEA3ayES_l7YQ7SPwZ2IFujaYo6QRxaNBTfRmpWgnRvjWb6t9Ig-BDPbo31VBxSytAVZc5TuJo5gaVZ3GGUmP96JigiEKBCAV6izafbad'
      },
      {
        kode: 'BRG-EL-003',
        nama: 'Kabel Roll 25 Meter Heavy Duty',
        kategori: 'Peralatan Elektronik',
        lokasi: 'Gudang Utama Sarpras',
        total: 14,
        tersedia: 0,
        dipinjam: 0,
        perbaikan: 2,
        kondisi: 'Rusak Ringan',
        status: 'Tidak Aktif',
        gambar: 'https://lh3.googleusercontent.com/aida/ALJJyrBgDuRpDgjygO22_IFgZUyhq6MjzC3owYBUHW6EYjgG_8t7NUYgOQtresEmGpqIVACpt_cLNmGKPya2_1qX_SBXuxmzOjy6J1qoCzXeXbPZH7y8xjjrxRxNTngL6B5brTO5JhrMQd_KjWs-gWMO10mk59bYh71En4zedRqLpgYkufhs3TdFNpm7w2Zb7AzBGgQbch1JlgWcQ19DInA2BZSxs95o5LN5m2x7KQgP6qwTGdTF231m'
      }
    ];

    var pendingDeactivateCode = null;
    var currentPage = 1;

    function statusBadge(status) {
      if (status === 'Aktif') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Aktif</span></span>';
      if (status === 'Stok Menipis') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Stok Menipis</span></span>';
      return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-surface-container text-on-surface-variant"><span data-design-text-token="label-sm" class="font-label text-label-sm">Tidak Aktif</span></span>';
    }

    function kondisiBadge(kondisi) {
      if (kondisi === 'Baik') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Baik</span></span>';
      if (kondisi === 'Perlu Servis') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Perlu Servis</span></span>';
      return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + kondisi + '</span></span>';
    }

    function renderInventory(list) {
      var tbody = document.getElementById('inventory-tbody');
      var cards = document.getElementById('inventory-cards');
      var empty = document.getElementById('empty-state');
      var countEl = document.getElementById('result-count');

      countEl.textContent = 'Menampilkan ' + list.length + ' dari ' + inventoryData.length + ' jenis barang';

      if (list.length === 0) {
        tbody.innerHTML = '';
        cards.innerHTML = '';
        empty.hidden = false;
        return;
      }
      empty.hidden = true;

      tbody.innerHTML = list.map(function (item) {
        var disableBtn = item.status === 'Tidak Aktif'
          ? '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Nonaktif</span>'
          : '<button type="button" onclick="openDeactivateModal(\'' + item.kode + '\')" class="p-gutter-xs rounded text-danger hover:bg-danger-container" aria-label="Nonaktifkan ' + item.nama + '"><span class="material-symbols-outlined text-title-md" aria-hidden="true">block</span></button>';

        return '<tr class="hover:bg-surface-container/50">' +
          '<td class="px-gutter-sm py-gutter-sm">' +
            '<div class="flex items-center gap-gutter-sm">' +
              '<img src="' + item.gambar + '" alt="' + item.nama + '" class="w-11 h-11 rounded object-cover border border-outline-variant shrink-0" />' +
              '<div class="flex flex-col min-w-0">' +
                '<span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + item.nama + '</span>' +
                '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">' + item.kode + '</span>' +
              '</div>' +
            '</div>' +
          '</td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + item.kategori + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + item.lokasi + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + item.total + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-success tabular-nums">' + item.tersedia + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-primary tabular-nums">' + item.dipinjam + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-warning tabular-nums">' + item.perbaikan + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + kondisiBadge(item.kondisi) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + statusBadge(item.status) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right">' +
            '<div class="inline-flex items-center gap-gutter-xs">' +
              '<a href="/detail-inventaris-barang" class="p-gutter-xs rounded text-primary hover:bg-light-blue" aria-label="Lihat detail ' + item.nama + '"><span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span></a>' +
              '<a href="/form-tambah-barang" class="p-gutter-xs rounded text-navy hover:bg-surface-container" aria-label="Edit ' + item.nama + '"><span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span></a>' +
              disableBtn +
            '</div>' +
          '</td>' +
        '</tr>';
      }).join('');

      cards.innerHTML = list.map(function (item) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">' +
          '<div class="flex items-start gap-gutter-sm">' +
            '<img src="' + item.gambar + '" alt="' + item.nama + '" class="w-14 h-14 rounded object-cover border border-outline-variant shrink-0" />' +
            '<div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">' +
              '<div class="flex items-center justify-between gap-gutter-xs">' +
                '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">' + item.kode + '</span>' +
                statusBadge(item.status) +
              '</div>' +
              '<h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">' + item.nama + '</h3>' +
              '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + item.kategori + ' · ' + item.lokasi + '</span>' +
            '</div>' +
          '</div>' +
          '<div class="grid grid-cols-4 gap-gutter-xs bg-background rounded p-gutter-xs text-center">' +
            '<div class="flex flex-col"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total</span><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">' + item.total + '</span></div>' +
            '<div class="flex flex-col"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tersedia</span><span data-design-text-token="label-lg" class="font-label text-label-lg text-success tabular-nums">' + item.tersedia + '</span></div>' +
            '<div class="flex flex-col"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dipinjam</span><span data-design-text-token="label-lg" class="font-label text-label-lg text-primary tabular-nums">' + item.dipinjam + '</span></div>' +
            '<div class="flex flex-col"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Servis</span><span data-design-text-token="label-lg" class="font-label text-label-lg text-warning tabular-nums">' + item.perbaikan + '</span></div>' +
          '</div>' +
          '<div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs border-t border-outline-variant">' +
            kondisiBadge(item.kondisi) +
            '<div class="flex items-center gap-gutter-xs">' +
              '<a href="/detail-inventaris-barang" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Detail</span></a>' +
              '<a href="/form-tambah-barang" class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Edit</span></a>' +
            '</div>' +
          '</div>' +
        '</article>';
      }).join('');
    }

    function applyFilters() {
      var q = (document.getElementById('search-input').value || '').toLowerCase().trim();
      var kat = document.getElementById('filter-kategori').value;
      var lok = document.getElementById('filter-lokasi').value;
      var kon = document.getElementById('filter-kondisi').value;
      var stat = document.getElementById('filter-status').value;
      var sortBy = document.getElementById('sort-by').value;

      var filtered = inventoryData.filter(function (item) {
        var matchQ = !q || item.nama.toLowerCase().indexOf(q) !== -1 || item.kode.toLowerCase().indexOf(q) !== -1;
        var matchKat = kat === 'Semua' || item.kategori === kat;
        var matchLok = lok === 'Semua' || item.lokasi === lok;
        var matchKon = kon === 'Semua' || item.kondisi === kon;
        var matchStat = stat === 'Semua' || item.status === stat;
        return matchQ && matchKat && matchLok && matchKon && matchStat;
      });

      filtered.sort(function (a, b) {
        if (sortBy === 'nama-asc') return a.nama.localeCompare(b.nama);
        if (sortBy === 'stok-desc') return b.tersedia - a.tersedia;
        if (sortBy === 'stok-asc') return a.tersedia - b.tersedia;
        if (sortBy === 'kategori-asc') return a.kategori.localeCompare(b.kategori);
        return 0;
      });

      renderInventory(filtered);
    }

    function syncSearch(val) {
      document.getElementById('search-input').value = val;
      applyFilters();
    }

    function resetFilters() {
      document.getElementById('search-input').value = '';
      document.getElementById('topbar-search').value = '';
      document.getElementById('filter-kategori').value = 'Semua';
      document.getElementById('filter-lokasi').value = 'Semua';
      document.getElementById('filter-kondisi').value = 'Semua';
      document.getElementById('filter-status').value = 'Semua';
      document.getElementById('sort-by').value = 'nama-asc';
      applyFilters();
    }

    function toggleFilterPanel() {
      var panel = document.getElementById('filter-panel');
      panel.hidden = !panel.hidden;
    }

    function openDeactivateModal(kode) {
      var item = inventoryData.find(function (x) { return x.kode === kode; });
      if (!item) return;
      pendingDeactivateCode = kode;
      document.getElementById('deactivate-code').textContent = item.kode;
      document.getElementById('deactivate-name').textContent = item.nama;
      document.getElementById('deactivate-dialog').showModal();
    }

    function confirmDeactivate() {
      if (!pendingDeactivateCode) return;
      var item = inventoryData.find(function (x) { return x.kode === pendingDeactivateCode; });
      if (item) {
        item.status = 'Tidak Aktif';
        applyFilters();
        showToast(item.nama + ' berhasil dinonaktifkan (riwayat transaksi tetap tersimpan).');
      }
      document.getElementById('deactivate-dialog').close();
      pendingDeactivateCode = null;
    }

    function exportInventoryData() {
      showToast('Data inventaris (42 jenis barang) berhasil diekspor ke format CSV.');
    }

    function setPage(p) {
      currentPage = p;
      document.getElementById('pagination-info').textContent = 'Halaman ' + currentPage + ' dari 7';
      showToast('Menampilkan halaman ' + currentPage + ' daftar inventaris.');
    }

    function changePage(delta) {
      var next = Math.max(1, Math.min(7, currentPage + delta));
      setPage(next);
    }

    function toggleAdminSidebar() {
      var aside = document.getElementById('admin-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      var collapsed = aside.classList.contains('md:w-20');
      if (collapsed) {
        aside.classList.remove('md:w-20');
        aside.classList.add('md:w-64');
        labels.forEach(function (el) { el.classList.remove('hidden'); });
      } else {
        aside.classList.remove('md:w-64');
        aside.classList.add('md:w-20');
        labels.forEach(function (el) { el.classList.add('hidden'); });
      }
    }

    var toastTimer = null;
    function showToast(msg) {
      var toast = document.getElementById('toast');
      document.getElementById('toast-msg').textContent = msg;
      toast.hidden = false;
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { toast.hidden = true; }, 3500);
    }

    renderInventory(inventoryData);
  </script>


@endverbatim
<form id="form-keluar" method="POST" action="/logout" hidden><?php echo csrf_field(); ?></form>
@verbatim
<script>
document.addEventListener('click', function (e) {
  var a = e.target.closest('a[href="/login"]');
  if (a && /keluar|logout/i.test(a.textContent)) {
    e.preventDefault();
    document.getElementById('form-keluar').submit();
  }
});
</script>
</body></html>
@endverbatim
