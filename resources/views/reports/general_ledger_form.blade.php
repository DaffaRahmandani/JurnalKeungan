@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- KARTU FILTER --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-gray-200 dark:border-slate-700 overflow-hidden">

        {{-- HEADER --}}
        <div class="px-6 py-4 bg-indigo-600/90 text-white dark:bg-slate-700/80 border-b border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-bold">Filter Laporan Buku Besar</h3>
            <p class="text-sm font-medium">Pilih akun dan periode untuk melihat saldo berjalan.</p>
        </div>

        {{-- BODY FILTER --}}
        <div class="p-6">

            {{-- Display Errors (Optional) --}}
            @if ($errors->any())
                <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-900/30 dark:text-red-400" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reports.general_ledger.report') }}" method="GET">
                <div class="flex flex-wrap -mx-3 items-end">

                    {{-- Kolom Pilihan Akun (W-full/W-5/12) --}}
                    <div class="w-full md:w-5/12 px-3 mb-4 md:mb-0">
                        <div class="form-group">
                            <label for="account_id" class="block text-xs font-bold text-gray-500 uppercase dark:text-slate-400 mb-1">Pilih Akun:</label>
                            <select name="account_id" id="account_id"
                                    class="block w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="">-- Pilih Akun --</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}" {{ old('account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ $account->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Kolom Tanggal Mulai (W-1/4) --}}
                    <div class="w-full md:w-1/4 px-3 mb-4 md:mb-0">
                        <div class="form-group">
                            <label for="start_date" class="block text-xs font-bold text-gray-500 uppercase dark:text-slate-400 mb-1">Dari Tanggal:</label>
                            <input type="date" name="start_date" id="start_date"
                                   class="block w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                                   value="{{ old('start_date', now()->startOfMonth()->toDateString()) }}" required>
                        </div>
                    </div>

                    {{-- Kolom Tanggal Akhir (W-1/4) --}}
                    <div class="w-full md:w-1/4 px-3 mb-4 md:mb-0">
                        <div class="form-group">
                            <label for="end_date" class="block text-xs font-bold text-gray-500 uppercase dark:text-slate-400 mb-1">Sampai Tanggal:</label>
                            <input type="date" name="end_date" id="end_date"
                                   class="block w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                                   value="{{ old('end_date', now()->toDateString()) }}" required>
                        </div>
                    </div>

                    {{-- Tombol Submit (W-1/12) --}}
                    <div class="w-full md:w-1/12 px-3">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-md text-sm font-medium w-full transition">
                            Lihat
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
