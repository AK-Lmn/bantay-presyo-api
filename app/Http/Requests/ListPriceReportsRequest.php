<?php

namespace App\Http\Requests;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListPriceReportsRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'commodity_id' => ['sometimes', 'integer'],
            'market_id' => ['sometimes', 'integer'],
            'from' => ['bail', 'sometimes', 'string', 'date_format:Y-m-d', EarliestDate::RULE],
            'to' => ['bail', 'sometimes', 'string', 'date_format:Y-m-d', EarliestDate::RULE, Rule::when(is_string($this->input('from')) && $this->filled('from'), 'after_or_equal:from')],
            'page' => ['sometimes', 'integer', 'between:1,'.Controller::MAX_PAGE],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'flagged' => ['sometimes', 'boolean'],
            'include_hidden' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function queryParameters(): array
    {
        return [
            'commodity_id' => ['description' => 'Filter by commodity.', 'example' => 1],
            'market_id' => ['description' => 'Filter by market.', 'example' => 1],
            'from' => ['description' => 'Earliest report date (inclusive).', 'example' => now()->subDays(6)->toDateString()],
            'to' => ['description' => 'Latest report date (inclusive).', 'example' => now()->toDateString()],
            'page' => ['example' => 1],
            'per_page' => ['description' => 'Max 100.', 'example' => 20],
            'flagged' => ['description' => 'Only reports more than 30% above the SRP in effect (1) or only the rest (0).', 'example' => 1],
            'include_hidden' => ['description' => 'Admins only. Include reports hidden by moderators.', 'example' => 0],
        ];
    }
}
