@verbatim
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun — SaprasROW UNIROW Tuban</title>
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
@endverbatim
  <main class="max-w-md mx-auto p-gutter-md flex flex-col gap-gutter-md">
    <h1 class="text-headline-lg text-navy">Daftar Akun SaprasROW</h1>
    <p class="text-body-md">Akun aktif setelah diverifikasi Admin Sarpras.</p>

    @if ($errors->any())
    <ul role="alert" class="bg-danger-container text-on-danger-container rounded p-gutter-sm text-body-md">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
    @endif

    <form method="POST" action="/daftar" class="bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
      @csrf
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Nama lengkap</span>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Email</span>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Jenis pengguna</span>
        <select name="jenis_pengguna" required class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
          @foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'tendik' => 'Tenaga Kependidikan', 'organisasi' => 'Organisasi/UKM'] as $nilai => $teks)
          <option value="{{ $nilai }}" @selected(old('jenis_pengguna') === $nilai)>{{ $teks }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">NIM / NIP / Nomor organisasi</span>
        <input type="text" name="nomor_identitas" value="{{ old('nomor_identitas') }}" required class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Nomor telepon</span>
        <input type="tel" name="no_telepon" value="{{ old('no_telepon') }}" required class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Fakultas (opsional)</span>
        <input type="text" name="fakultas" value="{{ old('fakultas') }}" class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Program studi (opsional)</span>
        <input type="text" name="program_studi" value="{{ old('program_studi') }}" class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Kata sandi (minimal 8 karakter)</span>
        <input type="password" name="password" required class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md">Ulangi kata sandi</span>
        <input type="password" name="password_confirmation" required class="w-full rounded border border-outline bg-surface px-gutter-md py-gutter-sm text-body-md">
      </label>
      <button type="submit" class="rounded bg-primary text-on-primary px-gutter-md py-gutter-sm">Daftar</button>
    </form>

    <p class="text-center text-body-md">Sudah punya akun? <a href="/login" class="text-primary hover:underline">Masuk</a></p>
  </main>
</body></html>
