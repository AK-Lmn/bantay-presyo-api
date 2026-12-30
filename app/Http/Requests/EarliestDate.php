<?php

namespace App\Http\Requests;

final class EarliestDate
{
    /** Postgres rejects dates before year 1, and no price here is older than this. */
    public const RULE = 'after_or_equal:2000-01-01';
}
