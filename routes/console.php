<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('testaccounts:bewaar', function () {
    $count = \Database\Seeders\TestAccountSeeder::snapshot();
    $this->info("{$count} lokale testaccounts versleuteld opgeslagen.");
})->purpose('Vervang de lokale kopie door alle huidige accounts met test in het e-mailadres');
