<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Read here and not in bootstrap/app.php, which runs before .env is loaded.
        if ($proxies = config('app.trusted_proxies')) {
            TrustProxies::at($proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }

        Model::shouldBeStrict(! $this->app->isProduction());

        Gate::define('admin', fn (User $user) => $user->is_admin);

        // Sanctum looks tokens up by the id in front, and a longer number overflows a Postgres bigint.
        Sanctum::getAccessTokenFromRequestUsing(function (Request $request): ?string {
            $token = (string) $request->bearerToken();

            return preg_match('/^\d{1,18}\|[\w-]+$/D', $token) ? $token : null;
        });

        RateLimiter::for('auth', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        RateLimiter::for('price-reports', fn (Request $request) => [
            Limit::perMinute(config('prices.reports_per_minute'))->by('minute:'.$request->user()?->id),
            Limit::perDay(config('prices.reports_per_day'))->by('day:'.$request->user()?->id),
        ]);

        ResetPassword::createUrlUsing(fn (User $user, string $token) => rtrim((string) config('app.frontend_url'), '/')
            .'/reset-password?'.http_build_query(['token' => $token, 'email' => $user->getEmailForPasswordReset()]));

        // /up intentionally does not touch the database: UptimeRobot hits it
        // every 5 minutes, and a DB check keeps Neon compute awake 24/7,
        // burning the free-tier CU-hour allowance.
    }
}
