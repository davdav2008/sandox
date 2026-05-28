<?php

namespace App\Livewire;

use App\Models\CsvData;
use App\Models\CsvFile;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class CsvTable extends Component
{
    use WithPagination;

    public string $fileId = '';

    /** @var array<int, string> */
    public array $columnSearch = [];

    public string $sortColumn = '';

    public string $sortDirection = 'asc';

    /** @var array<int, string> Resolved JSON keys aligned to current file headers (not Livewire-persisted). */
    private array $tableJsonKeys = [];

    public function updatedFileId(): void
    {
        $this->resetPage();
        $this->resetColumnStateForFile();
    }

    public function updatedColumnSearch(): void
    {
        $this->resetPage();
    }

    public function sortByIndex(int $index): void
    {
        $headers = $this->currentHeaders();
        if (! isset($headers[$index])) {
            return;
        }
        $header = $headers[$index];
        if ($this->sortColumn === $header) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $header;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function clearColumnControls(): void
    {
        $headers = $this->currentHeaders();
        $this->columnSearch = array_fill(0, count($headers), '');
        $this->sortColumn = '';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    /**
     * Cell text for the grid (uses JSON keys resolved against real row_data, then legacy columns).
     */
    public function csvCell(CsvData $row, int $index): string
    {
        $headers = $this->currentHeaders();
        $header = $headers[$index] ?? '';
        $jsonKey = $this->tableJsonKeys[$index] ?? $header;

        $rowData = $row->row_data;
        if (is_array($rowData) && $rowData !== []) {
            if (array_key_exists($jsonKey, $rowData)) {
                $v = $rowData[$jsonKey];
                if ($v !== null && $v !== '') {
                    return (string) $v;
                }
            }
            foreach ($rowData as $k => $val) {
                if (is_string($k) && strcasecmp($this->stripBom(trim($k)), $this->stripBom(trim($header))) === 0 && $val !== null && $val !== '') {
                    return (string) $val;
                }
            }
        }

        $legacy = $this->legacyScalarFromModel($row, $header);

        return $legacy !== '' ? $legacy : '—';
    }

    #[\Override]
    public function render()
    {
        $files = CsvFile::query()
            ->latestUploads()
            ->select('id', 'filename', 'headers', 'row_count')
            ->withCount('csvData')
            ->get()
            ->each(function (CsvFile $file): void {
                $storedCount = is_numeric($file->row_count) ? (int) $file->row_count : null;
                $actualCount = isset($file->csv_data_count) ? (int) $file->csv_data_count : 0;

                // Older imports may have stale row_count=0 while rows exist.
                $file->setAttribute(
                    'display_row_count',
                    $storedCount === 0 && $actualCount > 0
                        ? $actualCount
                        : ($storedCount ?? $actualCount),
                );
            });

        $activeFileId = $this->fileId !== '' ? (int) $this->fileId : null;
        $dynamicHeaders = $this->resolveHeaders($files, $activeFileId);

        $this->ensureColumnArraysMatchHeaders($dynamicHeaders);

        $sampleRowData = $this->firstNonEmptyRowData($activeFileId);
        $hasStructuredRowData = $sampleRowData !== [];
        $this->tableJsonKeys = $this->resolveJsonKeysFromSample($dynamicHeaders, $sampleRowData);

        $data = $activeFileId === null
            ? CsvData::query()->whereRaw('1 = 0')->paginate(10)
            : $this->buildDataQuery($activeFileId, $dynamicHeaders, $this->tableJsonKeys, $hasStructuredRowData)->paginate(10);

        return view('livewire.csv-table', [
            'csv_data' => $data,
            'files' => $files,
            'dynamicHeaders' => $dynamicHeaders,
            'activeFileId' => $activeFileId,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function firstNonEmptyRowData(?int $fileId): array
    {
        if ($fileId === null) {
            return [];
        }

        $cursor = CsvData::query()
            ->where('csv_file_id', $fileId)
            ->whereNotNull('row_data')
            ->orderBy('id')
            ->cursor();

        foreach ($cursor as $sample) {
            $rowData = $sample->row_data;
            if (is_array($rowData) && $rowData !== []) {
                return $rowData;
            }
        }

        return [];
    }

    /**
     * @param  \Illuminate\Support\Collection<int, CsvFile>  $files
     * @return array<int, string>
     */
    private function resolveHeaders($files, ?int $activeFileId): array
    {
        if ($activeFileId === null) {
            return [];
        }

        $file = $files->firstWhere('id', $activeFileId);

        return is_array($file?->headers) ? array_values(array_filter($file->headers, fn ($h): bool => is_string($h) && trim($h) !== '')) : [];
    }

    /**
     * @param  array<int, string>  $headers
     */
    private function ensureColumnArraysMatchHeaders(array $headers): void
    {
        if (count($this->columnSearch) !== count($headers)) {
            $this->columnSearch = array_fill(0, count($headers), '');
        }
    }

    private function resetColumnStateForFile(): void
    {
        $headers = $this->currentHeaders();
        $this->columnSearch = array_fill(0, count($headers), '');
        $this->sortColumn = '';
        $this->sortDirection = 'asc';
    }

    /**
     * @return array<int, string>
     */
    private function currentHeaders(): array
    {
        if ($this->fileId === '') {
            return [];
        }

        $file = CsvFile::query()->find((int) $this->fileId);

        return is_array($file?->headers)
            ? array_values(array_filter($file->headers, fn ($h): bool => is_string($h) && trim($h) !== ''))
            : [];
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<string, mixed>  $rowData
     * @return array<int, string>
     */
    private function resolveJsonKeysFromSample(array $headers, array $rowData): array
    {
        return array_map(fn (string $h): string => $this->pickJsonKey($h, $rowData), $headers);
    }

    /**
     * @param  array<string, mixed>  $rowData
     */
    private function pickJsonKey(string $header, array $rowData): string
    {
        if (array_key_exists($header, $rowData)) {
            return $header;
        }

        $normalized = $this->stripBom(trim($header));

        foreach (array_keys($rowData) as $k) {
            if (is_string($k) && strcasecmp($this->stripBom(trim($k)), $normalized) === 0) {
                return $k;
            }
        }

        return $header;
    }

    private function stripBom(string $value): string
    {
        $stripped = preg_replace('/^\xEF\xBB\xBF/u', '', $value);

        return $stripped ?? $value;
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, string>  $jsonKeys
     */
    private function buildDataQuery(int $fileId, array $headers, array $jsonKeys, bool $hasStructuredRowData): Builder
    {
        $query = CsvData::query()->where('csv_file_id', $fileId);

        foreach ($headers as $index => $header) {
            $needle = $this->columnSearch[$index] ?? '';
            if (! is_string($needle) || trim($needle) === '') {
                continue;
            }
            $jsonKey = $jsonKeys[$index] ?? $header;
            $like = '%'.$this->escapeLike(trim($needle)).'%';
            $legacyCol = $this->legacyColumnForHeader($header);

            if ($hasStructuredRowData && $legacyCol !== null) {
                $query->where(fn (Builder $sub): mixed => $sub
                    ->where("row_data->{$jsonKey}", 'like', $like)
                    ->orWhere($legacyCol, 'like', $like));
            } elseif ($hasStructuredRowData) {
                $query->where("row_data->{$jsonKey}", 'like', $like);
            } elseif ($legacyCol !== null) {
                $query->where($legacyCol, 'like', $like);
            }
        }

        if ($this->sortColumn !== '' && in_array($this->sortColumn, $headers, true)) {
            $sortIndex = array_search($this->sortColumn, $headers, true);
            $sortJsonKey = $sortIndex !== false ? ($jsonKeys[$sortIndex] ?? $this->sortColumn) : $this->sortColumn;
            $legacySort = $this->legacyColumnForHeader($this->sortColumn);
            if ($hasStructuredRowData) {
                $query->orderBy("row_data->{$sortJsonKey}", $this->sortDirection === 'desc' ? 'desc' : 'asc');
            } elseif ($legacySort !== null) {
                $query->orderBy($legacySort, $this->sortDirection === 'desc' ? 'desc' : 'asc');
            } else {
                $query->latest('id');
            }
        } else {
            $query->latest('id');
        }

        return $query;
    }

    private function legacyColumnForHeader(string $header): ?string
    {
        $h = mb_strtolower(trim($header));

        return match (true) {
            in_array($h, ['name', 'title'], true) => 'name',
            in_array($h, ['email', 'mail'], true) => 'email',
            in_array($h, ['category', 'kind', 'type'], true) => 'category',
            in_array($h, ['amount', 'price', 'value', 'cost'], true) => 'amount',
            $h === 'date' => 'date',
            default => null,
        };
    }

    private function legacyScalarFromModel(CsvData $row, string $header): string
    {
        $col = $this->legacyColumnForHeader($header);
        if ($col === null) {
            return '';
        }

        $v = $row->getAttribute($col);
        if ($v === null || $v === '') {
            return '';
        }

        return is_scalar($v) ? (string) $v : '';
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
