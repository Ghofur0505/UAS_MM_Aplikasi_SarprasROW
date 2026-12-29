@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Operasional — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Laporan Operasional</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Laporan Operasional</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <button type="button" onclick="simulasiEkspor(&#39;Pratinjau Cetak&#39;)" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">print</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Cetak</span>
          </button>
          <button type="button" onclick="simulasiEkspor(&#39;PDF (Simulasi)&#39;)" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">picture_as_pdf</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Simulasi PDF</span>
          </button>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Pusat Laporan Operasional SaprasROW</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Pilih kategori laporan, atur rentang tanggal dan unit kampus, lalu tinjau ringkasan data sebelum melakukan simulasi ekspor dokumen.
            </p>
          </section>

          <!-- 5 Kategori Laporan -->
          <section aria-label="Kategori laporan operasional" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-sm">
            <button type="button" onclick="pilihKategori(&#39;peminjaman&#39;, this)" class="kategori-btn text-left p-gutter-md rounded-md border border-primary bg-light-blue shadow-sm flex flex-col gap-1">
              <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">assignment_turned_in</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Peminjaman</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">324 berkas</span>
            </button>
            <button type="button" onclick="pilihKategori(&#39;ruangan&#39;, this)" class="kategori-btn text-left p-gutter-md rounded-md border border-outline-variant bg-surface shadow-sm hover:bg-surface-container flex flex-col gap-1">
              <span class="material-symbols-outlined text-title-lg text-navy" aria-hidden="true">meeting_room</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Penggunaan Ruangan</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">154 sesi</span>
            </button>
            <button type="button" onclick="pilihKategori(&#39;inventaris&#39;, this)" class="kategori-btn text-left p-gutter-md rounded-md border border-outline-variant bg-surface shadow-sm hover:bg-surface-container flex flex-col gap-1">
              <span class="material-symbols-outlined text-title-lg text-navy" aria-hidden="true">inventory_2</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Inventaris &amp; Aset</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">410 unit</span>
            </button>
            <button type="button" onclick="pilihKategori(&#39;pengembalian&#39;, this)" class="kategori-btn text-left p-gutter-md rounded-md border border-outline-variant bg-surface shadow-sm hover:bg-surface-container flex flex-col gap-1">
              <span class="material-symbols-outlined text-title-lg text-navy" aria-hidden="true">assignment_return</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Pengembalian &amp; Denda</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">284 selesai</span>
            </button>
            <button type="button" onclick="pilihKategori(&#39;pemeliharaan&#39;, this)" class="kategori-btn text-left p-gutter-md rounded-md border border-outline-variant bg-surface shadow-sm hover:bg-surface-container flex flex-col gap-1">
              <span class="material-symbols-outlined text-title-lg text-navy" aria-hidden="true">build</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Pemeliharaan</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">14 tiket</span>
            </button>
          </section>

          <!-- Filter Parameter Laporan -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter-sm items-end">
              <div class="flex flex-col gap-1">
                <label for="tgl-mulai" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tanggal Mulai</label>
                <input id="tgl-mulai" type="date" value="2026-12-01" class="rounded border border-outline bg-surface text-on-surface px-gutter-sm py-gutter-xs font-body text-body-md tabular-nums">
              </div>
              <div class="flex flex-col gap-1">
                <label for="tgl-akhir" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tanggal Akhir</label>
                <input id="tgl-akhir" type="date" value="2026-12-28" class="rounded border border-outline bg-surface text-on-surface px-gutter-sm py-gutter-xs font-body text-body-md tabular-nums">
              </div>
              <div class="flex flex-col gap-1">
                <label for="unit-filter" data-design-text-token="label-md" class="font-label text-label-md text-navy">Unit / Pemohon</label>
                <select id="unit-filter" class="rounded border border-outline bg-surface text-on-surface px-gutter-sm py-gutter-xs font-body text-body-md">
                  <option value="Semua">Semua Civitas UNIROW</option>
                  <option value="Mahasiswa">Mahasiswa</option>
                  <option value="Dosen">Dosen &amp; Prodi</option>
                  <option value="Organisasi">Organisasi / UKM</option>
                </select>
              </div>
              <div class="flex items-center gap-gutter-xs">
                <button type="button" onclick="simulasiEkspor(&#39;Excel (Simulasi)&#39;)" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">table_view</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Simulasi Excel</span>
                </button>
              </div>
            </div>
          </section>

          <!-- Pratinjau Laporan -->
          <section class="bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <div class="p-gutter-md border-b border-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm bg-surface-container/40">
              <div class="flex flex-col">
                <h2 id="judul-pratinjau" data-design-text-token="title-md" class="font-title text-title-md text-navy">Pratinjau: Laporan Peminjaman Sarpras</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">Periode 01 Des 2026 – 28 Des 2026 · Dicetak oleh Budi Santoso</span>
              </div>
              <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Pratinjau Data</span>
            </div>

            <!-- Tabel Desktop -->
            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                  <tr>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kode</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Pemohon / Unit</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Fasilitas / Barang</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tanggal</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  </tr>
                </thead>
                <tbody id="tbody-laporan" class="divide-y divide-outline-variant">
                  <tr>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PMJ-2612-084</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-navy">Andi Pratama (202201001)</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Proyektor Epson EB-X500</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">28 Des 2026</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Disetujui</span></td>
                  </tr>
                  <tr>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PMJ-2612-081</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-navy">UKM Futsal UNIROW</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Lapangan UNIROW · Sound System</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">26 Des 2026</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Selesai</span></td>
                  </tr>
                  <tr>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PMJ-2612-077</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-navy">Dr. Ahmad Fauzi (Dosen)</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Aula UNIROW — Seminar TI</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">24 Des 2026</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Selesai</span></td>
                  </tr>
                  <tr>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PMJ-2612-072</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-navy">Siti Rahmawati (202201025)</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Ruang Kelas A101</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">22 Des 2026</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Menunggu</span></td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Kartu Mobile -->
            <div id="cards-laporan" class="md:hidden divide-y divide-outline-variant">
              <div class="p-gutter-md flex flex-col gap-1">
                <div class="flex items-center justify-between">
                  <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PMJ-2612-084</span>
                  <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Disetujui</span>
                </div>
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Andi Pratama (202201001)</span>
                <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Proyektor Epson EB-X500</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026</span>
              </div>
              <div class="p-gutter-md flex flex-col gap-1">
                <div class="flex items-center justify-between">
                  <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">PMJ-2612-081</span>
                  <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Selesai</span>
                </div>
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">UKM Futsal UNIROW</span>
                <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Lapangan UNIROW · Sound System</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">26 Des 2026</span>
              </div>
            </div>
          </section>

        </div>
      </main>
    </div>
  </div>

  <!-- Toast Simulasi -->
  <div id="toast-ekspor" hidden class="fixed bottom-4 right-4 z-30 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-md flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-ekspor-text" data-design-text-token="label-md" class="font-label text-label-md">Pratinjau laporan disiapkan.</span>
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
        <a href="/dashboard-laporan-analitik" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Laporan</span></a>
        <a href="/laporan-operasional" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan Operasional</span></a>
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

    function pilihKategori(kat, btn) {
      document.querySelectorAll('.kategori-btn').forEach(function (el) {
        el.classList.remove('border-primary', 'bg-light-blue');
        el.classList.add('border-outline-variant', 'bg-surface');
      });
      btn.classList.remove('border-outline-variant', 'bg-surface');
      btn.classList.add('border-primary', 'bg-light-blue');
      var judul = {
        peminjaman: 'Pratinjau: Laporan Peminjaman Sarpras',
        ruangan: 'Pratinjau: Laporan Penggunaan Ruangan Kampus',
        inventaris: 'Pratinjau: Laporan Inventaris & Kondisi Aset',
        pengembalian: 'Pratinjau: Laporan Pengembalian & Denda',
        pemeliharaan: 'Pratinjau: Laporan Pemeliharaan & Perbaikan'
      };
      document.getElementById('judul-pratinjau').textContent = judul[kat] || judul.peminjaman;
    }

    function simulasiEkspor(format) {
      var toast = document.getElementById('toast-ekspor');
      document.getElementById('toast-ekspor-text').textContent = 'Simulasi ' + format + ' siap pada prototype.';
      toast.hidden = false;
      setTimeout(function () { toast.hidden = true; }, 3000);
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
