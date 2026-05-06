<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleCsvDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_download_example_csv(): void
    {
        $this->get(route('admin.csv.example'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_download_randomized_example_csv(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.csv.example'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $lines = $this->csvLines($content);

        $this->assertNotEmpty($lines);

        $headers = str_getcsv($lines[0]);
        $entryCount = count($lines) - 1;

        $this->assertGreaterThanOrEqual(5, count($headers));
        $this->assertLessThanOrEqual(12, count($headers));
        $this->assertGreaterThanOrEqual(30, $entryCount);
        $this->assertLessThanOrEqual(120, $entryCount);

        foreach (array_slice($lines, 1, 5) as $line) {
            $this->assertCount(count($headers), str_getcsv($line));
        }
    }

    public function test_authenticated_user_can_request_fixed_entry_count(): void
    {
        $user = User::factory()->create();
        $requestedEntries = 77;

        $response = $this->actingAs($user)->get(route('admin.csv.example', [
            'entries' => $requestedEntries,
        ]));

        $response->assertOk();

        $content = $response->streamedContent();
        $lines = $this->csvLines($content);

        $this->assertCount($requestedEntries + 1, $lines); // +1 for header row
    }

    public function test_entries_parameter_is_capped_for_system_safety(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('admin.csv.index'))
            ->get(route('admin.csv.example', [
                'entries' => 3000000,
            ]));

        $response->assertRedirect(route('admin.csv.index'));
        $response->assertSessionHasErrors('entries');
    }

    /**
     * @return array<int, string>
     */
    private function csvLines(string $csv): array
    {
        $rawLines = preg_split('/\r\n|\r|\n/', trim($csv));
        $lines = is_array($rawLines) ? $rawLines : [];

        return array_values(array_filter($lines, static fn (string $line): bool => $line !== ''));
    }
}
