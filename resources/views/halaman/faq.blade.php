@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAQ — SaprasROW UNIROW Tuban</title>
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
          <a href="/katalog-fasilitas-publik" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Katalog Fasilitas</span></a>
          <a href="/panduan-penggunaan" class="px-gutter-sm py-gutter-xs rounded text-on-surface hover:bg-surface-container"><span data-design-text-token="label-md" class="font-label text-label-md">Panduan</span></a>
          <a href="/faq" aria-current="page" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-primary"><span data-design-text-token="label-md" class="font-label text-label-md">FAQ</span></a>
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
    <main class="flex-1 max-w-4xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-lg">

      <section class="flex flex-col gap-gutter-xs">
        <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Pertanyaan yang Sering Diajukan (FAQ)</h1>
        <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty">
          Temukan jawaban cepat seputar pendaftaran, pengajuan peminjaman, reservasi ruangan, hingga pengembalian barang di SaprasROW.
        </p>
      </section>

      <!-- Accordion FAQ Interaktif -->
      <section class="flex flex-col gap-gutter-xs">
        <details open class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">1. Apa itu SaprasROW?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            SaprasROW adalah prototype sistem layanan digital untuk mempermudah peminjaman barang inventaris dan reservasi ruangan di lingkungan Universitas PGRI Ronggolawe (UNIROW) Tuban.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">2. Siapa saja yang dapat menggunakan sistem?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Seluruh civitas akademika UNIROW yang terdaftar dan terverifikasi: Mahasiswa, Dosen, Organisasi/UKM, serta Admin Sarpras sebagai pengelola.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">3. Bagaimana cara membuat akun?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Klik tombol Daftar pada bilah navigasi, lengkapi identitas NIM/NIP dan unggah bukti KTM atau surat tugas, lalu tunggu verifikasi dari Admin Sarpras.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">4. Bagaimana cara mengajukan peminjaman barang?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Masuk ke akun Anda, buka Katalog Fasilitas, pilih barang yang dibutuhkan, lalu isi jumlah, tanggal pinjam, dan keperluan pada formulir peminjaman.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">5. Bagaimana cara melakukan reservasi ruangan?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Pilih ruangan pada Katalog Fasilitas, periksa jadwal kosong, lalu ajukan reservasi dengan menentukan tanggal, jam mulai, jam selesai, dan jumlah peserta.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">6. Bagaimana cara mengetahui status permohonan?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Anda dapat memantau status melalui menu Riwayat Permohonan setelah login, atau menggunakan halaman publik Cek Status dengan memasukkan nomor permohonan dan NIM/NIP.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">7. Apakah peminjaman dapat dibatalkan?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Ya, peminjaman dapat dibatalkan sebelum waktu penggunaan dimulai melalui detail permohonan atau dengan menghubungi Admin Sarpras maksimal H-1.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">8. Bagaimana proses pengembalian barang?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Ajukan pengembalian dari menu Peminjaman Aktif, serahkan barang ke unit Sarpras, lalu Admin akan memeriksa kelengkapan dan kondisi sebelum menutup transaksi.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">9. Apa yang harus dilakukan jika barang rusak?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Segera laporkan kondisi kerusakan saat pengembalian kepada Admin Sarpras agar dicatat dalam berita acara pemeriksaan untuk tindak lanjut perbaikan atau penggantian.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">10. Bagaimana jika pengembalian terlambat?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Keterlambatan akan tercatat pada sistem dan dapat dikenakan sanksi administratif atau denda sesuai ketentuan yang berlaku di unit Sarpras UNIROW.
          </p>
        </details>

        <details class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm">
          <summary class="cursor-pointer font-title text-title-md text-navy list-none flex items-center justify-between gap-gutter-sm">
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">11. Bagaimana cara menghubungi Admin Sarpras?</span>
            <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">expand_more</span>
          </summary>
          <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant pt-gutter-sm">
            Anda dapat mengunjungi halaman Kontak &amp; Bantuan untuk melihat jam operasional unit layanan atau mengirim pertanyaan melalui formulir bantuan.
          </p>
        </details>
      </section>

    </main>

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
        <a href="/faq" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">FAQ</span></a>
        <a href="/kontak-bantuan" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Kontak</span></a>
      </nav>
    </div>
  </dialog>



</body></html>
@endverbatim
