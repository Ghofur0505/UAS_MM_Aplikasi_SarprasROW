@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Suku Cadang — SaprasROW UNIROW Tuban</title>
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
          <a href="/dashboard-pengembalian" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">assignment_return</span>
              <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Pengembalian</span>
            </span>
            <span class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-danger-container text-on-danger-container tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">3</span>
            </span>
          </a>
          <a href="/dashboard-pemeliharaan" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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
          <div class="flex flex-col min-w-0">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Pemeliharaan</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Manajemen Suku Cadang</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/biaya-pemeliharaan" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">payments</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Biaya Pemeliharaan</span>
          </a>
          <button type="button" onclick="document.getElementById(&#39;modal-tambah-part&#39;).showModal()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Tambah Suku Cadang</span>
          </button>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Stok &amp; Pemakaian Suku Cadang</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Kelola ketersediaan komponen pengganti untuk perbaikan aset UNIROW Tuban dan catat pemakaiannya ke pekerjaan perbaikan aktif (simulasi frontend).
            </p>
          </section>

          <!-- 4 Kartu Ringkasan -->
          <section aria-label="Ringkasan stok suku cadang" class="grid grid-cols-2 md:grid-cols-4 gap-gutter-sm items-stretch">
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Jenis Komponen</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">6</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Gudang Sarpras Gedung A</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Stok Aman</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">3</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Di atas batas minimum</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Stok Menipis</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">2</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Perlu pengadaan ulang</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Stok Habis</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">1</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Menghambat perbaikan AC</span>
            </article>
          </section>

          <!-- Filter & Pencarian -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-gutter-sm">
            <div class="flex flex-wrap gap-gutter-xs">
              <button type="button" onclick="setPartTab(&#39;Semua&#39;)" data-ptab="Semua" class="ptab-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Semua (6)</span></button>
              <button type="button" onclick="setPartTab(&#39;Tersedia&#39;)" data-ptab="Tersedia" class="ptab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Tersedia</span></button>
              <button type="button" onclick="setPartTab(&#39;Menipis&#39;)" data-ptab="Menipis" class="ptab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Menipis</span></button>
              <button type="button" onclick="setPartTab(&#39;Habis&#39;)" data-ptab="Habis" class="ptab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Habis</span></button>
            </div>
            <div class="relative w-full md:w-72">
              <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
              <input id="part-search" type="search" oninput="renderParts()" placeholder="Cari kode atau nama komponen..." class="w-full pl-10 pr-3 py-gutter-xs rounded border border-outline bg-background text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
          </section>

          <!-- Tabel Desktop -->
          <section class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kode</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Nama Suku Cadang</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kategori Aset</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Stok / Min</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Harga Satuan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="part-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Mobile -->
          <section id="part-cards" class="md:hidden flex flex-col gap-gutter-sm"></section>

        </div>
      </main>
    </div>
  </div>

  <!-- Modal Tambah Suku Cadang -->
  <dialog id="modal-tambah-part" class="rounded-md border border-outline-variant bg-surface p-0 w-full max-w-lg shadow-lg backdrop:bg-navy/50">
    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
        <span data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Tambah Suku Cadang (Simulasi)</span>
        <button type="button" onclick="document.getElementById(&#39;modal-tambah-part&#39;).close()" aria-label="Tutup dialog" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <form onsubmit="simTambahPart(event)" class="flex flex-col gap-gutter-sm">
        <label class="flex flex-col gap-1">
          <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Nama Komponen</span>
          <input id="inp-part-nama" type="text" required placeholder="Contoh: Kabel Power Proyektor 3m" class="rounded border border-outline bg-background text-body-md text-on-surface px-gutter-sm py-gutter-xs">
        </label>
        <div class="grid grid-cols-2 gap-gutter-sm">
          <label class="flex flex-col gap-1">
            <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kategori Aset</span>
            <select id="inp-part-kat" class="rounded border border-outline bg-background text-body-md text-on-surface px-gutter-sm py-gutter-xs">
              <option>Proyektor &amp; AV</option>
              <option>Komputer &amp; Lab</option>
              <option>Pendingin Ruangan</option>
              <option>Furnitur Kampus</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Stok Awal</span>
            <input id="inp-part-stok" type="number" min="1" value="5" required class="rounded border border-outline bg-background text-body-md text-on-surface px-gutter-sm py-gutter-xs tabular-nums">
          </label>
        </div>
        <label class="flex flex-col gap-1">
          <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Estimasi Harga Satuan (Rp)</span>
          <input id="inp-part-harga" type="number" min="1000" value="85000" required class="rounded border border-outline bg-background text-body-md text-on-surface px-gutter-sm py-gutter-xs tabular-nums">
        </label>
        <div class="flex justify-end gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
          <button type="button" onclick="document.getElementById(&#39;modal-tambah-part&#39;).close()" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Batal</span></button>
          <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Simpan Komponen</span></button>
        </div>
      </form>
    </div>
  </dialog>

  <!-- Drawer Mobile Admin -->
  <dialog id="admin-mobile-drawer" class="m-0 p-0 bg-navy text-on-navy w-72 max-w-full min-h-[1024px] backdrop:bg-navy/50" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="p-gutter-md flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW Admin</span>
        <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
        </button>
      </div>
      <nav aria-label="Menu mobile admin" class="flex flex-col gap-gutter-xs">
        <a href="/dashboard-pemeliharaan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pemeliharaan</span></a>
        <a href="/daftar-laporan-kerusakan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan Kerusakan</span></a>
        <a href="/manajemen-perbaikan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Perbaikan</span></a>
        <a href="/manajemen-suku-cadang" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Suku Cadang</span></a>
        <a href="/jadwal-pemeliharaan-preventif" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Jadwal Pemeliharaan</span></a>
        <a href="/riwayat-pemeliharaan-barang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Pemeliharaan</span></a>
        <a href="/biaya-pemeliharaan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Biaya Pemeliharaan</span></a>
        <a href="/rekomendasi-penghapusan-aset" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Rekomendasi Penghapusan</span></a>
      </nav>
    </div>
  </dialog>

  <!-- Toast Simulasi -->
  <div id="part-toast" hidden class="fixed bottom-4 right-4 z-30 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="part-toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    var parts = [
      { kode: 'SKC-PRJ-01', nama: 'Lampu Proyektor Epson ELPLP96', kat: 'Proyektor & AV', stok: 1, min: 2, harga: 350000 },
      { kode: 'SKC-AV-04', nama: 'Kabel HDMI High Speed 10m', kat: 'Proyektor & AV', stok: 6, min: 3, harga: 125000 },
      { kode: 'SKC-MIC-02', nama: 'Kapsul Mikrofon Wireless Shure', kat: 'Audio Kampus', stok: 2, min: 2, harga: 210000 },
      { kode: 'SKC-KOM-07', nama: 'RAM DDR4 8GB PC Lab Terpadu', kat: 'Komputer & Lab', stok: 4, min: 2, harga: 320000 },
      { kode: 'SKC-AC-03', nama: 'Kapasitor Kompresor AC Split 1.5 PK', kat: 'Pendingin Ruangan', stok: 0, min: 2, harga: 175000 },
      { kode: 'SKC-FRN-11', nama: 'Bantalan Kaki Kursi Kuliah Besi', kat: 'Furnitur Kampus', stok: 24, min: 10, harga: 15000 }
    ];
    var activePartTab = 'Semua';

    function partStatus(p) {
      if (p.stok === 0) return 'Habis';
      if (p.stok <= p.min) return 'Menipis';
      return 'Tersedia';
    }

    function partBadge(st) {
      if (st === 'Tersedia') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Tersedia</span>';
      if (st === 'Menipis') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Menipis</span>';
      return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">Habis</span>';
    }

    function formatRp(n) {
      return 'Rp' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function setPartTab(tab) {
      activePartTab = tab;
      document.querySelectorAll('.ptab-btn').forEach(function (btn) {
        var on = btn.getAttribute('data-ptab') === tab;
        btn.className = 'ptab-btn px-gutter-md py-gutter-xs rounded-full ' + (on ? 'bg-navy text-on-navy' : 'bg-surface border border-outline text-on-surface');
      });
      renderParts();
    }

    function showToast(msg) {
      var t = document.getElementById('part-toast');
      document.getElementById('part-toast-msg').textContent = msg;
      t.hidden = false;
      setTimeout(function () { t.hidden = true; }, 3200);
    }

    function pakaiPart(kode) {
      var p = parts.find(function (x) { return x.kode === kode; });
      if (!p) return;
      if (p.stok === 0) {
        showToast('Stok ' + p.nama + ' habis. Ajukan pengadaan ulang.');
        return;
      }
      p.stok -= 1;
      renderParts();
      showToast('Simulasi: 1 unit ' + p.nama + ' dicatat untuk PRB-2026-0001.');
    }

    function restokPart(kode) {
      var p = parts.find(function (x) { return x.kode === kode; });
      if (!p) return;
      p.stok += 3;
      renderParts();
      showToast('Simulasi: Stok ' + p.nama + ' ditambah +3 unit.');
    }

    function simTambahPart(e) {
      e.preventDefault();
      var nama = document.getElementById('inp-part-nama').value.trim();
      var kat = document.getElementById('inp-part-kat').value;
      var stok = parseInt(document.getElementById('inp-part-stok').value, 10) || 1;
      var harga = parseInt(document.getElementById('inp-part-harga').value, 10) || 50000;
      parts.unshift({ kode: 'SKC-BARU-0' + (parts.length + 1), nama: nama, kat: kat, stok: stok, min: 2, harga: harga });
      document.getElementById('modal-tambah-part').close();
      e.target.reset();
      renderParts();
      showToast('Simulasi: Suku cadang "' + nama + '" ditambahkan.');
    }

    function renderParts() {
      var q = (document.getElementById('part-search').value || '').toLowerCase();
      var list = parts.filter(function (p) {
        var st = partStatus(p);
        var matchTab = activePartTab === 'Semua' || st === activePartTab;
        var matchQ = !q || p.nama.toLowerCase().includes(q) || p.kode.toLowerCase().includes(q);
        return matchTab && matchQ;
      });

      document.getElementById('part-tbody').innerHTML = list.map(function (p) {
        var st = partStatus(p);
        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + p.kode + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + p.nama + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + p.kat + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + p.stok + ' / ' + p.min + ' unit</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + formatRp(p.harga) + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + partBadge(st) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><div class="inline-flex items-center gap-gutter-xs">' +
            '<button type="button" onclick="pakaiPart(\'' + p.kode + '\')" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Pakai</span></button>' +
            '<button type="button" onclick="restokPart(\'' + p.kode + '\')" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Restok</span></button>' +
          '</div></td>' +
        '</tr>';
      }).join('');

      document.getElementById('part-cards').innerHTML = list.map(function (p) {
        var st = partStatus(p);
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + p.kode + '</span>' + partBadge(st) + '</div>' +
          '<span data-design-text-token="title-md" class="font-title text-title-md text-navy">' + p.nama + '</span>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">' + p.kat + ' · Stok: ' + p.stok + ' (Min ' + p.min + ') · ' + formatRp(p.harga) + '</span>' +
          '<div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-outline-variant">' +
            '<button type="button" onclick="pakaiPart(\'' + p.kode + '\')" class="flex-1 px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Pakai</span></button>' +
            '<button type="button" onclick="restokPart(\'' + p.kode + '\')" class="flex-1 px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Restok</span></button>' +
          '</div>' +
        '</article>';
      }).join('');
    }

    function toggleAdminSidebar() {
      var aside = document.getElementById('admin-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      var collapsed = aside.classList.contains('md:w-20');
      if (collapsed) {
        aside.classList.remove('md:w-20'); aside.classList.add('md:w-64');
        labels.forEach(function (el) { el.classList.remove('hidden'); });
      } else {
        aside.classList.remove('md:w-64'); aside.classList.add('md:w-20');
        labels.forEach(function (el) { el.classList.add('hidden'); });
      }
    }

    renderParts();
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
