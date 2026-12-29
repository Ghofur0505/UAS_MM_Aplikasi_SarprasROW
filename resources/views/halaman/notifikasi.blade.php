@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifikasi — SaprasROW UNIROW Tuban</title>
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
          <a href="/katalog-fasilitas" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">domain</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Katalog Fasilitas</span>
          </a>
          <a href="/riwayat-permohonan" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">history</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Riwayat Peminjaman</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-light-blue text-on-light-blue tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">8</span>
            </span>
          </a>
          <a href="/notifikasi" aria-current="page" class="flex items-center justify-between gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-primary text-on-primary transition-colors duration-state-change">
            <span class="flex items-center gap-gutter-sm min-w-0">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">notifications</span>
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Notifikasi</span>
            </span>
            <span id="sidebar-unread-badge" data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-warning-container text-on-warning-container tabular-nums shrink-0">
              <span id="sidebar-unread-text" data-design-text-token="label-sm" class="font-label text-label-sm">4</span>
            </span>
          </a>
          <a href="/profil-saya" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Profil Saya</span>
          </a>
        </nav>
      </div>

      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>@verbatim</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">Prodi Teknik Informatika</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <div class="md:hidden w-8 h-8 rounded bg-navy text-on-navy flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">apartment</span>
          </div>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Beranda / Notifikasi</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Notifikasi</span>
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
                <a href="/riwayat-permohonan" data-design-text-token="body-md" class="font-body text-body-md text-on-surface block">Riwayat Permohonan</a>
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
        <div class="max-w-5xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <div class="flex flex-wrap items-center gap-gutter-sm">
                <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Pusat Notifikasi</h1>
                <span id="unread-pill" class="px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm tabular-nums">4 belum dibaca</span>
              </div>
              <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                Pembaruan status permohonan, persetujuan, pengingat jadwal, dan verifikasi pengembalian Anda.
              </p>
            </div>
            <button type="button" onclick="markAllRead()" class="inline-flex items-center justify-center gap-gutter-xs bg-surface text-primary border border-outline px-gutter-md py-gutter-sm rounded hover:bg-light-blue">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">done_all</span>
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Tandai Semua Dibaca</span>
            </button>
          </section>

          <!-- Filter Kategori -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-wrap gap-gutter-xs" id="notif-tabs"></section>

          <!-- Daftar Notifikasi -->
          <section id="notif-list" class="flex flex-col gap-gutter-sm"></section>

          <!-- Empty State -->
          <section id="notif-empty" hidden class="bg-surface border border-outline-variant rounded-md p-gutter-xl shadow-sm flex flex-col items-center text-center gap-gutter-sm">
            <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">notifications_off</span>
            <h2 data-design-text-token="title-md" class="font-title text-title-md text-navy">Tidak Ada Notifikasi</h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Semua pemberitahuan pada kategori ini sudah bersih.</p>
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
      <a href="/katalog-fasilitas" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">domain</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Katalog</span>
      </a>
      <a href="/riwayat-permohonan" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">history</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Riwayat</span>
      </a>
      <a href="/notifikasi" aria-current="page" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-primary">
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
    var activeCat = 'Semua';
    var CATEGORIES = ['Semua', 'Permohonan', 'Persetujuan', 'Peminjaman', 'Pengembalian', 'Pengingat', 'Keterlambatan'];

    var NOTIFS = [
      { id: 1, cat: 'Keterlambatan', title: 'Peminjaman telah melewati batas waktu (SPR-2026-00122)', body: 'Kamera DSLR Canon EOS jatuh tempo pada 27 Des 2026 pukul 16:00 WIB. Segera ajukan pengembalian.', time: '1 jam lalu', unread: true, href: '/peminjaman-aktif', cta: 'Lihat Peminjaman Aktif' },
      { id: 2, cat: 'Pengingat', title: 'Pengingat batas pengembalian Kursi Lipat Stainless', body: '50 unit kursi untuk Seminar Teknologi Informasi berakhir hari ini pukul 17:00 WIB.', time: '2 jam lalu', unread: true, href: '/ajukan-pengembalian', cta: 'Ajukan Pengembalian' },
      { id: 3, cat: 'Pengembalian', title: 'Pengajuan pengembalian RET-2026-0041 menunggu pemeriksaan admin', body: 'Stok akan diperbarui setelah Admin Sarpras menyelesaikan verifikasi kondisi barang.', time: '3 jam lalu', unread: true, href: '/konfirmasi-pengembalian', cta: 'Lihat Detail Pengembalian' },
      { id: 4, cat: 'Persetujuan', title: 'Permohonan SPR-2026-00125 telah disetujui', body: 'Auditorium UNIROW dan perlengkapan Seminar Teknologi Informasi siap digunakan sesuai jadwal.', time: '25 Des 2026', unread: true, href: '/detail-permohonan', cta: 'Lihat Detail Permohonan' },
      { id: 5, cat: 'Peminjaman', title: 'Barang dapat diambil sesuai jadwal (SPR-2026-00126)', body: 'Perlengkapan Praktikum Jaringan Komputer sudah disiapkan di Gudang Sarpras Gedung A.', time: '26 Des 2026', unread: false, href: '/detail-permohonan', cta: 'Lihat Detail Permohonan' },
      { id: 6, cat: 'Permohonan', title: 'Permohonan SPR-2026-00128 berhasil dikirim', body: 'Pengajuan Rapat Kerja HMTI Periode 2027 sedang menunggu pemeriksaan Admin Sarpras.', time: '27 Des 2026', unread: false, href: '/detail-permohonan', cta: 'Lihat Detail Permohonan' },
      { id: 7, cat: 'Persetujuan', title: 'Permohonan SPR-2026-00115 ditolak', body: 'Alasan: Ruang sedang digunakan untuk ujian akhir semester pada jam tersebut.', time: '14 Des 2026', unread: false, href: '/detail-permohonan', cta: 'Lihat Detail Permohonan' }
    ];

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

    function renderTabs() {
      document.getElementById('notif-tabs').innerHTML = CATEGORIES.map(function(cat) {
        var active = cat === activeCat;
        var cls = active ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:text-navy';
        return '<button type="button" onclick="setCat(\'' + cat + '\')" class="px-gutter-sm py-gutter-xs rounded font-label text-label-md ' + cls + '">' + cat + '</button>';
      }).join('');
    }

    function setCat(cat) {
      activeCat = cat;
      renderTabs();
      renderNotifs();
    }

    function updateUnreadCount() {
      var count = NOTIFS.filter(function(n) { return n.unread; }).length;
      document.getElementById('unread-pill').textContent = count + ' belum dibaca';
      document.getElementById('sidebar-unread-text').textContent = String(count);
    }

    function markRead(id) {
      var item = NOTIFS.find(function(n) { return n.id === id; });
      if (item) item.unread = false;
      updateUnreadCount();
      renderNotifs();
    }

    function markAllRead() {
      NOTIFS.forEach(function(n) { n.unread = false; });
      updateUnreadCount();
      renderNotifs();
    }

    function deleteNotif(id) {
      NOTIFS = NOTIFS.filter(function(n) { return n.id !== id; });
      updateUnreadCount();
      renderNotifs();
    }

    function renderNotifs() {
      var list = NOTIFS.filter(function(n) { return activeCat === 'Semua' || n.cat === activeCat; });
      var container = document.getElementById('notif-list');
      var empty = document.getElementById('notif-empty');
      if (list.length === 0) {
        container.innerHTML = '';
        empty.hidden = false;
        return;
      }
      empty.hidden = true;
      container.innerHTML = list.map(function(n) {
        var cardBg = n.unread ? 'bg-surface border-primary/40' : 'bg-surface border-outline-variant';
        var dot = n.unread ? '<span class="w-2 h-2 rounded-full bg-primary shrink-0" aria-hidden="true"></span>' : '';
        return '<article class="border rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-sm ' + cardBg + '">' +
          '<div class="flex flex-wrap items-center justify-between gap-gutter-xs">' +
            '<div class="flex items-center gap-gutter-xs">' +
              dot +
              '<span class="px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue font-label text-label-sm">' + n.cat + '</span>' +
              '<span class="font-label text-label-sm text-on-surface-variant tabular-nums">' + n.time + '</span>' +
            '</div>' +
            '<div class="flex items-center gap-gutter-xs">' +
              (n.unread ? '<button type="button" onclick="markRead(' + n.id + ')" class="font-label text-label-sm text-primary hover:underline">Tandai dibaca</button>' : '') +
              '<button type="button" onclick="deleteNotif(' + n.id + ')" aria-label="Hapus notifikasi" class="p-gutter-xs rounded text-on-surface-variant hover:text-danger hover:bg-danger-container">' +
                '<span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>' +
              '</button>' +
            '</div>' +
          '</div>' +
          '<div class="flex flex-col gap-gutter-xs">' +
            '<h2 class="font-title text-title-md text-navy">' + n.title + '</h2>' +
            '<p class="font-body text-body-md text-on-surface-variant">' + n.body + '</p>' +
          '</div>' +
          '<div>' +
            '<a href="' + n.href + '" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary hover:underline">' +
              '<span>' + n.cta + '</span>' +
              '<span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>' +
            '</a>' +
          '</div>' +
        '</article>';
      }).join('');
    }

    renderTabs();
    updateUnreadCount();
    renderNotifs();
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
