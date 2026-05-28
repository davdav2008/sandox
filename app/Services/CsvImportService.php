<?php

namespace App\Services;

use App\Data\CsvImportResult;
use App\Models\CsvData;
use App\Models\CsvFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use SplFileObject;

class CsvImportService
{
    private const INSERT_CHUNK_SIZE = 1000;

    #[\NoDiscard]
    public function import(UploadedFile $file): CsvImportResult
    {
        $hash = hash_file('sha256', $file->getRealPath());

        if (CsvFile::where('hash', $hash)->exists()) {
            return CsvImportResult::duplicate('This file has already been uploaded.');
        }

        $previousByName = CsvFile::query()
            ->where('filename', $file->getClientOriginalName())
            ->latest('id')
            ->first();

        $path = $file->store('csv_files');
        $csv = new SplFileObject($file->getRealPath());
        $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY);
        $csv->setCsvControl(',', '"', '\\');

        $headers = $this->sanitizeRow($csv->fgetcsv());

        return DB::transaction(function () use ($file, $path, $hash, $csv, $headers, $previousByName) {
            $csvFile = CsvFile::create([
                'filename' => $file->getClientOriginalName(),
                'path' => $path,
                'hash' => $hash,
                'headers' => $headers,
                'row_count' => 0,
                'uploaded_at' => now(),
            ]);

            $rowCount = 0;

            $headerIndex = $this->headerIndexMap($headers);

            $pendingRows = [];
            $now = now();

            while (! $csv->eof()) {
                $raw = $csv->fgetcsv();

                if (! is_array($raw)) {
                    continue;
                }

                $row = $this->sanitizeRow($raw);
                if ($row === []) {
                    continue;
                }

                $payload = $this->mapRowToCsvDataPayload($row, $headerIndex);
                $rowData = $this->buildRowData($headers, $row);

                $pendingRows[] = [
                    'csv_file_id' => $csvFile->id,
                    'name' => $payload['name'],
                    'email' => $payload['email'],
                    'category' => $payload['category'],
                    'amount' => $payload['amount'],
                    'date' => $payload['date'],
                    'row_data' => json_encode($rowData, JSON_UNESCAPED_UNICODE),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($pendingRows) >= self::INSERT_CHUNK_SIZE) {
                    CsvData::query()->insert($pendingRows);
                    $pendingRows = [];
                }

                $rowCount++;
            }

            if ($pendingRows !== []) {
                CsvData::query()->insert($pendingRows);
            }

            $csvFile->update(['row_count' => $rowCount]);

            $changed = $previousByName !== null && $previousByName->hash !== $hash;

            return CsvImportResult::success(
                message: $changed
                    ? 'CSV data uploaded. This file name was uploaded before and content has changed.'
                    : 'CSV data uploaded successfully.',
                csvFileId: $csvFile->id,
                rowCount: $rowCount,
                changedFromPreviousUpload: $changed,
            );
        }, attempts: 2);
    }

    /**
     * @param  array<int, string|null>|false  $row
     * @return array<int, string>
     */
    private function sanitizeRow(array|false $row): array
    {
        if ($row === false) {
            return [];
        }

        $values = $row
            |> (fn (array $items): array => array_map(
                static fn (?string $value): string => trim(self::stripBom((string) $value)),
                $items,
            ));

        $hasMeaningfulContent = $values
            |> collect(...)
            |> (fn ($items): bool => $items->contains(static fn (string $value): bool => $value !== ''));

        return $hasMeaningfulContent ? $values : [];
    }

    private static function stripBom(string $value): string
    {
        $stripped = preg_replace('/^\xEF\xBB\xBF/u', '', $value);

        return $stripped ?? $value;
    }

    /**
     * @param  array<int, string>  $headers
     * @return array<string, int>
     */
    private function headerIndexMap(array $headers): array
    {
        $map = [];
        foreach ($headers as $index => $header) {
            $key = mb_strtolower(trim($header));
            if ($key !== '') {
                $map[$key] = $index;
            }
        }

        return $map;
    }

    /**
     * @param  array<int, string>  $row
     * @param  array<string, int>  $headerIndex
     * @return array{name: ?string, email: ?string, category: ?string, amount: ?string, date: ?string}
     */
    private function mapRowToCsvDataPayload(array $row, array $headerIndex): array
    {
        $name = $this->pickValue($row, $headerIndex, ['name', 'title'], 0);
        $email = $this->pickValue($row, $headerIndex, ['email', 'mail'], 1);
        $category = $this->pickValue($row, $headerIndex, ['category', 'kind', 'type'], 2);
        $amountRaw = $this->pickValue($row, $headerIndex, ['amount', 'price', 'value', 'cost'], 3);
        $dateRaw = $this->pickValue($row, $headerIndex, ['date'], 4);

        return [
            'name' => $name,
            'email' => $email,
            'category' => $category,
            'amount' => $this->normalizeAmount($amountRaw),
            'date' => $this->normalizeDate($dateRaw),
        ];
    }

    /**
     * @param  array<int, string>  $row
     * @param  array<string, int>  $headerIndex
     * @param  array<int, string>  $candidates
     */
    private function pickValue(array $row, array $headerIndex, array $candidates, int $fallbackIndex): ?string
    {
        foreach ($candidates as $candidate) {
            if (isset($headerIndex[$candidate])) {
                $value = $row[$headerIndex[$candidate]] ?? null;
                return $value !== '' ? $value : null;
            }
        }

        $fallback = $row[$fallbackIndex] ?? null;
        return $fallback !== '' ? $fallback : null;
    }

    private function normalizeAmount(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = str_replace([',', ' '], ['', ''], $value);

        return is_numeric($normalized)
            ? number_format((float) $normalized, 2, '.', '')
            : null;
    }

    private function normalizeDate(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, string>  $row
     * @return array<string, string>
     */
    private function buildRowData(array $headers, array $row): array
    {
        $result = [];

        foreach ($headers as $index => $header) {
            $key = trim($header);
            if ($key === '') {
                continue;
            }

            $result[$key] = $row[$index] ?? '';
        }

        return $result;
    }
}
