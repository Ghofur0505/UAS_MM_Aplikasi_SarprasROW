@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Barang Masuk — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Transaksi / Barang Masuk</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Transaksi Barang Masuk</span>
          </div>
        </div>
        <a href="/riwayat-transaksi-inventaris" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
          <span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Transaksi</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <form onsubmit="saveIncomingTx(event, &#39;Selesai&#39;)" class="max-w-5xl mx-auto flex flex-col gap-gutter-lg">

          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Pencatatan Barang Masuk</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Catat penerimaan barang baru atau pengadaan kampus UNIROW. Barang dengan kondisi rusak tidak dihitung otomatis sebagai stok tersedia.
            </p>
          </div>

          <!-- A. Informasi Transaksi -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">A. Informasi Transaksi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="bms-no" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor Transaksi</label>
                <input type="text" id="bms-no" value="BMS-2026-0001" readonly class="w-full rounded border border-outline bg-surface-container px-gutter-md py-gutter-xs font-mono text-mono-sm text-navy">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bms-tgl" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Transaksi</label>
                <input type="date" id="bms-tgl" value="2026-12-28" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface tabular-nums">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bms-jenis" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jenis Transaksi</label>
                <select id="bms-jenis" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                  <option value="Pengadaan Kampus">Pengadaan Kampus</option>
                  <option value="Hibah / Bantuan">Hibah / Bantuan</option>
                  <option value="Penggantian Garansi">Penggantian Garansi</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bms-doc" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">No. Dokumen Penerimaan</label>
                <input type="text" id="bms-doc" value="SJ/PT-MITRA/2026/118" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs font-mono text-mono-sm text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bms-supplier" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Supplier / Sumber</label>
                <input type="text" id="bms-supplier" value="CV Mitra Teknologi Tuban" onchange="updateSummary()" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="bms-petugas" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Petugas Penerima</label>
                <input type="text" id="bms-petugas" value="Drs. Hendra Wijaya" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
              </div>
              <div class="md:col-span-2 flex flex-col gap-gutter-xs">
                <label for="bms-lokasi" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Lokasi Penyimpanan</label>
                <select id="bms-lokasi" onchange="updateSummary()" class="w-full rounded border border-outline bg-background px-gutter-sm py-gutter-xs text-body-md text-on-surface">
                  <option value="Gudang Utama Sarpras">Gudang Utama Sarpras (LOK-REK-01)</option>
                  <option value="Gudang Auditorium">Gudang Auditorium (LOK-AUD-01)</option>
                  <option value="Lab Komputer Terpadu">Lab Komputer Terpadu (LOK-LAB-01)</option>
                </select>
              </div>
              <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                <label for="bms-catatan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Catatan Penerimaan</label>
                <textarea id="bms-catatan" rows="2" placeholder="Catatan pemeriksaan fisik barang saat diterima..." class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface"></textarea>
              </div>
            </div>
          </section>

          <!-- B. Detail Barang Masuk -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-sm">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">B. Detail Barang Masuk</h2>
              <button type="button" onclick="addIncomingRow()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-light-blue text-on-light-blue hover:bg-primary hover:text-on-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span data-design-text-token="label-md" class="font-label text-label-md">Tambah Baris Barang</span>
              </button>
            </div>

            <div id="incoming-rows" class="flex flex-col gap-gutter-sm"></div>
          </section>

          <!-- C. Lampiran & D. Ringkasan -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <section class="lg:col-span-7 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">C. Lampiran Dokumen</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                <label class="border border-dashed border-outline rounded p-gutter-sm bg-background flex flex-col gap-gutter-xs cursor-pointer">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Foto Barang Diterima</span>
                  <input type="file" accept="image/*" class="text-label-sm text-on-surface-variant">
                </label>
                <label class="border border-dashed border-outline rounded p-gutter-sm bg-background flex flex-col gap-gutter-xs cursor-pointer">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Bukti Pembelian / Faktur</span>
                  <input type="file" class="text-label-sm text-on-surface-variant">
                </label>
                <label class="border border-dashed border-outline rounded p-gutter-sm bg-background flex flex-col gap-gutter-xs cursor-pointer">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Surat Jalan</span>
                  <input type="file" class="text-label-sm text-on-surface-variant">
                </label>
                <label class="border border-dashed border-outline rounded p-gutter-sm bg-background flex flex-col gap-gutter-xs cursor-pointer">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Dokumen Pendukung Lainnya</span>
                  <input type="file" class="text-label-sm text-on-surface-variant">
                </label>
              </div>
            </section>

            <section class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">D. Ringkasan Transaksi</h2>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Total Jenis Barang</span><span id="sum-jenis" data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">2 jenis</span></div>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Total Unit Masuk</span><span id="sum-unit" data-design-text-token="label-lg" class="font-label text-label-lg text-success tabular-nums">7 unit</span></div>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Supplier</span><span id="sum-sup" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">CV Mitra Teknologi Tuban</span></div>
                <div class="flex items-center justify-between"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Lokasi Simpan</span><span id="sum-lok" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Gudang Utama Sarpras</span></div>
              </div>
              <div class="flex flex-wrap items-center justify-end gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <a href="/riwayat-transaksi-inventaris" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Batal</span></a>
                <button type="button" onclick="saveIncomingTx(event, &#39;Draft&#39;)" class="px-gutter-md py-gutter-xs rounded border border-primary text-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Simpan Draft</span></button>
                <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Simpan Transaksi</span></button>
              </div>
            </section>
          </div>

          <!-- Banner Konfirmasi Simulasi -->
          <section id="tx-success-banner" hidden class="bg-success-container border border-success/30 text-on-success-container rounded-md p-gutter-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
              <div class="flex flex-col">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Transaksi BMS-2026-0001 Berhasil Disimpan (Simulasi)</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm">Stok inventaris dan riwayat barang telah diperbarui sesuai kondisi unit diterima.</span>
              </div>
            </div>
            <a href="/detail-transaksi-inventaris" class="px-gutter-md py-gutter-xs rounded bg-success text-on-primary shrink-0"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail Transaksi</span></a>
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
        <a href="/transaksi-barang-masuk" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span class="material-symbols-outlined text-title-md" aria-hidden="true">input</span><span data-design-text-token="label-md" class="font-label text-label-md">Barang Masuk</span></a>
        <a href="/transaksi-barang-keluar" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy"><span class="material-symbols-outlined text-title-md" aria-hidden="true">output</span><span data-design-text-token="label-md" class="font-label text-label-md">Barang Keluar</span></a>
        <a href="/riwayat-transaksi-inventaris" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy"><span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Transaksi</span></a>
      </nav>
    </div>
  </dialog>

  <script>
    var incomingRows = [
      { kode: 'INV-001', nama: 'Proyektor Epson EB-X500', kategori: 'Peralatan Multimedia', jumlah: 3, satuan: 'Unit', kondisi: 'Baik', harga: '6500000', ket: 'Pengadaan semester ganjil' },
      { kode: 'INV-002', nama: 'Mikrofon Wireless Shure', kategori: 'Peralatan Audio', jumlah: 4, satuan: 'Unit', kondisi: 'Baik', harga: '2100000', ket: 'Kelengkapan auditorium' }
    ];

    function renderRows() {
      document.getElementById('incoming-rows').innerHTML = incomingRows.map(function (r, idx) {
        return '<div class="border border-outline-variant rounded-md p-gutter-md bg-background grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end">' +
          '<div class="md:col-span-2 flex flex-col gap-gutter-xs"><label data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kode Barang</label><input type="text" value="' + r.kode + '" onchange="incomingRows[' + idx + '].kode=this.value" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs font-mono text-mono-sm" /></div>' +
          '<div class="md:col-span-3 flex flex-col gap-gutter-xs"><label data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Nama Barang</label><input type="text" value="' + r.nama + '" onchange="incomingRows[' + idx + '].nama=this.value" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md" /></div>' +
          '<div class="md:col-span-2 flex flex-col gap-gutter-xs"><label data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Jumlah</label><input type="number" min="1" value="' + r.jumlah + '" onchange="incomingRows[' + idx + '].jumlah=Number(this.value)||0; updateSummary();" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md tabular-nums" /></div>' +
          '<div class="md:col-span-2 flex flex-col gap-gutter-xs"><label data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kondisi</label><select onchange="incomingRows[' + idx + '].kondisi=this.value" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md"><option ' + (r.kondisi === 'Baik' ? 'selected' : '') + '>Baik</option><option ' + (r.kondisi === 'Rusak Ringan' ? 'selected' : '') + '>Rusak Ringan</option><option ' + (r.kondisi === 'Rusak Berat' ? 'selected' : '') + '>Rusak Berat</option></select></div>' +
          '<div class="md:col-span-2 flex flex-col gap-gutter-xs"><label data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Harga (Opsional)</label><input type="text" value="' + r.harga + '" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md tabular-nums" /></div>' +
          '<div class="md:col-span-1 flex justify-end"><button type="button" onclick="removeRow(' + idx + ')" aria-label="Hapus baris" class="p-gutter-xs rounded text-danger hover:bg-danger-container"><span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span></button></div>' +
        '</div>';
      }).join('');
      updateSummary();
    }

    function addIncomingRow() {
      incomingRows.push({ kode: 'INV-008', nama: 'Tripod Kamera Profesional', kategori: 'Peralatan Multimedia', jumlah: 2, satuan: 'Unit', kondisi: 'Baik', harga: '850000', ket: '' });
      renderRows();
    }

    function removeRow(idx) {
      if (incomingRows.length <= 1) return;
      incomingRows.splice(idx, 1);
      renderRows();
    }

    function updateSummary() {
      var totalUnit = incomingRows.reduce(function (s, r) { return s + (Number(r.jumlah) || 0); }, 0);
      document.getElementById('sum-jenis').textContent = incomingRows.length + ' jenis';
      document.getElementById('sum-unit').textContent = totalUnit + ' unit';
      document.getElementById('sum-sup').textContent = document.getElementById('bms-supplier').value || '—';
      document.getElementById('sum-lok').textContent = document.getElementById('bms-lokasi').value;
    }

    function saveIncomingTx(e, mode) {
      if (e) e.preventDefault();
      document.getElementById('tx-success-banner').hidden = false;
      document.getElementById('tx-success-banner').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    renderRows();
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
