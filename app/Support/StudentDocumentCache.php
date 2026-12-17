<?php

namespace App\Support;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class StudentDocumentCache
{
    private const TTL_MINUTES = 60;
    private const DIRECTORY_CACHE_KEY = 'students:directory:encrypted:v1';

    public static function studentDirectory(): Collection
    {
        return self::rememberEncrypted(self::DIRECTORY_CACHE_KEY, function () {
            return User::where('role', 'student')
                ->with(['groups', 'reviewers'])
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();
        });
    }

    public static function portfolioForStudent(int $studentId): ?Portfolio
    {
        $cached = self::rememberEncrypted(self::portfolioCacheKey($studentId), function () use ($studentId) {
            return ['portfolio' => Portfolio::with('evidence')->where('user_id', $studentId)->first()];
        });

        return $cached['portfolio'];
    }

    public static function forgetStudentDirectory(): void
    {
        Cache::forget(self::DIRECTORY_CACHE_KEY);
    }

    public static function forgetStudent(int $studentId): void
    {
        self::forgetStudentDirectory();
        self::forgetPortfolio($studentId);
    }

    public static function forgetPortfolio(int $studentId): void
    {
        Cache::forget(self::portfolioCacheKey($studentId));
    }

    private static function rememberEncrypted(string $key, callable $query): mixed
    {
        $encrypted = Cache::remember($key, now()->addMinutes(self::TTL_MINUTES), function () use ($query) {
            return Crypt::encrypt($query());
        });

        return Crypt::decrypt($encrypted);
    }

    private static function portfolioCacheKey(int $studentId): string
    {
        return "students:{$studentId}:portfolio:encrypted:v1";
    }
}
