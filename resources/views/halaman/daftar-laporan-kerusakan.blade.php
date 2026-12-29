@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Laporan Kerusakan — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Daftar Laporan Kerusakan</span>
          </div>
        </div>
        <a href="/form-laporan-kerusakan" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Buat Laporan</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Manajemen Laporan Kerusakan</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
              Kelola laporan kerusakan fasilitas kampus. Barang dengan laporan aktif otomatis tidak tersedia untuk peminjaman hingga dinyatakan layak.
            </p>
          </section>

          <!-- Tabs Status -->
          <section class="flex flex-wrap gap-gutter-xs">
            <button type="button" onclick="setTab(&#39;Semua&#39;)" data-tab="Semua" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Semua Laporan</span></button>
            <button type="button" onclick="setTab(&#39;Menunggu Pemeriksaan&#39;)" data-tab="Menunggu Pemeriksaan" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Menunggu Pemeriksaan</span></button>
            <button type="button" onclick="setTab(&#39;Dalam Pemeriksaan&#39;)" data-tab="Dalam Pemeriksaan" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Dalam Pemeriksaan</span></button>
            <button type="button" onclick="setTab(&#39;Menunggu Perbaikan&#39;)" data-tab="Menunggu Perbaikan" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Menunggu Perbaikan</span></button>
            <button type="button" onclick="setTab(&#39;Sedang Diperbaiki&#39;)" data-tab="Sedang Diperbaiki" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Sedang Diperbaiki</span></button>
            <button type="button" onclick="setTab(&#39;Selesai&#39;)" data-tab="Selesai" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Selesai</span></button>
            <button type="button" onclick="setTab(&#39;Tidak Dapat Diperbaiki&#39;)" data-tab="Tidak Dapat Diperbaiki" class="tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Tidak Dapat Diperbaiki</span></button>
          </section>

          <!-- Filter & Pencarian -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-sm">
            <div class="flex flex-col gap-gutter-xs">
              <label for="q-search" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Cari No. Laporan / Barang</label>
              <input id="q-search" type="text" oninput="filterReports()" placeholder="KRS-2026-0001 atau Proyektor..." class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="f-kat" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kategori Barang</label>
              <select id="f-kat" onchange="filterReports()" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
                <option value="Semua">Semua Kategori</option>
                <option value="Audio Visual">Audio Visual</option>
                <option value="IT &amp; Komputer">IT &amp; Komputer</option>
                <option value="Furnitur">Furnitur</option>
                <option value="Fasilitas Ruangan">Fasilitas Ruangan</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="f-level" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tingkat Kerusakan</label>
              <select id="f-level" onchange="filterReports()" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
                <option value="Semua">Semua Tingkat</option>
                <option value="Ringan">Ringan</option>
                <option value="Sedang">Sedang</option>
                <option value="Berat">Berat</option>
                <option value="Tidak dapat digunakan">Tidak dapat digunakan</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="f-date" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tanggal Laporan</label>
              <input id="f-date" type="date" onchange="filterReports()" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
            </div>
          </section>

          <!-- Tabel Desktop & Tablet -->
          <section class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Laporan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kode</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Nama Barang</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Lokasi</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tanggal</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Jenis Kerusakan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tingkat</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Pelapor</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="rep-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Mobile -->
          <section id="rep-cards" class="md:hidden flex flex-col gap-gutter-sm"></section>

        </div>
      </main>
    </div>
  </div>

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
        <a href="/daftar-laporan-kerusakan" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan Kerusakan</span></a>
        <a href="/pemeriksaan-dan-diagnosis-kerusakan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pemeriksaan Kerusakan</span></a>
        <a href="/manajemen-perbaikan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Perbaikan</span></a>
      </nav>
    </div>
  </dialog>

  <script>
    var reports = [
      { id: 'KRS-2026-0001', kode: 'INV-PRJ-001', nama: 'Proyektor Epson', kat: 'Audio Visual', lokasi: 'Gedung A', tgl: '2026-12-26', tglText: '26 Des 2026', jenis: 'Gambar proyektor tidak tampil', tingkat: 'Sedang', pelapor: 'Andi Pratama', status: 'Sedang Diperbaiki' },
      { id: 'KRS-2026-0002', kode: 'INV-MIC-003', nama: 'Mikrofon Wireless', kat: 'Audio Visual', lokasi: 'Gudang A', tgl: '2026-12-27', tglText: '27 Des 2026', jenis: 'Gangguan suara / putus-putus', tingkat: 'Ringan', pelapor: 'Sutrisno, S.Kom.', status: 'Menunggu Pemeriksaan' },
      { id: 'KRS-2026-0003', kode: 'INV-LPT-003', nama: 'Laptop ASUS VivoBook', kat: 'IT & Komputer', lokasi: 'Lab Komputer 2', tgl: '2026-12-20', tglText: '20 Des 2026', jenis: 'Engsel layar longgar', tingkat: 'Ringan', pelapor: 'Siti Nurhaliza, M.Pd.', status: 'Selesai' },
      { id: 'KRS-2026-0004', kode: 'INV-KRS-018', nama: 'Kursi Kuliah Lipat', kat: 'Furnitur', lokasi: 'Ruang Kelas B2', tgl: '2026-12-25', tglText: '25 Des 2026', jenis: 'Rangka patah pada sambungan', tingkat: 'Berat', pelapor: 'Bagus Santoso', status: 'Tidak Dapat Diperbaiki' },
      { id: 'KRS-2026-0005', kode: 'INV-AC-004', nama: 'AC Split Daikin 2PK', kat: 'Fasilitas Ruangan', lokasi: 'Ruang Rapat Utama', tgl: '2026-12-27', tglText: '27 Des 2026', jenis: 'Kurang dingin & bocor air', tingkat: 'Sedang', pelapor: 'Drs. Hendra Wijaya', status: 'Menunggu Perbaikan' },
      { id: 'KRS-2026-0006', kode: 'INV-PC-004', nama: 'Komputer Lab 04', kat: 'IT & Komputer', lokasi: 'Lab Komputer 1', tgl: '2026-12-28', tglText: '28 Des 2026', jenis: 'Perlu penggantian komponen SSD', tingkat: 'Berat', pelapor: 'Rina Kartika', status: 'Dalam Pemeriksaan' }
    ];
    var activeTab = 'Semua';

    function badgeStatus(s) {
      var cls = 'bg-light-blue text-on-light-blue';
      if (s === 'Selesai') cls = 'bg-success-container text-on-success-container';
      else if (s === 'Sedang Diperbaiki' || s === 'Menunggu Perbaikan' || s === 'Dalam Pemeriksaan') cls = 'bg-warning-container text-on-warning-container';
      else if (s === 'Tidak Dapat Diperbaiki') cls = 'bg-danger-container text-on-danger-container';
      return '<span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full ' + cls + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + s + '</span></span>';
    }

    function setTab(t) {
      activeTab = t;
      document.querySelectorAll('.tab-btn').forEach(function (b) {
        b.className = b.getAttribute('data-tab') === t
          ? 'tab-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy'
          : 'tab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface';
      });
      filterReports();
    }

    function filterReports() {
      var q = document.getElementById('q-search').value.trim().toLowerCase();
      var k = document.getElementById('f-kat').value;
      var l = document.getElementById('f-level').value;
      var d = document.getElementById('f-date').value;

      var list = reports.filter(function (r) {
        return (activeTab === 'Semua' || r.status === activeTab) &&
          (!q || r.id.toLowerCase().indexOf(q) !== -1 || r.nama.toLowerCase().indexOf(q) !== -1 || r.kode.toLowerCase().indexOf(q) !== -1) &&
          (k === 'Semua' || r.kat === k) &&
          (l === 'Semua' || r.tingkat === l) &&
          (!d || r.tgl === d);
      });

      document.getElementById('rep-tbody').innerHTML = list.map(function (r) {
        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + r.id + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">' + r.kode + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + r.nama + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.lokasi + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + r.tglText + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + r.jenis + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">' + r.tingkat + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.pelapor + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + badgeStatus(r.status) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right">' +
            '<div class="inline-flex items-center gap-gutter-xs">' +
              '<a href="/pemeriksaan-dan-diagnosis-kerusakan" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Periksa</span></a>' +
              '<a href="/detail-dan-form-pekerjaan-perbaikan" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Proses</span></a>' +
            '</div>' +
          '</td>' +
        '</tr>';
      }).join('');

      document.getElementById('rep-cards').innerHTML = list.map(function (r) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between">' +
            '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + r.id + '</span>' +
            badgeStatus(r.status) +
          '</div>' +
          '<span data-design-text-token="title-md" class="font-title text-title-md text-navy">' + r.nama + ' (' + r.kode + ')</span>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + r.lokasi + ' · ' + r.tingkat + ' · ' + r.tglText + '</span>' +
          '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + r.jenis + '</p>' +
          '<div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-outline-variant">' +
            '<a href="/pemeriksaan-dan-diagnosis-kerusakan" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Periksa</span></a>' +
            '<a href="/detail-dan-form-pekerjaan-perbaikan" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Proses Perbaikan</span></a>' +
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

    filterReports();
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
