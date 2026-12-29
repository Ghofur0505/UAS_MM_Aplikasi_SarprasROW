@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Pengembalian — SaprasROW UNIROW Tuban</title>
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

    <!-- Sidebar Admin -->
    <aside id="admin-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg transition-all duration-surface-enter" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-md">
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
          <a href="/inventaris-barang" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">warehouse</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Inventaris Barang</span>
          </a>
          <a href="/manajemen-qr-code" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">qr_code_2</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">QR &amp; Transaksi</span>
          </a>
          <a href="/dashboard-pengembalian" aria-current="page" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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

      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm mt-gutter-md">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Admin Sarpras</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).showModal()" aria-label="Buka menu navigasi admin" class="md:hidden p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
          </button>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Pengembalian &amp; Denda</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Manajemen Pengembalian</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/dashboard-pengembalian" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">analytics</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Ringkasan</span>
          </a>
          <a href="/pemeriksaan-kondisi-barang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">troubleshoot</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Periksa Barang</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Header Halaman -->
          <section class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Daftar Pengembalian Barang</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
                Verifikasi pengembalian fasilitas dari mahasiswa, dosen, dan UKM UNIROW sebelum barang dikembalikan ke stok tersedia.
              </p>
            </div>
            <button type="button" onclick="showToast(&#39;Rekap daftar pengembalian diekspor ke CSV (simulasi).&#39;)" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline text-navy hover:bg-light-blue self-start lg:self-auto">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Ekspor Daftar</span>
            </button>
          </section>

          <!-- Tab Filter Status -->
          <section aria-label="Filter status pengembalian" class="flex flex-wrap gap-gutter-xs">
            <button type="button" onclick="setStatusTab(&#39;Semua&#39;)" data-tab="Semua" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy">
              <span data-design-text-token="label-md" class="font-label text-label-md">Semua (7)</span>
            </button>
            <button type="button" onclick="setStatusTab(&#39;Menunggu Pemeriksaan&#39;)" data-tab="Menunggu Pemeriksaan" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Menunggu Pemeriksaan</span>
            </button>
            <button type="button" onclick="setStatusTab(&#39;Sedang Diperiksa&#39;)" data-tab="Sedang Diperiksa" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Sedang Diperiksa</span>
            </button>
            <button type="button" onclick="setStatusTab(&#39;Selesai&#39;)" data-tab="Selesai" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Selesai</span>
            </button>
            <button type="button" onclick="setStatusTab(&#39;Terlambat&#39;)" data-tab="Terlambat" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Terlambat</span>
            </button>
            <button type="button" onclick="setStatusTab(&#39;Rusak&#39;)" data-tab="Rusak" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Rusak</span>
            </button>
            <button type="button" onclick="setStatusTab(&#39;Hilang&#39;)" data-tab="Hilang" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Hilang</span>
            </button>
            <button type="button" onclick="setStatusTab(&#39;Pengembalian Sebagian&#39;)" data-tab="Pengembalian Sebagian" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-md" class="font-label text-label-md">Pengembalian Sebagian</span>
            </button>
          </section>

          <!-- Filter & Pencarian -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-sm">
            <div class="lg:col-span-2 flex flex-col gap-gutter-xs">
              <label for="search-input" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Cari No. Pengembalian / Peminjam</label>
              <div class="relative">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input id="search-input" type="text" oninput="applyFilters()" placeholder="PNG-2026-0001 atau Andi Pratama..." class="w-full pl-10 pr-3 py-2 rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
              </div>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="filter-kondisi" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kondisi Barang</label>
              <select id="filter-kondisi" onchange="applyFilters()" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
                <option value="Semua">Semua Kondisi</option>
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
                <option value="Hilang">Hilang</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="filter-unit" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Unit / Organisasi</label>
              <select id="filter-unit" onchange="applyFilters()" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
                <option value="Semua">Semua Unit</option>
                <option value="Himpunan Teknik Informatika">Himpunan Teknik Informatika</option>
                <option value="UKM Seni Ronggolawe">UKM Seni Ronggolawe</option>
                <option value="BEM Universitas">BEM Universitas</option>
                <option value="Prodi Pendidikan Bahasa">Prodi Pendidikan Bahasa</option>
                <option value="UKM Mapala Ronggolawe">UKM Mapala Ronggolawe</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="filter-tanggal" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tanggal Pengembalian</label>
              <input id="filter-tanggal" type="date" onchange="applyFilters()" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
          </section>

          <!-- Tabel Desktop & Tablet -->
          <section class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Pengembalian</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Permohonan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Peminjam</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Unit / Organisasi</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tgl Kembali</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Jumlah</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kondisi</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="return-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Mobile -->
          <section id="return-cards" class="md:hidden flex flex-col gap-gutter-sm"></section>

          <!-- Empty State -->
          <section id="empty-state" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">inventory_2</span>
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Tidak ada data pengembalian yang sesuai</h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ubah kata kunci pencarian atau reset filter status untuk melihat daftar lengkap.</p>
            <button type="button" onclick="resetFilters()" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
              <span data-design-text-token="label-md" class="font-label text-label-md">Reset Filter</span>
            </button>
          </section>

        </div>
      </main>
    </div>
  </div>

  <!-- Drawer Mobile Admin -->
  <dialog id="admin-mobile-drawer" class="m-0 p-0 bg-navy text-on-navy w-72 max-w-full min-h-[1024px] backdrop:bg-navy/50" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="p-gutter-md flex flex-col justify-between min-h-[1024px] gap-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between">
          <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW Admin</span>
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
          </button>
        </div>
        <nav aria-label="Menu mobile admin" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-pengembalian" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pengembalian</span></a>
          <a href="/manajemen-pengembalian" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Pengembalian</span></a>
          <a href="/pemeriksaan-kondisi-barang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pemeriksaan Barang</span></a>
          <a href="/manajemen-keterlambatan-denda" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Keterlambatan</span></a>
          <a href="/barang-rusak-hilang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Barang Rusak &amp; Hilang</span></a>
          <a href="/riwayat-pengembalian" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Pengembalian</span></a>
        </nav>
      </div>
    </div>
  </dialog>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-4 right-4 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-md flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md">Pesan notifikasi</span>
  </div>

  <script>
    var returnsData = [
      { id: 'PNG-2026-0001', req: 'SPR-2026-00125', peminjam: 'Andi Pratama', unit: 'Himpunan Teknik Informatika', tgl: '2026-06-28', tglText: '28 Jun 2026', jumlah: '32 / 53 unit', kondisi: 'Baik', status: 'Pengembalian Sebagian', detailHref: '/detail-pengembalian', partialHref: '/pengembalian-sebagian' },
      { id: 'PNG-2026-0002', req: 'SPR-2026-00118', peminjam: 'Rina Kartika', unit: 'UKM Seni Ronggolawe', tgl: '2026-06-28', tglText: '28 Jun 2026', jumlah: '4 / 4 unit', kondisi: 'Baik', status: 'Selesai', detailHref: '/detail-pengembalian' },
      { id: 'PNG-2026-0003', req: 'SPR-2026-00112', peminjam: 'Bagus Santoso', unit: 'BEM Universitas', tgl: '2026-06-27', tglText: '27 Jun 2026', jumlah: '3 / 3 unit', kondisi: 'Rusak Ringan', status: 'Terlambat', detailHref: '/detail-pengembalian' },
      { id: 'PNG-2026-0004', req: 'SPR-2026-00109', peminjam: 'Siti Nurhaliza, M.Pd.', unit: 'Prodi Pendidikan Bahasa', tgl: '2026-06-26', tglText: '26 Jun 2026', jumlah: '2 / 2 unit', kondisi: 'Rusak Berat', status: 'Rusak', detailHref: '/detail-pengembalian' },
      { id: 'PNG-2026-0005', req: 'SPR-2026-00104', peminjam: 'Ahmad Fauzi', unit: 'UKM Mapala Ronggolawe', tgl: '2026-06-25', tglText: '25 Jun 2026', jumlah: '7 / 8 unit', kondisi: 'Hilang', status: 'Hilang', detailHref: '/detail-pengembalian' },
      { id: 'PNG-2026-0006', req: 'SPR-2026-00127', peminjam: 'Dewi Lestari', unit: 'Himpunan Teknik Informatika', tgl: '2026-06-28', tglText: '28 Jun 2026', jumlah: '5 / 5 unit', kondisi: 'Baik', status: 'Menunggu Pemeriksaan', detailHref: '/detail-pengembalian' },
      { id: 'PNG-2026-0007', req: 'SPR-2026-00121', peminjam: 'Wahyu Hidayat', unit: 'BEM Universitas', tgl: '2026-06-27', tglText: '27 Jun 2026', jumlah: '12 / 12 unit', kondisi: 'Baik', status: 'Sedang Diperiksa', detailHref: '/detail-pengembalian' }
    ];

    var activeTab = 'Semua';

    function statusBadge(s) {
      var cls = 'bg-light-blue text-on-light-blue';
      if (s === 'Selesai') cls = 'bg-success-container text-on-success-container';
      else if (s === 'Menunggu Pemeriksaan' || s === 'Sedang Diperiksa' || s === 'Pengembalian Sebagian') cls = 'bg-warning-container text-on-warning-container';
      else if (s === 'Terlambat' || s === 'Rusak' || s === 'Hilang') cls = 'bg-danger-container text-on-danger-container';
      return '<span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full ' + cls + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + s + '</span></span>';
    }

    function kondisiBadge(k) {
      var cls = 'bg-success-container text-on-success-container';
      if (k === 'Rusak Ringan') cls = 'bg-warning-container text-on-warning-container';
      else if (k === 'Rusak Berat' || k === 'Hilang') cls = 'bg-danger-container text-on-danger-container';
      return '<span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full ' + cls + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + k + '</span></span>';
    }

    function setStatusTab(tab) {
      activeTab = tab;
      document.querySelectorAll('.tab-btn').forEach(function (btn) {
        if (btn.getAttribute('data-tab') === tab) {
          btn.className = 'tab-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy';
        } else {
          btn.className = 'tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface hover:bg-surface-container';
        }
      });
      applyFilters();
    }

    function resetFilters() {
      document.getElementById('search-input').value = '';
      document.getElementById('filter-kondisi').value = 'Semua';
      document.getElementById('filter-unit').value = 'Semua';
      document.getElementById('filter-tanggal').value = '';
      setStatusTab('Semua');
    }

    function applyFilters() {
      var q = document.getElementById('search-input').value.trim().toLowerCase();
      var k = document.getElementById('filter-kondisi').value;
      var u = document.getElementById('filter-unit').value;
      var t = document.getElementById('filter-tanggal').value;

      var filtered = returnsData.filter(function (r) {
        var matchTab = activeTab === 'Semua' || r.status === activeTab;
        var matchQ = !q || r.id.toLowerCase().indexOf(q) !== -1 || r.req.toLowerCase().indexOf(q) !== -1 || r.peminjam.toLowerCase().indexOf(q) !== -1;
        var matchK = k === 'Semua' || r.kondisi === k;
        var matchU = u === 'Semua' || r.unit === u;
        var matchT = !t || r.tgl === t;
        return matchTab && matchQ && matchK && matchU && matchT;
      });

      var tbody = document.getElementById('return-tbody');
      var cards = document.getElementById('return-cards');
      var empty = document.getElementById('empty-state');

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        cards.innerHTML = '';
        empty.hidden = false;
        return;
      }
      empty.hidden = true;

      tbody.innerHTML = filtered.map(function (r) {
        var actionBtn = r.status === 'Selesai'
          ? '<a href="/riwayat-pengembalian" class="px-gutter-sm py-gutter-xs rounded border border-outline text-navy hover:bg-surface-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Riwayat</span></a>'
          : '<a href="/konfirmasi-penyelesaian-pengembalian" class="px-gutter-sm py-gutter-xs rounded border border-outline text-navy hover:bg-surface-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Proses</span></a>';

        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + r.id + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">' + r.req + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + r.peminjam + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.unit + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + r.tglText + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">' + r.jumlah + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + kondisiBadge(r.kondisi) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + statusBadge(r.status) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right">' +
            '<div class="inline-flex items-center gap-gutter-xs">' +
              '<a href="' + r.detailHref + '" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue hover:bg-primary hover:text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Lihat Detail</span></a>' +
              '<a href="/pemeriksaan-kondisi-barang" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy"><span data-design-text-token="label-sm" class="font-label text-label-sm">Periksa</span></a>' +
              actionBtn +
            '</div>' +
          '</td>' +
        '</tr>';
      }).join('');

      cards.innerHTML = filtered.map(function (r) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between gap-gutter-xs">' +
            '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + r.id + '</span>' +
            statusBadge(r.status) +
          '</div>' +
          '<h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">' + r.peminjam + '</h3>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + r.unit + ' · ' + r.req + '</span>' +
          '<div class="flex items-center justify-between pt-gutter-xs">' +
            '<span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">' + r.jumlah + ' (' + r.tglText + ')</span>' +
            kondisiBadge(r.kondisi) +
          '</div>' +
          '<div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-outline-variant">' +
            '<a href="' + r.detailHref + '" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span></a>' +
            '<a href="/pemeriksaan-kondisi-barang" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Periksa Barang</span></a>' +
          '</div>' +
        '</article>';
      }).join('');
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

    applyFilters();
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
