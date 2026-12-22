<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalHeader extends Model
{
    // Izinkan semua kolom ini diisi
    protected $fillable = [
        'journal_number',
        'reference_no',
        'transaction_date',
        'period',
        'description',
        'journal_type',
        'department',
        'project_name',
        'contact_name',
        'attachment',
        'status',
        'created_by',
        'approved_by'
    ];

    // Relasi ke Baris (Lines)
    public function lines()
    {
        return $this->hasMany(JournalLine::class);
    }
}
