@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Permohonan — SaprasROW UNIROW Tuban</title>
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
          <a href="/manajemen-permohonan" aria-current="page" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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
          <a href="/inventaris-barang" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Manajemen Permohonan</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Manajemen Permohonan</span>
          </div>
        </div>

        <form data-component-id="searchbar-standard" data-component-type="searchbar" data-component-variant="standard" role="search" class="hidden lg:flex relative items-center w-80" onsubmit="return false;">
          <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3" aria-hidden="true">search</span>
          <input type="search" id="topbar-search" oninput="syncSearch(this.value)" aria-label="Cari nomor permohonan atau nama pemohon" placeholder="Cari nomor permohonan atau pemohon..." class="w-full rounded border border-outline bg-background pl-10 pr-gutter-md py-gutter-xs text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
        </form>

        <div class="flex items-center gap-gutter-sm">
          <button type="button" onclick="showToast(&#39;7 permohonan menunggu verifikasi Admin Sarpras.&#39;)" aria-label="Notifikasi admin" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container hover:text-navy">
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
                <a href="/riwayat-keputusan-pemeriksaan" data-design-text-token="body-md" class="block font-body text-body-md text-on-surface">Riwayat Keputusan</a>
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

          <!-- Header Halaman -->
          <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Daftar Permohonan Fasilitas</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                Periksa, verifikasi ketersediaan ruangan dan stok barang, serta tetapkan persetujuan pengajuan kampus UNIROW.
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <a href="/riwayat-keputusan-pemeriksaan" data-component-id="button-outline" data-component-type="button" data-component-variant="outline" class="inline-flex items-center justify-center gap-gutter-xs bg-surface text-on-surface border border-outline px-gutter-md py-gutter-sm rounded hover:bg-light-blue">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">history</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Riwayat Keputusan</span>
              </a>
              <a href="/kalender-reservasi-ruangan" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-xs bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Kalender Ruangan</span>
              </a>
            </div>
          </section>

          <!-- Banner Umpan Balik -->
          <div id="admin-toast" hidden class="bg-success-container border border-success/20 rounded-md p-gutter-md flex items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-success" aria-hidden="true">check_circle</span>
              <p id="admin-toast-text" data-design-text-token="body-md" class="font-body text-body-md text-on-success-container">Filter diperbarui.</p>
            </div>
            <button type="button" onclick="this.parentElement.hidden=true" aria-label="Tutup pesan" class="text-on-success-container p-gutter-xs rounded">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
          </div>

          <!-- Tab Filter Status -->
          <section aria-label="Filter status permohonan" class="flex flex-wrap items-center gap-gutter-xs">
            <button type="button" data-status-tab="Semua" onclick="setStatusFilter(&#39;Semua&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy">
              <span data-design-text-token="label-md" class="font-label text-label-md">Semua (10)</span>
            </button>
            <button type="button" data-status-tab="Menunggu Persetujuan" onclick="setStatusFilter(&#39;Menunggu Persetujuan&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Menunggu Persetujuan</span>
            </button>
            <button type="button" data-status-tab="Disetujui" onclick="setStatusFilter(&#39;Disetujui&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Disetujui</span>
            </button>
            <button type="button" data-status-tab="Perlu Revisi" onclick="setStatusFilter(&#39;Perlu Revisi&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Perlu Revisi</span>
            </button>
            <button type="button" data-status-tab="Ditolak" onclick="setStatusFilter(&#39;Ditolak&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Ditolak</span>
            </button>
            <button type="button" data-status-tab="Sedang Digunakan" onclick="setStatusFilter(&#39;Sedang Digunakan&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Sedang Digunakan</span>
            </button>
            <button type="button" data-status-tab="Menunggu Pengembalian" onclick="setStatusFilter(&#39;Menunggu Pengembalian&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Menunggu Pengembalian</span>
            </button>
            <button type="button" data-status-tab="Selesai" onclick="setStatusFilter(&#39;Selesai&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Selesai</span>
            </button>
            <button type="button" data-status-tab="Dibatalkan" onclick="setStatusFilter(&#39;Dibatalkan&#39;, this)" class="status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Dibatalkan</span>
            </button>
          </section>

          <!-- Panel Filter & Pencarian -->
          <section aria-label="Pencarian dan filter lanjutan" class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <label for="search-input" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor / Pemohon</label>
              <input type="search" id="search-input" oninput="applyFilters()" placeholder="Contoh: SPR-2026-00125" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="filter-jenis" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jenis Permohonan</label>
              <select id="filter-jenis" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="Semua">Semua Jenis</option>
                <option value="Ruangan &amp; Barang">Ruangan &amp; Barang</option>
                <option value="Ruangan">Ruangan</option>
                <option value="Barang">Barang</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="filter-unit" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Unit / Organisasi</label>
              <select id="filter-unit" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="Semua">Semua Unit</option>
                <option value="Program Studi Teknik Informatika">Teknik Informatika</option>
                <option value="BEM Fakultas Teknik">BEM Fakultas Teknik</option>
                <option value="HIMATIKA UNIROW">HIMATIKA UNIROW</option>
                <option value="Dosen FKIP">Dosen FKIP</option>
                <option value="UKM Musik UNIROW">UKM Musik UNIROW</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="filter-tgl-pengajuan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Pengajuan</label>
              <input type="date" id="filter-tgl-pengajuan" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="filter-tgl-penggunaan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Penggunaan</label>
              <input type="date" id="filter-tgl-penggunaan" onchange="applyFilters()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
            </div>
          </section>

          <!-- Tabel Permohonan Desktop -->
          <section data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface-container border-b border-outline-variant">
                <tr>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Nomor</span></th>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Tgl Pengajuan</span></th>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Pemohon &amp; NIM/NIP</span></th>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Unit / Organisasi</span></th>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Kegiatan &amp; Jenis</span></th>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Jadwal Penggunaan</span></th>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Status</span></th>
                  <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant text-right"><span data-design-text-token="label-md" class="font-label text-label-md">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="requests-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Permohonan Mobile -->
          <section id="requests-mobile" class="md:hidden flex flex-col gap-gutter-sm"></section>

          <!-- Empty State -->
          <section id="requests-empty" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">search_off</span>
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Tidak ada permohonan yang cocok</h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ubah kata kunci pencarian atau reset filter status untuk melihat seluruh pengajuan.</p>
            <button type="button" onclick="resetFilters()" class="bg-primary text-on-primary px-gutter-md py-gutter-sm rounded hover:bg-navy">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Reset Filter</span>
            </button>
          </section>

          <!-- Pagination -->
          <nav aria-label="Navigasi halaman permohonan" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <p id="pagination-info" data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">Menampilkan 1–10 dari 10 permohonan</p>
            <div class="flex items-center gap-gutter-xs">
              <button type="button" onclick="showToast(&#39;Sudah di halaman pertama.&#39;)" class="px-gutter-sm py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
                <span data-design-text-token="label-md" class="font-label text-label-md">Sebelumnya</span>
              </button>
              <button type="button" aria-current="page" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary tabular-nums">
                <span data-design-text-token="label-md" class="font-label text-label-md">1</span>
              </button>
              <button type="button" onclick="showToast(&#39;Hanya 1 halaman tersedia pada data contoh ini.&#39;)" class="px-gutter-sm py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
                <span data-design-text-token="label-md" class="font-label text-label-md">Berikutnya</span>
              </button>
            </div>
          </nav>

        </div>
      </main>
    </div>
  </div>

  <!-- Drawer Navigasi Admin Mobile -->
  <dialog id="admin-mobile-drawer" data-component-id="modal-drawer" data-component-type="modal" data-component-variant="drawer" aria-labelledby="admin-drawer-title" class="m-0 mr-auto h-full max-h-none w-72 bg-navy text-on-navy p-gutter-lg backdrop:bg-navy/40">
    <header class="flex items-center justify-between gap-gutter-sm pb-gutter-md border-b border-on-navy/20 mb-gutter-md">
      <div class="flex items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-title-lg text-light-blue" aria-hidden="true">apartment</span>
        <h2 id="admin-drawer-title" data-design-text-token="title-md" class="font-title text-title-md text-on-navy">Menu Admin Sarpras</h2>
      </div>
      <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu admin" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav aria-label="Navigasi drawer admin" class="flex flex-col gap-gutter-xs">
      <a href="/dashboard-admin" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard</span></a>
      <a href="/manajemen-permohonan" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Permohonan</span></a>
      <a href="/kalender-reservasi-ruangan" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Kalender Reservasi</span></a>
      <a href="/manajemen-permohonan?status=Sedang+Digunakan" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Peminjaman Aktif</span></a>
      <a href="#pengembalian" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;Modul Pengembalian tersedia pada tahap berikutnya.&#39;); return false;" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pengembalian</span></a>
      <a href="#inventaris" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;Modul Inventaris Barang tersedia pada tahap berikutnya.&#39;); return false;" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span></a>
      <a href="#laporan" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;Modul Laporan tersedia pada tahap berikutnya.&#39;); return false;" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan</span></a>
      <a href="#notifikasi" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;7 permohonan menunggu verifikasi.&#39;); return false;" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Notifikasi</span></a>
      <a href="#pengaturan" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close(); showToast(&#39;Modul Pengaturan tersedia pada tahap berikutnya.&#39;); return false;" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pengaturan</span></a>
    </nav>
  </dialog>

  <script>
    var REQUESTS = [
      { kode: 'SPR-2026-00125', tglPengajuan: '2026-12-26', tglPengajuanText: '26 Des 2026', nama: 'Andi Pratama', nim: '202300125', unit: 'Program Studi Teknik Informatika', kegiatan: 'Seminar Teknologi Informasi', jenis: 'Ruangan & Barang', jadwal: '28–29 Des 2026', tglPenggunaan: '2026-12-28', status: 'Menunggu Persetujuan' },
      { kode: 'SPR-2026-00128', tglPengajuan: '2026-12-27', tglPengajuanText: '27 Des 2026', nama: 'Nadia Kusuma', nim: '202201084', unit: 'HIMATIKA UNIROW', kegiatan: 'Rapat Koordinasi Olimpiade Matematika', jenis: 'Ruangan & Barang', jadwal: '30 Des 2026', tglPenggunaan: '2026-12-30', status: 'Menunggu Persetujuan' },
      { kode: 'SPR-2026-00124', tglPengajuan: '2026-12-25', tglPengajuanText: '25 Des 2026', nama: 'Dr. Siti Aminah, M.Pd.', nim: 'NIP 198104122008012011', unit: 'Dosen FKIP', kegiatan: 'Sidang Skripsi Gelombang II', jenis: 'Barang', jadwal: '29 Des 2026', tglPenggunaan: '2026-12-29', status: 'Disetujui' },
      { kode: 'SPR-2026-00123', tglPengajuan: '2026-12-24', tglPengajuanText: '24 Des 2026', nama: 'Bagus Santoso', nim: '202304019', unit: 'UKM Musik UNIROW', kegiatan: 'Pentas Seni Akhir Tahun', jenis: 'Ruangan & Barang', jadwal: '31 Des 2026', tglPenggunaan: '2026-12-31', status: 'Perlu Revisi' },
      { kode: 'SPR-2026-00122', tglPengajuan: '2026-12-23', tglPengajuanText: '23 Des 2026', nama: 'Rizky Pratama', nim: '1412220048', unit: 'BEM Fakultas Teknik', kegiatan: 'Pelatihan Desain UI/UX Kampus', jenis: 'Barang', jadwal: '28 Des 2026', tglPenggunaan: '2026-12-28', status: 'Sedang Digunakan' },
      { kode: 'SPR-2026-00121', tglPengajuan: '2026-12-22', tglPengajuanText: '22 Des 2026', nama: 'Dewi Lestari', nim: '202203055', unit: 'HIMATIKA UNIROW', kegiatan: 'Workshop LaTeX Tugas Akhir', jenis: 'Ruangan', jadwal: '30 Des 2026', tglPenggunaan: '2026-12-30', status: 'Ditolak' },
      { kode: 'SPR-2026-00119', tglPengajuan: '2026-12-21', tglPengajuanText: '21 Des 2026', nama: 'Ahmad Fauzi', nim: '202102011', unit: 'BEM Fakultas Teknik', kegiatan: 'Dokumentasi Wisuda Fakultas', jenis: 'Barang', jadwal: '26–28 Des 2026', tglPenggunaan: '2026-12-26', status: 'Menunggu Pengembalian' },
      { kode: 'SPR-2026-00115', tglPengajuan: '2026-12-18', tglPengajuanText: '18 Des 2026', nama: 'Ir. Bambang Tri, M.T.', nim: 'NIP 197809032005011004', unit: 'Program Studi Teknik Informatika', kegiatan: 'Kuliah Umum Keamanan Siber', jenis: 'Ruangan', jadwal: '22 Des 2026', tglPenggunaan: '2026-12-22', status: 'Selesai' },
      { kode: 'SPR-2026-00112', tglPengajuan: '2026-12-17', tglPengajuanText: '17 Des 2026', nama: 'Fajar Nugroho', nim: '202305072', unit: 'UKM Musik UNIROW', kegiatan: 'Latihan Akustik Rutin', jenis: 'Barang', jadwal: '20 Des 2026', tglPenggunaan: '2026-12-20', status: 'Dibatalkan' },
      { kode: 'SPR-2026-00110', tglPengajuan: '2026-12-15', tglPengajuanText: '15 Des 2026', nama: 'Laila Rahmawati', nim: '202201033', unit: 'Dosen FKIP', kegiatan: 'Lokakarya Kurikulum Merdeka', jenis: 'Ruangan & Barang', jadwal: '29 Des 2026', tglPenggunaan: '2026-12-29', status: 'Disetujui' }
    ];

    var activeStatus = 'Semua';

    function statusBadgeClass(status) {
      if (status === 'Menunggu Persetujuan' || status === 'Perlu Revisi') return 'bg-warning-container text-on-warning-container';
      if (status === 'Disetujui') return 'bg-success-container text-on-success-container';
      if (status === 'Ditolak') return 'bg-danger-container text-on-danger-container';
      if (status === 'Sedang Digunakan' || status === 'Menunggu Pengembalian') return 'bg-light-blue text-on-light-blue';
      return 'bg-surface-container text-on-surface-variant';
    }

    function setStatusFilter(status, btn) {
      activeStatus = status;
      document.querySelectorAll('.status-tab').forEach(function(el) {
        var isActive = el.getAttribute('data-status-tab') === status;
        el.className = isActive
          ? 'status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy'
          : 'status-tab inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface text-on-surface border border-outline hover:bg-surface-container';
      });
      applyFilters();
    }

    function syncSearch(val) {
      document.getElementById('search-input').value = val;
      applyFilters();
    }

    function resetFilters() {
      document.getElementById('search-input').value = '';
      document.getElementById('topbar-search').value = '';
      document.getElementById('filter-jenis').value = 'Semua';
      document.getElementById('filter-unit').value = 'Semua';
      document.getElementById('filter-tgl-pengajuan').value = '';
      document.getElementById('filter-tgl-penggunaan').value = '';
      setStatusFilter('Semua');
    }

    function applyFilters() {
      var q = document.getElementById('search-input').value.trim().toLowerCase();
      var jenis = document.getElementById('filter-jenis').value;
      var unit = document.getElementById('filter-unit').value;
      var tglAjuan = document.getElementById('filter-tgl-pengajuan').value;
      var tglPakai = document.getElementById('filter-tgl-penggunaan').value;

      var filtered = REQUESTS.filter(function(r) {
        if (activeStatus !== 'Semua' && r.status !== activeStatus) return false;
        if (jenis !== 'Semua' && r.jenis !== jenis) return false;
        if (unit !== 'Semua' && r.unit !== unit) return false;
        if (tglAjuan && r.tglPengajuan !== tglAjuan) return false;
        if (tglPakai && r.tglPenggunaan !== tglPakai) return false;
        if (q && r.kode.toLowerCase().indexOf(q) === -1 && r.nama.toLowerCase().indexOf(q) === -1 && r.kegiatan.toLowerCase().indexOf(q) === -1) return false;
        return true;
      });

      renderList(filtered);
    }

    function renderList(items) {
      var tbody = document.getElementById('requests-tbody');
      var mobile = document.getElementById('requests-mobile');
      var empty = document.getElementById('requests-empty');
      var info = document.getElementById('pagination-info');

      tbody.innerHTML = '';
      mobile.innerHTML = '';

      if (items.length === 0) {
        empty.hidden = false;
        info.textContent = 'Menampilkan 0 permohonan';
        return;
      }
      empty.hidden = true;
      info.textContent = 'Menampilkan 1–' + items.length + ' dari ' + items.length + ' permohonan';

      items.forEach(function(r) {
        var badgeCls = statusBadgeClass(r.status);
        var actionLabel = r.status === 'Menunggu Persetujuan' ? 'Proses Permohonan' : 'Lihat Detail';
        var actionCls = r.status === 'Menunggu Persetujuan'
          ? 'inline-flex items-center justify-center bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded hover:bg-navy'
          : 'inline-flex items-center justify-center bg-surface text-on-surface border border-outline px-gutter-sm py-gutter-xs rounded hover:bg-surface-container';

        var tr = document.createElement('tr');
        tr.className = 'hover:bg-background';
        tr.innerHTML =
          '<td class="px-gutter-md py-gutter-md"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">' + r.kode + '</span></td>' +
          '<td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">' + r.tglPengajuanText + '</span></td>' +
          '<td class="px-gutter-md py-gutter-md"><div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">' + r.nama + '</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">' + r.nim + '</span></div></td>' +
          '<td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + r.unit + '</span></td>' +
          '<td class="px-gutter-md py-gutter-md"><div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">' + r.kegiatan + '</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + r.jenis + '</span></div></td>' +
          '<td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">' + r.jadwal + '</span></td>' +
          '<td class="px-gutter-md py-gutter-md"><span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full ' + badgeCls + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + r.status + '</span></span></td>' +
          '<td class="px-gutter-md py-gutter-md text-right"><a href="/detail-pemeriksaan-permohonan?kode=' + encodeURIComponent(r.kode) + '" class="' + actionCls + '"><span data-design-text-token="label-md" class="font-label text-label-md">' + actionLabel + '</span></a></td>';
        tbody.appendChild(tr);

        var card = document.createElement('article');
        card.className = 'bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm';
        card.innerHTML =
          '<div class="flex items-center justify-between gap-gutter-sm">' +
            '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">' + r.kode + '</span>' +
            '<span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full ' + badgeCls + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + r.status + '</span></span>' +
          '</div>' +
          '<h2 data-design-text-token="title-md" class="font-title text-title-md text-on-surface">' + r.kegiatan + '</h2>' +
          '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.nama + ' · ' + r.unit + '</p>' +
          '<p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">Jadwal: ' + r.jadwal + ' · ' + r.jenis + '</p>' +
          '<div class="flex justify-end pt-gutter-xs border-t border-outline-variant">' +
            '<a href="/detail-pemeriksaan-permohonan?kode=' + encodeURIComponent(r.kode) + '" class="' + actionCls + '"><span data-design-text-token="label-md" class="font-label text-label-md">' + actionLabel + '</span></a>' +
          '</div>';
        mobile.appendChild(card);
      });
    }

    var adminCollapsed = false;
    function toggleAdminSidebar() {
      adminCollapsed = !adminCollapsed;
      var aside = document.getElementById('admin-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      aside.classList.toggle('md:w-64', !adminCollapsed);
      aside.classList.toggle('md:w-20', adminCollapsed);
      labels.forEach(function(el) { el.hidden = adminCollapsed; });
    }

    function showToast(msg) {
      document.getElementById('admin-toast-text').textContent = msg;
      document.getElementById('admin-toast').hidden = false;
    }

    try {
      var params = new URLSearchParams(window.location.search);
      var st = params.get('status');
      if (st) {
        setStatusFilter(st);
      } else {
        renderList(REQUESTS);
      }
    } catch (e) {
      renderList(REQUESTS);
    }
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
