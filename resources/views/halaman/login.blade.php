@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — SaprasROW UNIROW Tuban</title>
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

  <div class="min-h-[1024px] flex flex-col justify-between p-gutter-md lg:p-gutter-xl" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Header Ringkas Institusi -->
    <header class="max-w-5xl w-full mx-auto flex items-center justify-between gap-gutter-md">
      <a href="/" class="flex items-center gap-gutter-sm group">
        <div class="w-10 h-10 rounded bg-navy text-on-navy flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">apartment</span>
        </div>
        <div class="flex flex-col">
          <span data-design-text-token="title-lg" class="font-title text-title-lg text-navy group-hover:text-primary transition-colors">SaprasROW</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">UNIROW Tuban</span>
        </div>
      </a>
      <a href="/" class="inline-flex items-center gap-gutter-xs text-primary hover:underline">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span data-design-text-token="label-md" class="font-label text-label-md">Beranda Publik</span>
      </a>
    </header>

    <!-- Konten Utama Login -->
    <main class="max-w-5xl w-full mx-auto my-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">

      <!-- Panel Informasi Kampus (Desktop) -->
      <section class="hidden lg:flex lg:col-span-6 flex-col gap-gutter-lg pr-gutter-lg">
        <div class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-blue text-on-light-blue self-start">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm">Portal Terpadu Sarpras Kampus</span>
        </div>
        <div class="flex flex-col gap-gutter-sm">
          <h1 data-design-text-token="display-lg" class="font-display text-display-lg text-navy text-balance">
            Kelola Peminjaman Sarana &amp; Ruangan Kampus Secara Terintegrasi
          </h1>
          <p data-design-text-token="body-lg" class="font-body text-body-lg text-on-surface-variant text-pretty">
            Layanan resmi untuk mahasiswa, dosen, organisasi/UKM, dan Admin Sarpras Universitas PGRI Ronggolawe (UNIROW) Tuban.
          </p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-sm pt-gutter-sm">
          <div class="bg-surface border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm shadow-sm">
            <span class="material-symbols-outlined text-primary shrink-0" aria-hidden="true">meeting_room</span>
            <div class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Reservasi Ruangan Bebas Bentrok</span>
              <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Pantau jadwal aula, laboratorium, dan ruang rapat secara langsung sebelum mengajukan.</span>
            </div>
          </div>
          <div class="bg-surface border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm shadow-sm">
            <span class="material-symbols-outlined text-primary shrink-0" aria-hidden="true">qr_code_2</span>
            <div class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="title-md" class="font-title text-title-md text-navy">Pelacakan Inventaris &amp; QR Code</span>
              <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Pantau ketersediaan stok barang, serah terima, dan riwayat pengembalian dalam satu sistem.</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Kartu Formulir Masuk -->
      <section class="lg:col-span-6 w-full max-w-md mx-auto">
        <div class="bg-surface border border-outline-variant rounded-md p-gutter-lg lg:p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">

          <div class="flex flex-col gap-gutter-xs">
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-navy">Masuk ke SaprasROW</h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
              Gunakan akun kampus UNIROW Anda yang telah terverifikasi.
            </p>
          </div>

          <!-- Pengalih Pratinjau Peran (Simulasi Prototype) -->
          <div role="tablist" aria-label="Pilih jenis akun" class="grid grid-cols-2 gap-gutter-xs bg-surface-container p-gutter-xs rounded border border-outline-variant">
            <button type="button" role="tab" aria-selected="true" id="tab-user" onclick="selectRole(&#39;user&#39;)" class="px-gutter-sm py-gutter-xs rounded bg-surface text-navy shadow-sm">
              <span data-design-text-token="label-md" class="font-label text-label-md">User Kampus</span>
            </button>
            <button type="button" role="tab" aria-selected="false" id="tab-admin" onclick="selectRole(&#39;admin&#39;)" class="px-gutter-sm py-gutter-xs rounded text-on-surface-variant hover:text-navy">
              <span data-design-text-token="label-md" class="font-label text-label-md">Admin Sarpras</span>
            </button>
          </div>

          <!-- Alert Error Simulasi -->
          <div id="login-error-alert" hidden role="alert" class="bg-danger-container border border-danger/20 rounded p-gutter-sm flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-danger text-title-md shrink-0" aria-hidden="true">error</span>
            <span data-design-text-token="body-md" class="font-body text-body-md text-on-danger-container">Email atau kata sandi tidak sesuai. Periksa kembali kredensial Anda.</span>
          </div>

          <form method="POST" action="/login" class="flex flex-col gap-gutter-md">
@endverbatim
@csrf
@if (session('pesan'))
<p role="status" class="text-success">{{ session('pesan') }}</p>
@endif
@error('email')<p role="alert" class="text-error">{{ $message }}</p>@enderror
@verbatim
            <!-- COMPONENT: input-field-icon -->
            <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Email Kampus atau NIM/NIP</span>
              <div class="relative flex items-center">
                <span aria-hidden="true" class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3">mail</span>
                <input id="login-email" type="text" name="email" required placeholder="nama@unirow.ac.id" class="w-full rounded border border-outline bg-surface pl-10 pr-gutter-md py-gutter-sm text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
            </label>

            <!-- Kata Sandi -->
            <div class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm">
                <label for="login-password" data-design-text-token="label-md" class="font-label text-label-md text-on-surface">Kata Sandi</label>
                <a href="/kontak-bantuan" class="text-primary hover:underline">
                  <span data-design-text-token="label-md" class="font-label text-label-md">Lupa kata sandi?</span>
                </a>
              </div>
              <div class="relative flex items-center">
                <span aria-hidden="true" class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3">lock</span>
                <input id="login-password" type="password" name="password" required placeholder="Masukkan kata sandi" class="w-full rounded border border-outline bg-surface pl-10 pr-10 py-gutter-sm text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                <button type="button" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute right-2 p-gutter-xs text-on-surface-variant hover:text-on-surface">
                  <span id="password-eye-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                </button>
              </div>
            </div>

            <!-- COMPONENT: checkbox-standard -->
            <label data-component-id="checkbox-standard" data-component-type="checkbox" data-component-variant="standard" class="inline-flex items-center gap-gutter-sm cursor-pointer">
              <input type="checkbox" name="remember" checked class="rounded border-outline text-primary focus:ring-primary">
              <span data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ingat sesi masuk saya di perangkat ini</span>
            </label>

            <!-- COMPONENT: button-primary -->
            <button type="submit" id="login-submit-btn" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-md py-gutter-sm rounded shadow-sm hover:bg-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change">
              <span id="login-btn-label" data-design-text-token="label-lg" class="font-label text-label-lg">Masuk ke Dashboard User</span>
            </button>

            <button type="button" onclick="toggleErrorDemo()" class="text-center text-on-surface-variant hover:text-navy">
              <span data-design-text-token="label-sm" class="font-label text-label-sm">Simulasikan status gagal masuk</span>
            </button>
          </form>

          <div class="pt-gutter-md border-t border-outline-variant flex flex-col gap-gutter-xs text-center">
            <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant text-balance">
              Belum memiliki akun? <a href="/daftar" class="text-primary font-label hover:underline">Daftar Akun</a>
            </p>
            <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">
              Akun mahasiswa, dosen, dan UKM aktif setelah verifikasi NIM/NIP oleh Admin Sarpras.
            </p>
          </div>

        </div>
      </section>

    </main>

    <!-- Footer -->
    <footer class="max-w-5xl w-full mx-auto text-center">
      <p data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">
        © 2026 SaprasROW · Bagian Sarana dan Prasarana Universitas PGRI Ronggolawe (UNIROW) Tuban · Prototype UI/UX (data contoh).
      </p>
    </footer>

  </div>

  <script>
    var currentRole = 'user';

    function selectRole(role) {
      currentRole = role;
      var emailInput = document.getElementById('login-email');
      var tabUser = document.getElementById('tab-user');
      var tabAdmin = document.getElementById('tab-admin');
      var submitBtn = document.getElementById('login-submit-btn');
      var btnLabel = document.getElementById('login-btn-label');

      if (role === 'admin') {
        tabAdmin.className = 'px-gutter-sm py-gutter-xs rounded bg-surface text-navy shadow-sm';
        tabUser.className = 'px-gutter-sm py-gutter-xs rounded text-on-surface-variant hover:text-navy';
        tabAdmin.setAttribute('aria-selected', 'true');
        tabUser.setAttribute('aria-selected', 'false');
        btnLabel.textContent = 'Masuk sebagai Admin Sarpras';
      } else {
        tabUser.className = 'px-gutter-sm py-gutter-xs rounded bg-surface text-navy shadow-sm';
        tabAdmin.className = 'px-gutter-sm py-gutter-xs rounded text-on-surface-variant hover:text-navy';
        tabUser.setAttribute('aria-selected', 'true');
        tabAdmin.setAttribute('aria-selected', 'false');
        btnLabel.textContent = 'Masuk ke Dashboard User';
      }
      document.getElementById('login-error-alert').hidden = true;
    }

    function togglePassword() {
      var input = document.getElementById('login-password');
      var icon = document.getElementById('password-eye-icon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
      } else {
        input.type = 'password';
        icon.textContent = 'visibility';
      }
    }

    function toggleErrorDemo() {
      var alertEl = document.getElementById('login-error-alert');
      alertEl.hidden = !alertEl.hidden;
    }
  </script>


</body></html>
@endverbatim
