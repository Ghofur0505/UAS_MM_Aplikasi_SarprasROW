@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profil Saya — SaprasROW UNIROW Tuban</title>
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

    <!-- Sidebar User Desktop & Tablet -->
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
              <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Riwayat Permohonan</span>
            </span>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="sidebar-label inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-light-blue text-on-light-blue tabular-nums shrink-0">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">4</span>
            </span>
          </a>
          <a href="/peminjaman-aktif" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">assignment_turned_in</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Peminjaman Aktif</span>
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
          <a href="/profil-saya" aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-primary text-on-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Profil Saya</span>
          </a>
          @endverbatim
<form method="POST" action="/logout"><?php echo csrf_field(); ?>@verbatim<button type="submit" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-navy hover:bg-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">logout</span>
            <span data-design-text-token="label-lg" class="sidebar-label font-label text-label-lg">Keluar</span>
          </button></form>
        </nav>
      </div>

      <div class="pt-gutter-md border-t border-on-navy/20 flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">@endverbatim<?php if (auth()->user()->foto): ?><img src="<?php echo e(asset('storage/profil/'.auth()->user()->foto)); ?>" alt="Foto profil" class="w-full h-full rounded-full object-cover"><?php else: ?><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?><?php endif; ?>@verbatim</span>
        </div>
        <div class="sidebar-label flex flex-col min-w-0">
          <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-navy">@endverbatim<?php echo e(auth()->user()->name); ?>@verbatim</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-blue">@endverbatim<?php echo e(ucfirst(auth()->user()->jenis_pengguna)); ?>@verbatim · NIM @endverbatim<?php echo e(auth()->user()->nomor_identitas ?? '-'); ?>@verbatim</span>
        </div>
      </div>
    </aside>

    <!-- Kolom Kanan -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-sm flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="/profil-saya" aria-label="Kembali ke Profil Saya" class="p-gutter-xs rounded text-navy hover:bg-surface-container">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
          </a>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="hidden md:block font-label text-label-sm text-on-surface-variant">Profil Saya / Edit Profil</span>
            <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Edit Profil Saya</span>
          </div>
        </div>
        <a href="/profil-saya" class="px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
          <span data-design-text-token="label-md" class="font-label text-label-md">Kembali</span>
        </a>
      </header>

      <!-- Main Content -->
      <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl pb-24 md:pb-gutter-xl">@endverbatim
<?php if (session('pesan')): ?><p role="status" class="mb-4 rounded border border-primary p-3 text-primary"><?php echo e(session('pesan')); ?></p><?php endif; ?>
<?php if ($errors->any()): ?><p role="alert" class="mb-4 rounded border border-error p-3 text-error"><?php echo e($errors->first()); ?></p><?php endif; ?>
@verbatim
        <div class="max-w-4xl mx-auto flex flex-col gap-gutter-lg">

          <div id="edit-success-banner" hidden role="status" class="bg-success-container border border-success/20 rounded-md p-gutter-md flex items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-success" aria-hidden="true">check_circle</span>
              <p id="edit-success-text" data-design-text-token="body-md" class="font-body text-body-md text-on-success-container">Perubahan profil berhasil disimpan (simulasi frontend).</p>
            </div>
            <a href="/profil-saya" class="px-gutter-sm py-gutter-xs rounded bg-success text-on-primary">
              <span data-design-text-token="label-md" class="font-label text-label-md">Lihat Profil</span>
            </a>
          </div>

          <form id="profil-form" method="POST" action="/profil-saya" enctype="multipart/form-data" onsubmit="event.preventDefault(); document.getElementById(&#39;save-confirm-dialog&#39;).showModal();" class="flex flex-col gap-gutter-lg">@endverbatim<?php echo csrf_field(); ?>@verbatim

            <!-- Foto Profil -->
            <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
              <div class="flex items-center gap-gutter-md">
                <div class="w-16 h-16 rounded-full bg-light-blue text-on-light-blue flex items-center justify-center shrink-0">
                  <span data-design-text-token="headline-md" class="font-headline text-headline-md">@endverbatim<?php if (auth()->user()->foto): ?><img src="<?php echo e(asset('storage/profil/'.auth()->user()->foto)); ?>" alt="Foto profil" class="w-full h-full rounded-full object-cover"><?php else: ?><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?><?php endif; ?>@verbatim</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <h1 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Foto Profil Akun</h1>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Format JPG/PNG maksimal 2 MB (simulasi pratinjau).</p>
                </div>
              </div>
              <label class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-on-surface hover:bg-surface-container cursor-pointer self-start sm:self-center">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
                <span data-design-text-token="label-md" class="font-label text-label-md">Pilih Foto Baru</span>
                <input type="file" name="foto" accept="image/png,image/jpeg" class="hidden">
              </label>
            </section>

            <!-- Data Akademik (Dikunci) -->
            <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Identitas Akademik</h2>
                <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-surface-container text-on-surface-variant">
                  <span class="material-symbols-outlined text-label-md" aria-hidden="true">lock</span>
                  <span data-design-text-token="label-sm" class="font-label text-label-sm">Hanya Admin</span>
                </span>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">NIM / NIP</span>
                  <input type="text" value="@endverbatim<?php echo e(auth()->user()->nomor_identitas ?? '-'); ?>@verbatim" readonly class="rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-xs font-mono text-mono-sm text-on-surface-variant cursor-not-allowed">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Jenis Pengguna</span>
                  <input type="text" value="@endverbatim<?php echo e(ucfirst(auth()->user()->jenis_pengguna)); ?>@verbatim" readonly class="rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-xs text-body-md text-on-surface-variant cursor-not-allowed">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Fakultas</span>
                  <input type="text" value="@endverbatim<?php echo e(auth()->user()->fakultas ?? '-'); ?>@verbatim" readonly class="rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-xs text-body-md text-on-surface-variant cursor-not-allowed">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Program Studi</span>
                  <input type="text" value="@endverbatim<?php echo e(auth()->user()->program_studi ?? '-'); ?>@verbatim" readonly class="rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-xs text-body-md text-on-surface-variant cursor-not-allowed">
                </label>
              </div>
              <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">
                Perubahan NIM/NIP, Fakultas, atau Program Studi hanya dapat diajukan melalui Admin Sarpras UNIROW.
              </p>
            </section>

            <!-- Informasi Pribadi & Kontak -->
            <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">Informasi Pribadi &amp; Kontak</h2>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs md:col-span-2">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nama Lengkap</span>
                  <input id="inp-nama" type="text" name="name" value="@endverbatim<?php echo e(old('name', auth()->user()->name)); ?>@verbatim" required class="rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                </label>

                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                  <label for="inp-email" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Email Kampus</label>
                  <div class="flex flex-col sm:flex-row gap-gutter-sm">
                    <input id="inp-email" type="email" readonly value="@endverbatim<?php echo e(auth()->user()->email); ?>@verbatim" required class="flex-1 rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <button type="button" onclick="simulateEmailVerify()" class="px-gutter-md py-gutter-xs rounded border border-primary text-primary hover:bg-light-blue shrink-0">
                      <span data-design-text-token="label-md" class="font-label text-label-md">Simulasi Verifikasi Email</span>
                    </button>
                  </div>
                  <p id="email-verify-note" data-design-text-token="label-sm" class="font-label text-label-sm text-success">Status: Email saat ini terverifikasi.</p>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Nomor Telepon / WhatsApp</span>
                  <input id="inp-phone" type="tel" name="no_telepon" value="@endverbatim<?php echo e(old('no_telepon', auth()->user()->no_telepon)); ?>@verbatim" required class="rounded border border-outline bg-background px-gutter-md py-gutter-xs font-mono text-mono-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Alamat Domisili</span>
                  <input id="inp-alamat" type="text" name="alamat" value="@endverbatim<?php echo e(old('alamat', auth()->user()->alamat)); ?>@verbatim" required class="rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                </label>
              </div>
            </section>

            <!-- Ganti Kata Sandi (Opsional) -->
            <section class="bg-surface border border-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
              <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-navy border-b border-outline-variant pb-gutter-sm">Keamanan &amp; Ganti Kata Sandi (Opsional)</h2>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kata Sandi Saat Ini</span>
                  <input type="password" placeholder="Kosongkan jika tidak diubah" class="rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kata Sandi Baru</span>
                  <input type="password" placeholder="Minimal 8 karakter" class="rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Konfirmasi Sandi Baru</span>
                  <input type="password" placeholder="Ulangi kata sandi baru" class="rounded border border-outline bg-background px-gutter-md py-gutter-xs text-body-md text-on-surface">
                </label>
              </div>
            </section>

            <!-- Tombol Aksi -->
            <div class="flex flex-wrap items-center justify-end gap-gutter-sm">
              <a href="/profil-saya" class="px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Batal</span>
              </a>
              <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-primary text-on-primary shadow-sm hover:bg-navy">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Simpan Perubahan</span>
              </button>
            </div>

          </form>

        </div>
      </main>
    </div>

    <!-- Bottom Navigation Mobile -->
    <nav aria-label="Navigasi bawah pengguna" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline-variant px-gutter-xs py-gutter-xs grid grid-cols-5">
      <a href="/dashboard-user" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dashboard</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Beranda</span>
      </a>
      <a href="/katalog-fasilitas" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">domain</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Katalog</span>
      </a>
      <a href="/peminjaman-aktif" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">assignment_turned_in</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Pinjaman</span>
      </a>
      <a href="/notifikasi" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Notifikasi</span>
      </a>
      <a href="/profil-saya" aria-current="page" class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs text-primary">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm">Profil</span>
      </a>
    </nav>

  </div>

  <!-- Dialog Konfirmasi Simpan -->
  <dialog id="save-confirm-dialog" role="alertdialog" aria-labelledby="save-dialog-title" class="bg-surface text-on-surface rounded-md border border-outline-variant shadow-lg p-gutter-lg max-w-md w-full backdrop:bg-navy/40">
    <header class="mb-gutter-sm">
      <h2 id="save-dialog-title" data-design-text-token="title-lg" class="font-title text-title-lg text-navy">Simpan Perubahan Profil?</h2>
    </header>
    <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant mb-gutter-lg">
      Data pribadi dan kontak Anda akan diperbarui pada tampilan prototype SaprasROW.
    </p>
    <footer class="flex items-center justify-end gap-gutter-sm">
      <button type="button" onclick="document.getElementById(&#39;save-confirm-dialog&#39;).close()" class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-on-surface hover:bg-surface-container">
        <span data-design-text-token="label-md" class="font-label text-label-md">Batal</span>
      </button>
      <button type="button" onclick="confirmSave()" class="px-gutter-md py-gutter-sm rounded bg-primary text-on-primary hover:bg-navy">
        <span data-design-text-token="label-md" class="font-label text-label-md">Ya, Simpan</span>
      </button>
    </footer>
  </dialog>

  <script>
    var sidebarCollapsed = false;
    function toggleSidebar() {
      sidebarCollapsed = !sidebarCollapsed;
      var aside = document.getElementById('user-sidebar');
      var labels = aside.querySelectorAll('.sidebar-label');
      aside.classList.toggle('md:w-64', !sidebarCollapsed);
      aside.classList.toggle('md:w-20', sidebarCollapsed);
      labels.forEach(function(el) { el.hidden = sidebarCollapsed; });
    }
    function simulateEmailVerify() {
      var note = document.getElementById('email-verify-note');
      note.textContent = 'Simulasi: Tautan verifikasi email dikirim ke ' + document.getElementById('inp-email').value + ' (tidak mengirim email sungguhan).';
      note.className = 'font-label text-label-sm text-primary';
    }
    function showNotice(msg) {
      document.getElementById('edit-success-text').textContent = msg;
      document.getElementById('edit-success-banner').hidden = false;
    }
    function confirmSave() {
      document.getElementById('profil-form').submit();
    }
  </script>


</body></html>
@endverbatim
