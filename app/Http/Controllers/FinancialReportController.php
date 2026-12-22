<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JournalLine;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinancialReportController extends Controller
{
    // === 1. LAPORAN LABA RUGI (INCOME STATEMENT) ===
    public function incomeStatement(Request $request)
    {
        // Filter periode (Default: Bulan ini)
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->toDateString();

        // Query dasar untuk periode laba rugi (hanya tipe Revenue dan Expense)
        $query = JournalLine::whereHas('header', function($q) use ($startDate, $endDate) {
            $q->where('status', 'POSTED')
              ->whereBetween('transaction_date', [$startDate, $endDate]);
        })->whereHas('account', function($q) {
            $q->whereIn('type', ['Revenue', 'Expense']);
        });

        // Ambil data Akun dengan mutasinya
        $mutasiData = $query
            ->with('account')
            ->select('account_id', DB::raw('SUM(debit) as total_debit'), DB::raw('SUM(credit) as total_credit'))
            ->groupBy('account_id')
            ->get();

        // Kelompokkan hasil
        $reports = [
            'Revenue' => [],
            'Expense' => [],
        ];

        $totalPendapatan = 0;
        $totalBeban = 0;

        foreach ($mutasiData as $data) {
            $type = $data->account->type;
            $saldo = ($type == 'Revenue' || $type == 'Equity' || $type == 'Liability')
                     ? ($data->total_credit - $data->total_debit)
                     : ($data->total_debit - $data->total_credit);

            if ($type == 'Revenue') {
                $reports['Revenue'][] = ['name' => $data->account->name, 'saldo' => $saldo];
                $totalPendapatan += $saldo;
            } elseif ($type == 'Expense') {
                $reports['Expense'][] = ['name' => $data->account->name, 'saldo' => $saldo];
                $totalBeban += $saldo;
            }
        }

        $labaBersih = $totalPendapatan - $totalBeban;

        return view('reports.income_statement', compact('reports', 'labaBersih', 'startDate', 'endDate'));
    }

    // === 2. LAPORAN NERACA (BALANCE SHEET) ===
    public function balanceSheet(Request $request)
    {
        // Neraca dihitung s/d tanggal tertentu (tanpa tanggal mulai)
        $endDate = $request->end_date ?? Carbon::now()->toDateString();

        // Query Akumulasi (All Time s/d Tanggal Akhir)
        $query = JournalLine::whereHas('header', function($q) use ($endDate) {
            $q->where('status', 'POSTED')
              ->whereDate('transaction_date', '<=', $endDate);
        })->whereHas('account', function($q) {
            $q->whereIn('type', ['Asset', 'Liability', 'Equity']);
        });

        // Ambil data Akun dengan Saldo Akumulasi
        $mutasiData = $query
            ->with('account')
            ->select('account_id', DB::raw('SUM(debit) as total_debit'), DB::raw('SUM(credit) as total_credit'))
            ->groupBy('account_id')
            ->get();

        // Kelompokkan hasil Neraca
        $reports = [
            'Asset' => [],
            'Liability' => [],
            'Equity' => [],
        ];

        // Laba Bersih Tahun Berjalan (diambil dari Income Statement per tanggal akhir)
        // NOTE: Ini perlu disinkronkan dengan laba bersih yang sudah Anda hitung di dashboard
        $labaBersihTahunBerjalan = $this->calculateRetainedEarningsUntil($endDate);

        $totalAsset = 0;
        $totalLiability = 0;
        $totalEquity = 0; // Hanya modal disetor

        foreach ($mutasiData as $data) {
            $type = $data->account->type;

            // Saldo Normal: Asset (Debit), Liab/Equity (Kredit)
            $saldo = ($type == 'Asset')
                     ? ($data->total_debit - $data->total_credit)
                     : ($data->total_credit - $data->total_debit);

            if ($saldo != 0) {
                $reports[$type][] = ['code' => $data->account->code, 'name' => $data->account->name, 'saldo' => $saldo];
                if ($type == 'Asset') $totalAsset += $saldo;
                if ($type == 'Liability') $totalLiability += $saldo;
                if ($type == 'Equity') $totalEquity += $saldo;
            }
        }

        // Tambahkan Laba Bersih ke Ekuitas
        $totalEquity += $labaBersihTahunBerjalan;

        return view('reports.balance_sheet', compact('reports', 'totalAsset', 'totalLiability', 'totalEquity', 'endDate', 'labaBersihTahunBerjalan'));
    }

    // Helper function untuk menghitung Laba Bersih s/d Tanggal Akhir (Retained Earnings)
    private function calculateRetainedEarningsUntil($endDate)
    {
        $labaRugiData = JournalLine::whereHas('header', function($q) use ($endDate) {
            $q->where('status', 'POSTED')
              ->whereDate('transaction_date', '<=', $endDate);
        })->whereHas('account', function($q) {
            $q->whereIn('type', ['Revenue', 'Expense']);
        })
        ->select('account_id', 'debit', 'credit')
        ->with('account')
        ->get();

        $totalRevenue = $labaRugiData->filter(fn($d) => $d->account->type == 'Revenue')->sum('credit');
        $totalExpense = $labaRugiData->filter(fn($d) => $d->account->type == 'Expense')->sum('debit');

        return $totalRevenue - $totalExpense;
    }
}
