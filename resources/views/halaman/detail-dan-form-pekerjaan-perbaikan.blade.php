@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail &amp; Form Pekerjaan Perbaikan — SaprasROW UNIROW Tuban</title>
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

  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Topbar Kontekstual -->
    <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
      <div class="flex items-center gap-gutter-sm min-w-0">
        <a href="/manajemen-perbaikan" aria-label="Kembali ke Manajemen Perbaikan" class="p-gutter-xs rounded text-navy hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
        </a>
        <div class="flex flex-col">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pekerjaan Perbaikan Aset</span>
          <span data-design-text-token="title-md" class="font-title text-title-md text-navy tabular-nums">PRB-2026-0001 · Proyektor Epson</span>
        </div>
      </div>
      <a href="/konfirmasi-penyelesaian-perbaikan" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-success text-on-primary shadow-sm hover:bg-navy">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
        <span data-design-text-token="label-md" class="font-label text-label-md">Selesaikan Perbaikan</span>
      </a>
    </header>

    <!-- Main Content -->
    <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
      <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

        <section class="flex flex-col gap-gutter-xs">
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Detail &amp; Form Pekerjaan Perbaikan</h1>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
            Kelola detail pekerjaan perbaikan PRB-2026-0001 untuk laporan KRS-2026-0001, termasuk penugasan teknisi, target selesai, biaya, dan suku cadang.
          </p>
        </section>

        <!-- Dua Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">

          <!-- Kolom Kiri (2/3): Form Pekerjaan -->
          <section class="lg:col-span-2 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">Form Pekerjaan Perbaikan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-lap" data-design-text-token="label-md" class="font-label text-label-md text-navy">Nomor Laporan Kerusakan</label>
                <input id="job-lap" type="text" value="KRS-2026-0001" class="w-full py-2 px-3 rounded border border-outline bg-surface-container font-mono text-body-md text-navy" readonly>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-brg" data-design-text-token="label-md" class="font-label text-label-md text-navy">Barang yang Diperbaiki</label>
                <input id="job-brg" type="text" value="INV-PRJ-001 — Proyektor Epson" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-tindakan" data-design-text-token="label-md" class="font-label text-label-md text-navy">Jenis Tindakan Perbaikan</label>
                <select id="job-tindakan" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
                  <option value="Penggantian Modul &amp; Kalibrasi" selected>Penggantian Modul &amp; Kalibrasi</option>
                  <option value="Servis Komponen">Servis Komponen</option>
                  <option value="Perbaikan Rangka / Mekanik">Perbaikan Rangka / Mekanik</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-tek" data-design-text-token="label-md" class="font-label text-label-md text-navy">Nama Teknisi</label>
                <input id="job-tek" type="text" value="Budi Santoso" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-mulai" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tanggal Mulai Perbaikan</label>
                <input id="job-mulai" type="date" value="2026-12-28" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-target" data-design-text-token="label-md" class="font-label text-label-md text-navy">Target Penyelesaian</label>
                <input id="job-target" type="date" value="2026-12-30" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-biaya" data-design-text-token="label-md" class="font-label text-label-md text-navy">Estimasi Biaya</label>
                <input id="job-biaya" type="text" value="Rp350.000" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-navy tabular-nums">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="job-part" data-design-text-token="label-md" class="font-label text-label-md text-navy">Kebutuhan Suku Cadang</label>
                <input id="job-part" type="text" value="Modul Port HDMI Epson (1 pcs)" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                <label for="job-desk" data-design-text-token="label-md" class="font-label text-label-md text-navy">Deskripsi Pekerjaan</label>
                <textarea id="job-desk" rows="2" class="w-full p-3 rounded border border-outline bg-surface text-body-md text-on-surface">Pembongkaran casing proyektor, penggantian modul IC port HDMI, pembersihan jalur optik, dan uji nyala selama 2 jam.</textarea>
              </div>
              <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                <label for="job-note" data-design-text-token="label-md" class="font-label text-label-md text-navy">Catatan Teknisi</label>
                <textarea id="job-note" rows="2" class="w-full p-3 rounded border border-outline bg-surface text-body-md text-on-surface">Suku cadang diambil dari stok gudang sarpras.</textarea>
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
              <button type="button" onclick="showToast(&#39;Pekerjaan perbaikan dibatalkan (simulasi).&#39;)" class="px-gutter-md py-gutter-xs rounded border border-danger text-danger hover:bg-danger-container/40">
                <span data-design-text-token="label-md" class="font-label text-label-md">Batalkan Pekerjaan</span>
              </button>
              <button type="button" onclick="showToast(&#39;Perubahan pekerjaan PRB-2026-0001 disimpan (simulasi).&#39;)" class="px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-surface-container">
                <span data-design-text-token="label-md" class="font-label text-label-md">Simpan Pekerjaan</span>
              </button>
              <button type="button" onclick="showToast(&#39;Status pekerjaan diperbarui menjadi Sedang Diperbaiki (simulasi).&#39;)" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary hover:bg-navy">
                <span data-design-text-token="label-md" class="font-label text-label-md">Perbarui Status</span>
              </button>
            </div>
          </section>

          <!-- Kolom Kanan (1/3): Ringkasan Suku Cadang & Biaya -->
          <section class="flex flex-col gap-gutter-md">
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
              <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Status &amp; Tautan Terkait</h2>
              <div class="flex items-center justify-between"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Status Saat Ini</span><span class="px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Sedang Diperbaiki</span></span></div>
              <div class="flex items-center justify-between"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Target Selesai</span><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">30 Des 2026</span></div>
              <div class="flex flex-col gap-gutter-xs pt-gutter-sm border-t border-outline-variant">
                <a href="/manajemen-suku-cadang" class="w-full text-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Kelola Suku Cadang</span></a>
                <a href="/biaya-pemeliharaan" class="w-full text-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Catat Biaya Perbaikan</span></a>
              </div>
            </article>
          </section>

        </div>
      </div>
    </main>
  </div>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-4 right-4 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-md flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md">Pesan notifikasi</span>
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


</body></html>
@endverbatim
