<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['filename', 'path', 'hash', 'headers', 'row_count', 'uploaded_at'])]
class CsvFile extends Model
{
    #[\Override]
    protected function casts(): array
    {
        return [
            'headers' => 'array',
            'uploaded_at' => 'datetime',
        ];
    }

    public function csvData(): HasMany
    {
        return $this->hasMany(CsvData::class);
    }

    public function scopeLatestUploads(Builder $query): Builder
    {
        return $query->latest('uploaded_at')->latest('id');
    }
}
