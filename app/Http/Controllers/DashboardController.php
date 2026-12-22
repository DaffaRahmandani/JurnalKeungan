<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JournalLine;
use App\Models\JournalHeader;
use App\Models\Account; // Tambahkan ini
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. FILTER PERIODE
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');

        $queryPeriod = JournalLine::whereHas('header', function($q) use ($startDate, $endDate) {
            $q->where('status', 'POSTED')
              ->whereBetween('transaction_date', [$startDate, $endDate]);
        });

        $queryAccumulated = JournalLine::whereHas('header', function($q) use ($endDate) {
            $q->where('status', 'POSTED')
              ->where('transaction_date', '<=', $endDate);
        });

        // 2. HITUNG LABA RUGI (Laba Bersih, Pendapatan, Beban)
        $totalPendapatan = (clone $queryPeriod)->whereHas('account', fn($q) => $q->where('type', 'Revenue'))->sum('credit');
        $totalBeban = (clone $queryPeriod)->whereHas('account', fn($q) => $q->where('type', 'Expense'))->sum('debit');
        $labaBersih = $totalPendapatan - $totalBeban;

        // 3. HITUNG NERACA (ASET, UTANG, MODAL)
        $totalAset = (clone $queryAccumulated)
            ->whereHas('account', fn($q) => $q->where('type', 'Asset'))
            ->sum(DB::raw('debit - credit'));

        $totalUtang = (clone $queryAccumulated)
            ->whereHas('account', fn($q) => $q->where('type', 'Liability'))
            ->sum(DB::raw('credit - debit'));

        $totalModal = (clone $queryAccumulated)
            ->whereHas('account', fn($q) => $q->where('type', 'Equity'))
            ->sum(DB::raw('credit - debit'));

        // 4. KPI & RASIO KEUANGAN
        $netProfitMargin = $totalPendapatan > 0 ? ($labaBersih / $totalPendapatan) * 100 : 0;
        $totalEkuitasReal = $totalModal + $labaBersih;
        $debtToEquity = $totalEkuitasReal > 0 ? ($totalUtang / $totalEkuitasReal) : 0;


        // 5. PERBAIKAN ASET & DATA PIE CHART
        $currentAssetAccountIds = Account::where('type', 'Asset')->where('code', 'LIKE', '1-1%')->pluck('id');
        $fixedAssetAccountIds = Account::where('type', 'Asset')->where('code', 'LIKE', '1-2%')->pluck('id');

        $totalAsetLancar = (clone $queryAccumulated)
            ->whereIn('account_id', $currentAssetAccountIds)
            ->sum(DB::raw('debit - credit'));

        $totalAsetTetap = (clone $queryAccumulated)
            ->whereIn('account_id', $fixedAssetAccountIds)
            ->sum(DB::raw('debit - credit'));

        $currentAssetPercentage = ($totalAset > 0)
            ? round(($totalAsetLancar / $totalAset) * 100)
            : 0;

        $pieChartData = [
            'labels' => ['Aset Lancar', 'Aset Tetap'],
            'series' => [
                $totalAsetLancar > 0 ? $totalAsetLancar : 0,
                $totalAsetTetap > 0 ? $totalAsetTetap : 0
            ]
        ];


        // 6. DATA CHART GRAFIK (6 BULAN TERAKHIR)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $income = JournalLine::whereHas('header', function($q) use ($month) {
                $q->where('status', 'POSTED')->whereMonth('transaction_date', $month->month)->whereYear('transaction_date', $month->year);
            })->whereHas('account', fn($q) => $q->where('type', 'Revenue'))->sum('credit');

            $expense = JournalLine::whereHas('header', function($q) use ($month) {
                $q->where('status', 'POSTED')->whereMonth('transaction_date', $month->month)->whereYear('transaction_date', $month->year);
            })->whereHas('account', fn($q) => $q->where('type', 'Expense'))->sum('debit');

            $chartData['labels'][] = $month->format('M Y');
            $chartData['income'][] = $income;
            $chartData['expense'][] = $expense;
        }

        // 7. TRANSAKSI TERAKHIR (Tabel Bawah)
        $transaksiTerbaru = JournalHeader::with(['lines.account'])
                            ->latest('transaction_date')
                            ->latest('id')
                            ->take(5)
                            ->get();

        // Kirim semua data ke View
        return view('dashboard', compact(
            'totalPendapatan',
            'totalBeban',
            'labaBersih',
            'totalAset',
            'totalUtang',
            'totalModal',
            'transaksiTerbaru',
            'startDate',
            'endDate',
            'netProfitMargin',
            'debtToEquity',
            'chartData',
            'currentAssetPercentage',
            'pieChartData'
        ));
    }
}
