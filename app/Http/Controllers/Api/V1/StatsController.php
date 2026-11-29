<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Commodity;
use App\Models\Market;
use App\Models\PriceReport;
use Illuminate\Http\JsonResponse;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Response;

#[Group('Stats', 'Public summary counts for tracked commodities, markets, and reports.')]
class StatsController extends Controller
{
    /**
     * Get summary statistics
     *
     * Returns total counts of tracked commodities, public markets, visible price reports, and flagged reports.
     */
    #[Response([
        'data' => [
            'commodities_count' => 9,
            'markets_count' => 5,
            'reports_count' => 18,
            'flagged_count' => 0,
        ],
    ])]
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'data' => [
                'commodities_count' => Commodity::query()->count(),
                'markets_count' => Market::query()->count(),
                'reports_count' => PriceReport::query()->visible()->count(),
                'flagged_count' => PriceReport::query()->visible()->where('is_flagged', true)->count(),
            ],
        ]);
    }
}
