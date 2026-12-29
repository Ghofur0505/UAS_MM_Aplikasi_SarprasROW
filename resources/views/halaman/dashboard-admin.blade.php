@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin — SaprasROW UNIROW Tuban</title>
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

    <!-- Sidebar Admin Desktop & Tablet (dapat dilipat, 14 Menu Admin) -->
    <aside id="admin-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg transition-all duration-surface-enter" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <!-- Brand Mark & Tombol Collapse -->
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

        <!-- Navigasi Terpadu Admin Sarpras -->
                <nav aria-label="Navigasi utama Admin Sarpras" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-admin" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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

      <!-- Identitas Admin Sidebar -->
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
        <!-- Kiri: Tombol Drawer Mobile + Judul & Breadcrumb -->
        <div class="flex items-center gap-gutter-sm min-w-0">
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).showModal()" aria-label="Buka menu navigasi admin" class="md:hidden p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
          </button>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Dashboard</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Dashboard Admin</span>
          </div>
        </div>

        <!-- Tengah: Kolom Pencarian -->
        <form data-component-id="searchbar-standard" data-component-type="searchbar" data-component-variant="standard" role="search" onsubmit="event.preventDefault();" class="hidden lg:flex relative items-center w-80">
          <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3" aria-hidden="true">search</span>
          <input type="search" aria-label="Cari aset, pemohon, atau kode QR" placeholder="Cari aset, pemohon, atau kode QR..." class="w-full rounded border border-outline bg-background pl-10 pr-gutter-md py-gutter-xs text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
        </form>

        <!-- Kanan: Notifikasi & Dropdown Akun -->
        <div class="flex items-center gap-gutter-sm">
          <a href="/scan-qr-code" aria-label="Scan QR Code" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container hover:text-navy" title="Scan QR Code">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">qr_code_scanner</span>
          </a>

          <div data-component-id="dropdown-menu-standard" data-component-type="dropdown-menu" data-component-variant="standard" class="relative">
            <button type="button" onclick="var m=document.getElementById(&#39;admin-account-menu&#39;); m.hidden=!m.hidden;" aria-haspopup="true" aria-expanded="false" aria-controls="admin-account-menu" class="inline-flex items-center gap-gutter-xs rounded px-gutter-xs py-gutter-xs hover:bg-surface-container">
              <div class="w-8 h-8 rounded-full bg-navy text-on-navy flex items-center justify-center shrink-0">
                <span data-design-text-token="label-md" class="font-label text-label-md">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
              </div>
              <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md text-on-surface">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
              <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">expand_more</span>
            </button>
            <ul role="menu" id="admin-account-menu" hidden class="absolute right-0 mt-gutter-xs w-48 bg-surface border border-outline-variant rounded-md shadow-lg py-gutter-xs z-30">
              <li role="menuitem">
                <a href="/pengaturan-ketersediaan-fasilitas" class="block px-gutter-md py-gutter-xs hover:bg-surface-container">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Pengaturan Ketersediaan</span>
                </a>
              </li>
              <li role="menuitem">
                <a href="/" class="block px-gutter-md py-gutter-xs hover:bg-surface-container">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Beranda Publik</span>
                </a>
              </li>
              <li role="separator" class="my-gutter-xs border-t border-outline-variant"></li>
              <li role="menuitem" data-component-variant="destructive">
                <a href="/login" class="block px-gutter-md py-gutter-xs hover:bg-danger-container">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-danger">Keluar</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Header Halaman Admin -->
          <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">
                Selamat datang kembali, Admin Sarpras.
              </h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                @endverbatim<?php echo e(auth()->user()->name); ?>@verbatim · Senin, 28 Desember 2026 · Data contoh prototype (bukan inventaris resmi UNIROW).
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <a href="/manajemen-permohonan" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">fact_check</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Lihat Semua Permohonan</span>
              </a>
              <a href="/kalender-reservasi-ruangan" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center gap-gutter-sm bg-surface text-on-surface border border-outline px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-surface-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Kalender Ruangan</span>
              </a>
            </div>
          </section>

          <!-- 8 Kartu Statistik Admin (Prompt 04) -->
          <section aria-label="Ringkasan statistik operasional sarpras" class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Total Permohonan</h2>
                <span class="w-8 h-8 rounded bg-light-blue text-on-light-blue inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">48</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-success">+6 bulan ini</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Menunggu Persetujuan</h2>
                <span class="w-8 h-8 rounded bg-warning-container text-on-warning-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">hourglass_top</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">7</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-warning">Perlu verifikasi segera</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Permohonan Disetujui</h2>
                <span class="w-8 h-8 rounded bg-success-container text-on-success-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">24</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-success">50% dari total ajuan</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Permohonan Ditolak</h2>
                <span class="w-8 h-8 rounded bg-danger-container text-on-danger-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">cancel</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-danger tabular-nums">5</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Bentrok / dokumen kurang</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Peminjaman Aktif</h2>
                <span class="w-8 h-8 rounded bg-light-blue text-on-light-blue inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">12</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Sedang digunakan</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Pengembalian Menunggu</h2>
                <span class="w-8 h-8 rounded bg-warning-container text-on-warning-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment_return</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">3</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-warning">Menunggu pemeriksaan</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Total Barang</h2>
                <span class="w-8 h-8 rounded bg-light-blue text-on-light-blue inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">domain</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">342</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">248 tersedia siap pinjam</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Barang Dalam Perbaikan</h2>
                <span class="w-8 h-8 rounded bg-danger-container text-on-danger-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">build</span>
                </span>
              </header>
              <div>
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-danger tabular-nums">12</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-danger">Tidak dihitung stok pinjam</p>
              </div>
            </article>
          </section>

          <!-- Banner Umpan Balik -->
          <div id="admin-toast" hidden class="bg-success-container border border-success/20 rounded-md p-gutter-md flex items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-success" aria-hidden="true">check_circle</span>
              <p id="admin-toast-text" data-design-text-token="body-md" class="font-body text-body-md text-on-success-container">Tindakan admin berhasil dicatat.</p>
            </div>
            <button type="button" onclick="this.parentElement.hidden=true" aria-label="Tutup pesan" class="text-on-success-container p-gutter-xs rounded">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
          </div>

          <!-- Grafik & Statistik Sederhana (Prompt 04) -->
          <section aria-label="Visualisasi statistik permohonan" class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-md items-stretch">
            <!-- Grafik 1: Permohonan per Bulan -->
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Permohonan per Bulan</h2>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Semester Gasal 2026</p>
              </div>
              <div class="grid grid-cols-6 gap-gutter-xs items-end h-32 pt-gutter-sm">
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">18</span>
                  <div class="w-full bg-light-blue rounded-t h-12"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jul</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">26</span>
                  <div class="w-full bg-light-blue rounded-t h-16"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Agu</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">34</span>
                  <div class="w-full bg-primary/40 rounded-t h-20"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Sep</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">30</span>
                  <div class="w-full bg-primary/40 rounded-t h-18"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Okt</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">42</span>
                  <div class="w-full bg-primary/70 rounded-t h-24"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Nov</span>
                </div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">48</span>
                  <div class="w-full bg-primary rounded-t h-28"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy">Des</span>
                </div>
              </div>
            </article>

            <!-- Grafik 2: Distribusi Status Permohonan -->
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Distribusi Status</h2>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total 48 permohonan aktif &amp; arsip</p>
              </div>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex justify-between"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface">Disetujui</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-success tabular-nums">24 (50%)</span></div>
                  <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-success w-1/2"></div></div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex justify-between"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface">Sedang Digunakan</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-primary tabular-nums">12 (25%)</span></div>
                  <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-primary w-1/4"></div></div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex justify-between"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface">Menunggu Persetujuan</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-warning tabular-nums">7 (15%)</span></div>
                  <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-warning w-1/6"></div></div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex justify-between"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface">Ditolak</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-danger tabular-nums">5 (10%)</span></div>
                  <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-danger w-1/12"></div></div>
                </div>
              </div>
            </article>

            <!-- Grafik 3: Fasilitas Paling Sering Dipinjam -->
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Fasilitas Terpopuler</h2>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Frekuensi peminjaman Desember 2026</p>
              </div>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Auditorium UNIROW</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">19x</span>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Proyektor Epson EB-X500</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">16x</span>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Sound System &amp; Mikrofon</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">14x</span>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Kursi Lipat (Paket 50)</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">11x</span>
                </div>
              </div>
            </article>
          </section>

          <!-- Permohonan Terbaru (Tabel Desktop + Kartu Mobile) -->
          <section class="flex flex-col gap-gutter-md">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Permohonan Terbaru</h2>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Pengajuan yang masuk dan membutuhkan pemeriksaan ketersediaan ruangan serta stok barang.</p>
              </div>
              <a href="/manajemen-permohonan" class="inline-flex items-center gap-gutter-xs text-primary hover:underline">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Lihat Semua Permohonan</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>

            <!-- Tabel Desktop -->
            <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                  <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Nomor</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Pemohon</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Unit / Organisasi</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Nama Kegiatan</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Jenis</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Tgl Penggunaan</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Status</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant text-right"><span data-design-text-token="label-md" class="font-label text-label-md">Aksi</span></th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr class="hover:bg-background">
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">SPR-2026-00125</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Andi Pratama</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Teknik Informatika</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Seminar Teknologi Informasi</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ruangan &amp; Barang</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">28–29 Des 2026</span></td>
                    <td class="px-gutter-md py-gutter-md">
                      <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">
                        <span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Persetujuan</span>
                      </span>
                    </td>
                    <td class="px-gutter-md py-gutter-md text-right">
                      <a href="/detail-pemeriksaan-permohonan?kode=SPR-2026-00125" class="inline-flex items-center bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded hover:bg-navy">
                        <span data-design-text-token="label-md" class="font-label text-label-md">Periksa Permohonan</span>
                      </a>
                    </td>
                  </tr>
                  <tr class="hover:bg-background">
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">SPR-2026-00128</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Nadia Kusuma</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">HIMATIKA UNIROW</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Rapat Koordinasi Olimpiade</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ruangan &amp; Barang</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">30 Des 2026</span></td>
                    <td class="px-gutter-md py-gutter-md">
                      <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">
                        <span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Persetujuan</span>
                      </span>
                    </td>
                    <td class="px-gutter-md py-gutter-md text-right">
                      <a href="/detail-pemeriksaan-permohonan?kode=SPR-2026-00128" class="inline-flex items-center bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded hover:bg-navy">
                        <span data-design-text-token="label-md" class="font-label text-label-md">Periksa Permohonan</span>
                      </a>
                    </td>
                  </tr>
                  <tr class="hover:bg-background">
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">SPR-2026-00124</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Dr. Siti Aminah, M.Pd.</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Dosen FKIP</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Sidang Skripsi Gelombang II</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Barang</span></td>
                    <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">29 Des 2026</span></td>
                    <td class="px-gutter-md py-gutter-md">
                      <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container">
                        <span data-design-text-token="label-sm" class="font-label text-label-sm">Disetujui</span>
                      </span>
                    </td>
                    <td class="px-gutter-md py-gutter-md text-right">
                      <a href="/detail-pemeriksaan-permohonan?kode=SPR-2026-00124" class="inline-flex items-center bg-surface text-on-surface border border-outline px-gutter-sm py-gutter-xs rounded hover:bg-surface-container">
                        <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span>
                      </a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Card List Mobile (390px) -->
            <div class="md:hidden flex flex-col gap-gutter-sm">
              <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">SPR-2026-00125</span>
                  <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">
                    <span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Persetujuan</span>
                  </span>
                </div>
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-on-surface">Seminar Teknologi Informasi</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Andi Pratama · Teknik Informatika · 28–29 Des 2026</p>
                <div class="flex justify-end pt-gutter-xs border-t border-outline-variant">
                  <a href="/detail-pemeriksaan-permohonan?kode=SPR-2026-00125" class="bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded">
                    <span data-design-text-token="label-md" class="font-label text-label-md">Periksa Permohonan</span>
                  </a>
                </div>
              </article>

              <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">SPR-2026-00128</span>
                  <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">
                    <span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Persetujuan</span>
                  </span>
                </div>
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-on-surface">Rapat Koordinasi Olimpiade</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Nadia Kusuma · HIMATIKA · 30 Des 2026</p>
                <div class="flex justify-end pt-gutter-xs border-t border-outline-variant">
                  <a href="/detail-pemeriksaan-permohonan?kode=SPR-2026-00128" class="bg-primary text-on-primary px-gutter-sm py-gutter-xs rounded">
                    <span data-design-text-token="label-md" class="font-label text-label-md">Periksa Permohonan</span>
                  </a>
                </div>
              </article>
            </div>
          </section>

          <!-- Aktivitas Terbaru (Prompt 04 Section 2.E) -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">Aktivitas Terbaru</h2>
            <ul class="flex flex-col gap-gutter-sm">
              <li class="flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-warning shrink-0" aria-hidden="true">fiber_new</span>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Pengajuan peminjaman baru <span class="font-mono text-mono-sm text-navy">SPR-2026-00125</span> dari Andi Pratama (Teknik Informatika) · 15 menit lalu.</p>
              </li>
              <li class="flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-success shrink-0" aria-hidden="true">check_circle</span>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Permohonan <span class="font-mono text-mono-sm text-navy">SPR-2026-00124</span> (Dr. Siti Aminah) disetujui dan jadwal dikunci · 2 jam lalu.</p>
              </li>
              <li class="flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-danger shrink-0" aria-hidden="true">cancel</span>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Permohonan <span class="font-mono text-mono-sm text-navy">SPR-2026-00121</span> ditolak karena bentrok jadwal Lab Komputer · Kemarin.</p>
              </li>
              <li class="flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-primary shrink-0" aria-hidden="true">assignment_return</span>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Barang dikembalikan: 2 unit Mikrofon Wireless dari BEM FT telah diperiksa · Kemarin.</p>
              </li>
              <li class="flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-warning shrink-0" aria-hidden="true">build</span>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Barang masuk perbaikan &amp; pembaruan inventaris: 1 unit Proyektor Epson (lensa diservis) · 26 Des 2026.</p>
              </li>
            </ul>
          </section>

        </div>
      </main>

    </div>

  </div>

  <!-- Drawer Navigasi Admin Mobile (390px) -->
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
      <a href="/dashboard-admin" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard</span></a>
      <a href="/manajemen-permohonan" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Permohonan</span></a>
      <a href="/kalender-reservasi-ruangan" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Kalender Reservasi</span></a>
      <a href="/inventaris-barang" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span></a>
      <a href="/manajemen-qr-code" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">QR &amp; Transaksi</span></a>
      <a href="/dashboard-pengembalian" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pengembalian</span></a>
      <a href="/dashboard-pemeliharaan" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pemeliharaan</span></a>
      <a href="/dashboard-manajemen-pengguna" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Pengguna</span></a>
      <a href="/jadwal-fasilitas" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Jadwal Fasilitas</span></a>
      <a href="/dashboard-laporan-analitik" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan &amp; Analitik</span></a>
      <a href="/login" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Keluar</span></a>
    </nav>
  </dialog>

  <!-- Dialog Konfirmasi Verifikasi Admin -->
  <dialog id="verify-modal" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" aria-labelledby="verify-modal-title" class="bg-surface text-on-surface rounded-md border border-outline-variant shadow-lg p-gutter-lg max-w-md w-full backdrop:bg-navy/40">
    <header class="flex items-start justify-between gap-gutter-md mb-gutter-md">
      <h2 id="verify-modal-title" data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Verifikasi Permohonan</h2>
      <button type="button" onclick="document.getElementById(&#39;verify-modal&#39;).close()" aria-label="Tutup dialog" class="text-on-surface-variant hover:text-on-surface p-gutter-xs rounded">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <p id="verify-modal-body" data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant mb-gutter-lg">
      Tidak ditemukan bentrok jadwal ruangan atau kekurangan stok pada periode yang diajukan.
    </p>
    <footer class="flex items-center justify-end gap-gutter-sm">
      <button type="button" onclick="document.getElementById(&#39;verify-modal&#39;).close(); showToast(&#39;Permohonan ditolak dengan catatan alasan.&#39;);" class="bg-surface text-danger border border-danger/30 px-gutter-md py-gutter-sm rounded hover:bg-danger-container">
        <span data-design-text-token="label-lg" class="font-label text-label-lg">Tolak</span>
      </button>
      <button type="button" onclick="document.getElementById(&#39;verify-modal&#39;).close(); showToast(&#39;Permohonan disetujui. Notifikasi dikirim ke pemohon.&#39;);" class="bg-primary text-on-primary px-gutter-md py-gutter-sm rounded hover:bg-navy">
        <span data-design-text-token="label-lg" class="font-label text-label-lg">Setujui Permohonan</span>
      </button>
    </footer>
  </dialog>

  <script>
    var adminCollapsed = false;

    function toggleAdminSidebar() {
      adminCollapsed = !adminCollapsed;
      var aside = document.getElementById('admin-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      aside.classList.toggle('md:w-64', !adminCollapsed);
      aside.classList.toggle('md:w-20', adminCollapsed);
      labels.forEach(function(el) { el.hidden = adminCollapsed; });
    }

    function openVerifyModal(code, applicant) {
      document.getElementById('verify-modal-body').textContent =
        'Permohonan ' + code + ' dari ' + applicant + ' tidak memiliki bentrok jadwal dan stok mencukupi.';
      document.getElementById('verify-modal').showModal();
    }

    function showToast(msg) {
      document.getElementById('admin-toast-text').textContent = msg;
      document.getElementById('admin-toast').hidden = false;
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
