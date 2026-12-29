@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Keterlambatan &amp; Denda — SaprasROW UNIROW Tuban</title>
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
          <a href="/dashboard-pengembalian" aria-current="page" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Pengembalian &amp; Denda</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Manajemen Keterlambatan &amp; Denda</span>
          </div>
        </div>
        <button type="button" onclick="document.getElementById(&#39;config-modal&#39;).showModal()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">tune</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Atur Tarif Simulasi</span>
        </button>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Header & Disclaimer Simulasi -->
          <section class="flex flex-col gap-gutter-sm">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Manajemen Keterlambatan &amp; Estimasi Denda</h1>
            <div class="bg-light-blue border border-primary/30 rounded-md p-gutter-md flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg text-primary shrink-0" aria-hidden="true">info</span>
              <div class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Catatan Tarif Simulasi (Bukan Kebijakan Resmi UNIROW)</span>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">
                  Tarif default <span id="active-rate-label" class="font-mono text-navy tabular-nums">Rp5.000</span> per hari hanya digunakan sebagai data simulasi perhitungan (<span class="font-mono">Jumlah hari keterlambatan × Tarif per hari</span>) dan dapat diubah melalui tombol Atur Tarif Simulasi.
                </p>
              </div>
            </div>
          </section>

          <!-- Tabel Keterlambatan Desktop & Tablet -->
          <section class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">No. Permohonan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Peminjam</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Barang</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Batas Waktu</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kembali Aktual</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Terlambat</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Estimasi Denda</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="late-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Mobile -->
          <section id="late-cards" class="md:hidden flex flex-col gap-gutter-sm"></section>

          <!-- Detail Perhitungan & Catatan Admin -->
          <section id="calc-detail" class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-sm">
              <div class="flex flex-col">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Detail Perhitungan Denda</h2>
                <span id="detail-subtitle" data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">SPR-2026-00112 · Bagus Santoso</span>
              </div>
              <div class="flex flex-wrap items-center gap-gutter-xs">
                <button type="button" onclick="markPaidSelected()" class="px-gutter-md py-gutter-xs rounded bg-success text-on-primary hover:bg-navy">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Tandai Pembayaran</span>
                </button>
                <button type="button" onclick="showToast(&#39;Bukti perhitungan denda dicetak secara simulasi.&#39;)" class="px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-surface-container">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Cetak Bukti</span>
                </button>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
              <div class="bg-surface-container rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Rumus Simulasi</span>
                <span id="detail-formula" data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy tabular-nums">3 hari × Rp5.000 = Rp15.000</span>
              </div>
              <div class="bg-surface-container rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Status Pembayaran</span>
                <span id="detail-status" data-design-text-token="label-lg" class="font-label text-label-lg text-danger">Belum Dibayar</span>
              </div>
              <div class="bg-surface-container rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Catatan Admin</span>
                <span id="detail-note" data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Peminjam sudah dihubungi via WhatsApp, konfirmasi pelunasan besok.</span>
              </div>
            </div>
          </section>

        </div>
      </main>
    </div>
  </div>

  <!-- Modal Konfigurasi Tarif -->
  <dialog id="config-modal" class="rounded-md border border-outline-variant p-gutter-lg max-w-md w-full shadow-lg backdrop:bg-navy/40">
    <div class="flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Konfigurasi Tarif Denda (Simulasi)</h2>
        <button type="button" onclick="document.getElementById(&#39;config-modal&#39;).close()" aria-label="Tutup modal" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="rate-input" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tarif Denda per Hari (Rp)</label>
        <input id="rate-input" type="number" min="0" step="1000" value="5000" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-navy tabular-nums">
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Hanya untuk simulasi perhitungan prototipe.</span>
      </div>
      <div class="flex justify-end gap-gutter-sm">
        <button type="button" onclick="document.getElementById(&#39;config-modal&#39;).close()" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface">
          <span data-design-text-token="label-md" class="font-label text-label-md">Batal</span>
        </button>
        <button type="button" onclick="saveRate()" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
          <span data-design-text-token="label-md" class="font-label text-label-md">Terapkan Tarif</span>
        </button>
      </div>
    </div>
  </dialog>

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
        <a href="/dashboard-pengembalian" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pengembalian</span></a>
        <a href="/manajemen-pengembalian" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Pengembalian</span></a>
        <a href="/pemeriksaan-kondisi-barang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Pemeriksaan Barang</span></a>
        <a href="/manajemen-keterlambatan-denda" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Manajemen Keterlambatan</span></a>
        <a href="/barang-rusak-hilang" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Barang Rusak &amp; Hilang</span></a>
        <a href="/riwayat-pengembalian" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Riwayat Pengembalian</span></a>
      </nav>
    </div>
  </dialog>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-4 right-4 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-md flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md">Pesan notifikasi</span>
  </div>

  <script>
    var ratePerDay = 5000;
    var selectedIdx = 0;
    var lateRows = [
      { req: 'SPR-2026-00112', peminjam: 'Bagus Santoso', barang: 'Sound System Portable (2)', batas: '24 Jun 2026', aktual: '27 Jun 2026', hari: 3, status: 'Belum Dibayar', catatan: 'Peminjam sudah dihubungi via WhatsApp, konfirmasi pelunasan besok.' },
      { req: 'SPR-2026-00108', peminjam: 'Nadia Kusuma', barang: 'Kamera DSLR Canon + Tripod', batas: '25 Jun 2026', aktual: '27 Jun 2026', hari: 2, status: 'Menunggu Konfirmasi', catatan: 'Bukti transfer simulasi diunggah, menunggu verifikasi bendahara sarpras.' },
      { req: 'SPR-2026-00099', peminjam: 'UKM Teater Kusuma', barang: 'Tenda Lipat 3x3m (2)', batas: '20 Jun 2026', aktual: '21 Jun 2026', hari: 1, status: 'Lunas', catatan: 'Pembayaran dicatat lunas oleh petugas.' }
    ];

    function formatRp(n) {
      return 'Rp' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function payBadge(s) {
      var cls = 'bg-danger-container text-on-danger-container';
      if (s === 'Menunggu Konfirmasi') cls = 'bg-warning-container text-on-warning-container';
      else if (s === 'Lunas') cls = 'bg-success-container text-on-success-container';
      return '<span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full ' + cls + '"><span data-design-text-token="label-sm" class="font-label text-label-sm">' + s + '</span></span>';
    }

    function selectRow(idx) {
      selectedIdx = idx;
      var r = lateRows[idx];
      var total = r.hari * ratePerDay;
      document.getElementById('detail-subtitle').textContent = r.req + ' · ' + r.peminjam;
      document.getElementById('detail-formula').textContent = r.hari + ' hari × ' + formatRp(ratePerDay) + ' = ' + formatRp(total);
      document.getElementById('detail-status').textContent = r.status;
      document.getElementById('detail-note').textContent = r.catatan;
    }

    function markPaidSelected() {
      lateRows[selectedIdx].status = 'Lunas';
      lateRows[selectedIdx].catatan = 'Ditandai lunas oleh Admin Sarpras (simulasi).';
      renderLate();
      selectRow(selectedIdx);
      showToast('Status pembayaran ' + lateRows[selectedIdx].req + ' diperbarui menjadi Lunas (simulasi).');
    }

    function saveRate() {
      var val = parseInt(document.getElementById('rate-input').value, 10);
      if (isNaN(val) || val < 0) val = 0;
      ratePerDay = val;
      document.getElementById('active-rate-label').textContent = formatRp(ratePerDay);
      document.getElementById('config-modal').close();
      renderLate();
      selectRow(selectedIdx);
      showToast('Tarif simulasi diperbarui menjadi ' + formatRp(ratePerDay) + '/hari.');
    }

    function renderLate() {
      document.getElementById('late-tbody').innerHTML = lateRows.map(function (r, idx) {
        var total = r.hari * ratePerDay;
        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + r.req + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + r.peminjam + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">' + r.barang + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + r.batas + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface tabular-nums">' + r.aktual + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-danger tabular-nums">' + r.hari + ' hari</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">' + formatRp(total) + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + payBadge(r.status) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right">' +
            '<button type="button" onclick="selectRow(' + idx + ')" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue hover:bg-primary hover:text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Detail Denda</span></button>' +
          '</td>' +
        '</tr>';
      }).join('');

      document.getElementById('late-cards').innerHTML = lateRows.map(function (r, idx) {
        var total = r.hari * ratePerDay;
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between">' +
            '<span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + r.req + '</span>' +
            payBadge(r.status) +
          '</div>' +
          '<span data-design-text-token="title-md" class="font-title text-title-md text-navy">' + r.peminjam + '</span>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + r.barang + '</span>' +
          '<div class="flex items-center justify-between pt-gutter-xs">' +
            '<span data-design-text-token="label-md" class="font-label text-label-md text-danger tabular-nums">Terlambat ' + r.hari + ' hari</span>' +
            '<span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">' + formatRp(total) + '</span>' +
          '</div>' +
          '<button type="button" onclick="selectRow(' + idx + ')" class="mt-gutter-xs w-full px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail Perhitungan</span></button>' +
        '</article>';
      }).join('');
    }

    function toggleAdminSidebar() {
      var aside = document.getElementById('admin-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      var collapsed = aside.classList.contains('md:w-20');
      if (collapsed) {
        aside.classList.remove('md:w-20');
        aside.classList.add('md:w-64');
        labels.forEach(function (el) { el.classList.remove('hidden'); });
      } else {
        aside.classList.remove('md:w-64');
        aside.classList.add('md:w-20');
        labels.forEach(function (el) { el.classList.add('hidden'); });
      }
    }

    var toastTimer = null;
    function showToast(msg) {
      var toast = document.getElementById('toast');
      document.getElementById('toast-msg').textContent = msg;
      toast.hidden = false;
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { toast.hidden = true; }, 3500);
    }

    renderLate();
    selectRow(0);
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
