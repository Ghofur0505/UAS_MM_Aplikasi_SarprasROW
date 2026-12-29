@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Laporan &amp; Analitik — SaprasROW UNIROW Tuban</title>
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
          <a href="/dashboard-laporan-analitik" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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
          <span data-design-text-token="label-lg" class="font-label text-label-lg">BS</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">Budi Santoso</span>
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Laporan &amp; Analitik</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Dashboard Laporan &amp; Analitik</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/detail-statistik-analitik" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">insights</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Detail Analitik</span>
          </a>
          <a href="/laporan-operasional" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">description</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Buat Laporan</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Ringkasan Kinerja Sarana Prasarana</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
                Pantau utilisasi ruangan, sirkulasi barang inventaris, kepatuhan pengembalian, serta tren pemeliharaan fasilitas UNIROW Tuban.
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <label for="filter-periode" class="sr-only">Pilih periode laporan</label>
              <select id="filter-periode" onchange="ubahPeriode(this.value)" class="rounded border border-outline bg-surface text-on-surface px-gutter-md py-gutter-xs font-label text-label-md">
                <option value="Desember 2026">Desember 2026</option>
                <option value="Triwulan IV 2026">Triwulan IV 2026</option>
                <option value="Tahun Akademik 2026">Tahun Akademik 2026</option>
              </select>
            </div>
          </section>

          <!-- 6 Kartu KPI -->
          <section aria-label="Indikator kinerja utama Sarpras" class="grid grid-cols-2 md:grid-cols-3 gap-gutter-sm items-stretch">
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Permohonan</span>
              <span id="kpi-permohonan" data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">324</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-success tabular-nums">+12,5% dibanding bulan lalu</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tingkat Persetujuan</span>
              <span id="kpi-persetujuan" data-design-text-token="headline-md" class="font-headline text-headline-md text-primary tabular-nums">91,4%</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">296 disetujui dari 324</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Utilisasi Ruangan</span>
              <span id="kpi-utilisasi" data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">78,6%</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Aula &amp; Lab tertinggi</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tingkat Keterlambatan</span>
              <span id="kpi-terlambat" data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">4,2%</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">12 pengembalian terlambat</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Inventaris Layak Pakai</span>
              <span id="kpi-layak" data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">96,1%</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">394 dari 410 unit siap</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Biaya Pemeliharaan</span>
              <span id="kpi-biaya" data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">Rp 4.850.000</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">14 tiket perbaikan selesai</span>
            </article>
          </section>

          <!-- 4 Grafik & Peringkat -->
          <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md">
            <!-- Tren Bulanan -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Tren Permohonan Bulanan</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jul – Des 2026</span>
              </div>
              <div class="grid grid-cols-6 gap-gutter-sm items-end h-44 pt-gutter-sm">
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">184</span>
                  <div class="w-full bg-light-blue border border-outline-variant rounded-t h-16"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jul</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">242</span>
                  <div class="w-full bg-primary/40 rounded-t h-24"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Agu</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">298</span>
                  <div class="w-full bg-primary/70 rounded-t h-28"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Sep</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">276</span>
                  <div class="w-full bg-primary/60 rounded-t h-24"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Okt</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">288</span>
                  <div class="w-full bg-primary/80 rounded-t h-28"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Nov</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">324</span>
                  <div class="w-full bg-navy rounded-t h-32"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Des</span>
                </div>
              </div>
            </article>

            <!-- Fasilitas Paling Sering Dipinjam -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Ruangan Paling Sering Digunakan</h2>
                <a href="/detail-statistik-analitik" class="text-primary hover:underline">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Lihat Rincian</span>
                </a>
              </div>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Aula UNIROW</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">48 kegiatan (88%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-primary w-5/6"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Laboratorium Komputer</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">41 kegiatan (82%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-navy w-4/5"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Ruang Kelas A101</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">36 kegiatan (74%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-success w-3/4"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Lapangan UNIROW</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">29 kegiatan (68%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-warning w-2/3"></div></div>
                </div>
              </div>
            </article>

            <!-- Barang Paling Banyak Dipinjam -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Barang Inventaris Terpopuler</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Frekuensi Keluar</span>
              </div>
              <div class="divide-y divide-outline-variant">
                <div class="py-gutter-xs flex items-center justify-between">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-navy">Proyektor Epson EB-X500</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-primary tabular-nums">94 kali</span>
                </div>
                <div class="py-gutter-xs flex items-center justify-between">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-navy">Sound System Portable &amp; Mic</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">67 kali</span>
                </div>
                <div class="py-gutter-xs flex items-center justify-between">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-navy">Kursi Lipat Mahasiswa</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">52 kali</span>
                </div>
                <div class="py-gutter-xs flex items-center justify-between">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-navy">Kamera DSLR &amp; Tripod</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">38 kali</span>
                </div>
              </div>
            </article>

            <!-- Peminjam Paling Aktif -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Peminjam Paling Aktif</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kepatuhan 100%</span>
              </div>
              <div class="divide-y divide-outline-variant">
                <div class="py-gutter-xs flex items-center justify-between gap-gutter-sm">
                  <div class="flex flex-col">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">UKM Futsal UNIROW</span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Organisasi Kemahasiswaan</span>
                  </div>
                  <span data-design-text-token="label-md" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md tabular-nums">24 pinjaman</span>
                </div>
                <div class="py-gutter-xs flex items-center justify-between gap-gutter-sm">
                  <div class="flex flex-col">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Dr. Ahmad Fauzi</span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dosen · Fakultas Teknik</span>
                  </div>
                  <span data-design-text-token="label-md" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-md tabular-nums">18 pinjaman</span>
                </div>
                <div class="py-gutter-xs flex items-center justify-between gap-gutter-sm">
                  <div class="flex flex-col">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Andi Pratama</span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Mahasiswa · 202201001</span>
                  </div>
                  <span data-design-text-token="label-md" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-md tabular-nums">14 pinjaman</span>
                </div>
              </div>
            </article>
          </section>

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
        <a href="/dashboard-manajemen-pengguna" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pengguna</span></a>
        <a href="/jadwal-fasilitas" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Kalender Fasilitas</span></a>
        <a href="/dashboard-laporan-analitik" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Laporan</span></a>
        <a href="/laporan-operasional" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan Operasional</span></a>
        <a href="/detail-statistik-analitik" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Detail Analitik</span></a>
      </nav>
    </div>
  </dialog>

  <script>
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

    function ubahPeriode(periode) {
      var data = {
        'Desember 2026': ['324', '91,4%', '78,6%', '4,2%', '96,1%', 'Rp 4.850.000'],
        'Triwulan IV 2026': ['888', '90,2%', '75,4%', '4,8%', '95,8%', 'Rp 13.400.000'],
        'Tahun Akademik 2026': ['2.940', '89,7%', '72,1%', '5,1%', '94,9%', 'Rp 42.750.000']
      };
      var v = data[periode] || data['Desember 2026'];
      document.getElementById('kpi-permohonan').textContent = v[0];
      document.getElementById('kpi-persetujuan').textContent = v[1];
      document.getElementById('kpi-utilisasi').textContent = v[2];
      document.getElementById('kpi-terlambat').textContent = v[3];
      document.getElementById('kpi-layak').textContent = v[4];
      document.getElementById('kpi-biaya').textContent = v[5];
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
