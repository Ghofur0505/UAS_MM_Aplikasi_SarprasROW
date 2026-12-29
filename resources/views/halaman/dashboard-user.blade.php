@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard User — SaprasROW UNIROW Tuban</title>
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

    <!-- Sidebar Desktop & Tablet (dapat dilipat) -->
    <aside id="user-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg transition-all duration-surface-enter" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-xl">
        <!-- Brand Mark & Tombol Collapse -->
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
            <span id="sidebar-collapse-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu_open</span>
          </button>
        </div>

        <!-- Navigasi Khusus User -->
        <nav aria-label="Navigasi utama pengguna" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-user" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-primary text-on-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Dashboard</span>
          </a>
          <a href="/katalog-fasilitas" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">domain</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Katalog Fasilitas</span>
          </a>
          <a href="/riwayat-permohonan" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">history</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Riwayat Permohonan</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-light-blue text-on-light-blue tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">4</span>
            </span>
          </a>
          <a href="/peminjaman-aktif" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">assignment_turned_in</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Peminjaman Aktif</span>
          </a>
          <a href="/notifikasi" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">notifications</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Notifikasi</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-warning-container text-on-warning-container tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">3</span>
            </span>
          </a>
          <a href="/profil-saya" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Profil Saya</span>
          </a>
          <a href="/login" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">logout</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Keluar</span>
          </a>
        </nav>
      </div>

      <!-- Identitas Pengguna Sidebar -->
      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Mahasiswa · NIM 1412220048</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan: Topbar + Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar Terpadu -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <!-- Kiri: Brand Mobile / Judul & Breadcrumb Desktop -->
        <div class="flex items-center gap-gutter-sm min-w-0">
          <div class="md:hidden w-8 h-8 rounded bg-navy text-on-navy flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">apartment</span>
          </div>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Portal Peminjam / Dashboard</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Dashboard User</span>
          </div>
        </div>

        <!-- Tengah: Kolom Pencarian -->
        <form data-component-id="searchbar-standard" data-component-type="searchbar" data-component-variant="standard" role="search" onsubmit="event.preventDefault();" class="hidden lg:flex relative items-center w-80">
          <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3" aria-hidden="true">search</span>
          <input type="search" aria-label="Cari ruangan atau barang" placeholder="Cari ruangan, barang, atau kode..." class="w-full rounded border border-outline bg-background pl-10 pr-gutter-md py-gutter-xs text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
        </form>

        <!-- Kanan: Notifikasi & Dropdown Akun -->
        <div class="flex items-center gap-gutter-sm">
          <!-- Tombol Panel Notifikasi -->
          <div class="relative">
            <button type="button" onclick="togglePopover(&#39;notif-panel&#39;)" aria-label="Buka panel notifikasi" class="relative p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container hover:text-navy">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
            </button>
            <div id="notif-panel" hidden class="absolute right-0 mt-gutter-xs w-80 bg-surface border border-outline-variant rounded-md shadow-lg p-gutter-md z-30 flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-xs">
                <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Notifikasi Terbaru</span>
                <a href="/notifikasi" class="text-primary hover:underline"><span data-design-text-token="label-sm" class="font-label text-label-sm">Lihat semua</span></a>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <a href="/ajukan-pengembalian" class="p-gutter-xs rounded bg-danger-container hover:opacity-90">
                  <p data-design-text-token="label-md" class="font-label text-label-md text-on-danger-container">Batas kembali terlewat: Kamera DSLR</p>
                  <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jatuh tempo 27 Des 2026</p>
                </a>
                <a href="/detail-permohonan" class="p-gutter-xs rounded bg-light-blue hover:opacity-90">
                  <p data-design-text-token="label-md" class="font-label text-label-md text-on-light-blue">Auditorium K.H. Hasyim Asy&#39;ari disetujui</p>
                  <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">2 jam lalu</p>
                </a>
              </div>
            </div>
          </div>

          <!-- Dropdown Akun -->
          <div data-component-id="dropdown-menu-standard" data-component-type="dropdown-menu" data-component-variant="standard" class="relative">
            <button type="button" onclick="togglePopover(&#39;account-menu&#39;)" aria-haspopup="true" aria-expanded="false" aria-controls="account-menu" class="inline-flex items-center gap-gutter-xs rounded px-gutter-xs py-gutter-xs hover:bg-surface-container">
              <div class="w-8 h-8 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
                <span data-design-text-token="label-md" class="font-label text-label-md">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
              </div>
              <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md text-on-surface">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
              <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">expand_more</span>
            </button>
            <ul role="menu" id="account-menu" hidden class="absolute right-0 mt-gutter-xs w-48 bg-surface border border-outline-variant rounded-md shadow-lg py-gutter-xs z-30">
              <li role="menuitem">
                <a href="/riwayat-permohonan" class="block px-gutter-md py-gutter-xs hover:bg-surface-container">
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Riwayat Permohonan</span>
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
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24 md:pb-gutter-xl">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Sapaan & Tombol Cepat -->
          <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">
                Selamat datang, @endverbatim<?php echo e(auth()->user()->name); ?>@verbatim
              </h1>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                @endverbatim<?php echo e(ucfirst(auth()->user()->jenis_pengguna)); ?>@verbatim
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <!-- COMPONENT: button-with-icon -->
              <a href="/form-peminjaman-barang" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Pinjam Barang</span>
              </a>

              <!-- COMPONENT: button-secondary -->
              <a href="/form-reservasi-ruangan" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm bg-surface text-on-surface border border-outline px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-surface-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">meeting_room</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Reservasi Ruangan</span>
              </a>
            </div>
          </section>

          <!-- 4 Kartu Ringkasan Peminjaman -->
          <section aria-label="Ringkasan peminjaman" class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Menunggu Persetujuan</h2>
                <span class="w-9 h-9 rounded bg-warning-container text-on-warning-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">hourglass_top</span>
                </span>
              </header>
              <div class="flex flex-col gap-gutter-xs">
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">1</p>
                <p data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Ditinjau Admin Sarpras</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Disetujui</h2>
                <span class="w-9 h-9 rounded bg-success-container text-on-success-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                </span>
              </header>
              <div class="flex flex-col gap-gutter-xs">
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">1</p>
                <p data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Siap dipakai sesuai jadwal</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Sedang Dipinjam</h2>
                <span class="w-9 h-9 rounded bg-light-blue text-on-light-blue inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span>
                </span>
              </header>
              <div class="flex flex-col gap-gutter-xs">
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-navy tabular-nums">2</p>
                <p data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Aktif di tangan peminjam</p>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h2 data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Harus Kembali</h2>
                <span class="w-9 h-9 rounded bg-danger-container text-on-danger-container inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_busy</span>
                </span>
              </header>
              <div class="flex flex-col gap-gutter-xs">
                <p data-design-text-token="display-lg" class="font-display text-display-lg-mobile lg:text-display-lg text-danger tabular-nums">1</p>
                <p data-design-text-token="label-md" class="font-label text-label-md text-danger">Melewati batas kembali</p>
              </div>
            </article>
          </section>

          <!-- Aktivitas Terbaru & Simulasi State -->
          <section class="flex flex-col gap-gutter-md">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Aktivitas Terbaru</h2>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Daftar permohonan peminjaman barang dan reservasi ruangan Anda.</p>
              </div>
              <div role="group" aria-label="Simulasi state" class="inline-flex flex-wrap items-center gap-gutter-xs bg-surface-container p-gutter-xs rounded border border-outline-variant">
                <button type="button" data-state-btn="normal" onclick="setListState(&#39;normal&#39;)" class="px-gutter-sm py-gutter-xs rounded bg-surface text-navy shadow-sm">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Normal</span>
                </button>
                <button type="button" data-state-btn="loading" onclick="setListState(&#39;loading&#39;)" class="px-gutter-sm py-gutter-xs rounded text-on-surface-variant hover:text-navy">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Loading</span>
                </button>
                <button type="button" data-state-btn="empty" onclick="setListState(&#39;empty&#39;)" class="px-gutter-sm py-gutter-xs rounded text-on-surface-variant hover:text-navy">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Kosong</span>
                </button>
                <button type="button" data-state-btn="error" onclick="setListState(&#39;error&#39;)" class="px-gutter-sm py-gutter-xs rounded text-on-surface-variant hover:text-navy">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Error</span>
                </button>
              </div>
            </div>

            <div id="state-success-banner" hidden class="bg-success-container border border-success/20 rounded-md p-gutter-md flex items-center justify-between gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-success" aria-hidden="true">check_circle</span>
                <p id="state-success-text" data-design-text-token="body-md" class="font-body text-body-md text-on-success-container">Aksi berhasil diproses.</p>
              </div>
              <button type="button" onclick="this.parentElement.hidden=true" aria-label="Tutup pesan" class="text-on-success-container p-gutter-xs rounded">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
              </button>
            </div>

            <div id="state-normal" class="flex flex-col gap-gutter-md">
              <!-- Tabel Desktop -->
              <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead class="bg-surface-container border-b border-outline-variant">
                    <tr>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Kode</span></th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Fasilitas &amp; Kegiatan</span></th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Periode Pakai</span></th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant"><span data-design-text-token="label-md" class="font-label text-label-md">Status</span></th>
                      <th scope="col" class="px-gutter-md py-gutter-sm text-on-surface-variant text-right"><span data-design-text-token="label-md" class="font-label text-label-md">Aksi</span></th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-outline-variant">
                    <tr class="hover:bg-background">
                      <td class="px-gutter-md py-gutter-md"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">REQ-2026-0145</span></td>
                      <td class="px-gutter-md py-gutter-md">
                        <div class="flex flex-col">
                          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Proyektor Epson EB-X500 (2 unit) + Kabel Roll</span>
                          <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Workshop Desain HIMATIKA</span>
                        </div>
                      </td>
                      <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">31 Des 2026 – 01 Jan 2027</span></td>
                      <td class="px-gutter-md py-gutter-md">
                        <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">
                          <span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Persetujuan</span>
                        </span>
                      </td>
                      <td class="px-gutter-md py-gutter-md text-right">
                        <button type="button" onclick="openCancelModal(&#39;REQ-2026-0145&#39;)" class="bg-surface text-danger border border-danger/30 px-gutter-sm py-gutter-xs rounded hover:bg-danger-container">
                          <span data-design-text-token="label-md" class="font-label text-label-md">Batalkan</span>
                        </button>
                      </td>
                    </tr>
                    <tr class="hover:bg-background">
                      <td class="px-gutter-md py-gutter-md"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">REQ-2026-0142</span></td>
                      <td class="px-gutter-md py-gutter-md">
                        <div class="flex flex-col">
                          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Auditorium K.H. Hasyim Asy&#39;ari</span>
                          <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Seminar Nasional Kewirausahaan (BEM)</span>
                        </div>
                      </td>
                      <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant tabular-nums">30 Des 2026, 08:00–12:00</span></td>
                      <td class="px-gutter-md py-gutter-md">
                        <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container">
                          <span data-design-text-token="label-sm" class="font-label text-label-sm">Disetujui</span>
                        </span>
                      </td>
                      <td class="px-gutter-md py-gutter-md text-right">
                        <a href="/detail-permohonan" class="inline-block whitespace-nowrap bg-surface text-primary border border-outline px-gutter-sm py-gutter-xs rounded hover:bg-light-blue">
                          <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span>
                        </a>
                      </td>
                    </tr>
                    <tr class="hover:bg-background">
                      <td class="px-gutter-md py-gutter-md"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">REQ-2026-0131</span></td>
                      <td class="px-gutter-md py-gutter-md">
                        <div class="flex flex-col">
                          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Kamera DSLR Canon EOS 800D + Tripod</span>
                          <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Dokumentasi Kunjungan Industri</span>
                        </div>
                      </td>
                      <td class="px-gutter-md py-gutter-md"><span data-design-text-token="body-md" class="font-body text-body-md text-danger tabular-nums">24–27 Des 2026</span></td>
                      <td class="px-gutter-md py-gutter-md">
                        <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container">
                          <span data-design-text-token="label-sm" class="font-label text-label-sm">Terlambat</span>
                        </span>
                      </td>
                      <td class="px-gutter-md py-gutter-md text-right">
                        <a href="/ajukan-pengembalian" class="inline-block bg-danger text-on-danger px-gutter-sm py-gutter-xs rounded hover:opacity-90">
                          <span data-design-text-token="label-md" class="font-label text-label-md">Kembalikan</span>
                        </a>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <!-- Pagination Desktop -->
                <div class="px-gutter-md py-gutter-sm border-t border-outline-variant flex items-center justify-between">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Menampilkan 1–3 dari 4 permohonan</span>
                  <div class="flex items-center gap-gutter-xs">
                    <button type="button" disabled class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface-variant opacity-50">
                      <span data-design-text-token="label-md" class="font-label text-label-md">Sebelumnya</span>
                    </button>
                    <button type="button" class="px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary">
                      <span data-design-text-token="label-md" class="font-label text-label-md">1</span>
                    </button>
                    <a href="/riwayat-permohonan" class="px-gutter-sm py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
                      <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Semua</span>
                    </a>
                  </div>
                </div>
              </div>

              <!-- Card List Mobile (390px) -->
              <div class="md:hidden flex flex-col gap-gutter-sm">
                <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">REQ-2026-0145</span>
                    <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">
                      <span data-design-text-token="label-sm" class="font-label text-label-sm">Menunggu Persetujuan</span>
                    </span>
                  </div>
                  <h3 data-design-text-token="title-md" class="font-title text-title-md text-on-surface">Proyektor Epson EB-X500 (2 unit)</h3>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Workshop HIMATIKA · 31 Des 2026</p>
                  <div class="flex justify-end pt-gutter-xs border-t border-outline-variant">
                    <button type="button" onclick="openCancelModal(&#39;REQ-2026-0145&#39;)" class="bg-surface text-danger border border-danger/30 px-gutter-sm py-gutter-xs rounded">
                      <span data-design-text-token="label-md" class="font-label text-label-md">Batalkan</span>
                    </button>
                  </div>
                </article>
                <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">REQ-2026-0131</span>
                    <span role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container">
                      <span data-design-text-token="label-sm" class="font-label text-label-sm">Terlambat</span>
                    </span>
                  </div>
                  <h3 data-design-text-token="title-md" class="font-title text-title-md text-on-surface">Kamera DSLR Canon EOS 800D</h3>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-danger">Batas kembali 27 Des 2026</p>
                  <div class="flex justify-end pt-gutter-xs border-t border-outline-variant">
                    <a href="/ajukan-pengembalian" class="bg-danger text-on-danger px-gutter-sm py-gutter-xs rounded">
                      <span data-design-text-token="label-md" class="font-label text-label-md">Kembalikan</span>
                    </a>
                  </div>
                </article>
              </div>
            </div>

            <!-- State: Loading -->
            <div id="state-loading" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md" aria-busy="true">
              <div class="flex items-center gap-gutter-sm text-on-surface-variant">
                <span class="material-symbols-outlined animate-spin text-primary" aria-hidden="true">progress_activity</span>
                <span data-design-text-token="body-md" class="font-body text-body-md">Memuat aktivitas peminjaman...</span>
              </div>
              <div class="flex flex-col gap-gutter-sm animate-pulse">
                <div class="h-12 bg-surface-container rounded"></div>
                <div class="h-12 bg-surface-container rounded"></div>
              </div>
            </div>

            <!-- State: Empty -->
            <div id="state-empty" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-xl shadow-sm flex flex-col items-center text-center gap-gutter-md">
              <div class="w-12 h-12 rounded-full bg-light-blue text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">inbox</span>
              </div>
              <div class="flex flex-col gap-gutter-xs max-w-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Belum ada aktivitas peminjaman</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Anda belum mengajukan peminjaman barang atau reservasi ruangan.</p>
              </div>
              <a href="/katalog-fasilitas" class="bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Buka Katalog Fasilitas</span>
              </a>
            </div>

            <!-- State: Error -->
            <div id="state-error" hidden class="bg-surface border border-danger/30 rounded-md p-gutter-xl shadow-sm flex flex-col items-center text-center gap-gutter-md">
              <div class="w-12 h-12 rounded-full bg-danger-container text-danger flex items-center justify-center">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">error</span>
              </div>
              <div class="flex flex-col gap-gutter-xs max-w-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-danger">Gagal memuat data</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Terjadi gangguan sementara saat mengambil data dari SaprasROW.</p>
              </div>
              <button type="button" onclick="setListState(&#39;normal&#39;)" class="bg-surface text-on-surface border border-outline px-gutter-md py-gutter-sm rounded hover:bg-surface-container">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Coba Lagi</span>
              </button>
            </div>
          </section>

        </div>
      </main>

    </div>

    <!-- Bottom Navigation Mobile (User: 5 Menu) -->
    <nav aria-label="Navigasi bawah pengguna" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline-variant px-gutter-xs py-gutter-xs grid grid-cols-5">
      <a href="/dashboard-user" aria-current="page" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-primary">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dashboard</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Dashboard</span>
      </a>
      <a href="/katalog-fasilitas" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">domain</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Katalog</span>
      </a>
      <a href="/riwayat-permohonan" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">history</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Riwayat</span>
      </a>
      <a href="/peminjaman-aktif" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">assignment_turned_in</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Aktif</span>
      </a>
      <a href="/notifikasi" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Notifikasi</span>
      </a>
    </nav>

  </div>

  <!-- Dialog Konfirmasi Pembatalan -->
  <dialog id="cancel-confirm-dialog" role="alertdialog" data-component-id="modal-alert" data-component-type="modal" data-component-variant="alert" aria-labelledby="cancel-dialog-title" aria-describedby="cancel-dialog-body" class="bg-surface text-on-surface rounded-md border border-outline-variant shadow-lg p-gutter-lg max-w-md w-full backdrop:bg-navy/40">
    <header class="mb-gutter-sm">
      <h2 id="cancel-dialog-title" data-design-text-token="title-lg" class="font-title text-title-lg text-danger">Batalkan Permohonan Ini?</h2>
    </header>
    <div id="cancel-dialog-body" class="mb-gutter-lg">
      <p id="cancel-dialog-text" data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Jadwal dan stok barang akan langsung dilepaskan untuk pemohon lain.</p>
    </div>
    <footer class="flex items-center justify-end gap-gutter-sm">
      <button type="button" onclick="document.getElementById(&#39;cancel-confirm-dialog&#39;).close()" class="bg-surface text-on-surface border border-outline px-gutter-md py-gutter-sm rounded hover:bg-surface-container">
        <span data-design-text-token="label-lg" class="font-label text-label-lg">Kembali</span>
      </button>
      <button type="button" onclick="confirmCancel()" class="bg-danger text-on-danger px-gutter-md py-gutter-sm rounded hover:opacity-90">
        <span data-design-text-token="label-lg" class="font-label text-label-lg">Ya, Batalkan</span>
      </button>
    </footer>
  </dialog>

  <script>
    var activeCancelCode = '';
    var sidebarCollapsed = false;

    function toggleSidebar() {
      sidebarCollapsed = !sidebarCollapsed;
      var aside = document.getElementById('user-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      aside.classList.toggle('md:w-64', !sidebarCollapsed);
      aside.classList.toggle('md:w-20', sidebarCollapsed);
      labels.forEach(function(el) { el.hidden = sidebarCollapsed; });
    }

    function togglePopover(id) {
      var el = document.getElementById(id);
      el.hidden = !el.hidden;
    }

    function setListState(mode) {
      var sections = {
        normal: document.getElementById('state-normal'),
        loading: document.getElementById('state-loading'),
        empty: document.getElementById('state-empty'),
        error: document.getElementById('state-error')
      };
      Object.keys(sections).forEach(function(k) { sections[k].hidden = k !== mode; });
      document.querySelectorAll('[data-state-btn]').forEach(function(btn) {
        var active = btn.getAttribute('data-state-btn') === mode;
        btn.className = active
          ? 'px-gutter-sm py-gutter-xs rounded bg-surface text-navy shadow-sm'
          : 'px-gutter-sm py-gutter-xs rounded text-on-surface-variant hover:text-navy';
      });
    }

    function openCancelModal(code) {
      activeCancelCode = code;
      document.getElementById('cancel-dialog-text').textContent = 'Permohonan ' + code + ' akan dibatalkan dan stok barang langsung dilepaskan.';
      document.getElementById('cancel-confirm-dialog').showModal();
    }

    function confirmCancel() {
      document.getElementById('cancel-confirm-dialog').close();
      showToast('Permohonan ' + activeCancelCode + ' berhasil dibatalkan.');
    }

    function showToast(msg) {
      document.getElementById('state-success-text').textContent = msg;
      document.getElementById('state-success-banner').hidden = false;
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
