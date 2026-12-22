<!DOCTYPE html>
<html>
<head>
    <title>Laporan Jurnal Harian</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        h1 { text-align: center; font-size: 14px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #000; padding: 4px 6px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; font-size: 9px; }
        .header-row td { background-color: #e0e0e0; font-weight: bold; border-top: 2px solid #000; }
        .total { font-weight: bold; text-align: right; }
        .desc { font-weight: normal; font-size: 10px; }
        .grand-total-row td { background-color: #ffd966; font-size: 11px; } /* Gaya Grand Total */
    </style>
</head>
<body>

    <h1>LAPORAN BUKU JURNAL HARIAN</h1>

    @php
        // Inisialisasi Grand Total
        $grandTotalDebit = 0;
        $grandTotalKredit = 0;
    @endphp

    @foreach($journals as $jurnal)

        @php
            // Hitung total per transaksi untuk display (karena kita tidak bisa pakai $jurnal->total_debit_sum di sini)
            $trxDebit = $jurnal->lines->sum('debit');
            $trxCredit = $jurnal->lines->sum('credit');

            $grandTotalDebit += $trxDebit;
            $grandTotalKredit += $trxCredit;
        @endphp

        {{-- Baris Header Transaksi --}}
        <table style="width: 100%;">
            <thead>
                <tr class="header-row">
                    <td style="width: 10%;">TANGGAL</td>
                    <td style="width: 15%;">NO. JURNAL</td>
                    <td style="width: 45%;">KETERANGAN</td>
                    <td style="width: 10%;">DEPT.</td>
                    <td style="width: 10%;">TOTAL DEBIT</td>
                    <td style="width: 10%;">TOTAL KREDIT</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    {{-- Menggunakan data_get() untuk properti Header --}}
                    <td>{{ \Carbon\Carbon::parse(data_get($jurnal, 'transaction_date'))->format('d/m/Y') }}</td>
                    <td>{{ data_get($jurnal, 'journal_number') }}</td>
                    <td>{{ data_get($jurnal, 'description') }}</td>
                    <td>{{ data_get($jurnal, 'department') ?? '-' }}</td>
                    <td class="total">{{ number_format($trxDebit, 0, ',', '.') }}</td>
                    <td class="total">{{ number_format($trxCredit, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Tabel Rincian --}}
        <table style="width: 100%; margin-top: -1px; border-top: none;">
            <thead>
                <tr>
                    <th style="width: 10%;">Kode Akun</th>
                    <th style="width: 30%;">Nama Akun</th>
                    <th style="width: 40%;">Memo Baris</th>
                    <th style="width: 10%; text-align: right;">Debit</th>
                    <th style="width: 10%; text-align: right;">Kredit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jurnal->lines as $line)
                    <tr>
                        <td>{{ $line->account->code ?? 'N/A' }}</td>
                        <td>{{ $line->account->name ?? 'Akun Dihapus' }}</td>
                        <td class="desc">{{ $line->line_description }}</td>
                        <td class="total" style="text-align: right;">{{ $line->debit > 0 ? number_format($line->debit, 0, ',', '.') : '-' }}</td>
                        <td class="total" style="text-align: right;">{{ $line->credit > 0 ? number_format($line->credit, 0, ',', '.') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="height: 10px;"></div>

    @endforeach

    <table style="width: 100%; margin-top: 10px;">
        <tr class="grand-total-row">
            <td colspan="3" style="font-weight: bold; text-align: center;">GRAND TOTAL KESELURUHAN</td>
            <td style="width: 40%; border: none;"></td>
            <td class="total" style="width: 10%; text-align: right;">{{ number_format($grandTotalDebit, 0, ',', '.') }}</td>
            <td class="total" style="width: 10%; text-align: right;">{{ number_format($grandTotalKredit, 0, ',', '.') }}</td>
        </tr>
    </table>

</body>
</html>
