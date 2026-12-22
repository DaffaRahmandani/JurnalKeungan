@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- FILTER HEADER (Hanya Tanggal Akhir) --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 transition-colors">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Laporan Neraca</h1>
            <p class="text-gray-500 text-sm dark:text-slate-400">Analisa posisi keuangan perusahaan pada tanggal tertentu.</p>
        </div>

        {{-- FORM FILTER TANGGAL AKHIR --}}
        <form action="{{ route('reports.balance_sheet') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-end">
            <div>
                <label class="text-xs text-gray-500 font-bold uppercase dark:text-slate-400">Per Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="block w-32 text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 transition">
                Filter
            </button>
        </form>
    </div>

    {{-- KARTU LAPORAN UTAMA --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-gray-200 dark:border-slate-700 overflow-hidden">

        <div class="px-6 py-4 bg-slate-100 dark:bg-slate-700/50 text-slate-800 dark:text-white border-b border-gray-200 dark:border-slate-700 flex justify-between items-center">
            <h3 class="text-lg font-bold">Laporan Neraca (Balance Sheet)</h3>
            <div class="flex items-center gap-3">
                 <p class="text-sm font-medium hidden md:block text-slate-600 dark:text-slate-300">Per Tanggal: {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>

                 <a href="{{ route('reports.balance_sheet', ['export' => 'pdf', 'end_date' => $endDate]) }}"
                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-sm font-medium transition flex items-center gap-1 shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a1 1 0 11-2 0 1 1 0 012 0z"/></svg>
                    Export PDF
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="flex flex-wrap -mx-3">

                {{-- KOLOM ASET (KIRI) --}}
                <div class="w-full md:w-1/2 px-3">
                    <table class="w-full text-left border-collapse table-auto">
                        <thead>
                            <tr class="bg-indigo-600 text-white font-extrabold text-md uppercase tracking-wider shadow-md">
                                <th class="p-3 pl-4 w-[70%]" colspan="2">ASET (ASSET)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $currentAssetTotal = 0; @endphp
                            @forelse($reports['Asset'] as $item)
                                <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                    <td style="width: 70%;" class="p-2 pl-6 text-sm text-slate-700 dark:text-slate-300">[{{ $item['code'] }}] {{ $item['name'] }}</td>
                                    <td style="width: 30%;" class="p-2 text-right text-sm font-mono text-indigo-700 dark:text-indigo-400">{{ number_format($item['saldo'], 0, ',', '.') }}</td>
                                    @php $currentAssetTotal += $item['saldo']; @endphp
                                </tr>
                            @empty
                                <tr><td colspan="2" class="p-2 text-center text-gray-400">Tidak ada data Aset.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-indigo-700 text-white font-extrabold text-lg shadow-xl">
                                <td class="p-3 pl-4">TOTAL ASET</td>
                                <td class="p-3 text-right font-mono">{{ number_format($totalAsset, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- KOLOM LIABILITAS & EKUITAS (KANAN) --}}
                <div class="w-full md:w-1/2 px-3 mt-6 md:mt-0">
                    <table class="w-full text-left border-collapse table-auto">

                        {{-- HEADER LIABILITAS --}}
                        <thead>
                            <tr class="bg-violet-600 text-white font-extrabold text-md uppercase tracking-wider shadow-md">
                                <th class="p-3 pl-4" colspan="2">LIABILITAS (KEWAJIBAN)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $currentLiabTotal = 0; @endphp
                            @forelse($reports['Liability'] as $item)
                                <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                    <td class="p-2 pl-6 text-sm text-slate-700 dark:text-slate-300">[{{ $item['code'] }}] {{ $item['name'] }}</td>
                                    <td class="p-2 text-right text-sm font-mono text-red-600 dark:text-red-400">{{ number_format($item['saldo'], 0, ',', '.') }}</td>
                                    @php $currentLiabTotal += $item['saldo']; @endphp
                                </tr>
                            @empty
                                <tr><td colspan="2" class="p-2 text-center text-gray-400">Tidak ada data Liabilitas.</td></tr>
                            @endforelse
                            <tr class="bg-violet-50 dark:bg-violet-900/30 text-slate-800 dark:text-white font-bold border-t border-violet-200 dark:border-violet-800">
                                <td class="p-2 pl-4">TOTAL LIABILITAS</td>
                                <td class="p-2 text-right font-mono">{{ number_format($totalLiability, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>

                        {{-- HEADER EKUITAS --}}
                        <thead>
                            <tr class="bg-violet-600 text-white font-extrabold text-md uppercase tracking-wider mt-4">
                                <th class="p-3 pl-4 pt-6" colspan="2">EKUITAS (MODAL)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $currentEquityTotal = 0; @endphp
                            @forelse($reports['Equity'] as $item)
                                <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                    <td class="p-2 pl-6 text-sm text-slate-700 dark:text-slate-300">[{{ $item['code'] }}] {{ $item['name'] }}</td>
                                    <td class="p-2 text-right text-sm font-mono">{{ number_format($item['saldo'], 0, ',', '.') }}</td>
                                    @php $currentEquityTotal += $item['saldo']; @endphp
                                </tr>
                            @empty
                                <tr><td colspan="2" class="p-2 text-center text-gray-400">Tidak ada data Modal.</td></tr>
                            @endforelse

                            {{-- LABA DITAHAN / LABA TAHUN BERJALAN --}}
                            <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="p-2 pl-6 text-sm italic text-slate-600 dark:text-slate-400">Laba Bersih Tahun Berjalan</td>
                                <td class="p-2 text-right text-sm font-mono text-emerald-600 dark:text-emerald-400">{{ number_format($labaBersihTahunBerjalan, 0, ',', '.') }}</td>
                            </tr>

                            <tr class="bg-violet-50 dark:bg-violet-900/30 text-slate-800 dark:text-white font-bold border-t border-violet-200 dark:border-violet-800">
                                <td class="p-2 pl-4">TOTAL EKUITAS</td>
                                <td class="p-2 text-right font-mono">{{ number_format($totalEquity, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="bg-violet-700 text-white font-extrabold text-lg shadow-xl">
                                @php
                                    $liabEquityTotal = $totalLiability + $totalEquity;
                                @endphp
                                <td class="p-3 pl-4 uppercase">TOTAL LIABILITAS & EKUITAS</td>
                                <td class="p-3 text-right font-mono">{{ number_format($liabEquityTotal, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- PEMBERITAHUAN NERACA TIDAK SEIMBANG --}}
            @if(abs($totalAsset - $liabEquityTotal) > 1)
                <div class="mt-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-400 rounded-lg shadow-sm font-semibold">
                    <p class="font-bold text-sm">PERINGATAN KRITIS: Neraca TIDAK SEIMBANG!</p>
                    <p class="text-xs">Total Aset (Rp {{ number_format($totalAsset, 0, ',', '.') }}) tidak sama dengan Total Liabilitas & Ekuitas (Rp {{ number_format($liabEquityTotal, 0, ',', '.') }}). Selisih: **Rp {{ number_format($totalAsset - $liabEquityTotal, 0, ',', '.') }}**</p>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
