@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Manajemen Pengguna — SaprasROW UNIROW Tuban</title>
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
          <a href="/dashboard-manajemen-pengguna" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Manajemen Pengguna</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Dashboard Manajemen Pengguna</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/verifikasi-akun-pengguna" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Verifikasi (4)</span>
          </a>
          <a href="/form-tambah-edit-pengguna" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Tambah Pengguna</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Ringkasan Pengguna &amp; Hak Akses UNIROW</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Pantau komposisi civitas akademika, pertumbuhan akun bulanan, antrean verifikasi pendaftaran, serta aktivitas pengguna terbaru pada ekosistem SaprasROW.
            </p>
          </section>

          <!-- 8 Kartu Statistik -->
          <section aria-label="Statistik pengguna SaprasROW" class="grid grid-cols-2 md:grid-cols-4 gap-gutter-sm items-stretch">
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Pengguna</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">1.284</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Terdaftar di sistem</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Mahasiswa</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-primary tabular-nums">1.092</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">85,0% dari total</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dosen</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">146</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">11,4% dari total</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Organisasi / UKM</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">32</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">HIMA &amp; UKM aktif</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Admin &amp; Petugas</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">14</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pengelola Sarpras</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Akun Aktif</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">1.258</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dapat mengajukan pinjam</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Akun Nonaktif</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">22</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Alumni / ditangguhkan</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Menunggu Verifikasi</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">4</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Perlu tinjauan KTM/SK</span>
            </article>
          </section>

          <!-- 4 Grafik Ringkasan -->
          <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md">
            <!-- Grafik 1: Distribusi Peran -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Distribusi Pengguna Berdasarkan Peran</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Des 2026</span>
              </div>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Mahasiswa</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">1.092 (85%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-primary w-5/6"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Dosen</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">146 (11%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-navy w-1/6"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Organisasi / UKM</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">32 (3%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-success w-1/12"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Admin &amp; Petugas</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">14 (1%)</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-warning w-4"></div></div>
                </div>
              </div>
            </article>

            <!-- Grafik 2: Pertumbuhan Bulanan -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Pertumbuhan Pengguna Bulanan</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jul – Des 2026</span>
              </div>
              <div class="grid grid-cols-6 gap-gutter-sm items-end h-40 pt-gutter-sm">
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">42</span>
                  <div class="w-full bg-light-blue rounded-t h-14 border border-outline-variant"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jul</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">96</span>
                  <div class="w-full bg-primary/40 rounded-t h-24"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Agu</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">128</span>
                  <div class="w-full bg-primary rounded-t h-28"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Sep</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">64</span>
                  <div class="w-full bg-primary/60 rounded-t h-20"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Okt</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">51</span>
                  <div class="w-full bg-primary/50 rounded-t h-16"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Nov</span>
                </div>
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">38</span>
                  <div class="w-full bg-navy rounded-t h-12"></div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Des</span>
                </div>
              </div>
            </article>

            <!-- Grafik 3: Aktivitas Pengguna -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Aktivitas Pengguna Minggu Ini</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Login &amp; Transaksi</span>
              </div>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between p-gutter-sm rounded bg-surface-container/60">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Login Berhasil</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-primary tabular-nums">412 sesi</span>
                </div>
                <div class="flex items-center justify-between p-gutter-sm rounded bg-surface-container/60">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Pengajuan Permohonan Baru</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">68 berkas</span>
                </div>
                <div class="flex items-center justify-between p-gutter-sm rounded bg-surface-container/60">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Pembaruan Profil &amp; Dokumen</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-success tabular-nums">19 akun</span>
                </div>
              </div>
            </article>

            <!-- Grafik 4: Permohonan per Kategori Pengguna -->
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Jumlah Permohonan per Kategori</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Triwulan IV 2026</span>
              </div>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Organisasi / UKM</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">142 permohonan</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-primary w-3/4"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Mahasiswa (Individu/Kelas)</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">118 permohonan</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-navy w-3/5"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Dosen &amp; Program Studi</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">64 permohonan</span></div>
                  <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full bg-success w-1/3"></div></div>
                </div>
              </div>
            </article>
          </section>

          <!-- Aktivitas Pengguna Terbaru -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
              <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Aktivitas Pengguna Terbaru</h2>
              <a href="/aktivitas-pengguna" class="inline-flex items-center gap-1 text-primary hover:underline">
                <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Semua Log</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
            <div class="divide-y divide-outline-variant">
              <div class="py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <div class="w-9 h-9 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0"><span data-design-text-token="label-md" class="font-label text-label-md">AP</span></div>
                  <div class="flex flex-col">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Andi Pratama <span class="text-on-surface-variant font-normal">mengajukan peminjaman Proyektor Epson</span></span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026 · 09:45 WIB · Mahasiswa (202201001)</span>
                  </div>
                </div>
                <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Permohonan</span>
              </div>
              <div class="py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <div class="w-9 h-9 rounded-full bg-success-container text-on-success-container flex items-center justify-center shrink-0"><span data-design-text-token="label-md" class="font-label text-label-md">AF</span></div>
                  <div class="flex flex-col">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Dr. Ahmad Fauzi <span class="text-on-surface-variant font-normal">memperbarui jadwal kuliah Ruang A101</span></span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026 · 08:20 WIB · Dosen</span>
                  </div>
                </div>
                <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Jadwal</span>
              </div>
              <div class="py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <div class="w-9 h-9 rounded-full bg-warning-container text-on-warning-container flex items-center justify-center shrink-0"><span data-design-text-token="label-md" class="font-label text-label-md">SR</span></div>
                  <div class="flex flex-col">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Siti Rahmawati <span class="text-on-surface-variant font-normal">mengunggah KTM untuk verifikasi akun</span></span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">27 Des 2026 · 16:10 WIB · Mahasiswa (202201025)</span>
                  </div>
                </div>
                <a href="/verifikasi-akun-pengguna" class="px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Tinjau</span></a>
              </div>
            </div>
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
        <a href="/dashboard-manajemen-pengguna" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pengguna</span></a>
        <a href="/daftar-pengguna" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Daftar Pengguna</span></a>
        <a href="/verifikasi-akun-pengguna" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Verifikasi Pengguna</span></a>
        <a href="/manajemen-role-hak-akses" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Role &amp; Hak Akses</span></a>
        <a href="/jadwal-fasilitas" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Kalender Fasilitas</span></a>
        <a href="/dashboard-laporan-analitik" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Laporan</span></a>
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
