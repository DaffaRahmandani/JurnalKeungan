<?php

namespace App\Exports;

use App\Models\JournalHeader;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JournalExport implements FromCollection, WithHeadings, WithStyles
{
    protected $search;

    public function __construct($search)
    {
        $this->search = $search;
    }

    public function headings(): array
    {
        // HEADER UTAMA UNTUK KELOMPOK BARIS
        return [
            'TANGGAL',
            'NO. JURNAL',
            'KETERANGAN UTAMA',
            'DEPARTEMEN',
            'PROYEK',
            'KODE AKUN',        // Kolom F (Rincian)
            'NAMA AKUN',        // Kolom G (Rincian)
            'MEMO BARIS',       // Kolom H (Rincian)
            'DEBIT',            // Kolom I (Total Header/Rincian)
            'KREDIT'            // Kolom J (Total Header/Rincian)
        ];
    }

    public function collection()
    {
        $query = JournalHeader::with(['lines.account']);

        // Logika Pencarian
        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('journal_number', 'LIKE', '%' . $search . '%')
                ->orWhere('reference_no', 'LIKE', '%' . $search . '%')
                ->orWhere('description', 'LIKE', '%' . $search . '%')
                ->orWhere('project_name', 'LIKE', '%' . $search . '%');
                $q->orWhereHas('lines.account', function ($q2) use ($search) {
                    $q2->where('name', 'LIKE', '%' . $search . '%')
                       ->orWhere('code', 'LIKE', '%' . $search . '%');
                });
            });
        }

        $journals = $query->latest('transaction_date')->get();
        $exportData = collect();
        $grandTotalDebit = 0;
        $grandTotalKredit = 0;

        foreach ($journals as $jurnal) {
            $totalDebit = $jurnal->lines->sum('debit');
            $totalCredit = $jurnal->lines->sum('credit');

            $grandTotalDebit += $totalDebit;
            $grandTotalKredit += $totalCredit;

            // 1. Baris HEADER (Mengisi kolom A-E, dan Total di I & J)
            $exportData->push([
                \Carbon\Carbon::parse($jurnal->transaction_date)->format('Y-m-d'), // A
                $jurnal->journal_number, // B
                $jurnal->description . ' (' . $jurnal->journal_type . ')', // C
                $jurnal->department, // D
                $jurnal->project_name, // E
                'HEADER', // F (Penanda Styling)
                'TOTAL',  // G (Penanda Styling)
                'TOTAL DEBIT/KREDIT', // H (Penanda Styling)
                $totalDebit, // I
                $totalCredit, // J
            ]);

            // 2. Baris RINCIAN (Lines)
            foreach ($jurnal->lines as $line) {
                $exportData->push([
                    '', // A: TANGGAL (Kosong)
                    '', // B: NO. JURNAL (Kosong)
                    '', // C: KETERANGAN UTAMA (Kosong)
                    '', // D: DEPARTEMEN (Kosong)
                    '', // E: PROYEK (Kosong)
                    $line->account->code ?? 'N/A', // F: KODE AKUN
                    $line->account->name ?? 'Akun Dihapus', // G: NAMA AKUN
                    $line->line_description, // H: MEMO BARIS
                    $line->debit > 0 ? $line->debit : null, // I: DEBIT
                    $line->credit > 0 ? $line->credit : null, // J: KREDIT
                ]);
            }

            // Tambahkan baris kosong sebagai pemisah visual
            $exportData->push([]);
        }

        // 3. Tambahkan Baris GRAND TOTAL
        $exportData->push([
            'GRAND TOTAL KESELURUHAN', // Kolom A: Label utama untuk di-merge
            '', '', '', '', '', '', '', // Kolom B-H (Kosong untuk Merge)
            $grandTotalDebit, // Kolom I: TOTAL DEBIT
            $grandTotalKredit // Kolom J: TOTAL KREDIT
        ]);

        return $exportData;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $fullRange = 'A1:J' . $lastRow;
        $headerRange = 'A1:J1';
        $currencyFormat = '#,##0';

        // 1. Style Header Utama (Baris 1)
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4F81BD']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);

        // 2. Style Baris Transaksi Header (Mirip PDF)
        for ($row = 2; $row < $lastRow; $row++) { // Loop hingga baris sebelum Grand Total
            // Cek apakah baris ini adalah baris Total (Ditandai dengan teks 'TOTAL' di Kolom G)
            if ($sheet->getCell('G' . $row)->getValue() === 'TOTAL') {
                $sheet->getStyle('A' . $row . ':J' . $row)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']], // Warna abu-abu terang
                    'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                ]);
            }
        }

        // 3. Style untuk GRAND TOTAL (Baris terakhir)
        $grandTotalRow = $lastRow;
        $sheet->mergeCells('A' . $grandTotalRow . ':H' . $grandTotalRow);

        $sheet->getStyle('A' . $grandTotalRow . ':J' . $grandTotalRow)->applyFromArray([
            'font' => ['bold' => true, 'size' => 11],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFD966']], // Kuning/Emas
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Atur alignment Kolom Total di baris Grand Total agar tetap di kanan
        $sheet->getStyle('I' . $grandTotalRow . ':J' . $grandTotalRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);


        // 4. Border untuk semua sel
        $sheet->getStyle($fullRange)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);

        // 5. Format Mata Uang dan Aligment untuk semua kolom total data
        $sheet->getStyle('I2:I' . $lastRow)->getNumberFormat()->setFormatCode($currencyFormat);
        $sheet->getStyle('J2:J' . $lastRow)->getNumberFormat()->setFormatCode($currencyFormat);
        $sheet->getStyle('I2:J' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

        // 6. AutoSize Columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getColumnDimension('C')->setWidth(45); // Keterangan Utama
        $sheet->getColumnDimension('H')->setWidth(35); // Memo Baris
    }
}
