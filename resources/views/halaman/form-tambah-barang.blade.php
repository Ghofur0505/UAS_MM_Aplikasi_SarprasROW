@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Tambah Barang — SaprasROW UNIROW Tuban</title>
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

    <!-- Sidebar Admin Desktop & Tablet -->
    <aside id="admin-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg transition-all duration-surface-enter" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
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
          <a href="/inventaris-barang" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">warehouse</span>
            <span data-design-text-token="label-md" class="sidebar-label font-label text-label-md">Inventaris Barang</span>
          </a>
          <a href="/manajemen-qr-code" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20">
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

      <!-- Contextual Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="/inventaris-barang" aria-label="Kembali ke Inventaris Barang" class="p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
          </a>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Inventaris Barang / Tambah Barang</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Tambah Barang Inventaris</span>
          </div>
        </div>
        <a href="/inventaris-barang" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline text-on-surface hover:bg-surface-container">
          <span data-design-text-token="label-md" class="font-label text-label-md">Kembali ke Daftar</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl">
        <form id="add-item-form" novalidate onsubmit="submitItem(event, &#39;Aktif&#39;)" class="max-w-4xl mx-auto flex flex-col gap-gutter-lg">

          <div class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Form Tambah Barang</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Lengkapi identitas dasar, jumlah stok, dan penempatan lokasi penyimpanan untuk mendaftarkan barang baru ke inventaris SaprasROW.
            </p>
          </div>

          <!-- Banner Error Validasi -->
          <div id="form-error-banner" hidden role="alert" class="bg-danger-container border border-danger/30 text-on-danger-container rounded-md p-gutter-md flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
            <div class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Periksa Kembali Isian Form</span>
              <span id="form-error-text" data-design-text-token="body-md" class="font-body text-body-md"></span>
            </div>
          </div>

          <!-- Bagian A: Informasi Dasar -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-xs border-b border-outline-variant pb-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">info</span>
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">A. Informasi Dasar</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-xs">
                  <label for="kode-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kode Barang <span class="text-danger">*</span></label>
                  <button type="button" onclick="generateAutoCode()" class="text-primary hover:underline">
                    <span data-design-text-token="label-sm" class="font-label text-label-sm">Buat Otomatis</span>
                  </button>
                </div>
                <input type="text" id="kode-barang" value="BRG-MM-019" placeholder="Contoh: BRG-MM-019" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs font-mono text-mono-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Harus unik dan belum terdaftar (misal BRG-MM-001 sudah digunakan).</span>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="nama-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" id="nama-barang" placeholder="Contoh: Proyektor BenQ MX560" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="kategori-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kategori <span class="text-danger">*</span></label>
                <select id="kategori-barang" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value>Pilih kategori barang...</option>
                  <option value="Peralatan Multimedia">Peralatan Multimedia</option>
                  <option value="Peralatan Audio">Peralatan Audio</option>
                  <option value="Peralatan Presentasi">Peralatan Presentasi</option>
                  <option value="Perabot dan Furniture">Perabot dan Furniture</option>
                  <option value="Peralatan Kebersihan">Peralatan Kebersihan</option>
                  <option value="Peralatan Kegiatan">Peralatan Kegiatan</option>
                  <option value="Peralatan Olahraga">Peralatan Olahraga</option>
                  <option value="Peralatan Laboratorium">Peralatan Laboratorium</option>
                  <option value="Peralatan Elektronik">Peralatan Elektronik</option>
                  <option value="Peralatan Lainnya">Peralatan Lainnya</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="merek-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Merek / Spesifikasi</label>
                <input type="text" id="merek-barang" placeholder="Contoh: BenQ DLP 4000 Lumens HDMI" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
              </div>

              <div class="md:col-span-2 flex flex-col gap-gutter-xs">
                <label for="deskripsi-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Deskripsi Barang</label>
                <textarea id="deskripsi-barang" rows="3" placeholder="Tuliskan kelengkapan, fungsi utama, atau spesifikasi singkat barang..." class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
              </div>

              <div class="md:col-span-2 flex flex-col gap-gutter-xs">
                <label for="foto-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Foto Barang (Opsional)</label>
                <div class="border border-dashed border-outline rounded-md p-gutter-md bg-background flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
                  <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-headline-md text-on-surface-variant" aria-hidden="true">add_photo_alternate</span>
                    <div class="flex flex-col">
                      <span id="foto-label" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Belum ada foto dipilih</span>
                      <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Format JPG atau PNG, maksimal 2 MB.</span>
                    </div>
                  </div>
                  <input type="file" id="foto-barang" accept="image/*" onchange="document.getElementById(&#39;foto-label&#39;).textContent = this.files[0] ? this.files[0].name : &#39;Belum ada foto dipilih&#39;;" class="text-body-md text-on-surface-variant">
                </div>
              </div>
            </div>
          </section>

          <!-- Bagian B: Informasi Inventaris -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-xs border-b border-outline-variant pb-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">inventory</span>
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">B. Informasi Inventaris</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="jumlah-total" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jumlah Total <span class="text-danger">*</span></label>
                <input type="number" id="jumlah-total" min="0" value="5" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="jumlah-tersedia" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jumlah Tersedia <span class="text-danger">*</span></label>
                <input type="number" id="jumlah-tersedia" min="0" value="5" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="satuan-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Satuan Barang</label>
                <select id="satuan-barang" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Unit">Unit</option>
                  <option value="Buah">Buah</option>
                  <option value="Set">Set</option>
                  <option value="Roll">Roll</option>
                  <option value="Lembar">Lembar</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="lokasi-simpan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Lokasi Penyimpanan</label>
                <select id="lokasi-simpan" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Gudang Utama Sarpras">Gudang Utama Sarpras</option>
                  <option value="Gudang Auditorium">Gudang Auditorium</option>
                  <option value="Lab Komputer Terpadu">Lab Komputer Terpadu</option>
                  <option value="Gudang Kegiatan GKB">Gudang Kegiatan GKB</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="tanggal-perolehan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Perolehan</label>
                <input type="date" id="tanggal-perolehan" value="2026-12-15" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="sumber-perolehan" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Sumber Perolehan</label>
                <select id="sumber-perolehan" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Dana Operasional UNIROW">Dana Operasional UNIROW</option>
                  <option value="Hibah Kemendikbudristek">Hibah Kemendikbudristek</option>
                  <option value="Pengadaan Fakultas">Pengadaan Fakultas</option>
                  <option value="Bantuan Mitra">Bantuan Mitra</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="kondisi-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kondisi Barang</label>
                <select id="kondisi-barang" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Baik">Baik</option>
                  <option value="Perlu Servis">Perlu Servis</option>
                  <option value="Rusak Ringan">Rusak Ringan</option>
                  <option value="Rusak Berat">Rusak Berat</option>
                </select>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="status-inventaris" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Status Inventaris</label>
                <select id="status-inventaris" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="Aktif">Aktif</option>
                  <option value="Draft">Draft</option>
                  <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
              </div>
            </div>
          </section>

          <!-- Bagian C: Informasi Tambahan -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-xs border-b border-outline-variant pb-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">description</span>
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">C. Informasi Tambahan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="nomor-inventaris" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor Inventaris Kampus</label>
                <input type="text" id="nomor-inventaris" value="INV/UNIROW/2026/MM/019" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs font-mono text-mono-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="nomor-seri" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor Seri (Opsional)</label>
                <input type="text" id="nomor-seri" placeholder="Contoh: SN-BQ-998124" class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs font-mono text-mono-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="keterangan-barang" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Keterangan</label>
                <textarea id="keterangan-barang" rows="2" placeholder="Keterangan penggunaan atau syarat peminjaman..." class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="catatan-admin" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Catatan Admin</label>
                <textarea id="catatan-admin" rows="2" placeholder="Catatan internal petugas Sarpras..." class="w-full rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
              </div>
            </div>
          </section>

          <!-- Tombol Aksi -->
          <div class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-xs">
            <a href="/inventaris-barang" class="px-gutter-lg py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Batal</span>
            </a>
            <button type="button" onclick="submitItem(event, &#39;Draft&#39;)" class="px-gutter-lg py-gutter-xs rounded border border-primary bg-surface text-primary hover:bg-light-blue">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Simpan Draft</span>
            </button>
            <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Simpan Barang</span>
            </button>
          </div>

        </form>
      </main>
    </div>
  </div>

  <!-- Toast -->
  <div id="toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">check_circle</span>
    <span id="toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    var existingCodes = ['BRG-MM-001', 'BRG-AU-004', 'BRG-MM-009', 'BRG-KG-012', 'BRG-PR-015', 'BRG-EL-003'];

    function generateAutoCode() {
      var rand = Math.floor(20 + Math.random() * 80);
      document.getElementById('kode-barang').value = 'BRG-MM-0' + rand;
      showToast('Kode barang otomatis berhasil dibuat.');
    }

    function submitItem(e, mode) {
      if (e) e.preventDefault();
      var banner = document.getElementById('form-error-banner');
      var errText = document.getElementById('form-error-text');

      var kode = document.getElementById('kode-barang').value.trim().toUpperCase();
      var nama = document.getElementById('nama-barang').value.trim();
      var kategori = document.getElementById('kategori-barang').value;
      var total = Number(document.getElementById('jumlah-total').value);
      var tersedia = Number(document.getElementById('jumlah-tersedia').value);

      var errors = [];
      if (!kode) errors.push('Kode barang wajib diisi.');
      if (existingCodes.indexOf(kode) !== -1) errors.push('Kode barang "' + kode + '" sudah digunakan.');
      if (!nama) errors.push('Nama barang wajib diisi.');
      if (!kategori) errors.push('Kategori wajib dipilih.');
      if (isNaN(total) || total < 0 || isNaN(tersedia) || tersedia < 0) errors.push('Jumlah barang tidak boleh negatif.');
      if (tersedia > total) errors.push('Jumlah tersedia tidak boleh melebihi jumlah total.');

      if (errors.length > 0) {
        errText.textContent = errors.join(' ');
        banner.hidden = false;
        banner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        return;
      }

      banner.hidden = true;
      if (mode === 'Draft') {
        showToast('Draft "' + nama + '" (' + kode + ') berhasil disimpan.');
      } else {
        showToast('Barang "' + nama + '" (' + kode + ') berhasil ditambahkan ke inventaris.');
      }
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
