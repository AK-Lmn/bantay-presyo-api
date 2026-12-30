<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    protected const DEFAULT_PER_PAGE = 20;

    protected const MAX_PER_PAGE = 100;

    /** Keeps the offset within a Postgres bigint. */
    public const MAX_PAGE = 1_000_000;

    /**
     * Query parameters of the list endpoints that have no form request of their own.
     */
    protected function validateList(Request $request, string ...$filters): void
    {
        $request->validate([
            // Other bad values fall back to the first page.
            'page' => [function (string $attribute, mixed $value, Closure $fail) {
                if (filter_var($value, FILTER_VALIDATE_INT) > self::MAX_PAGE) {
                    $fail('The page may not be greater than '.self::MAX_PAGE.'.');
                }
            }],
            ...array_fill_keys($filters, ['nullable', 'string', 'max:255']),
        ]);
    }

    protected function perPage(Request $request): int
    {
        $perPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);

        return max(1, min($perPage, self::MAX_PER_PAGE));
    }

    /**
     * @template TModel of Model
     *
     * @param  LengthAwarePaginator<int, TModel>  $paginator
     * @param  class-string<JsonResource>  $resource
     */
    protected function paginated(LengthAwarePaginator $paginator, string $resource): JsonResponse
    {
        return response()->json([
            'data' => $resource::collection($paginator->getCollection()),
            'meta' => [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>|list<mixed>  $data
     */
    protected function data(array $data, int $status = 200): JsonResponse
    {
        return response()->json(['data' => $data], $status);
    }
}
