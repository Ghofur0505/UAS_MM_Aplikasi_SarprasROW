@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jadwal Fasilitas — SaprasROW UNIROW Tuban</title>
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
          <a href="/jadwal-fasilitas" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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
          <span data-design-text-token="label-lg" class="font-label text-label-lg">BS</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">Budi Santoso</span>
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
          <div class="flex flex-col min-w-0">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Manajemen Jadwal</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Jadwal Fasilitas Kampus</span>
          </div>
        </div>
        <a href="/pengaturan-ketersediaan-fasilitas" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">tune</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Atur Ketersediaan</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24"><div class="flex justify-end mb-4"><a href="/kalender-kegiatan-peminjaman" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded shadow-sm hover:bg-navy">Kalender Kegiatan &amp; Peminjaman →</a></div>
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Jadwal Penggunaan Ruang &amp; Fasilitas UNIROW</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Pantau pemakaian ruang kelas, aula, laboratorium, ruang rapat, dan lapangan dalam tampilan harian, mingguan, bulanan, maupun daftar pemakaian.
            </p>
          </section>

          <!-- Mode Tampilan & Filter Fasilitas -->
          <section class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex flex-wrap gap-gutter-xs">
              <button type="button" onclick="setCalView(&#39;Daftar&#39;)" data-cv="Daftar" class="cv-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Daftar Pemakaian</span></button>
              <button type="button" onclick="setCalView(&#39;Harian&#39;)" data-cv="Harian" class="cv-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Harian</span></button>
              <button type="button" onclick="setCalView(&#39;Mingguan&#39;)" data-cv="Mingguan" class="cv-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Mingguan</span></button>
              <button type="button" onclick="setCalView(&#39;Bulanan&#39;)" data-cv="Bulanan" class="cv-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Bulanan</span></button>
            </div>
            <select id="fac-filter" onchange="renderFac()" class="rounded border border-outline bg-surface text-body-md text-on-surface px-gutter-sm py-gutter-xs">
              <option value="Semua">Semua Fasilitas</option>
              <option value="Aula">Aula</option>
              <option value="Ruang Kelas">Ruang Kelas</option>
              <option value="Laboratorium">Laboratorium</option>
              <option value="Ruang Rapat">Ruang Rapat</option>
              <option value="Lapangan">Lapangan</option>
            </select>
          </section>

          <!-- Legenda Status -->
          <section class="flex flex-wrap items-center gap-gutter-sm bg-surface border border-outline-variant rounded-md p-gutter-sm">
            <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-surface-container text-on-surface font-label text-label-sm">Tersedia</span>
            <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Menunggu Persetujuan</span>
            <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Disetujui</span>
            <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-primary text-on-primary font-label text-label-sm">Sedang Digunakan</span>
            <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span>
            <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">Dibatalkan</span>
          </section>

          <!-- Panel Kalender Ringkas (untuk Harian/Mingguan/Bulanan) -->
          <section id="cal-grid-wrap" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
            <span id="cal-grid-title" data-design-text-token="title-md" class="font-title text-title-md text-navy"></span>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter-sm" id="cal-grid-items"></div>
          </section>

          <!-- Tabel Daftar Pemakaian Desktop -->
          <section class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Fasilitas</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Peminjam</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kegiatan</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tanggal</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Jam</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="fac-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Agenda Mobile -->
          <section id="fac-cards" class="md:hidden flex flex-col gap-gutter-sm"></section>

        </div>
      </main>
    </div>
  </div>

  <script>
    var facRows = [
      { fas: 'Aula UNIROW', kat: 'Aula', pem: 'UKM Seni & Teknologi', keg: 'Seminar Teknologi Informasi', tgl: '28 Des 2026', jam: '08:00 – 12:00', st: 'Sedang Digunakan' },
      { fas: 'Ruang Kelas A101', kat: 'Ruang Kelas', pem: 'Dr. Ahmad Fauzi', keg: 'Perkuliahan Algoritma Lanjut', tgl: '28 Des 2026', jam: '13:00 – 15:30', st: 'Disetujui' },
      { fas: 'Laboratorium Komputer', kat: 'Laboratorium', pem: 'Andi Pratama (HIMATIF)', keg: 'Praktikum Jaringan Komputer', tgl: '29 Des 2026', jam: '09:00 – 11:30', st: 'Disetujui' },
      { fas: 'Lapangan UNIROW', kat: 'Lapangan', pem: 'UKM Futsal UNIROW', keg: 'Kegiatan UKM Latihan Rutin', tgl: '29 Des 2026', jam: '15:30 – 17:30', st: 'Menunggu Persetujuan' },
      { fas: 'Ruang Rapat Rektorat', kat: 'Ruang Rapat', pem: 'Biro Akademik', keg: 'Rapat Evaluasi Semester', tgl: '27 Des 2026', jam: '09:00 – 11:00', st: 'Selesai' },
      { fas: 'Ruang Kelas B204', kat: 'Ruang Kelas', pem: 'Siti Rahmawati', keg: 'Diskusi Kelompok Matematika', tgl: '30 Des 2026', jam: '10:00 – 12:00', st: 'Dibatalkan' }
    ];

    function facBadge(st) {
      if (st === 'Sedang Digunakan') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-primary text-on-primary font-label text-label-sm">Sedang Digunakan</span>';
      if (st === 'Disetujui') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Disetujui</span>';
      if (st === 'Menunggu Persetujuan') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Menunggu Persetujuan</span>';
      if (st === 'Selesai') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span>';
      return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">Dibatalkan</span>';
    }

    function setCalView(v) {
      document.querySelectorAll('.cv-btn').forEach(function (b) {
        var on = b.getAttribute('data-cv') === v;
        b.className = 'cv-btn px-gutter-md py-gutter-xs rounded-full ' + (on ? 'bg-navy text-on-navy' : 'bg-surface border border-outline text-on-surface');
      });
      var wrap = document.getElementById('cal-grid-wrap');
      if (v === 'Daftar') {
        wrap.hidden = true;
      } else {
        wrap.hidden = false;
        document.getElementById('cal-grid-title').textContent = 'Tampilan Kalender ' + v + ' — Desember 2026';
        document.getElementById('cal-grid-items').innerHTML = facRows.slice(0, 4).map(function (r) {
          return '<div class="p-gutter-sm rounded border border-outline-variant bg-background flex flex-col gap-1">' +
            '<span data-design-text-token="label-sm" class="font-label text-label-sm text-primary tabular-nums">' + r.tgl + ' · ' + r.jam + '</span>' +
            '<span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + r.fas + '</span>' +
            '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + r.keg + '</span>' +
          '</div>';
        }).join('');
      }
    }

    function renderFac() {
      var f = document.getElementById('fac-filter').value;
      var list = facRows.filter(function (r) { return f === 'Semua' || r.kat === f; });

      document.getElementById('fac-tbody').innerHTML = list.map(function (r) {
        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-sm py-gutter-sm"><div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + r.fas + '</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + r.kat + '</span></div></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + r.pem + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + r.keg + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy tabular-nums">' + r.tgl + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + r.jam + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + facBadge(r.st) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><a href="/pengaturan-ketersediaan-fasilitas" class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Atur</span></a></td>' +
        '</tr>';
      }).join('');

      document.getElementById('fac-cards').innerHTML = list.map(function (r) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">' + r.tgl + ' · ' + r.jam + '</span>' + facBadge(r.st) + '</div>' +
          '<span data-design-text-token="title-md" class="font-title text-title-md text-navy">' + r.fas + '</span>' +
          '<span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + r.keg + ' (' + r.pem + ')</span>' +
        '</article>';
      }).join('');
    }

    function toggleAdminSidebar() {
      var aside = document.getElementById('admin-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      var collapsed = aside.classList.contains('md:w-20');
      if (collapsed) {
        aside.classList.remove('md:w-20'); aside.classList.add('md:w-64');
        labels.forEach(function (el) { el.classList.remove('hidden'); });
      } else {
        aside.classList.remove('md:w-64'); aside.classList.add('md:w-20');
        labels.forEach(function (el) { el.classList.add('hidden'); });
      }
    }

    renderFac();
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
