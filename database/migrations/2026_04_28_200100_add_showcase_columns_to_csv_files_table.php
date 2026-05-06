<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('csv_files', function (Blueprint $table) {
            if (! Schema::hasColumn('csv_files', 'row_count')) {
                $table->unsignedInteger('row_count')->default(0)->after('headers');
            }

            if (! Schema::hasColumn('csv_files', 'uploaded_at')) {
                $table->timestamp('uploaded_at')->nullable()->after('row_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('csv_files', function (Blueprint $table) {
            if (Schema::hasColumn('csv_files', 'uploaded_at')) {
                $table->dropColumn('uploaded_at');
            }

            if (Schema::hasColumn('csv_files', 'row_count')) {
                $table->dropColumn('row_count');
            }
        });
    }
};
