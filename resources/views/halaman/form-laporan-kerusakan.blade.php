@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Laporan Kerusakan — SaprasROW UNIROW Tuban</title>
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
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Pemeliharaan Aset</span>
          <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Form Laporan Kerusakan</span>
        </div>
      </div>
      <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-primary">KRS-2026-0007 (Baru)</span>
    </header>

    <!-- Main Content -->
    <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
      <form onsubmit="submitForm(event)" class="max-w-4xl mx-auto flex flex-col gap-gutter-lg">

        <section class="flex flex-col gap-gutter-xs">
          <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Buat Laporan Kerusakan Barang</h1>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
            Catat temuan kerusakan aset kampus UNIROW. Barang yang dilaporkan rusak otomatis berstatus tidak tersedia untuk peminjaman.
          </p>
        </section>

        <!-- Informasi Barang -->
        <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
          <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">A. Informasi Barang</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <label for="kode-inv" data-design-text-token="label-md" class="font-label text-label-md text-navy">Kode Inventaris</label>
              <input id="kode-inv" type="text" value="INV-PRJ-001" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md font-mono text-navy">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="nama-brg" data-design-text-token="label-md" class="font-label text-label-md text-navy">Nama Barang</label>
              <input id="nama-brg" type="text" value="Proyektor Epson EB-X500" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="kat-brg" data-design-text-token="label-md" class="font-label text-label-md text-navy">Kategori</label>
              <select id="kat-brg" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
                <option value="Audio Visual" selected>Audio Visual</option>
                <option value="IT &amp; Komputer">IT &amp; Komputer</option>
                <option value="Furnitur">Furnitur</option>
                <option value="Fasilitas Ruangan">Fasilitas Ruangan</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="lok-brg" data-design-text-token="label-md" class="font-label text-label-md text-navy">Lokasi Barang</label>
              <input id="lok-brg" type="text" value="Gedung A — Ruang Rapat 2" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="kond-akhir" data-design-text-token="label-md" class="font-label text-label-md text-navy">Kondisi Terakhir</label>
              <input id="kond-akhir" type="text" value="Baik (Sebelum Dipinjam)" class="w-full py-2 px-3 rounded border border-outline bg-surface-container text-body-md text-on-surface-variant" readonly>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="no-trx" data-design-text-token="label-md" class="font-label text-label-md text-navy">Nomor Transaksi Terkait (Opsional)</label>
              <input id="no-trx" type="text" value="SPR-2026-00125" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md font-mono text-on-surface">
            </div>
          </div>
        </section>

        <!-- Informasi Kerusakan -->
        <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
          <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">B. Informasi Kerusakan</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <label for="tgl-temu" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tanggal Ditemukan</label>
              <input id="tgl-temu" type="date" value="2026-12-28" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="jenis-krs" data-design-text-token="label-md" class="font-label text-label-md text-navy">Jenis Kerusakan</label>
              <input id="jenis-krs" type="text" value="Gambar proyektor tidak tampil" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="tingkat-krs" data-design-text-token="label-md" class="font-label text-label-md text-navy">Tingkat Kerusakan</label>
              <select id="tingkat-krs" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
                <option value="Ringan">Ringan</option>
                <option value="Sedang" selected>Sedang</option>
                <option value="Berat">Berat</option>
                <option value="Tidak dapat digunakan">Tidak dapat digunakan</option>
              </select>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <label for="pelapor" data-design-text-token="label-md" class="font-label text-label-md text-navy">Nama Pelapor</label>
              <input id="pelapor" type="text" value="Andi Pratama" class="w-full py-2 px-3 rounded border border-outline bg-surface text-body-md text-on-surface">
            </div>
            <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
              <label for="desk-krs" data-design-text-token="label-md" class="font-label text-label-md text-navy">Deskripsi Kerusakan</label>
              <textarea id="desk-krs" rows="3" class="w-full p-3 rounded border border-outline bg-surface text-body-md text-on-surface">Lampu indikator menyala hijau tetapi layar proyeksi tidak menampilkan gambar meskipun kabel HDMI sudah diganti.</textarea>
            </div>
            <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Foto Kerusakan (Simulasi)</span>
              <div class="border border-dashed border-outline rounded-md p-gutter-md bg-surface-container/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">add_photo_alternate</span>
                  <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Unggah foto kondisi kerusakan (simulasi frontend)</span>
                </div>
                <button type="button" onclick="showToast(&#39;Foto proyektor_rusak.jpg berhasil dilampirkan (simulasi).&#39;)" class="px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Pilih Foto</span>
                </button>
              </div>
            </div>
            <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
              <label for="catatan-tmb" data-design-text-token="label-md" class="font-label text-label-md text-navy">Catatan Tambahan</label>
              <textarea id="catatan-tmb" rows="2" class="w-full p-3 rounded border border-outline bg-surface text-body-md text-on-surface" placeholder="Informasi tambahan untuk teknisi..."></textarea>
            </div>
          </div>
        </section>

        <!-- Aksi Form -->
        <footer class="flex flex-wrap items-center justify-end gap-gutter-sm">
          <a href="/daftar-laporan-kerusakan" class="px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Batal</span>
          </a>
          <button type="button" onclick="showToast(&#39;Laporan kerusakan disimpan sebagai Draft (simulasi).&#39;)" class="px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Simpan sebagai Draft</span>
          </button>
          <button type="submit" class="px-gutter-lg py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Kirim Laporan</span>
          </button>
        </footer>

      </form>
    </main>
  </div>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-4 right-4 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-md flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">info</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md">Pesan notifikasi</span>
  </div>

  <script>
    function submitForm(e) {
      e.preventDefault();
      showToast('Laporan kerusakan berhasil dikirim & masuk antrean pemeriksaan teknis (simulasi).');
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
