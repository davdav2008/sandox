<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CsvUploadRequest;
use App\Models\CsvFile;
use App\Services\CsvImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvController extends Controller
{
    private const MIN_RANDOM_ENTRIES = 30;
    private const MAX_RANDOM_ENTRIES = 120;
    private const MIN_RANDOM_COLUMNS = 5;
    private const MAX_RANDOM_COLUMNS = 12;
    private const MAX_GENERATED_ENTRIES = 2000000;

    public function index(): View
    {
        return view('admin.csv.index', [
            'recentFiles' => CsvFile::query()->latestUploads()->take(5)->get(),
            'maxGeneratedEntries' => self::MAX_GENERATED_ENTRIES,
        ]);
    }

    public function upload(CsvUploadRequest $request, CsvImportService $importService): RedirectResponse
    {
        $result = $importService->import($request->file('csv_file'));

        if (! $result->imported) {
            return back()->with('error', $result->message);
        }

        return back()->with('success', $result->message);
    }

    public function downloadExample(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'entries' => ['nullable', 'integer', 'min:1', 'max:'.self::MAX_GENERATED_ENTRIES],
        ]);

        $entries = $validated['entries'] ?? random_int(self::MIN_RANDOM_ENTRIES, self::MAX_RANDOM_ENTRIES);
        $columnCount = random_int(self::MIN_RANDOM_COLUMNS, self::MAX_RANDOM_COLUMNS);
        $headers = $this->buildHeaders($columnCount);

        $fileName = 'example-data-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($entries, $headers): void {
            $out = fopen('php://output', 'wb');
            if ($out === false) {
                return;
            }

            fputcsv($out, $headers);

            for ($i = 0; $i < $entries; $i++) {
                fputcsv($out, $this->buildRow($headers));
            }

            fclose($out);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function buildHeaders(int $columnCount): array
    {
        $activeKinds = collect(['fruit', 'car', 'shoe', 'book', 'tool'])
            ->shuffle()
            ->take(random_int(2, 4))
            ->values()
            ->all();

        $common = ['kind', 'name', 'sku', 'price'];
        $kindSpecificMap = [
            'fruit' => ['origin_country', 'weight_kg', 'sugar_brix'],
            'car' => ['brand', 'model', 'fuel_type', 'horsepower'],
            'shoe' => ['brand', 'size_eu', 'material', 'sport'],
            'book' => ['author', 'genre', 'language', 'page_count'],
            'tool' => ['material', 'power_source', 'warranty_months'],
        ];

        $pool = collect($common);
        foreach ($activeKinds as $kind) {
            $pool = $pool->merge($kindSpecificMap[$kind] ?? []);
        }

        $headers = $pool->unique()->values();

        if ($headers->count() > $columnCount) {
            $required = collect(['kind', 'name', 'sku', 'price']);
            $optional = $headers->reject(fn (string $header): bool => $required->contains($header))
                ->shuffle()
                ->take(max(0, $columnCount - $required->count()));
            $headers = $required->merge($optional)->unique()->values();
        }

        return $headers->all();
    }

    /**
     * @param  array<int, string>  $headers
     * @return array<int, string|int|float>
     */
    private function buildRow(array $headers): array
    {
        $faker = fake();
        $kind = $faker->randomElement(['fruit', 'car', 'shoe', 'book', 'tool']);

        $name = match ($kind) {
            'fruit' => $faker->randomElement(['Apple', 'Banana', 'Orange', 'Mango', 'Pear', 'Grape']).' Batch',
            'car' => $faker->randomElement(['Sedan', 'SUV', 'Hatchback', 'Roadster', 'Pickup']).' Series',
            'shoe' => $faker->randomElement(['Sneaker', 'Loafer', 'Boot', 'Sandal', 'Runner']),
            'book' => $faker->randomElement(['Novel', 'Guide', 'Handbook', 'Manual', 'Biography']),
            default => $faker->randomElement(['Hammer', 'Drill', 'Wrench', 'Saw', 'Level']),
        };

        $common = [
            'kind' => $kind,
            'name' => $name,
            'sku' => strtoupper($faker->bothify('??###??')),
            'price' => number_format($faker->randomFloat(2, 1, 2000), 2, '.', ''),
        ];

        $byKind = [
            'fruit' => [
                'origin_country' => $faker->randomElement(['Spain', 'Italy', 'Brazil', 'Morocco', 'Greece']),
                'weight_kg' => number_format($faker->randomFloat(2, 0.1, 5), 2, '.', ''),
                'sugar_brix' => number_format($faker->randomFloat(1, 8, 22), 1, '.', ''),
            ],
            'car' => [
                'brand' => $faker->randomElement(['Toyota', 'BMW', 'Ford', 'Tesla', 'Honda']),
                'model' => strtoupper($faker->bothify('??-###')),
                'fuel_type' => $faker->randomElement(['petrol', 'diesel', 'hybrid', 'electric']),
                'horsepower' => (string) $faker->numberBetween(70, 650),
            ],
            'shoe' => [
                'brand' => $faker->randomElement(['Nike', 'Adidas', 'Puma', 'ASICS', 'New Balance']),
                'size_eu' => (string) $faker->numberBetween(35, 47),
                'material' => $faker->randomElement(['leather', 'mesh', 'canvas', 'synthetic']),
                'sport' => $faker->randomElement(['running', 'training', 'lifestyle', 'hiking']),
            ],
            'book' => [
                'author' => $faker->name(),
                'genre' => $faker->randomElement(['fiction', 'business', 'science', 'history', 'biography']),
                'language' => $faker->randomElement(['English', 'Spanish', 'French', 'German']),
                'page_count' => (string) $faker->numberBetween(80, 900),
            ],
            'tool' => [
                'material' => $faker->randomElement(['steel', 'alloy', 'plastic', 'wood']),
                'power_source' => $faker->randomElement(['manual', 'battery', 'electric', 'air']),
                'warranty_months' => (string) $faker->randomElement([6, 12, 24, 36]),
            ],
        ];

        $map = array_merge($common, $byKind[$kind] ?? []);

        $map = [
            ...$map,
        ];

        $row = [];
        foreach ($headers as $header) {
            $row[] = $map[$header] ?? '';
        }

        return $row;
    }
}
