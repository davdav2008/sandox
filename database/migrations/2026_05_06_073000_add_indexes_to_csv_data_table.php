<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('csv_data', function (Blueprint $table) {
            $table->index('csv_file_id');
            $table->index('category');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::table('csv_data', function (Blueprint $table) {
            $table->dropIndex(['csv_file_id']);
            $table->dropIndex(['category']);
            $table->dropIndex(['date']);
        });
    }
};
