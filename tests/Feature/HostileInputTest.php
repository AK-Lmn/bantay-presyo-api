<?php

use App\Models\Commodity;
use App\Models\Market;
use App\Models\Srp;
use App\Models\User;
use Illuminate\Http\UploadedFile;

/**
 * Input that used to reach Postgres or bcrypt and come back as a 500.
 */
beforeEach(fn () => Commodity::factory()->create(['id' => 1]));

it('answers bad query strings with a client error', function (string $path, int $status) {
    $this->getJson("/api/v1/{$path}")->assertStatus($status);
})->with([
    'invalid UTF-8' => ['commodities?q=caf%e9', 400],
    'null byte' => ['markets?city=a%00b', 400],
    'word as id' => ['commodities/rice', 404],
    'huge commodity id' => ['commodities/99999999999999999999', 404],
    'huge market id' => ['markets/99999999999999999999', 404],
    'huge report id' => ['price-reports/99999999999999999999', 404],
    'huge commodity page' => ['commodities?page=99999999999999999', 422],
    'huge market page' => ['markets?page=99999999999999999', 422],
    'huge SRP page' => ['srps?page=99999999999999999', 422],
    'huge report page' => ['price-reports?page=99999999999999999', 422],
    'array as search' => ['commodities?q[]=x', 422],
    'array as category' => ['commodities?category[]=x', 422],
    'array as city' => ['markets?city[]=x', 422],
    'array as region' => ['markets?region[]=x', 422],
    'trend in year 0' => ['commodities/1/trend?to=0000-01-01', 422],
    'trend in year 1' => ['commodities/1/trend?to=0001-01-10', 422],
    'reports from year 0' => ['price-reports?from=0000-01-01', 422],
    'reports to year 0' => ['price-reports?to=0000-01-01', 422],
]);

it('still accepts loose values that worked before', function (string $path) {
    $this->getJson("/api/v1/{$path}")->assertOk();
})->with([
    'commodities?page=&q=&per_page=', 'commodities?page=0', 'markets?page=abc', 'srps?per_page=20.5', 'srps?commodity_id=1',
    'price-reports?from=1970-01-01', 'commodities/1/trend?from=1970-01-01&to=1970-02-01',
]);

it('rejects email addresses the mailer cannot send to', function (string $email) {
    $this->postJson('/api/v1/auth/register', [
        'name' => 'Maria', 'email' => $email, 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
    ])->assertUnprocessable();
})->with(['a(c)@example.com', 'ü@example.com']);

it('rejects malformed tokens', function (string $token) {
    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertUnauthorized();
})->with(['99999999999999999999|abc', '9223372036854775808|x', 'abc|x', '1|x', 'x']);

it('rejects passwords bcrypt cannot hash', function (string $password, int $status) {
    $this->postJson('/api/v1/auth/register', [
        'name' => 'Maria', 'email' => 'maria@example.com', 'password' => $password, 'password_confirmation' => $password,
    ])->assertStatus($status);

    $this->postJson('/api/v1/auth/reset-password', [
        'token' => 'x', 'email' => 'maria@example.com', 'password' => $password, 'password_confirmation' => $password,
    ])->assertStatus($status);
})->with([
    'null byte' => ["pass\0word1", 400],
    'over 72 bytes' => [str_repeat('é', 40), 422],
]);

it('answers 409 when another request takes the email first', function () {
    User::creating(function (User $user) {
        User::withoutEvents(fn () => User::factory()->create(['email' => $user->email]));
    });

    $this->postJson('/api/v1/auth/register', [
        'name' => 'Maria', 'email' => 'maria@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
    ])->assertConflict()->assertJsonPath('error.code', 'conflict');
});

it('rejects impossible dates on writes', function () {
    actingAsAdmin();
    $market = Market::factory()->create();

    $this->postJson('/api/v1/srps', ['commodity_id' => 1, 'price' => 50, 'effective_date' => '0000-01-01'])->assertUnprocessable();
    $this->postJson('/api/v1/price-reports', [
        'commodity_id' => 1, 'market_id' => $market->id, 'price' => 50, 'reported_at' => '0000-01-01',
    ])->assertUnprocessable();
});

it('rejects arrays where writes expect single values', function () {
    actingAsAdmin();

    $this->postJson('/api/v1/srps', ['commodity_id' => [1], 'price' => 50, 'effective_date' => '2026-01-01'])->assertUnprocessable();
    $this->postJson('/api/v1/markets', ['name' => 'Farmers', 'city' => ['QC'], 'region' => 'NCR'])->assertUnprocessable();
});

it('rejects bulletins with invalid text or dates', function (string $csv) {
    actingAsAdmin();

    $this->postJson('/api/v1/srps/import', ['file' => UploadedFile::fake()->createWithContent('srp.csv', $csv)])
        ->assertUnprocessable();

    expect(Srp::count())->toBe(0);
})->with([
    'Latin-1' => ["commodity,price,effective_date\ncaf\xe9,50,2026-01-01\n"],
    'year 0' => [fn () => "commodity,price,effective_date\n\"".Commodity::first()->name."\",50,0000-01-01\n"],
]);
