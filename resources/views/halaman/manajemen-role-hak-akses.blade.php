@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Role &amp; Hak Akses — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Manajemen Role &amp; Hak Akses</span>
          </div>
        </div>
        <button type="button" onclick="document.getElementById(&#39;modal-konf-role&#39;).showModal()" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Simpan Hak Akses</span>
        </button>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Matriks Role &amp; Hak Akses Modul</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Pilih peran untuk melihat dan menyesuaikan izin akses per modul. Pengguna hanya memperoleh menu sesuai perannya dalam simulasi prototype.
            </p>
          </section>

          <!-- Pilihan 7 Role -->
          <section class="flex flex-wrap gap-gutter-xs">
            <button type="button" onclick="selectRole(&#39;Super Admin&#39;)" data-role="Super Admin" class="role-btn px-gutter-md py-gutter-xs rounded-full bg-navy text-on-navy"><span data-design-text-token="label-md" class="font-label text-label-md">Super Admin</span></button>
            <button type="button" onclick="selectRole(&#39;Admin Sarpras&#39;)" data-role="Admin Sarpras" class="role-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Admin Sarpras</span></button>
            <button type="button" onclick="selectRole(&#39;Petugas Inventaris&#39;)" data-role="Petugas Inventaris" class="role-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Petugas Inventaris</span></button>
            <button type="button" onclick="selectRole(&#39;Petugas Pemeliharaan&#39;)" data-role="Petugas Pemeliharaan" class="role-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Petugas Pemeliharaan</span></button>
            <button type="button" onclick="selectRole(&#39;Mahasiswa&#39;)" data-role="Mahasiswa" class="role-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Mahasiswa</span></button>
            <button type="button" onclick="selectRole(&#39;Dosen&#39;)" data-role="Dosen" class="role-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Dosen</span></button>
            <button type="button" onclick="selectRole(&#39;Organisasi/UKM&#39;)" data-role="Organisasi/UKM" class="role-btn px-gutter-md py-gutter-xs rounded-full bg-surface border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Organisasi/UKM</span></button>
          </section>

          <!-- Tabel Matriks Desktop -->
          <section class="bg-surface border border-outline-variant rounded-md shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-outline-variant bg-surface-container/60">
                  <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Modul Sistem</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-center"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Lihat</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-center"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Tambah</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-center"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Edit</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-center"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Hapus</span></th>
                  <th class="px-gutter-sm py-gutter-sm text-center"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Verifikasi</span></th>
                </tr>
              </thead>
              <tbody id="role-tbody" class="divide-y divide-outline-variant"></tbody>
            </table>
          </section>

          <!-- Pratinjau Menu Sesuai Role -->
          <section class="bg-light-blue border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Simulasi Menu Aktif untuk Role: <span id="active-role-name">Super Admin</span></span>
            <span id="active-role-menus" data-design-text-token="body-md" class="font-body text-body-md text-on-light-blue"></span>
          </section>

        </div>
      </main>
    </div>
  </div>

  <!-- Modal Konfirmasi Simpan -->
  <dialog id="modal-konf-role" class="rounded-md border border-outline-variant bg-surface p-0 w-full max-w-md shadow-lg backdrop:bg-navy/50">
    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
      <span data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Konfirmasi Perubahan Hak Akses</span>
      <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Perubahan hak akses akan langsung memengaruhi visibilitas menu pada simulasi prototype untuk role <strong id="modal-role-label">Super Admin</strong>. Lanjutkan?</p>
      <div class="flex justify-end gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
        <button type="button" onclick="document.getElementById(&#39;modal-konf-role&#39;).close()" class="px-gutter-md py-gutter-xs rounded border border-outline text-on-surface"><span data-design-text-token="label-md" class="font-label text-label-md">Batal</span></button>
        <button type="button" onclick="simSimpanRole()" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Ya, Simpan</span></button>
      </div>
    </div>
  </dialog>

  <!-- Drawer Mobile Admin -->
  <dialog id="admin-mobile-drawer" class="m-0 p-0 bg-navy text-on-navy w-72 max-w-full min-h-[1024px] backdrop:bg-navy/50" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="p-gutter-md flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-navy">SaprasROW Admin</span>
        <button type="button" onclick="document.getElementById(&#39;admin-mobile-drawer&#39;).close()" aria-label="Tutup menu" class="p-gutter-xs rounded text-light-blue hover:bg-primary/20">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
        </button>
      </div>
      <nav aria-label="Menu mobile admin" class="flex flex-col gap-gutter-xs">
        <a href="/dashboard-manajemen-pengguna" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Pengguna</span></a>
        <a href="/daftar-pengguna" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Daftar Pengguna</span></a>
        <a href="/manajemen-role-hak-akses" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Role &amp; Hak Akses</span></a>
      </nav>
    </div>
  </dialog>

  <div id="role-toast" hidden class="fixed bottom-4 right-4 z-30 bg-navy text-on-navy px-gutter-md py-gutter-sm rounded-md shadow-lg flex items-center gap-gutter-sm max-w-sm">
    <span class="material-symbols-outlined text-title-md text-light-blue" aria-hidden="true">check_circle</span>
    <span id="role-toast-msg" data-design-text-token="label-md" class="font-label text-label-md"></span>
  </div>

  <script>
    var modules = ['Dashboard', 'Permohonan', 'Inventaris', 'Transaksi QR', 'Pengembalian', 'Pemeliharaan', 'Pengguna', 'Jadwal', 'Laporan', 'Pengaturan'];
    var rolePresets = {
      'Super Admin': [1,1,1,1,1,1,1,1,1,1],
      'Admin Sarpras': [1,1,1,1,1,1,1,1,1,0],
      'Petugas Inventaris': [1,0,1,1,1,0,0,0,1,0],
      'Petugas Pemeliharaan': [1,0,1,0,0,1,0,1,1,0],
      'Mahasiswa': [1,1,0,0,1,0,0,1,0,0],
      'Dosen': [1,1,0,0,1,0,0,1,0,0],
      'Organisasi/UKM': [1,1,0,0,1,0,0,1,0,0]
    };
    var currentRole = 'Super Admin';

    function selectRole(role) {
      currentRole = role;
      document.getElementById('active-role-name').textContent = role;
      document.getElementById('modal-role-label').textContent = role;
      document.querySelectorAll('.role-btn').forEach(function (b) {
        var on = b.getAttribute('data-role') === role;
        b.className = 'role-btn px-gutter-md py-gutter-xs rounded-full ' + (on ? 'bg-navy text-on-navy' : 'bg-surface border border-outline text-on-surface');
      });
      renderRoleTable();
    }

    function renderRoleTable() {
      var flags = rolePresets[currentRole];
      var isStaff = currentRole.indexOf('Admin') >= 0 || currentRole.indexOf('Petugas') >= 0;
      document.getElementById('role-tbody').innerHTML = modules.map(function (m, idx) {
        var on = flags[idx] === 1;
        var canWrite = on && isStaff;
        var canVerif = on && (currentRole === 'Super Admin' || currentRole === 'Admin Sarpras');
        return '<tr class="hover:bg-surface-container/40">' +
          '<td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">' + m + '</span></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-center"><input type="checkbox" ' + (on ? 'checked' : '') + ' class="rounded border-outline text-primary"></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-center"><input type="checkbox" ' + (on ? 'checked' : '') + ' class="rounded border-outline text-primary"></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-center"><input type="checkbox" ' + (canWrite ? 'checked' : '') + ' class="rounded border-outline text-primary"></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-center"><input type="checkbox" ' + (currentRole === 'Super Admin' ? 'checked' : '') + ' class="rounded border-outline text-primary"></td>' +
          '<td class="px-gutter-sm py-gutter-sm text-center"><input type="checkbox" ' + (canVerif ? 'checked' : '') + ' class="rounded border-outline text-primary"></td>' +
        '</tr>';
      }).join('');

      var activeList = modules.filter(function (_, idx) { return flags[idx] === 1; }).join(' · ');
      document.getElementById('active-role-menus').textContent = activeList;
    }

    function simSimpanRole() {
      document.getElementById('modal-konf-role').close();
      var t = document.getElementById('role-toast');
      document.getElementById('role-toast-msg').textContent = 'Simulasi: Hak akses role ' + currentRole + ' diperbarui.';
      t.hidden = false;
      setTimeout(function () { t.hidden = true; }, 3200);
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

    renderRoleTable();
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
