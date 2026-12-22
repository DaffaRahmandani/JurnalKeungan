<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalLine extends Model
{
    // Kita sesuaikan dengan tabel baru 'journal_lines'
    protected $table = 'journal_lines';

    protected $fillable = [
        'journal_header_id',
        'account_id',
        'debit',
        'credit',


        'line_description',
        'cost_center',
        'contact_name',
        'ref_transaction'
    ];

    public function header()
    {
        return $this->belongsTo(JournalHeader::class, 'journal_header_id');
    }

    // Relasi ke Akun (COA)
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
