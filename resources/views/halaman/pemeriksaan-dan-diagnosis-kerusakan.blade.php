@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemeriksaan dan Diagnosis Kerusakan — SaprasROW UNIROW Tuban</title>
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
        <a href="/daftar-laporan-kerusakan" aria-label="Kembali ke Daftar Laporan Kerusakan" class="p-gutter-xs rounded text-navy hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
        </a>
        <div class="flex flex-col">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pemeriksaan &amp; Diagnosis Teknis</span>
          <span data-design-text-token="title-md" class="font-title text-title-md text-navy tabular-nums">KRS-2026-0001 · INV-PRJ-001</span>
        </div>
      </div>
      <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container">
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Teknisi: Budi Santoso</span>
      </span>
    </header>

    <!-- Main Content -->
    <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24"><div class="flex justify-end mb-4"><a href="/manajemen-perbaikan" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded shadow-sm hover:bg-navy">Lanjut ke Manajemen Perbaikan →</a></div>
      <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

        <section class="flex flex-col gap-gutter-xs">
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Pemeriksaan &amp; Diagnosis Kerusakan</h1>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
            Evaluasi kondisi teknis Proyektor Epson (Gedung A) berdasarkan laporan pengguna dan riwayat kerusakan sebelumnya.
          </p>
        </section>

        <!-- Dua Kolom: Info Laporan & Form Diagnosis -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-gutter-lg">

          <!-- Kolom Kiri (2/5): Info Barang & Laporan -->
          <section class="lg:col-span-2 flex flex-col gap-gutter-md">
            <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Informasi Barang &amp; Laporan</h2>
              <img src="/img/ui/7b3bc702.png" alt="Foto Proyektor Epson" class="w-full h-44 object-cover rounded border border-outline-variant">
              <dl class="flex flex-col gap-gutter-sm">
                <div class="flex justify-between gap-gutter-sm"><dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">No. Laporan</dt><dd data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">KRS-2026-0001</dd></div>
                <div class="flex justify-between gap-gutter-sm"><dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kode Inventaris</dt><dd data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">INV-PRJ-001</dd></div>
                <div class="flex justify-between gap-gutter-sm"><dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Nama Barang</dt><dd data-design-text-token="label-md" class="font-label text-label-md text-navy">Proyektor Epson</dd></div>
                <div class="flex justify-between gap-gutter-sm"><dt data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Lokasi</dt><dd data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Gedung A</dd></div>
              </dl>
              <div class="bg-surface-container rounded p-gutter-sm flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Deskripsi Laporan Pengguna (Andi Pratama)</span>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">&#34;Gambar proyektor tidak tampil meskipun lampu indikator menyala hijau.&#34;</p>
              </div>
              <div class="bg-surface-container rounded p-gutter-sm flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Riwayat Kerusakan Sebelumnya</span>
                <span data-design-text-token="label-md" class="font-label text-label-md text-navy">12 Feb 2026 — Pembersihan filter debu (Selesai)</span>
              </div>
            </article>
          </section>

          <!-- Kolom Kanan (3/5): Form Diagnosis Teknis -->
          <section class="lg:col-span-3 bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">Form Diagnosis Teknis</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="diag-jenis" data-design-text-token="label-md" class="font-label text-label-md text-navy">Jenis Kerusakan Ditemukan</label>
                <input id="diag-jenis" type="text" value="Modul IC HDMI &amp; Lampu Proyektor Melemah" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="diag-sebab" data-design-text-token="label-md" class="font-label text-label-md text-navy">Penyebab Kerusakan</label>
                <input id="diag-sebab" type="text" value="Lonjakan tegangan listrik saat pemakaian" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="diag-tingkat" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tingkat Kerusakan Hasil Pemeriksaan</label>
                <select id="diag-tingkat" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
                  <option value="Ringan">Ringan</option>
                  <option value="Sedang" selected>Sedang</option>
                  <option value="Berat">Berat</option>
                  <option value="Tidak dapat digunakan">Tidak dapat digunakan</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="diag-hasil" data-design-text-token="label-md" class="font-label text-label-md text-navy">Kesimpulan Hasil Pemeriksaan</label>
                <select id="diag-hasil" onchange="toggleRecommendation(this.value)" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
                  <option value="Dapat diperbaiki" selected>Dapat diperbaiki</option>
                  <option value="Membutuhkan suku cadang">Membutuhkan suku cadang</option>
                  <option value="Membutuhkan pemeriksaan lanjutan">Membutuhkan pemeriksaan lanjutan</option>
                  <option value="Tidak ekonomis untuk diperbaiki">Tidak ekonomis untuk diperbaiki</option>
                  <option value="Direkomendasikan untuk penghapusan aset">Direkomendasikan untuk penghapusan aset</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="diag-waktu" data-design-text-token="label-md" class="font-label text-label-md text-navy">Estimasi Waktu Perbaikan</label>
                <input id="diag-waktu" type="text" value="2 hari kerja (Target 30 Des 2026)" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="diag-biaya" data-design-text-token="label-md" class="font-label text-label-md text-navy">Estimasi Biaya</label>
                <input id="diag-biaya" type="text" value="Rp350.000" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-navy tabular-nums">
              </div>
              <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                <label for="diag-tindakan" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tindakan yang Diperlukan</label>
                <textarea id="diag-tindakan" rows="2" class="w-full p-3 rounded border border-outline bg-surface text-body-md text-on-surface">Penggantian modul konektor HDMI dan kalibrasi optik lensa proyektor.</textarea>
              </div>
              <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                <label for="diag-catatan" data-design-text-token="label-md" class="font-label text-label-md text-navy">Catatan Teknisi</label>
                <textarea id="diag-catatan" rows="2" class="w-full p-3 rounded border border-outline bg-surface text-body-md text-on-surface">Komponen konektor tersedia di gudang suku cadang. Siap dibuatkan pekerjaan perbaikan PRB-2026-0001.</textarea>
              </div>
            </div>

            <div id="alert-hapus" hidden class="bg-danger-container text-on-danger-container rounded-md p-gutter-sm flex items-center justify-between gap-gutter-sm">
              <span data-design-text-token="label-md" class="font-label text-label-md">Hasil diagnosis mengarah ke penghapusan aset.</span>
              <a href="/rekomendasi-penghapusan-aset" class="underline font-label text-label-md">Ajukan Rekomendasi</a>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
              <button type="button" onclick="showToast(&#39;Foto dokumentasi pemeriksaan disimpan (simulasi).&#39;)" class="px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-surface-container">
                <span data-design-text-token="label-md" class="font-label text-label-md">Lampirkan Foto Pemeriksaan</span>
              </button>
              <a href="/detail-dan-form-pekerjaan-perbaikan" class="px-gutter-lg py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Buat Pekerjaan Perbaikan</span>
              </a>
            </div>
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
    function toggleRecommendation(val) {
      var box = document.getElementById('alert-hapus');
      box.hidden = !(val === 'Tidak ekonomis untuk diperbaiki' || val === 'Direkomendasikan untuk penghapusan aset');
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


</body></html>
@endverbatim
