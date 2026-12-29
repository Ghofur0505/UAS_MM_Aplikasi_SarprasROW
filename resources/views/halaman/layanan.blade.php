@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Layanan SaprasROW — UNIROW Tuban</title>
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

    <!-- Navbar Publik Sticky -->
    <header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
      <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <a href="/" class="flex items-center gap-gutter-sm shrink-0">
          <div class="w-10 h-10 rounded bg-navy text-on-navy flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">apartment</span>
          </div>
          <div class="flex flex-col">
            <span data-design-text-token="title-lg" class="font-title text-title-lg text-navy">SaprasROW</span>
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">UNIROW Tuban</span>
          </div>
        </a>

        <nav aria-label="Navigasi publik utama" class="hidden lg:flex items-center gap-gutter-sm">
          <a href="/" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Beranda</span></a>
          <a href="/tentang-sistem" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Tentang Sistem</span></a>
          <a href="/layanan" aria-current="page" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Layanan</span></a>
          <a href="/katalog-fasilitas-publik" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Katalog Fasilitas</span></a>
          <a href="/panduan-penggunaan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Panduan</span></a>
          <a href="/faq" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">FAQ</span></a>
          <a href="/cek-status-permohonan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Cek Status</span></a>
          <a href="/kontak-bantuan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Kontak</span></a>
        </nav>

        <div class="flex items-center gap-gutter-sm">
          <a href="/login" class="hidden sm:inline-flex items-center px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span data-design-text-token="label-md" class="font-label text-label-md">Masuk</span>
          </a>
          <a href="/login" class="hidden sm:inline-flex items-center px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
            <span data-design-text-token="label-md" class="font-label text-label-md">Daftar</span>
          </a>
          <button type="button" onclick="document.getElementById(&#39;public-mobile-drawer&#39;).showModal()" aria-label="Buka menu navigasi" class="lg:hidden p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-xl">

      <section class="flex flex-col gap-gutter-xs">
        <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Layanan Sarana &amp; Prasarana UNIROW</h1>
        <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
          Tiga pilar layanan utama SaprasROW: reservasi ruangan kampus, peminjaman barang inventaris, dan pengelolaan pengembalian aset.
        </p>
      </section>

      <!-- A. Reservasi Ruangan -->
      <section class="flex flex-col gap-gutter-md">
        <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">A. Reservasi Ruangan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_1.png" alt="Ruang Kelas A101 UNIROW" class="w-full h-44 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Ruang Kelas</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ruang perkuliahan dan diskusi akademik dilengkapi proyektor serta pendingin ruangan.</p>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pt-1 tabular-nums">Kapasitas 40 orang · Gedung A Lantai 1</span>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue">
                <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span>
              </a>
            </div>
          </article>

          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_2.png" alt="Aula dan Auditorium UNIROW" class="w-full h-44 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Aula &amp; Auditorium</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ruang serbaguna untuk seminar nasional, wisuda, dan kegiatan organisasi mahasiswa.</p>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pt-1 tabular-nums">Kapasitas 350 orang · Gedung Utama</span>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue">
                <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span>
              </a>
            </div>
          </article>

          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_3.png" alt="Laboratorium Komputer UNIROW" class="w-full h-44 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Laboratorium</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Fasilitas praktikum komputer dan riset terpadu untuk kegiatan perkuliahan.</p>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pt-1 tabular-nums">Kapasitas 36 unit · Gedung Teknik</span>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue">
                <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span>
              </a>
            </div>
          </article>

          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_4.png" alt="Ruang Rapat Senat UNIROW" class="w-full h-44 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Ruang Rapat</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ruang pertemuan pimpinan, rapat koordinasi fakultas, dan audiensi UKM.</p>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pt-1 tabular-nums">Kapasitas 24 orang · Gedung Rektorat</span>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue">
                <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span>
              </a>
            </div>
          </article>

          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_5.png" alt="Lapangan dan Area Terbuka UNIROW" class="w-full h-44 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Lapangan &amp; Area Terbuka</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Area kegiatan olahraga, bazar mahasiswa, dan acara luar ruang UKM UNIROW.</p>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-navy pt-1">Kapasitas 500 orang · Area Tengah Kampus</span>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue">
                <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span>
              </a>
            </div>
          </article>
        </div>
      </section>

      <!-- B. Peminjaman Barang -->
      <section class="flex flex-col gap-gutter-md">
        <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">B. Peminjaman Barang Inventaris</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/ui/7b3bc702.png" alt="Proyektor Epson" class="w-full h-36 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Visual &amp; Presentasi</span>
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Proyektor</h3>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span></a>
            </div>
          </article>

          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_6.png" alt="Mikrofon dan Speaker" class="w-full h-36 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Audio &amp; Tata Suara</span>
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Mikrofon &amp; Speaker</h3>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span></a>
            </div>
          </article>

          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_7.png" alt="Kamera dan Peralatan Dokumentasi" class="w-full h-36 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Dokumentasi Kegiatan</span>
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Kamera &amp; Tripod</h3>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span></a>
            </div>
          </article>

          <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
              <img src="/img/halaman/layanan/image_5.png" alt="Kursi Lipat, Meja, Karpet dan Tenda" class="w-full h-36 object-cover">
              <div class="p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Perlengkapan Acara</span>
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-navy">Kursi, Meja, Karpet &amp; Tenda</h3>
              </div>
            </div>
            <div class="p-gutter-md pt-0">
              <a href="/detail-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline text-navy hover:bg-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Lihat Detail</span></a>
            </div>
          </article>
        </div>
      </section>

      <!-- C. Pengelolaan Pengembalian -->
      <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
        <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">C. Alur Pengelolaan Pengembalian</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
          <div class="p-gutter-md rounded bg-background border border-outline-variant flex flex-col gap-1">
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Tahap 1</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Pengajuan Pengembalian</span>
            <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Peminjam mengirim pengajuan pengembalian setelah kegiatan selesai.</span>
          </div>
          <div class="p-gutter-md rounded bg-background border border-outline-variant flex flex-col gap-1">
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Tahap 2</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Pemeriksaan Barang</span>
            <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Admin Sarpras mengecek kelengkapan jumlah dan fungsi fisik aset.</span>
          </div>
          <div class="p-gutter-md rounded bg-background border border-outline-variant flex flex-col gap-1">
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Tahap 3</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Konfirmasi Kondisi</span>
            <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Kondisi barang dicatat (baik, perlu perawatan, atau rusak).</span>
          </div>
          <div class="p-gutter-md rounded bg-background border border-outline-variant flex flex-col gap-1">
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-primary">Tahap 4</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Penyelesaian Transaksi</span>
            <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Status permohonan ditutup dan stok kembali tersedia di katalog.</span>
          </div>
        </div>
      </section>

    </main>

    <!-- Footer Profesional -->
    <footer class="bg-navy text-on-navy border-t border-on-navy/10">
      <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
          <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW</span>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-blue/90">Prototype sistem layanan peminjaman sarana, prasarana, dan inventaris kampus UNIROW Tuban.</p>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="title-md" class="font-title text-title-md text-on-navy">Navigasi Cepat</span>
          <a href="/" class="text-light-blue hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">Beranda</span></a>
          <a href="/tentang-sistem" class="text-light-blue hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">Tentang Sistem</span></a>
          <a href="/katalog-fasilitas-publik" class="text-light-blue hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">Katalog Fasilitas</span></a>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="title-md" class="font-title text-title-md text-on-navy">Layanan &amp; Kebijakan</span>
          <a href="/panduan-penggunaan" class="text-light-blue hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">Panduan Penggunaan</span></a>
          <a href="/faq" class="text-light-blue hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">FAQ</span></a>
          <a href="/syarat-ketentuan" class="text-light-blue hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">Syarat &amp; Ketentuan</span></a>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="title-md" class="font-title text-title-md text-on-navy">Informasi UNIROW</span>
          <span data-design-text-token="body-md" class="font-body text-body-md text-light-blue/90">Universitas PGRI Ronggolawe Tuban</span>
          <a href="/kontak-bantuan" class="text-light-blue hover:underline"><span data-design-text-token="label-md" class="font-label text-label-md">Kontak &amp; Bantuan</span></a>
        </div>
      </div>
      <div class="border-t border-on-navy/20 py-gutter-md px-gutter-md lg:px-gutter-xl text-center">
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">© 2026 SaprasROW — Prototype Sistem Peminjaman Sarana dan Prasarana UNIROW.</span>
      </div>
    </footer>
  </div>

  <dialog id="public-mobile-drawer" class="m-0 p-0 bg-navy text-on-navy w-72 max-w-full min-h-[1024px] backdrop:bg-navy/50" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="p-gutter-md flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW</span>
        <button type="button" onclick="document.getElementById(&#39;public-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
        </button>
      </div>
      <nav aria-label="Menu mobile publik" class="flex flex-col gap-gutter-xs">
        <a href="/" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Beranda</span></a>
        <a href="/layanan" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Layanan</span></a>
        <a href="/katalog-fasilitas-publik" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Katalog Fasilitas</span></a>
      </nav>
    </div>
  </dialog>



</body></html>
@endverbatim
