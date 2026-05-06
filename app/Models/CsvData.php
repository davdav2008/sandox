<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CsvData extends Model
{
    protected $fillable = ['csv_file_id', 'name', 'email', 'category', 'amount', 'date', 'row_data'];

    protected $casts = [
        'row_data' => 'array',
    ];

    public function csvFile()
    {
        return $this->belongsTo(CsvFile::class);
    }
}
