<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TestAccountSeeder extends Seeder
{
    public function run(): void
    {
        $hash = config('test_account.password_hash');
        if (! app()->environment(['local', 'testing']) || ! $hash) {
            return;
        }

        if (! password_get_info($hash)['algo']) {
            throw new \RuntimeException('TEST_ACCOUNT_PASSWORD_HASH moet een geldige wachtwoordhash bevatten.');
        }

        User::withoutEvents(fn () => User::unguarded(fn () => User::firstOrCreate(
            ['email' => User::TEST_ACCOUNT_EMAIL],
            [
                'name' => 'Testaccount',
                'role' => 'test_account',
                'email_verified_at' => now(),
                'password' => $hash,
            ],
        )));
    }
}
