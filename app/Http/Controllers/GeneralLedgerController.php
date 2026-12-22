<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\JournalLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GeneralLedgerController extends Controller
{
    /**
     * Menampilkan form pencarian Buku Besar (General Ledger).
     */
    public function index()
    {
        // Ambil daftar semua akun untuk dropdown filter
        $accounts = Account::orderBy('code')->get();
        return view('reports.general_ledger_form', compact('accounts'));
    }

    /**
     * Memproses dan menampilkan laporan Buku Besar.
     */
    public function report(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $accountId = $request->account_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $account = Account::find($accountId);

        // 1. HITUNG SALDO AWAL (BEGINNING BALANCE)
        // Saldo awal adalah total mutasi (debit - kredit) untuk akun ini sebelum tanggal mulai.
        $beginningBalanceData = JournalLine::where('account_id', $accountId)
            ->whereHas('header', function ($query) use ($startDate) {
                // Hanya transaksi yang di-POSTED sebelum tanggal mulai
                $query->where('status', 'POSTED')
                      ->whereDate('transaction_date', '<', $startDate);
            })
            ->select(
                DB::raw('SUM(debit) as total_debit'),
                DB::raw('SUM(credit) as total_credit')
            )
            ->first();

        $beginningDebit = $beginningBalanceData->total_debit ?? 0;
        $beginningCredit = $beginningBalanceData->total_credit ?? 0;

        // Saldo Awal = Total Debit - Total Kredit (Asumsi: Mengikuti Normal Balance Debit/Kredit)
        $beginningBalance = $beginningDebit - $beginningCredit;


        // 2. AMBIL TRANSAKSI DALAM PERIODE
        $transactions = JournalLine::with('header')
        // Lakukan JOIN eksplisit agar kolom header dapat diurutkan
        ->join('journal_headers', 'journal_lines.journal_header_id', '=', 'journal_headers.id')

        ->where('journal_lines.account_id', $accountId)

        // Pastikan status POSTED dan dalam rentang tanggal
        ->where('journal_headers.status', 'POSTED')
        ->whereBetween('journal_headers.transaction_date', [$startDate, $endDate])

        // Urutkan menggunakan kolom yang sekarang tersedia melalui JOIN
        ->orderBy('journal_headers.transaction_date', 'asc')
        ->orderBy('journal_headers.id', 'asc')

        // Tambahkan select agar Eloquent tetap mengembalikan JournalLine object utuh
        // * Penting: Tanpa select ini, Eloquent hanya mengembalikan data flat dari JOIN *
        ->select('journal_lines.*')

        ->get();


        // 3. HITUNG SALDO BERJALAN (RUNNING BALANCE)
        $runningBalance = $beginningBalance;
        $ledgerData = [];

        foreach ($transactions as $line) {
            $runningBalance += ($line->debit - $line->credit);

            $ledgerData[] = (object) [
                'date' => Carbon::parse($line->header->transaction_date)->format('Y-m-d'),
                'journal_number' => $line->header->journal_number,
                'description' => $line->header->description,
                'reference' => $line->header->reference_no,
                'debit' => $line->debit,
                'credit' => $line->credit,
                'balance' => $runningBalance, // Saldo setelah mutasi ini
            ];
        }

        return view('reports.general_ledger', [
            'account' => $account,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'beginningBalance' => $beginningBalance,
            'ledgerData' => collect($ledgerData),
        ]);
    }
}
