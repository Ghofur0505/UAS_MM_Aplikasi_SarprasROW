@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Akun Pengguna — SaprasROW UNIROW Tuban</title>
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
          <a href="/dashboard-manajemen-pengguna" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-primary text-on-primary">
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
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Admin Sarpras / Manajemen Pengguna</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Verifikasi Akun Pengguna</span>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Antrean Verifikasi Pendaftaran Akun</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Periksa kecocokan identitas NIM/NIP dan dokumen pendukung (KTM/SK Organisasi) sebelum menyetujui akses peminjaman (simulasi frontend).
            </p>
          </section>

          <!-- Tabel Desktop -->
          <section class="hidden md:block bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Pendaftar</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">NIM / NIP</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Jenis &amp; Prodi</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tgl Daftar</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Dokumen</span></th>
                  <th class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Status</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-right"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aksi</span></th>
                </tr>
              </thead>
              <tbody id="ver-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Kartu Mobile -->
          <section id="ver-cards" class="md:hidden flex flex-col gap-gutter-sm"></section>

        </div>
      </main>
    </div>
  </div>

  <!-- Modal Lihat Dokumen -->
  <dialog id="modal-dokumen" class="rounded-md border border-outline-variant bg-surface p-0 w-full max-w-md shadow-lg backdrop:bg-navy/50">
    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
        <span data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Pratinjau Dokumen Pendukung</span>
        <button type="button" onclick="document.getElementById(&#39;modal-dokumen&#39;).close()" aria-label="Tutup" class="p-gutter-xs rounded text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="p-gutter-md rounded border border-outline-variant bg-surface-container/60 flex flex-col items-center gap-gutter-xs text-center">
        <span class="material-symbols-outlined text-headline-lg text-primary" aria-hidden="true">badge</span>
        <span id="dok-nama" data-design-text-token="title-md" class="font-title text-title-md text-navy"></span>
        <span id="dok-file" data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant"></span>
      </div>
      <div class="flex justify-end">
        <button type="button" onclick="document.getElementById(&#39;modal-dokumen&#39;).close()" class="px-gutter-md py-gutter-xs rounded bg-navy text-on-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Tutup</span></button>
      </div>
    </div>
  </dialog>

  <!-- Modal Konfirmasi Verifikasi -->
  <dialog id="modal-konf-ver" class="rounded-md border border-outline-variant bg-surface p-0 w-full max-w-md shadow-lg backdrop:bg-navy/50">
    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
      <span id="kv-title" data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Konfirmasi Verifikasi</span>
      <p id="kv-desc" data-design-text-token="body-md" class="font-body text-body-md text-on-surface"></p>
      <div class="flex justify-end gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
        <button type="button" onclick="document.getElementById(&#39;modal-konf-ver&#39;).close()" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Batal</span></button>
        <button type="button" onclick="confirmVerAction()" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Konfirmasi</span></button>
      </div>
    </div>
  </dialog>

  <div id="ver-toast" hidden class="fixed bottom-4 right-4 z-30 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">check_circle</span>
    <span id="ver-toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    var queue = [
      { id: 'V1', nama: 'Siti Rahmawati', email: 'siti.rahma@unirow.ac.id', nim: '202201025', jenis: 'Mahasiswa', prodi: 'Pendidikan Matematika', tgl: '27 Des 2026', dok: 'KTM_202201025.jpg', status: 'Menunggu' },
      { id: 'V2', nama: 'Rendi Kurniawan', email: 'rendi.k@unirow.ac.id', nim: '202301088', jenis: 'Mahasiswa', prodi: 'Teknik Informatika', tgl: '27 Des 2026', dok: 'KTM_202301088.jpg', status: 'Menunggu' },
      { id: 'V3', nama: 'UKM Teater Kampus', email: 'teater@unirow.ac.id', nim: 'ORG-UKM-014', jenis: 'Organisasi/UKM', prodi: 'Kemahasiswaan', tgl: '26 Des 2026', dok: 'SK_Kepengurusan_2026.pdf', status: 'Menunggu' },
      { id: 'V4', nama: 'Dra. Ratna Sari, M.Pd', email: 'ratna.sari@unirow.ac.id', nim: '197803112005012001', jenis: 'Dosen', prodi: 'FKIP UNIROW', tgl: '25 Des 2026', dok: 'SK_Dosen_Tetap.pdf', status: 'Perbaikan' }
    ];
    var pendingTarget = null;
    var pendingAction = null;

    function verBadge(st) {
      if (st === 'Disetujui') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Disetujui</span>';
      if (st === 'Ditolak') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">Ditolak</span>';
      if (st === 'Perbaikan') return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Minta Perbaikan</span>';
      return '<span data-design-text-token="label-sm" class="inline-flex px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Menunggu</span>';
    }

    function openDok(id) {
      var item = queue.find(function (x) { return x.id === id; });
      if (!item) return;
      document.getElementById('dok-nama').textContent = item.nama + ' (' + item.nim + ')';
      document.getElementById('dok-file').textContent = 'Berkas lampiran: ' + item.dok;
      document.getElementById('modal-dokumen').showModal();
    }

    function askVer(id, act) {
      var item = queue.find(function (x) { return x.id === id; });
      if (!item) return;
      pendingTarget = item;
      pendingAction = act;
      document.getElementById('kv-title').textContent = act + ' Akun';
      document.getElementById('kv-desc').textContent = 'Apakah Anda yakin ingin melakukan aksi "' + act + '" untuk akun ' + item.nama + ' (' + item.nim + ')?';
      document.getElementById('modal-konf-ver').showModal();
    }

    function confirmVerAction() {
      if (!pendingTarget) return;
      pendingTarget.status = pendingAction === 'Setujui' ? 'Disetujui' : (pendingAction === 'Tolak' ? 'Ditolak' : 'Perbaikan');
      document.getElementById('modal-konf-ver').close();
      renderVer();
      var t = document.getElementById('ver-toast');
      document.getElementById('ver-toast-msg').textContent = 'Simulasi: Akun ' + pendingTarget.nama + ' berstatus ' + pendingTarget.status + '.';
      t.hidden = false;
      setTimeout(function () { t.hidden = true; }, 3200);
    }

    function renderVer() {
      document.getElementById('ver-tbody').innerHTML = queue.map(function (v) {
        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-sm py-gutter-sm"><div class="flex flex-col"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + v.nama + '</span><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + v.email + '</span></div></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + v.nim + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">' + v.jenis + ' · ' + v.prodi + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant tabular-nums">' + v.tgl + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm"><button type="button" onclick="openDok(\'' + v.id + '\')" class="px-gutter-xs py-1 rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-sm" class="font-label text-label-sm">Lihat Dokumen</span></button></td>' +
          '<td class="px-gutter-sm py-gutter-sm">' + verBadge(v.status) + '</td>' +
          '<td class="px-gutter-sm py-gutter-sm text-right"><div class="inline-flex items-center gap-1">' +
            '<button type="button" onclick="askVer(\'' + v.id + '\',\'Setujui\')" class="px-gutter-xs py-1 rounded bg-primary text-on-primary"><span data-design-text-token="label-sm" class="font-label text-label-sm">Setujui</span></button>' +
            '<button type="button" onclick="askVer(\'' + v.id + '\',\'Minta Perbaikan\')" class="px-gutter-xs py-1 rounded border border-outline text-navy"><span data-design-text-token="label-sm" class="font-label text-label-sm">Perbaiki</span></button>' +
            '<button type="button" onclick="askVer(\'' + v.id + '\',\'Tolak\')" class="px-gutter-xs py-1 rounded bg-danger-container text-on-danger-container"><span data-design-text-token="label-sm" class="font-label text-label-sm">Tolak</span></button>' +
          '</div></td>' +
        '</tr>';
      }).join('');

      document.getElementById('ver-cards').innerHTML = queue.map(function (v) {
        return '<article class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col gap-gutter-xs">' +
          '<div class="flex items-center justify-between"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-navy">' + v.nim + '</span>' + verBadge(v.status) + '</div>' +
          '<span data-design-text-token="title-md" class="font-title text-title-md text-navy">' + v.nama + '</span>' +
          '<span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">' + v.jenis + ' · ' + v.prodi + '</span>' +
          '<div class="flex items-center gap-gutter-xs pt-gutter-xs border-t border-outline-variant">' +
            '<button type="button" onclick="openDok(\'' + v.id + '\')" class="flex-1 px-gutter-sm py-gutter-xs rounded bg-light-blue text-on-light-blue"><span data-design-text-token="label-md" class="font-label text-label-md">Dokumen</span></button>' +
            '<button type="button" onclick="askVer(\'' + v.id + '\',\'Setujui\')" class="flex-1 px-gutter-sm py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Setujui</span></button>' +
          '</div>' +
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

    renderVer();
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
