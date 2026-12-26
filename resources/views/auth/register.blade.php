<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Jurnal Keuangan</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'accent': '#D97706',
                        'light-primary': '#004528',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#1B5E3C',
                        'light-on-primary-container': '#93D5AA',
                        'light-secondary-container': '#CBE7D1',
                        'light-on-secondary-container': '#1E3527',
                        'light-error': '#BA1A1A',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-surface': '#F8FAF5',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F2F4EF',
                        'light-surface-container': '#ECEFE9',
                        'light-on-surface': '#191C19',
                        'light-on-surface-variant': '#404942',
                        'light-outline': '#707971',
                        'light-outline-variant': '#BFC9C0',
                    },
                    borderRadius: {
                        'sm': '4px',
                        'DEFAULT': '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    fontFamily: {
                        'display': ['"Space Grotesk"', 'sans-serif'],
                        'headline': ['"Space Grotesk"', 'sans-serif'],
                        'title': ['"Instrument Sans"', 'sans-serif'],
                        'body': ['"Instrument Sans"', 'sans-serif'],
                        'label': ['"Instrument Sans"', 'sans-serif'],
                        'mono': ['"Space Mono"', 'monospace'],
                    },
                    transitionDuration: {
                        'state-change': '120ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">

    <main class="min-h-screen lg:h-screen lg:overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Column: Register Form -->
        <section class="lg:col-span-5 flex flex-col justify-between px-6 py-5 lg:px-10 xl:px-14 bg-light-surface lg:h-screen lg:overflow-y-auto">

            <!-- Brand Header -->
            <header class="shrink-0 flex items-center justify-between gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                    <span class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
                            <path d="M9 10h6"></path>
                            <path d="M9 14h4"></path>
                        </svg>
                    </span>
                    <span class="font-headline text-[17px] font-semibold text-light-on-surface tracking-tight">Jurnal Keuangan</span>
                </a>
                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-xs font-medium">
                    Akuntansi Modern
                </span>
            </header>

            <!-- Centered Form Container -->
            <div class="w-full max-w-sm mx-auto my-auto py-4 flex flex-col gap-3.5">

                <div class="flex flex-col gap-1">
                    <h1 class="font-headline text-2xl xl:text-[28px] xl:leading-[34px] font-bold tracking-tight text-light-on-surface text-balance">
                        Buat Akun Baru
                    </h1>
                    <p class="font-body text-sm text-light-on-surface-variant text-pretty">
                        Bergabunglah untuk mulai mencatat keuangan bisnis Anda.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="px-3 py-2.5 rounded-md bg-light-error-container text-light-on-error-container border border-light-error/20 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">error</span>
                        <span class="font-body text-xs">{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-3">
                    @csrf

                    <label class="flex flex-col gap-1 w-full">
                        <span class="font-label text-[13px] font-medium text-light-on-surface">Nama Lengkap</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none">person</span>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                autocomplete="name"
                                placeholder="Nama Anda"
                                required
                                class="w-full pl-9 pr-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-sm placeholder:text-light-on-surface-variant focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 transition-colors duration-state-change ease-state-change"
                            >
                        </div>
                    </label>

                    <label class="flex flex-col gap-1 w-full">
                        <span class="font-label text-[13px] font-medium text-light-on-surface">Alamat Email</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none">mail</span>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                inputmode="email"
                                autocomplete="email"
                                placeholder="nama@perusahaan.com"
                                required
                                class="w-full pl-9 pr-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-sm placeholder:text-light-on-surface-variant focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 transition-colors duration-state-change ease-state-change"
                            >
                        </div>
                    </label>

                    <label class="flex flex-col gap-1 w-full">
                        <span class="font-label text-[13px] font-medium text-light-on-surface">Kata Sandi</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none">lock</span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                required
                                class="w-full pl-9 pr-10 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-sm placeholder:text-light-on-surface-variant focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 transition-colors duration-state-change ease-state-change"
                            >
                            <button
                                type="button"
                                data-toggle-password="password"
                                aria-label="Tampilkan kata sandi"
                                class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change cursor-pointer absolute right-1.5"
                            >
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </label>

                    <label class="flex flex-col gap-1 w-full">
                        <span class="font-label text-[13px] font-medium text-light-on-surface">Ulangi Kata Sandi</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none">lock_reset</span>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Masukan ulang sandi"
                                required
                                class="w-full pl-9 pr-10 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-sm placeholder:text-light-on-surface-variant focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 transition-colors duration-state-change ease-state-change"
                            >
                            <button
                                type="button"
                                data-toggle-password="password_confirmation"
                                aria-label="Tampilkan ulangi kata sandi"
                                class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change cursor-pointer absolute right-1.5"
                            >
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </label>

                    <button
                        type="submit"
                        class="w-full mt-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-sm font-semibold shadow-sm hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer"
                    >
                        <span>Daftar Sekarang</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <p class="text-center font-body text-sm text-light-on-surface-variant">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-label font-semibold text-light-primary hover:underline ml-1">Masuk disini</a>
                </p>

            </div>

            <!-- Subtle Footer -->
            <footer class="shrink-0 flex items-center justify-between gap-3 text-light-on-surface-variant">
                <span class="font-body text-xs">© {{ date('Y') }} Jurnal Keuangan</span>
                <span class="font-body text-xs inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] text-light-primary" aria-hidden="true">lock</span>
                    Enkripsi SSL 256-bit
                </span>
            </footer>

        </section>

        <!-- Right Column: Showcase Card (Fits exact viewport height) -->
        <aside class="hidden lg:flex lg:col-span-7 p-4 lg:p-5 bg-light-surface h-screen">
            <div class="w-full h-full rounded-lg bg-light-surface-container-low border border-light-outline-variant p-6 xl:p-7 flex flex-col gap-4 overflow-hidden">

                <div class="shrink-0 flex flex-col gap-1 max-w-prose">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-accent" aria-hidden="true"></span>
                        <span class="font-label text-xs font-medium text-light-on-surface-variant">Mulai dalam Hitungan Menit</span>
                    </div>
                    <h2 class="font-headline text-xl xl:text-2xl font-semibold tracking-tight text-light-on-surface text-balance">
                        Satu tempat untuk semua catatan keuangan bisnis.
                    </h2>
                    <p class="font-body text-sm text-light-on-surface-variant text-pretty">
                        Buat akun gratis dan langsung susun laporan laba rugi serta pantau arus kas tanpa ribet.
                    </p>
                </div>

                <div class="relative flex-1 min-h-0 rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container">
                    <img
                        src="{{ asset('images/auth-illustration.png') }}"
                        alt="Ilustrasi ruang kerja keuangan modern dengan grafik arus kas dan catatan transaksi rapi"
                        class="absolute inset-0 w-full h-full object-cover"
                    >
                </div>

                <div class="shrink-0 grid grid-cols-3 gap-3 items-stretch">
                    <article class="p-3.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-1">
                        <div class="w-7 h-7 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center mb-0.5">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">sync_alt</span>
                        </div>
                        <h3 class="font-title text-sm font-semibold text-light-on-surface">Rekonsiliasi Otomatis</h3>
                        <p class="font-body text-xs leading-snug text-light-on-surface-variant">Mutasi bank tercatat rapi tanpa input ulang.</p>
                    </article>

                    <article class="p-3.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-1">
                        <div class="w-7 h-7 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center mb-0.5">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">monitoring</span>
                        </div>
                        <h3 class="font-title text-sm font-semibold text-light-on-surface">Laporan Real-time</h3>
                        <p class="font-body text-xs leading-snug text-light-on-surface-variant">Laba rugi dan arus kas siap dipantau kapan saja.</p>
                    </article>

                    <article class="p-3.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-1">
                        <div class="w-7 h-7 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center mb-0.5">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">storefront</span>
                        </div>
                        <h3 class="font-title text-sm font-semibold text-light-on-surface">Multi-Cabang</h3>
                        <p class="font-body text-xs leading-snug text-light-on-surface-variant">Pantau performa seluruh outlet dalam satu akun.</p>
                    </article>
                </div>

                <div class="shrink-0 flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-light-outline-variant">
                    <div class="inline-flex items-center gap-1.5 text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">verified_user</span>
                        <span class="font-body text-xs">Dipercaya oleh 12.000+ UMKM &amp; akuntan di Indonesia</span>
                    </div>
                    <span class="font-mono text-xs text-light-primary tabular-nums">99.9% Uptime</span>
                </div>

            </div>
        </aside>

    </main>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-toggle-password'));
                var icon = btn.querySelector('.material-symbols-outlined');
                if (!input || !icon) return;

                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.textContent = isPassword ? 'visibility_off' : 'visibility';
                btn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>

</body>
</html>