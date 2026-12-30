<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Postgres text columns take neither invalid UTF-8 nor null bytes, and bcrypt rejects null bytes too.
 */
class RejectUnstorableText
{
    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();

        array_walk_recursive($input, function (mixed $value): void {
            if (is_string($value) && (! mb_check_encoding($value, 'UTF-8') || str_contains($value, "\0"))) {
                abort(400);
            }
        });

        return $next($request);
    }
}
