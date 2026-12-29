@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kalender Reservasi Ruangan — SaprasROW UNIROW Tuban</title>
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
          <a href="/kalender-reservasi-ruangan" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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

      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">HW</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">Drs. Hendra Wijaya</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Admin Sarpras</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan: Topbar + Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).showModal()" aria-label="Buka menu navigasi admin" class="md:hidden p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
          </button>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Kalender Reservasi</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Kalender Reservasi Ruangan</span>
          </div>
        </div>

        <div class="flex items-center gap-gutter-sm">
          <a href="/manajemen-permohonan" class="inline-flex items-center gap-gutter-xs bg-surface text-on-surface border border-outline px-gutter-sm py-gutter-xs rounded hover:bg-surface-container">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">fact_check</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Daftar Permohonan</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Header Halaman & Switcher Tampilan -->
          <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Jadwal Penggunaan Ruangan UNIROW</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                Desember 2026 · Pengajuan Menunggu Persetujuan tidak mengunci jadwal ruangan sebelum disetujui admin.
              </p>
            </div>
            <div class="flex items-center gap-gutter-xs bg-surface border border-outline-variant rounded p-gutter-xs self-start">
              <button type="button" id="btn-view-month" onclick="switchCalView(&#39;month&#39;)" class="px-gutter-md py-gutter-xs rounded bg-navy text-on-navy">
                <span data-design-text-token="label-md" class="font-label text-label-md">Bulanan</span>
              </button>
              <button type="button" id="btn-view-week" onclick="switchCalView(&#39;week&#39;)" class="px-gutter-md py-gutter-xs rounded text-on-surface hover:bg-surface-container">
                <span data-design-text-token="label-md" class="font-label text-label-md">Mingguan</span>
              </button>
            </div>
          </section>

          <!-- Filter Ruangan, Tanggal & Status -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <label for="cal-room" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Filter Ruangan</label>
              <select id="cal-room" onchange="filterCalendar()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <option value="Semua">Semua Ruangan</option>
                <option value="Auditorium UNIROW">Auditorium UNIROW</option>
                <option value="Ruang Rapat Rektorat">Ruang Rapat Rektorat</option>
                <option value="Aula Utama">Aula Utama</option>
                <option value="Lab Komputer Terpadu">Lab Komputer Terpadu</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="cal-date" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Filter Tanggal</label>
              <input type="date" id="cal-date" onchange="filterCalendar()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface tabular-nums">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="cal-status" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Filter Status</label>
              <select id="cal-status" onchange="filterCalendar()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <option value="Semua">Semua Status</option>
                <option value="Disetujui">Disetujui (Terkunci)</option>
                <option value="Menunggu Persetujuan">Menunggu Persetujuan (Belum Terkunci)</option>
                <option value="Bentrok">Bentrok / Tidak Tersedia</option>
                <option value="Selesai">Selesai / Dibatalkan</option>
              </select>
            </div>
          </section>

          <!-- Legenda Warna -->
          <section aria-label="Legenda status kalender" class="flex flex-wrap items-center gap-gutter-md bg-surface border border-outline-variant rounded-md px-gutter-md py-gutter-sm">
            <span class="inline-flex items-center gap-gutter-xs">
              <span class="w-3 h-3 rounded-full bg-success inline-block"></span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Disetujui (Terkunci)</span>
            </span>
            <span class="inline-flex items-center gap-gutter-xs">
              <span class="w-3 h-3 rounded-full bg-warning inline-block"></span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Menunggu Persetujuan (Bukan Jadwal Terkunci)</span>
            </span>
            <span class="inline-flex items-center gap-gutter-xs">
              <span class="w-3 h-3 rounded-full bg-danger inline-block"></span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Bentrok / Tidak Tersedia</span>
            </span>
            <span class="inline-flex items-center gap-gutter-xs">
              <span class="w-3 h-3 rounded-full bg-outline inline-block"></span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Selesai / Dibatalkan</span>
            </span>
          </section>

          <!-- Tampilan Kalender Bulanan (Desember 2026) -->
          <section id="view-month" class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Desember 2026</h2>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Klik jadwal untuk melihat detail atau potensi bentrok</span>
            </div>
            <div class="grid grid-cols-7 gap-gutter-xs text-center border-b border-outline-variant pb-gutter-xs">
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Sen</span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Sel</span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Rab</span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kam</span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Jum</span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Sab</span>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Min</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-gutter-xs">
              <div class="min-h-24 border border-outline-variant rounded p-gutter-xs flex flex-col gap-gutter-xs bg-background">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">22 Des</span>
                <button type="button" onclick="openCalDetail(&#39;SPR-2026-00115&#39;)" class="text-left p-gutter-xs rounded bg-surface-container text-on-surface-variant">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Aula · Kuliah Umum (Selesai)</span>
                </button>
              </div>
              <div class="min-h-24 border border-outline-variant rounded p-gutter-xs flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">23–25 Des</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kosong</span>
              </div>
              <div class="min-h-24 border border-outline-variant rounded p-gutter-xs flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">26–27 Des</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kosong</span>
              </div>
              <div class="min-h-24 border border-primary rounded p-gutter-xs flex flex-col gap-gutter-xs bg-light-blue/40">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy tabular-nums">28 Des (Hari Ini)</span>
                <button type="button" onclick="openCalDetail(&#39;SPR-2026-00125&#39;)" class="text-left p-gutter-xs rounded bg-warning-container text-on-warning-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Auditorium · Seminar TI (Menunggu)</span>
                </button>
              </div>
              <div class="min-h-24 border border-outline-variant rounded p-gutter-xs flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">29 Des</span>
                <button type="button" onclick="openCalDetail(&#39;SPR-2026-00110&#39;)" class="text-left p-gutter-xs rounded bg-success-container text-on-success-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Ruang Rapat · Lokakarya (Disetujui)</span>
                </button>
              </div>
              <div class="min-h-24 border border-outline-variant rounded p-gutter-xs flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">30 Des</span>
                <button type="button" onclick="openCalDetail(&#39;SPR-2026-00121&#39;)" class="text-left p-gutter-xs rounded bg-danger-container text-on-danger-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Lab Komputer · Bentrok Jadwal</span>
                </button>
              </div>
              <div class="min-h-24 border border-outline-variant rounded p-gutter-xs flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">31 Des</span>
                <button type="button" onclick="openCalDetail(&#39;SPR-2026-00123&#39;)" class="text-left p-gutter-xs rounded bg-warning-container text-on-warning-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Auditorium · Pentas Seni (Revisi)</span>
                </button>
              </div>
            </div>
          </section>

          <!-- Tampilan Kalender Mingguan -->
          <section id="view-week" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Minggu 28 Des 2026 – 3 Jan 2027</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter-md">
              <div class="border border-primary rounded p-gutter-sm flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">Senin, 28 Des 2026</span>
                <div class="p-gutter-xs rounded bg-warning-container text-on-warning-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">08:00–16:00 · Auditorium UNIROW · Seminar TI (Menunggu)</span>
                </div>
              </div>
              <div class="border border-outline-variant rounded p-gutter-sm flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">Selasa, 29 Des 2026</span>
                <div class="p-gutter-xs rounded bg-success-container text-on-success-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">09:00–14:00 · Ruang Rapat Rektorat · Lokakarya (Disetujui)</span>
                </div>
              </div>
              <div class="border border-outline-variant rounded p-gutter-sm flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">Rabu, 30 Des 2026</span>
                <div class="p-gutter-xs rounded bg-danger-container text-on-danger-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">10:00–13:00 · Lab Komputer · Bentrok dengan Ujian</span>
                </div>
              </div>
              <div class="border border-outline-variant rounded p-gutter-sm flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">Kamis, 31 Des 2026</span>
                <div class="p-gutter-xs rounded bg-warning-container text-on-warning-container">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">13:00–20:00 · Auditorium UNIROW · Pentas Seni (Revisi)</span>
                </div>
              </div>
            </div>
          </section>

          <!-- Daftar Reservasi -->
          <section class="flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Daftar Reservasi Ruangan</h2>
            <div id="cal-list" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch"></div>
          </section>

        </div>
      </main>
    </div>
  </div>

  <!-- Dialog Detail Reservasi -->
  <dialog id="cal-detail-modal" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" aria-labelledby="cal-modal-title" class="bg-surface text-on-surface rounded-md border border-outline-variant shadow-lg p-gutter-lg max-w-md w-full backdrop:bg-navy/40">
    <header class="flex items-start justify-between gap-gutter-md mb-gutter-md">
      <h2 id="cal-modal-title" data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Detail Reservasi Ruangan</h2>
      <button type="button" onclick="document.getElementById(&#39;cal-detail-modal&#39;).close()" aria-label="Tutup dialog" class="text-on-surface-variant hover:text-on-surface p-gutter-xs rounded">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <div id="cal-modal-body" class="flex flex-col gap-gutter-sm mb-gutter-lg"></div>
    <footer class="flex items-center justify-end gap-gutter-sm">
      <button type="button" onclick="document.getElementById(&#39;cal-detail-modal&#39;).close()" class="bg-surface text-on-surface border border-outline px-gutter-md py-gutter-sm rounded hover:bg-surface-container">
        <span data-design-text-token="label-lg" class="font-label text-label-lg">Tutup</span>
      </button>
      <a id="cal-modal-link" href="/detail-pemeriksaan-permohonan" class="bg-primary text-on-primary px-gutter-md py-gutter-sm rounded hover:bg-navy">
        <span data-design-text-token="label-lg" class="font-label text-label-lg">Periksa Permohonan</span>
      </a>
    </footer>
  </dialog>

  <!-- Drawer Navigasi Admin Mobile -->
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
      <a href="/dashboard-admin" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard</span></a>
      <a href="/manajemen-permohonan" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Permohonan</span></a>
      <a href="/kalender-reservasi-ruangan" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Kalender Reservasi</span></a>
      <a href="/manajemen-permohonan?status=Sedang+Digunakan" class="px-gutter-sm py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Peminjaman Aktif</span></a>
    </nav>
  </dialog>

  <script>
    var RESERVATIONS = [
      { kode: 'SPR-2026-00125', ruangan: 'Auditorium UNIROW', kegiatan: 'Seminar Teknologi Informasi', pemohon: 'Andi Pratama · Teknik Informatika', tanggal: '2026-12-28', waktu: '28–29 Des 2026 · 08:00–16:00 WIB', status: 'Menunggu Persetujuan', note: 'Belum mengunci jadwal ruangan.' },
      { kode: 'SPR-2026-00110', ruangan: 'Ruang Rapat Rektorat', kegiatan: 'Lokakarya Kurikulum Merdeka', pemohon: 'Laila Rahmawati · Dosen FKIP', tanggal: '2026-12-29', waktu: '29 Des 2026 · 09:00–14:00 WIB', status: 'Disetujui', note: 'Jadwal sudah dikunci oleh Admin.' },
      { kode: 'SPR-2026-00121', ruangan: 'Lab Komputer Terpadu', kegiatan: 'Workshop LaTeX Tugas Akhir', pemohon: 'Dewi Lestari · HIMATIKA', tanggal: '2026-12-30', waktu: '30 Des 2026 · 10:00–13:00 WIB', status: 'Bentrok', note: 'Bentrok dengan jadwal Praktikum Terjadwal.' },
      { kode: 'SPR-2026-00123', ruangan: 'Auditorium UNIROW', kegiatan: 'Pentas Seni Akhir Tahun', pemohon: 'Bagus Santoso · UKM Musik', tanggal: '2026-12-31', waktu: '31 Des 2026 · 13:00–20:00 WIB', status: 'Menunggu Persetujuan', note: 'Perlu revisi dokumen pengantar.' },
      { kode: 'SPR-2026-00115', ruangan: 'Aula Utama', kegiatan: 'Kuliah Umum Keamanan Siber', pemohon: 'Ir. Bambang Tri, M.T. · Teknik Informatika', tanggal: '2026-12-22', waktu: '22 Des 2026 · 08:30–12:00 WIB', status: 'Selesai', note: 'Kegiatan telah selesai dilaksanakan.' }
    ];

    function badgeClass(status) {
      if (status === 'Disetujui') return 'bg-success-container text-on-success-container';
      if (status === 'Menunggu Persetujuan') return 'bg-warning-container text-on-warning-container';
      if (status === 'Bentrok') return 'bg-danger-container text-on-danger-container';
      return 'bg-surface-container text-on-surface-variant';
    }

    function switchCalView(view) {
      var isMonth = view === 'month';
      document.getElementById('view-month').hidden = !isMonth;
      document.getElementById('view-week').hidden = isMonth;
      document.getElementById('btn-view-month').className = isMonth ? 'px-gutter-md py-gutter-xs rounded bg-navy text-on-navy' : 'px-gutter-md py-gutter-xs rounded text-on-surface hover:bg-surface-container';
      document.getElementById('btn-view-week').className = !isMonth ? 'px-gutter-md py-gutter-xs rounded bg-navy text-on-navy' : 'px-gutter-md py-gutter-xs rounded text-on-surface hover:bg-surface-container';
    }

    function filterCalendar() {
      var room = document.getElementById('cal-room').value;
      var date = document.getElementById('cal-date').value;
      var status = document.getElementById('cal-status').value;
      var list = RESERVATIONS.filter(function(r) {
        if (room !== 'Semua' && r.ruangan !== room) return false;
        if (date && r.tanggal !== date) return false;
        if (status !== 'Semua' && r.status !== status) return false;
        return true;
      });
      renderReservations(list);
    }

    function renderReservations(items) {
      var container = document.getElementById('cal-list');
      container.innerHTML = '';
      items.forEach(function(r) {
        var card = document.createElement('article');
        card.className = 'h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm';
        card.innerHTML =
          '<div class="flex flex-col gap-gutter-xs">' +
            '<div class="flex items-center justify-between gap-gutter-sm">' +
              '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">' + r.kode + '</span>' +
              '<span role="status" class="px-gutter-sm py-gutter-xs rounded-full ' + badgeClass(r.status) + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + r.status + '</span></span>' +
            '</div>' +
            '<h3 data-design-text-token="title-md" class="font-title text-title-md text-on-surface">' + r.ruangan + ' — ' + r.kegiatan + '</h3>' +
            '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.pemohon + '</p>' +
            '<p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">' + r.waktu + ' · ' + r.note + '</p>' +
          '</div>' +
          '<div class="flex justify-end pt-gutter-xs border-t border-outline-variant">' +
            '<button type="button" onclick="openCalDetail(\'' + r.kode + '\')" class="bg-surface text-on-surface border border-outline px-gutter-sm py-gutter-xs rounded hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Detail Reservasi</span></button>' +
          '</div>';
        container.appendChild(card);
      });
    }

    function openCalDetail(kode) {
      var r = RESERVATIONS.find(function(x) { return x.kode === kode; }) || RESERVATIONS[0];
      document.getElementById('cal-modal-body').innerHTML =
        '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + r.kode + '</span>' +
        '<p data-design-text-token="title-md" class="font-title text-title-md text-on-surface">' + r.ruangan + ' — ' + r.kegiatan + '</p>' +
        '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.pemohon + '</p>' +
        '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface tabular-nums">' + r.waktu + '</p>' +
        '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.note + '</p>';
      document.getElementById('cal-modal-link').href = '/detail-pemeriksaan-permohonan?kode=' + encodeURIComponent(r.kode);
      document.getElementById('cal-detail-modal').showModal();
    }

    var adminCollapsed = false;
    function toggleAdminSidebar() {
      adminCollapsed = !adminCollapsed;
      var aside = document.getElementById('admin-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      aside.classList.toggle('md:w-64', !adminCollapsed);
      aside.classList.toggle('md:w-20', adminCollapsed);
      labels.forEach(function(el) { el.hidden = adminCollapsed; });
    }

    function showToast(msg) {}
    renderReservations(RESERVATIONS);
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
