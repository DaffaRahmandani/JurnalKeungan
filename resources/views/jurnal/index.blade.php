@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ showImage: false, imageUrl: '' }">

    {{-- HEADER & TOMBOL INPUT (TETAP) --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Buku Jurnal Harian</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Rincian mutasi debit dan kredit per transaksi.</p>
        </div>
        <a href="{{ route('jurnal.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 shadow-lg shadow-indigo-500/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Input Transaksi
        </a>
    </div>

    {{-- FILTER & EXPORT ACTIONS (DIOPTIMALKAN UNTUK MOBILE) --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 p-4 mb-6 transition-colors">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">

            {{-- SEARCH BAR (Full width di Mobile) --}}
            <form action="{{ route('jurnal.index') }}" method="GET" class="w-full md:w-1/3">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No Jurnal, Keterangan, atau Proyek..."
                            class="w-full pl-10 pr-4 py-2 text-sm border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-indigo-500">
                    <button type="submit" class="absolute left-0 top-0 mt-2.5 ml-3 text-gray-400 dark:text-gray-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('jurnal.index') }}" class="absolute right-0 top-0 mt-2.5 mr-3 text-red-500 hover:text-red-700 transition" title="Clear Search">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>

            {{-- EXPORT BUTTONS (MENGGUNAKAN IKON GAYA FILE MODERN) --}}
            <div class="flex gap-3 w-full justify-between md:w-auto md:justify-start">
                <a href="{{ route('jurnal.export.excel', ['search' => request('search')]) }}" class="flex-1 md:flex-none px-3 py-2 text-xs font-bold rounded-lg text-white bg-green-600 hover:bg-green-700 transition flex items-center justify-center gap-1 shadow-md hover:shadow-lg transform hover:-translate-y-px">
                    {{-- IKON EXCEL BARU (Gaya Flat/Outline) --}}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m-9 1a2 2 0 01-2-2V7a2 2 0 012-2h12l4 4v11a2 2 0 01-2 2H5z"/>
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('jurnal.export.pdf', ['search' => request('search')]) }}" class="flex-1 md:flex-none px-3 py-2 text-xs font-bold rounded-lg text-white bg-red-600 hover:bg-red-700 transition flex items-center justify-center gap-1 shadow-md hover:shadow-lg transform hover:-translate-y-px">
                    {{-- IKON PDF BARU (Gaya Flat/Outline) --}}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m-9-6h3V8H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-3m-4-10l-4-4H5a2 2 0 00-2 2v2"/>
                    </svg>
                    Export PDF
                </a>
            </div>
        </div>
    </div>

    {{-- BAGIAN 1: TABLE (Desktop View) --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden transition-colors hidden md:block">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 dark:bg-slate-700 border-b border-gray-300 dark:border-slate-600 text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider w-32">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider w-48">No. Referensi & Bukti</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider min-w-[200px]">Keterangan / Akun</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider w-24">Dept.</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-right w-32">Debit</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-right w-32">Kredit</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider w-24">Proyek</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-center w-20">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-sm">
                    @forelse($journals as $jurnal)

                        <tr class="bg-slate-50 dark:bg-slate-800/50 border-t-4 border-white dark:border-slate-900 group">
                            <td class="px-4 py-3 font-bold text-slate-700 dark:text-slate-300 align-top border-b border-slate-100 dark:border-slate-700">
                                {{ \Carbon\Carbon::parse($jurnal->transaction_date)->format('d/m/Y') }}
                            </td>

                            <td class="px-4 py-3 font-bold text-indigo-600 dark:text-indigo-400 align-top border-b border-slate-100 dark:border-slate-700">
                                <div class="flex flex-col gap-2">
                                    <span>{{ $jurnal->journal_number }}</span>
                                    <span class="text-[10px] text-gray-400 font-normal">{{ $jurnal->reference_no ?? '-' }}</span>

                                    @if($jurnal->attachment)
                                        <div class="relative group w-16 h-16 cursor-pointer overflow-hidden rounded-lg border border-gray-300 dark:border-slate-600 shadow-sm"
                                            @click="showImage = true; imageUrl = '{{ asset('storage/' . $jurnal->attachment) }}'">

                                            <img src="{{ asset('storage/' . $jurnal->attachment) }}"
                                                class="w-full h-full object-cover hover:scale-110 transition-transform duration-300"
                                                alt="Bukti">

                                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">No File</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3 font-bold text-slate-800 dark:text-white align-top border-b border-slate-100 dark:border-slate-700">
                                {{ $jurnal->description }}
                                <div class="mt-1">
                                    <span class="text-[10px] bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300 px-1.5 py-0.5 rounded">
                                        {{ $jurnal->journal_type }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-xs text-slate-500 dark:text-slate-400 align-top border-b border-slate-100 dark:border-slate-700">
                                {{ $jurnal->department ?? '-' }}
                            </td>
                            <td class="px-4 py-3 border-b border-slate-100 dark:border-slate-700"></td>
                            <td class="px-4 py-3 border-b border-slate-100 dark:border-slate-700"></td>
                            <td class="px-4 py-3 text-xs text-slate-500 dark:text-slate-400 align-top border-b border-slate-100 dark:border-slate-700">
                                {{ $jurnal->project_name ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-center align-top border-b border-slate-100 dark:border-slate-700">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('jurnal.edit', $jurnal->id) }}" class="text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('jurnal.destroy', $jurnal->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        @foreach($jurnal->lines as $line)
                        <tr class="hover:bg-yellow-50 dark:hover:bg-slate-700/50 transition border-b border-gray-50 dark:border-slate-800 last:border-0">
                            <td colspan="2"></td>
                            <td class="px-4 py-1.5 pl-8 border-l-2 border-slate-100 dark:border-slate-700">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded">
                                        {{ $line->account->code ?? '0000' }}
                                    </span>
                                    <span class="text-slate-700 dark:text-slate-200 font-medium">{{ $line->account->name ?? 'Akun Terhapus' }}</span>
                                </div>
                                @if($line->line_description && $line->line_description != $jurnal->description)
                                    <div class="text-xs text-gray-400 dark:text-slate-500 italic ml-10 mt-0.5">- {{ $line->line_description }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-1.5 text-center text-gray-300 dark:text-slate-600 text-xs">-</td>
                            <td class="px-4 py-1.5 text-right font-mono text-slate-700 dark:text-slate-200 bg-emerald-50/20 dark:bg-emerald-900/10">
                                @if($line->debit > 0) {{ number_format($line->debit, 0, ',', '.') }} @endif
                            </td>
                            <td class="px-4 py-1.5 text-right font-mono text-slate-700 dark:text-slate-200 bg-rose-50/20 dark:bg-rose-900/10">
                                @if($line->credit > 0) {{ number_format($line->credit, 0, ',', '.') }} @endif
                            </td>
                            <td colspan="2"></td>
                        </tr>
                        @endforeach

                        <tr><td colspan="8" class="h-4 bg-transparent"></td></tr>

                    @empty
                        <tr><td colspan="8" class="px-6 py-12 text-center text-gray-400">Belum ada data transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800">
            {{ $journals->links() }}
        </div>
    </div>

    {{-- BAGIAN 2: LIST CARD (Mobile View) --}}
    <div class="md:hidden space-y-4">
        @forelse($journals as $jurnal)
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-md border border-gray-200 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/50 flex justify-between items-start">
                    <div>
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ \Carbon\Carbon::parse($jurnal->transaction_date)->format('d M Y') }}</span>
                        <p class="text-sm font-bold text-indigo-600 dark:text-indigo-400 mt-1">{{ $jurnal->journal_number }}</p>
                        <p class="text-sm font-semibold text-slate-800 dark:text-white mt-0.5">{{ $jurnal->description }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300 px-1.5 py-0.5 rounded">
                            {{ $jurnal->journal_type }}
                        </span>
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="p-1 rounded-full text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                            </button>
                            <div x-show="open" @click.outside="open = false" x-cloak
                                 class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white dark:bg-slate-900 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                <a href="{{ route('jurnal.edit', $jurnal->id) }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">Edit</a>
                                <form action="{{ route('jurnal.destroy', $jurnal->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-4">
                    <div class="grid grid-cols-2 text-xs mb-3 text-slate-500 dark:text-slate-400">
                        <span>Ref No: {{ $jurnal->reference_no ?? '-' }}</span>
                        <span class="text-right">Proyek: {{ $jurnal->project_name ?? '-' }}</span>
                    </div>

                    {{-- DETAIL AKUN --}}
                    <div class="space-y-1">
                        @foreach($jurnal->lines as $line)
                        <div class="flex justify-between items-start py-1.5 px-2 rounded-lg hover:bg-yellow-50 dark:hover:bg-slate-700/50 transition">
                            <div class="flex flex-col flex-1 pr-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded">
                                        {{ $line->account->code ?? '0000' }}
                                    </span>
                                    <span class="text-sm text-slate-700 dark:text-slate-200 font-medium leading-tight">{{ $line->account->name ?? 'Akun Terhapus' }}</span>
                                </div>
                                @if($line->line_description && $line->line_description != $jurnal->description)
                                    <div class="text-[11px] text-gray-400 dark:text-slate-500 italic ml-10 mt-0.5">- {{ $line->line_description }}</div>
                                @endif
                            </div>

                            <div class="flex-shrink-0 text-sm font-mono text-right w-[40%]">
                                <span class="block text-emerald-600 dark:text-emerald-400">
                                    @if($line->debit > 0) Rp {{ number_format($line->debit, 0, ',', '.') }} @else - @endif
                                </span>
                                <span class="block text-rose-600 dark:text-rose-400">
                                    @if($line->credit > 0) Rp {{ number_format($line->credit, 0, ',', '.') }} @else - @endif
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ATTACHMENT MOBILE --}}
                @if($jurnal->attachment)
                    <div class="p-4 pt-0">
                        <button @click="showImage = true; imageUrl = '{{ asset('storage/' . $jurnal->attachment) }}'"
                                class="w-full text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/30 py-2 rounded-lg flex items-center justify-center gap-1 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM12 17.25h.001M12 21.003h.001M21 12.003h.001M3 12.003h.001M18.75 5.25h.001M5.25 18.75h.001M17.657 6.343l.707-.707M6.343 17.657l.707.707M6.343 6.343l.707.707M17.657 17.657l.707-.707"></path></svg>
                            Lihat Bukti Lampiran
                        </button>
                    </div>
                @endif

            </div>
        @empty
            <div class="px-6 py-12 text-center text-gray-400 dark:text-slate-500">Belum ada data transaksi.</div>
        @endforelse

        {{-- PAGINATION MOBILE --}}
        <div class="pt-2">
             {{ $journals->links() }}
        </div>
    </div>


    {{-- MODAL IMAGE PREVIEW (TETAP SAMA) --}}
    <div x-show="showImage"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak>

        <div class="absolute inset-0" @click="showImage = false"></div>

        <div class="relative bg-white dark:bg-slate-900 rounded-lg shadow-2xl max-w-5xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 z-10">
                <h3 class="text-sm font-bold text-gray-700 dark:text-white">Preview Bukti Transaksi</h3>
                <button @click="showImage = false" class="text-gray-400 hover:text-red-500 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 overflow-auto bg-slate-100 dark:bg-black p-4 flex justify-center items-center">
                <img :src="imageUrl" class="max-w-full max-h-full object-contain shadow-lg rounded" alt="Bukti Transaksi">
            </div>
        </div>
    </div>

</div>
@endsection
