@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- FILTER HEADER --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 transition-colors">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Laporan Laba Rugi</h1>
            <p class="text-gray-500 text-sm dark:text-slate-400">Analisa profitabilitas perusahaan berdasarkan periode.</p>
        </div>

        {{-- FORM FILTER PERIODE --}}
        <form action="{{ route('reports.income_statement') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-end">
            <div>
                <label class="text-xs text-gray-500 font-bold uppercase dark:text-slate-400">Dari</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="block w-32 text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="text-xs text-gray-500 font-bold uppercase dark:text-slate-400">Sampai</label>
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
            <h3 class="text-lg font-bold">Laporan Laba Rugi (Income Statement)</h3>
            <div class="flex items-center gap-3">
                 <p class="text-sm font-medium hidden md:block text-slate-600 dark:text-slate-300">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>

                 <a href="{{ route('reports.income_statement', ['export' => 'pdf', 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-sm font-medium transition flex items-center gap-1 shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a1 1 0 11-2 0 1 1 0 012 0z"/></svg>
                    Export PDF
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="table-responsive">
                <table class="w-full text-left border-collapse table-auto">

                    {{-- HEADER PENDAPATAN --}}
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold text-sm uppercase tracking-wider">
                            <th class="p-3 pl-4 w-[70%]">PENDAPATAN (REVENUE)</th>
                            <th class="p-3 w-[30%] text-right">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalPendapatanDisplay = 0; @endphp
                        @forelse($reports['Revenue'] as $item)
                            <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="p-3 pl-8 text-sm text-slate-700 dark:text-slate-300">{{ $item['name'] }}</td>
                                <td class="p-3 text-right text-sm font-mono text-green-700 dark:text-green-400">{{ number_format($item['saldo'], 0, ',', '.') }}</td>
                                @php $totalPendapatanDisplay += $item['saldo']; @endphp
                            </tr>
                        @empty
                            <tr><td colspan="2" class="p-3 text-center text-gray-400">Tidak ada data Pendapatan.</td></tr>
                        @endforelse

                        {{-- SUBTOTAL PENDAPATAN --}}
                        <tr class="bg-indigo-50 dark:bg-indigo-900/40 text-slate-900 dark:text-white font-extrabold border-t border-indigo-200 dark:border-indigo-700">
                            <td class="p-3 pl-4">TOTAL PENDAPATAN</td>
                            <td class="p-3 text-right font-mono">{{ number_format($totalPendapatanDisplay, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>

                    {{-- HEADER BEBAN --}}
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold text-sm uppercase tracking-wider mt-4">
                            <th class="p-3 pl-4 w-[70%] pt-6">BEBAN (EXPENSE)</th>
                            <th class="p-3 w-[30%] text-right pt-6">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalBebanDisplay = 0; @endphp
                        @forelse($reports['Expense'] as $item)
                            <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="p-3 pl-8 text-sm text-slate-700 dark:text-slate-300">{{ $item['name'] }}</td>
                                <td class="p-3 text-right text-sm font-mono text-red-600 dark:text-red-400">({{ number_format($item['saldo'], 0, ',', '.') }})</td>
                                @php $totalBebanDisplay += $item['saldo']; @endphp
                            </tr>
                        @empty
                            <tr><td colspan="2" class="p-3 text-center text-gray-400">Tidak ada data Beban.</td></tr>
                        @endforelse

                        {{-- SUBTOTAL BEBAN --}}
                        <tr class="bg-indigo-50 dark:bg-indigo-900/40 text-slate-900 dark:text-white font-extrabold border-t border-indigo-200 dark:border-indigo-700">
                            <td class="p-3 pl-4">TOTAL BEBAN</td>
                            <td class="p-3 text-right font-mono text-red-600 dark:text-red-400">({{ number_format($totalBebanDisplay, 0, ',', '.') }})</td>
                        </tr>
                    </tbody>

                    {{-- LABA BERSIH (Final Highlight) --}}
                    <tfoot>
                        <tr>
                            <td colspan="2" class="p-0">
                                <table class="w-full">
                                    <tr class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-lg transition-colors shadow-xl">
                                        <td style="width: 70%;" class="p-4 pl-4 uppercase">LABA BERSIH / RUGI BERSIH</td>
                                        <td style="width: 30%;" class="p-4 text-right font-mono">
                                            {{ number_format($labaBersih, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
