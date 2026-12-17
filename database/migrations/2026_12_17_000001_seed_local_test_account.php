<?php

use Database\Seeders\TestAccountSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->environment('local')) {
            (new TestAccountSeeder())->run();
        }
    }

    public function down(): void
    {
        // Bewaar het account en bestaande portfolio's bij een rollback.
    }
};
