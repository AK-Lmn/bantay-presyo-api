<?php

use App\Models\Commodity;
use App\Models\Market;
use App\Models\PriceReport;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'stats' => [
            'commodities_count' => Commodity::query()->count(),
            'markets_count' => Market::query()->count(),
            'flagged_count' => PriceReport::query()->visible()->where('is_flagged', true)->count(),
        ],
    ]);
});

// Docs are generated with `php artisan scribe:generate` and committed, so these
// routes work in production where Scribe (a dev dependency) is not installed.
Route::view('docs', 'scribe.index')->name('scribe');

Route::get('docs.postman', fn () => response()->file(
    storage_path('app/private/scribe/collection.json'),
    ['Content-Type' => 'application/json'],
))->name('scribe.postman');

Route::get('docs.openapi', fn () => response()->file(
    storage_path('app/private/scribe/openapi.yaml'),
    ['Content-Type' => 'application/yaml'],
))->name('scribe.openapi');
