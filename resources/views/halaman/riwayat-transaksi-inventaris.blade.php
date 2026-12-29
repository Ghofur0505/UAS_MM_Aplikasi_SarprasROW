@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Transaksi Inventaris — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Riwayat Transaksi</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Riwayat Transaksi Inventaris</span>
          </div>
        </div>
        <button type="button" onclick="showToast(&#39;Riwayat transaksi berhasil diekspor ke CSV (simulasi).&#39;)" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Ekspor Data</span>
        </button>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Log Transaksi Barang Sarpras</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Seluruh catatan barang masuk, barang keluar, mutasi lokasi, penyesuaian stok, peminjaman, dan pengembalian tersimpan sebagai jejak audit.
            </p>
          </div>

          <!-- Filter & Pencarian -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm grid grid-cols-1 md:grid-cols-4 gap-gutter-sm items-end">
            <div class="flex flex-col gap-gutter-xs">
              <label for="tx-search" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor Transaksi / Barang</label>
              <input type="search" id="tx-search" oninput="renderTx()" placeholder="Contoh: BMS-2026-0001" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="tx-jenis" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jenis Transaksi</label>
              <select id="tx-jenis" onchange="renderTx()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <option value="Semua">Semua Transaksi</option>
                <option value="Barang Masuk">Barang Masuk</option>
                <option value="Barang Keluar">Barang Keluar</option>
                <option value="Pemindahan Lokasi">Pemindahan Lokasi</option>
                <option value="Penyesuaian Stok">Penyesuaian Stok</option>
                <option value="Peminjaman">Peminjaman</option>
                <option value="Pengembalian">Pengembalian</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="tx-petugas" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Petugas</label>
              <select id="tx-petugas" onchange="renderTx()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                <option value="Semua">Semua Petugas</option>
                <option value="Drs. Hendra Wijaya">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</option>
                <option value="Sutrisno, S.Kom.">Sutrisno, S.Kom.</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="tx-tgl" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal</label>
              <input type="date" id="tx-tgl" onchange="renderTx()" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface tabular-nums">
            </div>
          </section>

          <!-- Tabel Desktop -->
          <section class="hidden lg:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                  <tr>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">No. Transaksi</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Tanggal</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Jenis</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Barang</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Jumlah</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Petugas</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Keterangan</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Aksi</span></th>
                  </tr>
                </thead>
                <tbody id="tx-tbody" class="divide-y divide-outline-variant"></tbody>
              </table>
            </div>
          </section>

          <!-- Kartu Mobile -->
          <section id="tx-cards" class="lg:hidden grid grid-cols-1 md:grid-cols-2 gap-gutter-sm"></section>

        </div>
      </main>
    </div>
  </div>

  <!-- Mobile Admin Drawer -->
  <dialog id="admin-mobile-drawer" class="m-0 p-0 h-full max-h-full w-72 bg-navy text-on-navy backdrop:bg-navy/50">
    <div class="min-h-[1024px] flex flex-col p-gutter-md gap-gutter-lg" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex items-center justify-between"><span data-design-text-token="title-md" class="font-title text-title-md text-on-navy">SaprasROW Admin</span><button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs text-light-blue"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span></button></div>
      <nav aria-label="Navigasi mobile Admin Sarpras" class="flex flex-col gap-gutter-xs">
        <a href="/inventaris-barang" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy"><span class="material-symbols-outlined text-title-md" aria-hidden="true">warehouse</span><span data-design-text-token="label-md" class="font-label text-label-md">Inventaris Barang</span></a>
        <a href="/riwayat-transaksi-inventaris" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Transaksi</span></a>
      </nav>
    </div>
  </dialog>

  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    var txList = [
      { no: 'BMS-2026-0001', tgl: '28 Des 2026', iso: '2026-12-28', jenis: 'Barang Masuk', kode: 'INV-001', barang: 'Proyektor Epson EB-X500', jumlah: '+3 unit', petugas: 'Drs. Hendra Wijaya', ket: 'Pengadaan semester ganjil (CV Mitra Teknologi)' },
      { no: 'BKS-2026-0001', tgl: '28 Des 2026', iso: '2026-12-28', jenis: 'Barang Keluar', kode: 'INV-002', barang: 'Mikrofon Wireless Shure', jumlah: '-2 unit', petugas: 'Drs. Hendra Wijaya', ket: 'Kegiatan Seminar TI (SPR-2026-00125)' },
      { no: 'MTS-2026-0001', tgl: '27 Des 2026', iso: '2026-12-27', jenis: 'Pemindahan Lokasi', kode: 'INV-001', barang: 'Proyektor Epson EB-X500', jumlah: '2 unit', petugas: 'Sutrisno, S.Kom.', ket: 'Gudang Utama Sarpras → Gudang Auditorium' },
      { no: 'PJM-2026-0125', tgl: '26 Des 2026', iso: '2026-12-26', jenis: 'Peminjaman', kode: 'INV-003', barang: 'Kursi Lipat Stainless', jumlah: '50 unit', petugas: 'Drs. Hendra Wijaya', ket: 'Peminjaman sementara SPR-2026-00125' },
      { no: 'KMB-2026-0112', tgl: '25 Des 2026', iso: '2026-12-25', jenis: 'Pengembalian', kode: 'INV-007', barang: 'Kamera Digital DSLR Canon', jumlah: '+1 unit', petugas: 'Sutrisno, S.Kom.', ket: 'Dikembalikan UKM Penalaran kondisi baik' },
      { no: 'ADJ-2026-0004', tgl: '22 Des 2026', iso: '2026-12-22', jenis: 'Penyesuaian Stok', kode: 'INV-006', barang: 'Kabel Roll 25 Meter', jumlah: '-2 unit', petugas: 'Drs. Hendra Wijaya', ket: 'Audit stok fisik unit rusak ringan' }
    ];

    function txBadge(jenis) {
      if (jenis === 'Barang Masuk' || jenis === 'Pengembalian') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + jenis + '</span></span>';
      if (jenis === 'Barang Keluar' || jenis === 'Penyesuaian Stok') return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + jenis + '</span></span>';
      return '<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + jenis + '</span></span>';
    }

    function renderTx() {
      var q = (document.getElementById('tx-search').value || '').toLowerCase().trim();
      var j = document.getElementById('tx-jenis').value;
      var p = document.getElementById('tx-petugas').value;
      var t = document.getElementById('tx-tgl').value;

      var list = txList.filter(function (x) {
        return (!q || x.no.toLowerCase().indexOf(q) !== -1 || x.barang.toLowerCase().indexOf(q) !== -1 || x.kode.toLowerCase().indexOf(q) !== -1) &&
          (j === 'Semua' || x.jenis === j) &&
          (p === 'Semua' || x.petugas === p) &&
          (!t || x.iso === t);
      });

      document.getElementById('tx-tbody').innerHTML = list.map(function (x) {
        return '<tr class="hover:bg-surface-container/50">' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + x.no + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + x.tgl + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + txBadge(x.jenis) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm"><div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + x.barang + '</span><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">' + x.kode + '</span></div></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + x.jumlah + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + x.petugas + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + x.ket + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><a href="/detail-transaksi-inventaris" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Detail</span></a></td>' +
        '</tr>';
      }).join('');

      document.getElementById('tx-cards').innerHTML = list.map(function (x) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + x.no + '</span>' + txBadge(x.jenis) + '</div>' +
          '<h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">' + x.barang + ' (' + x.jumlah + ')</h3>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + x.tgl + ' · ' + x.petugas + '</span>' +
          '<div class="flex items-center justify-between pt-gutter-xs border-t border-outline-variant">' +
            '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + x.ket + '</span>' +
            '<a href="/detail-transaksi-inventaris" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue shrink-0"><span data-design-text-token="label-sm" class="font-label text-label-sm">Detail</span></a>' +
          '</div>' +
        '</article>';
      }).join('');
    }

    var toastTimer = null;
    function showToast(msg) {
      var toast = document.getElementById('toast');
      document.getElementById('toast-msg').textContent = msg;
      toast.hidden = false;
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { toast.hidden = true; }, 3500);
    }

    renderTx();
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
