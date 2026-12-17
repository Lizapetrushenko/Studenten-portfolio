<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\{Crypt, DB, File};
use Illuminate\Database\Seeder;

class TestAccountSeeder extends Seeder
{
    private const FILE = 'app/private/local-test-users.enc';

    public static function snapshot(): int
    {
        if (! app()->environment('local')) {
            throw new \RuntimeException('Alleen beschikbaar in de lokale omgeving.');
        }

        $accounts = DB::table('users')->whereRaw("LOWER(email) LIKE '%test%'")
            ->orderBy('id')->get([
                'name', 'email', 'email_verified_at', 'password', 'role', 'is_admin',
                'username', 'first_name', 'last_name', 'preferred_name', 'student_number',
                'leerweg', 'education', 'study_type', 'mfa_enabled', 'mfa_secret',
            ]);

        if ($accounts->isEmpty()) {
            throw new \RuntimeException('Geen testaccounts gevonden. De bestaande kopie blijft behouden.');
        }

        $path = storage_path(self::FILE);
        File::ensureDirectoryExists(dirname($path));
        File::replace($path, Crypt::encryptString($accounts->toJson(JSON_THROW_ON_ERROR)));
        return $accounts->count();
    }

    private function restoreLocalAccounts(): void
    {
        $path = storage_path(self::FILE);
        if (! app()->environment('local') || ! is_file($path)) {
            return;
        }

        $accounts = json_decode(Crypt::decryptString(File::get($path)), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($accounts) {
            foreach ($accounts as $account) {
                if (! DB::table('users')->where('email', $account['email'])->exists()) {
                    DB::table('users')->insert($account + ['created_at' => now(), 'updated_at' => now()]);
                }
            }
        });
    }

    public function run(): void
    {
        $this->restoreLocalAccounts();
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
