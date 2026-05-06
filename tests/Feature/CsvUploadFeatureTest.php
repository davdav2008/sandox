<?php

namespace Tests\Feature;

use App\Models\CsvData;
use App\Models\CsvFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CsvUploadFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_upload_csv_and_rows_are_stored(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $csv = UploadedFile::fake()->createWithContent(
            'clients.csv',
            "name,email,category,amount,date\nJohn,john@example.com,Tech,100.00,2026-01-01\nJane,jane@example.com,Retail,200.00,2026-02-01"
        );

        $response = $this->actingAs($user)->post(route('admin.csv.upload'), [
            'csv_file' => $csv,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('csv_files', 1);
        $this->assertDatabaseCount('csv_data', 2);

        $storedFile = CsvFile::query()->first();
        $this->assertSame(['name', 'email', 'category', 'amount', 'date'], $storedFile->headers);
        $this->assertSame(2, $storedFile->row_count);
        $this->assertNotNull($storedFile->uploaded_at);
    }

    public function test_duplicate_csv_content_is_rejected_by_hash(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $content = "name,email,category,amount,date\nJohn,john@example.com,Tech,100.00,2026-01-01";

        $first = UploadedFile::fake()->createWithContent('clients.csv', $content);
        $second = UploadedFile::fake()->createWithContent('clients-copy.csv', $content);

        $this->actingAs($user)->post(route('admin.csv.upload'), ['csv_file' => $first]);
        $response = $this->actingAs($user)->post(route('admin.csv.upload'), ['csv_file' => $second]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'This file has already been uploaded.');

        $this->assertDatabaseCount('csv_files', 1);
        $this->assertDatabaseCount('csv_data', 1);
    }

    public function test_uploading_same_file_name_with_different_content_marks_change_message(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $first = UploadedFile::fake()->createWithContent(
            'clients.csv',
            "name,email,category,amount,date\nJohn,john@example.com,Tech,100.00,2026-01-01"
        );

        $second = UploadedFile::fake()->createWithContent(
            'clients.csv',
            "name,email,category,amount,date\nJohn,john@example.com,Tech,100.00,2026-01-01\nBob,bob@example.com,Ops,300.00,2026-03-01"
        );

        $this->actingAs($user)->post(route('admin.csv.upload'), ['csv_file' => $first]);
        $response = $this->actingAs($user)->post(route('admin.csv.upload'), ['csv_file' => $second]);

        $response->assertSessionHas('success', 'CSV data uploaded. This file name was uploaded before and content has changed.');

        $this->assertDatabaseCount('csv_files', 2);
        $this->assertSame(3, CsvData::query()->count());
    }

    public function test_non_csv_file_is_rejected(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $dmg = UploadedFile::fake()->createWithContent(
            'installer.dmg',
            random_bytes(2048)
        );

        $response = $this->actingAs($user)
            ->from(route('admin.csv.index'))
            ->post(route('admin.csv.upload'), [
                'csv_file' => $dmg,
            ]);

        $response->assertRedirect(route('admin.csv.index'));
        $response->assertSessionHasErrors('csv_file');
        $this->assertDatabaseCount('csv_files', 0);
        $this->assertDatabaseCount('csv_data', 0);
    }

    public function test_upload_with_non_standard_header_order_maps_fields_safely(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $csv = UploadedFile::fake()->createWithContent(
            'products.csv',
            "kind,name,sku,material,price,production_year\nfruit,Apple,AB123CD,Cotton,12.50,2024\nshoe,Runner,ZX987YU,Leather,89.90,2023"
        );

        $response = $this->actingAs($user)->post(route('admin.csv.upload'), [
            'csv_file' => $csv,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('csv_data', 2);
        $this->assertDatabaseHas('csv_data', [
            'name' => 'Apple',
            'category' => 'fruit',
            'amount' => 12.50,
        ]);
    }
}
