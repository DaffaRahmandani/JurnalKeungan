@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- HEADER DAN FILTER (Responsive Flex) --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 transition-colors">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard Eksekutif</h1>
            <p class="text-gray-500 text-sm dark:text-slate-400">Analisa performa keuangan periode ini.</p>
        </div>

        {{-- FORM FILTER (Disusun Vertikal di Mobile, Horizontal di MD) --}}
        <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-end w-full md:w-auto">
            <div class="w-full sm:w-auto">
                <label class="text-xs text-gray-500 font-bold uppercase dark:text-slate-400">Dari</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="block w-full sm:w-32 text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="w-full sm:w-auto">
                <label class="text-xs text-gray-500 font-bold uppercase dark:text-slate-400">Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="block w-full sm:w-32 text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 transition w-full sm:w-auto">
                Filter
            </button>
        </form>
    </div>

    {{-- CARD KEY METRICS (Otomatis Susun Vertikal di Mobile) --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        {{-- Net Profit Margin --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm transition-colors">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase dark:text-slate-400">Net Profit Margin</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">{{ number_format($netProfitMargin, 1) }}%</h3>
                </div>
                <div class="p-2 bg-green-50 dark:bg-green-900/30 rounded-lg text-green-600 dark:text-green-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
            </div>
        </div>

        {{-- Debt to Equity --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm transition-colors">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase dark:text-slate-400">Debt to Equity</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">{{ number_format($debtToEquity, 2) }}x</h3>
                </div>
                <div class="p-2 bg-blue-50 dark:bg-blue-900/30 rounded-lg text-blue-600 dark:text-blue-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                </div>
            </div>
        </div>

        {{-- Total Aset & Current Asset Percentage --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm transition-colors">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase dark:text-slate-400">Total Aset</p>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mt-1">Rp {{ number_format($totalAset, 0, ',', '.') }}</h3>

                <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-1.5 mt-2 overflow-hidden">
                    <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $currentAssetPercentage ?? 0 }}%"></div>
                </div>

                <p class="text-[10px] text-gray-500 dark:text-slate-400 mt-1">
                    Aset Lancar: {{ $currentAssetPercentage ?? 0 }}% dari Total Aset
                </p>
            </div>
        </div>

        {{-- Laba Bersih --}}
        <div class="bg-slate-900 p-5 rounded-xl shadow-lg text-white dark:bg-indigo-900/70 transition-colors">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase dark:text-slate-300">Laba Bersih</p>
                <h3 class="text-2xl font-bold mt-1 dark:text-white">Rp {{ number_format($labaBersih, 0, ',', '.') }}</h3>
                <p class="text-xs text-gray-400 mt-2">{{ $labaBersih >= 0 ? 'Cashflow Positif' : 'Cashflow Negatif' }}</p>
            </div>
        </div>
    </div>

    {{-- CHART AREA (Kolom 1 akan menjadi 100% lebar di mobile) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        {{-- Tren Pendapatan & Beban (Mengambil 100% lebar di HP) --}}
        <div class="md:col-span-2 bg-white dark:bg-slate-800 p-6 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm transition-colors">
            <h3 class="font-bold text-gray-800 dark:text-white mb-4">Tren Pendapatan & Beban</h3>
            <div id="financeBarChart" style="min-height: 300px;"></div>
            {{-- [Image of Financial bar chart showing income and expense trends] --}}
        </div>

        {{-- Komposisi Total Aset (Mengambil 100% lebar di HP, berada di bawah bar chart) --}}
        <div class="md:col-span-1 bg-white dark:bg-slate-800 p-6 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm transition-colors">
            <h3 class="font-bold text-gray-800 dark:text-white mb-4">Komposisi Total Aset</h3>
            <div id="assetPieChart" style="min-height: 300px;"></div>
            {{-- [Image of Pie chart showing composition of total assets] --}}
        </div>

    </div>

    {{-- TABLE AKTIVITAS JURNAL TERAKHIR (Overflow-x di mobile) --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-colors">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-700/50">
            <h3 class="font-bold text-gray-800 dark:text-white">Aktivitas Jurnal Terakhir</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-500 dark:text-slate-400 text-xs uppercase tracking-wider dark:bg-slate-700/50">
                    <tr>
                        <th class="px-6 py-3 font-medium min-w-[100px]">Tanggal</th>
                        <th class="px-6 py-3 font-medium min-w-[120px]">No. Jurnal</th>
                        <th class="px-6 py-3 font-medium min-w-[200px]">Keterangan</th>
                        <th class="px-6 py-3 font-medium text-center min-w-[80px]">Status</th>
                        <th class="px-6 py-3 font-medium text-right min-w-[120px]">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                    @forelse($transaksiTerbaru as $trx)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-slate-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-xs font-medium text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 px-2 py-1 rounded border border-indigo-100 dark:border-indigo-900">{{ $trx->journal_number }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900 dark:text-white line-clamp-1">{{ $trx->description }}</p>
                            <span class="text-xs text-gray-400 dark:text-slate-500">{{ $trx->journal_type }}</span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">{{ $trx->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-right font-bold text-gray-800 dark:text-white whitespace-nowrap">
                            Rp {{ number_format($trx->lines->sum('debit'), 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400 dark:text-slate-500">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // SCRIPT 1: PIE CHART (Komposisi Aset)
        var pieOptions = {
            // FIX: Menggunakan ?? [0, 0] untuk mencegah error Undefined variable
            series: @json($pieChartData['series'] ?? [0, 0]),
            chart: { type: 'donut', height: 300 },
            labels: @json($pieChartData['labels'] ?? ['Aset Lancar', 'Aset Tetap']),
            colors: ['#4F46E5', '#10B981'],
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: { width: 200 },
                    legend: { position: 'bottom' }
                }
            }],
            tooltip: { y: { formatter: function (val) { return "Rp " + new Intl.NumberFormat('id-ID').format(val) } } }
        };

        // SCRIPT 2: BAR CHART (Tren Pendapatan & Beban)
        var barOptions = {
            // FIX: Menggunakan ?? [] untuk mencegah error Undefined variable
            series: [{ name: 'Pendapatan', data: @json($chartData['income'] ?? []) }, { name: 'Beban', data: @json($chartData['expense'] ?? []) }],
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            colors: ['#10B981', '#EF4444'],
            plotOptions: { bar: { horizontal: false, columnWidth: '55%', endingShape: 'rounded' } },
            dataLabels: { enabled: false },
            xaxis: { categories: @json($chartData['labels'] ?? []),
                        labels: { style: { colors: 'var(--text-color, #4B5563)' } }
                       },
            yaxis: { labels: { formatter: function (val) { return "Rp " + new Intl.NumberFormat('id-ID').format(val) },
                                style: { colors: 'var(--text-color, #4B5563)' } } },
            tooltip: { y: { formatter: function (val) { return "Rp " + new Intl.NumberFormat('id-ID').format(val) } } }
        };

        document.addEventListener('DOMContentLoaded', () => {
            const applyChartTheme = () => {
                const isDark = document.documentElement.classList.contains('dark');
                const textColor = isDark ? '#E2E8F0' : '#4B5563';

                // Update Bar Chart Colors
                barOptions.xaxis.labels.style.colors = textColor;
                barOptions.yaxis.labels.style.colors = textColor;

                // Render Bar Chart (ID: financeBarChart)
                const barChartElement = document.querySelector("#financeBarChart");
                if (barChartElement) {
                    barChartElement.innerHTML = '';
                    new ApexCharts(barChartElement, barOptions).render();
                }

                // Render Pie Chart (ID: assetPieChart)
                const pieChartElement = document.querySelector("#assetPieChart");
                if (pieChartElement) {
                    pieChartElement.innerHTML = '';
                    new ApexCharts(pieChartElement, pieOptions).render();
                }
            };

            applyChartTheme();
        });
    </script>
</div>
@endsection
