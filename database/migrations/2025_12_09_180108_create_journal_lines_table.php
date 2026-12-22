<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('journal_lines', function (Blueprint $table) {
            $table->id(); // line_id

            // Relasi (Wajib)
            $table->foreignId('journal_header_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained('accounts'); // Sambung ke COA

            // Angka Keuangan
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);

            // Detail Tambahan (Kelas Tinggi)
            $table->string('line_description')->nullable(); // Ket. per baris
            $table->string('cost_center')->nullable(); // Unit Biaya
            $table->string('contact_name')->nullable(); // Pihak Terkait (Vendor/Customer)
            $table->string('ref_transaction')->nullable(); // Referensi silang

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_lines');
    }
};
