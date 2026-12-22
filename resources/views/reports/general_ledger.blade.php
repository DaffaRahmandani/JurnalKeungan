@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Tombol Navigasi --}}
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('reports.general_ledger.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 transition flex items-center gap-2 font-medium text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Filter
        </a>
        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-sm font-medium transition flex items-center gap-1 shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
            Export PDF
        </button>
    </div>

    {{-- Kartu Laporan Utama (Mewah) --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">

        {{-- HEADER LAPORAN --}}
        <div class="px-6 py-4 bg-indigo-700 text-white dark:bg-slate-700/80 border-b border-gray-200 dark:border-slate-700">
            <h3 class="text-xl font-extrabold uppercase">Laporan Buku Besar</h3>
            <p class="text-xs font-medium mt-1">Akun: {{ $account->code }} - {{ $account->name }}</p>
            <p class="text-xs font-medium">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        </div>

        {{-- BODY TABEL --}}
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse table-auto">
                    <thead class="bg-slate-50 dark:bg-slate-700/50 text-slate-600 dark:text-slate-300 font-bold text-xs uppercase tracking-wider">
                        <tr>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">No. Jurnal</th>
                            <th class="p-3 w-1/3">Keterangan Transaksi</th>
                            <th class="p-3 text-right">Debet (Rp)</th>
                            <th class="p-3 text-right">Kredit (Rp)</th>
                            <th class="p-3 text-right bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400">Saldo Akhir (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>

                        {{-- 1. Saldo Awal (Highlight) --}}
                        <tr class="bg-slate-100 dark:bg-slate-700/70 font-semibold border-b border-slate-300 dark:border-slate-600">
                            <td class="p-3 pl-4 text-xs italic text-slate-500" colspan="3">SALDO AWAL (Sebelum {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }})</td>
                            <td colspan="2"></td>
                            <td class="p-3 text-right text-sm font-mono bg-indigo-50 dark:bg-indigo-900/30">
                                <strong>{{ number_format($beginningBalance, 2, ',', '.') }}</strong>
                            </td>
                        </tr>

                        {{-- 2. Data Transaksi --}}
                        @forelse($ledgerData as $data)
                            <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="p-3 text-xs text-slate-600 dark:text-slate-400">{{ \Carbon\Carbon::parse($data->date)->format('d M Y') }}</td>
                                <td class="p-3 text-sm font-medium text-indigo-600 dark:text-indigo-400">{{ $data->journal_number }}</td>
                                <td class="p-3 text-sm text-slate-800 dark:text-slate-300">{{ $data->description }}</td>
                                <td class="p-3 text-right text-sm font-mono text-emerald-600 dark:text-emerald-400">{{ number_format($data->debit, 2, ',', '.') }}</td>
                                <td class="p-3 text-right text-sm font-mono text-red-600 dark:text-red-400">{{ number_format($data->credit, 2, ',', '.') }}</td>
                                <td class="p-3 text-right text-sm font-mono bg-indigo-50/50 dark:bg-indigo-900/10">
                                    {{ number_format($data->balance, 2, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white dark:bg-slate-800"><td colspan="6" class="text-center p-8 text-gray-400">Tidak ada mutasi akun dalam periode ini.</td></tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        {{-- 3. Saldo Akhir Periode --}}
                        @php
                            $finalBalance = $ledgerData->isNotEmpty() ? $ledgerData->last()->balance : $beginningBalance;
                        @endphp

                        <tr class="bg-indigo-700 text-white font-extrabold text-lg shadow-xl">
                            <th colspan="5" class="p-4 text-right">SALDO AKHIR PERIODE ({{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})</th>
                            <th class="p-4 text-right font-mono">
                                {{ number_format($finalBalance, 2, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
