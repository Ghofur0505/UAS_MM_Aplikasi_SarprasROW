@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Inventaris Barang — SaprasROW UNIROW Tuban</title>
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

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Contextual Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="/inventaris-barang" aria-label="Kembali ke Inventaris Barang" class="p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
          </a>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Inventaris Barang / Detail Barang</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Proyektor Epson EB-X500</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-xs">
          <button type="button" onclick="document.getElementById(&#39;qr-dialog&#39;).showModal()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_2</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Lihat QR Code</span>
          </button>
          <a href="/form-tambah-barang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Edit Barang</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- A. Identitas Barang & E. Panel Aksi Cepat -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-4">
              <img src="/img/ui/7b3bc702.png" alt="Foto Proyektor Epson EB-X500" class="w-full h-60 object-cover rounded-md border border-outline-variant">
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
              <div class="flex flex-wrap items-start justify-between gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex flex-wrap items-center gap-gutter-xs">
                    <span data-design-text-token="mono-sm" class="font-mono text-mono-sm px-gutter-sm py-0.5 rounded bg-surface-container text-navy">BRG-MM-001</span>
                    <span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue">
                      <span data-design-text-token="label-sm" class="font-label text-label-sm">Peralatan Multimedia</span>
                    </span>
                    <span id="item-status-badge" class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container">
                      <span data-design-text-token="label-sm" class="font-label text-label-sm">Aktif</span>
                    </span>
                  </div>
                  <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Proyektor Epson EB-X500</h1>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md border-t border-b border-outline-variant py-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Merek &amp; Spesifikasi</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Epson 3LCD · 3600 Lumens · XGA · HDMI/VGA</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Nomor Inventaris Kampus</span>
                  <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface">INV/UNIROW/2025/MM/001</span>
                </div>
              </div>

              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface text-pretty max-w-prose">
                Proyektor portabel standar ruang kuliah dan seminar UNIROW Tuban. Dilengkapi tas pelindung, kabel HDMI 3 meter, kabel daya, dan remote control.
              </p>

              <!-- E. Aksi Lengkap -->
              <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <a href="/form-tambah-barang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Edit Barang</span>
                </a>
                <button type="button" onclick="document.getElementById(&#39;print-dialog&#39;).showModal()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">print</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Cetak Identitas Barang</span>
                </button>
                <button type="button" onclick="document.getElementById(&#39;qr-dialog&#39;).showModal()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_2</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Lihat QR Code</span>
                </button>
                <a href="#riwayat-barang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">history</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Riwayat</span>
                </a>
                <button type="button" onclick="document.getElementById(&#39;deactivate-dialog&#39;).showModal()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-danger/30 bg-danger-container text-on-danger-container hover:bg-danger hover:text-on-danger">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">block</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Nonaktifkan Barang</span>
                </button>
              </div>
            </div>
          </section>

          <!-- B. Ringkasan Stok & C. Informasi Lokasi -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">

            <!-- B. Ringkasan Stok -->
            <section class="lg:col-span-7 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">B. Ringkasan Stok</h2>
                <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Satuan: Unit</span>
              </div>

              <div class="grid grid-cols-2 sm:grid-cols-5 gap-gutter-sm items-stretch">
                <article class="h-full bg-background border border-outline-variant rounded p-gutter-sm flex flex-col justify-between gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Unit</span>
                  <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">12</span>
                </article>
                <article class="h-full bg-success-container/50 border border-success/20 rounded p-gutter-sm flex flex-col justify-between gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-success-container">Tersedia</span>
                  <span data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">8</span>
                </article>
                <article class="h-full bg-light-blue border border-primary/20 rounded p-gutter-sm flex flex-col justify-between gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-light-blue">Dipinjam</span>
                  <span data-design-text-token="headline-md" class="font-headline text-headline-md text-primary tabular-nums">2</span>
                </article>
                <article class="h-full bg-warning-container/60 border border-warning/20 rounded p-gutter-sm flex flex-col justify-between gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-warning-container">Perbaikan</span>
                  <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">1</span>
                </article>
                <article class="h-full bg-danger-container/60 border border-danger/20 rounded p-gutter-sm flex flex-col justify-between gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-danger-container">Rusak</span>
                  <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">1</span>
                </article>
              </div>

              <!-- Visualisasi Proporsi Stok -->
              <div class="flex flex-col gap-gutter-xs">
                <div class="w-full h-3 rounded-full bg-surface-container overflow-hidden flex">
                  <div class="bg-success h-full" style="width: 66.6%;" title="Tersedia: 8 unit"></div>
                  <div class="bg-primary h-full" style="width: 16.7%;" title="Dipinjam: 2 unit"></div>
                  <div class="bg-warning h-full" style="width: 8.3%;" title="Perbaikan: 1 unit"></div>
                  <div class="bg-danger h-full" style="width: 8.4%;" title="Rusak: 1 unit"></div>
                </div>
                <div class="flex items-start gap-gutter-xs bg-light-blue text-on-light-blue rounded p-gutter-sm">
                  <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">info</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">
                    Unit dalam perbaikan (1) dan unit rusak (1) tidak dihitung sebagai stok tersedia untuk peminjaman.
                  </span>
                </div>
              </div>
            </section>

            <!-- C. Informasi Lokasi -->
            <section class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">C. Informasi Lokasi</h2>
                <a href="/lokasi-penyimpanan" class="text-primary hover:underline">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Kelola Lokasi</span>
                </a>
              </div>

              <dl class="grid grid-cols-2 gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Gedung</dt>
                  <dd data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Gedung Rektorat</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Lantai</dt>
                  <dd data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Lantai 1</dd>
                </div>
                <div class="col-span-2 flex flex-col gap-gutter-xs">
                  <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Ruangan Penyimpanan</dt>
                  <dd data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Gudang Utama Sarpras</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kode Lokasi</dt>
                  <dd data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface">LOK-REK-01</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Penanggung Jawab</dt>
                  <dd data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Sutrisno, S.Kom.</dd>
                </div>
              </dl>
            </section>
          </div>

          <!-- D. Riwayat Barang -->
          <section id="riwayat-barang" class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-sm">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">D. Riwayat Barang</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Catatan perubahan data, peminjaman, pemindahan, dan pemeliharaan aset.</span>
              </div>
              <select id="history-filter" onchange="filterHistory()" aria-label="Filter jenis riwayat barang" class="rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="Semua">Semua Aktivitas</option>
                <option value="Dipinjam">Barang Dipinjam</option>
                <option value="Dikembalikan">Barang Dikembalikan</option>
                <option value="Diperbaiki">Barang Diperbaiki</option>
                <option value="Dipindahkan">Barang Dipindahkan</option>
                <option value="Diperbarui">Barang Diperbarui</option>
                <option value="Ditambahkan">Barang Ditambahkan</option>
                <option value="Dinonaktifkan">Barang Dinonaktifkan</option>
              </select>
            </div>

            <div id="history-list" class="flex flex-col divide-y divide-outline-variant"></div>
          </section>

        </div>
      </main>
    </div>
  </div>

  <!-- Modal QR Code -->
  <dialog id="qr-dialog" class="rounded-lg border border-outline-variant bg-surface p-0 shadow-xl w-full max-w-sm backdrop:bg-navy/50">
    <div class="p-gutter-lg flex flex-col items-center gap-gutter-md text-center">
      <div class="w-full flex items-center justify-between">
        <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">QR Code Aset</h2>
        <button type="button" onclick="document.getElementById(&#39;qr-dialog&#39;).close()" aria-label="Tutup modal QR" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="p-gutter-md bg-background border border-outline-variant rounded-md">
        <svg width="160" height="160" viewBox="0 0 100 100" aria-label="QR Code Proyektor Epson EB-X500" class="text-navy">
          <rect width="100" height="100" fill="white"></rect>
          <rect x="8" y="8" width="26" height="26" fill="currentColor"></rect>
          <rect x="13" y="13" width="16" height="16" fill="white"></rect>
          <rect x="17" y="17" width="8" height="8" fill="currentColor"></rect>
          <rect x="66" y="8" width="26" height="26" fill="currentColor"></rect>
          <rect x="71" y="13" width="16" height="16" fill="white"></rect>
          <rect x="75" y="17" width="8" height="8" fill="currentColor"></rect>
          <rect x="8" y="66" width="26" height="26" fill="currentColor"></rect>
          <rect x="13" y="71" width="16" height="16" fill="white"></rect>
          <rect x="17" y="75" width="8" height="8" fill="currentColor"></rect>
          <rect x="42" y="12" width="6" height="6" fill="currentColor"></rect>
          <rect x="52" y="12" width="6" height="6" fill="currentColor"></rect>
          <rect x="42" y="24" width="12" height="6" fill="currentColor"></rect>
          <rect x="12" y="42" width="14" height="6" fill="currentColor"></rect>
          <rect x="34" y="42" width="18" height="18" fill="currentColor"></rect>
          <rect x="40" y="48" width="6" height="6" fill="white"></rect>
          <rect x="60" y="42" width="12" height="6" fill="currentColor"></rect>
          <rect x="78" y="42" width="14" height="12" fill="currentColor"></rect>
          <rect x="42" y="68" width="10" height="10" fill="currentColor"></rect>
          <rect x="60" y="64" width="14" height="6" fill="currentColor"></rect>
          <rect x="78" y="68" width="14" height="14" fill="currentColor"></rect>
          <rect x="58" y="80" width="12" height="12" fill="currentColor"></rect>
        </svg>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Proyektor Epson EB-X500</span>
        <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">BRG-MM-001 · LOK-REK-01</span>
      </div>
      <button type="button" onclick="document.getElementById(&#39;qr-dialog&#39;).close(); showToast(&#39;Label QR Code BRG-MM-001 siap dicetak.&#39;);" class="w-full py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy">
        <span data-design-text-token="label-lg" class="font-label text-label-lg">Cetak Label QR</span>
      </button>
    </div>
  </dialog>

  <!-- Modal Cetak Identitas Barang -->
  <dialog id="print-dialog" class="rounded-lg border border-outline-variant bg-surface p-0 shadow-xl w-full max-w-md backdrop:bg-navy/50">
    <div class="p-gutter-lg flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Pratinjau Kartu Identitas Barang</h2>
        <button type="button" onclick="document.getElementById(&#39;print-dialog&#39;).close()" aria-label="Tutup pratinjau cetak" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="border border-outline rounded-md p-gutter-md bg-background flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-xs">
          <span data-design-text-token="label-md" class="font-label text-label-md text-navy">UNIROW TUBAN · SARPRAS</span>
          <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-primary">BRG-MM-001</span>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Proyektor Epson EB-X500</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">No. Inv: INV/UNIROW/2025/MM/001</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Lokasi: Gudang Utama Sarpras (LOK-REK-01)</span>
        </div>
      </div>
      <div class="flex items-center justify-end gap-gutter-sm">
        <button type="button" onclick="document.getElementById(&#39;print-dialog&#39;).close()" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface">
          <span data-design-text-token="label-md" class="font-label text-label-md">Tutup</span>
        </button>
        <button type="button" onclick="document.getElementById(&#39;print-dialog&#39;).close(); showToast(&#39;Kartu identitas barang dikirim ke antrean cetak.&#39;);" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
          <span data-design-text-token="label-md" class="font-label text-label-md">Cetak Sekarang</span>
        </button>
      </div>
    </div>
  </dialog>

  <!-- Modal Konfirmasi Nonaktifkan -->
  <dialog id="deactivate-dialog" class="rounded-lg border border-outline-variant bg-surface p-0 shadow-xl w-full max-w-md backdrop:bg-navy/50">
    <div class="p-gutter-lg flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Nonaktifkan Barang?</h2>
        <button type="button" onclick="document.getElementById(&#39;deactivate-dialog&#39;).close()" aria-label="Tutup" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface text-pretty">
        Status <strong>Proyektor Epson EB-X500 (BRG-MM-001)</strong> akan diubah menjadi <strong>Tidak Aktif</strong> dan riwayat transaksinya tetap tersimpan.
      </p>
      <div class="flex items-center justify-end gap-gutter-sm">
        <button type="button" onclick="document.getElementById(&#39;deactivate-dialog&#39;).close()" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface">
          <span data-design-text-token="label-md" class="font-label text-label-md">Batal</span>
        </button>
        <button type="button" onclick="deactivateItem()" class="px-gutter-md py-gutter-xs rounded bg-danger text-on-danger">
          <span data-design-text-token="label-md" class="font-label text-label-md">Ya, Nonaktifkan</span>
        </button>
      </div>
    </div>
  </dialog>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    var historyItems = [
      { tipe: 'Dipinjam', tanggal: '28 Des 2026 · 08:30', judul: 'Barang dipinjam (1 unit) — SPR-2026-00125', oleh: 'Andi Pratama · Teknik Informatika', ikon: 'local_shipping', warna: 'bg-light-blue text-on-light-blue' },
      { tipe: 'Diperbaiki', tanggal: '22 Des 2026 · 14:15', judul: 'Barang diperbaiki (1 unit) — Penggantian lampu proyektor', oleh: 'Teknisi Sarpras · Pak Joko', ikon: 'build', warna: 'bg-warning-container text-on-warning-container' },
      { tipe: 'Dikembalikan', tanggal: '18 Des 2026 · 16:40', judul: 'Barang dikembalikan (2 unit) — Kondisi Baik', oleh: 'UKM Penalaran · SPR-2026-00112', ikon: 'assignment_return', warna: 'bg-success-container text-on-success-container' },
      { tipe: 'Dipindahkan', tanggal: '10 Des 2026 · 10:00', judul: 'Barang dipindahkan dari Gudang GKB ke Gudang Utama Sarpras', oleh: 'Admin Sarpras · Drs. Hendra Wijaya', ikon: 'drive_file_move', warna: 'bg-surface-container text-navy' },
      { tipe: 'Diperbarui', tanggal: '02 Des 2026 · 09:20', judul: 'Barang diperbarui — Penambahan kelengkapan kabel HDMI 3m', oleh: 'Admin Sarpras · Drs. Hendra Wijaya', ikon: 'edit', warna: 'bg-surface-container text-on-surface' },
      { tipe: 'Ditambahkan', tanggal: '14 Jan 2025 · 11:00', judul: 'Barang ditambahkan ke inventaris (12 unit awal)', oleh: 'Admin Sarpras · Drs. Hendra Wijaya', ikon: 'add_circle', warna: 'bg-success-container text-on-success-container' }
    ];

    function filterHistory() {
      var val = document.getElementById('history-filter').value;
      var list = historyItems.filter(function (h) { return val === 'Semua' || h.tipe === val; });
      var container = document.getElementById('history-list');

      if (list.length === 0) {
        container.innerHTML = '<div class="py-gutter-lg text-center"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Belum ada catatan aktivitas untuk kategori "' + val + '".</span></div>';
        return;
      }

      container.innerHTML = list.map(function (h) {
        return '<div class="py-gutter-sm flex items-start justify-between gap-gutter-md">' +
          '<div class="flex items-start gap-gutter-sm">' +
            '<div class="w-9 h-9 rounded-full ' + h.warna + ' flex items-center justify-center shrink-0">' +
              '<span class="material-symbols-outlined text-title-md" aria-hidden="true">' + h.ikon + '</span>' +
            '</div>' +
            '<div class="flex flex-col gap-gutter-xs">' +
              '<span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + h.judul + '</span>' +
              '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + h.oleh + '</span>' +
            '</div>' +
          '</div>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums shrink-0">' + h.tanggal + '</span>' +
        '</div>';
      }).join('');
    }

    function deactivateItem() {
      document.getElementById('deactivate-dialog').close();
      var badge = document.getElementById('item-status-badge');
      badge.className = 'inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-surface-container text-on-surface-variant';
      badge.innerHTML = '<span data-design-text-token="label-sm" class="font-label text-label-sm">Tidak Aktif</span>';
      historyItems.unshift({
        tipe: 'Dinonaktifkan',
        tanggal: '28 Des 2026 · 12:45',
        judul: 'Barang dinonaktifkan — Tidak tersedia untuk peminjaman baru',
        oleh: 'Admin Sarpras · Drs. Hendra Wijaya',
        ikon: 'block',
        warna: 'bg-danger-container text-on-danger-container'
      });
      filterHistory();
      showToast('Barang BRG-MM-001 telah dinonaktifkan dan dicatat pada riwayat.');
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

    filterHistory();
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
