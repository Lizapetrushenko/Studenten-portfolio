<?php

use App\Http\Controllers\Api\AccountApiController;
use App\Http\Controllers\Api\PortfolioApiController;
use App\Http\Controllers\TokenAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'data' => [
        [
            'method' => 'POST',
            'path' => '/api/token-login',
            'authentication' => false,
            'description' => 'Log in en ontvang een API-token dat 60 minuten geldig is.',
        ],
        [
            'method' => 'GET',
            'path' => '/api/me',
            'authentication' => 'Bearer token',
            'description' => 'Bekijk de gegevens van de gebruiker bij het token.',
        ],
        [
            'method' => 'GET',
            'path' => '/api/portfolio',
            'authentication' => 'Bearer token, studentaccount',
            'description' => 'Bekijk het eigen portfolio en bewijsstukken.',
        ],
        [
            'method' => 'GET',
            'path' => '/api/work-processes',
            'authentication' => 'Bearer token, studentaccount',
            'description' => 'Bekijk de werkprocessen van de groepen van de student.',
        ],
    ],
]));

Route::post('/token-login', [TokenAuthController::class, 'login'])->name('token.api.login');

Route::middleware('api.token')->group(function () {
    Route::get('/me', [AccountApiController::class, 'show']);
    Route::get('/portfolio', [PortfolioApiController::class, 'show']);
    Route::get('/work-processes', [PortfolioApiController::class, 'workProcesses']);
});
