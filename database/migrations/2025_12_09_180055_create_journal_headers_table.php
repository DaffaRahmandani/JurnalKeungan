<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_headers', function (Blueprint $table) {
            $table->id(); // ID Unik

            // 1. Identitas Transaksi
            $table->string('journal_number')->unique(); // JNL-2025-0001
            $table->string('reference_no')->nullable(); // No Invoice/Bukti
            $table->date('transaction_date'); // Tanggal
            $table->string('period', 7); // 2025-12

            // 2. Informasi & Klasifikasi
            $table->text('description'); // Keterangan Utama
            $table->string('journal_type')->default('Jurnal Umum');
            $table->string('department')->nullable(); // Keuangan/HRD
            $table->string('project_name')->nullable(); // <--- FITUR BARU (Proyek)
            $table->string('contact_name')->nullable(); // Vendor/Customer

            // 3. Bukti Fisik
            $table->string('attachment')->nullable(); // <--- FITUR BARU (Upload File)

            // 4. Status & Audit
            $table->enum('status', ['DRAFT', 'POSTED', 'APPROVED', 'VOID'])->default('DRAFT');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_headers');
    }
};
