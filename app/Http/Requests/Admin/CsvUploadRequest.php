<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CsvUploadRequest extends FormRequest
{
    #[\Override]
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>|string>
     */
    #[\Override]
    public function rules(): array
    {
        return [
            'csv_file' => [
                'required',
                'file',
                'extensions:csv',
                'mimetypes:text/csv,text/plain,text/comma-separated-values,application/csv,application/vnd.ms-excel',
                'max:102400',
                Rule::file()->types(['csv']),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! $value instanceof UploadedFile) {
                        return;
                    }

                    if (Str::lower($value->getClientOriginalExtension()) !== 'csv') {
                        $fail('The csv file field must be a CSV file.');
                        return;
                    }

                    $sample = file_get_contents($value->getRealPath(), false, null, 0, 4096);
                    if ($sample === false) {
                        $fail('The csv file could not be read.');
                        return;
                    }

                    // Reject binary files while allowing UTF-8 CSV text content.
                    if (preg_match('//u', $sample) !== 1) {
                        $fail('The csv file must contain readable text data.');
                        return;
                    }

                    $firstLine = $sample
                        |> (fn (string $content): array => preg_split('/\R/u', $content, 2) ?: [])
                        |> array_first(...);
                    $firstLine = is_string($firstLine) ? $firstLine : '';
                    if (! str_contains($firstLine, ',')) {
                        $fail('The csv file must contain comma-separated values.');
                    }
                },
            ],
        ];
    }
}
