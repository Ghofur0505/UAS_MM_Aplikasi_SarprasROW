@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Perbaikan — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Manajemen Perbaikan</span>
          </div>
        </div>
        <a href="/detail-dan-form-pekerjaan-perbaikan" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Pekerjaan Baru</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Daftar Pekerjaan Perbaikan Aset</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
              Setiap pekerjaan perbaikan terhubung dengan nomor laporan kerusakan dan kebutuhan suku cadang.
            </p>
          </section>

          <!-- Filter Status -->
          <section class="flex flex-wrap gap-gutter-xs">
            <button type="button" onclick="setRepTab(&#39;Semua&#39;)" data-rtab="Semua" class="rtab-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Semua (5)</span></button>
            <button type="button" onclick="setRepTab(&#39;Menunggu Perbaikan&#39;)" data-rtab="Menunggu Perbaikan" class="rtab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Menunggu Perbaikan</span></button>
            <button type="button" onclick="setRepTab(&#39;Sedang Diperbaiki&#39;)" data-rtab="Sedang Diperbaiki" class="rtab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Sedang Diperbaiki</span></button>
            <button type="button" onclick="setRepTab(&#39;Menunggu Suku Cadang&#39;)" data-rtab="Menunggu Suku Cadang" class="rtab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Menunggu Suku Cadang</span></button>
            <button type="button" onclick="setRepTab(&#39;Selesai&#39;)" data-rtab="Selesai" class="rtab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Selesai</span></button>
            <button type="button" onclick="setRepTab(&#39;Gagal Diperbaiki&#39;)" data-rtab="Gagal Diperbaiki" class="rtab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Gagal Diperbaiki</span></button>
          </section>

          <!-- Tabel Desktop & Tablet -->
          <section class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Perbaikan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Laporan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Barang</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Teknisi</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tgl Mulai</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Target Selesai</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Estimasi Biaya</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="job-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Mobile -->
          <section id="job-cards" class="md:hidden flex flex-col gap-gutter-sm"></section>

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
        <a href="/daftar-laporan-kerusakan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan Kerusakan</span></a>
        <a href="/manajemen-perbaikan" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Perbaikan</span></a>
        <a href="/manajemen-suku-cadang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Suku Cadang</span></a>
      </nav>
    </div>
  </dialog>

  <script>
    var jobs = [
      { id: 'PRB-2026-0001', lap: 'KRS-2026-0001', kode: 'INV-PRJ-001', nama: 'Proyektor Epson', jenis: 'Gambar tidak tampil', teknisi: 'Budi Santoso', mulai: '28 Des 2026', target: '30 Des 2026', biaya: 'Rp350.000', status: 'Sedang Diperbaiki' },
      { id: 'PRB-2026-0002', lap: 'KRS-2026-0006', kode: 'INV-PC-004', nama: 'Komputer Lab 04', jenis: 'Ganti SSD & RAM', teknisi: 'Budi Santoso', mulai: '28 Des 2026', target: '31 Des 2026', biaya: 'Rp620.000', status: 'Menunggu Suku Cadang' },
      { id: 'PRB-2026-0003', lap: 'KRS-2026-0005', kode: 'INV-AC-004', nama: 'AC Split Daikin 2PK', jenis: 'Servis & isi freon', teknisi: 'Teknisi Mitra Tuban', mulai: '29 Des 2026', target: '30 Des 2026', biaya: 'Rp250.000', status: 'Menunggu Perbaikan' },
      { id: 'PRB-2026-0004', lap: 'KRS-2026-0003', kode: 'INV-LPT-003', nama: 'Laptop ASUS VivoBook', jenis: 'Engsel layar longgar', teknisi: 'Budi Santoso', mulai: '21 Des 2026', target: '22 Des 2026', biaya: 'Rp150.000', status: 'Selesai' },
      { id: 'PRB-2026-0005', lap: 'KRS-2026-0004', kode: 'INV-KRS-018', nama: 'Kursi Kuliah Lipat', jenis: 'Rangka patah', teknisi: 'Sutrisno, S.Kom.', mulai: '25 Des 2026', target: '26 Des 2026', biaya: 'Rp0', status: 'Gagal Diperbaiki' }
    ];
    var activeRep = 'Semua';

    function repBadge(s) {
      var cls = 'bg-light-blue text-on-light-blue';
      if (s === 'Selesai') cls = 'bg-success-container text-on-success-container';
      else if (s === 'Sedang Diperbaiki' || s === 'Menunggu Suku Cadang' || s === 'Menunggu Persetujuan') cls = 'bg-warning-container text-on-warning-container';
      else if (s === 'Gagal Diperbaiki') cls = 'bg-danger-container text-on-danger-container';
      return '<span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full ' + cls + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + s + '</span></span>';
    }

    function setRepTab(t) {
      activeRep = t;
      document.querySelectorAll('.rtab-btn').forEach(function (b) {
        b.className = b.getAttribute('data-rtab') === t
          ? 'rtab-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy'
          : 'rtab-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface';
      });
      renderJobs();
    }

    function renderJobs() {
      var list = jobs.filter(function (j) { return activeRep === 'Semua' || j.status === activeRep; });
      document.getElementById('job-tbody').innerHTML = list.map(function (j) {
        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + j.id + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">' + j.lap + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + j.nama + '</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + j.kode + ' · ' + j.jenis + '</span></div></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + j.teknisi + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + j.mulai + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + j.target + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + j.biaya + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + repBadge(j.status) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right">' +
            '<div class="inline-flex items-center gap-gutter-xs">' +
              '<a href="/detail-dan-form-pekerjaan-perbaikan" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Detail</span></a>' +
              '<a href="/konfirmasi-penyelesaian-perbaikan" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Selesaikan</span></a>' +
            '</div>' +
          '</td>' +
        '</tr>';
      }).join('');

      document.getElementById('job-cards').innerHTML = list.map(function (j) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + j.id + '</span>' + repBadge(j.status) + '</div>' +
          '<span data-design-text-token="title-md" class="font-title text-title-md text-navy">' + j.nama + '</span>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + j.teknisi + ' · Target: ' + j.target + ' · ' + j.biaya + '</span>' +
          '<div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-outline-variant">' +
            '<a href="/detail-dan-form-pekerjaan-perbaikan" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Detail</span></a>' +
            '<a href="/konfirmasi-penyelesaian-perbaikan" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Selesaikan</span></a>' +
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

    renderJobs();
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
