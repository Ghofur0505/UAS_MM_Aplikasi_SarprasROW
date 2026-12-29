@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peminjaman Aktif — SaprasROW UNIROW Tuban</title>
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

    <!-- Sidebar Desktop & Tablet -->
    <aside id="user-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg transition-all duration-surface-enter" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-xl">
        <div class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm min-w-0">
            <div class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">apartment</span>
            </div>
            <div class="sidebar-label flex flex-col min-w-0">
              <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">UNIROW Tuban</span>
            </div>
          </div>
          <button type="button" onclick="toggleSidebar()" aria-label="Lipat atau bentangkan sidebar" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20 shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu_open</span>
          </button>
        </div>

        <nav aria-label="Navigasi utama pengguna" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-user" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Dashboard</span>
          </a>
          <a href="/katalog-fasilitas" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">domain</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Katalog Fasilitas</span>
          </a>
          <a href="/riwayat-permohonan" aria-current="page" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-primary text-on-primary transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">history</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Riwayat Peminjaman</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-light-blue text-on-light-blue tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">8</span>
            </span>
          </a>
          <a href="/notifikasi" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">notifications</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Notifikasi</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-warning-container text-on-warning-container tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">4</span>
            </span>
          </a>
          <a href="/profil-saya" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Profil Saya</span>
          </a>
        </nav>
      </div>

      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Prodi Teknik Informatika</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="/riwayat-permohonan" aria-label="Kembali ke Riwayat Permohonan" class="p-gutter-xs rounded border border-outline hover:bg-surface-container text-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          </a>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Riwayat Permohonan / Peminjaman Aktif</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Peminjaman Aktif</span>
          </div>
        </div>

        <div class="flex items-center gap-gutter-sm">
          <a href="/notifikasi" aria-label="Buka halaman notifikasi" class="relative p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container hover:text-navy">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
          </a>
          <div data-component-id="dropdown-menu-standard" data-component-type="dropdown-menu" data-component-variant="standard" class="relative">
            <button type="button" onclick="togglePopover(&#39;account-menu&#39;)" aria-haspopup="true" aria-expanded="false" aria-controls="account-menu" class="inline-flex items-center gap-gutter-xs rounded px-gutter-xs py-gutter-xs hover:bg-surface-container">
              <div class="w-8 h-8 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
                <span data-design-text-token="label-md" class="font-label text-label-md">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
              </div>
              <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md text-on-surface">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
              <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">expand_more</span>
            </button>
            <ul role="menu" id="account-menu" hidden class="absolute right-0 mt-gutter-xs w-48 bg-surface border border-outline-variant rounded-md shadow-lg py-gutter-xs z-30">
              <li role="menuitem" class="px-gutter-md py-gutter-xs hover:bg-surface-container cursor-pointer">
                <a href="/riwayat-permohonan" data-design-text-token="body-md" class="font-body text-body-md text-on-surface block">Riwayat Permohonan</a>
              </li>
              <li role="separator" class="my-gutter-xs border-t border-outline-variant"></li>
              <li role="menuitem" class="px-gutter-md py-gutter-xs hover:bg-danger-container cursor-pointer">
                <a href="/login" data-design-text-token="body-md" class="font-body text-body-md text-danger block">Keluar</a>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24 md:pb-gutter-xl">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Barang Sedang Dipinjam</h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                Pantau batas waktu pengembalian setiap barang dan ajukan pengembalian penuh maupun sebagian.
              </p>
            </div>
            <a href="/ajukan-pengembalian" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-xs bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment_return</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Ajukan Pengembalian (SPR-2026-00125)</span>
            </a>
          </section>

          <!-- Catatan Simulasi Keterlambatan -->
          <div class="p-gutter-sm rounded bg-light-blue text-on-light-blue flex items-start gap-gutter-xs">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">info</span>
            <p data-design-text-token="body-md" class="font-body text-body-md">
              Contoh denda keterlambatan Rp5.000 per hari pada item terlambat hanya merupakan simulasi yang dapat dikonfigurasi admin dan bukan kebijakan resmi UNIROW.
            </p>
          </div>

          <!-- Daftar Kartu Peminjaman Aktif -->
          <section class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">

            <!-- Item 1: Hijau (Waktu Masih Cukup) -->
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex gap-gutter-md items-start">
                <img src="/img/ui/7b3bc702.png" alt="Proyektor Epson EB-X51" class="w-20 h-20 rounded object-cover shrink-0 bg-surface-container">
                <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
                  <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                    <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant tabular-nums">SPR-2026-00125</span>
                    <span class="px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">Waktu Cukup</span>
                  </div>
                  <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Proyektor Epson EB-X51</h2>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">Jumlah dipinjam: 1 unit</span>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-gutter-xs p-gutter-sm rounded bg-background border border-outline-variant">
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Tanggal Pinjam</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">28 Des 2026</span>
                </div>
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Batas Kembali</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">29 Des 2026 · 10:00</span>
                </div>
                <div class="col-span-2 pt-gutter-xs border-t border-outline-variant flex items-center justify-between">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-success tabular-nums">Sisa waktu: 21 jam 30 menit</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kondisi: Baik</span>
                </div>
              </div>
              <a href="/ajukan-pengembalian" class="w-full inline-flex items-center justify-center gap-gutter-xs bg-surface text-primary border border-outline px-gutter-md py-gutter-xs rounded hover:bg-light-blue">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Ajukan Pengembalian</span>
              </a>
            </article>

            <!-- Item 2: Hijau (Waktu Masih Cukup) -->
            <article class="h-full bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex gap-gutter-md items-start">
                <img src="/img/halaman/peminjaman-aktif/image_1.png" alt="Mikrofon Wireless Shure" class="w-20 h-20 rounded object-cover shrink-0 bg-surface-container">
                <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
                  <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                    <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant tabular-nums">SPR-2026-00125</span>
                    <span class="px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">Waktu Cukup</span>
                  </div>
                  <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Mikrofon Wireless Shure</h2>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">Jumlah dipinjam: 2 unit</span>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-gutter-xs p-gutter-sm rounded bg-background border border-outline-variant">
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Tanggal Pinjam</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">28 Des 2026</span>
                </div>
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Batas Kembali</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">29 Des 2026 · 10:00</span>
                </div>
                <div class="col-span-2 pt-gutter-xs border-t border-outline-variant flex items-center justify-between">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-success tabular-nums">Sisa waktu: 21 jam 30 menit</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kondisi: Baik</span>
                </div>
              </div>
              <a href="/ajukan-pengembalian" class="w-full inline-flex items-center justify-center gap-gutter-xs bg-surface text-primary border border-outline px-gutter-md py-gutter-xs rounded hover:bg-light-blue">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Ajukan Pengembalian</span>
              </a>
            </article>

            <!-- Item 3: Kuning (Mendekati Batas Pengembalian) -->
            <article class="h-full bg-surface border border-warning/40 rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex gap-gutter-md items-start">
                <img src="/img/halaman/peminjaman-aktif/image_2.png" alt="Kursi Lipat Stainless" class="w-20 h-20 rounded object-cover shrink-0 bg-surface-container">
                <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
                  <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                    <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant tabular-nums">SPR-2026-00125</span>
                    <span class="px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Mendekati Batas</span>
                  </div>
                  <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Kursi Lipat Stainless</h2>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">Jumlah dipinjam: 50 unit</span>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-gutter-xs p-gutter-sm rounded bg-background border border-outline-variant">
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Tanggal Pinjam</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">28 Des 2026</span>
                </div>
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Batas Kembali</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">28 Des 2026 · 17:00</span>
                </div>
                <div class="col-span-2 pt-gutter-xs border-t border-outline-variant flex items-center justify-between">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-warning tabular-nums">Sisa waktu: 4 jam 30 menit</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kondisi: Baik</span>
                </div>
              </div>
              <a href="/ajukan-pengembalian" class="w-full inline-flex items-center justify-center gap-gutter-xs bg-primary text-on-primary px-gutter-md py-gutter-xs rounded hover:bg-navy">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Ajukan Pengembalian</span>
              </a>
            </article>

            <!-- Item 4: Merah (Terlambat Dikembalikan) -->
            <article class="h-full bg-surface border border-danger/40 rounded-md p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex gap-gutter-md items-start">
                <img src="/img/halaman/peminjaman-aktif/image_3.png" alt="Kamera DSLR Canon EOS" class="w-20 h-20 rounded object-cover shrink-0 bg-surface-container">
                <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
                  <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                    <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant tabular-nums">SPR-2026-00122</span>
                    <span class="px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">Terlambat</span>
                  </div>
                  <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Kamera DSLR Canon EOS</h2>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">Jumlah dipinjam: 1 unit</span>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-gutter-xs p-gutter-sm rounded bg-danger-container/20 border border-danger/30">
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Tanggal Pinjam</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">26 Des 2026</span>
                </div>
                <div>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant block">Batas Kembali</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-danger tabular-nums">27 Des 2026 · 16:00</span>
                </div>
                <div class="col-span-2 pt-gutter-xs border-t border-danger/20 flex flex-wrap items-center justify-between gap-gutter-xs">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-danger tabular-nums">Terlambat: 1 hari (Simulasi denda Rp5.000)</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kondisi: Baik</span>
                </div>
              </div>
              <a href="/ajukan-pengembalian" class="w-full inline-flex items-center justify-center gap-gutter-xs bg-danger text-on-danger px-gutter-md py-gutter-xs rounded hover:opacity-90">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Ajukan Pengembalian Segera</span>
              </a>
            </article>

          </section>

        </div>
      </main>

    </div>

    <!-- Bottom Navigation Mobile -->
    <nav aria-label="Navigasi bawah pengguna" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline-variant px-gutter-xs py-gutter-xs grid grid-cols-5">
      <a href="/dashboard-user" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dashboard</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Dashboard</span>
      </a>
      <a href="/katalog-fasilitas" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">domain</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Katalog</span>
      </a>
      <a href="/riwayat-permohonan" aria-current="page" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-primary">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">history</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Riwayat</span>
      </a>
      <a href="/notifikasi" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Notifikasi</span>
      </a>
      <a href="/profil-saya" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Profil</span>
      </a>
    </nav>

  </div>

  <script>
    var sidebarCollapsed = false;
    function toggleSidebar() {
      sidebarCollapsed = !sidebarCollapsed;
      var aside = document.getElementById('user-sidebar');
      aside.classList.toggle('md:w-64', !sidebarCollapsed);
      aside.classList.toggle('md:w-20', sidebarCollapsed);
      aside.querySelectorAll('.sidebar-label').forEach(function(el) { el.hidden = sidebarCollapsed; });
    }
    function togglePopover(id) {
      var el = document.getElementById(id);
      el.hidden = !el.hidden;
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
