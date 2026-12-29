@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Scan QR Code — SaprasROW UNIROW Tuban</title>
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
    <aside id="admin-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <div class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">apartment</span>
          </div>
          <div class="flex flex-col min-w-0">
            <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW</span>
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Admin Sarpras</span>
          </div>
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
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0"><span data-design-text-token="label-lg" class="font-label text-label-lg">HW</span></div>
        <div class="flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">Drs. Hendra Wijaya</span>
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Scan QR Code</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Scan QR Code Barang</span>
          </div>
        </div>
        <a href="/manajemen-qr-code" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
          <span data-design-text-token="label-md" class="font-label text-label-md">Daftar QR Code</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Pemindai QR Code Inventaris</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Arahkan kamera ke label QR Code barang atau masukkan kode inventaris secara manual. Pada prototype ini, pemindaian berjalan sebagai simulasi interaktif.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

            <!-- Area Simulasi Scanner -->
            <section class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="bg-navy rounded-md p-gutter-lg flex flex-col items-center justify-center text-center gap-gutter-md min-h-64 relative">
                <div class="w-44 h-44 border-2 border-dashed border-light-blue rounded-md flex flex-col items-center justify-center gap-gutter-xs p-gutter-sm">
                  <span class="material-symbols-outlined text-headline-lg text-light-blue" aria-hidden="true">qr_code_scanner</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-navy">Bingkai Simulasi QR</span>
                </div>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">
                  Mode Simulasi Prototype (kamera perangkat tidak aktif)
                </span>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-sm">
                <button type="button" onclick="simulateScan(&#39;INV-001&#39;)" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">Mulai Scan (Simulasi)</span>
                </button>
                <button type="button" onclick="document.getElementById(&#39;manual-code&#39;).focus()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">keyboard</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Input Manual</span>
                </button>
              </div>

              <form onsubmit="handleManualSubmit(event)" class="flex flex-col gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <label for="manual-code" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Input Kode Inventaris Manual</label>
                <div class="flex gap-gutter-xs">
                  <input type="text" id="manual-code" placeholder="Contoh: INV-001 atau INV-006" class="flex-1 rounded border border-outline bg-background px-gutter-md py-gutter-xs font-mono text-mono-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-navy text-on-navy">
                    <span data-design-text-token="label-md" class="font-label text-label-md">Cari</span>
                  </button>
                </div>
              </form>

              <div class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pilih cepat simulasi barang:</span>
                <div class="flex flex-wrap gap-gutter-xs">
                  <button type="button" onclick="simulateScan(&#39;INV-001&#39;)" class="px-gutter-sm py-0.5 rounded bg-surface-container text-navy hover:bg-light-blue"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm">INV-001</span></button>
                  <button type="button" onclick="simulateScan(&#39;INV-002&#39;)" class="px-gutter-sm py-0.5 rounded bg-surface-container text-navy hover:bg-light-blue"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm">INV-002</span></button>
                  <button type="button" onclick="simulateScan(&#39;INV-007&#39;)" class="px-gutter-sm py-0.5 rounded bg-surface-container text-navy hover:bg-light-blue"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm">INV-007</span></button>
                  <button type="button" onclick="simulateScan(&#39;INV-006&#39;)" class="px-gutter-sm py-0.5 rounded bg-danger-container text-on-danger-container"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm">INV-006 (Nonaktif)</span></button>
                </div>
              </div>
            </section>

            <!-- Hasil Pemindaian -->
            <section class="lg:col-span-7 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Hasil Identifikasi Barang</h2>
                <span id="scan-badge" class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Simulasi Terbaca</span>
                </span>
              </div>

              <!-- Peringatan QR Nonaktif -->
              <div id="qr-disabled-alert" hidden role="alert" class="bg-danger-container text-on-danger-container rounded-md p-gutter-md flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">block</span>
                <div class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">QR Code Tidak Aktif</span>
                  <span data-design-text-token="body-md" class="font-body text-body-md">QR Code barang ini telah dinonaktifkan sehingga tidak dapat digunakan untuk membuka transaksi baru.</span>
                </div>
              </div>

              <div class="flex flex-col sm:flex-row gap-gutter-md items-start">
                <img id="res-foto" src="/img/ui/7b3bc702.png" alt="Foto barang hasil scan" class="w-full sm:w-36 h-36 object-cover rounded-md border border-outline-variant shrink-0">
                <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
                  <div class="flex flex-wrap items-center gap-gutter-xs">
                    <span id="res-kode" data-design-text-token="mono-sm" class="font-mono text-mono-sm px-gutter-sm py-0.5 rounded bg-surface-container text-navy">INV-001</span>
                    <span id="res-status" class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Aktif</span></span>
                  </div>
                  <h3 id="res-nama" data-design-text-token="headline-md" class="font-headline text-headline-md text-navy">Proyektor Epson EB-X500</h3>
                  <span id="res-meta" data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Peralatan Multimedia · Gudang Utama Sarpras</span>
                  <span id="res-kondisi" data-design-text-token="label-md" class="font-label text-label-md text-navy">Kondisi: Baik</span>
                </div>
              </div>

              <!-- Ringkasan Stok -->
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm">
                <div class="bg-background border border-outline-variant rounded p-gutter-sm flex flex-col">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total</span>
                  <span id="res-total" data-design-text-token="title-lg" class="font-title text-title-lg text-navy tabular-nums">12</span>
                </div>
                <div class="bg-success-container/50 border border-success/20 rounded p-gutter-sm flex flex-col">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-success-container">Tersedia</span>
                  <span id="res-tersedia" data-design-text-token="title-lg" class="font-title text-title-lg text-success tabular-nums">8</span>
                </div>
                <div class="bg-light-blue border border-primary/20 rounded p-gutter-sm flex flex-col">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-light-blue">Dipinjam</span>
                  <span id="res-dipinjam" data-design-text-token="title-lg" class="font-title text-title-lg text-primary tabular-nums">2</span>
                </div>
                <div class="bg-warning-container/60 border border-warning/20 rounded p-gutter-sm flex flex-col">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-warning-container">Perbaikan</span>
                  <span id="res-perbaikan" data-design-text-token="title-lg" class="font-title text-title-lg text-warning tabular-nums">1</span>
                </div>
              </div>

              <!-- Tombol Aksi Cepat -->
              <div id="scan-actions" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm pt-gutter-xs border-t border-outline-variant">
                <a href="/detail-inventaris-barang" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-surface-container">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail Barang</span>
                </a>
                <a id="btn-masuk" href="/transaksi-barang-masuk" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-success text-on-primary hover:bg-success/90">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">input</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Catat Barang Masuk</span>
                </a>
                <a id="btn-keluar" href="/transaksi-barang-keluar" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">output</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Catat Barang Keluar</span>
                </a>
                <a id="btn-mutasi" href="/mutasi-lokasi-barang" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-navy text-on-navy hover:bg-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">move_up</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Catat Pemindahan Barang</span>
                </a>
              </div>
            </section>

          </div>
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
          <a href="/manajemen-qr-code" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_2</span><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen QR Code</span></a>
          <a href="/scan-qr-code" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_scanner</span><span data-design-text-token="label-md" class="font-label text-label-md">Scan QR Code</span></a>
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

  <script data-stitch-original-script="566ac4b9c8a9d5c0===../../images/proyektor_epson.jpg|||ad281ecad58649e6===../../images/sound_system_mic.jpg|||c01f997f270f11e7===../../images/kamera_tripod.jpg|||a893bf96537e1e62===../../images/ruang_rapat.jpg">
    var scanCatalog = {
      'INV-001': { kode: 'INV-001', nama: 'Proyektor Epson EB-X500', kategori: 'Peralatan Multimedia', lokasi: 'Gudang Utama Sarpras', total: 12, tersedia: 8, dipinjam: 2, perbaikan: 1, kondisi: 'Baik', status: 'Aktif', qrActive: true, foto: 'https://lh3.googleusercontent.com/aida/ALJJyrDVfJV8TP6RmU2Z_PQMnYuhn3zl0v6yKWdqbPA1tUnMO2d7nESAl1ZF9fU3fLGwRlx4Mf--gyKfLHyPNjN4gXVSK6mz1WLMc8R2whC6Lq6ZCe_Lrsso0Y-RgBVQKNaOuZoptqAQKLFs2m6ENL04-A2YU3MtDsJ2YGySyZFeObzg7MdHcPNTq2kJARySGT-ev0Q3CF6RKGIng9DO8M1KmvDMpctVu0ZEcJT2UuVOjMfC36Sxyqr83Rs_FJ8' },
      'INV-002': { kode: 'INV-002', nama: 'Mikrofon Wireless Shure', kategori: 'Peralatan Audio', lokasi: 'Gudang Auditorium', total: 10, tersedia: 6, dipinjam: 3, perbaikan: 1, kondisi: 'Baik', status: 'Aktif', qrActive: true, foto: 'https://lh3.googleusercontent.com/aida/ALJJyrDLTxCJo9SlcC4KqI94q9S-ingUVWjOpq7Q8LCNYfCaeXJ6Hx1eFePIL9IcyWovw3-i0nNXqPnypwsR4fWT4pmWP6qoxoaua6lQ1Hj8HqGnRrFzJIiPXM-15ihvCdZ5mCSetyc0YnZOeGmIi2TexXHWc183CXl0jCekDmmGpNGpKYevpommnbmvkb3b-kYkcUc3Hp9k9-82CYZOmGYglF9SvMNV5BkBHiXxwA_KjB_u4DzhDJZyjo99Hr4' },
      'INV-007': { kode: 'INV-007', nama: 'Kamera Digital DSLR Canon', kategori: 'Peralatan Multimedia', lokasi: 'Lab Komputer Terpadu', total: 6, tersedia: 2, dipinjam: 3, perbaikan: 1, kondisi: 'Perlu Servis', status: 'Stok Menipis', qrActive: true, foto: 'https://lh3.googleusercontent.com/aida/ALJJyrAFTxN2pE6sDIsSfPU--q1vs6274vTkxV-RQP8MSS3WvC0XuBqHgGTAnhe1TCb_0BwCwb4PYODY__Pl6oD8wRgc4EgzyE-8-TvBGVn4gV7dAI7oSU5oFnfqt8k1gmsJbmb1N3ExH_NvsYhDCpDYKifh54QO31ylduxqcyJw6eARy0_JRD61sqszkiwm8mYMmo0WfSJIOXkt-jPgo7LWteEOKhRMU8I4wcqoWC_dUYNS4N5aYzlaQJJD' },
      'INV-006': { kode: 'INV-006', nama: 'Kabel Roll 25 Meter', kategori: 'Peralatan Elektronik', lokasi: 'Gudang Utama Sarpras', total: 14, tersedia: 0, dipinjam: 0, perbaikan: 2, kondisi: 'Rusak Ringan', status: 'Tidak Aktif', qrActive: false, foto: 'https://lh3.googleusercontent.com/aida/ALJJyrBgDuRpDgjygO22_IFgZUyhq6MjzC3owYBUHW6EYjgG_8t7NUYgOQtresEmGpqIVACpt_cLNmGKPya2_1qX_SBXuxmzOjy6J1qoCzXeXbPZH7y8xjjrxRxNTngL6B5brTO5JhrMQd_KjWs-gWMO10mk59bYh71En4zedRqLpgYkufhs3TdFNpm7w2Zb7AzBGgQbch1JlgWcQ19DInA2BZSxs95o5LN5m2x7KQgP6qwTGdTF231m' }
    };

    function simulateScan(kode) {
      var item = scanCatalog[kode];
      if (!item) {
        showToast('Kode inventaris "' + kode + '" tidak ditemukan.');
        return;
      }
      document.getElementById('res-foto').src = item.foto;
      document.getElementById('res-kode').textContent = item.kode;
      document.getElementById('res-nama').textContent = item.nama;
      document.getElementById('res-meta').textContent = item.kategori + ' · ' + item.lokasi;
      document.getElementById('res-kondisi').textContent = 'Kondisi: ' + item.kondisi;
      document.getElementById('res-total').textContent = item.total;
      document.getElementById('res-tersedia').textContent = item.tersedia;
      document.getElementById('res-dipinjam').textContent = item.dipinjam;
      document.getElementById('res-perbaikan').textContent = item.perbaikan;

      var statusEl = document.getElementById('res-status');
      var disabledAlert = document.getElementById('qr-disabled-alert');
      var txLinks = ['btn-masuk', 'btn-keluar', 'btn-mutasi'];

      if (!item.qrActive) {
        statusEl.className = 'inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container';
        statusEl.innerHTML = '<span data-design-text-token="label-sm" class="font-label text-label-sm">Tidak Aktif</span>';
        disabledAlert.hidden = false;
        txLinks.forEach(function (id) {
          var el = document.getElementById(id);
          el.classList.add('opacity-40', 'pointer-events-none');
          el.setAttribute('aria-disabled', 'true');
        });
        showToast('QR Code ' + kode + ' berstatus Tidak Aktif — transaksi baru diblokir.');
      } else {
        statusEl.className = 'inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container';
        statusEl.innerHTML = '<span data-design-text-token="label-sm" class="font-label text-label-sm">' + item.status + '</span>';
        disabledAlert.hidden = true;
        txLinks.forEach(function (id) {
          var el = document.getElementById(id);
          el.classList.remove('opacity-40', 'pointer-events-none');
          el.removeAttribute('aria-disabled');
        });
        showToast('Simulasi identifikasi ' + kode + ' berhasil.');
      }
    }

    function handleManualSubmit(e) {
      e.preventDefault();
      var code = (document.getElementById('manual-code').value || '').trim().toUpperCase();
      if (!code) return;
      simulateScan(code);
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
