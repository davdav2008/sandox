<?php

namespace Tests\Unit;

use App\Data\CsvImportResult;
use PHPUnit\Framework\TestCase;

class CsvImportResultTest extends TestCase
{
    public function test_duplicate_factory_returns_non_imported_result(): void
    {
        $result = CsvImportResult::duplicate('Duplicate');

        $this->assertFalse($result->imported);
        $this->assertSame('Duplicate', $result->message);
        $this->assertNull($result->csvFileId);
    }

    public function test_success_factory_returns_expected_payload(): void
    {
        $result = CsvImportResult::success('Uploaded', 10, 3, true);

        $this->assertTrue($result->imported);
        $this->assertSame('Uploaded', $result->message);
        $this->assertSame(10, $result->csvFileId);
        $this->assertSame(3, $result->rowCount);
        $this->assertTrue($result->changedFromPreviousUpload);
    }
}
