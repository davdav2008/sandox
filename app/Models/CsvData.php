<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['csv_file_id', 'name', 'email', 'category', 'amount', 'date', 'row_data'])]
class CsvData extends Model
{
    #[\Override]
    protected function casts(): array
    {
        return [
            'row_data' => 'array',
        ];
    }

    public function csvFile(): BelongsTo
    {
        return $this->belongsTo(CsvFile::class);
    }
}
