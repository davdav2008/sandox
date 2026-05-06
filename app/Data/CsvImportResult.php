<?php

namespace App\Data;

class CsvImportResult
{
    public function __construct(
        public readonly bool $imported,
        public readonly string $message,
        public readonly ?int $csvFileId = null,
        public readonly int $rowCount = 0,
        public readonly bool $changedFromPreviousUpload = false,
    ) {
    }

    public static function duplicate(string $message): self
    {
        return new self(imported: false, message: $message);
    }

    public static function success(
        string $message,
        int $csvFileId,
        int $rowCount,
        bool $changedFromPreviousUpload,
    ): self {
        return new self(
            imported: true,
            message: $message,
            csvFileId: $csvFileId,
            rowCount: $rowCount,
            changedFromPreviousUpload: $changedFromPreviousUpload,
        );
    }
}
