@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Barang Keluar — SaprasROW UNIROW Tuban</title>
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
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0"><span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span></div>
        <div class="flex flex-col min-w-0">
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
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Transaksi / Barang Keluar</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Transaksi Barang Keluar</span>
          </div>
        </div>
        <a href="/riwayat-transaksi-inventaris" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
          <span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Transaksi</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <form onsubmit="saveOutgoingTx(event)" class="max-w-5xl mx-auto flex flex-col gap-gutter-lg">

          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Pencatatan Barang Keluar</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Catat pengeluaran barang dari gudang penyimpanan. Peminjaman sementara wajib terhubung ke nomor permohonan dan proses pengembalian.
            </p>
          </div>

          <!-- Pembeda Peminjaman Sementara vs Pengeluaran Permanen -->
          <section class="bg-light-blue border border-primary/20 rounded-md p-gutter-md flex flex-col gap-gutter-sm">
            <div class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg text-primary shrink-0" aria-hidden="true">info</span>
              <div class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Klasifikasi Pengeluaran Barang</span>
                <span data-design-text-token="body-md" class="font-body text-body-md text-on-light-blue">
                  <strong>Peminjaman Sementara</strong> tidak mengurangi total aset permanen dan harus merujuk ke Nomor Permohonan. <strong>Pengeluaran Permanen/Operasional</strong> digunakan untuk penyerahan unit habis pakai atau penarikan aset.
                </span>
              </div>
            </div>
            <div class="flex flex-wrap gap-gutter-md pt-gutter-xs">
              <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                <input type="radio" name="tx-mode" value="permanen" checked onchange="togglePermohonanField()" class="text-primary focus:ring-primary">
                <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Pengeluaran Operasional / Penyerahan Unit</span>
              </label>
              <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                <input type="radio" name="tx-mode" value="sementara" onchange="togglePermohonanField()" class="text-primary focus:ring-primary">
                <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Peminjaman Sementara (Terhubung Permohonan)</span>
              </label>
            </div>
          </section>

          <!-- Error Validasi Stok -->
          <div id="bks-error" hidden role="alert" class="bg-danger-container text-on-danger-container rounded-md p-gutter-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">error</span>
            <span id="bks-error-msg" data-design-text-token="body-md" class="font-body text-body-md"></span>
          </div>

          <!-- A. Informasi Transaksi -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">A. Informasi Transaksi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="bks-no" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor Transaksi</label>
                <input type="text" id="bks-no" value="BKS-2026-0001" readonly class="w-full rounded border border-outline bg-surface-container px-gutter-md py-gutter-xs font-mono text-mono-sm text-navy">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bks-tgl" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Transaksi</label>
                <input type="date" id="bks-tgl" value="2026-12-28" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface tabular-nums">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bks-tujuan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tujuan Pengeluaran</label>
                <select id="bks-tujuan" onchange="updateBksSummary()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                  <option value="Penggunaan kegiatan kampus">Penggunaan kegiatan kampus</option>
                  <option value="Pemindahan lokasi">Pemindahan lokasi</option>
                  <option value="Penyerahan kepada unit">Penyerahan kepada unit</option>
                  <option value="Penggunaan operasional">Penggunaan operasional</option>
                  <option value="Tujuan lainnya">Tujuan lainnya</option>
                </select>
              </div>
              <div id="permohonan-wrap" hidden class="flex flex-col gap-gutter-xs">
                <label for="bks-permohonan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor Permohonan</label>
                <input type="text" id="bks-permohonan" value="SPR-2026-00125" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs font-mono text-mono-sm text-primary">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bks-penerima" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nama Penerima</label>
                <input type="text" id="bks-penerima" value="Andi Pratama" oninput="updateBksSummary()" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bks-unit" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Unit / Organisasi</label>
                <input type="text" id="bks-unit" value="Program Studi Teknik Informatika" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bks-petugas" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Petugas Menyerahkan</label>
                <input type="text" id="bks-petugas" value="Drs. Hendra Wijaya" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bks-lokasi" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Lokasi Asal</label>
                <select id="bks-lokasi" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                  <option>Gudang Utama Sarpras</option>
                  <option>Gudang Auditorium</option>
                  <option>Lab Komputer Terpadu</option>
                </select>
              </div>
            </div>
          </section>

          <!-- B. Detail Barang & C. Ringkasan -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <section class="lg:col-span-7 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">B. Detail Barang Keluar</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <label for="bks-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Barang</label>
                  <select id="bks-barang" onchange="syncAvailable()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                    <option value="8">INV-001 — Proyektor Epson EB-X500</option>
                    <option value="6">INV-002 — Mikrofon Wireless Shure</option>
                    <option value="90">INV-003 — Kursi Lipat Stainless</option>
                  </select>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label for="bks-tersedia" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jumlah Tersedia</label>
                  <input type="number" id="bks-tersedia" value="8" readonly class="w-full rounded border border-outline bg-surface-container px-gutter-md py-gutter-xs text-body-md text-success tabular-nums">
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label for="bks-keluar" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jumlah Keluar</label>
                  <input type="number" id="bks-keluar" min="1" value="2" oninput="updateBksSummary()" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface tabular-nums">
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label for="bks-kondisi" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kondisi Sebelum Keluar</label>
                  <select id="bks-kondisi" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                    <option>Baik</option>
                    <option>Layak Pakai</option>
                  </select>
                </div>
                <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                  <label for="bks-ket" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Keterangan</label>
                  <input type="text" id="bks-ket" value="Persiapan Seminar Teknologi Informasi di Auditorium" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
                </div>
              </div>
            </section>

            <section class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">C. Ringkasan</h2>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Total Jenis Barang</span><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">1 jenis</span></div>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Total Unit Keluar</span><span id="bks-sum-unit" data-design-text-token="label-lg" class="font-label text-label-lg text-primary tabular-nums">2 unit</span></div>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Penerima</span><span id="bks-sum-penerima" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Andi Pratama</span></div>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Tujuan</span><span id="bks-sum-tujuan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Penggunaan kegiatan kampus</span></div>
              </div>
              <div class="flex flex-wrap items-center justify-end gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <a href="/riwayat-transaksi-inventaris" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Batal</span></a>
                <button type="button" onclick="showToast(&#39;Draft transaksi BKS-2026-0001 disimpan (simulasi).&#39;)" class="px-gutter-md py-gutter-xs rounded border border-primary text-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Simpan Draft</span></button>
                <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Simpan Transaksi</span></button>
              </div>
            </section>
          </div>

          <section id="bks-success-banner" hidden class="bg-success-container border border-success/30 text-on-success-container rounded-md p-gutter-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Transaksi BKS-2026-0001 berhasil dicatat (simulasi).</span>
            </div>
            <a href="/detail-transaksi-inventaris" class="px-gutter-md py-gutter-xs rounded bg-success text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail Transaksi</span></a>
          </section>

        </form>
      </main>
    </div>
  </div>

  <!-- Mobile Admin Drawer -->
  <dialog id="admin-mobile-drawer" class="m-0 p-0 h-full max-h-full w-72 bg-navy text-on-navy backdrop:bg-navy/50">
    <div class="min-h-[1024px] flex flex-col p-gutter-md gap-gutter-lg" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex items-center justify-between"><span data-design-text-token="title-md" class="font-title text-title-md text-on-navy">SaprasROW Admin</span><button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs text-light-blue"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span></button></div>
      <nav aria-label="Navigasi mobile Admin Sarpras" class="flex flex-col gap-gutter-xs">
        <a href="/inventaris-barang" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy"><span class="material-symbols-outlined text-title-md" aria-hidden="true">warehouse</span><span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span></a>
        <a href="/transaksi-barang-keluar" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">output</span><span data-design-text-token="label-md" class="font-label text-label-md">Barang Keluar</span></a>
        <a href="/riwayat-transaksi-inventaris" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy"><span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Transaksi</span></a>
      </nav>
    </div>
  </dialog>

  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    function togglePermohonanField() {
      var mode = document.querySelector('input[name="tx-mode"]:checked').value;
      document.getElementById('permohonan-wrap').hidden = mode !== 'sementara';
    }
    function syncAvailable() {
      document.getElementById('bks-tersedia').value = document.getElementById('bks-barang').value;
    }
    function updateBksSummary() {
      document.getElementById('bks-sum-unit').textContent = (Number(document.getElementById('bks-keluar').value) || 0) + ' unit';
      document.getElementById('bks-sum-penerima').textContent = document.getElementById('bks-penerima').value || '—';
      document.getElementById('bks-sum-tujuan').textContent = document.getElementById('bks-tujuan').value;
    }
    function saveOutgoingTx(e) {
      e.preventDefault();
      var tersedia = Number(document.getElementById('bks-tersedia').value);
      var keluar = Number(document.getElementById('bks-keluar').value);
      var err = document.getElementById('bks-error');
      if (keluar <= 0 || keluar > tersedia) {
        document.getElementById('bks-error-msg').textContent = 'Jumlah keluar (' + keluar + ') tidak valid atau melebihi jumlah tersedia (' + tersedia + ').';
        err.hidden = false;
        return;
      }
      err.hidden = true;
      document.getElementById('bks-success-banner').hidden = false;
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
