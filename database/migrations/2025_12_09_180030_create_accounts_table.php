<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // 1101
            $table->string('name'); // Kas Besar
            $table->string('type'); // Asset, Liability, Equity, Revenue, Expense
            $table->integer('level')->default(1); // 1 = Induk, 2 = Sub
            $table->string('parent_code')->nullable(); // Jika dia sub-akun
            $table->boolean('is_active')->default(true); // Aktif/Non-aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
