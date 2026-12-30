<?php

use App\Models\Commodity;
use App\Models\Market;
use App\Models\PriceReport;

/** Every field with every JSON type: any answer is fine except a server error. */
dataset('json values', [
    'float' => [1e30], 'big int' => [PHP_INT_MAX], 'negative' => [-1], 'decimal' => [1.5], 'zero' => [0],
    'true' => [true], 'false' => [false], 'null' => [null], 'list' => [[1]], 'nested' => [[['a' => 1]]], 'object' => [['a' => 'b']],
    'word' => ['abc'], 'exponent' => ['1e5'], 'long digits' => ['99999999999999999999'], 'long text' => [str_repeat('x', 5000)],
]);

it('never answers a wrong JSON type with a server error', function (mixed $value) {
    actingAsAdmin();
    $commodity = Commodity::factory()->create();
    $market = Market::factory()->create();
    $report = PriceReport::factory()->create();
    $dates = ['from' => '2026-01-01', 'to' => '2026-01-05'];

    $requests = [
        ['GET', 'commodities', ['category' => 'a', 'q' => 'a', 'page' => 1, 'per_page' => 5]],
        ['GET', 'markets', ['city' => 'a', 'region' => 'a', 'page' => 1, 'per_page' => 5]],
        ['GET', 'srps', ['commodity_id' => 1, 'page' => 1, 'per_page' => 5]],
        ['GET', 'price-reports', [...$dates, 'commodity_id' => 1, 'market_id' => 1, 'flagged' => 1, 'include_hidden' => 1, 'page' => 1, 'per_page' => 5]],
        ['GET', "commodities/{$commodity->id}/trend", [...$dates, 'market_id' => $market->id]],
        ['GET', "commodities/{$commodity->id}/compare", ['days' => 7, 'market_id' => $market->id]],
        ['POST', 'commodities', ['name' => 'a', 'category' => 'a', 'unit' => 'kg']],
        ['PUT', "commodities/{$commodity->id}", ['name' => 'a', 'category' => 'a', 'unit' => 'kg']],
        ['POST', 'markets', ['name' => 'a', 'city' => 'a', 'region' => 'a']],
        ['PUT', "markets/{$market->id}", ['name' => 'a', 'city' => 'a', 'region' => 'a']],
        ['POST', 'srps', ['commodity_id' => $commodity->id, 'price' => 5, 'effective_date' => '2026-01-01']],
        ['POST', 'srps/import', ['file' => 'x', 'effective_date' => '2026-01-01']],
        ['POST', 'price-reports', ['commodity_id' => $commodity->id, 'market_id' => $market->id, 'price' => 5, 'reported_at' => '2026-01-01']],
        ['POST', "price-reports/{$report->id}/hide", ['reason' => 'a']],
        ['POST', 'auth/register', ['name' => 'M', 'email' => 'm@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass', 'device_name' => 'x']],
        ['POST', 'auth/login', ['email' => 'm@example.com', 'password' => 'secret-pass', 'device_name' => 'x']],
        ['POST', 'auth/forgot-password', ['email' => 'm@example.com']],
        ['POST', 'auth/reset-password', ['token' => 'x', 'email' => 'm@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass']],
    ];

    $failures = [];
    foreach ($requests as [$method, $path, $body]) {
        foreach (array_keys($body) as $field) {
            $this->app['cache']->flush();
            $status = $this->json($method, "/api/v1/{$path}", [...$body, $field => $value])->status();
            if ($status >= 500 || $status === 405 || ($status === 404 && $method !== 'GET')) {
                $failures[] = "{$method} {$path} {$field}: {$status}";
            }
        }
    }

    expect($failures)->toBe([]);
})->with('json values');
