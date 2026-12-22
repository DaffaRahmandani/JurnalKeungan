<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalHeader extends Model
{
    protected $fillable = [
        'journal_number', 'reference_no', 'transaction_date', 'period',
        'journal_type', 'department', 'project_name', 'description',
        'status', 'created_by', 'approved_by'
    ];

    // Header punya banyak baris (One to Many)
    public function lines()
    {
        return $this->hasMany(JournalLine::class);
    }
}
