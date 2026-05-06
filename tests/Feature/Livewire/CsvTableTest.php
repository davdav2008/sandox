<?php

namespace Tests\Feature\Livewire;

use App\Livewire\CsvTable;
use App\Models\CsvData;
use App\Models\CsvFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CsvTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_step_one_shows_until_table_is_selected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test(CsvTable::class)
            ->assertSet('fileId', '')
            ->assertSee(__('Step 1: Choose a table'));
    }

    public function test_per_column_search(): void
    {
        $user = User::factory()->create();
        $file = CsvFile::query()->create([
            'filename' => 'demo.csv',
            'path' => 'csv_files/demo.csv',
            'hash' => hash('sha256', 'demo-content'),
            'headers' => ['name', 'email', 'category', 'amount', 'date'],
            'row_count' => 2,
            'uploaded_at' => now(),
        ]);

        CsvData::query()->create([
            'csv_file_id' => $file->id,
            'name' => 'John Carter',
            'email' => 'john@example.com',
            'category' => 'Tech',
            'amount' => 100,
            'date' => '2026-01-01',
            'row_data' => [
                'name' => 'John Carter',
                'email' => 'john@example.com',
                'category' => 'Tech',
                'amount' => '100.00',
                'date' => '2026-01-01',
            ],
        ]);

        CsvData::query()->create([
            'csv_file_id' => $file->id,
            'name' => 'Alice Moore',
            'email' => 'alice@example.com',
            'category' => 'Retail',
            'amount' => 200,
            'date' => '2026-01-02',
            'row_data' => [
                'name' => 'Alice Moore',
                'email' => 'alice@example.com',
                'category' => 'Retail',
                'amount' => '200.00',
                'date' => '2026-01-02',
            ],
        ]);

        $this->actingAs($user);

        Livewire::test(CsvTable::class)
            ->set('fileId', (string) $file->id)
            ->set('columnSearch.0', 'John')
            ->assertSee('John Carter')
            ->assertDontSee('Alice Moore')
            ->set('columnSearch.0', '')
            ->set('columnSearch.2', 'Retail')
            ->assertSee('Alice Moore')
            ->assertDontSee('John Carter');
    }

    public function test_column_sort_toggles_direction(): void
    {
        $user = User::factory()->create();
        $file = CsvFile::query()->create([
            'filename' => 'demo.csv',
            'path' => 'csv_files/demo.csv',
            'hash' => hash('sha256', 'sort-demo'),
            'headers' => ['name'],
            'row_count' => 2,
            'uploaded_at' => now(),
        ]);

        CsvData::query()->create([
            'csv_file_id' => $file->id,
            'name' => 'Zara',
            'email' => 'z@example.com',
            'category' => null,
            'amount' => null,
            'date' => null,
            'row_data' => ['name' => 'Zara'],
        ]);

        CsvData::query()->create([
            'csv_file_id' => $file->id,
            'name' => 'Amy',
            'email' => 'a@example.com',
            'category' => null,
            'amount' => null,
            'date' => null,
            'row_data' => ['name' => 'Amy'],
        ]);

        $this->actingAs($user);

        Livewire::test(CsvTable::class)
            ->set('fileId', (string) $file->id)
            ->call('sortByIndex', 0)
            ->assertSet('sortColumn', 'name')
            ->assertSet('sortDirection', 'asc')
            ->call('sortByIndex', 0)
            ->assertSet('sortDirection', 'desc');
    }

    public function test_legacy_rows_without_row_data_still_show_and_search(): void
    {
        $user = User::factory()->create();
        $file = CsvFile::query()->create([
            'filename' => 'legacy.csv',
            'path' => 'csv_files/legacy.csv',
            'hash' => hash('sha256', 'legacy-content'),
            'headers' => ['name', 'kind'],
            'row_count' => 1,
            'uploaded_at' => now(),
        ]);

        CsvData::query()->create([
            'csv_file_id' => $file->id,
            'name' => 'Legacy User',
            'email' => null,
            'category' => 'wholesale',
            'amount' => null,
            'date' => null,
            'row_data' => null,
        ]);

        $this->actingAs($user);

        Livewire::test(CsvTable::class)
            ->set('fileId', (string) $file->id)
            ->assertSee('Legacy User')
            ->assertSee('wholesale')
            ->set('columnSearch.1', 'whole')
            ->assertSee('Legacy User');
    }

    public function test_step_one_row_count_falls_back_to_actual_rows_when_stored_count_is_stale(): void
    {
        $user = User::factory()->create();
        $file = CsvFile::query()->create([
            'filename' => 'stale-count.csv',
            'path' => 'csv_files/stale-count.csv',
            'hash' => hash('sha256', 'stale-count-demo'),
            'headers' => ['name', 'email'],
            'row_count' => 0,
            'uploaded_at' => now(),
        ]);

        CsvData::query()->create([
            'csv_file_id' => $file->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'category' => null,
            'amount' => null,
            'date' => null,
            'row_data' => ['name' => 'Jane Doe', 'email' => 'jane@example.com'],
        ]);

        CsvData::query()->create([
            'csv_file_id' => $file->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'category' => null,
            'amount' => null,
            'date' => null,
            'row_data' => ['name' => 'John Doe', 'email' => 'john@example.com'],
        ]);

        $this->actingAs($user);

        Livewire::test(CsvTable::class)
            ->assertSee('stale-count.csv (2 rows)');
    }
}
