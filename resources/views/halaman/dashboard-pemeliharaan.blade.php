@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pemeliharaan — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Dashboard Pemeliharaan</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/jadwal-pemeliharaan-preventif" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_repeat</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Jadwal Preventif</span>
          </a>
          <a href="/form-laporan-kerusakan" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span data-design-text-token="label-md" class="font-label text-label-md">Lapor Kerusakan</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Dashboard Pemeliharaan &amp; Perbaikan Aset</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Pantau kondisi aset rusak, progres perbaikan teknisi, jadwal pemeliharaan preventif, kebutuhan suku cadang, serta realisasi biaya pemeliharaan UNIROW Tuban.
            </p>
          </section>

          <!-- 8 Kartu Statistik -->
          <section aria-label="Ringkasan statistik pemeliharaan" class="grid grid-cols-2 md:grid-cols-4 gap-gutter-sm items-stretch">
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Dalam Pemeliharaan</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">14</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Tidak tersedia dipinjam</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Menunggu Pemeriksaan</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">3</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Perlu diagnosis teknis</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Sedang Diperbaiki</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-primary tabular-nums">5</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dikerjakan teknisi</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Menunggu Suku Cadang</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-warning tabular-nums">2</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">2 komponen stok menipis</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Selesai Diperbaiki</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-success tabular-nums">38</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kembali layak pakai</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Rusak Berat</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-danger tabular-nums">4</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Evaluasi penghapusan aset</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jadwal Mendatang</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">6</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Servis &amp; kalibrasi rutin</span>
            </article>
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Total Biaya Pemeliharaan</span>
              <span data-design-text-token="headline-md" class="font-headline text-headline-md text-navy tabular-nums">Rp4,85 Jt</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Semester ini (simulasi)</span>
            </article>
          </section>

          <!-- 4 Visualisasi Grafik -->
          <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md">
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Jumlah Kerusakan per Bulan</h2>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jul – Des 2026</span>
              </div>
              <div class="grid grid-cols-6 gap-gutter-sm items-end h-36 pt-gutter-sm border-b border-outline-variant">
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">5</span><div class="w-full max-w-8 rounded-t bg-primary/70" style="height:40%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Jul</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">7</span><div class="w-full max-w-8 rounded-t bg-primary/70" style="height:55%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Agu</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">9</span><div class="w-full max-w-8 rounded-t bg-warning" style="height:70%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Sep</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">6</span><div class="w-full max-w-8 rounded-t bg-primary/70" style="height:48%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Okt</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">11</span><div class="w-full max-w-8 rounded-t bg-danger" style="height:85%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Nov</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm text-primary tabular-nums">8</span><div class="w-full max-w-8 rounded-t bg-primary" style="height:64%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pb-gutter-xs">Des</span></div>
              </div>
            </article>

            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Kategori Kerusakan Aset</h2>
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Audio Visual (Proyektor, Mic)</span><span data-design-text-token="label-md" class="font-label text-label-md text-primary tabular-nums">42%</span></div>
                  <div class="h-2.5 rounded-full bg-surface-container"><div class="h-full bg-primary rounded-full" style="width:42%"></div></div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">IT &amp; Komputer (Laptop, PC)</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">28%</span></div>
                  <div class="h-2.5 rounded-full bg-surface-container"><div class="h-full bg-navy rounded-full" style="width:28%"></div></div>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex justify-between"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Furnitur &amp; Pendingin (Kursi, AC)</span><span data-design-text-token="label-md" class="font-label text-label-md text-warning tabular-nums">30%</span></div>
                  <div class="h-2.5 rounded-full bg-surface-container"><div class="h-full bg-warning rounded-full" style="width:30%"></div></div>
                </div>
              </div>
            </article>

            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Status Pemeliharaan Aktif</h2>
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-gutter-sm">
                <div class="p-gutter-sm rounded bg-light-blue text-on-light-blue flex flex-col"><span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Periksa</span><span data-design-text-token="title-lg" class="font-title text-title-lg tabular-nums">3</span></div>
                <div class="p-gutter-sm rounded bg-warning-container text-on-warning-container flex flex-col"><span data-design-text-token="label-sm" class="font-label text-label-sm">Sedang Diperbaiki</span><span data-design-text-token="title-lg" class="font-title text-title-lg tabular-nums">5</span></div>
                <div class="p-gutter-sm rounded bg-danger-container text-on-danger-container flex flex-col"><span data-design-text-token="label-sm" class="font-label text-label-sm">Tunggu Komponen</span><span data-design-text-token="title-lg" class="font-title text-title-lg tabular-nums">2</span></div>
              </div>
            </article>

            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Biaya Pemeliharaan Bulanan</h2>
                <a href="/biaya-pemeliharaan" class="text-primary hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">Detail Biaya</span></a>
              </div>
              <div class="grid grid-cols-6 gap-gutter-sm items-end h-36 pt-gutter-sm border-b border-outline-variant">
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">0,6</span><div class="w-full max-w-8 rounded-t bg-navy/70" style="height:40%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Jul</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">0,8</span><div class="w-full max-w-8 rounded-t bg-navy/70" style="height:55%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Agu</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">1,1</span><div class="w-full max-w-8 rounded-t bg-navy" style="height:75%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Sep</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">0,5</span><div class="w-full max-w-8 rounded-t bg-navy/70" style="height:35%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Okt</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">1,2</span><div class="w-full max-w-8 rounded-t bg-navy" style="height:82%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm pb-gutter-xs">Nov</span></div>
                <div class="flex flex-col items-center gap-gutter-xs h-full justify-end"><span data-design-text-token="label-sm" class="font-label text-label-sm text-primary tabular-nums">0,65</span><div class="w-full max-w-8 rounded-t bg-primary" style="height:45%"></div><span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pb-gutter-xs">Des</span></div>
              </div>
            </article>
          </section>

          <!-- 4 Aktivitas Terbaru -->
          <section class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Laporan Kerusakan Terbaru</h2>
                <a href="/daftar-laporan-kerusakan" class="text-primary hover:underline"><span data-design-text-token="label-sm" class="font-label text-label-sm">Semua</span></a>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <div class="p-gutter-sm rounded bg-surface-container flex items-center justify-between gap-gutter-xs">
                  <div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">KRS-2026-0001 · Proyektor Epson</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Gedung A · Gambar tidak tampil</span></div>
                  <span class="px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Sedang Diperbaiki</span></span>
                </div>
                <div class="p-gutter-sm rounded bg-surface-container flex items-center justify-between gap-gutter-xs">
                  <div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">KRS-2026-0002 · Mikrofon Wireless</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Gudang A · Gangguan suara</span></div>
                  <span class="px-gutter-sm py-gutter-xs rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Periksa</span></span>
                </div>
              </div>
            </article>

            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Perbaikan Berlangsung</h2>
                <a href="/manajemen-perbaikan" class="text-primary hover:underline"><span data-design-text-token="label-sm" class="font-label text-label-sm">Kelola</span></a>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <div class="p-gutter-sm rounded bg-surface-container flex items-center justify-between gap-gutter-xs">
                  <div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">PRB-2026-0001 · Proyektor Epson</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Teknisi: Budi Santoso · Target 30 Des 2026</span></div>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">Rp350.000</span>
                </div>
                <div class="p-gutter-sm rounded bg-surface-container flex items-center justify-between gap-gutter-xs">
                  <div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">PRB-2026-0002 · PC Lab Komputer 04</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Ganti SSD &amp; RAM · Menunggu suku cadang</span></div>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-warning tabular-nums">Rp620.000</span>
                </div>
              </div>
            </article>

            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Pemeliharaan Selesai</h2>
                <a href="/riwayat-pemeliharaan-barang" class="text-primary hover:underline"><span data-design-text-token="label-sm" class="font-label text-label-sm">Riwayat</span></a>
              </div>
              <div class="p-gutter-sm rounded bg-surface-container flex items-center justify-between gap-gutter-xs">
                <div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Laptop ASUS VivoBook (INV-LPT-003)</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Perbaikan engsel &amp; pembersihan fan · Layak Digunakan</span></div>
                <span class="px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Selesai</span></span>
              </div>
            </article>

            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Jadwal Pemeliharaan Berikutnya</h2>
                <a href="/jadwal-pemeliharaan-preventif" class="text-primary hover:underline"><span data-design-text-token="label-sm" class="font-label text-label-sm">Kalender</span></a>
              </div>
              <div class="p-gutter-sm rounded bg-surface-container flex items-center justify-between gap-gutter-xs">
                <div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">AC Ruang Rapat Utama (Servis Berkala)</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">29 Des 2026 · Teknisi: Budi Santoso</span></div>
                <span class="px-gutter-sm py-gutter-xs rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Terjadwal</span></span>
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
        <a href="/dashboard-pemeliharaan" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pemeliharaan</span></a>
        <a href="/daftar-laporan-kerusakan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Laporan Kerusakan</span></a>
        <a href="/pemeriksaan-dan-diagnosis-kerusakan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pemeriksaan Kerusakan</span></a>
        <a href="/manajemen-perbaikan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Perbaikan</span></a>
        <a href="/manajemen-suku-cadang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Suku Cadang</span></a>
        <a href="/jadwal-pemeliharaan-preventif" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Jadwal Pemeliharaan</span></a>
        <a href="/riwayat-pemeliharaan-barang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Pemeliharaan</span></a>
        <a href="/biaya-pemeliharaan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Biaya Pemeliharaan</span></a>
        <a href="/rekomendasi-penghapusan-aset" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Rekomendasi Penghapusan</span></a>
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
