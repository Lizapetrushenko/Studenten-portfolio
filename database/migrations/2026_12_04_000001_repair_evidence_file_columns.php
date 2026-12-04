<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('evidence')) {
            return;
        }

        Schema::table('evidence', function (Blueprint $table): void {
            if (! Schema::hasColumn('evidence', 'file_path')) {
                $table->string('file_path')->nullable();
            }

            if (! Schema::hasColumn('evidence', 'original_file_name')) {
                $table->string('original_file_name')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Keep uploaded evidence metadata if this repair migration is rolled back.
    }
};
