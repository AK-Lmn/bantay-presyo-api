<?php

namespace App\Http\Requests;

final class EarliestDate
{
    /** Postgres rejects dates before year 1. Clients may still send 1970-01-01 to mean "all time". */
    public const RULE = 'after_or_equal:1900-01-01';
}
