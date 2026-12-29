@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Peminjaman Barang — SaprasROW UNIROW Tuban</title>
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
          <a href="/katalog-fasilitas" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-primary text-on-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">domain</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Katalog Fasilitas</span>
          </a>
          <a href="/riwayat-permohonan" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">history</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Riwayat Peminjaman</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-light-blue text-on-light-blue tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">4</span>
            </span>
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
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Profil</span>
          </a>
        </nav>
      </div>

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

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="/detail-barang" aria-label="Kembali ke Detail Barang" class="p-gutter-xs rounded border border-outline hover:bg-surface-container text-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          </a>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Katalog Fasilitas / Detail Barang / Pinjam Barang</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Form Peminjaman Barang</span>
          </div>
        </div>

        <div class="flex items-center gap-gutter-sm">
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
                <a href="/dashboard-user" data-design-text-token="body-md" class="font-body text-body-md text-on-surface block">Dashboard</a>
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

          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Formulir Peminjaman Barang</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
              Pilih satu atau beberapa jenis barang inventaris kampus dalam satu permohonan kegiatan.
            </p>
          </div>

          <form onsubmit="submitLoanForm(event)" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">

              <!-- Bagian 1: Pilih & Tambah Barang -->
              <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">1. Pilih &amp; Tambah Barang</h2>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-sm items-end">
                  <div class="sm:col-span-6 flex flex-col gap-gutter-xs">
                    <label for="item-select" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Pilih Barang</label>
                    <select id="item-select" onchange="updateStockHint()" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                      <option value="Proyektor Epson EB-X51|7|baik">Proyektor Epson EB-X51 (Stok tersedia: 7)</option>
                      <option value="Mikrofon Wireless Shure|6|baik">Mikrofon Wireless Shure (Stok tersedia: 6)</option>
                      <option value="Kursi Lipat Stainless|120|baik">Kursi Lipat Stainless (Stok tersedia: 120)</option>
                      <option value="Sound System Portable 15&#34;|3|baik">Sound System Portable 15&#34; (Stok tersedia: 3)</option>
                      <option value="Kamera DSLR Canon EOS|1|baik">Kamera DSLR Canon EOS (Stok tersedia: 1)</option>
                      <option value="Tenda Lipat Kegiatan 3x3m|0|rusak" disabled>Tenda Lipat Kegiatan 3x3m (Dalam Perawatan — Tidak Tersedia)</option>
                    </select>
                  </div>
                  <div class="sm:col-span-3 flex flex-col gap-gutter-xs">
                    <label for="item-qty" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jumlah Barang</label>
                    <input id="item-qty" type="number" min="1" value="1" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
                  </div>
                  <div class="sm:col-span-3">
                    <button type="button" onclick="addCartItem()" class="w-full inline-flex items-center justify-center gap-gutter-xs bg-primary text-on-primary px-gutter-md py-gutter-xs rounded hover:bg-navy">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_shopping_cart</span>
                      <span data-design-text-token="label-lg" class="font-label text-label-lg">Tambah Barang</span>
                    </button>
                  </div>
                </div>

                <p id="stock-hint" data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">
                  Stok tersedia saat ini: 7 unit (unit rusak/perawatan tidak dapat dipilih).
                </p>

                <div id="item-error" hidden role="alert" class="p-gutter-sm rounded bg-danger-container text-on-danger-container">
                  <span id="item-error-text" data-design-text-token="label-md" class="font-label text-label-md"></span>
                </div>

                <!-- Daftar Barang Dipilih -->
                <div id="cart-items-list" class="flex flex-col gap-gutter-xs pt-gutter-xs border-t border-outline-variant"></div>
              </section>

              <!-- Bagian 2: Periode & Informasi Kegiatan -->
              <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">2. Periode &amp; Informasi Penggunaan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                  <div class="flex flex-col gap-gutter-xs">
                    <label for="loan-date" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Peminjaman</label>
                    <input id="loan-date" type="date" value="2026-12-30" onchange="validateLoanDates()" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
                  </div>
                  <div class="flex flex-col gap-gutter-xs">
                    <label for="return-date" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Pengembalian</label>
                    <input id="return-date" type="date" value="2026-12-30" onchange="validateLoanDates()" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <label for="loan-activity" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nama Kegiatan</label>
                    <input id="loan-activity" type="text" value="Seminar Teknologi Informasi" required class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <label for="loan-unit" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Unit Pemohon</label>
                    <input id="loan-unit" type="text" value="HMTI Fakultas Teknik" required class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <label for="loan-purpose" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tujuan Penggunaan</label>
                    <input id="loan-purpose" type="text" value="Perlengkapan presentasi dan tata suara seminar kampus" required class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <label for="loan-location" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Lokasi Penggunaan</label>
                    <select id="loan-location" onchange="validateLoanDates()" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                      <option value="dalam">Di Dalam Kampus UNIROW</option>
                      <option value="luar">Di Luar Kampus (Wajib Surat Pendukung)</option>
                    </select>
                  </div>

                  <div class="md:col-span-2 flex flex-col gap-gutter-xs">
                    <div class="flex items-center justify-between gap-gutter-xs">
                      <label for="loan-doc" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Surat Pendukung</label>
                      <span id="loan-doc-badge" hidden data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">Wajib (Dibawa ke Luar Kampus)</span>
                    </div>
                    <input id="loan-doc" type="file" onchange="handleLoanDoc(this)" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                    <span id="loan-doc-status" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Opsional untuk penggunaan di dalam kampus, wajib jika dibawa ke luar kampus.</span>
                  </div>
                </div>
              </section>

            </div>

            <!-- Kolom Kanan: Ringkasan Barang -->
            <aside class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md lg:sticky lg:top-20">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Ringkasan Barang Dipilih</h2>
              <div id="sidebar-cart-summary" class="flex flex-col gap-gutter-xs border-y border-outline-variant py-gutter-md"></div>

              <div id="loan-validation-alert" hidden role="alert" class="p-gutter-sm rounded bg-danger-container text-on-danger-container flex items-start gap-gutter-xs">
                <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                <p id="loan-validation-text" data-design-text-token="label-md" class="font-label text-label-md"></p>
              </div>

              <a href="/konfirmasi-permohonan" onclick="return prepareLoanNav(event)" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">fact_check</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Lanjut ke Ringkasan</span>
              </a>
              <a href="/katalog-fasilitas" class="w-full inline-flex items-center justify-center bg-surface text-on-surface border border-outline px-gutter-md py-gutter-xs rounded hover:bg-surface-container">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Batal</span>
              </a>
            </aside>

          </form>

        </div>
      </main>

    </div>

    <!-- Bottom Navigation Mobile -->
    <nav aria-label="Navigasi bawah pengguna" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline-variant px-gutter-xs py-gutter-xs grid grid-cols-5">
      <a href="/dashboard-user" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dashboard</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Dashboard</span>
      </a>
      <a href="/katalog-fasilitas" aria-current="page" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-primary">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">domain</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Katalog</span>
      </a>
      <a href="/riwayat-permohonan" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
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
    var hasLoanDoc = false;
    var cartItems = [
      { name: 'Proyektor Epson EB-X51', qty: 1, max: 7 },
      { name: 'Mikrofon Wireless Shure', qty: 2, max: 6 }
    ];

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

    function updateStockHint() {
      var parts = document.getElementById('item-select').value.split('|');
      document.getElementById('stock-hint').textContent = 'Stok tersedia saat ini: ' + parts[1] + ' unit (unit rusak/perawatan tidak dapat dipilih).';
    }

    function handleLoanDoc(input) {
      if (input.files && input.files[0]) {
        hasLoanDoc = true;
        document.getElementById('loan-doc-status').textContent = 'Terlampir: ' + input.files[0].name;
      }
      validateLoanDates();
    }

    function renderCart() {
      var list = document.getElementById('cart-items-list');
      var summary = document.getElementById('sidebar-cart-summary');
      if (cartItems.length === 0) {
        list.innerHTML = '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Belum ada barang dipilih. Tambahkan minimal 1 barang di atas.</p>';
        summary.innerHTML = '<p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">0 barang dipilih</p>';
        return;
      }
      list.innerHTML = cartItems.map(function(item, i) {
        return '<div class="p-gutter-sm rounded border border-outline-variant bg-background flex flex-wrap items-center justify-between gap-gutter-sm">' +
          '<div class="flex flex-col">' +
            '<span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + item.name + '</span>' +
            '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">Stok tersedia: ' + item.max + ' unit</span>' +
          '</div>' +
          '<div class="flex items-center gap-gutter-xs">' +
            '<button type="button" onclick="updateCartQty(' + i + ',-1)" aria-label="Kurangi jumlah" class="w-8 h-8 rounded border border-outline bg-surface text-navy hover:bg-surface-container">-</button>' +
            '<span data-design-text-token="label-lg" class="font-label text-label-lg text-navy px-gutter-xs tabular-nums">' + item.qty + '</span>' +
            '<button type="button" onclick="updateCartQty(' + i + ',1)" aria-label="Tambah jumlah" class="w-8 h-8 rounded border border-outline bg-surface text-navy hover:bg-surface-container">+</button>' +
            '<button type="button" onclick="removeCartItem(' + i + ')" aria-label="Hapus barang" class="p-gutter-xs rounded text-danger hover:bg-danger-container">' +
              '<span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>' +
            '</button>' +
          '</div>' +
        '</div>';
      }).join('');

      summary.innerHTML = cartItems.map(function(item) {
        return '<div class="flex items-center justify-between gap-gutter-xs">' +
          '<span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + item.name + '</span>' +
          '<span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + item.qty + ' unit</span>' +
        '</div>';
      }).join('');
    }

    function addCartItem() {
      var parts = document.getElementById('item-select').value.split('|');
      var name = parts[0];
      var max = parseInt(parts[1], 10);
      var cond = parts[2];
      var qty = parseInt(document.getElementById('item-qty').value, 10) || 1;
      var err = document.getElementById('item-error');

      if (cond === 'rusak' || max <= 0) {
        err.hidden = false;
        document.getElementById('item-error-text').textContent = 'Barang dalam kondisi rusak atau perawatan tidak dapat dipilih.';
        return;
      }
      if (qty > max) {
        err.hidden = false;
        document.getElementById('item-error-text').textContent = 'Jumlah ' + name + ' melebihi stok tersedia (' + max + ' unit).';
        return;
      }
      err.hidden = true;
      var existing = cartItems.find(function(x) { return x.name === name; });
      if (existing) {
        existing.qty = Math.min(max, existing.qty + qty);
      } else {
        cartItems.push({ name: name, qty: qty, max: max });
      }
      renderCart();
    }

    function updateCartQty(idx, delta) {
      var item = cartItems[idx];
      var next = item.qty + delta;
      if (next < 1 || next > item.max) return;
      item.qty = next;
      renderCart();
    }

    function removeCartItem(idx) {
      cartItems.splice(idx, 1);
      renderCart();
    }

    function validateLoanDates() {
      var loanDate = document.getElementById('loan-date').value;
      var returnDate = document.getElementById('return-date').value;
      var loc = document.getElementById('loan-location').value;
      var badge = document.getElementById('loan-doc-badge');
      badge.hidden = loc !== 'luar';

      var errAlert = document.getElementById('loan-validation-alert');
      var errText = document.getElementById('loan-validation-text');
      var msg = '';

      if (cartItems.length === 0) {
        msg = 'Pilih minimal satu jenis barang untuk dipinjam.';
      } else if (returnDate < loanDate) {
        msg = 'Tanggal pengembalian tidak boleh lebih awal daripada tanggal peminjaman.';
      } else if (loc === 'luar' && !hasLoanDoc) {
        msg = 'Surat pendukung wajib disertakan jika barang dibawa ke luar kampus.';
      }

      if (msg) {
        errAlert.hidden = false;
        errText.textContent = msg;
        return false;
      }
      errAlert.hidden = true;
      return true;
    }

    function prepareLoanNav(e) {
      if (!validateLoanDates()) {
        e.preventDefault();
        return false;
      }
      try {
        var payload = {
          room: 'Tidak ada (Peminjaman Barang Saja)',
          activity: document.getElementById('loan-activity').value,
          unit: document.getElementById('loan-unit').value,
          desc: document.getElementById('loan-purpose').value,
          period: document.getElementById('loan-date').value + ' s.d. ' + document.getElementById('return-date').value,
          items: cartItems
        };
        sessionStorage.setItem('sapras_draft', JSON.stringify(payload));
      } catch (err) {}
      return true;
    }

    function submitLoanForm(e) {
      e.preventDefault();
    }

    renderCart();
    validateLoanDates();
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
