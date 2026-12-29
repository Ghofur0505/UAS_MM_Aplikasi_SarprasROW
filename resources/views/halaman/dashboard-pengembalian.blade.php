@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pengembalian — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Dashboard Pengembalian</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/manajemen-keterlambatan-denda" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">schedule</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Cek Keterlambatan</span>
          </a>
          <a href="/manajemen-pengembalian" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">rule</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Kelola Pengembalian</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Header Halaman -->
          <section class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Dashboard Pengembalian Sarana &amp; Prasarana</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
                Pantau proses pengembalian barang kampus UNIROW Tuban, antrean pemeriksaan fisik, pengembalian bertahap, keterlambatan, dan tindak lanjut aset bermasalah.
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
              <a href="/pemeriksaan-kondisi-barang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline text-navy hover:bg-light-blue">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">troubleshoot</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Mulai Pemeriksaan</span>
              </a>
              <a href="/barang-rusak-hilang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-surface border border-outline text-danger hover:bg-danger-container/40">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">report_problem</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Aset Bermasalah</span>
              </a>
            </div>
          </section>

          <!-- 8 Kartu Statistik Pengembalian -->
          <section aria-label="Ringkasan statistik pengembalian" class="grid grid-cols-2 md:grid-cols-4 gap-gutter-sm items-stretch">
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Pengembalian</span>
                <span class="material-symbols-outlined text-title-md text-navy" aria-hidden="true">assignment_return</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">128</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Semester Genap 2026</span>
            </article>

            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Menunggu Pemeriksaan</span>
                <span class="material-symbols-outlined text-title-md text-warning" aria-hidden="true">pending_actions</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">4</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Belum masuk stok tersedia</span>
            </article>

            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pengembalian Selesai</span>
                <span class="material-symbols-outlined text-title-md text-success" aria-hidden="true">check_circle</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">112</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Terverifikasi petugas</span>
            </article>

            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pengembalian Terlambat</span>
                <span class="material-symbols-outlined text-title-md text-danger" aria-hidden="true">schedule</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">6</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">2 belum lunas denda</span>
            </article>

            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Barang Rusak</span>
                <span class="material-symbols-outlined text-title-md text-warning" aria-hidden="true">build</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">3</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">2 ringan · 1 berat</span>
            </article>

            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Barang Hilang</span>
                <span class="material-symbols-outlined text-title-md text-danger" aria-hidden="true">search_off</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">1</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Laporan kehilangan aktif</span>
            </article>

            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pengembalian Sebagian</span>
                <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">pie_chart</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-primary tabular-nums">2</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Bertahap / sisa dipinjam</span>
            </article>

            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Menunggu Tindak Lanjut</span>
                <span class="material-symbols-outlined text-title-md text-navy" aria-hidden="true">engineering</span>
              </div>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">4</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Siap ke Modul Pemeliharaan</span>
            </article>
          </section>

          <!-- Visualisasi: 3 Grafik + Aktivitas Terbaru -->
          <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md">

            <!-- Grafik Pengembalian Per Bulan -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Grafik Pengembalian per Bulan</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jan – Jun 2026</span>
              </div>
              <div class="grid grid-cols-6 gap-gutter-sm items-end h-44 pt-gutter-md border-b border-outline-variant">
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">14</span>
                  <div class="w-full max-w-10 rounded-t bg-primary/80" style="height: 45%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Jan</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">19</span>
                  <div class="w-full max-w-10 rounded-t bg-primary/80" style="height: 60%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Feb</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">24</span>
                  <div class="w-full max-w-10 rounded-t bg-primary/80" style="height: 75%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Mar</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">21</span>
                  <div class="w-full max-w-10 rounded-t bg-primary/80" style="height: 66%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Apr</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28</span>
                  <div class="w-full max-w-10 rounded-t bg-navy" style="height: 88%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Mei</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary tabular-nums">22</span>
                  <div class="w-full max-w-10 rounded-t bg-primary" style="height: 70%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pb-gutter-xs">Jun</span>
                </div>
              </div>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Puncak pengembalian terjadi pada Mei (28 transaksi) saat agenda wisuda &amp; seminar UKM.</span>
            </article>

            <!-- Grafik Kondisi Barang Dikembalikan -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Kondisi Barang Dikembalikan</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total 342 unit</span>
              </div>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Baik &amp; Layak Pakai</span>
                    <span data-design-text-token="label-md" class="font-label text-label-md text-success tabular-nums">318 unit (93,0%)</span>
                  </div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                    <div class="h-full bg-success rounded-full" style="width: 93%"></div>
                  </div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Rusak Ringan</span>
                    <span data-design-text-token="label-md" class="font-label text-label-md text-warning tabular-nums">14 unit (4,1%)</span>
                  </div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                    <div class="h-full bg-warning rounded-full" style="width: 12%"></div>
                  </div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Rusak Berat</span>
                    <span data-design-text-token="label-md" class="font-label text-label-md text-danger tabular-nums">7 unit (2,0%)</span>
                  </div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                    <div class="h-full bg-danger rounded-full" style="width: 7%"></div>
                  </div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Hilang / Perlu Pemeriksaan</span>
                    <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">3 unit (0,9%)</span>
                  </div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                    <div class="h-full bg-navy rounded-full" style="width: 4%"></div>
                  </div>
                </div>
              </div>
            </article>

            <!-- Grafik Jumlah Keterlambatan -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Tren Keterlambatan Pengembalian</h2>
                <a href="/manajemen-keterlambatan-denda" class="text-primary hover:underline">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Rincian</span>
                </a>
              </div>
              <div class="grid grid-cols-6 gap-gutter-sm items-end h-36 pt-gutter-sm border-b border-outline-variant">
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">2</span>
                  <div class="w-full max-w-8 rounded-t bg-warning/80" style="height: 30%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Jan</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">1</span>
                  <div class="w-full max-w-8 rounded-t bg-warning/80" style="height: 18%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Feb</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">4</span>
                  <div class="w-full max-w-8 rounded-t bg-danger/80" style="height: 60%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Mar</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">3</span>
                  <div class="w-full max-w-8 rounded-t bg-warning/80" style="height: 45%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Apr</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">5</span>
                  <div class="w-full max-w-8 rounded-t bg-danger" style="height: 75%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant pb-gutter-xs">Mei</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-danger tabular-nums">2</span>
                  <div class="w-full max-w-8 rounded-t bg-warning" style="height: 30%"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pb-gutter-xs">Jun</span>
                </div>
              </div>
            </article>

            <!-- Aktivitas Pengembalian Terbaru -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Aktivitas Pengembalian Terbaru</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Hari ini</span>
              </div>
              <ul class="flex flex-col gap-gutter-sm">
                <li class="flex items-start gap-gutter-sm pb-gutter-sm border-b border-outline-variant">
                  <span class="w-8 h-8 rounded-full bg-light-blue text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment_return</span>
                  </span>
                  <div class="flex flex-col min-w-0">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">PNG-2026-0001 diajukan Andi Pratama</span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pengembalian sebagian (Proyektor, Mikrofon, Kursi Lipat) · 10 menit lalu</span>
                  </div>
                </li>
                <li class="flex items-start gap-gutter-sm pb-gutter-sm border-b border-outline-variant">
                  <span class="w-8 h-8 rounded-full bg-warning-container text-on-warning-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">build</span>
                  </span>
                  <div class="flex flex-col min-w-0">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Pemeriksaan PNG-2026-0003 mencatat Rusak Ringan</span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Diperiksa oleh Sutrisno, S.Kom. · 1 jam lalu</span>
                  </div>
                </li>
                <li class="flex items-start gap-gutter-sm">
                  <span class="w-8 h-8 rounded-full bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                  </span>
                  <div class="flex flex-col min-w-0">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">PNG-2026-0002 selesai &amp; stok dikembalikan</span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Rina Kartika (UKM Seni) · Tepat waktu · 3 jam lalu</span>
                  </div>
                </li>
              </ul>
            </article>

          </section>

          <!-- Daftar Pengembalian Terbaru -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
              <div class="flex flex-col">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Daftar Pengembalian Terbaru</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Menampilkan 5 transaksi pengembalian terakhir yang perlu perhatian admin</span>
              </div>
              <a href="/manajemen-pengembalian" class="inline-flex items-center gap-gutter-xs text-primary hover:underline">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Lihat Semua Pengembalian</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>

            <!-- Tabel Desktop & Tablet -->
            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="border-b border-outline-variant bg-surface-container/60">
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Pengembalian</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Permohonan</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Nama Peminjam</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tgl Pengembalian</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Jumlah Barang</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kondisi</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status Pemeriksaan</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr class="hover:bg-surface-container/40">
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PNG-2026-0001</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">SPR-2026-00125</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Andi Pratama</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">28 Jun 2026</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">32 / 53 unit</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Baik (Dilaporkan)</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Pengembalian Sebagian</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm text-right">
                      <div class="inline-flex items-center gap-gutter-xs">
                        <a href="/detail-pengembalian" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue hover:bg-primary hover:text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Detail</span></a>
                        <a href="/pemeriksaan-kondisi-barang" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy"><span data-design-text-token="label-sm" class="font-label text-label-sm">Periksa</span></a>
                      </div>
                    </td>
                  </tr>
                  <tr class="hover:bg-surface-container/40">
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PNG-2026-0002</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">SPR-2026-00118</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Rina Kartika</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">28 Jun 2026</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">4 / 4 unit</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Baik</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Selesai</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm text-right">
                      <a href="/detail-pengembalian" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue hover:bg-primary hover:text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Detail</span></a>
                    </td>
                  </tr>
                  <tr class="hover:bg-surface-container/40">
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PNG-2026-0003</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">SPR-2026-00112</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Bagus Santoso</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-danger tabular-nums">27 Jun 2026</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">3 / 3 unit</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Rusak Ringan</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Terlambat (3 Hari)</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm text-right">
                      <div class="inline-flex items-center gap-gutter-xs">
                        <a href="/manajemen-keterlambatan-denda" class="px-gutter-sm py-gutter-xs rounded border border-outline text-navy hover:bg-surface-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Denda</span></a>
                        <a href="/pemeriksaan-kondisi-barang" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy"><span data-design-text-token="label-sm" class="font-label text-label-sm">Periksa</span></a>
                      </div>
                    </td>
                  </tr>
                  <tr class="hover:bg-surface-container/40">
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PNG-2026-0004</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">SPR-2026-00109</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Siti Nurhaliza, M.Pd.</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">26 Jun 2026</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">2 / 2 unit</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Rusak Berat</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Pemeriksaan</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm text-right">
                      <a href="/barang-rusak-hilang" class="px-gutter-sm py-gutter-xs rounded bg-danger text-on-danger hover:bg-navy"><span data-design-text-token="label-sm" class="font-label text-label-sm">Tindak Lanjut</span></a>
                    </td>
                  </tr>
                  <tr class="hover:bg-surface-container/40">
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PNG-2026-0005</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">SPR-2026-00104</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">UKM Mapala Ronggolawe</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">25 Jun 2026</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">7 / 8 unit</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">1 Unit Hilang</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Sedang Diperiksa</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm text-right">
                      <a href="/barang-rusak-hilang" class="px-gutter-sm py-gutter-xs rounded bg-danger text-on-danger hover:bg-navy"><span data-design-text-token="label-sm" class="font-label text-label-sm">Laporan Hilang</span></a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Kartu Mobile -->
            <div class="md:hidden flex flex-col gap-gutter-sm">
              <article class="border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-xs">
                  <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PNG-2026-0001</span>
                  <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Pengembalian Sebagian</span></span>
                </div>
                <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Andi Pratama</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">SPR-2026-00125 · 32 / 53 unit · 28 Jun 2026</span>
                <div class="flex items-center gap-gutter-xs pt-gutter-xs">
                  <a href="/detail-pengembalian" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Detail</span></a>
                  <a href="/pemeriksaan-kondisi-barang" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Periksa</span></a>
                </div>
              </article>
              <article class="border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-xs">
                  <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PNG-2026-0003</span>
                  <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Terlambat (3 Hari)</span></span>
                </div>
                <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Bagus Santoso</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">SPR-2026-00112 · Rusak Ringan · 27 Jun 2026</span>
                <div class="flex items-center gap-gutter-xs pt-gutter-xs">
                  <a href="/manajemen-keterlambatan-denda" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded border border-outline text-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Denda</span></a>
                  <a href="/pemeriksaan-kondisi-barang" class="flex-1 text-center px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Periksa</span></a>
                </div>
              </article>
            </div>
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
          <a href="/dashboard-admin" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Utama</span></a>
          <a href="/manajemen-permohonan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Permohonan</span></a>
          <a href="/inventaris-barang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span></a>
          <a href="/dashboard-pengembalian" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pengembalian</span></a>
          <a href="/manajemen-pengembalian" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Pengembalian</span></a>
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
