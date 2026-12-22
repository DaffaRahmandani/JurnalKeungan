<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JournalHeader;
use App\Models\JournalLine;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Exports\JournalExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class JurnalController extends Controller
{
    // ... (CREATE dan INDEX tidak berubah) ...

    public function create()
    {
        $accounts = Account::where('is_active', true)->get();
        return view('jurnal.create', compact('accounts'));
    }

    public function index(Request $request)
    {
        // Query Dasar
        $query = JournalHeader::with(['lines.account']);

        // 1. LOGIKA PENCARIAN
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('journal_number', 'LIKE', '%' . $search . '%') // Cari di No. Jurnal
                ->orWhere('reference_no', 'LIKE', '%' . $search . '%')  // Cari di No. Referensi
                ->orWhere('description', 'LIKE', '%' . $search . '%')   // Cari di Keterangan Utama
                ->orWhere('project_name', 'LIKE', '%' . $search . '%');  // Cari di Nama Proyek

                // Tambahan: Cari juga di Rincian Akun (Join ke JournalLine & Account)
                $q->orWhereHas('lines.account', function ($q2) use ($search) {
                    $q2->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('code', 'LIKE', '%' . $search . '%');
                });
            });
        }

        // 2. LOGIKA PAGINATION & URUTAN
        $journals = $query->latest('transaction_date')
                        ->latest('id')
                        ->paginate(10);

        // 3. Simpan parameter pencarian ke pagination link
        $journals->appends(['search' => $request->search]);

        return view('jurnal.index', compact('journals'));
    }


    // 2. STORE (SIMPAN DATA BARU) - Menggunakan Gaya store('folder', 'public')

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string',
            'journal_type' => 'required',
            'items' => 'required|array|min:2',
            'items.*.account_id' => 'required',
            'items.*.debit' => 'required|numeric',
            'items.*.credit' => 'required|numeric',
            'attachment' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        try {
            $totalDebit = collect($request->items)->sum('debit');
            $totalCredit = collect($request->items)->sum('credit');

            if (abs($totalDebit - $totalCredit) > 1) {
                return back()->withErrors(['error' => 'Jurnal TIDAK SEIMBANG.'])->withInput();
            }

            DB::transaction(function () use ($request) {
                $tahun = date('Y', strtotime($request->date));
                $bulan = date('m', strtotime($request->date));
                $lastJournal = JournalHeader::whereYear('transaction_date', $tahun)->latest('id')->first();
                $newNumber = $lastJournal ? intval(substr($lastJournal->journal_number, -4)) + 1 : 1;
                $noJurnalOtomatis = 'JNL-' . $tahun . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

                // B. Logika Simpan File (Meniru gaya store('folder', 'public'))
                $filePath = null;
                if ($request->hasFile('attachment')) {
                    // $filePath sekarang berisi: bukti_transaksi/nama_file_unik.jpg
                    $filePath = $request->file('attachment')->store('bukti_transaksi', 'public');
                }

                // C. Simpan Header
                $header = JournalHeader::create([
                    'journal_number' => $noJurnalOtomatis,
                    'transaction_date' => $request->date,
                    'period' => $tahun . '-' . $bulan,
                    'reference_no' => $request->reference,
                    'description' => $request->description,
                    'journal_type' => $request->journal_type,
                    'department' => $request->department,
                    'project_name' => $request->project_name,
                    'contact_name' => $request->contact,
                    // SIMPAN FULL PATH DARI STORE: "bukti_transaksi/namafile.jpg"
                    'attachment' => $filePath,
                    'status' => $request->action == 'draft' ? 'DRAFT' : 'POSTED',
                    'created_by' => Auth::id() ?? 1,
                ]);

                // D. Simpan Baris (Lines) ... (Tidak Berubah) ...
                foreach ($request->items as $item) {
                    if ($item['debit'] > 0 || $item['credit'] > 0) {
                        JournalLine::create([
                            'journal_header_id' => $header->id,
                            'account_id' => $item['account_id'],
                            'debit' => $item['debit'],
                            'credit' => $item['credit'],
                            'line_description' => $item['memo'] ?? $request->description,
                        ]);
                    }
                }
            });

            return redirect()->route('jurnal.index')->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal Simpan: ' . $e->getMessage()])->withInput();
        }
    }

    // ... (EDIT) ...

    public function edit($id)
    {
        $journal = JournalHeader::with('lines')->findOrFail($id);
        $accounts = Account::where('is_active', true)->get();

        return view('jurnal.edit', compact('journal', 'accounts'));
    }


    // 5. UPDATE (PROSES UPDATE) - Menggunakan Gaya store('folder', 'public')

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string',
            'journal_type' => 'required',
            'items' => 'required|array|min:2',
            'items.*.account_id' => 'required',
            'items.*.debit' => 'required|numeric',
            'items.*.credit' => 'required|numeric',
            'attachment' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        try {
            $totalDebit = collect($request->items)->sum('debit');
            $totalCredit = collect($request->items)->sum('credit');

            if (abs($totalDebit - $totalCredit) > 1) {
                return back()->withErrors(['error' => 'Jurnal TIDAK SEIMBANG.'])->withInput();
            }

            DB::transaction(function () use ($request, $id) {
                $header = JournalHeader::findOrFail($id);

                // A. Siapkan Data Update Dasar
                $dataToUpdate = [
                    'transaction_date' => $request->date,
                    'reference_no' => $request->reference,
                    'description' => $request->description,
                    'journal_type' => $request->journal_type,
                    'department' => $request->department,
                    'project_name' => $request->project_name,
                    'status' => $request->action == 'draft' ? 'DRAFT' : 'POSTED',
                ];

                // B. Logika Ganti File Lampiran
                if ($request->hasFile('attachment')) {

                    // 1. Hapus file lama dulu
                    if ($header->attachment) {
                        // Storage::disk('public') akan mencari file di storage/app/public/bukti_transaksi/
                        Storage::disk('public')->delete($header->attachment);
                    }

                    // 2. Simpan file baru (path akan disimpan: bukti_transaksi/namafile.jpg)
                    $filePath = $request->file('attachment')->store('bukti_transaksi', 'public');

                    // 3. Masukkan path file baru ke database
                    $dataToUpdate['attachment'] = $filePath;
                }

                // C. Update Header
                $header->update($dataToUpdate);

                // D. Update Baris (Hapus Lama -> Insert Baru) ... (Tidak Berubah) ...
                JournalLine::where('journal_header_id', $id)->delete();

                foreach ($request->items as $item) {
                    if ($item['debit'] > 0 || $item['credit'] > 0) {
                        JournalLine::create([
                            'journal_header_id' => $header->id,
                            'account_id' => $item['account_id'],
                            'debit' => $item['debit'],
                            'credit' => $item['credit'],
                            'line_description' => $item['memo'] ?? $request->description,
                        ]);
                    }
                }
            });

            return redirect()->route('jurnal.index')->with('success', 'Jurnal berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal Update: ' . $e->getMessage()])->withInput();
        }
    }

    public function exportExcel(Request $request)
    {
            // Ambil parameter pencarian jika ada
            $search = $request->search ?? null;
            $filename = 'Jurnal_Harian_' . date('Ymd_His') . '.xlsx';

            // Kirim search parameter ke class export
            return Excel::download(new JournalExport($search), $filename);
        }

        public function exportPdf(Request $request)
    {
        // Ambil parameter pencarian jika ada
        $search = $request->search ?? null;

        // 1. Ambil data Jurnal Header dengan relasi lines dan account
        $query = JournalHeader::with(['lines.account']);

        // Terapkan logika pencarian yang sama (seperti di index)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('journal_number', 'LIKE', '%' . $search . '%')
                ->orWhere('description', 'LIKE', '%' . $search . '%')
                ->orWhere('project_name', 'LIKE', '%' . $search . '%')
                ->orWhereHas('lines.account', function ($q2) use ($search) {
                    $q2->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('code', 'LIKE', '%' . $search . '%');
                });
            });
        }

        $journals = $query->latest('transaction_date')->get();

        // 2. HITUNG DAN TAMBAHKAN PROPERTI TOTAL SEBELUM DIKIRIM KE PDF
        // Ini memastikan total debit/kredit sudah tersedia sebagai properti
        // yang tidak tergantung pada method lines->sum() di View.
        $journals = $journals->map(function ($jurnal) {
            $jurnal->total_debit_sum = $jurnal->lines->sum('debit');
            $jurnal->total_kredit_sum = $jurnal->lines->sum('credit');
            return $jurnal;
        });

        // Load View untuk PDF
        $pdf = PDF::loadView('jurnal.pdf', compact('journals'));

        // Atur orientasi kertas
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Jurnal_Harian_' . date('Ymd_His') . '.pdf');
    }

    // ... (DESTROY dan AJAX tidak berubah) ...

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $header = JournalHeader::findOrFail($id);

                // Hapus file fisik dengan path lengkap
                if ($header->attachment) {
                    Storage::disk('public')->delete($header->attachment);
                }

                JournalLine::where('journal_header_id', $id)->delete();
                $header->delete();
            });

            return redirect()->route('jurnal.index')->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal Hapus: ' . $e->getMessage()]);
        }
    }

    public function storeAccountAjax(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:accounts,code',
            'name' => 'required|string',
            'type' => 'required'
        ]);

        $account = Account::create([
            'code' => $request->code,
            'name' => $request->name,
            'type' => $request->type,
            'level' => 1,
            'is_active' => true
        ]);

        return response()->json(['success' => true, 'data' => $account]);
    }
}
