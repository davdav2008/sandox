<?php

namespace App\Data;

final readonly class CsvImportResult
{
    public function __construct(
        public bool $imported,
        public string $message,
        public ?int $csvFileId = null,
        public int $rowCount = 0,
        public bool $changedFromPreviousUpload = false,
    ) {
    }

    #[\NoDiscard]
    public static function duplicate(string $message): self
    {
        return new self(imported: false, message: $message);
    }

    #[\NoDiscard]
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
