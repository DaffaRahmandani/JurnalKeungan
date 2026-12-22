<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Pro - Enterprise System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class', // Wajib setting ini
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }
                }
            }
        }
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }

        /* Transisi halus saat ganti tema */
        html, body, div, section, nav, header { transition: background-color 0.3s ease, color 0.3s ease; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased dark:bg-slate-900 dark:text-slate-100"
      x-data="themeSwitcher()"
      x-init="initTheme()">

    {{-- MEMINDAHKAN x-data sidebarOpen ke ELEMEN INI --}}
    <div class="flex h-screen overflow-hidden bg-slate-50 dark:bg-slate-900 transition-colors duration-300"
         x-data="{ sidebarOpen: false }">

        {{-- OVERLAY MOBILE --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-gray-900 opacity-75 md:hidden transition-opacity duration-300">
        </div>

        <aside class="flex flex-col w-72 bg-slate-900 border-r border-slate-800 transition-transform duration-300 fixed md:relative z-50 h-full dark:bg-slate-950 dark:border-slate-900"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

            <div class="flex items-center h-20 px-6 bg-slate-900 border-b border-slate-800 shrink-0 dark:bg-slate-950 dark:border-slate-900">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 shadow-lg text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-white tracking-tight">Financial Pro</h1>
                        <p class="text-[10px] font-medium text-slate-400 uppercase tracking-widest">Enterprise</p>
                    </div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto sidebar-scroll py-6 px-4 space-y-8">

                <div>
                    <p class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Menu Utama</p>
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span class="font-medium text-sm">Dashboard</span>
                    </a>
                </div>

                <div>
                    <p class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Transaksi</p>
                    <a href="{{ route('jurnal.create') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('jurnal.create') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-medium text-sm">Input Jurnal</span>
                    </a>
                    <a href="{{ route('jurnal.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all group {{ request()->routeIs('jurnal.index') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span class="font-medium text-sm">Riwayat</span>
                    </a>
                </div>

                @php
                    // Cek apakah ada rute laporan yang aktif untuk membuka dropdown secara default
                    $isReportActive = request()->routeIs(['reports.*']);
                @endphp

                <div x-data="{ open: {{ $isReportActive ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg transition group"
                            :class="open || {{ $isReportActive ? 'true' : 'false' }} ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="font-medium text-sm">Laporan Keuangan</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div x-show="open" class="pl-11 pr-3 space-y-1 mt-1" x-cloak>

                        <a href="{{ route('reports.income_statement') }}"
                           class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('reports.income_statement') ? 'text-indigo-400 bg-slate-700' : 'text-slate-400 hover:text-white hover:bg-slate-700' }}">
                            Laba Rugi
                        </a>

                        <a href="{{ route('reports.balance_sheet') }}"
                           class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('reports.balance_sheet') ? 'text-indigo-400 bg-slate-700' : 'text-slate-400 hover:text-white hover:bg-slate-700' }}">
                            Neraca
                        </a>

                        {{-- NOTE: Arus Kas belum dibuat Controller-nya --}}
                        <a href="#" class="block px-3 py-2 rounded-md text-sm text-slate-500 hover:text-slate-300 hover:bg-slate-700/50 cursor-not-allowed">
                            Arus Kas (TODO)
                        </a>

                        <a href="{{ route('reports.general_ledger.index') }}"
                           class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('reports.general_ledger.*') ? 'text-indigo-400 bg-slate-700' : 'text-slate-400 hover:text-white hover:bg-slate-700' }}">
                            Buku Besar
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 p-4 bg-slate-900/50 dark:bg-slate-950">

                <div class="flex items-center justify-between mb-4 bg-slate-800/80 rounded-lg p-1 border border-slate-700/50">

                    <button @click="setTheme('light')"
                            :class="theme === 'light' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-700/50'"
                            class="flex-1 py-1.5 rounded-md transition-all duration-200 flex justify-center items-center group"
                            title="Mode Terang">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>

                    <button @click="setTheme('system')"
                            :class="theme === 'system' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-700/50'"
                            class="flex-1 py-1.5 rounded-md transition-all duration-200 flex justify-center items-center group"
                            title="Ikuti Sistem">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </button>

                    <button @click="setTheme('dark')"
                            :class="theme === 'dark' ? 'bg-slate-600 text-white shadow-sm ring-1 ring-slate-500' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-700/50'"
                            class="flex-1 py-1.5 rounded-md transition-all duration-200 flex justify-center items-center group"
                            title="Mode Gelap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-3 group">
                    <div class="relative">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-violet-600 flex items-center justify-center text-white font-bold text-sm shadow-md ring-2 ring-slate-800 group-hover:ring-indigo-500 transition-all">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-slate-900 rounded-full"></span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate group-hover:text-indigo-400 transition-colors">{{ Auth::user()->name ?? 'Admin User' }}</p>
                        <p class="text-[10px] text-slate-500 truncate">Administrator</p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="p-1.5 rounded-md text-slate-500 hover:text-red-400 hover:bg-red-950/30 transition-colors" title="Keluar Aplikasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F3F4F6] dark:bg-slate-900 transition-colors duration-300">

            <header class="bg-white border-b border-gray-200 h-16 flex items-center px-6 md:hidden justify-between shrink-0 dark:bg-slate-800 dark:border-slate-700">
                <div class="flex items-center gap-3">
                    {{-- TOMBOL TOGGLE DI HEADER (x-data sekarang ada di parent, jadi ini akan berfungsi) --}}
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-indigo-600 transition dark:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <span class="font-bold text-lg text-slate-800 dark:text-white">Financial Pro</span>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                @yield('content')
            </main>
        </div>

    </div>

    <script>
        function themeSwitcher() {
            return {
                theme: localStorage.getItem('theme') || 'system',
                initTheme() {
                    this.applyTheme();
                    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                        if(this.theme === 'system') this.applyTheme();
                    });
                },
                setTheme(val) {
                    this.theme = val;
                    localStorage.setItem('theme', val);
                    this.applyTheme();
                },
                applyTheme() {
                    const isDark = this.theme === 'dark' ||
                                     (this.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);

                    if (isDark) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                }
            }
        }
    </script>
</body>
</html>
