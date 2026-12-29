@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen QR Code — SaprasROW UNIROW Tuban</title>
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
          <a href="/inventaris-barang" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">warehouse</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Inventaris Barang</span>
          </a>
          <a href="/manajemen-qr-code" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).showModal()" aria-label="Buka menu navigasi admin" class="md:hidden p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
          </button>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Manajemen QR Code</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Manajemen QR Code</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/scan-qr-code" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_scanner</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Scan QR</span>
          </a>
          <a href="/generate-qr-code" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_2</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Generate QR Code</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Header Halaman -->
          <section class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Manajemen QR Code Inventaris</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
                Kelola identitas digital QR Code untuk setiap aset barang UNIROW agar terhubung langsung dengan detail inventaris dan pencatatan transaksi.
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
              <button type="button" onclick="showToast(&#39;Label QR Code terpilih dikirim ke antrean cetak (simulasi).&#39;)" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline text-on-surface hover:bg-surface-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">print</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Cetak QR Code</span>
              </button>
              <button type="button" onclick="showToast(&#39;Daftar QR Code inventaris berhasil diekspor ke CSV (simulasi).&#39;)" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline text-navy hover:bg-light-blue">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Ekspor Data</span>
              </button>
              <a href="/generate-qr-code" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Generate QR Code</span>
              </a>
            </div>
          </section>

          <!-- 5 Kartu Ringkasan QR Code -->
          <section aria-label="Ringkasan statistik QR Code" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-gutter-sm items-stretch">
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Barang</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">42</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Sudah Memiliki QR</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-primary tabular-nums">36</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Belum Memiliki QR</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">6</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">QR Code Aktif</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">33</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">QR Tidak Aktif</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">3</span>
            </article>
          </section>

          <!-- Filter & Pencarian -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-gutter-sm items-end">
            <div class="lg:col-span-2 flex flex-col gap-gutter-xs">
              <label for="qr-search" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Pencarian</label>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3" aria-hidden="true">search</span>
                <input type="search" id="qr-search" oninput="renderQrTable()" placeholder="Cari kode atau nama barang..." class="w-full rounded border border-outline bg-background pl-10 pr-gutter-md py-gutter-xs text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="qr-kat" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kategori</label>
              <select id="qr-kat" onchange="renderQrTable()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="Semua">Semua Kategori</option>
                <option value="Peralatan Multimedia">Peralatan Multimedia</option>
                <option value="Peralatan Audio">Peralatan Audio</option>
                <option value="Perabot dan Furniture">Perabot dan Furniture</option>
                <option value="Peralatan Elektronik">Peralatan Elektronik</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="qr-lok" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Lokasi</label>
              <select id="qr-lok" onchange="renderQrTable()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="Semua">Semua Lokasi</option>
                <option value="Gudang Utama Sarpras">Gudang Utama Sarpras</option>
                <option value="Gudang Auditorium">Gudang Auditorium</option>
                <option value="Lab Komputer Terpadu">Lab Komputer Terpadu</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="qr-stat" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Status QR</label>
              <select id="qr-stat" onchange="renderQrTable()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="Semua">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Belum Dibuat">Belum Dibuat</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
              </select>
            </div>
          </section>

          <!-- Tabel QR Code (Desktop) -->
          <section class="hidden lg:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                  <tr>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kode Barang</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Nama Barang</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kategori</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Lokasi</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">QR Code</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Status QR</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Tanggal Dibuat</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Aksi</span></th>
                  </tr>
                </thead>
                <tbody id="qr-tbody" class="divide-y divide-outline-variant"></tbody>
              </table>
            </div>
          </section>

          <!-- Kartu QR Code (Mobile & Tablet) -->
          <section id="qr-cards" class="lg:hidden grid grid-cols-1 md:grid-cols-2 gap-gutter-md"></section>

        </div>
      </main>
    </div>
  </div>

  <!-- Mobile Admin Drawer -->
  <dialog id="admin-mobile-drawer" class="m-0 p-0 h-full max-h-full w-72 bg-navy text-on-navy backdrop:bg-navy/50">
    <div class="min-h-[1024px] flex flex-col justify-between p-gutter-md" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <div class="flex items-center justify-between gap-gutter-sm">
          <span data-design-text-token="title-md" class="font-title text-title-md text-on-navy">SaprasROW Admin</span>
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
          </button>
        </div>
        <nav aria-label="Navigasi mobile Admin Sarpras" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-admin" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard</span></a>
          <a href="/inventaris-barang" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">warehouse</span><span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span></a>
          <a href="/manajemen-qr-code" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_2</span><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen QR Code</span></a>
          <a href="/scan-qr-code" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_scanner</span><span data-design-text-token="label-md" class="font-label text-label-md">Scan QR Code</span></a>
          <a href="/transaksi-barang-masuk" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">input</span><span data-design-text-token="label-md" class="font-label text-label-md">Barang Masuk</span></a>
          <a href="/transaksi-barang-keluar" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">output</span><span data-design-text-token="label-md" class="font-label text-label-md">Barang Keluar</span></a>
          <a href="/mutasi-lokasi-barang" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">move_up</span><span data-design-text-token="label-md" class="font-label text-label-md">Mutasi Lokasi</span></a>
          <a href="/riwayat-transaksi-inventaris" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Transaksi</span></a>
        </nav>
      </div>
    </div>
  </dialog>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    var qrItems = [
      { kode: 'INV-001', nama: 'Proyektor Epson EB-X500', kategori: 'Peralatan Multimedia', lokasi: 'Gudang Utama Sarpras', status: 'Aktif', tanggal: '15 Jan 2026' },
      { kode: 'INV-002', nama: 'Mikrofon Wireless Shure', kategori: 'Peralatan Audio', lokasi: 'Gudang Auditorium', status: 'Aktif', tanggal: '15 Jan 2026' },
      { kode: 'INV-003', nama: 'Kursi Lipat Stainless', kategori: 'Perabot dan Furniture', lokasi: 'Gudang Auditorium', status: 'Aktif', tanggal: '20 Feb 2026' },
      { kode: 'INV-004', nama: 'Meja Lipat Registrasi', kategori: 'Perabot dan Furniture', lokasi: 'Gudang Utama Sarpras', status: 'Aktif', tanggal: '20 Feb 2026' },
      { kode: 'INV-005', nama: 'Speaker Aktif 15 Inch', kategori: 'Peralatan Audio', lokasi: 'Gudang Auditorium', status: 'Aktif', tanggal: '10 Mar 2026' },
      { kode: 'INV-006', nama: 'Kabel Roll 25 Meter', kategori: 'Peralatan Elektronik', lokasi: 'Gudang Utama Sarpras', status: 'Tidak Aktif', tanggal: '05 Apr 2026' },
      { kode: 'INV-007', nama: 'Kamera Digital DSLR Canon', kategori: 'Peralatan Multimedia', lokasi: 'Lab Komputer Terpadu', status: 'Aktif', tanggal: '12 Mei 2026' },
      { kode: 'INV-008', nama: 'Tripod Kamera Profesional', kategori: 'Peralatan Multimedia', lokasi: 'Lab Komputer Terpadu', status: 'Belum Dibuat', tanggal: '—' }
    ];

    function miniQrSvg(kode) {
      return '<svg width="32" height="32" viewBox="0 0 32 32" aria-label="QR ' + kode + '" class="text-navy border border-outline-variant rounded bg-surface p-0.5">' +
        '<rect x="2" y="2" width="10" height="10" fill="currentColor"/><rect x="4" y="4" width="6" height="6" fill="white"/><rect x="6" y="6" width="2" height="2" fill="currentColor"/>' +
        '<rect x="20" y="2" width="10" height="10" fill="currentColor"/><rect x="22" y="4" width="6" height="6" fill="white"/><rect x="24" y="6" width="2" height="2" fill="currentColor"/>' +
        '<rect x="2" y="20" width="10" height="10" fill="currentColor"/><rect x="4" y="22" width="6" height="6" fill="white"/><rect x="6" y="24" width="2" height="2" fill="currentColor"/>' +
        '<rect x="14" y="14" width="6" height="6" fill="currentColor"/><rect x="22" y="20" width="8" height="8" fill="currentColor"/>' +
      '</svg>';
    }

    function qrBadge(status) {
      if (status === 'Aktif') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Aktif</span></span>';
      if (status === 'Belum Dibuat') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Belum Dibuat</span></span>';
      return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Tidak Aktif</span></span>';
    }

    function regenerateQr(kode) {
      var item = qrItems.find(function (x) { return x.kode === kode; });
      if (!item) return;
      item.status = 'Aktif';
      item.tanggal = '28 Des 2026';
      renderQrTable();
      showToast('QR Code untuk ' + kode + ' berhasil di-generate ulang dan dicatat pada riwayat (simulasi).');
    }

    function renderQrTable() {
      var q = (document.getElementById('qr-search').value || '').toLowerCase().trim();
      var kat = document.getElementById('qr-kat').value;
      var lok = document.getElementById('qr-lok').value;
      var stat = document.getElementById('qr-stat').value;

      var list = qrItems.filter(function (i) {
        return (!q || i.kode.toLowerCase().indexOf(q) !== -1 || i.nama.toLowerCase().indexOf(q) !== -1) &&
          (kat === 'Semua' || i.kategori === kat) &&
          (lok === 'Semua' || i.lokasi === lok) &&
          (stat === 'Semua' || i.status === stat);
      });

      var tbody = document.getElementById('qr-tbody');
      var cards = document.getElementById('qr-cards');

      tbody.innerHTML = list.map(function (i) {
        var qrCell = i.status === 'Belum Dibuat'
          ? '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Belum ada</span>'
          : miniQrSvg(i.kode);
        return '<tr class="hover:bg-surface-container/50">' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + i.kode + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + i.nama + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + i.kategori + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + i.lokasi + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + qrCell + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + qrBadge(i.status) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + i.tanggal + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right">' +
            '<div class="inline-flex items-center gap-gutter-xs">' +
              '<a href="/detail-qr-code" class="p-gutter-xs rounded text-primary hover:bg-light-blue" aria-label="Lihat QR ' + i.nama + '"><span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span></a>' +
              '<button type="button" onclick="regenerateQr(\'' + i.kode + '\')" class="p-gutter-xs rounded text-navy hover:bg-surface-container" aria-label="Generate ulang QR ' + i.nama + '"><span class="material-symbols-outlined text-title-md" aria-hidden="true">autorenew</span></button>' +
              '<button type="button" onclick="showToast(\'Label QR ' + i.kode + ' siap dicetak (simulasi).\')" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container" aria-label="Cetak QR ' + i.nama + '"><span class="material-symbols-outlined text-title-md" aria-hidden="true">print</span></button>' +
            '</div>' +
          '</td>' +
        '</tr>';
      }).join('');

      cards.innerHTML = list.map(function (i) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">' +
          '<div class="flex items-center justify-between gap-gutter-xs">' +
            '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + i.kode + '</span>' +
            qrBadge(i.status) +
          '</div>' +
          '<h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">' + i.nama + '</h3>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + i.kategori + ' · ' + i.lokasi + '</span>' +
          '<div class="flex items-center justify-between pt-gutter-xs border-t border-outline-variant">' +
            '<a href="/detail-qr-code" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Detail QR</span></a>' +
            '<button type="button" onclick="regenerateQr(\'' + i.kode + '\')" class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Generate Ulang</span></button>' +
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

    renderQrTable();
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
