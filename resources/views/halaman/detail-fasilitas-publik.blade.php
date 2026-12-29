@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Fasilitas Publik — SaprasROW UNIROW Tuban</title>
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
          <a href="/layanan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Layanan</span></a>
          <a href="/katalog-fasilitas-publik" aria-current="page" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Katalog Fasilitas</span></a>
          <a href="/panduan-penggunaan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Panduan</span></a>
          <a href="/faq" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">FAQ</span></a>
          <a href="/cek-status-permohonan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Cek Status</span></a>
          <a href="/kontak-bantuan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Kontak</span></a>
        </nav>

        <div class="flex items-center gap-gutter-sm">
          <a href="/login" class="hidden sm:inline-flex items-center px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Masuk</span></a>
          <a href="/login" class="hidden sm:inline-flex items-center px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Daftar</span></a>
          <button type="button" onclick="document.getElementById(&#39;public-mobile-drawer&#39;).showModal()" aria-label="Buka menu navigasi" class="lg:hidden p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-lg">

      <div>
        <a href="/katalog-fasilitas-publik" class="inline-flex items-center gap-1 text-primary hover:underline">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Kembali ke Katalog</span>
        </a>
      </div>

      <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
          <div class="rounded-md overflow-hidden border border-outline-variant bg-surface shadow-sm">
            <img src="/img/halaman/detail-fasilitas-publik/image_1.png" alt="Aula Utama UNIROW Tuban" class="w-full h-72 object-cover">
          </div>
          <article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
            <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Deskripsi &amp; Fasilitas Pendukung</h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
              Aula UNIROW merupakan ruang serbaguna utama yang digunakan untuk seminar akademik, kuliah umum, pelantikan organisasi kemahasiswaan, dan kegiatan institusi.
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-gutter-xs pt-gutter-xs">
              <span data-design-text-token="label-sm" class="px-gutter-sm py-gutter-xs rounded bg-surface-container text-navy font-label text-label-sm">AC Sentral</span>
              <span data-design-text-token="label-sm" class="px-gutter-sm py-gutter-xs rounded bg-surface-container text-navy font-label text-label-sm">Proyektor &amp; Layar</span>
              <span data-design-text-token="label-sm" class="px-gutter-sm py-gutter-xs rounded bg-surface-container text-navy font-label text-label-sm">Sound System</span>
              <span data-design-text-token="label-sm" class="px-gutter-sm py-gutter-xs rounded bg-surface-container text-navy font-label text-label-sm">Podium Utama</span>
              <span data-design-text-token="label-sm" class="px-gutter-sm py-gutter-xs rounded bg-surface-container text-navy font-label text-label-sm">350 Kursi Tamu</span>
              <span data-design-text-token="label-sm" class="px-gutter-sm py-gutter-xs rounded bg-surface-container text-navy font-label text-label-sm">Akses Wi-Fi Kampus</span>
            </div>
          </article>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
          <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-xs">
              <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Ruangan Serbaguna</span>
              <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Tersedia</span>
            </div>
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Aula UNIROW</h1>

            <div class="divide-y divide-outline-variant">
              <div class="py-gutter-xs flex justify-between">
                <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Kapasitas</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">350 orang</span>
              </div>
              <div class="py-gutter-xs flex justify-between">
                <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Lokasi</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Gedung Utama Lt. 1</span>
              </div>
              <div class="py-gutter-xs flex justify-between">
                <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Ketersediaan Proyektor Pendukung</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-primary tabular-nums">12 unit (Simulasi)</span>
              </div>
            </div>

            <div class="p-gutter-sm rounded bg-background border border-outline-variant flex flex-col gap-1">
              <span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aturan Penggunaan</span>
              <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                Pengajuan minimal H-3 sebelum kegiatan. Peminjam wajib menjaga kebersihan ruangan dan mengembalikan kunci maksimal 1 jam setelah acara berakhir.
              </span>
            </div>

            <div class="flex flex-col gap-gutter-xs pt-gutter-xs">
              <a href="/login" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_calendar</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Ajukan Reservasi</span>
              </a>
              <a href="/katalog-fasilitas-publik" class="w-full inline-flex items-center justify-center px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
                <span data-design-text-token="label-md" class="font-label text-label-md">Kembali ke Katalog</span>
              </a>
            </div>
          </article>
        </div>
      </section>

    </main>

    <!-- Footer Profesional -->
    <footer class="bg-navy text-on-navy border-t border-on-navy/10 py-gutter-md px-gutter-md lg:px-gutter-xl text-center">
      <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">© 2026 SaprasROW — Prototype Sistem Peminjaman Sarana dan Prasarana UNIROW.</span>
    </footer>
  </div>

  <dialog id="public-mobile-drawer" class="m-0 p-0 bg-navy text-on-navy w-72 max-w-full min-h-[1024px] backdrop:bg-navy/50" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="p-gutter-md flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW</span>
        <button type="button" onclick="document.getElementById(&#39;public-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20"><span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span></button>
      </div>
      <nav aria-label="Menu mobile publik" class="flex flex-col gap-gutter-xs">
        <a href="/" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Beranda</span></a>
        <a href="/katalog-fasilitas-publik" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Katalog Fasilitas</span></a>
      </nav>
    </div>
  </dialog>



</body></html>
@endverbatim
