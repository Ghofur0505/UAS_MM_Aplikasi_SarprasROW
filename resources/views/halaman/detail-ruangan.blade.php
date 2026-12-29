@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Ruangan — SaprasROW UNIROW Tuban</title>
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

    <!-- Sidebar Desktop & Tablet -->
    <aside id="user-sidebar" class="hidden md:flex md:flex-col md:w-64 bg-navy text-on-navy min-h-[1024px] shrink-0 justify-between p-gutter-md lg:p-gutter-lg transition-all duration-surface-enter" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-xl">
        <div class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm min-w-0">
            <div class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">apartment</span>
            </div>
            <div class="sidebar-label flex flex-col min-w-0">
              <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">UNIROW Tuban</span>
            </div>
          </div>
          <button type="button" onclick="toggleSidebar()" aria-label="Lipat atau bentangkan sidebar" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20 shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu_open</span>
          </button>
        </div>

        <nav aria-label="Navigasi utama pengguna" class="flex flex-col gap-gutter-xs">
          <a href="/dashboard-user" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Dashboard</span>
          </a>
          <a href="/katalog-fasilitas" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-primary text-on-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">domain</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Katalog Fasilitas</span>
          </a>
          <a href="/riwayat-permohonan" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">history</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Riwayat Peminjaman</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-light-blue text-on-light-blue tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">4</span>
            </span>
          </a>
          <a href="/notifikasi" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">notifications</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Notifikasi</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-warning-container text-on-warning-container tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">3</span>
            </span>
          </a>
          <a href="/profil-saya" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Profil</span>
          </a>
        </nav>
      </div>

      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Mahasiswa · NIM 1412220048</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="/katalog-fasilitas" aria-label="Kembali ke Katalog Fasilitas" class="p-gutter-xs rounded border border-outline hover:bg-surface-container text-navy">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          </a>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Katalog Fasilitas / Detail Ruangan</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Detail Ruangan</span>
          </div>
        </div>

        <div class="flex items-center gap-gutter-sm">
          <div data-component-id="dropdown-menu-standard" data-component-type="dropdown-menu" data-component-variant="standard" class="relative">
            <button type="button" onclick="togglePopover(&#39;account-menu&#39;)" aria-haspopup="true" aria-expanded="false" aria-controls="account-menu" class="inline-flex items-center gap-gutter-xs rounded px-gutter-xs py-gutter-xs hover:bg-surface-container">
              <div class="w-8 h-8 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
                <span data-design-text-token="label-md" class="font-label text-label-md">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
              </div>
              <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md text-on-surface">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
              <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">expand_more</span>
            </button>
            <ul role="menu" id="account-menu" hidden class="absolute right-0 mt-gutter-xs w-48 bg-surface border border-outline-variant rounded-md shadow-lg py-gutter-xs z-30">
              <li role="menuitem" class="px-gutter-md py-gutter-xs hover:bg-surface-container cursor-pointer">
                <a href="/dashboard-user" data-design-text-token="body-md" class="font-body text-body-md text-on-surface block">Dashboard</a>
              </li>
              <li role="separator" class="my-gutter-xs border-t border-outline-variant"></li>
              <li role="menuitem" class="px-gutter-md py-gutter-xs hover:bg-danger-container cursor-pointer">
                <a href="/login" data-design-text-token="body-md" class="font-body text-body-md text-danger block">Keluar</a>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24 md:pb-gutter-xl">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <!-- Grid Utama Detail -->
          <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

            <!-- Kolom Kiri: Galeri & Informasi Ruangan -->
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
              <div class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
                <div class="aspect-video w-full rounded overflow-hidden bg-surface-container">
                  <img id="main-room-photo" src="/img/halaman/detail-ruangan/image_1.png" alt="Foto utama Auditorium K.H. Hasyim Asy&#39;ari" class="w-full h-full object-cover">
                </div>
                <div class="grid grid-cols-3 gap-gutter-sm">
                  <button type="button" onclick="setRoomPhoto(&#39;../../images/auditorium_unirow.jpg&#39;, &#39;Tampak panggung utama auditorium&#39;)" class="aspect-video rounded overflow-hidden border-2 border-primary">
                    <img src="/img/halaman/detail-ruangan/image_1.png" alt="Sudut panggung utama" class="w-full h-full object-cover">
                  </button>
                  <button type="button" onclick="setRoomPhoto(&#39;../../images/ruang_rapat.jpg&#39;, &#39;Area ruang transit panelis&#39;)" class="aspect-video rounded overflow-hidden border border-outline-variant hover:border-primary">
                    <img src="/img/halaman/detail-ruangan/image_2.png" alt="Ruang transit panelis" class="w-full h-full object-cover">
                  </button>
                  <button type="button" onclick="setRoomPhoto(&#39;../../images/sound_system_mic.jpg&#39;, &#39;Perangkat audio terpasang&#39;)" class="aspect-video rounded overflow-hidden border border-outline-variant hover:border-primary">
                    <img src="/img/halaman/detail-ruangan/image_3.png" alt="Perangkat audio auditorium" class="w-full h-full object-cover">
                  </button>
                </div>
              </div>

              <!-- Info & Fasilitas Pendukung -->
              <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="label-md" class="font-label text-label-md px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue">Auditorium</span>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container">
                    <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span>
                    <span data-design-text-token="label-md" class="font-label text-label-md">Tersedia</span>
                  </span>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Auditorium K.H. Hasyim Asy&#39;ari</h1>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty">
                    Ruang pertemuan berkapasitas besar di UNIROW Tuban untuk seminar nasional, kuliah tamu, wisuda fakultas, serta agenda resmi organisasi kemahasiswaan. Penggunaan oleh Organisasi/UKM atau untuk acara skala auditorium wajib melampirkan surat pengantar yang ditandatangani.
                  </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                  <div class="flex items-center gap-gutter-sm p-gutter-sm rounded bg-background">
                    <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">location_on</span>
                    <div class="flex flex-col">
                      <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Lokasi Gedung &amp; Lantai</span>
                      <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Gedung Rektorat Lt. 3</span>
                    </div>
                  </div>
                  <div class="flex items-center gap-gutter-sm p-gutter-sm rounded bg-background">
                    <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">groups</span>
                    <div class="flex flex-col">
                      <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Kapasitas Maksimum</span>
                      <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">300 Orang</span>
                    </div>
                  </div>
                </div>

                <div class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                  <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Fasilitas Pendukung</h2>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-gutter-xs">
                    <div class="flex items-center gap-gutter-xs p-gutter-xs rounded border border-outline-variant">
                      <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">ac_unit</span>
                      <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">AC Sentral</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs p-gutter-xs rounded border border-outline-variant">
                      <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">videocam</span>
                      <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Proyektor Laser</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs p-gutter-xs rounded border border-outline-variant">
                      <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">speaker</span>
                      <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Audio Panggung</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs p-gutter-xs rounded border border-outline-variant">
                      <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">mic</span>
                      <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">2 Mic Nirkabel</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs p-gutter-xs rounded border border-outline-variant">
                      <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">wifi</span>
                      <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Wi-Fi Kampus</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs p-gutter-xs rounded border border-outline-variant">
                      <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">podium</span>
                      <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Podium Utama</span>
                    </div>
                  </div>
                </div>
              </article>
            </div>

            <!-- Kolom Kanan: Kalender Jadwal Penggunaan & CTA -->
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
              <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Kalender Jadwal Penggunaan</h2>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                    Pilih tanggal dan slot waktu untuk memeriksa ketersediaan ruangan.
                  </p>
                </div>

                <!-- Pilihan Tanggal -->
                <div class="flex flex-col gap-gutter-xs">
                  <label for="schedule-date" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Tanggal Penggunaan</label>
                  <select id="schedule-date" onchange="renderSlots()" class="w-full rounded border border-outline bg-surface px-gutter-sm py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="2026-12-30">Rabu, 30 Desember 2026</option>
                    <option value="2026-12-31">Kamis, 31 Desember 2026</option>
                    <option value="2027-01-04">Senin, 4 Januari 2027</option>
                  </select>
                </div>

                <!-- Legenda Status Jadwal -->
                <div class="flex flex-wrap items-center gap-gutter-sm p-gutter-sm rounded bg-background border border-outline-variant">
                  <span class="inline-flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-success" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface">Tersedia</span>
                  </span>
                  <span class="inline-flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-danger" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface">Sudah Disetujui</span>
                  </span>
                  <span class="inline-flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-outline" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface">Tidak Tersedia</span>
                  </span>
                </div>

                <!-- Daftar Slot Waktu -->
                <div id="slot-list" class="flex flex-col gap-gutter-xs"></div>

                <!-- Catatan Aturan Bisnis -->
                <div class="p-gutter-sm rounded bg-light-blue text-on-light-blue flex items-start gap-gutter-xs">
                  <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">info</span>
                  <p data-design-text-token="label-md" class="font-label text-label-md">
                    Permohonan yang masih berstatus Menunggu Persetujuan tidak mengunci jadwal ini sampai disetujui oleh Admin Sarpras.
                  </p>
                </div>

                <!-- Peringatan Bentrok -->
                <div id="conflict-alert" hidden role="alert" class="p-gutter-sm rounded bg-danger-container text-on-danger-container flex items-start gap-gutter-xs">
                  <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">warning</span>
                  <p id="conflict-alert-text" data-design-text-token="label-md" class="font-label text-label-md">
                    Slot waktu tersebut bertabrakan dengan reservasi yang sudah disetujui. Silakan pilih waktu lain yang berstatus Tersedia.
                  </p>
                </div>

                <!-- Slot Terpilih -->
                <div id="selected-slot-banner" hidden class="p-gutter-sm rounded bg-success-container text-on-success-container flex items-center justify-between gap-gutter-xs">
                  <span id="selected-slot-text" data-design-text-token="label-md" class="font-label text-label-md">Slot dipilih: 08:00 - 11:00 WIB</span>
                  <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                </div>

                <!-- Tombol Aksi Utama -->
                <a href="/form-reservasi-ruangan" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_available</span>
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">Reservasi Ruangan</span>
                </a>
              </section>
            </div>

          </section>

        </div>
      </main>

    </div>

    <!-- Bottom Navigation Mobile -->
    <nav aria-label="Navigasi bawah pengguna" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline-variant px-gutter-xs py-gutter-xs grid grid-cols-5">
      <a href="/dashboard-user" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dashboard</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Dashboard</span>
      </a>
      <a href="/katalog-fasilitas" aria-current="page" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-primary">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">domain</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Katalog</span>
      </a>
      <a href="/riwayat-permohonan" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">history</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Riwayat</span>
      </a>
      <a href="/notifikasi" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Notifikasi</span>
      </a>
      <a href="/profil-saya" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Profil</span>
      </a>
    </nav>

  </div>

  <script>
    var sidebarCollapsed = false;
    var SCHEDULES = {
      '2026-12-30': [
        { time: '07:30 - 10:30 WIB', status: 'approved', note: 'Disetujui · Yudisium Fakultas Teknik' },
        { time: '11:00 - 14:00 WIB', status: 'available', note: 'Tersedia (1 pengajuan menunggu persetujuan, belum terkunci)' },
        { time: '14:30 - 17:30 WIB', status: 'available', note: 'Tersedia untuk reservasi' },
        { time: '18:00 - 21:00 WIB', status: 'unavailable', note: 'Tidak tersedia · Pembersihan & cek audio rutin' }
      ],
      '2026-12-31': [
        { time: '08:00 - 12:00 WIB', status: 'available', note: 'Tersedia untuk reservasi' },
        { time: '13:00 - 17:00 WIB', status: 'approved', note: 'Disetujui · Rapat Koordinasi Akhir Tahun' },
        { time: '18:00 - 21:00 WIB', status: 'unavailable', note: 'Tidak tersedia · Jam operasional tutup' }
      ],
      '2027-01-04': [
        { time: '08:00 - 12:00 WIB', status: 'available', note: 'Tersedia untuk reservasi' },
        { time: '13:00 - 16:00 WIB', status: 'available', note: 'Tersedia untuk reservasi' }
      ]
    };

    function toggleSidebar() {
      sidebarCollapsed = !sidebarCollapsed;
      var aside = document.getElementById('user-sidebar');
      aside.classList.toggle('md:w-64', !sidebarCollapsed);
      aside.classList.toggle('md:w-20', sidebarCollapsed);
      aside.querySelectorAll('.sidebar-label').forEach(function(el) { el.hidden = sidebarCollapsed; });
    }

    function togglePopover(id) {
      var el = document.getElementById(id);
      el.hidden = !el.hidden;
    }

    function setRoomPhoto(src, alt) {
      var img = document.getElementById('main-room-photo');
      img.src = src;
      img.alt = alt;
    }

    function renderSlots() {
      var date = document.getElementById('schedule-date').value;
      var list = SCHEDULES[date] || [];
      document.getElementById('conflict-alert').hidden = true;
      document.getElementById('selected-slot-banner').hidden = true;

      var container = document.getElementById('slot-list');
      container.innerHTML = list.map(function(slot, idx) {
        var badge = '';
        var borderClass = 'border-outline-variant bg-surface hover:border-primary';
        if (slot.status === 'available') {
          badge = '<span class="px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">Tersedia</span>';
        } else if (slot.status === 'approved') {
          badge = '<span class="px-gutter-sm py-gutter-xs rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">Terjadwal</span>';
          borderClass = 'border-danger/30 bg-danger-container/20';
        } else {
          badge = '<span class="px-gutter-sm py-gutter-xs rounded-full bg-surface-container text-on-surface-variant font-label text-label-sm">Tidak Tersedia</span>';
          borderClass = 'border-outline-variant bg-surface-container/60';
        }
        return '<button type="button" onclick="selectSlot(\'' + date + '\',' + idx + ')" class="w-full text-left p-gutter-sm rounded border ' + borderClass + ' flex items-center justify-between gap-gutter-sm transition-colors duration-state-change">' +
          '<div class="flex flex-col gap-gutter-xs min-w-0">' +
            '<span data-design-text-token="label-lg" class="font-label text-label-lg text-navy tabular-nums">' + slot.time + '</span>' +
            '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + slot.note + '</span>' +
          '</div>' +
          badge +
        '</button>';
      }).join('');
    }

    function selectSlot(date, idx) {
      var slot = (SCHEDULES[date] || [])[idx];
      if (!slot) return;
      var conflict = document.getElementById('conflict-alert');
      var selected = document.getElementById('selected-slot-banner');
      if (slot.status === 'approved') {
        conflict.hidden = false;
        selected.hidden = true;
        document.getElementById('conflict-alert-text').textContent = 'Slot ' + slot.time + ' bertabrakan dengan reservasi yang sudah disetujui. Silakan pilih waktu lain yang tersedia.';
      } else if (slot.status === 'unavailable') {
        conflict.hidden = false;
        selected.hidden = true;
        document.getElementById('conflict-alert-text').textContent = 'Slot ' + slot.time + ' tidak tersedia untuk pemesanan. Silakan pilih slot waktu lain.';
      } else {
        conflict.hidden = true;
        selected.hidden = false;
        document.getElementById('selected-slot-text').textContent = 'Slot dipilih: ' + slot.time + ' (Siap diajukan)';
      }
    }

    renderSlots();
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
