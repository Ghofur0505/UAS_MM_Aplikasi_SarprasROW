@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aktivitas Pengguna — SaprasROW UNIROW Tuban</title>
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
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Aktivitas Pengguna</span>
          </div>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <a href="/dashboard-manajemen-pengguna" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-navy hover:bg-light-blue">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span data-design-text-token="label-md" class="hidden sm:inline font-label text-label-md">Dashboard Pengguna</span>
          </a>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24">
        <div class="max-w-6xl mx-auto flex flex-col gap-gutter-lg">

          <section class="flex flex-col gap-gutter-xs">
            <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy text-balance">Log Aktivitas &amp; Jejak Audit Pengguna</h1>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
              Pantau riwayat login, pengajuan peminjaman, pembaruan jadwal, serta persetujuan admin secara kronologis pada sistem SaprasROW.
            </p>
          </section>

          <!-- Filter & Pencarian -->
          <section class="bg-surface border border-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col md:flex-row items-stretch md:items-center gap-gutter-sm">
            <div class="flex-1 flex items-center gap-gutter-xs border border-outline rounded px-gutter-sm py-gutter-xs bg-surface">
              <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">search</span>
              <input id="cari-log" type="search" oninput="filterLog()" placeholder="Cari nama pengguna, NIM/NIP, atau aktivitas..." class="w-full border-0 p-0 focus:ring-0 font-body text-body-md text-on-surface bg-transparent">
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <select id="filter-peran" onchange="filterLog()" aria-label="Filter peran pengguna" class="rounded border border-outline bg-surface text-on-surface px-gutter-sm py-gutter-xs font-label text-label-md">
                <option value="semua">Semua Peran</option>
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Dosen">Dosen</option>
                <option value="Organisasi">Organisasi / UKM</option>
                <option value="Admin">Admin Sarpras</option>
              </select>
              <select id="filter-jenis" onchange="filterLog()" aria-label="Filter jenis aktivitas" class="rounded border border-outline bg-surface text-on-surface px-gutter-sm py-gutter-xs font-label text-label-md">
                <option value="semua">Semua Jenis</option>
                <option value="Permohonan">Permohonan</option>
                <option value="Persetujuan">Persetujuan</option>
                <option value="Verifikasi">Verifikasi</option>
                <option value="Jadwal">Jadwal</option>
              </select>
            </div>
          </section>

          <!-- Tabel Log Desktop -->
          <section class="bg-surface border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                  <tr>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Waktu</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Pengguna</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Kategori</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Aktivitas</span></th>
                    <th class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-md" class="font-label text-label-md text-navy">Alamat IP</span></th>
                  </tr>
                </thead>
                <tbody id="tbody-log" class="divide-y divide-outline-variant">
                  <tr data-peran="Mahasiswa" data-jenis="Permohonan">
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026, 09:45</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Andi Pratama</span><br><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Mahasiswa · 202201001</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Permohonan</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Mengajukan peminjaman Proyektor Epson EB-X500</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">10.24.18.42</span></td>
                  </tr>
                  <tr data-peran="Admin" data-jenis="Persetujuan">
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026, 09:12</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Budi Santoso</span><br><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Admin Sarpras</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Persetujuan</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Menyetujui reservasi Lapangan UNIROW oleh UKM Futsal</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">10.24.1.10</span></td>
                  </tr>
                  <tr data-peran="Dosen" data-jenis="Jadwal">
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026, 08:20</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Dr. Ahmad Fauzi</span><br><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Dosen · Fakultas Teknik</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Jadwal</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Memperbarui jadwal kuliah di Ruang Kelas A101</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">10.24.12.77</span></td>
                  </tr>
                  <tr data-peran="Mahasiswa" data-jenis="Verifikasi">
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">27 Des 2026, 16:10</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Siti Rahmawati</span><br><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Mahasiswa · 202201025</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Verifikasi</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Mengunggah berkas KTM untuk verifikasi akun</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">10.24.19.105</span></td>
                  </tr>
                  <tr data-peran="Organisasi" data-jenis="Permohonan">
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">27 Des 2026, 14:05</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">UKM Futsal UNIROW</span><br><span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">Organisasi Kemahasiswaan</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Permohonan</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Mengajukan reservasi Lapangan UNIROW &amp; Sound System</span></td>
                    <td class="px-gutter-md py-gutter-sm"><span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-on-surface-variant">10.24.22.14</span></td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Kartu Mobile -->
            <div class="md:hidden divide-y divide-outline-variant">
              <div class="p-gutter-md flex flex-col gap-1">
                <div class="flex items-center justify-between">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Andi Pratama</span>
                  <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-light-blue text-on-light-blue font-label text-label-sm">Permohonan</span>
                </div>
                <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Mengajukan peminjaman Proyektor Epson EB-X500</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026, 09:45 · 10.24.18.42</span>
              </div>
              <div class="p-gutter-md flex flex-col gap-1">
                <div class="flex items-center justify-between">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-navy">Budi Santoso</span>
                  <span data-design-text-token="label-sm" class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Persetujuan</span>
                </div>
                <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface">Menyetujui reservasi Lapangan UNIROW oleh UKM Futsal</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant tabular-nums">28 Des 2026, 09:12 · 10.24.1.10</span>
              </div>
            </div>
          </section>

        </div>
      </main>
    </div>
  </div>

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
        <a href="/aktivitas-pengguna" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary"><span data-design-text-token="label-md" class="font-label text-label-md">Aktivitas Pengguna</span></a>
        <a href="/dashboard-laporan-analitik" class="px-gutter-md py-gutter-xs rounded text-on-navy hover:bg-primary/20"><span data-design-text-token="label-md" class="font-label text-label-md">Dashboard Laporan</span></a>
      </nav>
    </div>
  </dialog>

  <script>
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

    function filterLog() {
      var q = document.getElementById('cari-log').value.toLowerCase();
      var peran = document.getElementById('filter-peran').value;
      var jenis = document.getElementById('filter-jenis').value;
      var rows = document.querySelectorAll('#tbody-log tr');
      rows.forEach(function (row) {
        var text = row.textContent.toLowerCase();
        var matchQ = !q || text.indexOf(q) !== -1;
        var matchP = peran === 'semua' || row.getAttribute('data-peran') === peran;
        var matchJ = jenis === 'semua' || row.getAttribute('data-jenis') === jenis;
        row.hidden = !(matchQ && matchP && matchJ);
      });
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
