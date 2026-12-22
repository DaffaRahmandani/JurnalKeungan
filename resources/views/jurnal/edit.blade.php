@extends('layouts.app')

@section('content')
    {{-- Siapkan data baris awal yang sudah ada --}}
    @php
        $initialRows = $journal->lines->map(function($line) {
            return [
                'account_id' => $line->account_id,
                'memo' => $line->line_description,
                'debit' => $line->debit,
                'credit' => $line->credit
            ];
        });
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-32" x-data="journalApp()">

        <form action="{{ route('jurnal.update', $journal->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="flex justify-between items-center mb-2">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Edit Jurnal: {{ $journal->journal_number }}</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Perbaiki data transaksi jika ada kesalahan.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold uppercase tracking-wide border border-yellow-200">Mode Edit</span>
                    <a href="{{ route('jurnal.index') }}" class="text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white text-sm font-medium transition">Batal & Kembali</a>
                </div>
            </div>

            {{-- 1. INFORMASI UTAMA --}}
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 p-6 transition-colors">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b dark:border-slate-700 pb-2">Informasi Utama</h3>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    <div class="md:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            {{-- DISAMAKAN: Label Keterangan Utama --}}
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">Keterangan Utama (Judul Transaksi) <span class="text-red-500">*</span></label>
                            <input type="text" name="description" value="{{ $journal->description }}"
                                class="w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-indigo-500 shadow-sm placeholder-gray-400"
                                placeholder="Contoh: Pembayaran Gaji Karyawan Bulan Desember" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Tanggal Transaksi</label>
                            <input type="date" name="date" value="{{ $journal->transaction_date }}" class="w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-indigo-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">No. Referensi</label>
                            <input type="text" name="reference" value="{{ $journal->reference_no }}"
                                class="w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-indigo-500 shadow-sm placeholder-gray-400"
                                placeholder="Otomatis (JNL-...)">
                        </div>
                    </div>

                    <div class="md:col-span-4 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-lg border border-slate-100 dark:border-slate-700 space-y-3">

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1 uppercase">Jenis Transaksi</label>
                            {{-- DISAMAKAN: class select menggunakan py-2 px-3 dan text-sm --}}
                            <select name="journal_type" class="w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white rounded-lg focus:ring-indigo-500 shadow-sm py-2 px-3" required>
                                <option value="{{ $journal->journal_type }}" selected>{{ $journal->journal_type }} (Terpilih)</option>
                                <optgroup label="Pilihan Lain">
                                    <option value="Jurnal Umum">Jurnal Umum</option>
                                    <option value="Jurnal Penjualan">Jurnal Penjualan</option>
                                    <option value="Jurnal Pembelian">Jurnal Pembelian</option>
                                    <option value="Jurnal Kas Masuk">Kas Masuk</option>
                                    <option value="Jurnal Kas Keluar">Kas Keluar</option>
                                    <option value="Jurnal Penyesuaian">Penyesuaian</option>
                                </optgroup>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1 uppercase">Departemen</label>
                            {{-- DISAMAKAN: class select menggunakan py-2 px-3 dan text-sm --}}
                            <select name="department" class="w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white rounded-lg focus:ring-indigo-500 shadow-sm py-2 px-3">
                                <option value="{{ $journal->department }}" selected>{{ $journal->department ?? '- Tidak Ada -' }}</option>
                                <option value="Keuangan">Keuangan</option>
                                <option value="HRD">HRD</option>
                                <option value="Operasional">Operasional</option>
                                <option value="Sales">Sales/Marketing</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1 uppercase">Proyek (Opsional)</label>
                            <input type="text" name="project_name" value="{{ $journal->project_name }}"
                                       class="w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white rounded-lg focus:ring-indigo-500 shadow-sm placeholder-gray-400"
                                       placeholder="Ketik Nama Proyek...">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1 uppercase">Update Bukti</label>
                            {{-- DISAMAKAN: Class File Input menggunakan style yang lebih modern (seperti create.blade.php) --}}
                            <input type="file" name="attachment"
                                class="w-full text-sm text-slate-500 border border-gray-300 dark:border-slate-600 rounded-lg cursor-pointer bg-white dark:bg-slate-800 focus:outline-none file:bg-indigo-500 file:text-white file:border-none file:px-3 file:py-1 file:mr-4 file:rounded-lg file:hover:bg-indigo-600 transition">

                            @if($journal->attachment)
                                <p class="text-[10px] text-green-600 dark:text-green-400 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Ada file terlampir. Upload baru untuk mengganti.
                                </p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            {{-- 2. RINCIAN AKUN & MEMO (Menggunakan groupedAccounts) --}}
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-gray-200 dark:border-slate-700 overflow-hidden transition-colors">
                <div class="px-6 py-3 bg-gray-50 dark:bg-slate-700/50 border-b border-gray-200 dark:border-slate-700 flex justify-between items-center">
                    <h3 class="text-xs font-bold text-gray-500 dark:text-slate-300 uppercase tracking-wider">Rincian Akun & Memo</h3>

                    <button type="button" @click="showModal = true" class="text-xs bg-green-600 text-white px-3 py-1.5 rounded hover:bg-green-700 flex items-center gap-1 shadow-sm transition">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Buat Akun Baru
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-bold text-gray-600 dark:text-slate-400 uppercase bg-white dark:bg-slate-800 border-b border-gray-200 dark:border-slate-700">
                                <th class="p-3 w-10 text-center border-r dark:border-slate-700">#</th>
                                <th class="p-3 w-[30%]">Akun yang Terlibat <span class="text-red-500">*</span></th>
                                <th class="p-3 w-[25%]">Isi Memo / Catatan</th>
                                <th class="p-3 w-32 text-right text-emerald-700 dark:text-emerald-400 bg-emerald-50/30 dark:bg-emerald-900/10">Debit (Rp)</th>
                                <th class="p-3 w-32 text-right text-rose-700 dark:text-rose-400 bg-rose-50/30 dark:bg-rose-900/10">Kredit (Rp)</th>
                                <th class="p-3 w-10 text-center"></th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <template x-for="(row, index) in rows" :key="index">
                                <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                                    <td class="p-2 text-center text-xs text-gray-400 bg-gray-50/30 dark:bg-slate-800/50 border-r dark:border-slate-700" x-text="index + 1"></td>

                                    <td class="p-2">
                                        <select :name="'items['+index+'][account_id]'" x-model="row.account_id"
                                                    class="w-full text-sm border-gray-200 dark:border-slate-600 dark:bg-slate-800 dark:text-white rounded focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 py-2" required>
                                            <option value="">-- Pilih Akun --</option>
                                            <template x-for="(accounts, type) in groupedAccounts" :key="type">
                                                <optgroup :label="type.toUpperCase()">
                                                    <template x-for="acc in accounts" :key="acc.id">
                                                        <option :value="acc.id"
                                                                :selected="row.account_id == acc.id"
                                                                x-text="'[' + acc.code + '] ' + acc.name + ' (' + acc.type + ')'"></option>
                                                    </template>
                                                </optgroup>
                                            </template>
                                        </select>
                                    </td>

                                    <td class="p-2">
                                        <input type="text" :name="'items['+index+'][memo]'" x-model="row.memo"
                                                   class="w-full text-sm border-gray-200 dark:border-slate-600 dark:bg-slate-800 dark:text-white rounded focus:border-indigo-500 py-2">
                                    </td>

                                    <td class="p-2 bg-emerald-50/10 dark:bg-emerald-900/10">
                                        <input type="number" :name="'items['+index+'][debit]'" x-model.number="row.debit"
                                                   class="w-full text-sm text-right font-mono border-gray-200 dark:border-slate-600 dark:bg-slate-800 dark:text-white rounded focus:border-emerald-500 py-2">
                                    </td>

                                    <td class="p-2 bg-rose-50/10 dark:bg-rose-900/10">
                                        <input type="number" :name="'items['+index+'][credit]'" x-model.number="row.credit"
                                                   class="w-full text-sm text-right font-mono border-gray-200 dark:border-slate-600 dark:bg-slate-800 dark:text-white rounded focus:border-rose-500 py-2">
                                    </td>

                                    <td class="p-2 text-center">
                                        <button type="button" @click="removeRow(index)" class="text-gray-300 hover:text-red-500 dark:text-slate-500 dark:hover:text-red-400 transition" x-show="rows.length > 2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <button type="button" @click="addRow()" class="w-full py-3 text-xs font-bold text-indigo-600 dark:text-indigo-400 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border-t border-gray-200 dark:border-slate-700 transition uppercase tracking-wide">
                    + Tambah Baris Akun
                </button>
            </div>

            <div class="fixed bottom-0 right-0 left-0 md:left-72 bg-white dark:bg-slate-800 border-t border-gray-200 dark:border-slate-700 px-6 py-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-40 flex flex-col md:flex-row justify-between items-center gap-4 transition-all duration-300">

                <div class="flex items-center gap-8">
                    <div class="flex flex-col">
                        <span class="text-[10px] uppercase text-gray-400 font-bold tracking-wider">Total Debit</span>
                        <span class="text-lg font-bold text-emerald-600 dark:text-emerald-400 font-mono" x-text="formatRupiah(totalDebit)"></span>
                    </div>
                    <div class="h-8 w-px bg-gray-200 dark:bg-slate-600"></div>
                    <div class="flex flex-col">
                        <span class="text-[10px] uppercase text-gray-400 font-bold tracking-wider">Total Kredit</span>
                        <span class="text-lg font-bold text-rose-600 dark:text-rose-400 font-mono" x-text="formatRupiah(totalCredit)"></span>
                    </div>

                    <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full border transition-colors"
                         :class="isBalanced ? 'bg-green-50 border-green-200 text-green-700 dark:bg-green-900/30 dark:border-green-800 dark:text-green-400' : 'bg-red-50 border-red-200 text-red-700 dark:bg-red-900/30 dark:border-red-800 dark:text-red-400'">
                        <div class="w-2 h-2 rounded-full" :class="isBalanced ? 'bg-green-500' : 'bg-red-500 animate-pulse'"></div>
                        <span class="text-xs font-bold" x-text="isBalanced ? 'SEIMBANG' : 'BELUM SEIMBANG'"></span>
                    </div>
                </div>

                <div class="flex gap-3 w-full md:w-auto">
                    <a href="{{ route('jurnal.index') }}" class="flex-1 md:flex-none px-6 py-2.5 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 text-slate-700 dark:text-white font-bold rounded-lg hover:bg-gray-50 dark:hover:bg-slate-600 text-sm transition text-center">
                        Batal
                    </a>
                    <button type="submit" name="action" value="post"
                            class="flex-1 md:flex-none px-8 py-2.5 bg-indigo-600 text-white font-bold rounded-lg shadow-lg hover:bg-indigo-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-sm transition transform hover:-translate-y-0.5"
                            :disabled="!isBalanced">
                        Simpan Perubahan
                    </button>
                </div>
            </div>

        </form>

        {{-- MODAL BUAT AKUN BARU (SAMA PERSIS DENGAN CREATE) --}}
        <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showModal = false">
                    <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white mb-4">Buat Akun Master Baru</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300">Kode Akun</label>
                                <input type="text" x-model="newAccount.code" class="mt-1 block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300">Nama Akun</label>
                                <input type="text" x-model="newAccount.name" class="mt-1 block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300">Tipe Akun</label>
                                <select x-model="newAccount.type" class="mt-1 block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md shadow-sm py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="Asset">Asset (Harta)</option>
                                    <option value="Liability">Liability (Utang)</option>
                                    <option value="Equity">Equity (Modal)</option>
                                    <option value="Revenue">Revenue (Pendapatan)</option>
                                    <option value="Expense">Expense (Beban)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-slate-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" @click="saveAccount()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                        <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-slate-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('journalApp', () => ({
                showModal: false,
                // Mengambil data akun dari server, sama seperti create.blade.php
                accountList: @json($accounts),
                // Mengambil data baris lama
                rows: @json($initialRows),
                newAccount: { code: '', name: '', type: 'Expense' },

                // Computed property untuk mengelompokkan akun (SAMA DENGAN CREATE)
                get groupedAccounts() {
                    return this.accountList.reduce((acc, account) => {
                        // Memastikan 'type' digunakan
                        const type = (account.type || 'Lain-Lain').toUpperCase();
                        if (!acc[type]) {
                            acc[type] = [];
                        }
                        acc[type].push(account);
                        return acc;
                    }, {});
                },

                saveAccount() {
                    if(!this.newAccount.code || !this.newAccount.name) { alert('Kode dan Nama Akun wajib diisi!'); return; }

                    fetch('{{ route("account.store.ajax") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(this.newAccount)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            // Tambahkan akun baru ke list mentah. groupedAccounts akan otomatis update
                            this.accountList.push({
                                id: data.data.id,
                                code: data.data.code,
                                name: data.data.name,
                                type: data.data.type || data.data.account_type
                            });
                            this.showModal = false;
                            this.newAccount = { code: '', name: '', type: 'Expense' };
                            alert('Akun berhasil dibuat!');
                        } else { alert('Gagal menyimpan akun.'); }
                    })
                    .catch(error => { console.error('Error:', error); alert('Terjadi kesalahan sistem.'); });
                },

                addRow() { this.rows.push({ account_id: '', memo: '', debit: 0, credit: 0 }); },
                removeRow(index) { this.rows.splice(index, 1); },
                get totalDebit() { return this.rows.reduce((sum, row) => sum + (parseFloat(row.debit) || 0), 0); },
                get totalCredit() { return this.rows.reduce((sum, row) => sum + (parseFloat(row.credit) || 0), 0); },
                get isBalanced() { return Math.abs(this.totalDebit - this.totalCredit) < 1 && this.totalDebit > 0; },
                formatRupiah(angka) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka); }
            }))
        })
    </script>
@endsection
