@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Transaksi Inventaris — SaprasROW UNIROW Tuban</title>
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

      <!-- Contextual Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="/riwayat-transaksi-inventaris" aria-label="Kembali ke Riwayat Transaksi" class="p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
          </a>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Riwayat Transaksi / Detail Transaksi</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">BMS-2026-0001</span>
          </div>
        </div>
        <button type="button" onclick="showToast(&#39;Bukti transaksi BMS-2026-0001 dikirim ke antrean cetak (simulasi).&#39;)" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">print</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Cetak Bukti Transaksi</span>
        </button>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-5xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Header Transaksi -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-sm">
              <div class="flex items-center gap-gutter-xs">
                <span data-design-text-token="mono-sm" class="font-mono text-mono-sm px-gutter-sm py-0.5 rounded bg-surface-container text-navy">BMS-2026-0001</span>
                <span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Barang Masuk · Selesai</span></span>
              </div>
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">28 Des 2026 · 09:40 WIB</span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Petugas Penerima</dt>
                <dd data-design-text-token="label-lg" class="font-label text-label-lg text-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</dd>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Supplier / Pengirim</dt>
                <dd data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">CV Mitra Teknologi Tuban</dd>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Lokasi Tujuan</dt>
                <dd data-design-text-token="label-lg" class="font-label text-label-lg text-primary">Gudang Utama Sarpras</dd>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dokumen Pendukung</dt>
                <dd data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface">SJ/PT-MITRA/2026/118</dd>
              </div>
            </dl>

            <div class="bg-background border border-outline-variant rounded p-gutter-sm">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Catatan:</span>
              <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Seluruh unit telah diperiksa fisik, segel garansi lengkap, dan siap masuk ke stok tersedia.</span>
            </div>
          </section>

          <!-- Daftar Barang -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Daftar Barang dalam Transaksi</h2>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                  <tr>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kode</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Nama Barang</span></th>
                    <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kondisi</span></th>
                    <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Jumlah</span></th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                  <tr>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">INV-001</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Proyektor Epson EB-X500</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Baik</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-lg" class="font-label text-label-lg text-success tabular-nums">+3 unit</span></td>
                  </tr>
                  <tr>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">INV-002</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Mikrofon Wireless Shure</span></td>
                    <td class="px-gutter-sm py-gutter-sm"><span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Baik</span></span></td>
                    <td class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-lg" class="font-label text-label-lg text-success tabular-nums">+4 unit</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Riwayat Transaksi -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Jejak Audit Transaksi</h2>
            <div class="flex items-center justify-between py-gutter-xs border-b border-outline-variant">
              <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Transaksi diselesaikan &amp; stok inventaris diperbarui</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026 · 09:40</span>
            </div>
            <div class="flex items-center justify-between py-gutter-xs">
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Draft penerimaan dibuat oleh @endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026 · 09:15</span>
            </div>
          </section>

        </div>
      </main>
    </div>
  </div>

  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">print</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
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
