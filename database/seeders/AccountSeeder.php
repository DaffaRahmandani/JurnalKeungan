<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        // 1. ASET (HARTA)
        // Kas & Bank
        Account::create(['code' => '1-1101', 'name' => 'Kas Besar', 'type' => 'Asset', 'level' => 1]);
        Account::create(['code' => '1-1102', 'name' => 'Kas Kecil', 'type' => 'Asset', 'level' => 1]);
        Account::create(['code' => '1-1201', 'name' => 'Bank BCA', 'type' => 'Asset', 'level' => 1]);

        // Piutang & Persediaan (PENTING untuk Jurnal Penjualan/Pembelian)
        Account::create(['code' => '1-1301', 'name' => 'Piutang Usaha', 'type' => 'Asset', 'level' => 1]);
        Account::create(['code' => '1-1401', 'name' => 'Persediaan Barang', 'type' => 'Asset', 'level' => 1]);

        // Aset Tetap
        Account::create(['code' => '1-2101', 'name' => 'Inventaris Kantor', 'type' => 'Asset', 'level' => 1]);
        Account::create(['code' => '1-2201', 'name' => 'Kendaraan', 'type' => 'Asset', 'level' => 1]);

        // 2. KEWAJIBAN (UTANG)
        Account::create(['code' => '2-1101', 'name' => 'Utang Usaha', 'type' => 'Liability', 'level' => 1]);
        Account::create(['code' => '2-1201', 'name' => 'Utang Gaji', 'type' => 'Liability', 'level' => 1]);

        // 3. MODAL
        Account::create(['code' => '3-1101', 'name' => 'Modal Pemilik', 'type' => 'Equity', 'level' => 1]);
        Account::create(['code' => '3-1201', 'name' => 'Laba Ditahan', 'type' => 'Equity', 'level' => 1]);

        // 4. PENDAPATAN
        Account::create(['code' => '4-1101', 'name' => 'Pendapatan Jasa', 'type' => 'Revenue', 'level' => 1]);
        Account::create(['code' => '4-1201', 'name' => 'Penjualan Barang', 'type' => 'Revenue', 'level' => 1]);

        // 5. BEBAN (BIAYA)
        Account::create(['code' => '6-1101', 'name' => 'Beban Gaji', 'type' => 'Expense', 'level' => 1]);
        Account::create(['code' => '6-1201', 'name' => 'Beban Sewa', 'type' => 'Expense', 'level' => 1]);
        Account::create(['code' => '6-1301', 'name' => 'Beban Listrik & Air', 'type' => 'Expense', 'level' => 1]);
        Account::create(['code' => '6-1401', 'name' => 'Beban Operasional Lain', 'type' => 'Expense', 'level' => 1]);
    }
}
